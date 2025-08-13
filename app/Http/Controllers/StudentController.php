<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\StudentParent;
use App\Models\AcademicTerm;
use App\Models\Grade;
use App\Models\FeePayment;
use App\Models\GradeSummary;
use App\Models\Conversation;
use App\Models\Communication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\AcademicEvent;
use App\Models\ExaminationSchedule;
use App\Models\Timetable;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * Display a listing of students with search and filtering.
     */
    public function index(Request $request): View
    {
        $query = Student::with(['user', 'schoolClass', 'parents', 'feePayments']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('admission_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->get('class_id'));
        }

        // Filter by fee status
        if ($request->filled('fee_status')) {
            $feeStatus = $request->get('fee_status');
            if ($feeStatus === 'paid') {
                $query->withPaidFees();
            } elseif ($feeStatus === 'outstanding') {
                $query->withOutstandingFees();
            }
        }

        // Filter by active status
        if ($request->filled('status')) {
            if ($request->get('status') === 'active') {
                $query->active();
            } else {
                $query->where('is_active', false);
            }
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'name') {
            $query->join('users', 'students.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortOrder)
                  ->select('students.*');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $students = $query->paginate(15)->withQueryString();
        
        // Get classes for filter dropdown
        $classes = SchoolClass::orderBy('name')->get();

        return view('students.index', compact('students', 'classes', 'request'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        
        // Get parent role and users with parent role
        $parentRole = Role::where('slug', 'parent')->first();
        $parents = $parentRole ? User::where('role_id', $parentRole->id)->orderBy('name')->get() : collect();

        return view('students.create', compact('classes', 'parents'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'admission_number' => 'required|string|unique:students',
            'class_id' => 'required|exists:classes,id',
            'date_of_birth' => 'required|date|before:today',
            'blood_group' => 'nullable|string|max:10',
            'medical_conditions' => 'nullable|array',
            'emergency_contact' => 'required|string|max:20',
            'admission_date' => 'required|date',
            
            // Parent information
            'parents' => 'nullable|array',
            'parents.*.parent_id' => 'required_with:parents|exists:users,id',
            'parents.*.relationship' => 'required_with:parents|string|in:father,mother,guardian,sibling,other',
            'parents.*.is_primary_contact' => 'boolean',
            'parents.*.can_pick_up' => 'boolean',
            'parents.*.receives_notifications' => 'boolean',
            'parents.*.financial_responsibility' => 'boolean',
            'parents.*.notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        DB::beginTransaction();

        try {
            // Get student role
            $studentRole = Role::where('slug', 'student')->first();
            if (!$studentRole) {
                throw new \Exception('Student role not found in the system.');
            }

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $studentRole->id,
                'school_id' => auth()->user()->school_id,
            ]);

            // Get class information for required legacy fields
            $schoolClass = SchoolClass::find($request->class_id);
            if (!$schoolClass) {
                throw new \Exception('Selected class not found.');
            }

            // Create student record
            $student = $user->student()->create([
                'admission_number' => $request->admission_number,
                'class_id' => $request->class_id,
                'class' => $schoolClass->name,
                'section' => $schoolClass->section ?? 'A', // Default section if none
                'date_of_birth' => $request->date_of_birth,
                'parent_name' => 'To be assigned', // Will be updated when parent is linked
                'blood_group' => $request->blood_group,
                'medical_conditions' => $request->medical_conditions,
                'emergency_contact' => $request->emergency_contact,
                'enrollment_date' => $request->admission_date,
                'status' => 'active',
            ]);

            // Create parent relationships
            if ($request->has('parents')) {
                foreach ($request->parents as $parentData) {
                    if (!empty($parentData['parent_id'])) {
                        StudentParent::create([
                            'student_id' => $student->id,
                            'parent_id' => $parentData['parent_id'],
                            'relationship' => $parentData['relationship'],
                            'is_primary_contact' => $parentData['is_primary_contact'] ?? false,
                            'can_pick_up' => $parentData['can_pick_up'] ?? true,
                            'receives_notifications' => $parentData['receives_notifications'] ?? true,
                            'financial_responsibility' => $parentData['financial_responsibility'] ?? false,
                            'notes' => $parentData['notes'] ?? null,
                        ]);
                    }
                }
            }

            // Update parent_name with the first parent if any were added
            if ($request->has('parents') && !empty($request->parents)) {
                $firstParentId = null;
                foreach ($request->parents as $parentData) {
                    if (!empty($parentData['parent_id'])) {
                        $firstParentId = $parentData['parent_id'];
                        break;
                    }
                }
                if ($firstParentId) {
                    $firstParent = User::find($firstParentId);
                    if ($firstParent) {
                        $student->update([
                            'parent_name' => $firstParent->name,
                            'parent_id' => $firstParent->id
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('students.index')
                           ->with('success', 'Student created successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Log the actual error for debugging
            \Log::error('Student creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                           ->with('error', 'Error creating student: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student): View
    {
        $student->load([
            'user', 
            'schoolClass', 
            'parentRelationships.parent',
            'grades.subject',
            'grades.academicTerm',
            'feePayments.academicTerm'
        ]);

        // Get academic history grouped by term
        $academicHistory = $student->grades()
            ->with(['subject', 'academicTerm'])
            ->orderBy('assessment_date', 'desc')
            ->get()
            ->groupBy('academic_term_id');

        // Get fee payment summary
        $feePayments = $student->feePayments()
            ->with('academicTerm')
            ->orderBy('due_date', 'desc')
            ->get();

        return view('students.show', compact('student', 'academicHistory', 'feePayments'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student): View
    {
        $student->load(['user', 'parentRelationships.parent']);
        $classes = SchoolClass::orderBy('name')->get();
        
        // Get parent role and users with parent role
        $parentRole = Role::where('slug', 'parent')->first();
        $parents = $parentRole ? User::where('role_id', $parentRole->id)->orderBy('name')->get() : collect();

        return view('students.edit', compact('student', 'classes', 'parents'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($student->user_id),
            ],
            'admission_number' => [
                'required',
                'string',
                Rule::unique('students')->ignore($student->id),
            ],
            'class_id' => 'required|exists:classes,id',
            'date_of_birth' => 'required|date|before:today',
            'blood_group' => 'nullable|string|max:10',
            'medical_conditions' => 'nullable|array',
            'emergency_contact' => 'required|string|max:20',
            'admission_date' => 'required|date',
            'roll_number' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            
            // Parent information
            'parents' => 'nullable|array',
            'parents.*.parent_id' => 'required_with:parents|exists:users,id',
            'parents.*.relationship' => 'required_with:parents|string|in:father,mother,guardian,sibling,other',
            'parents.*.is_primary_contact' => 'boolean',
            'parents.*.can_pick_up' => 'boolean',
            'parents.*.receives_notifications' => 'boolean',
            'parents.*.financial_responsibility' => 'boolean',
            'parents.*.notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        DB::beginTransaction();

        try {
            // Update user
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Update student record
            $student->update([
                'admission_number' => $request->admission_number,
                'class_id' => $request->class_id,
                'date_of_birth' => $request->date_of_birth,
                'blood_group' => $request->blood_group,
                'medical_conditions' => $request->medical_conditions,
                'emergency_contact' => $request->emergency_contact,
                'admission_date' => $request->admission_date,
                'roll_number' => $request->roll_number,
                'is_active' => $request->boolean('is_active', true),
            ]);

            // Update parent relationships
            $student->parentRelationships()->delete();
            
            if ($request->has('parents')) {
                foreach ($request->parents as $parentData) {
                    if (!empty($parentData['parent_id'])) {
                        StudentParent::create([
                            'student_id' => $student->id,
                            'parent_id' => $parentData['parent_id'],
                            'relationship' => $parentData['relationship'],
                            'is_primary_contact' => $parentData['is_primary_contact'] ?? false,
                            'can_pick_up' => $parentData['can_pick_up'] ?? true,
                            'receives_notifications' => $parentData['receives_notifications'] ?? true,
                            'financial_responsibility' => $parentData['financial_responsibility'] ?? false,
                            'notes' => $parentData['notes'] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('students.show', $student)
                           ->with('success', 'Student updated successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error updating student: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            // Soft delete by deactivating instead of actual deletion
            $student->update(['is_active' => false]);
            $student->user->update(['is_active' => false]);
            
            DB::commit();

            return redirect()->route('students.index')
                           ->with('success', 'Student deactivated successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error deactivating student: ' . $e->getMessage());
        }
    }

    /**
     * Show bulk import form.
     */
    public function showImportForm(): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        return view('students.import', compact('classes'));
    }

    /**
     * Download sample CSV template.
     */
    public function downloadTemplate(): Response
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="student_import_template.csv"',
        ];

        $columns = [
            'name', 'email', 'password', 'admission_number', 'class_id',
            'date_of_birth', 'blood_group', 'medical_conditions', 'emergency_contact',
            'admission_date', 'roll_number', 'parent_name', 'parent_email',
            'parent_relationship', 'is_primary_contact'
        ];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            // Add sample data row
            fputcsv($file, [
                'John Doe',
                'john.doe@example.com',
                'password123',
                'STU001',
                '1',
                '2010-05-15',
                'O+',
                'None',
                '+1234567890',
                '2024-01-15',
                '001',
                'Jane Doe',
                'jane.doe@example.com',
                'mother',
                '1'
            ]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import students from CSV file.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
            'default_class_id' => 'nullable|exists:classes,id',
        ]);

        $file = $request->file('csv_file');
        $data = array_map('str_getcsv', file($file));
        $headers = array_shift($data);

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            // Get student role (once for all students)
            $studentRole = Role::where('slug', 'student')->first();
            if (!$studentRole) {
                throw new \Exception('Student role not found in the system.');
            }

            foreach ($data as $rowIndex => $row) {
                if (count($row) !== count($headers)) {
                    $errors[] = "Row " . ($rowIndex + 2) . ": Column count mismatch";
                    $errorCount++;
                    continue;
                }

                $studentData = array_combine($headers, $row);

                try {
                    // Validate required fields
                    if (empty($studentData['name']) || empty($studentData['email']) || empty($studentData['admission_number'])) {
                        $errors[] = "Row " . ($rowIndex + 2) . ": Missing required fields (name, email, admission_number)";
                        $errorCount++;
                        continue;
                    }

                    // Check for duplicates
                    if (User::where('email', $studentData['email'])->exists()) {
                        $errors[] = "Row " . ($rowIndex + 2) . ": Email already exists - " . $studentData['email'];
                        $errorCount++;
                        continue;
                    }

                    if (Student::where('admission_number', $studentData['admission_number'])->exists()) {
                        $errors[] = "Row " . ($rowIndex + 2) . ": Admission number already exists - " . $studentData['admission_number'];
                        $errorCount++;
                        continue;
                    }

                    // Create user
                    $user = User::create([
                        'name' => $studentData['name'],
                        'email' => $studentData['email'],
                        'password' => Hash::make($studentData['password'] ?? 'password123'),
                        'role_id' => $studentRole->id,
                        'school_id' => auth()->user()->school_id,
                    ]);

                    // Get class information for required legacy fields
                    $classId = $studentData['class_id'] ?? $request->default_class_id;
                    $schoolClass = SchoolClass::find($classId);
                    
                    // Create student
                    $student = $user->student()->create([
                        'admission_number' => $studentData['admission_number'],
                        'class_id' => $classId,
                        'class' => $schoolClass ? $schoolClass->name : 'Unknown Class',
                        'section' => $schoolClass ? ($schoolClass->section ?? 'A') : 'A',
                        'date_of_birth' => $studentData['date_of_birth'] ?? null,
                        'parent_name' => $studentData['parent_name'] ?? 'To be assigned',
                        'blood_group' => $studentData['blood_group'] ?? null,
                        'medical_conditions' => !empty($studentData['medical_conditions']) ? [$studentData['medical_conditions']] : null,
                        'emergency_contact' => $studentData['emergency_contact'] ?? null,
                        'enrollment_date' => $studentData['admission_date'] ?? now(),
                        'status' => 'active',
                    ]);

                    // Create parent if provided
                    if (!empty($studentData['parent_name']) && !empty($studentData['parent_email'])) {
                        $parent = User::firstOrCreate(
                            ['email' => $studentData['parent_email']],
                            [
                                'name' => $studentData['parent_name'],
                                'password' => Hash::make('password123'),
                                'school_id' => auth()->user()->school_id,
                            ]
                        );

                        // Assign parent role if not already assigned
                        $parentRole = Role::where('slug', 'parent')->first();
                        if ($parentRole && !$parent->role_id) {
                            $parent->update(['role_id' => $parentRole->id]);
                        }

                        // Create parent-student relationship
                        StudentParent::create([
                            'student_id' => $student->id,
                            'parent_id' => $parent->id,
                            'relationship' => $studentData['parent_relationship'] ?? 'parent',
                            'is_primary_contact' => ($studentData['is_primary_contact'] ?? '1') === '1',
                            'can_pick_up' => true,
                            'receives_notifications' => true,
                            'financial_responsibility' => true,
                        ]);

                        // Update student's parent_id (legacy field)
                        $student->update(['parent_id' => $parent->id]);
                    }

                    $successCount++;

                } catch (\Exception $e) {
                    $errors[] = "Row " . ($rowIndex + 2) . ": " . $e->getMessage();
                    $errorCount++;
                }
            }

            DB::commit();

            $message = "Import completed. Successfully imported: {$successCount} students.";
            if ($errorCount > 0) {
                $message .= " Errors: {$errorCount}.";
            }

            return redirect()->route('students.index')
                           ->with('success', $message)
                           ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Import failed: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the student profile with comprehensive information.
     */
    public function profile(): View
    {
        $student = auth()->user()->student;
        
        if (!$student) {
            abort(404, 'Student profile not found');
        }

        $student->load([
            'schoolClass',
            'parentRelationships.parent',
            'grades.subject',
            'grades.academicTerm',
            'feePayments.academicTerm'
        ]);

        // Get recent grades
        $recentGrades = $student->grades()
            ->with(['subject', 'academicTerm'])
            ->accessible()
            ->published()
            ->orderBy('assessment_date', 'desc')
            ->limit(10)
            ->get();

        // Get fee status for current term
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        $currentTermFees = $currentTerm ? 
            $student->feePayments()->where('academic_term_id', $currentTerm->id)->first() : null;

        // Calculate profile completion percentage
        $profileCompletion = $this->calculateProfileCompletion($student);

        // Get academic statistics
        $academicStats = $this->getAcademicStatistics($student);

        // Get all available classes for editing
        $classes = SchoolClass::where('status', 'active')->orderBy('name')->get();

        return view('students.profile', compact(
            'student', 
            'recentGrades', 
            'currentTermFees', 
            'profileCompletion', 
            'academicStats',
            'classes'
        ));
    }

    /**
     * Update student profile with comprehensive validation.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $student = auth()->user()->student;
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'required|string|max:20',
            'emergency_contact_name' => 'nullable|string|max:255',
            'medical_conditions' => 'nullable|array',
            'blood_group' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
        ]);

        DB::beginTransaction();

        try {
            // Update user information
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Handle profile photo upload
            if ($request->hasFile('profile_photo')) {
                $profilePhoto = $this->uploadProfilePhoto($request->file('profile_photo'), $user);
                $user->update(['profile_photo_path' => $profilePhoto]);
            }

            // Update student information
            $student->update([
                'phone' => $request->phone,
                'address' => $request->address,
                'emergency_contact' => $request->emergency_contact,
                'emergency_contact_name' => $request->emergency_contact_name,
                'medical_conditions' => $request->medical_conditions,
                'blood_group' => $request->blood_group,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
            ]);

            DB::commit();

            return redirect()->route('student.profile')
                           ->with('success', 'Profile updated successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error updating profile: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Update student password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                           ->with('error', 'Current password is incorrect.')
                           ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('student.profile')
                       ->with('success', 'Password updated successfully.');
    }

    /**
     * Update student settings and preferences.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'notification_preferences' => 'nullable|array',
            'privacy_settings' => 'nullable|array',
            'academic_preferences' => 'nullable|array',
        ]);

        $user = auth()->user();
        $settings = [
            'notifications' => $request->notification_preferences ?? [],
            'privacy' => $request->privacy_settings ?? [],
            'academic' => $request->academic_preferences ?? [],
        ];

        $user->update(['settings' => $settings]);

        return redirect()->route('student.profile')
                       ->with('success', 'Settings updated successfully.');
    }

    /**
     * Delete profile photo.
     */
    public function deleteProfilePhoto(): RedirectResponse
    {
        $user = auth()->user();
        
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->update(['profile_photo_path' => null]);
        }

        return redirect()->route('student.profile')
                       ->with('success', 'Profile photo deleted successfully.');
    }

    /**
     * Upload and store profile photo.
     */
    private function uploadProfilePhoto($file, $user)
    {
        // Delete old photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Generate unique filename
        $filename = 'profile_photos/' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        // Store the file
        $path = $file->storeAs('profile_photos', $user->id . '_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
        
        return $path;
    }

    /**
     * Calculate profile completion percentage.
     */
    private function calculateProfileCompletion($student)
    {
        $requiredFields = [
            'user.name',
            'user.email',
            'date_of_birth',
            'gender',
            'phone',
            'address',
            'emergency_contact',
            'blood_group',
        ];

        $completedFields = 0;
        $totalFields = count($requiredFields);

        foreach ($requiredFields as $field) {
            if (strpos($field, 'user.') === 0) {
                $fieldName = str_replace('user.', '', $field);
                if (!empty($student->user->{$fieldName})) {
                    $completedFields++;
                }
            } else {
                if (!empty($student->{$field})) {
                    $completedFields++;
                }
            }
        }

        return round(($completedFields / $totalFields) * 100);
    }

    /**
     * Get academic statistics for the student.
     */
    private function getAcademicStatistics($student)
    {
        $gradeSummaries = GradeSummary::where('student_id', $student->id)
            ->with(['subject', 'academicTerm'])
            ->get();

        $stats = [
            'total_subjects' => $gradeSummaries->count(),
            'average_grade' => $gradeSummaries->avg('final_percentage') ?? 0,
            'total_assessments' => $student->grades()->count(),
            'terms_completed' => $gradeSummaries->groupBy('academic_term_id')->count(),
            'highest_grade' => $gradeSummaries->max('final_percentage') ?? 0,
            'lowest_grade' => $gradeSummaries->min('final_percentage') ?? 0,
        ];

        return $stats;
    }

    /**
     * Show student grades with comprehensive analytics and features.
     */
    public function grades(Request $request): View
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found');
        }

        // Get current term and all academic terms
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Set the selected term (from request or current term)
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        
        // Get grade summaries with comprehensive data
        $gradeSummariesQuery = GradeSummary::where('student_id', $student->id)
            ->with(['subject', 'academicTerm', 'gradingScale']);
        
        if ($selectedTerm) {
            $gradeSummariesQuery->where('academic_term_id', $selectedTerm);
        }
        
        $gradeSummaries = $gradeSummariesQuery->get()->groupBy('academic_term_id');
        
        // Get individual grades with full details
        $individualGradesQuery = $student->grades()
            ->with(['subject', 'academicTerm', 'assessmentType', 'teacher.user'])
            ->where('is_published', true);
        
        if ($selectedTerm) {
            $individualGradesQuery->where('academic_term_id', $selectedTerm);
        }
        
        $individualGrades = $individualGradesQuery->orderBy('assessment_date', 'desc')
                                                 ->get()
                                                 ->groupBy('academic_term_id');
        
        // Get fee payment status for each term
        $feeStatus = $student->feePayments()
            ->with('academicTerm')
            ->get()
            ->keyBy('academic_term_id');
        
        // Calculate comprehensive statistics
        $allGradeSummaries = $gradeSummaries->flatten();
        $overallAverage = $allGradeSummaries->avg('final_percentage') ?? 0;
        $totalSubjects = $allGradeSummaries->count();
        
        // Performance analytics
        $performanceAnalytics = $this->calculatePerformanceAnalytics($student, $gradeSummaries);
        
        // Subject performance analysis
        $subjectPerformance = $this->calculateSubjectPerformance($student, $gradeSummaries);
        
        // Grade trends over time
        $gradeTrends = $this->calculateGradeTrends($student, $gradeSummaries);
        
        // Class ranking (if available)
        $classRanking = $this->calculateClassRanking($student, $selectedTerm);
        
        // Academic insights
        $academicInsights = $this->generateAcademicInsights($allGradeSummaries);
        
        // Assessment statistics
        $assessmentStats = $this->calculateAssessmentStatistics($individualGrades);
        
        return view('students.grades', compact(
            'student',
            'gradeSummaries',
            'individualGrades',
            'feeStatus',
            'academicTerms',
            'selectedTerm',
            'currentTerm',
            'overallAverage',
            'totalSubjects',
            'performanceAnalytics',
            'subjectPerformance',
            'gradeTrends',
            'classRanking',
            'academicInsights',
            'assessmentStats'
        ));
    }
    
    /**
     * Calculate comprehensive performance analytics.
     */
    private function calculatePerformanceAnalytics($student, $gradeSummaries)
    {
        $analytics = [
            'gpa' => 0,
            'cgpa' => 0,
            'improvement_rate' => 0,
            'consistency_score' => 0,
            'performance_trend' => 'stable',
            'subjects_improved' => 0,
            'subjects_declined' => 0,
            'best_subject' => null,
            'weakest_subject' => null,
        ];
        
        if ($gradeSummaries->isEmpty()) {
            return $analytics;
        }
        
        $allGrades = $gradeSummaries->flatten();
        
        // Calculate GPA and CGPA
        $analytics['gpa'] = $allGrades->avg('grade_points') ?? 0;
        $analytics['cgpa'] = $allGrades->avg('grade_points') ?? 0; // Simplified for now
        
        // Best and weakest subjects
        $bestSubject = $allGrades->sortByDesc('final_percentage')->first();
        $weakestSubject = $allGrades->sortBy('final_percentage')->first();
        
        $analytics['best_subject'] = $bestSubject ? [
            'name' => $bestSubject->subject->name,
            'percentage' => $bestSubject->final_percentage,
            'grade' => $bestSubject->final_grade
        ] : null;
        
        $analytics['weakest_subject'] = $weakestSubject ? [
            'name' => $weakestSubject->subject->name,
            'percentage' => $weakestSubject->final_percentage,
            'grade' => $weakestSubject->final_grade
        ] : null;
        
        // Calculate improvement rate and trends
        if ($gradeSummaries->count() > 1) {
            $terms = $gradeSummaries->keys()->sort();
            $firstTerm = $gradeSummaries->get($terms->first());
            $lastTerm = $gradeSummaries->get($terms->last());
            
            $firstAvg = $firstTerm->avg('final_percentage') ?? 0;
            $lastAvg = $lastTerm->avg('final_percentage') ?? 0;
            
            $analytics['improvement_rate'] = $firstAvg > 0 ? (($lastAvg - $firstAvg) / $firstAvg) * 100 : 0;
            $analytics['performance_trend'] = $lastAvg > $firstAvg ? 'improving' : ($lastAvg < $firstAvg ? 'declining' : 'stable');
        }
        
        // Calculate consistency score (lower variance = higher consistency)
        $percentages = $allGrades->pluck('final_percentage')->filter();
        if ($percentages->count() > 1) {
            $mean = $percentages->avg();
            $variance = $percentages->map(function ($x) use ($mean) {
                return pow($x - $mean, 2);
            })->avg();
            $analytics['consistency_score'] = max(0, 100 - sqrt($variance));
        }
        
        return $analytics;
    }
    
    /**
     * Calculate subject-wise performance analysis.
     */
    private function calculateSubjectPerformance($student, $gradeSummaries)
    {
        $subjectPerformance = collect();
        
        foreach ($gradeSummaries->flatten()->groupBy('subject_id') as $subjectId => $subjectGrades) {
            $subject = $subjectGrades->first()->subject;
            $avgPercentage = $subjectGrades->avg('final_percentage');
            $avgGPA = $subjectGrades->avg('grade_points');
            $trend = $this->calculateSubjectTrend($subjectGrades);
            
            $subjectPerformance->push([
                'subject' => $subject,
                'average_percentage' => $avgPercentage,
                'average_gpa' => $avgGPA,
                'trend' => $trend,
                'grade_count' => $subjectGrades->count(),
                'latest_grade' => $subjectGrades->sortByDesc('academic_term_id')->first(),
                'performance_category' => $this->categorizePerformance($avgPercentage)
            ]);
        }
        
        return $subjectPerformance->sortByDesc('average_percentage');
    }
    
    /**
     * Calculate grade trends over time.
     */
    private function calculateGradeTrends($student, $gradeSummaries)
    {
        $trends = [];
        
        foreach ($gradeSummaries as $termId => $termGrades) {
            $term = $termGrades->first()->academicTerm;
            $termAverage = $termGrades->avg('final_percentage');
            $termGPA = $termGrades->avg('grade_points');
            
            $trends[] = [
                'term' => $term,
                'average_percentage' => $termAverage,
                'gpa' => $termGPA,
                'subject_count' => $termGrades->count(),
                'excellent_count' => $termGrades->where('final_percentage', '>=', 90)->count(),
                'good_count' => $termGrades->where('final_percentage', '>=', 80)->where('final_percentage', '<', 90)->count(),
                'average_count' => $termGrades->where('final_percentage', '>=', 70)->where('final_percentage', '<', 80)->count(),
                'below_average_count' => $termGrades->where('final_percentage', '<', 70)->count(),
            ];
        }
        
        return collect($trends)->sortBy('term.start_date');
    }
    
    /**
     * Calculate class ranking (simplified version).
     */
    private function calculateClassRanking($student, $selectedTerm)
    {
        if (!$selectedTerm || !$student->schoolClass) {
            return [
                'position' => null,
                'total_students' => 0,
                'percentile' => 0,
                'average_above_class' => 0
            ];
        }
        
        // Get all students in the same class
        $classStudents = Student::where('class_id', $student->class_id)->get();
        
        // Calculate averages for each student in the selected term
        $studentAverages = collect();
        foreach ($classStudents as $classStudent) {
            $termGrades = GradeSummary::where('student_id', $classStudent->id)
                ->where('academic_term_id', $selectedTerm)
                ->get();
            
            if ($termGrades->count() > 0) {
                $studentAverages->push([
                    'student_id' => $classStudent->id,
                    'average' => $termGrades->avg('final_percentage')
                ]);
            }
        }
        
        // Sort by average descending
        $rankedStudents = $studentAverages->sortByDesc('average')->values();
        
        // Find current student's position
        $position = null;
        foreach ($rankedStudents as $index => $rankedStudent) {
            if ($rankedStudent['student_id'] == $student->id) {
                $position = $index + 1;
                break;
            }
        }
        
        $totalStudents = $rankedStudents->count();
        $percentile = $position && $totalStudents > 0 ? (($totalStudents - $position) / $totalStudents) * 100 : 0;
        
        $classAverage = $rankedStudents->avg('average');
        $studentAverage = $rankedStudents->where('student_id', $student->id)->first()['average'] ?? 0;
        
        return [
            'position' => $position,
            'total_students' => $totalStudents,
            'percentile' => $percentile,
            'average_above_class' => $studentAverage - $classAverage,
            'class_average' => $classAverage
        ];
    }
    
    /**
     * Generate academic insights based on performance data.
     */
    private function generateAcademicInsights($gradeSummaries)
    {
        $insights = [
            'strengths' => [],
            'areas_for_improvement' => [],
            'recommendations' => [],
            'achievement_level' => 'average'
        ];
        
        if ($gradeSummaries->isEmpty()) {
            return $insights;
        }
        
        // Identify strengths (subjects with 80%+ performance)
        $strongSubjects = $gradeSummaries->where('final_percentage', '>=', 80)
                                       ->sortByDesc('final_percentage')
                                       ->take(5);
        
        foreach ($strongSubjects as $subject) {
            $insights['strengths'][] = [
                'subject' => $subject->subject->name,
                'percentage' => $subject->final_percentage,
                'grade' => $subject->final_grade
            ];
        }
        
        // Identify areas for improvement (subjects with <70% performance)
        $weakSubjects = $gradeSummaries->where('final_percentage', '<', 70)
                                     ->sortBy('final_percentage')
                                     ->take(5);
        
        foreach ($weakSubjects as $subject) {
            $insights['areas_for_improvement'][] = [
                'subject' => $subject->subject->name,
                'percentage' => $subject->final_percentage,
                'grade' => $subject->final_grade
            ];
        }
        
        // Generate recommendations
        $overallAverage = $gradeSummaries->avg('final_percentage');
        
        if ($overallAverage >= 90) {
            $insights['achievement_level'] = 'excellent';
            $insights['recommendations'][] = 'Outstanding performance! Keep up the excellent work and consider taking on additional challenges.';
        } elseif ($overallAverage >= 80) {
            $insights['achievement_level'] = 'good';
            $insights['recommendations'][] = 'Good performance overall. Focus on bringing weaker subjects up to the same level.';
        } elseif ($overallAverage >= 70) {
            $insights['achievement_level'] = 'satisfactory';
            $insights['recommendations'][] = 'Satisfactory performance. Consider spending more time on challenging subjects.';
        } else {
            $insights['achievement_level'] = 'needs_improvement';
            $insights['recommendations'][] = 'There is room for improvement. Consider seeking additional help from teachers or tutors.';
        }
        
        if ($weakSubjects->count() > 0) {
            $insights['recommendations'][] = 'Focus extra attention on: ' . $weakSubjects->pluck('subject.name')->join(', ');
        }
        
        return $insights;
    }
    
    /**
     * Calculate assessment statistics.
     */
    private function calculateAssessmentStatistics($individualGrades)
    {
        $stats = [
            'total_assessments' => 0,
            'average_score' => 0,
            'formative_count' => 0,
            'summative_count' => 0,
            'recent_performance' => 'stable',
            'assessment_breakdown' => []
        ];
        
        if ($individualGrades->isEmpty()) {
            return $stats;
        }
        
        $allGrades = $individualGrades->flatten();
        
        $stats['total_assessments'] = $allGrades->count();
        $stats['average_score'] = $allGrades->avg('percentage') ?? 0;
        
        // Count formative vs summative
        foreach ($allGrades as $grade) {
            if ($grade->assessmentType && $grade->assessmentType->is_summative) {
                $stats['summative_count']++;
            } else {
                $stats['formative_count']++;
            }
        }
        
        // Assessment breakdown by type
        $assessmentTypes = $allGrades->groupBy('assessment_type');
        foreach ($assessmentTypes as $type => $typeGrades) {
            $stats['assessment_breakdown'][$type] = [
                'count' => $typeGrades->count(),
                'average' => $typeGrades->avg('percentage'),
                'latest' => $typeGrades->sortByDesc('assessment_date')->first()
            ];
        }
        
        return $stats;
    }
    
    /**
     * Calculate subject trend.
     */
    private function calculateSubjectTrend($subjectGrades)
    {
        if ($subjectGrades->count() < 2) {
            return 'stable';
        }
        
        $sortedGrades = $subjectGrades->sortBy('academic_term_id');
        $first = $sortedGrades->first()->final_percentage;
        $last = $sortedGrades->last()->final_percentage;
        
        if ($last > $first + 5) {
            return 'improving';
        } elseif ($last < $first - 5) {
            return 'declining';
        } else {
            return 'stable';
        }
    }
    
    /**
     * Categorize performance level.
     */
    private function categorizePerformance($percentage)
    {
        if ($percentage >= 90) return 'excellent';
        if ($percentage >= 80) return 'good';
        if ($percentage >= 70) return 'satisfactory';
        if ($percentage >= 60) return 'needs_improvement';
        return 'poor';
    }

    /**
     * Get student academic history.
     */
    public function academicHistory(Student $student): View
    {
        $academicHistory = $student->grades()
            ->with(['subject', 'academicTerm', 'teacher.user'])
            ->accessible()
            ->published()
            ->orderBy('assessment_date', 'desc')
            ->get()
            ->groupBy('academic_term_id');

        $terms = AcademicTerm::whereIn('id', $academicHistory->keys())->get()->keyBy('id');

        return view('students.academic-history', compact('student', 'academicHistory', 'terms'));
    }

    /**
     * Get student fee history.
     */
    public function feeHistory(Student $student): View
    {
        $feePayments = $student->feePayments()
            ->with('academicTerm')
            ->orderBy('due_date', 'desc')
            ->get();

        return view('students.fee-history', compact('student', 'feePayments'));
    }

    /**
     * Show student attendance records.
     */
    public function attendance(Request $request): View
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found');
        }

        // Get current term and all academic terms
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Set the selected term (from request or current term)
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        
        // Get student's attendance records
        $attendanceQuery = $student->attendanceRecords()
            ->with(['subject', 'academicTerm', 'teacher.user'])
            ->when($selectedTerm, function ($query) use ($selectedTerm) {
                return $query->where('academic_term_id', $selectedTerm);
            });
        
        $attendanceRecords = $attendanceQuery->orderBy('attendance_date', 'desc')
                                           ->paginate(20);
        
        // Calculate attendance statistics
        $totalDays = $attendanceRecords->total();
        $presentDays = $attendanceQuery->where('status', 'present')->count();
        $absentDays = $attendanceQuery->where('status', 'absent')->count();
        $lateDays = $attendanceQuery->where('status', 'late')->count();
        $excusedDays = $attendanceQuery->whereIn('status', ['excused', 'sick'])->count();
        
        $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        
        // Get monthly attendance summary
        $monthlyAttendance = $attendanceQuery->selectRaw('
                strftime(\'%Y\', attendance_date) as year,
                strftime(\'%m\', attendance_date) as month,
                COUNT(*) as total_days,
                SUM(CASE WHEN status = \"present\" THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = \"absent\" THEN 1 ELSE 0 END) as absent_days,
                SUM(CASE WHEN status = \"late\" THEN 1 ELSE 0 END) as late_days
            ')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
        
        // Get subject-wise attendance
        $subjectAttendance = $attendanceQuery->selectRaw('
                subject_id,
                COUNT(*) as total_days,
                SUM(CASE WHEN status = \"present\" THEN 1 ELSE 0 END) as present_days
            ')
            ->with('subject')
            ->groupBy('subject_id')
            ->get()
            ->map(function ($record) {
                $record->percentage = $record->total_days > 0 
                    ? round(($record->present_days / $record->total_days) * 100, 2) 
                    : 0;
                return $record;
            });
        
        // Get attendance trends (last 30 days)
        $attendanceTrends = $attendanceQuery->where('attendance_date', '>=', now()->subDays(30))
            ->selectRaw('DATE(attendance_date) as date, status')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('date');
        
        $stats = [
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'excused_days' => $excusedDays,
            'attendance_percentage' => $attendancePercentage,
        ];
        
        return view('students.attendance', compact(
            'student',
            'attendanceRecords',
            'academicTerms',
            'selectedTerm',
            'currentTerm',
            'stats',
            'monthlyAttendance',
            'subjectAttendance',
            'attendanceTrends'
        ));
    }

    /**
     * Show student fee payment information.
     */
    public function fees(Request $request): View
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found');
        }

        // Get current term and all academic terms
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        $academicTerms = AcademicTerm::orderBy('start_date', 'desc')->get();
        
        // Set the selected term (from request or current term)
        $selectedTerm = $request->get('academic_term_id', $currentTerm?->id);
        
        // Get student's fee payments
        $feePaymentsQuery = $student->feePayments()
            ->with(['academicTerm', 'feeAssignment.feeStructure.feeType'])
            ->when($selectedTerm, function ($query) use ($selectedTerm) {
                return $query->where('academic_term_id', $selectedTerm);
            });
        
        $feePayments = $feePaymentsQuery->orderBy('due_date', 'desc')->get();
        
        // Calculate fee statistics
        $totalDue = $feePayments->sum('amount_due');
        $totalPaid = $feePayments->sum('amount_paid');
        $totalBalance = $feePayments->sum('balance');
        $overduePayments = $feePayments->where('due_date', '<', now())->where('balance', '>', 0);
        
        // Get payment history
        $paymentTransactions = $student->paymentTransactions()
            ->with(['feePayment.academicTerm'])
            ->when($selectedTerm, function ($query) use ($selectedTerm) {
                return $query->whereHas('feePayment', function ($q) use ($selectedTerm) {
                    $q->where('academic_term_id', $selectedTerm);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        $stats = [
            'total_due' => $totalDue,
            'total_paid' => $totalPaid,
            'total_balance' => $totalBalance,
            'overdue_count' => $overduePayments->count(),
            'overdue_amount' => $overduePayments->sum('balance'),
        ];
        
        return view('students.fees', compact(
            'student',
            'feePayments',
            'paymentTransactions',
            'academicTerms',
            'selectedTerm',
            'currentTerm',
            'stats',
            'overduePayments'
        ));
    }

    /**
     * Show student academic calendar.
     */
    public function calendar(Request $request): View
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found');
        }

        $view = $request->get('view', 'month'); // month, week, day
        $date = $request->get('date', now()->format('Y-m-d'));
        $currentDate = Carbon::parse($date);
        
        // Get current academic term
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        
        // Get upcoming events for student
        $upcomingEvents = AcademicEvent::query()
            ->published()
            ->active()
            ->where('start_date', '>=', now())
            ->where(function($query) use ($user, $student) {
                $query->where('target_audience', 'all')
                      ->orWhere('target_audience', 'students')
                      ->orWhere(function($q) use ($student) {
                          $q->where('target_audience', 'class')
                            ->whereJsonContains('target_classes', $student->class_id);
                      })
                      ->orWhere(function($q) use ($user) {
                          $q->where('target_audience', 'specific')
                            ->whereJsonContains('target_users', $user->id);
                      });
            })
            ->orderBy('start_date')
            ->limit(10)
            ->get();
        
        // Get examination schedules
        $upcomingExams = ExaminationSchedule::query()
            ->published()
            ->active()
            ->where('exam_date', '>=', now())
            ->byClass($student->class_id)
            ->with(['subject', 'class'])
            ->orderBy('exam_date')
            ->limit(10)
            ->get();
        
        // Get today's timetable
        $todayClasses = Timetable::byClass($student->class_id)
            ->active()
            ->currentTerm()
            ->where('day_of_week', now()->dayOfWeek)
            ->with(['subject', 'teacher.user'])
            ->orderBy('start_time')
            ->get();
        
        return view('students.calendar', compact(
            'student',
            'upcomingEvents',
            'upcomingExams',
            'todayClasses',
            'currentTerm',
            'view',
            'currentDate'
        ));
    }

    /**
     * Show student messages with comprehensive management interface.
     */
    public function messages(Request $request): View
    {
        $user = auth()->user();
        
        // Get search and filter parameters
        $search = $request->get('search');
        $filter = $request->get('filter', 'all'); // all, unread, archived, sent
        $sortBy = $request->get('sort_by', 'updated_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Get conversations the student is part of
        $conversationsQuery = Conversation::whereJsonContains('participants', $user->id)
            ->with(['messages' => function($query) {
                $query->latest()->limit(1);
            }, 'creator']);
        
        // Apply filters
        switch($filter) {
            case 'unread':
                $conversationsQuery->whereHas('messages', function($query) use ($user) {
                    $query->where('sender_id', '!=', $user->id)
                          ->where('is_read', false);
                });
                break;
            case 'archived':
                $conversationsQuery->whereNotNull('archived_at');
                break;
            case 'sent':
                $conversationsQuery->where('created_by', $user->id);
                break;
            default:
                $conversationsQuery->whereNull('archived_at');
        }
        
        // Apply search
        if ($search) {
            $conversationsQuery->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhereHas('messages', function($q) use ($search) {
                          $q->where('content', 'like', "%{$search}%");
                      });
            });
        }
        
        // Apply sorting
        $conversationsQuery->orderBy($sortBy, $sortOrder);
        
        $conversations = $conversationsQuery->paginate(15)->withQueryString();
        
        // Get unread messages count
        $unreadCount = Message::whereHas('conversation', function($conversationQuery) use ($user) {
            $conversationQuery->whereJsonContains('participants', $user->id);
        })
        ->where('sender_id', '!=', $user->id)
        ->where('is_read', false)
        ->count();
        
        // Get communications/announcements
        $communications = Communication::where(function($query) use ($user) {
            $query->where('target_audience', 'all')
                  ->orWhere('target_audience', 'students')
                  ->orWhere(function($q) use ($user) {
                      $q->where('target_audience', 'specific')
                        ->whereJsonContains('target_users', $user->id);
                  });
        })
        ->with(['sender'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
        
        // Get available users for new conversations (teachers and classmates)
        $availableUsers = User::where('id', '!=', $user->id)
            ->where(function($query) use ($user) {
                // Teachers
                $query->whereHas('roles', function($q) {
                    $q->whereIn('name', ['teacher', 'class_teacher', 'subject_teacher']);
                })
                // Or classmates
                ->orWhereHas('student', function($q) use ($user) {
                    $q->where('class_id', $user->student->class_id ?? 0);
                });
            })
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
        
        return view('students.messages', compact(
            'conversations', 
            'unreadCount', 
            'communications', 
            'availableUsers',
            'search',
            'filter',
            'sortBy',
            'sortOrder'
        ));
    }

    /**
     * Show a specific conversation.
     */
    public function showConversation(Conversation $conversation): View
    {
        $user = auth()->user();
        
        // Check if user is participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'Access denied to this conversation.');
        }
        
        // Get messages with pagination
        $messages = $conversation->messages()
            ->with(['sender', 'replyTo.sender', 'messageAttachments'])
            ->orderBy('created_at', 'asc')
            ->paginate(50);
        
        // Mark messages as read
        $conversation->markAsReadForUser($user->id);
        
        return view('students.conversation', compact('conversation', 'messages'));
    }

    /**
     * Create a new conversation.
     */
    public function createConversation(): View
    {
        $user = auth()->user();
        
        // Get available users for conversation
        $availableUsers = User::where('id', '!=', $user->id)
            ->where(function($query) use ($user) {
                // Teachers
                $query->whereHas('roles', function($q) {
                    $q->whereIn('name', ['teacher', 'class_teacher', 'subject_teacher']);
                })
                // Or classmates
                ->orWhereHas('student', function($q) use ($user) {
                    $q->where('class_id', $user->student->class_id ?? 0);
                });
            })
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
        
        return view('students.create-conversation', compact('availableUsers'));
    }

    /**
     * Store a new conversation.
     */
    public function storeConversation(Request $request): RedirectResponse
    {
        $user = auth()->user();
        
        $request->validate([
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id',
            'title' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'priority' => 'nullable|in:low,normal,high,urgent',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Add current user to participants
            $participants = $request->participants;
            if (!in_array($user->id, $participants)) {
                $participants[] = $user->id;
            }
            
            // Create conversation
            $conversation = Conversation::create([
                'school_id' => $user->school_id,
                'title' => $request->title,
                'type' => count($participants) === 2 ? 'direct' : 'group',
                'participants' => $participants,
                'created_by' => $user->id,
                'is_active' => true,
                'last_message_at' => now(),
            ]);
            
            // Create first message
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'content' => $request->message,
                'priority' => $request->priority ?? 'normal',
                'is_read' => false,
            ]);
            
            DB::commit();
            
            return redirect()->route('student.conversation.show', $conversation)
                           ->with('success', 'Conversation started successfully.');
                           
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error creating conversation: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Send a message in a conversation.
     */
    public function sendMessage(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user is participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'Access denied to this conversation.');
        }
        
        $request->validate([
            'message' => 'required|string|max:5000',
            'reply_to' => 'nullable|exists:messages,id',
            'priority' => 'nullable|in:low,normal,high,urgent',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:10240', // 10MB per file
        ]);
        
        DB::beginTransaction();
        
        try {
            // Create message
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'content' => $request->message,
                'reply_to_id' => $request->reply_to,
                'priority' => $request->priority ?? 'normal',
                'is_read' => false,
            ]);
            
            // Handle attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $attachment) {
                    $filename = time() . '_' . $attachment->getClientOriginalName();
                    $path = $attachment->storeAs('message_attachments', $filename, 'public');
                    
                    MessageAttachment::create([
                        'message_id' => $message->id,
                        'filename' => $attachment->getClientOriginalName(),
                        'file_path' => $path,
                        'file_size' => $attachment->getSize(),
                        'mime_type' => $attachment->getMimeType(),
                    ]);
                }
            }
            
            // Update conversation
            $conversation->update(['last_message_at' => now()]);
            
            DB::commit();
            
            return redirect()->route('student.conversation.show', $conversation)
                           ->with('success', 'Message sent successfully.');
                           
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error sending message: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Edit a message.
     */
    public function editMessage(Request $request, Message $message): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user owns the message
        if ($message->sender_id !== $user->id) {
            abort(403, 'You can only edit your own messages.');
        }
        
        // Check if message can be edited
        if (!$message->canBeEdited()) {
            return redirect()->back()
                           ->with('error', 'Message can only be edited within 15 minutes of sending.');
        }
        
        $request->validate([
            'content' => 'required|string|max:5000',
        ]);
        
        $message->update([
            'content' => $request->content,
            'edited_at' => now(),
        ]);
        
        return redirect()->route('student.conversation.show', $message->conversation)
                       ->with('success', 'Message updated successfully.');
    }

    /**
     * Delete a message.
     */
    public function deleteMessage(Message $message): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user owns the message
        if ($message->sender_id !== $user->id) {
            abort(403, 'You can only delete your own messages.');
        }
        
        // Check if message can be deleted
        if (!$message->canBeDeleted()) {
            return redirect()->back()
                           ->with('error', 'Message can only be deleted within 24 hours of sending.');
        }
        
        $conversation = $message->conversation;
        $message->delete();
        
        return redirect()->route('student.conversation.show', $conversation)
                       ->with('success', 'Message deleted successfully.');
    }

    /**
     * Archive a conversation.
     */
    public function archiveConversation(Conversation $conversation): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user is participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'Access denied to this conversation.');
        }
        
        $conversation->archive();
        
        return redirect()->route('student.messages')
                       ->with('success', 'Conversation archived successfully.');
    }

    /**
     * Unarchive a conversation.
     */
    public function unarchiveConversation(Conversation $conversation): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user is participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'Access denied to this conversation.');
        }
        
        $conversation->unarchive();
        
        return redirect()->route('student.messages')
                       ->with('success', 'Conversation restored successfully.');
    }

    /**
     * Mark conversation as read.
     */
    public function markConversationAsRead(Conversation $conversation): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user is participant
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'Access denied to this conversation.');
        }
        
        $conversation->markAsReadForUser($user->id);
        
        return redirect()->back()
                       ->with('success', 'Conversation marked as read.');
    }

    /**
     * Search messages.
     */
    public function searchMessages(Request $request)
    {
        $user = auth()->user();
        $query = $request->get('q');
        
        if (!$query) {
            return response()->json(['results' => []]);
        }
        
        $messages = Message::whereHas('conversation', function($conversationQuery) use ($user) {
            $conversationQuery->whereJsonContains('participants', $user->id);
        })
        ->where('content', 'like', "%{$query}%")
        ->with(['conversation', 'sender'])
        ->orderBy('created_at', 'desc')
        ->limit(20)
        ->get();
        
        $results = $messages->map(function($message) {
            return [
                'id' => $message->id,
                'content' => $message->excerpt,
                'sender' => $message->sender->name,
                'conversation_title' => $message->conversation->title,
                'conversation_id' => $message->conversation->id,
                'created_at' => $message->created_at->diffForHumans(),
            ];
        });
        
        return response()->json(['results' => $results]);
    }
} 
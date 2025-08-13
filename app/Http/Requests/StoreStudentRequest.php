<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only users with appropriate roles can create students
        return $this->user()->can('create-students') || 
               $this->user()->hasAnyRole(['super_admin', 'class_teacher', 'subject_teacher']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Student basic information
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\s\-\'\.]+$/u' // Only letters, spaces, hyphens, apostrophes, and dots
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
            'password_confirmation' => 'required|string|min:8',
            
            // Student specific information
            'admission_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,admission_number',
                'regex:/^[A-Z0-9\-_]+$/' // Only uppercase letters, numbers, hyphens, underscores
            ],
            'class_id' => [
                'required',
                'integer',
                'exists:classes,id'
            ],
            'date_of_birth' => [
                'required',
                'date',
                'before:today',
                'after:' . now()->subYears(25)->toDateString() // Not older than 25 years
            ],
            'admission_date' => [
                'required',
                'date',
                'before_or_equal:today',
                'after:' . now()->subYears(10)->toDateString() // Within last 10 years
            ],
            
            // Optional fields
            'blood_group' => [
                'nullable',
                'string',
                Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])
            ],
            'medical_conditions' => 'nullable|array',
            'medical_conditions.*' => 'string|max:500',
            'emergency_contact' => [
                'required',
                'string',
                'max:20',
                'regex:/^[\+]?[0-9\-\(\)\s]+$/' // Phone number format
            ],
            
            // Parent information
            'parents' => 'nullable|array|max:5', // Maximum 5 parents/guardians
            'parents.*.parent_id' => [
                'required_with:parents',
                'integer',
                'exists:users,id'
            ],
            'parents.*.relationship' => [
                'required_with:parents',
                'string',
                Rule::in(['father', 'mother', 'guardian', 'sibling', 'other'])
            ],
            'parents.*.is_primary_contact' => 'boolean',
            'parents.*.can_pick_up' => 'boolean',
            'parents.*.receives_notifications' => 'boolean',
            'parents.*.financial_responsibility' => 'boolean',
            'parents.*.notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'The name may only contain letters, spaces, hyphens, apostrophes, and dots.',
            'email.regex' => 'Please enter a valid email address.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'admission_number.regex' => 'Admission number may only contain uppercase letters, numbers, hyphens, and underscores.',
            'admission_number.unique' => 'This admission number is already taken.',
            'emergency_contact.regex' => 'Please enter a valid phone number.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'date_of_birth.after' => 'Student cannot be older than 25 years.',
            'admission_date.after' => 'Admission date cannot be more than 10 years ago.',
            'parents.max' => 'You can add a maximum of 5 parents/guardians.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Sanitize and format data
        $this->merge([
            'name' => $this->sanitizeString($this->name),
            'email' => strtolower(trim($this->email)),
            'admission_number' => strtoupper(trim($this->admission_number)),
            'emergency_contact' => $this->sanitizePhoneNumber($this->emergency_contact),
        ]);
    }

    /**
     * Sanitize string input.
     */
    private function sanitizeString(?string $value): ?string
    {
        if (!$value) return null;
        
        return trim(preg_replace('/\s+/', ' ', $value));
    }

    /**
     * Sanitize phone number input.
     */
    private function sanitizePhoneNumber(?string $value): ?string
    {
        if (!$value) return null;
        
        return preg_replace('/[^\+0-9\-\(\)\s]/', '', trim($value));
    }

    /**
     * Get validated data with additional security checks.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        
        // Ensure only one primary contact
        if (isset($validated['parents'])) {
            $primaryCount = 0;
            foreach ($validated['parents'] as &$parent) {
                if ($parent['is_primary_contact'] ?? false) {
                    $primaryCount++;
                    if ($primaryCount > 1) {
                        $parent['is_primary_contact'] = false;
                    }
                }
            }
        }
        
        return $validated;
    }
}

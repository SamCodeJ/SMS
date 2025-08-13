<?php

namespace Tests\Unit\Models;

use App\Models\Student;
use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Grade;
use App\Models\FeePayment;
use App\Models\Attendance;
use Tests\TestCase;
use Tests\Traits\DatabaseTestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class StudentTest extends TestCase
{
    use RefreshDatabase, WithFaker, DatabaseTestTrait;

    public function test_student_can_be_created_with_valid_data(): void
    {
        $school = School::factory()->create();
        $class = SchoolClass::factory()->create(['school_id' => $school->id]);
        
        $studentData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'admission_number' => 'ST001',
            'school_id' => $school->id,
            'class_id' => $class->id,
        ];

        $student = Student::create($studentData);

        $this->assertInstanceOf(Student::class, $student);
        $this->assertEquals($studentData['first_name'], $student->first_name);
        $this->assertEquals($studentData['last_name'], $student->last_name);
        $this->assertEquals($studentData['email'], $student->email);
        $this->assertEquals($studentData['admission_number'], $student->admission_number);
    }

    public function test_student_belongs_to_school(): void
    {
        $school = School::factory()->create();
        $student = Student::factory()->create(['school_id' => $school->id]);

        $this->assertInstanceOf(School::class, $student->school);
        $this->assertEquals($school->id, $student->school->id);
    }

    public function test_student_belongs_to_class(): void
    {
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);

        $this->assertInstanceOf(SchoolClass::class, $student->class);
        $this->assertEquals($class->id, $student->class->id);
    }

    public function test_student_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $student->user);
        $this->assertEquals($user->id, $student->user->id);
    }

    public function test_student_has_many_grades(): void
    {
        $student = Student::factory()->create();
        $grades = Grade::factory()->count(3)->create(['student_id' => $student->id]);

        $this->assertCount(3, $student->grades);
        $this->assertInstanceOf(Grade::class, $student->grades->first());
    }

    public function test_student_has_many_fee_payments(): void
    {
        $student = Student::factory()->create();
        $payments = FeePayment::factory()->count(2)->create(['student_id' => $student->id]);

        $this->assertCount(2, $student->feePayments);
        $this->assertInstanceOf(FeePayment::class, $student->feePayments->first());
    }

    public function test_student_has_many_attendances(): void
    {
        $student = Student::factory()->create();
        $attendances = Attendance::factory()->count(5)->create(['student_id' => $student->id]);

        $this->assertCount(5, $student->attendances);
        $this->assertInstanceOf(Attendance::class, $student->attendances->first());
    }

    public function test_student_full_name_accessor(): void
    {
        $student = Student::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $this->assertEquals('John Doe', $student->full_name);
    }

    public function test_student_age_accessor(): void
    {
        $birthDate = now()->subYears(15)->toDateString();
        $student = Student::factory()->create(['date_of_birth' => $birthDate]);

        $this->assertEquals(15, $student->age);
    }

    public function test_student_admission_number_is_unique(): void
    {
        $admissionNumber = 'ST001';
        
        Student::factory()->create(['admission_number' => $admissionNumber]);
        
        $this->expectException(\Illuminate\Database\QueryException::class);
        Student::factory()->create(['admission_number' => $admissionNumber]);
    }

    public function test_student_can_be_active(): void
    {
        $student = Student::factory()->active()->create();
        $this->assertEquals('active', $student->status);
    }

    public function test_student_can_be_inactive(): void
    {
        $student = Student::factory()->inactive()->create();
        $this->assertEquals('inactive', $student->status);
    }

    public function test_student_can_be_graduated(): void
    {
        $student = Student::factory()->graduated()->create();
        $this->assertEquals('graduated', $student->status);
    }

    public function test_student_can_calculate_gpa(): void
    {
        $student = Student::factory()->create();
        
        // Create grades with different point values
        Grade::factory()->create(['student_id' => $student->id, 'points' => 4.0]);
        Grade::factory()->create(['student_id' => $student->id, 'points' => 3.5]);
        Grade::factory()->create(['student_id' => $student->id, 'points' => 3.0]);

        $expectedGpa = (4.0 + 3.5 + 3.0) / 3;
        $this->assertEquals($expectedGpa, $student->calculateGpa());
    }

    public function test_student_can_calculate_attendance_rate(): void
    {
        $student = Student::factory()->create();
        
        // Create attendance records
        Attendance::factory()->count(8)->present()->create(['student_id' => $student->id]);
        Attendance::factory()->count(2)->absent()->create(['student_id' => $student->id]);

        $expectedRate = (8 / 10) * 100; // 80%
        $this->assertEquals($expectedRate, $student->calculateAttendanceRate());
    }

    public function test_student_can_get_outstanding_fees(): void
    {
        $student = Student::factory()->create();
        
        // Create fee payments with different statuses
        FeePayment::factory()->paid()->create(['student_id' => $student->id, 'amount' => 1000]);
        FeePayment::factory()->pending()->create(['student_id' => $student->id, 'amount' => 500]);
        FeePayment::factory()->overdue()->create(['student_id' => $student->id, 'amount' => 300]);

        $outstandingFees = $student->getOutstandingFees();
        $this->assertEquals(800, $outstandingFees); // 500 + 300
    }

    public function test_student_can_get_current_subjects(): void
    {
        $student = Student::factory()->create();
        $class = $student->class;
        
        // Assuming class has subjects through a relationship
        $this->assertNotNull($student->getCurrentSubjects());
    }

    public function test_student_gender_validation(): void
    {
        $validGenders = ['male', 'female', 'other'];
        
        foreach ($validGenders as $gender) {
            $student = Student::factory()->create(['gender' => $gender]);
            $this->assertEquals($gender, $student->gender);
        }
    }

    public function test_student_can_be_filtered_by_school(): void
    {
        $school1 = School::factory()->create();
        $school2 = School::factory()->create();
        
        $students1 = Student::factory()->count(3)->create(['school_id' => $school1->id]);
        $students2 = Student::factory()->count(2)->create(['school_id' => $school2->id]);

        $filteredStudents = Student::where('school_id', $school1->id)->get();
        $this->assertCount(3, $filteredStudents);
    }

    public function test_student_can_be_filtered_by_class(): void
    {
        $class1 = SchoolClass::factory()->create();
        $class2 = SchoolClass::factory()->create();
        
        $students1 = Student::factory()->count(2)->create(['class_id' => $class1->id]);
        $students2 = Student::factory()->count(3)->create(['class_id' => $class2->id]);

        $filteredStudents = Student::where('class_id', $class1->id)->get();
        $this->assertCount(2, $filteredStudents);
    }

    public function test_student_can_be_filtered_by_status(): void
    {
        $activeStudents = Student::factory()->count(3)->active()->create();
        $inactiveStudents = Student::factory()->count(2)->inactive()->create();

        $filteredStudents = Student::where('status', 'active')->get();
        $this->assertCount(3, $filteredStudents);
    }

    public function test_student_timestamps_are_set(): void
    {
        $student = Student::factory()->create();

        $this->assertNotNull($student->created_at);
        $this->assertNotNull($student->updated_at);
    }

    public function test_student_can_have_guardian_information(): void
    {
        $student = Student::factory()->create([
            'guardian_name' => 'Jane Doe',
            'guardian_phone' => '1234567890',
            'guardian_email' => 'jane.doe@example.com',
        ]);

        $this->assertEquals('Jane Doe', $student->guardian_name);
        $this->assertEquals('1234567890', $student->guardian_phone);
        $this->assertEquals('jane.doe@example.com', $student->guardian_email);
    }

    public function test_student_can_have_emergency_contact(): void
    {
        $student = Student::factory()->create([
            'emergency_contact' => '0987654321',
        ]);

        $this->assertEquals('0987654321', $student->emergency_contact);
    }

    public function test_student_can_have_blood_group(): void
    {
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        
        foreach ($bloodGroups as $bloodGroup) {
            $student = Student::factory()->create(['blood_group' => $bloodGroup]);
            $this->assertEquals($bloodGroup, $student->blood_group);
        }
    }
} 
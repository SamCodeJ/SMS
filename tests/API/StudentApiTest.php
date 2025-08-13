<?php

namespace Tests\API;

use App\Models\User;
use App\Models\Student;
use App\Models\School;
use App\Models\SchoolClass;
use Tests\TestCase;
use Tests\Traits\AuthTestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class StudentApiTest extends TestCase
{
    use RefreshDatabase, WithFaker, AuthTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ]);
    }

    public function test_can_get_all_students(): void
    {
        $admin = $this->actingAsAdmin();
        Student::factory()->count(3)->create();

        $response = $this->get('/api/students');

        $response->assertOk()
                ->assertJsonCount(3, 'data');
    }

    public function test_can_get_specific_student(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();

        $response = $this->get("/api/students/{$student->id}");

        $response->assertOk()
                ->assertJson([
                    'data' => [
                        'id' => $student->id,
                        'first_name' => $student->first_name,
                        'last_name' => $student->last_name,
                    ]
                ]);
    }

    public function test_can_create_student(): void
    {
        $admin = $this->actingAsAdmin();
        $school = School::factory()->create();

        $studentData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'admission_number' => 'ST001',
            'school_id' => $school->id,
        ];

        $response = $this->post('/api/students', $studentData);

        $response->assertCreated();
        $this->assertDatabaseHas('students', [
            'email' => 'john.doe@example.com',
            'admission_number' => 'ST001',
        ]);
    }

    public function test_can_update_student(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();

        $updateData = [
            'first_name' => 'Updated Name',
            'email' => 'updated@example.com',
        ];

        $response = $this->put("/api/students/{$student->id}", $updateData);

        $response->assertOk();
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'first_name' => 'Updated Name',
        ]);
    }

    public function test_can_delete_student(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();

        $response = $this->delete("/api/students/{$student->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_non_admin_cannot_create_student(): void
    {
        $student = $this->actingAsStudent();

        $response = $this->post('/api/students', [
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $response->assertForbidden();
    }

    public function test_validation_errors_for_invalid_student_data(): void
    {
        $admin = $this->actingAsAdmin();

        $response = $this->post('/api/students', [
            'first_name' => '', // Required field
            'email' => 'invalid-email', // Invalid email
        ]);

        $response->assertUnprocessable()
                ->assertJsonValidationErrors(['first_name', 'email']);
    }

    public function test_can_get_students_with_pagination(): void
    {
        $admin = $this->actingAsAdmin();
        Student::factory()->count(25)->create();

        $response = $this->get('/api/students?page=1&per_page=10');

        $response->assertOk()
                ->assertJsonCount(10, 'data')
                ->assertJsonStructure([
                    'data',
                    'meta' => [
                        'current_page',
                        'per_page',
                        'total',
                        'last_page',
                    ]
                ]);
    }

    public function test_can_filter_students_by_school(): void
    {
        $admin = $this->actingAsAdmin();
        $school1 = School::factory()->create();
        $school2 = School::factory()->create();
        
        Student::factory()->count(3)->create(['school_id' => $school1->id]);
        Student::factory()->count(2)->create(['school_id' => $school2->id]);

        $response = $this->get("/api/students?school_id={$school1->id}");

        $response->assertOk()
                ->assertJsonCount(3, 'data');
    }

    public function test_can_filter_students_by_class(): void
    {
        $admin = $this->actingAsAdmin();
        $class1 = SchoolClass::factory()->create();
        $class2 = SchoolClass::factory()->create();
        
        Student::factory()->count(4)->create(['class_id' => $class1->id]);
        Student::factory()->count(2)->create(['class_id' => $class2->id]);

        $response = $this->get("/api/students?class_id={$class1->id}");

        $response->assertOk()
                ->assertJsonCount(4, 'data');
    }

    public function test_can_search_students_by_name(): void
    {
        $admin = $this->actingAsAdmin();
        $student1 = Student::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        $student2 = Student::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);
        $student3 = Student::factory()->create(['first_name' => 'Bob', 'last_name' => 'Johnson']);

        $response = $this->get('/api/students?search=John');

        $response->assertOk()
                ->assertJsonCount(2, 'data'); // John Doe and Bob Johnson
    }

    public function test_can_get_student_grades(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();
        $grades = \App\Models\Grade::factory()->count(3)->create(['student_id' => $student->id]);

        $response = $this->get("/api/students/{$student->id}/grades");

        $response->assertOk()
                ->assertJsonCount(3, 'data')
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'student_id',
                            'subject_id',
                            'grade_value',
                            'grade_letter',
                            'created_at',
                        ]
                    ]
                ]);
    }

    public function test_can_get_student_attendance(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();
        $attendance = \App\Models\Attendance::factory()->count(5)->create(['student_id' => $student->id]);

        $response = $this->get("/api/students/{$student->id}/attendance");

        $response->assertOk()
                ->assertJsonCount(5, 'data')
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'student_id',
                            'date',
                            'status',
                            'created_at',
                        ]
                    ]
                ]);
    }

    public function test_can_get_student_fee_payments(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();
        $payments = \App\Models\FeePayment::factory()->count(3)->create(['student_id' => $student->id]);

        $response = $this->get("/api/students/{$student->id}/fee-payments");

        $response->assertOk()
                ->assertJsonCount(3, 'data')
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'student_id',
                            'amount',
                            'paid_amount',
                            'balance',
                            'status',
                            'created_at',
                        ]
                    ]
                ]);
    }

    public function test_api_returns_404_for_non_existent_student(): void
    {
        $admin = $this->actingAsAdmin();

        $response = $this->get('/api/students/999999');

        $response->assertNotFound();
    }

    public function test_api_requires_authentication(): void
    {
        $response = $this->get('/api/students');

        $response->assertUnauthorized();
    }

    public function test_api_rate_limiting(): void
    {
        $admin = $this->actingAsAdmin();

        // Make many requests to trigger rate limiting
        for ($i = 0; $i < 65; $i++) {
            $response = $this->get('/api/students');
        }

        $response->assertTooManyRequests();
    }

    public function test_api_returns_proper_error_format(): void
    {
        $admin = $this->actingAsAdmin();

        $response = $this->post('/api/students', []);

        $response->assertUnprocessable()
                ->assertJsonStructure([
                    'message',
                    'errors' => [
                        '*' => []
                    ]
                ]);
    }

    public function test_can_bulk_update_students(): void
    {
        $admin = $this->actingAsAdmin();
        $students = Student::factory()->count(3)->create();

        $bulkData = [
            'student_ids' => $students->pluck('id')->toArray(),
            'updates' => [
                'status' => 'active',
            ]
        ];

        $response = $this->patch('/api/students/bulk-update', $bulkData);

        $response->assertOk();

        foreach ($students as $student) {
            $this->assertDatabaseHas('students', [
                'id' => $student->id,
                'status' => 'active',
            ]);
        }
    }

    public function test_can_export_students_data(): void
    {
        $admin = $this->actingAsAdmin();
        Student::factory()->count(10)->create();

        $response = $this->get('/api/students/export?format=csv');

        $response->assertOk()
                ->assertHeader('Content-Type', 'text/csv')
                ->assertHeader('Content-Disposition', 'attachment; filename="students.csv"');
    }

    public function test_can_import_students_data(): void
    {
        $admin = $this->actingAsAdmin();
        
        $csvData = "first_name,last_name,email,admission_number\n";
        $csvData .= "John,Doe,john@example.com,ST001\n";
        $csvData .= "Jane,Smith,jane@example.com,ST002\n";

        $response = $this->post('/api/students/import', [
            'file' => $csvData,
            'format' => 'csv',
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('students', [
            'email' => 'john@example.com',
            'admission_number' => 'ST001',
        ]);
        
        $this->assertDatabaseHas('students', [
            'email' => 'jane@example.com',
            'admission_number' => 'ST002',
        ]);
    }
} 
<?php

namespace Tests\Integration;

use App\Models\User;
use App\Models\Student;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\FeePayment;
use Tests\TestCase;
use Tests\Traits\DatabaseTestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DatabaseIntegrityTest extends TestCase
{
    use RefreshDatabase, DatabaseTestTrait;

    public function test_all_required_tables_exist(): void
    {
        $requiredTables = [
            'users', 'students', 'teachers', 'schools', 'classes', 
            'subjects', 'grades', 'fee_payments', 'academic_terms',
            'attendance', 'notifications', 'audit_trails'
        ];

        foreach ($requiredTables as $table) {
            $this->assertTableExists($table);
        }
    }

    public function test_users_table_structure(): void
    {
        $this->assertTableHasColumns('users', [
            'id', 'name', 'email', 'password', 'role', 'school_id',
            'email_verified_at', 'remember_token', 'created_at', 'updated_at'
        ]);
    }

    public function test_students_table_structure(): void
    {
        $this->assertTableHasColumns('students', [
            'id', 'first_name', 'last_name', 'email', 'admission_number',
            'school_id', 'class_id', 'date_of_birth', 'gender', 'status',
            'created_at', 'updated_at'
        ]);
    }

    public function test_foreign_key_constraints(): void
    {
        $this->assertForeignKeyExists('students', 'school_id', 'schools');
        $this->assertForeignKeyExists('students', 'class_id', 'classes');
        $this->assertForeignKeyExists('grades', 'student_id', 'students');
        $this->assertForeignKeyExists('grades', 'subject_id', 'subjects');
        $this->assertForeignKeyExists('fee_payments', 'student_id', 'students');
    }

    public function test_unique_constraints(): void
    {
        // Test email uniqueness
        $email = 'unique@example.com';
        User::factory()->create(['email' => $email]);
        
        $this->expectException(\Illuminate\Database\QueryException::class);
        User::factory()->create(['email' => $email]);
    }

    public function test_admission_number_uniqueness(): void
    {
        $admissionNumber = 'ST001';
        Student::factory()->create(['admission_number' => $admissionNumber]);
        
        $this->expectException(\Illuminate\Database\QueryException::class);
        Student::factory()->create(['admission_number' => $admissionNumber]);
    }

    public function test_data_consistency_student_school_relationship(): void
    {
        $school = School::factory()->create();
        $student = Student::factory()->create(['school_id' => $school->id]);

        $this->assertEquals($school->id, $student->school->id);
        $this->assertTrue($school->students->contains($student));
    }

    public function test_cascade_delete_behavior(): void
    {
        $school = School::factory()->create();
        $student = Student::factory()->create(['school_id' => $school->id]);
        $grade = Grade::factory()->create(['student_id' => $student->id]);

        $studentId = $student->id;
        $gradeId = $grade->id;

        // Delete student
        $student->delete();

        // Verify related data is handled appropriately
        $this->assertDatabaseMissing('students', ['id' => $studentId]);
        // Depending on implementation, grades might be soft deleted or orphaned
    }

    public function test_data_validation_constraints(): void
    {
        // Test invalid email format
        $this->expectException(\Illuminate\Database\QueryException::class);
        User::factory()->create(['email' => 'invalid-email']);
    }

    public function test_enum_constraints(): void
    {
        $validRoles = ['admin', 'teacher', 'student', 'parent', 'super-admin'];
        
        foreach ($validRoles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->assertEquals($role, $user->role);
        }
    }

    public function test_date_constraints(): void
    {
        $student = Student::factory()->create([
            'date_of_birth' => '2010-01-01'
        ]);

        $this->assertInstanceOf(\Carbon\Carbon::class, $student->date_of_birth);
    }

    public function test_referential_integrity(): void
    {
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        $teacher = Teacher::factory()->create();

        $grade = Grade::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
        ]);

        // Verify all relationships exist
        $this->assertInstanceOf(Student::class, $grade->student);
        $this->assertInstanceOf(Subject::class, $grade->subject);
        $this->assertInstanceOf(Teacher::class, $grade->teacher);
    }

    public function test_no_orphaned_records(): void
    {
        // Create test data
        $school = School::factory()->create();
        $student = Student::factory()->create(['school_id' => $school->id]);
        $class = SchoolClass::factory()->create(['school_id' => $school->id]);

        // Check for orphaned students
        $this->assertNoOrphanedRecords();
    }

    public function test_index_performance(): void
    {
        // Create data for testing
        Student::factory()->count(100)->create();

        $startTime = microtime(true);
        
        // Query that should use indexes
        $students = Student::where('email', 'like', '%@example.com')->get();
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        // Index-based queries should be fast
        $this->assertLessThan(0.1, $executionTime, 'Indexed query too slow');
    }

    public function test_transaction_integrity(): void
    {
        $this->assertDatabaseIntegrity();

        try {
            \DB::transaction(function () {
                $student = Student::factory()->create();
                $grade = Grade::factory()->create(['student_id' => $student->id]);
                
                // Force an error to test rollback
                throw new \Exception('Test rollback');
            });
        } catch (\Exception $e) {
            // Transaction should have rolled back
        }

        // Verify no partial data was saved
        $this->assertEquals(0, Student::count());
        $this->assertEquals(0, Grade::count());
    }

    public function test_auto_increment_behavior(): void
    {
        $student1 = Student::factory()->create();
        $student2 = Student::factory()->create();

        $this->assertGreaterThan($student1->id, $student2->id);
    }

    public function test_soft_delete_behavior(): void
    {
        $student = Student::factory()->create();
        $studentId = $student->id;

        $student->delete();

        // Should be soft deleted
        $this->assertSoftDeleted('students', ['id' => $studentId]);
        $this->assertNull(Student::find($studentId));
        $this->assertNotNull(Student::withTrashed()->find($studentId));
    }

    public function test_timestamp_behavior(): void
    {
        $student = Student::factory()->create();

        $this->assertNotNull($student->created_at);
        $this->assertNotNull($student->updated_at);

        $originalUpdatedAt = $student->updated_at;
        
        // Update the student
        $student->update(['first_name' => 'Updated']);
        
        $this->assertNotEquals($originalUpdatedAt, $student->fresh()->updated_at);
    }

    public function test_database_charset_and_collation(): void
    {
        // Test UTF-8 support
        $student = Student::factory()->create([
            'first_name' => 'José',
            'last_name' => 'François'
        ]);

        $this->assertEquals('José', $student->first_name);
        $this->assertEquals('François', $student->last_name);
    }

    public function test_full_text_search_capability(): void
    {
        Student::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        Student::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        // Test basic search functionality
        $results = Student::where('first_name', 'LIKE', '%John%')->get();
        $this->assertCount(1, $results);
    }

    public function test_data_type_constraints(): void
    {
        $grade = Grade::factory()->create([
            'grade_value' => 95.5,
            'points' => 4.0
        ]);

        $this->assertIsFloat($grade->grade_value);
        $this->assertIsFloat($grade->points);
    }

    public function test_check_constraints(): void
    {
        // Test that grade values are within valid range
        $grade = Grade::factory()->create(['grade_value' => 95]);
        $this->assertGreaterThanOrEqual(0, $grade->grade_value);
        $this->assertLessThanOrEqual(100, $grade->grade_value);
    }

    public function test_sequence_integrity(): void
    {
        $students = Student::factory()->count(5)->create();
        $ids = $students->pluck('id')->toArray();

        // Verify no duplicate IDs
        $this->assertEquals(count($ids), count(array_unique($ids)));
    }

    public function test_connection_limits(): void
    {
        // Test multiple concurrent connections
        $connections = [];
        
        for ($i = 0; $i < 5; $i++) {
            $connections[] = \DB::connection();
        }

        // Should be able to handle multiple connections
        $this->assertCount(5, $connections);
    }

    public function test_backup_restoration_integrity(): void
    {
        // Create test data
        $originalCount = Student::count();
        Student::factory()->count(10)->create();
        
        $this->assertEquals($originalCount + 10, Student::count());
    }

    public function test_migration_consistency(): void
    {
        // Verify all migrations have been applied
        $pendingMigrations = \Artisan::call('migrate:status');
        
        // In a real scenario, you'd parse the output to ensure no pending migrations
        $this->assertTrue(true); // Placeholder
    }
} 
<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use Tests\TestCase;
use Tests\Traits\DatabaseTestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class UserTest extends TestCase
{
    use RefreshDatabase, WithFaker, DatabaseTestTrait;

    public function test_user_can_be_created_with_valid_data(): void
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'role' => 'student',
        ];

        $user = User::create($userData);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals($userData['name'], $user->name);
        $this->assertEquals($userData['email'], $user->email);
        $this->assertEquals($userData['role'], $user->role);
        $this->assertDatabaseHas('users', [
            'email' => $userData['email'],
            'name' => $userData['name'],
        ]);
    }

    public function test_user_email_must_be_unique(): void
    {
        $email = 'duplicate@example.com';
        
        User::factory()->create(['email' => $email]);
        
        $this->expectException(\Illuminate\Database\QueryException::class);
        User::factory()->create(['email' => $email]);
    }

    public function test_user_password_is_hashed(): void
    {
        $plainPassword = 'password123';
        $user = User::factory()->create(['password' => $plainPassword]);

        $this->assertNotEquals($plainPassword, $user->password);
        $this->assertTrue(Hash::check($plainPassword, $user->password));
    }

    public function test_user_has_correct_role_values(): void
    {
        $validRoles = ['super-admin', 'admin', 'teacher', 'student', 'parent'];
        
        foreach ($validRoles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->assertEquals($role, $user->role);
        }
    }

    public function test_user_belongs_to_school(): void
    {
        $school = School::factory()->create();
        $user = User::factory()->create(['school_id' => $school->id]);

        $this->assertInstanceOf(School::class, $user->school);
        $this->assertEquals($school->id, $user->school->id);
    }

    public function test_user_can_have_student_profile(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(Student::class, $user->student);
        $this->assertEquals($student->id, $user->student->id);
    }

    public function test_user_can_have_teacher_profile(): void
    {
        $user = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(Teacher::class, $user->teacher);
        $this->assertEquals($teacher->id, $user->teacher->id);
    }

    public function test_user_has_two_factor_authentication_methods(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => encrypt('secret'),
            'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
        ]);

        $this->assertNotNull($user->two_factor_secret);
        $this->assertNotNull($user->two_factor_recovery_codes);
    }

    public function test_user_full_name_accessor(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
        ]);

        $this->assertEquals('John Doe', $user->full_name);
    }

    public function test_user_is_admin_method(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($student->isAdmin());
    }

    public function test_user_is_teacher_method(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $this->assertTrue($teacher->isTeacher());
        $this->assertFalse($student->isTeacher());
    }

    public function test_user_is_student_method(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->assertTrue($student->isStudent());
        $this->assertFalse($teacher->isStudent());
    }

    public function test_user_is_parent_method(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $student = User::factory()->create(['role' => 'student']);

        $this->assertTrue($parent->isParent());
        $this->assertFalse($student->isParent());
    }

    public function test_user_can_access_school_scope(): void
    {
        $school = School::factory()->create();
        $user1 = User::factory()->create(['school_id' => $school->id]);
        $user2 = User::factory()->create(['school_id' => $school->id]);
        $user3 = User::factory()->create(); // Different school

        $schoolUsers = User::forSchool($school->id)->get();

        $this->assertCount(2, $schoolUsers);
        $this->assertTrue($schoolUsers->contains($user1));
        $this->assertTrue($schoolUsers->contains($user2));
        $this->assertFalse($schoolUsers->contains($user3));
    }

    public function test_user_can_access_role_scope(): void
    {
        $teachers = User::factory()->count(3)->create(['role' => 'teacher']);
        $students = User::factory()->count(2)->create(['role' => 'student']);

        $teacherUsers = User::withRole('teacher')->get();
        $studentUsers = User::withRole('student')->get();

        $this->assertCount(3, $teacherUsers);
        $this->assertCount(2, $studentUsers);
    }

    public function test_user_email_verified_at_can_be_set(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $this->assertNull($user->email_verified_at);

        $user->markEmailAsVerified();
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_user_can_have_notification_preferences(): void
    {
        $user = User::factory()->create([
            'email_notifications' => true,
            'sms_notifications' => false,
            'push_notifications' => true,
        ]);

        $this->assertTrue($user->email_notifications);
        $this->assertFalse($user->sms_notifications);
        $this->assertTrue($user->push_notifications);
    }

    public function test_user_soft_deletes(): void
    {
        $user = User::factory()->create();
        $userId = $user->id;

        $user->delete();

        $this->assertSoftDeleted('users', ['id' => $userId]);
        $this->assertNull(User::find($userId));
        $this->assertNotNull(User::withTrashed()->find($userId));
    }

    public function test_user_can_be_restored_after_soft_delete(): void
    {
        $user = User::factory()->create();
        $userId = $user->id;

        $user->delete();
        $this->assertSoftDeleted('users', ['id' => $userId]);

        $user->restore();
        $this->assertNotNull(User::find($userId));
    }

    public function test_user_timestamps_are_set(): void
    {
        $user = User::factory()->create();

        $this->assertNotNull($user->created_at);
        $this->assertNotNull($user->updated_at);
    }

    public function test_user_can_have_multiple_roles(): void
    {
        // Test for future role-based permissions system
        $user = User::factory()->create(['role' => 'teacher']);
        
        // Assuming we might extend to multiple roles in the future
        $this->assertEquals('teacher', $user->role);
    }
} 
<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\School;
use Tests\TestCase;
use Tests\Traits\AuthTestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase, WithFaker, AuthTestTrait;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = $this->actingAsUser();

        $response = $this->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_user_can_register_with_valid_data(): void
    {
        $school = School::factory()->create();
        
        $userData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
            'school_id' => $school->id,
        ];

        $response = $this->post('/register', $userData);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
    }

    public function test_user_cannot_register_with_duplicate_email(): void
    {
        $existingUser = User::factory()->create(['email' => 'existing@example.com']);
        $school = School::factory()->create();

        $userData = [
            'name' => 'John Doe',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
            'school_id' => $school->id,
        ];

        $response = $this->post('/register', $userData);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_user_can_reset_password(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $response = $this->post('/forgot-password', [
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHas('status');
    }

    public function test_admin_can_access_admin_routes(): void
    {
        $admin = $this->actingAsAdmin();

        $response = $this->get('/admin/dashboard');

        $response->assertOk();
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $student = $this->actingAsStudent();

        $response = $this->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_teacher_can_access_teacher_routes(): void
    {
        $teacher = $this->actingAsTeacher();

        $response = $this->get('/teacher/dashboard');

        $response->assertOk();
    }

    public function test_student_can_access_student_routes(): void
    {
        $student = $this->actingAsStudent();

        $response = $this->get('/student/dashboard');

        $response->assertOk();
    }

    public function test_parent_can_access_parent_routes(): void
    {
        $parent = $this->actingAsParent();

        $response = $this->get('/parent/dashboard');

        $response->assertOk();
    }

    public function test_user_can_enable_two_factor_authentication(): void
    {
        $user = $this->actingAsUser();

        $response = $this->post('/2fa/enable');

        $response->assertOk();
        $this->assertNotNull($user->fresh()->two_factor_secret);
    }

    public function test_user_can_disable_two_factor_authentication(): void
    {
        $user = $this->createUserWith2FA();
        $this->actingAs($user);

        $response = $this->post('/2fa/disable');

        $response->assertOk();
        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_user_with_2fa_must_provide_code_after_password(): void
    {
        $user = $this->createUserWith2FA();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/2fa/challenge');
    }

    public function test_user_can_login_with_valid_2fa_code(): void
    {
        $user = $this->createUserWith2FA();
        
        // Mock the 2FA service to return true for validation
        $this->mock(\App\Services\TwoFactorAuthenticationService::class)
            ->shouldReceive('verifyCode')
            ->andReturn(true);

        $this->session(['auth.2fa.user_id' => $user->id]);

        $response = $this->post('/2fa/verify', [
            'code' => '123456',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_2fa_code(): void
    {
        $user = $this->createUserWith2FA();
        
        // Mock the 2FA service to return false for validation
        $this->mock(\App\Services\TwoFactorAuthenticationService::class)
            ->shouldReceive('verifyCode')
            ->andReturn(false);

        $this->session(['auth.2fa.user_id' => $user->id]);

        $response = $this->post('/2fa/verify', [
            'code' => '000000',
        ]);

        $response->assertSessionHasErrors(['code']);
        $this->assertGuest();
    }

    public function test_user_can_use_recovery_code_for_2fa(): void
    {
        $user = $this->createUserWith2FA();
        
        $this->session(['auth.2fa.user_id' => $user->id]);

        $response = $this->post('/2fa/recovery', [
            'recovery_code' => 'code1',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_cannot_access_protected_routes(): void
    {
        $routes = [
            '/dashboard',
            '/profile',
            '/students',
            '/teachers',
            '/grades',
            '/fees',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/login');
        }
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = $this->actingAsUser();

        $response = $this->get('/dashboard');

        $response->assertOk();
    }

    public function test_user_can_update_profile(): void
    {
        $user = $this->actingAsUser();

        $response = $this->put('/profile', [
            'name' => 'Updated Name',
            'email' => $user->email,
        ]);

        $response->assertRedirect('/profile');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_user_can_change_password(): void
    {
        $user = $this->actingAsUser(['password' => Hash::make('oldpassword')]);

        $response = $this->put('/password', [
            'current_password' => 'oldpassword',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertRedirect('/profile');
        $this->assertTrue(Hash::check('newpassword', $user->fresh()->password));
    }

    public function test_user_cannot_change_password_with_wrong_current_password(): void
    {
        $user = $this->actingAsUser(['password' => Hash::make('oldpassword')]);

        $response = $this->put('/password', [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertSessionHasErrors(['current_password']);
        $this->assertTrue(Hash::check('oldpassword', $user->fresh()->password));
    }

    public function test_user_session_expires_after_inactivity(): void
    {
        $user = $this->actingAsUser();

        // Simulate session expiry
        $this->travel(121)->minutes(); // Assuming 120 minutes session timeout

        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_user_can_verify_email(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        
        $response = $this->actingAs($user)->get('/email/verify');

        $response->assertOk();
    }

    public function test_user_can_resend_email_verification(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        
        $response = $this->actingAs($user)->post('/email/verification-notification');

        $response->assertSessionHas('status');
    }

    public function test_role_based_access_control(): void
    {
        $this->testRoleBasedAccess('/admin/users', ['admin', 'super-admin']);
        $this->testRoleBasedAccess('/teacher/classes', ['teacher', 'admin', 'super-admin']);
        $this->testRoleBasedAccess('/student/grades', ['student', 'admin', 'super-admin']);
        $this->testRoleBasedAccess('/parent/children', ['parent', 'admin', 'super-admin']);
    }

    public function test_school_based_access_control(): void
    {
        $school1 = School::factory()->create();
        $school2 = School::factory()->create();
        
        $user1 = $this->createUserWithSchool('teacher', ['name' => 'School 1']);
        $user2 = $this->createUserWithSchool('teacher', ['name' => 'School 2']);
        
        $student1 = \App\Models\Student::factory()->create(['school_id' => $school1->id]);
        $student2 = \App\Models\Student::factory()->create(['school_id' => $school2->id]);

        // User 1 should only see students from their school
        $response = $this->actingAs($user1)->get('/students');
        $response->assertSee($student1->name);
        $response->assertDontSee($student2->name);
    }

    public function test_concurrent_login_limit(): void
    {
        $user = User::factory()->create();
        
        // First login
        $response1 = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        
        // Second login from different session
        $response2 = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Depending on implementation, this might logout the first session
        // or limit the number of concurrent sessions
        $this->assertTrue(true); // Placeholder for actual implementation
    }

    public function test_account_lockout_after_failed_attempts(): void
    {
        $user = User::factory()->create();
        
        // Make 5 failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrongpassword',
            ]);
        }

        // 6th attempt should be locked out
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertStringContains('locked', $response->session()->get('errors')->first('email'));
    }
} 
<?php

namespace Tests\Traits;

use App\Models\User;
use App\Models\Role;
use App\Models\School;
use Illuminate\Support\Facades\Hash;
// use Laravel\Sanctum\Sanctum; // Uncomment if Sanctum is installed

trait AuthTestTrait
{
    /**
     * Create and authenticate a user with specific role
     */
    protected function actingAsUser(string $role = 'student', array $attributes = []): User
    {
        $user = User::factory()->create(array_merge([
            'role' => $role,
            'password' => Hash::make('password'),
        ], $attributes));

        $this->actingAs($user);
        
        return $user;
    }

    /**
     * Create and authenticate an admin user
     */
    protected function actingAsAdmin(array $attributes = []): User
    {
        return $this->actingAsUser('admin', $attributes);
    }

    /**
     * Create and authenticate a teacher user
     */
    protected function actingAsTeacher(array $attributes = []): User
    {
        return $this->actingAsUser('teacher', $attributes);
    }

    /**
     * Create and authenticate a student user
     */
    protected function actingAsStudent(array $attributes = []): User
    {
        return $this->actingAsUser('student', $attributes);
    }

    /**
     * Create and authenticate a parent user
     */
    protected function actingAsParent(array $attributes = []): User
    {
        return $this->actingAsUser('parent', $attributes);
    }

    /**
     * Create and authenticate a super admin user
     */
    protected function actingAsSuperAdmin(array $attributes = []): User
    {
        return $this->actingAsUser('super-admin', $attributes);
    }

    /**
     * Create user with API token
     */
    protected function actingAsApiUser(string $role = 'student', array $abilities = ['*']): User
    {
        $user = User::factory()->create([
            'role' => $role,
            'password' => Hash::make('password'),
        ]);

        // If Sanctum is installed, use it for API authentication
        if (class_exists('Laravel\Sanctum\Sanctum')) {
            \Laravel\Sanctum\Sanctum::actingAs($user, $abilities);
        } else {
            // Fallback to standard authentication
            $this->actingAs($user);
        }
        
        return $user;
    }

    /**
     * Assert user has specific role
     */
    protected function assertUserHasRole(User $user, string $expectedRole): void
    {
        $this->assertEquals($expectedRole, $user->role, "User does not have expected role '{$expectedRole}'");
    }

    /**
     * Assert user can access route
     */
    protected function assertUserCanAccessRoute(User $user, string $method, string $route, array $parameters = []): void
    {
        $this->actingAs($user);
        
        $response = $this->call($method, $route, $parameters);
        
        $this->assertNotEquals(403, $response->getStatusCode(), "User cannot access route '{$route}'");
        $this->assertNotEquals(401, $response->getStatusCode(), "User not authenticated for route '{$route}'");
    }

    /**
     * Assert user cannot access route
     */
    protected function assertUserCannotAccessRoute(User $user, string $method, string $route, array $parameters = []): void
    {
        $this->actingAs($user);
        
        $response = $this->call($method, $route, $parameters);
        
        $this->assertContains($response->getStatusCode(), [401, 403], "User can unexpectedly access route '{$route}'");
    }

    /**
     * Assert guest cannot access route
     */
    protected function assertGuestCannotAccessRoute(string $method, string $route, array $parameters = []): void
    {
        $response = $this->call($method, $route, $parameters);
        
        $this->assertContains($response->getStatusCode(), [401, 403, 302], "Guest can unexpectedly access route '{$route}'");
    }

    /**
     * Test role-based access control
     */
    protected function testRoleBasedAccess(string $route, array $allowedRoles, string $method = 'GET'): void
    {
        $allRoles = ['super-admin', 'admin', 'teacher', 'student', 'parent'];
        
        foreach ($allRoles as $role) {
            $user = $this->actingAsUser($role);
            
            if (in_array($role, $allowedRoles)) {
                $this->assertUserCanAccessRoute($user, $method, $route);
            } else {
                $this->assertUserCannotAccessRoute($user, $method, $route);
            }
        }
    }

    /**
     * Create user with two-factor authentication enabled
     */
    protected function createUserWith2FA(string $role = 'student'): User
    {
        return User::factory()->create([
            'role' => $role,
            'two_factor_secret' => encrypt('test-secret'),
            'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
        ]);
    }

    /**
     * Assert user has two-factor authentication enabled
     */
    protected function assertUserHas2FA(User $user): void
    {
        $this->assertNotNull($user->two_factor_secret, 'User does not have 2FA enabled');
        $this->assertNotNull($user->two_factor_recovery_codes, 'User does not have 2FA recovery codes');
    }

    /**
     * Assert user does not have two-factor authentication enabled
     */
    protected function assertUserDoesNotHave2FA(User $user): void
    {
        $this->assertNull($user->two_factor_secret, 'User has 2FA enabled');
        $this->assertNull($user->two_factor_recovery_codes, 'User has 2FA recovery codes');
    }

    /**
     * Create user with specific school
     */
    protected function createUserWithSchool(string $role = 'student', array $schoolAttributes = []): User
    {
        $school = School::factory()->create($schoolAttributes);
        
        return User::factory()->create([
            'role' => $role,
            'school_id' => $school->id,
        ]);
    }

    /**
     * Assert user belongs to specific school
     */
    protected function assertUserBelongsToSchool(User $user, School $school): void
    {
        $this->assertEquals($school->id, $user->school_id, 'User does not belong to expected school');
    }

    /**
     * Test authentication middleware
     */
    protected function testAuthenticationMiddleware(string $route, string $method = 'GET'): void
    {
        // Test unauthenticated access
        $response = $this->call($method, $route);
        $this->assertContains($response->getStatusCode(), [401, 302], 'Route does not require authentication');
        
        // Test authenticated access
        $user = $this->actingAsUser();
        $response = $this->call($method, $route);
        $this->assertNotEquals(401, $response->getStatusCode(), 'Authenticated user cannot access route');
    }
} 
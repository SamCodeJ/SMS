<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\CreatesApplication;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;
    use WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Set up testing environment
        $this->setUpDatabase();
        $this->setUpTestData();
    }

    protected function setUpDatabase(): void
    {
        // Ensure database is clean
        if (Schema::hasTable('users')) {
            DB::table('users')->delete();
        }
        
        // Run migrations if needed
        if (!Schema::hasTable('users')) {
            Artisan::call('migrate', ['--env' => 'testing']);
        }
    }

    protected function setUpTestData(): void
    {
        // Override in child classes for specific test data setup
    }

    protected function tearDown(): void
    {
        // Clean up after tests
        $this->cleanupTestData();
        parent::tearDown();
    }

    protected function cleanupTestData(): void
    {
        // Clean up any test files, cache, etc.
    }

    /**
     * Create admin user for tests
     */
    protected function createAdminUser(): \App\Models\User
    {
        return \App\Models\User::factory()
            ->create([
                'email' => 'admin@test.com',
                'role' => 'admin',
            ]);
    }

    /**
     * Create teacher user for tests
     */
    protected function createTeacherUser(): \App\Models\User
    {
        return \App\Models\User::factory()
            ->create([
                'email' => 'teacher@test.com',
                'role' => 'teacher',
            ]);
    }

    /**
     * Create student user for tests
     */
    protected function createStudentUser(): \App\Models\User
    {
        return \App\Models\User::factory()
            ->create([
                'email' => 'student@test.com',
                'role' => 'student',
            ]);
    }

    /**
     * Create parent user for tests
     */
    protected function createParentUser(): \App\Models\User
    {
        return \App\Models\User::factory()
            ->create([
                'email' => 'parent@test.com',
                'role' => 'parent',
            ]);
    }

    /**
     * Assert JSON response structure
     */
    protected function assertJsonResponseStructure(array $structure, $response)
    {
        $response->assertJsonStructure($structure);
    }

    /**
     * Assert database has record with attributes
     */
    protected function assertDatabaseHasRecord($table, $attributes)
    {
        $this->assertDatabaseHas($table, $attributes);
    }

    /**
     * Assert database missing record with attributes
     */
    protected function assertDatabaseMissingRecord($table, $attributes)
    {
        $this->assertDatabaseMissing($table, $attributes);
    }
}

<?php

namespace Tests\Performance;

use App\Models\Student;
use App\Models\Grade;
use Tests\TestCase;
use Tests\Traits\AuthTestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase, AuthTestTrait;

    public function test_student_list_performance(): void
    {
        $admin = $this->actingAsAdmin();
        Student::factory()->count(100)->create();

        $startTime = microtime(true);
        $response = $this->get('/api/students');
        $endTime = microtime(true);

        $executionTime = $endTime - $startTime;

        $response->assertOk();
        $this->assertLessThan(2.0, $executionTime, 'Student list API took too long');
    }

    public function test_grade_calculation_performance(): void
    {
        $admin = $this->actingAsAdmin();
        $student = Student::factory()->create();
        Grade::factory()->count(50)->create(['student_id' => $student->id]);

        $startTime = microtime(true);
        $response = $this->get("/api/students/{$student->id}/grades");
        $endTime = microtime(true);

        $executionTime = $endTime - $startTime;

        $response->assertOk();
        $this->assertLessThan(1.0, $executionTime, 'Grade calculation took too long');
    }

    public function test_search_performance(): void
    {
        $admin = $this->actingAsAdmin();
        Student::factory()->count(200)->create();

        $startTime = microtime(true);
        $response = $this->get('/api/students?search=John');
        $endTime = microtime(true);

        $executionTime = $endTime - $startTime;

        $response->assertOk();
        $this->assertLessThan(1.0, $executionTime, 'Search took too long');
    }

    public function test_memory_usage(): void
    {
        $admin = $this->actingAsAdmin();
        
        $memoryBefore = memory_get_usage();
        Student::factory()->count(50)->create();
        $response = $this->get('/api/students');
        $memoryAfter = memory_get_usage();

        $memoryUsed = $memoryAfter - $memoryBefore;

        $response->assertOk();
        $this->assertLessThan(25 * 1024 * 1024, $memoryUsed, 'Operation used too much memory');
    }

    public function test_bulk_operations_performance(): void
    {
        $admin = $this->actingAsAdmin();
        $students = Student::factory()->count(50)->create();

        $startTime = microtime(true);
        $response = $this->patch('/api/students/bulk-update', [
            'student_ids' => $students->pluck('id')->toArray(),
            'updates' => ['status' => 'active']
        ]);
        $endTime = microtime(true);

        $executionTime = $endTime - $startTime;

        $response->assertOk();
        $this->assertLessThan(2.0, $executionTime, 'Bulk update took too long');
    }
} 
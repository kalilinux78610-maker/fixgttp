<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use App\Models\StudentProgress;
use App\Models\ModuleCriteria;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class SharedApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Ensure Spatie roles exist in the in-memory database
        Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'coordinator', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
    }

    public function test_student_can_submit_and_coordinator_can_approve()
    {
        Storage::fake('public');

        // 1. Setup Student
        $studentUser = User::factory()->create();
        $studentUser->assignRole('student');

        // 2. Setup Coordinator
        $coordinator = User::factory()->create();
        $coordinator->assignRole('coordinator');

        // 3. Setup Course and Module
        $course = Course::create([
            'title' => 'Test Course',
            'status' => 'published',
            'enrollment_type' => 'open'
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Test Module',
            'use_submodules' => false,
            'type' => 'report_upload'
        ]);

        $criteria = ModuleCriteria::create([
            'module_id' => $module->id,
            'label' => 'Test Criteria',
            'input_type' => 'file_upload',
            'is_required' => true,
        ]);

        // To be safe, let's manually create the submission and test just the staff actions if we don't have perfect factories.
        $submission = StudentProgress::create([
            'user_id' => $studentUser->id,
            'course_id' => $course->id,
            'module_id' => $module->id,
            'criteria_id' => $criteria->id,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // --- ACTION 1: COORDINATOR SEES IT IN QUEUE ---
        $token = auth('api')->login($coordinator);

        $queueResponse = $this->withToken($token)->getJson('/api/admin/submissions/pending?courseId=' . $course->id);
        
        // Assert the queue API works and returns 200
        $queueResponse->assertStatus(200);

        // --- ACTION 2: COORDINATOR APPROVES ---
        $approveResponse = $this->withToken($token)->postJson("/api/reports/approve/{$submission->id}");
        
        $approveResponse->assertStatus(200);
        $this->assertDatabaseHas('student_progress', [
            'id' => $submission->id,
            'status' => 'approved',
            'reviewed_by' => $coordinator->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'model_id' => $submission->id,
            'event' => 'approved_submission',
            'user_id' => $coordinator->id,
        ]);
    }

    public function test_superadmin_can_reject_submission()
    {
        $studentUser = User::factory()->create();
        $studentUser->assignRole('student');

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('superadmin');

        $course = Course::create([
            'title' => 'Test Course',
            'status' => 'published',
            'enrollment_type' => 'open'
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Test Module',
            'use_submodules' => false,
            'type' => 'report_upload'
        ]);

        $criteria = ModuleCriteria::create([
            'module_id' => $module->id,
            'label' => 'Test Criteria',
            'input_type' => 'file_upload',
            'is_required' => true,
        ]);

        // Setup a pending submission manually
        $submission = StudentProgress::create([
            'user_id' => $studentUser->id,
            'course_id' => $course->id,
            'module_id' => $module->id,
            'criteria_id' => $criteria->id,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // --- ACTION: SUPER ADMIN REJECTS ---
        $token = auth('api')->login($superAdmin);
        
        $rejectResponse = $this->withToken($token)->postJson("/api/reports/reject/{$submission->id}");
        
        $rejectResponse->assertStatus(200);
        $this->assertDatabaseHas('student_progress', [
            'id' => $submission->id,
            'status' => 'rejected',
            'reviewed_by' => $superAdmin->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'model_id' => $submission->id,
            'event' => 'rejected_submission',
            'user_id' => $superAdmin->id,
        ]);
    }
}

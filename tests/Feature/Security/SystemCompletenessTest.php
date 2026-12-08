<?php

namespace Tests\Feature\Security;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\Assessment\Notifications\RplStatusNotification;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\UserManagement\Models\ActivityLog;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemCompletenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_reset_user_password_and_activity_is_logged(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $adminProdi = User::factory()->create([
            'role' => User::ROLE_ADMIN_PRODI,
            'password' => Hash::make('old-pass-123'),
        ]);

        $this->actingAs($admin)
            ->patch("/admin/users/{$adminProdi->id}/reset-password", [
                'password' => 'new-admin-pass',
                'password_confirmation' => 'new-admin-pass',
            ])
            ->assertRedirect('/admin/users');

        $this->assertTrue(Hash::check('new-admin-pass', $adminProdi->fresh()->password));
        $this->assertDatabaseHas('activity_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin_reset_password',
            'subject_id' => $adminProdi->id,
        ]);
    }

    public function test_authenticated_user_can_change_own_password(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ASSESSOR,
            'password' => Hash::make('current-pass-1'),
        ]);

        $this->actingAs($user)->get('/account/password')->assertStatus(200);

        $this->actingAs($user)
            ->put('/account/password', [
                'current_password' => 'current-pass-1',
                'password' => 'updated-pass-9',
                'password_confirmation' => 'updated-pass-9',
            ])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('updated-pass-9', $user->fresh()->password));
    }

    public function test_private_evidence_file_is_protected_against_unauthorized_access(): void
    {
        Storage::fake('local');

        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'FT', 'is_active' => true]);
        $prodiA = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'IF', 'degree' => 'S1', 'is_active' => true]);
        $prodiB = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'SI', 'name' => 'SI', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodiA->id, 'code' => 'IF101', 'name' => 'Algo', 'credits' => 3, 'is_active' => true]);

        $studentA = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO, 'faculty_id' => $fac->id, 'study_program_id' => $prodiA->id]);
        $studentB = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO, 'faculty_id' => $fac->id, 'study_program_id' => $prodiB->id]);
        $adminProdiB = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI, 'faculty_id' => $fac->id, 'study_program_id' => $prodiB->id]);

        $this->actingAs($studentA)->post('/student/rpl/evidences', [
            'course_id' => $course->id,
            'title' => 'Sertifikat Private',
            'evidence_file' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/student/rpl?step=3');

        $evidence = RplEvidence::firstOrFail();
        Storage::disk('local')->assertExists($evidence->file_path);

        $this->actingAs($studentA)->get("/files/rpl/evidence/{$evidence->id}")->assertStatus(200);
        $this->actingAs($studentB)->get("/files/rpl/evidence/{$evidence->id}")->assertStatus(403);
        $this->actingAs($adminProdiB)->get("/files/rpl/evidence/{$evidence->id}")->assertStatus(403);
    }

    public function test_schedule_window_blocks_submission_and_notifications_are_sent_on_submit(): void
    {
        Notification::fake();

        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO]);
        RplApplication::create(['student_id' => $student->id, 'status' => RplApplication::STATUS_DRAFT]);

        $config = RplConfig::create([
            'max_upload_mb' => 5,
            'allow_drive_link' => true,
            'evidence_start_at' => now()->subDays(5),
            'evidence_end_at' => now()->subHour(),
        ]);

        $this->actingAs($student)->post('/student/rpl/submit')->assertStatus(403);

        $config->update(['evidence_end_at' => now()->addDay()]);

        $this->actingAs($student)->post('/student/rpl/submit')->assertRedirect('/student/rpl?step=4');
        Notification::assertSentTo($student, RplStatusNotification::class);
    }
}

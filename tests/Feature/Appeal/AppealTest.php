<?php

namespace Tests\Feature\Appeal;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\Assessment\Models\RplFinalGrade;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppealTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_appeal_and_admin_prodi_can_approve_or_reject(): void
    {
        RplConfig::create([
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
            'appeal_start_at' => now()->subDay(),
            'appeal_end_at' => now()->addDays(3),
        ]);

        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO]);
        $adminProdi = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI]);

        $app = RplApplication::create([
            'student_id' => $student->id,
            'full_name' => 'Muhammad Revanza',
            'status' => RplApplication::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        RplFinalGrade::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'final_score' => 70.00,
        ]);

        $this->actingAs($student)->post('/student/appeals', [
            'course_id' => $course->id,
            'reason' => 'Melampirkan sertifikat juara nasional terbaru',
            'drive_link' => 'https://drive.google.com/file/d/appeal123',
        ])->assertRedirect('/student/appeals');

        $appeal = \App\Modules\Appeal\Models\RplAppeal::first();
        $this->assertNotNull($appeal);

        // Approve appeal with new score 88
        $this->actingAs($adminProdi)->post("/admin/appeals/{$appeal->id}/decide", [
            'decision' => 'approved',
            'new_score' => 88,
            'review_note' => 'Bukti valid dan kuat',
        ])->assertRedirect('/admin/appeals');

        $this->assertDatabaseHas('rpl_final_grades', [
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'final_score' => 88.00,
        ]);
    }
}

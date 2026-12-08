<?php

namespace Tests\Feature\Assessment;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentAndPublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_vatm_and_direct_score_and_multi_assessor_average_then_verify_and_publish(): void
    {
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO]);
        $assessor1 = User::factory()->create(['role' => User::ROLE_ASSESSOR]);
        $assessor2 = User::factory()->create(['role' => User::ROLE_ASSESSOR]);
        $adminProdi = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI]);

        AssessorStudentAssignment::create(['student_id' => $student->id, 'assessor_id' => $assessor1->id]);
        AssessorStudentAssignment::create(['student_id' => $student->id, 'assessor_id' => $assessor2->id]);

        $app = RplApplication::create([
            'student_id' => $student->id,
            'full_name' => 'Muhammad Revanza',
            'status' => RplApplication::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        RplEvidence::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'title' => 'Sertifikat',
            'drive_link' => 'https://drive.google.com/file/d/1',
        ]);

        // Assessor 1 inputs V=60, A=70, T=80, M=90 => avg 75.00
        $this->actingAs($assessor1)->post("/assessor/applications/{$app->id}/grade", [
            'course_id' => $course->id,
            'score_v' => 60,
            'score_a' => 70,
            'score_t' => 80,
            'score_m' => 90,
        ])->assertRedirect("/assessor/applications/{$app->id}");

        $this->assertDatabaseHas('rpl_assessments', [
            'rpl_application_id' => $app->id,
            'assessor_id' => $assessor1->id,
            'final_score' => 75.00,
        ]);

        // Assessor 2 edits final_score = 85 directly => V,A,T,M overwritten to 85
        $this->actingAs($assessor2)->post("/assessor/applications/{$app->id}/grade", [
            'course_id' => $course->id,
            'final_score' => 85,
        ])->assertRedirect("/assessor/applications/{$app->id}");

        $this->assertDatabaseHas('rpl_assessments', [
            'rpl_application_id' => $app->id,
            'assessor_id' => $assessor2->id,
            'score_v' => 85,
            'score_a' => 85,
            'score_t' => 85,
            'score_m' => 85,
            'final_score' => 85.00,
        ]);

        // Multi-assessor average: (75 + 85) / 2 = 80.00
        $this->assertDatabaseHas('rpl_final_grades', [
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'final_score' => 80.00,
        ]);

        // Assessor 1 submits, Assessor 2 has NOT submitted yet => cannot publish!
        $this->actingAs($assessor1)->post("/assessor/applications/{$app->id}/submit");

        $this->actingAs($adminProdi)->post("/admin/verification/{$app->id}/verify")
            ->assertRedirect('/admin/verification');
        $this->actingAs($adminProdi)->post("/admin/verification/{$app->id}/publish")
            ->assertSessionHas('error');

        // Assessor 2 submits => now 2/2 assessors done => can publish!
        $this->actingAs($assessor2)->post("/assessor/applications/{$app->id}/submit");

        $this->actingAs($adminProdi)->post("/admin/verification/{$app->id}/publish")
            ->assertRedirect('/admin/verification');

        $this->assertDatabaseHas('rpl_applications', [
            'id' => $app->id,
            'status' => RplApplication::STATUS_PUBLISHED,
        ]);

        // Student sees published grade
        $this->actingAs($student)->get('/student/grades')
            ->assertStatus(200)
            ->assertSee('Matematika')
            ->assertSee('80');
    }

    public function test_admin_prodi_can_unlock_locked_student_and_assessor_submission(): void
    {
        $adminProdi = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $assessor = User::factory()->create(['role' => User::ROLE_ASSESSOR]);

        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $app = RplApplication::create([
            'student_id' => $student->id,
            'status' => RplApplication::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        \App\Modules\Assessment\Models\RplAssessment::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'assessor_id' => $assessor->id,
            'score_v' => 80, 'score_a' => 80, 'score_t' => 80, 'score_m' => 80,
            'final_score' => 80,
            'submitted_at' => now(),
        ]);

        $this->actingAs($adminProdi)->post("/admin/verification/{$app->id}/unlock-assessor/{$assessor->id}")
            ->assertRedirect('/admin/verification');

        $this->assertNull(\App\Modules\Assessment\Models\RplAssessment::first()->submitted_at);

        $this->actingAs($adminProdi)->post("/admin/verification/{$app->id}/unlock-student")
            ->assertRedirect('/admin/verification');

        $this->assertDatabaseHas('rpl_applications', [
            'id' => $app->id,
            'status' => RplApplication::STATUS_DRAFT,
        ]);
    }
}

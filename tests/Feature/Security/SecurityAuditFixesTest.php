<?php

namespace Tests\Feature\Security;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\Assessment\Models\RplFinalGrade;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_prodi_cannot_impersonate_or_export_student_from_another_prodi(): void
    {
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'FT', 'is_active' => true]);
        $prodiA = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'IF', 'degree' => 'S1', 'is_active' => true]);
        $prodiB = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'SI', 'name' => 'SI', 'degree' => 'S1', 'is_active' => true]);

        $adminProdiA = User::factory()->create([
            'role' => User::ROLE_ADMIN_PRODI,
            'faculty_id' => $fac->id,
            'study_program_id' => $prodiA->id,
        ]);
        $studentB = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'faculty_id' => $fac->id,
            'study_program_id' => $prodiB->id,
        ]);
        $appB = RplApplication::create(['student_id' => $studentB->id, 'status' => RplApplication::STATUS_SUBMITTED]);

        $this->actingAs($adminProdiA)
            ->post("/admin/impersonate/{$studentB->id}")
            ->assertStatus(403);

        $this->actingAs($adminProdiA)
            ->get("/export/applications/{$appB->id}/f02?format=pdf")
            ->assertStatus(403);
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

        $this->actingAs($admin)
            ->patch("/admin/users/{$admin->id}/toggle-status")
            ->assertStatus(403);

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_unpublished_grades_are_not_leaked_on_appeal_page_and_published_app_cannot_be_resubmitted(): void
    {
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'FT', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'IF', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Rahasia Matkul', 'credits' => 3, 'is_active' => true]);

        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'faculty_id' => $fac->id,
            'study_program_id' => $prodi->id,
        ]);

        $app = RplApplication::create(['student_id' => $student->id, 'status' => RplApplication::STATUS_VERIFIED]);
        RplFinalGrade::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'final_score' => 88,
        ]);

        $this->actingAs($student)
            ->get('/student/appeals')
            ->assertStatus(200)
            ->assertDontSee('Rahasia Matkul');

        $this->actingAs($student)
            ->post('/student/rpl/submit')
            ->assertStatus(403);
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/login');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}

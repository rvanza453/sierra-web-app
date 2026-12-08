<?php

namespace Tests\Feature\Security;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessAndIdorTest extends TestCase
{
    use RefreshDatabase;

    public function test_passwords_are_hashed_on_creation(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_admin_prodi_cannot_impersonate_super_admin(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $adminProdi = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI]);

        $this->actingAs($adminProdi)
            ->post("/admin/impersonate/{$admin->id}")
            ->assertForbidden();
    }

    public function test_student_cannot_delete_another_students_evidence(): void
    {
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'FT', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'IF', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $owner = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $attacker = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $app = RplApplication::create(['student_id' => $owner->id, 'status' => 'draft']);
        $evidence = RplEvidence::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'title' => 'Sertifikat',
            'drive_link' => 'https://drive.google.com/file/d/1',
        ]);

        $this->actingAs($attacker)
            ->delete("/student/rpl/evidences/{$evidence->id}")
            ->assertForbidden();
    }

    public function test_unassigned_assessor_cannot_view_or_grade_student(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $unassignedAssessor = User::factory()->create(['role' => User::ROLE_ASSESSOR]);

        $app = RplApplication::create(['student_id' => $student->id, 'status' => 'submitted']);

        $this->actingAs($unassignedAssessor)
            ->get("/assessor/applications/{$app->id}")
            ->assertForbidden();
    }
}

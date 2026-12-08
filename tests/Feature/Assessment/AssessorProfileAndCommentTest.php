<?php

namespace Tests\Feature\Assessment;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessorProfileAndCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_assessor_is_redirected_to_f04_profile_until_completed_and_can_save_comment(): void
    {
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $assessor = User::factory()->create(['role' => User::ROLE_ASSESSOR]);
        AssessorStudentAssignment::create(['student_id' => $student->id, 'assessor_id' => $assessor->id]);
        $app = RplApplication::create(['student_id' => $student->id, 'status' => 'submitted']);

        // Gatekeeper blocks /assessor/applications until F04 profile exists
        $this->actingAs($assessor)->get('/assessor/applications')
            ->assertRedirect('/assessor/profile');

        // Fill F04 profile once (including required photo)
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($assessor)->put('/assessor/profile', [
            'full_name_with_titles' => 'Dr. Aprilina Pawestri, S.H., M.H.',
            'gender' => 'Perempuan',
            'rank_grade' => 'Penata Tingkat 1 / IIId',
            'academic_position' => 'Lektor',
            'nip_nidn' => '198604012014042001 / 0001048604',
            'birth_place' => 'Klaten',
            'birth_date' => '1986-04-01',
            'phone' => '082226004999',
            'university_name' => 'Universitas Trunojoyo Madura',
            'university_address' => 'Jalan Raya Telang Po Box 2 Kamal, Bangkalan.',
            'home_address' => 'Perum Lavender Blok S. 19',
            'last_education_field' => 'Doktor Ilmu Hukum',
            'photo' => \Illuminate\Http\UploadedFile::fake()->image('foto.jpg', 300, 400),
        ])->assertRedirect('/assessor/applications');

        $this->actingAs($assessor)->get('/assessor/applications')->assertStatus(200);

        // Batch save grade with assessor comment
        $this->actingAs($assessor)->post("/assessor/applications/{$app->id}/grade", [
            'grades' => [
                $course->id => [
                    'course_id' => $course->id,
                    'final_score' => 88,
                    'assessor_comment' => 'Bukti sangat relevan dan autentik.',
                ],
            ],
        ])->assertRedirect("/assessor/applications/{$app->id}");

        $this->assertDatabaseHas('rpl_assessments', [
            'rpl_application_id' => $app->id,
            'assessor_id' => $assessor->id,
            'assessor_comment' => 'Bukti sangat relevan dan autentik.',
        ]);

        // Submit evaluation per student
        $this->actingAs($assessor)->post("/assessor/applications/{$app->id}/submit")
            ->assertRedirect("/assessor/applications/{$app->id}");

        $this->assertNotNull(
            \App\Modules\Assessment\Models\RplAssessment::where('rpl_application_id', $app->id)->first()->submitted_at
        );

        // Cannot modify after submission
        $this->actingAs($assessor)->post("/assessor/applications/{$app->id}/grade", [
            'course_id' => $course->id,
            'final_score' => 95,
        ])->assertForbidden();
    }
}

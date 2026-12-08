<?php

namespace Tests\Feature\DocumentExport;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\Assessment\Models\AssessorProfile;
use App\Modules\Assessment\Models\RplAssessment;
use App\Modules\Assessment\Models\RplFinalGrade;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_prodi_can_download_all_documents_in_docx_and_pdf_and_student_is_forbidden(): void
    {
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);
        Cpmk::create(['course_id' => $course->id, 'code' => 'CPMK-1', 'description' => 'Memahami logika']);

        $adminProdi = User::factory()->create([
            'role' => User::ROLE_ADMIN_PRODI,
            'faculty_id' => $fac->id,
            'study_program_id' => $prodi->id,
        ]);
        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'faculty_id' => $fac->id,
            'study_program_id' => $prodi->id,
        ]);
        $assessor = User::factory()->create([
            'role' => User::ROLE_ASSESSOR,
            'faculty_id' => $fac->id,
            'study_program_id' => $prodi->id,
        ]);

        $profile = AssessorProfile::create([
            'user_id' => $assessor->id,
            'full_name_with_titles' => 'Dr. Ahmad Assessor',
            'gender' => 'Laki-laki',
            'rank_grade' => 'IIId',
            'academic_position' => 'Lektor',
            'nip_nidn' => '19800101',
            'birth_place' => 'Bangkalan',
            'birth_date' => '1980-01-01',
            'phone' => '08123456',
            'home_address' => 'Kamal',
            'last_education_field' => 'Doktor Informatika',
        ]);

        $app = RplApplication::create([
            'student_id' => $student->id,
            'full_name' => 'Agus Kurnia Sandy',
            'status' => RplApplication::STATUS_VERIFIED,
        ]);

        RplEvidence::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'title' => 'Sertifikat 01',
            'document_type' => 'Sertifikat',
            'drive_link' => 'https://drive.google.com/file/d/1',
        ]);

        RplAssessment::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'assessor_id' => $assessor->id,
            'score_v' => 80, 'score_a' => 80, 'score_t' => 80, 'score_m' => 80,
            'final_score' => 80,
            'assessor_comment' => 'Sangat baik',
        ]);

        RplFinalGrade::create([
            'rpl_application_id' => $app->id,
            'course_id' => $course->id,
            'final_score' => 80,
        ]);

        // Student cannot download export documents
        $this->actingAs($student)
            ->get("/export/applications/{$app->id}/f02?format=pdf")
            ->assertForbidden();

        // Admin Prodi can download both Word (docx) and PDF for all documents + ZIP bundles
        foreach (['docx', 'pdf'] as $format) {
            foreach (['f02', 'f03', 'f07', 'bundle-zip'] as $type) {
                $res = $this->actingAs($adminProdi)
                    ->get("/export/applications/{$app->id}/{$type}?format={$format}")
                    ->assertStatus(200);

                if ($format === 'docx' && $type !== 'bundle-zip') {
                    $file = $res->getFile();
                    $zip = new \ZipArchive();
                    $this->assertTrue($zip->open($file->getPathname()) === true);
                    $xml = $zip->getFromName('word/document.xml');
                    $zip->close();

                    $dom = new \DOMDocument();
                    $this->assertTrue($dom->loadXML($xml), "Invalid XML in {$type}.docx");
                }
            }

            $this->actingAs($adminProdi)
                ->get("/export/assessor-f04/{$profile->id}?format={$format}")
                ->assertStatus(200);

            $this->actingAs($assessor)
                ->get("/export/assessor-f04/{$profile->id}?format={$format}")
                ->assertStatus(200);
        }
    }
}

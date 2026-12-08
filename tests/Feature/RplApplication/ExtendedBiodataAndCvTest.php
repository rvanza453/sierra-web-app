<?php

namespace Tests\Feature\RplApplication;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtendedBiodataAndCvTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_save_extended_biodata_and_cv_histories_and_evidence_type(): void
    {
        RplConfig::create(['max_upload_mb' => 3, 'allow_drive_link' => true]);

        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'study_program_id' => $prodi->id,
        ]);

        $this->actingAs($student)->post('/student/rpl/profile', [
            'full_name' => 'Agus Kurnia Sandy',
            'nik' => '3529010101950001',
            'birth_place' => 'Sumenep',
            'birth_date' => '1995-08-22',
            'gender' => 'Laki-laki',
            'marital_status' => 'Menikah',
            'religion' => 'Islam',
            'nationality' => 'INDONESIA',
            'address' => 'Dusun Patenongan',
            'postal_code' => '69451',
            'last_education' => 'D4/S1',
            'previous_university' => 'Universitas Trunojoyo Madura',
            'previous_study_program' => 'Ilmu Hukum',
            'graduation_year' => '2018',
            'work_institution' => 'Kejaksaan Negeri Pamekasan',
            'work_position' => 'Kepala Subseksi',
            'employment_status' => 'pegawai_negeri_sipil',
            'supervisor_name' => 'Benny Nugroho',
        ])->assertRedirect('/student/rpl?step=1');

        $this->assertDatabaseHas('rpl_applications', [
            'student_id' => $student->id,
            'birth_place' => 'Sumenep',
            'previous_university' => 'Universitas Trunojoyo Madura',
            'work_institution' => 'Kejaksaan Negeri Pamekasan',
        ]);

        $this->actingAs($student)->post('/student/rpl/history/educations', [
            'school_name' => 'SMA Negeri 2 Sumenep',
            'graduation_year' => '2014',
            'major' => 'IPA',
            'attachment_link' => 'https://drive.google.com/file/d/ijazah-sma',
        ])->assertRedirect('/student/rpl?step=2&tab=educations');

        $this->assertDatabaseHas('student_educations', [
            'school_name' => 'SMA Negeri 2 Sumenep',
            'attachment_link' => 'https://drive.google.com/file/d/ijazah-sma',
        ]);

        $this->actingAs($student)->post('/student/rpl/courses/toggle', [
            'course_id' => $course->id,
            'is_applying' => 1,
        ])->assertRedirect("/student/rpl?step=3&open_course={$course->id}");

        $this->assertDatabaseHas('rpl_application_courses', [
            'course_id' => $course->id,
            'is_applying' => true,
        ]);

        $this->actingAs($student)->post('/student/rpl/evidences', [
            'course_id' => $course->id,
            'document_type' => 'Sertifikat',
            'title' => 'Tanpa Lampiran',
        ])->assertSessionHasErrors(['evidence_file', 'drive_link']);

        $this->actingAs($student)->post('/student/rpl/evidences', [
            'course_id' => $course->id,
            'document_type' => 'Sertifikat',
            'title' => 'Sertifikat Kompetensi',
            'drive_link' => 'https://drive.google.com/file/d/123',
        ])->assertRedirect('/student/rpl?step=3');

        $this->assertDatabaseHas('rpl_evidences', [
            'document_type' => 'Sertifikat',
            'title' => 'Sertifikat Kompetensi',
        ]);
    }
}

<?php

namespace Tests\Feature\RplApplication;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentEportoTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_save_profile_diploma_and_multiple_evidences_then_submit(): void
    {
        Storage::fake('public');

        RplConfig::create([
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
            'evidence_start_at' => now()->subDay(),
            'evidence_end_at' => now()->addDays(5),
        ]);

        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Matematika', 'credits' => 3, 'is_active' => true]);

        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'study_program_id' => $prodi->id,
        ]);

        // Save profile & diploma (drive link or file)
        $this->actingAs($student)->post('/student/rpl/profile', [
            'full_name' => 'Muhammad Revanza',
            'nik' => '3526010101010001',
            'address' => 'Bangkalan, Madura',
            'last_education' => 'SMA/SMK',
            'diploma_file' => UploadedFile::fake()->create('ijazah.pdf', 1024, 'application/pdf'),
        ])->assertRedirect('/student/rpl?step=1');

        // Upload 2 evidences for the same course (1 file + 1 drive link)
        $this->actingAs($student)->post('/student/rpl/evidences', [
            'course_id' => $course->id,
            'title' => 'Sertifikat Olimpiade',
            'evidence_file' => UploadedFile::fake()->create('sertifikat.pdf', 500, 'application/pdf'),
        ])->assertRedirect('/student/rpl?step=3');

        $this->actingAs($student)->post('/student/rpl/evidences', [
            'course_id' => $course->id,
            'title' => 'Portofolio Proyek',
            'drive_link' => 'https://drive.google.com/file/d/abc123',
        ])->assertRedirect('/student/rpl?step=3');

        $this->assertDatabaseCount('rpl_evidences', 2);

        // Manual submit
        $this->actingAs($student)->post('/student/rpl/submit')
            ->assertRedirect('/student/rpl?step=4');

        $this->assertDatabaseHas('rpl_applications', [
            'student_id' => $student->id,
            'status' => 'submitted',
        ]);
    }

    public function test_auto_submit_command_submits_draft_applications_after_deadline(): void
    {
        RplConfig::create([
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
            'evidence_start_at' => now()->subDays(10),
            'evidence_end_at' => now()->subMinute(),
        ]);

        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
        ]);

        \App\Modules\RplApplication\Models\RplApplication::create([
            'student_id' => $student->id,
            'full_name' => $student->name,
            'status' => 'draft',
        ]);

        $this->artisan('rpl:auto-submit')->assertExitCode(0);

        $this->assertDatabaseHas('rpl_applications', [
            'student_id' => $student->id,
            'status' => 'submitted',
        ]);
    }
}

<?php

namespace Tests\Feature\DataTransfer;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplApplicationCourse;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExportImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_template_with_instructions_and_import_csv(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Fakultas Teknik', 'is_active' => true]);

        $template = $this->actingAs($admin)->get('/admin/data-transfer/template/faculties');
        $template->assertStatus(200);
        $this->assertStringContainsString('# PANDUAN IMPORT', $template->streamedContent());

        $export = $this->actingAs($admin)->get('/admin/data-transfer/export/faculties');
        $export->assertStatus(200);
        $this->assertStringContainsString('FT', $export->streamedContent());

        $csv = "# PANDUAN IMPORT MASTER FAKULTAS\nuniversity_code,code,name\nUTM,FEB,Fakultas Ekonomi dan Bisnis\n";
        $file = UploadedFile::fake()->createWithContent('faculties.csv', $csv);

        $this->actingAs($admin)
            ->from('/admin/academic/faculties')
            ->post('/admin/data-transfer/import/faculties', ['file' => $file])
            ->assertRedirect('/admin/academic/faculties');

        $this->assertDatabaseHas('faculties', [
            'code' => 'FEB',
            'name' => 'Fakultas Ekonomi dan Bisnis',
        ]);
    }

    public function test_import_never_overwrites_existing_master_data_users_or_transactions(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $faculty = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Fakultas Teknik Asli', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $faculty->id, 'code' => 'IF', 'name' => 'Teknik Informatika Asli', 'degree' => 'S1', 'is_active' => true]);
        $course = Course::create(['study_program_id' => $prodi->id, 'code' => 'IF101', 'name' => 'Algoritma Asli', 'credits' => 3, 'is_active' => true]);
        $cpmk = Cpmk::create(['course_id' => $course->id, 'code' => 'CPMK-1', 'description' => 'Deskripsi Asli']);

        $student = User::factory()->create([
            'name' => 'Mahasiswa Lama',
            'email' => 'mhs@trunojoyo.ac.id',
            'password' => Hash::make('rahasia-lama'),
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'study_program_id' => $prodi->id,
        ]);

        $application = RplApplication::create([
            'student_id' => $student->id,
            'status' => RplApplication::STATUS_SUBMITTED,
        ]);
        $appCourse = RplApplicationCourse::create([
            'rpl_application_id' => $application->id,
            'course_id' => $course->id,
        ]);

        // Re-import existing codes/emails alongside new ones
        $this->actingAs($admin)->post('/admin/data-transfer/import/study_programs', [
            'file' => UploadedFile::fake()->createWithContent('prodi.csv', "faculty_code,code,name,degree\nFT,IF,Nama Ditimpa,D3\nFT,SI,Sistem Informasi,S1\n"),
        ]);
        $this->actingAs($admin)->post('/admin/data-transfer/import/courses', [
            'file' => UploadedFile::fake()->createWithContent('courses.csv', "study_program_code,code,name,credits\nIF,IF101,Matkul Ditimpa,6\nIF,IF102,Struktur Data,3\n"),
        ]);
        $this->actingAs($admin)->post('/admin/data-transfer/import/cpmks', [
            'file' => UploadedFile::fake()->createWithContent('cpmks.csv', "course_code,code,description\nIF101,CPMK-1,Ditimpa\n"),
        ]);
        $this->actingAs($admin)->post('/admin/data-transfer/import/users', [
            'file' => UploadedFile::fake()->createWithContent('users.csv', "name,email,role,student_type,nip_nim,phone,password\nHacker,mhs@trunojoyo.ac.id,admin,,,000,\nBaru,baru@trunojoyo.ac.id,mahasiswa,eporto,123,081,pass1234\n"),
        ]);

        // Existing IDs & data must remain untouched
        $this->assertDatabaseHas('study_programs', ['id' => $prodi->id, 'code' => 'IF', 'name' => 'Teknik Informatika Asli', 'degree' => 'S1']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'code' => 'IF101', 'name' => 'Algoritma Asli', 'credits' => 3]);
        $this->assertDatabaseHas('cpmks', ['id' => $cpmk->id, 'description' => 'Deskripsi Asli']);

        $student->refresh();
        $this->assertSame('Mahasiswa Lama', $student->name);
        $this->assertSame(User::ROLE_MAHASISWA, $student->role);
        $this->assertTrue(Hash::check('rahasia-lama', $student->password));

        // Existing transactions remain linked to the exact same IDs
        $this->assertDatabaseHas('rpl_applications', ['id' => $application->id, 'student_id' => $student->id]);
        $this->assertDatabaseHas('rpl_application_courses', ['id' => $appCourse->id, 'rpl_application_id' => $application->id, 'course_id' => $course->id]);

        // New rows were still imported
        $this->assertDatabaseHas('study_programs', ['code' => 'SI', 'name' => 'Sistem Informasi']);
        $this->assertDatabaseHas('courses', ['code' => 'IF102', 'name' => 'Struktur Data']);
        $this->assertDatabaseHas('users', ['email' => 'baru@trunojoyo.ac.id', 'role' => User::ROLE_MAHASISWA]);
    }

    public function test_csv_export_neutralizes_formula_injection(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        Faculty::create(['university_id' => $univ->id, 'code' => 'F1', 'name' => '=cmd|"/C calc"!A0', 'is_active' => true]);

        $response = $this->actingAs($admin)->get('/admin/data-transfer/export/faculties');
        $response->assertStatus(200);
        $content = $response->streamedContent();
        $this->assertStringContainsString("'=cmd", $content);
    }
}

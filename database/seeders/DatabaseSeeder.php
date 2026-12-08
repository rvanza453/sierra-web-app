<?php

namespace Database\Seeders;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $utm = University::updateOrCreate(
            ['code' => 'UTM'],
            ['name' => 'Universitas Trunojoyo Madura', 'is_active' => true]
        );

        $ft = Faculty::updateOrCreate(
            ['code' => 'FT'],
            ['university_id' => $utm->id, 'name' => 'Fakultas Teknik', 'is_active' => true]
        );

        $feb = Faculty::updateOrCreate(
            ['code' => 'FEB'],
            ['university_id' => $utm->id, 'name' => 'Fakultas Ekonomi dan Bisnis', 'is_active' => true]
        );

        $if = StudyProgram::updateOrCreate(
            ['code' => 'IF'],
            ['faculty_id' => $ft->id, 'name' => 'Teknik Informatika', 'degree' => 'S1', 'is_active' => true]
        );

        $si = StudyProgram::updateOrCreate(
            ['code' => 'SI'],
            ['faculty_id' => $ft->id, 'name' => 'Sistem Informasi', 'degree' => 'S1', 'is_active' => true]
        );

        StudyProgram::updateOrCreate(
            ['code' => 'MNJ'],
            ['faculty_id' => $feb->id, 'name' => 'Manajemen', 'degree' => 'S1', 'is_active' => true]
        );

        $courses = [
            ['code' => 'IF101', 'name' => 'Matematika Diskrit', 'credits' => 3, 'cpmks' => [
                ['code' => 'CPMK-1', 'description' => 'Memahami logika proposisional, himpunan, dan relasi.'],
                ['code' => 'CPMK-2', 'description' => 'Mampu menerapkan teori graf dan kombinatorika.'],
            ]],
            ['code' => 'IF102', 'name' => 'Pemrograman Web', 'credits' => 3, 'cpmks' => [
                ['code' => 'CPMK-1', 'description' => 'Mampu merancang antarmuka web responsif berbasis HTML/CSS.'],
                ['code' => 'CPMK-2', 'description' => 'Mampu membangun aplikasi web dinamis dengan framework PHP/Laravel.'],
            ]],
            ['code' => 'IF103', 'name' => 'Basis Data', 'credits' => 3, 'cpmks' => [
                ['code' => 'CPMK-1', 'description' => 'Mampu merancang ERD dan normalisasi skema relasional.'],
                ['code' => 'CPMK-2', 'description' => 'Mampu menulis query SQL kompleks untuk analisis data.'],
            ]],
        ];

        foreach ($courses as $item) {
            $course = Course::updateOrCreate(
                ['code' => $item['code']],
                ['study_program_id' => $if->id, 'name' => $item['name'], 'credits' => $item['credits'], 'is_active' => true]
            );
            foreach ($item['cpmks'] as $cpmk) {
                Cpmk::updateOrCreate(
                    ['course_id' => $course->id, 'code' => $cpmk['code']],
                    ['description' => $cpmk['description']]
                );
            }
        }

        if (! RplConfig::first()) {
            RplConfig::create([
                'max_upload_mb' => 3,
                'allow_drive_link' => true,
                'evidence_start_at' => now()->subDays(1),
                'evidence_end_at' => now()->addDays(14),
                'assessment_start_at' => now(),
                'assessment_end_at' => now()->addDays(21),
                'publish_reminder_at' => now()->addDays(23),
                'appeal_start_at' => now(),
                'appeal_end_at' => now()->addDays(30),
            ]);
        }

        $password = Hash::make('password123');

        User::updateOrCreate(['email' => 'admin@trunojoyo.ac.id'], [
            'name' => 'Super Admin UTM',
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'nip_nim' => '198001012005011001',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'admin.ft@trunojoyo.ac.id'], [
            'name' => 'Admin Fakultas Teknik',
            'password' => $password,
            'role' => User::ROLE_ADMIN_FAKULTAS,
            'faculty_id' => $ft->id,
            'nip_nim' => '198203042008011002',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'admin.if@trunojoyo.ac.id'], [
            'name' => 'Admin Prodi Informatika',
            'password' => $password,
            'role' => User::ROLE_ADMIN_PRODI,
            'faculty_id' => $ft->id,
            'study_program_id' => $if->id,
            'nip_nim' => '198505062010011003',
            'is_active' => true,
        ]);

        $assessor1 = User::updateOrCreate(['email' => 'assessor1@trunojoyo.ac.id'], [
            'name' => 'Dr. Ahmad Assessor, M.Kom.',
            'password' => $password,
            'role' => User::ROLE_ASSESSOR,
            'faculty_id' => $ft->id,
            'study_program_id' => $if->id,
            'nip_nim' => '197907082006041001',
            'is_active' => true,
        ]);

        $assessor2 = User::updateOrCreate(['email' => 'assessor2@trunojoyo.ac.id'], [
            'name' => 'Siti Aminah, S.Kom., M.T.',
            'password' => $password,
            'role' => User::ROLE_ASSESSOR,
            'faculty_id' => $ft->id,
            'study_program_id' => $if->id,
            'nip_nim' => '198809102014042001',
            'is_active' => true,
        ]);

        $revanza = User::updateOrCreate(['email' => 'revanza@student.trunojoyo.ac.id'], [
            'name' => 'Muhammad Revanza',
            'password' => $password,
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'faculty_id' => $ft->id,
            'study_program_id' => $if->id,
            'nip_nim' => '230411100001',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $aisyah = User::updateOrCreate(['email' => 'aisyah@student.trunojoyo.ac.id'], [
            'name' => 'Aisyah Putri',
            'password' => $password,
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'faculty_id' => $ft->id,
            'study_program_id' => $si->id,
            'nip_nim' => '230441100002',
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'budi.ak@student.trunojoyo.ac.id'], [
            'name' => 'Budi Santoso (Alih Kredit)',
            'password' => $password,
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_ALIH_KREDIT,
            'faculty_id' => $ft->id,
            'study_program_id' => $if->id,
            'nip_nim' => '230411100099',
            'is_active' => true,
        ]);

        AssessorStudentAssignment::firstOrCreate(['student_id' => $revanza->id, 'assessor_id' => $assessor1->id]);
        AssessorStudentAssignment::firstOrCreate(['student_id' => $revanza->id, 'assessor_id' => $assessor2->id]);
        AssessorStudentAssignment::firstOrCreate(['student_id' => $aisyah->id, 'assessor_id' => $assessor1->id]);

        $this->call(PgsdSeeder::class);
    }
}

<?php

namespace Database\Seeders;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PgsdSeeder extends Seeder
{
    public function run(): void
    {
        $utm = University::firstOrCreate(
            ['code' => 'UTM'],
            ['name' => 'Universitas Trunojoyo Madura', 'is_active' => true]
        );

        $fip = Faculty::firstOrCreate(
            ['code' => 'FIP'],
            ['university_id' => $utm->id, 'name' => 'Fakultas Ilmu Pendidikan', 'is_active' => true]
        );

        $pgsd = StudyProgram::firstOrCreate(
            ['code' => 'PGSD'],
            ['faculty_id' => $fip->id, 'name' => 'Pendidikan Guru Sekolah Dasar', 'degree' => 'S1', 'is_active' => true]
        );

        $courses = [
            [
                'code' => 'PGSD101',
                'name' => 'Landasan Pendidikan Dasar',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu menganalisis hakikat manusia, landasan filosofis, sosiologis, dan yuridis pendidikan sekolah dasar.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu menerapkan prinsip-prinsip pendidikan dasar dalam praktik pembelajaran di kelas SD.'],
                ],
            ],
            [
                'code' => 'PGSD102',
                'name' => 'Perkembangan Peserta Didik SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu mengidentifikasi karakteristik perkembangan kognitif, sosial, emosional, dan moral anak usia 6–12 tahun.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu merancang pendekatan pembelajaran yang sesuai dengan tahap perkembangan siswa SD.'],
                    ['code' => 'CPMK-3', 'description' => 'Mampu menangani permasalahan belajar dan perilaku peserta didik sekolah dasar secara edukatif.'],
                ],
            ],
            [
                'code' => 'PGSD103',
                'name' => 'Pembelajaran Bahasa Indonesia di SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu merancang pembelajaran keterampilan menyimak, berbicara, membaca, dan menulis permulaan maupun lanjutan di SD.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu memanfaatkan sastra anak dan literasi kelas untuk meningkatkan minat baca siswa SD.'],
                ],
            ],
            [
                'code' => 'PGSD104',
                'name' => 'Pembelajaran Matematika di SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu mengajarkan konsep bilangan, operasi hitung, pecahan, geometri, dan pengukuran secara konkret-piktorial-abstrak.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu mengembangkan kemampuan pemecahan masalah matematika berbasis konteks kehidupan sehari-hari siswa SD.'],
                ],
            ],
            [
                'code' => 'PGSD105',
                'name' => 'Pembelajaran IPA di SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu memfasilitasi pembelajaran sains berbasis inkuiri dan eksperimen sederhana di kelas SD.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu mengaitkan konsep makhluk hidup, energi, dan lingkungan dengan keterampilan proses sains siswa SD.'],
                ],
            ],
            [
                'code' => 'PGSD106',
                'name' => 'Pembelajaran IPS di SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu merancang pembelajaran IPS terpadu yang menumbuhkan kesadaran sosial, sejarah lokal, dan keragaman budaya.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu menggunakan metode studi kasus sederhana dan proyek sosial untuk siswa SD.'],
                ],
            ],
            [
                'code' => 'PGSD107',
                'name' => 'Pembelajaran PPKn di SD',
                'credits' => 2,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu menginternalisasikan nilai-nilai Pancasila, kewarganegaraan, dan karakter Profil Pelajar Pancasila di SD.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu membangun budaya kelas yang demokratis, toleran, dan menghargai hak serta kewajiban anak.'],
                ],
            ],
            [
                'code' => 'PGSD108',
                'name' => 'Perencanaan dan Strategi Pembelajaran SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu menyusun perangkat ajar (modul ajar/RPP) Kurikulum Merdeka yang terstruktur dan berdiferensiasi.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu memilih serta menerapkan model pembelajaran aktif seperti PBL, PJBL, dan kooperatif di kelas SD.'],
                    ['code' => 'CPMK-3', 'description' => 'Mampu mengelola kelas secara efektif dan menciptakan iklim belajar yang aman serta inklusif.'],
                ],
            ],
            [
                'code' => 'PGSD109',
                'name' => 'Evaluasi dan Asesmen Pembelajaran SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu menyusun instrumen asesmen diagnostik, formatif, dan sumatif (tes maupun non-tes/rubrik) untuk siswa SD.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu menganalisis hasil belajar peserta didik dan merancang program tindak lanjut berupa remedial dan pengayaan.'],
                ],
            ],
            [
                'code' => 'PGSD110',
                'name' => 'Media Pembelajaran dan Teknologi Pendidikan SD',
                'credits' => 3,
                'cpmks' => [
                    ['code' => 'CPMK-1', 'description' => 'Mampu merancang dan memproduksi alat peraga konkret maupun media pembelajaran digital interaktif untuk SD.'],
                    ['code' => 'CPMK-2', 'description' => 'Mampu mengintegrasikan platform teknologi pendidikan secara aman dan efektif dalam pembelajaran dasar.'],
                ],
            ],
        ];

        foreach ($courses as $item) {
            $course = Course::firstOrCreate(
                ['code' => $item['code']],
                [
                    'study_program_id' => $pgsd->id,
                    'name' => $item['name'],
                    'credits' => $item['credits'],
                    'is_active' => true,
                ]
            );

            foreach ($item['cpmks'] as $cpmk) {
                Cpmk::firstOrCreate(
                    ['course_id' => $course->id, 'code' => $cpmk['code']],
                    ['description' => $cpmk['description'], 'is_active' => true]
                );
            }
        }

        $password = Hash::make('password123');

        User::firstOrCreate(['email' => 'admin.fip@trunojoyo.ac.id'], [
            'name' => 'Admin Fakultas Ilmu Pendidikan',
            'password' => $password,
            'role' => User::ROLE_ADMIN_FAKULTAS,
            'faculty_id' => $fip->id,
            'nip_nim' => '198104122006041001',
            'is_active' => true,
        ]);

        User::firstOrCreate(['email' => 'admin.pgsd@trunojoyo.ac.id'], [
            'name' => 'Admin Prodi PGSD',
            'password' => $password,
            'role' => User::ROLE_ADMIN_PRODI,
            'faculty_id' => $fip->id,
            'study_program_id' => $pgsd->id,
            'nip_nim' => '198608152012122001',
            'is_active' => true,
        ]);

        $assessorPgsd1 = User::firstOrCreate(['email' => 'assessor.pgsd1@trunojoyo.ac.id'], [
            'name' => 'Dr. Nurul Hidayah, M.Pd.',
            'password' => $password,
            'role' => User::ROLE_ASSESSOR,
            'faculty_id' => $fip->id,
            'study_program_id' => $pgsd->id,
            'nip_nim' => '197805202005012002',
            'is_active' => true,
        ]);

        $assessorPgsd2 = User::firstOrCreate(['email' => 'assessor.pgsd2@trunojoyo.ac.id'], [
            'name' => 'Bambang Sutrisno, S.Pd., M.Pd.',
            'password' => $password,
            'role' => User::ROLE_ASSESSOR,
            'faculty_id' => $fip->id,
            'study_program_id' => $pgsd->id,
            'nip_nim' => '198311092009121004',
            'is_active' => true,
        ]);

        $mhsPgsd1 = User::firstOrCreate(['email' => 'sari.pgsd@student.trunojoyo.ac.id'], [
            'name' => 'Sari Rahmawati, S.Pd.SD',
            'password' => $password,
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'faculty_id' => $fip->id,
            'study_program_id' => $pgsd->id,
            'nip_nim' => '240611100101',
            'phone' => '081234560101',
            'is_active' => true,
        ]);

        $mhsPgsd2 = User::firstOrCreate(['email' => 'rizky.pgsd@student.trunojoyo.ac.id'], [
            'name' => 'Rizky Pratama',
            'password' => $password,
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_ALIH_KREDIT,
            'faculty_id' => $fip->id,
            'study_program_id' => $pgsd->id,
            'nip_nim' => '240611100102',
            'phone' => '081234560102',
            'is_active' => true,
        ]);

        AssessorStudentAssignment::firstOrCreate(['student_id' => $mhsPgsd1->id, 'assessor_id' => $assessorPgsd1->id]);
        AssessorStudentAssignment::firstOrCreate(['student_id' => $mhsPgsd1->id, 'assessor_id' => $assessorPgsd2->id]);
        AssessorStudentAssignment::firstOrCreate(['student_id' => $mhsPgsd2->id, 'assessor_id' => $assessorPgsd1->id]);
    }
}

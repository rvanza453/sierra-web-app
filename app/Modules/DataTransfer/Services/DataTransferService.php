<?php

namespace App\Modules\DataTransfer\Services;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataTransferService
{
    public function templateRows(string $entity): array
    {
        return match ($entity) {
            'faculties' => [
                ['# PANDUAN IMPORT MASTER FAKULTAS (Baris berawalan # otomatis diabaikan sistem)'],
                ['# Kolom wajib: university_code (harus sudah ada di Master Universitas, misal UTM), code (unik), name'],
                ['university_code', 'code', 'name'],
                ['UTM', 'FT', 'Fakultas Teknik'],
            ],
            'study_programs' => [
                ['# PANDUAN IMPORT MASTER PROGRAM STUDI (Baris berawalan # otomatis diabaikan sistem)'],
                ['# Kolom wajib: faculty_code (harus ada di Master Fakultas, misal FT), code (unik), name, degree (S1/D3/S2)'],
                ['faculty_code', 'code', 'name', 'degree'],
                ['FT', 'IF', 'Teknik Informatika', 'S1'],
            ],
            'courses' => [
                ['# PANDUAN IMPORT MASTER MATA KULIAH (Baris berawalan # otomatis diabaikan sistem)'],
                ['# Kolom wajib: study_program_code (harus ada di Master Prodi, misal IF), code (unik), name, credits (angka 1-12)'],
                ['study_program_code', 'code', 'name', 'credits'],
                ['IF', 'IF101', 'Matematika Diskrit', '3'],
            ],
            'cpmks' => [
                ['# PANDUAN IMPORT MASTER CPMK (Baris berawalan # otomatis diabaikan sistem)'],
                ['# Kolom wajib: course_code (harus ada di Master Mata Kuliah, misal IF101), code, description'],
                ['course_code', 'code', 'description'],
                ['IF101', 'CPMK-1', 'Mampu memahami logika proposisional dan himpunan'],
            ],
            'users' => [
                ['# PANDUAN IMPORT MASTER USER (Baris berawalan # otomatis diabaikan sistem)'],
                ['# Role valid: admin, admin_fakultas, admin_prodi, assessor, mahasiswa'],
                ['# student_type (khusus mahasiswa): eporto atau alih_kredit. Password default jika kosong: password123'],
                ['name', 'email', 'role', 'student_type', 'nip_nim', 'phone', 'password'],
                ['Muhammad Revanza', 'revanza@student.trunojoyo.ac.id', 'mahasiswa', 'eporto', '230411100001', '081234567890', 'password123'],
            ],
            default => abort(404),
        };
    }

    public function exportRows(string $entity): array
    {
        return match ($entity) {
            'faculties' => [
                ['university_code', 'code', 'name'],
                ...Faculty::with('university')->get()->map(fn ($f) => [$f->university?->code, $f->code, $f->name])->all(),
            ],
            'study_programs' => [
                ['faculty_code', 'code', 'name', 'degree'],
                ...StudyProgram::with('faculty')->get()->map(fn ($p) => [$p->faculty?->code, $p->code, $p->name, $p->degree])->all(),
            ],
            'courses' => [
                ['study_program_code', 'code', 'name', 'credits'],
                ...Course::with('studyProgram')->get()->map(fn ($c) => [$c->studyProgram?->code, $c->code, $c->name, $c->credits])->all(),
            ],
            'cpmks' => [
                ['course_code', 'code', 'description'],
                ...Cpmk::with('course')->get()->map(fn ($m) => [$m->course?->code, $m->code, $m->description])->all(),
            ],
            'users' => [
                ['name', 'email', 'role', 'student_type', 'nip_nim', 'phone'],
                ...User::all()->map(fn ($u) => [$u->name, $u->email, $u->role, $u->student_type, $u->nip_nim, $u->phone])->all(),
            ],
            default => abort(404),
        };
    }

    /**
     * Import master rows without overwriting existing records so IDs and historical transactions stay intact.
     *
     * @return array{imported: int, skipped_existing: int, skipped_invalid: int}
     */
    public function importCsv(string $entity, UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $header = null;
        $stats = [
            'imported' => 0,
            'skipped_existing' => 0,
            'skipped_invalid' => 0,
        ];

        DB::transaction(function () use ($handle, $entity, &$header, &$stats): void {
            while (($row = fgetcsv($handle)) !== false) {
                $firstCell = trim((string) ($row[0] ?? ''));
                if ($firstCell === '' || str_starts_with($firstCell, '#')) {
                    continue;
                }

                if ($header === null) {
                    $header = array_map('trim', $row);
                    continue;
                }

                if (count($row) < count($header)) {
                    $stats['skipped_invalid']++;
                    continue;
                }

                $data = array_combine($header, array_slice($row, 0, count($header)));
                $result = $this->importRow($entity, $data);
                $stats[$result]++;
            }
        });

        fclose($handle);

        return $stats;
    }

    private function importRow(string $entity, array $data): string
    {
        return match ($entity) {
            'faculties' => (function () use ($data): string {
                $univ = University::where('code', trim($data['university_code'] ?? ''))->first();
                $code = trim($data['code'] ?? '');
                if (! $univ || $code === '') {
                    return 'skipped_invalid';
                }
                if (Faculty::where('code', $code)->exists()) {
                    return 'skipped_existing';
                }
                Faculty::create([
                    'university_id' => $univ->id,
                    'code' => $code,
                    'name' => trim($data['name'] ?? $code),
                    'is_active' => true,
                ]);
                return 'imported';
            })(),
            'study_programs' => (function () use ($data): string {
                $fac = Faculty::where('code', trim($data['faculty_code'] ?? ''))->first();
                $code = trim($data['code'] ?? '');
                if (! $fac || $code === '') {
                    return 'skipped_invalid';
                }
                if (StudyProgram::where('code', $code)->exists()) {
                    return 'skipped_existing';
                }
                StudyProgram::create([
                    'faculty_id' => $fac->id,
                    'code' => $code,
                    'name' => trim($data['name'] ?? $code),
                    'degree' => trim($data['degree'] ?? 'S1'),
                    'is_active' => true,
                ]);
                return 'imported';
            })(),
            'courses' => (function () use ($data): string {
                $prodi = StudyProgram::where('code', trim($data['study_program_code'] ?? ''))->first();
                $code = trim($data['code'] ?? '');
                $credits = (int) ($data['credits'] ?? 3);
                if (! $prodi || $code === '' || $credits < 1 || $credits > 12) {
                    return 'skipped_invalid';
                }
                if (Course::where('code', $code)->exists()) {
                    return 'skipped_existing';
                }
                Course::create([
                    'study_program_id' => $prodi->id,
                    'code' => $code,
                    'name' => trim($data['name'] ?? $code),
                    'credits' => $credits,
                    'is_active' => true,
                ]);
                return 'imported';
            })(),
            'cpmks' => (function () use ($data): string {
                $course = Course::where('code', trim($data['course_code'] ?? ''))->first();
                $code = trim($data['code'] ?? '');
                if (! $course || $code === '') {
                    return 'skipped_invalid';
                }
                if (Cpmk::where('course_id', $course->id)->where('code', $code)->exists()) {
                    return 'skipped_existing';
                }
                Cpmk::create([
                    'course_id' => $course->id,
                    'code' => $code,
                    'description' => trim($data['description'] ?? ''),
                ]);
                return 'imported';
            })(),
            'users' => (function () use ($data): string {
                $email = strtolower(trim($data['email'] ?? ''));
                $role = trim($data['role'] ?? User::ROLE_MAHASISWA);
                $validRoles = [
                    User::ROLE_ADMIN,
                    User::ROLE_ADMIN_FAKULTAS,
                    User::ROLE_ADMIN_PRODI,
                    User::ROLE_ASSESSOR,
                    User::ROLE_MAHASISWA,
                ];
                $studentType = ! empty($data['student_type']) ? trim($data['student_type']) : null;
                $validStudentTypes = [User::STUDENT_TYPE_EPORTO, User::STUDENT_TYPE_ALIH_KREDIT];

                if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! in_array($role, $validRoles, true)) {
                    return 'skipped_invalid';
                }
                if ($studentType !== null && ! in_array($studentType, $validStudentTypes, true)) {
                    return 'skipped_invalid';
                }
                if (User::whereRaw('LOWER(email) = ?', [$email])->exists()) {
                    return 'skipped_existing';
                }

                User::create([
                    'email' => $email,
                    'name' => trim($data['name'] ?? $email),
                    'password' => Hash::make(! empty($data['password']) ? $data['password'] : 'password123'),
                    'role' => $role,
                    'student_type' => $studentType,
                    'nip_nim' => ! empty($data['nip_nim']) ? trim($data['nip_nim']) : null,
                    'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
                    'is_active' => true,
                ]);
                return 'imported';
            })(),
            default => 'skipped_invalid',
        };
    }
}

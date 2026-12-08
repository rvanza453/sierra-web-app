<?php

namespace App\Modules\DocumentExport\Services;

use App\Modules\Academic\Services\CourseService;
use App\Modules\Assessment\Models\AssessorProfile;
use App\Modules\Assessment\Services\AssessmentService;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\UserManagement\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use ZipArchive;

class DocumentExportService
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly AssessmentService $assessmentService
    ) {}

    public function generateF02(RplApplication $application, string $format = 'docx'): string
    {
        $application->loadMissing(['student.studyProgram.faculty', 'evidences.course', 'courseSelections']);
        $student = $application->student;
        $prodi = $student?->studyProgram;
        $courses = $this->courseService->listForStudyProgram($student?->study_program_id);
        $submittedCourseIds = $application->courseSelections->where('is_applying', true)->pluck('course_id')
            ->merge($application->evidences->pluck('course_id'))
            ->unique()
            ->all();
        $recognitionType = $student?->student_type === User::STUDENT_TYPE_ALIH_KREDIT ? 'Transfer SKS' : 'Perolehan SKS';

        if ($format === 'pdf') {
            return $this->savePdfFromView('document-export::pdf.f02', [
                'application' => $application,
                'student' => $student,
                'prodi' => $prodi,
                'courses' => $courses,
                'submittedCourseIds' => $submittedCourseIds,
                'recognitionType' => $recognitionType,
            ], 'F02_' . ($application->full_name ?? 'mahasiswa'));
        }

        $phpWord = $this->newUtmWord();
        $this->addCoverPage($phpWord, 'Formulir Aplikasi RPL Tipe A (Form 2/F02)', 'FORMULIR APLIKASI', $prodi?->name ?? '—');

        $section = $phpWord->addSection();
        $this->addKopSurat($section);

        $bold = ['bold' => true];
        $section->addText('FORMULIR APLIKASI RPL TIPE A (Form 2/F02)', ['bold' => true, 'size' => 11]);
        $section->addText('Program Studi : ' . ($prodi?->name ?? '—'));
        $section->addText('Jenjang : ' . ($prodi?->degree ?? 'S1'));
        $section->addText('Nama Perguruan Tinggi : Universitas Trunojoyo Madura');
        $section->addTextBreak(1);

        $section->addText('Bagian 1: Rincian Data Calon Mahasiswa', $bold);
        $section->addText('a. Data Pribadi', $bold);
        $bioTable = $section->addTable(['borderSize' => 0, 'borderColor' => 'FFFFFF', 'cellMargin' => 40]);
        $bioRows = [
            ['Nama lengkap', $application->full_name ?? $student?->name ?? '—'],
            ['Tempat / tgl. lahir', trim(($application->birth_place ?? '') . ' / ' . ($application->birth_date?->format('Y-m-d') ?? ''), ' /') ?: '—'],
            ['Jenis kelamin', $application->gender ?? '—'],
            ['Status', $application->marital_status ?? '—'],
            ['Kebangsaan', $application->nationality ?? 'INDONESIA'],
            ['Alamat rumah', trim(($application->address ?? '—') . ' Kode pos: ' . ($application->postal_code ?? ''))],
            ['No. Telepon Rumah / Kantor', ($application->phone_home ?? '—') . ' / ' . ($application->phone_office ?? '—')],
            ['HP / e-mail', ($application->phone_mobile ?? $student?->phone ?? '—') . ' / ' . ($student?->email ?? '—')],
        ];
        foreach ($bioRows as [$label, $val]) {
            $bioTable->addRow();
            $bioTable->addCell(3200)->addText($label);
            $bioTable->addCell(6200)->addText(': ' . $val);
        }

        $section->addTextBreak(1);
        $section->addText('b. Data Pendidikan', $bold);
        $eduTable = $section->addTable(['borderSize' => 0, 'borderColor' => 'FFFFFF', 'cellMargin' => 40]);
        foreach ([
            ['Pendidikan terakhir', $application->last_education ?? '—'],
            ['Nama Perguruan Tinggi/Sekolah', $application->previous_university ?? '—'],
            ['Program Studi', $application->previous_study_program ?? '—'],
            ['Tahun lulus', $application->graduation_year ?? '—'],
        ] as [$label, $val]) {
            $eduTable->addRow();
            $eduTable->addCell(3200)->addText($label);
            $eduTable->addCell(6200)->addText(': ' . $val);
        }

        $section->addTextBreak(1);
        $section->addText('Bagian 2: Daftar Mata Kuliah', $bold);
        $section->addText('Pada bagian 2 ini, cantumkan Daftar Mata Kuliah pada Program Studi yang saudara ajukan untuk memperoleh pengakuan berdasarkan kompetensi yang sudah saudara peroleh dari pendidikan formal sebelumnya (melalui Transfer sks), dan dari pendidikan nonformal, informal atau pengalaman kerja (melalui asesmen untuk Perolehan sks), dengan cara memberi tanda pada pilihan Ya atau Tidak.', [], ['alignment' => 'both']);
        $section->addText('Daftar Mata Kuliah Program Studi ' . ($prodi?->name ?? '—'), $bold);

        $courseTable = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 60]);
        $courseTable->addRow();
        foreach (['No' => 600, 'Kode Mata Kuliah' => 1400, 'Nama Mata Kuliah' => 3200, 'sks' => 700, 'Mengajukan RPL' => 1400, "Keterangan\n(Isikan: Transfer sks/Perolehan sks)" => 2100] as $h => $w) {
            $courseTable->addCell($w, ['bgColor' => 'F2F2F2'])->addText($h, $bold, ['alignment' => 'center']);
        }

        foreach ($courses as $i => $course) {
            $applied = in_array($course->id, $submittedCourseIds, true);
            $courseTable->addRow();
            $courseTable->addCell(600)->addText((string) ($i + 1), [], ['alignment' => 'center']);
            $courseTable->addCell(1400)->addText($course->code);
            $courseTable->addCell(3200)->addText($course->name);
            $courseTable->addCell(700)->addText((string) $course->credits, [], ['alignment' => 'center']);
            $courseTable->addCell(1400)->addText($applied ? 'Ya' : 'Tidak', [], ['alignment' => 'center']);
            $courseTable->addCell(2100)->addText($applied ? $recognitionType : '—', [], ['alignment' => 'center']);
        }

        $section->addTextBreak(1);
        $section->addText('Bersama ini saya mengajukan permohonan untuk dapat mengikuti Rekognisi Pembelajaran Lampau (RPL) dan dengan ini saya menyatakan bahwa:');
        $section->addText('1. semua informasi yang saya tuliskan adalah sepenuhnya benar dan saya bertanggung-jawab atas seluruh data dalam formulir ini, dan apabila dikemudian hari ternyata informasi yang saya sampaikan tersebut adalah tidak benar, maka saya bersedia menerima sangsi sesuai dengan ketentuan yang berlaku;', [], ['alignment' => 'both']);
        $section->addText('2. saya memberikan ijin kepada pihak pengelola program RPL, untuk melakukan pemeriksaan kebenaran informasi yang saya berikan dalam formulir aplikasi ini kepada seluruh pihak yang terkait dengan jenjang akademik sebelumnya dan kepada perusahaan tempat saya bekerja sebelumnya dan atau saat ini saya bekerja; dan', [], ['alignment' => 'both']);
        $section->addText('3. saya akan mengikuti proses asesmen sesuai dengan jadwal/waktu yang ditetapkan oleh Perguruan Tinggi.', [], ['alignment' => 'both']);

        $section->addTextBreak(1);
        $section->addText('Madura, ' . now()->translatedFormat('d F Y'), [], ['alignment' => 'right']);
        $section->addText('Tanda tangan Pemohon:', [], ['alignment' => 'right']);
        $section->addTextBreak(2);
        $section->addText('(' . strtoupper($application->full_name ?? $student?->name ?? '—') . ')', $bold, ['alignment' => 'right']);

        $section->addTextBreak(1);
        $section->addText('Lampiran yang disertakan:', $bold);
        $section->addText('1. Formulir Evaluasi Diri sesuai dengan Daftar Mata Kuliah yang diajukan untuk RPL disertai dengan bukti pendukung pemenuhan Capaian Pembelajarannya.');
        $section->addText('2. Daftar Riwayat Hidup (lihat Form 7/F07)');
        $section->addText('3. Ijazah dan Transkrip Nilai');
        $section->addText('4. lainnya/sebutkan...');

        return $this->saveDocxToTemp($phpWord, 'F02_' . ($application->full_name ?? 'mahasiswa'));
    }

    public function generateF03(RplApplication $application, bool $includeComments = true, string $format = 'docx'): string
    {
        $application->loadMissing(['student.studyProgram', 'evidences.course.cpmks']);
        $student = $application->student;
        $courses = $this->courseService->listForStudyProgram($student?->study_program_id);
        $evidencesByCourse = $application->evidences->groupBy('course_id');
        $assessments = $this->assessmentService->getAssessmentsForApplication($application->id);
        $finalGrades = $this->assessmentService->getFinalGradesForApplication($application->id)->keyBy('course_id');
        $assignedAssessors = \App\Modules\AssessorAssignment\Models\AssessorStudentAssignment::with('assessor')
            ->where('student_id', $application->student_id)
            ->get()
            ->pluck('assessor')
            ->filter()
            ->unique('id')
            ->values();
        $prefix = $includeComments ? 'KOMENTAR_PENILAI_' : 'F03_';

        if ($format === 'pdf') {
            return $this->savePdfFromView('document-export::pdf.f03', [
                'application' => $application,
                'student' => $student,
                'courses' => $courses,
                'evidencesByCourse' => $evidencesByCourse,
                'assessments' => $assessments,
                'finalGrades' => $finalGrades,
                'assignedAssessors' => $assignedAssessors,
                'includeComments' => $includeComments,
            ], $prefix . ($application->full_name ?? 'mahasiswa'));
        }

        $phpWord = $this->newUtmWord();
        $this->addCoverPage($phpWord, 'Formulir Evaluasi Diri RPL Tipe A (Form 3/F03)', 'FORMULIR EVALUASI DIRI CALON MAHASISWA', $student?->studyProgram?->name ?? '—');

        $section = $phpWord->addSection();
        $this->addKopSurat($section);

        $bold = ['bold' => true];
        $appliedNames = $courses->filter(fn ($c) => $evidencesByCourse->has($c->id))->pluck('name')->implode(', ');

        $section->addText('FORMULIR EVALUASI DIRI', ['bold' => true, 'size' => 11]);
        $infoTable = $section->addTable(['borderSize' => 0, 'borderColor' => 'FFFFFF', 'cellMargin' => 30]);
        foreach ([
            ['NAMA PERGURUAN TINGGI', 'Universitas Trunojoyo Madura'],
            ['PROGRAM STUDI', $student?->studyProgram?->name ?? '—'],
            ['Nama Calon', $application->full_name ?? $student?->name ?? '—'],
            ['Tempat/Tgl lahir', trim(($application->birth_place ?? '') . ' / ' . ($application->birth_date?->format('Y-m-d') ?? ''), ' /') ?: '—'],
            ['Alamat', $application->address ?? '—'],
            ['Nomor Telpon/HP', $application->phone_mobile ?? $student?->phone ?? '—'],
            ['Alamat E Mail', $student?->email ?? '—'],
            ['Nama Mata Kuliah', $appliedNames ?: '—'],
        ] as [$k, $v]) {
            $infoTable->addRow();
            $infoTable->addCell(2800)->addText($k);
            $infoTable->addCell(6600)->addText(': ' . $v);
        }

        $section->addTextBreak(1);
        $section->addText('Pengantar', $bold);
        $section->addText('Tujuan pengisian Formulir Evaluasi Diri ini adalah agar calon dapat secara mandiri menilai tingkat profesiensi dari setiap kriteria unjuk kerja capaian pembelajaran mata kuliah atau modul pembelajaran dan menyampaikan bukti yang diperlukan untuk mendukung klaim tingkat profesiensinya.', [], ['alignment' => 'both']);
        $section->addText('Isilah setiap kriteria unjuk kerja atau capaian pembelajaran pada halaman-halaman berikut sesuai dengan tingkat profesiensi yang saudara miliki. Saudara harus jujur dalam melakukan penilaian ini.', [], ['alignment' => 'both']);
        $section->addText('Catatan: Jika saudara merasa yakin dengan kemampuan yang saudara miliki atas pencapaian profesiensi setiap kriteria unjuk kerja atau capaian pembelajaran yang dideskripsikan pada halaman berikut, dimohon saudara dapat melampirkan bukti yang valid, autentik, terkini, dan memadai untuk mendukung klaim saudara atas pencapaian profesiensi yang baik, dan/atau sangat baik tersebut.', [], ['alignment' => 'both']);
        $section->addTextBreak(1);

        $profTable = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 50]);
        $profTable->addRow();
        $profTable->addCell(2200, ['bgColor' => 'F2F2F2'])->addText('Profisiensi/kemampuan', $bold);
        $profTable->addCell(7200, ['bgColor' => 'F2F2F2'])->addText('Uraian', $bold);
        foreach ([
            ['Sangat baik', "Saya melakukan tugas ini dengan sangat baik, atau saya menguasai bahan kajian ini dengan sangat baik, atau saya memiliki keterampilan ini, selalu digunakan dalam pekerjaan dengan tepat tanpa ada kesalahan"],
            ['Baik', "Saya melakukan tugas ini dengan baik, atau saya menguasai bahan kajian ini dengan baik, atau saya memiliki keterampilan ini, dan kadang-kadang digunakan dalam pekerjaan"],
            ['Tidak pernah', "Saya tidak pernah melakukan tugas ini, atau saya tidak menguasai bahan kajian ini, atau saya tidak memiliki keterampilan ini"],
        ] as [$pLabel, $pDesc]) {
            $profTable->addRow();
            $profTable->addCell(2200)->addText($pLabel, $bold);
            $profTable->addCell(7200)->addText($pDesc);
        }
        $section->addTextBreak(1);

        foreach ($courses as $course) {
            $courseEvidences = $evidencesByCourse->get($course->id, collect());
            $applied = $courseEvidences->isNotEmpty();
            $grade = $finalGrades->get($course->id);
            $courseAssessments = $assessments->where('course_id', $course->id);

            $isVeryGood = $applied && $grade && $grade->final_score > 0;
            $isGood = $applied && ! $isVeryGood;
            $isNever = ! $applied;

            $docNumbers = $courseEvidences->pluck('title')->implode(', ') ?: '—';
            $docTypes = $courseEvidences->pluck('document_type')->unique()->implode(', ') ?: '—';
            $firstAssess = $courseAssessments->first();

            $section->addText("Formulir Evaluasi Diri Mata Kuliah: {$course->code} - {$course->name}", $bold);
            $section->addText('Pada kolom pertama diisi Pernyataan Kemampuan Akhir yang Diharapkan/Capaian Pembelajaran Mata Kuliah.', ['size' => 9]);
            $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 50]);

            // Row 1: Grouped Header
            $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
            $table->addCell(2800, ['bgColor' => 'F2F2F2', 'vMerge' => 'restart', 'valign' => 'center'])
                ->addText('Kemampuan Akhir Yang Diharapkan / Capaian Pembelajaran Mata Kuliah', $bold, ['alignment' => 'center']);
            $table->addCell(2200, ['bgColor' => 'F2F2F2', 'gridSpan' => 3, 'valign' => 'center'])
                ->addText('Profisiensi pengetahuan dan keterampilan saat ini*', $bold, ['alignment' => 'center']);
            $table->addCell(2000, ['bgColor' => 'F2F2F2', 'gridSpan' => 4, 'valign' => 'center'])
                ->addText("Hasil evaluasi Asesor\n(diisi oleh Asesor)", $bold, ['alignment' => 'center']);
            $table->addCell(2400, ['bgColor' => 'F2F2F2', 'gridSpan' => 2, 'valign' => 'center'])
                ->addText('Bukti yang disampaikan*', $bold, ['alignment' => 'center']);

            // Row 2: Sub-headers
            $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
            $table->addCell(2800, ['bgColor' => 'F2F2F2', 'vMerge' => 'continue']);
            foreach ([['Sangat baik', 750], ['Baik', 650], ['Tidak pernah', 800], ['V', 500], ['A', 500], ['T', 500], ['M', 500], ['Nomor Dokumen', 1250], ['Jenis dokumen', 1150]] as [$subLabel, $subW]) {
                $table->addCell($subW, ['bgColor' => 'F2F2F2', 'valign' => 'center'])->addText($subLabel, $bold, ['alignment' => 'center']);
            }

            // Row 3: Column group numbers 1..5
            $table->addRow(null, ['tblHeader' => true, 'cantSplit' => true]);
            $table->addCell(2800, ['bgColor' => 'F2F2F2'])->addText('1', $bold, ['alignment' => 'center']);
            $table->addCell(2200, ['bgColor' => 'F2F2F2', 'gridSpan' => 3])->addText('2', $bold, ['alignment' => 'center']);
            $table->addCell(2000, ['bgColor' => 'F2F2F2', 'gridSpan' => 4])->addText('3', $bold, ['alignment' => 'center']);
            $table->addCell(1250, ['bgColor' => 'F2F2F2'])->addText('4', $bold, ['alignment' => 'center']);
            $table->addCell(1150, ['bgColor' => 'F2F2F2'])->addText('5', $bold, ['alignment' => 'center']);

            $cpmks = $course->cpmks->isNotEmpty() ? $course->cpmks : collect([(object) ['code' => '-', 'description' => 'Capaian pembelajaran mata kuliah']]);
            foreach ($cpmks as $cpmk) {
                $table->addRow();
                $table->addCell(2800)->addText($cpmk->description);
                $table->addCell(750)->addText($isVeryGood ? '✓' : '', [], ['alignment' => 'center']);
                $table->addCell(650)->addText($isGood ? '✓' : '', [], ['alignment' => 'center']);
                $table->addCell(800)->addText($isNever ? '✓' : '', [], ['alignment' => 'center']);
                $table->addCell(500)->addText($firstAssess ? (string) $firstAssess->score_v : ($applied ? '✓' : ''), [], ['alignment' => 'center']);
                $table->addCell(500)->addText($firstAssess ? (string) $firstAssess->score_a : ($applied ? '✓' : ''), [], ['alignment' => 'center']);
                $table->addCell(500)->addText($firstAssess ? (string) $firstAssess->score_t : ($applied ? '✓' : ''), [], ['alignment' => 'center']);
                $table->addCell(500)->addText($firstAssess ? (string) $firstAssess->score_m : ($applied ? '✓' : ''), [], ['alignment' => 'center']);
                $table->addCell(1250)->addText($applied ? $docNumbers : '—');
                $table->addCell(1150)->addText($applied ? $docTypes : '—');
            }
            $section->addTextBreak(1);
        }

        $section->addText('Keterangan:', $bold);
        $section->addText('Kolom 1: Diisi oleh Program Studi, berupa Pernyataan Kemampuan Akhir yang Diharapkan/Capaian Pembelajaran Mata Kuliah.', [], ['alignment' => 'both']);
        $section->addText('Kolom 2: Diisi oleh Calon mahasiswa/pelamar RPL sesuai dengan tingkat profesiensi yang dikuasainya atas pernyataan yang diuraikan di kolom 1.', [], ['alignment' => 'both']);
        $section->addText('Kolom 3: Diisi oleh Asesor setelah calon mengisi kolom 2 dan melampirkan BUKTI (Portofolio) yang disebutkan pada kolom 5 dan disusun nomor urutnya sesuai yang dinyatakan pada kolom 4.', [], ['alignment' => 'both']);
        $section->addText('Kolom 4: Nomor urut BUKTI Portofolio sebagaimana jenis BUKTI yang diuraikan pada kolom 5.', [], ['alignment' => 'both']);
        $section->addText('Kolom 5: Jenis BUKTI portofolio. Bukti ini dapat digunakan secara berulang untuk mendukung klaim beberapa pernyataan yang diuraikan pada kolom 1.', [], ['alignment' => 'both']);
        $section->addTextBreak(1);

        $section->addText('Saya telah membaca dan mengisi Formulir Evaluasi Diri ini untuk mengikuti asesmen RPL dan dengan ini saya menyatakan:', [], ['alignment' => 'both']);
        $section->addText('1. Semua informasi yang saya tuliskan adalah sepenuhnya benar dan saya bertanggung-jawab atas seluruh data dalam formulir ini dan apabila dikemudian hari ternyata informasi yang saya sampaikan tersebut adalah tidak benar, maka saya bersedia menerima sangsi sesuai dengan ketentuan yang berlaku;', [], ['alignment' => 'both']);
        $section->addText('2. Saya memberikan ijin kepada pihak pengelola program RPL, untuk melakukan pemeriksaan kebenaran informasi yang saya berikan dalam formulir evaluasi diri ini kepada seluruh pihak yang terkait dengan data akademik sebelumnya dan kepada perusahaan tempat saya bekerja sebelumnya dan atau saat ini saya bekerja; dan', [], ['alignment' => 'both']);
        $section->addText('3. Saya bersedia untuk mengikuti asesmen lanjutan untuk membuktikan kompetensi saya, sesuai waktu dan tempat/platform daring yang ditentukan oleh unit RPL.', [], ['alignment' => 'both']);
        $section->addTextBreak(1);

        $section->addText('Madura, ' . now()->translatedFormat('d F Y'), [], ['alignment' => 'right']);
        $section->addText('Tanda tangan Calon peserta:', [], ['alignment' => 'right']);
        $section->addTextBreak(2);
        $section->addText('(' . strtoupper($application->full_name ?? $student?->name ?? '—') . ')', $bold, ['alignment' => 'right']);

        $assessorsList = $assignedAssessors->isNotEmpty()
            ? $assignedAssessors
            : $assessments->pluck('assessor')->filter()->unique('id')->values();
        if ($assessorsList->isNotEmpty()) {
            $commentSection = $phpWord->addSection();
            $this->addKopSurat($commentSection);
            $commentSection->addText('Lampiran Catatan Assessor', ['bold' => true, 'size' => 11]);
            $cTable = $commentSection->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 60]);
            $cTable->addRow();
            $cTable->addCell(2400, ['bgColor' => 'F2F2F2'])->addText('Nama Mata Kuliah', $bold, ['alignment' => 'center']);
            $colW = (int) floor(7000 / $assessorsList->count());
            foreach ($assessorsList as $idx => $assessorUser) {
                $cTable->addCell($colW, ['bgColor' => 'F2F2F2'])->addText('Assessor ' . ($idx + 1) . ' (' . $assessorUser->name . ')', $bold, ['alignment' => 'center']);
            }
            foreach ($courses as $course) {
                if (! $evidencesByCourse->has($course->id)) {
                    continue;
                }
                $cTable->addRow();
                $cTable->addCell(2400)->addText($course->name, $bold);
                foreach ($assessorsList as $assessorUser) {
                    $comment = $assessments->where('course_id', $course->id)->where('assessor_id', $assessorUser->id)->first()?->assessor_comment;
                    $cTable->addCell($colW)->addText($comment ?: '—');
                }
            }
        }

        return $this->saveDocxToTemp($phpWord, $prefix . ($application->full_name ?? 'mahasiswa'));
    }

    public function generateF04(AssessorProfile $profile, string $format = 'docx'): string
    {
        $profile->loadMissing('user');

        if ($format === 'pdf') {
            return $this->savePdfFromView('document-export::pdf.f04', [
                'profile' => $profile,
            ], 'F04_Biodata_Asesor_' . $profile->full_name_with_titles);
        }

        $phpWord = $this->newUtmWord();
        $section = $phpWord->addSection();
        $this->addKopSurat($section);
        $bold = ['bold' => true];

        $section->addText('Formulir Biodata Asesor Akademisi (Form 4/F04)', $bold);
        $section->addText('ASESOR / PENILAI PROGRAM STUDI', ['bold' => true, 'size' => 13.5], ['alignment' => 'center']);
        $section->addText(strtoupper($profile->university_name), ['bold' => true, 'size' => 13.5], ['alignment' => 'center']);

        $photoFullPath = $profile->photo_path ? storage_path('app/public/' . $profile->photo_path) : null;
        if ($photoFullPath && file_exists($photoFullPath)) {
            $section->addImage($photoFullPath, ['width' => 85, 'height' => 110, 'alignment' => 'center']);
        }
        $section->addTextBreak(1);

        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 60]);
        $table->addRow();
        $table->addCell(600, ['bgColor' => 'F2F2F2'])->addText('No', $bold, ['alignment' => 'center']);
        $table->addCell(3400, ['bgColor' => 'F2F2F2'])->addText('Identitas', $bold);
        $table->addCell(5400, ['bgColor' => 'F2F2F2'])->addText('Keterangan', $bold);

        $rows = [
            ['1', 'Nama Lengkap', $profile->full_name_with_titles],
            ['2', 'Jenis Kelamin', $profile->gender],
            ['3', 'Pangkat / Golongan', $profile->rank_grade],
            ['4', 'Jabatan Fungsional Akademik', $profile->academic_position],
            ['5', 'NIP / NIDN', $profile->nip_nidn],
            ['6', 'Tempat dan Tanggal Lahir', $profile->birth_place . ', ' . $profile->birth_date?->format('d F Y')],
            ['7', 'E-Mail', $profile->user?->email ?? '—'],
            ['8', 'Nomor Telpon / HP', $profile->phone],
            ['9', 'Nama Perguruan Tinggi', $profile->university_name],
            ['10', 'Alamat Perguruan Tinggi', $profile->university_address],
            ['11', 'Alamat Rumah', $profile->home_address],
            ['12', 'Nomor Telp / Fax', $profile->office_phone_fax ?? '-'],
            ['13', "Pendidikan Terakhir\nBidang Keilmuan/Program Studi", $profile->last_education_field],
            ['14', 'Keanggotaan Asosiasi Profesi', trim(($profile->association_name ?? '—') . ' (Nomor: ' . ($profile->association_number ?? '-') . ')')],
        ];
        foreach ($rows as [$no, $label, $val]) {
            $table->addRow();
            $table->addCell(600)->addText($no, [], ['alignment' => 'center']);
            $table->addCell(3400)->addText($label);
            $table->addCell(5400)->addText((string) $val);
        }

        $section->addTextBreak(2);
        $section->addText('Bangkalan, ' . now()->translatedFormat('F Y'), [], ['alignment' => 'right']);
        $section->addTextBreak(2);
        $section->addText($profile->full_name_with_titles, $bold, ['alignment' => 'right']);
        $section->addText('NIP. ' . $profile->nip_nidn, [], ['alignment' => 'right']);

        return $this->saveDocxToTemp($phpWord, 'F04_Biodata_Asesor_' . $profile->full_name_with_titles);
    }

    public function generateF07(RplApplication $application, string $format = 'pdf'): string
    {
        $application->loadMissing(['student', 'educations', 'trainings', 'seminars', 'awards', 'organizations', 'workExperiences']);

        if ($format === 'pdf') {
            return $this->savePdfFromView('document-export::pdf.f07', [
                'application' => $application,
            ], 'F07_' . ($application->full_name ?? 'mahasiswa'));
        }

        $phpWord = $this->newUtmWord();
        $section = $phpWord->addSection();
        $this->addKopSurat($section);
        $bold = ['bold' => true];

        $section->addText('Formulir Daftar Riwayat Hidup Pemohon (Form 7/F07)', $bold);
        $section->addText('FORMULIR DAFTAR RIWAYAT HIDUP (CURRICULUM VITAE)', ['bold' => true, 'size' => 11], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $emp = $application->employment_status;
        $empText = ($emp === 'pegawai_tetap' ? '☑' : '☐') . ' pegawai tetap   '
            . ($emp === 'pegawai_honorer' ? '☑' : '☐') . ' pegawai honorer   '
            . ($emp === 'pegawai_negeri_sipil' ? '☑' : '☐') . ' pegawai negeri sipil   '
            . ($emp === 'lainnya' ? '☑' : '☐') . ' lainnya';

        $section->addText('IDENTITAS DIRI', ['bold' => true, 'underline' => 'single']);
        $idTable = $section->addTable(['borderSize' => 0, 'borderColor' => 'FFFFFF', 'cellMargin' => 40]);
        $idRows = [
            ['Nama', $application->full_name ?? $application->student?->name ?? '—'],
            ['Tempat dan Tanggal Lahir', ($application->birth_place ?? '—') . ', ' . ($application->birth_date?->format('d F Y') ?? '—')],
            ['Jenis Kelamin', $application->gender ?? '—'],
            ['Status Perkawinan', $application->marital_status ?? '—'],
            ['Agama', $application->religion ?? '—'],
            ['Institusi Tempat Bekerja', $application->work_institution ?? '—'],
            ['Jabatan', $application->work_position ?? '—'],
            ['Status Pekerjaan', $empText],
            ['Alamat Tempat Bekerja', $application->work_address ?? '—'],
            ['Telp./Faks.', $application->work_phone ?? '—'],
            ['Alamat Rumah', $application->address ?? '—'],
            ['Telp./HP', $application->phone_mobile ?? '—'],
            ['Alamat e-mail', $application->student?->email ?? '—'],
        ];
        foreach ($idRows as [$k, $v]) {
            $idTable->addRow();
            $idTable->addCell(3200)->addText($k);
            $idTable->addCell(6200)->addText(': ' . $v);
        }

        $section->addTextBreak(1);
        $this->appendDocxListTable($section, 'RIWAYAT PENDIDIKAN', ['Nama Sekolah', 'Tahun Lulus', 'Jurusan/Prodi', 'Lampiran'],
            $application->educations->map(fn ($r) => [$r->school_name, $r->graduation_year, $r->major, $r->attachment_link ?? ($r->attachment_path ? 'File Terlampir' : '—')])->all());
        $this->appendDocxListTable($section, 'PELATIHAN PROFESIONAL', ['Tahun', 'Nama Pelatihan', 'Penyelenggara', 'Jangka Waktu', 'Lampiran'],
            $application->trainings->map(fn ($r) => [$r->year, $r->title, $r->organizer, $r->duration, $r->attachment_link ?? ($r->attachment_path ? 'File Terlampir' : '—')])->all());
        $this->appendDocxListTable($section, 'KONFERENSI / SEMINAR', ['Tahun', 'Judul', 'Penyelenggara', 'Status', 'Lampiran'],
            $application->seminars->map(fn ($r) => [$r->year, $r->title, $r->organizer, $r->role_status, $r->attachment_link ?? ($r->attachment_path ? 'File Terlampir' : '—')])->all());
        $this->appendDocxListTable($section, 'PENGHARGAAN / PIAGAM', ['Tahun', 'Bentuk Penghargaan', 'Pemberi', 'Lampiran'],
            $application->awards->map(fn ($r) => [$r->year, $r->title, $r->issuer, $r->attachment_link ?? ($r->attachment_path ? 'File Terlampir' : '—')])->all());
        $this->appendDocxListTable($section, 'ORGANISASI PROFESI / ILMIAH', ['Tahun', 'Nama Organisasi', 'Jabatan', 'Lampiran'],
            $application->organizations->map(fn ($r) => [$r->year, $r->name, $r->position, $r->attachment_link ?? ($r->attachment_path ? 'File Terlampir' : '—')])->all());
        $this->appendDocxListTable($section, 'DAFTAR RIWAYAT PEKERJAAN / PENGALAMAN KERJA', ['Institusi', 'Periode', 'Posisi', 'Uraian Tugas', 'Lampiran'],
            $application->workExperiences->map(fn ($r) => [$r->institution, $r->period, $r->position, $r->main_duties, $r->attachment_link ?? ($r->attachment_path ? 'File Terlampir' : '—')])->all());

        $section->addTextBreak(1);
        $signTable = $section->addTable(['borderSize' => 0, 'borderColor' => 'FFFFFF']);
        $signTable->addRow();
        $left = $signTable->addCell(4700);
        $left->addText('Mengetahui,');
        $left->addText($application->supervisor_position ?? 'Atasan Langsung');
        $left->addTextBreak(2);
        $left->addText($application->supervisor_name ?? '________________________', $bold);

        $right = $signTable->addCell(4700);
        $right->addText('Bangkalan, ' . now()->translatedFormat('d F Y'), [], ['alignment' => 'center']);
        $right->addText('Yang Menyatakan,', [], ['alignment' => 'center']);
        $right->addTextBreak(2);
        $right->addText($application->full_name ?? $application->student?->name ?? '—', $bold, ['alignment' => 'center']);

        return $this->saveDocxToTemp($phpWord, 'F07_' . ($application->full_name ?? 'mahasiswa'));
    }

    public function generateBundleZip(RplApplication $application, string $format = 'docx'): string
    {
        $ext = $format === 'pdf' ? 'pdf' : 'docx';
        $zipPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "RPL_Bundle_{$application->id}_{$ext}_" . uniqid() . '.zip';

        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $tempFiles = [];
        $f02 = $this->generateF02($application, $ext);
        $f03 = $this->generateF03($application, true, $ext);
        $f07 = $this->generateF07($application, $ext);
        $tempFiles[] = $f02;
        $tempFiles[] = $f03;
        $tempFiles[] = $f07;

        $zip->addFile($f02, "F02_Aplikasi_RPL.{$ext}");
        $zip->addFile($f03, "F03_Evaluasi_Diri.{$ext}");
        $zip->addFile($f07, "F07_Daftar_Riwayat_Hidup.{$ext}");

        $assignedIds = \App\Modules\AssessorAssignment\Models\AssessorStudentAssignment::where('student_id', $application->student_id)
            ->pluck('assessor_id');
        $assessedIds = $this->assessmentService->getAssessmentsForApplication($application->id)->pluck('assessor_id');
        $assessorIds = $assignedIds->merge($assessedIds)->unique();

        foreach (AssessorProfile::whereIn('user_id', $assessorIds)->get() as $idx => $profile) {
            $f04 = $this->generateF04($profile, $ext);
            $tempFiles[] = $f04;
            $zip->addFile($f04, 'F04_Biodata_Asesor_' . ($idx + 1) . ".{$ext}");
        }

        $zip->close();

        foreach ($tempFiles as $tmp) {
            @unlink($tmp);
        }

        return $zipPath;
    }

    private function newUtmWord(float $fontSize = 11): PhpWord
    {
        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize($fontSize);

        return $phpWord;
    }

    private function addCoverPage(PhpWord $phpWord, string $topLabel, string $docTitle, string $prodiName): void
    {
        $cover = $phpWord->addSection();
        $cover->addText($topLabel, ['bold' => true, 'size' => 10]);
        $cover->addTextBreak(3);

        $logoColor = public_path('images/logo-utm-color.jpg');
        if (file_exists($logoColor)) {
            $cover->addImage($logoColor, ['width' => 130, 'alignment' => 'center']);
            $cover->addTextBreak(1);
        }

        $cover->addText('UNIVERSITAS TRUNOJOYO MADURA', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $cover->addText('Program Studi : ' . $prodiName, ['size' => 11], ['alignment' => 'center']);
        $cover->addTextBreak(3);
        $cover->addText($docTitle, ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $cover->addText('REKOGNISI PEMBELAJARAN LAMPAU (RPL)', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $cover->addText('TAHUN ' . date('Y'), ['bold' => true, 'size' => 14], ['alignment' => 'center']);
    }

    private function addKopSurat($section): void
    {
        $table = $section->addTable(['borderBottomSize' => 18, 'borderBottomColor' => '000000', 'borderTopSize' => 0, 'borderLeftSize' => 0, 'borderRightSize' => 0]);
        $table->addRow();
        $logoCell = $table->addCell(1400);
        $logoBw = public_path('images/logo-utm-bw.jpg');
        if (file_exists($logoBw)) {
            $logoCell->addImage($logoBw, ['width' => 58, 'alignment' => 'center']);
        }

        $textCell = $table->addCell(8000);
        $textCell->addText('KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI', ['size' => 10], ['alignment' => 'center', 'spaceAfter' => 0]);
        $textCell->addText('UNIVERSITAS TRUNOJOYO MADURA', ['bold' => true, 'size' => 13], ['alignment' => 'center', 'spaceAfter' => 0]);
        $textCell->addText('Jl. Raya Telang, PO BOX 2 Kamal, Bangkalan-Madura | Telp. (031) 3011146', ['size' => 8.5], ['alignment' => 'center', 'spaceAfter' => 0]);
        $textCell->addText('Laman: www.trunojoyo.ac.id', ['size' => 8.5], ['alignment' => 'center', 'spaceAfter' => 40]);

        $section->addTextBreak(1);
    }

    private function appendDocxListTable($section, string $heading, array $headers, array $rows): void
    {
        $section->addText($heading, ['bold' => true, 'underline' => 'single']);
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 60]);
        $table->addRow();
        $width = (int) floor(9400 / count($headers));
        foreach ($headers as $h) {
            $table->addCell($width, ['bgColor' => 'F2F2F2'])->addText($h, ['bold' => true], ['alignment' => 'center']);
        }
        foreach ($rows as $row) {
            $table->addRow();
            foreach ($row as $cell) {
                $table->addCell($width)->addText((string) $cell);
            }
        }
        $section->addTextBreak(1);
    }

    private function savePdfFromView(string $view, array $data, string $prefix): string
    {
        $safe = preg_replace('/[^A-Za-z0-9_\-]/', '_', $prefix);
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $safe . '_' . uniqid() . '.pdf';
        Pdf::loadView($view, $data)->setPaper('a4', 'portrait')->save($path);

        return $path;
    }

    private function saveDocxToTemp(PhpWord $phpWord, string $prefix): string
    {
        $safe = preg_replace('/[^A-Za-z0-9_\-]/', '_', $prefix);
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $safe . '_' . uniqid() . '.docx';
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($path);

        return $path;
    }
}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 18mm 18mm 18mm 18mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.45; }
        .chk { font-family: 'DejaVu Sans', sans-serif; }
        .cover { text-align: center; page-break-after: always; padding-top: 30px; }
        .cover-title { font-size: 15pt; font-weight: bold; margin: 4px 0; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 9.5pt; page-break-inside: auto; }
        table.grid thead { display: table-header-group; page-break-inside: avoid; }
        table.grid tr { page-break-inside: avoid; page-break-after: auto; }
        .course-block { page-break-inside: avoid; margin-bottom: 10px; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 3.5px 5px; text-align: left; vertical-align: top; }
        table.grid th { background: #f2f2f2; font-weight: bold; text-align: center; }
        table.no-border { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.no-border td { border: none; padding: 2px 4px; vertical-align: top; }
        .mk-title { font-weight: bold; margin: 14px 0 3px; font-size: 11pt; }
    </style>
</head>
<body>
    {{-- Cover Page --}}
    <div class="cover">
        <div style="text-align: left; font-size: 10px; font-weight: bold; margin-bottom: 60px;">Formulir Evaluasi Diri RPL Tipe A (Form 3/F03)</div>
        @if(file_exists(public_path('images/logo-utm-color.jpg')))
            <img src="{{ public_path('images/logo-utm-color.jpg') }}" style="width: 150px; height: auto; margin-bottom: 24px;" alt="Logo UTM">
        @endif
        <div class="cover-title">UNIVERSITAS TRUNOJOYO MADURA</div>
        <div style="font-size: 12px; margin-bottom: 36px;">Program Studi : {{ $student?->studyProgram?->name ?? '—' }}</div>
        <div class="cover-title">FORMULIR EVALUASI DIRI CALON MAHASISWA</div>
        <div class="cover-title">REKOGNISI PEMBELAJARAN LAMPAU (RPL)</div>
        <div class="cover-title">TAHUN {{ date('Y') }}</div>
    </div>

    @include('document-export::pdf._kop')

    <div style="font-weight: bold; font-size: 10.5px; margin-bottom: 6px;">FORMULIR EVALUASI DIRI</div>
    @php
        $appliedNames = $courses->filter(fn($c) => $evidencesByCourse->has($c->id))->pluck('name')->implode(', ');
    @endphp
    <table class="no-border" style="margin-bottom: 8px;">
        <tr><td style="width: 170px;">NAMA PERGURUAN TINGGI</td><td>: Universitas Trunojoyo Madura</td></tr>
        <tr><td>PROGRAM STUDI</td><td>: {{ $student?->studyProgram?->name ?? '—' }}</td></tr>
        <tr><td>Nama Calon</td><td>: {{ $application->full_name ?? $student?->name ?? '—' }}</td></tr>
        <tr><td>Tempat/Tgl lahir</td><td>: {{ trim(($application->birth_place ?? '') . ' / ' . ($application->birth_date?->format('Y-m-d') ?? ''), ' /') ?: '—' }}</td></tr>
        <tr><td>Alamat</td><td>: {{ $application->address ?? '—' }}</td></tr>
        <tr><td>Nomor Telpon/HP</td><td>: {{ $application->phone_mobile ?? $student?->phone ?? '—' }}</td></tr>
        <tr><td>Alamat E Mail</td><td>: {{ $student?->email ?? '—' }}</td></tr>
        <tr><td>Nama Mata Kuliah</td><td>: {{ $appliedNames ?: '—' }}</td></tr>
    </table>

    <div style="font-weight: bold; margin: 8px 0 3px;">Pengantar</div>
    <p style="margin: 0 0 4px; text-align: justify;">
        Tujuan pengisian Formulir Evaluasi Diri ini adalah agar calon dapat secara mandiri menilai tingkat profesiensi dari setiap kriteria unjuk kerja capaian pembelajaran mata kuliah atau modul pembelajaran dan menyampaikan bukti yang diperlukan untuk mendukung klaim tingkat profesiensinya.
    </p>
    <p style="margin: 0 0 4px; text-align: justify;">
        Isilah setiap kriteria unjuk kerja atau capaian pembelajaran pada halaman-halaman berikut sesuai dengan tingkat profesiensi yang saudara miliki. Saudara harus jujur dalam melakukan penilaian ini.
    </p>
    <p style="margin: 0 0 6px; text-align: justify;">
        <strong>Catatan:</strong> Jika saudara merasa yakin dengan kemampuan yang saudara miliki atas pencapaian profesiensi setiap kriteria unjuk kerja atau capaian pembelajaran yang dideskripsikan pada halaman berikut, dimohon saudara dapat melampirkan bukti yang valid, autentik, terkini, dan memadai untuk mendukung klaim saudara atas pencapaian profesiensi yang baik, dan/atau sangat baik tersebut.
    </p>

    <p style="margin: 4px 0;">Identifikasi tingkat profesiensi pencapaian saudara dalam kriteria unjuk kerja atau capaian pembelajaran dengan menggunakan jawaban berikut ini:</p>
    <table class="grid">
        <thead>
            <tr><th style="width: 120px;">Profisiensi/kemampuan</th><th>Uraian</th></tr>
        </thead>
        <tbody>
            <tr><td><strong>Sangat baik</strong></td><td>Saya melakukan tugas ini dengan sangat baik, atau<br>Saya menguasai bahan kajian ini dengan sangat baik, atau<br>Saya memiliki keterampilan ini, selalu digunakan dalam pekerjaan dengan tepat tanpa ada kesalahan</td></tr>
            <tr><td><strong>Baik</strong></td><td>Saya melakukan tugas ini dengan baik, atau<br>Saya menguasai bahan kajian ini dengan baik, atau<br>Saya memiliki keterampilan ini, dan kadang-kadang digunakan dalam pekerjaan</td></tr>
            <tr><td><strong>Tidak pernah</strong></td><td>Saya tidak pernah melakukan tugas ini, atau<br>Saya tidak menguasai bahan kajian ini, atau<br>Saya tidak memiliki keterampilan ini</td></tr>
        </tbody>
    </table>

    <p style="margin: 6px 0 3px;">Bukti yang dapat digunakan untuk mendukung klaim saudara atas pencapaian profesiensi yang baik dan atau sangat baik tersebut antara lain:</p>
    <ol style="margin: 0 0 8px; padding-left: 20px; text-align: justify;">
        <li>Ijazah dan/atau Transkrip Nilai dari Mata Kuliah yang pernah ditempuh di jenjang Pendidikan Tinggi sebelumnya (khusus untuk transfer sks);</li>
        <li>Daftar Riwayat pekerjaan dengan rincian tugas yang dilakukan;</li>
        <li>Sertifikat Kompetensi;</li>
        <li>sertifikat pengoperasian/lisensi yang sesuai dengan jabatan kerja dimiliki;</li>
        <li>Foto pekerjaan yang pernah dilakukan dan deskripsi pekerjaan;</li>
        <li>Buku harian;</li>
        <li>Lembar tugas/lembar kerja ketika bekerja di perusahaan;</li>
        <li>Dokumen analisis/perancangan (parsial atau lengkap) ketika bekerja di perusahaan;</li>
        <li>Logbook;</li>
        <li>Catatan pelatihan di lokasi tempat kerja;</li>
        <li>Keanggotaan asosiasi profesi yang relevan;</li>
        <li>Referensi / surat keterangan/ laporan verifikasi pihak ketiga dari pemberi kerja / supervisor;</li>
        <li>Penghargaan dari industri; dan</li>
        <li>Penilaian kinerja dari perusahaan;</li>
        <li>Dokumen lain yang relevan.</li>
    </ol>

    <p style="margin: 4px 0 2px; text-align: justify;">Bukti (portofolio) untuk mendukung klaim calon atas pernyataan kriteria capaian pembelajaran mata kuliah atau modul pembelajaran yang dilampirkan calon pada saat mengajukan lamaran akan diverifikasi dan divalidasi oleh Asesor sesuai prinsip bukti, yaitu, sahih/valid (V), autentik (A), terkini (T) dan cukup/memadai (M), yaitu:</p>
    <ul style="margin: 0 0 10px; padding-left: 20px; text-align: justify;">
        <li><strong>Valid/Sahih:</strong> ada hubungan yang jelas antara persyaratan bukti dari unit kompetensi/mata kuliah yang akan dinilai dengan bukti yang menjadi dasar penilaian;</li>
        <li><strong>Autentik/Asli:</strong> dapat dibuktikan bahwa buktinya adalah karya calon sendiri;</li>
        <li><strong>Terkini:</strong> bukti menunjukkan pengetahuan dan keterampilan kandidat saat ini;</li>
        <li><strong>Memadai/Cukup:</strong> kriteria mengacu kepada kriteria unjuk kerja dan panduan bukti: mendemonstrasikan kompetensi selama periode waktu tertentu; mengacu kepada semua dimensi kompetensi; dan mendemonstrasikan kompetensi dalam konteks yang berbeda.</li>
    </ul>

    @foreach($courses as $course)
        @php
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
            $cpmks = $course->cpmks->isNotEmpty() ? $course->cpmks : collect([(object) ['code' => '-', 'description' => 'Capaian pembelajaran mata kuliah']]);
        @endphp

        <div class="course-block">
            <div class="mk-title">Formulir Evaluasi Diri Mata Kuliah: {{ $course->code }} - {{ $course->name }}</div>
            <div style="margin-bottom: 4px;">Pada kolom pertama diisi Pernyataan Kemampuan Akhir yang Diharapkan/Capaian Pembelajaran Mata Kuliah.</div>
            <table class="grid">
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 28%;">Kemampuan Akhir Yang Diharapkan /<br>Capaian Pembelajaran Mata Kuliah</th>
                        <th colspan="3" style="width: 22%;">Profisiensi pengetahuan dan keterampilan saat ini*</th>
                        <th colspan="4" style="width: 20%;">Hasil evaluasi Asesor<br>(diisi oleh Asesor)</th>
                        <th colspan="2" style="width: 30%;">Bukti yang disampaikan*</th>
                    </tr>
                    <tr>
                        <th style="width: 8%;">Sangat baik</th>
                        <th style="width: 6%;">Baik</th>
                        <th style="width: 8%;">Tidak pernah</th>
                        <th style="width: 5%;">V</th>
                        <th style="width: 5%;">A</th>
                        <th style="width: 5%;">T</th>
                        <th style="width: 5%;">M</th>
                        <th style="width: 16%;">Nomor Dokumen</th>
                        <th style="width: 14%;">Jenis dokumen</th>
                    </tr>
                    <tr>
                        <th>1</th>
                        <th colspan="3">2</th>
                        <th colspan="4">3</th>
                        <th>4</th>
                        <th>5</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cpmks as $cpmk)
                        <tr>
                            <td>{{ $cpmk->description }}</td>
                            <td style="text-align:center;" class="chk">{!! $isVeryGood ? '&#10003;' : '' !!}</td>
                            <td style="text-align:center;" class="chk">{!! $isGood ? '&#10003;' : '' !!}</td>
                            <td style="text-align:center;" class="chk">{!! $isNever ? '&#10003;' : '' !!}</td>
                            <td style="text-align:center;" class="chk">{!! $firstAssess ? e($firstAssess->score_v) : ($applied ? '&#10003;' : '') !!}</td>
                            <td style="text-align:center;" class="chk">{!! $firstAssess ? e($firstAssess->score_a) : ($applied ? '&#10003;' : '') !!}</td>
                            <td style="text-align:center;" class="chk">{!! $firstAssess ? e($firstAssess->score_t) : ($applied ? '&#10003;' : '') !!}</td>
                            <td style="text-align:center;" class="chk">{!! $firstAssess ? e($firstAssess->score_m) : ($applied ? '&#10003;' : '') !!}</td>
                            <td>{{ $applied ? $docNumbers : '—' }}</td>
                            <td>{{ $applied ? $docTypes : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div style="font-weight: bold; margin-top: 10px;">Keterangan:</div>
    <table class="no-border" style="margin-bottom: 8px; text-align: justify;">
        <tr><td style="width: 65px;">Kolom 1:</td><td>Diisi oleh Program Studi, berupa Pernyataan Kemampuan Akhir yang Diharapkan/Capaian Pembelajaran Mata Kuliah.</td></tr>
        <tr><td>Kolom 2:</td><td>Diisi oleh Calon mahasiswa/pelamar RPL sesuai dengan tingkat profisiensi yang dikuasainya atas pernyataan yang diuraikan di kolom 1.</td></tr>
        <tr><td>Kolom 3:</td><td>Diisi oleh Asesor setelah calon mengisi kolom 2 dan melampirkan BUKTI (Portofolio) yang disebutkan pada kolom 5 dan disusun nomor urutnya sesuai yang dinyatakan pada kolom 4.</td></tr>
        <tr><td>Kolom 4:</td><td>Nomor urut BUKTI Portofolio sebagaimana jenis BUKTI yang diuraikan pada kolom 5.</td></tr>
        <tr><td>Kolom 5:</td><td>Jenis BUKTI portofolio. Bukti ini dapat digunakan secara berulang untuk mendukung klaim beberapa pernyataan yang diuraikan pada kolom 1.</td></tr>
    </table>

    <p style="margin: 6px 0 3px;">Saya telah membaca dan mengisi Formulir Evaluasi Diri ini untuk mengikuti asesmen RPL dan dengan ini saya menyatakan:</p>
    <ol style="margin: 0 0 10px; padding-left: 20px; text-align: justify;">
        <li>Semua informasi yang saya tuliskan adalah sepenuhnya benar dan saya bertanggung-jawab atas seluruh data dalam formulir ini dan apabila dikemudian hari ternyata informasi yang saya sampaikan tersebut adalah tidak benar, maka saya bersedia menerima sangsi sesuai dengan ketentuan yang berlaku;</li>
        <li>Saya memberikan ijin kepada pihak pengelola program RPL, untuk melakukan pemeriksaan kebenaran informasi yang saya berikan dalam formulir evaluasi diri ini kepada seluruh pihak yang terkait dengan data akademik sebelumnya dan kepada perusahaan tempat saya bekerja sebelumnya dan atau saat ini saya bekerja; dan</li>
        <li>Saya bersedia untuk mengikuti asesmen lanjutan untuk membuktikan kompetensi saya, sesuai waktu dan tempat/platform daring yang ditentukan oleh unit RPL.</li>
    </ol>

    <table class="no-border" style="margin-top: 12px;">
        <tr>
            <td style="width: 55%;"></td>
            <td>
                Madura, {{ now()->translatedFormat('d F Y') }}<br>
                Tanda tangan Calon peserta:<br><br><br><br>
                <strong>({{ strtoupper($application->full_name ?? $student?->name ?? '________________________') }})</strong>
            </td>
        </tr>
    </table>

    @php
        $assessorsList = ($assignedAssessors ?? collect())->isNotEmpty()
            ? $assignedAssessors
            : $assessments->pluck('assessor')->filter()->unique('id')->values();
    @endphp
    @if($assessorsList->isNotEmpty())
        <div style="page-break-before: always;"></div>
        @include('document-export::pdf._kop')
        <div style="font-weight: bold; font-size: 11pt; margin-bottom: 8px;">Lampiran Catatan Assessor</div>
        <table class="grid">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 140px;">Nama Mata Kuliah</th>
                    <th colspan="{{ $assessorsList->count() }}">Catatan Assessor</th>
                </tr>
                <tr>
                    @foreach($assessorsList as $idx => $assessorUser)
                        <th>Assessor {{ $idx + 1 }}<br><span style="font-weight:normal; font-size:8.5pt;">({{ $assessorUser->name }})</span></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                    @if($evidencesByCourse->has($course->id))
                        <tr>
                            <td><strong>{{ $course->name }}</strong></td>
                            @foreach($assessorsList as $assessorUser)
                                @php
                                    $comment = $assessments->where('course_id', $course->id)->where('assessor_id', $assessorUser->id)->first()?->assessor_comment;
                                @endphp
                                <td>{{ $comment ?: '—' }}</td>
                            @endforeach
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>

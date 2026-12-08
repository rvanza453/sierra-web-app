<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 20mm 20mm 20mm 20mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.45; }
        .cover { text-align: center; page-break-after: always; padding-top: 30px; }
        .cover-title { font-size: 15pt; font-weight: bold; margin: 4px 0; }
        .form-label { font-weight: bold; font-size: 11pt; margin-bottom: 8px; }
        .section-head { font-weight: bold; margin: 12px 0 6px; font-size: 11pt; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 10pt; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 4px 6px; text-align: left; vertical-align: top; }
        table.grid th { background: #f2f2f2; font-weight: bold; text-align: center; }
        table.no-border { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.no-border td { border: none; padding: 2px 4px; vertical-align: top; }
    </style>
</head>
<body>
    {{-- Cover Page --}}
    <div class="cover">
        <div style="text-align: left; font-size: 10px; font-weight: bold; margin-bottom: 60px;">Formulir Aplikasi RPL Tipe A (Form 2/F02)</div>
        @if(file_exists(public_path('images/logo-utm-color.jpg')))
            <img src="{{ public_path('images/logo-utm-color.jpg') }}" style="width: 150px; height: auto; margin-bottom: 24px;" alt="Logo UTM">
        @endif
        <div class="cover-title">UNIVERSITAS TRUNOJOYO MADURA</div>
        <div style="font-size: 12px; margin-bottom: 36px;">Program Studi : {{ $prodi?->name ?? '—' }}</div>

        <div class="cover-title" style="margin-top: 24px;">FORMULIR APLIKASI</div>
        <div class="cover-title">REKOGNISI PEMBELAJARAN LAMPAU (RPL)</div>
        <div class="cover-title">TAHUN {{ date('Y') }}</div>
    </div>

    {{-- Content Page --}}
    @include('document-export::pdf._kop')

    <div class="form-label">FORMULIR APLIKASI RPL TIPE A (Form 2/F02)</div>
    <table class="no-border" style="margin-bottom: 10px;">
        <tr><td style="width: 170px;">Program Studi</td><td>: {{ $prodi?->name ?? '—' }}</td></tr>
        <tr><td>Jenjang</td><td>: {{ $prodi?->degree ?? 'S1' }}</td></tr>
        <tr><td>Nama Perguruan Tinggi</td><td>: Universitas Trunojoyo Madura</td></tr>
    </table>

    <div class="section-head">Bagian 1: Rincian Data Calon Mahasiswa</div>
    <p style="margin: 0 0 8px;">Pada bagian ini, cantumkan data pribadi, data pendidikan formal serta data pekerjaan saudara pada saat ini.</p>

    <div style="font-weight: bold; margin-bottom: 4px;">a. Data Pribadi</div>
    <table class="no-border">
        <tr><td style="width: 170px;">Nama lengkap</td><td>: {{ $application->full_name ?? $student?->name ?? '—' }}</td></tr>
        <tr><td>Tempat / tgl. lahir</td><td>: {{ trim(($application->birth_place ?? '') . ' / ' . ($application->birth_date?->format('Y-m-d') ?? ''), ' /') ?: '—' }}</td></tr>
        <tr><td>Jenis kelamin</td><td>: {{ $application->gender ?? '—' }}</td></tr>
        <tr><td>Status</td><td>: {{ $application->marital_status ?? '—' }}</td></tr>
        <tr><td>Kebangsaan</td><td>: {{ $application->nationality ?? 'INDONESIA' }}</td></tr>
        <tr><td>Alamat rumah</td><td>: {{ $application->address ?? '—' }} (Kode Pos: {{ $application->postal_code ?? '—' }})</td></tr>
        <tr><td>No. Telepon Rumah / Kantor</td><td>: {{ $application->phone_home ?? '—' }} / {{ $application->phone_office ?? '—' }}</td></tr>
        <tr><td>HP / e-mail</td><td>: {{ $application->phone_mobile ?? $student?->phone ?? '—' }} / {{ $student?->email ?? '—' }}</td></tr>
    </table>

    <div style="font-weight: bold; margin: 8px 0 4px;">b. Data Pendidikan</div>
    <table class="no-border">
        <tr><td style="width: 170px;">Pendidikan terakhir</td><td>: {{ $application->last_education ?? '—' }}</td></tr>
        <tr><td>Nama Perguruan Tinggi/Sekolah</td><td>: {{ $application->previous_university ?? '—' }}</td></tr>
        <tr><td>Program Studi</td><td>: {{ $application->previous_study_program ?? '—' }}</td></tr>
        <tr><td>Tahun lulus</td><td>: {{ $application->graduation_year ?? '—' }}</td></tr>
    </table>

    <div class="section-head">Bagian 2: Daftar Mata Kuliah</div>
    <p style="margin: 0 0 6px; text-align: justify;">
        Pada bagian 2 ini, cantumkan Daftar Mata Kuliah pada Program Studi yang saudara ajukan untuk memperoleh pengakuan berdasarkan kompetensi yang sudah saudara peroleh dari pendidikan formal sebelumnya (melalui Transfer sks), dan dari pendidikan nonformal, informal atau pengalaman kerja (melalui asesmen untuk Perolehan sks), dengan cara memberi tanda pada pilihan Ya atau Tidak.
    </p>
    <div style="font-weight: bold; margin-bottom: 6px;">Daftar Mata Kuliah Program Studi {{ $prodi?->name ?? '—' }}</div>

    <table class="grid">
        <thead>
            <tr>
                <th style="width:28px;">No</th>
                <th style="width:75px;">Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th style="width:35px;">sks</th>
                <th style="width:75px;">Mengajukan RPL</th>
                <th style="width:110px;">Keterangan<br><span style="font-weight:normal; font-size:8.5px;">(Isikan: Transfer sks/Perolehan sks)</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $i => $course)
                @php $applied = in_array($course->id, $submittedCourseIds, true); @endphp
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td style="text-align:center;">{{ $course->credits }}</td>
                    <td style="text-align:center;">{{ $applied ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align:center;">{{ $applied ? $recognitionType : '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin: 12px 0 4px;">Bersama ini saya mengajukan permohonan untuk dapat mengikuti Rekognisi Pembelajaran Lampau (RPL) dan dengan ini saya menyatakan bahwa:</p>
    <ol style="margin: 0 0 12px; padding-left: 20px; text-align: justify;">
        <li>semua informasi yang saya tuliskan adalah sepenuhnya benar dan saya bertanggung-jawab atas seluruh data dalam formulir ini, dan apabila dikemudian hari ternyata informasi yang saya sampaikan tersebut adalah tidak benar, maka saya bersedia menerima sangsi sesuai dengan ketentuan yang berlaku;</li>
        <li>saya memberikan ijin kepada pihak pengelola program RPL, untuk melakukan pemeriksaan kebenaran informasi yang saya berikan dalam formulir aplikasi ini kepada seluruh pihak yang terkait dengan jenjang akademik sebelumnya dan kepada perusahaan tempat saya bekerja sebelumnya dan atau saat ini saya bekerja; dan</li>
        <li>saya akan mengikuti proses asesmen sesuai dengan jadwal/waktu yang ditetapkan oleh Perguruan Tinggi.</li>
    </ol>

    <table class="no-border" style="margin-top: 16px;">
        <tr>
            <td style="width: 55%;"></td>
            <td style="text-align: left;">
                Madura, {{ now()->translatedFormat('d F Y') }}<br>
                Tanda tangan Pemohon:<br><br><br><br>
                <strong>({{ strtoupper($application->full_name ?? $student?->name ?? '________________________') }})</strong>
            </td>
        </tr>
    </table>

    <div style="margin-top: 14px;">
        <div style="font-weight: bold; margin-bottom: 3px;">Lampiran yang disertakan:</div>
        <ol style="margin: 0; padding-left: 18px;">
            <li>Formulir Evaluasi Diri sesuai dengan Daftar Mata Kuliah yang diajukan untuk RPL disertai dengan bukti pendukung pemenuhan Capaian Pembelajarannya.</li>
            <li>Daftar Riwayat Hidup (lihat Form 7/F07)</li>
            <li>Ijazah dan Transkrip Nilai</li>
            <li>lainnya/sebutkan...</li>
        </ol>
    </div>
</body>
</html>

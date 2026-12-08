<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 18mm 18mm 18mm 18mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.45; }
        .chk { font-family: 'DejaVu Sans', sans-serif; }
        .section-title { font-weight: bold; text-decoration: underline; margin: 12px 0 6px; font-size: 11pt; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 9.5pt; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 4px 6px; text-align: left; vertical-align: top; }
        table.grid th { background: #f2f2f2; font-weight: bold; text-align: center; }
        table.no-border { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.no-border td { border: none; padding: 2px 4px; vertical-align: top; }
        .sign-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .sign-table td { border: none; width: 50%; vertical-align: top; }
    </style>
</head>
<body>
    @include('document-export::pdf._kop')

    <div style="font-weight: bold; margin-bottom: 8px;">Formulir Daftar Riwayat Hidup Pemohon (Form 7/F07)</div>
    <div style="text-align: center; font-weight: bold; margin-bottom: 12px; font-size: 11px;">
        FORMULIR DAFTAR RIWAYAT HIDUP (<em>CURRICULUM VITAE</em>)
    </div>

    <div class="section-title">IDENTITAS DIRI</div>
    @php $emp = $application->employment_status; @endphp
    <table class="no-border">
        <tr><td style="width: 185px;">Nama</td><td>: {{ $application->full_name ?? $application->student?->name ?? '—' }}</td></tr>
        <tr><td>Tempat dan Tanggal Lahir</td><td>: {{ $application->birth_place ?? '—' }}, {{ $application->birth_date?->format('d F Y') ?? '—' }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>: {{ $application->gender ?? '—' }}</td></tr>
        <tr><td>Status Perkawinan</td><td>: {{ $application->marital_status ?? '—' }}</td></tr>
        <tr><td>Agama</td><td>: {{ $application->religion ?? '—' }}</td></tr>
        <tr><td>Institusi Tempat Bekerja</td><td>: {{ $application->work_institution ?? '—' }}</td></tr>
        <tr><td>Jabatan</td><td>: {{ $application->work_position ?? '—' }}</td></tr>
        <tr>
            <td>Status Pekerjaan</td>
            <td>:
                <span class="chk">{!! $emp === 'pegawai_tetap' ? '&#9745;' : '&#9744;' !!}</span> pegawai tetap &nbsp;&nbsp;
                <span class="chk">{!! $emp === 'pegawai_honorer' ? '&#9745;' : '&#9744;' !!}</span> pegawai honorer<br>
                &nbsp;&nbsp;<span class="chk">{!! $emp === 'pegawai_negeri_sipil' ? '&#9745;' : '&#9744;' !!}</span> pegawai negeri sipil &nbsp;&nbsp;
                <span class="chk">{!! $emp === 'lainnya' ? '&#9745;' : '&#9744;' !!}</span> lainnya{{ $application->employment_status_other ? ': '.$application->employment_status_other : '............' }}
            </td>
        </tr>
        <tr><td>Alamat Tempat Bekerja</td><td>: {{ $application->work_address ?? '—' }}</td></tr>
        <tr><td>Telp./Faks.</td><td>: {{ $application->work_phone ?? '—' }}</td></tr>
        <tr><td>Alamat Rumah</td><td>: {{ $application->address ?? '—' }}</td></tr>
        <tr><td>Telp./HP</td><td>: {{ $application->phone_mobile ?? '—' }}</td></tr>
        <tr><td>Alamat e-mail</td><td>: {{ $application->student?->email ?? '—' }}</td></tr>
    </table>

    <div class="section-title">RIWAYAT PENDIDIKAN</div>
    <table class="grid">
        <thead><tr><th style="width:30px;">NO</th><th>Nama Sekolah</th><th style="width:70px;">Tahun Lulus</th><th>Jurusan/Program Studi</th><th style="width:110px;">Lampiran</th></tr></thead>
        <tbody>
            @forelse($application->educations as $i => $row)
                <tr><td style="text-align:center;">{{ $i + 1 }}.</td><td>{{ $row->school_name }}</td><td style="text-align:center;">{{ $row->graduation_year }}</td><td>{{ $row->major }}</td><td>{{ $row->attachment_link ?? ($row->attachment_path ? 'File Terlampir' : '—') }}</td></tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">-</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">PELATIHAN PROFESIONAL</div>
    <table class="grid">
        <thead><tr><th style="width:50px;">Tahun</th><th>Nama Pelatihan (dalam/luar negeri) dan disebutkan uraian materinya</th><th>Penyelenggara</th><th style="width:85px;">Jangka waktu</th><th style="width:105px;">Lampiran</th></tr></thead>
        <tbody>
            @forelse($application->trainings as $row)
                <tr><td style="text-align:center;">{{ $row->year }}</td><td>{{ $row->title }}</td><td>{{ $row->organizer }}</td><td>{{ $row->duration }}</td><td>{{ $row->attachment_link ?? ($row->attachment_path ? 'File Terlampir' : '—') }}</td></tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">-</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">KONFERENSI/SEMINAR/LOKAKARYA/SIMPOSIUM</div>
    <table class="grid">
        <thead><tr><th style="width:50px;">Tahun</th><th>Judul Seminar/lokakarya/simposium</th><th>Penyelenggara</th><th style="width:85px;">Status keikutsertaan</th><th style="width:105px;">Lampiran</th></tr></thead>
        <tbody>
            @forelse($application->seminars as $row)
                <tr><td style="text-align:center;">{{ $row->year }}</td><td>{{ $row->title }}</td><td>{{ $row->organizer }}</td><td style="text-align:center;">{{ $row->role_status }}</td><td>{{ $row->attachment_link ?? ($row->attachment_path ? 'File Terlampir' : '—') }}</td></tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">-</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">PENGHARGAAN/PIAGAM</div>
    <table class="grid">
        <thead><tr><th style="width:50px;">Tahun</th><th>Bentuk Penghargaan</th><th>Pemberi Penghargaan</th><th style="width:110px;">Lampiran</th></tr></thead>
        <tbody>
            @forelse($application->awards as $row)
                <tr><td style="text-align:center;">{{ $row->year }}</td><td>{{ $row->title }}</td><td>{{ $row->issuer }}</td><td>{{ $row->attachment_link ?? ($row->attachment_path ? 'File Terlampir' : '—') }}</td></tr>
            @empty
                <tr><td colspan="4" style="text-align:center;">-</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">ORGANISASI PROFESI/ILMIAH</div>
    <table class="grid">
        <thead><tr><th style="width:50px;">Tahun</th><th>Jenis/Nama Organisasi</th><th>Jabatan/jenjang keanggotaan</th><th style="width:110px;">Lampiran</th></tr></thead>
        <tbody>
            @forelse($application->organizations as $row)
                <tr><td style="text-align:center;">{{ $row->year }}</td><td>{{ $row->name }}</td><td>{{ $row->position }}</td><td>{{ $row->attachment_link ?? ($row->attachment_path ? 'File Terlampir' : '—') }}</td></tr>
            @empty
                <tr><td colspan="4" style="text-align:center;">-</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">DAFTAR RIWAYAT PEKERJAAN/PENGALAMAN KERJA</div>
    <table class="grid">
        <thead><tr><th style="width:28px;">No</th><th>Nama dan Alamat Institusi/Perusahaan</th><th style="width:85px;">Periode Bekerja</th><th>Posisi/jabatan</th><th>Uraian Tugas utama pada posisi pekerjaan tersebut</th><th style="width:100px;">Lampiran</th></tr></thead>
        <tbody>
            @forelse($application->workExperiences as $i => $row)
                <tr><td style="text-align:center;">{{ $i + 1 }}.</td><td>{{ $row->institution }}</td><td>{{ $row->period }}</td><td>{{ $row->position }}</td><td>{{ $row->main_duties }}</td><td>{{ $row->attachment_link ?? ($row->attachment_path ? 'File Terlampir' : '—') }}</td></tr>
            @empty
                <tr><td colspan="6" style="text-align:center;">-</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 10px; text-align: justify;">Saya menyatakan bahwa semua keterangan dalam Daftar Riwayat Hidup (<em>Curriculum Vitae</em>) ini adalah sepenuhnya benar dan saya bertanggung-jawab atas seluruh data dalam formulir ini dan apabila dikemudian hari ternyata informasi yang saya sampaikan tersebut adalah tidak benar, maka saya bersedia menerima sanksi sesuai dengan ketentuan yang berlaku dan apabila terdapat kesalahan, saya bersedia mempertanggungjawabkannya.</p>

    <table class="sign-table">
        <tr>
            <td>
                Mengetahui,<br>
                {{ $application->supervisor_position ?? 'Atasan Langsung' }}<br><br><br><br>
                <strong>{{ $application->supervisor_name ?? '________________________' }}</strong>
            </td>
            <td style="text-align: center;">
                Bangkalan, {{ now()->translatedFormat('d F Y') }}<br>
                Yang Menyatakan,<br><br><br><br>
                <strong>{{ $application->full_name ?? $application->student?->name ?? '________________________' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 20mm 20mm 20mm 20mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.45; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 11pt; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 5px 7px; text-align: left; vertical-align: top; }
        table.grid th { background: #f2f2f2; font-weight: bold; }
    </style>
</head>
<body>
    @include('document-export::pdf._kop')

    <div style="font-weight: bold; font-size: 11pt; margin-bottom: 6px;">Formulir Biodata Asesor Akademisi (Form 4/F04)</div>

    <div style="text-align: center; font-weight: bold; margin: 8px 0 10px; font-size: 13.5pt; line-height: 1.35;">
        ASESOR / PENILAI PROGRAM STUDI<br>
        {{ strtoupper($profile->university_name) }}
    </div>

    @if($profile->photo_path && file_exists(storage_path('app/public/' . $profile->photo_path)))
        <div style="text-align: center; margin-bottom: 12px;">
            <img src="{{ storage_path('app/public/' . $profile->photo_path) }}" style="width: 90px; height: 115px; object-fit: cover; border: 1px solid #000;" alt="Foto Asesor">
        </div>
    @endif

    <table class="grid">
        <thead>
            <tr><th style="width: 32px; text-align:center;">No</th><th style="width: 220px;">Identitas</th><th>Keterangan</th></tr>
        </thead>
        <tbody>
            <tr><td style="text-align:center;">1</td><td>Nama Lengkap</td><td>{{ $profile->full_name_with_titles }}</td></tr>
            <tr><td style="text-align:center;">2</td><td>Jenis Kelamin</td><td>{{ $profile->gender }}</td></tr>
            <tr><td style="text-align:center;">3</td><td>Pangkat/Golongan</td><td>{{ $profile->rank_grade }}</td></tr>
            <tr><td style="text-align:center;">4</td><td>Jabatan Fungsional Akademik</td><td>{{ $profile->academic_position }}</td></tr>
            <tr><td style="text-align:center;">5</td><td>NIP/NIDN</td><td>{{ $profile->nip_nidn }}</td></tr>
            <tr><td style="text-align:center;">6</td><td>Tempat dan Tanggal Lahir</td><td>{{ $profile->birth_place }}, {{ $profile->birth_date?->format('d F Y') }}</td></tr>
            <tr><td style="text-align:center;">7</td><td>E-Mail</td><td>{{ $profile->user?->email ?? '—' }}</td></tr>
            <tr><td style="text-align:center;">8</td><td>Nomor Telpon / HP</td><td>{{ $profile->phone }}</td></tr>
            <tr><td style="text-align:center;">9</td><td>Nama Perguruan Tinggi</td><td>{{ $profile->university_name }}</td></tr>
            <tr><td style="text-align:center;">10</td><td>Alamat Perguruan Tinggi</td><td>{{ $profile->university_address }}</td></tr>
            <tr><td style="text-align:center;">11</td><td>Alamat Rumah</td><td>{{ $profile->home_address }}</td></tr>
            <tr><td style="text-align:center;">12</td><td>Nomor Telp / fax</td><td>{{ $profile->office_phone_fax ?? '-' }}</td></tr>
            <tr><td style="text-align:center;">13</td><td>Pendidikan Terakhir<br>Bidang Keilmuan/Program Studi</td><td>{{ $profile->last_education_field }}</td></tr>
            <tr><td style="text-align:center;">14</td><td>Keanggotaan pada asosiasi Profesi</td><td>{{ $profile->association_name ?? '—' }}<br>Nomor Keanggotaan : {{ $profile->association_number ?? '-' }}</td></tr>
        </tbody>
    </table>

    <table style="width:100%; border-collapse: collapse; margin-top: 20px;">
        <tr>
            <td style="width: 55%; border: none;"></td>
            <td style="border: none; text-align: left; vertical-align: top;">
                Bangkalan, {{ now()->translatedFormat('F Y') }}<br><br><br><br>
                <strong>{{ $profile->full_name_with_titles }}</strong><br>
                NIP. {{ $profile->nip_nidn }}
            </td>
        </tr>
    </table>
</body>
</html>

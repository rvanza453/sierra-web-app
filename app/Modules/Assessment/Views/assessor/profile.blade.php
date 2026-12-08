@extends('layouts.app')

@section('title', 'Biodata Asesor (F04) — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Biodata Asesor Akademisi (Form F04)</h1>
        <p class="mt-1 text-sm text-slate-600">Lengkapi biodata ini <strong>sekali saja</strong> sebelum melakukan penilaian mahasiswa. Data ini digunakan otomatis untuk mencetak dokumen F04.</p>
    </div>

    <form method="POST" action="{{ route('assessor.profile.update') }}" enctype="multipart/form-data" class="card-surface p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                <input name="full_name_with_titles" type="text" required value="{{ old('full_name_with_titles', $profile->full_name_with_titles) }}"
                       placeholder="Dr. Ahmad Assessor, M.Kom." class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                <select name="gender" required class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
                    <option value="">Pilih...</option>
                    <option value="Laki-laki" @selected(old('gender', $profile->gender) === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('gender', $profile->gender) === 'Perempuan')>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pangkat / Golongan *</label>
                <input name="rank_grade" type="text" required value="{{ old('rank_grade', $profile->rank_grade) }}"
                       placeholder="Penata Tingkat 1 / IIId" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Fungsional Akademik *</label>
                <input name="academic_position" type="text" required value="{{ old('academic_position', $profile->academic_position) }}"
                       placeholder="Lektor" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">NIP / NIDN *</label>
                <input name="nip_nidn" type="text" required value="{{ old('nip_nidn', $profile->nip_nidn) }}"
                       placeholder="198604012014042001 / 0001048604" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir *</label>
                <input name="birth_place" type="text" required value="{{ old('birth_place', $profile->birth_place) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
                <input name="birth_date" type="date" required value="{{ old('birth_date', $profile->birth_date?->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telpon / HP *</label>
                <input name="phone" type="text" required value="{{ old('phone', $profile->phone) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perguruan Tinggi *</label>
                <input name="university_name" type="text" required value="{{ old('university_name', $profile->university_name) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Perguruan Tinggi *</label>
                <input name="university_address" type="text" required value="{{ old('university_address', $profile->university_address) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Rumah *</label>
                <input name="home_address" type="text" required value="{{ old('home_address', $profile->home_address) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telp / Fax Kantor</label>
                <input name="office_phone_fax" type="text" value="{{ old('office_phone_fax', $profile->office_phone_fax) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pendidikan Terakhir (Bidang Keilmuan) *</label>
                <input name="last_education_field" type="text" required value="{{ old('last_education_field', $profile->last_education_field) }}"
                       placeholder="Doktor Ilmu Hukum" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keanggotaan Asosiasi Profesi</label>
                <input name="association_name" type="text" value="{{ old('association_name', $profile->association_name) }}"
                       placeholder="Nama Asosiasi" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Keanggotaan Asosiasi</label>
                <input name="association_number" type="text" value="{{ old('association_number', $profile->association_number) }}"
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pas Foto Resmi Asesor (Wajib, JPG/PNG Maks 3MB) {{ $profile->photo_path ? '' : '*' }}</label>
                <div class="flex flex-wrap items-center gap-4">
                    @if($profile->photo_path)
                        <img src="{{ Storage::url($profile->photo_path) }}" alt="Foto Asesor" class="w-16 h-20 object-cover rounded-lg border border-[#E2E8F0]">
                    @endif
                    <input name="photo" type="file" accept=".jpg,.jpeg,.png" @required(!$profile->photo_path)
                           class="text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E2E8F0] file:bg-slate-50">
                </div>
                @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            @if($profile->exists)
                <div class="flex items-center gap-2">
                    <a href="{{ route('export.assessor.f04', [$profile, 'format' => 'docx']) }}"
                       class="rounded-xl border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white px-4 py-2 text-xs font-semibold transition-colors">
                        Unduh F04 (Word)
                    </a>
                    <a href="{{ route('export.assessor.f04', [$profile, 'format' => 'pdf']) }}"
                       class="rounded-xl border border-red-600 text-red-600 hover:bg-red-600 hover:text-white px-4 py-2 text-xs font-semibold transition-colors">
                        Unduh F04 (PDF)
                    </a>
                </div>
            @else
                <span></span>
            @endif
            <button type="submit" class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-6 py-2.5 text-sm font-semibold text-white cursor-pointer">
                Simpan Biodata Asesor
            </button>
        </div>
    </form>
</div>
@endsection

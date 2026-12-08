@extends('layouts.app')

@section('title', 'Pengajuan RPL E-Portofolio — SIERRA RPL UTM')

@section('content')
@php
    $evidencesByCourse = $application->evidences->groupBy('course_id');
    $profileComplete = !empty($application->full_name) && !empty($application->nik) && !empty($application->birth_place);
    $hasDiploma = !empty($application->diploma_path) || !empty($application->diploma_drive_link);
    $cvCount = $application->educations->count() + $application->trainings->count() + $application->seminars->count()
        + $application->awards->count() + $application->organizations->count() + $application->workExperiences->count();
    $initialStep = (int) request('step', $profileComplete ? 3 : 1);
    $initialTab = request('tab', 'educations');
@endphp

<div class="space-y-6" id="rpl-wizard" data-initial-step="{{ $initialStep }}" data-initial-tab="{{ $initialTab }}">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengajuan RPL E-Portofolio</h1>
            <p class="mt-1 text-sm text-slate-600">Lengkapi 4 langkah berikut secara berurutan. Anda dapat menyimpan setiap bagian kapan saja.</p>
        </div>
        <span class="px-3 py-1.5 text-xs font-bold uppercase rounded-lg bg-[#EAB308]/20 text-slate-900 border border-[#EAB308] self-start sm:self-auto">
            Status: {{ $application->status }}
        </span>
    </div>

    {{-- 4-Step Segmented Stepper --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <button type="button" data-step-btn="1" class="step-btn text-left p-3.5 rounded-xl border transition-all cursor-pointer">
            <div class="text-[11px] font-bold uppercase tracking-wider opacity-75">Langkah 1</div>
            <div class="text-sm font-semibold mt-0.5">Biodata & Pendidikan</div>
        </button>
        <button type="button" data-step-btn="2" class="step-btn text-left p-3.5 rounded-xl border transition-all cursor-pointer">
            <div class="text-[11px] font-bold uppercase tracking-wider opacity-75">Langkah 2</div>
            <div class="text-sm font-semibold mt-0.5">Riwayat Hidup ({{ $cvCount }})</div>
        </button>
        <button type="button" data-step-btn="3" class="step-btn text-left p-3.5 rounded-xl border transition-all cursor-pointer">
            <div class="text-[11px] font-bold uppercase tracking-wider opacity-75">Langkah 3</div>
            <div class="text-sm font-semibold mt-0.5">Bukti Matkul ({{ $application->evidences->count() }})</div>
        </button>
        <button type="button" data-step-btn="4" class="step-btn text-left p-3.5 rounded-xl border transition-all cursor-pointer">
            <div class="text-[11px] font-bold uppercase tracking-wider opacity-75">Langkah 4</div>
            <div class="text-sm font-semibold mt-0.5">Review & Kumpulkan</div>
        </button>
    </div>

    {{-- STEP 1: Biodata, Pendidikan Sebelumnya & Pekerjaan --}}
    <div data-step-panel="1" class="step-panel space-y-6">
        <form method="POST" action="{{ route('student.rpl.profile.save') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="card-surface p-6 space-y-4">
                <div class="border-b border-[#E2E8F0] pb-3">
                    <h2 class="text-base font-bold text-[#004aab]">A. Identitas Pribadi (F02 & F07)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pastikan nama lengkap dan gelar (jika ada) sesuai dokumen resmi.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input name="full_name" type="text" required value="{{ old('full_name', $application->full_name) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIK *</label>
                        <input name="nik" type="text" required value="{{ old('nik', $application->nik) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir</label>
                        <input name="birth_place" type="text" value="{{ old('birth_place', $application->birth_place) }}" @disabled(!$application->isEditable())
                               placeholder="Sumenep" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                        <input name="birth_date" type="date" value="{{ old('birth_date', $application->birth_date?->format('Y-m-d')) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                        <select name="gender" @disabled(!$application->isEditable()) class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                            <option value="">Pilih...</option>
                            <option value="Laki-laki" @selected(old('gender', $application->gender) === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('gender', $application->gender) === 'Perempuan')>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Perkawinan</label>
                        <select name="marital_status" @disabled(!$application->isEditable()) class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                            <option value="">Pilih...</option>
                            @foreach(['Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati'] as $st)
                                <option value="{{ $st }}" @selected(old('marital_status', $application->marital_status) === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Agama</label>
                        <select name="religion" @disabled(!$application->isEditable()) class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                            <option value="">Pilih...</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $ag)
                                <option value="{{ $ag }}" @selected(old('religion', $application->religion) === $ag)>{{ $ag }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kebangsaan</label>
                        <input name="nationality" type="text" value="{{ old('nationality', $application->nationality ?? 'INDONESIA') }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
                        <input name="phone_mobile" type="text" value="{{ old('phone_mobile', $application->phone_mobile) }}" @disabled(!$application->isEditable())
                               placeholder="0823..." class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Rumah *</label>
                        <input name="address" type="text" required value="{{ old('address', $application->address) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Pos</label>
                        <input name="postal_code" type="text" value="{{ old('postal_code', $application->postal_code) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telp. Rumah</label>
                        <input name="phone_home" type="text" value="{{ old('phone_home', $application->phone_home) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telp. Kantor</label>
                        <input name="phone_office" type="text" value="{{ old('phone_office', $application->phone_office) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                </div>
            </div>

            <div class="card-surface p-6 space-y-4">
                <div class="border-b border-[#E2E8F0] pb-3">
                    <h2 class="text-base font-bold text-[#004aab]">B. Pendidikan Terakhir & Upload Ijazah (F02)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Maksimal ukuran file {{ $config->max_upload_mb }} MB atau gunakan link Google Drive.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang Terakhir *</label>
                        <input name="last_education" type="text" required value="{{ old('last_education', $application->last_education) }}" @disabled(!$application->isEditable())
                               placeholder="D4 / S1 / SMA" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama PT / Sekolah Asal</label>
                        <input name="previous_university" type="text" value="{{ old('previous_university', $application->previous_university) }}" @disabled(!$application->isEditable())
                               placeholder="Universitas Trunojoyo Madura" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Program Studi / Jurusan</label>
                        <input name="previous_study_program" type="text" value="{{ old('previous_study_program', $application->previous_study_program) }}" @disabled(!$application->isEditable())
                               placeholder="Ilmu Hukum" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun Lulus</label>
                        <input name="graduation_year" type="text" value="{{ old('graduation_year', $application->graduation_year) }}" @disabled(!$application->isEditable())
                               placeholder="2018" class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Upload File Ijazah (Maks {{ $config->max_upload_mb }}MB)</label>
                        <input name="diploma_file" type="file" accept=".pdf,.jpg,.jpeg,.png" @disabled(!$application->isEditable())
                               class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E2E8F0] file:bg-slate-50">
                        @if($application->diploma_path)
                            <a href="{{ Storage::url($application->diploma_path) }}" target="_blank" class="inline-block mt-1.5 text-xs font-semibold text-[#004aab] hover:underline">
                                Lihat File Ijazah Tersimpan &rarr;
                            </a>
                        @endif
                    </div>
                    @if($config->allow_drive_link)
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Atau Link Google Drive Ijazah</label>
                            <input name="diploma_drive_link" type="url" value="{{ old('diploma_drive_link', $application->diploma_drive_link) }}" @disabled(!$application->isEditable())
                                   placeholder="https://drive.google.com/..." class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-surface p-6 space-y-4">
                <div class="border-b border-[#E2E8F0] pb-3">
                    <h2 class="text-base font-bold text-[#004aab]">C. Data Pekerjaan Saat Ini & Atasan (F07)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Digunakan untuk kolom "Mengetahui" pada formulir Daftar Riwayat Hidup.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Institusi Tempat Bekerja</label>
                        <input name="work_institution" type="text" value="{{ old('work_institution', $application->work_institution) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan</label>
                        <input name="work_position" type="text" value="{{ old('work_position', $application->work_position) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Pekerjaan</label>
                        <select name="employment_status" @disabled(!$application->isEditable()) class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                            <option value="">Pilih...</option>
                            <option value="pegawai_tetap" @selected(old('employment_status', $application->employment_status) === 'pegawai_tetap')>Pegawai Tetap</option>
                            <option value="pegawai_negeri_sipil" @selected(old('employment_status', $application->employment_status) === 'pegawai_negeri_sipil')>Pegawai Negeri Sipil (PNS)</option>
                            <option value="pegawai_honorer" @selected(old('employment_status', $application->employment_status) === 'pegawai_honorer')>Pegawai Honorer</option>
                            <option value="lainnya" @selected(old('employment_status', $application->employment_status) === 'lainnya')>Lainnya</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Tempat Bekerja</label>
                        <input name="work_address" type="text" value="{{ old('work_address', $application->work_address) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telp./Faks. Kantor</label>
                        <input name="work_phone" type="text" value="{{ old('work_phone', $application->work_phone) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Atasan (Mengetahui)</label>
                        <input name="supervisor_name" type="text" value="{{ old('supervisor_name', $application->supervisor_name) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Atasan</label>
                        <input name="supervisor_position" type="text" value="{{ old('supervisor_position', $application->supervisor_position) }}" @disabled(!$application->isEditable())
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2 text-sm disabled:bg-slate-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                @if($application->isEditable())
                    <button type="submit" class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-6 py-2.5 text-sm font-semibold text-white cursor-pointer">
                        Simpan Langkah 1
                    </button>
                @else
                    <span></span>
                @endif
                <button type="button" data-step-next="2" class="rounded-xl border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white px-5 py-2.5 text-sm font-semibold transition-colors cursor-pointer">
                    Lanjut ke Riwayat Hidup &rarr;
                </button>
            </div>
        </form>
    </div>

    {{-- STEP 2: Daftar Riwayat Hidup (6 Sub-Tab CV F07) --}}
    <div data-step-panel="2" class="step-panel hidden space-y-5">
        <div class="card-surface p-5">
            <h2 class="text-base font-bold text-[#004aab]">Daftar Riwayat Hidup (Curriculum Vitae — F07)</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Pilih kategori di bawah untuk menambahkan riwayat pendidikan, pelatihan, seminar, piagam, organisasi, dan pengalaman kerja.</p>

            <div class="flex flex-wrap gap-2 border-b border-[#E2E8F0] pb-4">
                @php
                    $cvTabs = [
                        'educations' => 'Pendidikan (' . $application->educations->count() . ')',
                        'trainings' => 'Pelatihan (' . $application->trainings->count() . ')',
                        'seminars' => 'Seminar (' . $application->seminars->count() . ')',
                        'awards' => 'Penghargaan (' . $application->awards->count() . ')',
                        'organizations' => 'Organisasi (' . $application->organizations->count() . ')',
                        'work_experiences' => 'Pengalaman Kerja (' . $application->workExperiences->count() . ')',
                    ];
                @endphp
                @foreach($cvTabs as $tabKey => $tabLabel)
                    <button type="button" data-cv-tab-btn="{{ $tabKey }}"
                            class="cv-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold border transition-colors cursor-pointer">
                        {{ $tabLabel }}
                    </button>
                @endforeach
            </div>

            {{-- Tab 1: Pendidikan --}}
            <div data-cv-panel="educations" class="cv-panel pt-5 space-y-4 hidden">
                @if($application->isEditable())
                    <form method="POST" action="{{ route('student.rpl.history.store', 'educations') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                        @csrf
                        <div><label class="block text-xs font-semibold mb-1">Nama Sekolah / PT</label><input name="school_name" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Tahun Lulus</label><input name="graduation_year" required placeholder="2018" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Jurusan / Prodi</label><input name="major" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <x-cv-attachment-inputs :config="$config" />
                        <div class="flex items-end"><button type="submit" class="w-full rounded-lg bg-[#004aab] text-white px-4 py-2 text-xs font-semibold cursor-pointer">+ Tambah</button></div>
                    </form>
                @endif
                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl text-xs">
                    @forelse($application->educations as $item)
                        <div class="p-3 flex justify-between items-center gap-3">
                            <div>
                                <strong>{{ $item->school_name }}</strong> ({{ $item->graduation_year }}) — {{ $item->major }}
                                @if($item->attachment_link) · <a href="{{ $item->attachment_link }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">Link Lampiran</a> @endif
                                @if($item->attachment_path) · <a href="{{ Storage::url($item->attachment_path) }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">File Lampiran</a> @endif
                            </div>
                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.history.destroy', ['educations', $item->id]) }}">@csrf @method('DELETE')<button class="text-red-600 font-semibold cursor-pointer">Hapus</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-500">Belum ada riwayat pendidikan ditambahkan.</div>
                    @endforelse
                </div>
            </div>

            {{-- Tab 2: Pelatihan --}}
            <div data-cv-panel="trainings" class="cv-panel pt-5 space-y-4 hidden">
                @if($application->isEditable())
                    <form method="POST" action="{{ route('student.rpl.history.store', 'trainings') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div><label class="block text-xs font-semibold mb-1">Tahun</label><input name="year" required placeholder="2021" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-semibold mb-1">Nama Pelatihan & Materi</label><input name="title" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Penyelenggara</label><input name="organizer" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Jangka Waktu</label><input name="duration" required placeholder="Maret 2021" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <x-cv-attachment-inputs :config="$config" />
                        <div class="flex items-end"><button type="submit" class="w-full rounded-lg bg-[#004aab] text-white px-4 py-2 text-xs font-semibold cursor-pointer">+ Tambah</button></div>
                    </form>
                @endif
                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl text-xs">
                    @forelse($application->trainings as $item)
                        <div class="p-3 flex justify-between items-center gap-3">
                            <div>
                                <strong>{{ $item->year }}</strong> · {{ $item->title }} ({{ $item->organizer }}, {{ $item->duration }})
                                @if($item->attachment_link) · <a href="{{ $item->attachment_link }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">Link Lampiran</a> @endif
                                @if($item->attachment_path) · <a href="{{ Storage::url($item->attachment_path) }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">File Lampiran</a> @endif
                            </div>
                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.history.destroy', ['trainings', $item->id]) }}">@csrf @method('DELETE')<button class="text-red-600 font-semibold cursor-pointer">Hapus</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-500">Belum ada riwayat pelatihan.</div>
                    @endforelse
                </div>
            </div>

            {{-- Tab 3: Seminar --}}
            <div data-cv-panel="seminars" class="cv-panel pt-5 space-y-4 hidden">
                @if($application->isEditable())
                    <form method="POST" action="{{ route('student.rpl.history.store', 'seminars') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div><label class="block text-xs font-semibold mb-1">Tahun</label><input name="year" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-semibold mb-1">Judul Seminar/Lokakarya</label><input name="title" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Penyelenggara</label><input name="organizer" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Status</label><select name="role_status" required class="w-full rounded-lg border border-[#E2E8F0] px-2 py-2 text-xs"><option value="Peserta">Peserta</option><option value="Panitia">Panitia</option><option value="Pembicara">Pembicara</option></select></div>
                        <x-cv-attachment-inputs :config="$config" />
                        <div class="flex items-end"><button type="submit" class="w-full rounded-lg bg-[#004aab] text-white px-4 py-2 text-xs font-semibold cursor-pointer">+ Tambah</button></div>
                    </form>
                @endif
                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl text-xs">
                    @forelse($application->seminars as $item)
                        <div class="p-3 flex justify-between items-center gap-3">
                            <div>
                                <strong>{{ $item->year }}</strong> · {{ $item->title }} ({{ $item->organizer }} — {{ $item->role_status }})
                                @if($item->attachment_link) · <a href="{{ $item->attachment_link }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">Link Lampiran</a> @endif
                                @if($item->attachment_path) · <a href="{{ Storage::url($item->attachment_path) }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">File Lampiran</a> @endif
                            </div>
                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.history.destroy', ['seminars', $item->id]) }}">@csrf @method('DELETE')<button class="text-red-600 font-semibold cursor-pointer">Hapus</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-500">Belum ada riwayat seminar.</div>
                    @endforelse
                </div>
            </div>

            {{-- Tab 4: Penghargaan --}}
            <div data-cv-panel="awards" class="cv-panel pt-5 space-y-4 hidden">
                @if($application->isEditable())
                    <form method="POST" action="{{ route('student.rpl.history.store', 'awards') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                        @csrf
                        <div><label class="block text-xs font-semibold mb-1">Tahun</label><input name="year" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Bentuk Penghargaan</label><input name="title" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Pemberi Penghargaan</label><input name="issuer" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <x-cv-attachment-inputs :config="$config" />
                        <div class="flex items-end"><button type="submit" class="w-full rounded-lg bg-[#004aab] text-white px-4 py-2 text-xs font-semibold cursor-pointer">+ Tambah</button></div>
                    </form>
                @endif
                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl text-xs">
                    @forelse($application->awards as $item)
                        <div class="p-3 flex justify-between items-center gap-3">
                            <div>
                                <strong>{{ $item->year }}</strong> · {{ $item->title }} ({{ $item->issuer }})
                                @if($item->attachment_link) · <a href="{{ $item->attachment_link }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">Link Lampiran</a> @endif
                                @if($item->attachment_path) · <a href="{{ Storage::url($item->attachment_path) }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">File Lampiran</a> @endif
                            </div>
                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.history.destroy', ['awards', $item->id]) }}">@csrf @method('DELETE')<button class="text-red-600 font-semibold cursor-pointer">Hapus</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-500">Belum ada data penghargaan/piagam.</div>
                    @endforelse
                </div>
            </div>

            {{-- Tab 5: Organisasi --}}
            <div data-cv-panel="organizations" class="cv-panel pt-5 space-y-4 hidden">
                @if($application->isEditable())
                    <form method="POST" action="{{ route('student.rpl.history.store', 'organizations') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                        @csrf
                        <div><label class="block text-xs font-semibold mb-1">Tahun</label><input name="year" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Nama Organisasi</label><input name="name" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Jabatan / Keanggotaan</label><input name="position" required placeholder="Anggota" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <x-cv-attachment-inputs :config="$config" />
                        <div class="flex items-end"><button type="submit" class="w-full rounded-lg bg-[#004aab] text-white px-4 py-2 text-xs font-semibold cursor-pointer">+ Tambah</button></div>
                    </form>
                @endif
                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl text-xs">
                    @forelse($application->organizations as $item)
                        <div class="p-3 flex justify-between items-center gap-3">
                            <div>
                                <strong>{{ $item->year }}</strong> · {{ $item->name }} ({{ $item->position }})
                                @if($item->attachment_link) · <a href="{{ $item->attachment_link }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">Link Lampiran</a> @endif
                                @if($item->attachment_path) · <a href="{{ Storage::url($item->attachment_path) }}" target="_blank" class="text-[#004aab] font-semibold hover:underline">File Lampiran</a> @endif
                            </div>
                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.history.destroy', ['organizations', $item->id]) }}">@csrf @method('DELETE')<button class="text-red-600 font-semibold cursor-pointer">Hapus</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-500">Belum ada data organisasi profesi/ilmiah.</div>
                    @endforelse
                </div>
            </div>

            {{-- Tab 6: Pengalaman Kerja --}}
            <div data-cv-panel="work_experiences" class="cv-panel pt-5 space-y-4 hidden">
                @if($application->isEditable())
                    <form method="POST" action="{{ route('student.rpl.history.store', 'work_experiences') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                        @csrf
                        <div><label class="block text-xs font-semibold mb-1">Nama & Alamat Institusi</label><input name="institution" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Periode Bekerja</label><input name="period" required placeholder="01/02/2020 s/d sekarang" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Posisi / Jabatan</label><input name="position" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <div><label class="block text-xs font-semibold mb-1">Uraian Tugas Utama</label><input name="main_duties" required class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs"></div>
                        <x-cv-attachment-inputs :config="$config" />
                        <div class="sm:col-span-2"><button type="submit" class="rounded-lg bg-[#004aab] text-white px-4 py-2 text-xs font-semibold cursor-pointer">+ Tambah Pengalaman Kerja</button></div>
                    </form>
                @endif
                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl text-xs">
                    @forelse($application->workExperiences as $item)
                        <div class="p-3 flex justify-between items-start gap-3">
                            <div>
                                <div class="font-bold text-slate-900">{{ $item->position }} — {{ $item->institution }}</div>
                                <div class="text-slate-500">{{ $item->period }}</div>
                                <div class="text-slate-700 mt-0.5">{{ $item->main_duties }}</div>
                                @if($item->attachment_link) <a href="{{ $item->attachment_link }}" target="_blank" class="inline-block mt-1 text-[#004aab] font-semibold hover:underline">Link Lampiran &rarr;</a> @endif
                                @if($item->attachment_path) <a href="{{ Storage::url($item->attachment_path) }}" target="_blank" class="inline-block mt-1 text-[#004aab] font-semibold hover:underline">File Lampiran &rarr;</a> @endif
                            </div>
                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.history.destroy', ['work_experiences', $item->id]) }}">@csrf @method('DELETE')<button class="text-red-600 font-semibold cursor-pointer">Hapus</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-slate-500">Belum ada riwayat pengalaman kerja.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <button type="button" data-step-next="1" class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                &larr; Kembali ke Biodata
            </button>
            <button type="button" data-step-next="3" class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-5 py-2.5 text-sm font-semibold text-white cursor-pointer">
                Lanjut ke Bukti Matkul &rarr;
            </button>
        </div>
    </div>

    {{-- STEP 3: Bukti per Mata Kuliah --}}
    @php
        $courseSelections = $application->courseSelections->keyBy('course_id');
        $appliedCourseIds = $courseSelections->where('is_applying', true)->keys()->merge($evidencesByCourse->keys())->unique();
        $openCourseId = (int) request('open_course', 0);
    @endphp
    <div data-step-panel="3" class="step-panel hidden space-y-4">
        <div class="card-surface p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#004aab]">Unggah Bukti RPL per Mata Kuliah</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tentukan apakah Anda mengajukan konversi pada setiap mata kuliah di bawah ini.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1.5 rounded-lg bg-[#004aab]/10 text-[#004aab] text-xs font-bold shrink-0">
                        Diajukan: {{ $appliedCourseIds->count() }} dari {{ $courses->count() }} Matkul
                    </span>
                    <input type="search" id="course-search" placeholder="Cari kode atau nama matkul..."
                           class="w-full sm:w-56 rounded-xl border border-[#E2E8F0] bg-slate-50 px-3.5 py-2 text-sm focus:border-[#004aab] focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="rounded-xl bg-blue-50 border border-blue-200 p-4 text-xs text-blue-950 space-y-1">
                <div class="font-bold text-[#004aab]">Panduan Pengisian Langkah 3:</div>
                <ul class="list-disc list-inside space-y-0.5 text-slate-700">
                    <li>Klik <strong>"Ya, Ajukan Konversi"</strong> pada mata kuliah yang ingin Anda konversikan. Form unggah bukti akan otomatis muncul.</li>
                    <li>Klik <strong>"Tidak Mengajukan"</strong> jika mata kuliah tersebut tidak ingin Anda konversikan.</li>
                    <li>Seluruh mata kuliah yang Anda ajukan konversi akan otomatis masuk ke daftar pengajuan resmi <strong>F02 &amp; F03</strong>.</li>
                </ul>
            </div>
        </div>

        <div class="space-y-3" id="course-accordion-list">
            @forelse($courses as $course)
                @php
                    $items = $evidencesByCourse->get($course->id, collect());
                    $selection = $courseSelections->get($course->id);
                    $isApplying = $selection ? $selection->is_applying : $items->isNotEmpty();
                    $isExplicitNotApplying = $selection && ! $selection->is_applying;
                    $shouldOpen = $openCourseId ? ($openCourseId === $course->id) : $loop->first;
                @endphp
                <details class="course-item card-surface overflow-hidden" data-search="{{ strtolower($course->code . ' ' . $course->name) }}" @if($shouldOpen) open @endif>
                    <summary class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 cursor-pointer hover:bg-slate-50 select-none">
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-[#004aab]/10 text-[#004aab]">{{ $course->code }}</span>
                            <div>
                                <div class="font-semibold text-sm text-slate-900">{{ $course->name }}</div>
                                <div class="text-xs text-slate-500">{{ $course->credits }} SKS · {{ $course->cpmks->count() }} CPMK</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($isApplying)
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Mengajukan Konversi ({{ $items->count() }} Bukti)
                                </span>
                            @elseif($isExplicitNotApplying)
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                    Tidak Mengajukan
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Belum Dipilih
                                </span>
                            @endif
                        </div>
                    </summary>

                    <div class="px-5 pb-5 pt-3 border-t border-[#E2E8F0] space-y-4">
                        @if($application->isEditable())
                            <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 border border-[#E2E8F0] rounded-xl p-3.5">
                                <span class="text-xs font-semibold text-slate-700">Apakah Anda ingin mengajukan konversi RPL untuk mata kuliah ini?</span>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('student.rpl.courses.toggle') }}">
                                        @csrf
                                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                                        <input type="hidden" name="is_applying" value="1">
                                        <button type="submit"
                                                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer {{ $isApplying ? 'bg-[#004aab] text-white border-[#004aab]' : 'bg-white text-[#004aab] border-[#004aab] hover:bg-[#004aab]/5' }}">
                                            Ya, Ajukan Konversi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('student.rpl.courses.toggle') }}">
                                        @csrf
                                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                                        <input type="hidden" name="is_applying" value="0">
                                        <button type="submit"
                                                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer {{ $isExplicitNotApplying ? 'bg-slate-700 text-white border-slate-700' : 'bg-white text-slate-600 border-[#E2E8F0] hover:bg-slate-100' }}">
                                            Tidak Mengajukan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        @if($isApplying)
                            @if($course->cpmks->isNotEmpty())
                                <div class="flex items-center justify-between bg-slate-50 border border-[#E2E8F0] rounded-xl px-4 py-3">
                                    <span class="text-xs font-semibold text-slate-700">Tersedia {{ $course->cpmks->count() }} CPMK pendukung untuk mata kuliah ini.</span>
                                    <button type="button"
                                            class="open-cpmk-btn px-3.5 py-1.5 rounded-lg bg-white border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white text-xs font-semibold transition-colors cursor-pointer"
                                            data-course-name="{{ $course->code }} — {{ $course->name }}"
                                            data-cpmks='@json($course->cpmks->map(fn($c) => ["code" => $c->code, "description" => $c->description])->values())'>
                                        Lihat Detail CPMK ({{ $course->cpmks->count() }})
                                    </button>
                                </div>
                            @endif

                            @if($items->isNotEmpty())
                                <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-xl">
                                    @foreach($items as $ev)
                                        <div class="px-4 py-2.5 flex items-center justify-between gap-3 text-sm">
                                            <div>
                                                <div class="font-medium text-slate-800">
                                                    <span class="text-xs px-2 py-0.5 rounded bg-slate-100 text-slate-600 mr-1.5">{{ $ev->document_type ?? 'Dokumen' }}</span>
                                                    {{ $ev->title }}
                                                </div>
                                                @if($ev->drive_link)
                                                    <a href="{{ $ev->drive_link }}" target="_blank" class="text-xs text-[#004aab] hover:underline">Buka Link Google Drive &rarr;</a>
                                                @elseif($ev->file_path)
                                                    <a href="{{ Storage::url($ev->file_path) }}" target="_blank" class="text-xs text-[#004aab] hover:underline">Lihat File Berkas &rarr;</a>
                                                @endif
                                            </div>
                                            @if($application->isEditable())
                                                <form method="POST" action="{{ route('student.rpl.evidences.destroy', $ev) }}" onsubmit="return confirm('Hapus bukti ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($application->isEditable())
                                <form method="POST" action="{{ route('student.rpl.evidences.store') }}" enctype="multipart/form-data"
                                      class="bg-slate-50/70 border border-dashed border-[#E2E8F0] rounded-xl p-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                                    @csrf
                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Dokumen</label>
                                        <select name="document_type" class="w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                                            @foreach(['Sertifikat', 'Dokumen', 'SK / Surat Tugas', 'Logbook', 'Ijazah / Transkrip', 'Lainnya'] as $dt)
                                                <option value="{{ $dt }}">{{ $dt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul / Nomor Bukti</label>
                                        <input name="title" type="text" required placeholder="Sertifikat Kompetensi"
                                               class="w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">File (Maks {{ $config->max_upload_mb }}MB)</label>
                                        <input name="evidence_file" type="file" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600">
                                    </div>
                                    @if($config->allow_drive_link)
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Atau Link Drive</label>
                                            <input name="drive_link" type="url" placeholder="https://drive.google.com/..."
                                                   class="w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                                        </div>
                                    @endif
                                    <div class="md:col-span-4 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] text-slate-500">* Wajib melampirkan minimal salah satu: <strong>File Bukti</strong> atau <strong>Link Drive</strong>.</span>
                                        <button type="submit" class="rounded-lg bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-xs font-semibold text-white cursor-pointer">
                                            + Tambah Bukti untuk {{ $course->code }}
                                        </button>
                                    </div>
                                </form>
                            @endif
                        @else
                            <div class="text-xs text-slate-500 italic">
                                Pilih <strong>"Ya, Ajukan Konversi"</strong> di atas untuk melihat CPMK dan mengunggah bukti mata kuliah ini.
                            </div>
                        @endif
                    </div>
                </details>
            @empty
                <div class="card-surface p-6 text-center text-sm text-slate-500">Belum ada mata kuliah aktif untuk program studi Anda.</div>
            @endforelse
        </div>

        <div class="flex items-center justify-between pt-2">
            <button type="button" data-step-next="2" class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                &larr; Kembali ke Riwayat Hidup
            </button>
            <button type="button" data-step-next="4" class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-5 py-2.5 text-sm font-semibold text-white cursor-pointer">
                Lanjut ke Review & Kumpulkan &rarr;
            </button>
        </div>
    </div>

    {{-- STEP 4: Review & Kumpulkan --}}
    <div data-step-panel="4" class="step-panel hidden card-surface p-6 space-y-5">
        <div class="border-b border-[#E2E8F0] pb-3">
            <h2 class="text-base font-bold text-[#004aab]">Review & Pengumpulan Pengajuan RPL</h2>
            <p class="text-xs text-slate-500 mt-0.5">Periksa kelengkapan sebelum mengumpulkan. Setelah dikumpulkan, data tidak dapat diubah.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-sm">
            <div class="p-4 rounded-xl bg-slate-50 border border-[#E2E8F0]">
                <div class="text-xs text-slate-500">Biodata Lengkap</div>
                <div class="mt-1 font-bold {{ $profileComplete ? 'text-emerald-700' : 'text-amber-600' }}">{{ $profileComplete ? 'Lengkap' : 'Belum Lengkap' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-[#E2E8F0]">
                <div class="text-xs text-slate-500">Dokumen Ijazah</div>
                <div class="mt-1 font-bold {{ $hasDiploma ? 'text-emerald-700' : 'text-amber-600' }}">{{ $hasDiploma ? 'Tersedia' : 'Belum Diunggah' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-[#E2E8F0]">
                <div class="text-xs text-slate-500">Riwayat Hidup (CV)</div>
                <div class="mt-1 font-bold text-[#004aab]">{{ $cvCount }} Entri</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-[#E2E8F0]">
                <div class="text-xs text-slate-500">Bukti Matkul</div>
                <div class="mt-1 font-bold text-[#004aab]">{{ $application->evidences->count() }} Bukti ({{ $evidencesByCourse->count() }} MK)</div>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
            <strong>Jadwal Auto-Submit:</strong> Jika Anda tidak menekan tombol Kumpulkan, sistem otomatis mengirimkan pengajuan pada
            <strong>{{ $config->evidence_end_at?->format('d M Y H:i') ?? 'Belum diatur' }}</strong>.
        </div>

        <div class="flex items-center justify-between pt-2">
            <button type="button" data-step-next="3" class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                &larr; Kembali ke Bukti Matkul
            </button>
            @if($application->isEditable())
                <form method="POST" action="{{ route('student.rpl.submit') }}" onsubmit="return confirm('Kumpulkan pengajuan RPL sekarang? Data tidak dapat diubah setelah dikumpulkan.')">
                    @csrf
                    <button type="submit" class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-6 py-2.5 text-sm font-semibold text-white cursor-pointer">
                        Kumpulkan Pengajuan RPL
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const wizard = document.getElementById('rpl-wizard');
    const btns = document.querySelectorAll('.step-btn');
    const panels = document.querySelectorAll('.step-panel');

    function showStep(step) {
        btns.forEach(btn => {
            const active = Number(btn.dataset.stepBtn) === Number(step);
            btn.className = 'step-btn text-left p-3.5 rounded-xl border transition-all cursor-pointer ' + (
                active ? 'bg-[#004aab] text-white border-[#004aab] shadow-sm' : 'bg-white text-slate-700 border-[#E2E8F0] hover:bg-slate-50'
            );
        });
        panels.forEach(panel => panel.classList.toggle('hidden', Number(panel.dataset.stepPanel) !== Number(step)));
    }

    btns.forEach(btn => btn.addEventListener('click', () => showStep(btn.dataset.stepBtn)));
    document.querySelectorAll('[data-step-next]').forEach(btn => btn.addEventListener('click', () => showStep(btn.dataset.stepNext)));
    showStep(wizard?.dataset.initialStep || 1);

    const cvBtns = document.querySelectorAll('.cv-tab-btn');
    const cvPanels = document.querySelectorAll('.cv-panel');
    function showCvTab(tab) {
        cvBtns.forEach(b => {
            const active = b.dataset.cvTabBtn === tab;
            b.className = 'cv-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold border transition-colors cursor-pointer ' + (
                active ? 'bg-[#004aab] text-white border-[#004aab]' : 'bg-slate-50 text-slate-700 border-[#E2E8F0] hover:bg-slate-100'
            );
        });
        cvPanels.forEach(p => p.classList.toggle('hidden', p.dataset.cvPanel !== tab));
    }
    cvBtns.forEach(b => b.addEventListener('click', () => showCvTab(b.dataset.cvTabBtn)));
    showCvTab(wizard?.dataset.initialTab || 'educations');

    document.getElementById('course-search')?.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('.course-item').forEach(item => item.classList.toggle('hidden', !item.dataset.search.includes(q)));
    });
});
</script>
<x-cpmk-modal />
@endsection

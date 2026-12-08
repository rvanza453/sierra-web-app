@extends('layouts.app')

@section('title', 'Dashboard — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl bg-[#004aab] text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 shadow-sm">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-[#EAB308] text-slate-950 uppercase tracking-wider">
                {{ str_replace('_', ' ', $user->role) }}
                @if($user->role === 'mahasiswa' && $user->student_type)
                    · {{ strtoupper(str_replace('_', ' ', $user->student_type)) }}
                @endif
            </span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ $user->name }}</h1>
            <p class="mt-1 text-sm text-blue-100">Pantau jadwal aktif dan lanjutkan proses RPL Universitas Trunojoyo Madura.</p>
        </div>

        @if($user->hasRole('mahasiswa'))
            <a href="{{ route('student.rpl.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white text-[#004aab] hover:bg-blue-50 px-5 py-3 text-sm font-bold transition-colors shrink-0 shadow-sm">
                Buka Pengajuan RPL &rarr;
            </a>
        @elseif($user->hasRole('assessor'))
            <a href="{{ route('assessor.applications.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white text-[#004aab] hover:bg-blue-50 px-5 py-3 text-sm font-bold transition-colors shrink-0 shadow-sm">
                Mulai Penilaian &rarr;
            </a>
        @elseif($user->hasRole('admin_fakultas', 'admin_prodi'))
            <a href="{{ route('admin.verification.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-white text-[#004aab] hover:bg-blue-50 px-5 py-3 text-sm font-bold transition-colors shrink-0 shadow-sm">
                Verifikasi & Publish &rarr;
            </a>
        @endif
    </div>

    @if($user->hasRole('admin', 'admin_fakultas', 'admin_prodi'))
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="card-surface p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pengguna</div>
                <div class="mt-2 text-3xl font-extrabold text-[#004aab]">{{ $stats['total_users'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Akun aktif terdaftar di sistem</div>
            </div>
            <div class="card-surface p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengajuan Masuk</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['submitted_apps'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Siap dinilai & diverifikasi</div>
            </div>
            <div class="card-surface p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Banding Menunggu</div>
                <div class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['pending_appeals'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Perlu peninjauan prodi/fakultas</div>
            </div>
        </div>
    @endif

    <div class="card-surface p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Jadwal Tahapan RPL Aktif</h2>
                <p class="text-xs text-slate-500">Seluruh jadwal diatur terpusat dari Master Config.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-semibold text-slate-700">
                Maks Upload: {{ $config->max_upload_mb }} MB
            </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                <div class="text-[11px] font-bold text-[#004aab] uppercase tracking-wider">1. Input & Bukti</div>
                <div class="mt-1.5 font-semibold text-slate-900">
                    {{ $config->evidence_start_at?->format('d M Y') ?? '—' }} – {{ $config->evidence_end_at?->format('d M Y') ?? '—' }}
                </div>
            </div>
            <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                <div class="text-[11px] font-bold text-[#004aab] uppercase tracking-wider">2. Penilaian Assessor</div>
                <div class="mt-1.5 font-semibold text-slate-900">
                    {{ $config->assessment_start_at?->format('d M Y') ?? '—' }} – {{ $config->assessment_end_at?->format('d M Y') ?? '—' }}
                </div>
            </div>
            <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                <div class="text-[11px] font-bold text-[#004aab] uppercase tracking-wider">3. Pengingat Publish</div>
                <div class="mt-1.5 font-semibold text-slate-900">
                    {{ $config->publish_reminder_at?->format('d M Y H:i') ?? '—' }}
                </div>
            </div>
            <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                <div class="text-[11px] font-bold text-[#004aab] uppercase tracking-wider">4. Pengajuan Banding</div>
                <div class="mt-1.5 font-semibold text-slate-900">
                    {{ $config->appeal_start_at?->format('d M Y') ?? '—' }} – {{ $config->appeal_end_at?->format('d M Y') ?? '—' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

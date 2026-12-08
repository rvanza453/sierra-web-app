@extends('layouts.app')

@section('title', 'Master Config & Jadwal Terpadu — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Config & Jadwal Terpadu</h1>
        <p class="mt-1 text-sm text-slate-600">Atur batas unggah berkas dan seluruh jadwal tahapan RPL dalam satu halaman.</p>
    </div>

    <form method="POST" action="{{ route('admin.config.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white border border-[#E2E8F0] rounded-lg p-6 space-y-5">
            <div class="border-b border-[#E2E8F0] pb-3">
                <h2 class="text-base font-semibold text-[#004aab]">1. Konfigurasi Unggah Berkas</h2>
                <p class="text-xs text-slate-500 mt-0.5">Berlaku untuk unggah ijazah, bukti RPL per mata kuliah, dan bukti banding.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="max_upload_mb" class="block text-sm font-medium text-slate-800 mb-1.5">Batas Maksimal File (MB)</label>
                    <input id="max_upload_mb" name="max_upload_mb" type="number" min="1" max="50"
                           value="{{ old('max_upload_mb', $config->max_upload_mb) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none focus:ring-2 focus:ring-[#004aab]/20">
                    @error('max_upload_mb')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2.5 text-sm text-slate-800 cursor-pointer">
                        <input type="checkbox" name="allow_drive_link" value="1"
                               @checked(old('allow_drive_link', $config->allow_drive_link))
                               class="rounded border-[#E2E8F0] text-[#004aab] focus:ring-[#004aab]">
                        <span>Izinkan mahasiswa mengirim bukti via Link Google Drive</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#E2E8F0] rounded-lg p-6 space-y-5">
            <div class="border-b border-[#E2E8F0] pb-3">
                <h2 class="text-base font-semibold text-[#004aab]">2. Master Jadwal Terpadu</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pengaturan waktu mulai hingga penutupan otomatis dan pengingat proses RPL.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="evidence_start_at" class="block text-sm font-medium text-slate-800 mb-1.5">Mulai Input Data & Bukti Mahasiswa</label>
                    <input id="evidence_start_at" name="evidence_start_at" type="datetime-local"
                           value="{{ old('evidence_start_at', $config->evidence_start_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('evidence_start_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="evidence_end_at" class="block text-sm font-medium text-slate-800 mb-1.5">Batas Tutup & Auto-Submit Mahasiswa</label>
                    <input id="evidence_end_at" name="evidence_end_at" type="datetime-local"
                           value="{{ old('evidence_end_at', $config->evidence_end_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('evidence_end_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="assessment_start_at" class="block text-sm font-medium text-slate-800 mb-1.5">Mulai Penilaian Assessor</label>
                    <input id="assessment_start_at" name="assessment_start_at" type="datetime-local"
                           value="{{ old('assessment_start_at', $config->assessment_start_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('assessment_start_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="assessment_end_at" class="block text-sm font-medium text-slate-800 mb-1.5">Batas Akhir Penilaian Assessor</label>
                    <input id="assessment_end_at" name="assessment_end_at" type="datetime-local"
                           value="{{ old('assessment_end_at', $config->assessment_end_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('assessment_end_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="publish_reminder_at" class="block text-sm font-medium text-slate-800 mb-1.5">Pengingat Verifikasi & Publish Admin Fakultas/Prodi</label>
                    <input id="publish_reminder_at" name="publish_reminder_at" type="datetime-local"
                           value="{{ old('publish_reminder_at', $config->publish_reminder_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('publish_reminder_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="appeal_start_at" class="block text-sm font-medium text-slate-800 mb-1.5">Mulai Pengajuan Banding Mahasiswa</label>
                    <input id="appeal_start_at" name="appeal_start_at" type="datetime-local"
                           value="{{ old('appeal_start_at', $config->appeal_start_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('appeal_start_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="appeal_end_at" class="block text-sm font-medium text-slate-800 mb-1.5">Batas Akhir Pengajuan Banding</label>
                    <input id="appeal_end_at" name="appeal_end_at" type="datetime-local"
                           value="{{ old('appeal_end_at', $config->appeal_end_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-md border border-[#E2E8F0] px-3.5 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @error('appeal_end_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="rounded-md bg-[#004aab] hover:bg-[#003985] px-5 py-2.5 text-sm font-semibold text-white transition-colors cursor-pointer">
                Simpan Konfigurasi & Jadwal
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Pengajuan Banding — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Pengajuan Banding Nilai</h1>
        <p class="mt-1 text-sm text-slate-600">Ajukan banding pada mata kuliah tertentu dengan melampirkan bukti pendukung ulang yang lebih kuat (maks {{ $config->max_upload_mb }}MB atau link Drive).</p>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <form method="POST" action="{{ route('student.appeals.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Mata Kuliah yang Dibanding</label>
                <select name="course_id" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                    @foreach($grades as $grade)
                        <option value="{{ $grade->course_id }}">{{ $grade->course?->name }} (Nilai: {{ $grade->final_score }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Alasan Banding</label>
                <input name="reason" type="text" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Bukti Pendukung Ulang (Maks {{ $config->max_upload_mb }}MB)</label>
                <input name="appeal_file" type="file" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600">
            </div>
            @if($config->allow_drive_link)
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1">Atau Link Google Drive</label>
                    <input name="drive_link" type="url" placeholder="https://drive.google.com/..." class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                </div>
            @endif
            <div class="md:col-span-2">
                <button type="submit" class="rounded-md bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                    Ajukan Banding
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-slate-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">Mata Kuliah</th>
                    <th class="px-4 py-3 font-semibold">Alasan</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Nilai Baru</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($appeals as $appeal)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $appeal->course?->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $appeal->reason }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $appeal->status }}</td>
                        <td class="px-4 py-3 font-bold text-[#004aab]">{{ $appeal->new_score ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan banding.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

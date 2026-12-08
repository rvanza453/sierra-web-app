@extends('layouts.app')

@section('title', 'Daftar Mahasiswa Assessor — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Penilaian Assessor</h1>
        <p class="mt-1 text-sm text-slate-600">Daftar mahasiswa RPL yang ditugaskan kepada Anda.</p>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-slate-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama Mahasiswa</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($applications as $app)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $app->full_name ?? $app->student?->name }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-semibold text-slate-700">{{ $app->status }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('assessor.applications.show', $app) }}"
                               class="px-3 py-1.5 text-xs font-semibold rounded-md bg-[#004aab] text-white hover:bg-[#003985]">
                                Nilai Mahasiswa
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Belum ada mahasiswa yang ditugaskan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

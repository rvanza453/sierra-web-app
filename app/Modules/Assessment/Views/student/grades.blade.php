@extends('layouts.app')

@section('title', 'Hasil Nilai RPL — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Hasil Nilai RPL Ter-Publish</h1>
        <p class="mt-1 text-sm text-slate-600">Nilai akhir RPL per mata kuliah setelah diverifikasi dan di-publish oleh Prodi/Fakultas.</p>
    </div>

    @if($application->status !== 'published')
        <div class="bg-white border border-[#E2E8F0] rounded-lg p-6 text-sm text-slate-600">
            Nilai Anda belum di-publish. Status pengajuan saat ini: <strong class="uppercase">{{ $application->status }}</strong>.
        </div>
    @else
        <div class="bg-white border border-[#E2E8F0] rounded-lg overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Mata Kuliah</th>
                        <th class="px-4 py-3 font-semibold">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach($grades as $grade)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $grade->course?->code }}</td>
                            <td class="px-4 py-3">{{ $grade->course?->name }}</td>
                            <td class="px-4 py-3 font-bold text-[#004aab]">{{ $grade->final_score }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

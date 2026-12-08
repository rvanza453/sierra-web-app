@extends('layouts.app')

@section('title', 'Pembagian Assessor — SIERRA RPL UTM')

@section('content')
@php
    $groupedAssignments = $assignments->groupBy('student_id');
@endphp

<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Pembagian Assessor ke Mahasiswa</h1>
        <p class="mt-1 text-sm text-slate-600">Tugaskan satu atau lebih assessor untuk menilai setiap mahasiswa RPL.</p>
    </div>

    <div class="card-surface p-6">
        <form method="POST" action="{{ route('admin.assessor-assignments.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Pilih Mahasiswa</label>
                <select name="student_id" required class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm focus:border-[#004aab] focus:outline-none">
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->nip_nim ?? $student->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-2">Pilih Assessor (bisa lebih dari satu)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                    @foreach($assessors as $assessor)
                        <label class="inline-flex items-center gap-2.5 p-3 rounded-xl border border-[#E2E8F0] bg-slate-50/50 text-sm cursor-pointer hover:bg-slate-50 hover:border-[#004aab]/40 transition-colors">
                            <input type="checkbox" name="assessor_ids[]" value="{{ $assessor->id }}" class="rounded border-slate-300 text-[#004aab] focus:ring-[#004aab]">
                            <span class="font-medium text-slate-800">{{ $assessor->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-5 py-2.5 text-sm font-semibold text-white transition-colors cursor-pointer">
                Simpan Pembagian
            </button>
        </form>
    </div>

    <div class="card-surface overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-[#E2E8F0] text-slate-600">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Mahasiswa</th>
                    <th class="px-5 py-3.5 font-semibold">Assessor Ditugaskan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($groupedAssignments as $studentId => $items)
                    @php $student = $items->first()->student; @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-4 align-top">
                            <div class="font-semibold text-slate-900">{{ $student?->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $student?->nip_nim ?? $student?->email }}</div>
                            @if($student)
                                <form method="POST" action="{{ route('admin.impersonate.start', $student) }}" class="mt-1.5">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-[#004aab] hover:underline cursor-pointer">
                                        Impersonate Mahasiswa
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top">
                            <div class="flex flex-wrap gap-2">
                                @foreach($items as $assignment)
                                    @if($assignment->assessor)
                                        @php $aProfile = $assessorProfiles[$assignment->assessor_id] ?? null; @endphp
                                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-[#E2E8F0] text-xs">
                                            <span class="font-medium text-slate-800">{{ $assignment->assessor->name }}</span>
                                            @if($aProfile)
                                                <a href="{{ route('export.assessor.f04', [$aProfile, 'format' => 'docx']) }}" class="text-[11px] font-semibold text-slate-600 hover:text-[#004aab]">F04 Word</a>
                                                <a href="{{ route('export.assessor.f04', [$aProfile, 'format' => 'pdf']) }}" class="text-[11px] font-semibold text-red-700 hover:underline">PDF</a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.impersonate.start', $assignment->assessor) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-[11px] font-semibold text-[#004aab] hover:underline cursor-pointer">
                                                    Impersonate
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-5 py-8 text-center text-slate-500">Belum ada pembagian assessor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

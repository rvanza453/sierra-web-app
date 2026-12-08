@extends('layouts.app')

@section('title', 'Verifikasi & Publish Nilai — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi & Publish Nilai</h1>
            <p class="mt-1 text-sm text-slate-600">Periksa rincian nilai V, A, T, M dari tiap assessor dan rata-rata akhir sebelum melakukan Verifikasi dan Publish manual.</p>
        </div>
        @if($config->publish_reminder_at)
            <div class="px-3.5 py-2 rounded-lg bg-[#EAB308]/20 border border-[#EAB308] text-xs font-bold text-slate-900 shrink-0">
                Pengingat Deadline Publish: {{ $config->publish_reminder_at->format('d M Y H:i') }}
            </div>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($applications as $app)
            @php
                $assignedCount = (int) ($assignedCounts[$app->student_id] ?? 0);
                $submittedAssessorCount = $app->assessments->whereNotNull('submitted_at')->pluck('assessor_id')->unique()->count();
                $allAssessorsDone = $assignedCount > 0 && $submittedAssessorCount >= $assignedCount;
            @endphp
            <details class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden" @if($loop->first) open @endif>
                <summary class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 cursor-pointer hover:bg-[#F8FAFC]">
                    <div>
                        <div class="font-bold text-slate-900">{{ $app->full_name ?? $app->student?->name }}</div>
                        <div class="text-xs text-slate-500">{{ $app->finalGrades->count() }} Matkul Dinilai · {{ $app->assessments->count() }} Entri Penilaian Assessor</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $allAssessorsDone ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            Assessor: {{ $submittedAssessorCount }} / {{ $assignedCount }} Selesai
                        </span>
                        <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full bg-[#F8FAFC] border border-[#E2E8F0]">{{ $app->status }}</span>
                    </div>
                </summary>

                <div class="px-5 pb-5 pt-3 border-t border-[#E2E8F0] space-y-4">
                    @if($app->finalGrades->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs text-left border border-[#E2E8F0] rounded-lg">
                                <thead class="bg-[#F8FAFC] text-slate-700 border-b border-[#E2E8F0]">
                                    <tr>
                                        <th class="px-3 py-2 font-semibold">Mata Kuliah</th>
                                        <th class="px-3 py-2 font-semibold">Rincian Assessor (V / A / T / M)</th>
                                        <th class="px-3 py-2 font-semibold text-right">Rata-Rata Akhir</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E2E8F0]">
                                    @foreach($app->finalGrades as $grade)
                                        @php $courseAssessments = $app->assessments->where('course_id', $grade->course_id); @endphp
                                        <tr>
                                            <td class="px-3 py-2 font-semibold text-slate-900">{{ $grade->course?->code }} — {{ $grade->course?->name }}</td>
                                            <td class="px-3 py-2 space-y-1">
                                                @foreach($courseAssessments as $a)
                                                    <div class="text-slate-600">
                                                        <strong>{{ $a->assessor?->name }}:</strong>
                                                        V:{{ $a->score_v }}, A:{{ $a->score_a }}, T:{{ $a->score_t }}, M:{{ $a->score_m }}
                                                        (Skor: <strong>{{ $a->final_score }}</strong>)
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td class="px-3 py-2 text-right font-bold text-sm text-[#004aab]">{{ $grade->final_score }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-xs text-slate-500">Belum ada penilaian dari assessor.</div>
                    @endif

                    <div class="border-t border-[#E2E8F0] pt-3 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                            <span class="font-semibold text-slate-600 mr-1">Export:</span>
                            <a href="{{ route('export.application.download', [$app, 'bundle-zip', 'format' => 'docx']) }}"
                               class="px-3 py-1.5 font-semibold rounded-lg bg-slate-900 text-white hover:bg-slate-800">
                                ZIP (Word)
                            </a>
                            <a href="{{ route('export.application.download', [$app, 'bundle-zip', 'format' => 'pdf']) }}"
                               class="px-3 py-1.5 font-semibold rounded-lg bg-[#004aab] text-white hover:bg-[#003985]">
                                ZIP (PDF)
                            </a>
                            <span class="text-slate-300 mx-1">|</span>
                            @foreach(['f02' => 'F02', 'f03' => 'F03', 'f07' => 'F07'] as $docKey => $docLabel)
                                <div class="inline-flex rounded-lg border border-[#E2E8F0] overflow-hidden">
                                    <span class="px-2 py-1 bg-slate-50 font-semibold text-slate-700">{{ $docLabel }}</span>
                                    <a href="{{ route('export.application.download', [$app, $docKey, 'format' => 'docx']) }}" class="px-2 py-1 bg-white hover:bg-slate-100 text-[#004aab] font-medium border-l border-[#E2E8F0]">Word</a>
                                    <a href="{{ route('export.application.download', [$app, $docKey, 'format' => 'pdf']) }}" class="px-2 py-1 bg-white hover:bg-slate-100 text-red-700 font-medium border-l border-[#E2E8F0]">PDF</a>
                                </div>
                            @endforeach
                            @foreach(($assignedAssessorsByStudent[$app->student_id] ?? collect()) as $assign)
                                @php $aProfile = $assessorProfiles[$assign->assessor_id] ?? null; @endphp
                                @if($aProfile)
                                    <div class="inline-flex rounded-lg border border-[#E2E8F0] overflow-hidden">
                                        <span class="px-2 py-1 bg-slate-50 font-semibold text-slate-700">F04 ({{ $assign->assessor?->name }})</span>
                                        <a href="{{ route('export.assessor.f04', [$aProfile, 'format' => 'docx']) }}" class="px-2 py-1 bg-white hover:bg-slate-100 text-[#004aab] font-medium border-l border-[#E2E8F0]">Word</a>
                                        <a href="{{ route('export.assessor.f04', [$aProfile, 'format' => 'pdf']) }}" class="px-2 py-1 bg-white hover:bg-slate-100 text-red-700 font-medium border-l border-[#E2E8F0]">PDF</a>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if($app->status !== 'published')
                                <form method="POST" action="{{ route('admin.verification.unlock-student', $app) }}" onsubmit="return confirm('Kembalikan pengajuan mahasiswa ini ke Draft agar bisa diedit ulang?')">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer">
                                        Buka Kunci Mahasiswa
                                    </button>
                                </form>
                                @foreach($app->assessments->whereNotNull('submitted_at')->unique('assessor_id') as $subAssess)
                                    <form method="POST" action="{{ route('admin.verification.unlock-assessor', [$app, $subAssess->assessor_id]) }}" onsubmit="return confirm('Buka kunci penilaian untuk assessor {{ $subAssess->assessor?->name }}?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800 cursor-pointer">
                                            Buka Kunci: {{ $subAssess->assessor?->name }}
                                        </button>
                                    </form>
                                @endforeach
                            @endif
                            @if($app->status !== 'verified' && $app->status !== 'published')
                                <form method="POST" action="{{ route('admin.verification.verify', $app) }}" onsubmit="return confirm('Tandai penilaian mahasiswa ini sebagai TERVERIFIKASI?')">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#EAB308] hover:bg-amber-500 text-slate-950 cursor-pointer">
                                        Verifikasi Nilai
                                    </button>
                                </form>
                            @endif
                            @if($app->status === 'verified')
                                @if($allAssessorsDone)
                                    <form method="POST" action="{{ route('admin.verification.publish', $app) }}" onsubmit="return confirm('Publish nilai ini agar langsung terlihat oleh mahasiswa?')">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#004aab] hover:bg-[#003985] text-white cursor-pointer">
                                            Publish Manual ke Mahasiswa
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-50 text-amber-800 border border-amber-200">
                                        Menunggu semua assessor selesai ({{ $submittedAssessorCount }}/{{ $assignedCount }})
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </details>
        @empty
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 text-center text-sm text-slate-500">Belum ada pengajuan masuk.</div>
        @endforelse
    </div>
</div>
@endsection

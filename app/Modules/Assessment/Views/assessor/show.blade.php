@extends('layouts.app')

@section('title', 'Penilaian V, A, T, M — SIERRA RPL UTM')

@section('content')
@php
    $myAssessments = $assessments->where('assessor_id', auth()->id());
    $isSubmitted = $myAssessments->whereNotNull('submitted_at')->isNotEmpty();
@endphp
<div class="space-y-6 pb-20">
    <div class="card-surface p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-bold text-slate-900">Penilaian: {{ $application->full_name ?? $application->student?->name }}</h1>
                @if($isSubmitted)
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Penilaian Terkumpul
                    </span>
                @else
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                        Draft Penilaian
                    </span>
                @endif
            </div>
            <p class="mt-1 text-sm text-slate-600">NIK: {{ $application->nik ?? '—' }} · Pendidikan: {{ $application->last_education ?? '—' }}</p>
        </div>
        <div class="flex items-center gap-2">
            @if($application->diploma_drive_link)
                <a href="{{ $application->diploma_drive_link }}" target="_blank" class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white">
                    Buka Ijazah (Drive)
                </a>
            @elseif($application->diploma_path)
                <a href="{{ route('rpl.files.show', ['type' => 'diploma', 'id' => $application->id]) }}" target="_blank" class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white">
                    Lihat File Ijazah
                </a>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('assessor.applications.grade', $application) }}" id="batch-grade-form" class="space-y-5">
        @csrf

        @foreach($application->evidences->groupBy('course_id') as $courseId => $evidences)
            @php
                $course = $evidences->first()->course;
                $existing = $assessments->where('course_id', $courseId)->where('assessor_id', auth()->id())->first();
            @endphp
            <div class="course-grade-card card-surface p-6 space-y-4">
                <input type="hidden" name="grades[{{ $courseId }}][course_id]" value="{{ $courseId }}">

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-[#004aab]">{{ $course?->code }} — {{ $course?->name }}</h2>
                        @if($course?->cpmks->isNotEmpty())
                            <button type="button"
                                    class="open-cpmk-btn mt-1.5 px-3 py-1 rounded-lg bg-slate-100 hover:bg-[#004aab] hover:text-white text-xs font-semibold text-[#004aab] transition-colors cursor-pointer"
                                    data-course-name="{{ $course->code }} — {{ $course->name }}"
                                    data-cpmks='@json($course->cpmks->map(fn($c) => ["code" => $c->code, "description" => $c->description])->values())'>
                                Lihat Detail CPMK ({{ $course->cpmks->count() }})
                            </button>
                        @endif
                    </div>
                    @if($existing)
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                            Tersimpan: {{ $existing->final_score }}
                        </span>
                    @endif
                </div>

                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3.5 space-y-1.5">
                    <div class="text-xs font-bold text-slate-700 uppercase">Bukti Mahasiswa ({{ $evidences->count() }})</div>
                    @foreach($evidences as $ev)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-800">{{ $ev->title }}</span>
                            @if($ev->drive_link)
                                <a href="{{ $ev->drive_link }}" target="_blank" class="font-semibold text-[#004aab] hover:underline">Buka Drive &rarr;</a>
                            @elseif($ev->file_path)
                                <a href="{{ route('rpl.files.show', ['type' => 'evidence', 'id' => $ev->id]) }}" target="_blank" class="font-semibold text-[#004aab] hover:underline">Lihat File &rarr;</a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#E2E8F0] pt-4 space-y-4">
                    <div class="text-xs text-slate-500">
                        Isi nilai <strong>V, A, T, M</strong> (1–100) untuk menghitung rata-rata otomatis, atau edit langsung <strong>Nilai Akhir</strong> untuk menyamakan seluruh nilai V, A, T, M.
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 items-end">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Valid (V)</label>
                            <input name="grades[{{ $courseId }}][score_v]" type="number" min="1" max="100" step="0.01" value="{{ $existing?->score_v }}" @disabled($isSubmitted)
                                   class="vatm-input track-dirty w-full rounded-xl border border-[#E2E8F0] px-3 py-2 text-sm disabled:bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Asli (A)</label>
                            <input name="grades[{{ $courseId }}][score_a]" type="number" min="1" max="100" step="0.01" value="{{ $existing?->score_a }}" @disabled($isSubmitted)
                                   class="vatm-input track-dirty w-full rounded-xl border border-[#E2E8F0] px-3 py-2 text-sm disabled:bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Terkini (T)</label>
                            <input name="grades[{{ $courseId }}][score_t]" type="number" min="1" max="100" step="0.01" value="{{ $existing?->score_t }}" @disabled($isSubmitted)
                                   class="vatm-input track-dirty w-full rounded-xl border border-[#E2E8F0] px-3 py-2 text-sm disabled:bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Memadai (M)</label>
                            <input name="grades[{{ $courseId }}][score_m]" type="number" min="1" max="100" step="0.01" value="{{ $existing?->score_m }}" @disabled($isSubmitted)
                                   class="vatm-input track-dirty w-full rounded-xl border border-[#E2E8F0] px-3 py-2 text-sm disabled:bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#004aab] mb-1">Nilai Akhir</label>
                            <input name="grades[{{ $courseId }}][final_score]" type="number" min="1" max="100" step="0.01" value="{{ $existing?->final_score }}" @disabled($isSubmitted)
                                   class="final-input track-dirty w-full rounded-xl border-2 border-[#004aab]/40 bg-blue-50/40 px-3 py-2 text-sm font-bold text-[#004aab] disabled:bg-slate-50">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan / Komentar Penilai (untuk Dokumen Komentar Penilai)</label>
                        <textarea name="grades[{{ $courseId }}][assessor_comment]" rows="2" placeholder="Tuliskan catatan evaluasi untuk mata kuliah ini..." @disabled($isSubmitted)
                                  class="track-dirty w-full rounded-xl border border-[#E2E8F0] px-3 py-2 text-xs disabled:bg-slate-50">{{ $existing?->assessor_comment }}</textarea>
                    </div>
                </div>
            </div>
        @endforeach

        @if(! $isSubmitted)
            <div class="sticky bottom-4 z-20 card-surface p-4 flex flex-wrap items-center justify-between gap-3 border-2 border-[#004aab]/20">
                <div class="flex items-center gap-2 text-xs">
                    <span id="unsaved-indicator" class="hidden px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold border border-amber-300">
                        Ada perubahan yang belum disimpan
                    </span>
                    <span id="saved-indicator" class="text-slate-500">
                        Simpan draft terlebih dahulu, lalu klik Kumpulkan Penilaian jika sudah selesai menilai semua matkul.
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit" class="rounded-xl border border-[#004aab] text-[#004aab] hover:bg-[#004aab]/5 px-5 py-2.5 text-sm font-semibold cursor-pointer">
                        Simpan Draft Penilaian
                    </button>
                    @if($myAssessments->isNotEmpty())
                        <button type="submit" form="submit-assessor-form"
                                onclick="return confirm('Kumpulkan penilaian untuk mahasiswa ini? Setelah dikumpulkan, nilai tidak dapat diubah lagi.')"
                                class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-5 py-2.5 text-sm font-semibold text-white shadow-sm cursor-pointer">
                            Kumpulkan Penilaian
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </form>

    @if(! $isSubmitted && $myAssessments->isNotEmpty())
        <form method="POST" action="{{ route('assessor.applications.submit', $application) }}" id="submit-assessor-form" class="hidden">
            @csrf
        </form>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let isDirty = false;
    const form = document.getElementById('batch-grade-form');
    const unsavedBadge = document.getElementById('unsaved-indicator');
    const savedText = document.getElementById('saved-indicator');

    function markDirty() {
        if (!isDirty) {
            isDirty = true;
            unsavedBadge?.classList.remove('hidden');
            savedText?.classList.add('hidden');
        }
    }

    document.querySelectorAll('.course-grade-card').forEach(card => {
        const vatmInputs = card.querySelectorAll('.vatm-input');
        const finalInput = card.querySelector('.final-input');

        vatmInputs.forEach(input => {
            input.addEventListener('input', () => {
                markDirty();
                const vals = Array.from(vatmInputs).map(el => parseFloat(el.value));
                if (vals.every(v => !isNaN(v))) {
                    finalInput.value = (vals.reduce((a, b) => a + b, 0) / 4).toFixed(2);
                }
            });
        });

        finalInput.addEventListener('input', () => {
            markDirty();
            const val = parseFloat(finalInput.value);
            if (!isNaN(val)) {
                vatmInputs.forEach(el => { el.value = val; });
            }
        });
    });

    document.querySelectorAll('.track-dirty').forEach(el => {
        el.addEventListener('input', markDirty);
    });

    form?.addEventListener('submit', () => {
        isDirty = false;
    });

    window.addEventListener('beforeunload', (e) => {
        if (isDirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
});
</script>
<x-cpmk-modal />
@endsection

@extends('layouts.app')

@section('title', 'Peninjauan Banding — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Peninjauan Banding Nilai</h1>
        <p class="mt-1 text-sm text-slate-600">Tinjau bukti banding mahasiswa. Tolak untuk mempertahankan nilai, atau Terima untuk memasukkan nilai baru.</p>
    </div>

    <div class="space-y-4">
        @forelse($appeals as $appeal)
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="font-bold text-slate-900">{{ $appeal->student?->name }} — {{ $appeal->course?->name }}</div>
                        <div class="text-xs text-slate-600 mt-1"><strong>Alasan:</strong> {{ $appeal->reason }}</div>
                        <div class="mt-1.5">
                            @if($appeal->drive_link)
                                <a href="{{ $appeal->drive_link }}" target="_blank" class="text-xs font-semibold text-[#004aab] hover:underline">Buka Bukti Banding (Drive) &rarr;</a>
                            @elseif($appeal->file_path)
                                <a href="{{ route('rpl.files.show', ['type' => 'appeal', 'id' => $appeal->id]) }}" target="_blank" class="text-xs font-semibold text-[#004aab] hover:underline">Lihat File Bukti Banding &rarr;</a>
                            @endif
                        </div>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full bg-[#F8FAFC] border border-[#E2E8F0]">{{ $appeal->status }}</span>
                </div>

                @if($appeal->status === 'pending')
                    <form method="POST" action="{{ route('admin.appeals.decide', $appeal) }}" class="appeal-form border-t border-[#E2E8F0] pt-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Keputusan</label>
                            <select name="decision" class="decision-select w-full rounded-md border border-[#E2E8F0] px-2.5 py-2 text-xs">
                                <option value="approved">Terima (Ubah Nilai)</option>
                                <option value="rejected">Tolak (Nilai Tetap)</option>
                            </select>
                        </div>
                        <div class="new-score-wrapper">
                            <label class="block text-xs font-medium text-slate-700 mb-1">Nilai Baru (1–100)</label>
                            <input name="new_score" type="number" min="1" max="100" step="0.01" class="new-score-input w-full rounded-md border border-[#E2E8F0] px-2.5 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Catatan</label>
                            <input name="review_note" type="text" placeholder="Catatan keputusan..." class="w-full rounded-md border border-[#E2E8F0] px-2.5 py-2 text-xs">
                        </div>
                        <div>
                            <button type="submit" class="w-full rounded-lg bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-xs font-semibold text-white cursor-pointer">
                                Simpan Keputusan
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 text-center text-sm text-slate-500">Belum ada pengajuan banding.</div>
        @endforelse
    </div>
</div>

<script>
document.querySelectorAll('.appeal-form').forEach(form => {
    const sel = form.querySelector('.decision-select');
    const wrap = form.querySelector('.new-score-wrapper');
    const inp = form.querySelector('.new-score-input');
    function sync() {
        const isRejected = sel.value === 'rejected';
        wrap.classList.toggle('opacity-40', isRejected);
        inp.disabled = isRejected;
        if (isRejected) inp.value = '';
    }
    sel.addEventListener('change', sync);
    sync();
});
</script>
@endsection

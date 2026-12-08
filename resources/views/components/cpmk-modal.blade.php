<div id="cpmk-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
    <div class="bg-white border border-[#E2E8F0] rounded-2xl max-w-2xl w-full max-h-[85vh] flex flex-col shadow-xl overflow-hidden">
        <div class="px-6 py-4 bg-[#004aab] text-white flex items-center justify-between gap-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-blue-200">Capaian Pembelajaran Mata Kuliah</div>
                <h3 id="cpmk-modal-title" class="text-base font-bold leading-snug">Detail CPMK</h3>
            </div>
            <button type="button" id="cpmk-modal-close" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center cursor-pointer">
                &times;
            </button>
        </div>

        <div id="cpmk-modal-body" class="p-6 overflow-y-auto space-y-3 text-sm text-slate-700"></div>

        <div class="px-6 py-3.5 bg-slate-50 border-t border-[#E2E8F0] flex justify-end">
            <button type="button" id="cpmk-modal-close-btn" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-xs font-semibold text-slate-800 cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('cpmk-modal');
    const titleEl = document.getElementById('cpmk-modal-title');
    const bodyEl = document.getElementById('cpmk-modal-body');

    function closeCpmkModal() {
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    }

    document.querySelectorAll('.open-cpmk-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const courseName = btn.dataset.courseName || 'Mata Kuliah';
            const cpmks = JSON.parse(btn.dataset.cpmks || '[]');
            titleEl.textContent = courseName;

            if (cpmks.length === 0) {
                bodyEl.innerHTML = '<div class="text-center text-slate-500 py-4">Belum ada data CPMK untuk mata kuliah ini.</div>';
            } else {
                bodyEl.innerHTML = cpmks.map((c, idx) => `
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-[#E2E8F0] flex gap-3">
                        <span class="px-2 py-0.5 h-fit rounded bg-[#004aab]/10 text-[#004aab] text-xs font-bold shrink-0">${c.code || (idx + 1)}</span>
                        <div class="text-xs leading-relaxed text-slate-700">${c.description}</div>
                    </div>
                `).join('');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.getElementById('cpmk-modal-close')?.addEventListener('click', closeCpmkModal);
    document.getElementById('cpmk-modal-close-btn')?.addEventListener('click', closeCpmkModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeCpmkModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeCpmkModal(); });
});
</script>

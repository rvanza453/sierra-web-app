@props(['entity'])

<div class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.data-transfer.template', $entity) }}"
           class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-slate-800 hover:bg-slate-100 transition-colors">
            Unduh Template (+ Panduan)
        </a>
        <a href="{{ route('admin.data-transfer.export', $entity) }}"
           class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white transition-colors">
            Export CSV
        </a>
    </div>

    <form method="POST" action="{{ route('admin.data-transfer.import', $entity) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
        @csrf
        <input type="file" name="file" accept=".csv,.txt" required
               class="text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E2E8F0] file:text-xs file:font-semibold file:bg-[#F8FAFC] file:text-slate-700">
        <button type="submit"
                class="rounded-lg bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-xs font-semibold text-white transition-colors cursor-pointer">
            Import CSV
        </button>
    </form>
</div>

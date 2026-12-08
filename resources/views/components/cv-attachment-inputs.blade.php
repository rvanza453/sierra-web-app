@props(['config'])

<div>
    <label class="block text-xs font-semibold text-slate-700 mb-1">Lampiran File (Maks {{ $config->max_upload_mb }}MB)</label>
    <input name="attachment_file" type="file" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600">
</div>
@if($config->allow_drive_link)
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Atau Link Drive</label>
        <input name="attachment_link" type="url" placeholder="https://drive.google.com/..." class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-xs">
    </div>
@endif

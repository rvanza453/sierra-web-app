@extends('layouts.app')

@section('title', 'Export & Import Massal — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Export & Import Data Master</h1>
        <p class="mt-1 text-sm text-slate-600">Unduh template/data CSV atau unggah data massal untuk mempercepat pengelolaan.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($entities as $key => $label)
            <div class="bg-white border border-[#E2E8F0] rounded-lg p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-[#004aab]">{{ $label }}</h2>
                    <a href="{{ route('admin.data-transfer.export', $key) }}"
                       class="px-3 py-1.5 text-xs font-semibold rounded-md border border-[#004aab] text-[#004aab] hover:bg-[#004aab] hover:text-white transition-colors">
                        Export CSV
                    </a>
                </div>
                <form method="POST" action="{{ route('admin.data-transfer.import', $key) }}" enctype="multipart/form-data" class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" accept=".csv,.txt" required
                           class="flex-1 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#F8FAFC] file:text-slate-700">
                    <button type="submit" class="rounded-md bg-[#004aab] hover:bg-[#003985] px-3.5 py-1.5 text-xs font-semibold text-white cursor-pointer">
                        Import
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection

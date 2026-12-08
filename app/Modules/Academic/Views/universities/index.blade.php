@extends('layouts.app')

@section('title', 'Master Universitas — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Universitas</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola data universitas induk pada sistem RPL.</p>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <h2 class="text-base font-semibold text-[#004aab] mb-4">Tambah Universitas</h2>
        <form method="POST" action="{{ route('admin.academic.universities.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Kode</label>
                <input name="code" type="text" required placeholder="UTM"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Nama Universitas</label>
                <input name="name" type="text" required placeholder="Universitas Trunojoyo Madura"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div class="flex items-center gap-4">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#E2E8F0] text-[#004aab]">
                    <span>Aktif</span>
                </label>
                <button type="submit" class="rounded-md bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-slate-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">Kode</th>
                    <th class="px-4 py-3 font-semibold">Nama Universitas</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($universities as $university)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $university->code }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $university->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 text-xs font-medium rounded {{ $university->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $university->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.academic.universities.toggle', $university) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-semibold {{ $university->is_active ? 'text-amber-600' : 'text-emerald-600' }} hover:underline cursor-pointer">
                                    {{ $university->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data universitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

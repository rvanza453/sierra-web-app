@extends('layouts.app')

@section('title', 'Master Fakultas — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Fakultas</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola daftar fakultas di bawah universitas.</p>
    </div>

    <x-csv-toolbar entity="faculties" />

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <h2 class="text-base font-semibold text-[#004aab] mb-4">Tambah Fakultas</h2>
        <form method="POST" action="{{ route('admin.academic.faculties.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Universitas</label>
                <select name="university_id" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @foreach($universities as $university)
                        <option value="{{ $university->id }}">{{ $university->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Kode</label>
                <input name="code" type="text" required placeholder="FT"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Nama Fakultas</label>
                <input name="name" type="text" required placeholder="Fakultas Teknik"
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
                    <th class="px-4 py-3 font-semibold">Nama Fakultas</th>
                    <th class="px-4 py-3 font-semibold">Universitas</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($faculties as $faculty)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $faculty->code }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $faculty->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $faculty->university?->name }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.academic.faculties.toggle', $faculty) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-semibold {{ $faculty->is_active ? 'text-amber-600' : 'text-emerald-600' }} hover:underline cursor-pointer">
                                    {{ $faculty->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data fakultas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

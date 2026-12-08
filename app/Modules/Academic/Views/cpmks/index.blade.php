@extends('layouts.app')

@section('title', 'Master CPMK — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master CPMK</h1>
        <p class="mt-1 text-sm text-slate-600">Informasi pendukung capaian pembelajaran mata kuliah untuk mahasiswa dan assessor.</p>
    </div>

    <x-csv-toolbar entity="cpmks" />

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <h2 class="text-base font-semibold text-[#004aab] mb-4">Tambah CPMK</h2>
        <form method="POST" action="{{ route('admin.academic.cpmks.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Mata Kuliah</label>
                <select name="course_id" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} — {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Kode CPMK</label>
                <input name="code" type="text" required placeholder="CPMK-1"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Deskripsi</label>
                <input name="description" type="text" required placeholder="Deskripsi capaian..."
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <button type="submit" class="w-full rounded-md bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-slate-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">Mata Kuliah</th>
                    <th class="px-4 py-3 font-semibold">Kode CPMK</th>
                    <th class="px-4 py-3 font-semibold">Deskripsi</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($cpmks as $cpmk)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $cpmk->course?->name }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $cpmk->code }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $cpmk->description }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.academic.cpmks.toggle', $cpmk) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-semibold {{ $cpmk->is_active ? 'text-amber-600' : 'text-emerald-600' }} hover:underline cursor-pointer">
                                    {{ $cpmk->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data CPMK.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

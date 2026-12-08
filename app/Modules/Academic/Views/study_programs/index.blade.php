@extends('layouts.app')

@section('title', 'Master Program Studi — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Program Studi</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola daftar program studi di bawah fakultas.</p>
    </div>

    <x-csv-toolbar entity="study_programs" />

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <h2 class="text-base font-semibold text-[#004aab] mb-4">Tambah Program Studi</h2>
        <form method="POST" action="{{ route('admin.academic.study-programs.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Fakultas</label>
                <select name="faculty_id" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Kode</label>
                <input name="code" type="text" required placeholder="IF"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Nama Prodi</label>
                <input name="name" type="text" required placeholder="Teknik Informatika"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Jenjang</label>
                <input name="degree" type="text" value="S1" required
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div class="flex items-center gap-4">
                <input type="hidden" name="is_active" value="1">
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
                    <th class="px-4 py-3 font-semibold">Nama Program Studi</th>
                    <th class="px-4 py-3 font-semibold">Jenjang</th>
                    <th class="px-4 py-3 font-semibold">Fakultas</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($studyPrograms as $prodi)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $prodi->code }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $prodi->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $prodi->degree }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $prodi->faculty?->name }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.academic.study-programs.toggle', $prodi) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-semibold {{ $prodi->is_active ? 'text-amber-600' : 'text-emerald-600' }} hover:underline cursor-pointer">
                                    {{ $prodi->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data program studi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

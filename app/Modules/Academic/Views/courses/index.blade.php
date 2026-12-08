@extends('layouts.app')

@section('title', 'Master Mata Kuliah — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Mata Kuliah</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola mata kuliah yang dapat diajukan dalam proses RPL.</p>
    </div>

    <x-csv-toolbar entity="courses" />

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <h2 class="text-base font-semibold text-[#004aab] mb-4">Tambah Mata Kuliah</h2>
        <form method="POST" action="{{ route('admin.academic.courses.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Program Studi</label>
                <select name="study_program_id" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
                    @foreach($studyPrograms as $prodi)
                        <option value="{{ $prodi->id }}">{{ $prodi->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Kode</label>
                <input name="code" type="text" required placeholder="IF101"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Nama Mata Kuliah</label>
                <input name="name" type="text" required placeholder="Matematika Diskrit"
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">SKS</label>
                <input name="credits" type="number" min="1" max="12" value="3" required
                       class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#004aab] focus:outline-none">
            </div>
            <div>
                <input type="hidden" name="is_active" value="1">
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
                    <th class="px-4 py-3 font-semibold">Kode</th>
                    <th class="px-4 py-3 font-semibold">Mata Kuliah</th>
                    <th class="px-4 py-3 font-semibold">SKS</th>
                    <th class="px-4 py-3 font-semibold">Program Studi</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($courses as $course)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $course->code }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $course->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $course->credits }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $course->studyProgram?->name }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.academic.courses.toggle', $course) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs font-semibold {{ $course->is_active ? 'text-amber-600' : 'text-emerald-600' }} hover:underline cursor-pointer">
                                    {{ $course->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data mata kuliah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

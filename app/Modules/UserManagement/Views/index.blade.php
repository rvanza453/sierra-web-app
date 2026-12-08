@extends('layouts.app')

@section('title', 'Master User — SIERRA RPL UTM')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master User</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola seluruh pengguna (Admin, Admin Fakultas/Prodi, Assessor, dan Mahasiswa).</p>
    </div>

    <x-csv-toolbar entity="users" />

    <div class="bg-white border border-[#E2E8F0] rounded-lg p-6">
        <h2 class="text-base font-semibold text-[#004aab] mb-4">Tambah User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Nama Lengkap</label>
                <input name="name" type="text" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Email</label>
                <input name="email" type="email" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Password</label>
                <input name="password" type="password" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Role</label>
                <select name="role" id="user-role-select" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                    <option value="admin">Admin</option>
                    <option value="admin_fakultas">Admin Fakultas</option>
                    <option value="admin_prodi">Admin Prodi</option>
                    <option value="assessor">Assessor</option>
                    <option value="mahasiswa">Mahasiswa</option>
                </select>
            </div>
            <div id="student-type-wrapper" class="hidden">
                <label class="block text-sm font-medium text-slate-800 mb-1">Jalur Mahasiswa</label>
                <select name="student_type" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                    <option value="">—</option>
                    <option value="eporto">E-Portofolio</option>
                    <option value="alih_kredit">Alih Kredit</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">NIP / NIM</label>
                <input name="nip_nim" type="text" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Fakultas</label>
                <select name="faculty_id" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                    <option value="">—</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1">Program Studi</label>
                <select name="study_program_id" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                    <option value="">—</option>
                    @foreach($studyPrograms as $prodi)
                        <option value="{{ $prodi->id }}">{{ $prodi->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="w-full rounded-md bg-[#004aab] hover:bg-[#003985] px-4 py-2 text-sm font-semibold text-white cursor-pointer">
                    Simpan User
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-lg overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] flex justify-between items-center gap-3">
            <div class="text-sm font-semibold text-slate-800">Daftar Pengguna ({{ $users->count() }})</div>
            <input type="search" id="user-search" placeholder="Cari nama, email, role..."
                   class="w-64 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1.5 text-xs focus:border-[#004aab] focus:bg-white focus:outline-none">
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-slate-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Role</th>
                    <th class="px-4 py-3 font-semibold">NIP / NIM</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @foreach($users as $user)
                    <tr class="user-row hover:bg-[#F8FAFC]/70" data-search="{{ strtolower($user->name.' '.$user->email.' '.$user->role.' '.$user->nip_nim) }}">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-slate-700 uppercase text-xs font-semibold">{{ $user->role }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $user->nip_nim ?? '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <button type="button"
                                    onclick="openResetPasswordModal({{ $user->id }}, {{ Js::from($user->name) }}, {{ Js::from(route('admin.users.reset-password', $user)) }})"
                                    class="text-xs font-medium text-indigo-600 hover:underline cursor-pointer">
                                Reset Password
                            </button>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.impersonate.start', $user) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-medium text-[#004aab] hover:underline cursor-pointer">Impersonate</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold {{ $user->is_active ? 'text-amber-600' : 'text-emerald-600' }} hover:underline cursor-pointer">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Reset Password User oleh Admin --}}
<div id="reset-password-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl border border-[#E2E8F0] w-full max-w-md p-6 shadow-xl">
        <h3 class="text-base font-bold text-slate-900">Reset Kata Sandi User</h3>
        <p class="mt-1 text-xs text-slate-500">Atur kata sandi baru untuk <strong id="reset-modal-user-name"></strong>.</p>
        <form id="reset-password-form" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru (min. 8 karakter)</label>
                <input name="password" type="password" required minlength="8" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input name="password_confirmation" type="password" required minlength="8" class="w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeResetPasswordModal()" class="px-4 py-2 text-xs font-semibold rounded-lg border border-[#E2E8F0] text-slate-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#004aab] text-white hover:bg-[#003985] cursor-pointer">Simpan Password</button>
            </div>
        </form>
    </div>
</div>

<script>
function openResetPasswordModal(userId, userName, actionUrl) {
    document.getElementById('reset-modal-user-name').textContent = userName;
    document.getElementById('reset-password-form').action = actionUrl;
    document.getElementById('reset-password-modal').classList.remove('hidden');
}
function closeResetPasswordModal() {
    document.getElementById('reset-password-modal').classList.add('hidden');
}
const roleSelect = document.getElementById('user-role-select');
const stWrapper = document.getElementById('student-type-wrapper');
function syncRole() { stWrapper?.classList.toggle('hidden', roleSelect?.value !== 'mahasiswa'); }
roleSelect?.addEventListener('change', syncRole);
syncRole();

document.getElementById('user-search')?.addEventListener('input', (e) => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('.user-row').forEach(r => r.classList.toggle('hidden', !r.dataset.search.includes(q)));
});
</script>
@endsection

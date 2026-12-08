@extends('layouts.app')

@section('title', 'Ubah Kata Sandi — SIERRA RPL UTM')

@section('content')
<div class="max-w-lg space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Ubah Kata Sandi</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui kata sandi akun Anda secara berkala demi keamanan.</p>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-xl p-6">
        <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Saat Ini</label>
                <input id="current_password" name="current_password" type="password" required
                       class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50 px-4 py-2.5 text-sm focus:border-[#004aab] focus:bg-white focus:outline-none">
                @error('current_password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Baru</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50 px-4 py-2.5 text-sm focus:border-[#004aab] focus:bg-white focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50 px-4 py-2.5 text-sm focus:border-[#004aab] focus:bg-white focus:outline-none">
            </div>

            <button type="submit"
                    class="rounded-xl bg-[#004aab] hover:bg-[#003985] px-5 py-2.5 text-sm font-semibold text-white cursor-pointer">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</div>
@endsection

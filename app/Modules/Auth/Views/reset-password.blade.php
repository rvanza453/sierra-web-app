@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi — SIERRA RPL UTM')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#F8FAFC] p-6">
    <div class="w-full max-w-md card-surface p-8 sm:p-10">
        <div class="mb-7">
            <div class="inline-flex items-center gap-2.5 mb-5">
                <div class="w-9 h-9 rounded-xl bg-[#004aab] text-white font-extrabold flex items-center justify-center text-xs tracking-tight shadow-sm">
                    UTM
                </div>
                <div class="text-sm font-bold text-slate-900">SIERRA RPL</div>
            </div>
            <span class="inline-block px-2.5 py-1 rounded-md bg-[#004aab]/10 text-[#004aab] text-[11px] font-bold uppercase tracking-wider">Reset Kata Sandi</span>
            <h1 class="mt-3 text-2xl font-bold text-slate-900 tracking-tight">Buat kata sandi baru</h1>
            <p class="mt-1 text-sm text-slate-500">Masukkan kata sandi baru minimal 8 karakter.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required
                       class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50 px-4 py-3 text-sm text-slate-900 focus:border-[#004aab] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#004aab]/15">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Baru</label>
                <input id="password" name="password" type="password" required
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50 px-4 py-3 text-sm text-slate-900 focus:border-[#004aab] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#004aab]/15">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       placeholder="Ulangi kata sandi baru"
                       class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC]/50 px-4 py-3 text-sm text-slate-900 focus:border-[#004aab] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#004aab]/15">
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-[#004aab] hover:bg-[#003985] px-4 py-3 text-sm font-semibold text-white shadow-sm transition-colors cursor-pointer">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Masuk — SIERRA | Sistem Informasi Evaluasi dan Rekognisi Akademik UTM')

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12 bg-[#F7F8FA] text-slate-900">
    {{-- Left Institutional Editorial Panel --}}
    <section class="hidden lg:flex lg:col-span-6 xl:col-span-7 bg-[#003B8E] text-white p-12 xl:p-16 flex-col justify-between relative border-r border-[#002E6E]">
        {{-- Top Institutional Crest --}}
        <header class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0 border border-white/20">
                <img src="{{ asset('images/logo-utm-color.jpg') }}"
                     alt="Logo Universitas Trunojoyo Madura"
                     class="w-full h-full object-contain">
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-blue-200">
                    Universitas Trunojoyo Madura
                </p>
                <p class="text-sm font-semibold text-white/95 mt-0.5">
                    Layanan Rekognisi Pembelajaran Lampau · SIERRA RPL
                </p>
            </div>
        </header>

        {{-- Main Brand Lockup --}}
        <div class="my-auto py-12 max-w-xl">
            <div class="w-12 h-[3px] bg-[#EAB308] mb-6" aria-hidden="true"></div>

            <h1 class="text-5xl xl:text-6xl font-extrabold tracking-tight leading-none text-white">
                SIERRA
            </h1>
            <p class="mt-4 text-xl xl:text-2xl font-semibold text-blue-100 leading-snug tracking-tight">
                Sistem Informasi Evaluasi dan Rekognisi Akademik
            </p>
            <p class="mt-5 text-[15px] text-blue-100/85 leading-relaxed max-w-lg">
                Portal terpadu untuk pengajuan portofolio RPL, penilaian kesetaraan capaian pembelajaran oleh asesor, verifikasi program studi, hingga layanan banding nilai secara transparan.
            </p>

            {{-- Institutional Scope Strip --}}
            <dl class="mt-10 pt-8 border-t border-white/15 grid grid-cols-2 gap-8">
                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-blue-200/80">
                        Role Terintegrasi
                    </dt>
                    <dd class="mt-1.5 text-sm font-medium text-white leading-relaxed">
                        Mahasiswa RPL, Tim Asesor, Admin Prodi &amp; Fakultas
                    </dd>
                </div>
                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-blue-200/80">
                        Standar Dokumen
                    </dt>
                    <dd class="mt-1.5 text-sm font-medium text-white leading-relaxed">
                        Formulir F02, Evaluasi Diri F03, Biodata Asesor F04 &amp; CV F07
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Footer Meta --}}
        <footer class="flex items-center justify-between text-xs text-blue-200/75 pt-6 border-t border-white/10">
            <span>&copy; {{ date('Y') }} Universitas Trunojoyo Madura</span>
            <span>Jl. Raya Telang, Kamal, Bangkalan</span>
        </footer>
    </section>

    {{-- Right Authentication Workspace --}}
    <main class="lg:col-span-6 xl:col-span-5 flex flex-col justify-center items-center px-5 py-10 sm:px-10">
        <div class="w-full max-w-[420px]">
            {{-- Mobile Brand Header --}}
            <div class="lg:hidden flex items-center gap-3.5 mb-8">
                <div class="w-12 h-12 rounded-xl bg-white p-1.5 border border-slate-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo-utm-color.jpg') }}"
                         alt="Logo Universitas Trunojoyo Madura"
                         class="w-full h-full object-contain">
                </div>
                <div>
                    <div class="text-lg font-extrabold tracking-tight text-[#003B8E] leading-tight">SIERRA</div>
                    <div class="text-xs font-medium text-slate-600 leading-snug">
                        Sistem Informasi Evaluasi dan Rekognisi Akademik
                    </div>
                </div>
            </div>

            {{-- Login Card --}}
            <div class="bg-white border border-slate-200/90 rounded-2xl p-7 sm:p-9 shadow-[0_1px_2px_rgba(15,23,42,0.04),0_12px_32px_rgba(15,23,42,0.05)]">
                <div class="mb-7">
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                        Masuk ke Portal
                    </h2>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Gunakan email dan kata sandi akun SIERRA Anda.
                    </p>
                </div>

                @if(session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800 leading-relaxed">
                        {{ session('status') }}
                    </div>
                @endif

                <form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat Email
                        </label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="nama@trunojoyo.ac.id"
                               class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#004aab] focus:outline-none focus:ring-2 focus:ring-[#004aab]/15">
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">
                                Kata Sandi
                            </label>
                            <a href="{{ route('password.request') }}"
                               class="text-xs font-semibold text-[#004aab] hover:text-[#00337a] hover:underline focus-visible:outline-2 focus-visible:outline-[#004aab] focus-visible:outline-offset-2 rounded">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <input id="password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }} pl-3.5 pr-11 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#004aab] focus:outline-none focus:ring-2 focus:ring-[#004aab]/15">
                            <button type="button"
                                    id="toggle-password-btn"
                                    aria-label="Tampilkan kata sandi"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex items-center justify-center w-11 text-slate-500 hover:text-slate-800 focus-visible:outline-2 focus-visible:outline-[#004aab] rounded-r-xl cursor-pointer">
                                <svg id="icon-eye" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="icon-eye-off" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-4.132 5.411M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-0.5">
                        <label class="inline-flex items-center gap-2.5 text-sm text-slate-600 cursor-pointer select-none">
                            <input type="checkbox"
                                   name="remember"
                                   class="w-4 h-4 rounded border-slate-300 text-[#004aab] focus:ring-[#004aab]">
                            <span>Tetap masuk di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit"
                            id="login-submit-btn"
                            class="w-full rounded-xl bg-[#004aab] hover:bg-[#003680] active:bg-[#002c6a] px-4 py-3 text-sm font-semibold text-white transition-colors focus-visible:outline-2 focus-visible:outline-[#004aab] focus-visible:outline-offset-2 cursor-pointer">
                        Masuk
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-slate-500 leading-relaxed">
                Kendala akun atau belum menerima akses? Hubungi Admin Program Studi atau gunakan tautan lupa kata sandi di atas.
            </p>
        </div>
    </main>
</div>

<script>
const pwdInput = document.getElementById('password');
const toggleBtn = document.getElementById('toggle-password-btn');
const iconEye = document.getElementById('icon-eye');
const iconEyeOff = document.getElementById('icon-eye-off');

toggleBtn?.addEventListener('click', () => {
    const isHidden = pwdInput.type === 'password';
    pwdInput.type = isHidden ? 'text' : 'password';
    toggleBtn.setAttribute('aria-pressed', String(isHidden));
    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    iconEye.classList.toggle('hidden', isHidden);
    iconEyeOff.classList.toggle('hidden', !isHidden);
});

document.getElementById('login-form')?.addEventListener('submit', () => {
    const btn = document.getElementById('login-submit-btn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Memverifikasi...';
        btn.classList.add('opacity-80', 'cursor-wait');
    }
});
</script>
@endsection

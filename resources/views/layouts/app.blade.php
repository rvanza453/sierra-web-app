<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIERRA RPL — Universitas Trunojoyo Madura')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 antialiased selection:bg-[#004aab] selection:text-white">
    @auth
        @php
            $user = auth()->user();
            $initials = collect(explode(' ', $user->name))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
        @endphp

        @if(session()->has('impersonator_id'))
            <div class="bg-[#EAB308] text-slate-950 px-4 py-2 text-xs font-semibold flex items-center justify-center gap-4 border-b border-amber-500">
                <span>Mode Impersonate aktif sebagai <strong>{{ $user->name }}</strong> ({{ str_replace('_', ' ', $user->role) }})</span>
                <form method="POST" action="{{ route('admin.impersonate.leave') }}">
                    @csrf
                    <button type="submit" class="px-2.5 py-0.5 rounded-md bg-slate-950 text-white hover:bg-slate-800 cursor-pointer">
                        Kembali ke Admin
                    </button>
                </form>
            </div>
        @endif

        <div class="min-h-screen flex">
            {{-- Left Sidebar --}}
            <aside id="app-sidebar" class="hidden lg:flex lg:flex-col w-64 bg-white border-r border-[#E2E8F0] shrink-0">
                <div class="h-16 px-5 flex items-center gap-3 border-b border-[#E2E8F0]">
                    <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 rounded-xl bg-[#004aab] text-white font-extrabold flex items-center justify-center text-xs tracking-tight shadow-sm ring-2 ring-[#EAB308]/40">
                            UTM
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900 leading-tight group-hover:text-[#004aab] transition-colors">SIERRA RPL</div>
                            <div class="text-[11px] text-slate-500">Trunojoyo Madura</div>
                        </div>
                    </a>
                </div>

                <nav class="flex-1 overflow-y-auto p-4 space-y-6">
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Utama</div>
                        <a href="{{ route('dashboard.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                    </div>

                    @if($user->hasRole('admin'))
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Master Data</div>
                            <div class="space-y-1">
                                @php
                                    $adminLinks = [
                                        ['route' => 'admin.academic.universities.index', 'match' => 'admin.academic.universities.*', 'label' => 'Universitas'],
                                        ['route' => 'admin.academic.faculties.index', 'match' => 'admin.academic.faculties.*', 'label' => 'Fakultas'],
                                        ['route' => 'admin.academic.study-programs.index', 'match' => 'admin.academic.study-programs.*', 'label' => 'Program Studi'],
                                        ['route' => 'admin.academic.courses.index', 'match' => 'admin.academic.courses.*', 'label' => 'Mata Kuliah'],
                                        ['route' => 'admin.academic.cpmks.index', 'match' => 'admin.academic.cpmks.*', 'label' => 'CPMK'],
                                        ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Master User'],
                                    ];
                                @endphp
                                @foreach($adminLinks as $link)
                                    <a href="{{ route($link['route']) }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs($link['match']) ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs($link['match']) ? 'bg-[#EAB308] ring-2 ring-[#EAB308]/30' : 'bg-slate-300' }}"></span>
                                        {{ $link['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($user->hasRole('admin', 'admin_fakultas', 'admin_prodi'))
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Operasional</div>
                            <div class="space-y-1">
                                @if($user->hasRole('admin'))
                                    <a href="{{ route('admin.config.edit') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.config.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.config.*') ? 'bg-[#EAB308] ring-2 ring-[#EAB308]/30' : 'bg-slate-300' }}"></span>
                                        Config & Jadwal
                                    </a>
                                @endif
                                <a href="{{ route('admin.assessor-assignments.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.assessor-assignments.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.assessor-assignments.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Pembagian Assessor
                                </a>
                                <a href="{{ route('admin.verification.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.verification.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.verification.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Verifikasi & Publish
                                </a>
                                <a href="{{ route('admin.appeals.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.appeals.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.appeals.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Peninjauan Banding
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($user->hasRole('assessor'))
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Assessor</div>
                            <div class="space-y-1">
                                <a href="{{ route('assessor.profile.edit') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('assessor.profile.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('assessor.profile.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Biodata Asesor (F04)
                                </a>
                                <a href="{{ route('assessor.applications.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('assessor.applications.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('assessor.applications.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Penilaian Mahasiswa
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($user->hasRole('mahasiswa'))
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Mahasiswa</div>
                            <div class="space-y-1">
                                <a href="{{ route('student.rpl.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('student.rpl.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('student.rpl.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Pengajuan RPL
                                </a>
                                <a href="{{ route('student.grades.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('student.grades.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('student.grades.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Hasil Nilai RPL
                                </a>
                                <a href="{{ route('student.appeals.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('student.appeals.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('student.appeals.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                                    Pengajuan Banding
                                </a>
                            </div>
                        </div>
                    @endif

                    <div>
                        <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Akun</div>
                        <a href="{{ route('account.password.edit') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('account.password.*') ? 'bg-[#004aab]/10 text-[#004aab] font-semibold' : 'text-slate-600 hover:bg-[#F8FAFC] hover:text-slate-900' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('account.password.*') ? 'bg-[#EAB308]' : 'bg-slate-300' }}"></span>
                            Ubah Kata Sandi
                        </a>
                    </div>
                </nav>
            </aside>

            {{-- Main Content Area --}}
            <div class="flex-1 flex flex-col min-w-0">
                <header class="sticky top-0 z-20 h-16 bg-white/90 backdrop-blur-sm border-b border-[#E2E8F0] px-4 sm:px-8 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button type="button" id="mobile-nav-toggle"
                                class="lg:hidden px-3 py-1.5 text-xs font-semibold rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-slate-700 cursor-pointer">
                            Menu
                        </button>
                        <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500">
                            <span class="font-semibold text-slate-700">SIERRA RPL</span>
                            <span>/</span>
                            <span class="capitalize">{{ str_replace('_', ' ', $user->role) }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-[#004aab] text-white text-xs font-bold flex items-center justify-center">
                                {{ $initials }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-xs font-semibold text-slate-900 leading-tight">{{ $user->name }}</div>
                                <div class="text-[11px] text-slate-500 uppercase">{{ str_replace('_', ' ', $user->role) }}</div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-slate-700 transition-colors cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto">
                    @if(session('success'))
                        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-800 flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @yield('content')
    @endauth

    <script>
        document.getElementById('mobile-nav-toggle')?.addEventListener('click', () => {
            const sidebar = document.getElementById('app-sidebar');
            sidebar?.classList.toggle('hidden');
            sidebar?.classList.toggle('fixed');
            sidebar?.classList.toggle('inset-y-0');
            sidebar?.classList.toggle('left-0');
            sidebar?.classList.toggle('z-40');
            sidebar?.classList.toggle('shadow-xl');
        });
    </script>
</body>
</html>

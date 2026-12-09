<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPINJAM — Sistem Peminjaman Ruang & Fasilitas Kampus')</title>
<<<<<<< HEAD
    @include('layouts._design-tokens')
=======
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] antialiased">
<<<<<<< HEAD
    @hasSection('fullbleed')
        @yield('content')
    @elseif (auth()->check() && auth()->user()->isAdmin())
        <x-layouts.admin-shell :user="auth()->user()">
            @yield('content')
        </x-layouts.admin-shell>
    @else
        <x-layouts.borrower-shell :user="auth()->user()">
            @yield('content')
        </x-layouts.borrower-shell>
    @endif

    <script>
        // Progressive fallback for browsers without <dialog closedby="any">
        if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
            const isOutsideDialog = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
                let pressedOutside = false;
                dialog.addEventListener('pointerdown', (e) => { pressedOutside = isOutsideDialog(e, dialog); });
                dialog.addEventListener('pointerup', (e) => {
                    if (pressedOutside && isOutsideDialog(e, dialog)) dialog.close();
                });
            });
        }

        // Loading feedback on mutating form submissions
        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'GET') return;

            const submitBtn = event.submitter || form.querySelector('button[type="submit"]');
            if (submitBtn instanceof HTMLButtonElement && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-wait');
                if (!submitBtn.dataset.loadingApplied) {
                    submitBtn.dataset.loadingApplied = '1';
                    submitBtn.innerHTML = '<span class="inline-block w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full animate-spin mr-1.5 align-middle"></span>' + submitBtn.textContent.trim();
                }
            }
        });
    </script>
    @stack('scripts')
=======
@hasSection('standalone')
    @yield('standalone')
@else
    @php
        $authUser = auth()->user();
        $isAdmin = $authUser?->isAdmin() ?? false;
        $initials = 'U';
        if ($authUser && $authUser->name) {
            $parts = preg_split('/\s+/', trim($authUser->name));
            $initials = count($parts) >= 2
                ? mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1))
                : mb_strtoupper(mb_substr($authUser->name, 0, 2));
        }
    @endphp

    <div class="min-h-screen flex flex-col">
        {{-- Top Navbar (Figma h-14) --}}
        <header class="bg-white border-b border-[#E2E8F0] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 h-14 shrink-0">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <button type="button"
                        data-drawer-open
                        class="md:hidden p-2 -ml-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9] transition-colors"
                        aria-label="Buka Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="{{ auth()->check() ? route('dashboard') : route('rooms.index') }}" class="flex items-center gap-2 shrink-0">
                    <span class="w-8 h-8 bg-[#2563EB] rounded-xl flex items-center justify-center shadow-sm text-white">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                        </svg>
                    </span>
                    <span class="font-bold text-[#2563EB] text-lg sm:text-xl tracking-tight">SIPINJAM</span>
                </a>

                <span class="hidden sm:inline text-[#E2E8F0] select-none">|</span>
                <span class="hidden sm:inline text-xs font-medium text-[#64748B] truncate">
                    @auth
                        {{ $isAdmin ? 'Panel Petugas Sarana & Prasarana' : 'Sistem Peminjaman Ruang & Fasilitas Kampus' }}
                    @else
                        Sistem Peminjaman Ruang &amp; Fasilitas Kampus
                    @endauth
                </span>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $isAdmin ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-[#EFF6FF] text-[#2563EB] border-[#BFDBFE]' }}">
                        {{ $authUser->roleLabel() }}
                    </span>

                    <div class="w-px h-5 bg-[#E2E8F0] hidden sm:block"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl text-xs sm:text-sm font-semibold text-[#64748B] hover:bg-red-50 hover:text-[#DC2626] transition-colors"
                                title="Keluar dari akun">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline stroke-linecap="round" stroke-linejoin="round" points="16 17 21 12 16 7" />
                                <line stroke-linecap="round" stroke-linejoin="round" x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('rooms.index') }}"
                       class="hidden md:inline-flex items-center px-3 py-1.5 rounded-xl text-sm font-semibold {{ request()->routeIs('rooms.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }} transition-colors">
                        Daftar Ruang
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs sm:text-sm font-semibold text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A] transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-3.5 sm:px-4 py-1.5 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#2563EB] hover:bg-[#1D4ED8] transition-colors shadow-sm">
                        Daftar
                    </a>
                @endauth
            </div>
        </header>

        {{-- Body Container --}}
        <div class="flex-1 flex min-w-0">
            @auth
                {{-- Desktop Left Sidebar (Figma w-60 lg:w-64) --}}
                <aside class="hidden md:flex w-60 lg:w-64 bg-white border-r border-[#E2E8F0] flex-col shrink-0 sticky top-14 h-[calc(100vh-3.5rem)]">
                    <div class="px-5 py-4 border-b border-[#E2E8F0]">
                        <p class="text-[11px] font-bold uppercase tracking-wider {{ $isAdmin ? 'text-purple-600' : 'text-[#2563EB]' }}">
                            {{ $isAdmin ? 'Panel Petugas Sarpras' : 'Portal Peminjam' }}
                        </p>
                        <div class="flex items-center gap-3 mt-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 font-bold text-xs {{ $isAdmin ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-[#EFF6FF] text-[#2563EB] border border-[#BFDBFE]' }}">
                                {{ $initials }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#0F172A] truncate">{{ $authUser->name }}</p>
                                <p class="text-xs truncate {{ $isAdmin ? 'text-purple-600 font-medium' : 'text-[#64748B]' }}">
                                    {{ $authUser->prodi ? $authUser->roleLabel() . ' · ' . $authUser->prodi : $authUser->roleLabel() }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Navigasi Utama">
                        <a href="{{ route('dashboard') }}"
                           class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="7" height="9" x="3" y="3" rx="1" />
                                <rect width="7" height="5" x="14" y="3" rx="1" />
                                <rect width="7" height="9" x="14" y="12" rx="1" />
                                <rect width="7" height="5" x="3" y="16" rx="1" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('rooms.index') }}"
                           class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('rooms.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                            </svg>
                            {{ $isAdmin ? 'Kelola Ruang' : 'Cari Ruang' }}
                        </a>

                        <a href="{{ route('bookings.index') }}"
                           class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('bookings.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v4a2 2 0 0 0 2 2h4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 9H8M16 13H8M16 17H8" />
                            </svg>
                            {{ $isAdmin ? 'Pengajuan' : 'Pengajuan Saya' }}
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('profile.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            Profil
                        </a>
                    </nav>

                    <div class="px-3 py-4 border-t border-[#E2E8F0]">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-[#64748B] hover:bg-red-50 hover:text-[#DC2626] transition-colors">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline stroke-linecap="round" stroke-linejoin="round" points="16 17 21 12 16 7" />
                                    <line stroke-linecap="round" stroke-linejoin="round" x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </aside>
            @endauth

            {{-- Mobile Slide-Over Drawer --}}
            <div id="mobile-drawer" class="fixed inset-0 z-50 md:hidden hidden" role="dialog" aria-modal="true" aria-label="Menu Navigasi">
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" data-drawer-close></div>
                <aside class="fixed top-0 bottom-0 left-0 w-72 max-w-[85vw] bg-white shadow-2xl z-50 flex flex-col">
                    <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                        <div>
                            <p class="text-[#2563EB] font-bold text-xl tracking-tight">SIPINJAM</p>
                            <p class="text-xs text-[#64748B] mt-0.5">
                                @auth
                                    {{ $isAdmin ? 'Panel Petugas Sarpras' : 'Portal Peminjam' }}
                                @else
                                    Peminjaman Ruang Kampus
                                @endauth
                            </p>
                        </div>
                        <button type="button" data-drawer-close
                                class="p-1.5 rounded-xl text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A] transition-colors"
                                aria-label="Tutup Menu">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    @auth
                        <div class="px-5 py-4 border-b border-[#E2E8F0]">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 font-bold text-xs {{ $isAdmin ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-[#EFF6FF] text-[#2563EB] border border-[#BFDBFE]' }}">
                                    {{ $initials }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#0F172A] truncate">{{ $authUser->name }}</p>
                                    <p class="text-xs truncate {{ $isAdmin ? 'text-purple-600 font-medium' : 'text-[#64748B]' }}">{{ $authUser->roleLabel() }}</p>
                                </div>
                            </div>
                        </div>
                    @endauth

                    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                        @auth
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('rooms.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('rooms.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                                {{ $isAdmin ? 'Kelola Ruang' : 'Cari Ruang' }}
                            </a>
                            <a href="{{ route('bookings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('bookings.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                                {{ $isAdmin ? 'Pengajuan' : 'Pengajuan Saya' }}
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('profile.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                                Profil
                            </a>
                        @else
                            <a href="{{ route('rooms.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('rooms.*') ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]' }}">
                                Daftar Ruang
                            </a>
                            <a href="{{ route('login') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-[#64748B] hover:bg-[#F8FAFC] hover:text-[#0F172A]">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-[#2563EB] bg-[#EFF6FF]">
                                Daftar Akun
                            </a>
                        @endauth
                    </nav>

                    @auth
                        <div class="px-3 py-4 border-t border-[#E2E8F0]">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-[#DC2626] bg-red-50 hover:bg-red-100 transition-colors">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endauth
                </aside>
            </div>

            {{-- Main Content Area --}}
            <div class="flex-1 flex flex-col min-w-0">
                <main class="flex-1 w-full {{ auth()->check() ? 'max-w-6xl mx-auto p-4 sm:p-6 lg:p-8 pb-24 md:pb-8' : 'max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8' }}">
                    @if (session('success'))
                        <div data-alert class="mb-5 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-[18px] h-[18px] text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                                </svg>
                                <p class="text-sm text-emerald-800 font-medium">{{ session('success') }}</p>
                            </div>
                            <button type="button" data-dismiss class="text-emerald-600 hover:text-emerald-800 shrink-0 p-0.5" aria-label="Tutup notifikasi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div data-alert class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-[18px] h-[18px] text-[#DC2626] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <line stroke-linecap="round" x1="12" x2="12" y1="8" y2="12" />
                                    <line stroke-linecap="round" x1="12" x2="12.01" y1="16" y2="16" />
                                </svg>
                                <p class="text-sm text-red-800 font-medium">{{ session('error') }}</p>
                            </div>
                            <button type="button" data-dismiss class="text-[#DC2626] hover:text-red-800 shrink-0 p-0.5" aria-label="Tutup notifikasi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </main>

                <footer class="border-t border-[#E2E8F0] bg-white py-4 px-4 text-center text-xs text-[#64748B] {{ auth()->check() ? 'mb-14 md:mb-0' : '' }}">
                    &copy; {{ date('Y') }} <span class="font-semibold text-[#2563EB]">SIPINJAM</span> &mdash; Sistem Informasi Peminjaman Ruang &amp; Fasilitas Kampus
                </footer>
            </div>
        </div>

        @auth
            {{-- Mobile Bottom Navigation (Figma M01/MobileBottomNav) --}}
            <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-[#E2E8F0] px-2 py-1.5 flex items-center justify-around z-30 shadow-[0_-4px_12px_rgba(0,0,0,0.05)]" aria-label="Navigasi Mobile">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-xl {{ request()->routeIs('dashboard') ? 'text-[#2563EB]' : 'text-[#64748B]' }}">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg>
                    <span class="text-[10px] {{ request()->routeIs('dashboard') ? 'font-bold' : 'font-medium' }}">Dashboard</span>
                </a>
                <a href="{{ route('rooms.index') }}" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-xl {{ request()->routeIs('rooms.*') ? 'text-[#2563EB]' : 'text-[#64748B]' }}">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                    </svg>
                    <span class="text-[10px] {{ request()->routeIs('rooms.*') ? 'font-bold' : 'font-medium' }}">Ruang</span>
                </a>
                <a href="{{ route('bookings.index') }}" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-xl {{ request()->routeIs('bookings.*') ? 'text-[#2563EB]' : 'text-[#64748B]' }}">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v4a2 2 0 0 0 2 2h4M16 13H8M16 17H8" />
                    </svg>
                    <span class="text-[10px] {{ request()->routeIs('bookings.*') ? 'font-bold' : 'font-medium' }}">Pengajuan</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-xl {{ request()->routeIs('profile.*') ? 'text-[#2563EB]' : 'text-[#64748B]' }}">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span class="text-[10px] {{ request()->routeIs('profile.*') ? 'font-bold' : 'font-medium' }}">Profil</span>
                </a>
            </nav>
        @endauth
    </div>
@endif
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
</body>
</html>

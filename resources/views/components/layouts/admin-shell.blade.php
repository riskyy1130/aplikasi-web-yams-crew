@props(['user'])

@php
    $navItems = [
        [
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'icon' => 'dashboard',
        ],
        [
            'label' => 'Verifikasi Pengajuan',
            'href' => route('bookings.index'),
            'active' => request()->routeIs('bookings.*'),
            'icon' => 'bookings',
        ],
        [
            'label' => 'Kelola Ruangan',
            'href' => route('rooms.index'),
            'active' => request()->routeIs('rooms.*'),
            'icon' => 'rooms',
        ],
        [
            'label' => 'Profil Pengelola',
            'href' => route('profile.edit'),
            'active' => request()->routeIs('profile.*'),
            'icon' => 'profile',
        ],
    ];
@endphp

<div class="min-h-screen flex bg-[#F8FAFC]">
    {{-- Desktop Admin Sidebar (Distinct Dark Slate Theme + Purple Accent) --}}
    <aside class="hidden md:flex md:w-64 lg:w-72 bg-[#0F172A] text-slate-200 flex-col shrink-0 sticky top-0 h-screen border-r border-slate-800">
        <div class="px-6 py-5 border-b border-slate-800/90 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#7C3AED] to-[#4F46E5] flex items-center justify-center shadow-lg shadow-purple-900/40 shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-white font-bold text-lg tracking-tight leading-none">SIPINJAM</p>
                <p class="text-[11px] text-purple-300 font-semibold mt-1 truncate">Panel Petugas Sarpras</p>
            </div>
        </div>

        <div class="px-5 py-4 border-b border-slate-800/80">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 border border-purple-400/30 text-purple-200 font-bold text-sm flex items-center justify-center shrink-0">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-500/20 text-purple-200 border border-purple-400/30 mt-0.5">
                        Administrator
                    </span>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Menu Admin">
            <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Manajemen Sarpras</p>
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-[#7C3AED] text-white shadow-sm shadow-purple-900/50' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    @if ($item['icon'] === 'dashboard')
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-3a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z" />
                        </svg>
                    @elseif ($item['icon'] === 'bookings')
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    @elseif ($item['icon'] === 'rooms')
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    @else
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    @endif
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="px-3 py-4 border-t border-slate-800/90 space-y-2">
            <a href="{{ route('rooms.create') }}"
               class="flex items-center justify-center gap-2 w-full px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-purple-200 text-xs font-semibold border border-slate-700 transition-colors">
                <span>+ Tambah Ruangan</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-red-500/15 hover:text-red-300 transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Admin Drawer (<dialog> modal) --}}
    <dialog id="admin-mobile-drawer" class="sp-drawer md:hidden" aria-label="Menu Admin" closedby="any">
        <div class="h-full w-full bg-[#0F172A] text-slate-200 flex flex-col shadow-2xl">
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <p class="text-white font-bold text-lg tracking-tight">SIPINJAM</p>
                    <p class="text-[11px] text-purple-300 font-semibold">Panel Petugas Sarpras</p>
                </div>
                <button type="button"
                        onclick="document.getElementById('admin-mobile-drawer').close()"
                        autofocus
                        class="p-2 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white"
                        aria-label="Tutup Menu Admin">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-5 py-3.5 border-b border-slate-800">
                <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                <p class="text-xs text-purple-300 font-semibold mt-0.5">Administrator</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Navigasi Mobile Admin">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-[#7C3AED] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full px-3.5 py-2.5 rounded-xl text-sm font-semibold text-left text-red-300 hover:bg-red-500/15">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    {{-- Admin Main Column --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-white border-b border-[#E2E8F0] sticky top-0 z-30 h-14 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        onclick="document.getElementById('admin-mobile-drawer').showModal()"
                        class="md:hidden p-2 -ml-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9]"
                        aria-label="Buka Menu Admin"
                        aria-controls="admin-mobile-drawer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="md:hidden font-bold text-[#7C3AED] text-base tracking-tight">SIPINJAM</span>
                <span class="hidden md:inline text-xs font-semibold text-[#64748B] truncate">
                    Console Administrasi &amp; Verifikasi Fasilitas Kampus
                </span>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                    Petugas Sarpras
                </span>
                <a href="{{ route('rooms.create') }}"
                   class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-xl bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-xs font-semibold transition-colors">
                    + Ruang Baru
                </a>
            </div>
        </header>

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @include('layouts._flash')
            {{ $slot }}
        </main>

        <footer class="border-t border-[#E2E8F0] bg-white py-3.5 px-4 sm:px-6 text-center text-xs text-[#64748B]">
            &copy; {{ date('Y') }} SIPINJAM &mdash; Panel Pengelola Sarana &amp; Prasarana Kampus
        </footer>
    </div>
</div>

@props(['user' => null])

@php
    $navItems = [
        ['label' => 'Daftar Ruang', 'href' => route('rooms.index'), 'active' => request()->routeIs('rooms.*')],
    ];

    if ($user) {
        $navItems[] = ['label' => 'Dashboard', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')];
        $navItems[] = ['label' => 'Pengajuan Saya', 'href' => route('bookings.index'), 'active' => request()->routeIs('bookings.*')];
        $navItems[] = ['label' => 'Profil', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.*')];
    }
@endphp

<div class="min-h-screen flex flex-col bg-[#F8FAFC]">
    {{-- Bright Borrower Portal Header (Dosen, Mahasiswa, Staf & Guest) --}}
    <header class="bg-white border-b border-[#E2E8F0] sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 gap-4">
                <div class="flex items-center gap-6 min-w-0">
                    <a href="{{ route('rooms.index') }}" class="flex items-center gap-2.5 font-bold text-lg text-[#2563EB] tracking-tight shrink-0">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-[#2563EB] text-white shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
                            </svg>
                        </span>
                        <span>SIPINJAM</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Peminjam">
                        @foreach ($navItems as $item)
                            <a href="{{ $item['href'] }}"
                               class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="hidden md:flex items-center gap-3 shrink-0">
                    @if ($user)
                        <a href="{{ route('bookings.create') }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold transition-colors shadow-sm shadow-blue-500/20">
                            + Ajukan Peminjaman
                        </a>
                        <div class="w-px h-5 bg-[#E2E8F0]"></div>
                        <div class="text-right leading-tight">
                            <p class="text-sm font-semibold text-[#0F172A]">{{ $user->name }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#EFF6FF] text-[#2563EB] border border-[#BFDBFE]">
                                {{ $user->roleLabel() }}
                            </span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-2 rounded-xl text-xs font-semibold text-[#64748B] hover:text-[#DC2626] hover:bg-red-50 transition-colors">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A] transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[#2563EB] hover:bg-[#1D4ED8] transition-colors shadow-sm shadow-blue-500/20">
                            Daftar
                        </a>
                    @endif
                </div>

                <button type="button"
                        onclick="document.getElementById('borrower-mobile-nav').classList.toggle('hidden')"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-xl text-[#64748B] hover:bg-[#F1F5F9]"
                        aria-label="Toggle Menu"
                        aria-controls="borrower-mobile-nav">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="borrower-mobile-nav" class="hidden md:hidden border-t border-[#E2E8F0] bg-white px-4 py-3 space-y-1">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="block px-3 py-2 rounded-xl text-sm font-semibold {{ $item['active'] ? 'bg-[#EFF6FF] text-[#2563EB]' : 'text-[#0F172A] hover:bg-[#F1F5F9]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach

            @if ($user)
                <a href="{{ route('bookings.create') }}"
                   class="block px-3 py-2 rounded-xl text-sm font-semibold text-white bg-[#2563EB] text-center mt-2">
                    + Ajukan Peminjaman
                </a>
                <div class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                    <span class="text-xs text-[#64748B] truncate">{{ $user->name }} ({{ $user->roleLabel() }})</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#DC2626] bg-red-50">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="pt-2 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center px-3 py-2 rounded-xl text-sm font-semibold text-[#0F172A] border border-[#E2E8F0]">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-3 py-2 rounded-xl text-sm font-semibold text-white bg-[#2563EB]">Daftar</a>
                </div>
            @endif
        </div>
    </header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('layouts._flash')
        {{ $slot }}
    </main>

    <footer class="border-t border-[#E2E8F0] bg-white py-4 text-center text-xs text-[#64748B]">
        &copy; {{ date('Y') }} SIPINJAM &mdash; Portal Peminjaman Ruang &amp; Fasilitas Kampus
    </footer>
</div>

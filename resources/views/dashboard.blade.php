@extends('layouts.app')

@section('title', $user->isAdmin() ? 'Dashboard Admin - SIPINJAM' : 'Dashboard Peminjam - SIPINJAM')

@section('content')
<<<<<<< HEAD
    @if ($user->isAdmin())
        @include('dashboard._admin')
    @else
        @include('dashboard._borrower')
    @endif
=======
<div class="space-y-6">
    {{-- Page Header (Figma D01 / AM01) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
                {{ $user->isAdmin() ? 'Dashboard Petugas Sarpras' : 'Dashboard' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                Selamat datang, <span class="font-semibold text-[#0F172A]">{{ $user->name }}</span>
                &middot; {{ $user->roleLabel() }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('bookings.create') }}"
               class="sip-btn-primary px-4 py-2.5 text-xs sm:text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                Ajukan Peminjaman
            </a>
            @if ($user->isAdmin())
                <a href="{{ route('rooms.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E2E8F0] hover:border-[#2563EB] hover:text-[#2563EB] text-[#0F172A] text-xs sm:text-sm font-semibold transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Ruangan
                </a>
            @endif
        </div>
    </div>

    {{-- 4 Tinted KPI Summary Cards (Figma D01) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="rounded-2xl border border-[#BFDBFE] bg-[#EFF6FF] p-4 sm:p-5">
            <p class="text-xs sm:text-sm text-[#64748B] mb-2 leading-snug">
                {{ $user->isAdmin() ? 'Pengajuan Masuk' : 'Total Pengajuan' }}
            </p>
            <p class="text-2xl sm:text-3xl font-bold text-[#2563EB]">{{ $total }}</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
            <p class="text-xs sm:text-sm text-[#64748B] mb-2 leading-snug">Menunggu Verifikasi</p>
            <p class="text-2xl sm:text-3xl font-bold text-amber-600">{{ $pending }}</p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 sm:p-5">
            <p class="text-xs sm:text-sm text-[#64748B] mb-2 leading-snug">Disetujui</p>
            <p class="text-2xl sm:text-3xl font-bold text-emerald-600">{{ $approved }}</p>
        </div>

        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-5">
            <p class="text-xs sm:text-sm text-[#64748B] mb-2 leading-snug">Ditolak</p>
            <p class="text-2xl sm:text-3xl font-bold text-[#DC2626]">{{ $rejected }}</p>
        </div>
    </div>

    {{-- Compact Room Availability Strip --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] px-5 py-4 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-[#64748B]">Ketersediaan Ruang Kampus</p>
                <p class="text-sm sm:text-base font-bold text-[#0F172A]">
                    <span class="text-emerald-600">{{ $availableRooms }}</span> dari {{ $totalRooms }} ruangan tersedia untuk dipinjam
                    @if ($cancelled > 0)
                        <span class="text-xs font-normal text-[#64748B] ml-1">({{ $cancelled }} pengajuan dibatalkan)</span>
                    @endif
                </p>
            </div>
        </div>
        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#2563EB] hover:underline self-start sm:self-auto">
            Lihat Daftar Ruang
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
            </svg>
        </a>
    </div>

    {{-- Pengajuan Terbaru (Figma D01 Desktop Table + AM01 Mobile Cards) --}}
    <div>
        <div class="flex items-center justify-between mb-3.5">
            <h2 class="text-base font-bold text-[#0F172A]">Pengajuan Terbaru</h2>
            <a href="{{ route('bookings.index') }}" class="text-xs sm:text-sm text-[#2563EB] font-semibold hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        {{-- Mobile Cards (< sm) --}}
        <div class="sm:hidden space-y-2.5">
            @forelse ($recentBookings as $booking)
                <a href="{{ route('bookings.show', $booking) }}"
                   class="block bg-white border border-[#E2E8F0] rounded-2xl p-4 shadow-sm hover:border-[#BFDBFE] transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="font-mono text-xs font-bold text-[#2563EB]">
                            SIP-{{ str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT) }}
                        </span>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <p class="text-sm font-semibold text-[#0F172A]">{{ $booking->activity_name }}</p>
                    <p class="text-xs text-[#64748B] mt-0.5">
                        {{ $booking->room->name ?? '-' }} &middot; {{ $booking->booking_date?->format('d/m/Y') }}
                    </p>
                    <p class="text-xs text-[#94A3B8] mt-1">
                        {{ substr((string) $booking->start_time, 0, 5) }} &ndash; {{ substr((string) $booking->end_time, 0, 5) }}
                        @if ($user->isAdmin())
                            &middot; {{ $booking->user?->name ?? $booking->borrower_name ?? '-' }}
                        @endif
                    </p>
                </a>
            @empty
                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">
                    Belum ada pengajuan peminjaman.
                </div>
            @endforelse
        </div>

        {{-- Desktop Table (>= sm) --}}
        <div class="hidden sm:block bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC]">
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">ID</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Kegiatan</th>
                            @if ($user->isAdmin())
                                <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Pemohon</th>
                            @endif
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Ruang</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Tanggal &amp; Waktu</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Status</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($recentBookings as $booking)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0F172A] whitespace-nowrap">
                                    SIP-{{ str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-3.5 text-sm font-semibold text-[#0F172A]">{{ $booking->activity_name }}</td>
                                @if ($user->isAdmin())
                                    <td class="px-5 py-3.5 text-sm text-[#64748B]">{{ $booking->user?->name ?? $booking->borrower_name ?? '-' }}</td>
                                @endif
                                <td class="px-5 py-3.5 text-sm text-[#64748B]">{{ $booking->room->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-sm text-[#64748B] whitespace-nowrap">
                                    {{ $booking->booking_date?->format('d/m/Y') }}
                                    <span class="text-xs text-[#94A3B8] ml-1">{{ substr((string) $booking->start_time, 0, 5) }}–{{ substr((string) $booking->end_time, 0, 5) }}</span>
                                </td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$booking->status" /></td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="inline-flex items-center gap-1 text-sm text-[#2563EB] font-semibold hover:underline">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $user->isAdmin() ? 7 : 6 }}" class="px-5 py-10 text-center text-sm text-[#64748B]">
                                    Belum ada pengajuan peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
@endsection

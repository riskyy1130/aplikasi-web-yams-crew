@extends('layouts.app')

@section('title', 'Daftar Pengajuan Peminjaman - SIPINJAM')

@section('content')
@php
    $statusTabs = [
        ''          => 'Semua',
        'pending'   => 'Menunggu Verifikasi',
        'approved'  => 'Disetujui',
        'rejected'  => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];
    $currentStatus = (string) request('status', '');
@endphp

<div class="space-y-6">
    {{-- Page Header (Figma D02 / AM02) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Daftar Pengajuan</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                Menampilkan <span id="booking-visible-count" class="font-semibold text-[#0F172A]">{{ $bookings->count() }}</span> pengajuan peminjaman ruang.
            </p>
        </div>

        <a href="{{ route('bookings.create') }}"
           class="sip-btn-primary px-4 py-2.5 text-xs sm:text-sm self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            Ajukan Peminjaman Baru
        </a>
    </div>

    {{-- Search & Status Filter Bar (Figma D02) --}}
    <div class="flex flex-col lg:flex-row lg:items-center gap-3">
        <div class="sip-input-wrap flex-1 min-w-[220px] shadow-xs">
            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8" />
                <path stroke-linecap="round" d="m21 21-4.3-4.3" />
            </svg>
            <input type="text" data-booking-search
                   placeholder="Cari ID (SIP-001), kegiatan, pemohon, atau ruang..."
                   class="sip-input" aria-label="Cari pengajuan">
        </div>

        <div class="flex items-center gap-1.5 flex-wrap">
            @foreach ($statusTabs as $key => $label)
                <a href="{{ route('bookings.index', $key ? ['status' => $key] : []) }}"
                   class="px-3 py-2 rounded-xl text-xs font-semibold transition-colors whitespace-nowrap {{ $currentStatus === $key ? 'bg-[#2563EB] text-white shadow-xs' : 'bg-white border border-[#E2E8F0] text-[#64748B] hover:border-[#2563EB] hover:text-[#2563EB]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Mobile Cards View (< md — Figma AM02) --}}
    <div class="md:hidden space-y-3">
        @forelse ($bookings as $booking)
            @php
                $code = 'SIP-' . str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT);
                $borrower = $booking->user?->name ?? $booking->borrower_name ?? '-';
                $roomName = $booking->room->name ?? '-';
                $searchText = "{$code} {$booking->activity_name} {$borrower} {$roomName}";
            @endphp
            <div data-booking-item data-booking-id="{{ $booking->id }}" data-search-text="{{ $searchText }}"
                 class="bg-white border border-[#E2E8F0] rounded-2xl p-4 shadow-sm space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-bold text-[#2563EB]">{{ $code }}</span>
                    <x-status-badge :status="$booking->status" />
                </div>

                <div>
                    <h2 class="text-sm font-bold text-[#0F172A]">{{ $booking->activity_name }}</h2>
                    <p class="text-xs text-[#64748B] mt-0.5">{{ $roomName }} &middot; {{ $borrower }}</p>
                    <div class="flex items-center gap-3 mt-1.5 text-xs text-[#94A3B8]">
                        <span>{{ $booking->booking_date?->format('d/m/Y') }}</span>
                        <span class="font-mono">{{ substr((string) $booking->start_time, 0, 5) }}–{{ substr((string) $booking->end_time, 0, 5) }}</span>
                    </div>
                </div>

                <div class="pt-2.5 border-t border-[#F1F5F9] flex flex-wrap items-center gap-1.5">
                    <a href="{{ route('bookings.show', $booking) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#0F172A] hover:bg-[#F8FAFC]">
                        Lihat Detail
                    </a>

                    @can('review', $booking)
                        @if ($booking->status === 'pending')
                            <form action="{{ route('bookings.approve', $booking) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                    Setujui
                                </button>
                            </form>
                            <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-[#DC2626] text-[#DC2626] text-xs font-semibold hover:bg-red-50">
                                    Tolak
                                </button>
                            </form>
                        @endif
                    @endcan

                    @can('update', $booking)
                        <a href="{{ route('bookings.edit', $booking) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#EFF6FF] text-[#2563EB] text-xs font-semibold hover:bg-[#DBEAFE]">
                            Edit
                        </a>
                    @endcan

                    @can('cancel', $booking)
                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 text-[#64748B] text-xs font-semibold hover:bg-slate-200">
                                Batalkan
                            </button>
                        </form>
                    @endcan

                    @can('delete', $booking)
                        <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus pengajuan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-[#DC2626] text-xs font-semibold hover:bg-red-100">
                                Hapus
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center text-sm text-[#64748B]">
                Belum ada pengajuan peminjaman.
            </div>
        @endforelse
    </div>

    {{-- Desktop Table View (>= md — Figma D02) --}}
    <div class="hidden md:block bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left min-w-[760px]">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">ID</th>
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Kegiatan</th>
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Pemohon</th>
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Ruang</th>
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Tanggal &amp; Waktu</th>
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Status</th>
                        <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($bookings as $booking)
                        @php
                            $code = 'SIP-' . str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT);
                            $borrower = $booking->user?->name ?? $booking->borrower_name ?? '-';
                            $roomName = $booking->room->name ?? '-';
                            $searchText = "{$code} {$booking->activity_name} {$borrower} {$roomName}";
                        @endphp
                        <tr data-booking-item data-booking-id="{{ $booking->id }}" data-search-text="{{ $searchText }}"
                            class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0F172A] whitespace-nowrap">{{ $code }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#0F172A]">{{ $booking->activity_name }}</td>
                            <td class="px-5 py-3.5 text-[#64748B]">{{ $borrower }}</td>
                            <td class="px-5 py-3.5 text-[#64748B]">{{ $roomName }}</td>
                            <td class="px-5 py-3.5 text-[#64748B] whitespace-nowrap">
                                {{ $booking->booking_date?->format('d/m/Y') }}
                                <span class="text-xs font-mono text-[#94A3B8] ml-1">{{ substr((string) $booking->start_time, 0, 5) }}–{{ substr((string) $booking->end_time, 0, 5) }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$booking->status" />
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    Detail
                                </a>

                                @can('review', $booking)
                                    @if ($booking->status === 'pending')
                                        <form action="{{ route('bookings.approve', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition-colors">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#DC2626] text-[#DC2626] text-xs font-semibold hover:bg-red-50 transition-colors">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                @endcan

                                @can('update', $booking)
                                    <a href="{{ route('bookings.edit', $booking) }}"
                                       class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-[#EFF6FF] text-[#2563EB] text-xs font-semibold hover:bg-[#DBEAFE] transition-colors">
                                        Edit
                                    </a>
                                @endcan

                                @can('cancel', $booking)
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 text-[#64748B] text-xs font-semibold hover:bg-slate-200 transition-colors">
                                            Batalkan
                                        </button>
                                    </form>
                                @endcan

                                @can('delete', $booking)
                                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-red-50 text-[#DC2626] text-xs font-semibold hover:bg-red-100 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-[#64748B]">
                                Belum ada pengajuan peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="booking-search-empty" class="hidden bg-white rounded-2xl border border-[#E2E8F0] p-8 text-center text-sm text-[#64748B]">
        Tidak ada pengajuan yang cocok dengan kata kunci pencarian.
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Antrean Verifikasi Pengajuan - SIPINJAM' : 'Pengajuan Saya - SIPINJAM')

@section('content')
@php
<<<<<<< HEAD
    $isAdmin = auth()->user()->isAdmin();
    $statuses = [
        '' => 'Semua',
        'pending' => 'Menunggu Verifikasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<div class="space-y-6">
    @if ($isAdmin)
        {{-- ADMIN VIEW (Figma D02 + D04Modal): Antrean Verifikasi Pengelola --}}
        <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">Verifikasi Pengajuan Peminjaman</h1>
                <p class="text-sm text-[#64748B] mt-1">{{ $bookings->count() }} pengajuan ditampilkan pada antrean saat ini.</p>
            </div>
        </section>

        <div class="flex flex-wrap gap-2">
            @foreach ($statuses as $key => $label)
                <a href="{{ route('bookings.index', $key ? ['status' => $key] : []) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ request('status', '') === $key ? 'bg-[#7C3AED] text-white border-[#7C3AED]' : 'bg-white text-[#64748B] border-[#E2E8F0] hover:border-[#7C3AED] hover:text-[#7C3AED]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <x-empty-state
                title="Tidak ada pengajuan pada filter ini"
                description="Coba pilih status lain atau tunggu pengajuan baru dari mahasiswa dan dosen."
                :actionHref="route('bookings.index')"
                actionLabel="Tampilkan Semua Pengajuan"
            />
        @else
            <section class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
                <div tabindex="0" role="region" aria-label="Tabel antrean verifikasi pengajuan" class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0]">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">ID</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Pemohon</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Kegiatan &amp; Ruang</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Tanggal &amp; Waktu</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($bookings as $booking)
                                @php($code = '#' . str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT))
                                @php($borrower = $booking->user?->name ?? $booking->borrower_name ?? '-')
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0F172A]">{{ $code }}</td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-[#0F172A]">{{ $borrower }}</p>
                                        <p class="text-xs text-[#64748B]">{{ $booking->user?->roleLabel() ?? 'Peminjam' }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-[#0F172A]">{{ $booking->activity_name }}</p>
                                        <p class="text-xs text-[#64748B]">{{ $booking->room->name ?? '-' }} &middot; {{ $booking->participants }} peserta</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-[#64748B]">
                                        <p class="font-medium text-[#0F172A]">{{ $booking->booking_date?->format('d/m/Y') }}</p>
                                        <p>{{ $booking->start_time }} - {{ $booking->end_time }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <x-status-badge :status="$booking->status" />
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('bookings.show', $booking) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-[#0F172A] hover:bg-[#F8FAFC]">
                                            Tinjau
                                        </a>

                                        @can('review', $booking)
                                            @if ($booking->status === 'pending')
                                                <form action="{{ route('bookings.approve', $booking) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <button type="button"
                                                        onclick="openRejectBookingModal('{{ route('bookings.reject', $booking) }}', @js($code), @js($borrower), @js($booking->room->name ?? '-'))"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-xl border border-[#DC2626] text-[#DC2626] hover:bg-red-50 text-xs font-semibold">
                                                    Tolak
                                                </button>
                                            @endif
                                        @endcan

                                        @can('delete', $booking)
                                            <button type="button"
                                                    onclick="openDeleteBookingModal('{{ route('bookings.destroy', $booking) }}', @js($booking->activity_name))"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-xl bg-red-50 text-[#DC2626] hover:bg-red-100 text-xs font-semibold">
                                                Hapus
                                            </button>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        {{-- Figma D04Modal: Tolak Pengajuan Modal --}}
        <dialog id="reject-booking-dialog" class="sp-dialog rounded-2xl border border-[#E2E8F0] bg-white p-0 w-full max-w-md shadow-2xl" aria-labelledby="reject-dialog-title" closedby="any">
            <div class="flex items-center justify-between px-6 py-4 border-b border-[#E2E8F0]">
                <h2 id="reject-dialog-title" class="text-base font-bold text-[#0F172A]">Tolak Pengajuan</h2>
                <button type="button" onclick="document.getElementById('reject-booking-dialog').close()"
                        class="w-8 h-8 rounded-xl hover:bg-[#F1F5F9] flex items-center justify-center text-[#64748B]" aria-label="Tutup dialog">
                    &times;
                </button>
            </div>
            <form id="reject-booking-form" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="px-6 py-5 space-y-4">
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 space-y-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#64748B]">No. Pengajuan</span>
                            <span id="reject-booking-code" class="font-mono font-bold text-[#0F172A]"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#64748B]">Pemohon</span>
                            <span id="reject-booking-borrower" class="font-semibold text-[#0F172A]"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#64748B]">Ruang</span>
                            <span id="reject-booking-room" class="font-semibold text-[#0F172A]"></span>
                        </div>
                    </div>

                    <div>
                        <label for="reject-reason-input" class="block text-xs font-bold text-[#0F172A] mb-1.5">
                            Alasan Penolakan <span class="text-[#DC2626]">*</span>
                        </label>
                        <textarea id="reject-reason-input" name="rejection_reason" rows="4" required autofocus
                                  placeholder="Masukkan alasan penolakan untuk pemohon..."
                                  class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none resize-none"></textarea>
                    </div>
                </div>
                <div class="flex items-center gap-3 px-6 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    <button type="button" onclick="document.getElementById('reject-booking-dialog').close()"
                            class="flex-1 border border-[#E2E8F0] bg-white text-[#64748B] py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 bg-[#DC2626] hover:bg-red-700 text-white py-2.5 rounded-xl text-sm font-bold">
                        Tolak Pengajuan
                    </button>
                </div>
            </form>
        </dialog>

        {{-- Delete Confirmation Dialog --}}
        <dialog id="delete-booking-dialog" class="sp-dialog rounded-2xl border border-[#E2E8F0] bg-white p-0 w-full max-w-md shadow-2xl" aria-labelledby="delete-booking-title" closedby="any">
            <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 id="delete-booking-title" class="text-base font-bold text-[#0F172A]">Hapus Pengajuan</h2>
                <button type="button" onclick="document.getElementById('delete-booking-dialog').close()"
                        class="w-8 h-8 rounded-xl hover:bg-[#F1F5F9] flex items-center justify-center text-[#64748B]" aria-label="Tutup dialog">
                    &times;
                </button>
            </div>
            <div class="px-6 py-5 text-sm text-[#64748B]">
                Hapus data pengajuan <strong id="delete-booking-name" class="text-[#0F172A]"></strong>?
            </div>
            <form id="delete-booking-form" method="POST" action="" class="px-6 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC] flex items-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" autofocus onclick="document.getElementById('delete-booking-dialog').close()"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white text-sm font-semibold text-[#64748B] hover:bg-slate-100">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#DC2626] hover:bg-red-700 text-white text-sm font-bold">
                    Hapus
                </button>
            </form>
        </dialog>

        @push('scripts')
        <script>
            function openRejectBookingModal(actionUrl, code, borrower, room) {
                const dialog = document.getElementById('reject-booking-dialog');
                document.getElementById('reject-booking-form').setAttribute('action', actionUrl);
                document.getElementById('reject-booking-code').textContent = code;
                document.getElementById('reject-booking-borrower').textContent = borrower;
                document.getElementById('reject-booking-room').textContent = room;
                document.getElementById('reject-reason-input').value = '';
                dialog.showModal();
            }

            function openDeleteBookingModal(actionUrl, name) {
                const dialog = document.getElementById('delete-booking-dialog');
                document.getElementById('delete-booking-form').setAttribute('action', actionUrl);
                document.getElementById('delete-booking-name').textContent = name;
                dialog.showModal();
            }
        </script>
        @endpush
    @else
        {{-- BORROWER VIEW (Dosen & Mahasiswa): Pengajuan Saya --}}
        <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">Pengajuan Saya</h1>
                <p class="text-sm text-[#64748B] mt-1">Pantau status verifikasi, ubah detail, atau batalkan pengajuan ruang Anda.</p>
            </div>
            <a href="{{ route('bookings.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-semibold transition-colors shadow-sm shadow-blue-500/20 shrink-0">
                + Ajukan Peminjaman
            </a>
        </section>

        <div class="flex flex-wrap gap-2">
            @foreach ($statuses as $key => $label)
                <a href="{{ route('bookings.index', $key ? ['status' => $key] : []) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ request('status', '') === $key ? 'bg-[#2563EB] text-white border-[#2563EB]' : 'bg-white text-[#64748B] border-[#E2E8F0] hover:border-[#2563EB] hover:text-[#2563EB]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <x-empty-state
                title="Belum ada pengajuan peminjaman"
                description="Anda belum memiliki pengajuan untuk status ini. Silakan pilih ruang dan buat pengajuan baru."
                :actionHref="route('bookings.create')"
                actionLabel="+ Buat Pengajuan Baru"
            />
        @else
            <section class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
                <div tabindex="0" role="region" aria-label="Daftar pengajuan peminjaman saya" class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0]">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Kegiatan</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Ruangan</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Tanggal &amp; Waktu</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($bookings as $booking)
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[#0F172A]">{{ $booking->activity_name }}</p>
                                        @if ($booking->rejection_reason)
                                            <p class="text-xs text-[#DC2626] mt-0.5 truncate max-w-xs">Alasan: {{ $booking->rejection_reason }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-[#64748B]">{{ $booking->room->name ?? '-' }}</td>
                                    <td class="px-5 py-4 text-xs text-[#64748B]">
                                        <p class="font-medium text-[#0F172A]">{{ $booking->booking_date?->format('d/m/Y') }}</p>
                                        <p>{{ $booking->start_time }} - {{ $booking->end_time }}</p>
                                    </td>
                                    <td class="px-5 py-4"><x-status-badge :status="$booking->status" /></td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('bookings.show', $booking) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-[#0F172A] hover:bg-[#F8FAFC]">
                                            Detail
                                        </a>
                                        @can('update', $booking)
                                            <a href="{{ route('bookings.edit', $booking) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-xl bg-[#EFF6FF] text-[#2563EB] hover:bg-blue-100 text-xs font-semibold">
                                                Edit
                                            </a>
                                        @endcan
                                        @can('cancel', $booking)
                                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 text-[#64748B] hover:bg-slate-200 text-xs font-semibold">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    @endif
=======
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
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
</div>
@endsection

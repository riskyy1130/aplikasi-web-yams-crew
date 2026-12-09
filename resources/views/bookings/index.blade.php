@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Antrean Verifikasi Pengajuan - SIPINJAM' : 'Pengajuan Saya - SIPINJAM')

@section('content')
@php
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
                <p class="text-sm text-[#64748B] mt-1">
                    <span id="booking-visible-count">{{ $bookings->count() }}</span> pengajuan ditampilkan pada antrean saat ini.
                </p>
            </div>
        </section>

        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <div class="sip-input-wrap flex-1 min-w-[220px]">
                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" data-booking-search placeholder="Cari ID, pemohon, kegiatan, atau ruang..."
                       aria-label="Cari pengajuan" class="sip-input">
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach ($statuses as $key => $label)
                    <a href="{{ route('bookings.index', $key ? ['status' => $key] : []) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ request('status', '') === $key ? 'bg-[#7C3AED] text-white border-[#7C3AED]' : 'bg-white text-[#64748B] border-[#E2E8F0] hover:border-[#7C3AED] hover:text-[#7C3AED]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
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
                                <tr class="hover:bg-[#F8FAFC] transition-colors"
                                    data-booking-item
                                    data-booking-id="{{ $booking->id }}"
                                    data-search-text="{{ $code }} {{ $borrower }} {{ $booking->activity_name }} {{ $booking->room->name ?? '' }}">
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
                <p id="booking-search-empty" class="hidden py-10 text-center text-sm text-[#64748B]">
                    Tidak ada pengajuan yang sesuai kata kunci pencarian.
                </p>
            </section>
        @endif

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
                <p class="text-sm text-[#64748B] mt-1">
                    Pantau status verifikasi, ubah detail, atau batalkan pengajuan ruang Anda (<span id="booking-visible-count">{{ $bookings->count() }}</span> pengajuan).
                </p>
            </div>
            <a href="{{ route('bookings.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-semibold transition-colors shadow-sm shadow-blue-500/20 shrink-0">
                + Ajukan Peminjaman
            </a>
        </section>

        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <div class="sip-input-wrap flex-1 min-w-[220px]">
                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" data-booking-search placeholder="Cari nama kegiatan atau ruangan..."
                       aria-label="Cari pengajuan saya" class="sip-input">
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach ($statuses as $key => $label)
                    <a href="{{ route('bookings.index', $key ? ['status' => $key] : []) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ request('status', '') === $key ? 'bg-[#2563EB] text-white border-[#2563EB]' : 'bg-white text-[#64748B] border-[#E2E8F0] hover:border-[#2563EB] hover:text-[#2563EB]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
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
                                <tr class="hover:bg-[#F8FAFC] transition-colors"
                                    data-booking-item
                                    data-booking-id="{{ $booking->id }}"
                                    data-search-text="{{ $booking->activity_name }} {{ $booking->room->name ?? '' }}">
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
                <p id="booking-search-empty" class="hidden py-10 text-center text-sm text-[#64748B]">
                    Tidak ada pengajuan yang sesuai kata kunci pencarian.
                </p>
            </section>
        @endif
    @endif
</div>
@endsection

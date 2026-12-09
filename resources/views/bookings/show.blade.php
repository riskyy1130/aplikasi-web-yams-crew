@extends('layouts.app')

@section('title', 'Detail Pengajuan - SIPINJAM')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
    $code = '#' . str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT);
    $borrower = $booking->user?->name ?? $booking->borrower_name ?? '-';
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('bookings.index') }}"
               class="w-9 h-9 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] flex items-center justify-center text-[#0F172A] transition-colors"
               aria-label="Kembali ke Daftar Pengajuan">
                &larr;
            </a>
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A]">
                    {{ $isAdmin ? 'Detail & Verifikasi Pengajuan' : 'Status Pengajuan' }}
                </h1>
                <p class="text-xs sm:text-sm text-[#64748B] font-mono mt-0.5">{{ $code }}</p>
            </div>
        </div>
        <x-status-badge :status="$booking->status" />
    </div>

    {{-- Status Alert Banner (Figma D03 / DM04) --}}
    @if ($booking->status === 'approved')
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-5 py-4 flex items-start gap-3">
            <div class="w-7 h-7 bg-emerald-500 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-emerald-800">Pengajuan Disetujui</p>
                <p class="text-xs sm:text-sm text-emerald-700 mt-0.5">
                    {{ $isAdmin ? 'Pengajuan telah disetujui dan pemohon dapat menggunakan ruangan sesuai jadwal.' : 'Silakan gunakan ruang sesuai jadwal yang telah disetujui.' }}
                </p>
            </div>
        </div>
    @elseif ($booking->status === 'rejected')
        <div class="bg-red-50 border border-red-200 rounded-2xl px-5 py-4 flex items-start gap-3">
            <div class="w-7 h-7 bg-[#DC2626] rounded-full flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-[#DC2626]">Pengajuan Ditolak</p>
                @if ($booking->rejection_reason)
                    <p class="text-xs sm:text-sm text-red-700 mt-0.5">
                        <span class="font-semibold">Alasan:</span> {{ $booking->rejection_reason }}
                    </p>
                @endif
            </div>
        </div>
    @elseif ($booking->status === 'cancelled')
        <div class="bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 text-sm text-slate-700">
            Pengajuan peminjaman ini telah dibatalkan oleh pemohon.
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left 2/3: Informasi Pengajuan --}}
        <div class="lg:col-span-2 space-y-5">
            <section class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-5">Informasi Pengajuan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">No. Pengajuan</p>
                        <p class="text-sm font-semibold font-mono text-[#0F172A]">{{ $code }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Status</p>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Pemohon</p>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ $borrower }}</p>
                        @if ($booking->user)
                            <p class="text-xs text-[#64748B]">{{ $booking->user->roleLabel() }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Nama Kegiatan</p>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ $booking->activity_name }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Ruangan</p>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ $booking->room->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Jumlah Peserta</p>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ $booking->participants }} orang</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Tanggal Peminjaman</p>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ $booking->booking_date?->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Waktu</p>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ $booking->start_time }} - {{ $booking->end_time }}</p>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-sm space-y-4">
                <div>
                    <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-2">Keperluan / Tujuan Kegiatan</h2>
                    <p class="text-sm text-[#0F172A] leading-relaxed">{{ $booking->notes ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>

                @if ($booking->supporting_document_path)
                    <div class="pt-4 border-t border-[#E2E8F0]">
                        <p class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-2">Dokumen Pendukung</p>
                        <a href="{{ route('bookings.document', $booking) }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#EFF6FF] text-xs font-semibold text-[#2563EB] transition-colors">
                            Unduh {{ $booking->supporting_document_name ?: 'Dokumen Pendukung' }}
                        </a>
                    </div>
                @endif
            </section>
        </div>

        {{-- Right 1/3: Admin Review Panel (D03) OR Borrower Progress Timeline (DM04) --}}
        <div class="space-y-4">
            @if ($isAdmin)
                <section class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm space-y-4">
                    <div>
                        <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Tinjauan Pengelola</h2>
                        <p class="text-xs text-[#64748B] mt-1">Verifikasi ketersediaan jadwal dan lengkapi keputusan untuk pengajuan ini.</p>
                    </div>

                    @if ($booking->reviewer)
                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3 text-xs">
                            <p class="text-[#64748B]">Ditinjau oleh</p>
                            <p class="font-semibold text-[#0F172A] mt-0.5">{{ $booking->reviewer->name }}</p>
                            @if ($booking->reviewed_at)
                                <p class="text-[#94A3B8] mt-0.5">{{ $booking->reviewed_at->format('d/m/Y H:i') }}</p>
                            @endif
                        </div>
                    @endif

                    @can('review', $booking)
                        @if ($booking->status === 'pending')
                            <div class="space-y-2.5">
                                <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="w-full bg-[#7C3AED] hover:bg-[#6D28D9] text-white py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
                                        Setujui Pengajuan
                                    </button>
                                </form>
                                <button type="button"
                                        onclick="document.getElementById('detail-reject-dialog').showModal()"
                                        class="w-full border border-[#DC2626] text-[#DC2626] hover:bg-red-50 py-2.5 rounded-xl text-sm font-bold transition-colors">
                                    Tolak Pengajuan
                                </button>
                            </div>
                        @endif
                    @endcan
                </section>

                @can('review', $booking)
                    @if ($booking->status === 'pending')
                        <dialog id="detail-reject-dialog" class="sp-dialog rounded-2xl border border-[#E2E8F0] bg-white p-0 w-full max-w-md shadow-2xl" aria-labelledby="detail-reject-title" closedby="any">
                            <div class="flex items-center justify-between px-6 py-4 border-b border-[#E2E8F0]">
                                <h2 id="detail-reject-title" class="text-base font-bold text-[#0F172A]">Tolak Pengajuan</h2>
                                <button type="button" onclick="document.getElementById('detail-reject-dialog').close()"
                                        class="w-8 h-8 rounded-xl hover:bg-[#F1F5F9] flex items-center justify-center text-[#64748B]" aria-label="Tutup dialog">
                                    &times;
                                </button>
                            </div>
                            <form action="{{ route('bookings.reject', $booking) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="px-6 py-5 space-y-4">
                                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 space-y-2 text-xs">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[#64748B]">No. Pengajuan</span>
                                            <span class="font-mono font-bold text-[#0F172A]">{{ $code }}</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-[#64748B]">Pemohon</span>
                                            <span class="font-semibold text-[#0F172A]">{{ $borrower }}</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-[#64748B]">Ruang</span>
                                            <span class="font-semibold text-[#0F172A]">{{ $booking->room->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="detail_rejection_reason" class="block text-xs font-bold text-[#0F172A] mb-1.5">
                                            Alasan Penolakan <span class="text-[#DC2626]">*</span>
                                        </label>
                                        <textarea id="detail_rejection_reason" name="rejection_reason" rows="4" required autofocus
                                                  placeholder="Masukkan alasan penolakan..."
                                                  class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none resize-none"></textarea>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 px-6 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                                    <button type="button" onclick="document.getElementById('detail-reject-dialog').close()"
                                            class="flex-1 border border-[#E2E8F0] bg-white text-[#64748B] py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-100">
                                        Batal
                                    </button>
                                    <button type="submit" class="flex-1 bg-[#DC2626] hover:bg-red-700 text-white py-2.5 rounded-xl text-sm font-bold">
                                        Tolak Pengajuan
                                    </button>
                                </div>
                            </form>
                        </dialog>
                    @endif
                @endcan
            @else
                {{-- Borrower Progress Timeline (Figma DM04) --}}
                <section class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                    <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Progres Pengajuan</h2>
                    <div class="space-y-0">
                        <div class="flex gap-3">
                            <div class="flex flex-col items-center shrink-0">
                                <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold">&#10003;</div>
                                <div class="w-0.5 bg-[#E2E8F0] my-1 flex-1 min-h-7"></div>
                            </div>
                            <div class="pb-4">
                                <p class="text-sm font-semibold text-emerald-700">Pengajuan Dibuat</p>
                                <p class="text-xs text-[#94A3B8] mt-0.5">{{ $booking->created_at?->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="flex flex-col items-center shrink-0">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold {{ $booking->status === 'pending' ? 'bg-[#2563EB] text-white' : 'bg-emerald-500 text-white' }}">
                                    {{ $booking->status === 'pending' ? '•' : '✓' }}
                                </div>
                                @if ($booking->status !== 'pending')
                                    <div class="w-0.5 bg-[#E2E8F0] my-1 flex-1 min-h-7"></div>
                                @endif
                            </div>
                            <div class="{{ $booking->status === 'pending' ? 'pb-0' : 'pb-4' }}">
                                <p class="text-sm font-semibold {{ $booking->status === 'pending' ? 'text-[#2563EB]' : 'text-emerald-700' }}">
                                    Menunggu Verifikasi
                                </p>
                                <p class="text-xs text-[#94A3B8] mt-0.5">
                                    {{ $booking->status === 'pending' ? 'Sedang ditinjau petugas sarpras' : 'Selesai ditinjau' }}
                                </p>
                            </div>
                        </div>

                        @if ($booking->status !== 'pending')
                            <div class="flex gap-3">
                                <div class="flex flex-col items-center shrink-0">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-white {{ $booking->status === 'approved' ? 'bg-emerald-500' : ($booking->status === 'rejected' ? 'bg-[#DC2626]' : 'bg-slate-400') }}">
                                        {{ $booking->status === 'approved' ? '✓' : '×' }}
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold {{ $booking->status === 'approved' ? 'text-emerald-700' : ($booking->status === 'rejected' ? 'text-[#DC2626]' : 'text-slate-600') }}">
                                        {{ $booking->status === 'approved' ? 'Disetujui' : ($booking->status === 'rejected' ? 'Ditolak' : 'Dibatalkan') }}
                                    </p>
                                    <p class="text-xs text-[#94A3B8] mt-0.5">
                                        {{ ($booking->reviewed_at ?? $booking->cancelled_at ?? $booking->updated_at)?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- Shared Borrower Actions (Edit / Cancel) --}}
            <div class="flex flex-wrap gap-2.5">
                @can('update', $booking)
                    <a href="{{ route('bookings.edit', $booking) }}"
                       class="flex-1 text-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-semibold transition-colors">
                        Edit Pengajuan
                    </a>
                @endcan

                @can('cancel', $booking)
                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-slate-100 text-[#64748B] text-sm font-semibold transition-colors">
                            Batalkan Pengajuan
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection

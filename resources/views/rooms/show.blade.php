@extends('layouts.app')

@section('title', $room->name . ' - SIPINJAM')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $facilitiesList = collect(explode(',', (string) $room->facilities))
        ->map(fn (string $item) => trim($item))
        ->filter()
        ->values();
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('rooms.index') }}"
               class="w-9 h-9 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] flex items-center justify-center text-[#0F172A] transition-colors"
               aria-label="Kembali ke Daftar Ruangan">
                &larr;
            </a>
            <div>
                <p class="text-xs text-[#64748B]">
                    <a href="{{ route('rooms.index') }}" class="hover:text-[#2563EB]">Daftar Ruang</a> / Detail Ruang
                </p>
                <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A]">{{ $room->name }}</h1>
            </div>
        </div>
        <x-status-badge :status="$room->is_available ? 'available' : 'unavailable'" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left 2/3 Column: Photo, Info, Facilities, Schedule (Figma DM02) --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="h-56 sm:h-64 rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-sm flex items-center justify-center {{ $room->is_available ? 'bg-gradient-to-br from-[#2563EB] to-[#1E40AF]' : 'bg-gradient-to-br from-slate-400 to-slate-500' }}">
                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-20 h-20 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
                    </svg>
                @endif
            </div>

            <section class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Informasi Ruang</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide">Kapasitas</p>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ $room->capacity }} orang</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide">Lokasi</p>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ $room->location }}</p>
                        </div>
                    </div>
                </div>

                @if ($room->description)
                    <div class="mt-4 pt-4 border-t border-[#E2E8F0]">
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1">Deskripsi</p>
                        <p class="text-sm text-[#64748B] leading-relaxed">{{ $room->description }}</p>
                    </div>
                @endif
            </section>

            <section class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Fasilitas</h2>
                @if ($facilitiesList->isEmpty())
                    <p class="text-sm text-[#64748B]">Tidak ada rincian fasilitas tercatat.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                        @foreach ($facilitiesList as $facility)
                            <div class="flex items-center gap-2 border border-[#E2E8F0] rounded-xl px-3 py-2">
                                <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-[#0F172A]">{{ $facility }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden shadow-sm">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E2E8F0]">
                    <h2 class="text-sm font-bold text-[#0F172A]">Jadwal Terpakai / Menunggu Persetujuan</h2>
                </div>
                @if ($upcomingBookings->isEmpty())
                    <p class="px-6 py-8 text-center text-sm text-[#64748B]">Belum ada jadwal peminjaman aktif pada ruangan ini.</p>
                @else
                    <div tabindex="0" role="region" aria-label="Jadwal peminjaman ruangan" class="overflow-x-auto">
                        <table class="w-full min-w-[500px] text-sm text-left">
                            <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0]">
                                <tr>
                                    <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Tanggal</th>
                                    <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Waktu</th>
                                    <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Kegiatan</th>
                                    <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0]">
                                @foreach ($upcomingBookings as $booking)
                                    <tr>
                                        <td class="px-5 py-3 text-[#0F172A] font-medium">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                                        <td class="px-5 py-3 text-[#64748B]">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                        <td class="px-5 py-3 font-medium text-[#0F172A]">{{ $booking->activity_name }}</td>
                                        <td class="px-5 py-3"><x-status-badge :status="$booking->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        {{-- Right 1/3 Column: Role-specific Action Card --}}
        <div class="space-y-4">
            @if ($isAdmin)
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-[#0F172A]">Kelola Ruangan</h2>
                        <p class="text-xs text-[#64748B] mt-1">Perbarui kapasitas, fasilitas, foto, atau status ketersediaan ruang ini.</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-3">
                        <p class="text-xs text-[#64748B]">Ruang Terpilih</p>
                        <p class="text-sm font-bold text-[#0F172A] mt-0.5">{{ $room->name }}</p>
                        <p class="text-xs text-[#7C3AED] mt-0.5">{{ $room->capacity }} orang &middot; {{ $room->location }}</p>
                    </div>
                    <a href="{{ route('rooms.edit', $room) }}"
                       class="block w-full text-center bg-[#7C3AED] hover:bg-[#6D28D9] text-white py-2.5 rounded-xl font-bold text-sm transition-colors">
                        Edit Data Ruangan
                    </a>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-[#0F172A]">Ajukan Peminjaman</h2>
                        <p class="text-xs text-[#64748B] mt-1">Isi form untuk meminjam ruang ini sesuai jadwal kegiatan Anda.</p>
                    </div>

                    <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl p-3">
                        <p class="text-xs text-[#64748B]">Ruang Dipilih</p>
                        <p class="text-sm font-bold text-[#0F172A] mt-0.5">{{ $room->name }}</p>
                        <p class="text-xs text-[#2563EB] mt-0.5">{{ $room->capacity }} orang &middot; {{ $room->location }}</p>
                    </div>

                    @auth
                        @if ($room->is_available)
                            <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                               class="block w-full text-center bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-3 rounded-xl font-bold text-sm transition-colors shadow-sm shadow-blue-500/20">
                                Ajukan Peminjaman
                            </a>
                        @else
                            <div class="w-full text-center bg-slate-100 text-slate-500 py-3 rounded-xl font-semibold text-sm">
                                Ruang Sedang Tidak Tersedia
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full text-center bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-3 rounded-xl font-bold text-sm transition-colors">
                            Masuk untuk Mengajukan
                        </a>
                    @endauth

                    <p class="text-[11px] text-center text-[#94A3B8]">Diverifikasi petugas sarpras dalam 1&times;24 jam</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

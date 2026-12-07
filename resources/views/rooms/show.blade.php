@extends('layouts.app')

@section('title', $room->name . ' - Detail Ruangan - SIPINJAM')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $facilities = $room->facilities
        ? array_values(array_filter(array_map('trim', explode(',', $room->facilities))))
        : [];
@endphp

<div class="space-y-6">
    {{-- Header + Breadcrumb (Figma DM02) --}}
    <div class="flex items-center gap-3 flex-wrap">
        <a href="{{ route('rooms.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white hover:bg-[#F1F5F9] border border-[#E2E8F0] transition-colors shrink-0"
           title="Kembali ke Daftar Ruangan">
            <svg class="w-[18px] h-[18px] text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7M19 12H5" />
            </svg>
        </a>
        <div class="flex-1 min-w-[200px]">
            <p class="text-xs text-[#64748B]">
                <a href="{{ route('rooms.index') }}" class="hover:text-[#2563EB]">Daftar Ruang</a>
                / <span class="text-[#0F172A] font-medium">Detail Ruang</span>
            </p>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ $room->name }}</h1>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold text-white shadow-xs {{ $room->is_available ? 'bg-emerald-500' : 'bg-slate-600' }}">
            {{ $room->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
        </span>
    </div>

    {{-- 2+1 Column Grid (Figma DM02) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-5">
            {{-- Hero Image / Gradient Banner --}}
            <div class="h-48 sm:h-64 rounded-2xl overflow-hidden shadow-sm border border-[#E2E8F0] {{ $room->is_available ? 'bg-gradient-to-br from-[#2563EB] to-[#1E40AF]' : 'bg-gradient-to-br from-slate-400 to-slate-500' }} flex items-center justify-center">
                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-20 h-20 text-white/20" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2M10 6h4M10 10h4M10 14h4M10 18h4" />
                    </svg>
                @endif
            </div>

            {{-- Informasi Ruang Card --}}
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Informasi Ruang</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 bg-[#EFF6FF] rounded-lg flex items-center justify-center shrink-0 text-[#2563EB]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide">Kapasitas</p>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ $room->capacity }} orang</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 bg-[#EFF6FF] rounded-lg flex items-center justify-center shrink-0 text-[#2563EB]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide">Lokasi</p>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ $room->location }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 bg-[#EFF6FF] rounded-lg flex items-center justify-center shrink-0 text-[#2563EB]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide">Status</p>
                            <div class="mt-0.5">
                                <x-status-badge :status="$room->is_available ? 'available' : 'unavailable'" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 bg-[#EFF6FF] rounded-lg flex items-center justify-center shrink-0 text-[#2563EB]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                <line x1="16" x2="16" y1="2" y2="6" />
                                <line x1="8" x2="8" y1="2" y2="6" />
                                <line x1="3" x2="21" y1="10" y2="10" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide">Jadwal Aktif</p>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ $upcomingBookings->count() }} agenda mendatang</p>
                        </div>
                    </div>
                </div>

                @if ($room->description)
                    <div class="mt-5 pt-4 border-t border-[#F1F5F9]">
                        <p class="text-[11px] text-[#94A3B8] uppercase tracking-wide mb-1.5">Deskripsi</p>
                        <p class="text-sm text-[#0F172A] leading-relaxed">{{ $room->description }}</p>
                    </div>
                @endif
            </div>

            {{-- Fasilitas Chips Card (Figma DM02) --}}
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Fasilitas</h2>
                @if (count($facilities) > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach ($facilities as $facility)
                            <div class="flex items-center gap-2 border border-[#E2E8F0] rounded-xl px-3 py-2.5 bg-[#F8FAFC]/60">
                                <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
                                </svg>
                                <span class="text-xs sm:text-sm text-[#0F172A] font-medium">{{ $facility }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#64748B]">Belum ada data fasilitas yang dicantumkan.</p>
                @endif
            </div>

            {{-- Upcoming Bookings Card --}}
            <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-[#E2E8F0]">
                    <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Jadwal Terpakai / Menunggu Persetujuan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                                <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Tanggal</th>
                                <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Waktu</th>
                                <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Kegiatan</th>
                                <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @forelse ($upcomingBookings as $booking)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="px-5 py-3 text-[#0F172A] whitespace-nowrap">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                                    <td class="px-5 py-3 text-[#64748B] font-mono text-xs whitespace-nowrap">
                                        {{ substr((string) $booking->start_time, 0, 5) }} – {{ substr((string) $booking->end_time, 0, 5) }}
                                    </td>
                                    <td class="px-5 py-3 font-medium text-[#0F172A]">{{ $booking->activity_name }}</td>
                                    <td class="px-5 py-3"><x-status-badge :status="$booking->status" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-[#64748B]">
                                        Belum ada jadwal peminjaman aktif pada ruangan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Sticky CTA Card (Figma DM02) --}}
        <div class="space-y-4 lg:sticky lg:top-20">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                <h2 class="text-sm font-bold text-[#0F172A] mb-1">Ajukan Peminjaman</h2>
                <p class="text-xs text-[#64748B] mb-4">Isi formulir untuk meminjam ruang ini sesuai jadwal tersedia.</p>

                <div class="bg-[#EFF6FF] border border-[#BFDBFE] rounded-xl p-3.5 mb-4">
                    <p class="text-[11px] text-[#64748B] uppercase tracking-wide mb-0.5">Ruang Dipilih</p>
                    <p class="text-sm font-bold text-[#0F172A]">{{ $room->name }}</p>
                    <p class="text-xs text-[#2563EB] font-medium mt-0.5">{{ $room->capacity }} orang &middot; {{ $room->location }}</p>
                </div>

                @auth
                    @if ($room->is_available)
                        <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                           class="sip-btn-primary w-full py-3 font-bold">
                            Ajukan Peminjaman
                        </a>
                    @else
                        <div class="w-full py-3 rounded-xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#64748B] text-sm font-semibold text-center">
                            Ruang Sedang Tidak Tersedia
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="sip-btn-primary w-full py-3 font-bold">
                        Masuk untuk Mengajukan
                    </a>
                @endauth

                <p class="text-xs text-center text-[#94A3B8] mt-3">Diverifikasi petugas dalam 1&times;24 jam</p>
            </div>

            @if ($isAdmin)
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 shadow-sm space-y-2">
                    <p class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider mb-1">Aksi Pengelola</p>
                    <a href="{{ route('rooms.edit', $room) }}"
                       class="block w-full text-center py-2 px-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold hover:bg-amber-100 transition-colors">
                        Edit Data Ruangan
                    </a>
                    <form action="{{ route('rooms.destroy', $room) }}" method="POST"
                          onsubmit="return confirm('Hapus ruangan ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2 px-3 rounded-xl border border-[#DC2626] text-[#DC2626] text-xs font-semibold hover:bg-red-50 transition-colors">
                            Hapus Ruangan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

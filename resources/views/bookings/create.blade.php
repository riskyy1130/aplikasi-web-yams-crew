@extends('layouts.app')

@section('title', 'Ajukan Peminjaman - SIPINJAM')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('bookings.index') }}"
           class="w-9 h-9 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] flex items-center justify-center text-[#0F172A] transition-colors"
           aria-label="Kembali ke Daftar Pengajuan">
            &larr;
        </a>
        <div>
            <p class="text-xs text-[#64748B]">Daftar Ruang / <span class="text-[#0F172A] font-semibold">Form Pengajuan</span></p>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A]">Form Pengajuan Peminjaman</h1>
        </div>
    </div>

    <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" data-booking-form
          class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf

        <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-7 shadow-sm space-y-4">
            <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-1">Detail Peminjaman</h2>

            <x-form-errors :errors="$errors" />

            <div>
                <label for="room_id" class="block text-xs font-bold text-[#0F172A] mb-1.5">Pilih Ruangan <span class="text-[#DC2626]">*</span></label>
                <select name="room_id" id="room_id" required
                        class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}"
                                data-name="{{ $room->name }}"
                                data-capacity="{{ $room->capacity }}"
                                data-location="{{ $room->location }}"
                                @selected((int) old('room_id', $selectedRoomId ?? 0) === $room->id)>
                            {{ $room->name }} - Kapasitas {{ $room->capacity }} orang ({{ $room->location }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="activity_name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Kegiatan <span class="text-[#DC2626]">*</span></label>
                <div class="sip-input-wrap @error('activity_name') sip-input-wrap-error @enderror">
                    <input type="text" id="activity_name" name="activity_name" value="{{ old('activity_name') }}"
                           placeholder="Contoh: Rapat Koordinasi Organisasi" required class="sip-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="booking_date" class="block text-xs font-bold text-[#0F172A] mb-1.5">Tanggal <span class="text-[#DC2626]">*</span></label>
                    <div class="sip-input-wrap @error('booking_date') sip-input-wrap-error @enderror">
                        <input type="date" id="booking_date" name="booking_date"
                               value="{{ old('booking_date', now()->toDateString()) }}"
                               min="{{ now()->toDateString() }}" required class="sip-input">
                    </div>
                </div>

                <div>
                    <label for="start_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Mulai <span class="text-[#DC2626]">*</span></label>
                    <div class="sip-input-wrap @error('start_time') sip-input-wrap-error @enderror">
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required class="sip-input">
                    </div>
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Selesai <span class="text-[#DC2626]">*</span></label>
                    <div class="sip-input-wrap @error('end_time') sip-input-wrap-error @enderror">
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}" required class="sip-input">
                    </div>
                </div>
            </div>

            <div>
                <label for="participants" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jumlah Peserta <span class="text-[#DC2626]">*</span></label>
                <div class="sip-input-wrap @error('participants') sip-input-wrap-error @enderror">
                    <input type="number" id="participants" name="participants" value="{{ old('participants') }}"
                           min="1" placeholder="Contoh: 25" required class="sip-input">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-bold text-[#0F172A] mb-1.5">Tujuan / Catatan Kegiatan</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Jelaskan keperluan atau kebutuhan peralatan tambahan..."
                          class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <div>
                <label for="supporting_document" class="block text-xs font-bold text-[#0F172A] mb-1.5">
                    Surat Pendukung / Dokumen Persyaratan (Opsional, PDF/JPG/PNG maks. 4 MB)
                </label>
                <input type="file" id="supporting_document" name="supporting_document" accept=".pdf,image/png,image/jpeg"
                       class="block w-full text-sm text-[#64748B] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-blue-100">
            </div>

            <div class="pt-3 flex flex-wrap gap-3">
                <button type="submit" class="sip-btn-primary px-6 py-3 font-bold">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('bookings.index') }}"
                   class="px-5 py-3 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#64748B] text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>

        {{-- Right Column: Live Ringkasan Peminjaman (Figma DM03) --}}
        <div class="space-y-4 lg:sticky lg:top-20">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Ringkasan Peminjaman</h2>
                <div class="h-20 bg-gradient-to-br from-[#2563EB] to-[#1E40AF] rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-9 h-9 text-white/25" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                    </svg>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[#64748B] shrink-0">Ruang</span>
                        <span id="summary-room-name" class="font-semibold text-[#0F172A] text-right">Belum dipilih</span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[#64748B] shrink-0">Kapasitas</span>
                        <span id="summary-room-capacity" class="font-semibold text-[#0F172A] text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[#64748B] shrink-0">Lokasi</span>
                        <span id="summary-room-location" class="font-semibold text-[#0F172A] text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-2 pt-2 border-t border-[#E2E8F0]">
                        <span class="text-[#64748B] shrink-0">Tanggal</span>
                        <span id="summary-booking-date" class="font-semibold text-[#0F172A] text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[#64748B] shrink-0">Waktu</span>
                        <span id="summary-booking-time" class="font-semibold text-[#0F172A] text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[#64748B] shrink-0">Peserta</span>
                        <span id="summary-booking-participants" class="font-semibold text-[#0F172A] text-right">-</span>
                    </div>
                </div>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                <p class="text-xs font-bold text-amber-800 mb-1">Perhatian</p>
                <p class="text-xs text-amber-700 leading-relaxed">
                    Pastikan jumlah peserta tidak melebihi kapasitas ruang dan jadwal tidak bertabrakan. Pengajuan akan diverifikasi oleh petugas sarana dalam 1&times;24 jam.
                </p>
            </div>
        </div>
    </form>
</div>
@endsection

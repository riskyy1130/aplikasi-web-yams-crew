@extends('layouts.app')

@section('title', 'Edit Pengajuan - SIPINJAM')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('bookings.show', $booking) }}"
           class="w-9 h-9 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] flex items-center justify-center text-[#0F172A]"
           aria-label="Kembali ke Detail Pengajuan">
            &larr;
        </a>
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A]">Edit Pengajuan Peminjaman</h1>
            <p class="text-xs text-[#64748B]">Perbarui jadwal, ruangan, atau dokumen pengajuan Anda.</p>
        </div>
    </div>

    <form action="{{ route('bookings.update', $booking) }}" method="POST" enctype="multipart/form-data" data-booking-form
          class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf
        @method('PUT')

        <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-7 shadow-sm space-y-4">
            <x-form-errors :errors="$errors" />

            <div>
                <label for="room_id" class="block text-xs font-bold text-[#0F172A] mb-1.5">Pilih Ruangan</label>
                <select id="room_id" name="room_id" required
                        class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}"
                                data-name="{{ $room->name }}"
                                data-capacity="{{ $room->capacity }}"
                                data-location="{{ $room->location }}"
                                @selected((int) old('room_id', $booking->room_id) === $room->id)>
                            {{ $room->name }} - kapasitas {{ $room->capacity }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="activity_name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Kegiatan</label>
                <div class="sip-input-wrap @error('activity_name') sip-input-wrap-error @enderror">
                    <input id="activity_name" type="text" name="activity_name"
                           value="{{ old('activity_name', $booking->activity_name) }}" required class="sip-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="booking_date" class="block text-xs font-bold text-[#0F172A] mb-1.5">Tanggal Peminjaman</label>
                    <div class="sip-input-wrap @error('booking_date') sip-input-wrap-error @enderror">
                        <input id="booking_date" type="date" name="booking_date"
                               value="{{ old('booking_date', $booking->booking_date?->format('Y-m-d')) }}" required class="sip-input">
                    </div>
                </div>

                <div>
                    <label for="start_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Mulai</label>
                    <div class="sip-input-wrap @error('start_time') sip-input-wrap-error @enderror">
                        <input id="start_time" type="time" name="start_time"
                               value="{{ old('start_time', $booking->start_time) }}" required class="sip-input">
                    </div>
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Selesai</label>
                    <div class="sip-input-wrap @error('end_time') sip-input-wrap-error @enderror">
                        <input id="end_time" type="time" name="end_time"
                               value="{{ old('end_time', $booking->end_time) }}" required class="sip-input">
                    </div>
                </div>
            </div>

            <div>
                <label for="participants" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jumlah Peserta</label>
                <div class="sip-input-wrap @error('participants') sip-input-wrap-error @enderror">
                    <input id="participants" type="number" name="participants" min="1"
                           value="{{ old('participants', $booking->participants) }}" required class="sip-input">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-bold text-[#0F172A] mb-1.5">Keperluan / Catatan</label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">{{ old('notes', $booking->notes) }}</textarea>
            </div>

            <div>
                <label for="supporting_document" class="block text-xs font-bold text-[#0F172A] mb-1.5">
                    Ganti Dokumen Pendukung (Opsional, PDF/JPG/PNG maks. 4 MB)
                </label>
                @if ($booking->supporting_document_name)
                    <p class="text-xs text-[#64748B] mb-1.5">File saat ini: {{ $booking->supporting_document_name }}</p>
                @endif
                <input type="file" id="supporting_document" name="supporting_document" accept=".pdf,image/png,image/jpeg"
                       class="block w-full text-sm text-[#64748B] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-blue-100">
            </div>

            <div class="pt-3 flex flex-wrap gap-3">
                <button type="submit" class="sip-btn-primary px-6 py-3 font-bold">
                    Perbarui Pengajuan
                </button>
                <a href="{{ route('bookings.index') }}" class="px-5 py-3 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#64748B] text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </div>

        <div class="space-y-4 lg:sticky lg:top-20">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-4">Ringkasan Peminjaman</h2>
                <div class="space-y-2.5 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[#64748B] shrink-0">Ruang</span>
                        <span id="summary-room-name" class="font-semibold text-[#0F172A] text-right">-</span>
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
        </div>
    </form>
</div>
@endsection

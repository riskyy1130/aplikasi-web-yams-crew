@extends('layouts.app')

@section('title', 'Edit Pengajuan - SIPINJAM')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('bookings.show', $booking) }}"
           class="w-9 h-9 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] flex items-center justify-center text-[#0F172A]"
           aria-label="Kembali ke Detail Pengajuan">
            &larr;
        </a>
        <div>
            <h1 class="text-xl font-bold text-[#0F172A]">Edit Pengajuan Peminjaman</h1>
            <p class="text-xs text-[#64748B]">Perbarui jadwal, ruangan, atau dokumen pengajuan Anda.</p>
        </div>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <x-form-errors :errors="$errors" class="mb-5" />

        <form action="{{ route('bookings.update', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="room_id" class="block text-xs font-bold text-[#0F172A] mb-1.5">Pilih Ruangan</label>
                <select id="room_id" name="room_id" required
                        class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected((int) old('room_id', $booking->room_id) === $room->id)>
                            {{ $room->name }} - kapasitas {{ $room->capacity }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="activity_name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Kegiatan</label>
                <input id="activity_name" type="text" name="activity_name"
                       value="{{ old('activity_name', $booking->activity_name) }}" required
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="booking_date" class="block text-xs font-bold text-[#0F172A] mb-1.5">Tanggal Peminjaman</label>
                    <input id="booking_date" type="date" name="booking_date"
                           value="{{ old('booking_date', $booking->booking_date?->format('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                </div>

                <div>
                    <label for="start_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Mulai</label>
                    <input id="start_time" type="time" name="start_time"
                           value="{{ old('start_time', $booking->start_time) }}" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Selesai</label>
                    <input id="end_time" type="time" name="end_time"
                           value="{{ old('end_time', $booking->end_time) }}" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="participants" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jumlah Peserta</label>
                <input id="participants" type="number" name="participants" min="1"
                       value="{{ old('participants', $booking->participants) }}" required
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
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
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-bold transition-colors">
                    Perbarui Pengajuan
                </button>
                <a href="{{ route('bookings.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#64748B] text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

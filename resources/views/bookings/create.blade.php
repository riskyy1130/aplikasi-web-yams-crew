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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-7 shadow-sm">
            <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-5">Detail Peminjaman</h2>

            <x-form-errors :errors="$errors" class="mb-5" />

            <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="room_id" class="block text-xs font-bold text-[#0F172A] mb-1.5">Pilih Ruangan <span class="text-[#DC2626]">*</span></label>
                    <select name="room_id" id="room_id" required
                            class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected((int) old('room_id', $selectedRoomId ?? 0) === $room->id)>
                                {{ $room->name }} - Kapasitas {{ $room->capacity }} orang ({{ $room->location }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="activity_name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Kegiatan <span class="text-[#DC2626]">*</span></label>
                    <input type="text" id="activity_name" name="activity_name" value="{{ old('activity_name') }}"
                           placeholder="Contoh: Rapat Koordinasi Organisasi" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="booking_date" class="block text-xs font-bold text-[#0F172A] mb-1.5">Tanggal <span class="text-[#DC2626]">*</span></label>
                        <input type="date" id="booking_date" name="booking_date"
                               value="{{ old('booking_date', now()->toDateString()) }}"
                               min="{{ now()->toDateString() }}" required
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    </div>

                    <div>
                        <label for="start_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Mulai <span class="text-[#DC2626]">*</span></label>
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    </div>

                    <div>
                        <label for="end_time" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jam Selesai <span class="text-[#DC2626]">*</span></label>
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}" required
                               class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="participants" class="block text-xs font-bold text-[#0F172A] mb-1.5">Jumlah Peserta <span class="text-[#DC2626]">*</span></label>
                    <input type="number" id="participants" name="participants" value="{{ old('participants') }}"
                           min="1" placeholder="Contoh: 25" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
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
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-bold transition-colors shadow-sm shadow-blue-500/20">
                        Kirim Pengajuan
                    </button>
                    <a href="{{ route('bookings.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#64748B] text-sm font-semibold transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm">
                <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-3">Ringkasan Pemohon</h2>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#64748B]">Pemohon</span>
                        <span class="font-semibold text-[#0F172A]">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#64748B]">Peran</span>
                        <span class="font-semibold text-[#2563EB]">{{ auth()->user()->roleLabel() }}</span>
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
    </div>
</div>
@endsection

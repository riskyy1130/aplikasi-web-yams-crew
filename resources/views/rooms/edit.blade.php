@extends('layouts.app')

@section('title', 'Edit Ruangan - SIPINJAM')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('rooms.index') }}"
           class="w-9 h-9 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] flex items-center justify-center text-[#0F172A]"
           aria-label="Kembali ke Kelola Ruangan">
            &larr;
        </a>
        <div>
            <h1 class="text-xl font-bold text-[#0F172A]">Edit Ruangan</h1>
            <p class="text-xs text-[#64748B]">{{ $room->name }}</p>
        </div>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <x-form-errors :errors="$errors" class="mb-5" />

        <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Ruangan</label>
                <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" required
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="capacity" class="block text-xs font-bold text-[#0F172A] mb-1.5">Kapasitas (orang)</label>
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none">
                </div>

                <div>
                    <label for="location" class="block text-xs font-bold text-[#0F172A] mb-1.5">Lokasi</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $room->location) }}" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="facilities" class="block text-xs font-bold text-[#0F172A] mb-1.5">Fasilitas</label>
                <textarea id="facilities" name="facilities" rows="2"
                          class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none">{{ old('facilities', $room->facilities) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-[#0F172A] mb-1.5">Deskripsi (Opsional)</label>
                <textarea id="description" name="description" rows="2"
                          class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none">{{ old('description', $room->description) }}</textarea>
            </div>

            @if (!empty($imageUrl))
                <div>
                    <p class="text-xs font-bold text-[#64748B] mb-1.5">Foto Saat Ini</p>
                    <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="h-32 rounded-xl object-cover border border-[#E2E8F0]">
                </div>
            @endif

            <div>
                <label for="image" class="block text-xs font-bold text-[#0F172A] mb-1.5">Ganti Foto Ruangan (Opsional, JPG/PNG/WEBP maks. 2 MB)</label>
                <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-sm text-[#64748B] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-[#7C3AED] hover:file:bg-purple-100">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[#0F172A]">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $room->is_available)) class="rounded border-slate-300 text-[#7C3AED]">
                <span>Ruangan tersedia untuk dipinjam</span>
            </label>

            <div class="pt-3 flex flex-wrap gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-sm font-semibold transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('rooms.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#64748B] text-sm font-semibold transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

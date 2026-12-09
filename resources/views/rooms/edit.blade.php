@extends('layouts.app')

@section('title', 'Edit Ruangan - SIPINJAM')

@section('content')
<<<<<<< HEAD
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
=======
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('rooms.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white hover:bg-[#F1F5F9] border border-[#E2E8F0] transition-colors shrink-0"
           title="Kembali ke Daftar Ruangan">
            <svg class="w-[18px] h-[18px] text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7M19 12H5" />
            </svg>
        </a>
        <div>
            <p class="text-xs text-[#64748B]">
                <a href="{{ route('rooms.index') }}" class="hover:text-[#2563EB]">Kelola Ruang</a>
                / <span class="text-[#0F172A] font-medium">Edit Ruangan</span>
            </p>
            <h1 class="text-xl font-bold text-[#0F172A] tracking-tight">Edit Ruangan: {{ $room->name }}</h1>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start gap-2.5">
            <svg class="w-4 h-4 text-[#DC2626] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3ZM12 9v4M12 17h.01" />
            </svg>
            <div class="text-sm text-[#DC2626]">
                <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')

        <h2 class="text-xs font-bold text-[#64748B] uppercase tracking-wider pb-3 border-b border-[#F1F5F9]">Detail Ruangan</h2>

        <div>
            <label for="name" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                Nama Ruangan <span class="text-[#DC2626]">*</span>
            </label>
            <div class="sip-input-wrap @error('name') sip-input-wrap-error @enderror">
                <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" required class="sip-input">
            </div>
            @error('name')
                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
            @enderror
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
        </div>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <x-form-errors :errors="$errors" class="mb-5" />

        <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
<<<<<<< HEAD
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
=======
                <label for="capacity" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                    Kapasitas (orang) <span class="text-[#DC2626]">*</span>
                </label>
                <div class="sip-input-wrap @error('capacity') sip-input-wrap-error @enderror">
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required class="sip-input">
                </div>
                @error('capacity')
                    <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                    Lokasi <span class="text-[#DC2626]">*</span>
                </label>
                <div class="sip-input-wrap @error('location') sip-input-wrap-error @enderror">
                    <input type="text" id="location" name="location" value="{{ old('location', $room->location) }}" required class="sip-input">
                </div>
                @error('location')
                    <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                @enderror
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
            </div>

<<<<<<< HEAD
            <div>
                <label for="description" class="block text-xs font-bold text-[#0F172A] mb-1.5">Deskripsi (Opsional)</label>
                <textarea id="description" name="description" rows="2"
                          class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#7C3AED] focus:outline-none">{{ old('description', $room->description) }}</textarea>
=======
        <div>
            <label for="facilities" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                Fasilitas <span class="text-[11px] font-normal text-[#64748B]">(pisahkan dengan koma)</span>
            </label>
            <textarea id="facilities" name="facilities" rows="2"
                      class="w-full border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-sm text-[#0F172A] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:shadow-[0_0_0_3px_rgba(37,99,235,0.1)] transition-all">{{ old('facilities', $room->facilities) }}</textarea>
            @error('facilities')
                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="text-xs font-bold text-[#0F172A] block mb-1.5">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3"
                      class="w-full border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-sm text-[#0F172A] outline-none placeholder:text-slate-400 focus:border-[#2563EB] focus:shadow-[0_0_0_3px_rgba(37,99,235,0.1)] transition-all">{{ old('description', $room->description) }}</textarea>
            @error('description')
                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
            @enderror
        </div>

        @if (!empty($imageUrl))
            <div>
                <p class="text-xs font-bold text-[#64748B] mb-1.5">Foto Saat Ini</p>
                <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="h-36 rounded-xl object-cover border border-[#E2E8F0]">
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
            </div>

<<<<<<< HEAD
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
=======
        <div>
            <label for="image" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                Ganti Foto Ruangan (Opsional, JPG/PNG/WEBP maks. 2 MB)
            </label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                   class="block w-full text-xs sm:text-sm text-[#64748B] border border-[#E2E8F0] rounded-xl p-1.5 bg-[#F8FAFC] file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-[#DBEAFE]">
            @error('image')
                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-3 p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] cursor-pointer">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $room->is_available))
                   class="w-4 h-4 rounded border-[#CBD5E1] text-[#2563EB] focus:ring-[#2563EB]">
            <div>
                <p class="text-sm font-semibold text-[#0F172A]">Ruangan tersedia untuk dipinjam</p>
                <p class="text-xs text-[#64748B]">Nonaktifkan jika ruangan sedang dalam perawatan atau tidak dapat dipesan.</p>
            </div>
        </label>

        <div class="pt-4 border-t border-[#E2E8F0] flex flex-wrap items-center gap-3">
            <button type="submit" class="sip-btn-primary px-5 py-2.5">
                Simpan Perubahan
            </button>
            <a href="{{ route('rooms.index') }}"
               class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#64748B] hover:text-[#0F172A] text-sm font-semibold transition-colors">
                Kembali
            </a>
        </div>
    </form>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
</div>
@endsection

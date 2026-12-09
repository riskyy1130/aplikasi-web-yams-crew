@extends('layouts.app')

@section('title', auth()->check() && auth()->user()->isAdmin() ? 'Kelola Ruangan - SIPINJAM' : 'Daftar Ruangan - SIPINJAM')

@inject('fileStorage', 'App\Services\FileStorageService')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
<<<<<<< HEAD
    $availableCount = $rooms->where('is_available', true)->count();
    $unavailableCount = $rooms->where('is_available', false)->count();
@endphp

<div class="space-y-6">
    @if ($isAdmin)
        {{-- ADMIN VIEW: Manajemen Inventaris Ruangan --}}
        <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">Kelola Inventaris Ruangan</h1>
                <p class="text-sm text-[#64748B] mt-1">Atur data ruangan, kapasitas, fasilitas, dan status ketersediaan peminjaman.</p>
            </div>
            <a href="{{ route('rooms.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-sm font-semibold transition-colors shadow-sm shrink-0">
                + Tambah Ruangan
            </a>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4" aria-label="Ringkasan Ruangan">
            <x-stat-card label="Total Ruangan" :value="$rooms->count()" tone="purple" />
            <x-stat-card label="Tersedia" :value="$availableCount" tone="emerald" />
            <x-stat-card label="Tidak Tersedia" :value="$unavailableCount" tone="slate" />
        </section>

        <form action="{{ route('rooms.index') }}" method="GET"
              class="bg-white border border-[#E2E8F0] rounded-2xl p-4 flex flex-col sm:flex-row gap-3 shadow-sm">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama ruang, lokasi, atau fasilitas..."
                   class="flex-1 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:bg-white focus:border-[#7C3AED] focus:outline-none">
            <select name="status"
                    class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:bg-white focus:border-[#7C3AED] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                <option value="unavailable" @selected(request('status') === 'unavailable')>Tidak Tersedia</option>
            </select>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-sm font-semibold transition-colors">
                Filter
            </button>
        </form>

        @if ($rooms->isEmpty())
            <x-empty-state
                title="Belum ada data ruangan"
                description="Tambahkan ruangan kampus pertama untuk mulai menerima pengajuan peminjaman."
                :actionHref="route('rooms.create')"
                actionLabel="+ Tambah Ruangan"
            />
        @else
            <section class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
                <div tabindex="0" role="region" aria-label="Tabel inventaris ruangan" class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0]">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Ruangan</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Kapasitas</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Lokasi</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Fasilitas</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th>
                                <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($rooms as $room)
                                @php($roomImage = $fileStorage->publicUrl($room->image_path))
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($roomImage)
                                                <img src="{{ $roomImage }}" alt="{{ $room->name }}" class="w-10 h-10 rounded-xl object-cover border border-[#E2E8F0] shrink-0">
                                            @else
                                                <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#7C3AED] flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
                                                    </svg>
                                                </div>
                                            @endif
                                            <a href="{{ route('rooms.show', $room) }}" class="font-semibold text-[#0F172A] hover:text-[#7C3AED]">
                                                {{ $room->name }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-[#0F172A] font-medium">{{ $room->capacity }} orang</td>
                                    <td class="px-5 py-4 text-[#64748B]">{{ $room->location }}</td>
                                    <td class="px-5 py-4 text-[#64748B] max-w-xs truncate">{{ $room->facilities ?: '-' }}</td>
                                    <td class="px-5 py-4">
                                        <x-status-badge :status="$room->is_available ? 'available' : 'unavailable'" />
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap space-x-1.5">
                                        <a href="{{ route('rooms.show', $room) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-[#0F172A] hover:bg-[#F8FAFC]">
                                            Detail
                                        </a>
                                        <a href="{{ route('rooms.edit', $room) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-xl bg-purple-50 text-[#7C3AED] hover:bg-purple-100 text-xs font-semibold">
                                            Edit
                                        </a>
                                        <button type="button"
                                                onclick="openDeleteRoomModal('{{ route('rooms.destroy', $room) }}', @js($room->name))"
                                                class="inline-flex items-center px-3 py-1.5 rounded-xl bg-red-50 text-[#DC2626] hover:bg-red-100 text-xs font-semibold">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        {{-- Native <dialog> Confirmation Modal for Deleting a Room --}}
        <dialog id="delete-room-dialog" class="sp-dialog rounded-2xl border border-[#E2E8F0] bg-white p-0 w-full max-w-md shadow-2xl" aria-labelledby="delete-room-title" closedby="any">
            <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 id="delete-room-title" class="text-base font-bold text-[#0F172A]">Hapus Ruangan</h2>
                <button type="button" onclick="document.getElementById('delete-room-dialog').close()"
                        class="w-8 h-8 rounded-xl hover:bg-[#F1F5F9] flex items-center justify-center text-[#64748B]" aria-label="Tutup dialog">
                    &times;
                </button>
            </div>
            <div class="px-6 py-5 text-sm text-[#64748B]">
                Apakah Anda yakin ingin menghapus ruangan <strong id="delete-room-name" class="text-[#0F172A]"></strong>? Tindakan ini tidak dapat dibatalkan.
            </div>
            <form id="delete-room-form" method="POST" action="" class="px-6 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC] flex items-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" autofocus
                        onclick="document.getElementById('delete-room-dialog').close()"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white text-sm font-semibold text-[#64748B] hover:bg-slate-100">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-[#DC2626] hover:bg-red-700 text-white text-sm font-bold">
                    Hapus Ruangan
                </button>
            </form>
        </dialog>

        @push('scripts')
        <script>
            function openDeleteRoomModal(actionUrl, roomName) {
                const dialog = document.getElementById('delete-room-dialog');
                document.getElementById('delete-room-form').setAttribute('action', actionUrl);
                document.getElementById('delete-room-name').textContent = roomName;
                dialog.showModal();
            }
        </script>
        @endpush
    @else
        {{-- BORROWER VIEW (Dosen, Mahasiswa, Staf, Guest): Figma DM01 Katalog Ruang --}}
        <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">Cari Ruang</h1>
                <p class="text-sm text-[#64748B] mt-1">Temukan ruang kampus yang tersedia untuk kegiatan akademik atau organisasi Anda.</p>
            </div>
            @auth
                <a href="{{ route('bookings.create') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-semibold transition-colors shadow-sm shadow-blue-500/20 shrink-0">
                    + Ajukan Peminjaman
                </a>
            @endauth
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4" aria-label="Status Ketersediaan Ruang">
            <x-stat-card label="Ruang Tersedia" :value="$availableCount" tone="emerald" />
            <x-stat-card label="Tidak Tersedia" :value="$unavailableCount" tone="slate" />
            <x-stat-card label="Total Ruang Kampus" :value="$rooms->count()" tone="blue" />
        </section>

        <form action="{{ route('rooms.index') }}" method="GET"
              class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 shadow-sm">
            <p class="text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-3">Filter Pencarian</p>
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-6">
                    <label for="search" class="sr-only">Kata kunci ruangan</label>
                    <input id="search" type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama ruang, lokasi, atau fasilitas..."
                           class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:bg-white focus:border-[#2563EB] focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <label for="status" class="sr-only">Status ruangan</label>
                    <select id="status" name="status"
                            class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:bg-white focus:border-[#2563EB] focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                        <option value="unavailable" @selected(request('status') === 'unavailable')>Tidak Tersedia</option>
                    </select>
                </div>
                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit"
                            class="flex-1 bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-2.5 px-4 rounded-xl text-sm font-semibold transition-colors">
                        Cari Ruang
                    </button>
                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('rooms.index') }}"
                           class="px-3.5 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-semibold text-[#64748B] hover:bg-[#F8FAFC]">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div>
            <h2 class="text-sm font-bold text-[#0F172A] mb-4">
                {{ request()->filled('search') || request()->filled('status') ? 'Hasil Pencarian (' . $rooms->count() . ')' : 'Semua Ruang (' . $rooms->count() . ')' }}
            </h2>

            @if ($rooms->isEmpty())
                <x-empty-state
                    title="Ruangan tidak ditemukan"
                    description="Tidak ada ruangan yang sesuai dengan kata kunci atau filter status Anda."
                    :actionHref="route('rooms.index')"
                    actionLabel="Tampilkan Semua Ruang"
                />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($rooms as $room)
                        <x-room-card :room="$room" :imageUrl="$fileStorage->publicUrl($room->image_path)" />
                    @endforeach
                </div>
            @endif
        </div>
=======
    $totalRoomsCount = $rooms->count();
    $availableCount = $rooms->where('is_available', true)->count();
    $unavailableCount = $totalRoomsCount - $availableCount;
    $hasFilter = filled(request('search')) || filled(request('status'));
    $fileStorage = app(\App\Services\FileStorageService::class);
@endphp

<div class="space-y-6">
    {{-- Page Header (Figma DM01 / M01) --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
                {{ $isAdmin ? 'Kelola Ruang Kampus' : 'Cari Ruang' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                Temukan kapasitas, fasilitas, dan status ketersediaan ruang sebelum mengajukan peminjaman.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <div class="inline-flex items-center gap-2 bg-[#EFF6FF] border border-[#BFDBFE] text-[#2563EB] px-3 py-1.5 rounded-xl text-xs font-semibold">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                </svg>
                <span>Fakultas Teknik UNY</span>
            </div>

            @if ($isAdmin)
                <a href="{{ route('rooms.create') }}"
                   class="sip-btn-primary px-4 py-2 text-xs sm:text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Ruangan
                </a>
            @endif
        </div>
    </div>

    {{-- 3 Tinted KPI Cards (Figma DM01) --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-xs text-[#64748B] mb-1">Ruang Tersedia</p>
            <p class="text-2xl font-bold text-emerald-600">{{ $availableCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-100/70 p-4">
            <p class="text-xs text-[#64748B] mb-1">Tidak Tersedia</p>
            <p class="text-2xl font-bold text-slate-600">{{ $unavailableCount }}</p>
        </div>
        <div class="rounded-xl border border-[#BFDBFE] bg-[#EFF6FF] p-4">
            <p class="text-xs text-[#64748B] mb-1">{{ $hasFilter ? 'Hasil Filter' : 'Total Ruangan' }}</p>
            <p class="text-2xl font-bold text-[#2563EB]">{{ $totalRoomsCount }}</p>
        </div>
    </div>

    {{-- Filter Pencarian Card (Figma DM01) --}}
    <form action="{{ route('rooms.index') }}" method="GET"
          class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3.5">
            <h2 class="text-sm font-bold text-[#0F172A]">Filter Pencarian</h2>
            @if ($hasFilter)
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <label for="search" class="text-xs font-semibold text-[#64748B] block mb-1.5">Kata Kunci</label>
                <div class="sip-input-wrap bg-[#F8FAFC] focus-within:bg-white">
                    <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <path stroke-linecap="round" d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="search" type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama ruang, lokasi, atau fasilitas..."
                           class="sip-input">
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="status" class="text-xs font-semibold text-[#64748B] block mb-1.5">Status Ketersediaan</label>
                <select id="status" name="status"
                        class="w-full border border-[#E2E8F0] rounded-xl px-3.5 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] focus:bg-white focus:border-[#2563EB] focus:shadow-[0_0_0_3px_rgba(37,99,235,0.1)] outline-none transition-all">
                    <option value="">Semua Status</option>
                    <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                    <option value="unavailable" @selected(request('status') === 'unavailable')>Tidak Tersedia</option>
                </select>
            </div>

            <div class="sm:col-span-3 flex items-end">
                <button type="submit" class="sip-btn-primary w-full py-2.5 px-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <path stroke-linecap="round" d="m21 21-4.3-4.3" />
                    </svg>
                    Cari Ruang
                </button>
            </div>
        </div>
    </form>

    {{-- Section Bar + Card/Table Switcher --}}
    <div class="flex items-center justify-between gap-3">
        <h2 class="text-sm font-bold text-[#0F172A]">
            {{ $hasFilter ? "Hasil Pencarian ({$totalRoomsCount})" : "Semua Ruang ({$totalRoomsCount})" }}
        </h2>

        <div class="inline-flex items-center bg-white border border-[#E2E8F0] rounded-xl p-1 gap-1 shadow-xs" role="group" aria-label="Mode tampilan ruangan">
            <button type="button" data-room-view="grid" aria-pressed="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-[#2563EB] text-white shadow-sm transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect width="7" height="7" x="3" y="3" rx="1" />
                    <rect width="7" height="7" x="14" y="3" rx="1" />
                    <rect width="7" height="7" x="14" y="14" rx="1" />
                    <rect width="7" height="7" x="3" y="14" rx="1" />
                </svg>
                Kartu
            </button>
            <button type="button" data-room-view="table" aria-pressed="false"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold text-[#64748B] hover:text-[#0F172A] transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M3 12h18M3 18h18" />
                </svg>
                Tabel
            </button>
        </div>
    </div>

    @if ($rooms->isEmpty())
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-10 text-center shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4" />
                </svg>
            </div>
            <p class="text-sm font-semibold text-[#0F172A]">Belum ada data ruangan yang sesuai.</p>
            <p class="text-xs text-[#64748B] mt-1">Coba ubah kata kunci pencarian atau filter status.</p>
        </div>
    @else
        {{-- Card Grid View (Default — Figma DM01) --}}
        <div id="rooms-view-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($rooms as $room)
                @php
                    $thumbUrl = $room->image_path ? $fileStorage->publicUrl($room->image_path) : null;
                    $facilityList = $room->facilities
                        ? array_values(array_filter(array_map('trim', explode(',', $room->facilities))))
                        : [];
                @endphp
                <article class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden flex flex-col hover:border-[#BFDBFE] hover:shadow-md transition-all {{ ! $room->is_available ? 'opacity-80' : '' }}">
                    <a href="{{ route('rooms.show', $room) }}" class="block relative h-32 overflow-hidden shrink-0 {{ $room->is_available ? 'bg-gradient-to-br from-[#2563EB] to-[#1E40AF]' : 'bg-gradient-to-br from-slate-400 to-slate-500' }}">
                        @if ($thumbUrl)
                            <img src="{{ $thumbUrl }}" alt="Foto {{ $room->name }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-11 h-11 text-white/20" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2M10 6h4M10 10h4M10 14h4M10 18h4" />
                                </svg>
                            </div>
                        @endif
                        <span class="absolute top-3 right-3 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-xs {{ $room->is_available ? 'bg-emerald-500' : 'bg-slate-600' }}">
                            {{ $room->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </a>

                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="font-bold text-[#0F172A] text-base leading-snug mb-2">
                            <a href="{{ route('rooms.show', $room) }}" class="hover:text-[#2563EB] transition-colors">
                                {{ $room->name }}
                            </a>
                        </h3>

                        <div class="space-y-1 text-xs text-[#64748B] mb-3">
                            <p class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span><strong class="font-semibold text-[#0F172A]">{{ $room->capacity }}</strong> orang</span>
                            </p>
                            <p class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <span class="truncate">{{ $room->location }}</span>
                            </p>
                        </div>

                        @if (count($facilityList) > 0)
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach (array_slice($facilityList, 0, 3) as $fac)
                                    <span class="px-2 py-0.5 rounded-md bg-[#F1F5F9] text-[#64748B] text-[11px] font-medium">{{ $fac }}</span>
                                @endforeach
                                @if (count($facilityList) > 3)
                                    <span class="px-2 py-0.5 rounded-md bg-[#EFF6FF] text-[#2563EB] text-[11px] font-semibold">
                                        +{{ count($facilityList) - 3 }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        <div class="mt-auto pt-3 border-t border-[#F1F5F9] space-y-2">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('rooms.show', $room) }}"
                                   class="flex-1 text-center border border-[#2563EB] text-[#2563EB] py-2 px-3 rounded-xl text-xs font-semibold hover:bg-[#EFF6FF] transition-colors">
                                    Lihat Detail
                                </a>

                                @auth
                                    @if ($room->is_available)
                                        <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                                           class="flex-1 text-center bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-2 px-3 rounded-xl text-xs font-semibold transition-colors">
                                            Ajukan
                                        </a>
                                    @endif
                                @else
                                    @if ($room->is_available)
                                        <a href="{{ route('login') }}"
                                           class="flex-1 text-center bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-2 px-3 rounded-xl text-xs font-semibold transition-colors">
                                            Masuk &amp; Ajukan
                                        </a>
                                    @endif
                                @endauth
                            </div>

                            @if ($isAdmin)
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('rooms.edit', $room) }}"
                                       class="flex-1 text-center py-1.5 px-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold hover:bg-amber-100 transition-colors">
                                        Edit
                                    </a>
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="flex-1"
                                          onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full py-1.5 px-3 rounded-lg bg-red-50 border border-red-200 text-[#DC2626] text-xs font-semibold hover:bg-red-100 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Table View (Optional toggle) --}}
        <div id="rooms-view-table" class="hidden bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left min-w-[680px]">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Nama Ruangan</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Kapasitas</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Lokasi</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Fasilitas</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide">Status</th>
                            <th class="px-5 py-3 text-xs font-bold text-[#64748B] uppercase tracking-wide text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($rooms as $room)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-[#0F172A]">
                                    <a href="{{ route('rooms.show', $room) }}" class="hover:text-[#2563EB]">
                                        {{ $room->name }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-[#0F172A] whitespace-nowrap">{{ $room->capacity }} orang</td>
                                <td class="px-5 py-3.5 text-[#64748B]">{{ $room->location }}</td>
                                <td class="px-5 py-3.5 text-[#64748B]">{{ $room->facilities ?: '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$room->is_available ? 'available' : 'unavailable'" />
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('rooms.show', $room) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#0F172A] hover:bg-[#F1F5F9]">
                                        Detail
                                    </a>

                                    @auth
                                        @if ($room->is_available)
                                            <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#2563EB] text-white text-xs font-semibold hover:bg-[#1D4ED8]">
                                                Ajukan
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#EFF6FF] text-[#2563EB] text-xs font-semibold hover:bg-[#DBEAFE]">
                                            Masuk untuk Ajukan
                                        </a>
                                    @endauth

                                    @if ($isAdmin)
                                        <a href="{{ route('rooms.edit', $room) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 text-xs font-semibold hover:bg-amber-100">
                                            Edit
                                        </a>
                                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus ruangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-[#DC2626] text-xs font-semibold hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
    @endif
</div>
@endsection

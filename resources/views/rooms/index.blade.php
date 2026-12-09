@extends('layouts.app')

@section('title', auth()->check() && auth()->user()->isAdmin() ? 'Kelola Ruangan - SIPINJAM' : 'Daftar Ruangan - SIPINJAM')

@inject('fileStorage', 'App\Services\FileStorageService')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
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
    @endif
</div>
@endsection

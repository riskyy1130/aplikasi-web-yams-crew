<div class="space-y-6">
    {{-- Borrower Portal Hero (Bright Blue Campus Portal for Dosen & Mahasiswa) --}}
    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] border border-[#BFDBFE] text-[#2563EB] text-xs font-semibold mb-2">
                <span>Portal {{ $user->roleLabel() }}</span>
                @if ($user->prodi)
                    <span>&middot; {{ $user->prodi }}</span>
                @endif
            </div>
            <h1 class="text-2xl font-bold text-[#0F172A]">Halo, {{ $user->name }}</h1>
            <p class="text-sm text-[#64748B] mt-1">
                Cari ruang tersedia, ajukan peminjaman kegiatan akademik, dan pantau status verifikasi Anda.
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('rooms.index') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0F172A] text-sm font-semibold transition-colors">
                Cari Ruangan
            </a>
            <a href="{{ route('bookings.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-semibold transition-colors shadow-sm shadow-blue-500/20">
                + Ajukan Peminjaman
            </a>
        </div>
    </section>

    {{-- Borrower Summary Cards (Figma DM01 style) --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan Peminjaman Saya">
        <x-stat-card label="Ruang Tersedia" :value="$availableRooms . ' / ' . $totalRooms" tone="emerald" hint="Siap dipinjam" />
        <x-stat-card label="Menunggu Verifikasi" :value="$pending" tone="amber" hint="Sedang ditinjau petugas" />
        <x-stat-card label="Pengajuan Disetujui" :value="$approved" tone="blue" hint="Siap digunakan" />
        <x-stat-card label="Total Pengajuan Saya" :value="$total" tone="slate" hint="Riwayat peminjaman" />
    </section>

    {{-- Recent Borrower Submissions --}}
    <section class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#0F172A]">Pengajuan Saya Terbaru</h2>
                <p class="text-xs text-[#64748B] mt-0.5">Pantau progres persetujuan pengajuan ruang Anda.</p>
            </div>
            <a href="{{ route('bookings.index') }}" class="text-xs sm:text-sm font-semibold text-[#2563EB] hover:underline shrink-0">
                Lihat Semua &rarr;
            </a>
        </div>

        @if ($recentBookings->isEmpty())
            <div class="p-6">
                <x-empty-state
                    title="Belum ada pengajuan peminjaman"
                    description="Anda belum mengajukan peminjaman ruangan. Pilih ruang yang tersedia untuk mulai mengajukan."
                    :actionHref="route('rooms.index')"
                    actionLabel="Jelajahi Daftar Ruang"
                />
            </div>
        @else
            <div tabindex="0" role="region" aria-label="Tabel pengajuan terbaru saya" class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0]">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-xs font-bold uppercase tracking-wide">Kegiatan</th>
                            <th scope="col" class="px-6 py-3 text-xs font-bold uppercase tracking-wide">Ruangan</th>
                            <th scope="col" class="px-6 py-3 text-xs font-bold uppercase tracking-wide">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-xs font-bold uppercase tracking-wide">Waktu</th>
                            <th scope="col" class="px-6 py-3 text-xs font-bold uppercase tracking-wide">Status</th>
                            <th scope="col" class="px-6 py-3 text-xs font-bold uppercase tracking-wide text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($recentBookings as $booking)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-6 py-3.5 font-semibold text-[#0F172A]">{{ $booking->activity_name }}</td>
                                <td class="px-6 py-3.5 text-[#64748B]">{{ $booking->room->name ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-[#64748B]">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                                <td class="px-6 py-3.5 text-[#64748B]">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                <td class="px-6 py-3.5"><x-status-badge :status="$booking->status" /></td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-xl border border-[#E2E8F0] text-xs font-semibold text-[#2563EB] hover:bg-[#EFF6FF] transition-colors">
                                        Lihat Progres
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

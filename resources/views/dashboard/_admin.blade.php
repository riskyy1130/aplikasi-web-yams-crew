<div class="space-y-6">
    {{-- Admin Command Banner (Distinct Dark Indigo/Purple Visual Identity) --}}
    <section class="rounded-2xl bg-gradient-to-br from-[#0F172A] via-[#1E1B4B] to-[#312E81] text-white p-6 sm:p-7 shadow-sm border border-indigo-900/40 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 border border-purple-400/30 text-purple-200 text-xs font-semibold">
                <span>Mode Administrator</span>
                <span>&middot;</span>
                <span>{{ $pending }} Menunggu Verifikasi</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Dashboard Petugas Sarpras</h1>
            <p class="text-sm text-slate-300 max-w-2xl">
                Selamat datang, <span class="font-semibold text-white">{{ $user->name }}</span>. Kelola antrean persetujuan peminjaman dari mahasiswa, dosen, dan staf serta ketersediaan inventaris ruang kampus.
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('bookings.index', ['status' => 'pending']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-sm font-semibold transition-colors shadow-sm">
                <span>Tinjau Antrean ({{ $pending }})</span>
            </a>
            <a href="{{ route('rooms.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 text-sm font-semibold transition-colors">
                <span>+ Tambah Ruangan</span>
            </a>
        </div>
    </section>

    {{-- Admin Operational KPI Cards (Figma D01) --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan Operasional">
        <x-stat-card label="Pengajuan Masuk" :value="$total" tone="blue" hint="Seluruh pengajuan" />
        <x-stat-card label="Menunggu Verifikasi" :value="$pending" tone="amber" hint="Perlu tindakan admin" />
        <x-stat-card label="Disetujui" :value="$approved" tone="emerald" hint="Ditolak: {{ $rejected }}" />
        <x-stat-card label="Ruang Tersedia" :value="$availableRooms . ' / ' . $totalRooms" tone="purple" hint="Inventaris aktif" />
    </section>

    {{-- Recent Verification Queue (Figma D01 Table) --}}
    <section class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden shadow-sm">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#0F172A]">Antrean Pengajuan Terbaru</h2>
                <p class="text-xs text-[#64748B] mt-0.5">Klik baris atau tombol Tinjau untuk memeriksa detail dan verifikasi.</p>
            </div>
            <a href="{{ route('bookings.index') }}" class="text-xs sm:text-sm font-semibold text-[#7C3AED] hover:underline shrink-0">
                Lihat Semua &rarr;
            </a>
        </div>

        @if ($recentBookings->isEmpty())
            <div class="p-6">
                <x-empty-state
                    title="Belum ada pengajuan masuk"
                    description="Saat mahasiswa atau dosen mengajukan peminjaman ruang, antrean verifikasi akan muncul di sini."
                    :actionHref="route('rooms.index')"
                    actionLabel="Kelola Daftar Ruangan"
                />
            </div>
        @else
            <div tabindex="0" role="region" aria-label="Tabel antrean pengajuan terbaru" class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0]">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">ID</th>
                            <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Pemohon</th>
                            <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Kegiatan &amp; Ruang</th>
                            <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Jadwal</th>
                            <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th>
                            <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wide text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($recentBookings as $booking)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0F172A]">
                                    #{{ str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[#0F172A]">{{ $booking->user?->name ?? $booking->borrower_name ?? '-' }}</p>
                                    <p class="text-xs text-[#64748B]">{{ $booking->user?->roleLabel() ?? 'Peminjam' }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[#0F172A]">{{ $booking->activity_name }}</p>
                                    <p class="text-xs text-[#64748B]">{{ $booking->room->name ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-[#64748B]">
                                    <p class="font-medium text-[#0F172A]">{{ $booking->booking_date?->format('d/m/Y') }}</p>
                                    <p>{{ $booking->start_time }} - {{ $booking->end_time }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$booking->status" />
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-purple-50 text-[#7C3AED] hover:bg-purple-100 text-xs font-semibold transition-colors">
                                        Tinjau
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

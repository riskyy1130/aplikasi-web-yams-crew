@props([
    'room',
    'imageUrl' => null,
])

@php
    $available = (bool) $room->is_available;
@endphp

<article {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden flex flex-col transition-all hover:shadow-md ' . ($available ? '' : 'opacity-75')]) }}>
    <div class="h-32 relative flex items-center justify-center overflow-hidden {{ $available ? 'bg-gradient-to-br from-[#2563EB] to-[#1E40AF]' : 'bg-gradient-to-br from-slate-400 to-slate-500' }}">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent"></div>
        @else
            <svg class="w-10 h-10 text-white/25" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9h.01M9 13h.01M9 17h.01" />
            </svg>
        @endif

        <span class="absolute top-2.5 right-2.5 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $available ? 'bg-emerald-500' : 'bg-slate-600' }}">
            {{ $available ? 'Tersedia' : 'Tidak Tersedia' }}
        </span>
    </div>

    <div class="p-4 flex flex-col flex-1">
        <h3 class="font-bold text-[#0F172A] text-sm sm:text-base leading-snug mb-2">
            <a href="{{ route('rooms.show', $room) }}" class="hover:text-[#2563EB] transition-colors">
                {{ $room->name }}
            </a>
        </h3>

        <div class="space-y-1 text-xs text-[#64748B] mb-3">
            <p class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>{{ $room->capacity }} orang</span>
            </p>
            <p class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="truncate">{{ $room->location }}</span>
            </p>
        </div>

        <p class="text-xs text-[#64748B] line-clamp-2 flex-1 mb-4">
            {{ $room->facilities ? 'Fasilitas: ' . $room->facilities : 'Fasilitas standar ruang kampus' }}
        </p>

        <div class="flex items-center gap-2 pt-1">
            <a href="{{ route('rooms.show', $room) }}"
               class="flex-1 text-center border border-[#2563EB] text-[#2563EB] py-2 rounded-xl text-xs font-semibold hover:bg-[#EFF6FF] transition-colors">
                Lihat Detail
            </a>

            @if ($available)
                @auth
                    <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                       class="flex-1 text-center bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-2 rounded-xl text-xs font-semibold transition-colors">
                        Ajukan
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="flex-1 text-center bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-2 rounded-xl text-xs font-semibold transition-colors">
                        Masuk
                    </a>
                @endauth
            @else
                <span class="flex-1 text-center border border-slate-200 text-slate-400 py-2 rounded-xl text-xs font-semibold cursor-not-allowed">
                    Penuh
                </span>
            @endif
        </div>
    </div>
</article>

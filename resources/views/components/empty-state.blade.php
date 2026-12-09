@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia saat ini.',
    'actionHref' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-[#E2E8F0] px-6 py-10 text-center']) }}>
    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
    </div>
    <p class="text-sm font-bold text-[#0F172A]">{{ $title }}</p>
    <p class="text-xs sm:text-sm text-[#64748B] mt-1 max-w-md mx-auto">{{ $description }}</p>
    @if ($actionHref && $actionLabel)
        <div class="mt-4">
            <a href="{{ $actionHref }}"
               class="inline-flex items-center px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs sm:text-sm font-semibold transition-colors">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>

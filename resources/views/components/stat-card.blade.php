@props([
    'label',
    'value',
    'tone' => 'neutral',
    'hint' => null,
])

@php
    $tones = [
        'blue'    => ['box' => 'bg-[#EFF6FF] border-[#BFDBFE]', 'value' => 'text-[#2563EB]', 'label' => 'text-[#64748B]'],
        'amber'   => ['box' => 'bg-amber-50 border-amber-200', 'value' => 'text-amber-600', 'label' => 'text-[#64748B]'],
        'emerald' => ['box' => 'bg-emerald-50 border-emerald-200', 'value' => 'text-emerald-600', 'label' => 'text-[#64748B]'],
        'red'     => ['box' => 'bg-red-50 border-red-200', 'value' => 'text-[#DC2626]', 'label' => 'text-[#64748B]'],
        'purple'  => ['box' => 'bg-purple-50 border-purple-200', 'value' => 'text-purple-700', 'label' => 'text-[#64748B]'],
        'slate'   => ['box' => 'bg-slate-50 border-slate-200', 'value' => 'text-slate-600', 'label' => 'text-[#64748B]'],
        'neutral' => ['box' => 'bg-white border-[#E2E8F0]', 'value' => 'text-[#0F172A]', 'label' => 'text-[#64748B]'],
    ][$tone] ?? ['box' => 'bg-white border-[#E2E8F0]', 'value' => 'text-[#0F172A]', 'label' => 'text-[#64748B]'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border p-4 sm:p-5 transition-shadow hover:shadow-sm ' . $tones['box']]) }}>
    <p class="text-xs sm:text-sm font-medium {{ $tones['label'] }} leading-snug">{{ $label }}</p>
    <p class="text-2xl sm:text-3xl font-bold mt-2 tracking-tight {{ $tones['value'] }}">{{ $value }}</p>
    @if ($hint)
        <p class="text-[11px] text-[#64748B] mt-1">{{ $hint }}</p>
    @endif
</div>

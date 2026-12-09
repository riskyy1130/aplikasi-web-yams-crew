@props(['status' => 'pending'])
@php
    $config = [
        'pending'     => ['classes' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Menunggu Verifikasi'],
        'approved'    => ['classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Disetujui'],
        'rejected'    => ['classes' => 'bg-red-50 text-[#DC2626] border-red-200', 'label' => 'Ditolak'],
        'cancelled'   => ['classes' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Dibatalkan'],
        'available'   => ['classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Tersedia'],
        'unavailable' => ['classes' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Tidak Tersedia'],
    ][$status] ?? ['classes' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => ucfirst((string) $status)];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap ' . $config['classes']]) }}>
    {{ $config['label'] }}
</span>

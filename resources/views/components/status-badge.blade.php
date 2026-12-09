@props(['status' => 'pending'])
@php
    $config = [
<<<<<<< HEAD
        'pending'     => ['classes' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Menunggu Verifikasi'],
        'approved'    => ['classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Disetujui'],
        'rejected'    => ['classes' => 'bg-red-50 text-red-700 border-red-200', 'label' => 'Ditolak'],
        'cancelled'   => ['classes' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Dibatalkan'],
        'available'   => ['classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Tersedia'],
        'unavailable' => ['classes' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Tidak Tersedia'],
    ][$status] ?? ['classes' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => ucfirst((string) $status)];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap ' . $config['classes']]) }}>
=======
        'pending'     => ['classes' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500', 'label' => 'Menunggu Verifikasi'],
        'approved'    => ['classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500', 'label' => 'Disetujui'],
        'rejected'    => ['classes' => 'bg-red-50 text-red-700 border-red-200', 'dot' => 'bg-[#DC2626]', 'label' => 'Ditolak'],
        'cancelled'   => ['classes' => 'bg-slate-100 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400', 'label' => 'Dibatalkan'],
        'available'   => ['classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500', 'label' => 'Tersedia'],
        'unavailable' => ['classes' => 'bg-red-50 text-red-700 border-red-200', 'dot' => 'bg-[#DC2626]', 'label' => 'Tidak Tersedia'],
    ][$status] ?? ['classes' => 'bg-slate-100 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400', 'label' => ucfirst((string) $status)];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap ' . $config['classes']]) }}>
    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $config['dot'] }}"></span>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
    {{ $config['label'] }}
</span>

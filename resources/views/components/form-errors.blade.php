@props(['errors'])

@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-[#DC2626]']) }} role="alert">
        <div class="flex items-start gap-2.5">
            <svg class="w-4 h-4 shrink-0 mt-0.5 text-[#DC2626]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86l-7.4 12.82A1 1 0 003.75 18h16.5a1 1 0 00.86-1.32l-7.4-12.82a1 1 0 00-1.72 0z" />
            </svg>
            <div class="space-y-1">
                <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

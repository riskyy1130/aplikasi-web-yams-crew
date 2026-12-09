@extends('layouts.app')

@section('title', 'Masuk - SIPINJAM')
@section('fullbleed', true)

@section('content')
<div class="min-h-screen flex bg-[#F8FAFC]">
    {{-- Left Brand Panel (Desktop lg+) --}}
    <div class="hidden lg:flex lg:w-[45%] bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] flex-col items-center justify-center px-14 relative overflow-hidden">
        <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-96 h-96 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-1/3 -right-10 w-40 h-40 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute bottom-1/4 left-8 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>

        <div class="relative z-10 text-center max-w-sm">
            <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">SIPINJAM</h1>
            <p class="text-blue-200 text-lg font-medium mb-2">Sistem Informasi Peminjaman</p>
            <p class="text-blue-200/90 text-sm leading-relaxed">
                Platform digital untuk peminjaman ruang dan fasilitas kampus yang mudah, cepat, dan transparan.
            </p>

            <div class="mt-10 space-y-3 text-left">
                @foreach ([
                    'Cari ruang tersedia secara real-time',
                    'Ajukan peminjaman kapan saja',
                    'Pantau status verifikasi pengajuan Anda',
                ] as $feature)
                    <div class="flex items-center gap-3">
                        <div class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="text-blue-100 text-sm">{{ $feature }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Form Panel --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10 lg:p-12">
        <div class="w-full max-w-[420px]">
            <div class="mb-6">
                <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] transition-colors">
                    &larr; Lihat Daftar Ruang
                </a>
            </div>

            {{-- Mobile Logo --}}
            <div class="lg:hidden flex flex-col items-center mb-8">
                <div class="w-14 h-14 bg-[#2563EB] rounded-2xl flex items-center justify-center mb-3 shadow-lg shadow-blue-500/30 text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                    </svg>
                </div>
                <p class="text-[#2563EB] font-bold text-2xl tracking-tight">SIPINJAM</p>
            </div>

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-[#0F172A] tracking-tight">Selamat Datang</h2>
                <p class="text-[#64748B] text-sm mt-1.5">Masuk sebagai Mahasiswa, Dosen, atau Petugas Sarpras (Admin).</p>
            </div>

            @include('layouts._flash')

            <x-form-errors :errors="$errors" class="mb-4" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-[#0F172A] mb-1.5">Email</label>
                    <div class="sip-input-wrap py-3 @error('email') sip-input-wrap-error @enderror">
                        <svg class="w-4 h-4 shrink-0 @error('email') text-[#DC2626] @else text-[#94A3B8] @enderror" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                               placeholder="nama@kampus.ac.id" class="sip-input">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#0F172A] mb-1.5">Password</label>
                    <div class="sip-input-wrap py-3 @error('password') sip-input-wrap-error @enderror">
                        <svg class="w-4 h-4 shrink-0 @error('password') text-[#DC2626] @else text-[#94A3B8] @enderror" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               placeholder="Masukkan password" class="sip-input">
                        <button type="button" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false"
                                class="shrink-0 text-[#94A3B8] hover:text-[#64748B] transition-colors">
                            <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-eye-off class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49M14.084 14.158a3 3 0 0 1-4.242-4.242M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143M2 2l20 20" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 text-xs text-[#64748B] cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                               class="w-4 h-4 rounded border-[#CBD5E1] text-[#2563EB] focus:ring-[#2563EB]">
                        <span>Ingat Saya</span>
                    </label>
                    <span class="text-[11px] text-[#94A3B8]">Akses sesuai peran akun</span>
                </div>

                <button type="submit" class="sip-btn-primary w-full py-3 font-bold">
                    Masuk
                </button>
            </form>

            <div class="flex items-center gap-3 my-5">
                <div class="flex-1 h-px bg-[#E2E8F0]"></div>
                <span class="text-xs text-[#94A3B8]">atau</span>
                <div class="flex-1 h-px bg-[#E2E8F0]"></div>
            </div>

            <p class="text-center text-sm text-[#64748B]">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#2563EB] hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection

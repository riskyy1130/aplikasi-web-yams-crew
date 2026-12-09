@extends('layouts.app')

@section('title', 'Masuk - SIPINJAM')
@section('fullbleed', true)

<<<<<<< HEAD
@section('content')
<div class="min-h-screen flex bg-[#F8FAFC]">
    {{-- Left Brand Panel (Desktop lg+) --}}
    <div class="hidden lg:flex lg:w-[45%] bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] flex-col items-center justify-center px-14 relative overflow-hidden">
=======
@section('standalone')
<div class="min-h-screen flex">
    {{-- Left Brand Panel (Desktop lg+) — Figma LoginPage --}}
    <div class="hidden lg:flex lg:w-[45%] bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] flex-col items-center justify-center px-16 relative overflow-hidden">
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
        <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-96 h-96 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-1/3 -right-10 w-40 h-40 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute bottom-1/4 left-8 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>

        <div class="relative z-10 text-center max-w-sm">
<<<<<<< HEAD
            <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9h.01M9 13h.01M9 17h.01" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">SIPINJAM</h1>
            <p class="text-blue-200 text-lg font-medium mb-2">Sistem Informasi Peminjaman</p>
=======
            <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl border border-white/10">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">SIPINJAM</h1>
            <p class="text-blue-100 text-lg font-medium mb-2">Sistem Informasi Peminjaman</p>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
            <p class="text-blue-200/90 text-sm leading-relaxed">
                Platform digital untuk peminjaman ruang dan fasilitas kampus yang mudah, cepat, dan transparan.
            </p>

            <div class="mt-10 space-y-3 text-left">
                @foreach ([
                    'Cari ruang tersedia secara real-time',
<<<<<<< HEAD
                    'Ajukan peminjaman kapan saja',
                    'Pantau status verifikasi pengajuan Anda',
                ] as $feature)
                    <div class="flex items-center gap-3">
                        <div class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
=======
                    'Ajukan peminjaman kapan saja secara online',
                    'Pantau status verifikasi pengajuan Anda',
                ] as $feature)
                    <div class="flex items-center gap-3">
                        <span class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
                            </svg>
                        </span>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
                        <span class="text-blue-100 text-sm">{{ $feature }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Form Panel --}}
<<<<<<< HEAD
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10 lg:p-12">
        <div class="w-full max-w-[420px]">
            <div class="mb-6">
                <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] transition-colors">
                    &larr; Lihat Daftar Ruang
                </a>
            </div>

            {{-- Mobile Logo --}}
            <div class="lg:hidden flex flex-col items-center mb-8">
                <div class="w-14 h-14 bg-[#2563EB] rounded-2xl flex items-center justify-center mb-3 shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
=======
    <div class="flex-1 bg-[#F8FAFC] flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-[410px]">
            <a href="{{ route('rooms.index') }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] mb-6 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7M19 12H5" />
                </svg>
                Kembali ke Daftar Ruang
            </a>

            {{-- Mobile Logo --}}
            <div class="lg:hidden flex flex-col items-center mb-7">
                <div class="w-14 h-14 bg-[#2563EB] rounded-2xl flex items-center justify-center mb-3 shadow-lg shadow-blue-500/30 text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
                    </svg>
                </div>
                <p class="text-[#2563EB] font-bold text-2xl tracking-tight">SIPINJAM</p>
            </div>

            <div class="mb-7">
<<<<<<< HEAD
                <h2 class="text-2xl font-bold text-[#0F172A]">Selamat Datang</h2>
                <p class="text-[#64748B] text-sm mt-1.5">Masuk sebagai Mahasiswa, Dosen, atau Petugas Sarpras (Admin).</p>
            </div>

            @include('layouts._flash')

            <x-form-errors :errors="$errors" class="mb-4" />
=======
                <h2 class="text-2xl font-bold text-[#0F172A] tracking-tight">Selamat Datang</h2>
                <p class="text-[#64748B] text-sm mt-1.5">Masuk dengan akun kampus untuk mencari ruang dan mengelola peminjaman.</p>
            </div>

            @if (session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 text-sm text-emerald-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-[#DC2626] font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#DC2626] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3ZM12 9v4M12 17h.01" />
                    </svg>
                    <div class="text-sm text-[#DC2626] space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
<<<<<<< HEAD
                    <label for="email" class="block text-xs font-bold text-[#0F172A] mb-1.5">Email</label>
                    <div class="flex items-center gap-2.5 border rounded-xl px-3.5 py-2.5 transition-all {{ $errors->has('email') ? 'border-[#DC2626] bg-red-50' : 'border-[#E2E8F0] bg-white focus-within:border-[#2563EB] focus-within:ring-3 focus-within:ring-blue-500/10' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $errors->has('email') ? 'text-[#DC2626]' : 'text-[#94A3B8]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                               placeholder="nama@kampus.ac.id"
                               class="flex-1 bg-transparent text-sm text-[#0F172A] outline-none placeholder-slate-400">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#0F172A] mb-1.5">Password</label>
                    <div class="flex items-center gap-2.5 border rounded-xl px-3.5 py-2.5 transition-all {{ $errors->has('password') ? 'border-[#DC2626] bg-red-50' : 'border-[#E2E8F0] bg-white focus-within:border-[#2563EB] focus-within:ring-3 focus-within:ring-blue-500/10' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $errors->has('password') ? 'text-[#DC2626]' : 'text-[#94A3B8]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               placeholder="Masukkan password"
                               class="flex-1 bg-transparent text-sm text-[#0F172A] outline-none placeholder-slate-400">
                        <button type="button"
                                onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password';"
                                class="text-xs font-semibold text-[#64748B] hover:text-[#0F172A]"
                                aria-label="Tampilkan atau sembunyikan password">
                            Lihat
                        </button>
                    </div>
=======
                    <label for="email" class="text-xs font-bold text-[#0F172A] block mb-1.5">Email</label>
                    <div class="sip-input-wrap py-3 @error('email') sip-input-wrap-error @enderror">
                        <svg class="w-4 h-4 shrink-0 @error('email') text-[#DC2626] @else text-[#94A3B8] @enderror" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com" required autofocus autocomplete="email"
                               class="sip-input">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="text-xs font-bold text-[#0F172A] block mb-1.5">Password</label>
                    <div class="sip-input-wrap py-3 @error('password') sip-input-wrap-error @enderror">
                        <svg class="w-4 h-4 shrink-0 @error('password') text-[#DC2626] @else text-[#94A3B8] @enderror" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input id="password" type="password" name="password"
                               placeholder="Masukkan password" required autocomplete="current-password"
                               class="sip-input">
                        <button type="button" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false"
                                class="shrink-0 text-[#94A3B8] hover:text-[#64748B] transition-colors">
                            <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-eye-off class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49M14.084 14.158a3 3 0 0 1-4.242-4.242M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143M2 2l20 20" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 text-xs text-[#64748B] cursor-pointer select-none">
<<<<<<< HEAD
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                        <span>Ingat saya</span>
                    </label>
                    <span class="text-[11px] text-[#94A3B8]">Akses sesuai peran akun</span>
                </div>

                <button type="submit"
                        class="w-full bg-[#2563EB] hover:bg-[#1D4ED8] active:bg-[#1E40AF] text-white py-3 rounded-xl font-bold text-sm transition-all shadow-[0_4px_14px_rgba(37,99,235,0.3)] hover:shadow-[0_6px_20px_rgba(37,99,235,0.4)]">
                    Masuk
=======
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                               class="w-4 h-4 rounded border-[#CBD5E1] text-[#2563EB] focus:ring-[#2563EB]">
                        <span>Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="sip-btn-primary w-full py-3 font-bold">
                    <span>Masuk</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                    </svg>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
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
<<<<<<< HEAD
=======

            <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mt-5">
                <p class="text-xs text-amber-700 text-center">
                    Gunakan email dan password akun yang sudah terdaftar. Peran akun (Peminjam / Petugas Sarpras) terdeteksi otomatis.
                </p>
            </div>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
        </div>
    </div>
</div>
@endsection

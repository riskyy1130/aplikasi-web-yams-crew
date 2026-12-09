@extends('layouts.app')

@section('title', 'Daftar Akun - SIPINJAM')
@section('fullbleed', true)

@section('content')
<div class="min-h-screen flex bg-[#F8FAFC]">
    {{-- Left Brand Panel (Desktop lg+) --}}
    <div class="hidden lg:flex lg:w-[42%] bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] flex-col items-center justify-center px-14 relative overflow-hidden">
        <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-96 h-96 rounded-full bg-white/5 pointer-events-none"></div>

        <div class="relative z-10 text-center max-w-sm">
            <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">SIPINJAM</h1>
            <p class="text-blue-200 text-base font-medium mb-2">Registrasi Portal Peminjam</p>
            <p class="text-blue-200/90 text-sm leading-relaxed">
                Daftarkan akun Mahasiswa, Dosen, atau Staf Kampus untuk mulai mengajukan peminjaman ruangan.
            </p>
        </div>
    </div>

    {{-- Right Form Panel --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-[480px]">
            <div class="mb-5">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#0F172A] transition-colors">
                    &larr; Kembali ke Login
                </a>
            </div>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#0F172A] tracking-tight">Buat Akun Baru</h2>
                <p class="text-[#64748B] text-sm mt-1">Lengkapi data diri Anda untuk mendaftar ke portal peminjam.</p>
            </div>

            <x-form-errors :errors="$errors" class="mb-4" />

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Lengkap</label>
                    <div class="sip-input-wrap @error('name') sip-input-wrap-error @enderror">
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                               placeholder="Nama lengkap Anda" class="sip-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#0F172A] mb-1.5">Email</label>
                        <div class="sip-input-wrap @error('email') sip-input-wrap-error @enderror">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="nama@kampus.ac.id" class="sip-input">
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-bold text-[#0F172A] mb-1.5">Peran Kampus</label>
                        <select id="role" name="role"
                                class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                            <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                            <option value="dosen" @selected(old('role') === 'dosen')>Dosen</option>
                            <option value="staf" @selected(old('role') === 'staf')>Staf Kampus</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim" class="block text-xs font-bold text-[#0F172A] mb-1.5">NIM / NIP (Opsional)</label>
                        <div class="sip-input-wrap">
                            <input id="nim" type="text" name="nim" value="{{ old('nim') }}"
                                   placeholder="Contoh: 24051130001" class="sip-input">
                        </div>
                    </div>

                    <div>
                        <label for="no_telp" class="block text-xs font-bold text-[#0F172A] mb-1.5">No. Telepon (Opsional)</label>
                        <div class="sip-input-wrap">
                            <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp') }}"
                                   placeholder="08xxxxxxxxxx" class="sip-input">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#0F172A] mb-1.5">Password</label>
                        <div class="sip-input-wrap @error('password') sip-input-wrap-error @enderror">
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   placeholder="Min. 6 karakter" class="sip-input">
                            <button type="button" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false"
                                    class="shrink-0 text-[#94A3B8] hover:text-[#64748B]">
                                <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49M14.084 14.158a3 3 0 0 1-4.242-4.242M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143M2 2l20 20" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-[#0F172A] mb-1.5">Konfirmasi Password</label>
                        <div class="sip-input-wrap">
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   placeholder="Ulangi password" class="sip-input">
                        </div>
                    </div>
                </div>

                <button type="submit" class="sip-btn-primary w-full py-3 font-bold">
                    Daftar
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#64748B]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#2563EB] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection

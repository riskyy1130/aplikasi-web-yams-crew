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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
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
                <h2 class="text-2xl font-bold text-[#0F172A]">Buat Akun Baru</h2>
                <p class="text-[#64748B] text-sm mt-1">Lengkapi data diri Anda untuk mendaftar ke portal peminjam.</p>
            </div>

            <x-form-errors :errors="$errors" class="mb-4" />

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                           placeholder="Nama lengkap Anda"
                           class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#0F172A] mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="nama@kampus.ac.id"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-bold text-[#0F172A] mb-1.5">Peran Kampus</label>
                        <select id="role" name="role"
                                class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                            <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                            <option value="dosen" @selected(old('role') === 'dosen')>Dosen</option>
                            <option value="staf" @selected(old('role') === 'staf')>Staf Kampus</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim" class="block text-xs font-bold text-[#0F172A] mb-1.5">NIM / NIP (Opsional)</label>
                        <input id="nim" type="text" name="nim" value="{{ old('nim') }}"
                               placeholder="Contoh: 24051130001"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                    </div>

                    <div>
                        <label for="no_telp" class="block text-xs font-bold text-[#0F172A] mb-1.5">No. Telepon (Opsional)</label>
                        <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#0F172A] mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               placeholder="Min. 6 karakter"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-[#0F172A] mb-1.5">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               placeholder="Ulangi password"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none focus:ring-3 focus:ring-blue-500/10">
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white py-3 rounded-xl font-bold text-sm transition-all shadow-[0_4px_14px_rgba(37,99,235,0.3)]">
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

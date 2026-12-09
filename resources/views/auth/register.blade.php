@extends('layouts.app')

@section('title', 'Daftar Akun - SIPINJAM')
@section('fullbleed', true)

<<<<<<< HEAD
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
=======
@section('standalone')
<div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-5 sm:p-8">
    <div class="w-full max-w-[480px]">
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-2 text-sm text-[#64748B] hover:text-[#0F172A] mb-6 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7M19 12H5" />
            </svg>
            Kembali ke Login
        </a>

        <div class="bg-white border border-[#E2E8F0] rounded-2xl shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-[#2563EB] rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20 text-white shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-[#0F172A] tracking-tight">Buat Akun Baru</h1>
                    <p class="text-xs text-[#64748B] mt-0.5">Daftar untuk menggunakan SIPINJAM (mahasiswa, dosen, atau staf kampus)</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#DC2626] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3ZM12 9v4M12 17h.01" />
                    </svg>
                    <div class="text-xs sm:text-sm text-[#DC2626] space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                        Nama Lengkap <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="sip-input-wrap @error('name') sip-input-wrap-error @enderror">
                        <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                               placeholder="Nama lengkap Anda" class="sip-input">
                    </div>
                    @error('name')
                        <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="email" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                            Email <span class="text-[#DC2626]">*</span>
                        </label>
                        <div class="sip-input-wrap @error('email') sip-input-wrap-error @enderror">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="nama@email.com" class="sip-input">
                        </div>
                        @error('email')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="text-xs font-bold text-[#0F172A] block mb-1.5">Peran Kampus</label>
                        <select id="role" name="role"
                                class="w-full border border-[#E2E8F0] bg-white rounded-xl px-3.5 py-2.5 text-sm text-[#0F172A] outline-none focus:border-[#2563EB] focus:shadow-[0_0_0_3px_rgba(37,99,235,0.1)] transition-all">
                            <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                            <option value="dosen" @selected(old('role') === 'dosen')>Dosen</option>
                            <option value="staf" @selected(old('role') === 'staf')>Staf Kampus</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="nim" class="text-xs font-bold text-[#0F172A] block mb-1.5">NIM / NIP (Opsional)</label>
                        <div class="sip-input-wrap @error('nim') sip-input-wrap-error @enderror">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 10h20" />
                            </svg>
                            <input id="nim" type="text" name="nim" value="{{ old('nim') }}"
                                   placeholder="NIM atau NIP" class="sip-input">
                        </div>
                        @error('nim')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_telp" class="text-xs font-bold text-[#0F172A] block mb-1.5">No. Telepon (Opsional)</label>
                        <div class="sip-input-wrap @error('no_telp') sip-input-wrap-error @enderror">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp') }}"
                                   placeholder="0812xxxxxxxx" class="sip-input">
                        </div>
                        @error('no_telp')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="password" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                            Password <span class="text-[#DC2626]">*</span>
                        </label>
                        <div class="sip-input-wrap @error('password') sip-input-wrap-error @enderror">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="password" type="password" name="password" required
                                   placeholder="Min. 6 karakter" class="sip-input">
                            <button type="button" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false"
                                    class="shrink-0 text-[#94A3B8] hover:text-[#64748B]">
                                <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 2l20 20M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                            Konfirmasi Password <span class="text-[#DC2626]">*</span>
                        </label>
                        <div class="sip-input-wrap">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                   placeholder="Ulangi password" class="sip-input">
                            <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false"
                                    class="shrink-0 text-[#94A3B8] hover:text-[#64748B]">
                                <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 2l20 20M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="sip-btn-primary w-full py-3 font-bold mt-2">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-[#64748B]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#2563EB] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
</div>
@endsection

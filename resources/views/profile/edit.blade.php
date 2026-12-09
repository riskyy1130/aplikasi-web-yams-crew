@extends('layouts.app')

@section('title', 'Profil Saya - SIPINJAM')

@section('content')
@php
<<<<<<< HEAD
    $isAdmin = $user->isAdmin();
    $accentBtn = $isAdmin ? 'bg-[#7C3AED] hover:bg-[#6D28D9]' : 'bg-[#2563EB] hover:bg-[#1D4ED8]';
    $focusBorder = $isAdmin ? 'focus:border-[#7C3AED]' : 'focus:border-[#2563EB]';
    $badgeClass = $isAdmin ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-[#EFF6FF] text-[#2563EB] border-[#BFDBFE]';
    $avatarBg = $isAdmin ? 'bg-purple-100 text-purple-700' : 'bg-[#EFF6FF] text-[#2563EB]';
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-6 border-b border-[#E2E8F0]">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="Foto Profil {{ $user->name }}"
                     class="w-16 h-16 rounded-2xl object-cover border border-[#E2E8F0]">
            @else
                <div class="w-16 h-16 rounded-2xl {{ $avatarBg }} font-bold text-xl flex items-center justify-center">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-bold text-[#0F172A]">{{ $user->name }}</h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                        {{ $user->roleLabel() }}
                    </span>
                </div>
                <p class="text-sm text-[#64748B] mt-0.5">{{ $user->email }}</p>
            </div>
        </div>

        <x-form-errors :errors="$errors" class="mt-5" />

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-[#0F172A] mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#0F172A] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
                </div>

                <div>
                    <label for="nim" class="block text-xs font-bold text-[#0F172A] mb-1.5">NIM / NIP</label>
                    <input id="nim" type="text" name="nim" value="{{ old('nim', $user->nim) }}"
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
                </div>

                <div>
                    <label for="no_telp" class="block text-xs font-bold text-[#0F172A] mb-1.5">No. Telepon</label>
                    <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
                </div>

                <div>
                    <label for="prodi" class="block text-xs font-bold text-[#0F172A] mb-1.5">Program Studi / Unit</label>
                    <input id="prodi" type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}"
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
                </div>

                <div>
                    <label for="fakultas" class="block text-xs font-bold text-[#0F172A] mb-1.5">Fakultas</label>
                    <input id="fakultas" type="text" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}"
                           class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
                </div>
            </div>

            <div>
                <label for="avatar" class="block text-xs font-bold text-[#0F172A] mb-1.5">Foto Profil (JPG/PNG/WEBP, maks. 2 MB)</label>
                <input id="avatar" type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-sm text-[#64748B] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold {{ $isAdmin ? 'file:bg-purple-50 file:text-[#7C3AED]' : 'file:bg-[#EFF6FF] file:text-[#2563EB]' }}">
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl {{ $accentBtn }} text-white text-sm font-semibold transition-colors">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-sm">
        <h2 class="text-base font-bold text-[#0F172A] mb-4">Ubah Password</h2>
        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4 max-w-md">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="block text-xs font-bold text-[#0F172A] mb-1.5">Password Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
            </div>
            <div>
                <label for="new_password" class="block text-xs font-bold text-[#0F172A] mb-1.5">Password Baru</label>
                <input id="new_password" type="password" name="password" required
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
            </div>
            <div>
                <label for="new_password_confirmation" class="block text-xs font-bold text-[#0F172A] mb-1.5">Konfirmasi Password Baru</label>
                <input id="new_password_confirmation" type="password" name="password_confirmation" required
                       class="w-full rounded-xl border border-[#E2E8F0] px-3.5 py-2.5 text-sm text-[#0F172A] {{ $focusBorder }} focus:outline-none">
            </div>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-sm font-semibold transition-colors">
                Perbarui Password
            </button>
        </form>
=======
    $parts = preg_split('/\s+/', trim((string) $user->name));
    $initials = count($parts) >= 2
        ? mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1))
        : mb_strtoupper(mb_substr((string) $user->name, 0, 2));
@endphp

<div class="space-y-6">
    {{-- Breadcrumb & Header (Figma ProfileView) --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-white hover:bg-[#F1F5F9] border border-[#E2E8F0] transition-colors"
               title="Kembali ke Dashboard">
                <svg class="w-[18px] h-[18px] text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7M19 12H5" />
                </svg>
            </a>
            <div>
                <p class="text-xs text-[#64748B]">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#2563EB]">Dashboard</a> / Profil
                </p>
                <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Profil Saya</h1>
                <p class="text-xs text-[#64748B] mt-0.5">Kelola informasi akun, data pribadi, dan keamanan kata sandi Anda.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-start gap-2.5">
            <svg class="w-[18px] h-[18px] text-[#DC2626] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <line stroke-linecap="round" x1="12" x2="12" y1="8" y2="12" />
                <line stroke-linecap="round" x1="12" x2="12.01" y1="16" y2="16" />
            </svg>
            <div class="text-xs sm:text-sm text-red-800 space-y-0.5">
                <p class="font-semibold">Terdapat kesalahan pada formulir:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Left Identity Card (Figma ProfileView) --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm flex flex-col items-center text-center">
            <div class="relative mb-4">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Foto Profil {{ $user->name }}"
                         class="w-24 h-24 rounded-full object-cover shadow-md border-4 border-white ring-2 ring-blue-100">
                @else
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#2563EB] to-[#1D4ED8] text-white flex items-center justify-center font-bold text-2xl shadow-md border-4 border-white ring-2 ring-blue-100">
                        {{ $initials }}
                    </div>
                @endif
                <div class="absolute bottom-0 right-0 w-7 h-7 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center shadow-sm"
                     title="Akun Aktif">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
                    </svg>
                </div>
            </div>

            <h2 class="text-lg font-bold text-[#0F172A] tracking-tight">{{ $user->name }}</h2>
            <p class="text-xs text-[#64748B] mt-0.5 font-medium font-mono">
                {{ $user->nim ? 'NIM/NIP: ' . $user->nim : 'NIM/NIP belum diisi' }}
            </p>

            @if ($user->prodi)
                <div class="mt-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#EFF6FF] text-[#2563EB] border border-blue-200">
                        {{ $user->prodi }}
                    </span>
                </div>
            @endif

            <div class="mt-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ $user->status_akun ?: 'Akun Aktif' }}
                </span>
            </div>

            <div class="w-full border-t border-[#E2E8F0] my-5"></div>

            <div class="w-full text-left space-y-3">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="text-[#64748B]">Peran Sistem</span>
                    <span class="font-semibold text-[#0F172A] bg-slate-100 px-2 py-0.5 rounded-md">
                        {{ $user->roleLabel() }}
                    </span>
                </div>
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="text-[#64748B]">Unit Akademik</span>
                    <span class="font-semibold text-[#0F172A] text-right">
                        {{ $user->fakultas ?: 'Belum diisi' }}
                    </span>
                </div>
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="text-[#64748B]">Email</span>
                    <span class="font-semibold text-[#0F172A] truncate max-w-[180px]" title="{{ $user->email }}">
                        {{ $user->email }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Right Column: Profile Edit Form + Password Form --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Form Edit Profil --}}
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm">
                <div class="border-b border-[#E2E8F0] pb-4 mb-5">
                    <h3 class="text-xs font-bold text-[#0F172A] uppercase tracking-wider">Informasi Pribadi</h3>
                    <p class="text-xs text-[#64748B] mt-0.5">Perbarui rincian data akun resmi Anda di SIPINJAM.</p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                                Nama Lengkap <span class="text-[#DC2626]">*</span>
                            </label>
                            <div class="sip-input-wrap @error('name') sip-input-wrap-error @enderror">
                                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="sip-input">
                            </div>
                            @error('name')
                                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nim" class="text-xs font-bold text-[#0F172A] block mb-1.5">NIM / NIP</label>
                            <div class="sip-input-wrap @error('nim') sip-input-wrap-error @enderror">
                                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 10h20" />
                                </svg>
                                <input id="nim" type="text" name="nim" value="{{ old('nim', $user->nim) }}"
                                       placeholder="Contoh: 24051130047" class="sip-input font-mono">
                            </div>
                            @error('nim')
                                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                                Alamat Email <span class="text-[#DC2626]">*</span>
                            </label>
                            <div class="sip-input-wrap @error('email') sip-input-wrap-error @enderror">
                                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="sip-input">
                            </div>
                            @error('email')
                                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="no_telp" class="text-xs font-bold text-[#0F172A] block mb-1.5">Nomor Telepon / WhatsApp</label>
                            <div class="sip-input-wrap @error('no_telp') sip-input-wrap-error @enderror">
                                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                                <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                                       placeholder="Contoh: 081234567890" class="sip-input">
                            </div>
                            @error('no_telp')
                                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="prodi" class="text-xs font-bold text-[#0F172A] block mb-1.5">Program Studi / Unit</label>
                            <div class="sip-input-wrap @error('prodi') sip-input-wrap-error @enderror">
                                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v5c3 3 9 3 12 0v-5" />
                                </svg>
                                <input id="prodi" type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}"
                                       placeholder="Contoh: Teknologi Informasi" class="sip-input">
                            </div>
                            @error('prodi')
                                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="fakultas" class="text-xs font-bold text-[#0F172A] block mb-1.5">Fakultas / Unit Akademik</label>
                            <div class="sip-input-wrap @error('fakultas') sip-input-wrap-error @enderror">
                                <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M10 10h4M10 14h4M10 18h4" />
                                </svg>
                                <input id="fakultas" type="text" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}"
                                       placeholder="Contoh: Fakultas Teknik" class="sip-input">
                            </div>
                            @error('fakultas')
                                <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="avatar" class="text-xs font-bold text-[#0F172A] block mb-1.5">
                            Foto Profil (Opsional, JPG/PNG/WEBP maks. 2 MB)
                        </label>
                        <input id="avatar" type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                               class="block w-full text-xs sm:text-sm text-[#64748B] border border-[#E2E8F0] rounded-xl p-1.5 bg-[#F8FAFC] file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-[#DBEAFE]">
                        @error('avatar')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-[#E2E8F0] flex justify-end">
                        <button type="submit" class="sip-btn-primary px-5 py-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
                            </svg>
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>

            {{-- Ubah Password --}}
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm">
                <div class="border-b border-[#E2E8F0] pb-4 mb-5">
                    <h3 class="text-xs font-bold text-[#0F172A] uppercase tracking-wider">Keamanan &amp; Ubah Password</h3>
                    <p class="text-xs text-[#64748B] mt-0.5">Gunakan kata sandi minimal 6 karakter yang kuat dan unik.</p>
                </div>

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-4 max-w-md">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="text-xs font-bold text-[#0F172A] block mb-1.5">Password Saat Ini</label>
                        <div class="sip-input-wrap @error('current_password') sip-input-wrap-error @enderror">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="current_password" type="password" name="current_password" required class="sip-input">
                        </div>
                        @error('current_password')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="text-xs font-bold text-[#0F172A] block mb-1.5">Password Baru</label>
                        <div class="sip-input-wrap @error('password') sip-input-wrap-error @enderror">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="new_password" type="password" name="password" required class="sip-input">
                        </div>
                        @error('password')
                            <p class="text-[11px] text-[#DC2626] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="text-xs font-bold text-[#0F172A] block mb-1.5">Konfirmasi Password Baru</label>
                        <div class="sip-input-wrap">
                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="new_password_confirmation" type="password" name="password_confirmation" required class="sip-input">
                        </div>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-sm font-semibold transition-colors">
                        Perbarui Password
                    </button>
                </form>
            </div>
        </div>
>>>>>>> 7209e37a1604c1173a3f6f6866f54e3dfebcda1b
    </div>
</div>
@endsection

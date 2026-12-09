@extends('layouts.app')

@section('title', 'Profil Saya - SIPINJAM')

@section('content')
@php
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
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Daftar Akun Mahasiswa')

@section('content')
<div class="relative flex min-h-[85vh] items-center justify-center overflow-hidden py-12 px-4 sm:px-6 lg:px-8">
    <!-- Decorative background glow -->
    <div class="absolute top-1/4 left-1/4 -z-10 h-72 w-72 rounded-full bg-rose-500/5 blur-3xl"></div>
    <div class="absolute bottom-1/4 right-1/4 -z-10 h-72 w-72 rounded-full bg-blue-500/5 blur-3xl"></div>

    <div class="w-full max-w-md space-y-8 rounded-3xl border-2 border-[#1e1e18] bg-white p-8 shadow-[8px_8px_0px_0px_#1e1e18]">
        <div>
            <!-- Icon / Logo -->
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#fffbeb] text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                <i data-lucide="user-plus" class="h-6 w-6 text-rose-500"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-black font-serif text-[#1e1e18]">
                Daftar Akun Baru
            </h2>
            <p class="mt-2 text-center text-sm text-[#2d2d2a]/80 font-semibold">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-black text-rose-500 hover:underline">
                    masuk di sini
                </a>
            </p>
        </div>

        <form class="mt-8 space-y-4" action="{{ route('register') }}" method="POST">
            @csrf
            
            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-sm font-black text-[#1e1e18]">Nama Lengkap</label>
                <div class="relative mt-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                        <i data-lucide="user" class="h-5 w-5"></i>
                    </div>
                    <input id="name" name="name" type="text" required 
                           value="{{ old('name') }}"
                           class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-3 pl-10 pr-4 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                           placeholder="Nama Lengkap Anda">
                </div>
            </div>

            <!-- NIM -->
            <div>
                <label for="nim" class="block text-sm font-black text-[#1e1e18]">NIM (Nomor Induk Mahasiswa)</label>
                <div class="relative mt-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                        <i data-lucide="credit-card" class="h-5 w-5"></i>
                    </div>
                    <input id="nim" name="nim" type="text" required 
                           value="{{ old('nim') }}"
                           class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-3 pl-10 pr-4 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                           placeholder="310322100X">
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-black text-[#1e1e18]">Email Kampus / Pribadi</label>
                <div class="relative mt-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                        <i data-lucide="mail" class="h-5 w-5"></i>
                    </div>
                    <input id="email" name="email" type="email" autocomplete="off" required 
                           value="{{ old('email') }}"
                           class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-3 pl-10 pr-4 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                           placeholder="nim@student.polbeng.ac.id">
                </div>
            </div>

            <!-- No HP -->
            <div>
                <label for="phone" class="block text-sm font-black text-[#1e1e18]">Nomor Telepon (WhatsApp)</label>
                <div class="relative mt-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                        <i data-lucide="phone" class="h-5 w-5"></i>
                    </div>
                    <input id="phone" name="phone" type="text" 
                           value="{{ old('phone') }}"
                           class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-3 pl-10 pr-4 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                           placeholder="08XXXXXXXXXX">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-black text-[#1e1e18]">Password</label>
                <div class="relative mt-1" x-data="{ showPass: false }">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                        <i data-lucide="key" class="h-5 w-5"></i>
                    </div>
                    <input id="password" name="password" :type="showPass ? 'text' : 'password'" autocomplete="new-password" required 
                           class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-3 pl-10 pr-10 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                           placeholder="Minimal 8 karakter">
                    <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#1e1e18]/50 hover:text-rose-500 cursor-pointer">
                        <i x-show="!showPass" data-lucide="eye" class="h-5 w-5"></i>
                        <i x-show="showPass" data-lucide="eye-off" class="h-5 w-5" x-cloak></i>
                    </button>
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-black text-[#1e1e18]">Konfirmasi Password</label>
                <div class="relative mt-1" x-data="{ showPass: false }">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                        <i data-lucide="shield-check" class="h-5 w-5"></i>
                    </div>
                    <input id="password_confirmation" name="password_confirmation" :type="showPass ? 'text' : 'password'" autocomplete="new-password" required 
                           class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-3 pl-10 pr-10 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                           placeholder="Ulangi password">
                    <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#1e1e18]/50 hover:text-rose-500 cursor-pointer">
                        <i x-show="!showPass" data-lucide="eye" class="h-5 w-5"></i>
                        <i x-show="showPass" data-lucide="eye-off" class="h-5 w-5" x-cloak></i>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" class="retro-btn-primary cursor-pointer w-full text-base py-3 px-4">
                    <i data-lucide="user-plus" class="h-5 w-5"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

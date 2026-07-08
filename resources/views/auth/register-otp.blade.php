@extends('layouts.app')

@section('title', 'Verifikasi OTP Pendaftaran')

@section('content')
<div class="relative flex min-h-[80vh] items-center justify-center overflow-hidden py-12 px-4 sm:px-6 lg:px-8">
    <!-- Decorative background glow -->
    <div class="absolute top-1/4 left-1/4 -z-10 h-72 w-72 rounded-full bg-rose-500/5 blur-3xl"></div>
    <div class="absolute bottom-1/4 right-1/4 -z-10 h-72 w-72 rounded-full bg-blue-500/5 blur-3xl"></div>

    <div class="w-full max-w-md space-y-8 rounded-3xl border-2 border-[#1e1e18] bg-white p-8 shadow-[8px_8px_0px_0px_#1e1e18]">
        <div>
            <!-- Icon / Logo -->
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#fffbeb] text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                <i data-lucide="user-check" class="h-6 w-6 text-emerald-500"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-black font-serif text-[#1e1e18]">
                Verifikasi Pendaftaran
            </h2>
            <p class="mt-2 text-center text-sm text-[#2d2d2a]/80 font-semibold">
                Kode OTP pendaftaran telah dikirimkan ke WhatsApp Anda:
                <span class="block font-black text-rose-500 mt-1">{{ $maskedPhone }}</span>
            </p>
        </div>

        @if (session('demo_otp'))
        <div class="rounded-xl border-2 border-amber-500 bg-amber-50 p-4 text-sm text-amber-800 shadow-[3px_3px_0px_0px_rgba(245,158,11,1)]">
            <div class="flex items-center space-x-2 font-black">
                <i data-lucide="info" class="h-5 w-5 text-amber-600"></i>
                <span>[MODE DEMO] Kode OTP Pendaftaran:</span>
            </div>
            <p class="mt-1 font-mono text-xl font-bold tracking-widest text-[#1e1e18]">{{ session('demo_otp') }}</p>
            <p class="mt-2 text-xs text-amber-700">Kode ini muncul karena mode gateway WA diatur sebagai "mock". Dalam mode produksi dengan API Fonnte terisi, kode ini akan dikirim via WhatsApp.</p>
        </div>
        @endif

        @if (session('success'))
        <div class="rounded-xl border-2 border-emerald-500 bg-emerald-50 p-4 text-sm text-emerald-800 shadow-[3px_3px_0px_0px_rgba(16,185,129,1)]">
            <p class="font-bold">{{ session('success') }}</p>
        </div>
        @endif

        <form class="mt-6 space-y-6" action="{{ route('register.otp') }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label for="otp" class="block text-sm font-black text-[#1e1e18] text-center">Masukkan 6 Digit Kode OTP</label>
                    <div class="relative mt-2">
                        <input id="otp" name="otp" type="text" maxlength="6" pattern="[0-9]{6}" required autocomplete="off" autofocus
                               class="block w-full text-center rounded-xl border-2 border-[#1e1e18] bg-white py-3 text-lg font-black tracking-[0.5em] pl-[0.5em] text-[#1e1e18] focus:border-rose-500 focus:outline-none focus:ring-0 transition"
                               placeholder="000000">
                    </div>
                    @error('otp')
                        <p class="mt-2 text-sm font-bold text-red-500 text-center">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="retro-btn-primary cursor-pointer w-full text-base py-3 px-4">
                    <i data-lucide="check" class="h-5 w-5"></i>
                    <span>Verifikasi & Daftar</span>
                </button>
            </div>
        </form>

        <div class="mt-6 flex flex-col items-center justify-center space-y-2 text-sm text-[#2d2d2a]/80 font-bold">
            <form action="{{ route('register.otp.resend') }}" method="POST" id="resend-form">
                @csrf
                <button type="submit" id="resend-btn" class="text-rose-500 hover:underline cursor-pointer disabled:text-gray-400 disabled:no-underline" disabled>
                    Kirim Ulang OTP <span id="countdown">(60s)</span>
                </button>
            </form>
            <a href="{{ route('register') }}" class="text-gray-500 hover:underline">Kembali ke halaman pendaftaran</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let count = 60;
        const countdownEl = document.getElementById('countdown');
        const resendBtn = document.getElementById('resend-btn');
        
        const timer = setInterval(() => {
            count--;
            if (count > 0) {
                countdownEl.textContent = `(${count}s)`;
            } else {
                clearInterval(timer);
                countdownEl.textContent = '';
                resendBtn.removeAttribute('disabled');
            }
        }, 1000);
    });
</script>
@endsection

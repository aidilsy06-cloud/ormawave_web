@extends('layouts.dashboard')

@section('title', 'Edit Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[6px_6px_0px_0px_#1e1e18]">
        <h3 class="text-lg font-black font-serif text-[#1e1e18] border-b-2 border-[#1e1e18]/15 pb-3 mb-6 flex items-center gap-2">
            <i data-lucide="user-cog" class="h-6 w-6 text-rose-500"></i>
            <span>Sunting Informasi Profil</span>
        </h3>

        <form action="{{ route('student.profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Full Name -->
            <div>
                <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="block w-full text-sm focus:outline-none"
                    placeholder="Nama Lengkap Anda">
            </div>

            <!-- NIM & Phone -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="text" name="nim" value="{{ old('nim', $user->nim) }}" required
                        class="block w-full text-sm focus:outline-none"
                        placeholder="NIM Mahasiswa">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="block w-full text-sm focus:outline-none"
                        placeholder="e.g. 081234567890">
                </div>
            </div>

            <!-- Email Address -->
            <div>
                <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="block w-full text-sm focus:outline-none"
                    placeholder="email@example.com">
            </div>

            <!-- Password Change Divider -->
            <div class="relative py-4">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t-2 border-[#1e1e18]/15"></div>
                </div>
                <div class="relative flex justify-start">
                    <span class="bg-white pr-3 text-xs font-black text-[#1e1e18]/60 uppercase tracking-widest font-serif">Keamanan & Password (Opsional)</span>
                </div>
            </div>

            <div class="space-y-4">
                <p class="text-xs font-bold text-[#2d2d2a]/80 leading-relaxed bg-[#fffbeb] border-2 border-[#1e1e18] p-3 rounded-xl shadow-[2px_2px_0px_0px_#1e1e18]">
                    <span class="font-extrabold text-rose-500">Catatan:</span> Kosongkan kolom-kolom di bawah ini jika Anda tidak ingin mengubah password masuk Anda saat ini.
                </p>

                <!-- Current Password -->
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Password Saat Ini</label>
                    <input type="password" name="current_password"
                        class="block w-full text-sm focus:outline-none"
                        placeholder="••••••••">
                </div>

                <!-- New Password & Confirm -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Password Baru</label>
                        <input type="password" name="new_password"
                            class="block w-full text-sm focus:outline-none"
                            placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation"
                            class="block w-full text-sm focus:outline-none"
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t-2 border-[#1e1e18]/15 flex justify-end">
                <button type="submit" class="retro-btn-primary cursor-pointer">
                    <i data-lucide="check-circle" class="h-5 w-5"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

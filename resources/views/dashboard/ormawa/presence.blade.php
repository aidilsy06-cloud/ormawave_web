@extends('layouts.dashboard')

@section('title', 'Kelola Kehadiran - ' . $event->title)
@section('page-title', 'Kelola Kehadiran')

@section('content')
<div class="space-y-6" x-data="{
    active: '{{ $event->presence_active ? '1' : '0' }}',
    code: '{{ $event->presence_code ?? '' }}',
    generateCode() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let result = 'PRES-';
        for (let i = 0; i < 5; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        this.code = result;
    }
}">
    <!-- Breadcrumb / Back button -->
    <div>
        <a href="{{ route('ormawa.events') }}" class="retro-btn-secondary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Kelola Event</span>
        </a>
    </div>

    <!-- Event Detail Summary Card -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="retro-sticker text-xxs font-extrabold capitalize bg-rose-100 text-rose-800 border-rose-400 mb-2 inline-block">
                    {{ $event->status }}
                </span>
                <h2 class="text-xl font-black font-serif text-[#1e1e18] mt-1">{{ $event->title }}</h2>
                <div class="flex flex-wrap gap-4 text-xs font-semibold text-[#2d2d2a]/80 mt-2">
                    <span class="flex items-center gap-1">
                        <i data-lucide="calendar" class="h-4 w-4 text-rose-500"></i>
                        <span>{{ $event->start_date->translatedFormat('d M Y, H:i') }} - {{ $event->end_date->translatedFormat('d M Y, H:i') }} WIB</span>
                    </span>
                    <span class="flex items-center gap-1">
                        <i data-lucide="map-pin" class="h-4 w-4 text-rose-500"></i>
                        <span>{{ $event->location }}</span>
                    </span>
                </div>
            </div>

            <!-- Presence Status Display -->
            <div class="flex items-center gap-3 bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18]">
                <div class="h-10 w-10 rounded-xl bg-yellow-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                    <i data-lucide="key" class="h-5 w-5 text-amber-600"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-slate-400 font-extrabold uppercase">Status Presensi</span>
                    @if($event->presence_active)
                        @if($event->presence_expires_at && $event->presence_expires_at->isPast())
                            <span class="text-xs font-black text-rose-600">Kedaluwarsa</span>
                        @else
                            <span class="text-xs font-black text-emerald-600">Terbuka / Aktif</span>
                        @endif
                    @else
                        <span class="text-xs font-black text-slate-500">Tertutup</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Presence Configuration Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Configuration Form -->
        <div class="lg:col-span-2 rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] space-y-6">
            <div>
                <h3 class="text-lg font-black font-serif text-[#1e1e18]">Pengaturan Kode Kehadiran</h3>
                <p class="text-xs font-semibold text-slate-500 mt-1">Aktifkan kode presensi agar mahasiswa terdaftar dapat mengkonfirmasi kehadiran mereka secara mandiri.</p>
            </div>

            <form action="{{ route('ormawa.events.presence.update', $event->id) }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Active Toggle -->
                <div class="bg-slate-50 border border-[#1e1e18]/10 rounded-2xl p-4 flex items-center justify-between">
                    <div>
                        <span class="block text-sm font-bold text-[#1e1e18]">Buka Input Presensi</span>
                        <span class="text-xxs font-semibold text-slate-500">Izinkan mahasiswa memasukkan kode di halaman dashboard mereka.</span>
                    </div>
                    <div>
                        <select name="presence_active" x-model="active" class="block text-xs font-extrabold rounded-lg border-2 border-[#1e1e18] p-1.5 focus:outline-none cursor-pointer">
                            <option value="1">Aktif (Buka)</option>
                            <option value="0">Tidak Aktif (Tutup)</option>
                        </select>
                    </div>
                </div>

                <!-- Fields Wrapper (only shown if active is selected) -->
                <div class="space-y-4 transition-all" x-show="active === '1' || active === 1" x-transition>
                    <!-- Code Generator Input -->
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Kode Kehadiran</label>
                        <div class="flex gap-2">
                            <input type="text" name="presence_code" x-model="code" class="block w-full text-sm focus:outline-none uppercase font-black tracking-widest text-[#1e1e18]" placeholder="e.g. PRES-XYZ12" :required="active === '1' || active === 1">
                            <button type="button" @click="generateCode()" class="retro-btn-secondary px-4 py-2 text-xs flex-shrink-0 cursor-pointer">
                                <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                                <span>Generate Code</span>
                            </button>
                        </div>
                        <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Masukkan kode unik (4-20 karakter) atau klik tombol untuk menghasilkan kode otomatis.</p>
                    </div>

                    <!-- Expiration Time (Optional) -->
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Batas Waktu Berlaku (Opsional)</label>
                        <input type="datetime-local" name="presence_expires_at" value="{{ $event->presence_expires_at ? $event->presence_expires_at->format('Y-m-d\TH:i') : '' }}" class="block w-full text-sm focus:outline-none font-semibold text-[#1e1e18]">
                        <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Kosongkan jika kode berlaku tanpa batas waktu hingga Anda menutupnya secara manual.</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#1e1e18]/15 flex items-center justify-end">
                    <button type="submit" class="retro-btn-primary py-2.5 px-6 text-xs cursor-pointer">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Sidebar -->
        <div class="rounded-3xl border-2 border-[#1e1e18] bg-[#eff6ff] p-6 shadow-[6px_6px_0px_0px_#1e1e18] flex flex-col justify-between">
            <div class="space-y-4">
                <h3 class="text-base font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="info" class="h-5 w-5 text-blue-500"></i>
                    <span>Informasi Presensi</span>
                </h3>
                <div class="space-y-3 text-xs font-semibold text-slate-700 leading-relaxed">
                    <p>
                        Presensi Mandiri menggunakan kode mempermudah pencatatan kehadiran mahasiswa tanpa antrean tanda tangan fisik.
                    </p>
                    <p class="font-extrabold text-blue-900 bg-blue-100/50 p-3 rounded-xl border border-blue-200">
                        Mahasiswa yang memasukkan kode yang benar akan langsung berstatus <strong class="text-emerald-700 font-black">Hadir</strong>, dan sertifikat digital unik mereka akan otomatis diterbitkan.
                    </p>
                    <p>
                        Anda juga tetap dapat memantau, membatalkan, atau mengubah kehadiran mahasiswa secara manual di menu <strong>Daftar Peserta</strong>.
                    </p>
                </div>
            </div>

            <!-- Big Code Display (if active) -->
            @if($event->presence_active && $event->presence_code)
                <div class="mt-6 border-2 border-dashed border-[#1e1e18]/30 rounded-2xl bg-white p-4 text-center">
                    <span class="block text-[9px] text-slate-400 font-extrabold uppercase tracking-wider">Kode Aktif Saat Ini</span>
                    <span class="block text-2xl font-black font-serif tracking-widest text-[#1e1e18] mt-1 select-all select-none uppercase">{{ $event->presence_code }}</span>
                    @if($event->presence_expires_at)
                        <span class="block text-[9px] font-extrabold text-slate-400 mt-2">
                            Kedaluwarsa pada: <br>
                            <span class="text-rose-600 font-black">{{ $event->presence_expires_at->translatedFormat('d M Y, H:i') }} WIB</span>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

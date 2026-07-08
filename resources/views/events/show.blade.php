@extends('layouts.app')

@section('title', $event->title)

@section('content')
<section class="py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex mb-8 text-xs font-bold uppercase tracking-wider text-[#2d2d2a]" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1.5 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-rose-500 transition">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-[#1e1e18] mr-1"></i>
                        <a href="{{ route('events.index') }}" class="hover:text-rose-500 transition">Event</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-[#1e1e18] mr-1"></i>
                        <span class="text-rose-500 truncate max-w-xs">{{ $event->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="grid gap-8 lg:grid-cols-3">
            
            <!-- Left: Event Details -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Banner Image -->
                <div class="retro-card overflow-hidden aspect-video relative rounded-3xl p-0 bg-white">
                    @if ($event->image)
                        <img src="{{ Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full bg-[#fbfbf6] flex items-center justify-center">
                            <i data-lucide="calendar" class="h-16 w-16 text-rose-500/30"></i>
                        </div>
                    @endif
                </div>

                <!-- Event Header & Title -->
                <div class="space-y-3">
                    <a href="{{ route('ormawa.show', $event->ormawa->slug) }}" class="retro-sticker-yellow">
                        <span>{{ $event->ormawa->name }}</span>
                    </a>
                    <h1 class="text-3xl font-black font-serif text-[#1e1e18] tracking-tight sm:text-4xl leading-tight pt-2">
                        {{ $event->title }}
                    </h1>
                </div>

                <!-- Event Details description -->
                <div class="retro-card bg-white p-6 md:p-8 space-y-6">
                    <h2 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                        <i data-lucide="align-left" class="h-5 w-5 text-rose-500"></i>
                        <span>Deskripsi Kegiatan</span>
                    </h2>
                    <div class="text-[#2d2d2a] font-medium leading-relaxed space-y-4">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Right: Registration & Sidebar Info -->
            <div class="space-y-6">
                <!-- Registration Action Box -->
                <div class="retro-card bg-[#fffbeb] p-6 shadow-xl">
                    <!-- Status Badge -->
                    <div class="mb-6 flex justify-between items-center border-b border-[#1e1e18]/10 pb-4">
                        <span class="text-xs text-[#2d2d2a] font-bold uppercase tracking-wider">Status Event</span>
                        @if ($event->status === 'upcoming')
                            <span class="retro-sticker-green">Mendatang</span>
                        @elseif ($event->status === 'ongoing')
                            <span class="retro-sticker-yellow">Berlangsung</span>
                        @else
                            <span class="retro-sticker bg-[#e2e8f0]! text-[#475569]! border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">Selesai</span>
                        @endif
                    </div>

                    <!-- Event Schedule & Location Details -->
                    <div class="space-y-5 mb-6">
                        <div class="flex items-start gap-4">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] text-rose-500 flex-shrink-0">
                                <i data-lucide="calendar" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs text-[#2d2d2a]/60 font-bold uppercase tracking-wider">Tanggal & Waktu</h4>
                                <p class="text-sm font-extrabold text-[#1e1e18] mt-0.5">
                                    {{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                                <span class="text-xs text-[#2d2d2a]/70 font-semibold">s/d {{ $event->end_date->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] text-blue-500 flex-shrink-0">
                                <i data-lucide="map-pin" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs text-[#2d2d2a]/60 font-bold uppercase tracking-wider">Lokasi Kegiatan</h4>
                                <p class="text-sm font-extrabold text-[#1e1e18] mt-0.5">{{ $event->location }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] text-emerald-500 flex-shrink-0">
                                <i data-lucide="users" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs text-[#2d2d2a]/60 font-bold uppercase tracking-wider">Jumlah Peserta</h4>
                                <p class="text-sm font-extrabold text-[#1e1e18] mt-0.5">{{ $participantsCount }} Mahasiswa Terdaftar</p>
                            </div>
                        </div>
                    </div>

                    <hr class="border-[#1e1e18]/10 mb-6">

                    <!-- Actions -->
                    @guest
                        <div class="retro-card bg-[#fff1f2] p-4 text-center shadow-[3px_3px_0px_0px_#1e1e18] mb-4">
                            <p class="text-xs text-[#9d174d] font-bold mb-3">Login terlebih dahulu sebagai mahasiswa untuk dapat mendaftar event ini.</p>
                            <a href="{{ route('login') }}" class="retro-btn-primary w-full justify-center text-xs!">
                                Login Sekarang
                            </a>
                        </div>
                    @else
                        @if (Auth::user()->isStudent())
                            @if ($event->end_date->isPast() || $event->status === 'completed')
                                <button disabled class="w-full rounded-xl bg-white border-2 border-[#1e1e18] py-3 text-sm font-black text-[#2d2d2a]/40 cursor-not-allowed text-center">
                                    Pendaftaran Ditutup (Event Selesai)
                                </button>
                            @else
                                @if ($isRegistered)
                                    <div class="retro-card bg-[#ecfccb] p-4 mb-4 text-center shadow-[3px_3px_0px_0px_#1e1e18]">
                                        <div class="flex justify-center mb-1 text-emerald-700">
                                            <i data-lucide="check-circle" class="h-6 w-6"></i>
                                        </div>
                                        <p class="text-xs font-black text-[#3f6212] uppercase tracking-wider">Anda Terdaftar!</p>
                                        <p class="text-[10px] text-[#3f6212]/80 font-bold mt-1">Status Kehadiran: Aktif / Terdaftar</p>
                                    </div>
                                    
                                    <form action="{{ route('events.cancel', $event->slug) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="retro-btn-secondary bg-[#ffe4e6]! hover:bg-[#fecdd3]! text-rose-700! border-2 border-[#1e1e18] w-full cursor-pointer py-3 text-xs! justify-center">
                                            Batalkan Pendaftaran
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('events.register', $event->slug) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label for="notes" class="block text-xs font-bold text-[#2d2d2a] uppercase tracking-wider mb-2">Catatan Khusus (Opsional)</label>
                                            <textarea name="notes" id="notes" rows="2" class="block w-full text-xs placeholder-[#2d2d2a]/40 focus:outline-none" placeholder="Misal: Alergi makanan, atau perwakilan kelas..."></textarea>
                                        </div>
                                        <button type="submit" class="retro-btn-primary w-full justify-center py-3 text-sm! cursor-pointer">
                                            Daftar Sekarang
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <div class="retro-card bg-[#f0f9ff] p-4 text-center shadow-[3px_3px_0px_0px_#1e1e18] text-xs text-[#0369a1] font-bold leading-relaxed">
                                Anda login sebagai <strong>{{ str_replace('_', ' ', Auth::user()->role) }}</strong>. Hanya akun mahasiswa yang dapat mendaftar.
                            </div>
                        @endif
                    @endguest
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Pusat Organisasi Mahasiswa Polbeng')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 md:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative text-center">
        <span class="retro-sticker retro-sticker-pink mb-6 animate-float">
            👋 Halo! Selamat Datang di Portal Resmi Ormawa Polbeng! ☀️
        </span>
        <h1 class="text-4xl sm:text-6xl max-w-5xl mx-auto leading-tight font-serif font-black mb-6">
            Sinergi Kreativitas Mahasiswa dalam Satu Gelombang di <span class="retro-highlight">ormawave.</span>
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-700">
            Temukan organisasi mahasiswa, ikuti event-event menarik di kampus, lihat kepengurusan BPH, dan saksikan dokumentasi keseruan kegiatan mahasiswa Polbeng.
        </p>
        <div class="mt-10 flex flex-wrap justify-center gap-6">
            <a href="{{ route('ormawa.index') }}" class="retro-btn-primary">
                <i data-lucide="compass" class="h-5 w-5"></i>
                <span>Jelajahi Ormawa</span>
            </a>
            <a href="{{ route('events.index') }}" class="retro-btn-secondary">
                <i data-lucide="calendar" class="h-5 w-5"></i>
                <span>Jadwal Event</span>
            </a>
        </div>
    </div>
</section>

<!-- Marquee Ticker -->
<div class="relative w-full overflow-hidden border-y-2 border-[#1e1e18] bg-yellow-100 py-3.5 uppercase tracking-wider font-extrabold text-xs">
    <div class="flex animate-marquee whitespace-nowrap gap-8">
        <span>Sinergi Kreativitas Mahasiswa Polbeng • Ormawa Wave Portal • Hidup Mahasiswa • Kampus Unggul & Berkarakter • Sinergi Kreativitas Mahasiswa Polbeng • Ormawa Wave Portal • Hidup Mahasiswa • Kampus Unggul & Berkarakter • Sinergi Kreativitas Mahasiswa Polbeng • Ormawa Wave Portal • Hidup Mahasiswa • Kampus Unggul & Berkarakter •</span>
    </div>
</div>

<!-- Stats Section -->
<section class="retro-stats-section py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4 text-center">
            <div class="space-y-2">
                <div class="text-4xl font-black text-[#1e1e18] sm:text-5xl">
                    {{ $stats['ormawas'] }}
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-700">Organisasi Mahasiswa</p>
            </div>
            <div class="space-y-2">
                <div class="text-4xl font-black text-[#1e1e18] sm:text-5xl">
                    {{ $stats['events'] }}
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-700">Total Event Terjadwal</p>
            </div>
            <div class="space-y-2">
                <div class="text-4xl font-black text-[#1e1e18] sm:text-5xl">
                    {{ $stats['students'] }}
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-700">Mahasiswa Terdaftar</p>
            </div>
            <div class="space-y-2">
                <div class="text-4xl font-black text-[#1e1e18] sm:text-5xl">
                    {{ $stats['photos'] }}
                </div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-700">Dokumentasi Kegiatan</p>
            </div>
        </div>
    </div>
</section>

<!-- Friendly Guidance Section -->
<section class="py-16">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="guide-card rounded-3xl p-8 md:p-10 relative overflow-hidden animate-float">
            <!-- Decorative floating sunshine/smile element -->
            <div class="absolute -top-10 -right-10 text-yellow-350 opacity-20 text-9xl font-bold select-none pointer-events-none">
                ☀️
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-center gap-3 mb-4">
                    <span class="text-3xl text-center md:text-left">👋😊</span>
                    <h2 class="text-2xl font-serif font-black text-[#1e1e18] tracking-tight sm:text-3xl">
                        Halo Sahabat Mahasiswa! Yuk, Kenalan & Mulai Petualanganmu!
                    </h2>
                </div>
                <p class="text-slate-700 text-base max-w-3xl leading-relaxed mb-8">
                    Selamat datang di <strong>ormawave.</strong>! Kami di sini sangat senang bisa membantu menghubungkanmu dengan seluruh organisasi mahasiswa di kampus tercinta kita. Bingung mau mulai dari mana? Jangan khawatir, berikut adalah petunjuk mudah untuk memulai kegiatan serumu:
                </p>
                
                <div class="grid gap-6 md:grid-cols-3">
                    <!-- Step 1 -->
                    <div class="retro-card-rose p-6 rounded-2xl border-2 border-[#1e1e18] shadow-[3px_3px_0px_0px_#1e1e18]">
                        <div class="text-2xl mb-3 flex items-center justify-center w-12 h-12 bg-white border-2 border-[#1e1e18] rounded-xl text-rose-600 font-extrabold mx-auto md:mx-0 shadow-[2px_2px_0px_0px_#1e1e18]">
                            🔍
                        </div>
                        <h3 class="text-base font-bold text-[#1e1e18] mb-2">1. Jelajahi Ormawa</h3>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Temukan organisasi mahasiswa impianmu! Telusuri kategori BEM, Himpunan (HIMA), atau UKM sesuai minat bakatmu. Cek visi, misi, dan anggota pengurusnya yang ramah di halaman profil mereka.
                        </p>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="retro-card-blue p-6 rounded-2xl border-2 border-[#1e1e18] shadow-[3px_3px_0px_0px_#1e1e18]">
                        <div class="text-2xl mb-3 flex items-center justify-center w-12 h-12 bg-white border-2 border-[#1e1e18] rounded-xl text-sky-600 font-extrabold mx-auto md:mx-0 shadow-[2px_2px_0px_0px_#1e1e18]">
                            📅
                        </div>
                        <h3 class="text-base font-bold text-[#1e1e18] mb-2">2. Ikuti Event Kampus</h3>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Jangan lewatkan berbagai event seru seperti seminar, workshop, kompetisi, dan pameran menarik. Cukup masuk dengan akun mahasiswa dan klik tombol "Daftar Event" untuk langsung ikut serta!
                        </p>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="retro-card-green p-6 rounded-2xl border-2 border-[#1e1e18] shadow-[3px_3px_0px_0px_#1e1e18]">
                        <div class="text-2xl mb-3 flex items-center justify-center w-12 h-12 bg-white border-2 border-[#1e1e18] rounded-xl text-lime-600 font-extrabold mx-auto md:mx-0 shadow-[2px_2px_0px_0px_#1e1e18]">
                            🚀
                        </div>
                        <h3 class="text-base font-bold text-[#1e1e18] mb-2">3. Kembangkan Potensi</h3>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Lihat status pendaftaran kegiatanmu di dashboard mahasiswa, perbarui profilmu dengan mudah, dan saksikan keseruan galeri dokumentasi foto kegiatan kita yang penuh senyum ceria!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events Section -->
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-[#1e1e18]">Event Mendatang</h2>
                <p class="mt-3 text-lg text-slate-700">Ikuti berbagai kegiatan positif, seminar, kompetisi, dan workshop menarik yang diadakan oleh Ormawa Polbeng.</p>
            </div>
            <a href="{{ route('events.index') }}" class="group mt-4 md:mt-0 flex items-center gap-1 text-sm font-bold text-rose-600 hover:text-rose-700 transition">
                <span>Lihat semua event</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
            </a>
        </div>

        <div class="grid gap-8 md:grid-cols-3 retro-card-grid">
            @forelse ($featuredEvents as $event)
                <div class="group relative flex flex-col overflow-hidden">
                    <!-- Event Banner -->
                    <div class="aspect-video w-full overflow-hidden bg-slate-100 relative rounded-t-[1.3rem] border-b-2 border-[#1e1e18]">
                        @if ($event->image)
                            <img src="{{ Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="h-full w-full bg-gradient-to-br from-indigo-100 to-slate-100 flex items-center justify-center">
                                <i data-lucide="calendar" class="h-10 w-10 text-indigo-400/50"></i>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 retro-sticker">
                            {{ $event->ormawa->category }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
                            <span>{{ $event->ormawa->name }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-[#1e1e18] group-hover:text-rose-600 transition mb-3 font-serif">
                            <a href="{{ route('events.show', $event->slug) }}">
                                {{ $event->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-slate-700 line-clamp-2 mb-4 flex-grow">
                            {{ strip_tags($event->description) }}
                        </p>
                        
                        <!-- Event Info Footer -->
                        <div class="border-t border-[#1e1e18]/10 pt-4 space-y-2.5 text-xs text-slate-700">
                            <div class="flex items-center gap-2">
                                <i data-lucide="calendar" class="h-4 w-4 text-[#1e1e18]"></i>
                                <span>{{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 text-[#1e1e18]"></i>
                                <span class="truncate">{{ $event->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 rounded-2xl border-2 border-dashed border-[#1e1e18] bg-white">
                    <i data-lucide="calendar-x" class="mx-auto h-12 w-12 text-slate-400 mb-4"></i>
                    <p class="text-slate-650">Belum ada event mendatang saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Ormawa Directory Categories Section -->
<section class="py-16 relative">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-serif font-black text-[#1e1e18]">Direktori Ormawa</h2>
            <p class="mt-4 text-lg text-slate-700">Kenali lebih dekat organisasi mahasiswa yang ada di Politeknik Negeri Bengkalis berdasarkan kategori penggolongannya.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3 mb-12 retro-card-grid">
            <!-- BEM Card -->
            <div class="p-8 text-center flex flex-col items-center justify-between">
                <div>
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-200 text-rose-800 border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] mb-6">
                        <i data-lucide="award" class="h-7 w-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-serif">BEM & DPM</h3>
                    <p class="text-sm text-slate-700 mb-6">Badan Eksekutif Mahasiswa dan Dewan Perwakilan Mahasiswa sebagai pilar eksekutif & legislatif tertinggi mahasiswa kampus Polbeng.</p>
                </div>
                <a href="{{ route('ormawa.index', ['category' => 'BEM']) }}" class="retro-btn-secondary py-2 px-4 text-xs">Lihat Daftar &rarr;</a>
            </div>

            <!-- Himpunan Card -->
            <div class="p-8 text-center flex flex-col items-center justify-between">
                <div>
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-200 text-blue-800 border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] mb-6">
                        <i data-lucide="graduation-cap" class="h-7 w-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-serif">Himpunan (HIMA)</h3>
                    <p class="text-sm text-slate-700 mb-6">Himpunan Mahasiswa Jurusan/Program Studi yang berfokus menampung aspirasi akademis dan menumbuhkan profesionalisme.</p>
                </div>
                <a href="{{ route('ormawa.index', ['category' => 'Himpunan']) }}" class="retro-btn-secondary py-2 px-4 text-xs">Lihat Daftar &rarr;</a>
            </div>

            <!-- UKM Card -->
            <div class="p-8 text-center flex flex-col items-center justify-between">
                <div>
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-lime-200 text-lime-800 border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] mb-6">
                        <i data-lucide="gamepad-2" class="h-7 w-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-serif">Unit Kegiatan Mahasiswa (UKM)</h3>
                    <p class="text-sm text-slate-700 mb-6">Wadah penyaluran bakat, minat khusus, hobi, kreativitas seni, kerohanian, dan keolahragaan bagi seluruh mahasiswa Polbeng.</p>
                </div>
                <a href="{{ route('ormawa.index', ['category' => 'UKM']) }}" class="retro-btn-secondary py-2 px-4 text-xs">Lihat Daftar &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Latest Documentations Gallery Section -->
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-[#1e1e18]">Galeri Dokumentasi Kegiatan</h2>
                <p class="mt-3 text-lg text-slate-700">Kilasan momen keseruan dan dokumentasi visual berbagai aktivitas ormawa di lingkungan kampus.</p>
            </div>
            <a href="{{ route('documentations.index') }}" class="group mt-4 md:mt-0 flex items-center gap-1 text-sm font-bold text-rose-600 hover:text-rose-700 transition">
                <span>Buka Galeri Foto</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
            </a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 retro-card-grid">
            @forelse ($latestPhotos as $photo)
                <div class="group relative aspect-square overflow-hidden">
                    <img src="{{ Str::startsWith($photo->image_path, ['http://', 'https://']) ? $photo->image_path : asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}" class="h-full w-full object-cover rounded-[1.3rem] transition duration-500 group-hover:scale-105">
                    <!-- Overlay background -->
                    <div class="absolute inset-0 bg-gradient-to-t from-white via-white/90 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6 rounded-[1.3rem]">
                        <span class="retro-sticker mb-1.5">{{ $photo->ormawa->name }}</span>
                        <h4 class="text-lg font-bold text-[#1e1e18] mb-1 font-serif">{{ $photo->title }}</h4>
                        <p class="text-xs text-slate-700 line-clamp-2">{{ $photo->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 rounded-2xl border-2 border-dashed border-[#1e1e18] bg-white">
                    <i data-lucide="image-off" class="mx-auto h-12 w-12 text-slate-400 mb-4"></i>
                    <p class="text-slate-650">Belum ada foto dokumentasi saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

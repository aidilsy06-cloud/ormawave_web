@extends('layouts.app')

@section('title', $ormawa->name)

@section('content')
<!-- Header Banner Section -->
<section class="relative py-16 border-b-2 border-[#1e1e18] bg-yellow-50/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative flex flex-col md:flex-row items-center gap-6">
        
        <!-- Logo -->
        <div class="h-24 w-24 md:h-32 md:w-32 flex-shrink-0 overflow-hidden rounded-2xl bg-white border-2 border-[#1e1e18] flex items-center justify-center p-2 shadow-[4px_4px_0px_0px_#1e1e18]">
            @if ($ormawa->logo)
                <img src="{{ Str::startsWith($ormawa->logo, ['http://', 'https://']) ? $ormawa->logo : asset('storage/' . $ormawa->logo) }}" alt="{{ $ormawa->name }} Logo" class="h-full w-full object-contain">
            @else
                <span class="text-3xl font-extrabold text-slate-500">{{ substr($ormawa->name, 0, 2) }}</span>
            @endif
        </div>
        
        <!-- Info -->
        <div class="text-center md:text-left flex-grow">
            <span class="retro-sticker retro-sticker-pink mb-2 animate-float">
                {{ $ormawa->category }}
            </span>
            <h1 class="text-3xl font-serif font-black text-[#1e1e18] md:text-4xl tracking-tight mt-2">{{ $ormawa->name }}</h1>
            <p class="mt-2 text-slate-650 text-sm max-w-2xl">Politeknik Negeri Bengkalis</p>
            
            <!-- Social Media links -->
            <div class="mt-4 flex items-center justify-center md:justify-start gap-4">
                @if ($ormawa->instagram)
                    <a href="https://instagram.com/{{ $ormawa->instagram }}" target="_blank" class="text-slate-700 hover:text-rose-600 transition" title="Instagram">
                        <i data-lucide="instagram" class="h-5 w-5"></i>
                    </a>
                @endif
                @if ($ormawa->facebook)
                    <a href="#" class="text-slate-700 hover:text-blue-600 transition" title="Facebook">
                        <i data-lucide="facebook" class="h-5 w-5"></i>
                    </a>
                @endif
                @if ($ormawa->website)
                    <a href="{{ $ormawa->website }}" target="_blank" class="text-slate-700 hover:text-blue-500 transition" title="Website">
                        <i data-lucide="globe" class="h-5 w-5"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Tabs Navigation -->
<section class="sticky top-16 z-30 bg-white border-b-2 border-[#1e1e18]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav class="flex space-x-8" aria-label="Tabs">
            <a href="?tab=about" class="border-b-2 py-4 px-1 text-sm font-bold transition {{ $activeTab === 'about' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-650 hover:border-slate-350 hover:text-[#1e1e18]' }}">
                Tentang
            </a>
            <a href="?tab=members" class="border-b-2 py-4 px-1 text-sm font-bold transition {{ $activeTab === 'members' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-650 hover:border-slate-350 hover:text-[#1e1e18]' }}">
                Pengurus & Anggota
            </a>
            <a href="?tab=events" class="border-b-2 py-4 px-1 text-sm font-bold transition {{ $activeTab === 'events' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-650 hover:border-slate-350 hover:text-[#1e1e18]' }}">
                Event ({{ $events->count() }})
            </a>
            <a href="?tab=photos" class="border-b-2 py-4 px-1 text-sm font-bold transition {{ $activeTab === 'photos' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-650 hover:border-slate-350 hover:text-[#1e1e18]' }}">
                Dokumentasi
            </a>
            <a href="?tab=recruitment" class="border-b-2 py-4 px-1 text-sm font-bold transition {{ $activeTab === 'recruitment' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-650 hover:border-slate-350 hover:text-[#1e1e18]' }}">
                Pendaftaran
            </a>
            <a href="?tab=finance" class="border-b-2 py-4 px-1 text-sm font-bold transition {{ $activeTab === 'finance' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-650 hover:border-slate-350 hover:text-[#1e1e18]' }}">
                Keuangan
            </a>
        </nav>
    </div>
</section>

<!-- Tab Contents -->
<section class="py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Tab: Tentang (About) -->
        @if ($activeTab === 'about')
            <div class="grid gap-8 md:grid-cols-3">
                <!-- Left: main details -->
                <div class="md:col-span-2 space-y-8">
                    <!-- Deskripsi -->
                    <div class="retro-card p-6 md:p-8">
                        <h2 class="text-xl font-serif font-black text-[#1e1e18] mb-4 flex items-center gap-2">
                            <i data-lucide="info" class="h-5 w-5 text-rose-600"></i>
                            <span>Profil Organisasi</span>
                        </h2>
                        <div class="text-slate-700 leading-relaxed space-y-4 text-sm">
                            {!! nl2br(e($ormawa->description)) !!}
                        </div>
                    </div>

                    <!-- Visi & Misi -->
                    @if ($ormawa->vision || $ormawa->mission)
                        <div class="retro-card p-6 md:p-8 grid gap-8 md:grid-cols-2 bg-yellow-50/20">
                            @if ($ormawa->vision)
                                <div>
                                    <h3 class="text-lg font-serif font-black text-[#1e1e18] mb-3">Visi</h3>
                                    <div class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ $ormawa->vision }}</div>
                                </div>
                            @endif
                            @if ($ormawa->mission)
                                <div>
                                    <h3 class="text-lg font-serif font-black text-[#1e1e18] mb-3">Misi</h3>
                                    <div class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ $ormawa->mission }}</div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Right: Stats & Sidebar info -->
                <div class="space-y-6">
                    <div class="retro-card p-6 bg-pink-50/50">
                        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Informasi Ormawa</h3>
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-xs font-bold text-slate-550">Kategori</dt>
                                <dd class="text-sm font-bold text-[#1e1e18] mt-0.5">{{ $ormawa->category }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold text-slate-550">Jumlah Anggota Aktif</dt>
                                <dd class="text-sm font-bold text-[#1e1e18] mt-0.5">{{ $members->count() + $bph->count() }} Anggota</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold text-slate-550">Instagram</dt>
                                <dd class="text-sm font-semibold text-rose-600 mt-0.5">
                                    @if ($ormawa->instagram)
                                        <a href="https://instagram.com/{{ $ormawa->instagram }}" target="_blank">@{{ $ormawa->instagram }}</a>
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold text-slate-550">Situs Web</dt>
                                <dd class="text-sm font-semibold text-blue-600 mt-0.5 truncate font-serif">
                                    @if ($ormawa->website)
                                        <a href="{{ $ormawa->website }}" target="_blank">{{ $ormawa->website }}</a>
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tab: Pengurus & Anggota -->
        @if ($activeTab === 'members')
            <div class="space-y-12">
                <!-- BPH Section -->
                <div>
                    <div class="text-center max-w-xl mx-auto mb-10">
                        <h2 class="text-2xl font-serif font-black text-[#1e1e18]">Badan Pengurus Harian (BPH)</h2>
                        <p class="text-sm text-slate-700 mt-1">Struktur pimpinan teras {{ $ormawa->name }}.</p>
                    </div>
                    
                    <!-- BPH Grid Hierarchy -->
                    <div class="flex flex-col items-center">
                        <!-- Ketua (Top of hierarchy) -->
                        @if ($bph->where('position', 'like', '%Ketua%')->where('position', 'not like', '%Wakil%')->count() > 0)
                            @foreach ($bph->where('position', 'like', '%Ketua%')->where('position', 'not like', '%Wakil%') as $leader)
                                <div class="mb-10 text-center">
                                    <div class="inline-block retro-card-rose p-6 border-2 border-[#1e1e18] rounded-3xl shadow-[5px_5px_0px_0px_#1e1e18] text-center w-64 hover:-translate-y-1 transition duration-200">
                                        <div class="mx-auto h-24 w-24 overflow-hidden rounded-2xl bg-white border-2 border-[#1e1e18] mb-3 flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                                            @if ($leader->avatar)
                                                <img src="{{ Str::startsWith($leader->avatar, ['http://', 'https://']) ? $leader->avatar : asset('storage/' . $leader->avatar) }}" alt="{{ $leader->name }}" class="h-full w-full object-cover">
                                            @else
                                                <i data-lucide="user" class="h-12 w-12 text-slate-400"></i>
                                            @endif
                                        </div>
                                        <h4 class="text-base font-serif font-black text-[#1e1e18] truncate">{{ $leader->name }}</h4>
                                        <span class="retro-sticker mt-2 bg-yellow-100 text-yellow-800">
                                            {{ $leader->position }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <!-- Rest of BPH (Wakil, Sekretaris, Bendahara, etc.) -->
                        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 max-w-4xl w-full retro-card-grid">
                            @foreach ($bph as $person)
                                @if (!(str_contains(strtolower($person->position), 'ketua') && !str_contains(strtolower($person->position), 'wakil')))
                                    <div class="p-5 text-center flex flex-col items-center">
                                        <div class="mx-auto h-20 w-20 overflow-hidden rounded-2xl bg-white border-2 border-[#1e1e18] mb-3 flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                                            @if ($person->avatar)
                                                <img src="{{ Str::startsWith($person->avatar, ['http://', 'https://']) ? $person->avatar : asset('storage/' . $person->avatar) }}" alt="{{ $person->name }}" class="h-full w-full object-cover">
                                            @else
                                                <i data-lucide="user" class="h-10 w-10 text-slate-400"></i>
                                            @endif
                                        </div>
                                        <h4 class="text-sm font-bold text-[#1e1e18] truncate">{{ $person->name }}</h4>
                                        <span class="retro-sticker mt-1.5 text-[10px]">
                                            {{ $person->position }}
                                        </span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Regular Members Section -->
                <div class="border-t border-[#1e1e18]/10 pt-12">
                    <div class="text-center max-w-xl mx-auto mb-10">
                        <h2 class="text-2xl font-serif font-black text-[#1e1e18]">Anggota Organisasi</h2>
                        <p class="text-sm text-slate-700 mt-1">Daftar anggota aktif pendukung pergerakan organisasi.</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 max-w-6xl mx-auto retro-card-grid">
                        @forelse ($members as $member)
                            <div class="flex items-center gap-3 px-4 py-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border-2 border-[#1e1e18] text-slate-500 shadow-[1px_1px_0px_0px_#1e1e18]">
                                    <i data-lucide="user" class="h-4.5 w-4.5"></i>
                                </div>
                                <div class="min-w-0 text-left">
                                    <h4 class="text-xs font-bold text-[#1e1e18] truncate">{{ $member->name }}</h4>
                                    <p class="text-[10px] text-slate-550 mt-0.5 truncate">{{ $member->position }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-4 text-center py-8 text-sm text-slate-550 bg-white rounded-2xl border-2 border-dashed border-[#1e1e18]">
                                Belum ada anggota lain yang terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        <!-- Tab: Events -->
        @if ($activeTab === 'events')
            <div class="grid gap-6 md:grid-cols-3 retro-card-grid">
                @forelse ($events as $event)
                    <div class="group flex flex-col overflow-hidden">
                        <div class="aspect-video w-full overflow-hidden bg-slate-100 relative rounded-t-[1.3rem] border-b-2 border-[#1e1e18]">
                            @if ($event->image)
                                <img src="{{ Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-indigo-100 to-slate-100 flex items-center justify-center">
                                    <i data-lucide="calendar" class="h-10 w-10 text-indigo-400/40"></i>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 retro-sticker">
                                {{ strtoupper($event->status) }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-base font-bold text-[#1e1e18] group-hover:text-rose-600 transition mb-3 font-serif">
                                <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-700 line-clamp-2 mb-4 flex-grow">{{ strip_tags($event->description) }}</p>
                            
                            <div class="border-t border-[#1e1e18]/10 pt-3 space-y-2 text-xs text-slate-700">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="calendar" class="h-4 w-4 text-[#1e1e18]"></i>
                                    <span>{{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="h-4 w-4 text-[#1e1e18]"></i>
                                    <span class="truncate">{{ $event->location }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 rounded-2xl border-2 border-dashed border-[#1e1e18] bg-white">
                        <i data-lucide="calendar-x" class="mx-auto h-12 w-12 text-slate-400 mb-4"></i>
                        <p class="text-slate-650">Belum ada agenda event untuk ormawa ini.</p>
                    </div>
                @endforelse
            </div>
        @endif

        <!-- Tab: Galeri Dokumentasi -->
        @if ($activeTab === 'photos')
            <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 retro-card-grid">
                @forelse ($photos as $photo)
                    <div class="group relative aspect-square overflow-hidden">
                        <img src="{{ Str::startsWith($photo->image_path, ['http://', 'https://']) ? $photo->image_path : asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}" class="h-full w-full object-cover rounded-[1.3rem] transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/90 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6 rounded-[1.3rem]">
                            <h4 class="text-base font-bold text-[#1e1e18] mb-1 font-serif">{{ $photo->title }}</h4>
                            <p class="text-xs text-slate-700 line-clamp-3">{{ $photo->description }}</p>
                            @if ($photo->event)
                                <div class="mt-3 flex items-center gap-1 text-[10px] text-rose-600 font-semibold bg-white border-2 border-[#1e1e18] px-2 py-1 rounded max-w-fit shadow-[1px_1px_0px_0px_#1e1e18]">
                                    <i data-lucide="calendar" class="h-3 w-3"></i>
                                    <span>Event: {{ $photo->event->title }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16 rounded-2xl border-2 border-dashed border-[#1e1e18] bg-white">
                        <i data-lucide="image-off" class="mx-auto h-12 w-12 text-slate-400 mb-4"></i>
                        <p class="text-slate-650">Belum ada dokumentasi terunggah untuk ormawa ini.</p>
                    </div>
                @endforelse
            </div>
        @endif

        <!-- Tab: Pendaftaran (Recruitment) -->
        @if ($activeTab === 'recruitment')
            <div class="max-w-3xl mx-auto">
                @if (!$ormawa->recruitment_open)
                    <div class="retro-card p-8 text-center bg-rose-50/50">
                        <i data-lucide="door-closed" class="mx-auto h-12 w-12 text-[#1e1e18] mb-4"></i>
                        <h3 class="text-xl font-serif font-black text-[#1e1e18]">Pendaftaran Ditutup</h3>
                        <p class="text-sm text-slate-700 mt-2">
                            Saat ini {{ $ormawa->name }} tidak sedang membuka pendaftaran anggota baru secara online. Silakan pantau kembali halaman ini atau media sosial kami untuk informasi pendaftaran berikutnya.
                        </p>
                    </div>
                @else
                    <div class="retro-card p-6 md:p-8 bg-[#fffbeb] mb-8">
                        <h2 class="text-xl font-serif font-black text-[#1e1e18] mb-4 flex items-center gap-2">
                            <i data-lucide="megaphone" class="h-5 w-5 text-indigo-600 animate-float"></i>
                            <span>Informasi Pendaftaran</span>
                        </h2>
                        <div class="text-[#2d2d2a] text-sm leading-relaxed space-y-4 whitespace-pre-line font-medium">
                            {!! nl2br(e($ormawa->recruitment_description ?? 'Kami sedang membuka pendaftaran untuk anggota baru! Silakan isi formulir di bawah ini dan unggah berkas persyaratan.')) !!}
                        </div>
                    </div>

                    @if (!Auth::check())
                        <div class="retro-card p-8 text-center bg-amber-50/50">
                            <i data-lucide="lock" class="mx-auto h-12 w-12 text-amber-500 mb-4"></i>
                            <h3 class="text-lg font-bold text-[#1e1e18]">Login Diperlukan</h3>
                            <p class="text-xs text-slate-700 mt-1 mb-4">Anda harus masuk menggunakan akun mahasiswa untuk dapat mendaftar online.</p>
                            <a href="{{ route('login') }}" class="retro-btn-primary py-2.5 px-6 text-xs inline-block cursor-pointer">
                                Login Sekarang
                            </a>
                        </div>
                    @elseif (!Auth::user()->isStudent())
                        <div class="retro-card p-8 text-center bg-slate-50">
                            <i data-lucide="info" class="mx-auto h-12 w-12 text-slate-400 mb-4"></i>
                            <h3 class="text-lg font-bold text-[#1e1e18]">Akses Terbatas</h3>
                            <p class="text-xs text-slate-700 mt-1">Hanya pengguna dengan role <strong>Mahasiswa</strong> yang dapat mendaftar sebagai anggota.</p>
                        </div>
                    @else
                        @if ($userApplication)
                            <div class="retro-card p-6 md:p-8">
                                <h3 class="text-lg font-serif font-black text-[#1e1e18] mb-4">Status Pendaftaran Anda</h3>
                                
                                @if ($userApplication->status === 'pending')
                                    <div class="retro-alert-warning p-4 flex items-start gap-3">
                                        <i data-lucide="clock" class="h-5 w-5 text-amber-700 flex-shrink-0 mt-0.5 animate-spin-slow"></i>
                                        <div>
                                            <h4 class="text-sm font-extrabold text-amber-900">Menunggu Verifikasi</h4>
                                            <p class="text-xs text-amber-850 mt-1">
                                                Pendaftaran Anda telah dikirim dan sedang ditinjau oleh pengurus {{ $ormawa->name }}. Kami akan memberikan notifikasi jika pendaftaran Anda disetujui atau ditolak.
                                            </p>
                                        </div>
                                    </div>
                                @elseif ($userApplication->status === 'accepted')
                                    <div class="retro-alert-success p-4 flex items-start gap-3">
                                        <i data-lucide="check-circle" class="h-5 w-5 text-emerald-700 flex-shrink-0 mt-0.5"></i>
                                        <div>
                                            <h4 class="text-sm font-extrabold text-emerald-900">Diterima 🎉</h4>
                                            <p class="text-xs text-emerald-850 mt-1">
                                                Selamat! Anda telah resmi diterima sebagai anggota {{ $ormawa->name }}. Nama Anda telah ditambahkan ke dalam database pengurus & anggota aktif organisasi.
                                            </p>
                                        </div>
                                    </div>
                                @elseif ($userApplication->status === 'rejected')
                                    <div class="retro-alert-error p-4 flex items-start gap-3">
                                        <i data-lucide="x-circle" class="h-5 w-5 text-rose-700 flex-shrink-0 mt-0.5"></i>
                                        <div>
                                            <h4 class="text-sm font-extrabold text-rose-900">Belum Dapat Diterima</h4>
                                            <p class="text-xs text-rose-850 mt-1">
                                                Terima kasih atas minat Anda bergabung dengan {{ $ormawa->name }}. Pendaftaran Anda belum disetujui untuk periode rekrutmen kali ini. Jangan menyerah dan silakan coba lagi di kesempatan berikutnya!
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-6 border-t border-[#1e1e18]/10 pt-4 text-xs text-slate-700 space-y-3">
                                    <p class="font-bold">Berkas diunggah:</p>
                                    <a href="{{ asset('storage/' . $userApplication->document_path) }}" target="_blank" class="retro-btn-secondary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer max-w-fit">
                                        <i data-lucide="file-text" class="h-4 w-4 text-rose-500"></i>
                                        <span>Lihat Berkas Pendaftaran</span>
                                    </a>
                                    @if($userApplication->notes)
                                        <div class="mt-2">
                                            <p class="font-bold mb-1">Catatan/Motivasi:</p>
                                            <span class="block bg-slate-50 p-3 rounded-lg border-2 border-[#1e1e18]/10 italic font-medium text-slate-600">{{ $userApplication->notes }}</span>
                                        </div>
                                    @endif
                                    <p class="mt-2 text-[10px] text-slate-400 font-bold">Pendaftaran diajukan pada: {{ $userApplication->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                                </div>
                            </div>
                        @else
                            <!-- Application Form -->
                            <div class="retro-card p-6 md:p-8 bg-white">
                                <h3 class="text-lg font-serif font-black text-[#1e1e18] mb-6 flex items-center gap-2">
                                    <i data-lucide="file-signature" class="h-5 w-5 text-rose-500"></i>
                                    <span>Formulir Pendaftaran Online</span>
                                </h3>

                                <form action="{{ route('ormawa.apply', $ormawa->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                        <input type="text" class="retro-input w-full bg-slate-100 cursor-not-allowed text-slate-500 font-bold" value="{{ Auth::user()->name }}" disabled autocomplete="off">
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">NIM</label>
                                            <input type="text" class="retro-input w-full bg-slate-100 cursor-not-allowed text-slate-500 font-bold" value="{{ Auth::user()->nim }}" disabled autocomplete="off">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email</label>
                                            <input type="text" class="retro-input w-full bg-slate-100 cursor-not-allowed text-slate-500 font-bold" value="{{ Auth::user()->email }}" disabled autocomplete="off">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="document" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Dokumen Persyaratan (CV, Berkas Pendaftaran, dll.) <span class="text-rose-500 font-black">*</span></label>
                                        <input type="file" name="document" id="document" class="retro-input w-full p-2" required>
                                        <p class="text-[10px] text-slate-500 mt-1.5 font-bold">Format yang diperbolehkan: PDF, DOC, DOCX, PNG, JPG, JPEG. Ukuran maksimal: 5MB.</p>
                                    </div>

                                    <div>
                                        <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Tambahan / Motivasi Bergabung</label>
                                        <textarea name="notes" id="notes" rows="4" class="retro-input w-full p-3 font-semibold text-sm" placeholder="Tuliskan motivasi singkat Anda atau catatan tambahan untuk panitia rekrutmen..."></textarea>
                                    </div>

                                    <div class="flex justify-end pt-3">
                                        <button type="submit" class="retro-btn-primary py-2.5 px-6 text-xs cursor-pointer">
                                            <i data-lucide="send" class="h-4 w-4"></i>
                                            <span>Kirim Pendaftaran</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
        @endif

        <!-- Tab: Transparansi Keuangan -->
        @if ($activeTab === 'finance')
            <div class="space-y-8" x-data="{ receiptModalOpen: false, receiptUrl: '' }">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="retro-card p-6 bg-emerald-50 border-emerald-500 shadow-[4px_4px_0px_0px_#1e1e18] flex items-center justify-between">
                        <div class="space-y-1">
                            <span class="text-xxs font-extrabold uppercase text-emerald-600 tracking-wider">Total Pemasukan (Debit)</span>
                            <h3 class="text-2xl font-black font-serif text-[#1e1e18]">Rp. {{ number_format($totalDebit, 0, ',', '.') }}</h3>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-emerald-100 border-2 border-[#1e1e18] flex items-center justify-center">
                            <i data-lucide="trending-up" class="h-5 w-5 text-emerald-700"></i>
                        </div>
                    </div>

                    <div class="retro-card p-6 bg-rose-50 border-rose-500 shadow-[4px_4px_0px_0px_#1e1e18] flex items-center justify-between">
                        <div class="space-y-1">
                            <span class="text-xxs font-extrabold uppercase text-rose-600 tracking-wider">Total Pengeluaran (Kredit)</span>
                            <h3 class="text-2xl font-black font-serif text-[#1e1e18]">Rp. {{ number_format($totalCredit, 0, ',', '.') }}</h3>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-rose-100 border-2 border-[#1e1e18] flex items-center justify-center">
                            <i data-lucide="trending-down" class="h-5 w-5 text-rose-700"></i>
                        </div>
                    </div>

                    <div class="retro-card p-6 bg-blue-50 border-blue-500 shadow-[4px_4px_0px_0px_#1e1e18] flex items-center justify-between">
                        <div class="space-y-1">
                            <span class="text-xxs font-extrabold uppercase text-blue-600 tracking-wider">Saldo Kas Organisasi</span>
                            <h3 class="text-2xl font-black font-serif text-[#1e1e18]">Rp. {{ number_format($balance, 0, ',', '.') }}</h3>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-blue-100 border-2 border-[#1e1e18] flex items-center justify-center">
                            <i data-lucide="wallet" class="h-5 w-5 text-blue-700"></i>
                        </div>
                    </div>
                </div>

                <!-- Expense Ratio Progress Bar -->
                @php
                    $ratio = $totalDebit > 0 ? round(($totalCredit / $totalDebit) * 100, 1) : 0;
                    $ratio = min($ratio, 100);
                @endphp
                <div class="retro-card p-6 bg-[#fffbeb] shadow-[4px_4px_0px_0px_#1e1e18]">
                    <div class="flex items-center justify-between font-bold text-xs mb-2">
                        <span class="text-[#1e1e18] font-extrabold uppercase tracking-wider">Rasio Pengeluaran terhadap Pemasukan</span>
                        <span class="font-black text-rose-600">{{ $ratio }}% Terpakai</span>
                    </div>
                    <div class="h-6 w-full rounded-xl border-2 border-[#1e1e18] bg-white overflow-hidden shadow-[2px_2px_0px_0px_#1e1e18]">
                        <div class="h-full border-r-2 border-[#1e1e18] bg-rose-400 transition-all duration-500" style="width: {{ $ratio }}%"></div>
                    </div>
                    <p class="text-[10px] font-semibold text-slate-500 mt-2">Menunjukkan persentase anggaran kas yang telah dibelanjakan/direalisasikan untuk kegiatan organisasi.</p>
                </div>

                <!-- Transactions History Table -->
                <div class="retro-card p-6 bg-white shadow-[6px_6px_0px_0px_#1e1e18]">
                    <h3 class="text-lg font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
                        <i data-lucide="receipt" class="h-5 w-5 text-rose-500"></i>
                        <span>Riwayat Buku Kas Organisasi</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-[#2d2d2a] border-collapse">
                            <thead>
                                <tr class="border-b-2 border-[#1e1e18] text-[10px] font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                                    <th class="py-3 px-4">Tanggal</th>
                                    <th class="py-3 px-4">Tipe</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                    <th class="py-3 px-4">Jumlah</th>
                                    <th class="py-3 px-4">Lampiran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                                @forelse($transactions as $transaction)
                                    <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            {{ $transaction->transaction_date->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            @if($transaction->type === 'debit')
                                                <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-green shadow-[1px_1px_0px_0px_#1e1e18]">
                                                    Pemasukan
                                                </span>
                                            @else
                                                <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-pink shadow-[1px_1px_0px_0px_#1e1e18]">
                                                    Pengeluaran
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 max-w-sm break-words">
                                            <div class="font-bold text-[#1e1e18]">{{ $transaction->description }}</div>
                                        </td>
                                        <td class="py-4 px-4 font-black text-[#1e1e18] text-sm">
                                            Rp. {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            @if($transaction->receipt)
                                                <button @click="receiptUrl = '{{ asset('storage/' . $transaction->receipt) }}'; receiptModalOpen = true" class="retro-btn-secondary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1">
                                                    <i data-lucide="image" class="h-3 w-3 text-rose-500"></i>
                                                    <span>Lihat Bukti</span>
                                                </button>
                                            @else
                                                <span class="text-slate-400 font-bold">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-[#2d2d2a]/50">
                                            <i data-lucide="wallet-cards" class="mx-auto h-10 w-10 text-[#1e1e18]/30 mb-2"></i>
                                            <h4 class="text-sm font-black font-serif text-[#1e1e18]">Tidak Ada Transaksi</h4>
                                            <p class="text-[10px] font-bold text-slate-400">Belum ada riwayat keuangan organisasi yang tercatat.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                </div>

                <!-- LIGHTBOX / RECEIPT MODAL -->
                <div x-show="receiptModalOpen" x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
                    x-transition
                    @click="receiptModalOpen = false">
                    <div class="relative max-w-xl w-full bg-white rounded-3xl border-2 border-[#1e1e18] p-4 shadow-[8px_8px_0px_0px_#1e1e18] overflow-hidden" @click.stop>
                        <div class="flex justify-between items-center pb-2 border-b border-slate-100 mb-3">
                            <span class="text-xs font-black uppercase text-slate-400">Bukti Lampiran Transaksi</span>
                            <button @click="receiptModalOpen = false" class="text-slate-500 hover:text-rose-500">
                                <i data-lucide="x" class="h-5 w-5"></i>
                            </button>
                        </div>
                        <div class="overflow-y-auto max-h-[70vh] flex items-center justify-center bg-slate-50 border border-slate-200 rounded-xl p-2">
                            <img :src="receiptUrl" class="max-w-full max-h-[60vh] object-contain rounded-lg shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</section>
@endsection

@extends('layouts.dashboard')

@section('title', 'Event Terdaftar')
@section('page-title', 'Event Terdaftar')

@section('content')
<div class="space-y-6">
    @php
        $broadcastNotifications = isset($notifications) ? $notifications->where('type', 'broadcast')->where('is_read', false) : collect();
        $personalNotifications = isset($notifications) ? $notifications->where('type', 'personal')->where('is_read', false) : collect();
    @endphp

    <!-- Broadcast Alerts Section -->
    @if($broadcastNotifications->isNotEmpty())
        <div class="space-y-4">
            @foreach($broadcastNotifications as $bc)
                @php
                    $bgColor = 'bg-yellow-50 border-yellow-400 text-yellow-900';
                    $badgeColor = 'bg-yellow-100 text-yellow-850 border-yellow-300';
                    $icon = 'megaphone';
                    $catLabel = 'Pengumuman';

                    if ($bc->category === 'akademik') {
                        $bgColor = 'bg-sky-50 border-sky-400 text-sky-950';
                        $badgeColor = 'bg-sky-100 text-sky-850 border-sky-300';
                        $icon = 'book-open';
                        $catLabel = 'Akademik';
                    } elseif ($bc->category === 'organisasi') {
                        $bgColor = 'bg-purple-50 border-purple-400 text-purple-950';
                        $badgeColor = 'bg-purple-100 text-purple-800 border-purple-300';
                        $icon = 'users';
                        $catLabel = 'Organisasi';
                    } elseif ($bc->category === 'beasiswa') {
                        $bgColor = 'bg-emerald-50 border-emerald-400 text-emerald-950';
                        $badgeColor = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                        $icon = 'award';
                        $catLabel = 'Beasiswa';
                    } elseif ($bc->category === 'perlombaan') {
                        $bgColor = 'bg-orange-50 border-orange-400 text-orange-950';
                        $badgeColor = 'bg-orange-100 text-orange-850 border-orange-300';
                        $icon = 'trophy';
                        $catLabel = 'Perlombaan';
                    }
                @endphp
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-5 rounded-3xl border-3 border-[#1e1e18] {{ $bgColor }} shadow-[6px_6px_0px_0px_#1e1e18] relative overflow-hidden transition-all hover:translate-y-[-2px]">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white border-2 border-[#1e1e18] text-[#1e1e18] flex-shrink-0 shadow-[2px_2px_0px_0px_#1e1e18]">
                            <i data-lucide="{{ $icon }}" class="h-6 w-6 animate-pulse"></i>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase border rounded {{ $badgeColor }}">
                                    📢 {{ $catLabel }}
                                </span>
                                <span class="text-[10px] text-slate-500 font-bold">{{ $bc->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-md font-black font-serif text-[#1e1e18] mt-1.5">{{ $bc->title }}</h3>
                            <p class="text-xs font-semibold text-[#2d2d2a]/90 mt-1 leading-relaxed whitespace-pre-line">{{ $bc->message }}</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('student.notifications.read', $bc->id) }}" method="POST" class="flex-shrink-0 self-end md:self-center">
                        @csrf
                        <button type="submit" class="retro-btn-secondary py-2 px-4 text-xs font-extrabold flex items-center gap-1.5 cursor-pointer shadow-[2px_2px_0px_0px_#1e1e18] hover:bg-slate-100 border-2 border-[#1e1e18] rounded-2xl">
                            <i data-lucide="check" class="h-4 w-4 text-emerald-600"></i>
                            <span>Tandai Dibaca</span>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Website Notifications Section -->
    @if($personalNotifications->isNotEmpty())
        <div class="space-y-3 font-semibold">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest flex items-center gap-1.5">
                    <i data-lucide="bell" class="h-4.5 w-4.5 text-rose-500 animate-swing"></i>
                    <span>Notifikasi Baru ({{ $personalNotifications->count() }})</span>
                </h3>
                <form action="{{ route('student.notifications.read_all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xxs font-extrabold text-rose-600 hover:underline cursor-pointer bg-transparent border-0 p-0">
                        Tandai semua telah dibaca
                    </button>
                </form>
            </div>
            
            <div class="space-y-3">
                @foreach($personalNotifications as $noti)
                    <div class="flex items-center justify-between gap-4 p-4 rounded-2xl border-2 border-[#1e1e18] bg-yellow-50 shadow-[4px_4px_0px_0px_#1e1e18]">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-white border-2 border-[#1e1e18] text-rose-500 flex-shrink-0 mt-0.5 shadow-[1px_1px_0px_0px_#1e1e18]">
                                <i data-lucide="info" class="h-4 w-4"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-xs font-black text-[#1e1e18]">{{ $noti->title }}</h4>
                                <p class="text-[11px] text-slate-750 font-semibold mt-0.5 leading-relaxed">{{ $noti->message }}</p>
                                <span class="text-[9px] text-slate-400 font-bold block mt-1">{{ $noti->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        
                        <form action="{{ route('student.notifications.read', $noti->id) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <button type="submit" class="retro-btn-secondary p-1.5 border border-[#1e1e18] rounded-lg cursor-pointer hover:bg-slate-100" title="Tandai dibaca">
                                <i data-lucide="check" class="h-3.5 w-3.5 text-emerald-600"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Welcome Header & Direction Guide -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 md:p-8 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="absolute top-0 right-0 h-64 w-64 -translate-y-12 translate-x-12 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-black font-serif text-[#1e1e18] sm:text-3xl flex items-center gap-2">
                        Halo, {{ $user->name }}! <span class="animate-bounce">😊</span>☀️
                    </h2>
                    <p class="mt-2 text-[#2d2d2a]/80 text-sm font-semibold leading-relaxed">
                        Selamat datang di halaman dashboard mahasiswa Polbeng! Di sini kamu bisa memantau event seru yang kamu ikuti, serta mengelola data profil pribadimu dengan mudah. Tetap semangat dan mari berkontribusi aktif di kampus! 🚀✨
                    </p>
                </div>
                <!-- Mini Quick Actions Guide -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('events.index') }}" class="retro-btn-primary py-2.5 px-4 text-xs cursor-pointer">
                        <i data-lucide="compass" class="h-4 w-4"></i>
                        <span>Jelajahi Event Seru</span>
                    </a>
                    <a href="{{ route('student.profile') }}" class="retro-btn-secondary py-2.5 px-4 text-xs cursor-pointer">
                        <i data-lucide="user-cog" class="h-4 w-4"></i>
                        <span>Lengkapi Profil</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Registered Events section -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <h3 class="text-lg font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
            <i data-lucide="calendar-check" class="h-6 w-6 text-rose-500"></i>
            <span>Daftar Kegiatan Yang Anda Ikuti</span>
        </h3>

        @if($registrations->isEmpty())
            <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-[#fffbeb]/50">
                <i data-lucide="calendar-range" class="mx-auto h-12 w-12 text-[#1e1e18]/60 mb-3"></i>
                <h3 class="text-base font-black font-serif text-[#1e1e18]">Belum Ada Event Diikuti</h3>
                <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1 max-w-md mx-auto">
                    Anda belum mendaftar ke kegiatan manapun. Jelajahi berbagai event ormawa yang menarik di menu utama dan daftarkan diri Anda sekarang!
                </p>
                <div class="mt-4">
                    <a href="{{ route('events.index') }}" class="retro-btn-primary text-xs cursor-pointer">
                        <i data-lucide="compass" class="h-4 w-4"></i>
                        <span>Cari Event Seru</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 retro-card-grid">
                @foreach($registrations as $reg)
                    @php
                        $event = $reg->event;
                        $ormawa = $event->ormawa;
                        $imgUrl = $event->image;
                        if ($imgUrl && !Str::startsWith($imgUrl, ['http://', 'https://'])) {
                            $imgUrl = asset('storage/' . $imgUrl);
                        }
                    @endphp
                    <div class="p-4 flex flex-col justify-between hover:translate-y-0.5 transition-all font-semibold">
                        <div>
                            <!-- Banner Image -->
                            <div class="relative aspect-video rounded-xl bg-white overflow-hidden border-2 border-[#1e1e18] mb-3">
                                @if($imgUrl)
                                    <img src="{{ $imgUrl }}" alt="{{ $event->title }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center bg-[#fffbeb]">
                                        <i data-lucide="calendar" class="h-8 w-8 text-[#1e1e18]/40"></i>
                                    </div>
                                @endif
                                
                                <span class="absolute top-2.5 right-2.5 retro-sticker text-xxs font-extrabold capitalize 
                                    @if($reg->status === 'attended')
                                        retro-sticker-green
                                    @elseif($reg->status === 'registered')
                                        retro-sticker-yellow
                                    @else
                                        retro-sticker-pink
                                    @endif">
                                    {{ $reg->status === 'attended' ? 'Hadir' : ($reg->status === 'registered' ? 'Terdaftar' : 'Batal') }}
                                </span>
                            </div>

                            <!-- Organizer -->
                            <span class="text-xxs font-extrabold text-rose-500 uppercase tracking-widest">{{ $ormawa->name }}</span>
                            
                            <!-- Title -->
                            <h4 class="text-md font-serif font-black text-[#1e1e18] mt-1 line-clamp-2">
                                <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="hover:underline flex items-center gap-1">
                                    <span>{{ $event->title }}</span>
                                    <i data-lucide="external-link" class="h-3.5 w-3.5 text-[#1e1e18]/60 flex-shrink-0"></i>
                                </a>
                            </h4>

                            <!-- Details -->
                            <div class="mt-3 space-y-1.5 text-xs text-[#2d2d2a]/80 font-bold">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="clock" class="h-4 w-4 text-[#1e1e18]/60 flex-shrink-0"></i>
                                    <span>{{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="h-4 w-4 text-[#1e1e18]/60 flex-shrink-0"></i>
                                    <span class="truncate">{{ $event->location }}</span>
                                </div>
                            </div>

                            <!-- Verification presence form -->
                            @if($reg->status === 'registered' && $event->presence_active)
                                <form action="{{ route('student.events.presence', $event->id) }}" method="POST" class="mt-4 border-2 border-[#1e1e18] rounded-2xl p-3 bg-[#fffbeb] shadow-[2px_2px_0px_0px_#1e1e18]">
                                    @csrf
                                    <label class="block text-[10px] font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Konfirmasi Kehadiran</label>
                                    <div class="flex gap-1.5">
                                        <input type="text" name="presence_code" required class="block w-full text-xxs p-1.5 border-2 border-[#1e1e18] rounded-lg focus:outline-none uppercase font-black tracking-widest text-[#1e1e18] bg-white" placeholder="KODE">
                                        <button type="submit" class="retro-btn-primary px-3 py-1.5 text-xxs flex-shrink-0 cursor-pointer">Kirim</button>
                                    </div>
                                </form>
                            @endif

                            <!-- Certificate download -->
                            @if($reg->status === 'attended')
                                <div class="mt-4">
                                    <a href="{{ route('student.certificates.show', $reg->id) }}" target="_blank" class="retro-btn-primary w-full py-2 text-xxs flex items-center justify-center gap-1.5 cursor-pointer bg-emerald-100 text-[#1e1e18] border-emerald-400 hover:bg-emerald-200">
                                        <i data-lucide="award" class="h-4 w-4 text-emerald-700"></i>
                                        <span>Cetak E-Sertifikat</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Footer Actions -->
                        <div class="mt-4 pt-3 border-t border-[#1e1e18]/15 flex items-center justify-between gap-2">
                            <span class="text-xxs text-[#2d2d2a]/60 font-semibold">Terdaftar: {{ $reg->created_at->translatedFormat('d M Y') }}</span>
                            
                            @if($reg->status === 'registered' && $event->start_date->isFuture() && $event->status !== 'completed')
                                <form action="{{ route('events.cancel', $event->slug) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran untuk event ini?');">
                                    @csrf
                                    <button type="submit" class="retro-btn-secondary px-2.5 py-1 text-xxs cursor-pointer border border-[#1e1e18] rounded-xl hover:bg-rose-50 hover:text-[#831843]">
                                        <i data-lucide="x-circle" class="h-3 w-3 text-rose-500"></i>
                                        <span>Batal</span>
                                    </button>
                                </form>
                            @else
                                <span class="text-xxs font-extrabold text-[#2d2d2a]/60 italic bg-[#1e1e18]/5 px-2 py-0.5 rounded border border-[#1e1e18]/10 capitalize">
                                    {{ $reg->status === 'attended' ? 'Hadir' : 'Selesai' }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

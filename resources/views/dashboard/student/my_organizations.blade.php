@extends('layouts.dashboard')

@section('title', 'Organisasiku')
@section('page-title', 'Organisasiku')

@section('content')
<div class="space-y-6 font-semibold text-slate-800">
    
    <!-- Info Banner -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="relative z-10 max-w-xl">
            <h2 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                <i data-lucide="building" class="h-6 w-6 text-rose-500 animate-float"></i>
                <span>Keanggotaan Organisasi Saya</span>
            </h2>
            <p class="mt-2 text-xs font-semibold text-[#2d2d2a]/80 leading-relaxed">
                Halaman ini menampilkan daftar seluruh organisasi mahasiswa (Ormawa) Politeknik Negeri Bengkalis tempat Anda terdaftar secara resmi sebagai anggota aktif atau pengurus harian.
            </p>
        </div>
    </div>

    <!-- My Organizations Grid -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        @if($memberships->isEmpty())
            <div class="py-16 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-slate-50/50">
                <i data-lucide="building-2" class="mx-auto h-12 w-12 text-[#1e1e18]/45 mb-3"></i>
                <h4 class="text-sm font-black font-serif text-[#1e1e18]">Belum Tergabung</h4>
                <p class="text-xs font-semibold text-slate-500 mt-1 mb-5">
                    Anda belum terdaftar sebagai anggota di organisasi mahasiswa manapun.
                </p>
                <a href="{{ route('ormawa.index') }}" class="retro-btn-primary py-2.5 px-5 text-xs inline-block cursor-pointer">
                    <i data-lucide="compass" class="h-4 w-4"></i>
                    <span>Cari & Daftar Ormawa</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 retro-card-grid">
                @foreach($memberships as $membership)
                    @php
                        $ormawa = $membership->ormawa;
                        $logoUrl = $ormawa->logo;
                        if ($logoUrl && !Str::startsWith($logoUrl, ['http://', 'https://'])) {
                            $logoUrl = asset('storage/' . $logoUrl);
                        }
                    @endphp
                    <div class="p-5 flex flex-col justify-between hover:translate-y-0.5 transition-all">
                        <div>
                            <!-- Header Info -->
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="h-12 w-12 flex-shrink-0 rounded-xl bg-white border-2 border-[#1e1e18] flex items-center justify-center p-1 shadow-[2px_2px_0px_0px_#1e1e18]">
                                    @if($logoUrl)
                                        <img src="{{ $logoUrl }}" alt="{{ $ormawa->name }} Logo" class="h-full w-full object-contain">
                                    @else
                                        <span class="text-md font-extrabold text-slate-500">{{ substr($ormawa->name, 0, 2) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-black font-serif text-[#1e1e18] line-clamp-2">{{ $ormawa->name }}</h4>
                                    <span class="retro-sticker mt-1.5 text-[9px] uppercase tracking-wider bg-rose-100 text-rose-800 border-rose-400">
                                        {{ $ormawa->category }}
                                    </span>
                                </div>
                            </div>

                            <!-- Membership Detail Box -->
                            <div class="mt-5 space-y-3 border-t border-[#1e1e18]/10 pt-4 text-xs font-semibold text-slate-700">
                                <div class="flex items-start gap-1.5">
                                    <i data-lucide="shield-check" class="h-4.5 w-4.5 text-[#1e1e18]/65 mt-0.5 flex-shrink-0"></i>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Jabatan / Peran</span>
                                        <span class="text-xs font-bold text-[#1e1e18] bg-yellow-100 px-2 py-0.5 rounded border border-yellow-400 mt-0.5 inline-block">
                                            {{ $membership->position }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex items-start gap-1.5">
                                    <i data-lucide="calendar" class="h-4.5 w-4.5 text-[#1e1e18]/65 mt-0.5 flex-shrink-0"></i>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Terdaftar Sejak</span>
                                        <span>{{ $membership->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Link -->
                        <div class="mt-6 pt-3 border-t border-[#1e1e18]/15 flex justify-end">
                            <a href="{{ route('ormawa.show', $ormawa->slug) }}" target="_blank" class="retro-btn-secondary px-3 py-1.5 text-[11px] inline-flex items-center gap-1.5 cursor-pointer">
                                <i data-lucide="external-link" class="h-3.5 w-3.5 text-rose-500"></i>
                                <span>Profil Publik</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

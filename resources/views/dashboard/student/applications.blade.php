@extends('layouts.dashboard')

@section('title', 'Pendaftaran Saya')
@section('page-title', 'Pendaftaran Saya')

@section('content')
<div class="space-y-6">
    
    <!-- Welcome info banner -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="relative z-10 max-w-xl">
            <h2 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                <i data-lucide="file-signature" class="h-6 w-6 text-rose-500 animate-float"></i>
                <span>Riwayat Pendaftaran Online</span>
            </h2>
            <p class="mt-2 text-xs font-semibold text-slate-700 leading-relaxed">
                Di bawah ini adalah daftar Ormawa yang telah Anda ajukan pendaftaran online. Anda dapat melihat berkas yang dikirimkan serta memantau status persetujuan dari masing-masing admin Ormawa.
            </p>
        </div>
    </div>

    <!-- Applications List -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        @if($applications->isEmpty())
            <div class="py-16 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-slate-50/50">
                <i data-lucide="inbox" class="mx-auto h-12 w-12 text-[#1e1e18]/45 mb-3"></i>
                <h4 class="text-sm font-black font-serif text-[#1e1e18]">Belum Mengajukan Pendaftaran</h4>
                <p class="text-xs font-semibold text-slate-500 mt-1 mb-4">
                    Anda belum mengajukan pendaftaran online ke organisasi mahasiswa manapun.
                </p>
                <a href="{{ route('ormawa.index') }}" class="retro-btn-primary py-2 px-5 text-xs inline-block cursor-pointer">
                    <i data-lucide="compass" class="h-4 w-4"></i>
                    <span>Cari Ormawa</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 retro-card-grid">
                @foreach($applications as $app)
                    @php
                        $ormawa = $app->ormawa;
                        $logoUrl = $ormawa->logo;
                        if ($logoUrl && !Str::startsWith($logoUrl, ['http://', 'https://'])) {
                            $logoUrl = asset('storage/' . $logoUrl);
                        }
                    @endphp
                    <div class="p-5 flex flex-col justify-between hover:translate-y-0.5 transition-all">
                        <div>
                            <!-- Header with Logo and Status -->
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-12 w-12 flex-shrink-0 rounded-xl bg-white border-2 border-[#1e1e18] flex items-center justify-center p-1 shadow-[2px_2px_0px_0px_#1e1e18]">
                                        @if($logoUrl)
                                            <img src="{{ $logoUrl }}" alt="{{ $ormawa->name }} Logo" class="h-full w-full object-contain">
                                        @else
                                            <span class="text-md font-extrabold text-slate-500">{{ substr($ormawa->name, 0, 2) }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-sm font-black font-serif text-[#1e1e18] truncate" title="{{ $ormawa->name }}">{{ $ormawa->name }}</h4>
                                        <span class="text-[10px] font-extrabold text-slate-400 capitalize">{{ $ormawa->category }}</span>
                                    </div>
                                </div>

                                <div>
                                    @if($app->status === 'pending')
                                        <span class="retro-sticker bg-amber-100 text-amber-800 border-amber-400 text-xxs capitalize">Pending</span>
                                    @elseif($app->status === 'accepted')
                                        <span class="retro-sticker bg-emerald-100 text-emerald-800 border-emerald-400 text-xxs capitalize">Diterima</span>
                                    @else
                                        <span class="retro-sticker bg-rose-100 text-rose-800 border-rose-400 text-xxs capitalize">Ditolak</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Application Details -->
                            <div class="space-y-3 text-xs font-semibold text-slate-700">
                                <div class="flex items-start gap-1.5">
                                    <i data-lucide="calendar" class="h-4 w-4 text-[#1e1e18]/65 flex-shrink-0 mt-0.5"></i>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Tanggal Daftar</span>
                                        <span>{{ $app->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>

                                <div class="flex items-start gap-1.5">
                                    <i data-lucide="file-text" class="h-4 w-4 text-[#1e1e18]/65 flex-shrink-0 mt-0.5"></i>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Berkas Persyaratan</span>
                                        <a href="{{ asset('storage/' . $app->document_path) }}" target="_blank" class="text-rose-500 hover:underline flex items-center gap-1 mt-0.5 font-bold">
                                            <span>Lihat Dokumen Terunggah</span>
                                            <i data-lucide="external-link" class="h-3 w-3"></i>
                                        </a>
                                    </div>
                                </div>

                                @if($app->notes)
                                    <div class="flex items-start gap-1.5">
                                        <i data-lucide="quote" class="h-4 w-4 text-[#1e1e18]/65 flex-shrink-0 mt-0.5"></i>
                                        <div class="w-full">
                                            <span class="block text-[10px] text-slate-400 font-bold uppercase">Catatan / Motivasi</span>
                                            <p class="mt-0.5 text-xs text-slate-650 bg-slate-50 p-2.5 rounded-lg border border-[#1e1e18]/10 italic line-clamp-3" title="{{ $app->notes }}">
                                                {{ $app->notes }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Info -->
                        <div class="mt-4 pt-3 border-t border-[#1e1e18]/15 text-[10px] text-slate-500 font-bold flex items-center justify-between">
                            <span>Status Terakhir:</span>
                            @if($app->status === 'pending')
                                <span class="text-amber-700">Dalam Proses Review</span>
                            @elseif($app->status === 'accepted')
                                <span class="text-emerald-700">Sudah Terdaftar Anggota</span>
                            @else
                                <span class="text-rose-700">Belum Beruntung</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

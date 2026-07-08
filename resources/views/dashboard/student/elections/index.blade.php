@extends('layouts.dashboard')

@section('title', 'E-Voting / Pemilu Mahasiswa')
@section('page-title', 'E-Voting / Pemilu')

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-xl font-black font-serif text-[#1e1e18]">Sistem Pemilihan Umum Mahasiswa</h2>
                <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1.5 leading-relaxed max-w-2xl">
                    Salurkan hak suara Anda untuk menentukan pemimpin organisasi mahasiswa berikutnya secara demokratis, jujur, adil, dan transparan. Satu suara Anda menentukan masa depan Ormawa!
                </p>
            </div>
            <!-- Decorative Badge -->
            <div class="bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18] flex items-center gap-3 self-start md:self-auto flex-shrink-0">
                <div class="h-10 w-10 rounded-xl bg-rose-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                    <i data-lucide="vote" class="h-5 w-5 text-rose-600 animate-float"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-slate-400 font-extrabold uppercase">Sistem Voting</span>
                    <span class="text-sm font-black text-[#1e1e18]">E-Voting Terverifikasi</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Elections Grid -->
    <div class="space-y-4">
        <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
            <i data-lucide="archive" class="h-5 w-5 text-rose-500"></i>
            <span>Daftar Pemilihan Umum</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($elections as $election)
                @php
                    $isVoted = in_array($election->id, $votedElectionIds);
                    $isCompleted = $election->status === 'completed' || $election->end_date->isPast();
                    $isUpcoming = $election->status === 'upcoming' || now()->lt($election->start_date);
                    $isActive = $election->status === 'active' && now()->gt($election->start_date) && now()->lt($election->end_date);
                @endphp

                <div class="retro-card p-6 flex flex-col justify-between min-h-[280px]">
                    <div class="space-y-4">
                        <!-- Sticker Header -->
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-extrabold uppercase tracking-wide text-slate-400">
                                @if($election->ormawa)
                                    {{ $election->ormawa->name }}
                                @else
                                    Pemilu Kampus
                                @endif
                            </span>

                            @if($isCompleted)
                                <span class="retro-sticker text-xxs font-extrabold capitalize retro-sticker-green">
                                    Selesai
                                </span>
                            @elseif($isUpcoming)
                                <span class="retro-sticker text-xxs font-extrabold capitalize retro-sticker-pink">
                                    Mendatang
                                </span>
                            @elseif($isActive)
                                <span class="retro-sticker text-xxs font-extrabold capitalize retro-sticker-yellow animate-pulse">
                                    Aktif
                                </span>
                            @else
                                <span class="retro-sticker text-xxs font-extrabold capitalize">
                                    Tertutup
                                </span>
                            @endif
                        </div>

                        <!-- Title -->
                        <div>
                            <h4 class="text-base font-black font-serif text-[#1e1e18] line-clamp-2 leading-snug">
                                {{ $election->title }}
                            </h4>
                            <p class="text-xs text-slate-500 line-clamp-2 mt-1.5 leading-relaxed">
                                {{ $election->description ?? 'Tidak ada deskripsi tambahan.' }}
                            </p>
                        </div>

                        <!-- Info details -->
                        <div class="space-y-2 pt-2 border-t border-[#1e1e18]/10 text-xs">
                            <div class="flex items-center gap-2 text-slate-600 font-medium">
                                <i data-lucide="users" class="h-4 w-4 text-[#1e1e18]/60 flex-shrink-0"></i>
                                <span>{{ $election->candidates()->count() }} Kandidat Terdaftar</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-600 font-medium">
                                <i data-lucide="calendar" class="h-4 w-4 text-[#1e1e18]/60 flex-shrink-0"></i>
                                <span>
                                    {{ $election->start_date->translatedFormat('d M H:i') }} - {{ $election->end_date->translatedFormat('d M H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="mt-6 pt-4 border-t border-[#1e1e18]/10 flex flex-col">
                        @if($isCompleted)
                            <a href="{{ route('student.elections.show', $election->id) }}" class="retro-btn-secondary w-full text-center py-2 text-xs cursor-pointer bg-emerald-50! hover:bg-emerald-100!">
                                <i data-lucide="bar-chart-2" class="h-4 w-4 text-emerald-600"></i>
                                <span>Lihat Hasil Pemilu</span>
                            </a>
                        @elseif($isUpcoming)
                            <button disabled class="retro-btn-secondary w-full text-center py-2 text-xs opacity-60 cursor-not-allowed">
                                <i data-lucide="clock" class="h-4 w-4"></i>
                                <span>Belum Dimulai</span>
                            </button>
                        @elseif($isActive)
                            @if($isVoted)
                                <a href="{{ route('student.elections.show', $election->id) }}" class="retro-btn-secondary w-full text-center py-2 text-xs cursor-pointer">
                                    <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600"></i>
                                    <span>Sudah Memilih (Detail)</span>
                                </a>
                            @else
                                <a href="{{ route('student.elections.show', $election->id) }}" class="retro-btn-primary w-full text-center py-2 text-xs cursor-pointer">
                                    <i data-lucide="fingerprint" class="h-4 w-4"></i>
                                    <span>Berikan Hak Suara</span>
                                </a>
                            @endif
                        @else
                            <button disabled class="retro-btn-secondary w-full text-center py-2 text-xs opacity-60 cursor-not-allowed">
                                <i data-lucide="lock" class="h-4 w-4"></i>
                                <span>Tutup</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border-2 border-dashed border-[#1e1e18]/30 bg-white py-12 px-4 text-center">
                    <i data-lucide="inbox" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-3 animate-bounce"></i>
                    <h4 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Pemilu</h4>
                    <p class="text-xs font-semibold text-slate-400">Saat ini tidak ada agenda pemilihan umum mahasiswa yang tersedia.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $elections->links() }}
        </div>
    </div>
</div>
@endsection

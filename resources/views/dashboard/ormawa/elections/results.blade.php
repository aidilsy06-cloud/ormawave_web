@extends('layouts.dashboard')

@section('title', 'Hasil Pemilu - ' . $election->title)
@section('page-title', 'Hasil Pemilu')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb / Back button -->
    <div>
        <a href="{{ route('ormawa.elections.index') }}" class="retro-btn-secondary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Kelola Pemilu</span>
        </a>
    </div>

    <!-- Summary Statistics Header Card -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="retro-sticker text-xxs font-extrabold capitalize bg-emerald-100 text-emerald-800 border-emerald-400 mb-2 inline-block">
                    Status: {{ $election->status }}
                </span>
                <h2 class="text-xl font-black font-serif text-[#1e1e18] mt-1">{{ $election->title }}</h2>
                <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1.5 leading-relaxed">
                    Perhitungan suara selesai secara otomatis. Grafik di bawah menampilkan perolehan suara terkini.
                </p>
            </div>
            
            <!-- Total Votes Badge -->
            <div class="bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18] flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-rose-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                    <i data-lucide="archive" class="h-5 w-5 text-rose-600 animate-float"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-slate-400 font-extrabold uppercase">Total Suara Masuk</span>
                    <span class="text-xl font-black text-[#1e1e18]">{{ $totalVotes }} Suara</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Display -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Visual Standings / Progress Bar charts -->
        <div class="lg:col-span-2 rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] space-y-6">
            <div>
                <h3 class="text-lg font-black font-serif text-[#1e1e18]">Statistik Perolehan Suara</h3>
                <p class="text-xs font-semibold text-slate-500 mt-1">Presentase perolehan suara dari total mahasiswa yang memilih.</p>
            </div>

            <div class="space-y-6">
                @php
                    // Colorful backgrounds for neobrutalist styling
                    $colors = ['bg-[#fbcfe8] text-[#831843]', 'bg-[#fef08a] text-[#713f12]', 'bg-[#bfdbfe] text-[#1e3a8a]', 'bg-[#bbf7d0] text-[#14532d]'];
                    $barColors = ['bg-pink-400', 'bg-yellow-400', 'bg-blue-400', 'bg-emerald-400'];
                @endphp
                @forelse($candidates as $index => $candidate)
                    @php
                        $colorClass = $colors[$index % count($colors)];
                        $barColorClass = $barColors[$index % count($barColors)];
                        $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 1) : 0;
                    @endphp
                    <div class="space-y-2">
                        <div class="flex items-center justify-between font-bold text-sm">
                            <div class="flex items-center gap-2">
                                <span class="h-6 w-6 rounded-full border-2 border-[#1e1e18] flex items-center justify-center text-xs {{ $colorClass }}">
                                    {{ $index + 1 }}
                                </span>
                                <span class="font-black text-[#1e1e18]">{{ $candidate->name }}</span>
                            </div>
                            <div class="text-[#1e1e18] font-black">
                                <span>{{ $candidate->votes_count }} Suara</span>
                                <span class="text-xs text-slate-400 font-bold">({{ $percentage }}%)</span>
                            </div>
                        </div>

                        <!-- Neobrutalist Progress Bar -->
                        <div class="h-6 w-full rounded-xl border-2 border-[#1e1e18] bg-slate-50 overflow-hidden shadow-[2px_2px_0px_0px_#1e1e18]">
                            <div class="h-full border-r-2 border-[#1e1e18] {{ $barColorClass }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400">
                        Belum ada kandidat terdaftar untuk pemilu ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Detailed Standings Cards -->
        <div class="rounded-3xl border-2 border-[#1e1e18] bg-slate-50 p-6 shadow-[6px_6px_0px_0px_#1e1e18] space-y-4">
            <h3 class="text-base font-black font-serif text-[#1e1e18]">Rincian Kandidat</h3>
            
            <div class="space-y-4">
                @foreach($candidates as $index => $candidate)
                    @php
                        $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 1) : 0;
                    @endphp
                    <div class="bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[2px_2px_0px_0px_#1e1e18] flex items-center gap-3">
                        <div class="h-12 w-12 rounded-xl overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center flex-shrink-0 shadow-[1px_1px_0px_0px_#1e1e18]">
                            @if($candidate->photo)
                                <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="h-full w-full object-cover">
                            @else
                                <i data-lucide="user" class="h-6 w-6 text-[#1e1e18]/30"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-black text-xs text-[#1e1e18] truncate">{{ $candidate->name }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 mt-0.5">NIM: {{ $candidate->nim ?? '-' }}</p>
                            <span class="inline-block mt-1 bg-slate-100 text-[#1e1e18] border border-[#1e1e18]/10 text-[9px] font-extrabold px-1.5 py-0.5 rounded">
                                {{ $candidate->votes_count }} Suara ({{ $percentage }}%)
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

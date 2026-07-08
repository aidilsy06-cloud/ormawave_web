@extends('layouts.app')

@section('title', 'Galeri Dokumentasi')

@section('content')
<div class="py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header Section -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="retro-sticker-yellow mb-4">
                <i data-lucide="image" class="h-4 w-4 mr-1"></i>
                Lensa Kegiatan
            </span>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl">
                Galeri <span class="retro-highlight">Dokumentasi Ormawa</span>
            </h1>
            <p class="mt-4 text-lg font-medium text-[#2d2d2a]">
                Jelajahi momen-momen seru, prestasi, dan aktivitas dari berbagai Organisasi Mahasiswa Politeknik Negeri Bengkalis.
            </p>
        </div>

        <!-- Filter Bar -->
        <div class="mb-12 retro-card p-6">
            <form action="{{ route('documentations.index') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <!-- Search input -->
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]">
                        <i data-lucide="search" class="h-5 w-5"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full pl-10 text-sm focus:outline-none"
                        placeholder="Cari dokumentasi...">
                </div>

                <!-- Ormawa filter -->
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]">
                        <i data-lucide="building-2" class="h-5 w-5"></i>
                    </div>
                    <select name="ormawa_id"
                        class="block w-full pl-10 text-sm focus:outline-none">
                        <option value="">Semua Ormawa</option>
                        @foreach($ormawas as $o)
                            <option value="{{ $o->id }}" {{ request('ormawa_id') == $o->id ? 'selected' : '' }}>
                                {{ $o->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit and Reset Buttons -->
                <div class="flex gap-3">
                    <button type="submit" class="retro-btn-primary flex-grow text-xs! py-3 justify-center cursor-pointer">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        <span>Terapkan</span>
                    </button>
                    @if(request('search') || request('ormawa_id'))
                        <a href="{{ route('documentations.index') }}" class="retro-btn-secondary text-xs! py-3 justify-center text-center">
                            <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Documentation Grid -->
        @if($documentations->isEmpty())
            <div class="retro-card bg-[#fffbeb] border-dashed! p-12 text-center">
                <div class="inline-flex h-12 w-12 items-center justify-center text-rose-500 mb-4">
                    <i data-lucide="image-off" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-black font-serif text-[#1e1e18]">Tidak Ada Dokumentasi</h3>
                <p class="mt-2 text-[#2d2d2a] font-medium">Silakan ubah pencarian atau filter Anda untuk menampilkan hasil lainnya.</p>
            </div>
        @else
            <div x-data="{ 
                modalOpen: false, 
                imageUrl: '', 
                title: '', 
                desc: '', 
                ormawa: '', 
                date: '',
                openModal(url, title, desc, ormawa, date) {
                    this.imageUrl = url;
                    this.title = title;
                    this.desc = desc;
                    this.ormawa = ormawa;
                    this.date = date;
                    this.modalOpen = true;
                }
            }">
                <div class="retro-card-grid grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($documentations as $doc)
                        @php
                            $imgUrl = $doc->image_path;
                            if (!Str::startsWith($imgUrl, ['http://', 'https://'])) {
                                $imgUrl = asset('storage/' . $imgUrl);
                            }
                        @endphp
                        <div class="group relative overflow-hidden cursor-pointer p-3 flex flex-col justify-between"
                            @click="openModal('{{ $imgUrl }}', '{{ addslashes($doc->title) }}', '{{ addslashes($doc->description) }}', '{{ addslashes($doc->ormawa->name) }}', '{{ $doc->created_at->translatedFormat('d M Y') }}')">
                            
                            <!-- Image Container -->
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-white border-2 border-[#1e1e18] flex-shrink-0">
                                <img src="{{ $imgUrl }}" alt="{{ $doc->title }}"
                                    class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-white via-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-500 bg-white border border-[#1e1e18] px-2 py-1 rounded shadow-[1px_1px_0px_0px_#1e1e18]">
                                        <i data-lucide="zoom-in" class="h-3.5 w-3.5"></i>
                                        Perbesar
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="mt-3 px-1 flex-grow flex flex-col justify-between">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-rose-500">{{ $doc->ormawa->name }}</span>
                                    <h3 class="mt-1 text-base font-black font-serif text-[#1e1e18] line-clamp-1 group-hover:text-rose-500 transition-colors leading-snug">{{ $doc->title }}</h3>
                                </div>
                                <p class="mt-1.5 text-xs text-[#2d2d2a]/80 font-medium line-clamp-2 leading-relaxed">{{ $doc->description ?? 'Tidak ada deskripsi.' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Glassmorphic Lightbox Modal -->
                <div x-show="modalOpen" x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/70 backdrop-blur-sm"
                    x-transition:enter="transition ease-out duration-350"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-250"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                    
                    <div class="relative max-w-4xl w-full retro-card bg-white p-0 overflow-hidden flex flex-col md:flex-row shadow-[8px_8px_0px_0px_#1e1e18]"
                        @click.away="modalOpen = false">
                        
                        <!-- Close button -->
                        <button @click="modalOpen = false" class="absolute top-4 right-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#1e1e18] border-2 border-[#1e1e18] hover:bg-rose-100 transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer">
                            <i data-lucide="x" class="h-5 w-5"></i>
                        </button>

                        <!-- Left Side: Image -->
                        <div class="md:w-3/5 bg-white border-r-2 border-[#1e1e18] flex items-center justify-center aspect-video md:aspect-auto">
                            <img :src="imageUrl" :alt="title" class="max-h-[70vh] w-full object-contain">
                        </div>

                        <!-- Right Side: Details -->
                        <div class="md:w-2/5 p-6 md:p-8 flex flex-col justify-between bg-[#fffbeb]">
                            <div>
                                <span class="retro-sticker-yellow" x-text="ormawa"></span>
                                <h2 class="mt-4 text-2xl font-black font-serif text-[#1e1e18] leading-tight" x-text="title"></h2>
                                <p class="mt-4 text-sm text-[#2d2d2a] font-medium leading-relaxed overflow-y-auto max-h-[25vh]" x-text="desc || 'Tidak ada deskripsi.'"></p>
                            </div>
                            <div class="mt-6 pt-6 border-t border-[#1e1e18]/10 flex items-center justify-between text-xs font-bold text-[#2d2d2a]/60">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="calendar" class="h-4 w-4 text-rose-500"></i>
                                    <span x-text="date"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $documentations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

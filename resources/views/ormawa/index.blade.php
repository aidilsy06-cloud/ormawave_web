@extends('layouts.app')

@section('title', 'Daftar Organisasi Mahasiswa')

@section('content')
<section class="py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h1 class="text-3xl sm:text-4xl font-serif font-black text-[#1e1e18]">Direktori Ormawa Polbeng</h1>
            <p class="mt-3 text-lg text-slate-700">Temukan Himpunan Mahasiswa Jurusan, Unit Kegiatan Mahasiswa (UKM), dan Lembaga Eksekutif di Politeknik Negeri Bengkalis.</p>
        </div>

        <!-- Filters Form -->
        <form action="{{ route('ormawa.index') }}" method="GET" class="mb-10 space-y-4 md:space-y-0 md:flex md:items-center md:gap-4 retro-card p-6">
            <!-- Search bar -->
            <div class="relative flex-grow">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                    <i data-lucide="search" class="h-5 w-5"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 pl-10 pr-4 text-[#1e1e18] placeholder-slate-400 focus:border-rose-500 focus:outline-none text-sm"
                       placeholder="Cari nama ormawa atau deskripsi...">
            </div>

            <!-- Category Filter -->
            <div class="min-w-[180px]">
                <select name="category" onchange="this.form.submit()"
                        class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-[#1e1e18] focus:border-rose-500 focus:outline-none text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full md:w-auto retro-btn-primary py-2.5 px-6 text-sm">
                Filter
            </button>
            
            <!-- Clear Filter link -->
            @if (request()->anyFilled(['search', 'category']))
                <a href="{{ route('ormawa.index') }}" class="retro-btn-secondary py-2.5 px-6 text-sm block text-center md:inline-flex">
                    Reset
                </a>
            @endif
        </form>

        <!-- Ormawa Grid -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 retro-card-grid">
            @forelse ($ormawas as $ormawa)
                <div class="group flex flex-col p-6">
                    <div class="flex items-center gap-4 mb-5">
                        <!-- Logo -->
                        <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-xl bg-white border-2 border-[#1e1e18] flex items-center justify-center p-1 relative shadow-[2px_2px_0px_0px_#1e1e18]">
                            @if ($ormawa->logo)
                                <img src="{{ Str::startsWith($ormawa->logo, ['http://', 'https://']) ? $ormawa->logo : asset('storage/' . $ormawa->logo) }}" alt="{{ $ormawa->name }} Logo" class="h-full w-full object-contain">
                            @else
                                <span class="text-xl font-bold text-slate-500">{{ substr($ormawa->name, 0, 2) }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="retro-sticker mb-1">
                                {{ $ormawa->category }}
                            </span>
                            <h2 class="text-lg font-bold text-[#1e1e18] group-hover:text-rose-600 transition line-clamp-1 font-serif">
                                <a href="{{ route('ormawa.show', $ormawa->slug) }}">{{ $ormawa->name }}</a>
                            </h2>
                        </div>
                    </div>
                    
                    <p class="text-sm text-slate-700 line-clamp-3 mb-6 flex-grow">
                        {{ $ormawa->description }}
                    </p>
                    
                    <!-- Footer of card -->
                    <div class="border-t border-[#1e1e18]/10 pt-4 flex items-center justify-between mt-auto">
                        <span class="text-xs font-semibold text-slate-650">
                            {{ $ormawa->members_count ?? $ormawa->members()->count() }} Anggota
                        </span>
                        
                        <a href="{{ route('ormawa.show', $ormawa->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 group-hover:text-rose-700 transition">
                            <span>Detail Profil</span>
                            <i data-lucide="chevron-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 rounded-2xl border-2 border-dashed border-[#1e1e18] bg-white">
                    <i data-lucide="alert-circle" class="mx-auto h-12 w-12 text-slate-400 mb-4"></i>
                    <h3 class="text-lg font-bold text-[#1e1e18]">Tidak ada Ormawa ditemukan</h3>
                    <p class="text-slate-650 mt-1">Coba gunakan kata kunci pencarian atau kategori filter lainnya.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $ormawas->links() }}
        </div>

    </div>
</section>
@endsection

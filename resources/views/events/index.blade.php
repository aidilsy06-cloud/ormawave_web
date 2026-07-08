@extends('layouts.app')

@section('title', 'Jadwal Event Ormawa')

@section('content')
<section class="py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h1 class="text-4xl font-extrabold sm:text-5xl tracking-tight">
                Jadwal & Agenda <span class="retro-highlight">Event</span>
            </h1>
            <p class="mt-4 text-lg font-medium text-[#2d2d2a]">
                Temukan seminar, workshop, kompetisi olahraga/seni, dan berbagai kegiatan kemahasiswaan menarik di Polbeng.
            </p>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('events.index') }}" method="GET" class="mb-12 grid gap-4 sm:grid-cols-2 md:grid-cols-4 retro-card p-6">
            <!-- Search -->
            <div class="relative sm:col-span-2 md:col-span-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]">
                    <i data-lucide="search" class="h-5 w-5"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="block w-full pl-10 text-sm focus:outline-none"
                       placeholder="Cari kata kunci event...">
            </div>

            <!-- Status Filter -->
            <div>
                <select name="status" onchange="this.form.submit()"
                        class="block w-full text-sm focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Mendatang (Upcoming)</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung (Ongoing)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                </select>
            </div>

            <!-- Ormawa Filter -->
            <div>
                <select name="ormawa_id" onchange="this.form.submit()"
                        class="block w-full text-sm focus:outline-none">
                    <option value="">Semua Penyelenggara</option>
                    @foreach ($ormawas as $o)
                        <option value="{{ $o->id }}" {{ request('ormawa_id') == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-3">
                <button type="submit" class="retro-btn-primary py-2! text-xs! w-full cursor-pointer justify-center">
                    Filter
                </button>
                @if (request()->anyFilled(['search', 'status', 'ormawa_id']))
                    <a href="{{ route('events.index') }}" class="retro-btn-secondary py-2! text-xs! text-center w-full justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Events Grid -->
        <div class="retro-card-grid grid gap-8 md:grid-cols-3">
            @forelse ($events as $event)
                <div class="group flex flex-col overflow-hidden">
                    <!-- Banner -->
                    <div class="aspect-video w-full overflow-hidden bg-white relative rounded-t-[1.3rem] border-b-2 border-[#1e1e18]">
                        @if ($event->image)
                            <img src="{{ Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="h-full w-full bg-[#fbfbf6] flex items-center justify-center">
                                <i data-lucide="calendar" class="h-10 w-10 text-rose-500/40"></i>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        @if ($event->status === 'upcoming')
                            <span class="retro-sticker-green absolute top-3 left-3">Mendatang</span>
                        @elseif ($event->status === 'ongoing')
                            <span class="retro-sticker-yellow absolute top-3 left-3">Berlangsung</span>
                        @else
                            <span class="retro-sticker absolute top-3 left-3 bg-[#e2e8f0]! text-[#475569]! border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">Selesai</span>
                        @endif
                    </div>

                    <!-- Body -->
                    <div class="flex flex-1 flex-col p-6">
                        <span class="text-xs text-[#2d2d2a] font-bold uppercase tracking-wider mb-2">{{ $event->ormawa->name }}</span>
                        
                        <h2 class="text-xl font-black font-serif text-[#1e1e18] mb-3 leading-snug">
                            <a href="{{ route('events.show', $event->slug) }}" class="hover:text-rose-500 transition duration-250">{{ $event->title }}</a>
                        </h2>
                        
                        <p class="text-sm text-[#2d2d2a]/80 font-medium line-clamp-2 mb-4 flex-grow leading-relaxed">
                            {{ strip_tags($event->description) }}
                        </p>
                        
                        <!-- Event Info -->
                        <div class="border-t border-[#1e1e18]/10 pt-4 space-y-2 text-xs font-semibold text-[#2d2d2a]">
                            <div class="flex items-center gap-2">
                                <i data-lucide="calendar" class="h-4 w-4 text-rose-500"></i>
                                <span>{{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 text-blue-500"></i>
                                <span class="truncate">{{ $event->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 retro-card bg-[#fffbeb]!">
                    <i data-lucide="calendar-x" class="mx-auto h-12 w-12 text-[#1e1e18] mb-4"></i>
                    <h3 class="text-xl font-black font-serif text-[#1e1e18]">Tidak ada event ditemukan</h3>
                    <p class="text-[#2d2d2a] font-medium mt-2">Coba sesuaikan pilihan filter atau gunakan kata kunci lain.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $events->links() }}
        </div>

    </div>
</section>
@endsection

@extends('layouts.dashboard')

@section('title', 'Dokumentasi Galeri')
@section('page-title', 'Galeri Dokumentasi')

@section('content')
<div class="space-y-6" x-data="{ addModalOpen: false }">
    <!-- Header / Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black font-serif text-[#1e1e18]">Unggahan Dokumentasi Kegiatan</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Total terunggah: {{ $documentations->total() }} foto dokumentasi kegiatan.</p>
        </div>
        <button @click="addModalOpen = true" class="retro-btn-primary py-2.5 px-4 text-sm cursor-pointer">
            <i data-lucide="upload" class="h-4 w-4"></i>
            <span>Unggah Foto Baru</span>
        </button>
    </div>

    <!-- Gallery Grid list -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        @if($documentations->isEmpty())
            <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-[#fffbeb]/50">
                <i data-lucide="image-off" class="mx-auto h-12 w-12 text-[#1e1e18]/60 mb-3"></i>
                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Dokumentasi</h3>
                <p class="text-xs font-semibold text-[#2d2d2a]/70">Unggah dokumentasi foto kegiatan pertama Anda untuk ditampilkan di galeri publik.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 retro-card-grid">
                @foreach($documentations as $doc)
                    @php
                        $imgUrl = $doc->image_path;
                        if (!Str::startsWith($imgUrl, ['http://', 'https://'])) {
                            $imgUrl = asset('storage/' . $imgUrl);
                        }
                    @endphp
                    <div class="group relative overflow-hidden p-3 transition-all flex flex-col justify-between hover:translate-y-0.5">
                        <!-- Image Container -->
                        <div class="relative aspect-video overflow-hidden rounded-xl bg-white border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18] mb-3">
                            <img src="{{ $imgUrl }}" alt="{{ $doc->title }}"
                                class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-[#1e1e18]/80 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center p-2">
                                <form action="{{ route('ormawa.documentations.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto dokumentasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="retro-btn-primary py-1.5! px-3! text-xs! cursor-pointer bg-[#fff1f2] border-2 border-[#1e1e18] text-rose-700 font-extrabold shadow-[2px_2px_0px_0px_#1e1e18]">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        <span>Hapus Foto</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="mt-1 px-1 flex-grow flex flex-col justify-between">
                            <div>
                                <h4 class="text-sm font-black font-serif text-[#1e1e18] line-clamp-1">{{ $doc->title }}</h4>
                                <p class="text-xs font-semibold text-[#2d2d2a]/80 mt-1 line-clamp-2">{{ $doc->description ?? 'Tidak ada deskripsi.' }}</p>
                            </div>
                            @if($doc->event)
                                <div class="mt-2.5 flex items-center gap-1 text-xxs font-extrabold text-rose-500 bg-white/60 border border-[#1e1e18]/15 px-2 py-0.5 rounded-lg w-fit">
                                    <i data-lucide="calendar" class="h-3 w-3"></i>
                                    <span class="truncate text-xxs">Event: {{ $doc->event->title }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $documentations->links() }}
            </div>
        @endif
    </div>

    <!-- UPLOAD MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="image" class="h-5 w-5 text-rose-500"></i>
                    <span>Unggah Dokumentasi Foto</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('ormawa.documentations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Judul Dokumentasi</label>
                    <input type="text" name="title" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Pembukaan Seminar Nasional">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Asosiasi dengan Event (Opsional)</label>
                    <select name="event_id" class="block w-full text-sm focus:outline-none">
                        <option value="">-- Tidak Dikaitkan Dengan Event --</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi / Keterangan Foto</label>
                    <textarea name="description" rows="3" class="block w-full text-sm focus:outline-none" placeholder="Deskripsikan foto kegiatan ini secara singkat..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Berkas Foto</label>
                    <input type="file" name="image" required accept="image/*" class="block w-full focus:outline-none text-sm">
                    <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Ukuran maks: 4MB. Rekomendasi rasio: 16:9 / lanskap.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Unggah Foto</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

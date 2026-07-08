@extends('layouts.dashboard')

@section('title', 'Kelola Event')
@section('page-title', 'Kelola Event')

@section('content')
<div class="space-y-6" x-data="{ 
    addModalOpen: false, 
    editModalOpen: false,
    editData: {
        id: '',
        title: '',
        description: '',
        location: '',
        start_date: '',
        end_date: '',
        status: '',
        image_url: ''
    },
    openEdit(event) {
        this.editData.id = event.id;
        this.editData.title = event.title;
        this.editData.description = event.description || '';
        this.editData.location = event.location;
        // Format dates to fit datetime-local inputs (YYYY-MM-DDTHH:MM)
        this.editData.start_date = event.start_date.substring(0, 16).replace(' ', 'T');
        this.editData.end_date = event.end_date.substring(0, 16).replace(' ', 'T');
        this.editData.status = event.status;
        this.editData.image_url = event.image ? (event.image.startsWith('http') ? event.image : '/storage/' + event.image) : '';
        this.editModalOpen = true;
    }
}">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black font-serif text-[#1e1e18]">Agenda Kegiatan & Event</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Total terdaftar: {{ $events->total() }} event direncanakan.</p>
        </div>
        <button @click="addModalOpen = true" class="retro-btn-primary py-2.5 px-4 text-sm cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Buat Event Baru</span>
        </button>
    </div>

    <!-- Event List table -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Banner</th>
                        <th class="py-3 px-4">Judul Event</th>
                        <th class="py-3 px-4">Waktu Pelaksanaan</th>
                        <th class="py-3 px-4">Lokasi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($events as $event)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Image -->
                            <td class="py-4 px-4">
                                <div class="h-10 w-16 rounded-xl overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                                    @if($event->image)
                                        <img src="{{ Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image) }}" 
                                             alt="{{ $event->title }}" class="h-full w-full object-cover">
                                    @else
                                        <i data-lucide="calendar" class="h-5 w-5 text-[#1e1e18]/40"></i>
                                    @endif
                                </div>
                            </td>
                            <!-- Title -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18] text-base max-w-xs truncate">{{ $event->title }}</div>
                                <div class="text-xs text-[#2d2d2a]/60 line-clamp-1 mt-0.5">{{ Str::limit($event->description, 60) }}</div>
                            </td>
                            <!-- Time -->
                            <td class="py-4 px-4">
                                <div class="text-sm font-bold text-[#1e1e18]">{{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB</div>
                                <div class="text-xs text-[#2d2d2a]/60 mt-0.5">s/d {{ $event->end_date->translatedFormat('d M Y, H:i') }} WIB</div>
                            </td>
                            <!-- Location -->
                            <td class="py-4 px-4 text-[#2d2d2a]/80">
                                <span class="flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="h-4 w-4 text-[#1e1e18]/60 flex-shrink-0"></i>
                                    <span>{{ $event->location }}</span>
                                </span>
                            </td>
                            <!-- Status -->
                            <td class="py-4 px-4">
                                <span class="retro-sticker text-xxs font-extrabold capitalize
                                    @if($event->status === 'upcoming')
                                        retro-sticker-pink
                                    @elseif($event->status === 'ongoing')
                                        retro-sticker-yellow
                                    @else
                                        retro-sticker-green
                                    @endif">
                                    {{ $event->status }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Kelola Kehadiran -->
                                    <a href="{{ route('ormawa.events.presence', $event->id) }}" 
                                       class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#fffbeb] text-[#1e1e18] hover:bg-[#fff2cc] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer"
                                       title="Kelola Kode Kehadiran">
                                        <i data-lucide="key" class="h-4 w-4"></i>
                                    </a>

                                    <!-- Daftar Peserta -->
                                    <a href="{{ route('ormawa.events.participants', $event->id) }}" 
                                       class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#e8f5e9] text-[#2e7d32] hover:bg-[#c8e6c9] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer"
                                       title="Daftar Peserta & Presensi">
                                        <i data-lucide="users" class="h-4 w-4"></i>
                                    </a>

                                    <!-- Edit Trigger -->
                                    <button @click="openEdit({{ json_encode($event) }})" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#fbfbf6] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </button>

                                    <!-- Delete Trigger -->
                                    <form action="{{ route('ormawa.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini? Semua data pendaftaran event oleh mahasiswa akan ikut terhapus secara permanen.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#fff1f2] text-rose-600 hover:bg-rose-50 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="calendar-days" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Event</h3>
                                <span class="text-xs font-semibold">Belum ada agenda event dibuat. Silakan tambah agenda baru.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $events->links() }}
        </div>
    </div>

    <!-- ADD EVENT MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="calendar" class="h-5 w-5 text-rose-500"></i>
                    <span>Buat Event Baru</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('ormawa.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Judul Event</label>
                        <input type="text" name="title" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Workshop Programming Dasar">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Status Kegiatan</label>
                        <select name="status" required class="block w-full text-sm focus:outline-none">
                            <option value="upcoming">Upcoming (Akan Datang)</option>
                            <option value="ongoing">Ongoing (Sedang Berjalan)</option>
                            <option value="completed">Completed (Selesai)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Lokasi Pelaksanaan</label>
                    <input type="text" name="location" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Aula Gedung Utama / Google Meet">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Mulai</label>
                        <input type="datetime-local" name="start_date" required class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Selesai</label>
                        <input type="datetime-local" name="end_date" required class="block w-full text-sm focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi Lengkap</label>
                    <textarea name="description" rows="4" class="block w-full text-sm focus:outline-none" placeholder="Jelaskan mengenai agenda acara, persyaratan pendaftaran, jadwal, dll..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Banner / Pamflet Event</label>
                    <input type="file" name="image" accept="image/*" class="block w-full focus:outline-none text-sm">
                    <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Ukuran maks: 2MB. Format: PNG, JPG, JPEG.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Buat Event</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT EVENT MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="edit-3" class="h-5 w-5 text-rose-500"></i>
                    <span>Edit Agenda Event</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/events/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Judul Event</label>
                        <input type="text" name="title" required x-model="editData.title" class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Status Kegiatan</label>
                        <select name="status" required x-model="editData.status" class="block w-full text-sm focus:outline-none">
                            <option value="upcoming">Upcoming (Akan Datang)</option>
                            <option value="ongoing">Ongoing (Sedang Berjalan)</option>
                            <option value="completed">Completed (Selesai)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Lokasi Pelaksanaan</label>
                    <input type="text" name="location" required x-model="editData.location" class="block w-full text-sm focus:outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Mulai</label>
                        <input type="datetime-local" name="start_date" required x-model="editData.start_date" class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Selesai</label>
                        <input type="datetime-local" name="end_date" required x-model="editData.end_date" class="block w-full text-sm focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi Lengkap</label>
                    <textarea name="description" rows="4" x-model="editData.description" class="block w-full text-sm focus:outline-none"></textarea>
                </div>

                <div class="flex items-center gap-4 py-2">
                    <div x-show="editData.image_url" class="h-12 w-20 rounded-lg overflow-hidden bg-white border-2 border-[#1e1e18] flex-shrink-0 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                        <img :src="editData.image_url" class="h-full w-full object-cover">
                    </div>
                    <div class="flex-grow">
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Banner Pamflet Baru (Opsional)</label>
                        <input type="file" name="image" accept="image/*" class="block w-full focus:outline-none text-sm">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Perbarui Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

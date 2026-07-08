@extends('layouts.dashboard')

@section('title', 'Kelola Pemilu / E-Voting')
@section('page-title', 'Kelola Pemilu')

@section('content')
<div class="space-y-6" x-data="{ 
    addModalOpen: false, 
    editModalOpen: false,
    editData: {
        id: '',
        title: '',
        description: '',
        start_date: '',
        end_date: '',
        status: ''
    },
    openEdit(election) {
        this.editData.id = election.id;
        this.editData.title = election.title;
        this.editData.description = election.description || '';
        this.editData.start_date = election.start_date.substring(0, 16).replace(' ', 'T');
        this.editData.end_date = election.end_date.substring(0, 16).replace(' ', 'T');
        this.editData.status = election.status;
        this.editModalOpen = true;
    }
}">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black font-serif text-[#1e1e18]">Pemilihan Umum & E-Voting</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Total terdaftar: {{ $elections->total() }} pemilihan umum dikonfigurasi.</p>
        </div>
        <button @click="addModalOpen = true" class="retro-btn-primary py-2.5 px-4 text-sm cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Buat Pemilu Baru</span>
        </button>
    </div>

    <!-- Elections List Table -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Nama Pemilu</th>
                        <th class="py-3 px-4">Masa Pemilihan</th>
                        <th class="py-3 px-4">Jumlah Kandidat</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($elections as $election)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Title -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18] text-base max-w-xs truncate">{{ $election->title }}</div>
                                <div class="text-xs text-[#2d2d2a]/60 line-clamp-1 mt-0.5">{{ Str::limit($election->description, 60) }}</div>
                            </td>
                            <!-- Time -->
                            <td class="py-4 px-4">
                                <div class="text-sm font-bold text-[#1e1e18]">{{ $election->start_date->translatedFormat('d M Y, H:i') }} WIB</div>
                                <div class="text-xs text-[#2d2d2a]/60 mt-0.5">s/d {{ $election->end_date->translatedFormat('d M Y, H:i') }} WIB</div>
                            </td>
                            <!-- Candidates Count -->
                            <td class="py-4 px-4 text-[#2d2d2a]/80">
                                <span class="flex items-center gap-1.5">
                                    <i data-lucide="users" class="h-4 w-4 text-[#1e1e18]/60 flex-shrink-0"></i>
                                    <span>{{ $election->candidates()->count() }} Kandidat</span>
                                </span>
                            </td>
                            <!-- Status -->
                            <td class="py-4 px-4">
                                <span class="retro-sticker text-xxs font-extrabold capitalize
                                    @if($election->status === 'upcoming')
                                        retro-sticker-pink
                                    @elseif($election->status === 'active')
                                        retro-sticker-yellow
                                    @else
                                        retro-sticker-green
                                    @endif">
                                    {{ $election->status === 'active' ? 'Aktif' : ($election->status === 'upcoming' ? 'Mendatang' : 'Selesai') }}
                                </span>
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Kelola Kandidat -->
                                    <a href="{{ route('ormawa.elections.candidates', $election->id) }}" 
                                       class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#fffbeb] text-[#1e1e18] hover:bg-[#fff2cc] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer"
                                       title="Kelola Kandidat">
                                        <i data-lucide="user-plus" class="h-4 w-4"></i>
                                    </a>

                                    <!-- Hasil Pemilu -->
                                    <a href="{{ route('ormawa.elections.results', $election->id) }}" 
                                       class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#e0f2fe] text-[#0369a1] hover:bg-[#bae6fd] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer"
                                       title="Hasil Pemilu & Statistik">
                                        <i data-lucide="bar-chart-3" class="h-4 w-4"></i>
                                    </a>

                                    <!-- Edit Trigger -->
                                    <button @click="openEdit({{ json_encode($election) }})" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#fbfbf6] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer" title="Edit Pemilu">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </button>

                                    <!-- Delete Trigger -->
                                    <form action="{{ route('ormawa.elections.destroy', $election->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Pemilu ini? Semua data kandidat dan perolehan suara akan ikut terhapus secara permanen.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#fff1f2] text-rose-600 hover:bg-rose-50 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer" title="Hapus Pemilu">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="archive" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Pemilu</h3>
                                <span class="text-xs font-semibold">Belum ada agenda pemilihan umum dibuat. Silakan tambah agenda baru.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $elections->links() }}
        </div>
    </div>

    <!-- ADD ELECTION MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="vote" class="h-5 w-5 text-rose-500"></i>
                    <span>Buat Pemilu Baru</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('ormawa.elections.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Pemilu</label>
                        <input type="text" name="title" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Pemilihan Ketua HIMA TI 2026/2027">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Status Awal</label>
                        <select name="status" required class="block w-full text-sm focus:outline-none">
                            <option value="upcoming">Upcoming (Mendatang)</option>
                            <option value="active">Active (Aktif / Mulai Pemilihan)</option>
                            <option value="completed">Completed (Selesai)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Mulai Pemilihan</label>
                        <input type="datetime-local" name="start_date" required class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Selesai Pemilihan</label>
                        <input type="datetime-local" name="end_date" required class="block w-full text-sm focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi Singkat / Ketentuan</label>
                    <textarea name="description" rows="4" class="block w-full text-sm focus:outline-none" placeholder="Tuliskan peraturan pemilu, siapa saja yang berhak menyalurkan hak suaranya, dll..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Buat Pemilu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT ELECTION MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="edit-3" class="h-5 w-5 text-rose-500"></i>
                    <span>Edit Data Pemilu</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/elections/' + editData.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Pemilu</label>
                        <input type="text" name="title" required x-model="editData.title" class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Status Pemilu</label>
                        <select name="status" required x-model="editData.status" class="block w-full text-sm focus:outline-none">
                            <option value="upcoming">Upcoming (Mendatang)</option>
                            <option value="active">Active (Aktif / Mulai Pemilihan)</option>
                            <option value="completed">Completed (Selesai)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Mulai Pemilihan</label>
                        <input type="datetime-local" name="start_date" required x-model="editData.start_date" class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Waktu Selesai Pemilihan</label>
                        <input type="datetime-local" name="end_date" required x-model="editData.end_date" class="block w-full text-sm focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi Singkat / Ketentuan</label>
                    <textarea name="description" rows="4" x-model="editData.description" class="block w-full text-sm focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Perbarui Pemilu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

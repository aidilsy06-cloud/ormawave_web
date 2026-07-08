@extends('layouts.dashboard')

@section('title', 'Kelola Kandidat - ' . $election->title)
@section('page-title', 'Kelola Kandidat')

@section('content')
<div class="space-y-6" x-data="{ 
    addModalOpen: false, 
    editModalOpen: false,
    editData: {
        id: '',
        name: '',
        nim: '',
        vision: '',
        mission: '',
        program_work: '',
        photo_url: ''
    },
    openEdit(candidate) {
        this.editData.id = candidate.id;
        this.editData.name = candidate.name;
        this.editData.nim = candidate.nim || '';
        this.editData.vision = candidate.vision || '';
        this.editData.mission = candidate.mission || '';
        this.editData.program_work = candidate.program_work || '';
        this.editData.photo_url = candidate.photo ? '/storage/' + candidate.photo : '';
        this.editModalOpen = true;
    }
}">
    <!-- Breadcrumb / Back button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('ormawa.elections.index') }}" class="retro-btn-secondary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Daftar Pemilu</span>
        </a>
        
        <button @click="addModalOpen = true" class="retro-btn-primary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Tambah Kandidat</span>
        </button>
    </div>

    <!-- Election Detail Summary -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div>
            <span class="retro-sticker text-xxs font-extrabold capitalize bg-rose-100 text-rose-800 border-rose-400 mb-2 inline-block">
                Pemilu: {{ $election->status }}
            </span>
            <h2 class="text-xl font-black font-serif text-[#1e1e18] mt-1">{{ $election->title }}</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1.5">
                Masa Pemilihan: {{ $election->start_date->translatedFormat('d M Y, H:i') }} - {{ $election->end_date->translatedFormat('d M Y, H:i') }} WIB
            </p>
        </div>
    </div>

    <!-- Candidates Grid -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <h3 class="text-lg font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
            <i data-lucide="users" class="h-6 w-6 text-rose-500"></i>
            <span>Daftar Calon / Kandidat</span>
        </h3>

        @if($candidates->isEmpty())
            <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-slate-50/50">
                <i data-lucide="users-2" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Kandidat</h3>
                <span class="text-xs font-semibold">Kandidat pemilu belum didaftarkan. Silakan klik tombol "Tambah Kandidat" di atas.</span>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 retro-card-grid">
                @foreach($candidates as $candidate)
                    <div class="p-5 flex flex-col justify-between hover:translate-y-0.5 transition-all">
                        <div>
                            <!-- Photo and Name Header -->
                            <div class="flex items-center gap-4 border-b border-[#1e1e18]/10 pb-4 mb-4">
                                <div class="h-16 w-16 flex-shrink-0 rounded-2xl overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                                    @if($candidate->photo)
                                        <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center bg-rose-50">
                                            <i data-lucide="user" class="h-8 w-8 text-[#1e1e18]/30"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-black font-serif text-base text-[#1e1e18] leading-tight">{{ $candidate->name }}</h4>
                                    @if($candidate->nim)
                                        <p class="text-xs font-bold text-slate-400 mt-1">NIM: {{ $candidate->nim }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Visi, Misi, Proker details -->
                            <div class="space-y-3 text-xs font-semibold text-slate-700">
                                @if($candidate->vision)
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Visi</span>
                                        <p class="mt-0.5 line-clamp-2 text-[#1e1e18]">{{ $candidate->vision }}</p>
                                    </div>
                                @endif
                                
                                @if($candidate->mission)
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Misi</span>
                                        <p class="mt-0.5 line-clamp-2 text-[#1e1e18]">{{ $candidate->mission }}</p>
                                    </div>
                                @endif

                                @if($candidate->program_work)
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Program Kerja Unggulan</span>
                                        <p class="mt-0.5 line-clamp-2 text-[#1e1e18]">{{ $candidate->program_work }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer actions -->
                        <div class="mt-6 pt-3 border-t border-[#1e1e18]/15 flex items-center justify-end gap-2">
                            <!-- Edit button -->
                            <button @click="openEdit({{ json_encode($candidate) }})" class="retro-btn-secondary px-3 py-1.5 text-xxs flex items-center gap-1 cursor-pointer">
                                <i data-lucide="edit-3" class="h-3 w-3"></i>
                                <span>Edit</span>
                            </button>

                            <!-- Delete form -->
                            <form action="{{ route('ormawa.elections.candidates.destroy', ['election' => $election->id, 'candidate' => $candidate->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kandidat ini dari daftar pemilu?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="retro-btn-secondary px-3 py-1.5 text-xxs bg-[#fff1f2] text-rose-700 border-rose-300 hover:bg-rose-50 flex items-center gap-1 cursor-pointer">
                                    <i data-lucide="trash-2" class="h-3 w-3"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ADD CANDIDATE MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="user-plus" class="h-5 w-5 text-rose-500"></i>
                    <span>Tambah Kandidat</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('ormawa.elections.candidates.store', $election->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Lengkap Calon</label>
                        <input type="text" name="name" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Ahmad Fauzi">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" name="nim" class="block w-full text-sm focus:outline-none" placeholder="e.g. 3103211002">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Foto Calon</label>
                    <input type="file" name="photo" accept="image/*" class="block w-full focus:outline-none text-sm">
                    <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Ukuran maks: 2MB. Format: PNG, JPG, JPEG.</p>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Visi Calon</label>
                    <textarea name="vision" rows="3" class="block w-full text-sm focus:outline-none" placeholder="Tuliskan visi besar kandidat..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Misi Calon</label>
                    <textarea name="mission" rows="4" class="block w-full text-sm focus:outline-none" placeholder="Tuliskan poin-poin misi kandidat..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Program Kerja Unggulan</label>
                    <textarea name="program_work" rows="3" class="block w-full text-sm focus:outline-none" placeholder="Tuliskan gagasan program kerja yang diunggulkan..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Tambah Calon</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT CANDIDATE MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="edit-3" class="h-5 w-5 text-rose-500"></i>
                    <span>Edit Data Kandidat</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/elections/' + {{ $election->id }} + '/candidates/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Calon</label>
                        <input type="text" name="name" required x-model="editData.name" class="block w-full text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" name="nim" x-model="editData.nim" class="block w-full text-sm focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-4 py-2">
                    <template x-if="editData.photo_url">
                        <div class="h-12 w-12 rounded-xl overflow-hidden bg-white border-2 border-[#1e1e18] flex-shrink-0 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                            <img :src="editData.photo_url" class="h-full w-full object-cover">
                        </div>
                    </template>
                    <div class="flex-grow">
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Foto Calon Baru (Opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="block w-full focus:outline-none text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Visi Calon</label>
                    <textarea name="vision" rows="3" x-model="editData.vision" class="block w-full text-sm focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Misi Calon</label>
                    <textarea name="mission" rows="4" x-model="editData.mission" class="block w-full text-sm focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Program Kerja Unggulan</label>
                    <textarea name="program_work" rows="3" x-model="editData.program_work" class="block w-full text-sm focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

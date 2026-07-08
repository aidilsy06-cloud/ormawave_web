@extends('layouts.dashboard')

@section('title', 'Kelola Ormawa')
@section('page-title', 'Kelola Ormawa')

@section('content')
<div class="space-y-6" x-data="{ 
    addModalOpen: false, 
    editModalOpen: false,
    editData: {
        id: '',
        name: '',
        category: '',
        description: '',
        vision: '',
        mission: '',
        instagram: '',
        facebook: '',
        website: '',
        logo_url: ''
    },
    openEdit(ormawa) {
        this.editData.id = ormawa.id;
        this.editData.name = ormawa.name;
        this.editData.category = ormawa.category;
        this.editData.description = ormawa.description || '';
        this.editData.vision = ormawa.vision || '';
        this.editData.mission = ormawa.mission || '';
        this.editData.instagram = ormawa.instagram || '';
        this.editData.facebook = ormawa.facebook || '';
        this.editData.website = ormawa.website || '';
        this.editData.logo_url = ormawa.logo ? (ormawa.logo.startsWith('http') ? ormawa.logo : '/storage/' + ormawa.logo) : '';
        this.editModalOpen = true;
    }
}">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black font-serif text-[#1e1e18]">Organisasi Mahasiswa</h2>
            <p class="text-sm text-[#2d2d2a]/80 font-semibold">Total terdaftar: {{ $ormawas->total() }} Ormawa di Kampus Polbeng.</p>
        </div>
        <button @click="addModalOpen = true" class="retro-btn-primary cursor-pointer text-sm">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Tambah Ormawa</span>
        </button>
    </div>

    <!-- Table list -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Logo</th>
                        <th class="py-3 px-4">Nama Ormawa</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Kontak / Sosial</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($ormawas as $ormawa)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Logo -->
                            <td class="py-4 px-4">
                                <div class="h-12 w-12 rounded-xl overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                                    @if($ormawa->logo)
                                        <img src="{{ Str::startsWith($ormawa->logo, ['http://', 'https://']) ? $ormawa->logo : asset('storage/' . $ormawa->logo) }}" 
                                             alt="{{ $ormawa->name }}" class="h-full w-full object-cover">
                                    @else
                                        <i data-lucide="building-2" class="h-6 w-6 text-[#1e1e18]/45"></i>
                                    @endif
                                </div>
                            </td>
                            <!-- Name -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18] text-base">{{ $ormawa->name }}</div>
                                <div class="text-xs text-[#2d2d2a]/60 font-bold line-clamp-1 mt-0.5">{{ Str::limit($ormawa->description, 60) }}</div>
                            </td>
                            <!-- Category -->
                            <td class="py-4 px-4">
                                <span class="retro-sticker text-xxs font-extrabold uppercase
                                    @if($ormawa->category === 'BEM') 
                                        retro-sticker-pink
                                    @elseif($ormawa->category === 'Himpunan')
                                        retro-sticker-yellow
                                    @else
                                        retro-sticker-green
                                    @endif">
                                    {{ $ormawa->category }}
                                </span>
                            </td>
                            <!-- Social / Links -->
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    @if($ormawa->instagram)
                                        <a href="https://instagram.com/{{ $ormawa->instagram }}" target="_blank" class="h-8 w-8 rounded-lg bg-white border-2 border-[#1e1e18] flex items-center justify-center text-[#1e1e18] hover:bg-[#fff1f2] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer" title="Instagram">
                                            <i data-lucide="instagram" class="h-4 w-4 text-rose-500"></i>
                                        </a>
                                    @endif
                                    @if($ormawa->facebook)
                                        <a href="{{ $ormawa->facebook }}" target="_blank" class="h-8 w-8 rounded-lg bg-white border-2 border-[#1e1e18] flex items-center justify-center text-[#1e1e18] hover:bg-[#f0f9ff] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer" title="Facebook">
                                            <i data-lucide="facebook" class="h-4 w-4 text-sky-600"></i>
                                        </a>
                                    @endif
                                    @if($ormawa->website)
                                        <a href="{{ $ormawa->website }}" target="_blank" class="h-8 w-8 rounded-lg bg-white border-2 border-[#1e1e18] flex items-center justify-center text-[#1e1e18] hover:bg-[#f7fee7] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer" title="Website">
                                            <i data-lucide="globe" class="h-4 w-4 text-lime-650"></i>
                                        </a>
                                    @endif
                                    @if(!$ormawa->instagram && !$ormawa->facebook && !$ormawa->website)
                                        <span class="text-xs text-[#2d2d2a]/40 font-bold">-</span>
                                    @endif
                                </div>
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit Trigger -->
                                    <button @click="openEdit({{ json_encode($ormawa) }})" class="h-9 w-9 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#f0f9ff] hover:translate-y-[-1px] flex items-center justify-center transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </button>

                                    <!-- Delete Trigger -->
                                    <form action="{{ route('admin.ormawas.destroy', $ormawa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Ormawa ini? Semua data anggota, event, dan galeri yang terkait juga akan dihapus secara permanen.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-9 w-9 rounded-lg border-2 border-[#1e1e18] bg-white text-rose-650 hover:bg-[#fff1f2] hover:translate-y-[-1px] flex items-center justify-center transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#2d2d2a]/50">
                                <i data-lucide="building" class="mx-auto h-8 w-8 text-[#1e1e18]/30 mb-2"></i>
                                <span class="font-bold">Belum ada data Ormawa. Silakan tambah data baru.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $ormawas->links() }}
        </div>
    </div>

    <!-- ADD MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/40 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18] pb-4 mb-6">
                <h3 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="plus" class="h-5 w-5 text-rose-500"></i>
                    <span>Tambah Ormawa Baru</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500 cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.ormawas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Nama Ormawa</label>
                        <input type="text" name="name" required class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none" placeholder="e.g. Himpunan Mahasiswa Teknik Informatika">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Kategori</label>
                        <select name="category" required class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                            <option value="BEM">BEM</option>
                            <option value="Himpunan">Himpunan</option>
                            <option value="UKM">UKM</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="Jelaskan secara singkat mengenai organisasi ini..."></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Visi</label>
                        <textarea name="vision" rows="3" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="Visi organisasi..."></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Misi</label>
                        <textarea name="mission" rows="3" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="Misi organisasi (gunakan baris baru untuk setiap butir)..."></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Instagram (Username)</label>
                        <input type="text" name="instagram" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="e.g. himati.polbeng">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Facebook (URL)</label>
                        <input type="url" name="facebook" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="e.g. https://facebook.com/himati">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Website Utama</label>
                        <input type="url" name="website" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="e.g. https://himati.polbeng.ac.id">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Logo Organisasi</label>
                    <input type="file" name="logo" accept="image/*" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2 px-3 text-sm text-[#2d2d2a]/60 focus:outline-none">
                    <p class="text-xxs text-[#2d2d2a]/60 mt-1 font-bold">Format: JPG, PNG, GIF. Maks: 2MB.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary cursor-pointer py-2 px-4 text-sm">Batal</button>
                    <button type="submit" class="retro-btn-primary cursor-pointer py-2 px-4 text-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/40 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18] pb-4 mb-6">
                <h3 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="edit-3" class="h-5 w-5 text-rose-500"></i>
                    <span>Edit Ormawa</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500 cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/admin/ormawas/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Nama Ormawa</label>
                        <input type="text" name="name" required x-model="editData.name" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Kategori</label>
                        <select name="category" required x-model="editData.category" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                            <option value="BEM">BEM</option>
                            <option value="Himpunan">Himpunan</option>
                            <option value="UKM">UKM</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" x-model="editData.description" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Visi</label>
                        <textarea name="vision" rows="3" x-model="editData.vision" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Misi</label>
                        <textarea name="mission" rows="3" x-model="editData.mission" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none"></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Instagram (Username)</label>
                        <input type="text" name="instagram" x-model="editData.instagram" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Facebook (URL)</label>
                        <input type="url" name="facebook" x-model="editData.facebook" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Website Utama</label>
                        <input type="url" name="website" x-model="editData.website" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-4 py-2">
                    <div x-show="editData.logo_url" class="h-16 w-16 rounded-xl overflow-hidden bg-white border-2 border-[#1e1e18] flex-shrink-0 flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                        <img :src="editData.logo_url" class="h-full w-full object-cover">
                    </div>
                    <div class="flex-grow">
                        <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Logo Baru (Opsional)</label>
                        <input type="file" name="logo" accept="image/*" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2 px-3 text-sm text-[#2d2d2a]/60 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary cursor-pointer py-2 px-4 text-sm">Batal</button>
                    <button type="submit" class="retro-btn-primary cursor-pointer py-2 px-4 text-sm">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

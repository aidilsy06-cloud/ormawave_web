@extends('layouts.dashboard')

@section('title', 'Kelola BPH & Anggota')
@section('page-title', 'BPH & Anggota')

@section('content')
<div class="space-y-6" x-data="{ 
    addModalOpen: false, 
    editModalOpen: false,
    editData: {
        id: '',
        name: '',
        position: '',
        is_bph: '0',
        avatar_url: ''
    },
    openEdit(member) {
        this.editData.id = member.id;
        this.editData.name = member.name;
        this.editData.position = member.position;
        this.editData.is_bph = String(member.is_bph);
        this.editData.avatar_url = member.avatar ? (member.avatar.startsWith('http') ? member.avatar : '/storage/' + member.avatar) : '';
        this.editModalOpen = true;
    }
}">
    <!-- Header/Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black font-serif text-[#1e1e18]">Struktur Kepengurusan</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Total terdaftar: {{ $members->total() }} anggota (termasuk BPH).</p>
        </div>
        <button @click="addModalOpen = true" class="retro-btn-primary py-2.5 px-4 text-sm cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Tambah Anggota</span>
        </button>
    </div>

    <!-- Member Grid/List -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Foto</th>
                        <th class="py-3 px-4">Nama Lengkap</th>
                        <th class="py-3 px-4">Jabatan</th>
                        <th class="py-3 px-4">Tingkat Pengurus</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($members as $member)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Avatar -->
                            <td class="py-4 px-4">
                                <div class="h-10 w-10 rounded-full overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                                    @if($member->avatar)
                                        <img src="{{ Str::startsWith($member->avatar, ['http://', 'https://']) ? $member->avatar : asset('storage/' . $member->avatar) }}" 
                                             alt="{{ $member->name }}" class="h-full w-full object-cover">
                                    @else
                                        <i data-lucide="user" class="h-5 w-5 text-[#1e1e18]/60"></i>
                                    @endif
                                </div>
                            </td>
                            <!-- Name -->
                            <td class="py-4 px-4 font-black text-[#1e1e18] text-base">
                                {{ $member->name }}
                            </td>
                            <!-- Position -->
                            <td class="py-4 px-4 text-[#2d2d2a]/80">{{ $member->position }}</td>
                            <!-- BPH or Regular -->
                            <td class="py-4 px-4">
                                @if($member->is_bph)
                                    <span class="retro-sticker retro-sticker-pink text-xxs font-extrabold uppercase">
                                        Badan Pengurus Harian
                                    </span>
                                @else
                                    <span class="retro-sticker retro-sticker-yellow text-xxs font-extrabold uppercase">
                                        Anggota Biasa
                                    </span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit Trigger -->
                                    <button @click="openEdit({{ json_encode($member) }})" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#fffbeb] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </button>

                                    <!-- Delete Trigger -->
                                    <form action="{{ route('ormawa.members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengurus/anggota ini?');" class="inline">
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
                            <td colspan="5" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="users-2" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Anggota</h3>
                                <span class="text-xs font-semibold">Belum ada data kepengurusan. Silakan tambah data baru.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $members->links() }}
        </div>
    </div>

    <!-- ADD MEMBER MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="plus" class="h-5 w-5 text-rose-500"></i>
                    <span>Tambah Anggota Baru</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('ormawa.members.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required class="block w-full text-sm focus:outline-none" placeholder="Nama Mahasiswa">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Jabatan / Posisi</label>
                    <input type="text" name="position" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Ketua Umum / Sekretaris / Anggota Bidang Humas">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tingkat Kepengurusan</label>
                    <select name="is_bph" required class="block w-full text-sm focus:outline-none">
                        <option value="0">Anggota Biasa</option>
                        <option value="1">Badan Pengurus Harian (BPH)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Foto Profil (Avatar)</label>
                    <input type="file" name="avatar" accept="image/*" class="block w-full focus:outline-none text-sm">
                    <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Ukuran maks: 1MB. Format: PNG, JPG, JPEG.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MEMBER MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="edit-3" class="h-5 w-5 text-rose-500"></i>
                    <span>Edit Anggota</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/members/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required x-model="editData.name" class="block w-full text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Jabatan / Posisi</label>
                    <input type="text" name="position" required x-model="editData.position" class="block w-full text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tingkat Kepengurusan</label>
                    <select name="is_bph" required x-model="editData.is_bph" class="block w-full text-sm focus:outline-none">
                        <option value="0">Anggota Biasa</option>
                        <option value="1">Badan Pengurus Harian (BPH)</option>
                    </select>
                </div>

                <div class="flex items-center gap-4 py-2">
                    <div x-show="editData.avatar_url" class="h-14 w-14 rounded-full overflow-hidden bg-white border-2 border-[#1e1e18] flex-shrink-0 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                        <img :src="editData.avatar_url" class="h-full w-full object-cover">
                    </div>
                    <div class="flex-grow">
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Foto Profil Baru (Opsional)</label>
                        <input type="file" name="avatar" accept="image/*" class="block w-full focus:outline-none text-sm">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

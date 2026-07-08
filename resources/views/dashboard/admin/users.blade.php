@extends('layouts.dashboard')

@section('title', 'Kelola User & Role')
@section('page-title', 'Kelola User & Role')

@section('content')
<div class="space-y-6" x-data="{ 
    editModalOpen: false,
    userData: {
        id: '',
        name: '',
        email: '',
        nim: '',
        role: '',
        ormawa_id: ''
    },
    openEdit(user) {
        this.userData.id = user.id;
        this.userData.name = user.name;
        this.userData.email = user.email;
        this.userData.nim = user.nim || '-';
        this.userData.role = user.role;
        this.userData.ormawa_id = user.ormawa_id || '';
        this.editModalOpen = true;
    }
}">
    <!-- Top Action / Search Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black font-serif text-[#1e1e18]">Kelola Akun & Hak Akses</h2>
            <p class="text-sm text-[#2d2d2a]/80 font-semibold">Total terdaftar: {{ $users->total() }} akun pengguna.</p>
        </div>

        <form action="{{ route('admin.users') }}" method="GET" class="flex gap-2 max-w-md w-full">
            <div class="relative flex-grow">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#1e1e18]/50">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 pl-9 pr-4 text-sm text-[#1e1e18] placeholder-[#1e1e18]/40 focus:border-rose-500 focus:outline-none focus:ring-0"
                    placeholder="Cari berdasarkan nama, email, nim...">
            </div>
            <button type="submit" class="retro-btn-primary cursor-pointer py-2 px-4 text-sm flex items-center gap-1">
                <span>Cari</span>
            </button>
            @if(request('search'))
                <a href="{{ route('admin.users') }}" class="rounded-xl border-2 border-[#1e1e18] bg-white px-3 py-2.5 text-sm font-semibold text-[#1e1e18] hover:bg-[#fff1f2] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] flex items-center justify-center cursor-pointer">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Table list -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Nama / NIM</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Hak Akses (Role)</th>
                        <th class="py-3 px-4">Asosiasi Ormawa</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Name / NIM -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18] text-base">{{ $user->name }}</div>
                                <div class="text-xs text-[#2d2d2a]/60 font-mono font-bold mt-0.5">NIM: {{ $user->nim ?? '-' }}</div>
                            </td>
                            <!-- Email -->
                            <td class="py-4 px-4 text-[#2d2d2a]/80 font-bold">{{ $user->email }}</td>
                            <!-- Role Badge -->
                            <td class="py-4 px-4">
                                <span class="retro-sticker text-xxs font-extrabold uppercase
                                    @if($user->role === 'super_admin') 
                                        retro-sticker-pink
                                    @elseif($user->role === 'ormawa_admin')
                                        retro-sticker-yellow
                                    @else
                                        retro-sticker-green
                                    @endif">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>
                            </td>
                            <!-- Ormawa association -->
                            <td class="py-4 px-4 text-sm font-bold">
                                @if($user->role === 'ormawa_admin')
                                    <span class="text-rose-650 font-extrabold">{{ $user->ormawa ? $user->ormawa->name : 'Tidak terasosiasi' }}</span>
                                @elseif($user->role === 'super_admin')
                                    <span class="text-[#2d2d2a]/40 font-bold italic">Akses Global</span>
                                @else
                                    <span class="text-[#2d2d2a]/40 font-bold italic">Mahasiswa</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <button @click="openEdit({{ json_encode($user) }})" class="inline-flex items-center gap-1.5 rounded-lg border-2 border-[#1e1e18] bg-white hover:bg-[#f0f9ff] hover:translate-y-[-1px] px-3 py-1.5 text-xs font-black text-[#1e1e18] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer">
                                    <i data-lucide="shield-alert" class="h-3.5 w-3.5 text-rose-500"></i>
                                    <span>Ubah Akses</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#2d2d2a]/50">
                                <i data-lucide="users-2" class="mx-auto h-8 w-8 text-[#1e1e18]/30 mb-2"></i>
                                <span class="font-bold">Tidak ada user yang cocok dengan kriteria pencarian.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>

    <!-- ROLE CHANGE MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/40 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18] pb-4 mb-6">
                <h3 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="shield-check" class="h-5 w-5 text-rose-500"></i>
                    <span>Ubah Hak Akses & Asosiasi</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500 cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/admin/users/' + userData.id + '/role'" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase mb-1">Nama Pengguna</label>
                    <div class="rounded-xl border-2 border-[#1e1e18] bg-[#fbfbf6] py-2.5 px-3 text-sm text-[#1e1e18] font-bold" x-text="userData.name"></div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase mb-1">NIM / Email</label>
                    <div class="rounded-xl border-2 border-[#1e1e18] bg-[#fbfbf6] py-2.5 px-3 text-xs text-[#2d2d2a]/70 font-mono font-bold flex justify-between">
                        <span x-text="'NIM: ' + userData.nim"></span>
                        <span x-text="userData.email"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Hak Akses (Role)</label>
                    <select name="role" required x-model="userData.role" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                        <option value="student">Student (Mahasiswa)</option>
                        <option value="ormawa_admin">Ormawa Admin (Pengurus Ormawa)</option>
                        <option value="mpm">MPM (Majelis Permusyawaratan Mahasiswa)</option>
                        <option value="super_admin">Super Admin (Administrator Pusat)</option>
                    </select>
                </div>

                <!-- Ormawa Dropdown - Only show if role is ormawa_admin -->
                <div x-show="userData.role === 'ormawa_admin'" x-transition class="space-y-1.5">
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Asosiasi Organisasi</label>
                    <select name="ormawa_id" :required="userData.role === 'ormawa_admin'" x-model="userData.ormawa_id" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none">
                        <option value="">-- Pilih Organisasi Mahasiswa --</option>
                        @foreach($ormawas as $ormawa)
                            <option value="{{ $ormawa->id }}">{{ $ormawa->name }} ({{ $ormawa->category }})</option>
                        @endforeach
                    </select>
                    <p class="text-xxs text-[#2d2d2a]/75 leading-relaxed mt-1 font-semibold">
                        <span class="font-extrabold text-rose-600">Penting:</span> Pengguna yang ditunjuk sebagai Ormawa Admin hanya dapat mengelola informasi, pengurus, event, dan galeri untuk organisasi tersebut.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary cursor-pointer py-2 px-4 text-sm">Batal</button>
                    <button type="submit" class="retro-btn-primary cursor-pointer py-2 px-4 text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard Super Admin')

@section('content')
<div class="space-y-8">
    <!-- Welcome section -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 md:p-8 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="absolute top-0 right-0 h-64 w-64 -translate-y-12 translate-x-12 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="relative z-10 max-w-xl">
            <h2 class="text-2xl font-black font-serif text-[#1e1e18] sm:text-3xl">Selamat datang kembali, Admin! <span class="animate-bounce inline-block">☀️</span></h2>
            <p class="mt-2 text-[#2d2d2a]/80 font-semibold text-sm">
                Gunakan panel ini untuk mengelola organisasi mahasiswa (Ormawa), meninjau anggota, memantau akun pengguna, dan mengatur hak akses (role) di Pusat Ormawa Polbeng.
            </p>
        </div>
    </div>

    <!-- Stats grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <!-- Ormawa Stats -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fff1f2] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Total Ormawa</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['ormawas'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="building-2" class="h-6 w-6 text-rose-500"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-rose-600 font-extrabold">
                <a href="{{ route('admin.ormawas') }}" class="hover:underline flex items-center gap-1">
                    <span>Kelola Ormawa</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Student Stats -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#f0f9ff] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Mahasiswa Terdaftar</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['students'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="users" class="h-6 w-6 text-sky-500"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-sky-600 font-extrabold">
                <a href="{{ route('admin.users') }}" class="hover:underline flex items-center gap-1">
                    <span>Lihat Mahasiswa</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Admin Stats -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#f7fee7] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Admin Ormawa</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['admins'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="shield-check" class="h-6 w-6 text-lime-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-lime-700 font-extrabold">
                <a href="{{ route('admin.users') }}?search=ormawa_admin" class="hover:underline flex items-center gap-1">
                    <span>Atur Akses Admin</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Dual Layout Section -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Ormawa List Panel -->
        <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] lg:col-span-1">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4">
                <h3 class="text-base font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="building" class="h-5 w-5 text-rose-500"></i>
                    <span>Daftar Ormawa</span>
                </h3>
                <a href="{{ route('admin.ormawas') }}" class="text-xs font-extrabold text-rose-500 hover:underline">Kelola</a>
            </div>
            <div class="mt-4 divide-y divide-[#1e1e18]/10 font-bold">
                @foreach($ormawas as $ormawa)
                    <div class="flex items-center gap-3 py-3">
                        <div class="h-10 w-10 flex-shrink-0 rounded-lg overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                            @if($ormawa->logo)
                                <img src="{{ Str::startsWith($ormawa->logo, ['http://', 'https://']) ? $ormawa->logo : asset('storage/' . $ormawa->logo) }}" 
                                     alt="{{ $ormawa->name }}" class="h-full w-full object-cover">
                            @else
                                <i data-lucide="building-2" class="h-5 w-5 text-[#1e1e18]/45"></i>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-[#1e1e18] truncate">{{ $ormawa->name }}</p>
                            <span class="retro-sticker text-xxs font-extrabold uppercase mt-1">{{ $ormawa->category }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Registrations / Users -->
        <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] lg:col-span-2">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4">
                <h3 class="text-base font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="user-plus" class="h-5 w-5 text-rose-500"></i>
                    <span>Pendaftaran Akun Terbaru</span>
                </h3>
                <a href="{{ route('admin.users') }}" class="text-xs font-extrabold text-rose-500 hover:underline">Semua User</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                    <thead>
                        <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                            <th class="py-3 px-4">Nama / NIM</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Role</th>
                            <th class="py-3 px-4 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                        @forelse($recentUsers as $u)
                            <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                                <td class="py-3.5 px-4">
                                    <div class="font-black text-[#1e1e18]">{{ $u->name }}</div>
                                    <div class="text-xs text-[#2d2d2a]/60 font-mono font-bold">{{ $u->nim ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-[#2d2d2a]/80">{{ $u->email }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="retro-sticker text-xxs font-extrabold uppercase
                                        @if($u->role === 'super_admin') 
                                            retro-sticker-pink
                                        @elseif($u->role === 'ormawa_admin')
                                            retro-sticker-yellow
                                        @else
                                            retro-sticker-green
                                        @endif">
                                        {{ str_replace('_', ' ', $u->role) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right text-[#2d2d2a]/60 text-xs font-mono font-bold">
                                    {{ $u->created_at->translatedFormat('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-[#2d2d2a]/60">Belum ada user yang mendaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

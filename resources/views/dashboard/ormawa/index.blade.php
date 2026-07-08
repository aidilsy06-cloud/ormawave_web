@extends('layouts.dashboard')

@section('title', 'Profil Ormawa')
@section('page-title', 'Profil Ormawa')

@section('content')
<div class="space-y-8">
    <!-- Header Block -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 md:p-8 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="absolute top-0 right-0 h-64 w-64 -translate-y-12 translate-x-12 rounded-full bg-indigo-500/10 blur-3xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-6">
            <div class="h-20 w-20 rounded-2xl overflow-hidden bg-white border-2 border-[#1e1e18] shadow-[3px_3px_0px_0px_#1e1e18] flex items-center justify-center flex-shrink-0">
                @if($ormawa->logo)
                    <img src="{{ Str::startsWith($ormawa->logo, ['http://', 'https://']) ? $ormawa->logo : asset('storage/' . $ormawa->logo) }}" 
                         alt="{{ $ormawa->name }}" class="h-full w-full object-cover">
                @else
                    <i data-lucide="building-2" class="h-10 w-10 text-[#1e1e18]/40"></i>
                @endif
            </div>
            <div>
                <span class="retro-sticker retro-sticker-yellow text-xxs font-extrabold uppercase">
                    {{ $ormawa->category }}
                </span>
                <h2 class="text-2xl font-black font-serif text-[#1e1e18] mt-2 flex items-center gap-2">
                    Halo Admin Hebat! <span class="animate-bounce">👋🚀</span> {{ $ormawa->name }}
                </h2>
                <p class="text-sm font-semibold text-[#2d2d2a]/80 mt-1 max-w-2xl">
                    Selamat datang di ruang kelola organisasi. Kamu login sebagai Pengurus (Ormawa Admin). Mari tebarkan info kegiatan yang seru dan keceriaan bagi sahabat mahasiswa Polbeng! 😊☀️
                </p>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <!-- Members Count -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fff1f2] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Anggota Terdaftar</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['members'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="users-2" class="h-6 w-6 text-rose-500"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-rose-600 font-extrabold">
                <a href="{{ route('ormawa.members') }}" class="hover:underline flex items-center gap-1">
                    <span>Kelola BPH & Anggota</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Events Count -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#f0f9ff] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Total Event</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['events'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="calendar" class="h-6 w-6 text-sky-500"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-sky-600 font-extrabold">
                <a href="{{ route('ormawa.events') }}" class="hover:underline flex items-center gap-1">
                    <span>Kelola Agenda Event</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Documentation Photos Count -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#f7fee7] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Dokumentasi Foto</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['photos'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="image" class="h-6 w-6 text-lime-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-lime-700 font-extrabold">
                <a href="{{ route('ormawa.documentations') }}" class="hover:underline flex items-center gap-1">
                    <span>Unggah Dokumentasi</span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Dual columns: Profile Settings & Info Display -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Edit Profile Form -->
        <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] lg:col-span-2">
            <h3 class="text-lg font-black font-serif text-[#1e1e18] border-b-2 border-[#1e1e18]/15 pb-3 mb-6 flex items-center gap-2">
                <i data-lucide="settings" class="h-6 w-6 text-rose-500"></i>
                <span>Pengaturan Profil Organisasi</span>
            </h3>

            <form action="{{ route('ormawa.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Short Description -->
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="4" class="block w-full text-sm focus:outline-none" 
                        placeholder="Tulis ringkasan mengenai profil organisasi mahasiswa Anda...">{{ old('description', $ormawa->description) }}</textarea>
                </div>

                <!-- Vision & Mission -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Visi Organisasi</label>
                        <textarea name="vision" rows="4" class="block w-full text-sm focus:outline-none" 
                            placeholder="Visi organisasi...">{{ old('vision', $ormawa->vision) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Misi Organisasi</label>
                        <textarea name="mission" rows="4" class="block w-full text-sm focus:outline-none" 
                            placeholder="Misi organisasi (pisahkan dengan baris baru)...">{{ old('mission', $ormawa->mission) }}</textarea>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 font-bold text-xs">
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Instagram (Username)</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3 text-[#1e1e18]/50 text-sm font-extrabold">@</span>
                            <input type="text" name="instagram" value="{{ old('instagram', $ormawa->instagram) }}"
                                class="block w-full pl-8 focus:outline-none text-sm font-bold" 
                                placeholder="username">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Facebook (URL)</label>
                        <input type="url" name="facebook" value="{{ old('facebook', $ormawa->facebook) }}"
                            class="block w-full focus:outline-none text-sm font-bold" 
                            placeholder="https://facebook.com/page">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Website Utama</label>
                        <input type="url" name="website" value="{{ old('website', $ormawa->website) }}"
                            class="block w-full focus:outline-none text-sm font-bold" 
                            placeholder="https://myormawa.com">
                    </div>
                </div>

                <!-- Logo Upload -->
                <div>
                    <label class="block text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-2">Perbarui Logo Organisasi</label>
                    <div class="flex items-center gap-4">
                       <div class="h-16 w-16 rounded-xl overflow-hidden bg-[#fffbeb] border-2 border-[#1e1e18] flex items-center justify-center flex-shrink-0 shadow-[2px_2px_0px_0px_#1e1e18]">
                            @if($ormawa->logo)
                                <img src="{{ Str::startsWith($ormawa->logo, ['http://', 'https://']) ? $ormawa->logo : asset('storage/' . $ormawa->logo) }}" 
                                     class="h-full w-full object-cover">
                            @else
                                <i data-lucide="image" class="h-6 w-6 text-[#1e1e18]/45"></i>
                            @endif
                        </div>
                        <div class="flex-grow">
                            <input type="file" name="logo" accept="image/*" class="block w-full focus:outline-none">
                            <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Ukuran maks: 2MB. Format: PNG, JPG, JPEG.</p>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="pt-4 border-t-2 border-[#1e1e18]/15 flex justify-end">
                    <button type="submit" class="retro-btn-primary cursor-pointer">
                        <i data-lucide="save" class="h-5 w-5"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick View Side Panel -->
        <div class="space-y-6 lg:col-span-1">
            <!-- Recent Events -->
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
                <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-3 mb-4">
                    <h4 class="text-sm font-black font-serif text-[#1e1e18] flex items-center gap-2">
                        <i data-lucide="calendar" class="h-5 w-5 text-rose-500"></i>
                        <span>Event Terbaru</span>
                    </h4>
                    <a href="{{ route('ormawa.events') }}" class="text-xxs font-extrabold text-rose-500 hover:underline">Kelola</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentEvents as $ev)
                        <div class="rounded-2xl border-2 border-[#1e1e18] bg-[#fffbeb] p-3 shadow-[2px_2px_0px_0px_#1e1e18]">
                            <div class="flex justify-between items-start gap-1">
                                <span class="retro-sticker text-xxs font-extrabold capitalize {{ $ev->status === 'open' ? 'retro-sticker-green' : 'retro-sticker-pink' }}">
                                    {{ $ev->status }}
                                </span>
                                <span class="text-xxs text-[#2d2d2a]/60 font-bold font-mono">{{ $ev->start_date->translatedFormat('d M Y') }}</span>
                            </div>
                            <h5 class="text-xs font-bold text-[#1e1e18] mt-2.5 line-clamp-1 hover:underline">
                                <a href="{{ route('events.show', $ev->slug) }}" target="_blank">{{ $ev->title }}</a>
                            </h5>
                            <p class="text-xxs text-[#2d2d2a]/70 font-bold mt-1 line-clamp-1">
                                <i data-lucide="map-pin" class="inline h-3.5 w-3.5 text-[#1e1e18]/60 mr-0.5"></i>{{ $ev->location }}
                            </p>
                        </div>
                    @empty
                        <p class="text-xs font-bold text-[#2d2d2a]/60 text-center py-2">Belum ada agenda event.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Members -->
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
                <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-3 mb-4">
                    <h4 class="text-sm font-black font-serif text-[#1e1e18] flex items-center gap-2">
                        <i data-lucide="users" class="h-5 w-5 text-rose-500"></i>
                        <span>Anggota Terbaru</span>
                    </h4>
                    <a href="{{ route('ormawa.members') }}" class="text-xxs font-extrabold text-rose-500 hover:underline">Kelola</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentMembers as $mem)
                        <div class="flex items-center gap-2.5 bg-[#fffbeb] p-2.5 rounded-2xl border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                            <div class="h-8 w-8 rounded-full bg-white border-2 border-[#1e1e18] overflow-hidden flex-shrink-0 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                                @if($mem->avatar)
                                    <img src="{{ Str::startsWith($mem->avatar, ['http://', 'https://']) ? $mem->avatar : asset('storage/' . $mem->avatar) }}" 
                                         class="h-full w-full object-cover">
                                @else
                                    <i data-lucide="user" class="h-4.5 w-4.5 text-[#1e1e18]/60"></i>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <h5 class="text-xs font-bold text-[#1e1e18] truncate">{{ $mem->name }}</h5>
                                <p class="text-xxs text-[#2d2d2a]/70 font-semibold truncate">{{ $mem->position }}</p>
                            </div>
                            <span class="retro-sticker text-xxs font-extrabold {{ $mem->is_bph ? 'retro-sticker-pink' : 'retro-sticker-yellow' }}">
                                {{ $mem->is_bph ? 'BPH' : 'Anggota' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs font-bold text-[#2d2d2a]/60 text-center py-2">Belum ada anggota terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

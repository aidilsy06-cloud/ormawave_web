@extends('layouts.dashboard')

@section('title', 'Pendaftaran Anggota')
@section('page-title', 'Pendaftaran Anggota')

@section('content')
<div class="space-y-8">
    
    <!-- Header info banner -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#e0f2fe] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="relative z-10 max-w-xl">
            <h2 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                <i data-lucide="megaphone" class="h-6 w-6 text-sky-600 animate-float"></i>
                <span>Kelola Rekrutmen Anggota</span>
            </h2>
            <p class="mt-2 text-xs font-semibold text-slate-700 leading-relaxed">
                Di sini Anda dapat membuka atau menutup pendaftaran anggota baru secara online, menulis deskripsi persyaratan rekrutmen, serta mengelola berkas pendaftaran mahasiswa yang masuk. Mahasiswa yang disetujui akan otomatis terdaftar sebagai anggota.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Settings Panel -->
        <div class="lg:col-span-1">
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
                <h3 class="text-md font-serif font-black text-[#1e1e18] mb-4 flex items-center gap-1.5">
                    <i data-lucide="settings" class="h-5 w-5 text-indigo-500"></i>
                    <span>Pengaturan Pendaftaran</span>
                </h3>

                <form action="{{ route('ormawa.recruitment.settings') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="recruitment_open" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Pendaftaran</label>
                        <select name="recruitment_open" id="recruitment_open" class="retro-input w-full p-2.5 font-bold text-sm">
                            <option value="0" {{ !$ormawa->recruitment_open ? 'selected' : '' }}>Ditutup</option>
                            <option value="1" {{ $ormawa->recruitment_open ? 'selected' : '' }}>Dibuka secara Online</option>
                        </select>
                    </div>

                    <div>
                        <label for="recruitment_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Persyaratan & Deskripsi</label>
                        <textarea name="recruitment_description" id="recruitment_description" rows="6" class="retro-input w-full p-3 font-semibold text-xs" placeholder="Tuliskan syarat pendaftaran, berkas apa saja yang wajib dikumpulkan, kontak person, dan lain-lain...">{{ $ormawa->recruitment_description }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="retro-btn-primary w-full py-2.5 text-xs cursor-pointer">
                            <i data-lucide="save" class="h-4 w-4"></i>
                            <span>Simpan Pengaturan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Applicants List -->
        <div class="lg:col-span-2">
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
                <h3 class="text-md font-serif font-black text-[#1e1e18] mb-6 flex items-center gap-1.5">
                    <i data-lucide="users" class="h-5 w-5 text-rose-500"></i>
                    <span>Daftar Pendaftar ({{ $applications->total() }})</span>
                </h3>

                @if($applications->isEmpty())
                    <div class="py-16 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-slate-50/50">
                        <i data-lucide="folder-open" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                        <h4 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Pendaftar</h4>
                        <p class="text-xs font-semibold text-slate-500 mt-1">
                            Belum ada mahasiswa yang mengajukan pendaftaran online ke ormawa ini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto border-2 border-[#1e1e18] rounded-2xl">
                        <table class="min-w-full divide-y border-collapse text-left text-xs">
                            <thead class="bg-slate-50 font-bold uppercase text-slate-700">
                                <tr>
                                    <th class="px-4 py-3 border-b-2 border-r-2 border-[#1e1e18]">Mahasiswa</th>
                                    <th class="px-4 py-3 border-b-2 border-r-2 border-[#1e1e18]">Berkas</th>
                                    <th class="px-4 py-3 border-b-2 border-r-2 border-[#1e1e18]">Catatan</th>
                                    <th class="px-4 py-3 border-b-2 border-r-2 border-[#1e1e18]">Status</th>
                                    <th class="px-4 py-3 border-b-2 border-[#1e1e18]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e1e18]/10 bg-white font-semibold text-slate-800">
                                @foreach($applications as $app)
                                    <tr>
                                        <!-- User detail -->
                                        <td class="px-4 py-3.5 border-r-2 border-[#1e1e18] max-w-[150px]">
                                            <div class="font-black text-sm text-[#1e1e18] truncate">{{ $app->user->name }}</div>
                                            <div class="text-[10px] text-slate-500 font-bold mt-0.5">NIM: {{ $app->user->nim }}</div>
                                            <div class="text-[9px] text-slate-400 mt-0.5">{{ $app->created_at->translatedFormat('d M Y, H:i') }}</div>
                                        </td>
                                        
                                        <!-- Document path link -->
                                        <td class="px-4 py-3.5 border-r-2 border-[#1e1e18]">
                                            <a href="{{ asset('storage/' . $app->document_path) }}" target="_blank" class="retro-btn-secondary px-2 py-1 text-[10px] inline-flex items-center gap-1 cursor-pointer">
                                                <i data-lucide="file-down" class="h-3 w-3 text-rose-500"></i>
                                                <span>Download</span>
                                            </a>
                                        </td>

                                        <!-- Notes -->
                                        <td class="px-4 py-3.5 border-r-2 border-[#1e1e18] max-w-[200px] break-words">
                                            @if($app->notes)
                                                <span class="text-xs text-slate-650 line-clamp-3" title="{{ $app->notes }}">{{ $app->notes }}</span>
                                            @else
                                                <span class="text-[10px] text-slate-400 italic">Tidak ada catatan</span>
                                            @endif
                                        </td>

                                        <!-- Status Badge -->
                                        <td class="px-4 py-3.5 border-r-2 border-[#1e1e18]">
                                            @if($app->status === 'pending')
                                                <span class="retro-sticker bg-amber-100 text-amber-800 border-amber-400 text-[9px]">Pending</span>
                                            @elseif($app->status === 'accepted')
                                                <span class="retro-sticker bg-emerald-100 text-emerald-800 border-emerald-400 text-[9px]">Diterima</span>
                                            @else
                                                <span class="retro-sticker bg-rose-100 text-rose-800 border-rose-400 text-[9px]">Ditolak</span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-4 py-3.5">
                                            @if($app->status === 'pending')
                                                <div class="flex items-center gap-2">
                                                    <!-- Accept -->
                                                    <form action="{{ route('ormawa.recruitment.accept', $app->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENERIMA mahasiswa ini sebagai anggota?');">
                                                        @csrf
                                                        <button type="submit" class="retro-btn-primary px-2.5 py-1 text-[10px] cursor-pointer" title="Terima Pendaftaran">
                                                            <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                                            <span>Terima</span>
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- Reject -->
                                                    <form action="{{ route('ormawa.recruitment.reject', $app->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK pendaftaran mahasiswa ini?');">
                                                        @csrf
                                                        <button type="submit" class="retro-btn-secondary px-2.5 py-1 text-[10px] cursor-pointer hover:bg-rose-50 hover:text-rose-700" title="Tolak Pendaftaran">
                                                            <i data-lucide="x" class="h-3.5 w-3.5 text-rose-500"></i>
                                                            <span>Tolak</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-[10px] font-bold text-slate-400 italic">Sudah Diproses</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $applications->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

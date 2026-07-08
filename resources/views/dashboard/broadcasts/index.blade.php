@extends('layouts.dashboard')

@section('title', 'Kirim Pengumuman / Broadcast')
@section('page-title', 'Kirim Pengumuman')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-xl font-black font-serif text-[#1e1e18]">Pusat Informasi & Pengumuman Masal (Broadcast)</h2>
        <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Kirimkan notifikasi penting yang akan langsung terpampang di bagian atas dashboard mahasiswa secara merata.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Draft Form Card -->
        <div class="lg:col-span-1 rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
            <h3 class="text-md font-black font-serif text-[#1e1e18] mb-4 flex items-center gap-2">
                <i data-lucide="pen-tool" class="h-5 w-5 text-rose-500"></i>
                <span>Tulis Pengumuman Baru</span>
            </h3>

            <form action="{{ $postRoute }}" method="POST" class="space-y-4 font-semibold">
                @csrf
                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Judul Pengumuman</label>
                    <input type="text" name="title" required placeholder="Contoh: Pengumuman Pembayaran UKT" 
                           class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18]">
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Kategori</label>
                    @if($isBem)
                        <select name="category" required 
                                class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18]">
                            <option value="akademik">Akademik</option>
                            <option value="organisasi">Kegiatan Organisasi</option>
                            <option value="beasiswa">Beasiswa</option>
                            <option value="perlombaan">Perlombaan</option>
                            <option value="lainnya">Informasi Kampus Lainnya</option>
                        </select>
                    @else
                        <div class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl bg-slate-100 font-bold text-[#2d2d2a]">
                            Kegiatan Organisasi
                        </div>
                        <input type="hidden" name="category" value="organisasi">
                    @endif
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Isi Pesan</label>
                    <textarea name="message" rows="5" required placeholder="Tulis rincian pengumuman di sini..." 
                              class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18] leading-relaxed"></textarea>
                </div>

                <button type="submit" class="retro-btn-primary w-full py-3 text-xs flex items-center justify-center gap-1.5 cursor-pointer shadow-[3px_3px_0px_0px_#1e1e18]">
                    <i data-lucide="send" class="h-4 w-4"></i>
                    <span>Kirim Pengumuman</span>
                </button>
            </form>
        </div>

        <!-- History Card -->
        <div class="lg:col-span-2 rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
            <h3 class="text-md font-black font-serif text-[#1e1e18] mb-4 flex items-center gap-2">
                <i data-lucide="history" class="h-5 w-5 text-rose-500"></i>
                <span>Riwayat Pengumuman Terkirim</span>
            </h3>

            @if($broadcasts->isEmpty())
                <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-[#fffbeb]/30">
                    <i data-lucide="megaphone" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                    <h3 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Pengumuman</h3>
                    <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1 max-w-sm mx-auto">
                        Anda belum mengirimkan pengumuman apapun. Gunakan form di samping untuk membagikan pengumuman pertama Anda.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto border-2 border-[#1e1e18] rounded-2xl">
                    <table class="w-full text-left border-collapse text-xs font-semibold">
                        <thead>
                            <tr class="bg-[#fffbeb] border-b-2 border-[#1e1e18]">
                                <th class="p-3 font-black text-[#1e1e18] w-32">Tanggal</th>
                                <th class="p-3 font-black text-[#1e1e18] w-24">Kategori</th>
                                <th class="p-3 font-black text-[#1e1e18]">Pengumuman</th>
                                <th class="p-3 font-black text-[#1e1e18] w-20 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-[#1e1e18]/10">
                            @foreach($broadcasts as $bc)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-3 text-slate-500 font-bold whitespace-nowrap">
                                        {{ $bc->created_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="p-3">
                                        @php
                                            $stickerColor = 'bg-yellow-100 text-yellow-800 border-yellow-300';
                                            $catName = 'Lainnya';
                                            if ($bc->category === 'akademik') {
                                                $stickerColor = 'bg-sky-100 text-sky-850 border-sky-300';
                                                $catName = 'Akademik';
                                            } elseif ($bc->category === 'organisasi') {
                                                $stickerColor = 'bg-purple-100 text-purple-800 border-purple-300';
                                                $catName = 'Organisasi';
                                            } elseif ($bc->category === 'beasiswa') {
                                                $stickerColor = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                                                $catName = 'Beasiswa';
                                            } elseif ($bc->category === 'perlombaan') {
                                                $stickerColor = 'bg-orange-100 text-orange-800 border-orange-300';
                                                $catName = 'Perlombaan';
                                            }
                                        @endphp
                                        <span class="inline-block px-2.5 py-0.5 text-[10px] font-extrabold uppercase border rounded-md {{ $stickerColor }}">
                                            {{ $catName }}
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <h4 class="font-black text-[#1e1e18] text-sm">{{ $bc->title }}</h4>
                                        <p class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line">{{ $bc->message }}</p>
                                    </td>
                                    <td class="p-3 text-center">
                                        @if(
                                            Auth::user()->isSuperAdmin() || 
                                            Auth::user()->role === 'mpm' || 
                                            (Auth::user()->ormawa_id && Auth::user()->ormawa_id === $bc->ormawa_id)
                                        )
                                            <form action="{{ $deleteRoute }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menarik pengumuman ini? Pengumuman akan dihapus dari dashboard seluruh mahasiswa.');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="title" value="{{ $bc->title }}">
                                                <input type="hidden" name="message" value="{{ $bc->message }}">
                                                <button type="submit" class="retro-btn-secondary p-1.5 border border-[#1e1e18] rounded-xl cursor-pointer hover:bg-rose-50 hover:text-[#831843]" title="Tarik/Hapus">
                                                    <i data-lucide="trash-2" class="h-3.5 w-3.5 text-rose-500"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-400 text-xxs font-bold">Hanya Pembuat</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

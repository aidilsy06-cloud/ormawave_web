@extends('layouts.dashboard')

@section('title', 'Layanan E-Surat Mahasiswa')
@section('page-title', 'Layanan E-Surat')

@section('content')
<div class="space-y-6" x-data="{ 
    selectedOrmawa: '',
    purpose: '',
    showTemplate: false
}">
    <!-- Header Banner -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-xl font-black font-serif text-[#1e1e18]">Layanan E-Surat Digital</h2>
                <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1.5 leading-relaxed max-w-2xl">
                    Ajukan Surat Keterangan Aktif Organisasi secara digital kepada admin organisasi tempat Anda tergabung. Surat yang disetujui akan ditandatangani secara digital dan siap dicetak secara resmi.
                </p>
            </div>
            <div class="bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18] flex items-center gap-3 self-start md:self-auto flex-shrink-0">
                <div class="h-10 w-10 rounded-xl bg-pink-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                    <i data-lucide="file-signature" class="h-5 w-5 text-rose-600 animate-float"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-slate-400 font-extrabold uppercase">Layanan Mandiri</span>
                    <span class="text-sm font-black text-[#1e1e18]">E-Surat Instan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Request Form & History Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Submission Form (1 Col on lg) -->
        <div class="retro-card p-6 bg-white flex flex-col justify-between">
            <div class="space-y-4">
                <h3 class="text-base font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="h-5 w-5 text-rose-500"></i>
                    <span>Ajukan Surat Baru</span>
                </h3>

                @if($joinedOrmawas->isEmpty())
                    <div class="p-4 rounded-xl border border-amber-300 bg-amber-50 text-xxs font-semibold text-amber-800 leading-relaxed">
                        <i data-lucide="alert-triangle" class="h-4 w-4 inline mr-1 text-amber-600"></i>
                        Anda belum terdaftar sebagai pengurus/anggota aktif di organisasi manapun. Pendaftaran E-Surat hanya tersedia bagi mahasiswa yang sudah terdata dalam struktur Ormawa.
                    </div>
                @else
                    <form action="{{ route('student.documents.store') }}" method="POST" class="space-y-4 text-xs font-semibold text-slate-700">
                        @csrf
                        <div>
                            <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Pilih Organisasi Penerbit</label>
                            <select name="ormawa_id" required x-model="selectedOrmawa" class="block w-full focus:outline-none text-xs">
                                <option value="">-- Pilih Organisasi --</option>
                                @foreach($joinedOrmawas as $ormawa)
                                    <option value="{{ $ormawa->id }}">{{ $ormawa->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Perihal / Keperluan</label>
                            <input type="text" name="purpose" required x-model="purpose" class="block w-full focus:outline-none text-xs" placeholder="e.g. Persyaratan Beasiswa Unggulan">
                        </div>

                        <div>
                            <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Keterangan Tambahan (Opsional)</label>
                            <textarea name="content" rows="3" class="block w-full focus:outline-none text-xs" placeholder="Tuliskan jika ada rincian keterangan tambahan yang diperlukan..."></textarea>
                        </div>

                        <!-- Live Draft Preview Trigger -->
                        <div x-show="selectedOrmawa && purpose" class="pt-2">
                            <button type="button" @click="showTemplate = !showTemplate" class="text-rose-500 hover:text-rose-700 flex items-center gap-1 font-bold text-xxs bg-rose-50 py-1.5 px-3 rounded-lg border border-rose-300">
                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                <span x-text="showTemplate ? 'Sembunyikan Draf Preview' : 'Tampilkan Draf Preview'"></span>
                            </button>

                            <!-- Draft Preview Box -->
                            <div x-show="showTemplate" x-cloak class="mt-3 p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-[10px] text-slate-650 leading-relaxed font-mono">
                                <p class="text-center font-bold text-[#1e1e18] border-b pb-1 mb-1">DRAF PRATINJAU SURAT</p>
                                <p>Surat Keterangan Aktif Organisasi</p>
                                <p>Menerangkan bahwa:</p>
                                <p>Nama: <strong>{{ Auth::user()->name }}</strong></p>
                                <p>NIM: <strong>{{ Auth::user()->nim ?? '-' }}</strong></p>
                                <p>Adalah benar anggota aktif kepengurusan. Diterbitkan untuk keperluan permohonan <span class="font-bold text-[#1e1e18]" x-text="purpose"></span>.</p>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="retro-btn-primary w-full py-2.5 text-xs cursor-pointer">
                                <i data-lucide="send" class="h-4 w-4"></i>
                                <span>Kirim Permohonan</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Request History Table (2 Cols on lg) -->
        <div class="lg:col-span-2 retro-card p-6 bg-white">
            <h3 class="text-base font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
                <i data-lucide="history" class="h-5 w-5 text-rose-500"></i>
                <span>Riwayat Permohonan E-Surat</span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#2d2d2a] border-collapse">
                    <thead>
                        <tr class="border-b-2 border-[#1e1e18] text-[10px] font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Organisasi</th>
                            <th class="py-3 px-4">Keperluan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                        @forelse($requests as $requestDoc)
                            <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                                <td class="py-4 px-4 whitespace-nowrap">
                                    {{ $requestDoc->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-4 font-bold text-[#1e1e18] max-w-[150px] truncate">
                                    {{ $requestDoc->ormawa ? $requestDoc->ormawa->name : 'MPM' }}
                                </td>
                                <td class="py-4 px-4 max-w-[200px] truncate">
                                    {{ $requestDoc->purpose }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($requestDoc->status === 'pending')
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-yellow">
                                            Menunggu
                                        </span>
                                    @elseif($requestDoc->status === 'approved')
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-green">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-pink">
                                            Ditolak
                                        </span>
                                        @if($requestDoc->status_note)
                                            <div class="text-[9px] font-bold text-rose-700 mt-1 block max-w-[150px] break-words">
                                                Revisi: {{ $requestDoc->status_note }}
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    @if($requestDoc->status === 'approved')
                                        <a href="{{ route('documents.print', $requestDoc->id) }}" target="_blank" class="retro-btn-secondary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1 inline-flex">
                                            <i data-lucide="printer" class="h-3 w-3 text-emerald-600"></i>
                                            <span>Cetak Surat</span>
                                        </a>
                                    @else
                                        <button disabled class="retro-btn-secondary py-1! px-2.5! text-[9px]! opacity-50 cursor-not-allowed inline-flex">
                                            <i data-lucide="lock" class="h-3 w-3"></i>
                                            <span>Cetak Surat</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-[#2d2d2a]/55">
                                    <i data-lucide="file-question" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-2"></i>
                                    <h4 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Permohonan</h4>
                                    <p class="text-[10px] font-bold text-slate-400">Arsip riwayat permohonan surat kemahasiswaan Anda masih kosong.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

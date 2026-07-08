@extends('layouts.dashboard')

@section('title', 'Layanan E-Surat - ' . $ormawa->name)
@section('page-title', 'Layanan E-Surat')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: 'incoming',
    processModalOpen: false,
    processData: {
        id: '',
        name: '',
        nim: '',
        purpose: '',
        content: '',
        status: 'approved',
        status_note: ''
    },
    openProcess(requestDoc) {
        this.processData.id = requestDoc.id;
        this.processData.name = requestDoc.user.name;
        this.processData.nim = requestDoc.user.nim || '-';
        this.processData.purpose = requestDoc.purpose;
        this.processData.content = requestDoc.content;
        this.processData.status = 'approved';
        this.processData.status_note = '';
        this.processModalOpen = true;
    }
}">
    <!-- Navigation Tabs -->
    <div class="border-b-2 border-[#1e1e18] flex space-x-6">
        <button @click="activeTab = 'incoming'" 
                class="border-b-4 py-3 px-2 text-sm font-black transition cursor-pointer"
                :class="activeTab === 'incoming' ? 'border-rose-500 text-rose-500' : 'border-transparent text-slate-500 hover:text-[#1e1e18]'">
            Permohonan Masuk (Mahasiswa)
        </button>
        <button @click="activeTab = 'outgoing'" 
                class="border-b-4 py-3 px-2 text-sm font-black transition cursor-pointer"
                :class="activeTab === 'outgoing' ? 'border-rose-500 text-rose-500' : 'border-transparent text-slate-500 hover:text-[#1e1e18]'">
            Pengajuan Keluar (ke MPM)
        </button>
    </div>

    <!-- TAB 1: INCOMING REQUESTS (STUDENTS) -->
    <div x-show="activeTab === 'incoming'" class="space-y-4">
        <div class="retro-card p-6 bg-white shadow-[6px_6px_0px_0px_#1e1e18]">
            <h3 class="text-base font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
                <i data-lucide="inbox" class="h-5 w-5 text-rose-500"></i>
                <span>Permohonan Surat Keterangan Aktif (Mahasiswa)</span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#2d2d2a] border-collapse">
                    <thead>
                        <tr class="border-b-2 border-[#1e1e18] text-[10px] font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Pemohon</th>
                            <th class="py-3 px-4">NIM</th>
                            <th class="py-3 px-4">Keperluan / Perihal</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                        @forelse($incomingRequests as $incoming)
                            <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                                <td class="py-4 px-4 whitespace-nowrap">
                                    {{ $incoming->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-4 font-black text-[#1e1e18] whitespace-nowrap">
                                    {{ $incoming->user->name }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    {{ $incoming->user->nim ?? '-' }}
                                </td>
                                <td class="py-4 px-4 max-w-xs truncate">
                                    {{ $incoming->purpose }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($incoming->status === 'pending')
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-yellow animate-pulse">
                                            Tertunda
                                        </span>
                                    @elseif($incoming->status === 'approved')
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-green">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-pink">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($incoming->status === 'pending')
                                            <button @click="openProcess({{ json_encode($incoming) }})" class="retro-btn-primary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1">
                                                <i data-lucide="file-check-2" class="h-3 w-3"></i>
                                                <span>Proses Surat</span>
                                            </button>
                                        @elseif($incoming->status === 'approved')
                                            <a href="{{ route('documents.print', $incoming->id) }}" target="_blank" class="retro-btn-secondary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1 inline-flex">
                                                <i data-lucide="printer" class="h-3 w-3 text-emerald-600"></i>
                                                <span>Cetak Surat</span>
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-xxs font-bold italic">Selesai diproses</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-[#2d2d2a]/55">
                                    <i data-lucide="folder-search" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-2"></i>
                                    <h4 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Permohonan</h4>
                                    <p class="text-[10px] font-bold text-slate-400">Belum ada mahasiswa yang mengajukan permohonan surat keterangan aktif.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $incomingRequests->appends(['tab' => 'incoming'])->links() }}
            </div>
        </div>
    </div>

    <!-- TAB 2: OUTGOING REQUESTS (TO MPM) -->
    <div x-show="activeTab === 'outgoing'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- New Request Form -->
        <div class="retro-card p-6 bg-white flex flex-col justify-between">
            <div class="space-y-4">
                <h3 class="text-base font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="file-signature" class="h-5 w-5 text-rose-500"></i>
                    <span>Ajukan Pengantar Kegiatan</span>
                </h3>

                <form action="{{ route('ormawa.documents.store') }}" method="POST" class="space-y-4 text-xs font-semibold text-slate-700">
                    @csrf
                    <div>
                        <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nama Kegiatan / Perihal</label>
                        <input type="text" name="purpose" required class="block w-full focus:outline-none text-xs" placeholder="e.g. Surat Pengantar Dies Natalis HIMA TI">
                    </div>

                    <div>
                        <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi Singkat Acara / Keperluan</label>
                        <textarea name="content" rows="4" required class="block w-full focus:outline-none text-xs" placeholder="Tuliskan detail perihal kegiatan, tanggal, dan lokasi acara..."></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="retro-btn-primary w-full py-2.5 text-xs cursor-pointer">
                            <i data-lucide="send" class="h-4 w-4"></i>
                            <span>Kirim ke MPM</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Outgoing Request History -->
        <div class="lg:col-span-2 retro-card p-6 bg-white">
            <h3 class="text-base font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
                <i data-lucide="history" class="h-5 w-5 text-rose-500"></i>
                <span>Arsip Pengajuan Ke MPM</span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#2d2d2a] border-collapse">
                    <thead>
                        <tr class="border-b-2 border-[#1e1e18] text-[10px] font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Nama Kegiatan / Perihal</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                        @forelse($outgoingRequests as $outgoing)
                            <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                                <td class="py-4 px-4 whitespace-nowrap">
                                    {{ $outgoing->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-4 font-black text-[#1e1e18] max-w-xs truncate">
                                    {{ $outgoing->purpose }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($outgoing->status === 'pending')
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-yellow">
                                            Menunggu MPM
                                        </span>
                                    @elseif($outgoing->status === 'approved')
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-green">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-pink">
                                            Ditolak
                                        </span>
                                        @if($outgoing->status_note)
                                            <div class="text-[9px] font-bold text-rose-700 mt-1 block max-w-[150px] break-words">
                                                Revisian: {{ $outgoing->status_note }}
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    @if($outgoing->status === 'approved')
                                        <a href="{{ route('documents.print', $outgoing->id) }}" target="_blank" class="retro-btn-secondary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1 inline-flex">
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
                                <td colspan="4" class="py-12 text-center text-[#2d2d2a]/55">
                                    <i data-lucide="file-question" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-2"></i>
                                    <h4 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Pengajuan</h4>
                                    <p class="text-[10px] font-bold text-slate-400">Organisasi Anda belum mengajukan surat pengantar kegiatan ke MPM.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $outgoingRequests->appends(['tab' => 'outgoing'])->links() }}
            </div>
        </div>
    </div>

    <!-- PROCESS STUDENT REQUEST MODAL -->
    <div x-show="processModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="file-check-2" class="h-5 w-5 text-rose-500"></i>
                    <span>Proses Surat Mahasiswa</span>
                </h3>
                <button @click="processModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/documents/' + processData.id + '/process'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <!-- Details -->
                <div class="bg-slate-50 border border-slate-200 p-3 rounded-xl text-xxs font-semibold space-y-1.5 text-slate-650">
                    <div>Pemohon: <span class="font-extrabold text-[#1e1e18]" x-text="processData.name"></span> (<span x-text="processData.nim"></span>)</div>
                    <div>Perihal: <span class="font-extrabold text-[#1e1e18]" x-text="processData.purpose"></span></div>
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Keputusan</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center gap-2 font-bold text-xs cursor-pointer">
                            <input type="radio" name="status" value="approved" x-model="processData.status" class="focus:ring-rose-500 text-rose-500">
                            <span>Setujui (Approve)</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-bold text-xs cursor-pointer">
                            <input type="radio" name="status" value="rejected" x-model="processData.status" class="focus:ring-rose-500 text-rose-500">
                            <span>Tolak (Reject)</span>
                        </label>
                    </div>
                </div>

                <!-- Input signature if approved -->
                <div x-show="processData.status === 'approved'">
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tanda Tangan / Stempel Digital</label>
                    <input type="file" name="signature" accept="image/*" :required="processData.status === 'approved'" class="block w-full focus:outline-none text-sm">
                    <p class="text-[10px] text-slate-400 font-semibold mt-1">Disarankan format PNG transparan agar rapi. Maksimal: 2MB.</p>
                </div>

                <!-- Input note if rejected -->
                <div x-show="processData.status === 'rejected'">
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Alasan Penolakan / Revisi</label>
                    <textarea name="status_note" rows="3" :required="processData.status === 'rejected'" x-model="processData.status_note" class="block w-full focus:outline-none text-xs" placeholder="Tuliskan catatan alasan penolakan..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="processModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Kirim Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

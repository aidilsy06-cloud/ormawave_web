@extends('layouts.dashboard')

@section('title', 'Audit E-Surat - MPM')
@section('page-title', 'Audit E-Surat')

@section('content')
<div class="space-y-6" x-data="{
    processModalOpen: false,
    processData: {
        id: '',
        ormawaName: '',
        purpose: '',
        content: '',
        status: 'approved',
        status_note: ''
    },
    openProcess(requestDoc) {
        this.processData.id = requestDoc.id;
        this.processData.ormawaName = requestDoc.ormawa.name;
        this.processData.purpose = requestDoc.purpose;
        this.processData.content = requestDoc.content;
        this.processData.status = 'approved';
        this.processData.status_note = '';
        this.processModalOpen = true;
    }
}">
    <!-- Header Summary -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-xl font-black font-serif text-[#1e1e18]">Audit Surat Pengantar & Izin Kegiatan</h2>
                <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1.5 leading-relaxed">
                    Tinjau, setujui, atau tolak permohonan surat pengantar dan izin kegiatan/sarana prasarana yang diajukan oleh pengurus organisasi mahasiswa (Ormawa) Politeknik Negeri Bengkalis.
                </p>
            </div>
            <!-- Total count badge -->
            <div class="bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18] flex items-center gap-3 flex-shrink-0">
                <div class="h-10 w-10 rounded-xl bg-lime-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                    <i data-lucide="archive-restore" class="h-5 w-5 text-lime-700"></i>
                </div>
                <div>
                    <span class="block text-[10px] text-slate-400 font-extrabold uppercase">Total Antrean</span>
                    <span class="text-sm font-black text-[#1e1e18]">{{ $requests->total() }} Pengajuan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="retro-card p-6 bg-white shadow-[6px_6px_0px_0px_#1e1e18]">
        <h3 class="text-base font-black font-serif text-[#1e1e18] mb-6 flex items-center gap-2">
            <i data-lucide="shield-check" class="h-5 w-5 text-rose-500"></i>
            <span>Daftar Pengajuan Surat Kegiatan Ormawa</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-[10px] font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Ormawa Pengaju</th>
                        <th class="py-3 px-4">Kegiatan / Perihal</th>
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
                            <td class="py-4 px-4 font-black text-[#1e1e18] whitespace-nowrap">
                                {{ $requestDoc->ormawa->name }}
                            </td>
                            <td class="py-4 px-4 max-w-xs truncate">
                                <div class="font-bold">{{ $requestDoc->purpose }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5 line-clamp-1">{{ $requestDoc->content }}</div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($requestDoc->status === 'pending')
                                    <span class="retro-sticker text-[9px] font-extrabold px-1.5 py-0.5 capitalize retro-sticker-yellow animate-pulse">
                                        Perlu Audit
                                    </span>
                                @elseif($requestDoc->status === 'approved')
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
                                    @if($requestDoc->status === 'pending')
                                        <button @click="openProcess({{ json_encode($requestDoc) }})" class="retro-btn-primary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1">
                                            <i data-lucide="file-check-2" class="h-3 w-3"></i>
                                            <span>Audit Surat</span>
                                        </button>
                                    @elseif($requestDoc->status === 'approved')
                                        <a href="{{ route('documents.print', $requestDoc->id) }}" target="_blank" class="retro-btn-secondary py-1! px-2.5! text-[9px]! cursor-pointer flex items-center gap-1 inline-flex">
                                            <i data-lucide="printer" class="h-3 w-3 text-emerald-600"></i>
                                            <span>Cetak Surat</span>
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-xxs font-bold italic">Selesai diaudit</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#2d2d2a]/55">
                                <i data-lucide="shield-alert" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-2 animate-bounce"></i>
                                <h4 class="text-sm font-black font-serif text-[#1e1e18]">Antrean Audit Bersih</h4>
                                <p class="text-[10px] font-bold text-slate-400">Tidak ada pengajuan surat kegiatan baru yang memerlukan audit/persetujuan saat ini.</p>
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

    <!-- AUDIT PROMPT MODAL -->
    <div x-show="processModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="clipboard-signature" class="h-5 w-5 text-rose-500"></i>
                    <span>Audit Pengajuan Surat Ormawa</span>
                </h3>
                <button @click="processModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/mpm/documents/' + processData.id + '/process'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <!-- Details -->
                <div class="bg-slate-50 border border-slate-200 p-3 rounded-xl text-xxs font-semibold space-y-1.5 text-slate-650">
                    <div>Ormawa Pengaju: <span class="font-extrabold text-[#1e1e18]" x-text="processData.ormawaName"></span></div>
                    <div>Perihal/Tujuan: <span class="font-extrabold text-[#1e1e18]" x-text="processData.purpose"></span></div>
                    <div>Rincian Pengajuan: <span class="font-extrabold text-[#1e1e18]" x-text="processData.content"></span></div>
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Keputusan Audit</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center gap-2 font-bold text-xs cursor-pointer">
                            <input type="radio" name="status" value="approved" x-model="processData.status" class="focus:ring-rose-500 text-rose-500">
                            <span>Setujui (Approve)</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-bold text-xs cursor-pointer">
                            <input type="radio" name="status" value="rejected" x-model="processData.status" class="focus:ring-rose-500 text-rose-500">
                            <span>Tolak & Revisi (Reject)</span>
                        </label>
                    </div>
                </div>

                <!-- Input signature if approved -->
                <div x-show="processData.status === 'approved'">
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tanda Tangan & Stempel MPM</label>
                    <input type="file" name="signature" accept="image/*" :required="processData.status === 'approved'" class="block w-full focus:outline-none text-sm">
                    <p class="text-[10px] text-slate-400 font-semibold mt-1">Gunakan format PNG transparan agar rapi di surat resmi. Maks: 2MB.</p>
                </div>

                <!-- Input note if rejected -->
                <div x-show="processData.status === 'rejected'">
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Catatan Perbaikan / Alasan Penolakan</label>
                    <textarea name="status_note" rows="3" :required="processData.status === 'rejected'" x-model="processData.status_note" class="block w-full focus:outline-none text-xs" placeholder="Tuliskan catatan alasan penolakan..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="processModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Kirim Hasil Audit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Laporan Pertanggungjawaban (LPJ)')
@section('page-title', 'Laporan Pertanggungjawaban (LPJ)')

@section('content')
<div class="space-y-6" x-data="{ 
    uploadModalOpen: false, 
    uploadData: {
        id: '',
        title: '',
        actual_budget: ''
    },
    openUpload(event) {
        this.uploadData.id = event.id;
        this.uploadData.title = event.title;
        this.uploadData.actual_budget = event.actual_budget || 0;
        this.uploadModalOpen = true;
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black font-serif text-[#1e1e18]">Pertanggungjawaban Kegiatan</h2>
            <p class="text-sm text-[#2d2d2a]/80 font-semibold mt-1">Unggah Laporan Pertanggungjawaban (LPJ) setelah kegiatan Anda selesai untuk diaudit oleh MPM.</p>
        </div>
    </div>

    <!-- LPJ List -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Nama Kegiatan</th>
                        <th class="py-3 px-4">Tanggal Pelaksanaan</th>
                        <th class="py-3 px-4">Anggaran Riil</th>
                        <th class="py-3 px-4">Status LPJ</th>
                        <th class="py-3 px-4">Catatan MPM</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($events as $event)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Title -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18] text-base max-w-xs truncate">{{ $event->title }}</div>
                                <div class="text-xs text-[#2d2d2a]/60 font-mono mt-0.5">ID Event: #{{ $event->id }}</div>
                            </td>
                            <!-- Date -->
                            <td class="py-4 px-4">
                                <div class="text-sm font-bold text-[#1e1e18]">{{ $event->start_date->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-[#2d2d2a]/60">s/d {{ $event->end_date->translatedFormat('d M Y') }}</div>
                            </td>
                            <!-- Actual Budget -->
                            <td class="py-4 px-4 text-sm font-bold text-[#1e1e18]">
                                @if($event->actual_budget !== null)
                                    Rp {{ number_format($event->actual_budget, 0, ',', '.') }}
                                @else
                                    <span class="text-[#2d2d2a]/40 font-bold italic">Belum diinput</span>
                                @endif
                            </td>
                            <!-- Status -->
                            <td class="py-4 px-4">
                                @if($event->lpj_status === 'none')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase bg-amber-100! text-amber-800! border-amber-500!">
                                        Belum Unggah
                                    </span>
                                @elseif($event->lpj_status === 'pending')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase retro-sticker-yellow">
                                        Menunggu Review
                                    </span>
                                @elseif($event->lpj_status === 'approved')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase retro-sticker-green">
                                        Disetujui MPM
                                    </span>
                                @elseif($event->lpj_status === 'rejected')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase retro-sticker-pink">
                                        Butuh Revisi
                                    </span>
                                @endif
                            </td>
                            <!-- MPM Note -->
                            <td class="py-4 px-4 text-xs max-w-xs">
                                @if($event->lpj_status === 'rejected' && $event->lpj_note)
                                    <div class="bg-[#fff1f2] border-2 border-[#1e1e18] p-3 rounded-xl text-rose-800 font-bold shadow-[2px_2px_0px_0px_#1e1e18]">
                                        <div class="flex items-center gap-1 mb-1 text-xxs uppercase tracking-wider text-rose-600 font-extrabold">
                                            <i data-lucide="alert-circle" class="h-3.5 w-3.5 flex-shrink-0"></i>
                                            <span>Catatan Revisi:</span>
                                        </div>
                                        {{ $event->lpj_note }}
                                    </div>
                                @elseif($event->lpj_status === 'approved')
                                    <span class="text-lime-700 font-extrabold flex items-center gap-1">
                                        <i data-lucide="check-circle" class="h-4 w-4"></i> Laporan Valid
                                    </span>
                                @else
                                    <span class="text-[#2d2d2a]/40 font-bold italic">-</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($event->lpj_file)
                                        <a href="{{ asset('storage/' . $event->lpj_file) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#f0f9ff] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer text-xs font-black">
                                            <i data-lucide="download" class="h-3.5 w-3.5 text-sky-500"></i>
                                            <span>Unduh PDF</span>
                                        </a>
                                    @endif

                                    @if($event->lpj_status === 'none' || $event->lpj_status === 'rejected')
                                        <button @click="openUpload({{ json_encode($event) }})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border-2 border-[#1e1e18] bg-[#fbcfe8] text-[#831843] hover:bg-[#f9a8d4] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer text-xs font-black">
                                            <i data-lucide="upload-cloud" class="h-3.5 w-3.5"></i>
                                            <span>{{ $event->lpj_status === 'rejected' ? 'Revisi LPJ' : 'Unggah LPJ' }}</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="file-text" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-3"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Kegiatan Selesai</h3>
                                <span class="text-xs font-semibold">Event Anda akan muncul di sini setelah tanggal berakhir kegiatan terlewati.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $events->links() }}
        </div>
    </div>

    <!-- UPLOAD MODAL -->
    <div x-show="uploadModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/40 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18] pb-4 mb-6">
                <h3 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="upload-cloud" class="h-5 w-5 text-rose-500"></i>
                    <span>Unggah LPJ Kegiatan</span>
                </h3>
                <button @click="uploadModalOpen = false" class="text-[#1e1e18] hover:text-rose-500 cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/events/' + uploadData.id + '/lpj'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase mb-1">Nama Kegiatan</label>
                    <div class="rounded-xl border-2 border-[#1e1e18] bg-[#fbfbf6] py-2.5 px-3 text-sm text-[#1e1e18] font-bold" x-text="uploadData.title"></div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Anggaran Pengeluaran Riil (Rupiah)</label>
                    <input type="number" name="actual_budget" required min="0" x-model="uploadData.actual_budget" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="e.g. 5000000">
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Berkas Laporan (PDF)</label>
                    <input type="file" name="lpj_file" required accept="application/pdf" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2 px-3 text-sm text-[#2d2d2a]/60 focus:outline-none">
                    <p class="text-xxs text-[#2d2d2a]/60 mt-1 font-bold">Wajib dalam format PDF. Ukuran berkas maksimal 5MB.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]">
                    <button type="button" @click="uploadModalOpen = false" class="retro-btn-secondary cursor-pointer py-2 px-4 text-sm">Batal</button>
                    <button type="submit" class="retro-btn-primary cursor-pointer py-2 px-4 text-sm">Unggah & Ajukan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

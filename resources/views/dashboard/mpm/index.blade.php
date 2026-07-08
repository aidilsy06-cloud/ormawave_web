@extends('layouts.dashboard')

@section('title', 'Dashboard MPM')
@section('page-title', 'Dashboard MPM')

@section('content')
<div class="space-y-8" x-data="{ 
    rejectModalOpen: false, 
    rejectData: {
        id: '',
        title: '',
        lpj_note: ''
    },
    openReject(event) {
        this.rejectData.id = event.id;
        this.rejectData.title = event.title;
        this.rejectData.lpj_note = '';
        this.rejectModalOpen = true;
    }
}">
    <!-- Welcome section -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 md:p-8 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="relative z-10 max-w-xl">
            <h2 class="text-2xl font-black font-serif text-[#1e1e18] sm:text-3xl">Halo Auditor MPM! <span class="animate-bounce inline-block">⚖️</span></h2>
            <p class="mt-2 text-[#2d2d2a]/80 font-semibold text-sm">
                Selamat datang di Panel Majelis Permusyawaratan Mahasiswa (MPM). Gunakan dashboard ini untuk mengaudit Laporan Pertanggungjawaban (LPJ) kegiatan dari seluruh Ormawa di Polbeng.
            </p>
        </div>
    </div>

    <!-- Stats grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
        <!-- Total Selesai -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#f0f9ff] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Total Kegiatan Selesai</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['total_completed'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="calendar" class="h-6 w-6 text-sky-500"></i>
                </div>
            </div>
        </div>

        <!-- Pending Review -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Menunggu Review</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['pending_count'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="clock" class="h-6 w-6 text-amber-500"></i>
                </div>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#f7fee7] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">LPJ Disetujui</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['approved_count'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="check-circle-2" class="h-6 w-6 text-lime-600"></i>
                </div>
            </div>
        </div>

        <!-- Revisi/Ditolak -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fff1f2] p-6 shadow-[4px_4px_0px_0px_#1e1e18] transition-all hover:translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#1e1e18]/60 uppercase tracking-widest">Butuh Revisi</p>
                    <h3 class="mt-2 text-4xl font-black font-serif text-[#1e1e18]">{{ $stats['rejected_count'] }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#1e1e18] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="alert-circle" class="h-6 w-6 text-rose-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Auditing Table -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18] overflow-hidden">
        <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
            <h3 class="text-base font-black font-serif text-[#1e1e18] flex items-center gap-2">
                <i data-lucide="file-signature" class="h-5 w-5 text-[#3f6212]"></i>
                <span>Tinjauan Laporan Pertanggungjawaban (LPJ)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Ormawa</th>
                        <th class="py-3 px-4">Kegiatan</th>
                        <th class="py-3 px-4">Anggaran Riil</th>
                        <th class="py-3 px-4">Status LPJ</th>
                        <th class="py-3 px-4">Terakhir Update</th>
                        <th class="py-3 px-4 text-right">Aksi Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($events as $event)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Ormawa -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18]">{{ $event->ormawa->name }}</div>
                                <span class="retro-sticker text-xxs font-extrabold uppercase mt-1">
                                    {{ $event->ormawa->category }}
                                </span>
                            </td>
                            <!-- Event -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-[#1e1e18] text-base">{{ $event->title }}</div>
                                <div class="text-xs text-[#2d2d2a]/60 mt-0.5">Tanggal Selesai: {{ $event->end_date->translatedFormat('d M Y') }}</div>
                            </td>
                            <!-- Budget -->
                            <td class="py-4 px-4 text-sm font-bold text-[#1e1e18]">
                                @if($event->actual_budget !== null)
                                    Rp {{ number_format($event->actual_budget, 0, ',', '.') }}
                                @else
                                    <span class="text-[#2d2d2a]/40 font-bold italic">Belum diinput</span>
                                @endif
                            </td>
                            <!-- Status LPJ -->
                            <td class="py-4 px-4">
                                @if($event->lpj_status === 'none')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase bg-amber-100! text-amber-800! border-amber-500!">
                                        Belum Diunggah
                                    </span>
                                @elseif($event->lpj_status === 'pending')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase retro-sticker-yellow">
                                        Perlu Review
                                    </span>
                                @elseif($event->lpj_status === 'approved')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase retro-sticker-green">
                                        Disetujui
                                    </span>
                                @elseif($event->lpj_status === 'rejected')
                                    <span class="retro-sticker text-xxs font-extrabold uppercase retro-sticker-pink">
                                        Ditolak/Revisi
                                    </span>
                                @endif
                            </td>
                            <!-- Uploaded At -->
                            <td class="py-4 px-4 text-xs font-mono font-bold text-[#2d2d2a]/70">
                                @if($event->lpj_uploaded_at)
                                    {{ $event->lpj_uploaded_at->diffForHumans() }}
                                @else
                                    <span class="text-[#2d2d2a]/40 font-bold italic">-</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($event->lpj_file)
                                        <a href="{{ asset('storage/' . $event->lpj_file) }}" target="_blank" class="inline-flex items-center justify-center h-9 px-3 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#f0f9ff] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer text-xs font-black" title="Download PDF LPJ">
                                            <i data-lucide="download" class="h-4 w-4 text-sky-500"></i>
                                            <span class="ml-1">PDF</span>
                                        </a>

                                        @if($event->lpj_status === 'pending')
                                            <!-- Approve Form -->
                                            <form action="{{ route('mpm.lpj.approve', $event->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center h-9 px-3 rounded-lg border-2 border-[#1e1e18] bg-[#f7fee7] text-[#3f6212] hover:bg-[#d9f99d] hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer text-xs font-black">
                                                    <i data-lucide="check" class="h-4 w-4"></i>
                                                    <span class="ml-1">Setujui</span>
                                                </button>
                                            </form>

                                            <!-- Reject/Revision Dialog Trigger -->
                                            <button @click="openReject({{ json_encode($event) }})" class="inline-flex items-center justify-center h-9 px-3 rounded-lg border-2 border-[#1e1e18] bg-[#fff1f2] text-rose-650 hover:bg-rose-50 hover:translate-y-[-1px] transition shadow-[2px_2px_0px_0px_#1e1e18] cursor-pointer text-xs font-black">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                                <span class="ml-1">Tolak/Revisi</span>
                                            </button>
                                        @endif
                                    @else
                                        <span class="text-xs text-[#2d2d2a]/40 font-bold italic">N/A</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="file-text" class="mx-auto h-12 w-12 text-[#1e1e18]/30 mb-3"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Tidak Ada LPJ</h3>
                                <span class="text-xs font-semibold">Belum ada LPJ yang masuk untuk diaudit.</span>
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

    <!-- REJECTION NOTES MODAL -->
    <div x-show="rejectModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/40 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18] pb-4 mb-6">
                <h3 class="text-xl font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="alert-circle" class="h-5 w-5 text-rose-500"></i>
                    <span>Tolak & Minta Revisi LPJ</span>
                </h3>
                <button @click="rejectModalOpen = false" class="text-[#1e1e18] hover:text-rose-500 cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/mpm/lpj/' + rejectData.id + '/reject'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase mb-1">Nama Kegiatan</label>
                    <div class="rounded-xl border-2 border-[#1e1e18] bg-[#fbfbf6] py-2.5 px-3 text-sm text-[#1e1e18] font-bold" x-text="rejectData.title"></div>
                </div>

                <div>
                    <label class="block text-xs font-black text-[#1e1e18] uppercase tracking-wider mb-1.5">Alasan Penolakan / Catatan Revisi</label>
                    <textarea name="lpj_note" required rows="4" x-model="rejectData.lpj_note" class="block w-full rounded-xl border-2 border-[#1e1e18] bg-white py-2.5 px-3 text-sm text-[#1e1e18] focus:border-rose-500 focus:outline-none" placeholder="Tuliskan perbaikan yang harus dilakukan oleh pengurus Ormawa..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]">
                    <button type="button" @click="rejectModalOpen = false" class="retro-btn-secondary cursor-pointer py-2 px-4 text-sm">Batal</button>
                    <button type="submit" class="retro-btn-primary cursor-pointer py-2 px-4 text-sm bg-rose-200! text-rose-800! hover:bg-rose-300!">Kirim Catatan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

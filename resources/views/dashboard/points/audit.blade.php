@extends('layouts.dashboard')

@section('title', 'Audit Poin Keaktifan Mahasiswa')
@section('page-title', 'Audit Poin Keaktifan')

@section('content')
<div class="space-y-6 font-semibold" x-data="{
    rejectModalOpen: false,
    activeClaimId: '',
    routePrefix: '{{ $routePrefix }}',
    openRejectModal(id) {
        this.activeClaimId = id;
        this.rejectModalOpen = true;
    }
}">
    <!-- Header -->
    <div>
        <h2 class="text-xl font-black font-serif text-[#1e1e18]">Verifikasi & Audit Poin Keaktifan</h2>
        <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Periksa berkas bukti keaktifan non-akademik mahasiswa dan berikan persetujuan poin.</p>
    </div>

    <!-- Main Container in Alpine Tabs -->
    <div x-data="{ activeTab: 'pending' }" class="space-y-6">
        <!-- Tab Navigation Buttons -->
        <div class="flex items-center gap-3 border-b border-[#1e1e18]/10 pb-4">
            <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-slate-500 bg-white border-2 border-transparent hover:border-[#1e1e18]/40'" 
                    class="px-4 py-2.5 text-xs font-extrabold rounded-xl transition duration-150 cursor-pointer">
                Antrean Verifikasi ({{ $pendingClaims->count() }})
            </button>
            <button @click="activeTab = 'processed'" :class="activeTab === 'processed' ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-slate-500 bg-white border-2 border-transparent hover:border-[#1e1e18]/40'" 
                    class="px-4 py-2.5 text-xs font-extrabold rounded-xl transition duration-150 cursor-pointer">
                Riwayat Audit
            </button>
        </div>

        <!-- Tab Content 1: Pending Queue -->
        <div x-show="activeTab === 'pending'" class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
            @if($pendingClaims->isEmpty())
                <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-[#fffbeb]/30">
                    <i data-lucide="check-circle-2" class="mx-auto h-12 w-12 text-emerald-600 mb-3"></i>
                    <h3 class="text-sm font-black font-serif text-[#1e1e18]">Semua Bersih!</h3>
                    <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Tidak ada pengajuan poin keaktifan yang menunggu verifikasi saat ini.</p>
                </div>
            @else
                <div class="overflow-x-auto border-2 border-[#1e1e18] rounded-2xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#fffbeb] border-b-2 border-[#1e1e18]">
                                <th class="p-3 font-black text-[#1e1e18] w-48">Mahasiswa</th>
                                <th class="p-3 font-black text-[#1e1e18] w-24">Kategori</th>
                                <th class="p-3 font-black text-[#1e1e18]">Kegiatan / Jabatan</th>
                                <th class="p-3 font-black text-[#1e1e18] w-20 text-center">Poin</th>
                                <th class="p-3 font-black text-[#1e1e18] w-20 text-center">Bukti</th>
                                <th class="p-3 font-black text-[#1e1e18] w-36 text-center">Keputusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-[#1e1e18]/10">
                            @foreach($pendingClaims as $claim)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-3">
                                        <h4 class="font-black text-[#1e1e18]">{{ $claim->user->name }}</h4>
                                        <span class="text-[10px] text-slate-400 font-bold block mt-0.5">NIM. {{ $claim->user->nim }}</span>
                                    </td>
                                    <td class="p-3">
                                        @php
                                            $catColor = 'bg-slate-100 text-slate-800 border-slate-300';
                                            $catLabel = 'Lainnya';
                                            if ($claim->category === 'prestasi') {
                                                $catColor = 'bg-orange-100 text-orange-850 border-orange-300';
                                                $catLabel = 'Prestasi';
                                            } elseif ($claim->category === 'pengurus') {
                                                $catColor = 'bg-purple-100 text-purple-800 border-purple-300';
                                                $catLabel = 'Kepengurusan';
                                            } elseif ($claim->category === 'kepanitiaan') {
                                                $catColor = 'bg-sky-100 text-sky-850 border-sky-300';
                                                $catLabel = 'Kepanitiaan';
                                            } elseif ($claim->category === 'pelatihan') {
                                                $catColor = 'bg-blue-100 text-blue-800 border-blue-300';
                                                $catLabel = 'Pelatihan';
                                            } elseif ($claim->category === 'seminar') {
                                                $catColor = 'bg-teal-100 text-teal-800 border-teal-300';
                                                $catLabel = 'Seminar';
                                            }
                                        @endphp
                                        <span class="inline-block px-2 py-0.5 text-[9px] font-extrabold uppercase border rounded-md {{ $catColor }}">
                                            {{ $catLabel }}
                                        </span>
                                    </td>
                                    <td class="p-3 font-bold text-[#1e1e18]">
                                        {{ $claim->title }}
                                        <span class="text-[9px] text-slate-400 font-bold block mt-0.5">Diajukan: {{ $claim->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="bg-white border border-[#1e1e18] px-2 py-0.5 rounded-lg font-black text-[#1e1e18] text-xxs">
                                            +{{ $claim->points }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-center">
                                        <a href="{{ asset('storage/' . $claim->proof_path) }}" target="_blank" class="retro-btn-secondary p-1.5 border border-[#1e1e18] rounded-xl hover:bg-slate-100 inline-block" title="Lihat Bukti">
                                            <i data-lucide="file-text" class="h-4 w-4 text-slate-700"></i>
                                        </a>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <form action="/dashboard/{{ $routePrefix }}/points/{{ $claim->id }}/process" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="retro-btn-primary py-1 px-2.5 text-[10px] font-extrabold cursor-pointer border border-[#1e1e18] rounded-xl bg-emerald-100 text-[#1e1e18] hover:bg-emerald-200" title="Setujui">
                                                    Setuju
                                                </button>
                                            </form>
                                            
                                            <button @click="openRejectModal({{ $claim->id }})" class="retro-btn-secondary py-1 px-2.5 text-[10px] font-extrabold cursor-pointer border border-[#1e1e18] rounded-xl hover:bg-rose-50 hover:text-rose-700" title="Tolak">
                                                Tolak
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Tab Content 2: Processed History -->
        <div x-show="activeTab === 'processed'" class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
            @if($processedClaims->isEmpty())
                <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-[#fffbeb]/30">
                    <i data-lucide="history" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                    <h3 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Riwayat</h3>
                    <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Anda belum memproses verifikasi klaim poin keaktifan apapun.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($processedClaims as $claim)
                        @php
                            $badgeColor = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                            $statusLabel = 'Disetujui';
                            if ($claim->status === 'rejected') {
                                $badgeColor = 'bg-rose-100 text-rose-800 border-rose-300';
                                $statusLabel = 'Ditolak';
                            }

                            $catColor = 'bg-slate-100 text-slate-800 border-slate-300';
                            $catLabel = 'Lainnya';
                            if ($claim->category === 'prestasi') {
                                $catColor = 'bg-orange-100 text-orange-850 border-orange-300';
                                $catLabel = 'Prestasi';
                            } elseif ($claim->category === 'pengurus') {
                                $catColor = 'bg-purple-100 text-purple-800 border-purple-300';
                                $catLabel = 'Kepengurusan';
                            } elseif ($claim->category === 'kepanitiaan') {
                                $catColor = 'bg-sky-100 text-sky-850 border-sky-300';
                                $catLabel = 'Kepanitiaan';
                            } elseif ($claim->category === 'pelatihan') {
                                $catColor = 'bg-blue-100 text-blue-800 border-blue-300';
                                $catLabel = 'Pelatihan';
                            } elseif ($claim->category === 'seminar') {
                                $catColor = 'bg-teal-100 text-teal-800 border-teal-300';
                                $catLabel = 'Seminar';
                            }
                        @endphp
                        <div class="p-4 rounded-2xl border-2 border-[#1e1e18] bg-[#fbfbf6]/40 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-[10px] text-slate-700 font-extrabold">{{ $claim->user->name }} (NIM. {{ $claim->user->nim }})</span>
                                    <span class="h-3 w-px bg-slate-300"></span>
                                    <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase border rounded-md {{ $catColor }}">
                                        {{ $catLabel }}
                                    </span>
                                    <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase border rounded-md {{ $badgeColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <h4 class="text-sm font-black text-[#1e1e18] mt-2">{{ $claim->title }}</h4>
                                
                                @if($claim->status === 'rejected' && $claim->status_note)
                                    <div class="mt-2 text-xxs font-semibold bg-rose-50 border border-rose-200 text-rose-800 p-2 rounded-xl">
                                        <strong>Alasan Penolakan:</strong> {{ $claim->status_note }}
                                    </div>
                                @endif

                                <span class="text-[9px] text-slate-400 font-bold block mt-1.5">
                                    Diverifikasi oleh: {{ $claim->processor ? $claim->processor->name : 'Auditor' }} pada {{ $claim->processed_at->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3 self-end md:self-center">
                                <span class="text-md font-black text-[#1e1e18] whitespace-nowrap bg-white border-2 border-[#1e1e18] px-2.5 py-1 rounded-xl shadow-[1.5px_1.5px_0px_0px_#1e1e18]">
                                    +{{ $claim->points }} Poin
                                </span>
                                <a href="{{ asset('storage/' . $claim->proof_path) }}" target="_blank" class="retro-btn-secondary p-2 border border-[#1e1e18] rounded-xl hover:bg-slate-100" title="Unduh / Lihat Bukti">
                                    <i data-lucide="file-text" class="h-4 w-4 text-slate-700"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4">
                        {{ $processedClaims->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Rejection Modal -->
    <div x-show="rejectModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm">
        <div @click.away="rejectModalOpen = false" class="w-full max-w-md bg-white border-3 border-[#1e1e18] rounded-3xl p-6 shadow-[8px_8px_0px_0px_#1e1e18] space-y-4">
            <div class="flex items-center justify-between border-b border-[#1e1e18]/10 pb-3">
                <h3 class="text-md font-black font-serif text-[#1e1e18]">Tolak Pengajuan Poin</h3>
                <button @click="rejectModalOpen = false" class="text-slate-400 hover:text-[#1e1e18] cursor-pointer">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/' + routePrefix + '/points/' + activeClaimId + '/process'" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="status" value="rejected">
                
                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Alasan Penolakan</label>
                    <textarea name="status_note" rows="4" required placeholder="Tulis alasan penolakan berkas bukti secara rinci..." 
                              class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18] leading-relaxed"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="rejectModalOpen = false" class="retro-btn-secondary px-4 py-2 text-xs cursor-pointer border border-[#1e1e18] rounded-xl">Batal</button>
                    <button type="submit" class="retro-btn-primary px-4 py-2 text-xs cursor-pointer bg-rose-100 text-[#1e1e18] border-2 border-[#1e1e18] rounded-xl shadow-[2px_2px_0px_0px_#1e1e18]">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Pemilu - ' . $election->title)
@section('page-title', 'Detail Pemilu')

@section('content')
<div class="space-y-6" x-data="{
    selectedCandidateId: null,
    selectedCandidateName: '',
    confirmModalOpen: false,
    detailModalOpen: false,
    detailCandidate: {
        name: '',
        nim: '',
        vision: '',
        mission: '',
        program_work: '',
        photo_url: ''
    },
    openDetail(candidate) {
        this.detailCandidate.name = candidate.name;
        this.detailCandidate.nim = candidate.nim || '';
        this.detailCandidate.vision = candidate.vision || '';
        this.detailCandidate.mission = candidate.mission || '';
        this.detailCandidate.program_work = candidate.program_work || '';
        this.detailCandidate.photo_url = candidate.photo ? '/storage/' + candidate.photo : '';
        this.detailModalOpen = true;
    },
    selectCandidate(id, name) {
        @if(!$hasVoted)
            this.selectedCandidateId = id;
            this.selectedCandidateName = name;
        @endif
    }
}">
    <!-- Breadcrumb / Back button -->
    <div>
        <a href="{{ route('student.elections') }}" class="retro-btn-secondary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Daftar Pemilu</span>
        </a>
    </div>

    <!-- Alert status if already voted -->
    @if($hasVoted)
        <div class="flex items-start gap-3 retro-alert-success p-5 shadow-md">
            <i data-lucide="check-circle" class="h-6 w-6 text-emerald-700 flex-shrink-0 mt-0.5 animate-bounce"></i>
            <div class="space-y-1">
                <h4 class="font-extrabold text-sm text-emerald-900">Hak Suara Telah Disalurkan</h4>
                <p class="text-xs text-emerald-800 font-semibold leading-relaxed">
                    Anda sudah memberikan hak suara Anda untuk pemilihan ini. Suara Anda telah berhasil tercatat di database secara terenkripsi dan anonim demi menjaga asas kerahasiaan. Terima kasih atas partisipasi Anda!
                </p>
            </div>
        </div>
    @endif

    <!-- Election Info Card -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="retro-sticker text-xxs font-extrabold capitalize bg-rose-100 text-rose-800 border-rose-400 mb-2 inline-block">
                    Status: Aktif Pemilihan
                </span>
                <h2 class="text-xl font-black font-serif text-[#1e1e18] mt-1">{{ $election->title }}</h2>
                <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-2 leading-relaxed">
                    {{ $election->description ?? 'Tidak ada peraturan khusus. Pilihlah dengan bijak!' }}
                </p>
                <div class="flex flex-wrap gap-4 mt-4 text-xs font-bold text-slate-600">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="clock" class="h-4 w-4 text-[#1e1e18]/60"></i>
                        <span>Mulai: {{ $election->start_date->translatedFormat('d M Y, H:i') }} WIB</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="calendar-x" class="h-4 w-4 text-[#1e1e18]/60"></i>
                        <span>Selesai: {{ $election->end_date->translatedFormat('d M Y, H:i') }} WIB</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Candidates Section -->
    <div class="space-y-4">
        <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
            <i data-lucide="users" class="h-5 w-5 text-rose-500"></i>
            <span>Pilihan Calon / Kandidat</span>
        </h3>

        @if(!$hasVoted)
            <form id="voteForm" action="{{ route('student.elections.vote', $election->id) }}" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($election->candidates as $candidate)
                        <div 
                            @click="selectCandidate({{ $candidate->id }}, '{{ addslashes($candidate->name) }}')"
                            class="retro-card p-5 flex flex-col justify-between transition-all duration-200 cursor-pointer"
                            :class="selectedCandidateId === {{ $candidate->id }} ? 'bg-[#fff1f2] border-rose-500 scale-[1.01] shadow-[6px_6px_0px_0px_#1e1e18]' : 'bg-white border-[#1e1e18] hover:translate-y-[-2px]'"
                        >
                            <div class="space-y-4">
                                <!-- Photo container -->
                                <div class="h-48 w-full rounded-2xl overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[3px_3px_0px_0px_#1e1e18] relative">
                                    @if($candidate->photo)
                                        <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center bg-rose-50">
                                            <i data-lucide="user" class="h-16 w-16 text-[#1e1e18]/25"></i>
                                        </div>
                                    @endif
                                    
                                    <!-- Selected Indicator Checkbox Overlay -->
                                    <div x-show="selectedCandidateId === {{ $candidate->id }}" class="absolute top-3 right-3 bg-emerald-500 text-white rounded-full border-2 border-[#1e1e18] p-1.5 shadow-[2px_2px_0px_0px_#1e1e18]">
                                        <i data-lucide="check" class="h-4 w-4 stroke-[3px]"></i>
                                    </div>
                                </div>

                                <!-- Candidate Basic Details -->
                                <div class="text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border border-[#1e1e18]/10 bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                        NIM: {{ $candidate->nim ?? '-' }}
                                    </span>
                                    <h4 class="font-black font-serif text-lg text-[#1e1e18] mt-1.5 leading-snug">
                                        {{ $candidate->name }}
                                    </h4>
                                </div>
                            </div>

                            <!-- Buttons inside card -->
                            <div class="mt-6 pt-4 border-t border-[#1e1e18]/10 space-y-2">
                                <button type="button" @click.stop="openDetail({{ json_encode($candidate) }})" class="retro-btn-secondary w-full py-2 text-xs cursor-pointer">
                                    <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                                    <span>Visi & Misi</span>
                                </button>
                                
                                <input type="radio" name="candidate_id" value="{{ $candidate->id }}" x-model="selectedCandidateId" class="hidden">
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-slate-50/50">
                            <i data-lucide="users-2" class="mx-auto h-12 w-12 text-[#1e1e18]/45 mb-3"></i>
                            <h4 class="text-base font-black font-serif text-[#1e1e18]">Kandidat Belum Tersedia</h4>
                            <p class="text-xs font-semibold text-slate-450 mt-1">Saat ini belum ada kandidat yang terdaftar di pemilu ini.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Submit Button Bar -->
                @if($election->candidates->isNotEmpty())
                    <div class="flex justify-center pt-4">
                        <button type="button" 
                                @click.prevent="if(selectedCandidateId) { confirmModalOpen = true } else { alert('Pilih salah satu kandidat terlebih dahulu dengan mengeklik kartu calon!') }" 
                                class="retro-btn-primary py-3 px-8 text-base shadow-[6px_6px_0px_0px_#1e1e18] cursor-pointer"
                                :class="!selectedCandidateId ? 'opacity-60 cursor-not-allowed' : ''">
                            <i data-lucide="fingerprint" class="h-5 w-5"></i>
                            <span>Kirim Hak Suara Saya</span>
                        </button>
                    </div>
                @endif
            </form>
        @else
            <!-- Display Mode Only (Read Only for Voted Student) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($election->candidates as $candidate)
                    <div class="retro-card p-5 flex flex-col justify-between bg-white border-[#1e1e18]">
                        <div class="space-y-4">
                            <!-- Photo container -->
                            <div class="h-48 w-full rounded-2xl overflow-hidden bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[3px_3px_0px_0px_#1e1e18] relative">
                                @if($candidate->photo)
                                    <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center bg-rose-50">
                                        <i data-lucide="user" class="h-16 w-16 text-[#1e1e18]/25"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Candidate Details -->
                            <div class="text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full border border-[#1e1e18]/10 bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    NIM: {{ $candidate->nim ?? '-' }}
                                </span>
                                <h4 class="font-black font-serif text-lg text-[#1e1e18] mt-1.5 leading-snug">
                                    {{ $candidate->name }}
                                </h4>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#1e1e18]/10">
                            <button type="button" @click.stop="openDetail({{ json_encode($candidate) }})" class="retro-btn-secondary w-full py-2 text-xs cursor-pointer">
                                <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                                <span>Lihat Visi & Misi</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- DETAIL CANDIDATE MODAL -->
    <div x-show="detailModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-2xl rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18] overflow-y-auto max-h-[90vh]">
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="user-check" class="h-5 w-5 text-rose-500"></i>
                    <span>Profil Calon & Visi Misi</span>
                </h3>
                <button @click="detailModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row gap-5 items-center sm:items-start border-b border-[#1e1e18]/10 pb-5">
                    <div class="h-28 w-28 rounded-2xl overflow-hidden bg-white border-2 border-[#1e1e18] flex-shrink-0 flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                        <template x-if="detailCandidate.photo_url">
                            <img :src="detailCandidate.photo_url" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!detailCandidate.photo_url">
                            <div class="h-full w-full flex items-center justify-center bg-rose-50">
                                <i data-lucide="user" class="h-10 w-10 text-[#1e1e18]/20"></i>
                            </div>
                        </template>
                    </div>
                    <div class="text-center sm:text-left">
                        <h4 class="font-black font-serif text-xl text-[#1e1e18]" x-text="detailCandidate.name"></h4>
                        <p class="text-xs font-bold text-slate-400 mt-1" x-text="'NIM: ' + detailCandidate.nim"></p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <h5 class="text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest">Visi Calon</h5>
                        <div class="mt-1.5 p-4 rounded-xl border border-[#1e1e18]/10 bg-slate-50 text-xs font-semibold leading-relaxed whitespace-pre-line text-[#2d2d2a]" x-text="detailCandidate.vision || 'Tidak ada visi terdaftar.'"></div>
                    </div>

                    <div>
                        <h5 class="text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest">Misi Calon</h5>
                        <div class="mt-1.5 p-4 rounded-xl border border-[#1e1e18]/10 bg-slate-50 text-xs font-semibold leading-relaxed whitespace-pre-line text-[#2d2d2a]" x-text="detailCandidate.mission || 'Tidak ada misi terdaftar.'"></div>
                    </div>

                    <div>
                        <h5 class="text-xs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest">Program Kerja Unggulan</h5>
                        <div class="mt-1.5 p-4 rounded-xl border border-[#1e1e18]/10 bg-slate-50 text-xs font-semibold leading-relaxed whitespace-pre-line text-[#2d2d2a]" x-text="detailCandidate.program_work || 'Tidak ada program kerja terdaftar.'"></div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 pt-5 mt-6 border-t border-[#1e1e18]/15">
                <button type="button" @click="detailModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- DOUBLE CONFIRMATION MODAL -->
    <div x-show="confirmModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[8px_8px_0px_0px_#1e1e18]">
            <div class="text-center space-y-4">
                <!-- Icon warning -->
                <div class="mx-auto h-12 w-12 rounded-full bg-rose-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18] mb-2 animate-bounce">
                    <i data-lucide="alert-triangle" class="h-6 w-6 text-rose-600"></i>
                </div>
                
                <h3 class="text-lg font-black font-serif text-[#1e1e18]">Konfirmasi Pilihan Anda</h3>
                
                <p class="text-xs font-semibold text-slate-500 leading-relaxed">
                    Apakah Anda yakin ingin menyalurkan suara Anda kepada:<br>
                    <span class="block text-sm font-black text-[#1e1e18] mt-2 font-serif" x-text="selectedCandidateName"></span>
                </p>

                <div class="p-3 bg-amber-50 rounded-xl border border-amber-300 text-[10px] text-amber-800 font-extrabold leading-snug">
                    <i data-lucide="info" class="h-3.5 w-3.5 inline mr-1 text-amber-600 align-text-bottom"></i>
                    PILIHAN INI TIDAK DAPAT DIUBAH ATAU DIULANGI SETELAH DIKIRIMKAN.
                </div>
            </div>

            <div class="flex items-center justify-center gap-3 mt-6 pt-4 border-t border-[#1e1e18]/15">
                <button type="button" @click="confirmModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                <button type="button" 
                        @click="document.getElementById('voteForm').submit(); confirmModalOpen = false;" 
                        class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer bg-emerald-300! text-emerald-950! border-emerald-500! hover:bg-emerald-400!">
                    <span>Kirim Suara Sekarang</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

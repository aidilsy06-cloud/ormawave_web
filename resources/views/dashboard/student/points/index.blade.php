@extends('layouts.dashboard')

@section('title', 'Poin Keaktifan Mahasiswa')
@section('page-title', 'Poin Keaktifan')

@section('content')
<div class="space-y-6 font-semibold">
    <!-- Header -->
    <div>
        <h2 class="text-xl font-black font-serif text-[#1e1e18]">Rekam Jejak Keaktifan Non-Akademik</h2>
        <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Ajukan bukti partisipasi Anda dalam kepengurusan, kepanitiaan, seminar, atau prestasi untuk mengumpulkan poin keaktifan resmi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Total Points & Form -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Total Points Card -->
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-lime-100 p-6 shadow-[6px_6px_0px_0px_#1e1e18] flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-xxs font-extrabold uppercase text-lime-800 tracking-wider">Total Poin Disetujui</span>
                    <h3 class="text-3xl font-black font-serif text-[#1e1e18]">{{ $totalPoints }} <span class="text-lg font-sans font-bold text-[#1e1e18]/80">Poin</span></h3>
                </div>
                <div class="h-14 w-14 rounded-2xl bg-white border-2 border-[#1e1e18] flex items-center justify-center shadow-[2px_2px_0px_0px_#1e1e18]">
                    <i data-lucide="crown" class="h-8 w-8 text-lime-600 animate-bounce"></i>
                </div>
            </div>

            <!-- Point Matrix Guide -->
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-5 shadow-[4px_4px_0px_0px_#1e1e18]">
                <h4 class="text-xs font-extrabold uppercase text-[#1e1e18] tracking-widest border-b border-[#1e1e18]/15 pb-2 mb-3">Panduan Matriks Poin</h4>
                <div class="space-y-2 text-xxs text-slate-700">
                    <div class="flex items-center justify-between">
                        <span>🏆 Prestasi / Penghargaan</span>
                        <span class="bg-white border border-[#1e1e18] px-1.5 py-0.5 rounded font-black text-slate-800">+25 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>👥 Kepengurusan Organisasi</span>
                        <span class="bg-white border border-[#1e1e18] px-1.5 py-0.5 rounded font-black text-slate-800">+20 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>📋 Kepanitiaan Kegiatan</span>
                        <span class="bg-white border border-[#1e1e18] px-1.5 py-0.5 rounded font-black text-slate-800">+15 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>🛠️ Peserta Pelatihan / Workshop</span>
                        <span class="bg-white border border-[#1e1e18] px-1.5 py-0.5 rounded font-black text-slate-800">+10 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>🎤 Peserta Seminar / Webinar</span>
                        <span class="bg-white border border-[#1e1e18] px-1.5 py-0.5 rounded font-black text-slate-800">+5 Poin</span>
                    </div>
                </div>
            </div>

            <!-- Submit Claim Form -->
            <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
                <h3 class="text-xs font-extrabold uppercase text-[#1e1e18] tracking-widest border-b border-[#1e1e18]/15 pb-2 mb-4">Ajukan Poin Baru</h3>

                <form action="{{ route('student.points.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Nama Kegiatan / Jabatan</label>
                        <input type="text" name="title" required placeholder="Contoh: Panitia Polbeng Fest 2026" 
                               class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18]">
                    </div>

                    <div>
                        <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Kategori Kegiatan</label>
                        <select name="category" required 
                                class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18]">
                            <option value="prestasi">Prestasi / Penghargaan (25 Poin)</option>
                            <option value="pengurus">Kepengurusan Organisasi (20 Poin)</option>
                            <option value="kepanitiaan">Kepanitiaan Kegiatan (15 Poin)</option>
                            <option value="pelatihan">Peserta Pelatihan / Workshop (10 Poin)</option>
                            <option value="seminar">Peserta Seminar / Webinar (5 Poin)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xxs font-extrabold text-[#1e1e18] uppercase tracking-wider mb-1">Unggah Bukti (PDF, JPG, PNG)</label>
                        <input type="file" name="proof" required 
                               class="block w-full text-xs p-2.5 border-2 border-[#1e1e18] rounded-xl focus:outline-none bg-white font-bold text-[#1e1e18]">
                        <span class="text-[9px] text-slate-400 mt-1 block">Maks. 2MB (Sertifikat / Surat Keputusan / Surat Keterangan)</span>
                    </div>

                    <button type="submit" class="retro-btn-primary w-full py-3 text-xs flex items-center justify-center gap-1.5 cursor-pointer shadow-[3px_3px_0px_0px_#1e1e18]">
                        <i data-lucide="upload-cloud" class="h-4 w-4"></i>
                        <span>Kirim Pengajuan</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Claims History -->
        <div class="lg:col-span-2 rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
            <h3 class="text-xs font-extrabold uppercase text-[#1e1e18] tracking-widest border-b border-[#1e1e18]/15 pb-2 mb-4">Riwayat Pengajuan Poin</h3>

            @if($claims->isEmpty())
                <div class="py-12 text-center border-2 border-dashed border-[#1e1e18]/25 rounded-2xl bg-[#fffbeb]/30">
                    <i data-lucide="award" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                    <h3 class="text-sm font-black font-serif text-[#1e1e18]">Belum Ada Pengajuan</h3>
                    <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1 max-w-sm mx-auto">
                        Anda belum mengajukan klaim poin keaktifan. Gunakan formulir di samping untuk mengajukan kegiatan pertama Anda.
                    </p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($claims as $claim)
                        @php
                            $badgeColor = 'bg-yellow-100 text-yellow-800 border-yellow-300';
                            $statusLabel = 'Pending';
                            if ($claim->status === 'approved') {
                                $badgeColor = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                                $statusLabel = 'Disetujui';
                            } elseif ($claim->status === 'rejected') {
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
                                    <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase border rounded-md {{ $catColor }}">
                                        {{ $catLabel }}
                                    </span>
                                    <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase border rounded-md {{ $badgeColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-bold">{{ $claim->created_at->translatedFormat('d M Y') }}</span>
                                </div>
                                <h4 class="text-sm font-black text-[#1e1e18] mt-2">{{ $claim->title }}</h4>
                                
                                @if($claim->status === 'rejected' && $claim->status_note)
                                    <div class="mt-2 text-xxs font-semibold bg-rose-50 border border-rose-200 text-rose-800 p-2 rounded-xl">
                                        <strong>Alasan Penolakan:</strong> {{ $claim->status_note }}
                                    </div>
                                @endif

                                @if($claim->status === 'approved' && $claim->processor)
                                    <span class="text-[9px] text-slate-400 font-bold block mt-1">Diverifikasi oleh: {{ $claim->processor->name }} pada {{ $claim->processed_at->translatedFormat('d M Y') }}</span>
                                @endif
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
                        {{ $claims->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

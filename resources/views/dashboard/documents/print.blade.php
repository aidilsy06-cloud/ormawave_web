<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Surat: {{ strtoupper(str_replace('_', ' ', $documentRequest->type)) }}</title>
    
    <!-- Google Font for Letter layout -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css'])

    <style>
        @media print {
            body {
                background: white !important;
                background-image: none !important;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
        }
        body {
            font-family: 'Outfit', sans-serif;
        }
        /* Draft watermark */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 5rem;
            font-weight: 950;
            color: rgba(239, 68, 68, 0.12);
            border: 10px dashed rgba(239, 68, 68, 0.15);
            padding: 1rem 3rem;
            pointer-events: none;
            text-transform: uppercase;
            letter-spacing: 0.5rem;
            z-index: 0;
            white-space: nowrap;
        }
    </style>
</head>
<body class="bg-[#fbfbf6] p-4 sm:p-8 flex flex-col items-center">

    <!-- Floating Action Buttons (no-print) -->
    <div class="no-print w-full max-w-4xl flex items-center justify-between mb-6 bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18]">
        <button onclick="window.history.back()" class="retro-btn-secondary py-1.5! px-4! text-xs! cursor-pointer">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali</span>
        </button>
        <div class="flex gap-3">
            @if($documentRequest->status === 'approved')
                <button onclick="window.print()" class="retro-btn-primary py-1.5! px-4! text-xs! cursor-pointer bg-emerald-300! text-emerald-950! border-emerald-500! hover:bg-emerald-400!">
                    <i data-lucide="printer" class="h-4 w-4"></i>
                    <span>Cetak / Simpan PDF</span>
                </button>
            @else
                <span class="retro-sticker text-xxs font-extrabold capitalize retro-sticker-pink">
                    Draft / Belum Disetujui
                </span>
            @endif
        </div>
    </div>

    <!-- Official Letter Container -->
    <div class="print-container relative w-full max-w-4xl bg-white border-2 border-[#1e1e18] p-8 md:p-12 shadow-[6px_6px_0px_0px_#1e1e18] min-h-[1100px] flex flex-col justify-between overflow-hidden">
        
        <!-- Watermark for draft or rejected status -->
        @if($documentRequest->status !== 'approved')
            <div class="watermark">D R A F T</div>
        @endif

        <div>
            <!-- Letterhead (Kop Surat) -->
            <div class="flex items-center gap-6 border-b-4 border-[#1e1e18] pb-6 mb-8 text-center md:text-left">
                <!-- Left: logo placeholder or official stamp -->
                <div class="h-20 w-20 flex-shrink-0 border-2 border-[#1e1e18] rounded-xl flex items-center justify-center p-2 shadow-[2px_2px_0px_0px_#1e1e18] bg-[#fffbeb]">
                    @if($documentRequest->ormawa && $documentRequest->ormawa->logo)
                        <img src="{{ asset('storage/' . $documentRequest->ormawa->logo) }}" class="h-full w-full object-contain">
                    @else
                        <i data-lucide="waves" class="h-10 w-10 text-rose-500"></i>
                    @endif
                </div>
                
                <!-- Main Header details -->
                <div class="flex-grow space-y-0.5">
                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 leading-tight">Politeknik Negeri Bengkalis</h4>
                    @if($documentRequest->type === 'aktif_organisasi' && $documentRequest->ormawa)
                        <h2 class="text-lg font-serif font-black text-[#1e1e18] uppercase tracking-wide leading-tight">
                            {{ $documentRequest->ormawa->name }}
                        </h2>
                        <p class="text-[10px] font-bold text-slate-500">
                            Sekretariat: Kampus Politeknik Negeri Bengkalis, Jalan Bathin Alam, Sungai Alam, Bengkalis, Riau 28711
                        </p>
                    @else
                        <h2 class="text-lg font-serif font-black text-[#1e1e18] uppercase tracking-wide leading-tight">
                            Dewan Perwakilan Mahasiswa / MPM
                        </h2>
                        <p class="text-[10px] font-bold text-slate-500">
                            Lembaga Legislatif Mahasiswa, Kampus Politeknik Negeri Bengkalis, Riau
                        </p>
                    @endif
                </div>
            </div>

            <!-- Letter Metadata -->
            <div class="space-y-6">
                <!-- Date and Reference Number -->
                <div class="flex justify-between items-start text-xs font-bold">
                    <div>
                        <p class="text-slate-400 uppercase tracking-widest text-[10px]">Nomor Surat</p>
                        <p class="text-[#1e1e18] mt-0.5">
                            {{ str_pad($documentRequest->id, 3, '0', STR_PAD_LEFT) }}/E-SURAT/{{ $documentRequest->ormawa ? strtoupper($documentRequest->ormawa->slug) : 'MPM' }}/{{ $documentRequest->created_at->format('m/Y') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-slate-400 uppercase tracking-widest text-[10px]">Tanggal Pengajuan</p>
                        <p class="text-[#1e1e18] mt-0.5">{{ $documentRequest->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                </div>

                <!-- Main Title -->
                <div class="text-center py-4">
                    <h1 class="text-xl font-serif font-black text-[#1e1e18] underline tracking-wide">
                        @if($documentRequest->type === 'aktif_organisasi')
                            SURAT KETERANGAN AKTIF ORGANISASI
                        @else
                            SURAT PENGANTAR / IZIN KEGIATAN
                        @endif
                    </h1>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest">
                        Perihal: {{ $documentRequest->purpose }}
                    </p>
                </div>

                <!-- Letter Body (Dynamic rendering based on type) -->
                <div class="text-xs font-semibold text-slate-700 leading-relaxed space-y-6 pt-4 text-justify">
                    @if($documentRequest->type === 'aktif_organisasi')
                        <p>
                            Yang bertanda tangan di bawah ini, pengurus harian <strong>{{ $documentRequest->ormawa->name }}</strong> Politeknik Negeri Bengkalis, menerangkan dengan sebenarnya bahwa mahasiswa berikut:
                        </p>
                        
                        <!-- Student details box -->
                        <div class="bg-slate-50 border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18] space-y-2 w-full max-w-lg mx-auto my-4 text-xs">
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Nama Lengkap</span>
                                <span class="col-span-2 text-[#1e1e18] font-black">: {{ $documentRequest->user->name }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">NIM</span>
                                <span class="col-span-2 text-[#1e1e18] font-black">: {{ $documentRequest->user->nim ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Organisasi</span>
                                <span class="col-span-2 text-[#1e1e18] font-black">: {{ $documentRequest->ormawa->name }}</span>
                            </div>
                        </div>

                        <p>
                            Adalah benar anggota pengurus aktif pada periode masa bakti berjalan. Yang bersangkutan senantiasa berkontribusi aktif dalam menjalankan roda keorganisasian dengan dedikasi tinggi.
                        </p>
                        
                        <p>
                            Demikian surat keterangan ini diterbitkan atas permohonan yang bersangkutan untuk dipergunakan sebagai kelengkapan administrasi <strong>{{ $documentRequest->purpose }}</strong>. Harap pihak yang berkepentingan dapat maklum.
                        </p>
                    @else
                        <!-- Izin Kegiatan -->
                        <p>
                            Dengan hormat,<br>
                            Sehubungan dengan rencana pelaksanaan program kerja organisasi mahasiswa <strong>{{ $documentRequest->ormawa->name }}</strong> Politeknik Negeri Bengkalis, kami mengajukan permohonan rekomendasi / izin kegiatan/sarana dengan rincian perihal sebagai berikut:
                        </p>

                        <!-- Activity details box -->
                        <div class="bg-slate-50 border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[3px_3px_0px_0px_#1e1e18] space-y-3 w-full max-w-xl mx-auto my-4 text-xs">
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Nama Kegiatan</span>
                                <span class="col-span-2 text-[#1e1e18] font-black">: {{ $documentRequest->purpose }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Deskripsi Kegiatan</span>
                                <span class="col-span-2 text-[#1e1e18] font-black">: {{ $documentRequest->content }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Pengaju / Ormawa</span>
                                <span class="col-span-2 text-[#1e1e18] font-black">: {{ $documentRequest->ormawa->name }}</span>
                            </div>
                        </div>

                        <p>
                            Kami mengharapkan dukungan dan kerja sama dari seluruh pihak berwenang demi kelancaran kegiatan kemahasiswaan tersebut. Seluruh persiapan teknis akan disesuaikan dengan protokol dan peraturan kampus yang berlaku.
                        </p>

                        <p>
                            Demikian permohonan ini kami sampaikan. Atas perhatian, arahan, dan kebijaksanaan Bapak/Ibu, kami mengucapkan terima kasih.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Signatures Area (Bottom of letter) -->
        <div class="flex justify-end pt-12">
            <div class="text-center w-64 space-y-2 relative">
                <p class="text-xs font-bold">
                    Bengkalis, {{ $documentRequest->processed_at ? $documentRequest->processed_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                </p>
                <p class="text-xs font-extrabold text-[#1e1e18] uppercase tracking-wide">
                    @if($documentRequest->type === 'aktif_organisasi')
                        Ketua Umum {{ $documentRequest->ormawa ? $documentRequest->ormawa->slug : '' }}
                    @else
                        Auditor MPM / Kemahasiswaan
                    @endif
                </p>

                <!-- Digital Signature / Stamp -->
                <div class="h-24 w-full flex items-center justify-center relative my-1">
                    @if($documentRequest->status === 'approved' && $documentRequest->signed_path)
                        <img src="{{ asset('storage/' . $documentRequest->signed_path) }}" class="max-h-full max-w-full object-contain mix-blend-multiply select-none">
                    @else
                        <div class="h-16 w-32 border border-dashed border-[#1e1e18]/25 rounded flex items-center justify-center text-[10px] font-bold text-slate-400 select-none">
                            ( Belum Ditandatangani )
                        </div>
                    @endif
                </div>

                <p class="text-xs font-black text-[#1e1e18] underline">
                    {{ $documentRequest->processor ? $documentRequest->processor->name : '_________________________' }}
                </p>
                @if($documentRequest->processor && $documentRequest->processor->nim)
                    <p class="text-[10px] font-bold text-slate-400 mt-0.5">NIM: {{ $documentRequest->processor->nim }}</p>
                @endif
            </div>
        </div>
        
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

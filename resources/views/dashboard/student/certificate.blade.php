<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Sertifikat - {{ $registration->event->title }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800;900&family=Playfair+Display:ital,wght@0,700;0,900;1,700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f6f6f2;
        }
        .serif-font {
            font-family: 'Playfair Display', serif;
        }
        /* Custom Neobrutalist Shadow */
        .retro-shadow {
            box-shadow: 12px 12px 0px 0px #1e1e18;
        }
        /* Print rules */
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            body {
                background-color: #ffffff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                position: absolute;
                top: 0;
                left: 0;
                width: 297mm;
                height: 210mm;
                padding: 15mm;
                box-sizing: border-box;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #ffffff !important;
            }
            .certificate-card {
                width: 100% !important;
                height: 100% !important;
                box-shadow: none !important;
                border: 4px solid #1e1e18 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-4 sm:p-8">

    <!-- Top floating print button bar (hidden in print) -->
    <div class="no-print w-full max-w-5xl mb-6 flex items-center justify-between bg-white border-2 border-[#1e1e18] p-4 rounded-2xl shadow-[4px_4px_0px_0px_#1e1e18]">
        <div class="flex items-center gap-2">
            <div class="h-8 w-8 rounded-lg bg-emerald-100 border-2 border-[#1e1e18] flex items-center justify-center">
                <i data-lucide="award" class="h-4.5 w-4.5 text-emerald-700"></i>
            </div>
            <div>
                <h4 class="text-sm font-black text-[#1e1e18]">E-Sertifikat Resmi</h4>
                <p class="text-[10px] text-slate-500 font-semibold">Tercatat pada sistem dengan kode verifikasi sah.</p>
            </div>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="retro-btn-primary px-4 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                <i data-lucide="printer" class="h-4 w-4"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
            <button onclick="window.close()" class="retro-btn-secondary px-4 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                <i data-lucide="x" class="h-4 w-4"></i>
                <span>Tutup Halaman</span>
            </button>
        </div>
    </div>

    <!-- Certificate Container -->
    <div class="print-container w-full max-w-5xl">
        <!-- Certificate Card -->
        <div class="certificate-card relative overflow-hidden rounded-[32px] border-4 border-[#1e1e18] bg-white p-8 md:p-12 retro-shadow flex flex-col justify-between aspect-[1.414/1] w-full box-border">
            
            <!-- Neobrutalist Decorative Accents -->
            <!-- Top Right Corner Badge -->
            <div class="absolute -top-6 -right-6 h-24 w-24 bg-rose-200 border-4 border-[#1e1e18] rotate-12 flex items-center justify-center">
                <i data-lucide="sparkles" class="h-8 w-8 text-[#1e1e18] mt-4 mr-4"></i>
            </div>
            
            <!-- Bottom Left Accent Circle -->
            <div class="absolute -bottom-10 -left-10 h-28 w-28 rounded-full bg-yellow-200 border-4 border-[#1e1e18]"></div>

            <!-- Header Section -->
            <div class="flex items-start justify-between border-b-4 border-[#1e1e18] pb-6">
                <div class="flex items-center gap-4">
                    <!-- Ormawa Logo -->
                    <div class="h-16 w-16 rounded-2xl bg-white border-3 border-[#1e1e18] flex items-center justify-center p-1.5 shadow-[3px_3px_0px_0px_#1e1e18]">
                        @if($registration->event->ormawa->logo)
                            <img src="{{ Str::startsWith($registration->event->ormawa->logo, ['http://', 'https://']) ? $registration->event->ormawa->logo : asset('storage/' . $registration->event->ormawa->logo) }}" 
                                 alt="{{ $registration->event->ormawa->name }} Logo" class="h-full w-full object-contain">
                        @else
                            <span class="text-xl font-extrabold text-slate-500">{{ substr($registration->event->ormawa->name, 0, 2) }}</span>
                        @endif
                    </div>
                    <div>
                        <h1 class="text-xl font-black tracking-tight text-[#1e1e18] uppercase">{{ $registration->event->ormawa->name }}</h1>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-0.5">Politeknik Negeri Bengkalis</p>
                    </div>
                </div>
                
                <!-- Polbeng Logo / Brand Text -->
                <div class="text-right">
                    <span class="font-serif italic font-black text-2xl text-[#1e1e18] tracking-tighter">ormawave.</span>
                    <span class="block text-[8px] font-extrabold text-slate-400 uppercase tracking-widest mt-0.5">Campus Activity Network</span>
                </div>
            </div>

            <!-- Body Section -->
            <div class="my-auto py-8 text-center space-y-6">
                <div>
                    <h2 class="serif-font italic font-black text-4xl md:text-5xl text-[#1e1e18]">Sertifikat Penghargaan</h2>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-rose-500 mt-2">Diberikan Kepada</p>
                </div>

                <div class="space-y-1.5">
                    <h3 class="text-2xl md:text-3xl font-black font-serif text-[#1e1e18] border-b-2 border-dashed border-[#1e1e18] pb-1.5 inline-block px-12 uppercase">{{ $registration->user->name }}</h3>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-1">NIM: {{ $registration->user->nim }}</p>
                </div>

                <div class="max-w-2xl mx-auto">
                    <p class="text-xs font-semibold text-slate-700 leading-relaxed">
                        Atas partisipasi aktif dan kontribusinya sebagai <strong class="text-[#1e1e18] font-black text-sm uppercase bg-yellow-100 border border-yellow-400 px-2 py-0.5 rounded">Peserta</strong> dalam kegiatan:
                    </p>
                    <h4 class="text-lg font-black font-serif text-[#1e1e18] mt-2 uppercase tracking-wide">
                        "{{ $registration->event->title }}"
                    </h4>
                    <p class="text-[10px] text-slate-500 font-bold mt-1.5">
                        yang diselenggarakan pada tanggal {{ $registration->event->start_date->translatedFormat('d F Y') }} di {{ $registration->event->location }}.
                    </p>
                </div>
            </div>

            <!-- Footer Signatures Section -->
            <div class="flex items-end justify-between border-t-4 border-[#1e1e18] pt-6">
                <!-- Left signature: Date and Verification Details -->
                <div class="text-left text-[10px] font-semibold text-slate-500 space-y-1">
                    <div>
                        <span class="block font-bold text-slate-400 uppercase">Kode Sertifikat:</span>
                        <span class="font-black text-[#1e1e18] text-xs">{{ $certificate->certificate_code }}</span>
                    </div>
                    <div>
                        <span class="block font-bold text-slate-400 uppercase">Verifikasi Keaslian:</span>
                        <span class="font-mono text-[9px] text-slate-400 select-all">{{ $certificate->verification_hash }}</span>
                    </div>
                </div>

                <!-- Right signature: Representative -->
                <div class="text-center w-64">
                    <span class="block text-[10px] text-slate-400 font-extrabold uppercase">Ketua Panitia / Ormawa</span>
                    <!-- Fake signature space -->
                    <div class="h-14 flex items-center justify-center font-serif italic text-rose-500 text-lg py-1 font-bold">
                        <span>{{ $registration->event->ormawa->name }}</span>
                    </div>
                    <span class="block text-xs font-black text-[#1e1e18] border-t-2 border-[#1e1e18] pt-1 uppercase">Pengurus {{ $registration->event->ormawa->category }}</span>
                    <span class="block text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Politeknik Negeri Bengkalis</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Initialize Lucide icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>

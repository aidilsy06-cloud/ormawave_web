@extends('layouts.dashboard')

@section('title', 'Daftar Peserta Event - ' . $event->title)
@section('page-title', 'Daftar Peserta')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb / Back button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('ormawa.events') }}" class="retro-btn-secondary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Kelola Event</span>
        </a>
        
        <div class="flex gap-2">
            <a href="{{ route('ormawa.events.presence', $event->id) }}" class="retro-btn-primary py-2 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
                <i data-lucide="key" class="h-4 w-4"></i>
                <span>Kelola Kode Kehadiran</span>
            </a>
        </div>
    </div>

    <!-- Event Summary Card -->
    <div class="relative overflow-hidden rounded-3xl border-2 border-[#1e1e18] bg-[#fffbeb] p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div>
            <span class="retro-sticker text-xxs font-extrabold capitalize bg-rose-100 text-rose-800 border-rose-400 mb-2 inline-block">
                {{ $event->status }}
            </span>
            <h2 class="text-xl font-black font-serif text-[#1e1e18] mt-1">{{ $event->title }}</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">
                Total Pendaftar: <strong class="text-[#1e1e18]">{{ $registrations->total() }} Mahasiswa</strong> 
                | Hadir: <strong class="text-emerald-700">{{ $event->registrations()->where('status', 'attended')->count() }}</strong>
                | Belum Hadir: <strong class="text-amber-700">{{ $event->registrations()->where('status', 'registered')->count() }}</strong>
            </p>
        </div>
    </div>

    <!-- Participants Table Card -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Mahasiswa / NIM</th>
                        <th class="py-3 px-4">Tanggal Daftar</th>
                        <th class="py-3 px-4">Status Kehadiran</th>
                        <th class="py-3 px-4">E-Sertifikat</th>
                        <th class="py-3 px-4 text-right">Konfirmasi Kehadiran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold">
                    @forelse($registrations as $index => $reg)
                        @php
                            $user = $reg->user;
                            $cert = $reg->certificate;
                        @endphp
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <!-- Index -->
                            <td class="py-4 px-4 text-xs font-extrabold text-slate-400">
                                {{ ($registrations->currentPage() - 1) * $registrations->perPage() + $index + 1 }}
                            </td>
                            <!-- User Details -->
                            <td class="py-4 px-4">
                                <div class="font-black text-[#1e1e18] text-sm">{{ $user->name }}</div>
                                <div class="text-[11px] text-[#2d2d2a]/60 mt-0.5">NIM: {{ $user->nim }} | {{ $user->email }}</div>
                            </td>
                            <!-- Date Registered -->
                            <td class="py-4 px-4 text-xs text-slate-500">
                                {{ $reg->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <!-- Attendance Status -->
                            <td class="py-4 px-4">
                                @if($reg->status === 'attended')
                                    <span class="retro-sticker bg-emerald-100 text-emerald-800 border-emerald-400 text-xxs capitalize">Hadir</span>
                                @else
                                    <span class="retro-sticker bg-amber-100 text-amber-800 border-amber-400 text-xxs capitalize">Belum Hadir</span>
                                @endif
                            </td>
                            <!-- Certificate info -->
                            <td class="py-4 px-4 text-xs">
                                @if($reg->status === 'attended' && $cert)
                                    <div class="flex flex-col">
                                        <span class="font-black text-[#1e1e18] text-[10px] bg-slate-100 px-2 py-0.5 rounded border border-[#1e1e18]/20 inline-block w-fit">
                                            {{ $cert->certificate_code }}
                                        </span>
                                        <span class="text-[9px] text-slate-400 mt-1 truncate max-w-[120px]" title="{{ $cert->verification_hash }}">
                                            Hash: {{ substr($cert->verification_hash, 0, 10) }}...
                                        </span>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Belum diterbitkan</span>
                                @endif
                            </td>
                            <!-- Manual toggle action button -->
                            <td class="py-4 px-4 text-right">
                                <form action="{{ route('ormawa.events.participants.toggle', ['event' => $event->id, 'registration' => $reg->id]) }}" method="POST">
                                    @csrf
                                    @if($reg->status === 'attended')
                                        <button type="submit" class="retro-btn-secondary px-3 py-1.5 text-xxs bg-[#fff1f2] text-rose-700 hover:bg-rose-50 border-rose-300 cursor-pointer">
                                            <i data-lucide="user-x" class="h-3.5 w-3.5 mr-1 inline"></i>
                                            <span>Batalkan Hadir</span>
                                        </button>
                                    @else
                                        <button type="submit" class="retro-btn-primary px-3 py-1.5 text-xxs bg-[#e8f5e9] text-[#2e7d32] hover:bg-[#c8e6c9] border-[#2e7d32] cursor-pointer">
                                            <i data-lucide="user-check" class="h-3.5 w-3.5 mr-1 inline"></i>
                                            <span>Tandai Hadir</span>
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="users" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Pendaftar</h3>
                                <span class="text-xs font-semibold">Belum ada mahasiswa yang mendaftar untuk menghadiri kegiatan ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $registrations->links() }}
        </div>
    </div>
</div>
@endsection

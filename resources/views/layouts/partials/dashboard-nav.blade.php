@if (Auth::user()->isSuperAdmin())
    <!-- Super Admin Links -->
    <div class="px-3 py-1.5 text-xs font-black text-[#1e1e18]/60 uppercase tracking-widest font-serif mb-2">
        Super Admin Control
    </div>
    
    <a href="{{ route('dashboard.admin') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('dashboard.admin') ? 'bg-[#fbcfe8] text-[#831843] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#fbcfe8]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="layout-dashboard" class="h-5 w-5 flex-shrink-0"></i>
        <span>Dashboard Admin</span>
    </a>
    
    <a href="{{ route('admin.ormawas') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('admin.ormawas') ? 'bg-[#fbcfe8] text-[#831843] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#fbcfe8]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="building-2" class="h-5 w-5 flex-shrink-0"></i>
        <span>Kelola Ormawa</span>
    </a>
    
    <a href="{{ route('admin.users') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('admin.users') ? 'bg-[#fbcfe8] text-[#831843] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#fbcfe8]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="users" class="h-5 w-5 flex-shrink-0"></i>
        <span>Kelola User & Role</span>
    </a>

    <a href="{{ route('admin.broadcasts.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('admin.broadcasts.*') ? 'bg-[#fbcfe8] text-[#831843] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#fbcfe8]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="megaphone" class="h-5 w-5 flex-shrink-0"></i>
        <span>Kirim Pengumuman</span>
    </a>

    <a href="{{ route('admin.points.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('admin.points.*') ? 'bg-[#fbcfe8] text-[#831843] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#fbcfe8]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="award" class="h-5 w-5 flex-shrink-0"></i>
        <span>Audit Poin Keaktifan</span>
    </a>
@elseif (Auth::user()->isOrmawaAdmin())
    <!-- Ormawa Admin Links -->
    <div class="px-3 py-1.5 text-xs font-black text-[#1e1e18]/60 uppercase tracking-widest font-serif mb-2 truncate">
        {{ Auth::user()->ormawa ? Auth::user()->ormawa->name : 'Ormawa Admin' }}
    </div>
    
    <a href="{{ route('dashboard.ormawa') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('dashboard.ormawa') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="layout-dashboard" class="h-5 w-5 flex-shrink-0"></i>
        <span>Profil Ormawa</span>
    </a>
    
    <a href="{{ route('ormawa.members') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.members') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="users-2" class="h-5 w-5 flex-shrink-0"></i>
        <span>BPH & Anggota</span>
    </a>
    
    <a href="{{ route('ormawa.events') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.events') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="calendar" class="h-5 w-5 flex-shrink-0"></i>
        <span>Kelola Event</span>
    </a>
    
    <a href="{{ route('ormawa.documentations') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.documentations') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="image" class="h-5 w-5 flex-shrink-0"></i>
        <span>Galeri Dokumentasi</span>
    </a>
    
    <a href="{{ route('ormawa.lpj') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.lpj') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="file-text" class="h-5 w-5 flex-shrink-0"></i>
        <span>Laporan LPJ</span>
    </a>
    
    <a href="{{ route('ormawa.recruitment') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.recruitment') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="user-plus" class="h-5 w-5 flex-shrink-0"></i>
        <span>Pendaftaran Anggota</span>
    </a>
    
    <a href="{{ route('ormawa.elections.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.elections.*') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="vote" class="h-5 w-5 flex-shrink-0"></i>
        <span>Pemilu / E-Voting</span>
    </a>
    
    <a href="{{ route('ormawa.finance.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.finance.*') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="wallet" class="h-5 w-5 flex-shrink-0"></i>
        <span>Kelola Keuangan</span>
    </a>

    <a href="{{ route('ormawa.documents.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.documents.*') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="file-text" class="h-5 w-5 flex-shrink-0"></i>
        <span>Layanan E-Surat</span>
    </a>

    @if(Auth::user()->ormawa)
        <a href="{{ route('ormawa.broadcasts.index') }}" 
           class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('ormawa.broadcasts.*') ? 'bg-[#e0f2fe] text-[#0369a1] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#e0f2fe]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
            <i data-lucide="megaphone" class="h-5 w-5 flex-shrink-0"></i>
            <span>Kirim Pengumuman</span>
        </a>
    @endif
@elseif (Auth::user()->role === 'mpm')
    <!-- MPM Links -->
    <div class="px-3 py-1.5 text-xs font-black text-[#1e1e18]/60 uppercase tracking-widest font-serif mb-2">
        Menu MPM
    </div>
    
    <a href="{{ route('dashboard.mpm') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('dashboard.mpm') ? 'bg-[#f7fee7] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#f7fee7]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="layout-dashboard" class="h-5 w-5 flex-shrink-0"></i>
        <span>Dashboard MPM</span>
    </a>

    <a href="{{ route('mpm.documents.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('mpm.documents.*') ? 'bg-[#f7fee7] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#f7fee7]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="file-check" class="h-5 w-5 flex-shrink-0"></i>
        <span>Audit E-Surat</span>
    </a>

    <a href="{{ route('mpm.broadcasts.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('mpm.broadcasts.*') ? 'bg-[#f7fee7] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#f7fee7]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="megaphone" class="h-5 w-5 flex-shrink-0"></i>
        <span>Kirim Pengumuman</span>
    </a>

    <a href="{{ route('mpm.points.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('mpm.points.*') ? 'bg-[#f7fee7] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#f7fee7]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="award" class="h-5 w-5 flex-shrink-0"></i>
        <span>Audit Poin Keaktifan</span>
    </a>
@else
    <!-- Student Links -->
    <div class="px-3 py-1.5 text-xs font-black text-[#1e1e18]/60 uppercase tracking-widest font-serif mb-2">
        Menu Mahasiswa
    </div>
    
    <a href="{{ route('dashboard.student') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('dashboard.student') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="calendar-check" class="h-5 w-5 flex-shrink-0"></i>
        <span>Event Terdaftar</span>
    </a>
    
    <a href="{{ route('student.applications') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('student.applications') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="file-signature" class="h-5 w-5 flex-shrink-0"></i>
        <span>Pendaftaran Saya</span>
    </a>
    
    <a href="{{ route('student.my_organizations') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('student.my_organizations') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="building" class="h-5 w-5 flex-shrink-0"></i>
        <span>Organisasiku</span>
    </a>
    
    <a href="{{ route('student.elections') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('student.elections*') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="vote" class="h-5 w-5 flex-shrink-0"></i>
        <span>Pemilu / E-Voting</span>
    </a>
    
    <a href="{{ route('student.documents.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('student.documents.*') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="file-signature" class="h-5 w-5 flex-shrink-0"></i>
        <span>Layanan E-Surat</span>
    </a>

    <a href="{{ route('student.points.index') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('student.points.*') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="award" class="h-5 w-5 flex-shrink-0"></i>
        <span>Poin Keaktifan</span>
    </a>

    <a href="{{ route('student.profile') }}" 
       class="group flex items-center px-4 py-2.5 text-sm font-bold rounded-xl transition-all duration-200 mb-2 gap-3 {{ Request::routeIs('student.profile') ? 'bg-[#ecfccb] text-[#3f6212] border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]' : 'text-[#2d2d2a] hover:bg-[#ecfccb]/20 border-2 border-transparent hover:border-[#1e1e18]' }}">
        <i data-lucide="user-cog" class="h-5 w-5 flex-shrink-0"></i>
        <span>Edit Profil</span>
    </a>
@endif

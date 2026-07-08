<!DOCTYPE html>
<html lang="id" class="h-full bg-[#fbfbf6] text-[#1e1e18]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pusat Ormawa Polbeng') | Ormawa Wave</title>
    
    <!-- Google Fonts: Outfit & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Tailwind CSS v4 & AlpineJS for interactive elements -->
    @vite(['resources/css/app.css'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>
    @yield('styles')
</head>
<body class="flex flex-col min-h-screen">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-40 w-full bg-white border-b-2 border-[#1e1e18]" x-data="{ open: false }">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                    <i data-lucide="waves" class="h-6 w-6 text-rose-500"></i>
                    <span class="font-serif text-2xl font-black lowercase text-[#1e1e18] tracking-tight">ormawave<span class="text-rose-500">.</span></span>
                </a>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-xs font-bold uppercase tracking-wider transition-colors {{ Request::routeIs('home') ? 'text-rose-500 underline decoration-2 underline-offset-4' : 'text-[#1e1e18] hover:text-rose-500' }}">Home</a>
                    <a href="{{ route('ormawa.index') }}" class="text-xs font-bold uppercase tracking-wider transition-colors {{ Request::routeIs('ormawa.*') ? 'text-rose-500 underline decoration-2 underline-offset-4' : 'text-[#1e1e18] hover:text-rose-500' }}">Ormawa</a>
                    <a href="{{ route('events.index') }}" class="text-xs font-bold uppercase tracking-wider transition-colors {{ Request::routeIs('events.*') ? 'text-rose-500 underline decoration-2 underline-offset-4' : 'text-[#1e1e18] hover:text-rose-500' }}">Event</a>
                    <a href="{{ route('documentations.index') }}" class="text-xs font-bold uppercase tracking-wider transition-colors {{ Request::routeIs('documentations.index') ? 'text-rose-500 underline decoration-2 underline-offset-4' : 'text-[#1e1e18] hover:text-rose-500' }}">Galeri</a>
                </nav>
            </div>

            <!-- Action buttons -->
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="retro-btn-secondary py-2! px-4! text-xs!">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        <span>Dashboard</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="retro-btn-primary bg-[#ffe4e6]! text-[#9f1239]! py-2! px-4! text-xs! cursor-pointer">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-wider text-[#1e1e18] hover:text-rose-500 transition mr-2">Login</a>
                    <a href="{{ route('register') }}" class="retro-btn-primary py-2! px-4! text-xs!">
                        Daftar Mahasiswa
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex md:hidden">
                <button type="button" @click="open = !open" class="text-[#1e1e18] hover:text-rose-500">
                    <span class="sr-only">Open main menu</span>
                    <i x-show="!open" data-lucide="menu" class="h-6 w-6"></i>
                    <i x-show="open" data-lucide="x" class="h-6 w-6" x-cloak></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="open" x-cloak class="md:hidden border-t-2 border-[#1e1e18] bg-white px-4 py-4 space-y-3"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-base font-semibold text-[#1e1e18] hover:bg-[#fff1f2] hover:text-rose-500">Home</a>
            <a href="{{ route('ormawa.index') }}" class="block rounded-lg px-3 py-2 text-base font-semibold text-[#1e1e18] hover:bg-[#fff1f2] hover:text-rose-500">Ormawa</a>
            <a href="{{ route('events.index') }}" class="block rounded-lg px-3 py-2 text-base font-semibold text-[#1e1e18] hover:bg-[#fff1f2] hover:text-rose-500">Event</a>
            <a href="{{ route('documentations.index') }}" class="block rounded-lg px-3 py-2 text-base font-semibold text-[#1e1e18] hover:bg-[#fff1f2] hover:text-rose-500">Galeri</a>
            
            <hr class="border-[#1e1e18] my-2">
            
            @auth
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-base font-semibold text-[#1e1e18] hover:bg-[#f0f9ff] hover:text-blue-500">
                    <i data-lucide="layout-dashboard" class="h-5 w-5 text-blue-500"></i>
                    <span>Dashboard</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-base font-semibold text-rose-500 hover:bg-[#fff1f2]">
                        <i data-lucide="log-out" class="h-5 w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-base font-semibold text-[#1e1e18] hover:bg-[#fff1f2] hover:text-rose-500">Login</a>
                <a href="{{ route('register') }}" class="block rounded-lg bg-rose-100 border-2 border-[#1e1e18] px-3 py-2 text-base font-semibold text-[#1e1e18] text-center hover:bg-rose-200">Daftar Mahasiswa</a>
            @endauth
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        <!-- Toast Alerts -->
        @if (session('success') || session('error') || session('info') || $errors->any())
            <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="flex items-center gap-3 retro-alert-success p-4 shadow-lg animate-fade-in" x-data="{ show: true }" x-show="show">
                        <i data-lucide="check-circle" class="h-5 w-5 flex-shrink-0 text-emerald-700"></i>
                        <div class="text-sm font-bold flex-grow text-emerald-800">{{ session('success') }}</div>
                        <button @click="show = false" class="text-emerald-700 hover:text-emerald-950 cursor-pointer">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="flex items-center gap-3 retro-alert-error p-4 shadow-lg animate-fade-in" x-data="{ show: true }" x-show="show">
                        <i data-lucide="alert-triangle" class="h-5 w-5 flex-shrink-0 text-rose-700"></i>
                        <div class="text-sm font-bold flex-grow text-rose-800">{{ session('error') }}</div>
                        <button @click="show = false" class="text-rose-700 hover:text-rose-955 cursor-pointer">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                @endif
                @if (session('info'))
                    <div class="flex items-center gap-3 retro-alert-info p-4 shadow-lg animate-fade-in" x-data="{ show: true }" x-show="show">
                        <i data-lucide="info" class="h-5 w-5 flex-shrink-0 text-blue-700"></i>
                        <div class="text-sm font-bold flex-grow text-blue-800">{{ session('info') }}</div>
                        <button @click="show = false" class="text-blue-700 hover:text-blue-955 cursor-pointer">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="retro-alert-error p-4 shadow-lg animate-fade-in" x-data="{ show: true }" x-show="show">
                        <div class="flex items-center gap-3 mb-2">
                            <i data-lucide="alert-circle" class="h-5 w-5 text-rose-700"></i>
                            <div class="text-sm font-extrabold text-rose-850">Terjadi Kesalahan Pengisian:</div>
                            <button @click="show = false" class="ml-auto text-rose-700 hover:text-rose-955 cursor-pointer">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                        <ul class="list-disc list-inside text-xs text-rose-800 space-y-1 pl-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t-2 border-[#1e1e18] bg-white py-12 text-[#2d2d2a]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                <div class="md:col-span-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4 hover:scale-105 transition-transform duration-300">
                        <i data-lucide="waves" class="h-6 w-6 text-rose-500"></i>
                        <span class="font-serif text-2xl font-black lowercase text-[#1e1e18] tracking-tight">ormawave<span class="text-rose-500">.</span></span>
                    </a>
                    <p class="text-sm max-w-md text-[#2d2d2a] font-medium leading-relaxed">
                        Pusat Organisasi Mahasiswa Politeknik Negeri Bengkalis. Menghubungkan, menginspirasi, dan memberdayakan kreativitas mahasiswa melalui satu platform terpadu.
                    </p>
                </div>
                <div>
                    <h3 class="text-xs font-extrabold text-[#1e1e18] tracking-wider uppercase mb-4">Tautan</h3>
                    <ul class="space-y-2 text-sm font-semibold">
                        <li><a href="{{ route('ormawa.index') }}" class="text-[#2d2d2a] hover:text-rose-500 transition">Daftar Ormawa</a></li>
                        <li><a href="{{ route('events.index') }}" class="text-[#2d2d2a] hover:text-rose-500 transition">Jadwal Event</a></li>
                        <li><a href="{{ route('documentations.index') }}" class="text-[#2d2d2a] hover:text-rose-500 transition">Dokumentasi</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xs font-extrabold text-[#1e1e18] tracking-wider uppercase mb-4">Hubungi Kami</h3>
                    <p class="text-sm text-[#2d2d2a] font-medium mb-2 leading-relaxed">Jl. Bathin Alam, Sungai Alam, Bengkalis, Riau 28711</p>
                    <p class="text-sm font-bold text-[#1e1e18]">Email: <a href="mailto:ormawa@polbeng.ac.id" class="text-rose-500 hover:underline">ormawa@polbeng.ac.id</a></p>
                </div>
            </div>
            <div class="mt-8 border-t border-[#1e1e18]/20 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-bold text-[#1e1e18]">
                <span>&copy; {{ date('Y') }} Politeknik Negeri Bengkalis. All rights reserved.</span>
                <span class="text-rose-500">Crafted beautifully for Polbeng Ormawa.</span>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>

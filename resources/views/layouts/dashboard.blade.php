<!DOCTYPE html>
<html lang="id" class="h-full bg-[#fbfbf6] text-[#1e1e18]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | ormawave. admin</title>
    
    <!-- Google Fonts: Outfit & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Tailwind CSS v4 & AlpineJS -->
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
<body class="h-full" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 flex md:hidden" role="dialog" aria-modal="true">
            <!-- Backdrop overlay -->
            <div x-show="sidebarOpen"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-[#1e1e18]/60 backdrop-blur-sm" @click="sidebarOpen = false"></div>

            <!-- Sidebar panel -->
            <div x-show="sidebarOpen"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="relative flex w-full max-w-xs flex-1 flex-col bg-[#fffbeb] border-r-2 border-[#1e1e18] pt-5 pb-4">
                
                <!-- Close Button -->
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" @click="sidebarOpen = false" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full bg-white border-2 border-[#1e1e18] shadow-[2px_2px_0px_0px_#1e1e18]">
                        <i data-lucide="x" class="h-5 w-5 text-[#1e1e18]"></i>
                    </button>
                </div>

                <!-- Brand -->
                <div class="flex flex-shrink-0 items-center px-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                        <i data-lucide="waves" class="h-6 w-6 text-rose-500"></i>
                        <span class="font-serif text-2xl font-black lowercase text-[#1e1e18] tracking-tight">ormawave<span class="text-rose-500">.</span></span>
                    </a>
                </div>
                
                <!-- Navigation -->
                <div class="mt-5 h-0 flex-1 overflow-y-auto px-2">
                    <nav class="space-y-1">
                        @include('layouts.partials.dashboard-nav')
                    </nav>
                </div>
            </div>
        </div>

        <!-- Desktop Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex w-64 flex-col border-r-2 border-[#1e1e18] bg-[#fffbeb]">
                <div class="flex h-16 flex-shrink-0 items-center px-6 bg-white border-b-2 border-[#1e1e18]">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                        <i data-lucide="waves" class="h-6 w-6 text-rose-500"></i>
                        <span class="font-serif text-2xl font-black lowercase text-[#1e1e18] tracking-tight">ormawave<span class="text-rose-500">.</span></span>
                    </a>
                </div>
                <div class="flex flex-1 flex-col overflow-y-auto pt-5 pb-4 px-3">
                    <nav class="flex-1 space-y-1">
                        @include('layouts.partials.dashboard-nav')
                    </nav>
                </div>
                <!-- Logged in User info footer in sidebar -->
                <div class="border-t-2 border-[#1e1e18] p-4 bg-white flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-100 text-rose-700 font-bold border-2 border-[#1e1e18] shadow-[1px_1px_0px_0px_#1e1e18]">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate text-[#1e1e18]">{{ Auth::user()->name }}</p>
                            <span class="text-xs text-[#2d2d2a]/80 font-bold capitalize">{{ str_replace('_', ' ', Auth::user()->role) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content area -->
        <div class="flex flex-1 flex-col overflow-hidden">
            <!-- Top bar -->
            <div class="flex h-16 flex-shrink-0 border-b-2 border-[#1e1e18] bg-white px-4 md:px-6 justify-between items-center z-10">
                <!-- Hamburger on Mobile -->
                <button type="button" @click="sidebarOpen = true" class="text-[#1e1e18] md:hidden">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <div class="flex-grow">
                    <h1 class="text-xl font-black font-serif text-[#1e1e18] hidden md:block">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Link back to public site -->
                    <a href="{{ route('home') }}" class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#2d2d2a] hover:text-rose-500 transition">
                        <i data-lucide="globe" class="h-4 w-4"></i>
                        <span>Portal Utama</span>
                    </a>
                    
                    <span class="h-5 w-px bg-[#1e1e18]/25"></span>

                    <!-- Logout button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="retro-btn-secondary py-1.5! px-3! text-xs! cursor-pointer">
                            <i data-lucide="log-out" class="h-3.5 w-3.5 text-rose-500"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Page Inner Content -->
            <main class="flex-1 overflow-y-auto p-4 md:p-8">
                <!-- Toast Alerts in Dashboard -->
                @if (session('success') || session('error') || $errors->any())
                    <div class="mb-6 space-y-3">
                        @if (session('success'))
                            <div class="flex items-center gap-3 retro-alert-success p-4 shadow-md" x-data="{ show: true }" x-show="show">
                                <i data-lucide="check-circle" class="h-5 w-5 text-emerald-700"></i>
                                <div class="text-sm font-bold flex-grow text-emerald-800">{{ session('success') }}</div>
                                <button @click="show = false" class="text-emerald-700 hover:text-emerald-950">
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="flex items-center gap-3 retro-alert-error p-4 shadow-md" x-data="{ show: true }" x-show="show">
                                <i data-lucide="alert-triangle" class="h-5 w-5 text-rose-700"></i>
                                <div class="text-sm font-bold flex-grow text-rose-800">{{ session('error') }}</div>
                                <button @click="show = false" class="text-rose-700 hover:text-rose-955">
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="retro-alert-error p-4 shadow-md" x-data="{ show: true }" x-show="show">
                                <div class="flex items-center gap-3 mb-2">
                                    <i data-lucide="alert-circle" class="h-5 w-5 text-rose-700"></i>
                                    <div class="text-sm font-extrabold text-rose-850">Terjadi Kesalahan:</div>
                                    <button @click="show = false" class="ml-auto text-rose-700 hover:text-rose-955">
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
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>

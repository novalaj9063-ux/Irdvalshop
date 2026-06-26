<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Irdvalshop - @yield('title', 'Anime & Gaming Gear')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Tailwind CSS (CDN Fallback) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Rajdhani', 'sans-serif'],
                            display: ['Orbitron', 'sans-serif'],
                        },
                        colors: {
                            neon: {
                                blue: '#00f3ff',
                                purple: '#bc13fe',
                                pink: '#ff003c',
                            }
                        }
                    }
                }
            }
        </script>

        <!-- AlpineJS (CDN) -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            body {
                background-color: #0b0f19;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(188, 19, 254, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(0, 243, 255, 0.1) 0px, transparent 50%);
                background-attachment: fixed;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-200 flex flex-col min-h-screen selection:bg-neon-purple selection:text-white">
        
        <!-- Main Navbar -->
        <nav class="sticky top-0 z-50 bg-[#0b0f19]/80 backdrop-blur-md border-b border-gray-800 shadow-[0_4px_30px_rgba(0,0,0,0.5)]">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20 gap-8">
                    
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="{{ route('home') }}" class="flex items-center gap-1 group">
                            <span class="text-3xl font-display font-black tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-neon-purple to-neon-blue group-hover:drop-shadow-[0_0_10px_rgba(188,19,254,0.8)] transition-all duration-300">IRDVAL</span>
                            <span class="text-xs font-display tracking-[0.3em] text-neon-pink absolute -bottom-2 left-1 uppercase drop-shadow-[0_0_5px_rgba(255,0,60,0.8)]">Noval</span>
                        </a>
                    </div>

                    <!-- Middle Links -->
                    <div class="hidden lg:flex items-center space-x-8 font-bold tracking-widest uppercase text-sm text-gray-400">
                        <a href="{{ route('home') }}" class="hover:text-neon-blue hover:drop-shadow-[0_0_8px_rgba(0,243,255,0.8)] transition-all">Beranda</a>
                        <a href="{{ route('products.index') }}" class="hover:text-neon-purple hover:drop-shadow-[0_0_8px_rgba(188,19,254,0.8)] transition-all flex items-center gap-2">Toko <i class="fas fa-chevron-down text-[10px]"></i></a>
                        <a href="#" class="hover:text-neon-pink hover:drop-shadow-[0_0_8px_rgba(255,0,60,0.8)] transition-all">Kontak</a>
                    </div>

                    <!-- Search Bar -->
                    <div class="flex-1 max-w-md hidden md:block">
                        <form action="{{ route('products.index') }}" method="GET" class="relative group">
                            <input type="text" name="search" placeholder="Cari produk..." 
                                class="w-full bg-[#121826] border border-gray-700 text-gray-200 rounded-lg pl-10 pr-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-neon-blue focus:border-neon-blue transition-all placeholder-gray-600 font-display text-sm tracking-wider shadow-inner">
                            <i class="fas fa-radar absolute left-3 top-3 text-gray-500 group-focus-within:text-neon-blue transition-colors animate-pulse"></i>
                        </form>
                    </div>

                    <!-- Right Navigation -->
                    <div class="flex items-center space-x-5">
                        
                        <!-- Icons -->
                        <div class="flex items-center space-x-5 text-gray-400">
                            <a href="{{ route('cart.index') }}" class="hover:text-neon-pink hover:drop-shadow-[0_0_8px_rgba(255,0,60,0.8)] relative transition-all">
                                <i class="fas fa-shopping-cart text-xl"></i>
                                @auth
                                    @if(auth()->user()->carts->count() > 0)
                                        <span class="absolute -top-2 -right-2 bg-neon-pink text-white text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center shadow-[0_0_10px_rgba(255,0,60,0.8)]">
                                            {{ auth()->user()->carts->sum('quantity') }}
                                        </span>
                                    @endif
                                @endauth
                            </a>
                        </div>
                        
                        <div class="hidden sm:flex items-center space-x-4 pl-5 border-l border-gray-800">
                            @auth
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 text-gray-300 hover:text-white transition-colors font-bold tracking-wider uppercase text-sm">
                                        <div class="w-8 h-8 rounded-md bg-gradient-to-br from-neon-purple to-neon-blue text-white flex items-center justify-center font-display font-black text-sm shadow-[0_0_10px_rgba(188,19,254,0.5)]">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </div>
                                        <span>{{ auth()->user()->name }}</span>
                                        <i class="fas fa-caret-down text-neon-blue"></i>
                                    </button>
                                    
                                    <div x-show="open" x-transition class="absolute right-0 mt-3 w-56 bg-[#121826] border border-gray-700/50 rounded-lg shadow-2xl shadow-neon-purple/20 py-2 z-50 backdrop-blur-xl">
                                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-400 hover:bg-[#1e293b] hover:text-neon-blue font-bold tracking-widest uppercase transition-colors">
                                            <i class="fas fa-box w-5 text-neon-purple"></i> Pesanan Saya
                                        </a>
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-400 hover:bg-[#1e293b] hover:text-neon-blue font-bold tracking-widest uppercase transition-colors">
                                            <i class="fas fa-cog w-5 text-neon-purple"></i> Pengaturan
                                        </a>
                                        <div class="border-t border-gray-800 my-1"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-400 hover:bg-[#1e293b] hover:text-neon-pink font-bold tracking-widest uppercase transition-colors">
                                                <i class="fas fa-power-off w-5 text-neon-pink"></i> Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-400 hover:text-neon-blue font-bold tracking-widest uppercase text-sm transition-all hover:drop-shadow-[0_0_5px_rgba(0,243,255,0.8)]">Masuk</a>
                                <a href="{{ route('register') }}" class="bg-transparent border border-neon-purple text-neon-purple hover:bg-neon-purple/20 hover:text-white px-5 py-2 rounded-lg font-bold tracking-widest uppercase text-sm transition-all shadow-[0_0_10px_rgba(188,19,254,0.2)] hover:shadow-[0_0_15px_rgba(188,19,254,0.5)]">Daftar</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Search -->
            <div class="md:hidden px-4 pb-4">
                <form action="{{ route('products.index') }}" method="GET" class="relative group">
                    <input type="text" name="search" placeholder="Cari produk..." 
                        class="w-full bg-[#121826] border border-gray-700 text-gray-200 rounded-lg pl-10 pr-4 py-2 focus:outline-none focus:ring-1 focus:ring-neon-blue text-sm font-display tracking-wider">
                    <i class="fas fa-radar absolute left-3 top-2.5 text-gray-500 group-focus-within:text-neon-blue"></i>
                </form>
            </div>
        </nav>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-green-900/30 text-green-400 p-4 rounded-lg flex items-center border border-green-500/50 shadow-[0_0_15px_rgba(34,197,94,0.2)] font-bold tracking-wider">
                    <i class="fas fa-check-circle mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-red-900/30 text-neon-pink p-4 rounded-lg flex items-center border border-neon-pink/50 shadow-[0_0_15px_rgba(255,0,60,0.2)] font-bold tracking-wider">
                    <i class="fas fa-exclamation-triangle mr-3 text-xl"></i>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-[#0f172a] border-t border-gray-800 mt-20 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-neon-blue via-neon-purple to-neon-pink opacity-50"></div>
            <div class="max-w-[1400px] mx-auto py-12 px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center gap-1 mb-4 group">
                            <span class="text-2xl font-display font-black tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-neon-purple to-neon-blue">IRDVAL</span>
                            <span class="text-xs font-display tracking-[0.3em] text-neon-pink uppercase">Noval</span>
                        </div>
                        <p class="text-gray-400 max-w-md text-sm leading-relaxed tracking-wide font-medium">
                            Toko online terlengkap untuk action figure anime dan perlengkapan gaming. Lengkapi koleksi dan setup kamarmu bersama Irdvalshop!
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-display font-bold text-gray-200 mb-6 tracking-[0.2em] uppercase">Layanan</h3>
                        <ul class="space-y-3 font-bold text-sm tracking-wider">
                            <li><a href="#" class="text-gray-500 hover:text-neon-blue transition-colors">Pusat Bantuan</a></li>
                            <li><a href="#" class="text-gray-500 hover:text-neon-blue transition-colors">Metode Pembayaran</a></li>
                            <li><a href="#" class="text-gray-500 hover:text-neon-blue transition-colors">Lacak Pesanan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-display font-bold text-gray-200 mb-6 tracking-[0.2em] uppercase">Tentang Kami</h3>
                        <ul class="space-y-3 font-bold text-sm tracking-wider">
                            <li><a href="#" class="text-gray-500 hover:text-neon-purple transition-colors">Tentang Irdvalshop</a></li>
                            <li><a href="#" class="text-gray-500 hover:text-neon-purple transition-colors">Karir</a></li>
                            <li><a href="#" class="text-gray-500 hover:text-neon-purple transition-colors">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 border-t border-gray-800/50 pt-8 flex items-center justify-between">
                    <p class="text-sm text-gray-600 font-bold tracking-widest uppercase">
                        &copy; {{ date('Y') }} Irdvalshop. Hak Cipta Dilindungi.
                    </p>
                    <div class="flex space-x-6 text-gray-500">
                        <a href="#" class="hover:text-neon-blue hover:drop-shadow-[0_0_8px_rgba(0,243,255,0.8)] transition-all"><i class="fab fa-discord text-xl"></i></a>
                        <a href="#" class="hover:text-neon-pink hover:drop-shadow-[0_0_8px_rgba(255,0,60,0.8)] transition-all"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="hover:text-white hover:drop-shadow-[0_0_8px_rgba(255,255,255,0.8)] transition-all"><i class="fab fa-twitter text-xl"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>

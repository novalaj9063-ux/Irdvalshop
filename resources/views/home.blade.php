@extends('layouts.front')

@section('title', 'Irdvalshop - Toko Action Figure & Perlengkapan Anime')

@section('content')
<!-- Hero Slider -->
<div x-data="{ 
    currentSlide: 0, 
    slides: [
        { 
            image: 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?q=80&w=1600&auto=format&fit=crop', 
            title: 'Koleksi Action Figure Premium', 
            subtitle: 'Temukan action figure anime terlengkap & terbaik hanya di Irdvalshop.',
            badge: '🔥 NEW ARRIVAL'
        },
        { 
            image: 'https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=1600&auto=format&fit=crop', 
            title: 'Setup Kamar Anime Impianmu', 
            subtitle: 'Lampu LED, neon sign, dan aksesori gaming yang bikin kamarmu makin keren.',
            badge: '⚡ HOT DEAL'
        }
    ], 
    autoAdvance() { setInterval(() => { this.currentSlide = (this.currentSlide === this.slides.length - 1) ? 0 : this.currentSlide + 1 }, 5000) } 
}" 
x-init="autoAdvance()" 
class="relative bg-[#0b0f19] h-[500px] md:h-[580px] overflow-hidden border-b border-gray-800">
    
    <!-- Slides -->
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="currentSlide === index" 
             x-transition:enter="transition ease-out duration-700" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition ease-in duration-500" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="absolute inset-0">
            <!-- Background Image - Properly visible -->
            <img :src="slide.image" class="w-full h-full object-cover" style="opacity:0.45;">
            <!-- Dark overlay gradient -->
            <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(11,15,25,0.98) 40%, rgba(11,15,25,0.6) 70%, rgba(11,15,25,0.3) 100%);"></div>
            <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(11,15,25,0.9) 0%, transparent 50%);"></div>
            
            <!-- Content -->
            <div class="absolute inset-0 flex items-center">
                <div class="max-w-[1400px] mx-auto px-6 lg:px-8 w-full">
                    <div class="max-w-2xl">
                        <span class="inline-block py-1.5 px-4 rounded-full text-xs font-bold bg-neon-purple/30 text-neon-purple mb-5 uppercase tracking-widest border border-neon-purple/50" x-text="slide.badge"></span>
                        <h1 class="text-4xl md:text-6xl font-display font-black text-white mb-5 leading-tight" style="text-shadow: 0 0 30px rgba(0,243,255,0.4);" x-text="slide.title"></h1>
                        <p class="text-lg text-gray-300 mb-8 max-w-xl leading-relaxed" x-text="slide.subtitle"></p>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-neon-purple hover:bg-purple-700 text-white font-bold py-3.5 px-8 rounded-lg transition-all text-sm uppercase tracking-widest shadow-[0_0_20px_rgba(168,85,247,0.5)] hover:shadow-[0_0_30px_rgba(168,85,247,0.8)]">
                                <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                            </a>
                            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-transparent border-2 border-neon-blue text-neon-blue hover:bg-neon-blue hover:text-[#0b0f19] font-bold py-3.5 px-8 rounded-lg transition-all text-sm uppercase tracking-widest">
                                <i class="fas fa-eye"></i> Lihat Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Slider Controls -->
    <div class="absolute bottom-8 left-0 right-0 flex justify-center space-x-3 z-10">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="currentSlide = index" 
                    :class="{'w-10 bg-neon-purple shadow-[0_0_10px_rgba(188,19,254,0.8)]': currentSlide === index, 'w-3 bg-gray-500 hover:bg-gray-300': currentSlide !== index}" 
                    class="h-2 rounded-full transition-all duration-300"></button>
        </template>
    </div>

    <!-- Decorative neon line at bottom -->
    <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-neon-blue to-transparent opacity-50"></div>
</div>

<!-- Category Links -->
<div class="bg-[#121826] border-b border-gray-800/60">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-5">
        <div class="flex items-center overflow-x-auto gap-4 no-scrollbar pb-1">
            <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-lg bg-neon-blue/10 border border-neon-blue/30 text-neon-blue hover:bg-neon-blue/20 transition-all text-xs font-bold uppercase tracking-widest whitespace-nowrap">
                <i class="fas fa-th-large"></i> Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-lg bg-gray-800/50 border border-gray-700 text-gray-400 hover:border-neon-purple hover:text-neon-purple hover:bg-neon-purple/10 transition-all text-xs font-bold uppercase tracking-widest whitespace-nowrap">
                    <i class="fas fa-cube"></i> {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Stats Banner -->
<div class="bg-[#0f1724] border-b border-gray-800/60 py-4">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="flex items-center justify-center gap-3">
                <i class="fas fa-truck text-neon-blue text-xl"></i>
                <div class="text-left">
                    <div class="text-xs font-bold text-white">Gratis Ongkir</div>
                    <div class="text-[10px] text-gray-400">Pembelian ≥ Rp500rb</div>
                </div>
            </div>
            <div class="flex items-center justify-center gap-3">
                <i class="fas fa-shield-alt text-neon-purple text-xl"></i>
                <div class="text-left">
                    <div class="text-xs font-bold text-white">Produk Original</div>
                    <div class="text-[10px] text-gray-400">100% Bergaransi</div>
                </div>
            </div>
            <div class="flex items-center justify-center gap-3">
                <i class="fas fa-undo text-neon-pink text-xl"></i>
                <div class="text-left">
                    <div class="text-xs font-bold text-white">Retur Mudah</div>
                    <div class="text-[10px] text-gray-400">7 Hari Pengembalian</div>
                </div>
            </div>
            <div class="flex items-center justify-center gap-3">
                <i class="fas fa-headset text-yellow-400 text-xl"></i>
                <div class="text-left">
                    <div class="text-xs font-bold text-white">CS 24/7</div>
                    <div class="text-[10px] text-gray-400">Siap Membantu</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Products Section -->
<div class="py-14 relative">
    <div class="absolute top-20 left-5 w-64 h-64 bg-neon-purple rounded-full mix-blend-screen filter blur-[120px] opacity-10 pointer-events-none"></div>
    <div class="absolute bottom-20 right-5 w-80 h-80 bg-neon-blue rounded-full mix-blend-screen filter blur-[130px] opacity-10 pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="flex justify-between items-center mb-8 border-b border-gray-800 pb-4">
            <div>
                <h2 class="text-2xl font-display font-black text-white tracking-wide">🔥 Produk Unggulan</h2>
                <p class="text-gray-500 mt-1 text-sm">Pilihan terpopuler untuk koleksi Anda</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-neon-purple font-bold hover:text-white text-sm hidden sm:flex items-center gap-2 uppercase tracking-widest transition-colors border border-neon-purple/40 px-4 py-2 rounded-lg hover:border-neon-purple">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">
            @forelse ($featuredProducts->take(10) as $product)
                <div class="bg-[#1a2236] rounded-xl border border-gray-700/50 overflow-hidden hover:border-neon-purple/70 transition-all duration-300 flex flex-col group hover:-translate-y-1 hover:shadow-[0_8px_25px_rgba(168,85,247,0.2)] relative">
                    
                    <a href="{{ route('products.show', $product->slug) }}" class="relative aspect-square block bg-[#0f172a] overflow-hidden">
                        @if($product->image_path)
                            <img src="{{ Str::startsWith($product->image_path, 'http') ? $product->image_path : Storage::url($product->image_path) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-600">
                                <i class="fas fa-image text-4xl mb-2"></i>
                                <span class="text-xs">Tidak ada gambar</span>
                            </div>
                        @endif
                        
                        <!-- Category badge -->
                        <div class="absolute top-2 left-2 bg-black/60 backdrop-blur-sm text-neon-purple text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider border border-neon-purple/30">
                            {{ $product->category->name }}
                        </div>

                        @if($product->stock > 0 && $product->stock < 5)
                            <div class="absolute top-2 right-2 bg-red-500/80 text-white text-[9px] font-bold px-1.5 py-0.5 rounded uppercase">Sisa {{ $product->stock }}</div>
                        @endif
                        @if($product->stock <= 0)
                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                                <span class="text-white font-bold text-sm uppercase tracking-wider">Stok Habis</span>
                            </div>
                        @endif
                    </a>
                    
                    <div class="p-3 flex flex-col flex-grow">
                        <h3 class="text-xs font-medium text-gray-300 line-clamp-2 leading-relaxed mb-2 group-hover:text-white transition-colors">
                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        
                        <div class="mt-auto">
                            <div class="flex items-center gap-1 mb-2">
                                <i class="fas fa-star text-yellow-400 text-[10px]"></i>
                                <span class="text-[10px] text-gray-400">4.8</span>
                                <span class="text-[10px] text-gray-600">|</span>
                                <span class="text-[10px] text-gray-500">{{ rand(50,300) }} terjual</span>
                            </div>
                            <span class="text-base font-bold text-white block mb-3">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" @disabled($product->stock <= 0) class="w-full bg-neon-purple/20 border border-neon-purple/50 text-neon-purple hover:bg-neon-purple hover:text-white py-2 rounded-lg text-[11px] font-bold uppercase tracking-widest transition-all disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-1.5">
                                    <i class="fas fa-cart-plus"></i> Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-[#121826] rounded-2xl border border-dashed border-gray-700">
                    <i class="fas fa-box-open text-5xl text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-400">Belum Ada Produk</h3>
                    <p class="text-gray-500 text-sm mt-2">Produk akan segera tersedia.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-10 text-center sm:hidden">
            <a href="{{ route('products.index') }}" class="inline-block w-full bg-[#1a2236] border border-gray-700 text-gray-300 font-bold py-3 rounded-lg text-sm uppercase tracking-widest">Lihat Semua Produk</a>
        </div>
    </div>
</div>

@endsection

@extends('layouts.front')

@section('title', $product->name . ' - Irdvalshop')

@section('content')
<div class="bg-[#0b0f19] py-12 min-h-screen relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-20 left-20 w-72 h-72 bg-neon-blue rounded-full mix-blend-screen filter blur-[150px] opacity-10 pointer-events-none"></div>
    <div class="absolute bottom-20 right-20 w-96 h-96 bg-neon-pink rounded-full mix-blend-screen filter blur-[150px] opacity-10 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex mb-8 text-sm font-bold tracking-widest uppercase text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-neon-blue transition-colors">Beranda</a>
            <span class="mx-3 text-neon-purple">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-neon-blue transition-colors">Katalog</a>
            <span class="mx-3 text-neon-purple">/</span>
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-neon-blue transition-colors">{{ $product->category->name }}</a>
            <span class="mx-3 text-neon-purple">/</span>
            <span class="text-white drop-shadow-[0_0_5px_rgba(255,255,255,0.5)] truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</span>
        </nav>

        <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl shadow-[0_0_20px_rgba(0,0,0,0.6)] border border-gray-800 overflow-hidden relative">
            <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-blue via-neon-purple to-neon-pink"></div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                <!-- Product Image -->
                <div class="relative min-h-[400px] lg:min-h-[600px] bg-[#0f172a] border-b lg:border-b-0 lg:border-r border-gray-800 flex items-center justify-center p-8 group overflow-hidden">
                    <div class="absolute inset-0 bg-neon-blue opacity-5 pointer-events-none mix-blend-overlay"></div>
                    
                    @if($product->image_path)
                        <img 
                            src="{{ Str::startsWith($product->image_path, 'http') ? $product->image_path : Storage::url($product->image_path) }}" 
                            alt="{{ $product->name }}" 
                            class="max-h-[500px] max-w-full object-contain group-hover:scale-105 transition-transform duration-700"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://placehold.co/600x500/0f172a/bc13fe?text=No+Image';"
                        >
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-700">
                            <i class="fas fa-image text-6xl mb-4"></i>
                            <span class="text-sm font-display tracking-widest uppercase font-bold">Tidak Ada Gambar</span>
                        </div>
                    @endif

                    <!-- UI Elements on Image -->
                    <div class="absolute top-4 left-4 border border-neon-blue/30 bg-[#121826]/50 backdrop-blur-sm px-3 py-1 rounded text-[10px] text-neon-blue font-bold tracking-[0.2em] uppercase">
                        ID: {{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

                <!-- Product Details -->
                <div class="p-8 lg:p-12 flex flex-col bg-[#121826]">
                    <div class="inline-block bg-neon-purple/20 text-neon-purple border border-neon-purple/50 px-3 py-1 rounded text-[10px] font-bold tracking-widest uppercase mb-4 self-start shadow-[0_0_10px_rgba(188,19,254,0.2)]">
                        Kategori: {{ $product->category->name }}
                    </div>
                    
                    <h1 class="text-3xl lg:text-4xl font-display font-black text-white tracking-wide mb-4 leading-tight drop-shadow-[0_0_8px_rgba(255,255,255,0.3)]">{{ $product->name }}</h1>
                    
                    <div class="flex items-center space-x-4 text-xs font-bold uppercase tracking-widest text-gray-500 mb-8 border-b border-gray-800 pb-6">
                        <div class="flex items-center text-yellow-400">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                            <span class="text-gray-400 ml-2">4.8 ({{ rand(50, 200) }} Ulasan)</span>
                        </div>
                        <span class="text-gray-700">|</span>
                        <span>Terjual: {{ rand(100, 1000) }}+</span>
                    </div>
                    
                    <div class="mb-8">
                        <span class="text-4xl font-display font-black text-white drop-shadow-[0_0_10px_rgba(255,255,255,0.2)]">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        <!-- Status Badge -->
                        <div class="flex items-center gap-3 mt-4">
                            @if($product->stock > 0)
                                <span class="bg-green-900/30 text-green-400 text-xs font-bold px-3 py-1 rounded border border-green-500/30 uppercase tracking-widest">
                                    <i class="fas fa-check-circle mr-1"></i> Stok Tersedia
                                </span>
                            @else
                                <span class="bg-red-900/30 text-neon-pink text-xs font-bold px-3 py-1 rounded border border-neon-pink/30 uppercase tracking-widest">
                                    <i class="fas fa-times-circle mr-1"></i> Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-10">
                        <h3 class="font-display font-bold text-gray-400 mb-3 tracking-widest uppercase text-sm">Deskripsi Produk</h3>
                        <div class="text-gray-300 text-sm leading-relaxed whitespace-pre-line bg-[#0f172a] p-5 rounded-lg border border-gray-800">
                            {{ $product->description ?: 'Tidak ada deskripsi untuk produk ini.' }}
                        </div>
                    </div>

                    <form action="{{ route('cart.store') }}" method="POST" class="mt-auto bg-[#0f172a] p-6 rounded-xl border border-neon-blue/30 relative group shadow-[0_0_20px_rgba(0,243,255,0.05)]">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="absolute inset-0 bg-neon-blue/5 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>

                        <div class="flex items-center gap-6 mb-6 relative z-10">
                            <div class="flex-shrink-0">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Jumlah</label>
                                <div class="flex items-center border border-gray-700 rounded-lg bg-[#121826] overflow-hidden">
                                    <button type="button" class="px-4 py-2 bg-[#1e293b] text-gray-400 hover:text-neon-blue hover:bg-gray-800 transition-colors" onclick="document.getElementById('quantity').stepDown()">
                                        <i class="fas fa-minus text-xs"></i>
                                    </button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock > 0 ? $product->stock : 1 }}" class="w-14 bg-transparent border-none text-center font-bold text-white p-0 focus:ring-0">
                                    <button type="button" class="px-4 py-2 bg-[#1e293b] text-gray-400 hover:text-neon-blue hover:bg-gray-800 transition-colors" onclick="document.getElementById('quantity').stepUp()">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="text-xs uppercase tracking-widest font-bold">
                                <span class="text-gray-500">Stok: </span>
                                @if($product->stock > 0)
                                    <span class="text-neon-blue">{{ $product->stock }} tersedia</span>
                                @else
                                    <span class="text-neon-pink">Habis</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 relative z-10">
                            <button type="submit" @disabled($product->stock <= 0) class="flex-1 bg-neon-purple hover:bg-[#9d0be3] text-white px-6 py-4 rounded-lg font-bold uppercase tracking-widest text-sm transition-all shadow-[0_0_15px_rgba(188,19,254,0.4)] hover:shadow-[0_0_25px_rgba(188,19,254,0.7)] disabled:opacity-50 disabled:hover:shadow-none flex justify-center items-center gap-2 group/btn">
                                <i class="fas fa-cart-plus group-hover/btn:animate-bounce"></i> + Keranjang
                            </button>
                            <button type="button" @disabled($product->stock <= 0) class="flex-1 bg-transparent border-2 border-neon-blue text-neon-blue hover:bg-neon-blue hover:text-[#0b0f19] px-6 py-4 rounded-lg font-bold uppercase tracking-widest text-sm transition-all shadow-[0_0_10px_rgba(0,243,255,0.2)] hover:shadow-[0_0_20px_rgba(0,243,255,0.5)] disabled:opacity-50 disabled:hover:shadow-none flex justify-center items-center gap-2">
                                <i class="fas fa-bolt"></i> Beli Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

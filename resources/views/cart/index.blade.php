@extends('layouts.front')

@section('title', 'Keranjang Belanja - Irdvalshop')

@section('content')
<div class="bg-[#0b0f19] py-12 min-h-screen relative overflow-hidden">
    <!-- Decorative neon glow -->
    <div class="absolute top-20 left-10 w-80 h-80 bg-neon-purple rounded-full mix-blend-screen filter blur-[130px] opacity-10 pointer-events-none"></div>
    <div class="absolute bottom-20 right-10 w-80 h-80 bg-neon-blue rounded-full mix-blend-screen filter blur-[130px] opacity-10 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-display font-black text-white tracking-widest uppercase drop-shadow-[0_0_10px_rgba(255,255,255,0.2)]">
                🛒 Keranjang Saya
            </h1>
            <p class="text-gray-400 mt-1 text-sm font-medium tracking-wide">
                @if($carts->count() > 0)
                    {{ $carts->count() }} item dalam keranjang Anda
                @else
                    Keranjang Anda masih kosong
                @endif
            </p>
        </div>

        @if($carts->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Cart Items -->
                <div class="lg:col-span-8">
                    <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl border border-gray-800 overflow-hidden shadow-[0_0_20px_rgba(0,0,0,0.5)] relative">
                        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-blue via-neon-purple to-neon-pink"></div>
                        
                        <ul role="list" class="divide-y divide-gray-800/60">
                            @foreach($carts as $cart)
                                <li class="p-6 flex gap-5 items-start group hover:bg-white/5 transition-colors">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0 w-24 h-24 rounded-xl overflow-hidden bg-[#0f172a] border border-gray-700 group-hover:border-neon-purple/50 transition-all">
                                        @if($cart->product->image_path)
                                            <img 
                                                src="{{ Str::startsWith($cart->product->image_path, 'http') ? $cart->product->image_path : Storage::url($cart->product->image_path) }}" 
                                                alt="{{ $cart->product->name }}" 
                                                class="w-full h-full object-cover"
                                                loading="lazy"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-600">
                                                <i class="fas fa-image text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-1 flex flex-col sm:flex-row sm:items-start gap-4">
                                        <div class="flex-1">
                                            <!-- Category -->
                                            <span class="text-[10px] text-neon-purple font-bold uppercase tracking-widest mb-1 block">
                                                {{ $cart->product->category->name }}
                                            </span>
                                            <!-- Name -->
                                            <h3 class="text-sm font-bold text-gray-200 hover:text-white transition-colors leading-snug mb-2">
                                                <a href="{{ route('products.show', $cart->product->slug) }}">{{ $cart->product->name }}</a>
                                            </h3>
                                            <!-- Price -->
                                            <p class="text-lg font-display font-black text-white drop-shadow-[0_0_5px_rgba(255,255,255,0.2)]">
                                                Rp{{ number_format($cart->product->price, 0, ',', '.') }}
                                            </p>
                                            <!-- Stock status -->
                                            <p class="mt-2 flex items-center gap-2 text-xs font-bold uppercase tracking-wider">
                                                @if($cart->product->stock >= $cart->quantity)
                                                    <i class="fas fa-check-circle text-green-400"></i>
                                                    <span class="text-green-400">Stok Tersedia</span>
                                                @else
                                                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                                    <span class="text-yellow-400">Stok kurang (hanya {{ $cart->product->stock }} tersisa)</span>
                                                @endif
                                            </p>
                                        </div>

                                        <!-- Quantity + Delete -->
                                        <div class="flex items-center gap-3 sm:flex-col sm:items-end">
                                            <!-- Quantity form -->
                                            <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="quantity-{{ $cart->id }}" class="sr-only">Jumlah</label>
                                                <div class="flex items-center border border-gray-700 rounded-lg bg-[#0f172a] overflow-hidden">
                                                    <input 
                                                        type="number" 
                                                        id="quantity-{{ $cart->id }}" 
                                                        name="quantity" 
                                                        value="{{ $cart->quantity }}" 
                                                        min="1" 
                                                        max="{{ $cart->product->stock }}" 
                                                        class="w-14 bg-transparent border-none text-center font-bold text-white py-2 focus:ring-0 text-sm"
                                                    >
                                                </div>
                                                <button type="submit" class="text-xs text-neon-blue hover:text-white font-bold uppercase tracking-widest border border-neon-blue/30 hover:border-neon-blue px-3 py-2 rounded-lg transition-all hover:bg-neon-blue/10">
                                                    Perbarui
                                                </button>
                                            </form>

                                            <!-- Delete button -->
                                            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2.5 text-gray-500 hover:text-neon-pink hover:bg-neon-pink/10 rounded-lg transition-all border border-transparent hover:border-neon-pink/30" title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        
                        <!-- Cart footer note -->
                        <div class="px-6 py-4 bg-[#0f172a]/50 border-t border-gray-800 flex items-center justify-between">
                            <a href="{{ route('products.index') }}" class="text-neon-blue hover:text-white text-xs font-bold uppercase tracking-widest transition-colors flex items-center gap-2">
                                <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                            </a>
                            <span class="text-xs text-gray-500 font-medium">{{ $carts->count() }} produk</span>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-4">
                    <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl border border-gray-800 p-6 sm:p-8 shadow-[0_0_20px_rgba(0,0,0,0.5)] sticky top-24 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-purple to-neon-blue"></div>
                        
                        <h2 class="text-base font-display font-black text-white mb-6 tracking-widest uppercase flex items-center gap-2">
                            <i class="fas fa-receipt text-neon-purple"></i> Ringkasan Pesanan
                        </h2>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between py-3 border-b border-gray-800">
                                <dt class="text-sm text-gray-400 font-medium">Subtotal</dt>
                                <dd class="text-sm font-bold text-white">Rp{{ number_format($totalPrice, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-gray-800">
                                <dt class="text-sm text-gray-400 font-medium">Ongkos Kirim</dt>
                                <dd class="text-sm font-bold text-green-400 flex items-center gap-1">
                                    <i class="fas fa-truck text-xs"></i> Gratis
                                </dd>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-gray-800">
                                <dt class="text-sm text-gray-400 font-medium">Pajak (0%)</dt>
                                <dd class="text-sm font-bold text-gray-300">Rp0</dd>
                            </div>
                            <div class="flex items-center justify-between py-4">
                                <dt class="text-base font-display font-black text-white uppercase tracking-wider">Total</dt>
                                <dd class="text-xl font-display font-black text-neon-purple drop-shadow-[0_0_8px_rgba(188,19,254,0.5)]">
                                    Rp{{ number_format($totalPrice, 0, ',', '.') }}
                                </dd>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <div class="mt-6">
                            <a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-3 px-6 py-4 rounded-xl font-bold text-sm uppercase tracking-widest text-white bg-neon-purple hover:bg-purple-700 transition-all shadow-[0_0_20px_rgba(188,19,254,0.4)] hover:shadow-[0_0_30px_rgba(188,19,254,0.7)]">
                                <i class="fas fa-credit-card"></i> Lanjut ke Pembayaran
                            </a>
                        </div>
                        
                        <!-- Promo Code -->
                        <div class="mt-4">
                            <div class="flex items-center gap-2">
                                <input type="text" placeholder="Kode Promo" class="flex-1 bg-[#0f172a] border border-gray-700 text-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-neon-blue focus:border-neon-blue placeholder-gray-600 transition-all">
                                <button class="bg-[#1e293b] border border-gray-600 text-gray-300 hover:text-white hover:border-neon-blue px-4 py-2.5 rounded-lg text-sm font-bold uppercase tracking-widest transition-all">
                                    Pakai
                                </button>
                            </div>
                        </div>

                        <!-- Trust signals -->
                        <div class="mt-6 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs text-gray-500 font-medium">
                                <i class="fas fa-shield-alt text-neon-blue"></i>
                                <span>Pembayaran 100% aman & terenkripsi</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-gray-500 font-medium">
                                <i class="fas fa-undo text-neon-purple"></i>
                                <span>Retur mudah dalam 7 hari</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-gray-500 font-medium">
                                <i class="fas fa-truck text-green-400"></i>
                                <span>Gratis ongkir untuk semua pesanan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- Empty Cart State -->
            <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl border border-gray-800 p-16 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-blue via-neon-purple to-neon-pink"></div>
                
                <div class="inline-flex items-center justify-center w-28 h-28 rounded-full bg-[#0f172a] border border-gray-700 mb-6">
                    <i class="fas fa-shopping-cart text-5xl text-gray-600"></i>
                </div>
                <h2 class="text-2xl font-display font-black text-white tracking-widest uppercase mb-3 drop-shadow-[0_0_8px_rgba(255,255,255,0.2)]">
                    Keranjang Kosong
                </h2>
                <p class="text-gray-400 mb-8 max-w-md mx-auto text-sm leading-relaxed">
                    Anda belum menambahkan produk apapun. Jelajahi koleksi action figure & perlengkapan gaming kami!
                </p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-3 px-10 py-4 rounded-xl font-bold text-sm uppercase tracking-widest text-white bg-neon-purple hover:bg-purple-700 transition-all shadow-[0_0_20px_rgba(188,19,254,0.4)] hover:shadow-[0_0_30px_rgba(188,19,254,0.7)]">
                    <i class="fas fa-store"></i> Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

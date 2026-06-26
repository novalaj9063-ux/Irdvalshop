@extends('layouts.front')

@section('title', 'Katalog Produk - Irdvalshop')

@section('content')
<div class="bg-[#0b0f19] min-h-screen pt-6 pb-12 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-neon-purple rounded-full mix-blend-screen filter blur-[150px] opacity-10 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-neon-blue rounded-full mix-blend-screen filter blur-[150px] opacity-10 pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Breadcrumb -->
        <nav class="flex mb-6 text-sm font-bold tracking-widest uppercase text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-neon-blue transition-colors">Beranda</a>
            <span class="mx-2 text-neon-purple">/</span>
            <span class="text-neon-pink drop-shadow-[0_0_5px_rgba(255,0,60,0.5)]">Katalog</span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="w-full lg:w-[280px] flex-shrink-0">
                <div class="bg-[#121826]/80 backdrop-blur-md rounded-xl shadow-[0_0_15px_rgba(0,0,0,0.5)] border border-gray-800 p-5 sticky top-24">
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fas fa-sliders-h text-neon-blue"></i>
                        <h3 class="font-display font-black text-white text-lg tracking-widest uppercase">Filter</h3>
                    </div>
                    
                    <!-- Price Filter -->
                    <div class="border-t border-gray-800/50 py-5">
                        <div class="flex items-center justify-between mb-4 cursor-pointer group">
                            <h4 class="font-bold text-sm text-gray-300 uppercase tracking-widest group-hover:text-neon-blue transition-colors">Rentang Harga</h4>
                            <i class="fas fa-chevron-up text-gray-600 text-xs"></i>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center border border-gray-700 rounded-lg overflow-hidden bg-[#0f172a] px-3 py-2 focus-within:border-neon-blue focus-within:ring-1 focus-within:ring-neon-blue transition-all">
                                <span class="text-neon-blue text-sm font-bold mr-2">Rp</span>
                                <input type="number" placeholder="Min" class="w-full bg-transparent border-none p-0 text-sm focus:ring-0 text-gray-200 placeholder-gray-600 font-display">
                            </div>
                            <div class="flex items-center border border-gray-700 rounded-lg overflow-hidden bg-[#0f172a] px-3 py-2 focus-within:border-neon-pink focus-within:ring-1 focus-within:ring-neon-pink transition-all">
                                <span class="text-neon-pink text-sm font-bold mr-2">Rp</span>
                                <input type="number" placeholder="Max" class="w-full bg-transparent border-none p-0 text-sm focus:ring-0 text-gray-200 placeholder-gray-600 font-display">
                            </div>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="border-t border-gray-800/50 py-5">
                        <div class="flex items-center justify-between mb-4 cursor-pointer group">
                            <h4 class="font-bold text-sm text-gray-300 uppercase tracking-widest group-hover:text-neon-purple transition-colors">Kategori</h4>
                            <i class="fas fa-chevron-up text-gray-600 text-xs"></i>
                        </div>
                        <div class="space-y-3">
                            @foreach($categories as $category)
                                <label class="flex items-center group cursor-pointer">
                                    <div class="relative flex items-center justify-center w-5 h-5 mr-3">
                                        <input type="checkbox" class="peer appearance-none w-5 h-5 border border-gray-600 rounded bg-[#0f172a] checked:bg-neon-purple checked:border-neon-purple cursor-pointer transition-all" {{ request('category') == $category->slug ? 'checked' : '' }} onchange="window.location.href='{{ route('products.index', ['category' => $category->slug]) }}'">
                                        <i class="fas fa-check absolute text-white text-[10px] opacity-0 peer-checked:opacity-100 pointer-events-none"></i>
                                    </div>
                                    <span class="text-sm font-medium text-gray-400 group-hover:text-white transition-colors uppercase tracking-wider">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Condition Filter -->
                    <div class="border-t border-gray-800/50 py-5">
                        <div class="flex items-center justify-between mb-4 cursor-pointer group">
                            <h4 class="font-bold text-sm text-gray-300 uppercase tracking-widest group-hover:text-neon-blue transition-colors">Kondisi</h4>
                            <i class="fas fa-chevron-down text-gray-600 text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="flex-1">
                <div class="flex flex-col sm:flex-row items-center justify-between bg-[#121826]/80 backdrop-blur-md p-4 rounded-xl shadow-[0_0_15px_rgba(0,0,0,0.5)] border border-gray-800 mb-8 gap-4">
                    <div class="text-sm font-medium text-gray-400 tracking-wider">
                        Menampilkan <span class="font-bold text-white drop-shadow-[0_0_5px_rgba(255,255,255,0.5)]">1 - {{ $products->count() }}</span> dari <span class="font-bold text-white">{{ $products->total() }}</span> produk
                        @if(request('search')) untuk "<strong class="text-neon-pink">{{ request('search') }}</strong>" @endif
                        @if(request('category')) di "<strong class="text-neon-purple">{{ $categories->where('slug', request('category'))->first()->name ?? request('category') }}</strong>" @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest hidden sm:block">Urutkan:</span>
                        <select class="text-sm bg-[#0f172a] border border-gray-700 text-gray-300 rounded-lg focus:ring-neon-blue focus:border-neon-blue font-display tracking-wider">
                            <option>Paling Relevan</option>
                            <option>Terbaru</option>
                            <option>Harga Tertinggi</option>
                            <option>Harga Terendah</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                    @forelse ($products as $product)
                        <div class="bg-[#1e293b] rounded-xl shadow-lg border border-gray-700/50 overflow-hidden hover:border-neon-purple transition-all duration-300 flex flex-col group hover:-translate-y-1 hover:shadow-[0_10px_20px_rgba(188,19,254,0.15)] relative">
                            
                            <div class="absolute inset-0 bg-neon-purple opacity-0 group-hover:opacity-5 transition-opacity duration-300 pointer-events-none mix-blend-overlay"></div>

                            <!-- Decorative UI line -->
                            <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-neon-purple to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                            <a href="{{ route('products.show', $product->slug) }}" class="relative aspect-square block bg-[#0f172a] overflow-hidden">
                                @if($product->image_path)
                                    <img 
                                        src="{{ Str::startsWith($product->image_path, 'http') ? $product->image_path : Storage::url($product->image_path) }}" 
                                        alt="{{ $product->name }}" 
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='https://placehold.co/400x400/1e293b/bc13fe?text=No+Image';"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-600 bg-[#0f172a]">
                                        <i class="fas fa-image text-4xl mb-2"></i>
                                        <span class="text-xs">Tidak ada gambar</span>
                                    </div>
                                @endif
                                
                                <!-- Category badge -->
                                <div class="absolute top-2 left-2 bg-black/60 backdrop-blur-sm text-neon-purple text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider border border-neon-purple/30">
                                    {{ $product->category->name }}
                                </div>

                                @if($product->stock <= 0)
                                    <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                                        <span class="text-white font-bold text-sm uppercase tracking-wider">Stok Habis</span>
                                    </div>
                                @elseif($product->stock < 5)
                                    <div class="absolute top-2 right-2 bg-red-500/80 text-white text-[9px] font-bold px-1.5 py-0.5 rounded uppercase">Sisa {{ $product->stock }}</div>
                                @endif
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b] via-transparent to-transparent opacity-70"></div>
                            </a>
                            
                            <div class="p-4 flex flex-col flex-grow relative z-10">
                                <h3 class="text-sm font-medium text-gray-200 line-clamp-2 leading-relaxed mb-3 group-hover:text-white transition-colors"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                                
                                <div class="mt-auto">
                                    <div class="flex items-center gap-1 mb-1">
                                        <i class="fas fa-star text-yellow-400 text-[10px]"></i>
                                        <span class="text-[10px] text-gray-400">4.8 | {{ rand(50,400) }} terjual</span>
                                    </div>
                                    <span class="text-lg font-bold text-white block mb-3">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                                    
                                    <div class="flex items-center text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-2 border-t border-gray-800 pt-3">
                                        <i class="fas fa-check-circle text-green-400 mr-1.5"></i>
                                        <span>Stok: {{ $product->stock > 0 ? $product->stock.' tersedia' : 'Habis' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 bg-[#121826] rounded-2xl border border-dashed border-gray-700">
                            <i class="fas fa-search text-5xl text-neon-pink mb-4 animate-pulse"></i>
                            <h3 class="text-xl font-display font-bold text-gray-300 tracking-widest uppercase mb-2">Produk Tidak Ditemukan</h3>
                            <p class="text-gray-500 text-sm">Coba ubah filter pencarian Anda.</p>
                            <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center gap-2 bg-transparent border-2 border-neon-blue text-neon-blue px-6 py-2 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-neon-blue hover:text-[#0b0f19] transition-all shadow-[0_0_10px_rgba(0,243,255,0.2)]">
                                <i class="fas fa-sync-alt"></i> Hapus Filter
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

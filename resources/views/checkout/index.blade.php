@extends('layouts.front')

@section('title', 'Checkout - Irdvalshop')

@section('content')
<div class="bg-[#0b0f19] py-12 min-h-screen relative overflow-hidden">
    <div class="absolute top-20 right-10 w-80 h-80 bg-neon-purple rounded-full mix-blend-screen filter blur-[130px] opacity-10 pointer-events-none"></div>
    <div class="absolute bottom-20 left-10 w-80 h-80 bg-neon-blue rounded-full mix-blend-screen filter blur-[130px] opacity-10 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-8">
            <h1 class="text-3xl font-display font-black text-white tracking-widest uppercase drop-shadow-[0_0_10px_rgba(255,255,255,0.2)]">
                🔒 Checkout
            </h1>
            <p class="text-gray-400 mt-1 text-sm font-medium tracking-wide">Lengkapi data pengiriman dan pembayaran Anda</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Shipping & Payment -->
                <div class="lg:col-span-7 space-y-8">

                    <!-- Alamat Pengiriman -->
                    <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl border border-gray-800 overflow-hidden shadow-[0_0_20px_rgba(0,0,0,0.5)] relative">
                        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-blue to-neon-purple"></div>
                        <div class="p-6 border-b border-gray-800 bg-[#0f172a]/50">
                            <h2 class="text-base font-display font-black text-white tracking-widest uppercase flex items-center gap-3">
                                <span class="bg-neon-purple w-7 h-7 rounded-full flex items-center justify-center text-sm text-white shadow-[0_0_10px_rgba(188,19,254,0.5)]">1</span>
                                Alamat Pengiriman
                            </h2>
                        </div>
                        <div class="p-6">
                            <label for="shipping_address" class="block text-xs font-bold text-gray-400 mb-3 uppercase tracking-widest">Alamat Lengkap</label>
                            <textarea id="shipping_address" name="shipping_address" rows="4" required 
                                class="w-full bg-[#0f172a] border border-gray-700 text-gray-200 rounded-lg px-4 py-3 focus:ring-1 focus:ring-neon-blue focus:border-neon-blue placeholder-gray-600 text-sm transition-all"
                                placeholder="Contoh: Jl. Merdeka No. 10, RT 05/RW 03, Kel. Menteng, Kec. Menteng, Jakarta Pusat, DKI Jakarta, 10310">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            @error('shipping_address')
                                <p class="mt-2 text-sm text-neon-pink font-bold"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl border border-gray-800 overflow-hidden shadow-[0_0_20px_rgba(0,0,0,0.5)] relative">
                        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-purple to-neon-pink"></div>
                        <div class="p-6 border-b border-gray-800 bg-[#0f172a]/50">
                            <h2 class="text-base font-display font-black text-white tracking-widest uppercase flex items-center gap-3">
                                <span class="bg-neon-blue w-7 h-7 rounded-full flex items-center justify-center text-sm text-[#0b0f19] font-black shadow-[0_0_10px_rgba(0,243,255,0.5)]">2</span>
                                Metode Pembayaran
                            </h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Credit Card -->
                            <label class="relative flex cursor-pointer rounded-xl border border-gray-700 bg-[#0f172a] p-5 hover:border-neon-purple transition-all group">
                                <input type="radio" name="payment_method" value="credit_card" class="sr-only peer" required {{ old('payment_method') == 'credit_card' ? 'checked' : '' }}>
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-bold text-gray-200 flex items-center gap-3 peer-checked:text-neon-purple group-hover:text-white transition-colors">
                                            <i class="fas fa-credit-card text-neon-blue text-lg"></i> Kartu Kredit / Debit
                                        </span>
                                        <span class="mt-1 text-xs text-gray-500">Bayar aman dengan kartu Visa, Mastercard, atau JCB</span>
                                    </span>
                                </span>
                                <i class="fas fa-check-circle text-neon-purple text-xl opacity-0 peer-checked:opacity-100 transition-opacity self-center"></i>
                            </label>

                            <!-- Bank Transfer -->
                            <label class="relative flex cursor-pointer rounded-xl border border-gray-700 bg-[#0f172a] p-5 hover:border-neon-purple transition-all group">
                                <input type="radio" name="payment_method" value="bank_transfer" class="sr-only peer" {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-bold text-gray-200 flex items-center gap-3 group-hover:text-white transition-colors">
                                            <i class="fas fa-university text-neon-purple text-lg"></i> Transfer Bank
                                        </span>
                                        <span class="mt-1 text-xs text-gray-500">Transfer langsung ke rekening BCA, Mandiri, atau BNI</span>
                                    </span>
                                </span>
                                <i class="fas fa-check-circle text-neon-purple text-xl opacity-0 peer-checked:opacity-100 transition-opacity self-center"></i>
                            </label>

                            <!-- COD -->
                            <label class="relative flex cursor-pointer rounded-xl border border-gray-700 bg-[#0f172a] p-5 hover:border-neon-purple transition-all group">
                                <input type="radio" name="payment_method" value="cod" class="sr-only peer" {{ old('payment_method') == 'cod' ? 'checked' : '' }}>
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-bold text-gray-200 flex items-center gap-3 group-hover:text-white transition-colors">
                                            <i class="fas fa-money-bill-wave text-green-400 text-lg"></i> Bayar di Tempat (COD)
                                        </span>
                                        <span class="mt-1 text-xs text-gray-500">Bayar tunai saat pesanan tiba di alamat Anda</span>
                                    </span>
                                </span>
                                <i class="fas fa-check-circle text-neon-purple text-xl opacity-0 peer-checked:opacity-100 transition-opacity self-center"></i>
                            </label>

                            @error('payment_method')
                                <p class="mt-2 text-sm text-neon-pink font-bold"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-5">
                    <div class="bg-[#121826]/80 backdrop-blur-md rounded-2xl border border-gray-800 sticky top-28 shadow-[0_0_20px_rgba(0,0,0,0.5)] relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-blue via-neon-purple to-neon-pink"></div>

                        <div class="p-6 border-b border-gray-800 bg-[#0f172a]/50">
                            <h2 class="text-base font-display font-black text-white tracking-widest uppercase flex items-center gap-2">
                                <i class="fas fa-receipt text-neon-purple"></i> Ringkasan Pesanan
                            </h2>
                        </div>
                        
                        <div class="p-6">
                            <!-- Item List -->
                            <ul role="list" class="divide-y divide-gray-800/60 mb-6">
                                @foreach($carts as $cart)
                                    <li class="py-4 flex gap-4">
                                        <div class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden bg-[#0f172a] border border-gray-700">
                                            @if($cart->product->image_path)
                                                <img src="{{ Str::startsWith($cart->product->image_path, 'http') ? $cart->product->image_path : Storage::url($cart->product->image_path) }}" 
                                                     alt="{{ $cart->product->name }}" 
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-600"><i class="fas fa-image"></i></div>
                                            @endif
                                        </div>
                                        <div class="flex-1 flex flex-col justify-center min-w-0">
                                            <div class="flex justify-between items-start gap-2">
                                                <h3 class="text-sm font-bold text-gray-200 truncate">{{ $cart->product->name }}</h3>
                                            </div>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-xs text-gray-500 font-medium">Qty: {{ $cart->quantity }}</span>
                                                <span class="text-sm font-bold text-white">Rp{{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Totals -->
                            <div class="space-y-3 border-t border-gray-800 pt-5">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Subtotal</span>
                                    <span class="font-bold text-white">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Ongkos Kirim</span>
                                    <span class="font-bold text-green-400"><i class="fas fa-truck text-xs mr-1"></i> Gratis</span>
                                </div>
                                <div class="flex justify-between items-center border-t border-gray-800 pt-4 mt-2">
                                    <span class="text-base font-display font-black text-white uppercase tracking-wider">Total</span>
                                    <span class="text-xl font-display font-black text-neon-purple drop-shadow-[0_0_8px_rgba(188,19,254,0.5)]">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="mt-8 w-full flex items-center justify-center gap-3 px-6 py-4 rounded-xl font-bold text-sm uppercase tracking-widest text-white bg-neon-purple hover:bg-purple-700 transition-all shadow-[0_0_20px_rgba(188,19,254,0.4)] hover:shadow-[0_0_30px_rgba(188,19,254,0.7)] hover:-translate-y-0.5 transform">
                                <i class="fas fa-lock text-sm"></i> Buat Pesanan
                            </button>
                            <p class="mt-4 text-[10px] text-center text-gray-500 uppercase tracking-widest">
                                Dengan melakukan pemesanan, Anda menyetujui Syarat & Ketentuan kami.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    input[type="radio"]:checked + span + i { display: flex; }
    label:has(input[type="radio"]:checked) { border-color: #bc13fe; background-color: rgba(188,19,254,0.08); box-shadow: 0 0 15px rgba(188,19,254,0.15); }
</style>
@endsection

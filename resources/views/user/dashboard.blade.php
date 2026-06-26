@extends('layouts.front')

@section('title', 'Pesanan Saya - Irdvalshop')

@section('content')
<div class="bg-[#0b0f19] py-12 min-h-screen relative overflow-hidden">
    <div class="absolute top-20 left-20 w-72 h-72 bg-neon-purple rounded-full mix-blend-screen filter blur-[150px] opacity-10 pointer-events-none"></div>
    <div class="absolute bottom-20 right-20 w-96 h-96 bg-neon-blue rounded-full mix-blend-screen filter blur-[150px] opacity-10 pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Profile Header -->
        <div class="flex items-center gap-6 mb-8 bg-[#121826]/80 backdrop-blur-md p-6 rounded-2xl shadow-[0_0_20px_rgba(0,0,0,0.6)] border border-gray-800 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-neon-blue via-neon-purple to-neon-pink"></div>
            
            <div class="bg-[#0f172a] border border-neon-blue w-20 h-20 rounded-xl flex items-center justify-center text-3xl font-display font-black text-neon-blue shadow-[0_0_15px_rgba(0,243,255,0.3)]">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-3xl font-display font-black text-white tracking-widest uppercase mb-1 drop-shadow-[0_0_8px_rgba(255,255,255,0.3)]">Halo, {{ auth()->user()->name }}!</h1>
                <p class="text-gray-400 text-sm font-bold tracking-wide">Kelola pesanan dan pengaturan akun Anda di sini.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-[#121826]/80 backdrop-blur-md rounded-xl shadow-[0_0_15px_rgba(0,0,0,0.5)] border border-gray-800 overflow-hidden">
                    <nav class="flex flex-col p-4 space-y-2">
                        <a href="{{ route('dashboard') }}" class="bg-[#0f172a] text-neon-blue border border-neon-blue px-4 py-4 rounded-lg font-bold flex items-center gap-3 uppercase tracking-widest text-sm shadow-[0_0_10px_rgba(0,243,255,0.2)]">
                            <i class="fas fa-box w-5"></i> Pesanan Saya
                        </a>
                        <a href="{{ route('profile.edit') }}" class="text-gray-400 hover:bg-[#0f172a] hover:text-white px-4 py-4 rounded-lg font-bold flex items-center gap-3 uppercase tracking-widest text-sm transition-colors group">
                            <i class="fas fa-user-cog w-5 group-hover:text-neon-purple transition-colors"></i> Pengaturan
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left text-gray-400 hover:bg-red-900/20 hover:text-neon-pink px-4 py-4 rounded-lg font-bold flex items-center gap-3 uppercase tracking-widest text-sm transition-colors group">
                                <i class="fas fa-sign-out-alt w-5 group-hover:text-neon-pink transition-colors"></i> Keluar
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <div class="bg-[#121826]/80 backdrop-blur-md rounded-xl shadow-[0_0_15px_rgba(0,0,0,0.5)] border border-gray-800 overflow-hidden">
                    <div class="p-6 border-b border-gray-800 flex justify-between items-center bg-[#0f172a]/50">
                        <h2 class="text-xl font-display font-black text-white tracking-widest uppercase flex items-center gap-3">
                            <i class="fas fa-clipboard-list text-neon-purple drop-shadow-[0_0_5px_rgba(188,19,254,0.8)]"></i> Riwayat Pesanan
                        </h2>
                    </div>
                    
                    <div class="p-0">
                        @if($orders->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-800">
                                    <thead class="bg-[#0f172a]">
                                        <tr>
                                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">No. Pesanan</th>
                                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tanggal</th>
                                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total</th>
                                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-800/50">
                                        @foreach($orders as $order)
                                            <tr class="hover:bg-[#1e293b] transition-colors group">
                                                <td class="px-6 py-5 whitespace-nowrap text-sm font-bold text-neon-blue group-hover:drop-shadow-[0_0_5px_rgba(0,243,255,0.8)]">
                                                    {{ $order->order_number }}
                                                </td>
                                                <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-300 font-medium">
                                                    {{ $order->created_at->format('d M Y') }}
                                                </td>
                                                <td class="px-6 py-5 whitespace-nowrap text-sm font-bold text-white drop-shadow-[0_0_5px_rgba(255,255,255,0.2)]">
                                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                                </td>
                                                <td class="px-6 py-5 whitespace-nowrap text-sm">
                                                    @php
                                                        $statusConfig = [
                                                            'pending' => ['bg-yellow-900/30', 'text-yellow-400', 'border-yellow-500/30', 'Menunggu'],
                                                            'processing' => ['bg-blue-900/30', 'text-neon-blue', 'border-neon-blue/30', 'Diproses'],
                                                            'shipped' => ['bg-purple-900/30', 'text-neon-purple', 'border-neon-purple/30', 'Dikirim'],
                                                            'completed' => ['bg-green-900/30', 'text-green-400', 'border-green-500/30', 'Selesai'],
                                                            'cancelled' => ['bg-red-900/30', 'text-neon-pink', 'border-neon-pink/30', 'Dibatalkan'],
                                                        ];
                                                        $config = $statusConfig[$order->status] ?? ['bg-gray-800', 'text-gray-300', 'border-gray-600', $order->status];
                                                    @endphp
                                                    <span class="px-3 py-1 inline-flex text-[10px] font-bold rounded {{ $config[0] }} {{ $config[1] }} border {{ $config[2] }} uppercase tracking-widest shadow-[0_0_10px_rgba(0,0,0,0.5)]">
                                                        {{ $config[3] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-20 text-center relative">
                                <div class="absolute inset-0 bg-neon-blue/5 opacity-50"></div>
                                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-[#0f172a] border border-gray-700 mb-6 relative z-10">
                                    <i class="fas fa-box-open text-4xl text-gray-600"></i>
                                </div>
                                <h3 class="text-xl font-display font-bold text-gray-300 tracking-widest uppercase mb-3 relative z-10">Belum Ada Pesanan</h3>
                                <p class="text-gray-500 mb-8 max-w-md mx-auto text-sm relative z-10">Anda belum memiliki pesanan. Yuk mulai belanja sekarang!</p>
                                <a href="{{ route('products.index') }}" class="inline-flex items-center px-8 py-4 rounded-lg text-xs uppercase tracking-widest font-bold text-white bg-neon-purple hover:bg-purple-700 hover:shadow-[0_0_20px_rgba(188,19,254,0.6)] transition-all relative z-10">
                                    <i class="fas fa-store mr-3"></i> Mulai Belanja
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

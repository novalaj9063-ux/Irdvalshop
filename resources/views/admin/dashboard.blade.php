@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
    <p class="text-gray-500 mt-1">Welcome to the Irdvalshop administration panel.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="rounded-full bg-green-100 text-green-600 p-4 mr-4">
            <i class="fas fa-dollar-sign text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Revenue</p>
            <h3 class="text-2xl font-bold text-gray-900">${{ number_format($totalRevenue, 2) }}</h3>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="rounded-full bg-blue-100 text-blue-600 p-4 mr-4">
            <i class="fas fa-shopping-cart text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Orders</p>
            <h3 class="text-2xl font-bold text-gray-900">{{ $totalOrders }}</h3>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="rounded-full bg-indigo-100 text-indigo-600 p-4 mr-4">
            <i class="fas fa-box text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Products</p>
            <h3 class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</h3>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="rounded-full bg-purple-100 text-purple-600 p-4 mr-4">
            <i class="fas fa-users text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Customers</p>
            <h3 class="text-2xl font-bold text-gray-900">{{ $totalCustomers }}</h3>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-bold text-gray-900">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-brand-600 hover:text-brand-800 font-medium">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentOrders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $order->order_number }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${{ number_format($order->total_price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800 border-green-200' : '' }}
                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : '' }}
                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800 border-blue-200' : '' }}
                                {{ $order->status === 'shipped' ? 'bg-indigo-100 text-indigo-800 border-indigo-200' : '' }}
                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800 border-red-200' : '' }}
                                uppercase tracking-wide">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                            No orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Panel - Irdvalshop</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN Fallback) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            500: '#14b8a6',
                            600: '#0d9488',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0 flex flex-col hidden md:flex">
            <div class="h-20 flex items-center px-6 border-b border-gray-800">
                <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-brand-500 to-indigo-400">
                    Irdvalshop Admin
                </span>
            </div>
            
            <div class="flex-1 overflow-y-auto py-4">
                <nav class="space-y-1 px-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <i class="fas fa-tachometer-alt w-6"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center px-3 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-brand-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <i class="fas fa-tags w-6"></i> Categories
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center px-3 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-brand-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <i class="fas fa-box w-6"></i> Products
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center px-3 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-brand-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white transition-colors' }}">
                        <i class="fas fa-shopping-cart w-6"></i> Orders
                    </a>
                </nav>
            </div>
            
            <div class="p-4 border-t border-gray-800">
                <a href="{{ route('home') }}" class="flex items-center px-3 py-3 text-sm font-medium rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-colors mb-2">
                    <i class="fas fa-external-link-alt w-6"></i> View Store
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-3 py-3 text-sm font-medium rounded-lg text-red-400 hover:bg-red-900/30 hover:text-red-300 transition-colors">
                        <i class="fas fa-sign-out-alt w-6"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 h-20 flex items-center justify-between px-6 z-10">
                <div class="flex items-center md:hidden">
                    <span class="text-xl font-bold text-gray-900">Admin</span>
                </div>
                <div class="flex-1 flex justify-end">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-600">Admin User</span>
                        <div class="h-10 w-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-700 font-bold border border-brand-200">
                            A
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6 md:p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-lg flex items-center border border-green-200 shadow-sm">
                        <i class="fas fa-check-circle mr-3"></i>
                        {{ session('success') }}
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

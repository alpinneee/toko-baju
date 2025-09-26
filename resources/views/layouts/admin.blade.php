<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-[Poppins]">
    <!-- Navbar -->
    <nav class="bg-white shadow-md backdrop-blur-sm bg-opacity-90 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Admin Panel</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg text-white bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 transition duration-300 ease-in-out transform hover:scale-105">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64 bg-gradient-to-b from-gray-800 to-gray-900 rounded-r-xl shadow-xl">
                <div class="flex flex-col flex-grow pt-5 pb-4 overflow-y-auto">
                    <div class="flex-grow flex flex-col">
                        <nav class="flex-1 px-2 space-y-2">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="text-gray-300 hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition duration-300 ease-in-out">
                                <i class="fas fa-chart-line mr-3"></i>Dashboard
                            </a>
                            <a href="{{ route('admin.orders.index') }}" 
                               class="text-gray-300 hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition duration-300 ease-in-out">
                                <i class="fas fa-shopping-cart mr-3"></i>Pesanan
                            </a>
                            <a href="{{ route('admin.products.index') }}" 
                               class="text-gray-300 hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition duration-300 ease-in-out">
                                <i class="fas fa-box mr-3"></i>Produk
                            </a>
                            <a href="{{ route('admin.blog.index') }}" 
                               class="text-gray-300 hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition duration-300 ease-in-out">
                                <i class="fas fa-blog mr-3"></i>Blog
                            </a>
                            <a href="{{ route('admin.messages.index') }}" 
                               class="text-gray-300 hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:text-white group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition duration-300 ease-in-out">
                                <i class="fas fa-envelope mr-3"></i>Pesan
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex-1 overflow-auto focus:outline-none">
            <main class="flex-1 relative pb-8 z-0">
                <div class="bg-white shadow-md rounded-lg mx-4 mt-4">
                    <div class="px-4 sm:px-6 lg:max-w-7xl lg:mx-auto lg:px-8">
                        <div class="py-6">
                            <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
                                @yield('header')
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
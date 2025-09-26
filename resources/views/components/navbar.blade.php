<nav class="shadow-md fixed top-0 w-full transition-all duration-300 z-50" x-data="{ isOpen: false, isScrolled: false }" @scroll.window="isScrolled = window.scrollY > 0">
    <div :class="{'backdrop-blur-md bg-white/1': isScrolled, 'bg-white': !isScrolled}" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-10 items-center justify-between">
            <div class="flex items-center">
            </div>
            <div class="hidden md:block flex-grow text-center">
                <div class="ml-10 flex items-baseline space-x-5 justify-center">
                    <x-navlink href="/" :active="request()->is('/')">Home</x-navlink>
                    <x-navlink href="/belanja" :active="request()->is('/belanja')">Belanja</x-navlink>
                    <x-navlink href="/posts" :active="request()->is('posts')">Blog</x-navlink>
                    <x-navlink href="/about" :active="request()->is('about')">About</x-navlink>
                    <x-navlink href="/location" :active="request()->is('location')">Lokasi Toko</x-navlink>
                    <x-navlink href="/contact" :active="request()->is('contact')">Contact Us</x-navlink>

                </div>
            </div>
            
            <!-- component -->


            <div class="md:hidden">
                <button @click="isOpen = !isOpen" class="text-gray-800 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <!-- Profile dropdown -->
                    <div class="relative ml-3">
                        <div>
                            <button type="button" @click="isOpen = !isOpen; console.log('isOpen:', isOpen)" class="relative flex max-w-xs items-center rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                <span class="absolute -inset-1.5"></span>
                                <span class="sr-only">Open user menu</span>
                                @auth
                                    <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-600 flex items-center justify-center text-white">
                                        ?
                                    </div>
                                @endauth
                            </button>
                            <!-- Menu dropdown -->   
                            <div x-show="isOpen" class="absolute right-0 z-20 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                                <div class="py-1" role="menu" aria-orientation="    vertical" aria-labelledby="user-menu-button">
                                    @auth
                                        <a href="{{ route('orders.my-orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Pesanan Saya</a>
                                    @endauth
                                    @auth
                                        @if(Auth::user()->role === 'admin')
                                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Admin Panel</a>
                                        @endif
                                    @endauth
                                    @auth
                                        <form class="block px-auto py-1 text-sm text-gray-700 hover:bg-gray-100" method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Logout</button>
                                        </form>
                                    @else
                                        <a href="/login" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Login</a>
                                        <a href="/register" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Register</a>
                                    @endauth
                                    <a href="{{ route('cart.index') }}" class="relative">
                                        <div class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Keranjang</div>
                                        @auth
                                            @php
                                                $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity');
                                            @endphp
                                            @if($cartCount > 0)
                                                <span class="absolute top-3 right-3 bg-red-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full">
                                                    {{ $cartCount }}
                                                </span>
                                            @endif
                                        @endauth
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar untuk mode mobile -->
    <div x-show="isOpen" class="fixed inset-0 z-30 flex md:hidden">
        <div class="fixed inset-0 bg-black opacity-50" @click="isOpen = false">open</div>
        <div class="relative w-64 bg-white shadow-lg">
            <div class="flex items-center justify-between p-4">
                <h2 class="text-lg font-semibold">Menu</h2>
                <button @click="isOpen = false" class="text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex flex-col p-4">
              <x-navlink href="/" :active="request()->is('/')">Home</x-navlink>
              <x-navlink href="/belanja" :active="request()->is('/belanja')">Belanja</x-navlink>
              <x-navlink href="/posts" :active="request()->is('posts')">Blog</x-navlink>
              <x-navlink href="/about" :active="request()->is('about')">About</x-navlink>
              <x-navlink href="/location" :active="request()->is('location')">Lokasi Toko</x-navlink>
              <x-navlink href="/contact" :active="request()->is('contact')">Contact Us</x-navlink>
            </div>
        </div>
    </div>
</nav>


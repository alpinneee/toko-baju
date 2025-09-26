<x-layout>
    <div class="mx-auto max-w-8xl px-10 sm:py-10 bg-white rounded-lg">
        <div class="mb-10 text-center" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Koleksi Produk Kami</h1>
            <p class="text-gray-600">Temukan produk berkualitas dengan harga terbaik</p>
        </div>
        
        <!-- Search Bar -->
        <div class="mb-8" data-aos="fade-up">
            <form action="{{ route('belanja') }}" method="GET" class="max-w-xl mx-auto">
                <div class="relative">
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari produk..." 
                           class="w-full px-4 py-2 rounded-full border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <button type="submit" 
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Category Buttons -->
        <div class="mb-6 flex justify-center space-x-4" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ route('belanja', ['category' => 'semua', 'search' => request('search')]) }}" 
               class="px-4 py-2 text-sm font-medium rounded-full transition-colors
                      {{ $activeCategory === 'semua' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-blue-500 hover:text-white' }}">
                Semua Produk
            </a>
            <a href="{{ route('belanja', ['category' => 'terbaru', 'search' => request('search')]) }}" 
               class="px-4 py-2 text-sm font-medium rounded-full transition-colors
                      {{ $activeCategory === 'terbaru' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-blue-500 hover:text-white' }}">
                Terbaru
            </a>
            <a href="{{ route('belanja', ['category' => 'terlaris', 'search' => request('search')]) }}" 
               class="px-4 py-2 text-sm font-medium rounded-full transition-colors
                      {{ $activeCategory === 'terlaris' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-blue-500 hover:text-white' }}">
                Terlaris
            </a>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @if(isset($noResults) && $noResults)
                <div class="col-span-full text-center py-8 mb-8">
                    <div class="text-gray-500" data-aos="fade-up">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-lg font-medium">Tidak ada hasil untuk "{{ $searchTerm }}"</p>
                        <p class="mt-2 mb-8">Coba kata kunci lain atau ubah filter pencarian</p>
                    </div>
                </div>

                @if(isset($showAllProducts) && $showAllProducts)
                    <div class="col-span-full">
                        <h2 class="text-xl font-semibold text-center mb-6">Semua Produk</h2>
                    </div>
                @endif
            @endif

            @forelse($products as $product)
                <div data-aos="fade-up" 
                     data-aos-delay="{{ $loop->iteration * 100 }}"
                     class="transform transition duration-500 hover:scale-105">
                    <a href="{{ route('products.show', $product->id) }}" class="group">
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden h-full relative">
                            <div class="aspect-h-1 aspect-w-1 w-full overflow-hidden bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                                <img src="{{ asset('storage/' . $product->image2) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover object-center transform transition-transform duration-300 group-hover:scale-110">
                            </div>
                            
                            <div class="p-4">
                                <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-2 text-blue-600 font-bold">
                                    Rp {{ number_format($product->price, 3, ',', '.') }}
                                </p>
                            </div>
                            
                            @if($product->created_at->diffInDays(now()) < 7)
                                <span class="absolute top-2 right-2 bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                    Baru
                                </span>
                            @endif
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-500" data-aos="fade-up">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p>Tidak ada produk tersedia</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>
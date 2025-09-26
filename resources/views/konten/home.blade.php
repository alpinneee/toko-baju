@php
$products = App\Models\Product::latest()->take(4)->get();
@endphp

<x-layout> 
    <x-selection></x-selection>
    <div class="mx-auto max-w-8xl px-10 sm:py-1 rounded-lg">
        <div class=" ">
            <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl text-center mb-12" data-aos="fade-down">Koleksi Terbaru Kami</h2>

                <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                    @forelse($products as $product)
                        <div class="group relative" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                            <div class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                                <a href="{{ route('products.show', $product->id) }}">
                                    <img src="{{ asset('storage/' . $product->image2) }}" 
                                         alt="{{ $product->name }}" 
                                         class="h-full w-full object-cover object-center lg:h-full lg:w-full transition-transform duration-300 group-hover:scale-110">
                                </a>
                            </div>
                            <div class="mt-4 flex justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-700">
                                        <a href="{{ route('products.show', $product->id) }}" class="hover:text-blue-600 transition-colors">
                                            <span aria-hidden="true" class="absolute inset-0"></span>
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500">{{ $product->deskripsi }}</p>
                                </div>
                                <p class="text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($product->price, 3, ',', '.') }}
                                </p>
                            </div>
                            
                            <!-- Badge untuk produk baru -->
                            @if($product->created_at->diffInDays(now()) < 7)
                                <span class="absolute top-2 right-2 bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                    Baru
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-4 text-center py-12">
                            <div class="text-gray-500" data-aos="fade-up">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="mt-4 text-lg font-medium">Belum ada produk tersedia</p>
                                <p class="mt-2">Silakan cek kembali nanti</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if($products->count() >= 4)
                    <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="500">
                        <a href="/belanja"
                           class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Lihat Semua Produk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>

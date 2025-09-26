<x-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-2xl font-bold mb-8">Keranjang Belanja</h1>

            @if($cartItems->count() > 0)
                <div class="space-y-8">
                    @foreach($cartItems as $item)
                        @if($item->product)
                            <div class="flex items-center space-x-4 border-b pb-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                                <img src="{{ asset('storage/' . $item->product->image1) }}" 
                                     alt="{{ $item->product->name }}" 
                                     class="w-24 h-24 object-cover rounded-lg">
                                
                                <div class="flex-1">
                                    <h3 class="text-lg font-medium">{{ $item->product->name }}</h3>
                                    <p class="text-gray-600">
                                        Ukuran: {{ $item->size }} | Warna: {{ $item->color }}
                                    </p>
                                    <p class="text-blue-600 font-bold">
                                        Rp {{ number_format($item->product->price, 3, ',', '.') }}
                                    </p>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select name="quantity" onchange="this.form.submit()" 
                                                class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            @for($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}" {{ $item->quantity == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </form>

                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="text-gray-500 italic">
                                Produk tidak tersedia lagi
                            </div>
                        @endif
                    @endforeach

                    <div class="flex justify-between items-center pt-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="text-lg font-bold">
                            Total: Rp {{ number_format($total, 3, ',', '.') }}
                        </div>
                        <a href="{{ route('checkout.index') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            Lanjut ke Pembayaran
                        </a>
                    </div>
                </div>
            @else
                <div class="text-center py-12" data-aos="fade-up">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <p class="text-gray-600">Keranjang belanja Anda masih kosong</p>
                    <a href="{{ route('belanja') }}" 
                       class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-layout> 
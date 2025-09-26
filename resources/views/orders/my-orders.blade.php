<x-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        <h2 class="text-2xl font-bold mb-6">Pesanan Saya</h2>

        @if($orders->isEmpty())
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-gray-500">Anda belum memiliki pesanan</p>
            </div>
        @else
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                @foreach($orders as $order)
                    <div class="border-t border-gray-200">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <p class="text-sm text-gray-500">
                                        Dipesan pada: {{ $order->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="px-4 py-2 rounded-full font-medium {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($order->status) }}
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Detail Produk</h4>
                                    @forelse($order->orderItems as $item)
                                        <div class="space-y-2 mb-4 border-b pb-4 last:border-b-0">
                                            @if($item->product)
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h5 class="font-medium">{{ $item->product->name }}</h5>
                                                        <div class="text-sm text-gray-600 mt-1">
                                                            <p>Warna: {{ $item->color }}</p>
                                                            <p>Ukuran: {{ $item->size }}</p>
                                                            <p>Jumlah: {{ $item->quantity }} x Rp{{ number_format($item->price, 3, ',', '.') }}</p>
                                                        </div>
                                                    </div>
                                                    <p class="font-medium">
                                                        Rp{{ number_format($item->price * $item->quantity, 3, ',', '.') }}
                                                    </p>
                                                </div>
                                            @else
                                                <div class="text-sm text-gray-500 italic bg-gray-100 p-3 rounded">
                                                    <p>Produk tidak tersedia lagi</p>
                                                    <p class="mt-1">Jumlah: {{ $item->quantity }} x Rp{{ number_format($item->price, 3, ',', '.') }}</p>
                                                    <p class="font-medium mt-1">
                                                        Total: Rp{{ number_format($item->price * $item->quantity, 3, ',', '.') }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <p class="text-gray-500 italic">Tidak ada item dalam pesanan ini</p>
                                    @endforelse

                                    <!-- Total Amount -->
                                    <div class="mt-4 pt-4 border-t">
                                        <div class="flex justify-between font-medium">
                                            <span>Total Pesanan:</span>
                                            <span>Rp{{ number_format($order->total_amount, 3, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Informasi Pengiriman</h4>
                                    <div class="space-y-2">
                                        @if($order->nama_pemesan)
                                            <p class="text-sm text-gray-700">Nama: {{ $order->nama_pemesan }}</p>
                                        @endif
                                        @if($order->alamat)
                                            <p class="text-sm text-gray-700">Alamat: {{ $order->alamat }}</p>
                                        @endif
                                        @if($order->no_telepon)
                                            <p class="text-sm text-gray-700">Telepon: {{ $order->no_telepon }}</p>
                                        @endif
                                        @if($order->email)
                                            <p class="text-sm text-gray-700">Email: {{ $order->email }}</p>
                                        @endif
                                        
                                        @if(!$order->nama_pemesan && !$order->alamat && !$order->no_telepon && !$order->email)
                                            <p class="text-sm text-gray-500 italic">Informasi pengiriman tidak tersedia</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($order->payment_proof)
                                <div class="mt-6">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Bukti Pembayaran</h4>
                                    <a href="{{ asset('storage/' . $order->payment_proof) }}" 
                                       target="_blank"
                                       class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Lihat Bukti Pembayaran
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>

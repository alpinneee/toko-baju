@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Detail Pesanan #{{ $order->id }}</h2>

        <!-- Informasi Pembayaran -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-4">Informasi Pembayaran</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600">Bank Tujuan</p>
                    <p class="font-medium">{{ $order->bank_tujuan }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Nama Pengirim</p>
                    <p class="font-medium">{{ $order->nama_pengirim }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Total Pembayaran</p>
                    <p class="font-medium">Rp{{ number_format($order->total_amount, 3) }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Status</p>
                    <p class="font-medium">{{ ucfirst($order->status) }}</p>
                </div>
            </div>
        </div>

        <!-- Bukti Transfer -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-4">Bukti Transfer</h3>
            <img src="{{ Storage::url($order->bukti_transfer) }}" 
                 alt="Bukti Transfer" 
                 class="max-w-md rounded-lg shadow">
        </div>

        <!-- Item Pesanan -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-4">Item Pesanan</h3>
            <div class="space-y-4">
                @foreach($order->orderItems as $item)
                    <div class="border rounded-lg p-4">
                        @if($item->product)
                            <h4 class="font-medium">{{ $item->product->name }}</h4>
                            <div class="grid grid-cols-2 gap-4 mt-2">
                                <p class="text-sm text-gray-600">Warna: {{ $item->color }}</p>
                                <p class="text-sm text-gray-600">Ukuran: {{ $item->size }}</p>
                                <p class="text-sm text-gray-600">Jumlah: {{ $item->quantity }}</p>
                                <p class="text-sm text-gray-600">Harga: Rp{{ number_format($item->price, 3) }}</p>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 italic">Produk tidak tersedia</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Tombol Update Status -->
        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mt-6">
            @csrf
            @method('PATCH')
            <div class="flex items-center gap-4">
                <select name="status" class="rounded-md border-gray-300">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 
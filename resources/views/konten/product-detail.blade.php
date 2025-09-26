<x-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Product Images -->
            <div class="grid grid-cols-2 gap-4">
                <img src="{{ asset('storage/' . $product->image1) }}" alt="{{ $product->name }}" class="w-full h-auto rounded">
                <img src="{{ asset('storage/' . $product->image2) }}" alt="{{ $product->name }}" class="w-full h-auto rounded">
                <img src="{{ asset('storage/' . $product->image3) }}" alt="{{ $product->name }}" class="w-full h-auto rounded">
                <img src="{{ asset('storage/' . $product->image4) }}" alt="{{ $product->name }}" class="w-full h-auto rounded">
            </div>

            <!-- Product Info and Order Form -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h1 class="text-2xl font-bold mb-4">{{ $product->name }}</h1>
                <p class="text-xl font-semibold mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="mb-6">{{ $product->deskripsi }}</p>

                <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <label for="nama_pengirim" class="block text-sm font-medium text-gray-700">Nama Pengirim</label>
                        <input type="text" name="nama_pengirim" id="nama_pengirim" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="bank_tujuan" class="block text-sm font-medium text-gray-700">Bank Tujuan</label>
                        <select name="bank_tujuan" id="bank_tujuan" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Bank</option>
                            <option value="BCA">BCA</option>
                            <option value="Mandiri">Mandiri</option>
                            <option value="BNI">BNI</option>
                        </select>
                    </div>

                    <div>
                        <label for="bukti_transfer" class="block text-sm font-medium text-gray-700">Bukti Transfer</label>
                        <input type="file" name="bukti_transfer" id="bukti_transfer" required
                               class="mt-1 block w-full">
                    </div>

                    <div>
                        <label for="warna" class="block text-sm font-medium text-gray-700">Warna</label>
                        <select name="warna" id="warna" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Warna</option>
                            <option value="Hitam">Hitam</option>
                            <option value="Putih">Putih</option>
                            <option value="Navy">Navy</option>
                        </select>
                    </div>

                    <div>
                        <label for="ukuran" class="block text-sm font-medium text-gray-700">Ukuran</label>
                        <select name="ukuran" id="ukuran" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Ukuran</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout> 
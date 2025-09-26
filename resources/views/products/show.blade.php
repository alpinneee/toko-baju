<x-layout>


<div class="bg-white">
  <div class="pt-8">
    

    <!-- Image gallery -->
    <div class="mx-auto mt-6 max-w-2xl sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:gap-x-8 lg:px-8">
      <div class="aspect-h-4 aspect-w-3 hidden overflow-hidden rounded-lg lg:block">
        <img src="{{ asset('storage/' . $product->image1) }}" alt="{{ $product->name }}" alt="Two each of gray, white, and black shirts laying flat." class="size-full object-cover object-center">
      </div>
      <div class="hidden lg:grid lg:grid-cols-1 lg:gap-y-8">
        <div class="aspect-h-2 aspect-w-3 overflow-hidden rounded-lg">
          <img src="{{ asset('storage/' . $product->image2) }}" alt="{{ $product->name }}" alt="Model wearing plain black basic tee." class="size-full object-cover object-center">
        </div>
        <div class="aspect-h-2 aspect-w-3 overflow-hidden rounded-lg">
          <img src="{{ asset('storage/' . $product->image3) }}" alt="{{ $product->name }}" alt="Model wearing plain gray basic tee." class="size-full object-cover object-center">
        </div>
      </div>
      <div class="aspect-h-5 aspect-w-4 lg:aspect-h-4 lg:aspect-w-3 sm:overflow-hidden sm:rounded-lg">
        <img src="{{ asset('storage/' . $product->image4) }}" alt="{{ $product->name }}" alt="Model wearing plain white basic tee." class="size-full object-cover object-center">
      </div>
    </div>

    <!-- Product info -->
    <div class="mx-auto max-w-2xl px-4 pb-16 pt-10 sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:grid-rows-[auto,auto,1fr] lg:gap-x-8 lg:px-8 lg:pb-24 lg:pt-16">
      <div class="lg:col-span-2 lg:border-r lg:border-gray-200 lg:pr-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $product->name }}</h1>
      </div>

      <!-- Options -->
      <div class="mt-4 lg:row-span-3 lg:mt-0">
        <h2 class="sr-only">Product information</h2>
        <p class="text-3xl tracking-tight text-gray-900"> Rp {{ number_format($product->price, 3, ',', '.') }}</p>
        <hr/>
        <br>

        <!-- Reviews -->
       

        <form action="{{ route('cart.store') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Ukuran</label>
                <select name="size" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Ukuran</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Warna</label>
                <select name="color" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Warna</option>
                    <option value="Hitam">Hitam</option>
                    <option value="Putih">Putih</option>
                    <option value="Biru">Biru</option>
                    <option value="Merah">Merah</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                <input type="number" name="quantity" value="1" min="1" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                Tambah ke Keranjang
            </button>
        </form>
      </div>

      <div class="py-10 lg:col-span-2 lg:col-start-1 lg:border-r lg:border-gray-200 lg:pb-16 lg:pr-8 lg:pt-6">
        <!-- Description and details -->
        <div>
          <h3 class="">deskripsi</h3>
          <br>

          <div class="space-y-6">
            <p class="text-base text-gray-900">{{ $product->deskripsi }}</p>
          </div>
          <br>
          <hr class="border-1 border-gray-500">
          @if(auth()->check() && auth()->user()->role == 'admin')
            <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
                @csrf
                @method('PUT')
                <label for="name">Nama Produk:</label>
                <input type="text" name="name" value="{{ $product->name }}" required>
            
                <label for="price">Harga Produk:</label>
                <input type="number" name="price" value="{{ $product->price }}" required>
                
            <br><br>
                <button class="bg-blue-500 text-white px-4 py-2 rounded-md" type="submit">Update Produk</button>
                
            
            <form id="delete-form" method="POST" action="{{ route('admin.products.destroy', $product->id) }}">
                @csrf 
                @method('DELETE')
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

</x-layout>
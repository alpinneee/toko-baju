<x-layout>
    <div class="font-[sans-serif] lg:flex lg:items-center lg:justify-center min-h-screen py-8">
        <div class="bg-white p-8 w-full max-w-5xl max-lg:max-w-xl mx-auto rounded-md">
          <h2 class="text-3xl font-extrabold text-gray-800 text-center">Checkout</h2>
  
          <div class="grid lg:grid-cols-3 gap-6 max-lg:gap-8 mt-16">
            <div class="lg:col-span-2">
              <h3 class="text-lg font-bold text-gray-800"> your payment method</h3>
  
              <form class="mt-8" action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="total_amount" value="{{ $grandTotal ?? 0 }}">
                
                @foreach($cartItems as $item)
                    @if($item->product)
                        <input type="hidden" name="cart_items[]" value="{{ $item->id }}">
                    @endif
                @endforeach
                
                <div class="grid gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Nomor Rekening Tujuan
                    </label>
                    <select name="bank_tujuan" required 
                        class="px-4 py-3.5 bg-white text-gray-800 w-full text-sm border rounded-md focus:border-[#007bff] outline-none">
                      <option value="">Pilih Bank</option>
                      <option value="BCA">BCA - 1234567890 (PT. Nama Perusahaan)</option>
                      <option value="Mandiri">Mandiri - 0987654321 (PT. Nama Perusahaan)</option>
                      <option value="BNI">BNI - 1122334455 (PT. Nama Perusahaan)</option>
                    </select>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Nama Pengirim
                    </label>
                    <input type="text" name="nama_pengirim" required placeholder="Masukkan nama pengirim"
                      class="px-4 py-3.5 bg-white text-gray-800 w-full text-sm border rounded-md focus:border-[#007bff] outline-none" />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Upload Bukti Transfer
                    </label>
                    <input type="file" name="bukti_transfer" required accept="image/*"
                      class="px-4 py-3.5 bg-white text-gray-800 w-full text-sm border rounded-md focus:border-[#007bff] outline-none" />
                    <p class="mt-1 text-sm text-gray-500">
                      Format yang diterima: JPG, PNG, maksimal 2MB
                    </p>
                  </div>
                </div>

                <div class="flex flex-wrap gap-4 mt-8">
                  <button type="submit" class="px-7 py-3.5 text-sm tracking-wide bg-blue-600 text-white rounded-md hover:bg-blue-700">Konfirmasi Pembayaran</button>
                </div>
              </form>
            </div>
  
            <div class="bg-gray-100 p-6 rounded-md max-lg:-order-1">              
              @if($cartItems->count() > 0)
                  @php
                      $grandTotal = 0;
                  @endphp
                  @foreach($cartItems as $item)
                      @if($item->product)
                          @php
                              $itemTotal = $item->product->price * 1.11 * $item->quantity;
                              $grandTotal += $itemTotal;
                          @endphp
                          <div class="bg-gray-100 p-6 rounded-md">
                              <h3 class="text-lg font-bold text-gray-800">{{ $item->product->name }}</h3>
                              <ul class="text-gray-800 mt-2 space-y-1">
                                  <li class="flex flex-wrap gap-4 text-sm">Warna <span class="font-bold ml-auto">{{ $item->color }}</span></li>
                                  <li class="flex flex-wrap gap-4 text-sm">Ukuran <span class="font-bold ml-auto">{{ $item->size }}</span></li>
                                  <li class="flex flex-wrap gap-4 text-sm">Jumlah <span class="font-bold ml-auto">{{ $item->quantity }}</span></li>
                              </ul>
                              <hr/>
                              <ul class="text-gray-800 mt-6 space-y-3">
                                  <li class="flex flex-wrap gap-4 text-sm">Harga<span class="ml-auto font-bold">Rp{{ number_format($item->product->price, 3) }}</span></li>
                                  <li class="flex flex-wrap gap-4 text-sm">Pajak (11%) <span class="ml-auto font-bold">Rp{{ number_format($item->product->price * 0.11, 3) }}</span></li>
                                  <hr/>
                                  <li class="flex flex-wrap gap-4 text-sm">Subtotal: <span class="ml-auto">Rp{{ number_format($itemTotal, 3) }}</span></li>
                              </ul>
                          </div>
                      @else
                          <div class="text-gray-500 italic p-4 border-b">
                              Produk tidak tersedia lagi
                          </div>
                      @endif
                  @endforeach
                  
                  <div class="mt-6 p-4 bg-white rounded-md shadow">
                      <h4 class="text-1xl font-bold text-gray-800 mb-4">Total Keseluruhan</h4>
                      <div class="flex justify-between items-center">
                          <span class="text-1xl font-bold text-gray-900">Total Pembayaran:</span>
                          <span class="text-1xl font-bold text-blue-600">Rp{{ number_format($grandTotal, 3) }}</span>
                      </div>
                  </div>
              @else
                  <p class="text-center text-gray-500">Keranjang belanja Anda kosong</p>
              @endif
            </div>
          </div>
        </div>
      </div>
</x-layout>
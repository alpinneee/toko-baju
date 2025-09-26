<x-layout>
  <div class="mx-auto max-w-8xl px-10 sm:py-10 bg-gradient-to-br from-blue-50 to-white rounded-lg shadow-xl">
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-4xl mx-auto">
      <div class="text-center mb-12" data-aos="fade-down">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Hubungi Kami</h1>
        <p class="text-gray-600">Kami siap membantu Anda. Silakan tinggalkan pesan untuk kami.</p>
      </div>

      @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg shadow-sm mb-8 animate-fade-in" role="alert">
          <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
              <strong class="font-bold">Sukses!</strong>
              <span class="block sm:inline ml-1">{{ session('success') }}</span>
            </div>
          </div>
        </div>
      @endif
        
      <div class="bg-white p-8 rounded-2xl shadow-lg" data-aos="fade-up">
        <form class="space-y-6" method="POST" action="{{ route('admin.messages.store') }}">
          @csrf
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="transition duration-300 ease-in-out transform hover:scale-105">
              <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
              <input type="text" name="nama" id="nama" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-300" placeholder="Masukkan nama lengkap Anda">
            </div>

            <div class="transition duration-300 ease-in-out transform hover:scale-105">
              <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
              <input type="email" name="email" id="email" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-300" placeholder="contoh@email.com">
            </div>
          </div>

          <div class="transition duration-300 ease-in-out transform hover:scale-105">
            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Topik Pesan</label>
            <select name="subject" id="subject" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-300">
                <option value="" disabled selected>Pilih topik pesan</option>
                <option value="Pertanyaan Produk">Pertanyaan Produk</option>
                <option value="Bantuan Pemesanan">Bantuan Pemesanan</option>
                <option value="Status Pesanan">Status Pesanan</option>
                <option value="Komplain">Komplain</option>
                <option value="Saran">Saran & Masukan</option>
                <option value="Kerjasama">Kerjasama</option>
                <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <div class="transition duration-300 ease-in-out transform hover:scale-105">
            <label for="pesan" class="block text-sm font-semibold text-gray-700 mb-2">Pesan Anda</label>
            <textarea name="pesan" id="pesan" rows="6" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-300" placeholder="Tuliskan pesan Anda di sini..."></textarea>
          </div>

          <div class="pt-4">
            <button type="submit" class="w-full flex justify-center items-center py-3 px-6 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 transform hover:scale-105">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
              </svg>
              Kirim Pesan
            </button>
          </div>
        </form>
      </div>

      <div class="mt-12 text-center text-gray-600" data-aos="fade-up" data-aos-delay="200">
        <p class="mb-4">Atau hubungi kami melalui:</p>
        <div class="flex justify-center space-x-6">
          <a href="#" class="text-gray-500 hover:text-blue-600 transition duration-300">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
          </a>
          <a href="#" class="text-gray-500 hover:text-blue-600 transition duration-300">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          <a href="#" class="text-gray-500 hover:text-blue-600 transition duration-300">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</x-layout>
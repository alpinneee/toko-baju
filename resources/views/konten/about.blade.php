<x-layout>
  <div class="mx-auto max-w-8xl px-10 sm:py-10 bg-white rounded-lg">
      <div data-aos="fade-down" data-aos-duration="1000">
          <img src="{{ asset('images/alpin1.png') }}" alt="Profile Image" class="w-48 h-48 rounded-full mx-auto mb-4 hover:scale-105 transition-transform duration-300 shadow-lg">
      </div>
      <div class="text-center">
          <div data-aos="fade-up" data-aos-delay="200">
              <p class="text-xl text-blue-600 font-semibold mb-2">Muhammad Alfin Zubair</p>
              <hr class="border-1 border-gray-300 max-w-md mx-auto my-6">
          </div>
          <div data-aos="fade-up" data-aos-delay="400">
              <h1 class="text-3xl font-bold mb-8 text-gray-800">Tentang Website Ini</h1>
          </div>
          <div class="space-y-6 max-w-3xl mx-auto">
              <p class="text-gray-700 leading-relaxed" data-aos="fade-up" data-aos-delay="600">
                  <span class="text-blue-600 font-semibold">Website ini</span> adalah platform e-commerce yang dirancang untuk memberikan pengalaman berbelanja yang mudah dan nyaman bagi pengguna. 
                  Kami menyediakan berbagai produk berkualitas dengan tampilan yang menarik dan navigasi yang intuitif.
              </p>
              <p class="text-gray-700 leading-relaxed" data-aos="fade-up" data-aos-delay="800">
                  Dibangun menggunakan teknologi modern seperti 
                  <span class="text-red-500 font-semibold">Laravel</span> dan 
                  <span class="text-blue-400 font-semibold">Tailwind CSS</span>, 
                  website ini menawarkan performa yang cepat dan responsif di berbagai perangkat. 
                  Kami berkomitmen untuk terus mengembangkan dan meningkatkan layanan kami
                  demi kepuasan pengguna.
              </p>
              <p class="text-gray-700 leading-relaxed" data-aos="fade-up" data-aos-delay="1000">
                  Dengan fitur-fitur seperti sistem keranjang belanja, proses checkout yang aman, 
                  dan panel admin yang lengkap, kami berusaha menciptakan ekosistem e-commerce 
                  yang komprehensif dan dapat diandalkan.
              </p>
          </div>
          <div class="mt-12" data-aos="zoom-in" data-aos-delay="1200">
              <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto text-center">
                  <div class="p-4 bg-blue-50 rounded-lg hover:shadow-md transition-shadow">
                      <h3 class="font-bold text-blue-600">Mudah</h3>
                      <p class="text-sm text-gray-600">Navigasi Intuitif</p>
                  </div>
                  <div class="p-4 bg-green-50 rounded-lg hover:shadow-md transition-shadow">
                      <h3 class="font-bold text-green-600">Aman</h3>
                      <p class="text-sm text-gray-600">Transaksi Terpercaya</p>
                  </div>
                  <div class="p-4 bg-purple-50 rounded-lg hover:shadow-md transition-shadow">
                      <h3 class="font-bold text-purple-600">Cepat</h3>
                      <p class="text-sm text-gray-600">Performa Optimal</p>
                  </div>
              </div>
          </div>
      </div>
  </div>
</x-layout>
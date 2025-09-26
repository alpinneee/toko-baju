<x-layout>
    <div class="mx-auto max-w-8xl px-10 sm:py-10 bg-gradient-to-br from-blue-50 to-white rounded-lg shadow-xl">
        <x-slot:title>{{ $title }}</x-slot:title>
        
        <div class="text-center mb-8" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Kunjungi Toko Kami</h1>
            <p class="text-gray-600">Temukan berbagai koleksi produk terbaik kami secara langsung</p>
        </div>

        <div class="w-full h-96 shadow-2xl rounded-xl overflow-hidden transform hover:scale-[1.02] transition-transform duration-300" data-aos="zoom-in">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.6894789243574!2d106.77615797499203!3d-6.433917793557233!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e9b1d847913d%3A0x3e98846d7ea5734d!2sSekolah%20Menengah%20Kejuruan%20An-Nur!5e0!3m2!1sid!2sid!4v1732192656605!5m2!1sid!2sid"
                class="w-full h-full"
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="mt-8 text-center" data-aos="fade-up">
            <div class="bg-white p-6 rounded-xl shadow-lg inline-block">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Lokasi Toko Kami</h2>
                <div class="flex items-center justify-center space-x-2 text-gray-700 mb-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-lg">Jl. kekupu No.9, pasir putih, Kec. sawangan, Kota depok</p>
                </div>
                <p class="text-blue-600 font-medium">Jawa Barat 16920</p>
                
                <div class="mt-6 flex justify-center space-x-4">
                    <a href="https://goo.gl/maps/your-location-link" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        Petunjuk Arah
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
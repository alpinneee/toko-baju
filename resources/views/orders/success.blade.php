<x-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Pesanan Berhasil!</h2>
                <p class="text-gray-600">{{ $message }}</p>
                <div class="mt-6">
                    <a href="{{ route('belanja') }}" 
                       class="text-blue-600 hover:text-blue-800">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout> 
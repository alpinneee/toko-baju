<x-layout>
    <div class="mx-auto max-w-8xl px-10 sm:py-10 bg-gradient-to-br from-blue-50 to-white rounded-lg shadow-xl">
        <article class="max-w-4xl mx-auto" data-aos="fade-up">
        
                <h2 class="mb-4 text-4xl tracking-tight font-bold text-gray-900 hover:text-blue-600 transition-colors">
                    {{ $post->title }}
                </h2>

                <div class="flex items-center space-x-4 mb-6 text-gray-600">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-medium">{{ $post->author_name }}</span>
                    </div>
                    <span>•</span>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="prose prose-lg max-w-none">
                    <p class="text-gray-700 leading-relaxed mb-8">{{ $post->body }}</p>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <a href="/posts/" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Artikel
                    </a>
                </div>
            </div>
        </article>
    </div>
</x-layout>
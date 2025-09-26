<x-layout>
    <div class="mx-auto max-w-8xl px-10 sm:py-10 bg-gradient-to-br">
        <div class="text-center mb-8" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Blog Posts</h1>
            <p class="text-gray-600">Temukan artikel menarik dan informatif</p>
        </div>

        <div class="grid gap-8 max-w-4xl mx-auto">
            @foreach ($posts as $post)
                <article class="bg-white p-6 rounded-xl shadow-lg transform hover:scale-[1.02] transition-all duration-300" 
                         data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <a class="block" href="{{ route('posts.show', $post) }}">
                        <h2 class="text-2xl font-bold text-gray-900 hover:text-blue-600 transition-colors mb-3">
                            {{ $post['title'] }}
                        </h2>
                    </a>

                    <div class="flex items-center space-x-2 text-gray-500 mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                        <a href="#" class="hover:text-blue-600 transition-colors">{{ $post->author->name }}</a>
                        <span>•</span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $post->created_at?->diffForHumans() }}
                        </span>
                    </div>

                    <p class="text-gray-600 leading-relaxed mb-4">{{ Str::limit($post['body'], 150) }}</p>

                    <a class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium" 
                       href="{{ route('posts.show', $post) }}">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</x-layout>
<section>
    <div class="w-full mx-auto lg:max-w-5xl py-12 ">
        <h1 class="text-white font-bold text-xl md:text-3xl text-center mb-4">Popular <span
                class="text-sky-400">Articles</span></h1>
        {{-- Blog Card --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 mt-5">
            @foreach ($articles as $article)
                <div class="px-4 mb-6 md:mb-0">
                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                            class="w-full h-48 object-cover object-top rounded-lg shadow-lg hover:shadow-2xl hover:shadow-sky-500/70 transition-all duration-300 hover:cursor-pointer overflow-hidden">
                    @else
                        <div class="w-full h-48 bg-gray-700 flex articles-center justify-center">
                            <span class="text-gray-400">No Image Available</span>
                        </div>
                    @endif
                    <div class="py-4 flex flex-col justify-between ">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span
                                    class="inline-block {{ $article->category->theme }} text-white text-xs px-2 py-1 rounded-full">
                                    {{ $article->category?->name }}
                                </span>
                                <span class="block text-gray-400 text-sm">
                                    {{ $article->updated_at->diffForHumans() }}</span>
                            </div>
                            <a href="{{ route('posts.show', $article) }}"
                                class="text-sky-500 font-bold text-lg md:text-xl mb-2 leading-6 line-clamp-2 text-ellipsis flex-grow hover:underline">
                                {{ $article->title }}</a>
                            <p class="text-gray-300 mb-4 line-clamp-3 text-ellipsis flex-grow">{{ $article->content }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <img src="{{ asset('storage/' . $article->image) }}" alt="Ini adalah Gambar"
                                class="bg-indigo-900 w-8 h-8 oject-cover object-center rounded-full">
                            <div class="flex flex-col">
                                <span class="font-semibold text-white -mb-1.5 text-sm">{{ $article->user->name }}</span>
                                <span class="text-slate-300 italic">{{ $article->user->email }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

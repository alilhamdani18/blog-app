<section>
    <div class="w-full mx-auto lg:max-w-5xl px-6 md:px-2">
        <h1 class="text-white font-bold text-xl md:text-3xl text-center">Latest Blog <span
                class="text-sky-400">Laravel</span></h1>
        {{-- Blog Card --}}
        <div class="md:flex justify-between items-start mt-8 gap-4">
            @foreach ($posts as $post)
                <div class="flex flex-1">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Gambar Blog"
                        class="max-h-64 w-full object-cover object-top rounded-md shadow-lg hover:shadow-2xl hover:shadow-sky-500/70 transition-all duration-300 hover:cursor-pointer overflow-hidden">
                </div>
                <div class="flex flex-1 flex-col rounded-lg py-4 md:py-0 px-0 md:px-6">
                    <div class="mb-4">
                        <div class="flex justify-between items-center">
                            <span
                                class="inline-block {{ $post->category->theme }} text-white text-xs px-2 py-1 rounded-full mb-2">
                                {{ $post->category?->name }}
                            </span>
                            <span class="block text-gray-400 text-sm lg:text-base">Last Updated:
                                {{ $post->updated_at->diffForHumans() }}</span>
                        </div>
                        <a href="{{ route('posts.show', $post) }}"
                            class="text-lg md:text-2xl text-sky-500 font-bold mb-1 leading-6 line-clamp-2 text-ellipsis hover:underline hover:cursor-pointer transition-all duration-200">
                            {{ $post->title }}</a>
                        <p class="text-gray-300 mb-2 line-clamp-3 text-ellipsis">{{ $post->content }}</p>
                        {{-- <x-success-button>{{ __('Read More') }}</x-success-button> --}}

                        <div class="mt-6 flex gap-4">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="Ini adalah Gambar"
                                class="bg-indigo-900 w-10 h-10 oject-cover object-center rounded-full">
                            <div class="flex flex-col">
                                <span class="font-semibold text-white -mb-1.5">By: {{ $post->user->name }}</span>
                                <span class="text-slate-300 italic">{{ $post->user->email }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</section>

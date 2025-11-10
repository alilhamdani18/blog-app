<section class="max-w-7xl mx-auto min-h-[50vh] flex items-center justify-center py-8 mt-6">
    <div class="w-full lg:max-w-5xl">
        <h2 class="font-bold text-lg md:text-3xl text-center text-white mb-5">Our <span
                class="text-sky-500">Features</span></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $feature)
                <div
                    class="px-4 py-8 text-center text-white bg-gradient-to-bl from-indigo-700 to-sky-700 m-4 rounded-lg hover:cursor-pointer shadow-lg ring-1 ring-transparent ring-offset-1 ring-offset-sky-500/70 hover:shadow-2xl hover:shadow-sky-500/70 hover:ring-sky-400 hover:scale-105 transition-all duration-300">
                    <span class="text-4xl md:text-6xl block text-center mb-4">{{ $feature['icon'] }}</span>
                    <h3 class="text-lg md:text-xl leading-2 font-bold">{{ $feature['title'] }}</h3>
                    <p class="leading-1">{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Kategori --}}
        <h2 class="font-bold text-lg md:text-2xl text-center text-white mb-6 mt-5">Jelajahi Berbagai Kategori <span class="text-sky-600">Blog Kami</span></h2>
        <div class="flex px-4 md:px-12 gap-4 justify-center items-center mx-auto flex-wrap">
            @foreach ($categories as $category)
                <div class="hidden">
                    bg-blue-600 bg-green-600 bg-orange-600 bg-cyan-600 bg-emerald-600 bg-rose-600 bg-indigo-600
                    bg-sky-600 bg-yellow-600 bg-teal-600 bg-amber-600
                </div>
                <a href="" class="transition-all duration-300 ease-in-out rounded-xl shadow-lg ring-1 ring-transparent ring-offset-1 ring-offset-sky-300/70 hover:scale-105 hover:shadow-2xl hover:shadow-sky-500/70 hover:ring-sky-400">
                    <div class="flex items-center justify-center py-1.5 px-3 rounded-xl {{ $category['theme'] }} text-white font-semibold md:font-bold text-base md:text-lg cursor-pointer">
                        {{ $category['name'] }}
                    </div>
                </a>
            @endforeach

            {{-- <div class="flex-shrink-0 w-4"></div> --}}
        </div>
    </div>
</section>

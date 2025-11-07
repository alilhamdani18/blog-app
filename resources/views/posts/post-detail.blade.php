<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Note') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-6">
            {{-- Alert Success --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="mb-4 flex justify-between items-center p-4 text-green-800 bg-green-100 border border-green-300 rounded-lg">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false"
                        class="text-lg text-green-800 font-bold ml-4 focus:outline-none">×</button>
                </div>
            @endif
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="max-w-4xl py-4 lg:py-6 px-6 lg:px-8 mx-auto">
                        @if (isset($post) && $post->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Gambar Blog"
                                    class="w-full object-cover object-top rounded-md">
                            </div>
                        @endif
                        <h2 class="text-3xl font-bold mb-4">{{ $post->title }}</h2>
                        <p class=" text-gray-700 dark:text-gray-300 lg:text-lg mb-6 whitespace-pre-wrap">
                            {{ $post->content }}</p>
                        <span class="block text-gray-500 text-sm lg:text-base">Last Updated:
                            {{ $post->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

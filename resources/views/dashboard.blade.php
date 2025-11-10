<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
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

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg md:text-2xl font-semibold">Your Blogs</h3>
                        <a href="{{ route('posts.create') }}">
                            <x-success-button>{{ __('Create Note') }}</x-success-button>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($posts as $post)
                            <div class="bg-gray-900 p-5 rounded-md flex flex-col justify-between">
                                <div class="mb-5">
                                    <div class="flex justify-between items-center mb-4">
                                        <div class="hidden">
                                            bg-blue-600 bg-green-600 bg-orange-600 text-blue-600 text-green-600
                                            text-orange-600 bg-pink-600
                                            {{-- Tambahkan semua kombinasi warna dan shade (misalnya bg-blue-500) jika Anda menggunakannya --}}
                                        </div>
                                        <span
                                            class="inline-block {{ $post->category->theme }} text-white text-xs px-2 py-1 rounded-full mb-2">
                                            {{ $post->category?->name }}
                                        </span>
                                        <span class="block text-gray-500 text-sm">
                                            {{ $post->updated_at->diffForHumans() }}</span>
                                    </div>
                                    @if (isset($post) && $post->image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $post->image) }}" alt="Gambar Blog"
                                                class="max-h-48 w-full object-cover object-top rounded-md">
                                        </div>
                                    @endif
                                    <h2
                                        class="text-2xl text-indigo-500 font-bold mb-2 leading-6 line-clamp-2 text-ellipsis">
                                        {{ $post->title }}</h2>
                                    <p class="text-gray-300 mb-4 line-clamp-3 text-ellipsis">{{ $post->content }}</p>

                                </div>
                                <div class="flex justify-between items-end">
                                    <a href="{{ route('posts.show', $post) }}"
                                        class="hover:underline text-green-600 hover:text-green-500">
                                        Lihat Detail
                                    </a>
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('posts.edit', $post) }}">
                                            <x-primary-button>{{ __('Edit') }}</x-primary-button>
                                        </a>
                                        <x-danger-button x-data
                                            x-on:click.prevent="$dispatch('open-modal', 'confirm-post-deletion-{{ $post->id }}')">
                                            {{ __('Hapus') }}
                                        </x-danger-button>
                                    </div>
                                </div>

                            </div>

                            <x-modal name="confirm-post-deletion-{{ $post->id }}" focusable>
                                <form method="POST" action="{{ route('posts.destroy', $post) }}" class="p-6">
                                    @csrf
                                    @method('DELETE')

                                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        Apakah kamu yakin ingin menghapus post ini?
                                    </h2>

                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                        Tindakan ini tidak dapat dibatalkan.
                                    </p>

                                    <div class="mt-6 flex justify-end">
                                        <x-secondary-button
                                            x-on:click="$dispatch('close-modal', 'confirm-post-deletion-{{ $post->id }}')">
                                            Batal
                                        </x-secondary-button>

                                        <x-danger-button class="ml-3">
                                            Ya, Hapus
                                        </x-danger-button>
                                    </div>
                                </form>
                            </x-modal>
                        @empty
                            <p class="text-gray-500">Belum ada catatan yang dibuat.</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

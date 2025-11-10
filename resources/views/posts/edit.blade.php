<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Note') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg md:text-2xl font-semibold mb-4">Edit Your Post</h3>
                    <div>
                        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <x-input-label for="image" :value="__('Cover Saat Ini')" />
                                @if ($post->image)
                                    {{-- Menggunakan Storage::url() untuk path yang disimpan di storage/blogs --}}
                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                                        class="mt-2 mb-4 w-64 h-auto object-cover rounded-md">
                                    {{-- <p class="text-sm text-gray-500 dark:text-gray-400">
                                        URL Gambar: <a href="{{ Storage::url($post->image) }}" target="_blank"
                                            class="text-blue-500 hover:underline">{{ Storage::url($post->image) }}</a>
                                    </p> --}}
                                @else
                                    <p class="text-gray-500 dark:text-gray-400">Tidak ada gambar saat ini.</p>
                                @endif

                                <x-input-label for="image" :value="__('Ganti Cover')" class="mt-4" />
                                <input id="image" name="image" type="file"
                                    class="mt-1 block w-full text-gray-900 dark:text-gray-100 dark:bg-gray-800 rounded-md shadow-sm border-gray-300 dark:border-gray-700 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600" />
                                <x-input-error class="mt-2" :messages="$errors->get('image')" />
                            </div>
                            <div class="mb-3">
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('title', $post->title)" required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>
                            <div class="mb-3">
                                <x-input-label for="slug" :value="__('Slug')" />
                                <x-text-input id="slug" class="block mt-1 w-full" type="text" name="slug"
                                    :value="old('slug', $post->slug)" required autofocus />
                                <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                            </div>
                            <div class="mb-3">
                                <x-input-label for="excerpt" :value="__('Category')" />
                                <select name="category_id" id="category_id"
                                    class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1"
                                    required>
                                    @if (!old('category_id') && !$post->category_id)
                                        selected
                                    @endif>
                                    Pilih Kategori
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('excerpt')" class="mt-2" />
                            </div>
                            <div class="mb-5">
                                <x-input-label for="content" :value="__('Content')" />
                                <textarea id="content" name="content" rows="4"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                    required>{{ old('content', $post->content) }}</textarea>
                                <x-input-error :messages="$errors->get('content')" class="mt-2" />
                            </div>
                            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.getElementById('title').addEventListener('input', function() {
        let title = this.value;
        let slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '') // Hapus karakter yang tidak diinginkan
            .replace(/\s+/g, '-') // Ganti spasi dengan tanda hubung
            .replace(/-+/g, '-'); // Hapus tanda hubung ganda
        document.getElementById('slug').value = slug;
    });
</script>
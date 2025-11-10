@extends('layouts.landing')

@section('content')
    @include('landing.sections.navbar')
    <div class="max-w-5xl mx-auto px-4 py-24">
        <article class="mx-auto">
            <div class="flex justify-between items-center mb-6">
                <span
                    class="inline-block px-5 py-1.5 rounded-full font-semibold {{ $post->category->theme }} text-sm text-slate-200 mb-2">{{ $post->category->name }}</span>
                <p class="text-sm md:text-base text-slate-300">Waktu Baca : 2 menit</p>
                <p class="text-sm md:text-base text-slate-300">{{ $post->created_at->format('F j, Y') }}
                </p>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold mb-6 text-slate-200 text-center">{{ $post->title }}</h1>
            <img src="{{ asset('storage/' . $post->image) }}" alt="" class="w-full rounded-lg mb-6 object-cover object-top">

            <div class="prose prose-lg max-w-none text-slate-200">
                {!! nl2br(e($post->content)) !!}
            </div>
            <hr class="my-8">
            <div class="my-6 flex gap-4">
                <img src="{{ asset('storage/' . $post->image) }}" alt="Ini adalah Gambar"
                    class="bg-indigo-900 w-24 h-24 oject-contain object-center rounded-md">
                <div class="flex flex-col">
                    <span class="font-semibold text-white -mb-1.5">By: {{ $post->user->name }}</span>
                    <span class="text-slate-300 italic">{{ $post->user->email }}</span>
                    <p class="text-slate-300 mt-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea, consequuntur. Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere doloremque consectetur omnis consequuntur inventore mollitia!</p>
                </div>
            </div>
            <hr class="my-8">

        </article>
    </div>
@endsection

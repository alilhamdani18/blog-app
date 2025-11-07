<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
            </style>
        @endif
    </head>
    <body class="bg-slate-200 dark:bg-slate-800 flex p-6 lg:p-8 min-h-screen flex-col">
        <header class="w-full mx-auto lg:max-w-5xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-between gap-4 ">
                    <h3 class="text-xl lg:text-3xl font-bold dark:text-slate-200 text-slate-800">Blog<span class="text-indigo-500">HD</span></h3>
                    <ul class="flex gap-8 dark:text-slate-200 text-slate-800">
                        <li><a href="">Home</a></li>
                        <li><a href="">About</a></li>
                        <li><a href="">Trending</a></li>
                        <li><a href="">Subscribe</a></li>
                        {{-- <li><a href="">Contact</a></li> --}}
                    </ul>
                    <div class="flex items-center gap-4">
                        @auth
                            <a
                                href="{{ url('/dashboard') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                            >
                                <x-success-button>{{ __('Dashboard') }}</x-success-button>
                            </a>
                        @else
                            <a href="{{ route('login') }}">
                                <x-primary-button>{{ __('Log in') }}</x-primary-button>
                            </a>
                            
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}">
                                    <x-secondary-button>{{ __('Register') }}</x-secondary-button>
                                </a>
                            @endif
                        @endauth
                    </div>
                </nav>
            @endif
        </header>
        <main>
            <div class="w-full lg:max-w-4xl max-w-[335px]">
                <h1 class="text-white">Hello World, Welcome to <span class="text-">Laravel</span></h1>
            </div>
        </main>
        

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>

<header class="w-full text-sm mb-6 fixed top-0 left-0 right-0 py-4 bg-indigo-900 z-50 shadow-md shadow-indigo-800/80">
    @if (Route::has('login'))
        <nav x-data="{ open: false }"
            class="lg:max-w-6xl mx-auto flex px-6 flex-col md:flex-row items-center justify-between gap-4">

            <!-- Logo -->

            <!-- Menu Desktop -->
            <div class="md:flex w-full items-center justify-between gap-8 text-slate-200">
                <div class="flex w-full md:w-auto justify-between items-center">
                    <h3 class="text-xl lg:text-3xl font-bold text-slate-200">
                        Blog<span class="text-sky-400">HD</span>
                    </h3>
                    <!-- Hamburger (Mobile) -->
                    <button @click="open = !open"
                        class="md:hidden p-2 rounded-md text-gray-300 hover:text-white hover:bg-indigo-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <ul class="hidden md:flex gap-8">
                    <li><a class="hover:text-sky-300 border-b-2 border-transparent hover:border-sky-300 pb-2 transition-all"
                            href="/">Home</a></li>
                    <li><a class="hover:text-sky-300 border-b-2 border-transparent hover:border-sky-300 pb-2 transition-all"
                            href="">Trending</a></li>
                    <li><a class="hover:text-sky-300 border-b-2 border-transparent hover:border-sky-300 pb-2 transition-all"
                            href="">Features</a></li>
                    <li><a class="hover:text-sky-300 border-b-2 border-transparent hover:border-sky-300 pb-2 transition-all"
                            href="">Articles</a></li>
                </ul>

                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}">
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
            </div>


            <!-- Menu Mobile -->
            <div x-show="open" x-transition @click.outside="open = false"
                class="md:hidden w-full bg-indigo-800 text-slate-200 rounded-lg mt-2 p-4 space-y-4">
                <ul class="space-y-2">
                    <li><a href="/" class="block hover:text-sky-300" @click="open = false">Home</a></li>
                    <li><a href="" class="block hover:text-sky-300" @click="open = false">Trending</a></li>
                    <li><a href="" class="block hover:text-sky-300" @click="open = false">Features</a></li>
                    <li><a href="" class="block hover:text-sky-300" @click="open = false">Articles</a></li>
                </ul>

                <div class="border-t border-slate-500 pt-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" @click="open = false">
                            <x-success-button class="w-full text-center">{{ __('Dashboard') }}</x-success-button>
                        </a>
                    @else
                        <a href="{{ route('login') }}" @click="open = false">
                            <x-primary-button class="w-full text-center mb-2">{{ __('Log in') }}</x-primary-button>
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" @click="open = false">
                                <x-secondary-button class="w-full text-center">{{ __('Register') }}</x-secondary-button>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>
    @endif
</header>

<header class="w-fulltext-sm mb-6 not-has-[nav]:hidden fixed top-0 left-0 right-0 p-4 bg-indigo-900 z-50">
    @if (Route::has('login'))
        <nav class="lg:max-w-5xl  mx-auto  max-w-[335px] flex items-center justify-between gap-4 ">
            <h3 class="text-xl lg:text-3xl font-bold dark:text-slate-200 text-slate-800">Blog<span
                    class="text-sky-500">HD</span></h3>
            <ul class="flex gap-8 dark:text-slate-200 text-slate-800">
                <li><a class="hover:text-sky-300 hover:border-b-2 border-spacing-2 border-sky-300 pb-2 transition-all 2s" href="">Home</a></li>
                <li><a class="hover:text-sky-300 hover:border-b-2 border-spacing-2 border-sky-300 pb-2 transition-all 2s" href="">About</a></li>
                <li><a class="hover:text-sky-300 hover:border-b-2 border-spacing-2 border-sky-300 pb-2 transition-all 2s" href="">Trending</a></li>
                <li><a class="hover:text-sky-300 hover:border-b-2 border-spacing-2 border-sky-300 pb-2 transition-all 2s" href="">Subscribe</a></li>
                {{-- <li><a href="">Contact</a></li> --}}
            </ul>
            <div class="flex items-center gap-4">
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
        </nav>
    @endif
</header>

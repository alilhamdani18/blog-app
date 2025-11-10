
<section class="min-h-[90vh] flex items-center px-6">
    <div class="w-full mx-auto lg:max-w-5xl flex flex-col items-center justify-center">
        <h5 class="text-white text-lg md:text-lg mt-10 italic">Hello World, Welcome to...</h5>
        <h2 class="font-bold text-3xl md:text-5xl text-sky-300">Laravel Landing Page</h2>
        <h1 class="font-bold text-5xl md:text-7xl text-transparent bg-clip-text bg-gradient-to-bl from-indigo-500 via-purple-500 to-pink-500"><span class="text-purple-500">"</span>BLOGSPOT<span class="text-purple-500">"</span></h1>
        <p class="text-center max-w-2xl text-slate-800 dark:text-slate-200 mt-8">Lorem ipsum dolor sit, ratione harum eaque aperiam suscipit soluta, dicta laborum quo omnis accusamus repellat. Quasi, explicabo.</p>
        {{-- <div class="mt-8">
            <a href="">
              <x-primary-button>{{ __('Get Started') }}</x-primary-button>
            </a>
        </div> --}}
        <div class="mt-8 flex gap-2 justify-center">
          <input type="text" class="py-1 rounded-lg bg-slate-300" placeholder="Search...">
          <x-primary-button>{{ __('Go') }}</x-primary-button>
        </div>
    </div>
</section>
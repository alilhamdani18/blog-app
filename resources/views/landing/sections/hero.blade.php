
<section class="min-h-[100vh] flex items-center">
    <div class="w-full mx-auto lg:max-w-5xl max-w-[335px] flex flex-col items-center justify-center">
        <h5 class="text-white text-base md:text-lg mt-10">Hello World, Welcome to...</h5>
        <h2 class="font-bold text-xl md:text-5xl text-sky-300">Laravel Landing Page</h2>
        <h1 class="font-bold text-2xl md:text-7xl text-indigo-400"><span class="text-purple-500">"</span>Blogspot<span class="text-purple-500">"</span></h1>
        <p class="text-center max-w-2xl text-slate-800 dark:text-slate-200 mt-8">Lorem ipsum dolor sit, ratione harum eaque aperiam suscipit soluta, dicta laborum quo omnis accusamus repellat. Quasi, explicabo.</p>
        {{-- <div class="mt-8">
            <a href="">
              <x-primary-button>{{ __('Get Started') }}</x-primary-button>
            </a>
        </div> --}}
        <div class="mt-8 flex flex-col md:flex-row gap-2 justify-center">
          <input type="text" class="py-1 rounded-lg bg-slate-300" placeholder="Search...">
          <x-primary-button>{{ __('Go') }}</x-primary-button>
        </div>
    </div>
</section>
    <nav class="flex items-center justify-between border border-full border-sky-950 px-4 py-4 bg-sky-950 text-white w-full fixed top-0">
        <div>
            <a href="{{ route('home') }}">
                <img src="{{ asset('pics/logo_app.png') }}" alt="logo"class="h-6 w-auto lg:h-12" />
            </a>
        </div>

        <div class="hidden lg:flex space-x-10 text-xl">
            <a class="hover:text-cyan-300" href="{{ route('about') }}">About us</a>
            <a class="hover:text-cyan-300" href="{{ route('news') }}">News</a>
            <a class="hover:text-cyan-300" href="{{ route('helpdesk') }}">Helpdesk</a>
        </div>

        <div class="gap-8">
            <button  type="button" class="inline-flex items-center justify-center px-2 py-2 text-sm font-medium tracking-wide text-blue-500 transition-colors duration-100 rounded-md focus:ring-2 focus:ring-offset-2 focus:ring-blue-100 bg-blue-50 hover:text-blue-600 hover:bg-blue-100">
            <a class="mx-2 text-xl" href="{{ route('login') }}">Login</a>
            </button>

            <button type="button" class="inline-flex items-center justify-center px-2 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 bg-blue-600 rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-offset-2 focus:ring-blue-700 focus:shadow-outline focus:outline-none">
                <a class="mx-2 text-xl" href="{{ route('register') }}">Sign up</a>
            </button>
        </div>
            
    </nav>
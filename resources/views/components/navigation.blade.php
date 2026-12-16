<nav x-data="{ open: false }" class="bg-gray-800 border-b border-gray-100 print:hidden">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center shrink-0">
                <a href="{{ route('home') }}">
                    <x-laravel.application-logo
                            class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200"/>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden sm:flex items-center gap-2">

                @auth
                    <x-laravel.nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-laravel.nav-link>
                @endauth
                <x-laravel.nav-link :href="route('home')" :active="request()->routeIs('home')">
                    {{ __('Home') }}
                </x-laravel.nav-link>

                {{--                    @auth--}}
                {{--                        <x-laravel.nav-link :href="route('supportdashboard')" :active="request()->routeIs('dashboard')">--}}
                {{--                            {{ __('Supportdashboard') }}--}}
                {{--                        </x-laravel.nav-link>--}}
                {{--                    @endauth--}}

                {{--                <x-laravel.nav-link :href="route('about')" :active="request()->routeIs('about')">--}}
                {{--                    {{ __('About') }}--}}
                {{--                </x-laravel.nav-link>--}}


                <x-laravel.nav-link :href="route('project')" :active="request()->routeIs('project')">
                    {{ __('Projects') }}
                </x-laravel.nav-link>

                <x-laravel.nav-link :href="route('donate.create')" :active="request()->routeIs('donate.create')">
                    {{ __('Donate') }}
                </x-laravel.nav-link>

                @auth
                    @if (Auth::user()->role === 'user')
                        <x-laravel.nav-link :href="route('inquire')" :active="request()->routeIs('inquire')">
                            {{ __('Contact') }}
                        </x-laravel.nav-link>
                    @endif
                @endif


            </div>


            <!-- Settings Dropdown (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-4">

                @auth
                    <x-laravel.dropdown align="right" width="48">

                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-400 bg-gray-800 hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">

                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4"
                                         xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </div>

                            </button>
                        </x-slot>

                        <x-slot name="content">


                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-laravel.dropdown-link
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-laravel.dropdown-link>
                            </form>

                        </x-slot>

                    </x-laravel.dropdown>

                @else

                    <x-laravel.nav-link :href="route('login')">
                        {{ __('Log in') }}
                    </x-laravel.nav-link>

                    @if (Route::has('register'))
                        <x-laravel.nav-link :href="route('register')">
                            {{ __('Register') }}
                        </x-laravel.nav-link>
                    @endif

                @endauth

            </div>


            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">

                <button
                        @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-700 focus:outline-none transition duration-150 ease-in-out"
                        :aria-expanded="open"
                        aria-label="Toggle navigation menu">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                        <!-- Hamburger icon -->
                        <path
                                :class="{'hidden': open, 'inline-flex': !open}"
                                class="inline-flex"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"/>

                        <!-- Close icon -->
                        <path
                                :class="{'hidden': !open, 'inline-flex': open}"
                                class="hidden"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"/>

                    </svg>
                </button>

            </div>

        </div>
    </div>


    <!-- Responsive Navigation Menu -->
    <div x-show="open"
         x-transition
         @click.outside="open = false"
         class="sm:hidden border-t border-gray-700">

        <!-- Navigation Links -->
        <div class="pt-2 pb-3 space-y-1">

            @auth
                <x-laravel.responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-laravel.responsive-nav-link>
            @endauth

            {{--                @auth--}}
            {{--                    <x-laravel.nav-link :href="route('supportdashboard')" :active="request()->routeIs('dashboard')">--}}
            {{--                        {{ __('Supportdashboard') }}--}}
            {{--                    </x-laravel.nav-link>--}}
            {{--                @endauth--}}
            <x-laravel.responsive-nav-link :href="route('userdashboard')" :active="request()->routeIs('userdashboard')">
                {{ __('Dashboard') }}
            </x-laravel.responsive-nav-link>
            <x-laravel.responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-laravel.responsive-nav-link>
            <x-laravel.responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                {{ __('About') }}
            </x-laravel.responsive-nav-link>

            <x-laravel.responsive-nav-link :href="route('user-impact')" :active="request()->routeIs('user-impact')">
                {{ __('Impact') }}
            </x-laravel.responsive-nav-link>

            <x-laravel.responsive-nav-link :href="route('project')" :active="request()->routeIs('project')">
                {{ __('Project') }}
            </x-laravel.responsive-nav-link>

            <x-laravel.responsive-nav-link :href="route('donate.create')" :active="request()->routeIs('donate.create')">
                {{ __('Donation') }}
            </x-laravel.responsive-nav-link>

            @auth
                @if (Auth::user()->role === 'user')
                    <x-laravel.responsive-nav-link :href="route('inquire')" :active="request()->routeIs('inquire')">
                        {{ __('Contact') }}
                    </x-laravel.responsive-nav-link>
                @endif
            @endauth

        </div>


        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-700">

            @auth
                <div class="px-4">

                    <div class="font-medium text-base text-gray-200">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="font-medium text-sm text-gray-400">
                        {{ Auth::user()->email }}
                    </div>

                </div>

                <div class="mt-3 space-y-1">

                    <x-laravel.responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-laravel.responsive-nav-link>

                    <x-laravel.responsive-nav-link :href="route('receipt')">
                        {{ __('Receipt') }}
                    </x-laravel.responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-laravel.responsive-nav-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-laravel.responsive-nav-link>
                    </form>

                </div>

            @else

                <div class="mt-3 space-y-1">

                    <x-laravel.responsive-nav-link :href="route('login')">
                        {{ __('Log in') }}
                    </x-laravel.responsive-nav-link>

                    @if (Route::has('register'))
                        <x-laravel.responsive-nav-link :href="route('register')">
                            {{ __('Register') }}
                        </x-laravel.responsive-nav-link>
                    @endif

                </div>

            @endauth

        </div>

    </div>
</nav>

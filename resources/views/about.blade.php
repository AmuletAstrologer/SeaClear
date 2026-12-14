<x-app-layout title="About">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About') }}
        </h2>
    </x-slot>


    <div class="px-4 py-8 sm:px-6 sm:py-10 lg:px-8 space-y-8">

        {{-- OUR MISSION --}}
        <section
                class="relative mx-auto w-full max-w-6xl overflow-hidden border-2 border-cyan-400 bg-gray-700 p-5 shadow-xl shadow-indigo-950/40 sm:p-8 lg:p-10">

            <h2 class="text-2xl font-semibold text-cyan-300 sm:text-3xl md:text-4xl">
                OUR MISSION
            </h2>

            <div class="mt-5 max-w-5xl space-y-6 text-sm leading-7 text-white sm:mt-6 sm:text-base sm:leading-8 md:text-lg">

                <p>
                    At SeaClear we strive to rid the oceans of trash and transform it into usable everyday items.
                    A world left for future generations to come for as many countries as our reach allows it.
                </p>

                <p>
                    We do this with the newest and most advanced technology to date to ensure the best results,
                    because our world and animals deserve it.
                </p>

            </div>
        </section>


        {{-- PAST PROJECTS --}}
        <section
                x-data="{ openProject: 'sweden' }"
                class="relative mx-auto w-full max-w-6xl overflow-hidden border-2 border-cyan-400 bg-gray-700 p-4 shadow-xl shadow-indigo-950/40 sm:p-6 lg:p-8">

            <h2 class="text-2xl font-semibold text-cyan-300 sm:text-3xl md:text-4xl">
                PAST PROJECTS
            </h2>

            <div class="mt-6 space-y-4">

                {{-- SWEDEN --}}
                <div class="overflow-hidden rounded-2xl border-4 border-white bg-cyan-500">

                    <button
                            @click="openProject = openProject === 'sweden' ? null : 'sweden'"
                            class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition hover:bg-cyan-400 sm:gap-5 sm:px-6 sm:py-3">

                        {{-- Location Icon --}}
                        <svg class="h-8 w-8 shrink-0 fill-blue-500 sm:h-10 sm:w-10"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24">

                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 10a3 3 0 110-6 3 3 0 010 6z"/>

                        </svg>

                        {{-- Project Name --}}
                        <span class="flex-1 text-base font-bold text-white sm:text-xl md:text-2xl">
                    Sweden, 2026
                </span>

                        {{-- Arrow --}}
                        <svg
                                class="h-6 w-6 shrink-0 text-white transition-transform duration-300 sm:h-8 sm:w-8"
                                :class="{ 'rotate-180': openProject === 'sweden' }"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 15l8-8 8 8"/>

                        </svg>

                    </button>
                    {{-- Project Description --}}
                    <div
                            x-show="openProject === 'sweden'"
                            x-transition
                            class="border-t-2 border-white px-4 py-5 sm:px-6 sm:py-6">

                        <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-2">

                            {{-- Project Image --}}
                            <div class="overflow-hidden rounded-xl border-2 border-white">
                                <img
                                        src="{{ asset('images/projects/sweden.jpg') }}"
                                        alt="Sea Clear cleaning the waters in Stockholm"
                                        class="h-56 w-full object-cover sm:h-72 md:h-80">
                            </div>

                            {{-- Description --}}
                            <div class="space-y-4 text-base leading-8 text-slate-950 sm:text-lg sm:leading-9">

                                <p>
                                    In Stockholm last summer, Sea Clear removed 3,000 tons of trash from the water.
                                </p>

                                <p>
                                    Sea Clear thanks its supporters in the background for their continuous help.
                                    Just 500 people alone have helped out, not only with donations but also with their
                                    labour.
                                </p>

                            </div>

                        </div>
                    </div>

                </div>


                {{-- AMSTERDAM --}}
                <div class="overflow-hidden rounded-2xl border-4 border-white bg-cyan-500">

                    <button
                            @click="openProject = openProject === 'amsterdam' ? null : 'amsterdam'"
                            class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition hover:bg-cyan-400 sm:gap-5 sm:px-6 sm:py-3">

                        {{-- Location Icon --}}
                        <svg class="h-8 w-8 shrink-0 fill-blue-500 sm:h-10 sm:w-10"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24">

                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 10a3 3 0 110-6 3 3 0 010 6z"/>

                        </svg>

                        {{-- Project Name --}}
                        <span class="flex-1 text-base font-bold text-white sm:text-xl md:text-2xl">
                    Amsterdam, 2026
                </span>

                        {{-- Arrow --}}
                        <svg
                                class="h-6 w-6 shrink-0 text-white transition-transform duration-300 sm:h-8 sm:w-8"
                                :class="{ 'rotate-180': openProject === 'amsterdam' }"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 15l8-8 8 8"/>

                        </svg>

                    </button>

                    {{-- Project Description --}}
                    {{-- Project Description --}}
                    <div
                            x-show="openProject === 'amsterdam'"
                            x-transition
                            class="border-t-2 border-white px-4 py-5 sm:px-6 sm:py-6">

                        <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-2">

                            {{-- Project Image --}}
                            <div class="overflow-hidden rounded-xl border-2 border-white">
                                <img
                                        src="{{ asset('images/projects/amsterdam.jpg') }}"
                                        alt="Canal cleaning project in Amsterdam"
                                        class="h-56 w-full object-cover sm:h-72 md:h-80">
                            </div>

                            {{-- Description --}}
                            <div class="space-y-4 text-base leading-8 text-slate-950 sm:text-lg sm:leading-9">

                                <p>
                                    Last month, Amsterdam proudly announced the start of their canal cleaning
                                    initiative,
                                    organised by 10-year member Jan Kan.
                                </p>

                                <p>
                                    Jan wanted to do something for the city he loved, so he reached out to Sea Clear
                                    and brought together this wonderful idea.
                                </p>

                            </div>

                        </div>
                    </div>

                </div>


                {{-- ENGLAND --}}
                <div class="overflow-hidden rounded-2xl border-4 border-white bg-cyan-500">

                    <button
                            @click="openProject = openProject === 'england' ? null : 'england'"
                            class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition hover:bg-cyan-400 sm:gap-5 sm:px-6 sm:py-3">

                        {{-- Location Icon --}}
                        <svg class="h-8 w-8 shrink-0 fill-blue-500 sm:h-10 sm:w-10"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24">

                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 10a3 3 0 110-6 3 3 0 010 6z"/>

                        </svg>

                        {{-- Project Name --}}
                        <span class="flex-1 text-base font-bold text-white sm:text-xl md:text-2xl">
                    England, 2026
                </span>

                        {{-- Arrow --}}
                        <svg
                                class="h-6 w-6 shrink-0 text-white transition-transform duration-300 sm:h-8 sm:w-8"
                                :class="{ 'rotate-180': openProject === 'england' }"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 15l8-8 8 8"/>

                        </svg>

                    </button>

                    {{-- Project Description --}}
                    <div
                            x-show="openProject === 'england'"
                            x-transition
                            class="border-t-2 border-white px-4 py-5 sm:px-6 sm:py-6">

                        <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-2">

                            {{-- Project Image --}}
                            <div class="overflow-hidden rounded-xl border-2 border-white">
                                <img
                                        src="{{ asset('images/projects/england.jpg') }}"
                                        alt="Sea Clear beach cleaning project in England"
                                        class="h-56 w-full object-cover sm:h-72 md:h-80">
                            </div>

                            {{-- Description --}}
                            <div class="space-y-4 text-base leading-8 text-slate-950 sm:text-lg sm:leading-9">

                                <p>
                                    Scotland Yard announced a joint venture with Sea Clear to help clean up
                                    the beaches of England.
                                </p>

                                <p>
                                    This also provides an opportunity to expand Sea Clear's reach
                                    throughout the wonderful United Kingdom!
                                </p>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </section>


        {{-- ADDITIONAL CONTENT --}}
        {{--        <section class="relative mx-auto w-full max-w-3xl overflow-hidden border-2 border-cyan-400 bg-slate-950 p-5 shadow-xl shadow-indigo-950/40 sm:p-8 lg:p-10">--}}

        {{--            <h2 class="text-2xl font-semibold text-cyan-300 sm:text-3xl">--}}
        {{--                ---}}
        {{--            </h2>--}}

        {{--            <div class="mx-auto mt-5 max-w-2xl space-y-6 text-sm leading-7 text-slate-300 sm:mt-6 sm:text-base sm:leading-8 md:text-lg">--}}

        {{--                <p>--}}
        {{--                    ---}}
        {{--                </p>--}}

        {{--                --}}{{-- IMAGE HERE --}}
        {{--            </div>--}}
        {{--        </section>--}}

    </div>

    @include('profile.partials.footer')
</x-app-layout>

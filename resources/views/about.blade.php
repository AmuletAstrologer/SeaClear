<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About') }}
        </h2>
    </x-slot>

   <div class="text-black font-semibold text-4xl py-4 ml-4 mb-5 uppercase tracking-[0.35em]">
       <h1>Projects</h1>
   </div>

{{--    <div class="py-12">--}}
{{--        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">--}}
{{--            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">--}}
{{--                <div class="p-6 text-gray-900">--}}
{{--                    {{ __("You're on About") }}--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}


    <div class="py-10">
    <section class="relative mx-auto w-full max-w-6xl overflow-hidden border-2 border-cyan-400 bg-slate-950 p-6 shadow-xl shadow-indigo-950/40 sm:p-8">
       <h2 class="text-cyan-300 text-4xl font-semibold">OUR MISSION</h2>
        <div class="mx-auto mt-6 max-w-5xl text-base leading-8 text-white sm:text-lg">
        <p>
            At SeaClear we strive to rid the oceans of trash and transform it into usable everyday items.
            A world left for future generations to come for as many countries as our reach allows it.
        </p>

           {{-- Wordt later weggehaald--}}
            <br>

        <p>We do this with the newest and most advanced technology to date to ensure the best results,
            because our world and animals deserve it.</p>
        </div>

    </section>
    </div>


    <div class="py-8">
        <section class="relative mx-auto w-full max-w-4xl overflow-hidden border-2 border-cyan-400 bg-slate-950 p-6 shadow-xl shadow-indigo-950/40 sm:p-8">
            <h2 class="text-cyan-300 text-4xl font-semibold">PAST PROJECTS</h2>
            <div class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                <x-laravel.dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            {{--MOCK PROJECT DATA FROM DATABASE--}}
                            {{--<div>{{ Auth::user()->name }}</div>--}}

                            {{--FOREACH --}}
                            {{--DROPDOWN --}}
                            <div>SWEDEN, 2026</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                    </x-slot>
                </x-laravel.dropdown>
            </div>

        </section>
    </div>


    <div class="py-8">
        <section class="relative mx-auto w-full max-w-3xl overflow-hidden border-2 border-cyan-400 bg-slate-950 p-6 shadow-xl shadow-indigo-950/40 sm:p-8">
            <h2 class="text-cyan-300">-</h2>
            <div class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                <p>
                    -
                </p>

                {{-- Image here--}}

            </div>

        </section>
    </div>


</x-app-layout>
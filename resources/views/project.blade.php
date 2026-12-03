
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Projects') }}
        </h2>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 sm:py-10 lg:px-8">

        {{-- PROJECT MAP --}}
        <section
                x-data="{
                modalOpen: false,
                selectedProject: null,

                projects: {
                    sweden: {
                        location: 'Stockholm, Sweden',
                        year: '2026',
                        title: 'Sweden Ocean Cleanup',
                        description: 'During the summer of 2026, SeaClear carried out an ocean cleanup operation near Stockholm.',
                        result: '3,000 tons of waste removed from the water.',
                        status: 'Completed'
                    },

                    england: {
                        location: 'England',
                        year: '2026',
                        title: 'England Coastal Cleanup',
                        description: 'SeaClear worked along the English coastline to remove marine debris and protect local marine habitats.',
                        result: 'Mock result: 1,500 tons of waste collected.',
                        status: 'Completed'
                    },

                    amsterdam: {
                        location: 'Amsterdam, Netherlands',
                        year: '2026',
                        title: 'Amsterdam Water Cleanup',
                        description: 'SeaClear focused on removing waste from waterways around Amsterdam, helping keep local waters clean.',
                        result: 'Mock result: 800 tons of waste collected.',
                        status: 'Completed'
                    }
                }
            }"
                @keydown.escape.window="modalOpen = false"
                class="relative mx-auto w-full max-w-6xl overflow-hidden border-2 border-cyan-400 bg-slate-950 shadow-xl shadow-indigo-950/40">

            {{-- MAP IMAGE --}}
            <div class="relative w-full">

                <img
                        src="{{ asset('images/europe-project-map.png') }}"
                        alt="Map showing SeaClear project locations across Europe"
                        class="block h-auto w-full">

                {{-- SWEDEN MARKER --}}
                <button
                        @click="selectedProject = projects.sweden; modalOpen = true"
                        aria-label="View Sweden project"
                        title="Sweden, 2026"
                        class="absolute left-[58.3%] top-[30%] h-[9%] w-[7%] -translate-x-1/2 -translate-y-1/2 rounded-full transition hover:bg-cyan-300/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-cyan-300">
                </button>

                {{-- ENGLAND MARKER --}}
                <button
                        @click="selectedProject = projects.england; modalOpen = true"
                        aria-label="View England project"
                        title="England, 2026"
                        class="absolute left-[38.3%] top-[49.5%] h-[9%] w-[7%] -translate-x-1/2 -translate-y-1/2 rounded-full transition hover:bg-cyan-300/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-cyan-300">
                </button>

                {{-- AMSTERDAM MARKER --}}
                <button
                        @click="selectedProject = projects.amsterdam; modalOpen = true"
                        aria-label="View Amsterdam project"
                        title="Amsterdam, 2026"
                        class="absolute left-[49%] top-[50.3%] h-[9%] w-[7%] -translate-x-1/2 -translate-y-1/2 rounded-full transition hover:bg-cyan-300/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-cyan-300">
                </button>

            </div>


            {{-- PROJECT MODAL --}}
            <div
                    x-show="modalOpen"
                    x-transition.opacity
                    x-cloak
                    @click.self="modalOpen = false"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">

                <div
                        x-show="modalOpen"
                        x-transition
                        class="relative w-full max-w-lg overflow-hidden rounded-xl border-2 border-cyan-400 bg-slate-900 shadow-2xl shadow-cyan-950/40">

                    {{-- MODAL HEADER --}}
                    <div class="flex items-center justify-between gap-4 bg-cyan-500 px-5 py-4 sm:px-6">

                        <div>
                            <p class="text-sm font-medium text-slate-900"
                               x-text="selectedProject?.location">
                            </p>

                            <h2 class="text-xl font-bold text-white sm:text-2xl"
                                x-text="selectedProject?.title">
                            </h2>
                        </div>

                        {{-- CLOSE BUTTON --}}
                        <button
                                @click="modalOpen = false"
                                aria-label="Close project details"
                                class="shrink-0 rounded-full p-2 text-white transition hover:bg-cyan-600">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M6 18L18 6M6 6l12 12"/>

                            </svg>
                        </button>

                    </div>


                    {{-- MODAL CONTENT --}}
                    <div class="space-y-5 p-5 sm:p-6">

                        {{-- YEAR AND STATUS --}}
                        <div class="flex flex-wrap items-center gap-3">

                            <span class="rounded-md bg-slate-800 px-3 py-1 text-sm font-semibold text-cyan-300">
                                <span x-text="selectedProject?.year"></span>
                            </span>

                            <span class="rounded-md bg-emerald-900/50 px-3 py-1 text-sm font-semibold text-emerald-300"
                                  x-text="selectedProject?.status">
                            </span>

                        </div>


                        {{-- DESCRIPTION --}}
                        <div>
                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Overview
                            </h3>

                            <p class="text-sm leading-7 text-slate-300 sm:text-base"
                               x-text="selectedProject?.description">
                            </p>
                        </div>


                        {{-- RESULTS --}}
                        <div class="border-t border-slate-700 pt-4">

                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Results
                            </h3>

                            <p class="text-sm leading-7 text-white sm:text-base"
                               x-text="selectedProject?.result">
                            </p>

                        </div>

                    </div>


                    {{-- MODAL FOOTER --}}
                    <div class="border-t border-slate-700 px-5 py-3 text-right sm:px-6">

                        <button
                                @click="modalOpen = false"
                                class="rounded-md bg-cyan-500 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">

                            Close

                        </button>

                    </div>

                </div>

            </div>

        </section>


        <section class="mt-12 grid gap-6 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="mt-4 text-lg font-semibold text-white">Sweden</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                    -
                </p>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="mt-4 text-lg font-semibold text-white">Amsterdam</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                    -
                </p>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="mt-4 text-lg font-semibold text-white">England</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                    -
                </p>
            </div>


            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="mt-4 text-lg font-semibold text-white">-</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                   -
                </p>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="mt-4 text-lg font-semibold text-white">-</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                    -
                </p>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="mt-4 text-lg font-semibold text-white">-</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                    -
                </p>
            </div>


        </section>

    </div>

</x-app-layout>

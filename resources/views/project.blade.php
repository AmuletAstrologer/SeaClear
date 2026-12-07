
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Projects') }}
        </h2>
    </x-slot>

    <div
            x-data="projectMap"
            @keydown.escape.window="modalOpen = false"
            class="px-4 py-8 sm:px-6 sm:py-10 lg:px-8"
    >

        {{-- PROJECT MAP --}}
        <section
                class="relative mx-auto w-full max-w-6xl overflow-hidden border-2 border-cyan-400 bg-slate-950 shadow-xl shadow-indigo-950/40"
        >

            {{-- INTERACTIVE PROJECT MAP --}}
            <div
                    x-init="initMap($refs.map)"
                    class="relative w-full overflow-hidden"
            >
                <div
                        x-ref="map"
                        class="h-[400px] w-full sm:h-[500px] lg:h-[600px]"
                ></div>
            </div>


            {{-- PROJECT MODAL --}}
            <div
                    x-show="modalOpen"
                    x-transition.opacity
                    x-cloak
                    @click.self="modalOpen = false"
                    class="fixed inset-0 z-[2000] flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
            >

                <div
                        x-show="modalOpen"
                        x-transition
                        class="relative w-full max-w-lg overflow-hidden rounded-xl border-2 border-cyan-400 bg-slate-900 shadow-2xl shadow-cyan-950/40"
                >

                    {{-- MODAL HEADER --}}
                    <div class="flex items-center justify-between gap-4 bg-cyan-500 px-5 py-4 sm:px-6">

                        <div>
                            <p
                                    class="text-sm font-medium text-slate-900"
                                    x-text="selectedProject?.location"
                            ></p>

                            <h2
                                    class="text-xl font-bold text-white sm:text-2xl"
                                    x-text="selectedProject?.title"
                            ></h2>
                        </div>

                        {{-- CLOSE BUTTON --}}
                        <button
                                @click="modalOpen = false"
                                aria-label="Close project details"
                                class="shrink-0 rounded-full p-2 text-white transition hover:bg-cyan-600"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                            >
                                <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12"
                                />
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

                            <span
                                    class="rounded-md bg-emerald-900/50 px-3 py-1 text-sm font-semibold text-emerald-300"
                                    x-text="selectedProject?.status"
                            ></span>

                        </div>


                        {{-- DESCRIPTION --}}
                        <div>
                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Overview
                            </h3>

                            <p
                                    class="text-sm leading-7 text-slate-300 sm:text-base"
                                    x-text="selectedProject?.description"
                            ></p>
                        </div>


                        {{-- RESULTS --}}
                        <div class="border-t border-slate-700 pt-4">

                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Results
                            </h3>

                            <p
                                    class="text-sm leading-7 text-white sm:text-base"
                                    x-text="selectedProject?.result"
                            ></p>

                        </div>

                    </div>


                    {{-- MODAL FOOTER --}}
                    <div class="border-t border-slate-700 px-5 py-3 text-right sm:px-6">

                        <button
                                @click="modalOpen = false"
                                class="rounded-md bg-cyan-500 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400"
                        >
                            Close
                        </button>

                    </div>

                </div>

            </div>

        </section>

     {{-- FILTER    --}}
         <section>
             <div class="mt-4 relative mx-auto w-full overflow-hidden border-2 border-cyan-400 text-black">Filter</div>
         </section>

        {{-- PROJECT CARDS --}}
        <section class="mx-auto mt-12 grid w-full max-w-6xl gap-6 sm:grid-cols-2 lg:grid-cols-3">

            <template x-for="(project, index) in projects" :key="project.title">

                <button
                        type="button"
                        @click="
                selectedProject = project;
                modalOpen = true;
            "
                        class="group rounded-xl border border-slate-800 bg-slate-900/70 p-6 text-left transition duration-300 hover:border-cyan-400 hover:bg-slate-900 hover:shadow-lg hover:shadow-cyan-950/30"
                >

                    {{-- LOCATION AND YEAR --}}
                    <div class="flex items-center justify-between gap-3">

                <span
                        class="text-sm font-medium text-cyan-400"
                        x-text="project.location"
                ></span>

                        <span
                                class="rounded-md bg-slate-800 px-2 py-1 text-xs text-slate-300"
                                x-text="project.year"
                        ></span>

                    </div>


                    {{-- PROJECT TITLE --}}
                    <h2
                            class="mt-4 text-lg font-semibold text-white transition group-hover:text-cyan-300"
                            x-text="project.title"
                    ></h2>


                    {{-- PROJECT DESCRIPTION --}}
                    <p
                            class="mt-2 text-sm leading-6 text-slate-400"
                            x-text="project.description"
                    ></p>


                    {{-- PROJECT STATUS --}}
                    <div class="mt-5 flex items-center justify-between border-t border-slate-800 pt-4">

                <span
                        class="rounded-md bg-emerald-900/50 px-3 py-1 text-xs font-semibold text-emerald-300"
                        x-text="project.status"
                ></span>

                        <span class="text-sm font-semibold text-cyan-400 transition group-hover:translate-x-1">
                    View project →
                </span>

                    </div>

                </button>

            </template>

        </section>
    </div>

</x-app-layout>

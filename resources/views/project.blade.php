<x-app-layout>


    {{-- OUR MISSION --}}
    <section class="mx-auto mt-8 w-full max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white
                p-6 shadow-lg shadow-slate-200/70
                sm:p-8 lg:p-10">

            <h2 class="text-2xl font-semibold text-cyan-600
                   sm:text-3xl md:text-4xl">
                OUR MISSION
            </h2>

            <div class="mt-5 max-w-5xl space-y-6
                    text-sm leading-7 text-slate-700
                    sm:mt-6 sm:text-base sm:leading-8 md:text-lg">

                <p>
                    At SeaClear we strive to rid the oceans of trash and transform
                    it into usable everyday items. A world left for future
                    generations to come for as many countries as our reach allows it.
                </p>

                <p>
                    We do this with the newest and most advanced technology to date
                    to ensure the best results, because our world and animals deserve it.
                </p>

            </div>
        </div>
    </section>


    <section class="mx-auto mt-10 w-full max-w-6xl px-4 pl-8 sm:px-6 sm:pl-10 lg:px-8 lg:pl-12">

        <h2 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">
            Projects
        </h2>

        <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">
            Explore our ocean cleanup projects and discover the impact
            we are making around the world.
        </p>
    </section>


    <div
            x-data="projectMap"
            @keydown.escape.window="
            modalOpen = false;
            addProjectModalOpen = false;
            editProjectModalOpen = false;
        "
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
                        class="h-[400px] w-full bg-slate-950 sm:h-[500px] lg:h-[400px]"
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
                        class="relative w-full max-w-lg overflow-hidden rounded-xl border-2 border-cyan-400 bg-white shadow-2xl shadow-slate-300/60"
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

                        <button
                                @click="modalOpen = false"
                                aria-label="Close project details"
                                class="shrink-0 rounded-full p-2 text-white transition hover:bg-cyan-600"
                        >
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

                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-md bg-cyan-50 px-3 py-1 text-sm font-semibold text-cyan-800"
                                  x-text="selectedProject?.year"></span>

                            <span
                                    class="rounded-md px-3 py-1 text-sm font-semibold"
                                    :class="selectedProject?.status === 'Completed'
        ? 'bg-emerald-100 text-emerald-700'
        : 'bg-amber-100 text-amber-700'"
                                    x-text="selectedProject?.status"
                            ></span>
                        </div>

                        <div>
                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Overview
                            </h3>

                            <p
                                    class="text-sm leading-7 text-slate-600 sm:text-base"
                                    x-text="selectedProject?.description"
                            ></p>
                        </div>

                        <div class="border-t border-slate-200 pt-4">
                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Results
                            </h3>

                            <p
                                    class="text-sm leading-7 text-slate-800 sm:text-base"
                                    x-text="selectedProject?.result"
                            ></p>
                        </div>

                    </div>

                    {{-- MODAL FOOTER --}}
                    <div class="border-t border-slate-200 px-5 py-3 text-right sm:px-6">

                        @auth
                            @if(auth()->user()->role == "admin" )
                                <button
                                        type="button"
                                        @click="openEditProject()"
                                        class="rounded-md border border-cyan-400 px-5 py-2 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500 hover:text-slate-950"
                                >
                                    Edit project
                                </button>
                            @endif
                        @endauth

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


        {{-- FILTER AND ADD PROJECT --}}
        <section
                class="mx-auto mt-8 w-full max-w-6xl rounded-xl border bg-white p-5 shadow-lg shadow-slate-200/70">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                {{-- FILTER --}}
                <div class="w-full sm:max-w-xs">
                    <label
                            for="projectFilter"
                            class="mb-2 block text-sm font-semibold text-cyan-700"
                    >
                        Filter projects
                    </label>

                    <select
                            id="projectFilter"
                            x-model="filterStatus"
                            class="w-full rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-cyan-500 focus:ring-cyan-500"
                    >
                        <option value="All">All projects</option>
                        <option value="Completed">Completed</option>
                        <option value="In Progress">In Progress</option>
                    </select>
                </div>

                {{-- ADD PROJECT BUTTON --}}
                @auth
                    @if (auth()->user()->role == "admin")
                        <button
                                type="button"
                                @click="addProjectModalOpen = true"
                                class="rounded-md bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400"
                        >
                            + Add new location
                        </button>
                    @endauth
                @endif

            </div>

        </section>


        {{-- PROJECT CARDS --}}
        <section
                x-ref="projectCards"
                class="mx-auto mt-8 grid w-full max-w-6xl gap-6 sm:grid-cols-2 lg:grid-cols-3"
        >

            <template
                    x-for="project in filteredProjects()"
                    :key="project.title"
            >
                <article
                        @click="flyToProject(project)"
                        class="group cursor-pointer rounded-xl border bg-white p-6 text-left shadow-md shadow-slate-200/70 transition duration-300 hover:border-cyan-500 hover:bg-cyan-50/40"
                >

                    {{-- LOCATION AND YEAR --}}
                    <div class="flex items-center justify-between gap-3">
                <span
                        class="text-sm font-medium text-cyan-700"
                        x-text="project.location"
                ></span>

                        <span
                                class="rounded-md bg-slate-100 px-2 py-1 text-xs text-slate-600"
                                x-text="project.year"
                        ></span>
                    </div>

                    {{-- PROJECT TITLE --}}
                    <h2
                            class="mt-4 text-lg font-semibold text-slate-900 transition group-hover:text-cyan-700"
                            x-text="project.title"
                    ></h2>

                    {{-- PROJECT DESCRIPTION --}}
                    <p
                            class="mt-2 text-sm leading-6 text-slate-600"
                            x-text="project.description"
                    ></p>

                    {{-- PROJECT STATUS AND VIEW BUTTON --}}
                    <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4">

                <span
                        class="rounded-md px-3 py-1 text-xs font-semibold"
                        :class="project.status === 'Completed'
                        ? 'bg-emerald-100 text-emerald-700'
                        : 'bg-amber-100 text-amber-700'"
                        x-text="project.status"
                ></span>

                        <button
                                type="button"
                                @click.stop="openProject(project)"
                                class="text-sm font-semibold text-cyan-700 transition hover:text-cyan-900"
                        >
                            View project →
                        </button>

                    </div>

                </article>
            </template>

            {{-- EMPTY FILTER RESULT --}}
            <p
                    x-show="filteredProjects().length === 0"
                    class="col-span-full py-8 text-center text-slate-500"
            >
                No projects found for this filter.
            </p>

        </section>


        {{-- ADD PROJECT MODAL --}}
        <div
                x-show="addProjectModalOpen"
                x-transition.opacity
                x-cloak
                @click.self="addProjectModalOpen = false"
                class="fixed inset-0 z-[2100] flex items-center justify-center overflow-y-auto bg-slate-950/80 p-4 backdrop-blur-sm"
        >

            <div
                    x-show="addProjectModalOpen"
                    x-transition
                    class="my-auto w-full max-w-xl overflow-hidden rounded-xl border-2 border-cyan-400 bg-white shadow-2xl shadow-slate-300/60"
            >

                {{-- FORM HEADER --}}
                <div class="flex items-center justify-between bg-cyan-500 px-5 py-4">
                    <h2 class="text-xl font-bold text-slate-950">
                        Add New Project
                    </h2>

                    <button
                            type="button"
                            @click="addProjectModalOpen = false"
                            class="rounded-full p-2 text-slate-950 transition hover:bg-cyan-400"
                            aria-label="Close form"
                    >
                        ✕
                    </button>
                </div>


                {{-- FORM --}}
                <form
                        @submit.prevent="addProject()"
                        class="space-y-4 bg-white p-5 sm:p-6"
                >

                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Project title
                        </label>

                        <input
                                type="text"
                                x-model="newProject.title"
                                required
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        >
                    </div>


                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Location
                        </label>

                        <input
                                type="text"
                                x-model="newProject.location"
                                required
                                placeholder="e.g. Rotterdam, Netherlands"
                                @change="updateCoordinatesFromLocation()"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        >
                    </div>


                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-1 block text-sm font-medium text-cyan-800">
                                Year
                            </label>

                            <input
                                    type="number"
                                    x-model="newProject.year"
                                    min="2000"
                                    max="2100"
                                    required
                                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-cyan-800">
                                Status
                            </label>

                            <select
                                    x-model="newProject.status"
                                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                            >
                                <option value="Completed">Completed</option>
                                <option value="In Progress">In Progress</option>
                            </select>
                        </div>

                    </div>


                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Description
                        </label>

                        <textarea
                                x-model="newProject.description"
                                required
                                rows="3"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        ></textarea>
                    </div>


                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Project results
                        </label>

                        <textarea
                                x-model="newProject.result"
                                required
                                rows="2"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        ></textarea>
                    </div>


                    {{-- COORDINATES --}}
                    <div class="border-t border-slate-200 pt-4">

                        <h3 class="mb-2 font-semibold text-cyan-800">
                            Map Coordinates
                        </h3>

                        <p class="mb-3 text-xs leading-5 text-slate-500">
                            Enter the latitude and longitude of the project location.
                        </p>

                        <div class="grid gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-1 block text-sm text-slate-600">
                                    Latitude
                                </label>

                                <input
                                        type="number"
                                        x-model="newProject.latitude"
                                        min="-90"
                                        max="90"
                                        step="any"
                                        required
                                        placeholder="e.g. 51.9244"
                                        @change="updateLocationFromCoordinates()"
                                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-sm text-slate-600">
                                    Longitude
                                </label>

                                <input
                                        type="number"
                                        x-model="newProject.longitude"
                                        min="-180"
                                        max="180"
                                        step="any"
                                        required
                                        placeholder="e.g. 4.4777"
                                        @change="updateLocationFromCoordinates()"
                                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                                >
                            </div>

                        </div>
                    </div>


                    {{-- FORM BUTTONS --}}
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-700 pt-4 sm:flex-row">

                        <button
                                type="button"
                                @click="addProjectModalOpen = false"
                                class="rounded-md border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                        >
                            Cancel
                        </button>

                        <button
                                type="submit"
                                class="rounded-md bg-cyan-500 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400"
                        >
                            Add project
                        </button>

                    </div>

                </form>

            </div>

        </div>

        {{-- EDIT PROJECT MODAL --}}
        <div
                x-show="editProjectModalOpen"
                x-transition.opacity
                x-cloak
                @click.self="editProjectModalOpen = false"
                class="fixed inset-0 z-[2200] flex items-center justify-center overflow-y-auto bg-slate-950/80 p-4 backdrop-blur-sm"
        >
            <div
                    x-show="editProjectModalOpen"
                    x-transition
                    class="my-auto w-full max-w-xl overflow-hidden rounded-xl border-2 border-cyan-400 bg-white shadow-2xl shadow-slate-300/60"
            >

                {{-- HEADER --}}
                <div class="flex items-center justify-between bg-cyan-500 px-5 py-4">
                    <h2 class="text-xl font-bold text-slate-950">
                        Edit Project
                    </h2>

                    <button
                            type="button"
                            @click="editProjectModalOpen = false"
                            class="rounded-full p-2 text-slate-950 transition hover:bg-cyan-400"
                    >
                        ✕
                    </button>
                </div>

                {{-- FORM --}}
                <form
                        @submit.prevent="saveProjectEdits()"
                        class="space-y-4 bg-white p-5 sm:p-6"
                >

                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Project title
                        </label>

                        <input
                                type="text"
                                x-model="editProjectData.title"
                                required
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Location
                        </label>

                        <input
                                type="text"
                                x-model="editProjectData.location"
                                required
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        >
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-1 block text-sm font-medium text-cyan-800">
                                Year
                            </label>

                            <input
                                    type="number"
                                    x-model="editProjectData.year"
                                    min="2000"
                                    max="2100"
                                    required
                                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-cyan-800">
                                Status
                            </label>

                            <select
                                    x-model="editProjectData.status"
                                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                            >
                                <option value="Completed">Completed</option>
                                <option value="In Progress">In Progress</option>
                            </select>
                        </div>

                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Description
                        </label>

                        <textarea
                                x-model="editProjectData.description"
                                required
                                rows="3"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        ></textarea>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-cyan-800">
                            Project results
                        </label>

                        <textarea
                                x-model="editProjectData.result"
                                required
                                rows="2"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                        ></textarea>
                    </div>

                    {{-- COORDINATES --}}
                    <div class="border-t border-slate-200 pt-4">

                        <h3 class="mb-2 font-semibold text-cyan-800">
                            Map Coordinates
                        </h3>

                        <div class="grid gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-1 block text-sm text-slate-600">
                                    Latitude
                                </label>

                                <input
                                        type="number"
                                        x-model="editProjectData.latitude"
                                        min="-90"
                                        max="90"
                                        step="any"
                                        required
                                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-sm text-slate-600">
                                    Longitude
                                </label>

                                <input
                                        type="number"
                                        x-model="editProjectData.longitude"
                                        min="-180"
                                        max="180"
                                        step="any"
                                        required
                                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:ring-cyan-500"
                                >
                            </div>

                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex justify-end gap-3 border-t border-slate-200 pt-4">

                        <button
                                type="button"
                                @click="editProjectModalOpen = false"
                                class="rounded-md border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                        >
                            Cancel
                        </button>

                        <button
                                type="submit"
                                class="rounded-md bg-cyan-500 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400"
                        >
                            Save changes
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
    @include('profile.partials.footer')


</x-app-layout>


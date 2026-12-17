<x-app-layout>

    {{-- OUR MISSION --}}
    <section class="project-enter mx-auto mt-8 w-full max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl border-2 border-cyan-400 bg-gray-800
                p-6 shadow-lg shadow-slate-200/70
                sm:p-8 lg:p-10">

            <h2 class="text-2xl text-white
                   sm:text-3xl md:text-4xl">
                OUR MISSION
            </h2>

            <div class="mt-5 max-w-5xl space-y-6
                    text-sm leading-7 text-shadow-white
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


    <section class="project-enter-delayed mx-auto mt-10 w-full max-w-6xl px-4 pl-8 sm:px-6 sm:pl-10 lg:px-8 lg:pl-12">

        <h2 class="mt-2 text-3xl text-slate-900 sm:text-4xl">
            Projects
        </h2>

        <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">
            Explore our ocean cleanup projects and discover the impact
            we are making around the world.
        </p>
    </section>


    <div
            x-data="projectMap(
            @js($projects),
            @js(auth()->check() && auth()->user()->role == 'admin'))"
            @keydown.escape.window="
            modalOpen = false;
            addProjectModalOpen = false;
            editProjectModalOpen = false;
            folderModalOpen = false;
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
                    class="project-map-fade relative w-full overflow-hidden"
            >
                <div
                        x-ref="map"
                        class="h-[400px] w-full bg-slate-950 sm:h-[500px] lg:h-[400px]"
                ></div>
            </div>


            {{-- PROJECT MODAL --}}
            <div
                    x-show="modalOpen"
                    x-transition.opacity.duration.180ms
                    x-cloak
                    @click.self="modalOpen = false"
                    class="project-modal-motion fixed inset-0 z-[2000] flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
            >
                <div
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
                    <div class="space-y-5 p-5 sm:p-6 bg-gray-800">

                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-md bg-slate-800 px-3 py-1 text-sm font-semibold text-cyan-300"
                                  x-text="selectedProject?.year"></span>

                            <span
                                    class="rounded-md px-3 py-1 text-sm font-semibold"
                                    :class="selectedProject?.status === 'Completed'
        ? 'bg-emerald-900/50 text-emerald-300'
        : 'bg-amber-900/50 text-amber-300'"
                                    x-text="selectedProject?.status"
                            ></span>
                        </div>

                        <div>
                            <h3 class="mb-2 text-lg font-semibold text-cyan-300">
                                Project Overview
                            </h3>

                            <p
                                    class="text-sm leading-7 text-slate-300 sm:text-base"
                                    x-text="selectedProject?.description"
                            ></p>
                        </div>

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
                        <template x-if="selectedProject?.status === 'In Progress'">
                            <a
                                    :href="`/donate/${selectedProject.id}`"
                                    @click.stop
                                    class="rounded-md border border-cyan-400 mr-1 px-6 py-2.5 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500 hover:text-slate-950"
                            >
                                Donate
                            </a>
                        </template>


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
                class="project-filter-fade mx-auto mt-8 w-full max-w-6xl rounded-xl border-2 border-cyan-400 bg-gray-800 p-5 shadow-lg shadow-indigo-950/30">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                {{-- FILTER --}}
                <div class="w-full sm:max-w-xs">
                    <label
                            for="projectFilter"
                            class="mb-2 block text-sm font-semibold text-cyan-300"
                    >
                        Filter projects
                    </label>

                    <select
                            id="projectFilter"
                            x-model="filterStatus"
                            class="w-full rounded-md border border-cyan-900 bg-slate-900 px-4 py-2.5 text-sm text-cyan-100 focus:border-cyan-400 focus:ring-cyan-400"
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
                    @endif
                @endauth

            </div>

        </section>


        {{-- PROJECT CARDS --}}
        <section
                x-ref="projectCards"
                class="mx-auto mt-8 grid w-full max-w-6xl gap-6 sm:grid-cols-2 lg:grid-cols-3"
        >

            <template
                    x-for="group in filteredProjectGroups()"
                    :key="group.key"
            >
                <div class="project-folder relative isolate">

                    {{-- FOLDER TAB --}}
                    <div
                            class="folder-tab absolute -top-2 left-5 z-0 h-6 w-20 overflow-hidden rounded-t-md border border-cyan-700 bg-gray-800"
                    >
                        <template x-if="group.country_code">
                            <img
                                    :src="'https://flagcdn.com/w80/' + group.country_code.toLowerCase() + '.png'"
                                    :alt="group.country + ' flag'"
                                    class="h-full w-full object-fill"
                            >
                        </template>
                    </div>

                    {{-- PROJECT CARD --}}
                    <article
                            @click="openFolder(group)"
                            class="group relative z-10 cursor-pointer rounded-xl border border-cyan-400 bg-gray-800 p-6 text-left shadow-lg shadow-cyan-950/30 transition duration-200 hover:border-cyan-300 hover:bg-slate-900/70 hover:shadow-xl motion-safe:hover:-translate-y-0.5 motion-safe:focus-within:-translate-y-0.5 motion-reduce:transition-none"
                    >


                    {{-- LOCATION AND YEAR --}}
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">

                            <template x-if="group.country_code">
                                <img
                                        :src="'https://flagcdn.com/w80/' + group.country_code.toLowerCase() + '.png'"
                                        :alt="group.country + ' flag'"
                                        class="h-4 w-6 rounded-sm object-fill shadow-sm"
                                >
                            </template>

                            <span
                                    class="text-sm font-medium text-cyan-400"
                                    x-text="group.country"
                            ></span>

                        </div>




                        <span
                                class="rounded-md bg-slate-800 px-2 py-1 text-xs text-white"
                                x-text="group.projects[0].year"
                        ></span>

                    </div>

                    {{-- PROJECT COUNT --}}
                    <div class="mt-4 flex items-center gap-2">

                <span
                        class="rounded-md bg-cyan-950 px-3 py-1 text-xs font-semibold text-cyan-300"
                        x-text="group.projects.length + (group.projects.length === 1 ? ' project' : ' projects')"
                ></span>

                        <span
                                x-show="group.projects.length > 1"
                                class="text-xs text-slate-400"
                        >
                    <span x-text="group.projects.length"></span> items in folder
                </span>

                    </div>

                    {{-- NEWEST PROJECT TITLE --}}
                    <h2
                            class="mt-4 text-lg font-semibold text-white transition group-hover:text-cyan-300"
                            x-text="group.projects[0].title"
                    ></h2>

                    {{-- NEWEST PROJECT DESCRIPTION --}}
                    <p
                            class="mt-2 text-sm leading-6 text-white"
                            x-text="group.projects[0].description"
                    ></p>

                    {{-- PROJECT STATUS AND BUTTON --}}
                    <div class="mt-5 flex items-center justify-between border-t border-slate-800 pt-4">

                <span
                        class="rounded-md px-3 py-1 text-xs font-semibold"
                        :class="group.projects[0].status === 'Completed'
                        ? 'bg-emerald-900/50 text-emerald-300'
                        : 'bg-amber-900/50 text-amber-300'"
                        x-text="group.projects[0].status"
                ></span>

                        <button
                                type="button"
                                @click.stop="openFolder(group)"
                                class="text-sm font-semibold text-cyan-400 transition hover:text-cyan-300"
                        >
                            View folder
                            <span aria-hidden="true"
                                  class="inline-block transition-transform duration-200 motion-safe:group-hover:translate-x-1 motion-safe:group-focus-within:translate-x-1 motion-reduce:transition-none">→</span>
                        </button>

                    </div>

                    </article>
                </div>
            </template>

        </section>


        {{-- ADD PROJECT MODAL --}}
        <div
                x-show="addProjectModalOpen"
                x-transition.opacity.duration.180ms
                x-cloak
                @click.self="addProjectModalOpen = false"
                class="project-modal-motion fixed inset-0 z-[2100] flex items-center justify-center overflow-y-auto bg-slate-950/80 p-4 backdrop-blur-sm"
        >

            <div
                    class="my-auto w-full max-w-xl overflow-hidden rounded-xl border-2 border-cyan-400 bg-slate-900 shadow-2xl shadow-cyan-950/40"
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
                        class="space-y-4 p-5 sm:p-6"
                >

                    <div>
                        <label for="add-project-title" class="mb-1 block text-sm font-medium text-cyan-300">
                            Project title
                        </label>

                        <input
                                id="add-project-title"
                                type="text"
                                x-model="newProject.title"
                                required
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        >
                    </div>


                    <div>
                        <label for="add-project-location" class="mb-1 block text-sm font-medium text-cyan-300">
                            Location
                        </label>

                        <input
                                id="add-project-location"
                                type="text"
                                x-model="newProject.location"
                                required
                                placeholder="e.g. Rotterdam, Netherlands"
                                @change="updateCoordinatesFromLocation()"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        >
                    </div>

                    <div>
                        <label for="add-project-country" class="mb-1 block text-sm font-medium text-cyan-300">
                            Country
                        </label>

                        <input
                                id="add-project-country"
                                type="text"
                                x-model="newProject.country"
                                readonly
                                placeholder="Automatically detected"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-300"
                        >
                    </div>


                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label for="add-project-year" class="mb-1 block text-sm font-medium text-cyan-300">
                                Year
                            </label>

                            <input
                                    id="add-project-year"
                                    type="number"
                                    x-model="newProject.year"
                                    min="2000"
                                    max="2100"
                                    required
                                    class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                            >
                        </div>

                        <div>
                            <label for="add-project-status" class="mb-1 block text-sm font-medium text-cyan-300">
                                Status
                            </label>

                            <select
                                    id="add-project-status"
                                    x-model="newProject.status"
                                    class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                            >
                                <option value="Completed">Completed</option>
                                <option value="In Progress">In Progress</option>
                            </select>
                        </div>

                    </div>


                    <div>
                        <label for="add-project-description" class="mb-1 block text-sm font-medium text-cyan-300">
                            Description
                        </label>

                        <textarea
                                id="add-project-description"
                                x-model="newProject.description"
                                required
                                rows="3"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        ></textarea>
                    </div>


                    <div>
                        <label for="add-project-result" class="mb-1 block text-sm font-medium text-cyan-300">
                            Project results
                        </label>

                        <textarea
                                id="add-project-result"
                                x-model="newProject.result"
                                required
                                rows="2"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        ></textarea>
                    </div>


                    {{-- COORDINATES --}}
                    <div class="border-t border-slate-700 pt-4">

                        <h3 class="mb-2 font-semibold text-cyan-300">
                            Map Coordinates
                        </h3>

                        <p class="mb-3 text-xs leading-5 text-slate-400">
                            Enter the latitude and longitude of the project location.
                        </p>

                        <div class="grid gap-4 sm:grid-cols-2">

                            <div>
                                <label for="add-project-latitude" class="mb-1 block text-sm text-slate-300">
                                    Latitude
                                </label>

                                <input
                                        id="add-project-latitude"
                                        type="number"
                                        x-model="newProject.latitude"
                                        min="-90"
                                        max="90"
                                        step="any"
                                        required
                                        placeholder="e.g. 51.9244"
                                        @change="updateLocationFromCoordinates()"
                                        class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                                >
                            </div>

                            <div>
                                <label for="add-project-longitude" class="mb-1 block text-sm text-slate-300">
                                    Longitude
                                </label>

                                <input
                                        id="add-project-longitude"
                                        type="number"
                                        x-model="newProject.longitude"
                                        min="-180"
                                        max="180"
                                        step="any"
                                        required
                                        placeholder="e.g. 4.4777"
                                        @change="updateLocationFromCoordinates()"
                                        class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                                >
                            </div>

                        </div>
                    </div>


                    {{-- FORM BUTTONS --}}
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-700 pt-4 sm:flex-row">

                        <button
                                type="button"
                                @click="addProjectModalOpen = false"
                                class="rounded-md border border-slate-600 px-5 py-2 text-sm font-semibold text-slate-300 transition hover:bg-slate-800"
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
                x-transition.opacity.duration.180ms
                x-cloak
                @click.self="editProjectModalOpen = false"
                class="project-modal-motion fixed inset-0 z-[2200] flex items-center justify-center overflow-y-auto bg-slate-950/80 p-4 backdrop-blur-sm"
        >
            <div
                    class="my-auto w-full max-w-xl overflow-hidden rounded-xl border-2 border-cyan-400 bg-slate-900 shadow-2xl shadow-cyan-950/40"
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
                        id="edit-project-form"
                        @submit.prevent="saveProjectEdits()"
                        class="space-y-4 p-5 sm:p-6"
                >

                    <div>
                        <label for="edit-project-title" class="mb-1 block text-sm font-medium text-cyan-300">
                            Project title
                        </label>

                        <input
                                id="edit-project-title"
                                type="text"
                                x-model="editProjectData.title"
                                required
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        >
                    </div>

                    <div>
                        <label for="edit-project-location" class="mb-1 block text-sm font-medium text-cyan-300">
                            Location
                        </label>

                        <input
                                id="edit-project-location"
                                type="text"
                                x-model="editProjectData.location"
                                @change="updateEditCoordinatesFromLocation()"
                                required
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        >
                    </div>

                    <div>
                        <label for="edit-project-country" class="mb-1 block text-sm font-medium text-cyan-300">
                            Country
                        </label>

                        <input
                                id="edit-project-country"
                                type="text"
                                x-model="editProjectData.country"
                                readonly
                                placeholder="Automatically detected"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-300"
                        >
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label for="edit-project-year" class="mb-1 block text-sm font-medium text-cyan-300">
                                Year
                            </label>

                            <input
                                    id="edit-project-year"
                                    type="number"
                                    x-model="editProjectData.year"
                                    min="2000"
                                    max="2100"
                                    required
                                    class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                            >
                        </div>

                        <div>
                            <label for="edit-project-status" class="mb-1 block text-sm font-medium text-cyan-300">
                                Status
                            </label>

                            <select
                                    id="edit-project-status"
                                    x-model="editProjectData.status"
                                    class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                            >
                                <option value="Completed">Completed</option>
                                <option value="In Progress">In Progress</option>
                            </select>
                        </div>

                    </div>

                    <div>
                        <label for="edit-project-description" class="mb-1 block text-sm font-medium text-cyan-300">
                            Description
                        </label>

                        <textarea
                                id="edit-project-description"
                                x-model="editProjectData.description"
                                required
                                rows="3"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        ></textarea>
                    </div>

                    <div>
                        <label for="edit-project-result" class="mb-1 block text-sm font-medium text-cyan-300">
                            Project results
                        </label>

                        <textarea
                                id="edit-project-result"
                                x-model="editProjectData.result"
                                required
                                rows="2"
                                class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                        ></textarea>
                    </div>

                    {{-- COORDINATES --}}
                    <div class="border-t border-slate-700 pt-4">

                        <h3 class="mb-2 font-semibold text-cyan-300">
                            Map Coordinates
                        </h3>

                        <div class="grid gap-4 sm:grid-cols-2">

                            <div>
                                <label for="edit-project-latitude" class="mb-1 block text-sm text-slate-300">
                                    Latitude
                                </label>

                                <input
                                        id="edit-project-latitude"
                                        type="number"
                                        x-model="editProjectData.latitude"
                                        min="-90"
                                        max="90"
                                        step="any"
                                        required
                                        class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                                >
                            </div>

                            <div>
                                <label for="edit-project-longitude" class="mb-1 block text-sm text-slate-300">
                                    Longitude
                                </label>

                                <input
                                        id="edit-project-longitude"
                                        type="number"
                                        x-model="editProjectData.longitude"
                                        min="-180"
                                        max="180"
                                        step="any"
                                        required
                                        class="w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-white focus:border-cyan-400 focus:ring-cyan-400"
                                >
                            </div>

                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex justify-between gap-3 border-t border-slate-700 pt-4">

                        {{-- DELETE PROJECT --}}
                        <button
                                type="button"
                                @click="deleteProject()"
                                class="rounded-md border border-red-500 px-5 py-2 text-sm font-semibold text-red-400 transition hover:bg-red-500 hover:text-white"
                        >
                            Delete Project
                        </button>

                        {{-- SAVE CHANGES --}}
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

        {{-- PROJECT FOLDER MODAL --}}
        <div
                x-show="folderModalOpen"
                x-transition.opacity.duration.180ms
                x-cloak
                @click.self="folderModalOpen = false"
                class="project-modal-motion fixed inset-0 z-[2000] flex items-center justify-center bg-black/80 p-4"
        >

            <div
                    class="w-full max-w-2xl rounded-xl border border-cyan-800 bg-gray-800 p-6 shadow-2xl shadow-indigo-950/40"
            >

                {{-- FOLDER HEADER --}}
                <div class="flex items-center justify-between border-b border-slate-800 pb-4">

                    <div>
                        <h2
                                class="text-xl font-bold text-cyan-300"
                                x-text="selectedFolder?.country"
                        ></h2>

                        <p class="mt-1 text-sm text-slate-400">
                            <span x-text="selectedFolder?.projects.length"></span>
                            projects in this country
                        </p>
                    </div>

                    <button
                            type="button"
                            @click="folderModalOpen = false"
                            class="text-2xl text-slate-400 transition hover:text-white"
                    >
                        &times;
                    </button>

                </div>

                {{-- PROJECT LIST --}}
                <div class="mt-5 max-h-[60vh] space-y-3 overflow-y-auto">

                    <template
                            x-for="(project, index) in (selectedFolder?.projects || [])"
                            :key="project.id"
                    >

                        <button
                                type="button"
                                @click="openProject(project)"
                                class="w-full rounded-lg border border-cyan-900 bg-slate-900 p-4 text-left transition hover:border-cyan-400 hover:bg-slate-800"
                        >

                            <div class="flex items-center justify-between gap-3">

                                <h3
                                        class="font-semibold text-white"
                                        x-text="project.title"
                                ></h3>

                                <span
                                        x-show="index === 0"
                                        class="rounded-md bg-cyan-950 px-2 py-1 text-xs font-semibold text-cyan-300"
                                >
                            Newest
                        </span>

                            </div>

                            <div class="mt-2 flex items-center justify-between gap-3">

                        <span
                                class="text-sm text-slate-400"
                                x-text="project.year"
                        ></span>

                                <span
                                        class="rounded-md px-3 py-1 text-xs font-semibold"
                                        :class="project.status === 'Completed'
                                ? 'bg-emerald-900/50 text-emerald-300'
                                : 'bg-amber-900/50 text-amber-300'"
                                        x-text="project.status"
                                ></span>

                            </div>

                            <p
                                    class="mt-2 text-sm text-slate-300"
                                    x-text="project.description"
                            ></p>

                            <p class="mt-3 text-sm font-semibold text-cyan-400">
                                View project →
                            </p>

                        </button>

                    </template>

                </div>

            </div>

        </div>

    </div>
    @include('profile.partials.footer')


</x-app-layout>

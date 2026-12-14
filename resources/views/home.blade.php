<x-layout title="Home">

    {{-- Introduction --}}
    @if(!$donated)

        <header class="relative overflow-hidden bg-[#012B3C] text-white">

            {{-- Background image --}}
            <img
                    src="{{ asset('images/EuropaBackground.png') }}"
                    alt="Map van Europa achtergrond"
                    class="absolute inset-0 h-full w-full object-cover object-right"
            >

            {{-- Dark overlay --}}
            <div class="flex flex-col gap-4 absolute inset-0 bg-gradient-to-r from-[#012B3C] via-[#012B3C]/90 to-[#012B3C]/30"></div>

            <div class="flex flex-col gap-6 relative mx-auto max-w-7xl px-6 py-24 md:px-12 md:py-32 lg:py-40">

                <div class="max-w-xl">

                    <h1 class="mb-5 text-4xl font-bold md:text-5xl lg:text-6xl">
                        Join our cause
                    </h1>

                    <p class="mb-4 text-lg leading-relaxed md:text-xl">
                        SeaClear is an international non-profit organisation
                        dedicated to removing plastic from oceans and rivers worldwide.
                    </p>

                    <p class="mb-8 text-lg leading-relaxed">
                        Together, we can create cleaner waters and a healthier
                        future for our planet.
                    </p>

                    <div class="flex flex-wrap gap-4">

                        <a
                                href="{{ url('/donate') }}"
                                class="inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-6 py-3 font-bold text-[#012B3C] transition hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Donate
                        </a>

                        <a
                                href="{{ url('/project') }}"
                                class="inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] px-6 py-3 font-bold text-white transition hover:bg-[#01CBE1] hover:text-[#012B3C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Past Projects
                        </a>

                    </div>

                </div>

            </div>

        </header>
    @elseif($donated)

        <header class="relative overflow-hidden bg-[#012B3C] text-white">

            {{-- Background image --}}
            <img
                    src="{{ asset('images/EuropaBackground.png') }}"
                    alt="Map van Europa achtergrond"
                    class="absolute inset-0 h-full w-full object-cover object-right"
            >

            {{-- Dark overlay --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#012B3C] via-[#012B3C]/90 to-[#012B3C]/30"></div>

            <div class="relative mx-auto max-w-7xl px-6 py-28 md:px-12 md:py-36 lg:py-44">

                <div class="max-w-4xl">

                    <h1 class="mb-8 flex flex-wrap items-baseline gap-x-4 text-4xl font-bold md:text-5xl lg:text-6xl">
                        <span class="whitespace-nowrap">Welcome back,</span>
                        <span class="whitespace-nowrap">{{ auth()->user()->name }}</span>
                    </h1>

                    <p class="mb-6 max-w-3xl text-lg leading-relaxed md:text-xl">
                        With your donation we have succesfully cleaned up the seas even more.
                    </p>

                    <p class="mb-10 max-w-3xl text-lg leading-relaxed">
                        This is where you were able to make the biggest impact with your donation:
                    </p>

                    <div
                            class="mt-auto flex mb-10 w-fit max-w-full items-center gap-5 rounded-xl border-2 border-[#01CBE1] bg-[#01CBE1]/10 p-5 transition hover:bg-[#01CBE1]/15"
                            aria-label="View your full impact, including bottles removed from the sea">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#01CBE1]/15 text-[#01CBE1]">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                        </div>
                        <span class="min-w-0">
                            @if($latestDonatedRegion->region == 'where_needed')

                                <span class="mt-1 block text-4xl font-bold text-[#01CBE1]">Asia</span>

                            @else
                                <span class="mt-1 block text-4xl font-bold text-[#01CBE1]">{{$latestDonatedRegion->region}}</span>

                            @endif

                        </span>
                    </div>

                    <div class="flex flex-wrap gap-4">

                        <a
                                href="{{ route('donate.create') }}"
                                class="inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-6 py-3 font-bold text-[#012B3C] transition hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Donate again
                        </a>

                        <a
                                href="{{ route('impact')  }}"
                                class="inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] px-6 py-3 font-bold text-white transition hover:bg-[#01CBE1] hover:text-[#012B3C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            View your impact
                        </a>

                    </div>

                </div>

            </div>

        </header>
    @endif


    {{-- Statistics --}}

    <section class="border-t-4 border-[#01CBE1] bg-white text-[#012B3C]">

        <div class="mx-auto max-w-7xl px-6 py-12 md:px-12">

            <h2 class="sr-only">Our impact in numbers</h2>

            <div class="grid grid-cols-1 gap-10 text-center md:grid-cols-3">

                {{-- Statistic 1 --}}
                <div class="flex flex-col items-center">

                    <p class="text-5xl font-bold lg:text-6xl">
                        65M
                    </p>

                    <p class="mt-2 text-lg">
                        KG trash removed
                    </p>

                    <div class="mt-4 h-0.5 w-32 bg-[#012B3C]"></div>

                </div>


                {{-- Statistic 2 --}}
                <div class="flex flex-col items-center">

                    <p class="text-5xl font-bold lg:text-6xl">
                        1M
                    </p>

                    <p class="mt-2 text-lg">
                        Donations worldwide
                    </p>

                    <div class="mt-4 h-0.5 w-32 bg-[#012B3C]"></div>

                </div>


                {{-- Statistic 3 --}}
                <div class="flex flex-col items-center">

                    <p class="text-5xl font-bold lg:text-6xl">
                        2.5 - 3%
                    </p>

                    <p class="mt-2 text-lg">
                        Of waters cleaned
                    </p>

                    <div class="mt-4 h-0.5 w-32 bg-[#012B3C]"></div>

                </div>

            </div>

        </div>

    </section>


    {{-- Information --}}

    <section class="bg-[#012B3C] text-white">

        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-16 md:px-12 lg:grid-cols-2 lg:py-24">

            {{-- Information text --}}
            <div>

                <div class="mb-5 h-1 w-24 bg-[#01CBE1]"></div>

                <h2 class="mb-6 text-3xl font-bold text-[#01CBE1] md:text-4xl">
                    A worldwide problem
                </h2>

                <p class="mb-5 text-lg leading-relaxed">
                    Plastic pollution threatens oceans and rivers across
                    the world, harming marine wildlife and ecosystems.
                </p>

                <p class="mb-8 text-lg leading-relaxed">
                    Plastics can persist for decades, breaking down into
                    microplastics that can enter the human food chain.
                </p>

                <h3 class="mb-4 text-2xl font-bold text-[#01CBE1]">
                    How we make a difference
                </h3>

                <p class="mb-5 text-lg leading-relaxed">
                    SeaClear combines technology, research and cleanup
                    projects to remove plastic from polluted waters.
                </p>

                <p class="text-lg leading-relaxed">
                    With the support of our donors, we can contribute
                    to cleaner oceans and rivers worldwide.
                </p>

            </div>


            {{-- Information image --}}
            <div>

                <img
                        src="{{ asset('images/PlasticZooi.png') }}"
                        alt="A collection of plastic waste removed from polluted waters"
                        loading="lazy"
                        class="aspect-square w-full rounded-xl border-2 border-[#01CBE1] object-cover"
                >

            </div>

        </div>

    </section>


    {{-- Latest news --}}

    <section class="bg-[#F3F7F8] text-[#012B3C]">

        <div class="mx-auto max-w-7xl px-6 py-16 text-center md:px-12">

            <h2 class="text-3xl font-bold md:text-4xl">
                The latest news
            </h2>

            <div class="mx-auto mt-4 h-0.5 w-32 bg-[#012B3C]"></div>

            <p class="mx-auto mb-8 mt-6 max-w-2xl text-lg leading-relaxed">
                Discover our latest cleanup projects, progress and
                developments in the fight against plastic pollution.
            </p>

            <a
                    href="{{ url('/about') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#01CBE1] px-8 py-3 font-bold text-[#012B3C] transition hover:bg-[#012B3C] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#012B3C]"
            >
                Read more
            </a>

        </div>

    </section>
    @include('profile.partials.footer')


</x-layout>

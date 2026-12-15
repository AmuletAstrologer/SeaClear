<x-layout title="Home">

    {{-- Introduction --}}
    <header class="relative overflow-hidden bg-[#012B3C] text-white">

        {{-- Background image --}}
        <img
                src="{{ asset('images/OceanCleanupHero.webp') }}"
                alt=""
                data-home-background
                fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover object-center"
        >

        {{-- Dark overlay --}}
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#012B3C]/90 via-[#012B3C]/40 to-transparent"></div>

        @if(!$donated)

            <div class="relative mx-auto flex max-w-7xl flex-col gap-6 px-6 py-24 md:px-12 md:py-32 lg:py-40">

                <div class="max-w-xl">

                    <h1 data-home-hero class="mb-5">
                        Join our cause
                    </h1>

                    <p
                            data-home-hero
                            class="mb-4"
                    >
                        SeaClear is an international non-profit organisation
                        dedicated to removing plastic from oceans and rivers worldwide.
                    </p>

                    <p
                            data-home-hero
                            class="mb-8"
                    >
                        Together, we can create cleaner waters and a healthier
                        future for our planet.
                    </p>

                    <div
                            data-home-hero
                            class="flex flex-wrap gap-4"
                    >

                        <a
                                href="{{ url('/donate') }}"
                                class="sc-button-text inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-6 py-3 text-[#012B3C] transition duration-300 hover:bg-white motion-safe:hover:-translate-y-1 motion-safe:active:translate-y-0 motion-reduce:transition-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Donate
                        </a>

                        <a
                                href="{{ url('/project') }}"
                                class="sc-button-text inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] px-6 py-3 text-white transition duration-300 hover:bg-[#01CBE1] hover:text-[#012B3C] motion-safe:hover:-translate-y-1 motion-safe:active:translate-y-0 motion-reduce:transition-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Past Projects
                        </a>

                    </div>

                </div>

            </div>

        @elseif($donated)

            <div class="relative mx-auto max-w-7xl px-6 py-28 md:px-12 md:py-36 lg:py-44">

                <div class="max-w-4xl">

                    <h1 data-home-hero class="mb-8">
                        Welcome back, {{ auth()->user()->name }}
                    </h1>

                    <p
                            data-home-hero
                            class="mb-6 max-w-3xl"
                    >
                        With your donation we have successfully cleaned up the seas even more.
                    </p>

                    <p
                            data-home-hero
                            class="mb-10 max-w-3xl"
                    >
                        This is where you were able to make the biggest impact with your donation:
                    </p>

                    {{-- Personal impact highlight --}}
                    <div
                            data-home-hero
                            data-home-impact
                            class="mt-auto mb-10 flex w-fit max-w-full items-center gap-5 rounded-xl border-2 border-[#01CBE1] bg-[#01CBE1]/10 p-5 transition hover:bg-[#01CBE1]/15 motion-reduce:transition-none"
                    >

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#01CBE1]/15 text-[#01CBE1]">

                            <svg
                                    aria-hidden="true"
                                    class="h-7 w-7"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                            >
                                <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                                />
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>

                        </div>

                        <span class="min-w-0">

                            @if($latestDonatedRegion->region == 'where_needed')

                                <span class="sc-region mt-1 block text-[#01CBE1] font-bold">
                                    Asia
                                </span>
                            @elseif($latestDonatedRegion->region == 'north_america')

                                <span class="sc-region mt-1 block text-[#01CBE1] font-bold">
                                    North America
                                </span>

                            @elseif($latestDonatedRegion->region == 'south_america')

                                <span class="sc-region mt-1 block text-[#01CBE1] font-bold">
                                    South America
                                </span>

                            @else

                                <span class="sc-region mt-1 block capitalize text-[#01CBE1] font-bold">
                                    {{ $latestDonatedRegion->region }}
                                </span>

                            @endif

                        </span>

                    </div>

                    <div
                            data-home-hero
                            class="flex flex-wrap gap-4"
                    >

                        <a
                                href="{{ route('donate.create') }}"
                                class="sc-button-text inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-6 py-3 text-[#012B3C] transition duration-300 hover:bg-white motion-safe:hover:-translate-y-1 motion-safe:active:translate-y-0 motion-reduce:transition-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Donate again
                        </a>

                        <a
                                href="{{ route('impact') }}"
                                class="sc-button-text inline-flex items-center justify-center rounded-lg border-2 border-[#01CBE1] px-6 py-3 text-white transition duration-300 hover:bg-[#01CBE1] hover:text-[#012B3C] motion-safe:hover:-translate-y-1 motion-safe:active:translate-y-0 motion-reduce:transition-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            View your impact
                        </a>

                    </div>

                </div>

            </div>

        @endif

        {{-- Animated hero wave --}}
        <div
                aria-hidden="true"
                class="pointer-events-none relative z-30 h-12 overflow-hidden md:h-16"
        >
            <div
                    data-home-reveal="wave"
                    class="absolute bottom-0 left-0 h-full w-[200%]"
            >
                <svg
                        class="block h-full w-full"
                        viewBox="0 0 2880 60"
                        preserveAspectRatio="none"
                >
                    <path
                            fill="#FFFFFF"
                            d="M0,30
                       C240,-5 480,-5 720,30
                       S1200,65 1440,30
                       S1920,-5 2160,30
                       S2640,65 2880,30
                       L2880,60
                       L0,60 Z"
                    />
                </svg>
            </div>
        </div>

    </header>

    {{-- Statistics --}}
    <section class="bg-white text-[#012B3C]">

        <div class="mx-auto max-w-7xl px-6 py-12 md:px-12">

            <h2 class="sr-only">Our impact in numbers</h2>

            <div class="grid grid-cols-1 gap-10 text-center md:grid-cols-3">

                {{-- Statistic 1 --}}
                <div class="flex flex-col items-center">

                    <p class="sc-statistic" data-roll-number>
                        65M
                    </p>

                    <p class="sc-statistic-label mt-2">
                        KG trash removed
                    </p>

                    <div
                            data-home-reveal="line"
                            class="mt-4 h-0.5 w-32 origin-left bg-[#012B3C]"
                    ></div>

                </div>


                {{-- Statistic 2 --}}
                <div class="flex flex-col items-center">

                    <p class="sc-statistic" data-roll-number>
                        1M
                    </p>

                    <p class="sc-statistic-label mt-2">
                        Donations worldwide
                    </p>

                    <div
                            data-home-reveal="line"
                            class="mt-4 h-0.5 w-32 origin-left bg-[#012B3C]"
                    ></div>

                </div>


                {{-- Statistic 3 --}}
                <div class="flex flex-col items-center">

                    <p class="sc-statistic" data-roll-number>
                        2.5 - 3%
                    </p>

                    <p class="sc-statistic-label mt-2">
                        Of waters cleaned
                    </p>

                    <div
                            data-home-reveal="line"
                            class="mt-4 h-0.5 w-32 origin-left bg-[#012B3C]"
                    ></div>

                </div>

            </div>

        </div>

    </section>


    {{-- Information --}}
    {{-- Information --}}
    <section class="relative overflow-hidden bg-[#012B3C] text-white">

        {{-- Europe background image --}}
        <img
                src="{{ asset('images/EuropaBackground.png') }}"
                alt=""
                loading="lazy"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-30"
        >

        {{-- Information --}}
        <section class="relative overflow-hidden bg-[#012B3C] text-white">

            {{-- Europe background image --}}
            <img
                    src="{{ asset('images/EuropaBackground.png') }}"
                    alt=""
                    loading="lazy"
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-30"
            >

            {{-- Information --}}
            <section class="relative isolate overflow-hidden bg-[#012B3C] text-white">

                {{-- Europe background image --}}
                <img
                        src="{{ asset('images/EuropaBackground.png') }}"
                        alt=""
                        loading="lazy"
                        class="pointer-events-none absolute inset-0 z-0 h-full w-full object-cover object-center opacity-15"
                >

                {{-- Dark overlay --}}
                <div class="pointer-events-none absolute inset-0 z-10 bg-[#012B3C]/40"></div>

                <div class="relative z-20 mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-16 md:px-12 lg:grid-cols-2 lg:py-24">

                    {{-- Information text --}}
                    <div>

                        <div
                                data-home-reveal="line"
                                class="mb-5 h-1 w-24 origin-left bg-[#01CBE1]"
                        ></div>

                        <h2 class="mb-6 text-[#01CBE1]">
                            A worldwide problem
                        </h2>

                        <p class="mb-5">
                            Plastic pollution threatens oceans and rivers across
                            the world, harming marine wildlife and ecosystems.
                        </p>

                        <p class="mb-8">
                            Plastics can persist for decades, breaking down into
                            microplastics that can enter the human food chain.
                        </p>

                        <h3 class="mb-4 text-[#01CBE1]">
                            How we make a difference
                        </h3>

                        <p class="mb-5">
                            SeaClear combines technology, research and cleanup
                            projects to remove plastic from polluted waters.
                        </p>

                        <p>
                            With the support of our donors, we can contribute
                            to cleaner oceans and rivers worldwide.
                        </p>

                    </div>


                    {{-- Information image --}}
                    <div>

                        <div class="overflow-hidden rounded-xl border-2 border-[#01CBE1]">

                            <img
                                    src="{{ asset('images/PlasticZooi.png') }}"
                                    alt="A collection of plastic waste removed from polluted waters"
                                    loading="lazy"
                                    class="aspect-square w-full object-cover"
                            >

                        </div>

                    </div>

                </div>


                {{-- Animated ocean wave --}}
                <div
                        aria-hidden="true"
                        class="pointer-events-none relative z-30 h-12 overflow-hidden md:h-16"
                >
                    <div
                            data-home-reveal="wave"
                            class="absolute bottom-0 left-0 h-full w-[200%]"
                    >
                        <svg
                                class="block h-full w-full"
                                viewBox="0 0 2880 60"
                                preserveAspectRatio="none"
                        >
                            <path
                                    fill="#F3F7F8"
                                    d="M0,30
                   C240,-5 480,-5 720,30
                   S1200,65 1440,30
                   S1920,-5 2160,30
                   S2640,65 2880,30
                   L2880,60
                   L0,60 Z"
                            />
                        </svg>
                    </div>
                </div>
            </section>


            {{-- Latest news --}}
            <section class="relative z-10 bg-[#F3F7F8] text-[#012B3C]">

                <div
                        data-home-reveal="up"
                        class="mx-auto max-w-7xl px-6 py-16 text-center md:px-12"
                >

                    <h2>
                        The latest news
                    </h2>

                    <div
                            data-home-reveal="line"
                            class="mx-auto mt-4 h-0.5 w-32 origin-left bg-[#012B3C]"
                    ></div>

                    <p class="mx-auto mb-8 mt-6 max-w-2xl">
                        Discover our latest cleanup projects, progress and
                        developments in the fight against plastic pollution.
                    </p>

                    <a
                            href="{{ url('/project') }}"
                            class="sc-button-text inline-flex items-center justify-center rounded-lg bg-[#01CBE1] px-8 py-3 text-[#012B3C] transition duration-300 hover:bg-[#012B3C] hover:text-white motion-safe:hover:-translate-y-1 motion-safe:active:translate-y-0 motion-reduce:transition-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#012B3C]"
                    >
                        Read more
                    </a>

                </div>

            </section>


            {{-- Homepage animations --}}
            @push('scripts')

                <script>
                    (() => {

                        const reducedMotion = window.matchMedia(
                            '(prefers-reduced-motion: reduce)'
                        );

                        // Skip animations when reduced motion is enabled
                        // or when the Web Animations API is unavailable.
                        if (
                            reducedMotion.matches ||
                            typeof Element.prototype.animate !== 'function'
                        ) {
                            return;
                        }

                        const activeAnimations = new Set();

                        const easing = 'cubic-bezier(0.22, 1, 0.36, 1)';


                        // Reusable animation function
                        function animateElement(element, keyframes, options = {}) {

                            if (!element || reducedMotion.matches) {
                                return;
                            }

                            const animation = element.animate(keyframes, {
                                duration: 700,
                                easing: easing,
                                ...options
                            });

                            activeAnimations.add(animation);

                            animation.finished.then(
                                () => activeAnimations.delete(animation),
                                () => activeAnimations.delete(animation)
                            );

                            return animation;
                        }


                        // 1. Hero staggered fade-in
                        document.querySelectorAll('[data-home-hero]')
                            .forEach((element, index) => {

                                animateElement(element, [
                                    {
                                        opacity: 0.35,
                                        transform: 'translateY(20px)'
                                    },
                                    {
                                        opacity: 1,
                                        transform: 'translateY(0)'
                                    }
                                ], {
                                    duration: 750,
                                    delay: index * 120,
                                    fill: 'backwards'
                                });

                            });


                        // 2. Background map zoom
                        const background = document.querySelector(
                            '[data-home-background]'
                        );

                        animateElement(background, [
                            {
                                transform: 'scale(1.08)'
                            },
                            {
                                transform: 'scale(1)'
                            }
                        ], {
                            duration: 2200
                        });


                        // 3. Personal donation impact highlight
                        const impact = document.querySelector(
                            '[data-home-impact]'
                        );

                        animateElement(impact, [
                            {
                                boxShadow: '0 0 0 0 rgba(1, 203, 225, 0)'
                            },
                            {
                                boxShadow: '0 0 22px 4px rgba(1, 203, 225, 0.30)'
                            },
                            {
                                boxShadow: '0 0 0 0 rgba(1, 203, 225, 0)'
                            }
                        ], {
                            duration: 1600,
                            delay: 700,
                            easing: 'ease-in-out'
                        });


                        // 4. Scroll reveal animations
                        function revealElement(element) {

                            const type = element.dataset.homeReveal;

                            switch (type) {

                                case 'line':

                                    animateElement(element, [
                                        {
                                            transform: 'scaleX(0)'
                                        },
                                        {
                                            transform: 'scaleX(1)'
                                        }
                                    ], {
                                        duration: 900
                                    });

                                    break;


                                case 'wave':

                                    animateElement(element, [
                                        {
                                            transform: 'translateX(0)'
                                        },
                                        {
                                            transform: 'translateX(-50%)'
                                        }
                                    ], {
                                        duration: 8000,
                                        iterations: Infinity,
                                        easing: 'linear'
                                    });

                                    break;


                                case 'up':
                                default:

                                    animateElement(element, [
                                        {
                                            opacity: 0.35,
                                            transform: 'translateY(25px)'
                                        },
                                        {
                                            opacity: 1,
                                            transform: 'translateY(0)'
                                        }
                                    ], {
                                        duration: 750
                                    });

                                    break;

                            }

                        }


                        // 5. Rolling number animation
                        function rollNumber(counter) {

                            const value = counter.textContent.trim();

                            const visual = document.createElement('span');

                            visual.setAttribute('aria-hidden', 'true');
                            visual.style.display = 'inline-flex';
                            visual.style.alignItems = 'center';
                            visual.style.lineHeight = '1.2';
                            visual.style.fontVariantNumeric = 'tabular-nums';

                            // Keep the correct value available to screen readers.
                            const accessibleText = document.createElement('span');

                            accessibleText.className = 'sr-only';
                            accessibleText.textContent = value;

                            counter.replaceChildren(accessibleText, visual);

                            for (const char of value) {

                                // Preserve symbols, spaces and decimal points.
                                if (!/[0-9]/.test(char)) {

                                    visual.append(
                                        char === ' ' ? '\u00A0' : char
                                    );

                                    continue;
                                }

                                const digit = document.createElement('span');

                                digit.style.display = 'inline-block';
                                digit.style.height = '1.2em';
                                digit.style.overflow = 'hidden';

                                const strip = document.createElement('span');

                                strip.style.display = 'block';

                                const steps = 10 + Number(char);

                                for (let i = 0; i <= steps; i++) {

                                    const number = document.createElement('span');

                                    number.textContent = i % 10;
                                    number.style.display = 'block';
                                    number.style.height = '1.2em';
                                    number.style.lineHeight = '1.2em';

                                    strip.appendChild(number);

                                }

                                digit.appendChild(strip);
                                visual.appendChild(digit);

                                const end = `translateY(-${steps * 1.2}em)`;

                                strip.style.transform = end;

                                animateElement(strip, [
                                    {
                                        transform: 'translateY(0)'
                                    },
                                    {
                                        transform: end
                                    }
                                ], {
                                    duration: 2000,
                                    easing: 'cubic-bezier(0.15, 0.7, 0.15, 1)',
                                    fill: 'backwards'
                                });

                            }

                        }


                        // 6. Activate scroll animations when visible
                        let observer = null;

                        if ('IntersectionObserver' in window) {

                            observer = new IntersectionObserver(entries => {

                                entries.forEach(entry => {

                                    if (
                                        !entry.isIntersecting ||
                                        reducedMotion.matches
                                    ) {
                                        return;
                                    }

                                    const element = entry.target;

                                    // Only trigger each animation once.
                                    observer.unobserve(element);

                                    if (element.hasAttribute('data-roll-number')) {

                                        rollNumber(element);

                                    } else {

                                        revealElement(element);

                                    }

                                });

                            }, {
                                threshold: 0.12
                            });


                            document.querySelectorAll(
                                '[data-home-reveal], [data-roll-number]'
                            ).forEach(element => {

                                observer.observe(element);

                            });

                        }


                        // 7. Respect accessibility preference changes
                        reducedMotion.addEventListener('change', event => {

                            if (!event.matches) {
                                return;
                            }

                            activeAnimations.forEach(animation => {

                                animation.cancel();

                            });

                            activeAnimations.clear();

                            if (observer) {
                                observer.disconnect();
                            }

                        });

                    })();
                </script>

    @endpush

    @include('profile.partials.footer')
</x-layout>

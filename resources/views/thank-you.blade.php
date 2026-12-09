<x-layout title="Thank you">

    <section class="bg-[#F3F7F8] text-[#012B3C]">

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 md:px-12 lg:py-16">

            <div class="mx-auto max-w-3xl">

                {{-- Heading --}}
                <header class="mb-8">

                    <h1 class="mb-4 text-3xl font-bold uppercase leading-tight tracking-tight sm:text-4xl md:text-5xl">
                        Thank you for<br>
                        making a difference.
                    </h1>

                    <p class="text-base leading-relaxed text-[#58707D] sm:text-lg">
                        Your simulated donation of {{ $donation->currency }} {{ $donation->amount }} has been recorded.
                    </p>

                </header>

                {{-- Next steps --}}
                <nav aria-label="Next steps">

                    <div class="grid grid-cols-1 gap-4">

                        {{-- Your Impact --}}
                        <a
                                href="{{ url('/user-impact') }}"
                                class="group block border border-[#CAD8DE] bg-[#012B3C] p-5 text-white transition duration-200 hover:border-[#01CBE1] hover:bg-[#02394D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#01CBE1] sm:p-6"
                        >
                            <h2 class="mb-2 text-lg font-bold text-[#01CBE1] sm:text-xl">
                                Your Impact
                            </h2>

                            <p class="text-sm leading-relaxed sm:text-base">
                                View your impact.
                            </p>
                        </a>

                        {{-- Receipts --}}
                        <a
                                href="{{ route('userdashboard.donations') }}"
                                class="group block border border-[#CAD8DE] bg-[#012B3C] p-5 text-white transition duration-200 hover:border-[#01CBE1] hover:bg-[#02394D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#01CBE1] sm:p-6"
                        >
                            <h2 class="mb-2 text-lg font-bold sm:text-xl">
                                Your donations
                            </h2>

                            <p class="text-sm leading-relaxed sm:text-base">
                                View your donation history.
                            </p>
                        </a>

                        {{-- Home --}}
                        <a
                                href="{{ url('/') }}"
                                class="group block border border-[#CAD8DE] bg-[#012B3C] p-5 text-white transition duration-200 hover:border-[#01CBE1] hover:bg-[#02394D] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#01CBE1] sm:p-6"
                        >
                            <h2 class="mb-2 text-lg font-bold sm:text-xl">
                                Home
                            </h2>

                            <p class="text-sm leading-relaxed sm:text-base">
                                Back to the ocean cleanup mission.
                            </p>
                        </a>

                    </div>

                </nav>

            </div>

        </div>

    </section>

</x-layout>

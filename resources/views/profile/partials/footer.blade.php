<footer class="bg-[#062B3D] text-white">
    <div class="mx-auto w-full max-w-[1600px] translate-x-16 px-6 py-10 md:px-0 md:py-12">

        {{-- Footer columns --}}
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 lg:gap-16">

            {{-- Links --}}
            <div>
                <h3 class="mb-4 text-lg font-bold uppercase tracking-wide">
                    Links
                </h3>

                <ul class="space-y-2.5 text-sm text-white/85">
                    <li>
                        <a href="{{ url('/') }}"
                           class="transition-colors hover:text-white hover:underline">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/about') }}"
                           class="transition-colors hover:text-white hover:underline">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/impact') }}"
                           class="transition-colors hover:text-white hover:underline">
                            Impact
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/donate') }}"
                           class="transition-colors hover:text-white hover:underline">
                            Donate
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Legal --}}
            <div>
                <h3 class="mb-4 text-lg font-bold uppercase tracking-wide">
                    Legal
                </h3>

                <ul class="space-y-2.5 text-sm text-white/85">
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            Privacy &amp; Cookies
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            Disclaimer
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            Donation Terms &amp; Conditions
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Social media --}}
            <div>
                <h3 class="mb-4 text-lg font-bold uppercase tracking-wide">
                    Follow us
                </h3>

                <ul class="space-y-2.5 text-sm text-white/85">
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            Instagram
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            Facebook
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            LinkedIn
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="transition-colors hover:text-white hover:underline">
                            YouTube
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="mt-8 border-t border-white/20 pt-5">
            <p class="text-xs text-white/70">
                &copy; {{ date('Y') }} SEACLEAR. All rights reserved.
            </p>
        </div>

    </div>
</footer>

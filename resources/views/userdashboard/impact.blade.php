<x-layout>
    @php
        $totalDonated = auth()->user()?->donations()->sum('amount_eur') ?? 0;
        $bottlesRemoved = (int) floor($totalDonated * 53);
        $sealsSaved = (int) floor($bottlesRemoved / 550);
    @endphp

    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <x-dashboard-sidebar :role="$role"/>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto">
            <section class="dashboard-panel relative shrink-0 overflow-hidden rounded-xl p-6 sm:p-8">
                <div class="pointer-events-none absolute -right-10 -top-20 h-56 w-56 rounded-full bg-[#01CBE1]/10 blur-3xl"
                     aria-hidden="true"></div>
                <div class="relative">
                    <p class="text-base font-semibold text-white">Your contribution</p>
                    <h1 class="hbig mt-2 text-white">My total impact</h1>
                    <p class="mt-3 max-w-2xl text-xl leading-relaxed text-white">
                        With your
                        <span class="font-semibold text-2xl text-[#01CBE1]">€{{ number_format($totalDonated, 2, ',', '.') }}</span>
                        we have managed to accomplish the following:
                    </p>
                </div>
            </section>

            <section aria-label="Your impact statistics"
                     class="mt-6 grid shrink-0 grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
                <article
                        class="impact-stat-card group relative flex h-full min-h-80 flex-col overflow-visible rounded-xl p-7">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#01CBE1]/15 text-[#01CBE1] transition group-hover:bg-[#01CBE1]/25">
                        <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 3h8m-7 0v3l-2 2v11a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V8l-2-2V3M8 10h8m-7 4h6"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-white">Plastic bottles</p>
                    <h2 class="mt-2 font-bold text-5xl text-[#01CBE1]">
                        {{ number_format($bottlesRemoved, 0, ',', '.') }}
                    </h2>
                    <p class="mt-1 text-base text-white">Bottles out of the sea</p>
                    <div class="mt-auto flex justify-end pt-5">
                        <div x-data="{ open: false }"
                             @click.outside="open = false"
                             @keydown.escape.window="open = false"
                             class="relative">
                            <button type="button"
                                    class="impact-help-button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-controls="impact-help-bottles"
                                    aria-label="More information about bottles out of the sea">?
                            </button>
                            <div id="impact-help-bottles" x-cloak x-show="open" x-transition role="dialog"
                                 aria-labelledby="impact-help-title-bottles"
                                 class="impact-help-popover">
                                <h3 id="impact-help-title-bottles" class="hsmall text-[#01CBE1]">Info</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white">1 euro equals 53 bottles cleaned from
                                    our waters.</p>
                                <button type="button" class="mt-3 text-sm font-semibold text-[#01CBE1] hover:text-white"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <article
                        class="impact-stat-card group relative flex h-full min-h-80 flex-col overflow-visible rounded-xl p-7">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#01CBE1]/15 text-[#01CBE1] transition group-hover:bg-[#01CBE1]/25">
                        <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 3c-3.8 4.1-6 7.3-6 10.5a6 6 0 0 0 12 0C18 10.3 15.8 7.1 12 3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-white">Seals</p>
                    <h2 class="mt-2 font-bold text-5xl text-[#01CBE1]">
                        {{ number_format($sealsSaved, 0, ',', '.') }}
                    </h2>
                    <p class="mt-1 text-base text-white">Seals saved</p>
                    <div class="mt-auto flex justify-end pt-5">
                        <div x-data="{ open: false }"
                             @click.outside="open = false"
                             @keydown.escape.window="open = false"
                             class="relative">
                            <button type="button"
                                    class="impact-help-button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-controls="impact-help-animals"
                                    aria-label="More information about animal lives saved">?
                            </button>
                            <div id="impact-help-animals" x-cloak x-show="open" x-transition role="dialog"
                                 aria-labelledby="impact-help-title-animals"
                                 class="impact-help-popover">
                                <h3 id="impact-help-title-animals" class="hsmall text-[#01CBE1]">Info</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white">Seals need space to live, donating
                                    allows us to free up space for them. Which in turn gives
                                    them sufficient space to live.</p>
                                <button type="button" class="mt-3 text-sm font-semibold text-[#01CBE1] hover:text-white"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <article
                        class="impact-stat-card group relative flex h-full min-h-80 flex-col overflow-visible rounded-xl p-7">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#01CBE1]/15 text-[#01CBE1] transition group-hover:bg-[#01CBE1]/25">
                        <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-white">Top impact area</p>

                    @if($latestDonatedRegion == null)
                        <h2 class="hmedium text-5xl font-bold text-[#01CBE1]">

                            None</h2>
                        <p class="mt-1 text-base text-white">You have not made any donations yet.</p>

                    @elseif($latestDonatedRegion->region == 'where_needed')
                        <h2 class="hmedium text-5xl font-bold text-[#01CBE1]">

                            Asia</h2>
                        <p class="mt-1 text-base text-white">Is your biggest impact area</p>

                    @elseif($latestDonatedRegion->region == 'north_america')
                        <h2 class="hmedium text-5xl font-bold text-[#01CBE1]">

                            South America</h2>
                    @elseif($latestDonatedRegion->region == 'south_america')
                        <h2 class="hmedium text-5xl font-bold text-[#01CBE1]">

                            South America</h2>
                        <p class="mt-1 text-base text-white">Is your biggest impact area</p>

                    @else
                        <h2 class="capitalize hmedium text-5xl font-bold text-[#01CBE1]">

                            {{$latestDonatedRegion->region}}</h2>
                        <p class="mt-1 text-base text-white">Is your biggest impact area</p>

                    @endif

                    <div class="mt-auto flex items-center justify-between pt-5">
                        <a href="{{ $latestDonatedRegion == null ? route('donate.create') : route('project') }}"
                           aria-label="{{ $latestDonatedRegion == null ? 'Make a donation' : 'View projects' }}"
                           class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#01CBE1] bg-[#01CBE1] text-[#012B3C] transition hover:border-white hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>
                        </a>
                        <div x-data="{ open: false }"
                             @click.outside="open = false"
                             @keydown.escape.window="open = false"
                             class="relative">
                            <button type="button"
                                    class="impact-help-button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-controls="impact-help-area"
                                    aria-label="More information about your biggest impact area">?
                            </button>
                            <div id="impact-help-area" x-cloak x-show="open" x-transition role="dialog"
                                 aria-labelledby="impact-help-title-area"
                                 class="impact-help-popover">
                                <h3 id="impact-help-title-area" class="hsmall text-[#01CBE1]">Info</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white">Most of your donations have gone to
                                    this place, where you have made the biggest impact by allowing us to make a
                                    difference with your donation.</p>
                                <button type="button" class="mt-3 text-sm font-semibold text-[#01CBE1] hover:text-white"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <article
                        class="impact-stat-card group relative flex h-full min-h-80 flex-col overflow-visible rounded-xl p-7">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#01CBE1]/15 text-[#01CBE1] transition group-hover:bg-[#01CBE1]/25">
                        <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15.5 8.5c-.7-.8-1.8-1.2-3.2-1.2-1.8 0-3.2.9-3.2 2.3s1.3 2 3.2 2.3 3.2.9 3.2 2.3-1.4 2.3-3.2 2.3c-1.4 0-2.6-.5-3.4-1.4M12.3 5.5v13"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-white">Donations</p>
                    <h2 class="mt-2 font-bold text-5xl text-[#01CBE1]">{{$totalDonations}}</h2>
                    <p class="mt-1 text-base text-white">How many donations you have made</p>
                    <div class="mt-auto flex justify-end pt-5">
                        <div x-data="{ open: false }"
                             @click.outside="open = false"
                             @keydown.escape.window="open = false"
                             class="relative">
                            <button type="button"
                                    class="impact-help-button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-controls="impact-help-reach"
                                    aria-label="More information about people who have seen your impact">?
                            </button>
                            <div id="impact-help-reach" x-cloak x-show="open" x-transition role="dialog"
                                 aria-labelledby="impact-help-title-reach"
                                 class="impact-help-popover">
                                <h3 id="impact-help-title-reach" class="hsmall text-[#01CBE1]">Info</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white">This is the amount of donations you
                                    have made since first joining our cause, SeaClear thanks you.</p>
                                <button type="button" class="mt-3 text-sm font-semibold text-[#01CBE1] hover:text-white"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <section aria-label="More impact statistics"
                     class="grid shrink-0 grid-cols-1 gap-4 sm:grid-cols-2">
                <article
                        class="impact-stat-card group relative flex h-full min-h-80 flex-col overflow-visible rounded-xl p-7">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#01CBE1]/15 text-[#01CBE1] transition group-hover:bg-[#01CBE1]/25">
                        <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-white">Sea cleaned</p>
                    <h2 aria-hidden="true" class="mt-2 font-bold text-5xl text-[#01CBE1]">{{$totalDonated * 250}}
                        m²</h2>
                    <p class="mt-1 text-base text-white">Area of sea cleaned</p>
                    <div class="mt-auto flex justify-end pt-5">
                        <div x-data="{ open: false }"
                             @click.outside="open = false"
                             @keydown.escape.window="open = false"
                             class="relative">
                            <button type="button"
                                    class="impact-help-button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-controls="impact-help-sea-cleaned"
                                    aria-label="More information about the area of sea cleaned">?
                            </button>
                            <div id="impact-help-sea-cleaned" x-cloak x-show="open" x-transition role="dialog"
                                 aria-labelledby="impact-help-title-sea-cleaned"
                                 class="impact-help-popover">
                                <h3 id="impact-help-title-sea-cleaned" class="hsmall text-[#01CBE1]">Info</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white">This shows the area of sea cleaned
                                    through your support. 1 euro equals ~250 m²</p>
                                <button type="button" class="mt-3 text-sm font-semibold text-[#01CBE1] hover:text-white"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <article
                        class="impact-stat-card group relative flex h-full min-h-80 flex-col overflow-visible rounded-xl p-7">
                    <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#01CBE1]/15 text-[#01CBE1] transition group-hover:bg-[#01CBE1]/25">
                        <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 7v5l3 2M8 3.5 6 5M16 3.5 18 5"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-white">Member since</p>
                    <h2 class="mt-2 font-bold text-5xl text-[#01CBE1]">
                        {{ $member->created_at->format('F Y') }}
                    </h2>
                    <p class="mt-1 text-base text-white">When you joined our cause</p>
                    <div class="mt-auto flex justify-end pt-5">
                        <div x-data="{ open: false }"
                             @click.outside="open = false"
                             @keydown.escape.window="open = false"
                             class="relative">
                            <button type="button"
                                    class="impact-help-button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-controls="impact-help-member-since"
                                    aria-label="More information about your membership duration">?
                            </button>
                            <div id="impact-help-member-since" x-cloak x-show="open" x-transition role="dialog"
                                 aria-labelledby="impact-help-title-member-since"
                                 class="impact-help-popover">
                                <h3 id="impact-help-title-member-since" class="hsmall text-[#01CBE1]">Info</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white">This shows since when you have been a
                                    SeaClear member.</p>
                                <button type="button" class="mt-3 text-sm font-semibold text-[#01CBE1] hover:text-white"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <div class="grid shrink-0 grid-cols-3 items-center pb-6">
                <div aria-hidden="true"></div>
                <form action='https://www.instagram.com/' class="justify-self-center">
                    <button type="submit" class="impact-share-button">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 16V4m0 0L7 9m5-5 5 5M5 13v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5"/>
                        </svg>
                        <span>Share</span>
                    </button>
                </form>
                <form action='{{ route('home') }}' class="justify-self-end">
                    <button type="submit" class="impact-home-button">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 11.5 12 4l9 7.5M5.5 10v9.5h13V10M9.5 19.5v-6h5v6"/>
                        </svg>
                        <span>Home</span>
                    </button>
                </form>
            </div>
        </main>
    </div>
</x-layout>

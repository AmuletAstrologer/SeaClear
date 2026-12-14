<x-app-layout>

    @php
        $totalDonated = auth()->user()?->donations()->sum('amount_eur') ?? 0;

        $bottlesRemoved = (int) floor($totalDonated * 53);

        $sealsSaved = (int) floor($bottlesRemoved / 550);
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Impact') }}
        </h2>
    </x-slot>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>My Impact</title>
    </head>
    <body class="background-offwhite">

    <main>

        <article class="flex flex-col items-center max-lg:">
            <section class="m-4">
                <h1 class="hextrabig primary-text p-1 text-center">My total impact</h1>
                <p class="p-big primary-text p-3">With your <span class="secondary-text hmedium">
    €{{ number_format($totalDonated, 2, ',', '.') }}
</span> we have
                    managed to
                    accomplish the following:</p>
            </section>

            <section class="card-sm card-primary w-full">
                <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%201.png" alt="Bottle">
                <div>
                    <h2 class="hmedium secondary-text">
                        {{ number_format($bottlesRemoved, 0, ',', '.') }}
                    </h2>
                    <p class="p-regular">bottles out of the sea</p>
                </div>

                {{--            help button                                           --}}
                <div x-data="{ open: false }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false"
                     class="relative inline-block ml-auto self-start">
                    <button type="button" class="question-btn m-1"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-controls="question-help1">?
                    </button>

                    <div id="question-help1" x-show="open" role="dialog"
                         aria-labelledby="question-help-title"
                         class="absolute left-full -top-6 z-10 ml-4">
                        <div class="card-sm card-utilities m-0 mb-2 max-w-none w-60 p-1">
                            <div>
                                <h2 id="question-help-title" class="hsmall text-primary">Info</h2>
                                <p class="p-regular text-primary">This is the help text.</p>
                                <button type="button" class="btn-small btn-style2-selected"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card-sm card-primary w-full">
                <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%202.png" alt="Seal">
                <div>
                    <h3 class="hmedium secondary-text">
                        {{ number_format($sealsSaved, 0, ',', '.') }}
                    </h3>
                    <p class="p-regular">animal lives saved</p>
                </div>

                {{--            help button                                           --}}
                <div x-data="{ open: false }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false"
                     class="relative inline-block ml-auto self-start">
                    <button type="button" class="question-btn m-1"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-controls="question-help2">?
                    </button>

                    <div id="question-help2" x-show="open" role="dialog"
                         aria-labelledby="question-help-title"
                         class="absolute left-full -top-6 z-10 ml-4">
                        <div class="card-sm card-utilities m-0 mb-2 max-w-none w-60 p-1">
                            <div>
                                <h2 id="question-help-title" class="hsmall text-primary">Info</h2>
                                <p class="p-regular text-primary">This is the help text.</p>
                                <button type="button" class="btn-small btn-style2-selected"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="card-sm card-primary w-full">
                <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%203.png" alt="Location">
                <div>
                    <h4 class="hmedium secondary-text">Sweden</h4>
                    <p class="p-regular">is your biggest impact area</p>
                </div>

                {{--            help button                                           --}}
                <div x-data="{ open: false }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false"
                     class="relative inline-block ml-auto self-start">
                    <button type="button" class="question-btn m-1"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-controls="question-help3">?
                    </button>

                    <div id="question-help3" x-show="open" role="dialog"
                         aria-labelledby="question-help-title"
                         class="absolute left-full -top-6 z-10 ml-4">
                        <div class="card-sm card-utilities m-0 mb-2 max-w-none w-60 p-1">
                            <div>
                                <h2 id="question-help-title" class="hsmall text-primary">Info</h2>
                                <p class="p-regular text-primary">This is the help text.</p>
                                <button type="button" class="btn-small btn-style2-selected"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="card-sm card-primary w-full">
                <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%201%20(1).png" alt="Visibility">
                <div>
                    <h5 class="hmedium secondary-text">100</h5>
                    <p class="p-regular">how many people have seen your impact</p>
                </div>

                {{--            help button                                           --}}
                <div x-data="{ open: false }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false"
                     class="relative inline-block ml-auto self-start">
                    <button type="button" class="question-btn m-1"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-controls="question-help4">?
                    </button>

                    <div id="question-help4" x-show="open" role="dialog"
                         aria-labelledby="question-help-title"
                         class="absolute left-full -top-6 z-10 ml-4">
                        <div class="card-sm card-utilities m-0 mb-2 max-w-none w-60 p-1">
                            <div>
                                <h2 id="question-help-title" class="hsmall text-primary">Info</h2>
                                <p class="p-regular text-primary">This is the help text.</p>
                                <button type="button" class="btn-small btn-style2-selected"
                                        @click="open = false">Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <button type="submit" class="btn-big btn-style1 w-35 mt-4">Share</button>
        </article>

    </main>

    </body>
    </html>
</x-app-layout>
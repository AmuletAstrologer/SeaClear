<x-app-layout>


    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>Support</title>
    </head>
    <body>

    <main class="flow-root min-h-screen bg-gray-100 pb-10">

        <section class="m-4 text-center">
            <h1 class="text-4xl p-1 mt-5 text-[#012B3C]">Support</h1>
            <p class="text-lg p-3 text-[#012B3C]/75">You can ask your questions here, or read the FAQ.</p>
        </section>


        <div class=" flex support-container pt-0 pb-20 flex-col md:flex-row xl:ml-40 xl:mr-40">

            <section class="faq-container w-auto m-2 md:w-180 md:m-4"
            >
                <h1 class="text-2xl p-1 text-center text-white md:text-left">FAQ</h1>

                <div class="faq-item" x-data="{ open: false }">

                    <div class="faq-question"
                         @click="open = !open"
                         :class="{ 'is-open': open }"
                         :aria-expanded="open"
                         aria-controls="faq-answer-1">
                        <button class="text-lg">How can I change my donation amount?</button>
                        <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%2011%20(1).png" alt="Arrow pointing down">
                    </div>

                    <div class="faq-answer" id="faq-answer-1"
                         :class="{ 'is-open': open }"
                         :aria-hidden="!open">
                        <p class="text-lg faq-answer-inner">You can change your donation amount by going to your account
                            settings.
                            From there,
                            you can adjust your donation amount as desired.</p>
                    </div>
                </div>

                <div class="faq-item" x-data="{ open: false }">

                    <div class="faq-question"
                         @click="open = !open"
                         :class="{ 'is-open': open }"
                         :aria-expanded="open"
                         aria-controls="faq-answer-2">
                        <button class="text-lg">How can I stop my monthly donation?</button>
                        <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%2011%20(1).png" alt="Arrow pointing down">
                    </div>

                    <div class="faq-answer" id="faq-answer-2"
                         :class="{ 'is-open': open }"
                         :aria-hidden="!open">
                        <p class="text-lg faq-answer-inner">You can stop your monthly donation by going to your account
                            settings.
                            From there,
                            you can stop your subscription as desired.</p>
                    </div>
                </div>

                <div class="faq-item" x-data="{ open: false }">

                    <div class="faq-question"
                         @click="open = !open"
                         :class="{ 'is-open': open }"
                         :aria-expanded="open"
                         aria-controls="faq-answer-3">
                        <button class="text-lg">How can I change my information?</button>
                        <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%2011%20(1).png" alt="Arrow pointing down">
                    </div>

                    <div class="faq-answer" id="faq-answer-3"
                         :class="{ 'is-open': open }"
                         :aria-hidden="!open">
                        <p class="text-lg faq-answer-inner">You can change your personal information by going to your
                            account
                            settings.
                            From there,
                            you can adjust your information and settings as desired in your dashboard.</p>
                    </div>
                </div>

                <div class="faq-item" x-data="{ open: false }">

                    <div class="faq-question"
                         @click="open = !open"
                         :class="{ 'is-open': open }"
                         :aria-expanded="open"
                         aria-controls="faq-answer-4">
                        <button class="text-lg">Any question goes here?</button>
                        <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%2011%20(1).png" alt="Arrow pointing down">
                    </div>

                    <div class="faq-answer" id="faq-answer-4"
                         :class="{ 'is-open': open }"
                         :aria-hidden="!open">
                        <p class="text-lg faq-answer-inner">This is a template.</p>
                    </div>
                </div>

                <div class="faq-item" x-data="{ open: false }">

                    <div class="faq-question"
                         @click="open = !open"
                         :class="{ 'is-open': open }"
                         :aria-expanded="open"
                         aria-controls="faq-answer-5">
                        <button class="text-lg">Any question goes here?</button>
                        <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%2011%20(1).png" alt="Arrow pointing down">
                    </div>

                    <div class="faq-answer" id="faq-answer-5"
                         :class="{ 'is-open': open }"
                         :aria-hidden="!open">
                        <p class="text-lg faq-answer-inner">This is a template.</p>
                    </div>
                </div>

                <div class="faq-item" x-data="{ open: false }">

                    <div class="faq-question"
                         @click="open = !open"
                         :class="{ 'is-open': open }"
                         :aria-expanded="open"
                         aria-controls="faq-answer-6">
                        <button class="text-lg">Any question goes here?</button>
                        <img src="https://file.garden/aCHSjVU4PCQNDvKI/image%2011%20(1).png" alt="Arrow pointing down">
                    </div>

                    <div class="faq-answer" id="faq-answer-6"
                         :class="{ 'is-open': open }"
                         :aria-hidden="!open">
                        <p class="text-lg faq-answer-inner">This is a template.</p>
                    </div>
                </div>

            </section>


            {{--    form field    --}}

            <form action="" method="post"
                  class="m-6 rounded-xl border-2 border-[#01CBE1] bg-[#1f2937] p-6 shadow-lg sm:p-8">
                @csrf

                <h2 class="text-2xl mb-2 text-center text-white md:text-left">New inquiry</h2>

                <div class="form-field-style1">
                    <label for="name" class="input-label text-center text-white/85 md:text-left">Name</label>
                    <div class="relative w-auto lg:w-191">
                        <input type="text" id="name" name="name"
                               class="textfield-sm-disabled w-full pr-12"
                               placeholder="Enter your name." disabled="disabled" value="{{ Auth::user()->name }}">
                        <svg class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2"
                             xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                             stroke="#01283c" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                </div>

                <div class="form-field-style1">
                    <label for="email" class="input-label text-center text-white/85 md:text-left">E-mail</label>
                    <div class="relative w-auto lg:w-191">
                        <input type="text" id="email" name="email"
                               class="textfield-sm-disabled w-full pr-12"
                               placeholder="Enter your e-mail." disabled="disabled" value="{{ Auth::user()->email }}">
                        <svg class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2"
                             xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                             stroke="#01283c" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                </div>

                <div class="form-field-style1">
                    <label for="question" class="input-label text-center text-white/85 md:text-left">Question</label>
                    <input type="text" id="question" name="question" class="textfield-sm w-auto lg:w-191"
                           placeholder="Write your question here...">
                </div>

                @error('question')
                <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="form-field-style1 mt-5">
                    <label for="description"
                           class="input-label text-center text-white/85 md:text-left">Description</label>
                    <textarea id="description" name="description" rows="4" cols="50"
                              class="textarea-sm primary-text w-auto lg:w-191"
                              placeholder="Describe your question in detail here..."></textarea>
                </div>

                @error('description')
                <p class="text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-big btn-style1 mt-8 formbutton w-auto lg:w-191">Send</button>

            </form>

        </div>

    </main>
    </body>
    </html>
</x-app-layout>

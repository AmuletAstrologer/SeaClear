@php use Symfony\Component\Intl\Countries; @endphp
<x-layout>
    <div class="w-full sm:max-w-md mx-auto mt-6 px-6 py-4 bg-white sm:rounded-lg">

        @if (session()->has('pending_donation.submission_id'))
            <p class="mb-4 text-sm text-[#58707D]">Register or sign in to confirm your simulated donation.</p>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-laravel.input-label for="name" :value="__('Name')"/>
                <x-laravel.text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', session('pending_donation.name'))"
                                      required autofocus autocomplete="name"/>
                <x-laravel.input-error :messages="$errors->get('name')" class="mt-2"/>
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-laravel.input-label for="email" :value="__('Email')"/>
                <x-laravel.text-input id="email" class="block mt-1 w-full" type="email" name="email"
                                      :value="old('email', session('pending_donation.email'))"
                                      required autocomplete="username"/>
                <x-laravel.input-error :messages="$errors->get('email')" class="mt-2"/>
            </div>

            <!-- Country -->
            <div class="mt-4" id="country-dropdown">
                <x-laravel.input-label for="country" :value="__('Country')"/>

                <!-- Native select / database value -->
                <select id="country"
                        name="country"
                        required
                        autocomplete="country"
                        class="block mt-1 w-full rounded-lg border border-gray-300 bg-white text-gray-900 shadow-sm">

                    <option value="">Select your country</option>

                    @foreach (Countries::getNames('en') as $code => $name)
                        <option value="{{ $code }}" @selected(old('country') === $code)>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>

                <div class="relative mt-1">

                    <!-- Dropdown button -->
                    <button type="button"
                            id="country-button"
                            aria-expanded="false"
                            aria-controls="country-menu"
                            class="hidden w-full h-10 min-h-0 items-center justify-between
               rounded-md border border-gray-100 bg-white
               px-2 py-0 text-left text-sm text-gray-900 shadow-sm
               focus:outline-none focus:ring-2 focus:ring-black">

                        <span id="country-text">Select your country</span>

                        <svg class="h-4 w-4 text-gray-500"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             aria-hidden="true">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    <!-- Dropdown menu -->
                    <div id="country-menu"
                         class="hidden absolute top-full left-0 z-30 mt-2 w-full
                    rounded-lg border border-gray-200 bg-white shadow-lg">

                        <!-- Search -->
                        <div class="p-3 border-b border-gray-200">
                            <input type="search"
                                   id="country-search"
                                   placeholder="Search countries..."
                                   aria-label="Search countries"
                                   autocomplete="off"
                                   class="w-full h-[42px] rounded-md border border-gray-300
              bg-white px-3 text-sm text-gray-900
              placeholder:text-gray-400
              focus:outline-none focus:ring-2
              focus:ring-indigo-500">
                        </div>

                        <!-- Country options -->
                        <div id="country-options"
                             class="max-h-60 overflow-y-auto p-1">
                        </div>
                    </div>
                </div>

                <p id="country-required-error"
                   role="alert"
                   class="hidden mt-2 text-sm text-red-600">
                    Please select a country.
                </p>

                <x-laravel.input-error
                        :messages="$errors->get('country')"
                        class="mt-2"/>
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-laravel.input-label for="password" :value="__('Password')"/>

                <x-laravel.text-input id="password" class="block mt-1 w-full"
                                      type="password"
                                      name="password"
                                      required autocomplete="new-password"/>

                <x-laravel.input-error :messages="$errors->get('password')" class="mt-2"/>
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-laravel.input-label for="password_confirmation" :value="__('Confirm Password')"/>

                <x-laravel.text-input id="password_confirmation" class="block mt-1 w-full"
                                      type="password"
                                      name="password_confirmation" required autocomplete="new-password"/>

                <x-laravel.input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                   href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-laravel.primary-button class="ms-4">
                    {{ __('Register') }}
                </x-laravel.primary-button>
            </div>
        </form>
    </div>

    <script>
        const dropdown = document.getElementById('country-dropdown');
        const select = document.getElementById('country');
        const button = document.getElementById('country-button');
        const menu = document.getElementById('country-menu');
        const search = document.getElementById('country-search');
        const options = document.getElementById('country-options');
        const selectedText = document.getElementById('country-text');
        const requiredError = document.getElementById('country-required-error');

        const countries = Array.from(select.options)
            .filter(option => option.value !== '')
            .map(option => ({
                code: option.value,
                name: option.text.trim()
            }));

        function renderCountries(filter = '') {
            options.replaceChildren();

            const filtered = countries.filter(country =>
                country.name.toLowerCase().includes(filter.toLowerCase()) ||
                country.code.toLowerCase() === filter.toLowerCase()
            );

            filtered.forEach(country => {
                const item = document.createElement('button');

                item.type = 'button';
                item.textContent = country.name;

                item.className = `
                block w-full rounded-md px-3 py-2
                text-left text-sm text-gray-900
                hover:bg-gray-100 focus:bg-gray-100
                focus:outline-none
            `;

                item.setAttribute('aria-pressed',
                    String(select.value === country.code));

                if (select.value === country.code) {
                    item.classList.add('bg-indigo-50', 'font-semibold');
                }

                item.addEventListener('click', () => {
                    select.value = country.code;
                    selectedText.textContent = country.name;

                    requiredError.classList.add('hidden');

                    select.dispatchEvent(
                        new Event('change', {bubbles: true})
                    );

                    closeDropdown();
                    button.focus();
                });

                options.appendChild(item);
            });

            if (filtered.length === 0) {
                const message = document.createElement('p');

                message.textContent = 'No countries found.';
                message.className = 'px-3 py-4 text-sm text-gray-500';

                options.appendChild(message);
            }
        }

        function openDropdown() {
            menu.classList.remove('hidden');
            button.setAttribute('aria-expanded', 'true');

            search.value = '';
            renderCountries();
            search.focus();
        }

        function closeDropdown() {
            menu.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }

        button.addEventListener('click', () => {
            if (menu.classList.contains('hidden')) {
                openDropdown();
            } else {
                closeDropdown();
            }
        });

        search.addEventListener('input', () => {
            renderCountries(search.value.trim());
        });

        search.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === 'ArrowDown') {
                event.preventDefault();
                options.querySelector('button')?.focus();
            }
        });

        document.addEventListener('click', event => {
            if (!dropdown.contains(event.target)) {
                closeDropdown();
            }
        });

        dropdown.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeDropdown();
                button.focus();
            }
        });

        dropdown.addEventListener('focusout', event => {
            if (!dropdown.contains(event.relatedTarget)) {
                closeDropdown();
            }
        });

        select.addEventListener('invalid', event => {
            event.preventDefault();
            requiredError.classList.remove('hidden');
            openDropdown();
        });

        // Restore previous selection after a validation error
        if (select.value) {
            selectedText.textContent =
                select.options[select.selectedIndex].text.trim();
        }

        // Enable custom dropdown
        dropdown.querySelector('label').htmlFor = 'country-button';
        select.classList.add('hidden');
        button.classList.remove('hidden');
        button.classList.add('flex');

        renderCountries();
    </script>
</x-layout>

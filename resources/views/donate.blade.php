<x-app-layout title="Donate">

    <section class="bg-[#F3F7F8] text-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 md:px-12 lg:py-16">
            <div class="mx-auto max-w-6xl rounded-2xl border-2 border-cyan-400 bg-gray-800 p-5 text-white shadow-sm sm:p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="mb-4 text-3xl uppercase leading-tight text-white sm:text-4xl md:text-5xl">
                        Donate for a clean ocean
                    </h1>
                    <p class="text-base leading-relaxed text-white sm:text-lg">
                        Help remove plastic from the ocean. Every contribution counts.
                    </p>
                </div>

                @php
                    $frequency = old('frequency', $pendingDonation['frequency'] ?? 'one_time') === 'monthly' ? 'monthly' : 'one_time';
                    $amount = old('amount', $pendingDonation['amount'] ?? '25');
                    $currency = old('currency', $pendingDonation['currency'] ?? 'EUR') === 'USD' ? 'USD' : 'EUR';
                    $region = old('region', $selectedRegion ?? $pendingDonation['region'] ?? null);
                    $paymentMethod = old('payment_method', $pendingDonation['payment_method'] ?? 'ideal');
                    $name = $user?->name ?? old('name', $pendingDonation['name'] ?? '');
                    $email = $user?->email ?? old('email', $pendingDonation['email'] ?? '');
                @endphp

                @if ($user && $pendingDonation)
                    <p class="mb-6 rounded-xl border-l-4 border-[#01CBE1] bg-gray-700 p-4 text-white">
                        Review your donation details, then confirm your donation.
                    </p>
                @endif

                @if ($project)
                    <div class="mb-6 rounded-xl border-l-4 border-[#01CBE1] bg-gray-700 p-4 text-white">
                        <p class="mb-2 text-sm uppercase text-white">
                            Supporting project
                        </p>

                        <h2 class="text-xl">
                            {{ $project->title }}
                        </h2>

                        <p class="mt-1 text-sm text-white">
                            {{ $project->location }}, {{ $project->country }}
                        </p>
                    </div>
                @endif

                <form id="donate-form" method="POST" action="{{ route('donate.store') }}" class="space-y-7">
                    @csrf
                    <input type="hidden" name="submission_id" value="{{ $submissionId }}">

                    {{-- Donation frequency --}}
                    <fieldset class="grid grid-cols-2 gap-1 rounded-xl bg-gray-700 p-1">
                        <legend class="sr-only">Donation frequency</legend>
                        <label class="relative flex min-h-12 cursor-pointer items-center justify-center rounded-lg border border-gray-600 bg-gray-700 px-3 py-3 text-center text-white transition hover:border-[#01CBE1] has-[:checked]:border-[#01CBE1] has-[:checked]:bg-gray-900">
                            <input class="peer sr-only" type="radio" name="frequency"
                                   value="one_time" @checked($frequency === 'one_time')>
                            <span>One-time</span>
                        </label>
                        <label class="relative flex min-h-12 cursor-pointer items-center justify-center rounded-lg border border-gray-600 bg-gray-700 px-3 py-3 text-center text-white transition hover:border-[#01CBE1] has-[:checked]:border-[#01CBE1] has-[:checked]:bg-gray-900">
                            <input class="peer sr-only" type="radio" name="frequency"
                                   value="monthly" @checked($frequency === 'monthly')>
                            <span>Monthly</span>
                        </label>
                    </fieldset>

                    {{-- Donation amount --}}
                    <fieldset>
                        <legend class="mb-3 text-base text-white">Choose your donation amount</legend>
                        <div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3"
                             aria-label="Suggested donation amounts">
                            <button type="button"
                                    class="amount-option min-h-12 rounded-lg border border-gray-600 bg-gray-700 px-2 py-3 text-white transition hover:-translate-y-0.5 hover:border-[#01CBE1] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="10" aria-pressed="false">€ 10
                            </button>
                            <button type="button"
                                    class="amount-option active min-h-12 rounded-lg border border-[#01CBE1] bg-gray-900 px-2 py-3 text-white transition hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="25" aria-pressed="true">€ 25
                            </button>
                            <button type="button"
                                    class="amount-option min-h-12 rounded-lg border border-gray-600 bg-gray-700 px-2 py-3 text-white transition hover:-translate-y-0.5 hover:border-[#01CBE1] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="50" aria-pressed="false">€ 50
                            </button>
                            <button type="button"
                                    class="amount-option min-h-12 rounded-lg border border-gray-600 bg-gray-700 px-2 py-3 text-white transition hover:-translate-y-0.5 hover:border-[#01CBE1] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="100" aria-pressed="false">€ 100
                            </button>
                        </div>

                        <label class="flex min-h-14 items-center gap-3 rounded-lg border border-gray-600 bg-gray-700 px-4 transition focus-within:border-[#01CBE1] focus-within:ring-2 focus-within:ring-[#01CBE1]">
                            <span class="currency-symbol text-white" id="currency-symbol">€</span>
                            <input class="w-full min-w-0 border-0 bg-transparent py-3 text-white outline-none placeholder:text-gray-400 focus:ring-0"
                                   type="number" id="donation-amount" name="amount" min="1" max="100000" step="0.01"
                                   inputmode="decimal" value="{{ is_scalar($amount) ? $amount : '' }}"
                                   placeholder="Other amount" aria-label="Donation amount" required>
                        </label>
                    </fieldset>

                    {{-- Impact calculator --}}
                    <section class="rounded-xl border-l-4 border-[#01CBE1] bg-gray-700 p-4 sm:p-5" aria-live="polite">
                        <p class="mb-2 text-xs uppercase text-white" id="impact-label">
                            Your €25 impact</p>
                        <h2 class="mb-2 text-2xl leading-tight text-white sm:text-3xl"
                            id="impact-bottles">1,325 plastic bottles</h2>
                        <p class="text-sm leading-relaxed text-white sm:text-base">will be removed from the
                            ocean.</p>
                        <p class="mt-1 text-sm leading-relaxed text-white">Every €1 helps remove 53 plastic
                            bottles.</p>
                    </section>

                    {{-- Destination --}}
                    <section class="rounded-xl bg-gray-700 p-4 sm:p-5">
                        <label class="mb-3 block text-base leading-snug text-white sm:text-lg"
                               for="region">Where do you want your money to go?</label>
                        <div>
                            <select class="min-h-14 w-full rounded-lg border border-gray-600 bg-gray-800 px-4 py-3 text-base text-white outline-none transition focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]"
                                    id="region" name="region" required>
                                <option value="" @selected(! is_string($region) || ! isset($regions[$region])) disabled>
                                    Choose which part of the world
                                </option>
                                @foreach ($regions as $value => $label)
                                    <option value="{{ $value }}" @selected($region === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </section>

                    {{-- Personal details --}}
                    <div>
                        <label class="mb-2 block text-white" for="name">Name</label>
                        <input class="min-h-14 w-full rounded-lg border border-gray-600 bg-gray-700 px-4 py-3 text-base text-white outline-none transition placeholder:text-gray-400 focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]"
                               type="text" id="name" name="name" placeholder="Your full name" autocomplete="name"
                               value="{{ is_scalar($name) ? $name : '' }}" maxlength="255" @readonly($user) required>
                    </div>

                    <div>
                        <label class="mb-2 block text-white" for="email">Email address</label>
                        <input class="min-h-14 w-full rounded-lg border border-gray-600 bg-gray-700 px-4 py-3 text-base text-white outline-none transition placeholder:text-gray-400 focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]"
                               type="email" id="email" name="email" placeholder="name@example.com" autocomplete="email"
                               value="{{ is_scalar($email) ? $email : '' }}" maxlength="255" @readonly($user) required>
                    </div>

                    <input type="hidden" name="currency" value="{{ $currency }}" id="currency">

                    @if($project)
                        <input type="hidden" name="project_id" value="{{ $project->id }}">
                    @endif

                    {{-- Payment method --}}
                    <fieldset>
                        <legend class="mb-3 text-base text-white">Payment method</legend>
                        <div class="grid grid-cols-2 gap-2 sm:gap-3">
                            @foreach ($paymentMethods as $value => $label)
                                <label class="relative flex min-h-12 cursor-pointer items-center justify-center rounded-lg border border-gray-600 bg-gray-700 px-3 py-3 text-center text-white transition hover:border-[#01CBE1] has-[:checked]:border-[#01CBE1] has-[:checked]:bg-gray-900">
                                    <input class="sr-only" type="radio" name="payment_method" value="{{ $value }}"
                                           @checked($paymentMethod === $value || ($value === 'ideal' && ! in_array($paymentMethod, array_keys($paymentMethods), true))) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full min-h-14 rounded-xl border-2 border-[#01CBE1] bg-[#01CBE1] px-5 py-4 text-center text-base text-gray-900 transition hover:border-white hover:bg-gray-900 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                            id="donate-button">{{ $user ? 'CONFIRM DONATION' : 'CONTINUE' }}
                    </button>

                    @if ($errors->any())
                        <ul class="mt-4 list-disc space-y-1 rounded-lg border-l-4 border-red-700 bg-red-50 py-4 pl-8 pr-4 text-red-800"
                            role="alert">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </form>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('donate-form');
                if (!form) return;

                const amountInput = document.getElementById('donation-amount');
                const amountButtons = form.querySelectorAll('[data-amount]');
                const currencySymbol = document.getElementById('currency-symbol');
                const currencyInput = document.getElementById('currency');
                const impactLabel = document.getElementById('impact-label');
                const impactBottles = document.getElementById('impact-bottles');
                const donateButton = document.getElementById('donate-button');
                const action = donateButton.textContent.trim();
                const formatNumber = new Intl.NumberFormat('en-US', {maximumFractionDigits: 2});

                const MAX_AMOUNT = 100000;

                function clampAmount() {
                    // Keep the entered amount within the allowed range.
                    const rawValue = amountInput.value;

                    if (rawValue === '') return 0;

                    const parsed = Number(rawValue);

                    if (!Number.isFinite(parsed)) {
                        amountInput.value = '';
                        return 0;
                    }

                    if (parsed > MAX_AMOUNT) {
                        amountInput.value = String(MAX_AMOUNT);
                        return MAX_AMOUNT;
                    }

                    if (parsed < 0) {
                        amountInput.value = '1';
                        return 1;
                    }

                    return parsed;
                }

                function update() {
                    const amount = clampAmount();
                    const monthlyInput = form.querySelector('input[name="frequency"]:checked');
                    const monthly = monthlyInput ? monthlyInput.value === 'monthly' : false;
                    const symbol = currencyInput.value === 'USD' ? '$' : '€';

                    amountButtons.forEach(button => {
                        const active = Number(button.dataset.amount) === amount;
                        button.classList.toggle('bg-gray-900', active);
                        button.classList.toggle('border-[#01CBE1]', active);
                        button.classList.toggle('bg-gray-700', !active);
                        button.classList.toggle('border-gray-600', !active);
                        button.setAttribute('aria-pressed', String(active));
                        button.textContent = symbol + ' ' + button.dataset.amount;
                    });

                    currencySymbol.textContent = symbol;
                    impactLabel.textContent = 'Your ' + symbol + formatNumber.format(amount) + ' impact';
                    impactBottles.textContent = formatNumber.format(Math.floor(amount * 53)) + ' plastic bottles';
                    donateButton.textContent = action + ' ' + symbol + ' ' + formatNumber.format(amount)
                        + (monthly ? ' / MONTH' : '');
                }

                amountButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        amountInput.value = button.dataset.amount;
                        update();
                    });
                });

                amountInput.addEventListener('input', update);
                amountInput.addEventListener('change', update);
                amountInput.addEventListener('blur', update);

                // Final client-side guard; Laravel must still validate on the server.
                form.addEventListener('submit', event => {
                    const amount = Number(amountInput.value);

                    if (!Number.isFinite(amount) || amount < 1 || amount > MAX_AMOUNT) {
                        event.preventDefault();
                        amountInput.setCustomValidity('Enter an amount between 1 and 100000.');
                        amountInput.reportValidity();
                        amountInput.focus();
                        return;
                    }

                    amountInput.setCustomValidity('');
                });

                amountInput.addEventListener('input', () => amountInput.setCustomValidity(''));

                form.querySelectorAll('input[name="frequency"]')
                    .forEach(input => input.addEventListener('change', update));

                update();
            })();
        </script>
    @endpush

    @include('profile.partials.footer')
</x-app-layout>

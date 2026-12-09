<x-app-layout title="Donate">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Donate') }}
        </h2>
    </x-slot>

    <section class="bg-[#F3F7F8] text-[#012B3C]">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 md:px-12 lg:py-16">
            <div class="mx-auto max-w-2xl border-t-4 border-[#01CBE1] bg-white p-5 shadow-sm sm:p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="mb-4 text-3xl font-bold uppercase leading-tight tracking-tight sm:text-4xl md:text-5xl">
                        Donate for<br>a clean ocean
                    </h1>
                    <p class="text-base leading-relaxed text-[#58707D] sm:text-lg">
                        Help remove plastic from the ocean.<br>
                        Every contribution counts.
                    </p>
                </div>

                <form id="donate-form" method="POST" action="{{ route('donate.store') }}" class="space-y-7">
                    @csrf

                    {{-- Donation frequency --}}
                    <fieldset class="grid grid-cols-2 gap-1 bg-[#F3F7F8] p-1">
                        <legend class="sr-only">Donation frequency</legend>
                        <label class="relative flex min-h-12 cursor-pointer items-center justify-center border border-[#CAD8DE] bg-white px-3 py-3 text-center font-semibold text-[#012B3C] transition hover:border-[#012B3C] has-[:checked]:border-[#012B3C] has-[:checked]:bg-[#012B3C] has-[:checked]:text-white focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-[#01CBE1]">
                            <input class="peer sr-only" type="radio" name="frequency" value="one_time" checked>
                            <span>One-time</span>
                        </label>
                        <label class="relative flex min-h-12 cursor-pointer items-center justify-center border border-[#CAD8DE] bg-white px-3 py-3 text-center font-semibold text-[#012B3C] transition hover:border-[#012B3C] has-[:checked]:border-[#012B3C] has-[:checked]:bg-[#012B3C] has-[:checked]:text-white focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-[#01CBE1]">
                            <input class="peer sr-only" type="radio" name="frequency" value="monthly">
                            <span>Monthly</span>
                        </label>
                    </fieldset>

                    {{-- Donation amount --}}
                    <fieldset>
                        <legend class="mb-3 text-base font-bold text-[#012B3C]">Choose your donation amount</legend>
                        <input type="hidden" id="donation-amount" name="amount" value="25">

                        <div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3"
                             aria-label="Suggested donation amounts">
                            <button type="button"
                                    class="amount-option min-h-12 border border-[#CAD8DE] bg-white px-2 py-3 font-bold text-[#012B3C] transition hover:-translate-y-0.5 hover:border-[#012B3C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="10" aria-pressed="false">€ 10
                            </button>
                            <button type="button"
                                    class="amount-option active min-h-12 border border-[#012B3C] bg-[#012B3C] px-2 py-3 font-bold text-white transition hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="25" aria-pressed="true">€ 25
                            </button>
                            <button type="button"
                                    class="amount-option min-h-12 border border-[#CAD8DE] bg-white px-2 py-3 font-bold text-[#012B3C] transition hover:-translate-y-0.5 hover:border-[#012B3C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="50" aria-pressed="false">€ 50
                            </button>
                            <button type="button"
                                    class="amount-option min-h-12 border border-[#CAD8DE] bg-white px-2 py-3 font-bold text-[#012B3C] transition hover:-translate-y-0.5 hover:border-[#012B3C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]"
                                    data-amount="100" aria-pressed="false">€ 100
                            </button>
                        </div>

                        <label class="flex min-h-14 items-center gap-3 border border-[#CAD8DE] bg-white px-4 transition focus-within:border-[#01CBE1] focus-within:ring-2 focus-within:ring-[#01CBE1]">
                            <span class="currency-symbol font-semibold text-[#58707D]" id="currency-symbol">€</span>
                            <input class="w-full min-w-0 border-0 bg-transparent py-3 text-[#012B3C] outline-none placeholder:text-[#718692] focus:ring-0"
                                   type="number" id="donation-custom-amount" min="1" step="1" inputmode="numeric"
                                   placeholder="Other amount" aria-label="Other donation amount">
                        </label>
                    </fieldset>

                    {{-- Impact calculator --}}
                    <section class="border-l-4 border-[#01CBE1] bg-[#F3F7F8] p-4 sm:p-5" aria-live="polite">
                        <p class="mb-2 text-xs font-extrabold uppercase tracking-wide text-[#58707D]" id="impact-label">
                            Your €25 impact</p>
                        <h2 class="mb-2 text-2xl font-extrabold leading-tight text-[#012B3C] sm:text-3xl"
                            id="impact-bottles">1,325 plastic bottles</h2>
                        <p class="text-sm leading-relaxed text-[#58707D] sm:text-base">will be removed from the
                            ocean.</p>
                        <p class="mt-1 text-sm leading-relaxed text-[#58707D]">Every €1 helps remove 53 plastic
                            bottles.</p>
                    </section>

                    {{-- Destination --}}
                    <section class="bg-[#F3F7F8] p-4 sm:p-5">
                        <label class="mb-3 block text-base font-bold leading-snug text-[#58707D] sm:text-lg"
                               for="region">Where do you want your money to go?</label>
                        <div>
                            <select class="min-h-14 w-full border border-[#CAD8DE] bg-white px-4 py-3 text-base text-[#012B3C] outline-none transition focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]"
                                    id="region" name="region" required>
                                <option value="" selected disabled>Choose which part of the world</option>
                                <option value="europe">Europe</option>
                                <option value="north_america">North America</option>
                                <option value="south_america">South America</option>
                                <option value="africa">Africa</option>
                                <option value="asia">Asia</option>
                                <option value="oceania">Oceania</option>
                                <option value="where_needed">Where most needed</option>
                            </select>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-[#58707D]">Choose close to home, locally or help
                            somewhere new. All would be appreciated.</p>
                    </section>

                    {{-- Personal details --}}
                    <div>
                        <label class="mb-2 block font-semibold text-[#012B3C]" for="name">Name</label>
                        <input class="min-h-14 w-full border border-[#CAD8DE] bg-white px-4 py-3 text-base text-[#012B3C] outline-none transition placeholder:text-[#718692] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]"
                               type="text" id="name" name="name" placeholder="Your full name" autocomplete="name"
                               required>
                    </div>

                    <div>
                        <label class="mb-2 block font-semibold text-[#012B3C]" for="email">Email address</label>
                        <input class="min-h-14 w-full border border-[#CAD8DE] bg-white px-4 py-3 text-base text-[#012B3C] outline-none transition placeholder:text-[#718692] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]"
                               type="email" id="email" name="email" placeholder="name@example.com" autocomplete="email"
                               required>
                    </div>

                    <input type="hidden" name="currency" value="EUR" id="currency">

                    {{-- Payment method --}}
                    <fieldset>
                        <legend class="mb-3 text-base font-bold text-[#012B3C]">Payment method</legend>
                        <div class="grid grid-cols-2 gap-2 sm:gap-3">
                            <label class="payment-option active relative flex min-h-12 cursor-pointer items-center justify-center border border-[#012B3C] bg-[#F3F7F8] px-3 py-3 text-center font-semibold text-[#012B3C] transition hover:border-[#012B3C] has-[:checked]:border-[#012B3C] has-[:checked]:bg-[#F3F7F8] focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-[#01CBE1]">
                                <input class="sr-only" type="radio" name="payment_method" value="ideal" checked>
                                <span>iDEAL</span>
                            </label>
                            <label class="payment-option relative flex min-h-12 cursor-pointer items-center justify-center border border-[#CAD8DE] bg-white px-3 py-3 text-center font-semibold text-[#012B3C] transition hover:border-[#012B3C] hover:bg-[#F3F7F8] has-[:checked]:border-[#012B3C] has-[:checked]:bg-[#F3F7F8] focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-[#01CBE1]">
                                <input class="sr-only" type="radio" name="payment_method" value="credit_card">
                                <span>Credit card</span>
                            </label>
                        </div>
                    </fieldset>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full min-h-14 border-2 border-[#01CBE1] bg-[#01CBE1] px-5 py-4 text-center text-base font-extrabold text-[#012B3C] transition hover:border-[#012B3C] hover:bg-[#012B3C] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#012B3C]"
                            id="donate-button">DONATE € 25
                    </button>

                    @if ($errors->any())
                        <ul class="mt-4 list-disc space-y-1 border-l-4 border-red-700 bg-red-50 py-4 pl-8 pr-4 text-red-800"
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

                const hiddenAmount = document.getElementById('donation-amount');
                const customAmount = document.getElementById('donation-custom-amount');
                const amountButtons = form.querySelectorAll('[data-amount]');
                const currencySymbol = document.getElementById('currency-symbol');
                const currencyInput = document.getElementById('currency');
                const impactLabel = document.getElementById('impact-label');
                const impactBottles = document.getElementById('impact-bottles');
                const donateButton = document.getElementById('donate-button');

                const formatNumber = number =>
                    new Intl.NumberFormat('en-US', {
                        maximumFractionDigits: 0
                    }).format(number);

                function getAmount() {
                    return Math.max(0, Number(hiddenAmount.value) || 0);
                }

                function getCurrency() {
                    return currencyInput.value === 'USD' ? '$' : '€';
                }

                function update() {
                    const amount = getAmount();
                    const monthly = form.querySelector(
                        'input[name="frequency"]:checked'
                    ).value === 'monthly';

                    const symbol = getCurrency();
                    const bottles = Math.floor(amount * 53);

                    currencySymbol.textContent = symbol;
                    impactLabel.textContent = `Your ${symbol}${formatNumber(amount)} impact`;
                    impactBottles.textContent = `${formatNumber(bottles)} plastic bottles`;
                    donateButton.textContent =
                        `DONATE ${symbol} ${formatNumber(amount)}` +
                        (monthly ? ' / MONTH' : '');
                }

                function selectAmount(amount, selectedButton = null) {
                    hiddenAmount.value = amount;

                    amountButtons.forEach(button => {
                        const active = button === selectedButton;
                        button.classList.toggle('active', active);
                        button.classList.toggle('bg-[#012B3C]', active);
                        button.classList.toggle('border-[#012B3C]', active);
                        button.classList.toggle('text-white', active);
                        button.classList.toggle('bg-white', !active);
                        button.classList.toggle('border-[#CAD8DE]', !active);
                        button.classList.toggle('text-[#012B3C]', !active);
                        button.setAttribute('aria-pressed', String(active));
                    });

                    update();
                }

                amountButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        customAmount.value = '';
                        selectAmount(button.dataset.amount, button);
                    });
                });

                customAmount.addEventListener('input', () => {
                    customAmount.setCustomValidity('');
                    hiddenAmount.value = customAmount.value;

                    amountButtons.forEach(button => {
                        button.classList.remove('active');
                        button.setAttribute('aria-pressed', 'false');
                    });

                    update();
                });

                form.querySelectorAll('input[name="frequency"]')
                    .forEach(input => input.addEventListener('change', update));

                form.querySelectorAll('input[name="payment_method"]')
                    .forEach(input => {
                        input.addEventListener('change', () => {
                            form.querySelectorAll('.payment-option').forEach(option => {
                                const radio = option.querySelector('input');
                                option.classList.toggle('active', radio.checked);
                                option.classList.toggle('border-[#012B3C]', radio.checked);
                                option.classList.toggle('bg-[#F3F7F8]', radio.checked);
                                option.classList.toggle('border-[#CAD8DE]', !radio.checked);
                                option.classList.toggle('bg-white', !radio.checked);
                            });
                        });
                    });

                form.addEventListener('submit', event => {
                    const amount = getAmount();

                    if (!Number.isFinite(amount) || amount < 1) {
                        event.preventDefault();
                        customAmount.focus();
                        customAmount.setCustomValidity(
                            'Please enter a donation amount of at least 1.'
                        );
                        customAmount.reportValidity();
                    } else {
                        customAmount.setCustomValidity('');
                    }
                });

                update();
            })();
        </script>
    @endpush
</x-app-layout>

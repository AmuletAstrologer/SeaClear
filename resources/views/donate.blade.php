<x-app-layout>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate for a Clean Ocean</title>


    <style>
        :root {
            --navy: #01283C;
            --text: #26343B;
            --muted: #26343B;
            --border: #B3C3CB;
            --light: #F3F7F8;
            --turquoise: #01CBE1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #FFFFFF;
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            line-height: 1.5;
        }

        /* Brede desktoppagina */
        main {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 55px 60px;
        }

        h1 {
            margin: 0 0 14px;
            color: var(--navy);
            font-size: 44px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -1px;
            text-transform: uppercase;
        }

        .intro {
            margin: 0 0 42px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.5;
        }

        fieldset {
            min-width: 0;
            margin: 0;
            padding: 0;
            border: 0;
        }

        legend {
            padding: 0;
        }

        .section-title {
            display: block;
            margin-bottom: 12px;
            color: var(--text);
            font-size: 17px;
            font-weight: 700;
        }

        /* Frequentie */
        .frequency {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            margin-bottom: 30px;
            padding: 5px;
            background: var(--light);
        }

        .frequency label {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .frequency input {
            position: absolute;
            opacity: 0;
        }

        .frequency span {
            display: flex;
            min-height: 56px;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .frequency input:checked + span {
            background: var(--navy);
            color: #FFFFFF;
            font-weight: 600;
        }

        /* Bedragen */
        .amount-options {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 12px;
        }

        .amount-option {
            display: flex;
            min-height: 60px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            background: #FFFFFF;
            color: var(--text);
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
        }

        .amount-option.active {
            border-color: var(--navy);
            background: var(--navy);
            color: #FFFFFF;
        }

        .custom-amount {
            display: flex;
            height: 60px;
            align-items: center;
            gap: 15px;
            padding: 0 18px;
            border: 1px solid var(--border);
            margin-bottom: 28px;
        }

        .custom-amount input {
            width: 100%;
            height: 100%;
            border: 0;
            outline: none;
            background: transparent;
            font-size: 17px;
        }

        .currency-symbol {
            color: var(--muted);
            font-size: 18px;
        }

        /* Impact */
        .impact {
            margin-bottom: 28px;
            padding: 24px;
            background: var(--light);
        }

        .impact-label {
            margin: 0 0 6px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .impact h2 {
            margin: 0 0 5px;
            color: var(--navy);
            font-size: 32px;
            line-height: 1.25;
        }

        .impact p {
            margin: 0;
            color: var(--muted);
            font-size: 16px;
        }

        .impact .impact-note {
            margin-top: 3px;
        }

        /* Regio */
        .region-box {
            margin-bottom: 28px;
            padding: 22px;
            background: var(--light);
        }

        .region-box .section-title {
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 19px;
        }

        .select-wrap {
            position: relative;
        }

        .select-wrap select {
            width: 100%;
            height: 60px;
            padding: 0 48px 0 16px;
            appearance: none;
            border: 1px solid var(--border);
            border-radius: 0;
            background: #FFFFFF;
            color: var(--text);
            font-size: 16px;
        }

        .select-wrap select:invalid {
            color: #26343B;
        }

        .select-wrap::after {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 13px;
            height: 13px;
            border-right: 3px solid var(--navy);
            border-bottom: 3px solid var(--navy);
            content: "";
            transform: rotate(45deg);
            pointer-events: none;
        }

        .region-help {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 15px;
        }

        /* Persoonlijke gegevens */
        .form-field {
            margin-bottom: 20px;
        }

        .form-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 700;
        }

        .form-field input {
            width: 100%;
            height: 60px;
            padding: 0 17px;
            border: 1px solid var(--border);
            border-radius: 0;
            background: #FFFFFF;
            color: var(--text);
            font-size: 17px;
        }

        /* Betaalmethode */
        .payment-section {
            margin: 28px 0;
        }

        .payment-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .payment-option {
            display: flex;
            min-height: 58px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            background: #FFFFFF;
            color: var(--text);
            cursor: pointer;
        }

        .payment-option.active {
            border: 1px solid var(--navy);
            background: var(--light);
            font-weight: 700;
        }

        .payment-option input {
            position: absolute;
            opacity: 0;
        }

        /* Donatieknop */
        .donate-button {
            width: 100%;
            min-height: 66px;
            border: 0;
            border-radius: 0;
            background: var(--turquoise);
            color: var(--navy);
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
        }

        .donate-button:hover {
            background: var(--navy);
            color: #FFFFFF;
        }

        .fine-print {
            margin-top: 18px;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }
    </style>

</head>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-black leading-tight">
        {{ __('Donation') }}
    </h2>
</x-slot>
<body>
<main>
    <form method="POST" action="{{ route('donate.store') }}">
        @csrf

        <h1>Donate for<br>a clean ocean</h1>

        <p class="intro">
            Help remove plastic from the ocean.<br>
            Every contribution counts.
        </p>

        {{--        Donation frequency --}}
        <fieldset class="frequency">
            <label>
                <input type="radio" name="frequency"
                       value="one_time" checked>
                <span>One-time</span>
            </label>

            <label>
                <input type="radio" name="frequency"
                       value="monthly">
                <span>Monthly</span>
            </label>
        </fieldset>

        {{--        Donation amount--}}
        <fieldset>
            <legend class="section-title">
                Choose your donation amount
            </legend>

            <input type="hidden" id="donation-amount"
                   name="amount" value="25">

            <div class="amount-options"
                 aria-label="Suggested donation amounts">

                <button type="button" class="amount-option"
                        data-amount="10" aria-pressed="false">
                    € 10
                </button>

                <button type="button"
                        class="amount-option active"
                        data-amount="25" aria-pressed="true">
                    € 25
                </button>

                <button type="button" class="amount-option"
                        data-amount="50" aria-pressed="false">
                    € 50
                </button>

                <button type="button" class="amount-option"
                        data-amount="100" aria-pressed="false">
                    € 100
                </button>
            </div>

            <label class="custom-amount">
                <span class="currency-symbol" id="currency-symbol">€</span>
                <input type="number" id="donation-custom-amount"
                       min="1" step="1" inputmode="numeric"
                       placeholder="Other amount"
                       aria-label="Other donation amount">
            </label>
        </fieldset>

        {{--        Impact calculator --}}
        <section class="impact" aria-live="polite">
            <p class="impact-label" id="impact-label">
                Your €25 impact
            </p>

            <h2 id="impact-bottles">1,325 plastic bottles</h2>

            <p>will be removed from the ocean.</p>

            <p class="impact-note">
                Every €1 helps remove 53 plastic bottles.
            </p>
        </section>

        {{--        Destination--}}
        <section class="region-box">
            <label class="section-title" for="region">
                Where do you want your money to go?
            </label>

            <div class="select-wrap">
                <select id="region" name="region" required>
                    <option value="" selected disabled>
                        Choose which part of the world
                    </option>
                    <option value="europe">Europe</option>
                    <option value="north_america">North America</option>
                    <option value="south_america">South America</option>
                    <option value="africa">Africa</option>
                    <option value="asia">Asia</option>
                    <option value="oceania">Oceania</option>
                    <option value="where_needed">Where most needed</option>
                </select>
            </div>

            <p class="region-help">
                Choose close to home, locally or help somewhere new.
                All would be appreciated.
            </p>
        </section>

        {{--        Personal details--}}
        <div class="form-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name"
                   placeholder="Your full name"
                   autocomplete="name" required>
        </div>

        <div class="form-field">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email"
                   placeholder="name@example.com"
                   autocomplete="email" required>
        </div>

        {{--        Currency--}}
        <input type="hidden" name="currency" value="EUR"
               id="currency">

        {{--       Payment method--}}
        <fieldset class="payment-section">
            <legend class="section-title">Payment method</legend>

            <div class="payment-options">
                <label class="payment-option active">
                    <input type="radio" name="payment_method"
                           value="ideal" checked>
                    <span>iDEAL</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method"
                           value="credit_card">
                    <span>Credit card</span>
                </label>
            </div>
        </fieldset>

        {{--        Submit--}}
        <button type="submit" class="donate-button"
                id="donate-button">
            DONATE € 25
        </button>

        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>

<script>
    const form = document.querySelector('form');
    const hiddenAmount = document.getElementById('donation-amount');
    const customAmount = document.getElementById('donation-custom-amount');
    const amountButtons = document.querySelectorAll('[data-amount]');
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

        impactLabel.textContent =
            `Your ${symbol}${formatNumber(amount)} impact`;

        impactBottles.textContent =
            `${formatNumber(bottles)} plastic bottles`;

        donateButton.textContent =
            `DONATE ${symbol} ${formatNumber(amount)}` +
            (monthly ? ' / MONTH' : '');
    }

    function selectAmount(amount, selectedButton = null) {
        hiddenAmount.value = amount;

        amountButtons.forEach(button => {
            const active = button === selectedButton;
            button.classList.toggle('active', active);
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
                document.querySelectorAll('.payment-option')
                    .forEach(option => {
                        const radio = option.querySelector('input');
                        option.classList.toggle('active', radio.checked);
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

    customAmount.addEventListener('input', () => {
        customAmount.setCustomValidity('');
    });

    update();
</script>
</body>
</html>
 </x-app-layout>

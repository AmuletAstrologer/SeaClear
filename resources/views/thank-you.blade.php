<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Thank You | CleanSea</title>


    <style>
        :root {
            --navy: #01283C;
            --cyan: #01CBE1;
            --light-blue: #B3C3CB;
            --text: #26343B;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--white);
            color: var(--navy);
            font-family: Arial, Helvetica, sans-serif;
        }

        .thank-you-page {
            width: min(100% - 64px, 1120px);
            margin: 0 auto;
            padding: 76px 0 90px;
        }

        .thank-you-heading {
            max-width: 900px;
            margin-bottom: 48px;
        }

        .thank-you-heading h1 {
            margin: 0 0 18px;
            font-size: clamp(36px, 4vw, 58px);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -1.5px;
            text-transform: uppercase;
        }

        .thank-you-heading p {
            margin: 0;
            color: var(--text);
            font-size: 22px;
            line-height: 1.6;
        }

        .thank-you-links {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .thank-you-card {
            display: block;
            padding: 30px 34px;
            background: var(--navy);
            border: none;
            color: var(--white);
            text-decoration: none;
            transition: background 180ms ease, transform 180ms ease;
        }

        .thank-you-card:first-child {
            border: none;
            padding: 30px 34px;
        }

        .thank-you-card:hover,
        .thank-you-card:focus-visible {
            background: #01374F;
            transform: translateY(-2px);
            outline: none;
            box-shadow: none;
        }

        .thank-you-card h2 {
            margin: 0 0 10px;
            font-size: 25px;
            line-height: 1.3;
            font-weight: 700;
        }

        .thank-you-card:first-child h2 {
            color: var(--cyan);
        }

        .thank-you-card p {
            margin: 0;
            color: #F3F7F8;
            font-size: 18px;
            line-height: 1.5;
        }

        @media (min-width: 1000px) {
            .thank-you-page {
                padding-top: 100px;
            }

            .thank-you-heading {
                margin-bottom: 54px;
            }

            .thank-you-links {
                gap: 22px;
            }

            .thank-you-card {
                padding: 32px 38px;
            }

            .thank-you-card:first-child {
                padding: 32px 38px;
            }
        }

        @media (max-width: 600px) {
            .thank-you-page {
                width: calc(100% - 36px);
                padding: 42px 0;
            }

            .thank-you-heading h1 {
                font-size: 34px;
                letter-spacing: -0.8px;
            }

            .thank-you-heading p {
                font-size: 17px;
            }

            .thank-you-card {
                padding: 24px;
            }

            .thank-you-card h2 {
                font-size: 21px;
            }

            .thank-you-card p {
                font-size: 16px;
            }
        }
    </style>

</head>

<body>
<main class="thank-you-page">
    <header class="thank-you-heading">
        <h1>
            Thank you for<br>
            making a difference.
        </h1>

        <p>
            We've received your donation.<br>
            Together, we're creating a cleaner ocean.
        </p>
    </header>

    <section class="thank-you-links" aria-label="Next steps">
        <a class="thank-you-card" href="{{ url('/blabla') }}">
            <h2>Your Impact</h2>
            <p>View your impact.</p>
        </a>

        <a class="thank-you-card" href="{{ url('/receipts') }}">
            <h2>Receipts</h2>
            <p>View your donation receipt.</p>
        </a>

        <a class="thank-you-card" href="{{ url('/home') }}">
            <h2>Home</h2>
            <p>Back to the ocean cleanup mission.</p>
        </a>
    </section>
</main>
</body>
</html>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Home</title>
</head>
<body>
@include('components.navigation')

{{--    introduction   --}}

<header>
    <h1 class="hbig hprimary">Join our cause</h1>
    <p>We rid our waters of plastic to create a cleaner world.</p>

    <div>
        <button type="submit" class="btn-medium">Donate</button>
        <button type="submit" class="btn-medium">Past Projects</button>
    </div>
</header>
<main>

    {{--    statistics   --}}

    <section>

        <x-box>
            <h2 class="text-red-600">65M</h2>
            <p>KG trash removed</p>
        </x-box>

        <div>
            <h2>1M</h2>
            <p>donations worldwide</p>
        </div>

        <div>
            <h2>2.5 - 3%</h2>
            <p>of waters cleaned</p>
        </div>

    </section>

    {{--    information   --}}

    <section>
        <div>
            <h3>A worldwide problem</h3>
            <p>Trillions of pieces of plastic pollute our oceans today, and the problem is worsening. This plastic has a
                devastating impact on marine wildlife and ecosystems. </p>

            <p>Plastics can persist for many decades, continuously degrading into microplastics. These can be ingested
                by
                wildlife and later enter the human food chain. </p>
        </div>

        <img src="" alt="">
    </section>

    {{--    interactable   --}}

    <section>
        <h4>The latest news</h4>
        <button type="submit" class="btn-medium">Read</button>
    </section>


</main>
</body>
</html>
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
<body>

<main>

    <article class="flex flex-col justify-items-center">
        <section>
            <h1 class="hbig primary-text">My total impact</h1>
            <p class="p-regular primary-text">With your €{VALUE} we have managed to accomplish the following:</p>
        </section>

        <section class="card-sm card-primary">
            <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png" alt="placeholder">
            <div>
                <h2 class="hmedium secondary-text">{VALUE}</h2>
                <p class="p-regular">bottles out of the sea</p>
            </div>
        </section>

        <section class="card-sm card-primary">
            <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png" alt="placeholder">
            <div>
                <h3 class="hmedium secondary-text">{VALUE}</h3>
                <p class="p-regular">animal lives saved</p>
            </div>
        </section>

        <section class="card-sm card-primary">
            <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png" alt="placeholder">
            <div>
                <h4 class="hmedium secondary-text">{VALUE}</h4>
                <p class="p-regular">is your biggest impact area</p>
            </div>
        </section>

        <section class="card-sm card-primary">
            <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png" alt="placeholder">
            <div>
                <h5 class="hmedium secondary-text">{VALUE}</h5>
                <p class="p-regular">how many people have seen your impact</p>
            </div>
        </section>

        <button type="submit" class="btn-big btn-style1">Share</button>
    </article>

</main>

</body>
</html>
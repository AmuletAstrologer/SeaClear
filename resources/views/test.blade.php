<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>test page</title>
</head>
<body>


<button type="submit" class="btn-medium btn-style2">button 1</button>
<button type="submit" class="btn-medium btn-style2-selected">button 2</button>

<button type="submit" class="btn-big btn-style2">button 1</button>
<button type="submit" class="btn-big btn-style2-selected">button 2</button>

<button type="submit" class="btn-small btn-style1">button 4</button>
<button type="submit" class="btn-medium btn-style1">button 3</button>
<button type="submit" class="btn-big btn-style1">button 5</button>

<h1 class="hextrabig primary-text">heading 1</h1>
<h2 class="hbig primary-text">heading 2</h2>
<h3 class="hsmall secondary-text">heading 3</h3>
<h4 class="hextrasmall secondary-text">heading 4</h4>
<h5 class="hmedium primary-text">heading 5</h5>
<h6 class="hmedium primary-text">heading 6</h6>

<p class="p-regular secondary-text">paragraph regular</p>
<p class="p-big secondary-text">paragraph version 2</p>

<section class="card-sm card-primary">
    <div>
        <h1 class="hmedium white-text">A worldwide problem</h1>
        <p class="p-regular">Trillions of pieces of plastic pollute our oceans today, and the problem is
            worsening. This
            plastic has a devastating impact on marine wildlife and ecosystems. </p>
    </div>

    <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png" alt="placeholder">
</section>

<section class="card-me-hover card-primary" data-direction='flex-start'>
    <div>
        <h1 class="hmedium secondary-text">A worldwide problem</h1>
        <p class="p-regular">Trillions of pieces of plastic pollute our oceans today, and the problem is
            worsening. This
            plastic has a devastating impact on marine wildlife and ecosystems. </p>
    </div>

    <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png"
         alt="placeholder">
</section>

<section class="card-lg card-primary">
    <div>
        <h1 class="hmedium secondary-text">A worldwide problem</h1>
        <p class="p-regular">Trillions of pieces of plastic pollute our oceans today, and the problem is
            worsening. This
            plastic has a devastating impact on marine wildlife and ecosystems. </p>
    </div>

    <img src="https://file.garden/aCHSjVU4PCQNDvKI/Placeholder_view_vector.svg.png" alt="placeholder">
</section>

{{--button+modal--}}
<div x-data="{ open: false }" @click.outside="open = false"
     @keydown.escape.window="open = false"
     class="relative inline-block">
    <button type="button" class="question-btn m-1"
            @click="open = !open"
            :aria-expanded="open"
            aria-controls="question-help">?
    </button>

    <div id="question-help" x-show="open" role="dialog"
         aria-labelledby="question-help-title"
         class="absolute left-full top-0 z-10 ml-2">
        <div class="card-sm card-utilities m-0 mb-2 max-w-none w-80">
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
</body>
</html>
<?php

it('renders the story 48 box and public navigation on the home page', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSeeHtml('<div class="box">')
        ->assertSeeText('65M')
        ->assertSeeHtml('href="'.route('about').'"');
});

it('renders the about page and login navigation for guests', function () {
    $response = $this->get(route('about'));

    $response->assertOk()
        ->assertSeeText('OUR MISSION')
        ->assertSeeHtml('href="'.route('login').'"');
});

it('renders a placeholder for unfinished navigation pages', function (string $route, string $title) {
    $response = $this->get(route($route));

    $response->assertOk()
        ->assertSeeText($title)
        ->assertSeeText('This page is not available yet.');
})->with([
    ['impact', 'Impact'],
    ['projects', 'Projects'],
    ['donation', 'Donation'],
    ['receipts', 'Receipts'],
]);

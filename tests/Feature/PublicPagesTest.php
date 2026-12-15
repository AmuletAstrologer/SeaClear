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

it('renders the public donation form for guests', function () {
    $this->get(route('donate.create'))
        ->assertOk()
        ->assertSeeText('Continue to register or sign in')
        ->assertSeeHtml('action="'.route('donate.store').'"');
});

it('associates labels with every project form control', function () {
    $response = $this->get(route('project'));

    $response->assertOk();

    foreach (['title', 'location', 'country', 'year', 'status', 'description', 'result', 'latitude', 'longitude'] as $field) {
        foreach (['add', 'edit'] as $form) {
            $id = "{$form}-project-{$field}";

            $response->assertSeeHtml('for="'.$id.'"')
                ->assertSeeHtml('id="'.$id.'"');
        }
    }
});

it('renders a placeholder for unfinished navigation pages', function (string $route, string $title) {
    $response = $this->get(route($route));

    $response->assertOk()
        ->assertSeeText($title)
        ->assertSeeText('This page is not available yet.');
})->with([
    ['impact', 'Impact'],
    ['projects', 'Projects'],
    ['receipts', 'Receipts'],
]);

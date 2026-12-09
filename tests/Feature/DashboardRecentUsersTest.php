<?php

use App\Models\User;

test('admins see the five most recently created users on the dashboard', function () {
    $admin = User::factory()->create([
        'created_at' => now()->subDays(10),
    ]);
    $admin->forceFill(['role' => 'admin'])->save();

    foreach (range(1, 6) as $number) {
        User::factory()->create([
            'name' => "Recent User {$number}",
            'created_at' => now()->subDays(7 - $number),
        ]);
    }

    $response = $this->actingAs($admin)->get(route('dashboard'));

    $response->assertOk()
        ->assertSeeInOrder([
            'Recent User 6',
            'Recent User 5',
            'Recent User 4',
            'Recent User 3',
            'Recent User 2',
        ])
        ->assertDontSee('Recent User 1');
});

test('admins can make a user support', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $target = User::factory()->create();

    $response = $this->actingAs($admin)
        ->post(route('dashboard.makesupport', ['user' => $target]));

    $response->assertRedirect(route('dashboard.users'));
    expect($target->refresh()->role)->toBe('support');
});

test('admins can view a user details page', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $target = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => 'support',
    ]);

    $response = $this->actingAs($admin)
        ->get(route('dashboard.userdetails', ['user' => $target]));

    $response->assertOk()
        ->assertSee('Test User')
        ->assertSee('test@example.com')
        ->assertSee('Account information')
        ->assertSee('Recent donations');
});

test('users can view their own dashboard profile details', function () {
    $user = User::factory()->create([
        'name' => 'My Profile',
        'email' => 'my-profile@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get(route('dashboard.showowndetails'));

    $response->assertOk()
        ->assertSee('My Profile')
        ->assertSee('my-profile@example.com')
        ->assertSee('Account information')
        ->assertSee('Donations')
        ->assertDontSee('Users');
});

test('users see only overview, donations, and profile on their dashboard', function () {
    $user = User::factory()->create([
        'name' => 'Dashboard User',
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('userdashboard'));

    $this->get(route('userdashboard'))
        ->assertOk()
        ->assertSee('Welcome, Dashboard User!')
        ->assertSee('Overview')
        ->assertSee('Donations')
        ->assertSee('Profile')
        ->assertSee('Make a donation')
        ->assertDontSee('Users');
});

test('users cannot access staff user management', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard.users'))
        ->assertForbidden();
});

test('users can update their own dashboard profile details', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)
        ->patch(route('dashboard.ownuseredithandler'), [
            'name' => 'Updated Profile',
            'email' => 'updated-profile@example.com',
        ]);

    $response->assertRedirect(route('dashboard.showowndetails'))
        ->assertSessionHasNoErrors();

    expect($user->refresh()->name)->toBe('Updated Profile')
        ->and($user->email)->toBe('updated-profile@example.com')
        ->and($user->email_verified_at)->toBeNull();
});

test('dashboard profile updates reject an invalid email', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('dashboard.showowndetails'))
        ->patch(route('dashboard.ownuseredithandler'), [
            'name' => 'Updated Profile',
            'email' => 'not-an-email',
        ]);

    $response->assertRedirect(route('dashboard.showowndetails'))
        ->assertSessionHasErrors('email');

    expect($user->refresh()->name)->not->toBe('Updated Profile');
});

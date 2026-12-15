<?php

use App\Models\Donation;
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
        ->assertDontSee('href="'.route('impact').'"', false)
        ->assertSeeInOrder([
            'border-[#01283C] bg-[#01CBE1] text-[#012B3C] mt-1 mb-1',
            route('dashboard'),
        ], false)
        ->assertSeeInOrder([
            'Recent User 6',
            'Recent User 5',
            'Recent User 4',
            'Recent User 3',
            'Recent User 2',
        ])
        ->assertDontSee('Recent User 1');
});

test('admin and support dashboards share the staff navigation without impact', function () {
    foreach (['admin', 'support'] as $role) {
        $staff = User::factory()->create();
        $staff->forceFill(['role' => $role])->save();

        $this->actingAs($staff)
            ->get(route('supportdashboard'))
            ->assertOk()
            ->assertDontSee('href="'.route('impact').'"', false)
            ->assertSeeInOrder([
                'border-[#01283C] bg-[#01CBE1] text-[#012B3C] mt-1 mb-1',
                route('dashboard'),
            ], false);
    }
});

test('the support dashboard requires authentication', function () {
    $this->get(route('supportdashboard'))
        ->assertRedirect(route('login'));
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

test('admins see clear user actions with view first and delete last', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $target = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('dashboard.users'))
        ->assertOk()
        ->assertSeeInOrder([
            'View',
            'Make support',
            'Delete',
        ])
        ->assertSee('bg-green-50 px-3 py-1.5 text-sm font-medium text-green-900', false)
        ->assertSee('bg-red-50 px-3 py-1.5 text-sm font-medium text-red-900', false);
});

test('admins can change a user role from the details page', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $target = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('dashboard.useredithandler', ['user' => $target]), [
            'name' => $target->name,
            'email' => $target->email,
            'role' => 'support',
        ])
        ->assertRedirect(route('dashboard.users'));

    expect($target->refresh()->role)->toBe('support');
});

test('support staff cannot change a user role from the details page', function () {
    $support = User::factory()->create();
    $support->forceFill(['role' => 'support'])->save();
    $target = User::factory()->create();

    $this->actingAs($support)
        ->patch(route('dashboard.useredithandler', ['user' => $target]), [
            'name' => 'Updated by Support',
            'email' => $target->email,
            'role' => 'admin',
        ])
        ->assertRedirect(route('dashboard.users'));

    expect($target->refresh()->role)->toBe('user')
        ->and($target->name)->toBe('Updated by Support');
});

test('support staff cannot use the make-support action', function () {
    $support = User::factory()->create();
    $support->forceFill(['role' => 'support'])->save();
    $target = User::factory()->create();

    $this->actingAs($support)
        ->post(route('dashboard.makesupport', ['user' => $target]))
        ->assertForbidden();

    expect($target->refresh()->role)->toBe('user');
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
        ->assertDontSee('Recent donations')
        ->assertSee('dashboard-panel flex min-h-0 flex-1 flex-col rounded-xl p-6', false)
        ->assertSee('form class="mt-6 flex w-full flex-col gap-5"', false)
        ->assertDontSee('lg:grid-cols-[2fr_1fr]', false)
        ->assertSeeInOrder([
            'border-[#01283C] bg-[#01CBE1] text-[#012B3C] mt-1 mb-1',
            route('dashboard.users'),
        ], false);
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
        ->assertSee('dashboard-panel flex min-h-0 flex-1 flex-col rounded-xl p-6', false)
        ->assertSee('form class="mt-6 flex w-full flex-col gap-5"', false)
        ->assertDontSee('lg:grid-cols-[2fr_1fr]', false)
        ->assertSeeInOrder([
            'border-[#01283C] bg-[#01CBE1] text-[#012B3C] mt-1 mb-1',
            route('dashboard.showowndetails'),
        ], false)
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
        ->assertSeeInOrder([
            'border-[#01283C] bg-[#01CBE1] text-[#012B3C] mt-1 mb-1',
            route('userdashboard'),
        ], false)
        ->assertSee('Overview')
        ->assertSee('Donations')
        ->assertSee('Profile')
        ->assertSee(route('userdashboard.donations'))
        ->assertSee('No donations yet.')
        ->assertDontSee('Users');
});

test('users see all impact metrics in a responsive card layout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('impact'))
        ->assertOk()
        ->assertSee('grid min-h-0 flex-1 grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4', false)
        ->assertSee('min-h-80', false)
        ->assertSee('My total impact')
        ->assertSee('bottles out of the sea')
        ->assertSee('animal lives saved')
        ->assertSee('Sweden')
        ->assertSee('is your biggest impact area')
        ->assertSee('how many people have seen your impact')
        ->assertSee('This is the help text.')
        ->assertSee('impact-share-button', false)
        ->assertSee('Share')
        ->assertDontSee('file.garden');
});

test('users see their bottle impact on the overview', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Donation::query()->create([
        'user_id' => $user->id,
        'amount' => 10,
        'currency' => 'EUR',
        'amount_eur' => 10,
        'monthly' => false,
    ]);

    Donation::query()->create([
        'user_id' => $otherUser->id,
        'amount' => 100,
        'currency' => 'EUR',
        'amount_eur' => 100,
        'monthly' => false,
    ]);

    $this->actingAs($user)
        ->get(route('userdashboard'))
        ->assertOk()
        ->assertSee('Your impact')
        ->assertSee('530')
        ->assertSee('bottles out of the sea')
        ->assertSee('href="'.route('impact').'"', false);
});

test('users see their total and five most recent donations only', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    foreach (range(1, 6) as $number) {
        Donation::query()->create([
            'user_id' => $user->id,
            'amount' => $number * 10,
            'currency' => 'EUR',
            'monthly' => $number % 2 === 0,
        ])->forceFill([
            'created_at' => now()->subMinutes(7 - $number),
        ])->save();
    }

    Donation::query()->create([
        'user_id' => $otherUser->id,
        'amount' => 999,
        'currency' => 'USD',
        'monthly' => false,
    ]);

    $this->actingAs($user)
        ->get(route('userdashboard'))
        ->assertOk()
        ->assertSee('Total donations')
        ->assertSee('>6</span>', false)
        ->assertSee('EUR 60')
        ->assertSee('EUR 20')
        ->assertDontSee('EUR 10')
        ->assertDontSee('USD 999')
        ->assertSee('Monthly')
        ->assertSee('One time');
});

test('users can view all and only their donations', function () {
    $user = User::factory()->create(['name' => 'My Donation Name']);
    $otherUser = User::factory()->create(['name' => 'Someone Else']);

    Donation::query()->create([
        'user_id' => $user->id,
        'amount' => 35,
        'currency' => 'EUR',
        'monthly' => true,
    ]);

    Donation::query()->create([
        'user_id' => $user->id,
        'amount' => 15,
        'currency' => 'USD',
        'monthly' => false,
    ]);

    Donation::query()->create([
        'user_id' => $otherUser->id,
        'amount' => 999,
        'currency' => 'USD',
        'monthly' => false,
    ]);

    $this->actingAs($user)
        ->get(route('userdashboard.donations'))
        ->assertOk()
        ->assertSee('2 donation(s)')
        ->assertSee('My Donation Name')
        ->assertSee('EUR 35')
        ->assertSee('USD 15')
        ->assertSee('Yes')
        ->assertSee('No')
        ->assertDontSee('Someone Else')
        ->assertDontSee('USD 999');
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

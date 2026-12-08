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

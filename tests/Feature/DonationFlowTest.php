<?php

use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

function donationForm(array $overrides = []): array
{
    return array_replace([
        'submission_id' => (string) Str::uuid(),
        'frequency' => 'one_time',
        'amount' => '25.50',
        'currency' => 'EUR',
        'region' => 'north_america',
        'payment_method' => 'credit_card',
    ], $overrides);
}

test('the donation form prefills the signed-in account and includes the amount controls', function () {
    $user = User::factory()->create(['name' => 'SeaClear Donor', 'email' => 'donor@example.com']);

    $this->actingAs($user)->get(route('donate.create'))
        ->assertOk()
        ->assertSeeHtml('value="SeaClear Donor"')
        ->assertSeeHtml('value="donor@example.com"')
        ->assertSeeHtml('name="submission_id"')
        ->assertSeeHtml('name="amount"')
        ->assertSee('amountInput.addEventListener');
});

test('a submitted donation stores the selected fields using the signed-in account', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $details = donationForm([
        'user_id' => $otherUser->id,
        'name' => $otherUser->name,
        'email' => $otherUser->email,
        'amount_eur' => 999,
        'next_monthly_amount' => 999,
    ]);

    $this->actingAs($user)->post(route('donate.store'), $details)
        ->assertRedirect(route('donate.thank-you'));

    $this->assertDatabaseHas('donations', [
        'user_id' => $user->id,
        'submission_id' => $details['submission_id'],
        'amount' => '25.50',
        'amount_eur' => '25.50',
        'currency' => 'EUR',
        'monthly' => false,
        'region' => 'north_america',
        'payment_method' => 'credit_card',
        'next_monthly_amount' => null,
        'next_charge_at' => null,
    ]);
    $this->assertDatabaseCount('users', 2);
    $this->assertDatabaseMissing('donations', ['user_id' => $otherUser->id]);

    $this->get(route('donate.thank-you'))->assertOk()->assertSeeText('EUR 25.50');
    $this->get(route('donate.thank-you'))->assertOk();

    $this->get(route('userdashboard'))
        ->assertOk()
        ->assertSeeText('EUR 25.50');

    $this->get(route('userdashboard.donations'))
        ->assertOk()
        ->assertSeeText('EUR 25.50')
        ->assertSeeText('North America')
        ->assertSeeText('Credit card');
    $this->assertDatabaseCount('donations', 1);
});

test('a submission key deduplicates retries but allows an intentional second donation', function () {
    $user = User::factory()->create();
    $details = donationForm(['currency' => 'USD']);

    $this->actingAs($user)->post(route('donate.store'), $details)->assertRedirect(route('donate.thank-you'));
    $this->post(route('donate.store'), [...$details, 'amount' => '99.00'])
        ->assertRedirect(route('donate.thank-you'));

    $this->assertDatabaseCount('donations', 1);
    $this->assertDatabaseHas('donations', ['amount' => '25.50', 'currency' => 'USD', 'amount_eur' => null]);

    $this->actingAs(User::factory()->create())->post(route('donate.store'), $details)->assertNotFound();
    $this->assertDatabaseCount('donations', 1);

    $this->actingAs($user)->post(route('donate.store'), donationForm())->assertRedirect(route('donate.thank-you'));
    $this->assertDatabaseCount('donations', 2);
});

test('a user can view the payment details of their own donation', function () {
    $user = User::factory()->create();
    $donation = $user->donations()->create([
        'amount' => 25.50,
        'currency' => 'EUR',
        'amount_eur' => 25.50,
        'monthly' => true,
        'region' => 'north_america',
        'payment_method' => 'credit_card',
        'next_monthly_amount' => 30,
        'next_charge_at' => '2027-01-15 12:00:00',
    ]);

    $this->actingAs($user)
        ->get(route('userdashboard.donations'))
        ->assertOk()
        ->assertSeeText('Destination')
        ->assertSeeText('View')
        ->assertSeeHtml('href="'.route('userdashboard.donations.show', $donation).'"');

    $this->get(route('userdashboard.donations.show', $donation))
        ->assertOk()
        ->assertSeeText('Donation details')
        ->assertSeeText('EUR 25.50')
        ->assertSeeText('Monthly')
        ->assertSeeText('North America')
        ->assertSeeText('Credit card')
        ->assertSeeText($user->name)
        ->assertSeeText($user->email)
        ->assertSeeText('EUR 30.00')
        ->assertSeeText('Jan 15, 2027')
        ->assertSeeText('Save receipt as PDF')
        ->assertSeeHtml('href="'.route('userdashboard.donations').'"');
});

test('admins and support can view any donation and its receipt', function () {
    $donor = User::factory()->create([
        'name' => 'SeaClear Donor',
        'email' => 'donor@example.com',
    ]);
    $donation = $donor->donations()->create([
        'amount' => 25.50,
        'currency' => 'EUR',
        'monthly' => true,
        'region' => 'north_america',
        'payment_method' => 'credit_card',
        'next_monthly_amount' => 30,
        'next_charge_at' => '2027-01-15 12:00:00',
    ]);

    foreach (['admin', 'support'] as $role) {
        $staff = User::factory()->create();
        $staff->forceFill(['role' => $role])->save();

        $this->actingAs($staff)
            ->get(route('dashboard.donations'))
            ->assertOk()
            ->assertSeeText('Destination')
            ->assertSeeText('North America')
            ->assertSeeText('View')
            ->assertSeeHtml('href="'.route('dashboard.donations.show', $donation).'"');

        $this->get(route('dashboard.donations.show', $donation))
            ->assertOk()
            ->assertSeeText('Donation details')
            ->assertSeeText('SeaClear Donor')
            ->assertSeeText('donor@example.com')
            ->assertSeeText('North America')
            ->assertSeeText('Save receipt as PDF')
            ->assertSeeHtml('value="SeaClear Donor"')
            ->assertSeeHtml('value="donor@example.com"')
            ->assertSeeHtml('href="'.route('dashboard.donations').'"');
    }
});

test('regular users cannot view staff donation details', function () {
    $donation = User::factory()->create()->donations()->create([
        'amount' => 25,
        'currency' => 'EUR',
        'monthly' => false,
    ]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard.donations.show', $donation))
        ->assertForbidden();
});

test('guests are redirected to sign in before viewing donation details', function () {
    $user = User::factory()->create();
    $donation = $user->donations()->create([
        'amount' => 25,
        'currency' => 'EUR',
        'monthly' => false,
    ]);

    $this->get(route('userdashboard.donations.show', $donation))
        ->assertRedirect(route('login'));
});

test('a user cannot view another users donation details', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $donation = $owner->donations()->create([
        'amount' => 25,
        'currency' => 'EUR',
        'monthly' => false,
    ]);

    $this->actingAs($otherUser)
        ->get(route('userdashboard.donations.show', $donation))
        ->assertNotFound();
});

test('a guest can confirm the pending donation after registering through the existing flow', function () {
    $details = donationForm([
        'frequency' => 'monthly',
        'name' => 'New SeaClear Donor',
        'email' => 'New-Donor@example.com',
    ]);

    $this->post(route('donate.store'), $details)->assertRedirect(route('register'));
    $this->assertDatabaseCount('donations', 0);
    $this->assertDatabaseCount('users', 0);
    $this->get(route('register'))
        ->assertOk()
        ->assertSeeHtml('value="New SeaClear Donor"')
        ->assertSeeHtml('value="new-donor@example.com"');

    $registration = [
        'name' => 'New SeaClear Donor',
        'email' => 'new-donor@example.com',
        'password' => 'test-password',
        'password_confirmation' => 'test-password',
    ];

    $this->post(route('register'), $registration)->assertSessionHasErrors('country');
    $this->post(route('register'), [...$registration, 'country' => 'NL'])
        ->assertRedirect(route('donate.create'));
    $this->assertAuthenticated();
    $this->assertDatabaseCount('donations', 0);

    $this->get(route('donate.create'))
        ->assertOk()
        ->assertSeeText('Review your donation details')
        ->assertSeeHtml('value="'.$details['submission_id'].'"')
        ->assertSeeHtml('value="25.50"')
        ->assertSeeHtml('value="monthly" checked')
        ->assertSeeHtml('value="north_america" selected')
        ->assertSeeHtml('value="credit_card"');

    $this->post(route('donate.store'), $details)
        ->assertRedirect(route('donate.thank-you'))
        ->assertSessionMissing('pending_donation');

    $this->assertDatabaseHas('donations', [
        'user_id' => User::sole()->id,
        'monthly' => true,
        'payment_method' => 'credit_card',
        'region' => 'north_america',
    ]);
    $this->assertDatabaseCount('users', 1);
});

test('an existing user can sign in to confirm a pending one-time donation', function () {
    $user = User::factory()->create();
    $details = donationForm(['name' => $user->name, 'email' => $user->email]);

    $this->post(route('donate.store'), $details)->assertRedirect(route('register'));
    $this->get(route('donate.thank-you'))->assertRedirect(route('donate.create'));

    $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('donate.create'));

    $this->get(route('donate.create'))->assertOk()->assertSeeText('Review your donation details');
    $this->assertDatabaseCount('donations', 0);

    $this->post(route('donate.store'), $details)->assertRedirect(route('donate.thank-you'));
    $this->assertDatabaseHas('donations', ['user_id' => $user->id, 'monthly' => false]);
    $this->assertDatabaseCount('users', 1);
});

test('invalid donation fields are rejected before anything is written', function () {
    $form = donationForm([
        'submission_id' => 'invalid',
        'frequency' => 'weekly',
        'amount' => '1.001',
        'currency' => 'CAD',
        'region' => 'unsupported',
        'payment_method' => 'unsupported',
        'name' => '',
        'email' => 'invalid',
    ]);

    $this->from(route('donate.create'))->post(route('donate.store'), $form)
        ->assertRedirect(route('donate.create'))
        ->assertSessionHasErrors(['submission_id', 'frequency', 'amount', 'currency', 'region', 'payment_method', 'name', 'email'])
        ->assertSessionMissing('pending_donation');

    $this->assertDatabaseCount('donations', 0);
    $this->assertDatabaseCount('users', 0);
});

test('changing a monthly donation updates only future simulated renewals', function () {
    $this->travelTo(Carbon::parse('2027-01-31 13:15:00'));
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('donate.store'), donationForm(['frequency' => 'monthly']))
        ->assertRedirect(route('donate.thank-you'));

    $plan = $user->donations()->sole();
    expect($plan->next_charge_at->toDateString())->toBe('2027-02-28');

    $this->get(route('userdashboard.donations'))
        ->assertOk()
        ->assertSee(route('userdashboard.donations.update', $plan));
    $this->get(route('userdashboard.donations.show', $plan))
        ->assertOk()
        ->assertSeeText('Next payment amount')
        ->assertSeeText('Update amount')
        ->assertSeeText('Stop monthly donation');

    $this->travelTo(Carbon::parse('2027-02-27 12:00:00'));
    $this->artisan('donations:simulate-monthly')->assertSuccessful();
    $this->assertDatabaseCount('donations', 1);

    $historicalFields = $plan->only(['amount', 'amount_eur', 'currency', 'monthly', 'region', 'payment_method', 'created_at', 'updated_at']);

    $this->patch(route('userdashboard.donations.update', $plan), ['amount' => '42.75', 'currency' => 'USD'])
        ->assertRedirect(route('userdashboard.donations.show', $plan))
        ->assertSessionHasNoErrors();

    $this->get(route('userdashboard.donations.show', $plan))
        ->assertSeeText('Monthly donation updated.')
        ->assertSeeHtml('value="42.75"')
        ->assertSeeText('EUR 25.50');

    expect($plan->refresh()->only(array_keys($historicalFields)))->toEqual($historicalFields);

    $this->travelTo(Carbon::parse('2027-02-28 01:00:00'));
    $this->artisan('donations:simulate-monthly')->assertSuccessful();
    $this->artisan('donations:simulate-monthly')->assertSuccessful();

    $this->assertDatabaseCount('donations', 2);
    $this->assertDatabaseHas('donations', [
        'user_id' => $user->id,
        'recurring_donation_id' => $plan->id,
        'next_charge_at' => null,
        'amount' => '42.75',
        'amount_eur' => '42.75',
        'currency' => 'EUR',
        'monthly' => true,
        'region' => 'north_america',
        'payment_method' => 'credit_card',
    ]);

    expect($plan->refresh()->next_charge_at->toDateString())->toBe('2027-03-31')
        ->and($plan->only(array_keys($historicalFields)))->toEqual($historicalFields);

    $renewal = $user->donations()->where('recurring_donation_id', $plan->id)->sole();
    $this->patch(route('userdashboard.donations.update', $renewal), ['amount' => 100])->assertNotFound();
});

test('a monthly amount change requires ownership and a valid amount, and cannot edit a one-time donation', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $plan = $owner->donations()->create([
        'amount' => 20,
        'monthly' => true,
        'next_charge_at' => now()->addMonth(),
    ]);
    $oneTime = $owner->donations()->create(['amount' => 20]);
    $path = route('userdashboard.donations.update', $plan);

    $this->patch($path, ['amount' => 30])->assertRedirect(route('login'));
    $this->actingAs($otherUser)->patch($path, ['amount' => 30])->assertNotFound();
    $this->delete(route('userdashboard.donations.cancel', $plan))->assertNotFound();
    $this->get(route('userdashboard.donations'))->assertOk()->assertDontSee($path);

    $this->actingAs($owner)->from(route('userdashboard.donations'))
        ->patch($path, ['amount' => '100000.01'])
        ->assertRedirect(route('userdashboard.donations'))
        ->assertSessionHasErrorsIn('monthlyDonation', 'amount');

    $this->patch(route('userdashboard.donations.update', $oneTime), ['amount' => 30])->assertNotFound();

    expect($plan->refresh()->next_monthly_amount)->toBeNull()
        ->and($oneTime->refresh()->amount)->toBe('20.00');
});

test('admins and support can update the next monthly donation amount', function () {
    $donor = User::factory()->create();

    foreach (['admin', 'support'] as $role) {
        $staff = User::factory()->create();
        $staff->forceFill(['role' => $role])->save();
        $plan = $donor->donations()->create([
            'amount' => 20,
            'monthly' => true,
            'next_charge_at' => now()->addMonth(),
        ]);

        $staffDonationDetails = $this->actingAs($staff)
            ->get(route('dashboard.donations.show', $plan))
            ->assertOk()
            ->assertSeeText('Update amount');
        if ($role === 'admin') {
            $staffDonationDetails->assertSeeText('Stop monthly donation');
        } else {
            $staffDonationDetails->assertDontSeeText('Stop monthly donation');
        }
        $this->patch(route('dashboard.donations.update', $plan), ['amount' => '42.75'])
            ->assertRedirect(route('dashboard.donations.show', $plan))
            ->assertSessionHasNoErrors();

        expect($plan->refresh()->next_monthly_amount)->toBe('42.75');
        $this->get(route('dashboard.donations.show', $plan))
            ->assertOk()
            ->assertSeeHtml('value="42.75"')
            ->assertSeeText('Monthly donation updated.');
    }
});

test('users, admins, and support can stop monthly donations', function () {
    $owner = User::factory()->create();
    $plan = $owner->donations()->create([
        'amount' => 20,
        'monthly' => true,
        'next_monthly_amount' => 35,
        'next_charge_at' => now()->addMonth(),
    ]);

    $this->actingAs($owner)
        ->get(route('userdashboard.donations.show', $plan))
        ->assertOk()
        ->assertSeeText('Stop monthly donation');

    $this->delete(route('userdashboard.donations.cancel', $plan))
        ->assertRedirect(route('userdashboard.donations.show', $plan));

    expect($plan->refresh()->monthly)->toBeTrue()
        ->and($plan->next_charge_at)->toBeNull()
        ->and($plan->next_monthly_amount)->toBeNull();
    $this->get(route('userdashboard.donations.show', $plan))
        ->assertOk()
        ->assertSeeText('Monthly (stopped)')
        ->assertDontSeeText('Stop monthly donation');

    $donationCount = Donation::count();
    $this->travelTo(now()->addYear());
    $this->artisan('donations:simulate-monthly')->assertSuccessful();
    $this->assertDatabaseCount('donations', $donationCount);

    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $adminPlan = $owner->donations()->create([
        'amount' => 20,
        'monthly' => true,
        'next_charge_at' => now()->addMonth(),
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard.donations.show', $adminPlan))
        ->assertOk()
        ->assertSeeText('Stop monthly donation');
    $this->delete(route('dashboard.donations.cancel', $adminPlan))
        ->assertRedirect(route('dashboard.donations.show', $adminPlan));
    expect($adminPlan->refresh()->next_charge_at)->toBeNull();

    $support = User::factory()->create();
    $support->forceFill(['role' => 'support'])->save();
    $supportPlan = $owner->donations()->create([
        'amount' => 20,
        'monthly' => true,
        'next_charge_at' => now()->addMonth(),
    ]);

    $this->actingAs($support)
        ->get(route('dashboard.donations.show', $supportPlan))
        ->assertOk()
        ->assertSeeText('Stop monthly donation')
        ->assertSeeText('Update amount');
    $this->delete(route('dashboard.donations.cancel', $supportPlan))
        ->assertRedirect(route('dashboard.donations.show', $supportPlan));
    expect($supportPlan->refresh()->next_charge_at)->toBeNull()
        ->and($supportPlan->next_monthly_amount)->toBeNull();
});

<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonateController extends Controller
{
    public function create(Request $request): View
    {
        $pendingDonation = $request->session()->get('pending_donation', []);
        $submissionId = $request->old('submission_id', $pendingDonation['submission_id'] ?? null);

        return view('donate', [
            'user' => $request->user(),
            'pendingDonation' => $pendingDonation,
            'submissionId' => is_string($submissionId) && Str::isUuid($submissionId)
                ? $submissionId
                : (string) Str::uuid(),
            'regions' => Donation::REGIONS,
            'paymentMethods' => Donation::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'frequency' => ['required', 'in:one_time,monthly'],
            'amount' => Donation::AMOUNT_RULES,
            'currency' => ['required', 'in:EUR,USD'],
            'region' => ['required', Rule::in(array_keys(Donation::REGIONS))],
            'payment_method' => ['required', Rule::in(array_keys(Donation::PAYMENT_METHODS))],
            'submission_id' => ['required', 'uuid'],
        ];

        if ($user === null) {
            $rules['name'] = ['required', 'string', 'max:255'];
            $rules['email'] = ['required', 'string', 'email', 'max:255'];
        }

        $validated = $request->validate($rules);
        $submissionId = Str::lower($validated['submission_id']);

        if ($user === null) {
            $request->session()->put('pending_donation', [
                ...$validated,
                'submission_id' => $submissionId,
                'email' => Str::lower($validated['email']),
            ]);
            $request->session()->put('url.intended', route('donate.create', absolute: false));

            return redirect()->route('register');
        }

        $monthly = $validated['frequency'] === 'monthly';
        $now = now();
        $donation = Donation::query()->createOrFirst(['submission_id' => $submissionId], [
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'amount_eur' => $validated['currency'] === 'EUR' ? $validated['amount'] : null,
            'monthly' => $monthly,
            'region' => $validated['region'],
            'payment_method' => $validated['payment_method'],
            'next_charge_at' => $monthly ? Donation::nextMonthlyDate($now, $now->day) : null,
        ]);

        abort_unless($donation->user_id === $user->id, 404);

        $request->session()->forget('pending_donation');
        $request->session()->put('completed_donation_id', $donation->id);

        return redirect()->route('donate.thank-you');
    }

    public function thankYou(Request $request): View|RedirectResponse
    {
        $donation = $request->user()?->donations()
            ->find($request->session()->get('completed_donation_id'));

        if ($donation === null) {
            return redirect()->route('donate.create');
        }

        return view('thank-you', compact('donation'));
    }
}

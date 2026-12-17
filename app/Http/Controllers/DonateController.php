<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\Project;

class DonateController extends Controller
{

    public function create(Request $request, ?Project $project = null): View
    {
        $pendingDonation = $request->session()->get('pending_donation', []);

        // If the visitor was redirected through registration,
        // retrieve the project from the pending donation.
        if ($project === null && !empty($pendingDonation['project_id'])) {
            $project = Project::find($pendingDonation['project_id']);
        }

        $submissionId = $request->old(
            'submission_id',
            $pendingDonation['submission_id'] ?? null
        );

        $region = $project
            ? $this->regionForCountry($project->country)
            : ($pendingDonation['region'] ?? 'where_needed');

        return view('donate', [
            'user' => $request->user(),
            'pendingDonation' => $pendingDonation,
            'submissionId' => is_string($submissionId) && Str::isUuid($submissionId)
                ? $submissionId
                : (string)Str::uuid(),
            'regions' => Donation::REGIONS,
            'paymentMethods' => Donation::PAYMENT_METHODS,
            'project' => $project,
            'selectedRegion' => $region,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'frequency' => ['required', 'in:one_time,monthly'],
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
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

        // Retrieve the selected project, if there is one.
        $project = !empty($validated['project_id'])
            ? Project::findOrFail($validated['project_id'])
            : null;

        // Only projects that are still in progress can receive donations.
        if ($project !== null) {
            abort_unless($project->status === 'In Progress', 404);

            // Determine the region using the project's country.
            $validated['region'] = $this->regionForCountry($project->country);
        }

        if ($user === null) {
            $request->session()->put('pending_donation', [
                ...$validated,
                'project_id' => $project?->id,
                'submission_id' => $submissionId,
                'email' => Str::lower($validated['email']),
            ]);

            $request->session()->put('url.intended', route('donate.create', absolute: false));

            return redirect()->route('register');
        }

        $monthly = $validated['frequency'] === 'monthly';
        $now = now();

        $donation = Donation::query()->createOrFirst(
            ['submission_id' => $submissionId],
            [
                'user_id' => $user->id,
                'project_id' => $project?->id,
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'amount_eur' => $validated['currency'] === 'EUR'
                    ? $validated['amount']
                    : null,
                'monthly' => $monthly,
                'region' => $validated['region'],
                'payment_method' => $validated['payment_method'],
                'next_charge_at' => $monthly
                    ? Donation::nextMonthlyDate($now, $now->day)
                    : null,
            ]
        );

        abort_unless($donation->user_id === $user->id, 404);

        $request->session()->forget('pending_donation');
        $request->session()->put('completed_donation_id', $donation->id);

        return redirect()->route('impact');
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

    private function regionForCountry(?string $country): string
    {
        $country = strtolower(trim($country ?? ''));

        $regions = [
            'europe' => [
                'netherlands', 'belgium', 'germany', 'france', 'spain',
                'portugal', 'italy', 'united kingdom', 'ireland',
                'switzerland', 'austria', 'poland', 'sweden', 'norway',
                'denmark', 'finland', 'greece', 'ukraine', 'iceland'
            ],

            'north_america' => [
                'canada', 'united states', 'mexico', 'greenland',
                'cuba', 'jamaica', 'haiti', 'dominican republic',
                'guatemala', 'belize', 'honduras', 'nicaragua',
                'costa rica', 'panama',
            ],

            'south_america' => [
                'brazil', 'argentina', 'chile', 'peru', 'colombia',
                'venezuela', 'ecuador', 'bolivia', 'paraguay',
                'uruguay', 'guyana', 'suriname',
            ],

            'africa' => [
                'south africa', 'egypt', 'kenya', 'nigeria', 'ghana',
                'morocco', 'tanzania', 'uganda', 'ethiopia', 'senegal',
                'algeria', 'tunisia', 'madagascar',
            ],

            'asia' => [
                'china', 'japan', 'india', 'indonesia', 'south korea',
                'north korea', 'thailand', 'vietnam', 'philippines',
                'malaysia', 'singapore', 'pakistan', 'bangladesh',
                'nepal', 'sri lanka', 'saudi arabia', 'turkey',
            ],

            'oceania' => [
                'australia', 'new zealand', 'fiji', 'papua new guinea',
                'samoa', 'tonga', 'vanuatu',
            ],
        ];

        foreach ($regions as $region => $countries) {
            if (in_array($country, $countries, true)) {
                return $region;
            }
        }

        return 'where_needed';
    }
}

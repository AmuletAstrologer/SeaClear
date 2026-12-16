<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'user_id', 'project_id', 'amount', 'currency', 'amount_eur', 'monthly', 'region',
    'payment_method', 'submission_id', 'next_monthly_amount', 'next_charge_at',
    'recurring_donation_id',
])]
class Donation extends Model
{
    public const REGIONS = [
        'europe' => 'Europe',
        'north_america' => 'North America',
        'south_america' => 'South America',
        'africa' => 'Africa',
        'asia' => 'Asia',
        'oceania' => 'Oceania',
        'where_needed' => 'Where most needed',
    ];

    public const PAYMENT_METHODS = [
        'ideal' => 'iDEAL',
        'credit_card' => 'Credit card',
    ];

    public const AMOUNT_RULES = ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:100000'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'amount_eur' => 'decimal:2',
            'monthly' => 'boolean',
            'next_monthly_amount' => 'decimal:2',
            'next_charge_at' => 'immutable_datetime',
        ];
    }

    public static function nextMonthlyDate(CarbonInterface $after, int $day): CarbonInterface
    {
        $month = $after->toImmutable()->startOfMonth();
        $date = $month->day(min($day, $month->daysInMonth));

        if ($date->greaterThan($after)) {
            return $date;
        }

        $month = $month->addMonth();

        return $month->day(min($day, $month->daysInMonth));
    }

    public function simulateRenewal(CarbonInterface $now): void
    {
        DB::transaction(function () use ($now): void {
            $billingDay = ($this->created_at ?? $this->next_charge_at)->day;
            $nextCharge = self::nextMonthlyDate($now, $billingDay);
            $claimed = self::query()
                ->whereKey($this->id)
                ->where('next_charge_at', $this->next_charge_at)
                ->where('next_charge_at', '<=', $now)
                ->toBase()
                ->update(['next_charge_at' => $nextCharge]);

            if ($claimed === 0) {
                return;
            }

            $plan = $this->fresh();
            $amount = $plan->next_monthly_amount ?? $plan->amount;

            self::create([
                'user_id' => $plan->user_id,
                'recurring_donation_id' => $plan->id,
                'amount' => $amount,
                'currency' => $plan->currency,
                'amount_eur' => $plan->currency === 'EUR' ? $amount : null,
                'monthly' => true,
                'region' => $plan->region,
                'payment_method' => $plan->payment_method,
            ]);
        }, attempts: 3);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}

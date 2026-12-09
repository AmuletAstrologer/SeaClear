<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('donations', 'monthly')) {
            Schema::table('donations', function (Blueprint $table): void {
                $table->boolean('monthly')->default(false);
            });
        }

        Schema::table('donations', function (Blueprint $table): void {
            $table->string('region')->nullable();
            $table->string('payment_method')->nullable();
            $table->uuid('submission_id')->nullable()->unique();
            $table->decimal('next_monthly_amount', 10, 2)->nullable();
            $table->dateTime('next_charge_at')->nullable()->index();
            $table->foreignId('recurring_donation_id')->nullable()->constrained('donations')->nullOnDelete();
        });

        $month = now()->startOfMonth()->addMonth();

        DB::table('donations')->where('monthly', true)->lazyById()->each(function (object $donation) use ($month): void {
            $day = Carbon::parse($donation->created_at)->day;

            DB::table('donations')->where('id', $donation->id)->update([
                'next_charge_at' => $month->copy()->day(min($day, $month->daysInMonth)),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table): void {
            $table->dropForeign(['recurring_donation_id']);
            $table->dropUnique(['submission_id']);
            $table->dropIndex(['next_charge_at']);
            $table->dropColumn([
                'region', 'payment_method', 'submission_id', 'next_monthly_amount',
                'next_charge_at', 'recurring_donation_id',
            ]);
        });
    }
};

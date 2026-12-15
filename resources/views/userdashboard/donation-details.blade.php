<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <x-dashboard-sidebar :role="$role"/>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto">
            <section class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">Donation details</h1>
                    <p class="mt-2 text-xl text-white/75">Payment information for donation #{{ $donation->id }}.</p>
                </div>
                <a href="{{ route('userdashboard.donations') }}"
                   class="inline-flex w-fit rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-4 py-2 text-sm font-semibold text-[#012B3C] transition hover:bg-white hover:text-[#012B3C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]">
                    Back to donations
                </a>
            </section>

            <section class="dashboard-panel min-h-0 flex-1 rounded-xl p-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-white/70">Donation amount</p>
                <p class="mt-2 text-4xl font-bold text-[#01CBE1]">
                    {{ $donation->currency }} {{ number_format((float) $donation->amount, 2) }}
                </p>

                <dl class="mt-8 grid grid-cols-1 gap-6 border-t border-[#01CBE1]/40 pt-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-sm font-medium text-white/70">Date</dt>
                        <dd class="mt-1 text-lg text-white">
                            <time datetime="{{ $donation->created_at?->toAtomString() }}">
                                {{ $donation->created_at?->format('M j, Y') ?? '—' }}
                            </time>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Frequency</dt>
                        <dd class="mt-1 text-lg text-white">{{ $donation->monthly ? 'Monthly' : 'One time' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Destination</dt>
                        <dd class="mt-1 text-lg text-white">{{ $regions[$donation->region] ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Payment method</dt>
                        <dd class="mt-1 text-lg text-white">{{ $paymentMethods[$donation->payment_method] ?? '—' }}</dd>
                    </div>
                    @if ($donation->monthly && $donation->next_charge_at)
                        <div>
                            <dt class="text-sm font-medium text-white/70">Next payment</dt>
                            <dd class="mt-1 text-lg text-white">
                                <time datetime="{{ $donation->next_charge_at->toAtomString() }}">
                                    {{ $donation->next_charge_at->format('M j, Y') }}
                                </time>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-white/70">Next payment amount</dt>
                            <dd class="mt-1 text-lg text-white">
                                {{ $donation->currency }} {{ number_format((float) ($donation->next_monthly_amount ?? $donation->amount), 2) }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </section>
        </main>
    </div>
</x-layout>

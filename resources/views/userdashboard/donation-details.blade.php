<x-layout>
    <x-slot name="dashboard" class="print:hidden">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8 print:hidden">
        <x-dashboard-sidebar :role="$role"/>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto ">
            <section
                    class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <div>
                    <h1 class="hbig print:hidden">Donation details</h1>
                    <p class="mt-2 text-xl text-white/75 print:hidden">Information for donation
                        #{{ $donation->id }}.</p>
                </div>
                <a href="{{ $donationsRoute }}"
                   class="print:hidden inline-flex w-fit rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-4 py-2 text-sm font-semibold text-[#012B3C] transition hover:bg-white hover:text-[#012B3C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]">
                    Back to donations
                </a>
            </section>

            <section class="dashboard-panel2 min-h-0 flex-1 rounded-xl p-6 print:hidden">
                @if (session('monthly_donation_updated'))
                    <p class="mb-4 rounded-lg bg-green-500/15 p-3 text-white" role="status">
                        Monthly donation updated.
                    </p>
                @endif
                @if (session('monthly_donation_cancelled'))
                    <p class="mb-4 rounded-lg bg-green-500/15 p-3 text-white" role="status">
                        Monthly donation stopped. No further payments will be scheduled.
                    </p>
                @endif
                <p class="text-sm font-semibold uppercase tracking-wide text-white/70">Donation amount</p>
                <p class="mt-2 text-4xl font-bold text-[#01CBE1]">
                    {{ $donation->currency }} {{ number_format((float) $donation->amount, 2) }}
                </p>

                <dl class="mt-8 grid grid-cols-1 gap-6 border-t border-[#01CBE1]/40 pt-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-sm font-medium text-white/70">Donor</dt>
                        <dd class="mt-1 text-lg text-white">{{ $donation->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">E-mail</dt>
                        <dd class="mt-1 text-lg text-white">{{ $donation->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Date</dt>
                        <dd class="mt-1 text-lg text-white">
                            <time datetime="{{ $donation->created_at?->toAtomString() }}">
                                {{ $donation->created_at?->format('F d, Y') ?? '—' }}
                            </time>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Frequency</dt>
                        <dd class="mt-1 text-lg text-white">
                            @if ($donation->monthly && $donation->recurring_donation_id === null && $donation->next_charge_at === null)
                                Monthly (stopped)
                            @else
                                {{ $donation->monthly ? 'Monthly' : 'One time' }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Destination</dt>
                        <dd class="mt-1 text-lg text-white">{{ $regions[$donation->region] ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Payment method</dt>
                        <dd class="mt-1 text-lg text-white">{{ $paymentMethods[$donation->payment_method] ?? '—' }}</dd>
                    </div>
                    @if ($donation->monthly && $donation->recurring_donation_id === null && $donation->next_charge_at)
                        <div>
                            <dt class="text-sm font-medium text-white/70">Next payment</dt>
                            <dd class="mt-1 text-lg text-white">
                                <time datetime="{{ $donation->next_charge_at->toAtomString() }}">
                                    {{ $donation->next_charge_at->format('M j, Y') }}
                                </time>
                            </dd>
                        </div>
                        <div class="lg:col-span-2">
                            <dt class="text-sm font-medium text-white/70">Next payment amount</dt>
                            <dd class="mt-2 flex flex-wrap items-center gap-3">
                                <span class="text-lg text-white">
                                    {{ $donation->currency }} {{ number_format((float) ($donation->next_monthly_amount ?? $donation->amount), 2) }}
                                </span>
                                <form method="POST" action="{{ $monthlyDonationUpdateRoute }}"
                                      class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="monthly-amount" class="sr-only">
                                        Next payment amount ({{ $donation->currency }})
                                    </label>
                                    <input id="monthly-amount" name="amount" type="number" min="1" max="100000"
                                           step="0.01" required
                                           value="{{ old('amount', $donation->next_monthly_amount ?? $donation->amount) }}"
                                           class="w-32 rounded-lg border border-white/30 bg-white px-3 py-2 text-[#012B3C]">
                                    <button class="btn-style1 btn-small border-none whitespace-nowrap" type="submit">
                                        Update amount
                                    </button>
                                    @error('amount', 'monthlyDonation')
                                        <span class="basis-full text-sm text-red-200">{{ $message }}</span>
                                    @enderror
                                </form>
                                @if ($monthlyDonationCancelRoute)
                                    <form method="POST" action="{{ $monthlyDonationCancelRoute }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="whitespace-nowrap rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-100 transition hover:bg-red-500/20"
                                                type="submit">
                                            Stop monthly donation
                                        </button>
                                    </form>
                                @endif
                            </dd>
                        </div>
                    @endif

                </dl>

                <button class="btn-style1 btn-small border-none max-w-48 print:hidden" type="button"
                        onclick="window.print()">
                    Save receipt as PDF
                </button>

            </section>


        </main>
    </div>

    {{--            receipt download           --}}

    <section class="background-foreground max-w-200 h-250 mt-8 p-4 hidden print:block">

        <div class="flex flex-row gap-4 ml-3 mt-3">
            <img class="h-30 w-30 object-cover" src="{{ asset('favicon.ico') }}" alt="Logo">
            <h1 class="primary-text hbig mt-8">SeaClear</h1>
        </div>

        <div class="flex flex-col justify-between max-w-190 ml-10 mt-10 gap-1">
            <label class="text-sm font-semibold uppercase primary-text" for="donor-name">Name</label>
            <input class="border-none hmedium text-gray-800/90"
                   type="text" id="donor-name" disabled="disabled"
                   value="{{ $donation->user->name }}">
        </div>

        <div class="flex flex-col justify-between max-w-190 ml-10 mt-10 gap-1">
            <label class="text-sm font-semibold uppercase primary-text" for="donor-email">E-mail</label>
            <input class="border-none hmedium text-gray-800/90"
                   type="text" id="donor-email" disabled="disabled"
                   value="{{ $donation->user->email }}">
        </div>

        <div class="flex flex-col justify-between max-w-190 ml-10 mt-10 gap-1">
            <dt class="text-sm font-semibold uppercase primary-text">Date</dt>
            <dd class="border-none hmedium text-gray-800/90">
                <time datetime="{{ $donation->created_at?->toAtomString() }}">
                    {{ $donation->created_at?->format('F d, Y') ?? '—' }}
                </time>
            </dd>
        </div>

        <div class="flex justify-between w-150 mt-10">
            <div class="flex flex-col justify-between ml-10 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Donation amount</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $donation->currency }} {{ number_format((float) $donation->amount, 2) }}
                </p>
            </div>

            <div class="flex flex-col justify-between ml-5 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Frequency</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $donation->monthly ? 'Monthly' : 'One time' }}
                </p>

            </div>
        </div>

        <div class="flex justify-between w-150 mt-7">
            <div class="flex flex-col justify-between ml-10 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Destination</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $regions[$donation->region] ?? '—' }}
                </p>
            </div>

            <div class="flex flex-col justify-between mr-6 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Payment method</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $paymentMethods[$donation->payment_method] ?? '—' }}
                </p>

            </div>
        </div>

    </section>
</x-layout>

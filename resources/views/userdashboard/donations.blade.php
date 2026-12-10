<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <nav class="flex h-full w-56 shrink-0 flex-col justify-evenly rounded-xl bg-[#01283C] px-6 py-8">
            <x-laravel.application-logo></x-laravel.application-logo>
            <x-dashboardnav href="{{ route('userdashboard') }}" :active="request()->routeIs('userdashboard')">
                Overview
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{ route('userdashboard.donations') }}"
                            :active="request()->routeIs('userdashboard.donations')">
                Donations
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{ route('dashboard.showowndetails') }}"
                            :active="request()->routeIs('dashboard.showowndetails')">
                Profile
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <span class="text-white font-bold mt-6 text-2xl">{{ $role }}</span>
        </nav>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto py-4">
            <section
                    class="flex shrink-0 flex-col gap-4 rounded-xl bg-[#01283C] p-6 text-white sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">Donations</h1>
                    <p class="mt-2 text-xl text-white/75">View all your donations here.</p>
                </div>
                <span class="text-xl text-white/60">{{ $donations->count() }} donation(s)</span>
            </section>

            @if ($monthlyDonations->isNotEmpty())
                <section class="rounded-xl bg-[#01283C] p-4 text-white sm:p-6">
                    <h2 class="hbig">Monthly donations</h2>
                    <p class="mt-2 text-white/75">Changes apply to future simulated donations.</p>

                    @if (session('monthly_donation_updated'))
                        <p role="status" class="mt-3 text-[#01cbe1]">Monthly donation updated.</p>
                    @endif
                    @error('amount', 'monthlyDonation')
                        <p role="alert" class="mt-3 text-red-200">{{ $message }}</p>
                    @enderror

                    <ul class="mt-4 divide-y divide-white/15">
                        @foreach ($monthlyDonations as $plan)
                            <li class="py-4">
                                <p class="mb-3 text-white/75">
                                    {{ $regions[$plan->region] ?? 'Monthly donation' }}
                                    &middot; Next on <time datetime="{{ $plan->next_charge_at->toDateString() }}">{{ $plan->next_charge_at->format('M j, Y') }}</time>
                                </p>
                                <form method="POST" action="{{ route('userdashboard.donations.update', $plan) }}"
                                      class="flex flex-wrap items-end gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="monthly-amount-{{ $plan->id }}" class="mb-1 block text-sm font-medium">
                                            Monthly amount ({{ $plan->currency }})
                                        </label>
                                        <input id="monthly-amount-{{ $plan->id }}" name="amount" type="number" min="1"
                                               max="100000" step="0.01" inputmode="decimal" required
                                               value="{{ $plan->next_monthly_amount ?? $plan->amount }}"
                                               class="w-36 rounded-lg border border-[#CAD8DE] bg-white px-3 py-2 text-[#012B3C] focus:border-[#01cbe1] focus:ring-[#01cbe1]">
                                    </div>
                                    <button type="submit"
                                            class="rounded-lg border border-[#01cbe1]/40 px-4 py-2 text-sm font-medium text-[#01cbe1] transition hover:bg-[#01cbe1]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01cbe1]">
                                        Save amount
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="min-h-0 rounded-xl bg-[#01283C] p-4 text-white sm:p-6">
                <h2 class="hbig">Donation history</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[36rem] text-left">
                        <thead>
                        <tr class="border-b border-white/15 text-sm uppercase tracking-wide text-white/60">
                            <th scope="col" class="px-4 py-3 font-medium">Name</th>
                            <th scope="col" class="px-4 py-3 font-medium">Date</th>
                            <th scope="col" class="px-4 py-3 font-medium">Amount</th>
                            <th scope="col" class="px-4 py-3 font-medium">Monthly</th>
                            <th scope="col" class="px-4 py-3 font-medium">Destination</th>
                            <th scope="col" class="px-4 py-3 font-medium">Payment method</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                        @forelse ($donations as $donation)
                            <tr class="transition hover:bg-white/5">
                                <td class="whitespace-nowrap px-4 py-4 font-medium">{{ $user->name }}</td>
                                <td class="whitespace-nowrap px-4 py-4 font-medium">
                                    {{ $donation->created_at?->format('M j, Y') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">
                                    {{ $donation->currency }} {{ $donation->amount }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">
                                    {{ $donation->monthly ? 'Yes' : 'No' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">{{ $regions[$donation->region] ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">{{ $paymentMethods[$donation->payment_method] ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-white/60">
                                    No donations found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</x-layout>

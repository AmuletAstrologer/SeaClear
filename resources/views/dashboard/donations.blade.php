<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Dashboard') }}
        </h2>
    </x-slot>


    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <x-dashboard-sidebar :role="$role"/>
        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-hidden">
            <section
                    class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">Donations</h1>
                    <p class="mt-2 text-xl text-white/75">View all donations on the platform here.</p>
                </div>
                <span class="text-xl text-white/60">{{ $allDonations->count() }} donation(s)</span>
            </section>

            <section class="dashboard-panel flex min-h-[12rem] flex-1 flex-col rounded-xl p-4 sm:p-6">
                <div class="min-h-0 flex-1 overflow-auto">
                    <table class="w-full min-w-[60rem] text-left">
                        <thead>
                        <tr class="border-b border-white/15 text-sm uppercase tracking-wide text-white/60">
                            <th scope="col" class="px-4 py-3 font-medium">Name</th>
                            <th scope="col" class="px-4 py-3 font-medium">Date</th>
                            <th scope="col" class="px-4 py-3 font-medium">Amount</th>
                            <th scope="col" class="px-4 py-3 font-medium">Monthly</th>
                            <th scope="col" class="px-4 py-3 font-medium">Destination</th>
                            <th scope="col" class="px-4 py-3 font-medium">Payment method</th>
                            <th scope="col" class="px-4 py-3 font-medium">Overview</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                        @forelse ($allDonations as $donation)
                            <tr class="transition hover:bg-white/5">
                                <td class="whitespace-nowrap px-4 py-4 font-medium">{{ $donation->user->name }}</td>
                                <td class="whitespace-nowrap px-4 py-4 font-medium">
                                    {{ $donation->created_at?->format('M j, Y') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">
                                    {{ $donation->currency }} {{ $donation->amount }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">
                                    {{ $donation->monthly ? 'Yes' : 'No' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">
                                    {{ $regions[$donation->region] ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">{{ $paymentMethods[$donation->payment_method] ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <a href="{{ route('dashboard.donations.show', $donation) }}"
                                       class="inline-flex rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-3 py-1.5 text-sm font-semibold text-[#012B3C] transition hover:bg-white hover:text-[#012B3C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-white/60">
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
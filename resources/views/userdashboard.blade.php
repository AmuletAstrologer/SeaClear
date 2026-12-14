<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="background-foreground flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <x-dashboard-sidebar :role="$role"/>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4">
            <section
                    class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">Dashboard</h1>
                    <p class="mt-2 text-white/75 text-xl">Welcome, {{ auth()->user()->name }}!</p>
                </div>
                <time class="text-white/75 text-xl" datetime="{{ now()->toAtomString() }}">
                    {{ now()->format('d-m-Y H:i') }}
                </time>
            </section>

            <div class="grid min-h-0 flex-1 grid-cols-1 grid-rows-2 gap-4 sm:grid-cols-2 sm:grid-rows-1">
                <section class="dashboard-panel flex min-h-0 flex-col gap-4 rounded-xl p-6">
                    <h2 class="hbig">Overview</h2>
                    <div class="flex flex-col justify-center">
                        <p class="pt-4 text-white/60 text-lg">Account name</p>
                        <span class="text-2xl text-white">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="pt-4 text-white/60 text-lg">Member since</p>
                        <time class="text-2xl text-white" datetime="{{ auth()->user()->created_at->toAtomString() }}">
                            {{ auth()->user()->created_at->format('M j, Y') }}
                        </time>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="pt-4 text-white/60 text-lg">Total donations</p>
                        <span class="text-2xl text-white">{{ $totalDonations }}</span>
                    </div>
                    <a href="{{ route('impact') }}"
                       class="mt-auto flex items-center gap-5 rounded-xl border-2 border-[#01CBE1] bg-[#01CBE1]/10 p-5 transition hover:bg-[#01CBE1]/15"
                       aria-label="View your full impact, including bottles removed from the sea">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#01CBE1]/15 text-[#01CBE1]">
                            <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 3h8m-7 0v3l-2 2v11a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V8l-2-2V3M8 10h8m-7 4h6"/>
                            </svg>
                        </div>
                        <span class="min-w-0">
                            <span class="block text-base font-semibold text-white">Your impact</span>
                            <span class="mt-1 block text-4xl font-bold text-[#01CBE1]">
                                {{ number_format($bottlesRemoved, 0, ',', '.') }}
                            </span>
                            <span class="block text-base text-white">bottles out of the sea</span>
                        </span>
                        <span aria-hidden="true" class="ml-auto text-2xl text-[#01CBE1]">→</span>
                    </a>
                </section>

                <section class="dashboard-panel flex min-h-0 flex-col gap-4 rounded-xl p-6">
                    <h2 class="hbig">Recent donations</h2>
                    <ul class="mt-4 min-h-0 space-y-3 overflow-y-auto">
                        @forelse ($donations as $donation)
                            <li class="flex items-center justify-between gap-3 border-b border-white/10 pb-2 last:border-0">
                                <span class="truncate">You</span>
                                <span class="truncate">{{ $donation->currency }} {{ $donation->amount }}</span>
                                <span class="truncate">{{ $donation->monthly ? 'Monthly' : 'One time' }}</span>
                            </li>
                        @empty
                            <li class="text-white/60">No donations yet.</li>
                        @endforelse
                    </ul>
                    <div class="mt-auto pt-3 flex gap-4">
                        <a href="{{ route('donate.create') }}"
                           class="inline-flex rounded-lg border border-[#01283C] bg-[#01283C]/5 px-5 py-2.5 text-sm font-medium text-[#01283C] transition hover:bg-[#01283C]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01283C]">
                            Make a donation
                        </a>
                        <a href="{{ route('userdashboard.donations') }}"
                           class="inline-flex rounded-lg border border-[#01283C] bg-[#01283C]/5 px-5 py-2.5 text-sm font-medium text-[#01283C] transition hover:bg-[#01283C]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01283C]">
                            View all donations
                        </a>
                    </div>

                </section>
            </div>
        </main>
    </div>
</x-layout>

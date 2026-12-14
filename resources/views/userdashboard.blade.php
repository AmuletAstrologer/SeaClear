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

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 py-4">
            <section
                    class="flex shrink-0 flex-col gap-4 rounded-xl bg-[#01283C] p-6 text-white sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">Dashboard</h1>
                    <p class="mt-2 text-white/75 text-xl">Welcome, {{ auth()->user()->name }}!</p>
                </div>
                <time class="text-white/75 text-xl" datetime="{{ now()->toAtomString() }}">
                    {{ now()->format('d-m-Y H:i') }}
                </time>
            </section>

            <div class="my-auto grid h-3/5 min-h-0 grid-cols-1 grid-rows-2 gap-4 sm:grid-cols-2 sm:grid-rows-1">
                <section class="flex min-h-0 flex-col gap-4 rounded-xl bg-[#01283C] p-6 text-white">
                    <h2 class="hbig">Overview</h2>
                    <div class="flex flex-col justify-center">
                        <p class="pt-4 text-white/60 text-xl">Account name</p>
                        <span class="text-3xl text-white">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="pt-4 text-white/60 text-xl">Member since</p>
                        <time class="text-3xl text-white" datetime="{{ auth()->user()->created_at->toAtomString() }}">
                            {{ auth()->user()->created_at->format('M j, Y') }}
                        </time>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="pt-4 text-white/60 text-xl">Total donations</p>
                        <span class="text-3xl text-white">{{ $totalDonations }}</span>
                    </div>
                </section>

                <section class="flex min-h-0 flex-col gap-4 rounded-xl bg-[#01283C] p-6 text-white">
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
                    <div class="mt-auto pt-3">
                        <a href="{{ route('donate.create') }}"
                           class="inline-flex rounded-lg border border-[#01cbe1]/40 px-5 py-2.5 text-sm font-medium text-[#01cbe1] transition hover:bg-[#01cbe1]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01cbe1]">
                            Make a donation
                        </a>
                    </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>

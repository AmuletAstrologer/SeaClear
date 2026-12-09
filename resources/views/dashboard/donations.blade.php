<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Dashboard') }}
        </h2>
    </x-slot>


    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <nav class="flex h-full w-56 shrink-0 flex-col justify-evenly rounded-xl bg-[#01283C] px-6 py-8">
            <x-laravel.application-logo></x-laravel.application-logo>
            <x-dashboardnav href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Overview
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{ route('dashboard.users') }}" :active="request()->routeIs('dashboard.users')">
                Users
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{route('dashboard.donations')}}">Donations</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{route('dashboard.showowndetails')}}">Profile</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <span class="text-white font-bold mt-6 text-2xl">{{ $role }}</span>
        </nav>
        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto py-4">
            <section
                    class="flex shrink-0 flex-col gap-4 rounded-xl bg-[#01283C] p-6 text-white sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">Donations</h1>
                    <p class="mt-2 text-xl text-white/75">Manage all donations on the platform here.</p>
                </div>
                <span class="text-xl text-white/60">{{ $allDonations->count() }} donation(s)</span>
            </section>

            <section class="min-h-0 rounded-xl bg-[#01283C] p-4 text-white sm:p-6">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[36rem] text-left">
                        <thead>
                        <tr class="border-b border-white/15 text-sm uppercase tracking-wide text-white/60">
                            <th scope="col" class="px-4 py-3 font-medium">Name</th>
                            <th scope="col" class="px-4 py-3 font-medium">Amount</th>
                            <th scope="col" class="px-4 py-3 font-medium">Monthly</th>

                        </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                        @forelse ($allDonations as $donation)
                            <tr class="transition hover:bg-white/5">
                                <td class="whitespace-nowrap px-4 py-4 font-medium">{{ $donation->user->name }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">{{$donation ->currency}} {{ $donation->amount }}</td>
                                @if($donation->monthly == '0')
                                    <td class="whitespace-nowrap px-4 py-4 text-white/70">One time</td>

                                @else
                                    <td class="whitespace-nowrap px-4 py-4 text-white/70">Monthly</td>

                                @endif

                                <td class="px-4 py-4">

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-white/60">
                                    No users found.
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
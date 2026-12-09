<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Dashboard') }}
        </h2>
    </x-slot>


    <div class="flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 bg-gray-100 sm:px-6 lg:px-8">
        <nav class="flex h-full w-56 shrink-0 flex-col justify-evenly rounded-xl bg-[#01283C] px-6 py-8">
            <x-laravel.application-logo></x-laravel.application-logo>
            <x-dashboardnav href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Overview
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{ route('dashboard.users')}}">Users</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{route('dashboard.donations')}}">Donations</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{route('dashboard.showowndetails')}}">Profile</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <span class="text-white font-bold mt-6 text-2xl">{{ $role }}</span>
        </nav>
        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 py-4 ">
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

            <div class="my-auto grid h-3/5 min-h-0 grid-cols-1 grid-rows-3 gap-4 sm:grid-cols-[2fr_1.5fr_1.5fr] sm:grid-rows-1">
                <section class="flex gap-2 flex-col min-h-0 rounded-xl bg-[#01283C] p-6 text-white">
                    <h2 class="hbig">Overview</h2>
                    <div class="flex flex-col justify-center">
                        <p class="pt-6 text-white/60 text-xl">Total users</p>
                        <span class="text-3xl text-white">{{$totalUsers}}</span>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="pt-6 text-white/60 text-xl">Total donations</p>
                        <span class="text-3xl text-white">{{$totalDonations}}</span>
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="pt-6 text-white/60 text-xl">Total support staff count</p>
                        <span class="text-3xl text-white">{{$staffCount}}</span>
                    </div>
                </section>
                <section class="flex min-h-0 flex-col rounded-xl bg-[#01283C] p-6 text-white">
                    <h2 class="hbig">Recent users</h2>
                    <ul class="mt-4 min-h-0 space-y-3 overflow-y-auto">
                        @forelse ($users as $user)
                            <li class="flex items-center justify-between gap-3 border-b border-white/10 pb-2 last:border-0">
                                <span class="truncate">{{ $user->name }}</span>
                                <time class="shrink-0 text-sm text-white/60"
                                      datetime="{{ $user->created_at->toAtomString() }}">
                                    {{ $user->created_at->format('M j, Y') }}
                                </time>
                            </li>
                        @empty
                            <li class="text-white/60">No users yet.</li>
                        @endforelse
                    </ul>
                </section>
                <section class="min-h-0 rounded-xl bg-[#01283C] p-6 text-white">
                    <h3 class='hbig'>Recent donations</h3>
                    <ul class="mt-4 min-h-0 space-y-3 overflow-y-auto">
                        @forelse ($donations as $donation)
                            <li class="flex items-center justify-between gap-3 border-b border-white/10 pb-2 last:border-0">
                                <span class="truncate">{{ $donation->user->name }}</span>
                                <span class="truncate">{{$donation->currency}} {{$donation->amount }}</span>

                                @if($donation->monthly == '0')
                                    <span class="truncate">One time</span>
                                @else
                                    <span class="truncate">Monthly</span>

                                @endif
                            </li>
                        @empty
                            <li class="text-white/60">No donations yet.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </main>
    </div>


</x-layout>
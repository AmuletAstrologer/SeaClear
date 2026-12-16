@props(['role'])

@php
    $isStaff = in_array(auth()->user()->role, ['admin', 'support'], true);
@endphp

<nav aria-label="Dashboard"
     class="dashboard-panel flex h-full w-56 shrink-0 flex-col items-center justify-evenly rounded-xl px-6 py-8">
    {{--    <x-laravel.application-logo />--}}

    @if ($isStaff)
        <x-dashboardnav href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard', 'supportdashboard')">
            Overview
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('dashboard.users') }}"
                        :active="request()->routeIs('dashboard.users', 'dashboard.userdetails')">
            Users
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('dashboard.donations') }}" :active="request()->routeIs('dashboard.donations')">
            Donations
        </x-dashboardnav>
        <span
                aria-hidden="true"
                class="h-px w-3/4 bg-[#01CBE1]"
        ></span>

        <x-dashboardnav href="{{ route('dashboard.questions') }}" :active="request()->routeIs('dashboard.questions')">
            Questions
        </x-dashboardnav>
    @else
        <x-dashboardnav href="{{ route('userdashboard') }}" :active="request()->routeIs('userdashboard')">
            Overview
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('impact') }}" :active="request()->routeIs('impact')">
            Impact
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('userdashboard.donations') }}"
                        :active="request()->routeIs('userdashboard.donations')">
            Donations
        </x-dashboardnav>
    @endif

    <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
    <x-dashboardnav href="{{ route('dashboard.showowndetails') }}"
                    :active="request()->routeIs('dashboard.showowndetails')">
        Profile
    </x-dashboardnav>
    <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>

    <span class="text-center text-2xl font-bold">{{ $role }}</span>
</nav>

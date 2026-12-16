@props(['role'])

@php
    $isStaff = in_array(auth()->user()->role, ['admin', 'support'], true);
@endphp

<nav aria-label="Dashboard"
     class="dashboard-panel flex h-full w-56 shrink-0 flex-col items-center justify-evenly rounded-xl px-6 py-8">
    {{--    <x-laravel.application-logo />--}}

    @if ($isStaff)
        <x-dashboardnav href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard', 'supportdashboard')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 13h6V4H4v9Zm10 7h6v-9h-6v9ZM4 20h6v-3H4v3Zm10-13h6V4h-6v3Z"/>
            </svg>
            Overview
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('dashboard.users') }}"
                        :active="request()->routeIs('dashboard.users', 'dashboard.userdetails')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            Users
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('dashboard.donations') }}" :active="request()->routeIs('dashboard.donations')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 8.5c-.7-.9-1.9-1.5-3.5-1.5-2 0-3.5 1-3.5 2.5S10.5 12 12.5 12s3.5.8 3.5 2.5S14.5 17 12.5 17c-1.6 0-2.9-.6-3.7-1.6M12.5 5v14"/>
            </svg>
            Donations
        </x-dashboardnav>
        <span
                aria-hidden="true"
                class="h-px w-3/4 bg-[#01CBE1]"
        ></span>

        <x-dashboardnav href="{{ route('dashboard.questions') }}" :active="request()->routeIs('dashboard.questions')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9.6 9a2.5 2.5 0 1 1 4.5 1.5c-1.1 1-2.1 1.4-2.1 3M12 17h.01"/>
            </svg>
            Inquiries
        </x-dashboardnav>
    @else
        <x-dashboardnav href="{{ route('userdashboard') }}" :active="request()->routeIs('userdashboard')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 13h6V4H4v9Zm10 7h6v-9h-6v9ZM4 20h6v-3H4v3Zm10-13h6V4h-6v3Z"/>
            </svg>
            Overview
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('impact') }}" :active="request()->routeIs('impact')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 3v18h18M7 16l4-4 3 2 5-7"/>
            </svg>
            Impact
        </x-dashboardnav>
        <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
        <x-dashboardnav href="{{ route('userdashboard.donations') }}"
                        :active="request()->routeIs('userdashboard.donations')">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 8.5c-.7-.9-1.9-1.5-3.5-1.5-2 0-3.5 1-3.5 2.5S10.5 12 12.5 12s3.5.8 3.5 2.5S14.5 17 12.5 17c-1.6 0-2.9-.6-3.7-1.6M12.5 5v14"/>
            </svg>
            Donations
        </x-dashboardnav>
    @endif

    <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>
    <x-dashboardnav href="{{ route('dashboard.showowndetails') }}"
                    :active="request()->routeIs('dashboard.showowndetails')">
        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/>
        </svg>
        Profile
    </x-dashboardnav>
    <span aria-hidden="true" class="h-px w-3/4 bg-[#01CBE1]"></span>

    <span class="text-center text-2xl font-bold">{{ $role }}</span>
</nav>

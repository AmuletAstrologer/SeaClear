<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Dashboard') }}
        </h2>
    </x-slot>


    <div class="flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <nav class="flex h-full w-56 shrink-0 flex-col justify-evenly rounded-2xl bg-[#01283C] px-6 py-8">
            <img src="" alt="SeaClear logo">
            <x-dashboardnav href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Overview
            </x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="{{ route('dashboard.users')}}">Users</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="">Donations</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <x-dashboardnav href="">Profile</x-dashboardnav>
            <span aria-hidden="true" class="h-px w-3/4 bg-[#01cbe1]"></span>
            <span class="text-white font-bold mt-6 text-2xl">{{ $role }}</span>
        </nav>
        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 py-4">
           
        </main>
    </div>


</x-layout>
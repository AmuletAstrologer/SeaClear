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
            <x-dashboardnav href="{{ route('dashboard.users')}}">Users</x-dashboardnav>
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
                    <h1 class="hbig">User details</h1>
                    <p class="mt-2 text-xl text-white/75">Manage the account details for {{ $user->name }}.</p>
                </div>


            </section>

            <div class="grid min-h-0 flex-1 grid-cols-1 gap-4 lg:grid-cols-[2fr_1fr]">
                <section class="rounded-xl bg-[#01283C] p-6 text-white">
                    <h2 class="hbig">Account information</h2>

                    <form class="mt-6 flex max-w-2xl flex-col gap-5"
                          method="POST"
                          action="{{ route('dashboard.useredithandler', ['user' => $user->id]) }}">
                        @csrf
                        @method('PATCH')

                        <div class="flex flex-col gap-2">
                            <label for="name" class="text-sm font-medium text-white/80">Name</label>
                            <input id="name"
                                   name="name"
                                   type="text"
                                   value="{{ old('name', $user->name) }}"
                                   class="rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('name') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">
                            @error('name')
                            <p class="text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="email" class="text-sm font-medium text-white/80">Email</label>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('email') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">
                            @error('email')
                            <p class="text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="flex flex-col gap-2">
                            <label for="role" class="text-sm font-medium text-white/80">Role</label>
                            @if(auth()->user()->role === 'admin')
                            <input id="role"
                                   name="role"
                                   type="text"
                                   value="{{ old('role', $user->role) }}"
                                   class="rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('role') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">
                            @else
                                <input id="role"
                                       name="role"
                                       type="text"
                                       disabled
                                       value="{{ old('role', $user->role) }}"
                                       class="rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('role') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">

                            @endif

                            @error('role')
                            <p class="text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="rounded-lg border border-[#01cbe1]/40 px-5 py-2.5 text-sm font-medium text-[#01cbe1] transition hover:bg-[#01cbe1]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01cbe1]">
                                Save changes
                            </button>
                            <form action="{{route('dashboard.users')}}">
                                <button type="submit"
                                        class="rounded-lg border border-[#01cbe1]/40 px-5 py-2.5 text-sm font-medium text-[#01cbe1] transition hover:bg-[#01cbe1]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01cbe1]">
                                    Go back
                                </button>
                            </form>
                        </div>
                    </form>
                </section>

                <section class="min-h-64 rounded-xl bg-[#01283C] p-6 text-white">
                    <h2 class="hbig">Recent donations</h2>
                </section>
            </div>
        </main>
    </div>
</x-layout>
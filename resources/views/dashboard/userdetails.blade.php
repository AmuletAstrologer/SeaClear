<x-layout>
    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Dashboard') }}
        </h2>
    </x-slot>


    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <x-dashboard-sidebar :role="$role" />
        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto">
            <section
                    class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="hbig">User details</h1>
                    <p class="mt-2 text-xl text-white/75">Manage the account details for {{ $user->name }}.</p>
                </div>


            </section>

            <div class="flex min-h-0 flex-1 flex-col gap-4">
                <section class="dashboard-panel flex min-h-0 flex-1 flex-col rounded-xl p-6">
                    <h2 class="hbig">Account information</h2>

                    <form class="mt-6 flex w-full flex-col gap-5"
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
                                   class="w-full rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('name') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">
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
                                   class="w-full rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('email') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">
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
                                       class="w-full rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('role') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">
                            @else
                                <input id="role"
                                       name="role"
                                       type="text"
                                       disabled
                                       value="{{ old('role', $user->role) }}"
                                       class="w-full rounded-lg border border-white/15 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-white/40 focus:border-[#01cbe1] focus:ring-2 focus:ring-[#01cbe1]/20 @error('role') border-red-400/70 focus:border-red-400 focus:ring-red-400/20 @enderror">

                            @endif

                            @error('role')
                            <p class="text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap gap-3 pt-2">
                            <button type="submit"
                                    class="rounded-lg border border-[#01283C] bg-[#01283C]/5 px-5 py-2.5 text-sm font-medium text-[#01283C] transition hover:bg-[#01283C]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01283C]">
                                Save changes
                            </button>
                            <a href="{{ route('dashboard.users') }}"
                               class="rounded-lg border border-[#01283C] bg-[#01283C]/5 px-5 py-2.5 text-sm font-medium text-[#01283C] transition hover:bg-[#01283C]/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01283C]">
                                Go back
                            </a>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</x-layout>
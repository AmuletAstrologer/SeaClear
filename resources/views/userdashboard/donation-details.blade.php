<x-layout>
    <x-slot name="dashboard" class="print:hidden">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8 print:hidden">
        <x-dashboard-sidebar :role="$role"/>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-y-auto ">
            <section
                    class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <div>
                    <h1 class="hbig print:hidden">Donation details</h1>
                    <p class="mt-2 text-xl text-white/75 print:hidden">Your information for donation
                        #{{ $donation->id }}.</p>
                </div>
                <a href="{{ route('userdashboard.donations') }}"
                   class="print:hidden inline-flex w-fit rounded-lg border-2 border-[#01CBE1] bg-[#01CBE1] px-4 py-2 text-sm font-semibold text-[#012B3C] transition hover:bg-white hover:text-[#012B3C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01CBE1]">
                    Back to donations
                </a>
            </section>

            <section class="dashboard-panel2 min-h-0 flex-1 rounded-xl p-6 print:hidden">
                <p class="text-sm font-semibold uppercase tracking-wide text-white/70">Donation amount</p>
                <p class="mt-2 text-4xl font-bold text-[#01CBE1]">
                    {{ $donation->currency }} {{ number_format((float) $donation->amount, 2) }}
                </p>

                <dl class="mt-8 grid grid-cols-1 gap-6 border-t border-[#01CBE1]/40 pt-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-sm font-medium text-white/70">Date</dt>
                        <dd class="mt-1 text-lg text-white">
                            <time datetime="{{ $donation->created_at?->toAtomString() }}">
                                {{ $donation->created_at?->format('F d, Y') ?? '—' }}
                            </time>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Frequency</dt>
                        <dd class="mt-1 text-lg text-white">{{ $donation->monthly ? 'Monthly' : 'One time' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Destination</dt>
                        <dd class="mt-1 text-lg text-white">{{ $regions[$donation->region] ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Payment method</dt>
                        <dd class="mt-1 text-lg text-white">{{ $paymentMethods[$donation->payment_method] ?? '—' }}</dd>
                    </div>
                    @if ($donation->monthly && $donation->next_charge_at)
                        <div>
                            <dt class="text-sm font-medium text-white/70">Next payment</dt>
                            <dd class="mt-1 text-lg text-white">
                                <time datetime="{{ $donation->next_charge_at->toAtomString() }}">
                                    {{ $donation->next_charge_at->format('M j, Y') }}
                                </time>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-white/70">Next payment amount</dt>
                            <dd class="mt-1 text-lg text-white">
                                {{ $donation->currency }} {{ number_format((float) ($donation->next_monthly_amount ?? $donation->amount), 2) }}
                            </dd>
                        </div>
                    @endif

                    <button class="btn-style1 btn-small border-none max-w-40" type="button"
                            onclick="window.print()">
                        Save receipt as
                        PDF
                    </button>

                </dl>


            </section>


        </main>
    </div>

    {{--            receipt download           --}}

    <section class="background-foreground max-w-200 h-250 mt-8 p-4 hidden print:block">

        <div class="flex flex-row gap-4 ml-3 mt-3">
            <img class="h-30 w-30 object-cover" src="{{ asset('favicon.ico') }}" alt="Logo">
            <h1 class="primary-text hbig mt-8">SeaClear</h1>
        </div>

        <div class="flex flex-col justify-between max-w-190 ml-10 mt-10 gap-1">
            <label class="text-sm font-semibold uppercase primary-text" for="name">Name</label>
            <input class="border-none hmedium text-gray-800/90"
                   type="text" id="name" disabled="disabled"
                   value="{{ Auth::user()->name }}">
        </div>

        <div class="flex flex-col justify-between max-w-190 ml-10 mt-10 gap-1">
            <label class="text-sm font-semibold uppercase primary-text" for="name">E-mail</label>
            <input class="border-none hmedium text-gray-800/90"
                   type="text" id="name" disabled="disabled"
                   value="{{ Auth::user()->email }}">
        </div>

        <div class="flex flex-col justify-between max-w-190 ml-10 mt-10 gap-1">
            <dt class="text-sm font-semibold uppercase primary-text">Date</dt>
            <dd class="border-none hmedium text-gray-800/90">
                <time datetime="{{ $donation->created_at?->toAtomString() }}">
                    {{ $donation->created_at?->format('F d, Y') ?? '—' }}
                </time>
            </dd>
        </div>

        <div class="flex justify-between w-150 mt-10">
            <div class="flex flex-col justify-between ml-10 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Donation amount</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $donation->currency }} {{ number_format((float) $donation->amount, 2) }}
                </p>
            </div>

            <div class="flex flex-col justify-between ml-5 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Frequency</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $donation->monthly ? 'Monthly' : 'One time' }}
                </p>

            </div>
        </div>

        <div class="flex justify-between w-150 mt-7">
            <div class="flex flex-col justify-between ml-10 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Destination</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $regions[$donation->region] ?? '—' }}
                </p>
            </div>

            <div class="flex flex-col justify-between mr-6 mt-15 gap-2">
                <p class="text-sm font-semibold uppercase tracking-wide primary-text">Payment method</p>
                <p class="mt-1 text-4xl font-bold primary-text">
                    {{ $paymentMethods[$donation->payment_method] ?? '—' }}
                </p>

            </div>
        </div>

    </section>
</x-layout>

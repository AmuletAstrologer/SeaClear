<x-layout>

    <x-slot name="dashboard">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Support Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 flex h-[calc(100dvh-4rem)] items-stretch gap-5 px-4 pt-6 pb-2 sm:px-6 lg:px-8">

        <x-dashboard-sidebar :role="$role"/>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col gap-4 overflow-hidden">

            {{-- Page header --}}
            <section
                    class="dashboard-panel flex shrink-0 flex-col gap-4 rounded-xl p-6 sm:flex-row sm:items-center sm:justify-between"
            >

                <div>
                    <h1 class="hbig">
                        Questions
                    </h1>

                    <p class="mt-2 text-xl text-white/75">
                        View and manage questions submitted by our users.
                    </p>
                </div>

                <span class="text-xl text-white/60">
                    {{ $questions->total() }} question(s)
                </span>

            </section>

            {{-- Questions overview --}}
            <section
                    class="dashboard-panel flex min-h-[12rem] flex-1 flex-col rounded-xl p-4 sm:p-6"
            >

                <div class="min-h-0 flex-1 overflow-auto">

                    <table class="w-full min-w-[60rem] text-left">

                        <thead>
                        <tr class="border-b border-white/15 text-sm uppercase tracking-wide text-white/60">

                            <th scope="col" class="px-4 py-3 font-medium">
                                Name
                            </th>

                            <th scope="col" class="px-4 py-3 font-medium">
                                Email
                            </th>

                            <th scope="col" class="px-4 py-3 font-medium">
                                Question
                            </th>

                            <th scope="col" class="px-4 py-3 font-medium">
                                Description
                            </th>

                            <th scope="col" class="px-4 py-3 font-medium">
                                Received
                            </th>

                        </tr>
                        </thead>

                        <tbody class="divide-y divide-white/10">

                        @forelse ($questions as $question)

                            <tr class="align-top transition hover:bg-white/5">

                                {{-- User name --}}
                                <td class="whitespace-nowrap px-4 py-4 font-medium">
                                    {{ $question->user?->name ?? 'Unknown user' }}
                                </td>

                                {{-- User email --}}
                                <td class="whitespace-nowrap px-4 py-4">

                                    @if ($question->user?->email)

                                        <a
                                                href="mailto:{{ $question->user->email }}"
                                                class="font-medium text-[#01CBE1] underline underline-offset-4 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#01CBE1]"
                                        >
                                            {{ $question->user->email }}
                                        </a>

                                    @else

                                        <span class="text-white/60">
                                                No email available
                                            </span>

                                    @endif

                                </td>

                                {{-- Question --}}
                                <td class="min-w-[12rem] max-w-xs px-4 py-4 font-medium [overflow-wrap:anywhere]">

                                    {{ $question->question }}

                                </td>

                                {{-- Description --}}
                                <td class="min-w-[18rem] max-w-lg whitespace-pre-wrap px-4 py-4 text-white/80 [overflow-wrap:anywhere]">{{ $question->description }}</td>

                                {{-- Date --}}
                                <td class="whitespace-nowrap px-4 py-4 text-white/70">

                                    {{ $question->created_at?->format('d-m-Y H:i') ?? '—' }}

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                        colspan="5"
                                        class="px-4 py-10 text-center text-white/60"
                                >
                                    No questions have been submitted yet.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                @if ($questions->hasPages())

                    <div class="mt-4 border-t border-white/15 pt-4">

                        {{ $questions->links() }}

                    </div>

                @endif

            </section>

        </main>

    </div>

</x-layout>
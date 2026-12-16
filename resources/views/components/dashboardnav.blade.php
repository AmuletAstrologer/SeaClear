@props(['active' => false])

<a
        {{ $attributes->class([
            'flex w-full items-center gap-3 rounded-lg border-l-2 px-3 py-2 text-xl transition duration-200 ease-out hover:translate-x-1 hover:bg-[#01cbe1]/20 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01cbe1]',
            'border-[#01283C] bg-[#01CBE1] text-[#012B3C] mt-1 mb-1' => $active,
            'border-transparent text-white' => ! $active,
        ]) }}
>
    {{ $slot }}
</a>

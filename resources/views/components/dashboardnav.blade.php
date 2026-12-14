@props(['active' => false])

<a
        {{ $attributes->class([
            'block rounded-lg border-l-2 px-3 py-2 text-xl transition duration-200 ease-out hover:translate-x-1 hover:bg-white/10 hover:text-[#01cbe1] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#01cbe1]',
            'border-[#01cbe1] bg-white/10 text-[#01cbe1] mt-1 mb-1' => $active,
            'border-transparent text-white' => ! $active,
        ]) }}
>
    {{ $slot }}
</a>

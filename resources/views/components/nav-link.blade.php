@props(['active' => false])

<a
        {{ $attributes }}
        @class([
            'rounded-xl px-4 py-3 text-sm font-semibold transition duration-200',
            'bg-slate-700/80 text-cyan-300 shadow-sm' => $active,
            'border border-transparent text-slate-300 hover:border-slate-700 hover:bg-slate-800/80 hover:text-cyan-300' => !$active,
        ])
>
    {{ $slot }}
</a>
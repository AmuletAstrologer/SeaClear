@props(['active' => false])

<a
        {{ $attributes }}
        @class([
            'rounded-xl px-4 py-2.5 text-sm font-semibold transition duration-200',
            'border border-indigo-400/20 bg-indigo-500/20 text-cyan-300' => $active,
            'border border-transparent text-slate-300 hover:border-slate-700 hover:bg-slate-800/80 hover:text-cyan-300' => !$active,
        ])
>
    {{ $slot }}
</a>

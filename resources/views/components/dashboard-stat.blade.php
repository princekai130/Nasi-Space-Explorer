@props([
    'label',
    'value',
    'unit'
])

<div class="group border-l border-[var(--border-color)] pl-6 py-2 hover:border-cyan-500 transition-all duration-500">
    <p class="text-[10px] font-bold uppercase tracking-widest text-[var(--text-muted)] group-hover:text-cyan-500 transition-colors">
        {{ $label }}
    </p>

    <div class="mt-2 flex items-baseline gap-2">
        <span class="text-3xl font-black italic tracking-tighter">
            {{ $value }}
        </span>
        <span class="text-[9px] font-mono opacity-40 uppercase">
            {{ $unit }}
        </span>
    </div>
</div>
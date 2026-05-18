@props(['title', 'value', 'icon', 'trend', 'color'])

@php
    $colors = [
        'blue' => 'from-blue-500/20 to-blue-600/5 text-blue-400',
        'cyan' => 'from-cyan-500/20 to-cyan-600/5 text-cyan-400',
        'amber' => 'from-amber-500/20 to-amber-600/5 text-amber-400',
        'indigo' => 'from-indigo-500/20 to-indigo-600/5 text-indigo-400',
    ];
    $colorClass = $colors[$color] ?? $colors['blue'];
@endphp

<div class="card-glass rounded-3xl p-6 hover:border-brand-neon/30 transition-all group">
    <div class="flex items-start justify-between mb-4">
        <div class="p-3 rounded-2xl bg-gradient-to-br {{ $colorClass }}">
            <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
        </div>
        <span class="text-xs font-medium px-2 py-1 rounded-lg bg-green-500/10 text-green-400">
            {{ $trend }}
        </span>
    </div>
    <h4 class="text-slate-400 text-sm font-medium mb-1">{{ $title }}</h4>
    <p class="text-2xl font-bold text-white group-hover:text-brand-neon transition-colors">{{ $value }}</p>
</div>

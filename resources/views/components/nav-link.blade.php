@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}" 
   {{ $attributes->merge(['class' => 'flex items-center px-4 py-3 rounded-xl transition-all group ' . ($active ? 'nav-link-active text-brand-primary' : 'text-slate-400 hover:text-white hover:bg-white/5')]) }}>
    <i data-lucide="{{ $icon }}" class="w-5 h-5 mr-3 {{ $active ? 'text-brand-primary' : 'group-hover:text-brand-neon group-hover:scale-110' }} transition-all"></i>
    <span class="font-medium">{{ $slot }}</span>
</a>

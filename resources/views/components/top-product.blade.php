@props(['name', 'sales', 'price'])

<div class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/5 transition-all cursor-pointer">
    <div class="flex items-center">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-primary/20 to-brand-neon/20 flex items-center justify-center mr-4">
            <i data-lucide="image" class="w-6 h-6 text-brand-neon"></i>
        </div>
        <div>
            <h5 class="text-sm font-semibold text-white">{{ $name }}</h5>
            <p class="text-xs text-slate-400">{{ $price }}</p>
        </div>
    </div>
    <div class="text-right">
        <p class="text-sm font-bold text-white">{{ $sales }}</p>
        <p class="text-[10px] text-slate-500 uppercase">Terjual</p>
    </div>
</div>

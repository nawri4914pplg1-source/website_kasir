@props(['invoice', 'time', 'amount', 'status'])

<div class="flex items-center justify-between p-4 rounded-2xl border border-white/5 hover:border-white/10 hover:bg-white/5 transition-all">
    <div class="flex items-center">
        <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center mr-4">
            <i data-lucide="receipt" class="w-5 h-5 text-slate-400"></i>
        </div>
        <div>
            <h5 class="text-sm font-semibold text-white">{{ $invoice }}</h5>
            <p class="text-[10px] text-slate-500">{{ $time }}</p>
        </div>
    </div>
    <div class="text-right">
        <p class="text-sm font-bold text-white">{{ $amount }}</p>
        <span class="text-[10px] font-medium px-2 py-0.5 rounded bg-green-500/10 text-green-400">
            {{ $status }}
        </span>
    </div>
</div>

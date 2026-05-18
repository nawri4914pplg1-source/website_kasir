@extends('layouts.app')

@section('page_title', 'Data Penjualan')

@section('content')
<div class="mb-8">
    <h3 class="text-2xl font-bold text-white">Riwayat Transaksi</h3>
    <p class="text-slate-400">Seluruh data penjualan yang masuk ke sistem.</p>
</div>

<div class="card-glass rounded-3xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5 text-slate-400 text-sm uppercase tracking-wider">
                <th class="px-8 py-4 font-semibold">Invoice</th>
                <th class="px-8 py-4 font-semibold">Kasir</th>
                <th class="px-8 py-4 font-semibold">Tanggal</th>
                <th class="px-8 py-4 font-semibold">Total</th>
                <th class="px-8 py-4 font-semibold">Metode</th>
                <th class="px-8 py-4 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($sales as $sale)
            <tr class="hover:bg-white/5 transition-all group">
                <td class="px-8 py-6 text-brand-neon font-mono text-sm">
                    {{ $sale->invoice_number }}
                </td>
                <td class="px-8 py-6 text-white">
                    {{ $sale->user->name }}
                </td>
                <td class="px-8 py-6 text-slate-400 text-sm">
                    {{ $sale->created_at->format('d M Y, H:i') }}
                </td>
                <td class="px-8 py-6 text-white font-bold">
                    Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                </td>
                <td class="px-8 py-6">
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-blue-500/10 text-blue-400 uppercase">
                        {{ $sale->payment_method }}
                    </span>
                </td>
                <td class="px-8 py-6 text-right">
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('kasir.pos.receipt', $sale) }}" target="_blank" class="p-2 rounded-lg hover:bg-brand-neon/10 text-slate-400 hover:text-brand-neon transition-all">
                            <i data-lucide="printer" class="w-5 h-5"></i>
                        </a>
                        @if(Auth::user()->role === 'admin')
                        <form action="{{ route('admin.sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="p-2 rounded-lg hover:bg-red-500/10 text-slate-400 hover:text-red-500 transition-all">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

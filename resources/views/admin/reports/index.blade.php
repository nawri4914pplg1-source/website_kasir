@extends('layouts.app')

@section('page_title', 'Laporan Penjualan')

@section('content')
<div class="mb-8">
    <h3 class="text-2xl font-bold text-white">Laporan & Statistik</h3>
    <p class="text-slate-400">Analisa performa penjualan berdasarkan rentang waktu.</p>
</div>

<div class="card-glass rounded-3xl p-8 mb-8">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-6">
        <div>
            <label class="block text-sm text-slate-400 mb-2">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
        </div>
        <div>
            <label class="block text-sm text-slate-400 mb-2">Tanggal Selesai</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
        </div>
        <button type="submit" class="bg-brand-primary hover:bg-blue-600 text-white px-8 py-3 rounded-xl font-bold transition-all">
            Filter Laporan
        </button>
        <button type="button" onclick="window.print()" class="border border-white/10 hover:bg-white/5 text-white px-8 py-3 rounded-xl font-bold transition-all">
            Cetak PDF
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="card-glass rounded-3xl p-6 border-l-4 border-blue-500">
        <p class="text-slate-400 text-xs uppercase mb-1">Total Pendapatan</p>
        <p class="text-2xl font-bold text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="card-glass rounded-3xl p-6 border-l-4 border-cyan-500">
        <p class="text-slate-400 text-xs uppercase mb-1">Total Transaksi</p>
        <p class="text-2xl font-bold text-white">{{ $totalTransactions }}</p>
    </div>
    <div class="card-glass rounded-3xl p-6 border-l-4 border-purple-500">
        <p class="text-slate-400 text-xs uppercase mb-1">Total Pajak</p>
        <p class="text-2xl font-bold text-white">Rp {{ number_format($totalTax, 0, ',', '.') }}</p>
    </div>
</div>

<div class="card-glass rounded-3xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5 text-slate-400 text-sm uppercase tracking-wider">
                <th class="px-8 py-4 font-semibold">Tanggal</th>
                <th class="px-8 py-4 font-semibold">Invoice</th>
                <th class="px-8 py-4 font-semibold">Kasir</th>
                <th class="px-8 py-4 font-semibold text-right">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($sales as $sale)
            <tr class="hover:bg-white/5 transition-all">
                <td class="px-8 py-6 text-slate-400 text-sm">
                    {{ $sale->created_at->format('d/m/Y') }}
                </td>
                <td class="px-8 py-6 text-brand-neon font-mono">
                    {{ $sale->invoice_number }}
                </td>
                <td class="px-8 py-6 text-white">
                    {{ $sale->user->name }}
                </td>
                <td class="px-8 py-6 text-right text-white font-bold">
                    Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
    @media print {
        body * { visibility: hidden; background: white !important; color: black !important; }
        .card-glass { background: transparent !important; border: 1px solid #ddd !important; }
        #main-content, #main-content * { visibility: visible; }
        aside, header, form { display: none !important; }
    }
</style>
@endsection

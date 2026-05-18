@extends('layouts.app')

@section('page_title', 'Admin Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <x-stat-card title="Penjualan Hari Ini" value="Rp {{ number_format($todaySales, 0, ',', '.') }}" icon="trending-up" trend="Realtime" color="blue" />
    <x-stat-card title="Total Produk" value="{{ $totalProducts }}" icon="box" trend="Aktif" color="cyan" />
    <x-stat-card title="Stok Menipis" value="{{ $lowStockProducts }}" icon="alert-triangle" trend="Perlu Cek" color="amber" />
    <x-stat-card title="Total Petugas" value="{{ $totalCashiers }}" icon="users" trend="Kasir" color="indigo" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 card-glass rounded-3xl p-8">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-xl font-bold text-white">Statistik Penjualan</h3>
            <span class="text-xs text-slate-400">7 Hari Terakhir</span>
        </div>
        <div class="h-80">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="card-glass rounded-3xl p-8">
        <h3 class="text-xl font-bold text-white mb-8">Produk Terlaris</h3>
        <div class="space-y-6">
            @forelse($topProducts as $product)
                <x-top-product name="{{ $product->name }}" sales="{{ $product->total_sold }}" price="Rp {{ number_format($product->price, 0, ',', '.') }}" />
            @empty
                <p class="text-slate-500 text-center py-10 italic">Belum ada data penjualan.</p>
            @endforelse
        </div>
        <a href="{{ route('admin.products.index') }}" class="block text-center w-full mt-10 py-3 text-brand-neon font-medium border border-brand-neon/20 rounded-xl hover:bg-brand-neon/5 transition-all">
            Lihat Semua Produk
        </a>
    </div>
</div>

<div class="mt-10">
    <h3 class="text-xl font-bold text-white mb-6">Transaksi Terbaru</h3>
    <div class="card-glass rounded-3xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-slate-400 uppercase tracking-wider">
                <tr>
                    <th class="px-8 py-4">Invoice</th>
                    <th class="px-8 py-4">Kasir</th>
                    <th class="px-8 py-4">Waktu</th>
                    <th class="px-8 py-4 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($recentSales as $sale)
                <tr class="hover:bg-white/5 transition-all">
                    <td class="px-8 py-4 text-brand-neon font-mono">{{ $sale->invoice_number }}</td>
                    <td class="px-8 py-4 text-white">{{ $sale->user->name }}</td>
                    <td class="px-8 py-4 text-slate-400">{{ $sale->created_at->diffForHumans() }}</td>
                    <td class="px-8 py-4 text-right text-white font-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Penjualan',
                    data: @json($values),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#00f2ff',
                    pointBorderColor: '#fff',
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                }
            }
        });
    });
</script>
@endsection

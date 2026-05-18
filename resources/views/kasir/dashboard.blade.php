@extends('layouts.app')

@section('page_title', 'Kasir Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <x-stat-card title="Transaksi Hari Ini" value="{{ $todayTransactions }}" icon="shopping-bag" trend="Realtime" color="blue" />
    <x-stat-card title="Produk Terjual" value="{{ $todaySold }}" icon="package" trend="Items" color="cyan" />
    <x-stat-card title="Jam Kerja" value="{{ now()->format('H:i') }}" icon="clock" trend="On Shift" color="indigo" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Quick Actions -->
    <div class="card-glass rounded-3xl p-8 flex flex-col items-center justify-center text-center">
        <div class="w-20 h-20 rounded-full bg-brand-primary/20 flex items-center justify-center mb-6 neon-shadow">
            <i data-lucide="plus-circle" class="w-10 h-10 text-brand-primary"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Mulai Transaksi Baru</h3>
        <p class="text-slate-400 mb-8 max-w-sm">Buka halaman kasir untuk mulai memproses pesanan pelanggan dengan cepat dan efisien.</p>
        <a href="{{ route('kasir.pos.index') }}" class="bg-brand-primary hover:bg-blue-600 text-white font-bold py-4 px-10 rounded-2xl shadow-lg shadow-blue-500/20 transition-all transform hover:-translate-y-1">
            Buka Menu Kasir
        </a>
    </div>

    <!-- Recent Transactions -->
    <div class="card-glass rounded-3xl p-8">
        <h3 class="text-xl font-bold text-white mb-8">Riwayat Terbaru Saya</h3>
        <div class="space-y-4">
            @forelse($recentSales as $sale)
                <x-recent-sale invoice="{{ $sale->invoice_number }}" time="{{ $sale->created_at->diffForHumans() }}" amount="Rp {{ number_format($sale->total_price, 0, ',', '.') }}" status="Success" />
            @empty
                <p class="text-slate-500 text-center py-10 italic">Belum ada transaksi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

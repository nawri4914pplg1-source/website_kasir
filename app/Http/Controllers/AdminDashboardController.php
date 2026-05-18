<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $todaySales = Sale::whereDate('created_at', now()->today())->sum('total_price');
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereRaw('stock <= min_stock')->count();
        $totalCashiers = User::where('role', 'kasir')->count();

        $recentSales = Sale::with('user')->latest()->take(5)->get();
        
        // Data for chart (last 7 days)
        $chartData = Sale::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
        ->where('created_at', '>=', now()->subDays(6))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $labels = [];
        $values = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('D');
            $found = $chartData->where('date', $date)->first();
            $values[] = $found ? $found->total : 0;
        }

        $topProducts = Product::select('products.*', DB::raw('SUM(sale_details.quantity) as total_sold'))
            ->join('sale_details', 'products.id', '=', 'sale_details.product_id')
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales', 
            'totalProducts', 
            'lowStockProducts', 
            'totalCashiers', 
            'recentSales',
            'labels',
            'values',
            'topProducts'
        ));
    }
}

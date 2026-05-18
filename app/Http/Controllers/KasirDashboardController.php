<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $todayTransactions = Sale::where('user_id', $userId)
            ->whereDate('created_at', now()->today())
            ->count();
        
        $todaySold = SaleDetail::whereHas('sale', function($q) use ($userId) {
                $q->where('user_id', $userId)->whereDate('created_at', now()->today());
            })->sum('quantity');

        $recentSales = Sale::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact('todayTransactions', 'todaySold', 'recentSales'));
    }
}

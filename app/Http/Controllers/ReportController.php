<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $sales = Sale::with('user')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $totalRevenue = $sales->sum('total_price');
        $totalTransactions = $sales->count();
        $totalTax = $sales->sum('tax');

        return view('admin.reports.index', compact('sales', 'startDate', 'endDate', 'totalRevenue', 'totalTransactions', 'totalTax'));
    }
}

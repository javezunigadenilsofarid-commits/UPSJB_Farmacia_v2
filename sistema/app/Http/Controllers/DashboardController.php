<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $salesToday = Sale::whereDate('date', today());

        $todayCount  = (clone $salesToday)->count();
        $todayAmount = (clone $salesToday)->sum('total');

        $monthAmount = Sale::whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total');

        $totalCustomers = Customer::count();
        $totalMedicines = Medicine::count();

        $lowStockCount = Medicine::where('stock', '<=', 10)->count();

        $recentSales = Sale::with(['customer', 'user'])
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $lowStock = Medicine::where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('principal.dashboard.index', compact(
            'todayCount', 'todayAmount', 'monthAmount',
            'totalCustomers', 'totalMedicines', 'lowStockCount',
            'recentSales', 'lowStock'
        ));
    }
}
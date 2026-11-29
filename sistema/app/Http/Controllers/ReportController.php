<?php

namespace App\Http\Controllers;

use App\Models\DetailSale;
use App\Models\Medicine;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to'   => 'nullable|date|after_or_equal:from',
        ]);

        $from = Carbon::parse($request->input('from', now()->startOfMonth()))->startOfDay();
        $to   = Carbon::parse($request->input('to', now()))->endOfDay();

        $range = fn () => Sale::whereBetween('date', [$from, $to]);

        $totalSales  = $range()->count();
        $totalAmount = $range()->sum('total');
        $totalIgv    = $range()->sum('igv');

        $salesByDay = $range()
            ->selectRaw('DATE(date) as day, COUNT(*) as qty, SUM(total) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $topMedicines = DetailSale::join('sales', 'sales.id', '=', 'detail_sales.sale_id')
            ->join('medicines', 'medicines.id', '=', 'detail_sales.medicine_id')
            ->whereBetween('sales.date', [$from, $to])
            ->selectRaw('medicines.name, SUM(detail_sales.amount) as units, SUM(detail_sales.subtotal) as revenue')
            ->groupBy('medicines.id', 'medicines.name')
            ->orderByDesc('units')
            ->limit(5)
            ->get();

        $lowStock = Medicine::where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit(10)
            ->get();

        $expiring = collect();

        return view('principal.reports.index', compact(
            'from', 'to', 'totalSales', 'totalAmount', 'totalIgv',
            'salesByDay', 'topMedicines', 'lowStock', 'expiring'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DetailSale;
use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
{
    $sales = Sale::with(['customer', 'user'])->orderBy('id', 'desc')->get();

    return view('management.sales.index', compact('sales'));
}

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $medicines = Medicine::where('stock', '>', 0)->orderBy('name')->get();

        return view('management.sales.create', compact('customers', 'medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'         => 'required|exists:customers,id',
            'items'               => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.amount'      => 'required|integer|min:1',
        ], [
            'items.required' => 'Agrega al menos un medicamento a la venta.',
            'items.min'      => 'Agrega al menos un medicamento a la venta.',
        ]);

        // Si el mismo medicamento se repite, se suman las cantidades
        $items = collect($request->items)
            ->groupBy('medicine_id')
            ->map(fn ($rows) => (int) $rows->sum('amount'));

        $sale = DB::transaction(function () use ($request, $items) {
            $medicines = Medicine::whereIn('id', $items->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $lines = [];

            foreach ($items as $medicineId => $amount) {
                $medicine = $medicines[$medicineId];

                if ($medicine->stock < $amount) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para {$medicine->name} (disponible: {$medicine->stock}).",
                    ]);
                }

                $subtotal = round($medicine->price * $amount, 2);
                $total += $subtotal;

                $lines[] = [
                    'medicine'   => $medicine,
                    'amount'     => $amount,
                    'price_unit' => $medicine->price,
                    'subtotal'   => $subtotal,
                ];
            }

            // Los precios ya incluyen IGV (18%)
            $igv = round($total - ($total / 1.18), 2);

            $sale = Sale::create([
                'user_id'     => Auth::id(),
                'customer_id' => $request->customer_id,
                'date'        => now(),
                'total'       => $total,
                'igv'         => $igv,
            ]);

            foreach ($lines as $line) {
                DetailSale::create([
                    'sale_id'     => $sale->id,
                    'medicine_id' => $line['medicine']->id,
                    'amount'      => $line['amount'],
                    'price_unit'  => $line['price_unit'],
                    'subtotal'    => $line['subtotal'],
                ]);

                $line['medicine']->decrement('stock', $line['amount']);
            }

            return $sale;
        });

        return to_route('sales.show', $sale)->with('ok', 'Venta registrada');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'details.medicine']);

        return view('management.sales.show', compact('sale'));
    }
}

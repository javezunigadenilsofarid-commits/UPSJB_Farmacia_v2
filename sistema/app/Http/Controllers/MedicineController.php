<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::with('category')->orderByDesc('id')->get();

        return view('management.medicines.index', compact('medicines'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $medicine = new Medicine();

        return view('management.medicines.create', compact('medicine', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:120'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        Medicine::create($data);

        return redirect()
            ->route('medicines.index')
            ->with('ok', 'Medicamento registrado correctamente.');
    }

    public function edit(Medicine $medicine)
    {
        $categories = Category::orderBy('name')->get();

        return view('management.medicines.edit', compact('medicine', 'categories'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:120'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        $medicine->update($data);

        return redirect()
            ->route('medicines.index')
            ->with('ok', 'Medicamento actualizado correctamente.');
    }

    public function destroy(Medicine $medicine)
    {
        try {
            $medicine->delete();

            return redirect()
                ->route('medicines.index')
                ->with('ok', 'Medicamento eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('medicines.index')
                ->with('error', 'No se puede eliminar el medicamento porque tiene registros asociados.');
        }
    }
}
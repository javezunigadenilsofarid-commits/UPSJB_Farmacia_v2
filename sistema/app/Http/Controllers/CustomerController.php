<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('id', 'desc')->get();

        return view('management.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('management.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|max:150',
            'dni'   => 'required|digits:8|unique:customers,dni',
            'phone' => 'required|digits:9',
            'age'   => 'required|integer|min:0|max:120',
        ]);

        Customer::create($validated);

        return to_route('customers.index')->with('ok', 'Cliente registrado');
    }

    public function edit(Customer $customer)
    {
        return view('management.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'  => 'required|max:150',
            'dni'   => 'required|digits:8|unique:customers,dni,' . $customer->id,
            'phone' => 'required|digits:9',
            'age'   => 'required|integer|min:0|max:120',
        ]);

        $customer->update($validated);

        return to_route('customers.index')->with('ok', 'Cliente actualizado');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return to_route('customers.index')->with('ok', 'Cliente eliminado');
    }
}

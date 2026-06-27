<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

public function store(Request $request)
{
    $last = Customer::latest()->first();
    $number = $last ? ((int) substr($last->customer_code, 1)) + 1 : 1;
    $code = 'C' . str_pad($number, 4, '0', STR_PAD_LEFT);

    Customer::create([
        'customer_code' => $code,
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address
    ]);

    return redirect('/customers');
}

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request,$id)
    {
        $customer = Customer::findOrFail($id);

        $customer->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        return redirect('/customers');
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();

        return redirect('/customers');
    }
}
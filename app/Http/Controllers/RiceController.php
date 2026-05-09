<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rice;

class RiceController extends Controller
{
    public function index()
    {
        $rices = Rice::latest()->get();
        return view('rices.index', compact('rices'));
    }

    public function create()
    {
        return view('rices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
        ]);

        Rice::create($request->all());

        return redirect()->route('rices.index')->with('success', 'Rice added successfully.');
    }

    public function edit(Rice $rice)
    {
        return view('rices.edit', compact('rice'));
    }

    public function update(Request $request, Rice $rice)
    {
        $request->validate([
            'name' => 'required',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
        ]);

        $rice->update($request->all());

        return redirect()->route('rices.index')->with('success', 'Rice updated successfully.');
    }

    public function destroy(Rice $rice)
    {
        $rice->delete();

        return redirect()->route('rices.index')->with('success', 'Rice deleted successfully.');
    }
    //
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calculator;

class CalculatorController extends Controller
{
    public function index()
    {
        $calculators = Calculator::withCount('devices')->get();
        return view('calculators.index', compact('calculators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'calculator_id' => 'required|string|unique:calculators,calculator_id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Calculator::create($request->all());

        return redirect()->route('calculators.index')
            ->with('success', 'Calculator created successfully');
    }

    public function update(Request $request, Calculator $calculator)
    {
        $request->validate([
            'calculator_id' => 'required|string|unique:calculators,calculator_id,' . $calculator->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $calculator->update($request->all());

        return redirect()->route('calculators.index')
            ->with('success', 'Calculator updated successfully');
    }

    public function destroy(Calculator $calculator)
    {
        $calculator->delete();

        return redirect()->route('calculators.index')
            ->with('success', 'Calculator deleted successfully');
    }

    public function setDefault(Calculator $calculator)
    {
        Calculator::where('is_default', true)->update(['is_default' => false]);
        $calculator->update(['is_default' => true]);

        return redirect()->route('calculators.index')
            ->with('success', 'Default calculator set successfully');
    }
}

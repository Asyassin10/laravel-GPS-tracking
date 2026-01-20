<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Calculator;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('calculator')->withCount('trips')->get();
        $calculators = Calculator::all();
        return view('devices.index', compact('devices', 'calculators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string|unique:devices,device_id',
            'name' => 'required|string|max:255',
            'ident' => 'nullable|string',
            'calculator_id' => 'nullable|exists:calculators,id',
        ]);

        Device::create($request->all());

        return redirect()->route('devices.index')
            ->with('success', 'Device created successfully');
    }

    public function update(Request $request, Device $device)
    {
        $request->validate([
            'device_id' => 'required|string|unique:devices,device_id,' . $device->id,
            'name' => 'required|string|max:255',
            'ident' => 'nullable|string',
            'calculator_id' => 'nullable|exists:calculators,id',
        ]);

        $device->update($request->all());

        return redirect()->route('devices.index')
            ->with('success', 'Device updated successfully');
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()->route('devices.index')
            ->with('success', 'Device deleted successfully');
    }
}

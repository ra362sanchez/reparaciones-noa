<?php

namespace App\Http\Controllers;

use App\Models\DeviceType;
use Illuminate\Http\Request;

class DeviceTypeController extends Controller
{
    public function index()
    {
        return view('workshop_config.device_types.index');
    }

    public function getTypes()
    {
        return response()->json(DeviceType::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:device_types,name',
        ]);

        // If this is being set as default, unset others
        if ($request->boolean('is_default')) {
            DeviceType::where('is_default', true)->update(['is_default' => false]);
        }

        $deviceType = DeviceType::create([
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->boolean('active', true),
            'is_default'  => $request->boolean('is_default', false),
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'Tipo de Equipo creado con éxito.',
            'device_type' => $deviceType,
        ]);
    }

    public function update(Request $request, DeviceType $deviceType)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:device_types,name,' . $deviceType->id,
        ]);

        if ($request->boolean('is_default')) {
            DeviceType::where('is_default', true)->where('id', '!=', $deviceType->id)->update(['is_default' => false]);
        }

        $deviceType->update([
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->boolean('active', true),
            'is_default'  => $request->boolean('is_default', false),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tipo de Equipo actualizado correctamente.',
        ]);
    }

    public function destroy(DeviceType $deviceType)
    {
        $deviceType->delete();
        return response()->json([
            'success' => true,
            'message' => 'Tipo de Equipo eliminado.',
        ]);
    }
}

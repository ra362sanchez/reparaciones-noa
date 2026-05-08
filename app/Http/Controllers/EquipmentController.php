<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index()
    {
        $brands = \App\Models\Brand::where('active', true)->get();
        $deviceTypes = \App\Models\DeviceType::where('active', true)->get();
        $deviceModels = \App\Models\DeviceModel::where('active', true)->get();
        $equipment = Equipment::with(['brand', 'deviceModel', 'deviceType', 'client'])->get();

        return view('service_center.equipment.index', compact('brands', 'deviceTypes', 'deviceModels', 'equipment'));
    }

    public function search(Request $request)
    {
        $q = $request->query('q');
        if (!$q) return response()->json(['equipment' => []]);

        $equipment = Equipment::with(['brand', 'deviceModel', 'deviceType', 'client'])
            ->where('serial_number', 'LIKE', "%{$q}%")
            ->orWhere('identifier', 'LIKE', "%{$q}%")
            ->orWhereHas('brand', function($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%");
            })
            ->orWhereHas('deviceModel', function($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%");
            })
            ->get()
            ->map(function($e) {
                return [
                    'id' => $e->id,
                    'full_name' => "{$e->brand->name} {$e->deviceModel->name} ({$e->serial_number})",
                    'serial_number' => $e->serial_number,
                    'identifier' => $e->identifier,
                    'client_id' => $e->client_id,
                    'client_name' => $e->client ? ($e->client->name . ' ' . ($e->client->surname ?? '')) : 'S/C'
                ];
            });

        return response()->json(['equipment' => $equipment]);
    }

    public function store(Request $request)
    {
        $rules = [
            'client_id' => 'required|exists:clients,id',
            'brand_id' => 'required|exists:brands,id',
            'device_model_id' => 'required|exists:device_models,id',
            'device_type_id' => 'required|exists:device_types,id',
            'identifier' => 'nullable|string',
            'observations' => 'nullable|string',
        ];

        // Conditional uniqueness for serial_number
        if ($request->serial_number === 'GENERICO') {
            $rules['serial_number'] = 'required|string';
        } else {
            $rules['serial_number'] = 'required|string|unique:equipment,serial_number';
        }

        $validated = $request->validate($rules);

        try {
            $equipment = Equipment::create($validated);

            if ($request->wantsJson()) {
                $equipment->load(['brand', 'deviceModel', 'deviceType']);
                return response()->json([
                    'success' => true,
                    'message' => 'Equipo guardado correctamente',
                    'equipment' => $equipment
                ]);
            }

            return redirect()->route('equipment.index')->with('success', 'Equipo creado correctamente');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar el equipo: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Error al guardar el equipo');
        }
    }
    public function update(Request $request, Equipment $equipment)
    {
        $rules = [
            'brand_id' => 'required|exists:brands,id',
            'device_model_id' => 'required|exists:device_models,id',
            'device_type_id' => 'required|exists:device_types,id',
            'identifier' => 'nullable|string',
            'observations' => 'nullable|string',
        ];

        if ($request->serial_number === 'GENERICO') {
            $rules['serial_number'] = 'required|string';
        } else {
            $rules['serial_number'] = 'required|string|unique:equipment,serial_number,' . $equipment->id;
        }

        $validated = $request->validate($rules);

        try {
            $equipment->update($validated);

            if ($request->wantsJson()) {
                $equipment->load(['brand', 'deviceModel', 'deviceType']);
                return response()->json([
                    'success' => true,
                    'message' => 'Equipo actualizado correctamente',
                    'equipment' => $equipment
                ]);
            }

            return redirect()->route('equipment.index')->with('success', 'Equipo actualizado correctamente');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el equipo: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Error al actualizar el equipo');
        }
    }

    public function destroy(Equipment $equipment)
    {
        try {
            $equipment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Equipo eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el equipo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function history(Equipment $equipment)
    {
        try {
            $equipment->load(['brand', 'deviceModel', 'deviceType']);
            $workOrders = $equipment->workOrders()
                ->with(['client', 'branch'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'equipment' => $equipment,
                'workOrders' => $workOrders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el historial: ' . $e->getMessage()
            ], 500);
        }
    }
}

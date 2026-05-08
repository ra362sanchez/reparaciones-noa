<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\DeviceType;
use App\Models\DeviceModel;

class QuickCreateController extends Controller
{
    public function storeBrand(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
        ]);

        try {
            $brand = Brand::create([
                'name' => $validated['name'],
                'active' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Marca guardada correctamente',
                'brand' => $brand
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la marca: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeDeviceType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:device_types,name',
        ]);

        try {
            $type = DeviceType::create([
                'name' => $validated['name'],
                'active' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tipo guardado correctamente',
                'type' => $type
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el tipo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeDeviceModel(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
        ]);

        // Check for unique name within the same brand
        $exists = DeviceModel::where('brand_id', $validated['brand_id'])
            ->where('name', $validated['name'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Este modelo ya existe para esta marca'
            ], 422);
        }

        try {
            $model = DeviceModel::create([
                'brand_id' => $validated['brand_id'],
                'name' => $validated['name'],
                'active' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Modelo guardado correctamente',
                'model' => $model
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el modelo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function listBrands()
    {
        return response()->json(Brand::where('active', true)->get());
    }

    public function listDeviceTypes()
    {
        return response()->json(DeviceType::where('active', true)->get());
    }

    public function listDeviceModels()
    {
        return response()->json(DeviceModel::where('active', true)->get());
    }
}

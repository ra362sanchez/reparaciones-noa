<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BrandModelController extends Controller
{
    public function index()
    {
        $brands = \App\Models\Brand::orderBy('name')->get();
        return view('workshop_config.brands.index', compact('brands'));
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'models' => 'nullable|array',
            'models.*.name' => 'required|string|max:255',
        ]);
        
        $brand = \App\Models\Brand::create([
            'name' => $request->name,
            'active' => $request->has('active') ? $request->active : true
        ]);

        if ($request->has('models')) {
            foreach ($request->models as $modelData) {
                \App\Models\DeviceModel::create([
                    'brand_id' => $brand->id,
                    'name' => $modelData['name'],
                    'active' => isset($modelData['active']) ? $modelData['active'] : true
                ]);
            }
        }

        // Return the brand with models for the frontend to update its state
        $brand->load('models');

        return response()->json(['success' => true, 'brand' => $brand]);
    }

    public function edit($id)
    {
        $brand = \App\Models\Brand::findOrFail($id);
        $models = \App\Models\DeviceModel::where('brand_id', $id)->orderBy('name')->get();

        return view('workshop_config.brands.edit', compact('brand', 'models'));
    }

    public function update(Request $request, $id)
    {
        $brand = \App\Models\Brand::find($id);
        if ($brand) {
            $brand->update([
                'name' => $request->name,
                'active' => $request->active
            ]);

            // Synchronize models if present in the request
            if ($request->has('models')) {
                foreach ($request->models as $modelData) {
                    if (isset($modelData['id']) && $modelData['id']) {
                        // Update existing model
                        $model = \App\Models\DeviceModel::find($modelData['id']);
                        if ($model) {
                            $model->update([
                                'name' => $modelData['name'],
                                'active' => isset($modelData['active']) ? $modelData['active'] : true
                            ]);
                        }
                    } else {
                        // Create new model
                        \App\Models\DeviceModel::create([
                            'brand_id' => $brand->id,
                            'name' => $modelData['name'],
                            'active' => isset($modelData['active']) ? $modelData['active'] : true
                        ]);
                    }
                }
            }
        }
        
        $brand->load('models');
        return response()->json(['success' => true, 'brand' => $brand, 'message' => 'Marca guardada correctamente']);
    }

    public function destroyBrand($id)
    {
        $brand = \App\Models\Brand::find($id);
        if ($brand) {
            $brand->delete();
        }
        return response()->json(['success' => true]);
    }

    public function getModels($brandId)
    {
        $models = \App\Models\DeviceModel::where('brand_id', $brandId)->get();
        return response()->json(['success' => true, 'models' => $models]);
    }

    public function storeModel(Request $request, $brandId)
    {
        $model = \App\Models\DeviceModel::create([
            'brand_id' => $brandId,
            'name' => $request->name,
            'active' => $request->has('active') ? $request->active : true
        ]);
        return response()->json(['success' => true, 'model' => $model]);
    }

    public function updateModel(Request $request, $id)
    {
        $model = \App\Models\DeviceModel::find($id);
        if ($model) {
            $model->update($request->only(['name', 'active']));
            return response()->json(['success' => true, 'model' => $model]);
        }
        return response()->json(['success' => false], 404);
    }

    public function destroyModel($id)
    {
        $model = \App\Models\DeviceModel::find($id);
        if ($model) {
            $model->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }
}

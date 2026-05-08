<?php

namespace App\Http\Controllers;

use App\Models\Accessory;
use Illuminate\Http\Request;

class AccessoryController extends Controller
{
    public function index()
    {
        return view('workshop_config.accessories.index');
    }

    public function getAccessories()
    {
        return response()->json([
            'success' => true,
            'accessories' => Accessory::orderBy('name', 'asc')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:accessories',
        ]);

        $accessory = Accessory::create(['name' => $request->name]);

        return response()->json([
            'success' => true,
            'accessory' => $accessory,
            'message' => 'Accesorio creado correctamente.'
        ]);
    }

    public function update(Request $request, Accessory $accessory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:accessories,name,' . $accessory->id,
        ]);

        $accessory->update(['name' => $request->name]);

        return response()->json([
            'success' => true,
            'message' => 'Accesorio actualizado correctamente.'
        ]);
    }

    public function destroy(Accessory $accessory)
    {
        $accessory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Accesorio eliminado correctamente.'
        ]);
    }
}

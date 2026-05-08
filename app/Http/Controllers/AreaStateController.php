<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\AreaState;
use Illuminate\Http\Request;

class AreaStateController extends Controller
{
    public function store(Request $request, Area $area)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);

        $state = $area->states()->create($request->all());

        return response()->json(['success' => true, 'state' => $state]);
    }

    public function update(Request $request, AreaState $areaState)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);

        $areaState->update($request->all());

        return response()->json(['success' => true]);
    }

    public function destroy(AreaState $areaState)
    {
        $areaState->delete();
        return response()->json(['success' => true]);
    }
}

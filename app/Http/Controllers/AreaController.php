<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\User;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        return view('workshop_config.areas.index');
    }

    public function getAreas()
    {
        return response()->json([
            'success' => true,
            'areas' => Area::orderBy('order', 'asc')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:areas',
            'order' => 'required|integer',
        ]);

        $area = Area::create([
            'name' => $request->name,
            'order' => $request->order,
        ]);

        return response()->json([
            'success' => true,
            'area' => $area,
            'message' => 'Área creada correctamente.'
        ]);
    }

    public function update(Request $request, Area $area)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:areas,name,' . $area->id,
            'order' => 'required|integer',
        ]);

        $area->update([
            'name' => $request->name,
            'order' => $request->order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Área actualizada correctamente.'
        ]);
    }

    public function destroy(Area $area)
    {
        $area->delete();

        return response()->json([
            'success' => true,
            'message' => 'Área eliminada correctamente.'
        ]);
    }

    public function getStates(Area $area)
    {
        return response()->json([
            'success' => true,
            'states' => $area->states()->get()
        ]);
    }

    public function getUsers(Area $area)
    {
        $allUsers = User::select('id', 'name', 'surname', 'email')->get();
        $assignedIds = $area->users()->pluck('users.id')->toArray();

        $usersData = $allUsers->map(function($user) use ($assignedIds) {
            return [
                'id' => $user->id,
                'name' => trim($user->name . ' ' . $user->surname),
                'email' => $user->email,
                'is_assigned' => in_array($user->id, $assignedIds)
            ];
        });

        return response()->json([
            'success' => true,
            'users' => $usersData
        ]);
    }

    public function toggleUser(Request $request, Area $area)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'assign' => 'required|boolean'
        ]);

        if ($request->assign) {
            $area->users()->syncWithoutDetaching([$request->user_id]);
        } else {
            $area->users()->detach($request->user_id);
        }

        return response()->json(['success' => true]);
    }
}

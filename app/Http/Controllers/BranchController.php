<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\User;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::with('users')->get();
        $allUsers = User::all();
        return view('branches.index', compact('branches', 'allUsers'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'country'   => 'nullable|string|max:255',
            'state'     => 'nullable|string|max:255',
            'city'      => 'nullable|string|max:255',
            'address'   => 'nullable|string|max:255',
            'zip_code'  => 'nullable|string|max:20',
            'phone'     => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        Branch::create($validated);

        return response()->json(['ok' => true]);
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'country'   => 'nullable|string|max:255',
            'state'     => 'nullable|string|max:255',
            'city'      => 'nullable|string|max:255',
            'address'   => 'nullable|string|max:255',
            'zip_code'  => 'nullable|string|max:20',
            'phone'     => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $branch->update($validated);

        return response()->json(['ok' => true]);
    }

    public function destroy(Branch $branch)
    {
        // Check if there are related products or orders if necessary
        // For now, simple delete
        $branch->delete();

        return response()->json(['ok' => true]);
    }

    public function syncUsers(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);
        $validated = $request->validate([
            'users'   => 'present|array',
            'users.*' => 'integer|exists:users,id',
        ]);
        $branch->users()->sync($validated['users']);
        return response()->json(['ok' => true]);
    }
}

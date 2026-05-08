<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::with(['branches', 'accessLevel'])->get();
        $allBranches = \App\Models\Branch::all();
        $accessLevels = \App\Models\AccessLevel::where('active', true)->get();
        return view('users.index', compact('users', 'allBranches', 'accessLevels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'role' => 'required|string',
            'access_level_id' => 'nullable|exists:access_levels,id',
            'access' => 'boolean',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'photo' => 'nullable|image|max:2048',
            'branches' => 'nullable|array',
            'branches.*' => 'exists:branches,id',
        ]);

        $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('users', 'public');
            $validated['photo_path'] = $path;
        }

        $validated['access'] = $request->has('access');

        $user = \App\Models\User::create($validated);

        if ($request->has('branches')) {
            $user->branches()->sync($request->branches);
        }

        return redirect()->route('sistema.users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        // Validate — skip password validation if field is empty
        $rules = [
            'name'     => 'required|string|max:255',
            'surname'  => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role'            => 'required|string',
            'access_level_id' => 'nullable|exists:access_levels,id',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'photo'    => 'nullable|image|max:2048',
            'branches' => 'nullable|array',
            'branches.*' => 'exists:branches,id',
        ];

        // Only validate password if user actually typed something
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $validated = $request->validate($rules);

        // Handle password
        if ($request->filled('password')) {
            $validated['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            if ($user->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('users', 'public');
        }

        // Checkbox: present = true, absent = false
        $validated['access'] = $request->boolean('access');

        $user->update($validated);
        $user->branches()->sync($request->input('branches', []));

        return redirect()->route('sistema.users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();

        return redirect()->route('sistema.users.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function syncBranches(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $validated = $request->validate([
            'branches'   => 'present|array',
            'branches.*' => 'integer|exists:branches,id',
        ]);
        $user->branches()->sync($validated['branches']);
        return response()->json(['ok' => true]);
    }

    public function export(string $format)
    {
        $users = \App\Models\User::all();

        if ($format === 'excel') {
            $filename = 'usuarios_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];
            $callback = function () use ($users) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF"); // BOM UTF-8
                fputcsv($file, ['Nombre', 'Apellido', 'Usuario', 'Correo', 'Teléfono', 'Nivel de Acceso', 'Estado'], ';');
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->name,
                        $user->surname ?? '',
                        $user->username ?? '',
                        $user->email,
                        $user->phone ?? '',
                        $user->role ?? '',
                        $user->access ? 'Activo' : 'Inactivo',
                    ], ';');
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        // PDF — printable HTML view
        return view('users.export-pdf', compact('users'));
    }
}

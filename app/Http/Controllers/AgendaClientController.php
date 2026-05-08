<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class AgendaClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        $clientsPersonaCount = Client::where('type', 'Persona')->count();
        $clientsEmpresaCount = Client::where('type', 'Empresa')->count();

        return view('agenda.clients.index', compact('clients', 'clientsPersonaCount', 'clientsEmpresaCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'         => 'required|in:Persona,Empresa,Persona Física,Persona Moral',
            'name'         => 'required|string|max:255',
            'surname'      => 'nullable|string|max:255',
            'curp'         => 'nullable|string|max:18',
            'gender'       => 'nullable|string|max:20',
            'birthdate'    => 'nullable|date',
            'notes'        => 'nullable|string',
            'photo'        => 'nullable|image|max:2048',
            'country'      => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'city'         => 'nullable|string|max:100',
            'address'      => 'nullable|string|max:255',
            'zip_code'     => 'nullable|string|max:10',
            'phone'        => 'nullable|string|max:20',
            'mobile'       => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:255',
            'website'      => 'nullable|string|max:255',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('clients', 'public');
        }

        // Map frontend types to backend types if necessary
        // In this case, we allow Persona Física/Moral in validation directly
        
        $client = Client::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'client' => $client
            ]);
        }

        return redirect()->route('agenda.clients.index')->with('success', 'Cliente creado exitosamente.');
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'type'         => 'required|in:Persona,Empresa,Persona Física,Persona Moral',
            'name'         => 'required|string|max:255',
            'surname'      => 'nullable|string|max:255',
            'curp'         => 'nullable|string|max:18',
            'gender'       => 'nullable|string|max:20',
            'birthdate'    => 'nullable|date',
            'notes'        => 'nullable|string',
            'photo'        => 'nullable|image|max:2048',
            'country'      => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'city'         => 'nullable|string|max:100',
            'address'      => 'nullable|string|max:255',
            'zip_code'     => 'nullable|string|max:10',
            'phone'        => 'nullable|string|max:20',
            'mobile'       => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:255',
            'website'      => 'nullable|string|max:255',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('clients', 'public');
        }

        $client->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'client' => $client
            ]);
        }

        return redirect()->route('agenda.clients.index')->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cliente eliminado correctamente.'
        ]);
    }
}

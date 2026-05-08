<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('service_center.clients.index', compact('clients'));
    }

    public function activity(Client $client)
    {
        $client->load(['workOrders.client', 'workOrders.equipment.brand', 'workOrders.equipment.deviceModel', 'workOrders.equipment.deviceType', 'workOrders.branch', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        return view('service_center.clients.activity', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'type'    => 'required|string|max:50',
            'name'    => 'required|string|max:100',
            'surname' => 'nullable|string|max:100',
            'curp'    => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string',
            'email'   => 'nullable|email|max:100',
            'phone'   => 'nullable|string|max:20',
            'mobile'  => 'nullable|string|max:20',
        ]);

        $client->update($request->only([
            'type', 'name', 'surname', 'curp', 'address', 'notes', 'email', 'phone', 'mobile'
        ]));

        return response()->json(['success' => true, 'client' => $client->fresh()]);
    }

    public function search(Request $request)
    {
        $q = $request->query('q');
        if (!$q) return response()->json(['success' => true, 'clients' => []]);

        $clients = Client::where('name', 'LIKE', "%{$q}%")
            ->orWhere('surname', 'LIKE', "%{$q}%")
            ->orWhere('curp', 'LIKE', "%{$q}%")
            ->orWhere('phone', 'LIKE', "%{$q}%")
            ->limit(10)
            ->get()
            ->map(function($c) {
                return [
                    'id' => $c->id,
                    'full_name' => $c->name . ' ' . ($c->surname ?? ''),
                    'curp' => $c->curp
                ];
            });

        return response()->json([
            'success' => true,
            'clients' => $clients
        ]);
    }
}

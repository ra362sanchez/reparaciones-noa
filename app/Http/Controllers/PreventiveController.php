<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Equipment;
use App\Models\Preventive;

class PreventiveController extends Controller
{
    private function mapPreventive(Preventive $p): array
    {
        return [
            'id'               => $p->id,
            'client_id'        => $p->client_id,
            'equipment_id'     => $p->equipment_id,
            'client_name'      => $p->client->name . ' ' . ($p->client->surname ?? ''),
            'serial_number'    => $p->equipment->serial_number,
            'brand_model'      => ($p->equipment->brand?->name ?? '') . ' ' . ($p->equipment->deviceModel?->name ?? ''),
            'job'              => $p->job,
            'start_date'       => $p->start_date ? \Carbon\Carbon::parse($p->start_date)->format('Y-m-d') : null,
            'fixed'            => (bool) $p->fixed,
            'years'            => $p->years ?? 0,
            'months'           => $p->months ?? 0,
            'days'             => $p->days ?? 0,
            'maintenance_date' => $p->maintenance_date->format('d/m/Y'),
            'maintenance_date_raw' => $p->maintenance_date->format('Y-m-d'),
            'auto_schedule'    => (bool) $p->auto_schedule,
        ];
    }

    public function index()
    {
        $clients = Client::select('id', 'name', 'surname')->orderBy('name')->get();

        $equipment = Equipment::with(['brand', 'deviceModel'])->get()->map(function ($e) {
            return [
                'id'            => $e->id,
                'client_id'     => $e->client_id,
                'serial_number' => $e->serial_number,
                'brand_name'    => $e->brand?->name,
                'model_name'    => $e->deviceModel?->name,
            ];
        });

        $preventives = Preventive::with(['client', 'equipment.brand', 'equipment.deviceModel'])
            ->orderBy('maintenance_date')
            ->get();

        $preventivesData = $preventives->map(fn($p) => $this->mapPreventive($p))->values()->toArray();

        // IDs de equipos con preventivo
        $prevEquipIds = $preventives->pluck('equipment_id')->unique()->toArray();

        // "En ejecución": órdenes en Reparación cuyo equipo tiene preventivo
        $inProgressData = \App\Models\WorkOrder::with(['client', 'equipment.brand', 'equipment.deviceModel'])
            ->where('area', 'like', 'Repara%')
            ->whereIn('equipment_id', $prevEquipIds)
            ->whereNotIn('status', ['Entregado', 'Eliminado'])
            ->latest()
            ->get()
            ->map(function($o) {
                return [
                    'order_id'     => $o->id,
                    'client_name'  => $o->client ? trim($o->client->name . ' ' . ($o->client->surname ?? '')) : '—',
                    'serial_number'=> $o->equipment?->serial_number ?? '—',
                    'equipment'    => trim(($o->equipment?->brand?->name ?? '') . ' ' . ($o->equipment?->deviceModel?->name ?? '')),
                    'description'  => $o->job ?? '—',
                ];
            })->values()->toArray();

        return view('service_center.preventives.index', compact('clients', 'equipment', 'preventivesData', 'inProgressData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'equipment_id'     => 'required|exists:equipment,id',
            'job'              => 'required|string|max:1000',
            'start_date'       => 'required|date',
            'fixed'            => 'nullable|boolean',
            'years'            => 'nullable|integer|min:0|max:10',
            'months'           => 'nullable|integer|min:0|max:12',
            'days'             => 'nullable|integer|min:0|max:31',
            'maintenance_date' => 'required|date',
            'auto_schedule'    => 'nullable|boolean',
        ]);

        $preventive = Preventive::create($validated);
        $preventive->load(['client', 'equipment.brand', 'equipment.deviceModel']);

        return response()->json([
            'success'    => true,
            'message'    => 'Preventivo guardado correctamente.',
            'preventive' => $this->mapPreventive($preventive),
        ]);
    }

    public function update(Request $request, Preventive $preventive)
    {
        $validated = $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'equipment_id'     => 'required|exists:equipment,id',
            'job'              => 'required|string|max:1000',
            'start_date'       => 'required|date',
            'fixed'            => 'nullable|boolean',
            'years'            => 'nullable|integer|min:0|max:10',
            'months'           => 'nullable|integer|min:0|max:12',
            'days'             => 'nullable|integer|min:0|max:31',
            'maintenance_date' => 'required|date',
            'auto_schedule'    => 'nullable|boolean',
        ]);

        $preventive->update($validated);
        $preventive->load(['client', 'equipment.brand', 'equipment.deviceModel']);

        return response()->json([
            'success'    => true,
            'message'    => 'Preventivo actualizado correctamente.',
            'preventive' => $this->mapPreventive($preventive),
        ]);
    }

    public function destroy(Preventive $preventive)
    {
        $preventive->delete();
        return response()->json(['success' => true]);
    }
}

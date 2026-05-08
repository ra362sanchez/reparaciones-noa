<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CajaAcumuladaController extends Controller
{
    public function index(Request $request)
    {
        $from   = $request->input('from', now()->subMonth()->format('Y-m-d'));
        $to     = $request->input('to', now()->format('Y-m-d'));
        $search = $request->input('search');

        $movements = CashMovement::with('user')
            ->whereBetween('date', [$from, $to])
            ->when($search, fn($q, $s) => $q->where('description', 'like', "%{$s}%"))
            ->latest('date')
            ->paginate(15);

        // Total accumulated is the last movement's cumulative_amount (or sum of all amounts)
        $total = CashMovement::sum('amount');

        return view('contable.caja_acumulada.index', compact('movements', 'total', 'from', 'to'));
    }

    public function create()
    {
        return view('contable.caja_acumulada.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'        => 'nullable|date',
            'description' => 'required|string|max:255',
            'type'        => 'required|in:ingreso,egreso',
            'amount'      => 'required|numeric|min:0.01',
        ]);

        $signedAmount = $request->type === 'ingreso' ? $request->amount : -$request->amount;
        $lastCumulative = CashMovement::latest('id')->value('cumulative_amount') ?? 0;
        $cumulative = $lastCumulative + $signedAmount;

        CashMovement::create([
            'user_id'           => Auth::id(),
            'date'              => $request->date ?? now(),
            'description'       => $request->description,
            'type'              => $request->type,
            'amount'            => $signedAmount, // Store signed amount for correct summing
            'cumulative_amount' => $cumulative,
        ]);

        return redirect()->route('contable.caja_acumulada.index')->with('success', 'Movimiento registrado con éxito.');
    }

    public function sync()
    {
        $registers = \App\Models\CashRegister::all();
        $syncedCount = 0;

        foreach ($registers as $reg) {
            // Check Opening
            $existsOpen = CashMovement::where('description', 'like', 'Apertura de caja%')
                ->where('date', $reg->opened_at)
                ->where('amount', -$reg->opening_amount)
                ->exists();

            if (!$existsOpen) {
                CashMovement::create([
                    'user_id'           => $reg->user_id,
                    'date'              => $reg->opened_at,
                    'description'       => 'Apertura de caja (Sincronizada)',
                    'type'              => 'egreso',
                    'amount'            => -$reg->opening_amount,
                    'cumulative_amount' => 0
                ]);
                $syncedCount++;
            }

            // Check Closing
            if ($reg->status === 'cerrada' && $reg->closed_at) {
                $existsClose = CashMovement::where('description', 'like', 'Cierre de caja%')
                    ->where('date', $reg->closed_at)
                    ->where('amount', $reg->closing_amount)
                    ->exists();

                if (!$existsClose) {
                    CashMovement::create([
                        'user_id'           => $reg->user_id,
                        'date'              => $reg->closed_at,
                        'description'       => 'Cierre de caja (Sincronizada)',
                        'type'              => 'ingreso',
                        'amount'            => $reg->closing_amount,
                        'cumulative_amount' => 0
                    ]);
                    $syncedCount++;
                }
            }
        }

        // Recalculate all cumulative_amounts for consistency
        $movements = CashMovement::orderBy('date')->orderBy('id')->get();
        $runningTotal = 0;
        foreach ($movements as $m) {
            $runningTotal += $m->amount;
            $m->update(['cumulative_amount' => $runningTotal]);
        }

        return redirect()->route('contable.caja_acumulada.index')
            ->with('success', "Se han sincronizado {$syncedCount} registros históricos.");
    }
}

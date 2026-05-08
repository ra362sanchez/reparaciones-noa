<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CajaGeneralController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->subMonth()->format('Y-m-d'));
        $to   = $request->input('to', now()->format('Y-m-d'));

        // If a specific register is requested (for viewing closed sessions)
        $selectedRegister = null;
        if ($request->has('register_id')) {
            $selectedRegister = CashRegister::with('user')->find($request->register_id);
        }

        // Current open/closed register (for the active dashboard)
        $currentRegister = $selectedRegister ?: CashRegister::with('user')->where('status', 'abierta')->latest()->first();

        // Accumulated balance (sum of all manual movements)
        $accumulatedTotal = \App\Models\CashMovement::sum('amount');

        // List of registers in date range
        $registers = CashRegister::with('user')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->latest()
            ->paginate(15);

        $userBranch = Auth::user()->branches()->first();
        $incomeTypes = \App\Models\IncomeType::all();
        $expenseTypes = \App\Models\ExpenseType::all();

        return view('contable.caja_general.index', compact(
            'currentRegister', 'accumulatedTotal', 'registers', 'from', 'to', 'userBranch', 'incomeTypes', 'expenseTypes'
        ));
    }

    public function open(Request $request)
    {
        $request->validate([
            'opening_amount' => 'required|numeric|min:0',
            'take_from_accumulated' => 'nullable|boolean'
        ]);

        if (CashRegister::currentOpen()) {
            return back()->with('error', 'Ya hay una caja abierta.');
        }

        $register = CashRegister::create([
            'user_id'        => Auth::id(),
            'status'         => 'abierta',
            'opened_at'      => now(),
            'opening_amount' => $request->opening_amount,
        ]);

        // Automatically create a movement in Caja Acumulada for the opening amount
        $lastCumulative = \App\Models\CashMovement::latest('id')->value('cumulative_amount') ?? 0;
        \App\Models\CashMovement::create([
            'user_id'           => Auth::id(),
            'date'              => now(),
            'description'       => 'Apertura de caja',
            'type'              => 'egreso',
            'amount'            => -$request->opening_amount,
            'cumulative_amount' => $lastCumulative - $request->opening_amount,
        ]);

        return back()->with('success', 'Caja abierta con éxito.');
    }

    public function close(Request $request, CashRegister $cashRegister)
    {
        $request->validate(['closing_amount' => 'required|numeric|min:0']);

        $cashRegister->update([
            'status'         => 'cerrada',
            'closed_at'      => now(),
            'closing_amount' => $request->closing_amount,
            'notes'          => $request->notes,
        ]);

        // Automatically create a movement in Caja Acumulada for the closing amount
        $lastCumulative = \App\Models\CashMovement::latest('id')->value('cumulative_amount') ?? 0;
        \App\Models\CashMovement::create([
            'user_id'           => Auth::id(),
            'date'              => now(),
            'description'       => 'Cierre de caja',
            'type'              => 'ingreso',
            'amount'            => $request->closing_amount,
            'cumulative_amount' => $lastCumulative + $request->closing_amount,
        ]);

        return back()->with('success', 'Caja cerrada con éxito.');
    }

    public function storeMovement(Request $request)
    {
        $request->validate([
            'type'        => 'required|in:ingreso,egreso',
            'category_id' => 'required',
            'description' => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0.01',
        ]);

        $categoryName = '';
        if ($request->type === 'ingreso') {
            $categoryName = \App\Models\IncomeType::find($request->category_id)?->name ?? 'Ingreso';
        } else {
            $categoryName = \App\Models\ExpenseType::find($request->category_id)?->name ?? 'Egreso';
        }

        // Calculate new cumulative
        $lastCumulative = \App\Models\CashMovement::latest()->value('cumulative_amount') ?? 0;
        $signedAmount = $request->type === 'ingreso' ? $request->amount : -$request->amount;
        $cumulative = $lastCumulative + $signedAmount;

        \App\Models\CashMovement::create([
            'user_id'           => Auth::id(),
            'date'              => now(),
            'description'       => "({$categoryName}) " . $request->description,
            'type'              => $request->type,
            'amount'            => $request->amount,
            'cumulative_amount' => $cumulative,
        ]);

        return back()->with('success', 'Movimiento registrado con éxito.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Cheque;
use Illuminate\Http\Request;

class ChequeController extends Controller
{
    public function index(Request $request)
    {
        $type   = $request->input('type', 'emitido');
        $status = $request->input('status', 'TODOS');
        $from   = $request->input('from', now()->subMonth()->format('Y-m-d'));
        $to     = $request->input('to', now()->format('Y-m-d'));
        $search = $request->input('search');

        $cheques = Cheque::query()
            ->where('type', $type)
            ->when($status !== 'TODOS', fn($q) => $q->where('status', strtolower($status)))
            ->whereBetween('issue_date', [$from, $to])
            ->when($search, fn($q,$s) => $q->where('number','like',"%{$s}%")->orWhere('concept','like',"%{$s}%"))
            ->latest()->paginate(15);

        return view('contable.cheques.index', compact('cheques','type','status','from','to'));
    }

    public function create() { return view('contable.cheques.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'type'         => 'required|in:emitido,recibido',
            'number'       => 'required|string|max:100',
            'account'      => 'nullable|string|max:255',
            'concept'      => 'nullable|string|max:255',
            'issue_date'   => 'required|date',
            'payment_date' => 'nullable|date',
            'status'       => 'required|in:pendiente,cobrado,rechazado,anulado',
            'amount'       => 'required|numeric|min:0',
        ]);
        Cheque::create($request->all());
        return redirect()->route('contable.cheques.index')->with('success','Cheque registrado con éxito.');
    }

    public function edit(Cheque $cheque) { return view('contable.cheques.edit', compact('cheque')); }

    public function update(Request $request, Cheque $cheque)
    {
        $request->validate([
            'type'         => 'required|in:emitido,recibido',
            'number'       => 'required|string|max:100',
            'account'      => 'nullable|string|max:255',
            'concept'      => 'nullable|string|max:255',
            'issue_date'   => 'required|date',
            'payment_date' => 'nullable|date',
            'status'       => 'required|in:pendiente,cobrado,rechazado,anulado',
            'amount'       => 'required|numeric|min:0',
        ]);
        $cheque->update($request->all());
        return redirect()->route('contable.cheques.index')->with('success','Cheque actualizado con éxito.');
    }

    public function destroy(Cheque $cheque)
    {
        $cheque->delete();
        return redirect()->route('contable.cheques.index')->with('success','Cheque eliminado.');
    }
}

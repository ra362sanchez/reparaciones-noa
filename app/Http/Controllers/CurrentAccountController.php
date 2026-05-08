<?php

namespace App\Http\Controllers;

use App\Models\CurrentAccount;
use Illuminate\Http\Request;

class CurrentAccountController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $accounts = CurrentAccount::query()
            ->when($search, fn($q,$s) => $q->where('name','like',"%{$s}%")->orWhere('curp_rfc','like',"%{$s}%"))
            ->latest()->paginate(15);
        return view('contable.current_accounts.index', compact('accounts'));
    }

    public function create() { return view('contable.current_accounts.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'curp_rfc' => 'nullable|string|max:18',
            'balance'  => 'required|numeric',
        ]);
        CurrentAccount::create($request->only('name','curp_rfc','balance'));
        return redirect()->route('contable.current_accounts.index')->with('success','Cuenta corriente creada con éxito.');
    }

    public function edit(CurrentAccount $currentAccount) { return view('contable.current_accounts.edit', compact('currentAccount')); }

    public function update(Request $request, CurrentAccount $currentAccount)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'curp_rfc' => 'nullable|string|max:18',
            'balance'  => 'required|numeric',
        ]);
        $currentAccount->update($request->only('name','curp_rfc','balance'));
        return redirect()->route('contable.current_accounts.index')->with('success','Cuenta corriente actualizada con éxito.');
    }

    public function destroy(CurrentAccount $currentAccount)
    {
        $currentAccount->delete();
        return redirect()->route('contable.current_accounts.index')->with('success','Cuenta corriente eliminada.');
    }
}

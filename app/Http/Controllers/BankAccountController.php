<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $bankAccounts = BankAccount::query()
            ->when($search, fn($q,$s) => $q->where('name','like',"%{$s}%")->orWhere('number','like',"%{$s}%")->orWhere('bank','like',"%{$s}%"))
            ->latest()->paginate(15);
        return view('contable.bank_accounts.index', compact('bankAccounts'));
    }

    public function create() { return view('contable.bank_accounts.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'number'      => 'required|string|max:100',
            'name'        => 'required|string|max:255',
            'bank'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        BankAccount::create($request->only('number','name','bank','description'));
        return redirect()->route('contable.bank_accounts.index')->with('success','Cuenta bancaria creada con éxito.');
    }

    public function edit(BankAccount $bankAccount) { return view('contable.bank_accounts.edit', compact('bankAccount')); }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $request->validate([
            'number'      => 'required|string|max:100',
            'name'        => 'required|string|max:255',
            'bank'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        $bankAccount->update($request->only('number','name','bank','description'));
        return redirect()->route('contable.bank_accounts.index')->with('success','Cuenta bancaria actualizada con éxito.');
    }

    public function destroy(BankAccount $bankAccount)
    {
        $bankAccount->delete();
        return redirect()->route('contable.bank_accounts.index')->with('success','Cuenta bancaria eliminada.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\IncomeType;
use App\Models\ExpenseType;
use App\Models\Bank;
use App\Models\CardType;
use Illuminate\Http\Request;

class ContableConfigController extends Controller
{
    public function index(Request $request)
    {
        $tab    = $request->input('tab', 'income_types');
        $search = $request->input('search');

        $incomeTypes  = IncomeType::when($search, fn($q,$s)=>$q->where('code','like',"%{$s}%")->orWhere('description','like',"%{$s}%"))->paginate(10, ['*'], 'income_page');
        $expenseTypes = ExpenseType::when($search, fn($q,$s)=>$q->where('code','like',"%{$s}%")->orWhere('description','like',"%{$s}%"))->paginate(10, ['*'], 'expense_page');
        $banks        = Bank::when($search, fn($q,$s)=>$q->where('name','like',"%{$s}%"))->paginate(10, ['*'], 'bank_page');
        $cardTypes    = CardType::when($search, fn($q,$s)=>$q->where('name','like',"%{$s}%"))->paginate(10, ['*'], 'card_page');

        return view('contable.config.index', compact('tab','incomeTypes','expenseTypes','banks','cardTypes'));
    }

    // ---- Income Types ----
    public function storeIncomeType(Request $request)
    {
        $request->validate(['code'=>'required|unique:income_types,code','description'=>'required']);
        IncomeType::create($request->only('code','description'));
        return back()->with('success','Tipo de ingreso creado.');
    }

    public function destroyIncomeType(IncomeType $incomeType)
    {
        $incomeType->delete();
        return back()->with('success','Tipo de ingreso eliminado.');
    }

    // ---- Expense Types ----
    public function storeExpenseType(Request $request)
    {
        $request->validate(['code'=>'required|unique:expense_types,code','description'=>'required']);
        ExpenseType::create($request->only('code','description'));
        return back()->with('success','Tipo de egreso creado.');
    }

    public function destroyExpenseType(ExpenseType $expenseType)
    {
        $expenseType->delete();
        return back()->with('success','Tipo de egreso eliminado.');
    }

    // ---- Banks ----
    public function storeBank(Request $request)
    {
        $request->validate(['name'=>'required','code'=>'nullable|unique:banks,code']);
        Bank::create($request->only('name','code'));
        return back()->with('success','Banco creado.');
    }

    public function destroyBank(Bank $bank)
    {
        $bank->delete();
        return back()->with('success','Banco eliminado.');
    }

    // ---- Card Types ----
    public function storeCardType(Request $request)
    {
        $request->validate(['name'=>'required']);
        CardType::create($request->only('name','brand'));
        return back()->with('success','Tarjeta creada.');
    }

    public function destroyCardType(CardType $cardType)
    {
        $cardType->delete();
        return back()->with('success','Tarjeta eliminada.');
    }
}

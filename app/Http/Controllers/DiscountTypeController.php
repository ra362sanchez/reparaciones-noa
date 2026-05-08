<?php

namespace App\Http\Controllers;

use App\Models\DiscountType;
use Illuminate\Http\Request;

class DiscountTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $discountTypes = DiscountType::query()
            ->when($search, fn($q, $s) => $q->where('code', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%"))
            ->latest()->paginate(15);

        return view('pos.discount_types.index', compact('discountTypes'));
    }

    public function create()
    {
        return view('pos.discount_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'        => 'required|string|max:50|unique:discount_types,code',
            'description' => 'required|string|max:255',
            'value'       => 'required|numeric|min:0|max:100',
        ]);

        DiscountType::create($request->only('code', 'description', 'value'));

        return redirect()->route('pos.discount_types.index')
            ->with('success', 'Tipo de descuento creado con éxito.');
    }

    public function edit(DiscountType $discountType)
    {
        return view('pos.discount_types.edit', compact('discountType'));
    }

    public function update(Request $request, DiscountType $discountType)
    {
        $request->validate([
            'code'        => 'required|string|max:50|unique:discount_types,code,' . $discountType->id,
            'description' => 'required|string|max:255',
            'value'       => 'required|numeric|min:0|max:100',
        ]);

        $discountType->update($request->only('code', 'description', 'value'));

        return redirect()->route('pos.discount_types.index')
            ->with('success', 'Tipo de descuento actualizado con éxito.');
    }

    public function destroy(DiscountType $discountType)
    {
        $discountType->delete();
        return redirect()->route('pos.discount_types.index')
            ->with('success', 'Tipo de descuento eliminado con éxito.');
    }
}

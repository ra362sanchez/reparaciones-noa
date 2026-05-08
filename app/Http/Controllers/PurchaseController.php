<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])->latest()->get();
        return view('stock.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        $branches = \App\Models\Branch::orderBy('name')->get();
        return view('stock.purchases.create', compact('suppliers', 'products', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'branch_id' => 'required|exists:branches,id',
            'date' => 'required|date',
            'invoice_number' => 'nullable|string',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.cost_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalAmount = 0;
                $details = [];

                foreach ($request->products as $item) {
                    $product = Product::findOrFail($item['id']);
                    $quantity = $item['quantity'];
                    $costPrice = $item['cost_price'];

                    // Update branch-specific pivot stock
                    $pivot = $product->branches()->where('branch_id', $request->branch_id)->first();
                    if ($pivot) {
                        $newBranchStock = $pivot->pivot->stock + $quantity;
                        $product->branches()->updateExistingPivot($request->branch_id, ['stock' => $newBranchStock]);
                    } else {
                        $product->branches()->attach($request->branch_id, ['stock' => $quantity]);
                    }

                    // Update global product stock and cost price
                    $product->stock += $quantity;
                    $product->cost_price = $costPrice;
                    $product->save();

                    $totalAmount += $quantity * $costPrice;
                    $details[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'cost_price' => $costPrice,
                        'subtotal' => $quantity * $costPrice,
                    ];
                }

                Purchase::create([
                    'supplier_id' => $request->supplier_id,
                    'branch_id' => $request->branch_id,
                    'date' => $request->date,
                    'invoice_number' => $request->invoice_number,
                    'total_amount' => $totalAmount,
                    'user_id' => auth()->id(),
                    'details' => $details,
                ]);
            });

            return redirect()->route('stock.purchases.index')->with('success', 'Compra registrada con éxito.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al registrar la compra: ' . $e->getMessage());
        }
    }
}

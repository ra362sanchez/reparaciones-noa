<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        $adjustments = StockAdjustment::with('user')->latest()->get();
        return view('stock.adjustments.index', compact('adjustments'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $branches = \App\Models\Branch::where('is_active', true)->orderBy('name')->get();
        return view('stock.adjustments.create', compact('products', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'date' => 'required|date',
            'note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.type' => 'required|in:add,subtract',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $details = [];
                
                foreach ($request->items as $itemData) {
                    $product = Product::findOrFail($itemData['id']);
                    $quantity = (int)$itemData['quantity'];
                    $type = $itemData['type'];

                    // Update branch-specific stock
                    $branchProduct = DB::table('branch_product')
                        ->where('branch_id', $request->branch_id)
                        ->where('product_id', $product->id)
                        ->first();

                    if (!$branchProduct) {
                        // Create record if doesn't exist
                        DB::table('branch_product')->insert([
                            'branch_id' => $request->branch_id,
                            'product_id' => $product->id,
                            'stock' => ($type === 'add' ? $quantity : 0), // If subtract and new, starts at 0? Better to prevent.
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $currentBranchStock = ($type === 'add' ? $quantity : 0);
                    } else {
                        $newBranchStock = ($type === 'add') 
                            ? $branchProduct->stock + $quantity 
                            : max(0, $branchProduct->stock - $quantity);
                        
                        DB::table('branch_product')
                            ->where('branch_id', $request->branch_id)
                            ->where('product_id', $product->id)
                            ->update([
                                'stock' => $newBranchStock,
                                'updated_at' => now(),
                            ]);
                        $currentBranchStock = $newBranchStock;
                    }

                    // Update global product stock
                    if ($type === 'add') {
                        $product->increment('stock', $quantity);
                    } else {
                        $product->decrement('stock', $quantity);
                    }

                    $details[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'type' => $type,
                        'branch_stock_after' => $currentBranchStock,
                    ];
                }

                // Record adjustment
                StockAdjustment::create([
                    'user_id' => auth()->id(),
                    'date' => $request->date,
                    'note' => $request->note,
                    'details' => $details,
                ]);
            });

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Ajuste realizado con éxito']);
            }

            return redirect()->route('stock.adjustments.index')->with('success', 'Ajuste de stock realizado con éxito.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Error: ' . $e->getMessage()], 422);
            }
            return back()->with('error', 'Error al realizar el ajuste: ' . $e->getMessage());
        }
    }
}

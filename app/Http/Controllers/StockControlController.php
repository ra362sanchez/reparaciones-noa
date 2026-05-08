<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StockControlController extends Controller
{
    public function index(Request $request)
    {
        $branches = \App\Models\Branch::where('is_active', true)->orderBy('name')->get();
        $selectedBranchId = $request->input('branch_id', $branches->first()?->id);
        $search = $request->input('search');
        
        $query = Product::with('category');

        if ($selectedBranchId) {
            // Join with branch_product to get branch-specific stock, min_stock, and max_stock
            $query->leftJoin('branch_product', function ($join) use ($selectedBranchId) {
                $join->on('products.id', '=', 'branch_product.product_id')
                     ->where('branch_product.branch_id', '=', $selectedBranchId);
            })
            ->select('products.*', 'branch_product.stock as branch_stock', 'branch_product.min_stock', 'branch_product.max_stock');
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.barcode', 'like', "%{$search}%")
                  ->orWhere('products.sku', 'like', "%{$search}%");
            });
        }

        $products = $query->latest('products.created_at')->get();

        return view('stock.control.index', compact('products', 'branches', 'selectedBranchId'));
    }

    /**
     * Update stock limits for a specific product and branch via AJAX.
     */
    public function updateLimits(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'branch_id' => 'required|exists:branches,id',
            'min_stock' => 'nullable|numeric|min:0',
            'max_stock' => 'nullable|numeric|min:0',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        $product->branches()->syncWithoutDetaching([
            $request->branch_id => [
                'min_stock' => $request->min_stock,
                'max_stock' => $request->max_stock,
            ]
        ]);

        return response()->json(['success' => true, 'message' => 'Límites actualizados correctamente.']);
    }
}

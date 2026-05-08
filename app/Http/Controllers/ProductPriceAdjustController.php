<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductPriceAdjustController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', true)->orderBy('name')->get();
        $suppliers = \App\Models\Supplier::orderBy('name')->get();

        $query = Product::with('category')->latest();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Note: Checking for logic to filter by supplier in future/purchases if needed
        
        $products = $query->paginate(20);

        return view('products.price_adjust', compact('categories', 'suppliers', 'products'));
    }

    public function update(Request $request)
    {
        if ($request->input('action') === 'filter') {
            return redirect()->route('products.price_adjust.index', $request->only('category_id', 'supplier_id', 'search'));
        }

        $request->validate([
            'category_id'     => 'nullable|exists:categories,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'apply_to'        => 'required|in:profit_margin,cost_price,final_price',
            'operation'       => 'required|in:increase,decrease',
            'amount'          => 'required|numeric|min:0',
        ]);

        $query = Product::query();

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();
        $count = 0;

        foreach ($products as $product) {
            $field = $request->apply_to;
            $amount = (float) $request->amount;

            if ($request->operation === 'increase') {
                if ($field === 'profit_margin') {
                    $product->$field += $amount;
                } else {
                    $product->$field += ($product->$field * ($amount / 100));
                }
            } else {
                if ($field === 'profit_margin') {
                    $product->$field -= $amount;
                } else {
                    $product->$field -= ($product->$field * ($amount / 100));
                }
            }

            // Sync selling_price and final_price for robustness
            if ($field === 'final_price') {
                $product->selling_price = $product->final_price;
            }

            $product->save();
            $count++;
        }

        return redirect()->route('products.price_adjust.index')->with('success', "$count productos actualizados correctamente.");
    }
}

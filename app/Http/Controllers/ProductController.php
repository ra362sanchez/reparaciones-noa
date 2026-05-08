<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Branch;
use Picqer\Barcode\BarcodeGeneratorSVG;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', true)->get();
        $brands     = Brand::orderBy('name')->get();
        $branches   = Branch::orderBy('name')->get();
        return view('products.create', compact('categories', 'brands', 'branches'));
    }

    /**
     * Generate next available SKU for a category+brand combination.
     * Format: [4 letters category][3 letters brand][3-digit sequence]
     * Example: ADAPAPP001, ADAPSAM001
     */
    public function generateSku(Request $request)
    {
        // Category part comes from the category's description field (e.g. "ADAP")
        // Brand part is the first 3 letters of the brand name (e.g. "APP")
        $categoryCode = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->category_code ?? ''));
        $brandName    = strtoupper(preg_replace('/[^a-zA-Z]/', '', $request->brand_name ?? 'GEN'));

        $catPart   = substr($categoryCode, 0, 6);   // up to 6 chars from description
        $brandPart = substr($brandName,    0, 3);   // first 3 of brand
        $prefix    = $catPart . $brandPart;

        if (empty($prefix)) {
            return response()->json(['sku' => '', 'prefix' => '']);
        }

        // Find the highest sequence for this prefix
        $last = \App\Models\Product::where('sku', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTR(sku, ?) AS UNSIGNED) DESC', [strlen($prefix) + 1])
            ->value('sku');

        $nextNum = 1;
        if ($last) {
            $numPart = substr($last, strlen($prefix));
            if (is_numeric($numPart)) {
                $nextNum = (int)$numPart + 1;
            }
        }

        $sku = $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return response()->json(['sku' => $sku, 'prefix' => $prefix]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'nullable|string|unique:products,barcode',
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:255',
            'design' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|unique:products,sku',
            'cost_price' => 'numeric|min:0',
            'selling_price' => 'numeric|min:0',
            'purchase_unit' => 'nullable|string',
            'pack_quantity' => 'nullable|numeric|min:0',
            'profit_margin' => 'nullable|numeric',
            'tax_rate' => 'nullable|string',
            'final_price' => 'nullable|numeric',
            'branches' => 'array',
        ]);

        $data = $request->all();
        
        // Calculate global stock as sum of branch stocks
        $globalStock = 0;
        if ($request->has('branches')) {
            foreach ($request->branches as $branchData) {
                $globalStock += (float)($branchData['stock'] ?? 0);
            }
        }
        $data['stock'] = $globalStock;

        $product = Product::create($data);

        // Sync branch data
        if ($request->has('branches')) {
            $syncData = [];
            foreach ($request->branches as $branchId => $branchData) {
                $syncData[$branchId] = [
                    'stock' => $branchData['stock'] ?? 0,
                    'min_stock' => $branchData['min_stock'] ?? 0,
                    'max_stock' => $branchData['max_stock'] ?? null,
                ];
            }
            $product->branches()->sync($syncData);
        }

        if ($request->has('keep_opening')) {
            return back()->with('success', 'Producto creado con éxito.');
        }

        return redirect()->route('products.index.index')->with('success', 'Producto creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Load all branches and join with pivot data for this specific product
        $branches = Branch::leftJoin('branch_product', function($join) use ($product) {
            $join->on('branches.id', '=', 'branch_product.branch_id')
                 ->where('branch_product.product_id', '=', $product->id);
        })
        ->select('branches.*', 'branch_product.stock as branch_stock')
        ->orderBy('branches.name')
        ->get();

        return view('products.show', compact('product', 'branches'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('status', true)->get();
        $brands = Brand::orderBy('name')->get();
        
        // Load branches and join with pivot data for this product to show current stock in edit form
        $branches = Branch::leftJoin('branch_product', function($join) use ($product) {
            $join->on('branches.id', '=', 'branch_product.branch_id')
                 ->where('branch_product.product_id', '=', $product->id);
        })
        ->select('branches.*', 'branch_product.stock', 'branch_product.min_stock', 'branch_product.max_stock')
        ->orderBy('branches.name')
        ->get();

        return view('products.edit', compact('product', 'categories', 'brands', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'barcode' => 'nullable|string|unique:products,barcode,' . $product->id,
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:255',
            'design' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'cost_price' => 'numeric|min:0',
            'selling_price' => 'numeric|min:0',
            'purchase_unit' => 'nullable|string',
            'pack_quantity' => 'nullable|numeric|min:0',
            'profit_margin' => 'nullable|numeric',
            'tax_rate' => 'nullable|string',
            'final_price' => 'nullable|numeric',
            'branches' => 'array',
        ]);

        $data = $request->all();

        // Calculate global stock as sum of branch stocks
        $globalStock = 0;
        if ($request->has('branches')) {
            foreach ($request->branches as $branchData) {
                $globalStock += (float)($branchData['stock'] ?? 0);
            }
            $data['stock'] = $globalStock;
        }

        $product->update($data);

        // Sync branch data
        if ($request->has('branches')) {
            $syncData = [];
            foreach ($request->branches as $branchId => $branchData) {
                $syncData[$branchId] = [
                    'stock' => $branchData['stock'] ?? 0,
                    'min_stock' => $branchData['min_stock'] ?? 0,
                    'max_stock' => $branchData['max_stock'] ?? null,
                ];
            }
            $product->branches()->sync($syncData);
        }

        return redirect()->route('products.index.index')->with('success', 'Producto actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('products.index.index')->with('success', 'Producto eliminado con éxito.');
    }

    /**
     * Generate product label with barcode.
     */
    public function barcode(Product $product)
    {
        $generator = new BarcodeGeneratorSVG();
        $barcodeHtml = $generator->getBarcode($product->barcode ?? $product->sku, $generator::TYPE_CODE_128, 2, 60);
        
        return view('products.barcode', compact('product', 'barcodeHtml'));
    }

    public function search(Request $request)
    {
        $q = $request->query('q');
        if (!$q) return response()->json(['products' => []]);

        $products = Product::where('name', 'LIKE', "%{$q}%")
            ->orWhere('barcode', 'LIKE', "%{$q}%")
            ->orWhere('sku', 'LIKE', "%{$q}%")
            ->limit(15)
            ->get();

        return response()->json(['products' => $products]);
    }
}

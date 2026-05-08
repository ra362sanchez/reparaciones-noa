<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Models\Category;
use App\Models\Branch;
use Illuminate\Http\Request;

class SparePartController extends Controller
{
    public function index()
    {
        $parts = SparePart::with('category')->latest()->get();
        return view('parts.index', compact('parts'));
    }

    public function generateSku(Request $request)
    {
        $categoryCode = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->category_code ?? ''));
        $brandName    = strtoupper(preg_replace('/[^a-zA-Z]/', '', $request->brand_name ?? 'GEN'));

        $catPart   = substr($categoryCode, 0, 6);
        $brandPart = substr($brandName, 0, 3);
        $prefix    = $catPart . $brandPart;

        if (empty($prefix)) {
            return response()->json(['sku' => '', 'prefix' => '']);
        }

        $last = SparePart::where('sku', 'like', $prefix . '%')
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

    public function create()
    {
        $categories = Category::where('status', true)->get();
        $branches = Branch::orderBy('name')->get();
        return view('parts.create', compact('categories', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'barcode'       => 'nullable|string|unique:spare_parts,barcode',
            'sku'           => 'nullable|string|unique:spare_parts,sku',
            'category_id'   => 'nullable|exists:categories,id',
            'cost_price'    => 'numeric|min:0',
            'selling_price' => 'numeric|min:0',
            'branches'      => 'array',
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

        $part = SparePart::create($data);

        // Sync branch data
        if ($request->has('branches')) {
            $syncData = [];
            foreach ($request->branches as $branchId => $branchData) {
                $syncData[$branchId] = [
                    'stock'     => $branchData['stock'] ?? 0,
                    'min_stock' => $branchData['min_stock'] ?? 0,
                    'max_stock' => $branchData['max_stock'] ?? null,
                ];
            }
            $part->branches()->sync($syncData);
        }

        if ($request->has('keep_opening')) {
            return back()->with('success', 'Refacción creada con éxito.');
        }

        return redirect()->route('parts.index')->with('success', 'Refacción creada con éxito.');
    }

    public function show(SparePart $part)
    {
        $branches = Branch::leftJoin('branch_spare_part', function($join) use ($part) {
            $join->on('branches.id', '=', 'branch_spare_part.branch_id')
                 ->where('branch_spare_part.spare_part_id', '=', $part->id);
        })
        ->select('branches.*', 'branch_spare_part.stock as branch_stock')
        ->orderBy('branches.name')
        ->get();

        return view('parts.show', compact('part', 'branches'));
    }

    public function edit(SparePart $part)
    {
        $categories = Category::where('status', true)->get();
        $branches = Branch::leftJoin('branch_spare_part', function($join) use ($part) {
            $join->on('branches.id', '=', 'branch_spare_part.branch_id')
                 ->where('branch_spare_part.spare_part_id', '=', $part->id);
        })
        ->select('branches.*', 'branch_spare_part.stock', 'branch_spare_part.min_stock', 'branch_spare_part.max_stock')
        ->orderBy('branches.name')
        ->get();

        return view('parts.edit', compact('part', 'categories', 'branches'));
    }

    public function update(Request $request, SparePart $part)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'barcode'       => 'nullable|string|unique:spare_parts,barcode,' . $part->id,
            'sku'           => 'nullable|string|unique:spare_parts,sku,' . $part->id,
            'category_id'   => 'nullable|exists:categories,id',
            'cost_price'    => 'numeric|min:0',
            'selling_price' => 'numeric|min:0',
            'branches'      => 'array',
        ]);

        $data = $request->all();

        $globalStock = 0;
        if ($request->has('branches')) {
            foreach ($request->branches as $branchData) {
                $globalStock += (float)($branchData['stock'] ?? 0);
            }
            $data['stock'] = $globalStock;
        }

        $part->update($data);

        if ($request->has('branches')) {
            $syncData = [];
            foreach ($request->branches as $branchId => $branchData) {
                $syncData[$branchId] = [
                    'stock'     => $branchData['stock'] ?? 0,
                    'min_stock' => $branchData['min_stock'] ?? 0,
                    'max_stock' => $branchData['max_stock'] ?? null,
                ];
            }
            $part->branches()->sync($syncData);
        }

        return redirect()->route('parts.index')->with('success', 'Refacción actualizada con éxito.');
    }

    public function destroy(SparePart $part)
    {
        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Refacción eliminada con éxito.');
    }
}

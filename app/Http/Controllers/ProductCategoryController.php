<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index()
    {
        return view('products.categories.index');
    }

    public function getCategories()
    {
        return response()->json(Category::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->boolean('status', true),
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Categoría creada con éxito.',
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $categoria)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $categoria->id,
        ]);

        $categoria->update([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->boolean('status', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Categoría actualizada correctamente.',
        ]);
    }

    public function destroy(Category $categoria)
    {
        $categoria->delete();
        return response()->json([
            'success' => true,
            'message' => 'Categoría eliminada.',
        ]);
    }
}

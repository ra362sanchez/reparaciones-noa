<?php

namespace App\Http\Controllers;

use App\Models\EmployeeCategory;
use Illuminate\Http\Request;

class EmployeeCategoryController extends Controller
{
    public function index()
    {
        $categories = EmployeeCategory::orderBy('name')->get();
        return view('agenda.employees.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:employee_categories,name',
        ]);

        EmployeeCategory::create($validated);

        return redirect()->route('agenda.employee_categories.index')->with('success', 'Categoría creada exitosamente.');
    }

    public function update(Request $request, EmployeeCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:employee_categories,name,' . $category->id,
        ]);

        $category->update($validated);

        return redirect()->route('agenda.employee_categories.index')->with('success', 'Categoría actualizada.');
    }

    public function destroy(EmployeeCategory $category)
    {
        $category->delete();

        return redirect()->route('agenda.employee_categories.index')->with('success', 'Categoría eliminada.');
    }
}

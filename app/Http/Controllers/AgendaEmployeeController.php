<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeCategory;
use Illuminate\Http\Request;

class AgendaEmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('category')->orderBy('surname')->get();
        $categories = EmployeeCategory::orderBy('name')->get();
        return view('agenda.employees.index', compact('employees', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'  => 'required|exists:employee_categories,id',
            'surname'      => 'required|string|max:255',
            'name'         => 'required|string|max:255',
            'curp'         => 'nullable|string|max:18',
            'rfc'          => 'nullable|string|max:13',
            'address'      => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'mobile_phone' => 'nullable|string|max:20',
            'phone'        => 'nullable|string|max:20',
        ]);

        Employee::create($validated);

        return redirect()->route('agenda.employees.index')->with('success', 'Empleado creado exitosamente.');
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'category_id'  => 'required|exists:employee_categories,id',
            'surname'      => 'required|string|max:255',
            'name'         => 'required|string|max:255',
            'curp'         => 'nullable|string|max:18',
            'rfc'          => 'nullable|string|max:13',
            'address'      => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'mobile_phone' => 'nullable|string|max:20',
            'phone'        => 'nullable|string|max:20',
        ]);

        $employee->update($validated);

        return redirect()->route('agenda.employees.index')->with('success', 'Empleado actualizado exitosamente.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('agenda.employees.index')->with('success', 'Empleado eliminado exitosamente.');
    }
}

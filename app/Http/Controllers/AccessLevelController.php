<?php

namespace App\Http\Controllers;

use App\Models\AccessLevel;
use Illuminate\Http\Request;

class AccessLevelController extends Controller
{
    public function index()
    {
        $accessLevels = AccessLevel::orderBy('name')->get();
        $modules = $this->getModules();
        return view('sistema.access-levels.index', compact('accessLevels', 'modules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'nullable',
            'permissions' => 'nullable|array'
        ]);

        $validated['active'] = $request->has('active');
        $validated['permissions'] = $request->input('permissions', []);

        AccessLevel::create($validated);

        return back()->with('success', 'Nivel de acceso creado correctamente.');
    }

    public function update(Request $request, AccessLevel $accessLevel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'nullable',
            'permissions' => 'nullable|array'
        ]);

        $validated['active'] = $request->has('active');
        $validated['permissions'] = $request->input('permissions', []);

        $accessLevel->update($validated);

        return back()->with('success', 'Nivel de acceso actualizado correctamente.');
    }

    private function getModules()
    {
        return [
            ['name' => 'Agenda', 'key' => 'agenda', 'submodules' => [
                ['name' => 'Clientes', 'key' => 'agenda_clients'],
                ['name' => 'Empleados', 'key' => 'agenda_employees'],
                ['name' => 'Proveedores', 'key' => 'agenda_suppliers'],
            ]],
            ['name' => 'Centro de Servicios', 'key' => 'service_center', 'submodules' => [
                ['name' => 'Órdenes de trabajo', 'key' => 'work_orders'],
                ['name' => 'Preventivos', 'key' => 'preventives'],
                ['name' => 'Equipos (Historial)', 'key' => 'equipment_history'],
                ['name' => 'Clientes (Historial)', 'key' => 'clients_history'],
                ['name' => 'Estadísticas', 'key' => 'service_stats'],
            ]],
            ['name' => 'Configuración de taller', 'key' => 'workshop_config', 'submodules' => [
                ['name' => 'Plantilla de tareas', 'key' => 'task_templates'],
                ['name' => 'Diagnósticos', 'key' => 'diagnostics'],
                ['name' => 'Marcas y modelos', 'key' => 'brand_models'],
                ['name' => 'Accesorios', 'key' => 'accessories'],
                ['name' => 'Áreas', 'key' => 'areas'],
                ['name' => 'Tipos de Equipos', 'key' => 'device_types'],
            ]],
            ['name' => 'Cotizaciones', 'key' => 'quotes', 'submodules' => [
                ['name' => 'Cotizaciones', 'key' => 'quotes_manage'],
                ['name' => 'Configuración', 'key' => 'quotes_config'],
            ]],
            ['name' => 'Productos', 'key' => 'products', 'submodules' => [
                ['name' => 'Administrar productos', 'key' => 'products_manage'],
                ['name' => 'Categorías', 'key' => 'products_categories'],
                ['name' => 'Ajuste de precios', 'key' => 'products_price_adjust'],
                ['name' => 'Importador', 'key' => 'products_import'],
            ]],
            ['name' => 'Stock', 'key' => 'stock', 'submodules' => [
                ['name' => 'Control de stock', 'key' => 'stock_control'],
                ['name' => 'Ingreso de stock (Compras)', 'key' => 'stock_purchases'],
                ['name' => 'Ajuste de stock', 'key' => 'stock_adjustments'],
            ]],
            ['name' => 'Servicios', 'key' => 'services', 'submodules' => [
                ['name' => 'Administrar servicios', 'key' => 'services_manage'],
            ]],
            ['name' => 'Punto de Venta', 'key' => 'pos', 'submodules' => [
                ['name' => 'Tipos de descuentos', 'key' => 'pos_discounts'],
                ['name' => 'Configuración', 'key' => 'pos_config'],
                ['name' => 'Usuarios autorizados', 'key' => 'pos_users'],
            ]],
            ['name' => 'Contable', 'key' => 'accounting', 'submodules' => [
                ['name' => 'Caja General', 'key' => 'acc_cash_general'],
                ['name' => 'Caja acumulada', 'key' => 'acc_cash_acc'],
                ['name' => 'Cuentas corrientes', 'key' => 'acc_current_accounts'],
                ['name' => 'Cheques', 'key' => 'acc_cheques'],
                ['name' => 'Cuentas bancarias', 'key' => 'acc_bank_accounts'],
                ['name' => 'Estadísticas', 'key' => 'acc_stats'],
                ['name' => 'Configuración', 'key' => 'acc_config'],
            ]],
            ['name' => 'Sistema', 'key' => 'system', 'submodules' => [
                ['name' => 'Usuarios', 'key' => 'sys_users'],
                ['name' => 'Sucursales', 'key' => 'sys_branches'],
                ['name' => 'Niveles de Acceso', 'key' => 'sys_access_levels'],
                ['name' => 'Configuración', 'key' => 'sys_config'],
                ['name' => 'WhatsApp / SMS', 'key' => 'sys_whatsapp'],
            ]],
        ];
    }

    public function toggleStatus(AccessLevel $accessLevel)
    {
        $accessLevel->update(['active' => !$accessLevel->active]);
        return response()->json(['success' => true, 'active' => $accessLevel->active]);
    }

    public function destroy(AccessLevel $accessLevel)
    {
        $accessLevel->delete();
        return back()->with('success', 'Nivel de acceso eliminado correctamente.');
    }

    public function export(string $format)
    {
        $accessLevels = AccessLevel::orderBy('name')->get();

        if ($format === 'excel') {
            $filename = 'niveles_de_acceso_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];
            $callback = function () use ($accessLevels) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF");
                fputcsv($file, ['Nivel de Acceso', 'Descripción', 'Estado'], ';');
                foreach ($accessLevels as $level) {
                    fputcsv($file, [
                        $level->name,
                        $level->description ?? '',
                        $level->active ? 'Activo' : 'Inactivo',
                    ], ';');
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        return view('sistema.access-levels.export-pdf', compact('accessLevels'));
    }
}

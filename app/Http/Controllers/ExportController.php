<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExportController extends Controller
{
    /**
     * Generic export for any module.
     * Usage: Route::get('exportar/{format}', [ExportController::class, 'export'])->name('module.export')->defaults('module', 'module_name');
     */
    public function export(Request $request, string $format, string $module)
    {
        $data = $this->getModuleData($module, $request);
        $title = $data['title'];
        $columns = $data['columns'];
        $rows = $data['rows'];

        if ($format === 'excel') {
            $filename = str_replace(' ', '_', strtolower($title)) . '_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];
            $callback = function () use ($columns, $rows) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF");
                fputcsv($file, $columns, ';');
                foreach ($rows as $row) {
                    fputcsv($file, $row, ';');
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        // PDF
        return view('exports.pdf', compact('title', 'columns', 'rows'));
    }

    private function getModuleData(string $module, Request $request): array
    {
        return match ($module) {
            'branches' => $this->getBranchesData(),
            'agenda_clients' => $this->getAgendaClientsData(),
            'agenda_employees' => $this->getAgendaEmployeesData(),
            'agenda_suppliers' => $this->getAgendaSuppliersData(),
            'work_orders' => $this->getWorkOrdersData(),
            'history' => $this->getHistoryData($request),
            'preventives' => $this->getPreventivesData(),
            'equipment' => $this->getEquipmentData(),
            'service_clients' => $this->getServiceClientsData(),
            'task_templates' => $this->getGenericData('Plantillas de Tareas', ['Nombre', 'Descripción', 'Estado']),
            'diagnostics' => $this->getGenericData('Diagnósticos', ['Nombre', 'Descripción', 'Estado']),
            'brands' => $this->getGenericData('Marcas y Modelos', ['Marca', 'Modelo', 'Estado']),
            'accessories' => $this->getGenericData('Accesorios', ['Nombre', 'Descripción', 'Estado']),
            'areas' => $this->getGenericData('Áreas de Trabajo', ['Nombre', 'Descripción', 'Estado']),
            'device_types' => $this->getDeviceTypesData(),
            'quotes' => $this->getQuotesData(),
            'products' => $this->getProductsData(),
            'categories' => $this->getCategoriesData(),
            'stock_control' => $this->getStockControlData(),
            'stock_adjustments' => $this->getGenericData('Ajustes de Stock', ['Fecha', 'Producto', 'Tipo', 'Cantidad', 'Motivo']),
            'stock_purchases' => $this->getGenericData('Compras', ['Fecha', 'Proveedor', 'Producto', 'Cantidad', 'Costo']),
            'services' => $this->getServicesData(),
            'discount_types' => $this->getDiscountTypesData(),
            'pos_users' => $this->getGenericData('Usuarios Autorizados POS', ['Nombre', 'Correo', 'Nivel', 'Estado']),
            'caja_general' => $this->getCajaGeneralData(),
            'caja_acumulada' => $this->getGenericData('Caja Acumulada', ['Fecha', 'Concepto', 'Ingreso', 'Egreso', 'Saldo']),
            'current_accounts' => $this->getGenericData('Cuentas Corrientes', ['Cliente', 'Total', 'Pagado', 'Saldo', 'Estado']),
            'cheques' => $this->getGenericData('Cheques', ['Número', 'Banco', 'Monto', 'Fecha', 'Estado']),
            'bank_accounts' => $this->getGenericData('Cuentas Bancarias', ['Banco', 'Número', 'Tipo', 'Saldo', 'Estado']),
            default => $this->getGenericData('Exportación', ['Dato 1', 'Dato 2', 'Estado']),
        };
    }

    private function getBranchesData(): array
    {
        $branches = \App\Models\Branch::all();
        $rows = $branches->map(fn($b) => [$b->name, $b->address ?? '', $b->phone ?? '', $b->email ?? ''])->toArray();
        return ['title' => 'Sucursales', 'columns' => ['Nombre', 'Dirección', 'Teléfono', 'Email'], 'rows' => $rows];
    }

    private function getAgendaClientsData(): array
    {
        return $this->getGenericData('Clientes', ['Nombre', 'Teléfono', 'Email', 'Dirección', 'Estado']);
    }

    private function getAgendaEmployeesData(): array
    {
        return $this->getGenericData('Empleados', ['Nombre', 'Cargo', 'Teléfono', 'Email', 'Estado']);
    }

    private function getAgendaSuppliersData(): array
    {
        return $this->getGenericData('Proveedores', ['Nombre', 'Contacto', 'Teléfono', 'Email', 'Estado']);
    }

    private function getWorkOrdersData(): array
    {
        $orders = \App\Models\WorkOrder::with(['client', 'equipment'])->get();
        $rows = $orders->map(fn($o) => [
            $o->id,
            $o->client->name ?? '—',
            $o->description ?? '—',
            $o->status,
            $o->created_at->format('d/m/Y')
        ])->toArray();
        return ['title' => 'Órdenes de Trabajo', 'columns' => ['N° Orden', 'Cliente', 'Descripción', 'Estado', 'Fecha'], 'rows' => $rows];
    }

    private function getPreventivesData(): array
    {
        return $this->getGenericData('Preventivos', ['N°', 'Cliente', 'Equipo', 'Próxima Fecha', 'Estado']);
    }

    private function getEquipmentData(): array
    {
        return $this->getGenericData('Equipos', ['Serie', 'Modelo', 'Cliente', 'Tipo', 'Estado']);
    }

    private function getServiceClientsData(): array
    {
        return $this->getGenericData('Clientes Servicio', ['Nombre', 'Teléfono', 'Email', 'Equipos', 'Órdenes']);
    }

    private function getQuotesData(): array
    {
        return $this->getGenericData('Cotizaciones', ['N°', 'Cliente', 'Fecha', 'Total', 'Estado']);
    }

    private function getProductsData(): array
    {
        $products = \App\Models\Product::with('category')->get();
        $rows = $products->map(fn($p) => [
            $p->barcode ?? '—',
            $p->sku ?? '—',
            $p->name,
            ($p->color ?? '') . ($p->design ? " ($p->design)" : ''),
            $p->category->name ?? '—',
            $p->stock ?? 0,
            $p->min_stock ?? 0,
            number_format($p->cost_price ?? 0, 2),
            number_format($p->selling_price ?? 0, 2),
            ($p->profit_margin ?? 0) . '%',
            ($p->tax_rate ?? 0) . '%',
            number_format($p->final_price ?? 0, 2),
        ])->toArray();

        return [
            'title' => 'Catálogo Detallado de Productos',
            'columns' => [
                'Cód. Barra', 'SKU', 'Nombre', 'Color/Diseño', 'Categoría', 
                'Stock', 'Min', 'Costo', 'P. Venta', 'Margen', 'IVA', 'P. Final'
            ],
            'rows' => $rows
        ];
    }

    private function getCategoriesData(): array
    {
        $categories = \App\Models\ProductCategory::all();
        $rows = $categories->map(fn($c) => [$c->name, $c->description ?? '', $c->parent ? $c->parent->name : '—'])->toArray();
        return ['title' => 'Categorías de Productos', 'columns' => ['Nombre', 'Descripción', 'Categoría Padre'], 'rows' => $rows];
    }

    private function getStockControlData(): array
    {
        $branchId = request('branch_id');
        $search = request('search');

        $query = \App\Models\Product::with('category');

        if ($branchId) {
            $query->leftJoin('branch_product', function ($join) use ($branchId) {
                $join->on('products.id', '=', 'branch_product.product_id')
                     ->where('branch_product.branch_id', '=', $branchId);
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

        $products = $query->get();

        $rows = $products->map(function($p) {
            $stock = $p->branch_stock ?? 0;
            $min = $p->min_stock ?? 0;
            $max = $p->max_stock;
            
            $status = 'Normal';
            if ($stock <= $min) {
                $status = 'Bajo';
            } elseif ($max && $stock > $max) {
                $status = 'Excedido';
            }

            return [
                $p->name,
                $p->sku ?? $p->barcode ?? '—',
                number_format($stock, 2),
                number_format($min, 2),
                $max ? number_format($max, 2) : '—',
                $status
            ];
        })->toArray();

        $branchName = $branchId ? (\App\Models\Branch::find($branchId)?->name ?? '') : 'General';

        return [
            'title' => "Control de Stock - $branchName",
            'columns' => ['Producto', 'Código', 'Stock Actual', 'Mínimo', 'Máximo', 'Estado'],
            'rows' => $rows
        ];
    }

    private function getServicesData(): array
    {
        $services = \App\Models\Service::all();
        $rows = $services->map(fn($s) => [$s->name, number_format($s->price, 2), $s->duration ?? '', $s->active ? 'Activo' : 'Inactivo'])->toArray();
        return ['title' => 'Servicios', 'columns' => ['Nombre', 'Precio', 'Duración', 'Estado'], 'rows' => $rows];
    }

    private function getDiscountTypesData(): array
    {
        $types = \App\Models\DiscountType::all();
        $rows = $types->map(fn($d) => [$d->name, $d->type ?? '', $d->value ?? '', $d->active ? 'Activo' : 'Inactivo'])->toArray();
        return ['title' => 'Tipos de Descuentos', 'columns' => ['Nombre', 'Tipo', 'Valor', 'Estado'], 'rows' => $rows];
    }

    private function getCajaGeneralData(): array
    {
        return $this->getGenericData('Caja General', ['Fecha Apertura', 'Monto Inicial', 'Ingresos', 'Egresos', 'Estado']);
    }

    private function getHistoryData(Request $request): array
    {
        $deliveredQuery = \App\Models\WorkOrder::where('status', 'Entregado')
            ->with(['client', 'equipment.brand', 'equipment.deviceModel']);

        $deletedQuery = \App\Models\WorkOrder::onlyTrashed()
            ->with(['client', 'equipment.brand', 'equipment.deviceModel']);

        if ($request->filled('from')) {
            $deliveredQuery->where('updated_at', '>=', $request->from);
            $deletedQuery->where('deleted_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $deliveredQuery->where('updated_at', '<=', $request->to . ' 23:59:59');
            $deletedQuery->where('deleted_at', '<=', $request->to . ' 23:59:59');
        }

        $delivered = $deliveredQuery->latest('updated_at')->get();
        $deleted = $deletedQuery->latest('deleted_at')->get();

        $rows = [];
        // Header indicator for the group
        $rows[] = ['--- ÓRDENES ENTREGADAS ---', '', '', '', '', '', ''];
        
        foreach ($delivered as $o) {
            $rows[] = [
                $o->id,
                $o->updated_at->format('d/m/Y'),
                (optional($o->client)->name ?? '') . ' ' . (optional($o->client)->surname ?? ''),
                optional(optional($o->equipment)->brand)->name ?? '—',
                optional(optional($o->equipment)->deviceModel)->name ?? '—',
                $o->responsible ?? '—',
                $o->budget
            ];
        }

        $rows[] = ['', '', '', '', '', '', ''];
        $rows[] = ['--- ARCHIVO ELIMINADO ---', '', '', '', '', '', ''];

        foreach ($deleted as $o) {
            $rows[] = [
                $o->id,
                $o->deleted_at->format('d/m/Y'),
                (optional($o->client)->name ?? '') . ' ' . (optional($o->client)->surname ?? ''),
                optional(optional($o->equipment)->brand)->name ?? '—',
                optional(optional($o->equipment)->deviceModel)->name ?? '—',
                'ELIMINADA',
                $o->budget
            ];
        }

        return [
            'title' => 'Historial de Órdenes',
            'columns' => ['N°', 'Fecha', 'Cliente', 'Marca', 'Modelo', 'Resp', 'Precio'],
            'rows' => $rows
        ];
    }

    private function getDeviceTypesData(): array
    {
        $types = \App\Models\DeviceType::orderBy('name')->get();
        $rows = $types->map(fn($t) => [
            $t->name,
            $t->description ?? '—',
            $t->is_default ? 'Predeterminado' : ($t->active ? 'Activo' : 'Inactivo'),
        ])->toArray();
        return ['title' => 'Tipos de Equipos', 'columns' => ['Nombre', 'Descripción', 'Estado'], 'rows' => $rows];
    }

    private function getGenericData(string $title, array $columns): array
    {
        return ['title' => $title, 'columns' => $columns, 'rows' => []];
    }
}

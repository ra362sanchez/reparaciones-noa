<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPriceAdjustController;
use App\Http\Controllers\ProductImportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::prefix('sistema')->name('sistema.')->group(function () {
        // Usuarios
        Route::get('usuarios', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
        Route::post('usuarios', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
        Route::put('usuarios/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
        Route::delete('usuarios/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
        Route::get('usuarios/exportar/{format}', [App\Http\Controllers\UserController::class, 'export'])->name('users.export');
        Route::post('usuarios/{user}/sucursales', [App\Http\Controllers\UserController::class, 'syncBranches'])->name('users.sync-branches');

        // Niveles de Acceso
        Route::get('usuarios/niveles-de-acceso', [App\Http\Controllers\AccessLevelController::class, 'index'])->name('users.access-levels.index');
        Route::post('usuarios/niveles-de-acceso', [App\Http\Controllers\AccessLevelController::class, 'store'])->name('users.access-levels.store');
        Route::put('usuarios/niveles-de-acceso/{accessLevel}', [App\Http\Controllers\AccessLevelController::class, 'update'])->name('users.access-levels.update');
        Route::patch('usuarios/niveles-de-acceso/{accessLevel}/toggle', [App\Http\Controllers\AccessLevelController::class, 'toggleStatus'])->name('users.access-levels.toggle');
        Route::delete('usuarios/niveles-de-acceso/{accessLevel}', [App\Http\Controllers\AccessLevelController::class, 'destroy'])->name('users.access-levels.destroy');
        Route::get('usuarios/niveles-de-acceso/exportar/{format}', [App\Http\Controllers\AccessLevelController::class, 'export'])->name('users.access-levels.export');


        // Sucursales
        Route::get('sucursales', [App\Http\Controllers\BranchController::class, 'index'])->name('branches.index');
        Route::post('sucursales', [App\Http\Controllers\BranchController::class, 'store'])->name('branches.store');
        Route::put('sucursales/{branch}', [App\Http\Controllers\BranchController::class, 'update'])->name('branches.update');
        Route::delete('sucursales/{branch}', [App\Http\Controllers\BranchController::class, 'destroy'])->name('branches.destroy');
        Route::post('sucursales/{branch}/usuarios', [App\Http\Controllers\BranchController::class, 'syncUsers'])->name('branches.sync-users');

        // Configuración del Sistema
        Route::get('configuracion', [App\Http\Controllers\SystemConfigController::class, 'index'])->name('config.index');
        Route::put('configuracion', [App\Http\Controllers\SystemConfigController::class, 'update'])->name('config.update');

        // WhatsApp / SMS
        Route::get('whatsapp', [App\Http\Controllers\WhatsAppController::class, 'index'])->name('whatsapp.index');
    });

    // Agenda
    Route::get('/agenda/clientes', [App\Http\Controllers\AgendaClientController::class, 'index'])->name('agenda.clients.index');
    Route::post('/agenda/clientes', [App\Http\Controllers\AgendaClientController::class, 'store'])->name('agenda.clients.store');
    Route::put('/agenda/clientes/{client}', [App\Http\Controllers\AgendaClientController::class, 'update'])->name('agenda.clients.update');
    Route::delete('/agenda/clientes/{client}', [App\Http\Controllers\AgendaClientController::class, 'destroy'])->name('agenda.clients.destroy');
    Route::get('/agenda/empleados', [App\Http\Controllers\AgendaEmployeeController::class, 'index'])->name('agenda.employees.index');
    Route::post('/agenda/empleados', [App\Http\Controllers\AgendaEmployeeController::class, 'store'])->name('agenda.employees.store');
    Route::put('/agenda/empleados/{employee}', [App\Http\Controllers\AgendaEmployeeController::class, 'update'])->name('agenda.employees.update');
    Route::delete('/agenda/empleados/{employee}', [App\Http\Controllers\AgendaEmployeeController::class, 'destroy'])->name('agenda.employees.destroy');
    Route::get('/agenda/empleados/categorias', [App\Http\Controllers\EmployeeCategoryController::class, 'index'])->name('agenda.employee_categories.index');
    Route::post('/agenda/empleados/categorias', [App\Http\Controllers\EmployeeCategoryController::class, 'store'])->name('agenda.employee_categories.store');
    Route::put('/agenda/empleados/categorias/{category}', [App\Http\Controllers\EmployeeCategoryController::class, 'update'])->name('agenda.employee_categories.update');
    Route::delete('/agenda/empleados/categorias/{category}', [App\Http\Controllers\EmployeeCategoryController::class, 'destroy'])->name('agenda.employee_categories.destroy');
    Route::get('/agenda/proveedores', [App\Http\Controllers\AgendaSupplierController::class, 'index'])->name('agenda.suppliers.index');
    Route::post('/agenda/proveedores', [App\Http\Controllers\AgendaSupplierController::class, 'store'])->name('agenda.suppliers.store');
    Route::put('/agenda/proveedores/{supplier}', [App\Http\Controllers\AgendaSupplierController::class, 'update'])->name('agenda.suppliers.update');
    Route::delete('/agenda/proveedores/{supplier}', [App\Http\Controllers\AgendaSupplierController::class, 'destroy'])->name('agenda.suppliers.destroy');

    // Centro de Servicios
    Route::get('/ordenes', [App\Http\Controllers\WorkOrderController::class, 'index'])->name('work_orders.index');
    Route::get('/ordenes/historial', [App\Http\Controllers\WorkOrderController::class, 'history'])->name('work_orders.history');
    Route::post('/ordenes', [App\Http\Controllers\WorkOrderController::class, 'store'])->name('work_orders.store');
    Route::put('/ordenes/{order}', [App\Http\Controllers\WorkOrderController::class, 'update'])->name('work_orders.update');
    Route::get('/ordenes/resumen', [App\Http\Controllers\WorkOrderController::class, 'printSummary'])->name('work_orders.print-summary');
    Route::get('/ordenes/{order}/print-a4', [App\Http\Controllers\WorkOrderController::class, 'printA4'])->name('work_orders.print-a4');
    Route::get('/ordenes/{order}/print-ticket', [App\Http\Controllers\WorkOrderController::class, 'printTicket'])->name('work_orders.print-ticket');
    Route::get('/ordenes/{order}/print-withdrawal', [App\Http\Controllers\WorkOrderController::class, 'printWithdrawal'])->name('work_orders.print-withdrawal');
    Route::get('/ordenes/{order}/print-invoice', [App\Http\Controllers\WorkOrderController::class, 'printInvoice'])->name('work_orders.print-invoice');
    Route::get('/ordenes/{order}/quick-report', [App\Http\Controllers\WorkOrderController::class, 'printQuickReport'])->name('work_orders.quick-report');
    Route::get('/ordenes/{order}/print-label', [App\Http\Controllers\WorkOrderController::class, 'printLabel'])->name('work_orders.print-label');
    Route::delete('/ordenes/{order}', [App\Http\Controllers\WorkOrderController::class, 'destroy'])->name('work_orders.destroy');
    Route::get('/preventivos', [App\Http\Controllers\PreventiveController::class, 'index'])->name('preventives.index');
    Route::post('/preventivos', [App\Http\Controllers\PreventiveController::class, 'store'])->name('preventives.store');
    Route::put('/preventivos/{preventive}', [App\Http\Controllers\PreventiveController::class, 'update'])->name('preventives.update');
    Route::delete('/preventivos/{preventive}', [App\Http\Controllers\PreventiveController::class, 'destroy'])->name('preventives.destroy');
    Route::get('/equipos', [App\Http\Controllers\EquipmentController::class, 'index'])->name('equipment.index');
    Route::get('/equipos/buscar', [App\Http\Controllers\EquipmentController::class, 'search'])->name('equipment.search');
    Route::post('/equipos', [App\Http\Controllers\EquipmentController::class, 'store'])->name('equipment.store');
    Route::put('/equipos/{equipment}', [App\Http\Controllers\EquipmentController::class, 'update'])->name('equipment.update');
    Route::delete('/equipos/{equipment}', [App\Http\Controllers\EquipmentController::class, 'destroy'])->name('equipment.destroy');
    Route::get('/equipos/{equipment}/history', [App\Http\Controllers\EquipmentController::class, 'history'])->name('equipment.history');
    Route::get('/clientes', [App\Http\Controllers\ClientController::class, 'index'])->name('clients.index');
    Route::get('/clientes/buscar', [App\Http\Controllers\ClientController::class, 'search'])->name('clients.search');
    Route::get('/clientes/{client}/actividad', [App\Http\Controllers\ClientController::class, 'activity'])->name('clients.activity');
    Route::put('/clientes/{client}', [App\Http\Controllers\ClientController::class, 'update'])->name('clients.update');
    Route::get('/estadisticas-servicio', [App\Http\Controllers\ServiceStatsController::class, 'index'])->name('service_stats.index');

    // Quick Create (Entities)
    Route::post('/quick-create/brand', [App\Http\Controllers\QuickCreateController::class, 'storeBrand'])->name('quick.brand.store');
    Route::post('/quick-create/type', [App\Http\Controllers\QuickCreateController::class, 'storeDeviceType'])->name('quick.type.store');
    Route::post('/quick-create/model', [App\Http\Controllers\QuickCreateController::class, 'storeDeviceModel'])->name('quick.model.store');
    Route::get('/api/brands', [App\Http\Controllers\QuickCreateController::class, 'listBrands']);
    Route::get('/api/work-orders', [App\Http\Controllers\WorkOrderController::class, 'apiIndex']);
    Route::post('/api/work-orders/{order}/deliver', [App\Http\Controllers\WorkOrderController::class, 'deliver']);
    Route::get('/api/device-types', [App\Http\Controllers\QuickCreateController::class, 'listDeviceTypes']);
    Route::get('/api/device-models', [App\Http\Controllers\QuickCreateController::class, 'listDeviceModels']);

    // Configuración de Taller
    Route::get('/configuracion/plantillas-tareas', [App\Http\Controllers\TaskTemplateController::class, 'index'])->name('task_templates.index');
    Route::get('/configuracion/diagnosticos', [App\Http\Controllers\DiagnosticController::class, 'index'])->name('diagnostics.index');
    Route::get('/configuracion/marcas-modelos', [App\Http\Controllers\BrandModelController::class, 'index'])->name('brand_models.index');
    Route::post('/configuracion/marcas-modelos', [App\Http\Controllers\BrandModelController::class, 'storeBrand'])->name('brand_models.store');
    Route::get('/configuracion/marcas-modelos/{brand}/editar', [App\Http\Controllers\BrandModelController::class, 'edit'])->name('brand_models.edit');
    Route::put('/configuracion/marcas-modelos/{brand}', [App\Http\Controllers\BrandModelController::class, 'update'])->name('brand_models.update');
    Route::delete('/configuracion/marcas-modelos/{brand}', [App\Http\Controllers\BrandModelController::class, 'destroyBrand'])->name('brand_models.destroy');
    Route::get('/configuracion/marcas-modelos/{brand}/modelos', [App\Http\Controllers\BrandModelController::class, 'getModels']);
    Route::post('/configuracion/marcas-modelos/{brand}/modelos', [App\Http\Controllers\BrandModelController::class, 'storeModel']);
    Route::put('/configuracion/modelos/{model}', [App\Http\Controllers\BrandModelController::class, 'updateModel']);
    Route::delete('/configuracion/modelos/{model}', [App\Http\Controllers\BrandModelController::class, 'destroyModel']);
    Route::get('/configuracion/accesorios', [App\Http\Controllers\AccessoryController::class, 'index'])->name('accessories.index');
    Route::get('/configuracion/accesorios/lista', [App\Http\Controllers\AccessoryController::class, 'getAccessories']);
    Route::post('/configuracion/accesorios', [App\Http\Controllers\AccessoryController::class, 'store']);
    Route::put('/configuracion/accesorios/{accessory}', [App\Http\Controllers\AccessoryController::class, 'update']);
    Route::delete('/configuracion/accesorios/{accessory}', [App\Http\Controllers\AccessoryController::class, 'destroy']);
    Route::get('/configuracion/areas', [App\Http\Controllers\AreaController::class, 'index'])->name('areas.index');
    Route::get('/configuracion/areas/lista', [App\Http\Controllers\AreaController::class, 'getAreas']);
    Route::post('/configuracion/areas', [App\Http\Controllers\AreaController::class, 'store']);
    Route::put('/configuracion/areas/{area}', [App\Http\Controllers\AreaController::class, 'update']);
    Route::delete('/configuracion/areas/{area}', [App\Http\Controllers\AreaController::class, 'destroy']);
    
    // Submódulos Áreas
    Route::get('/configuracion/areas/{area}/estados', [App\Http\Controllers\AreaController::class, 'getStates']);
    Route::get('/configuracion/areas/{area}/usuarios', [App\Http\Controllers\AreaController::class, 'getUsers']);
    Route::post('/configuracion/areas/{area}/usuarios', [App\Http\Controllers\AreaController::class, 'toggleUser']);
    Route::post('/configuracion/areas/{area}/estados', [App\Http\Controllers\AreaStateController::class, 'store']);
    Route::put('/configuracion/estados/{areaState}', [App\Http\Controllers\AreaStateController::class, 'update']);
    Route::delete('/configuracion/estados/{areaState}', [App\Http\Controllers\AreaStateController::class, 'destroy']);
    Route::get('/configuracion/tipos-equipos', [App\Http\Controllers\DeviceTypeController::class, 'index'])->name('device_types.index');
    Route::get('/configuracion/tipos-equipos/lista', [App\Http\Controllers\DeviceTypeController::class, 'getTypes']);
    Route::post('/configuracion/tipos-equipos', [App\Http\Controllers\DeviceTypeController::class, 'store']);
    Route::put('/configuracion/tipos-equipos/{deviceType}', [App\Http\Controllers\DeviceTypeController::class, 'update']);
    Route::delete('/configuracion/tipos-equipos/{deviceType}', [App\Http\Controllers\DeviceTypeController::class, 'destroy']);

    // Cotizaciones
    Route::get('/cotizaciones', [App\Http\Controllers\QuoteController::class, 'index'])->name('quotes.index');
    Route::post('/cotizaciones', [App\Http\Controllers\QuoteController::class, 'store'])->name('quotes.store');
    Route::get('/cotizaciones/{quote}/pdf', [App\Http\Controllers\QuoteController::class, 'download'])->name('quotes.pdf');
    Route::delete('/cotizaciones/{quote}', [App\Http\Controllers\QuoteController::class, 'destroy'])->name('quotes.destroy');
    Route::get('/cotizaciones/configuracion', [App\Http\Controllers\QuoteConfigController::class, 'index'])->name('quotes.config');
    Route::post('/cotizaciones/configuracion', [App\Http\Controllers\QuoteConfigController::class, 'store'])->name('quotes.config.store');

    // Módulo de Productos
    Route::prefix('productos')->name('products.')->group(function () {
        // Categorías
        Route::get('categorias/lista', [ProductCategoryController::class, 'getCategories'])->name('categories.list');
        Route::resource('categorias', ProductCategoryController::class)->names('categories');

        // Administrar Productos (CRUD)
        Route::get('administrar/buscar', [ProductController::class, 'search'])->name('index.search');
        Route::get('administrar/generar-sku', [ProductController::class, 'generateSku'])->name('index.generate_sku');
        Route::get('administrar/{product}/barcode', [ProductController::class, 'barcode'])->name('index.barcode');
        Route::resource('administrar', ProductController::class)->names('index')->parameters(['administrar' => 'product']);

        // Ajuste de Precios
        Route::get('ajuste-precios', [ProductPriceAdjustController::class, 'index'])->name('price_adjust.index');
        Route::post('ajuste-precios', [ProductPriceAdjustController::class, 'update'])->name('price_adjust.update');

        // Importador
        Route::get('importador', [ProductImportController::class, 'index'])->name('import.index');
        Route::post('importador', [ProductImportController::class, 'store'])->name('import.store');
    });

    // Módulo de Stock
    Route::prefix('stock')->name('stock.')->group(function () {
        // Control de Stock
        Route::get('control', [App\Http\Controllers\StockControlController::class, 'index'])->name('control.index');
        Route::post('control/update-limits', [App\Http\Controllers\StockControlController::class, 'updateLimits'])->name('control.update-limits');

        // Ajuste de Stock
        Route::get('ajustes', [App\Http\Controllers\StockAdjustmentController::class, 'index'])->name('adjustments.index');
        Route::get('ajustes/crear', [App\Http\Controllers\StockAdjustmentController::class, 'create'])->name('adjustments.create');
        Route::post('ajustes', [App\Http\Controllers\StockAdjustmentController::class, 'store'])->name('adjustments.store');

        // Ingreso de Stock (Compras)
        Route::get('compras', [App\Http\Controllers\PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('compras/crear', [App\Http\Controllers\PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('compras', [App\Http\Controllers\PurchaseController::class, 'store'])->name('purchases.store');
    });

    // Módulo de Servicios
    Route::get('servicios/buscar', [App\Http\Controllers\ServiceController::class, 'search'])->name('services.search');
    Route::resource('servicios', App\Http\Controllers\ServiceController::class)->names('services');
    Route::resource('servicios-categorias', App\Http\Controllers\ServiceCategoryController::class)->names('service_categories');

    // Módulo de Refacciones
    Route::get('refacciones/generar-sku', [App\Http\Controllers\SparePartController::class, 'generateSku'])->name('parts.generate_sku');
    Route::resource('refacciones', App\Http\Controllers\SparePartController::class)->names('parts')->parameters(['refacciones' => 'part']);

    // Punto de Venta
    Route::prefix('punto-de-venta')->name('pos.')->group(function () {
        // Tipos de Descuentos
        Route::resource('tipos-descuentos', App\Http\Controllers\DiscountTypeController::class)
            ->names('discount_types')
            ->parameters(['tipos-descuentos' => 'discount_type']);

        // Configuración
        Route::get('configuracion', [App\Http\Controllers\PosSettingController::class, 'index'])
            ->name('settings.index');
        Route::put('configuracion', [App\Http\Controllers\PosSettingController::class, 'update'])
            ->name('settings.update');

        // Usuarios Autorizados
        Route::get('usuarios-autorizados', [App\Http\Controllers\PosAuthorizedUserController::class, 'index'])
            ->name('authorized_users.index');

        // Nueva Ventana de Ventas
        Route::get('ventas', [App\Http\Controllers\PosVentaController::class, 'index'])
            ->name('ventas');
        
        // Órdenes Entregadas (AJAX)
        Route::get('ordenes-entregadas', [App\Http\Controllers\PosVentaController::class, 'getDeliveredOrders'])
            ->name('delivered_orders');
        Route::post('procesar-venta', [App\Http\Controllers\PosVentaController::class, 'processSale'])->name('process_sale');
        Route::get('comprobantes', [App\Http\Controllers\PosVentaController::class, 'getInvoices'])->name('get_invoices');
    });

    // Contable
    Route::prefix('contable')->name('contable.')->group(function () {

        // Caja General
        Route::get('caja-general', [App\Http\Controllers\CajaGeneralController::class, 'index'])->name('caja_general.index');
        Route::post('caja-general/abrir', [App\Http\Controllers\CajaGeneralController::class, 'open'])->name('caja_general.open');
        Route::patch('caja-general/{cashRegister}/cerrar', [App\Http\Controllers\CajaGeneralController::class, 'close'])->name('caja_general.close');
        Route::post('caja-general/movimiento', [App\Http\Controllers\CajaGeneralController::class, 'storeMovement'])->name('caja_general.store_movement');

        // Caja Acumulada
        Route::get('caja-acumulada', [App\Http\Controllers\CajaAcumuladaController::class, 'index'])->name('caja_acumulada.index');
        Route::get('caja-acumulada/crear', [App\Http\Controllers\CajaAcumuladaController::class, 'create'])->name('caja_acumulada.create');
        Route::post('caja-acumulada', [App\Http\Controllers\CajaAcumuladaController::class, 'store'])->name('caja_acumulada.store');
        Route::get('caja-acumulada/sincronizar', [App\Http\Controllers\CajaAcumuladaController::class, 'sync'])->name('caja_acumulada.sync');


        // Cuentas Corrientes
        Route::resource('cuentas-corrientes', App\Http\Controllers\CurrentAccountController::class)
            ->names('current_accounts');

        // Cheques
        Route::resource('cheques', App\Http\Controllers\ChequeController::class)
            ->names('cheques');

        // Cuentas Bancarias
        Route::resource('cuentas-bancarias', App\Http\Controllers\BankAccountController::class)
            ->names('bank_accounts');

        // Estadísticas
        Route::get('estadisticas', [App\Http\Controllers\ContableStatController::class, 'index'])
            ->name('stats.index');

        // Configuración (tabbed, with sub-actions for each entity)
        Route::get('configuracion', [App\Http\Controllers\ContableConfigController::class, 'index'])
            ->name('config.index');

        // Tipos de Ingresos
        Route::post('configuracion/tipos-ingresos', [App\Http\Controllers\ContableConfigController::class, 'storeIncomeType'])
            ->name('config.income_types.store');
        Route::delete('configuracion/tipos-ingresos/{incomeType}', [App\Http\Controllers\ContableConfigController::class, 'destroyIncomeType'])
            ->name('config.income_types.destroy');

        // Tipos de Egresos
        Route::post('configuracion/tipos-egresos', [App\Http\Controllers\ContableConfigController::class, 'storeExpenseType'])
            ->name('config.expense_types.store');
        Route::delete('configuracion/tipos-egresos/{expenseType}', [App\Http\Controllers\ContableConfigController::class, 'destroyExpenseType'])
            ->name('config.expense_types.destroy');

        // Bancos
        Route::post('configuracion/bancos', [App\Http\Controllers\ContableConfigController::class, 'storeBank'])
            ->name('config.banks.store');
        Route::delete('configuracion/bancos/{bank}', [App\Http\Controllers\ContableConfigController::class, 'destroyBank'])
            ->name('config.banks.destroy');

        // Tarjetas
        Route::post('configuracion/tarjetas', [App\Http\Controllers\ContableConfigController::class, 'storeCardType'])
            ->name('config.card_types.store');
        Route::delete('configuracion/tarjetas/{cardType}', [App\Http\Controllers\ContableConfigController::class, 'destroyCardType'])
            ->name('config.card_types.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ========================
    // EXPORT ROUTES (ALL MODULES)
    // ========================
    // Sistema
    Route::get('sistema/sucursales/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('sistema.branches.export')->defaults('module', 'branches');

    // Agenda
    Route::get('agenda/clientes/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('agenda.clients.export')->defaults('module', 'agenda_clients');
    Route::get('agenda/empleados/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('agenda.employees.export')->defaults('module', 'agenda_employees');
    Route::get('agenda/proveedores/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('agenda.suppliers.export')->defaults('module', 'agenda_suppliers');

    // Centro de Servicios
    Route::get('ordenes/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('work_orders.export')->defaults('module', 'work_orders');
    Route::get('preventivos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('preventives.export')->defaults('module', 'preventives');
    Route::get('equipos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('equipment.export')->defaults('module', 'equipment');
    Route::get('clientes/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('clients.export')->defaults('module', 'service_clients');

    // Configuración de Taller
    Route::get('configuracion/plantillas-tareas/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('task_templates.export')->defaults('module', 'task_templates');
    Route::get('configuracion/diagnosticos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('diagnostics.export')->defaults('module', 'diagnostics');
    Route::get('configuracion/marcas-modelos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('brand_models.export')->defaults('module', 'brands');
    Route::get('configuracion/accesorios/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('accessories.export')->defaults('module', 'accessories');
    Route::get('configuracion/areas/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('areas.export')->defaults('module', 'areas');
    Route::get('configuracion/tipos-equipos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('device_types.export')->defaults('module', 'device_types');

    // Cotizaciones
    Route::get('cotizaciones/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('quotes.export')->defaults('module', 'quotes');

    // Productos
    Route::get('productos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('products.export')->defaults('module', 'products');
    Route::get('productos/categorias/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('products.categories.export')->defaults('module', 'categories');

    // Stock
    Route::get('stock/control/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('stock.control.export')->defaults('module', 'stock_control');
    Route::get('stock/ajustes/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('stock.adjustments.export')->defaults('module', 'stock_adjustments');
    Route::get('stock/compras/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('stock.purchases.export')->defaults('module', 'stock_purchases');

    // Servicios
    Route::get('servicios/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('services.export')->defaults('module', 'services');

    // POS
    Route::get('punto-de-venta/tipos-descuentos/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('pos.discount_types.export')->defaults('module', 'discount_types');
    Route::get('punto-de-venta/usuarios-autorizados/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('pos.authorized_users.export')->defaults('module', 'pos_users');

    // Contable
    Route::get('contable/caja-general/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('contable.caja_general.export')->defaults('module', 'caja_general');
    Route::get('contable/caja-acumulada/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('contable.caja_acumulada.export')->defaults('module', 'caja_acumulada');
    Route::get('contable/cuentas-corrientes/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('contable.current_accounts.export')->defaults('module', 'current_accounts');
    Route::get('contable/cheques/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('contable.cheques.export')->defaults('module', 'cheques');
    Route::get('contable/cuentas-bancarias/exportar/{format}', [App\Http\Controllers\ExportController::class, 'export'])->name('contable.bank_accounts.export')->defaults('module', 'bank_accounts');
});

require __DIR__.'/auth.php';

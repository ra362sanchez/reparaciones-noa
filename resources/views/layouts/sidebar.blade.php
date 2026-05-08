<aside class="w-64 bg-gray-900 border-r border-blue-700 min-h-screen flex flex-col transition-all duration-300">
    <!-- Logo Area -->
    <div class="h-20 flex items-center justify-center border-b border-blue-700 bg-black">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/LOGO3.png') }}" alt="Reparaciones NoA" class="h-16 w-auto object-contain">
        </a>
    </div>

    <div class="px-4 py-4 flex gap-2 border-b border-blue-700/20">
        <a href="{{ route('contable.caja_general.index') }}" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-2 rounded-md flex justify-center items-center transition-colors shadow-lg shadow-blue-900/20" title="Nueva Operación">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </a>
        <a href="{{ route('pos.ventas') }}" target="_blank" class="flex-1 bg-gray-800 hover:bg-gray-700 text-blue-400 py-2 rounded-md flex justify-center items-center border border-blue-700 transition-colors" title="Punto de Venta / Ventas">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
        </a>
    </div>

    <!-- Navigation Menu -->
    @php
        $permissions = auth()->user()->accessLevel?->permissions ?? [];
        $isSuperAdmin = auth()->user()->role == 'Super-Administrador';
        
        $hasAccess = function($moduleKey, $submoduleKey = null) use ($permissions, $isSuperAdmin) {
            if ($isSuperAdmin) return true;
            if ($submoduleKey) {
                return ($permissions[$moduleKey]['sub'][$submoduleKey]['access'] ?? 0) == 1;
            }
            return ($permissions[$moduleKey]['access'] ?? 0) == 1;
        };
    @endphp
    <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto border-t border-blue-700/20">
        <!-- Agenda -->
        @if($hasAccess('agenda'))
        <div x-data="{ open: {{ request()->routeIs('agenda.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">Agenda</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('agenda', 'agenda_clients'))
                <a href="{{ route('agenda.clients.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('agenda.clients.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Clientes</a>
                @endif
                @if($hasAccess('agenda', 'agenda_employees'))
                <a href="{{ route('agenda.employees.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('agenda.employees.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Empleados</a>
                @endif
                @if($hasAccess('agenda', 'agenda_suppliers'))
                <a href="{{ route('agenda.suppliers.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('agenda.suppliers.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Proveedores</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Centro de Servicios -->
        @if($hasAccess('service_center'))
        <div x-data="{ open: {{ request()->routeIs('work_orders.*', 'preventives.*', 'equipment.*', 'clients.*', 'service_stats.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span class="font-medium">Centro de Servicios</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('service_center', 'work_orders'))
                <a href="{{ route('work_orders.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('work_orders.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Órdenes de trabajo</a>
                @endif
                @if($hasAccess('service_center', 'preventives'))
                <a href="{{ route('preventives.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('preventives.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Preventivos</a>
                @endif
                @if($hasAccess('service_center', 'equipment_history'))
                <a href="{{ route('equipment.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('equipment.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Equipos (Historial)</a>
                @endif
                @if($hasAccess('service_center', 'clients_history'))
                <a href="{{ route('clients.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('clients.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Clientes (Historial)</a>
                @endif
                @if($hasAccess('service_center', 'service_stats'))
                <a href="{{ route('service_stats.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('service_stats.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Estadísticas</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Configuración de taller -->
        @if($hasAccess('workshop_config'))
        <div x-data="{ open: {{ request()->routeIs('task_templates.*', 'diagnostics.*', 'brand_models.*', 'accessories.*', 'areas.*', 'device_types.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="font-medium">Configuración de taller</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('workshop_config', 'task_templates'))
                <a href="{{ route('task_templates.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('task_templates.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Plantilla de tareas</a>
                @endif
                @if($hasAccess('workshop_config', 'diagnostics'))
                <a href="{{ route('diagnostics.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('diagnostics.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Diagnósticos</a>
                @endif
                @if($hasAccess('workshop_config', 'brand_models'))
                <a href="{{ route('brand_models.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('brand_models.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Marcas y modelos</a>
                @endif
                @if($hasAccess('workshop_config', 'accessories'))
                <a href="{{ route('accessories.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('accessories.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Accesorios</a>
                @endif
                @if($hasAccess('workshop_config', 'areas'))
                <a href="{{ route('areas.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('areas.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Áreas</a>
                @endif
                @if($hasAccess('workshop_config', 'device_types'))
                <a href="{{ route('device_types.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('device_types.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Tipos de Equipos</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Cotizaciones -->
        @if($hasAccess('quotes'))
        <div x-data="{ open: {{ request()->routeIs('quotes.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="font-medium">Cotizaciones</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('quotes', 'quotes_manage'))
                <a href="{{ route('quotes.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('quotes.index') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Cotizaciones</a>
                @endif
                @if($hasAccess('quotes', 'quotes_config'))
                <a href="{{ route('quotes.config') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('quotes.config') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Configuración</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Productos -->
        @if($hasAccess('products'))
        <div x-data="{ open: {{ request()->routeIs('products.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span class="font-medium">Productos</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('products', 'products_manage'))
                <a href="{{ route('products.index.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('products.index.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Administrar productos</a>
                @endif
                @if($hasAccess('products', 'products_categories'))
                <a href="{{ route('products.categories.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('products.categories.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Categorías</a>
                @endif
                @if($hasAccess('products', 'products_price_adjust'))
                <a href="{{ route('products.price_adjust.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('products.price_adjust.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Ajuste de precios</a>
                @endif
                @if($hasAccess('products', 'products_import'))
                <a href="{{ route('products.import.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('products.import.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Importador</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Stock -->
        @if($hasAccess('stock'))
        <div x-data="{ open: {{ request()->routeIs('stock.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                    </svg>
                    <span class="font-medium">Stock</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('stock', 'stock_control'))
                <a href="{{ route('stock.control.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('stock.control.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Control de stock</a>
                @endif
                @if($hasAccess('stock', 'stock_purchases'))
                <a href="{{ route('stock.purchases.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('stock.purchases.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Ingreso de stock (Compras)</a>
                @endif
                @if($hasAccess('stock', 'stock_adjustments'))
                <a href="{{ route('stock.adjustments.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('stock.adjustments.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Ajuste de stock</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Servicios -->
        @if($hasAccess('services'))
        <div x-data="{ open: {{ request()->routeIs('services.*', 'service_categories.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    <span class="font-medium">Servicios</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('services', 'services_manage'))
                <a href="{{ route('services.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('services.index') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Administrar servicios</a>
                @endif
                @if($hasAccess('services', 'services_categories'))
                <a href="{{ route('service_categories.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('service_categories.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Categoría servicios</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Refacciones -->
        @if($hasAccess('parts'))
        <div x-data="{ open: {{ request()->routeIs('parts.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                    <span class="font-medium">Refacciones</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('parts', 'parts_manage'))
                <a href="{{ route('parts.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('parts.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Administrar refacciones</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Punto de Venta -->
        @if($hasAccess('pos'))
        <div x-data="{ open: {{ request()->routeIs('pos.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="font-medium">Punto de Venta</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('pos', 'pos_discounts'))
                <a href="{{ route('pos.discount_types.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('pos.discount_types.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Tipos de descuentos</a>
                @endif
                @if($hasAccess('pos', 'pos_config'))
                <a href="{{ route('pos.settings.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('pos.settings.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Configuración</a>
                @endif
                @if($hasAccess('pos', 'pos_users'))
                <a href="{{ route('pos.authorized_users.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('pos.authorized_users.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Usuarios autorizados</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Contable -->
        @if($hasAccess('accounting'))
        <div x-data="{ open: {{ request()->routeIs('contable.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    <span class="font-medium">Contable</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('accounting', 'acc_cash_general'))
                <a href="{{ route('contable.caja_general.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.caja_general.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Caja General</a>
                @endif
                @if($hasAccess('accounting', 'acc_cash_acc'))
                <a href="{{ route('contable.caja_acumulada.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.caja_acumulada.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Caja acumulada</a>
                @endif
                @if($hasAccess('accounting', 'acc_current_accounts'))
                <a href="{{ route('contable.current_accounts.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.current_accounts.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Cuentas corrientes</a>
                @endif
                @if($hasAccess('accounting', 'acc_cheques'))
                <a href="{{ route('contable.cheques.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.cheques.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Cheques</a>
                @endif
                @if($hasAccess('accounting', 'acc_bank_accounts'))
                <a href="{{ route('contable.bank_accounts.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.bank_accounts.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Cuentas bancarias</a>
                @endif
                @if($hasAccess('accounting', 'acc_stats'))
                <a href="{{ route('contable.stats.index') }}" class="flex items-center justify-between px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.stats.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">
                    <span>Estadísticas</span>
                    <span class="px-2 py-0.5 text-xs font-bold text-black bg-blue-600 rounded-full">Beta</span>
                </a>
                @endif
                @if($hasAccess('accounting', 'acc_config'))
                <a href="{{ route('contable.config.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('contable.config.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Configuración</a>
                @endif
            </div>
        </div>
        @endif


        <!-- Sistema -->
        @if($hasAccess('system'))
        <div x-data="{ open: {{ request()->routeIs('sistema.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-blue-400 rounded-lg group transition-colors focus:outline-none">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-gray-400 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="font-medium">Sistema</span>
                </div>
                <svg :class="{'rotate-180': open}" class="h-4 w-4 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-4 space-y-1 bg-gray-900 bg-opacity-50">
                @if($hasAccess('system', 'sys_users'))
                <a href="{{ route('sistema.users.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('sistema.users.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Usuarios</a>
                @endif
                @if($hasAccess('system', 'sys_branches'))
                <a href="{{ route('sistema.branches.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('sistema.branches.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Sucursales</a>
                @endif
                @if($hasAccess('system', 'sys_access_levels'))
                <a href="{{ route('sistema.users.access-levels.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('sistema.users.access-levels.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Niveles de acceso</a>
                @endif
                @if($hasAccess('system', 'sys_config'))
                <a href="{{ route('sistema.config.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('sistema.config.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">Configuración</a>
                @endif
                @if($hasAccess('system', 'sys_whatsapp'))
                <a href="{{ route('sistema.whatsapp.index') }}" class="block px-4 py-2 text-sm transition-colors border-l-2 hover:border-blue-500 {{ request()->routeIs('sistema.whatsapp.*') ? 'text-blue-400 border-blue-500' : 'text-gray-400 border-transparent hover:text-blue-500' }}">WhatsApp / SMS</a>
                @endif
            </div>
        </div>
        @endif

    </nav>
</aside>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .refreshing { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        /* Hide number input spinners */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    <?php echo e(__('Órdenes de Trabajo')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Centro de Servicios</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-400">Órdenes de Trabajo</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <!-- Tools Icon -->
                <a href="<?php echo e(route('work_orders.history')); ?>" title="Herramientas" class="p-2 rounded-lg bg-gray-800 border border-black text-gray-400 hover:text-white hover:bg-gray-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </a>
                <!-- Mis Ordenes Button -->
                <button x-data @click="$dispatch('open-my-orders')" class="inline-flex items-center px-3 py-2 bg-gray-700 border border-black rounded-md font-semibold text-xs text-gray-300 uppercase tracking-widest hover:bg-gray-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Mis Órdenes
                </button>
                <!-- Nueva Orden Button -->
                <button x-data @click="$dispatch('open-work-order-form')" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-gray-900 uppercase tracking-widest hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6" x-data="workOrderPageData()" 
         @open-work-order-form.window="resetForm(); showModal = true"
         @open-my-orders.window="showMyOrdersModal = true">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

            <!-- ============ STAT CARDS ============ -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <!-- Alerta de órdenes -->
                <div class="bg-[#2d3748] rounded-xl border border-gray-700 p-4 flex items-center gap-4 shadow-xl">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center" style="background:rgba(249,115,22,0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-orange-500 uppercase font-black tracking-widest">Alerta de órdenes</p>
                        <p class="text-sm font-bold text-gray-100 mt-1">
                            <span x-text="dueSoonCount === 1 ? 'Una por vencer' : dueSoonCount + ' por vencer'"></span>
                            <a href="#" @click.prevent="showMyOrdersModal = true" class="text-blue-400 hover:underline ml-1 font-semibold">Listado</a>
                        </p>
                    </div>
                </div>

                <!-- Órdenes Abiertas -->
                <div class="bg-[#2d3748] rounded-xl border border-gray-700 p-4 flex items-center gap-4 shadow-xl">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.05);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-200 uppercase font-black tracking-widest">Órdenes abiertas</p>
                        <p class="text-sm font-bold text-gray-100 mt-1">
                            <span x-text="openOrdersCount + ' Abiertas'"></span>
                            <a href="#" @click.prevent="showMyOrdersModal = true" class="text-blue-400 hover:underline ml-1 font-semibold">Listado</a>
                        </p>
                    </div>
                </div>

                <!-- Notificaciones SMS -->
                <div class="bg-[#2d3748] rounded-xl border border-gray-700 p-4 flex items-center gap-4 shadow-xl">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.05);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-200 uppercase font-black tracking-widest">Notificaciones SMS</p>
                        <p class="text-sm font-bold text-gray-100 mt-1">
                            0 Créditos <a href="#" class="text-blue-400 hover:underline ml-1 font-semibold">Recargar</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- ============ MAIN PANEL ============ -->
            <div class="bg-[#1f2937] overflow-hidden shadow-2xl rounded-xl border border-black">

                <!-- Tabs: Entrada / Reparación / Salida -->
                <div class="flex items-center border-b border-black px-5 pt-4 gap-1 bg-[#111827]">
                    <button @click="activeTab = 'entrada'"
                        :class="activeTab === 'entrada' ? 'text-white border-b-2 border-yellow-500 font-bold' : 'text-gray-400 hover:text-gray-200'"
                        class="px-4 py-2 text-sm transition-colors duration-150 -mb-px flex items-center gap-2">
                        Entrada
                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-gray-700 text-gray-300" x-text="getTabCount('entrada')" x-show="getTabCount('entrada') > 0"></span>
                    </button>
                    <button @click="activeTab = 'reparacion'"
                        :class="activeTab === 'reparacion' ? 'text-white border-b-2 border-yellow-500 font-bold' : 'text-gray-400 hover:text-gray-200'"
                        class="px-4 py-2 text-sm transition-colors duration-150 -mb-px flex items-center gap-2">
                        Reparación
                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-gray-700 text-gray-300" x-text="getTabCount('reparacion')" x-show="getTabCount('reparacion') > 0"></span>
                    </button>
                    <button @click="activeTab = 'salida'"
                        :class="activeTab === 'salida' ? 'text-white border-b-2 border-yellow-500 font-bold' : 'text-gray-400 hover:text-gray-200'"
                        class="px-4 py-2 text-sm transition-colors duration-150 -mb-px flex items-center gap-2">
                        Salida
                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-gray-700 text-gray-300" x-text="getTabCount('salida')" x-show="getTabCount('salida') > 0"></span>
                    </button>
                </div>

                <!-- Sub-filters row (Specific to Entrada in the image) -->
                <div x-show="activeTab === 'entrada'" class="px-5 py-2.5 bg-[#1f2937] border-b border-black flex items-center gap-6 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                    <div class="flex items-center gap-2 cursor-pointer hover:text-white transition" @click="subFilter = 'sin_estado'">
                        <span :class="subFilter === 'sin_estado' ? 'text-white' : ''">Sin estado</span>
                        <span class="px-1 bg-gray-800 rounded text-gray-400" x-text="getTabSubCount('entrada', 'sin_estado')"></span>
                    </div>
                    <div class="flex items-center gap-2 cursor-pointer hover:text-white transition" @click="showChequeo = !showChequeo">
                        <input type="checkbox" x-model="showChequeo" class="w-3.5 h-3.5 rounded bg-gray-900 border-gray-700 text-yellow-500 focus:ring-yellow-500 focus:ring-offset-0">
                        <span :class="showChequeo ? 'text-white' : ''">Chequeo</span>
                        <span class="px-1 bg-gray-800 rounded text-gray-400" x-text="getTabSubCount('entrada', 'chequeo')"></span>
                    </div>
                    <div class="ml-auto text-[10px] normal-case font-medium text-gray-500 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Tiempo tareas: 0/Min. (Restantes)
                    </div>
                </div>

                <!-- Counter + Search Row -->
                <div class="p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-sm text-gray-400">
                        Cantidad:
                        <span class="font-bold text-gray-200" x-text="filteredOrders.length + ' Órdenes'"></span>
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <!-- Search -->
                        <div class="relative w-full md:w-72">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" placeholder="Buscar [ENTER]"
                                class="bg-gray-900 border border-black text-gray-300 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-10 p-2.5 shadow-sm">
                        </div>

                        <!-- Filter Button -->
                        <button @click="showFilter = !showFilter" :class="showFilter ? 'bg-yellow-500 text-gray-900 border-yellow-400' : 'bg-gray-800 text-gray-400 border-black hover:text-white hover:bg-gray-700'" class="p-2.5 rounded-lg border transition" title="Filtrar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        </button>

                        <!-- Toolbar Icons (export) -->
                        <?php if (isset($component)) { $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toolbar-icons','data' => ['exportRoute' => 'work_orders.export']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toolbar-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exportRoute' => 'work_orders.export']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3)): ?>
<?php $attributes = $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3; ?>
<?php unset($__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3)): ?>
<?php $component = $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3; ?>
<?php unset($__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3); ?>
<?php endif; ?>
                    </div>
                </div>

                <!-- Filter Panel -->
                <div x-show="showFilter" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="px-5 py-3 bg-gray-800 border-b border-black flex flex-wrap gap-4 items-end" x-cloak>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase font-bold tracking-wider">Prioridad</label>
                        <select x-model="filterPriority" class="bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                            <option value="">Todas</option>
                            <option value="alta">Alta</option>
                            <option value="media">Media</option>
                            <option value="normal">Normal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase font-bold tracking-wider">Estado</label>
                        <select x-model="filterStatus" class="bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                            <option value="">Todos</option>
                            <option value="Sin Estado">Sin Estado</option>
                            <option value="Chequeo">Chequeo</option>
                        </select>
                    </div>
                    <button @click="filterPriority=''; filterStatus=''; showFilter=false" class="px-3 py-1.5 bg-gray-700 text-gray-300 hover:text-white hover:bg-gray-600 rounded text-xs border border-black transition">Limpiar filtros</button>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto px-5 pb-6">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-[10px] text-gray-500 uppercase border-b border-black bg-[#111827]">
                            <tr>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 9l4-4 4 4"/><path d="M16 15l-4 4-4-4"/></svg>
                                        N°
                                    </div>
                                </th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest text-center">PRIORIDAD</th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest text-center">ESTADO</th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest">MODELO</th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 9l4-4 4 4"/><path d="M16 15l-4 4-4-4"/></svg>
                                        CLIENTE
                                    </div>
                                </th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest">RESPONSABLE</th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest text-right">PRECIO</th>
                                <th scope="col" class="py-3 px-2 font-black tracking-widest text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="filteredOrders.length === 0">
                                <tr>
                                    <td colspan="8" class="py-4">
                                        <div class="bg-[#374151] rounded-lg p-3 text-center text-gray-300 text-sm font-medium shadow-inner">
                                            Ningún dato disponible
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template x-for="(order, index) in filteredOrders" :key="order.id">
                                <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition">
                                    <td class="py-3 px-2 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span class="font-bold text-gray-400" x-text="index + 1"></span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2 text-center">
                                        <span :class="{
                                            'bg-red-900 text-red-100 border border-red-800': order.priority === 'alta',
                                            'bg-orange-800 text-orange-100 border border-orange-900': order.priority === 'media',
                                            'bg-blue-800 bg-opacity-30 text-blue-300 border border-blue-700': order.priority === 'normal' || order.priority === 'baja'
                                        }" class="px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider" x-text="order.priority"></span>
                                    </td>
                                    <td class="py-3 px-2 text-center">
                                        <span @click.stop="openTransferModal(order)" 
                                            :class="{
                                                'bg-blue-900 bg-opacity-40 text-blue-200 border-blue-700': order.status === 'entrada' && order.diagnostic === 'Sí',
                                                'bg-blue-800 bg-opacity-20 text-blue-300 border-blue-800': order.status === 'entrada' && order.diagnostic !== 'Sí',
                                                'bg-orange-900 bg-opacity-40 text-orange-200 border-orange-700': order.status === 'reparacion',
                                                'bg-green-900 bg-opacity-40 text-green-200 border-green-700': order.status === 'terminada' || order.status === 'salida'
                                            }" 
                                            class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider cursor-pointer border hover:brightness-125 transition-all" 
                                            x-text="order.status === 'entrada' && order.diagnostic === 'Sí' ? 'Chequeo' : order.status"></span>
                                    </td>
                                    <td class="py-3 px-2 text-gray-200 font-medium" x-text="order.model"></td>
                                    <td class="py-3 px-2 text-gray-400 text-center" x-text="order.client"></td>
                                    <td class="py-3 px-2 text-gray-300 text-[11px]" x-text="order.responsible || 'Sanchez ramirez Alvaro'"></td>
                                    <td class="py-3 px-2 text-right text-white font-black" x-text="'$' + order.price.toFixed(2)"></td>
                                    <td class="py-3 px-2">
                                        <div class="flex items-center justify-center gap-3">
                                            <!-- Ver -->
                                            <button @click="viewOrder(order)" title="Ver detalle" class="text-gray-500 hover:text-white transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </button>
                                            <!-- Imprimir -->
                                            <div class="relative" x-data="{ showPrint: false }">
                                                <button @click="showPrint = !showPrint" @click.away="showPrint = false" title="Imprimir" class="text-gray-500 hover:text-white transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                </button>
                                                
                                                <!-- Dropdown Menu -->
                                                <div x-show="showPrint" 
                                                     x-transition:enter="transition ease-out duration-100"
                                                     x-transition:enter-start="opacity-0 transform scale-95"
                                                     x-transition:enter-end="opacity-100 transform scale-100"
                                                     x-transition:leave="transition ease-in duration-75"
                                                     x-transition:leave-start="opacity-100 transform scale-100"
                                                     x-transition:leave-end="opacity-0 transform scale-95"
                                                     class="absolute right-0 mt-2 w-64 bg-[#1e293b] border border-[#334155] rounded-xl shadow-2xl z-50 overflow-hidden"
                                                     x-cloak>
                                                    <div class="py-1">
                                                        <button @click="window.open('/ordenes/' + order.id + '/print-a4', '_blank'); showPrint = false" 
                                                                class="w-full text-left px-4 py-2.5 text-[13px] text-gray-200 hover:bg-[#334155] transition-colors flex items-center justify-between">
                                                            <span>Orden de trabajo (Formato A4)</span>
                                                        </button>
                                                        <button @click="window.open('/ordenes/' + order.id + '/print-ticket', '_blank'); showPrint = false" 
                                                                class="w-full text-left px-4 py-2.5 text-[13px] text-gray-200 hover:bg-[#334155] transition-colors flex items-center justify-between">
                                                            <span>Orden de trabajo (Formato Ticket)</span>
                                                        </button>
                                                        <button @click="window.open('/ordenes/' + order.id + '/quick-report', '_blank'); showPrint = false" 
                                                                class="w-full text-left px-4 py-2.5 text-[13px] text-gray-200 hover:bg-[#334155] transition-colors flex items-center justify-between">
                                                            <span>Reporte rápido</span>
                                                        </button>
                                                        <div class="border-t border-[#334155] my-1"></div>
                                                        <button @click="window.open('/ordenes/' + order.id + '/print-label', '_blank'); showPrint = false" 
                                                                class="w-full text-left px-4 py-2.5 text-[13px] text-gray-200 hover:bg-[#334155] transition-colors flex items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                                            <span>Generar Etiqueta</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Entrega -->
                                            <template x-if="activeTab === 'salida' || order.area === 'Salida'">
                                                <button @click="openDeliveryModal(order)" title="Entrega" class="bg-[#3b82f6] hover:bg-blue-600 text-white p-1 rounded-lg transition-colors shadow-lg flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11 17 2 2c.7.7 1.3 1 2 1a2 2 0 0 0 2-2c0-.7-.3-1.3-1-2l-2-2ZM13 17l-5-5M15 19l2 2M11 21l-2-2M15 13l-2-2M15 7l2 2c.7.7 1 1.3 1 2a2 2 0 0 1-2 2c-.7 0-1.3-.3-2-1l-2-2ZM3 11l2-2c.7-.7 1.3-1 2-1a2 2 0 0 1 2 2c0 .7-.3 1.3-1 2l-2 2ZM7 7l2-2M11 3l2 2M3 15h2M11 11l-2-2M19 13h2" />
                                                    </svg>
                                                </button>
                                            </template>
                                            <!-- Mas -->
                                            <div class="relative" x-data="{ showOptions: false }">
                                                <button @click="showOptions = !showOptions" @click.away="showOptions = false" title="Opciones" class="text-gray-500 hover:text-white transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                                </button>

                                                <!-- Options Dropdown Content -->
                                                <div x-show="showOptions" 
                                                     x-transition:enter="transition ease-out duration-100"
                                                     x-transition:enter-start="opacity-0 transform scale-95"
                                                     x-transition:enter-end="opacity-100 transform scale-100"
                                                     x-transition:leave="transition ease-in duration-75"
                                                     x-transition:leave-start="opacity-100 transform scale-100"
                                                     x-transition:leave-end="opacity-0 transform scale-95"
                                                     class="absolute right-0 mt-2 w-48 bg-[#1e293b] border border-[#334155] rounded-xl shadow-2xl z-50 overflow-hidden"
                                                     x-cloak>
                                                    <div class="py-1">
                                                        <button @click="editOrder(order); showOptions = false" 
                                                                class="w-full text-left px-4 py-2.5 text-[13px] text-gray-200 hover:bg-[#334155] transition-colors flex items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                            <span>Editar</span>
                                                        </button>
                                                        <button @click="confirmDelete(order); showOptions = false" 
                                                                class="w-full text-left px-4 py-2.5 text-[13px] text-red-400 hover:bg-[#334155] transition-colors flex items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            <span>Eliminar</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ============ MODAL: Nueva Orden ============ -->
            <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-5xl z-10"
                         style="background:#1e293b;border-radius:12px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95">

                        <!-- Header -->
                        <div style="padding:16px 24px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;background:#1e293b;border-radius:12px 12px 0 0;">
                            <h3 style="font-size:18px;font-weight:600;color:#f8fafc;margin:0;" x-text="editingOrder ? 'Editando Orden' : 'Creando Orden'"></h3>
                            <button type="button" @click="showModal = false" style="color:#94a3b8;border:none;background:none;cursor:pointer;padding:4px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Tab Navigation -->
                        <div style="display:flex;gap:4px;padding:0 12px;background:#1e293b;border-bottom:1px solid #334155;">
                            <button @click="modalTab = 'general'" :class="modalTab === 'general' ? 'border-b-2 border-yellow-500 text-yellow-500 font-bold' : 'text-gray-400 font-medium'" style="padding:12px 16px;font-size:13px;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                General
                            </button>
                            <button @click="modalTab = 'diagnostico'" :class="modalTab === 'diagnostico' ? 'border-b-2 border-yellow-500 text-yellow-500 font-bold' : 'text-gray-400 font-medium'" style="padding:12px 16px;font-size:13px;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Diagnóstico
                            </button>
                            <button @click="modalTab = 'preventivos'" :class="modalTab === 'preventivos' ? 'border-b-2 border-yellow-500 text-yellow-500 font-bold' : 'text-gray-400 font-medium'" style="padding:12px 16px;font-size:13px;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Preventivos
                            </button>
                        </div>

                        <!-- Content Area -->
                        <div style="padding:24px;background:#1e293b;max-height:calc(100vh - 200px);overflow-y:auto;">
                            
                            <!-- GENERAL TAB -->
                            <div x-show="modalTab === 'general'">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px;">
                                    <!-- Cliente Segment -->
                                    <div style="position:relative;">
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Cliente <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:8px;">
                                            <div style="position:relative;flex:1;">
                                                <select x-model="form.client" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;appearance:none;">
                                                    <option value="">Seleccionar cliente...</option>
                                                    <template x-for="c in clients" :key="c.id">
                                                        <option :value="c.name + ' ' + (c.surname || '')" x-text="c.name + ' ' + (c.surname || '') + (c.phone ? ' ('+c.phone+')' : '')"></option>
                                                    </template>
                                                </select>
                                                <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                                    <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                </span>
                                            </div>
                                            <button type="button" @click="showNewClientModal = true" style="background:#3b82f6;color-scheme:dark;color:white;border:none;border-radius:6px;padding:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background 0.2s;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                                <svg xmlns="http://www.w3.org/2000/center" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Equipo Segment -->
                                    <div style="position:relative;">
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Equipo <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:8px;">
                                            <div style="position:relative;flex:1;">
                                                <select x-model="form.model" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;appearance:none;">
                                                    <option value="">Seleccionar equipo...</option>
                                                    <template x-for="eq in equipment.filter(e => {
                                                        const clientObj = clients.find(c => (c.name + ' ' + (c.surname || '')).trim() === form.client.trim());
                                                        return clientObj ? e.client_id == clientObj.id : false;
                                                    })" :key="eq.id">
                                                        <option :value="brands.find(b => b.id == eq.brand_id)?.name + ' ' + deviceModels.find(m => m.id == eq.device_model_id)?.name + ' (' + eq.serial_number + ')'" 
                                                                x-text="brands.find(b => b.id == eq.brand_id)?.name + ' ' + deviceModels.find(m => m.id == eq.device_model_id)?.name + ' (' + eq.serial_number + ')'">
                                                        </option>
                                                    </template>
                                                </select>
                                                <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                                    <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                </span>
                                            </div>
                                            <button type="button" @click="showNewEquipmentModal = true" style="background:#3b82f6;color-scheme:dark;color:white;border:none;border-radius:6px;padding:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background 0.2s;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                                <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Priority, Area, Status Row -->
                                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Prioridad</label>
                                        <select x-model="form.priority" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                            <option value="normal">Normal</option>
                                            <option value="media">Media</option>
                                            <option value="alta">Alta</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Área</label>
                                        <select x-model="form.area" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                            <option value="Entrada">Entrada</option>
                                            <option value="Domicilio">Domicilio</option>
                                            <option value="Reparación">Reparación</option>
                                            <option value="Salida">Salida</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Estado</label>
                                        <select x-model="form.status" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                            <option value="Sin Estado">Sin Estado</option>
                                            <option value="Chequeo">Chequeo</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Jobs & General Description -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px;">
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                                            Trabajo <span style="color:#ef4444;">*</span> 
                                            <span style="font-size:10px;color:#64748b;">(Trabajo a realizar)</span>
                                            <div style="display:flex;gap:4px;margin-left:auto;">
                                                <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                                <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                                            </div>
                                        </label>
                                        <textarea x-model="form.job" rows="3" placeholder="Trabajo a realizar..." style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:none;"></textarea>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                                            Descripción 
                                            <span style="font-size:10px;color:#64748b;">(Estado general)</span>
                                            <div style="display:flex;gap:4px;margin-left:auto;">
                                                <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                                <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                                            </div>
                                        </label>
                                        <textarea x-model="form.generalDescription" rows="3" placeholder="Estado general del equipo..." style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:none;"></textarea>
                                    </div>
                                </div>

                                <!-- Diag, Warranty, Password -->
                                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                                    <!-- Diagnóstico -->
                                    <div>
                                        <div style="position:relative;margin-top:4px;">
                                            <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Diagnóstico</label>
                                            <select x-model="form.diagnostic" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:8px;padding:8px 12px;outline:none;height:38px;appearance:none;">
                                                <option value="No">No</option>
                                                <option value="Sí">Sí</option>
                                            </select>
                                            <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                                <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Garantía -->
                                    <div>
                                        <div style="position:relative;margin-top:4px;">
                                            <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Garantía</label>
                                            <select x-model="form.warranty" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:8px;padding:8px 12px;outline:none;height:38px;appearance:none;">
                                                <option value="No">No</option>
                                                <option value="Sí">Sí</option>
                                            </select>
                                            <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                                <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Contraseña -->
                                    <div>
                                        <div style="position:relative;margin-top:4px;">
                                            <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Contraseña</label>
                                            <div style="display:flex;align-items:stretch;background:#0f172a;border:1px solid #334155;border-radius:8px;overflow:hidden;height:38px;">
                                                <input type="text" x-model="form.password" placeholder="" style="flex:1;background:transparent;border:none;color:#f8fafc;font-size:13px;padding:0 12px;outline:none;">
                                                <div @click="showPatternModal = true" style="background:#334155;padding:0 12px;display:flex;align-items:center;justify-content:center;border-left:1px solid #475569;cursor:pointer;" title="Configurar Patrón">
                                                    <svg style="width:16px;height:16px;color:#f8fafc;" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M5 5h2v2H5V5zm4 0h2v2H9V5zm4 0h2v2h-2V5zM5 9h2v2H5V9zm4 0h2v2H9V9zm4 0h2v2h-2V9zm-8 4h2v2H5v-2zm4 0h2v2H9v-2zm4 0h2v2h-2v-2z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accessories, Date, Budget, Advance -->
                                <div style="display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Accesorios entregados</label>
                                        <input type="text" x-model="form.accessories" placeholder="Ej: Cargador, Funda..." style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Fecha prometida</label>
                                        <input type="date" x-model="form.promisedDate" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 12px;outline:none;color-scheme:dark;">
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Presupuesto</label>
                                        <div style="position:relative;">
                                            <span style="position:absolute;inset-y:0;left:0;padding-left:10px;display:flex;align-items:center;pointer-events:none;font-size:13px;color:#64748b;">$</span>
                                            <input type="number" x-model="form.budget" step="0.01" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px 8px 24px;outline:none;">
                                        </div>
                                    </div>
                                    <div style="position:relative;margin-top:4px;">
                                        <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Adelanto</label>
                                        <div style="display:flex;align-items:stretch;background:#0f172a;border:1px solid #334155;border-radius:8px;overflow:hidden;height:38px;">
                                            <div style="padding:0 12px;display:flex;align-items:center;justify-content:center;color:#f8fafc;font-weight:bold;font-size:14px;border-right:1px solid #334155;background:rgba(255,255,255,0.05);">
                                                $
                                            </div>
                                            <input type="number" x-model="form.advance" step="0.01" placeholder="Importe" 
                                                   style="flex:1;background:transparent;border:none;color:#f8fafc;font-size:13px;padding:0 12px;outline:none;">
                                            <button type="button" @click="showAdvanceModal = true"
                                                style="background:#334155;padding:0 14px;display:flex;align-items:center;justify-content:center;border-left:1px solid #475569;cursor:pointer;color:#f8fafc;transition:background 0.2s;"
                                                onmouseover="this.style.background='#475569'" 
                                                onmouseout="this.style.background='#334155'">
                                                <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Task Template -->
                                <div style="margin-bottom:20px;">
                                    <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Plantilla de tareas</label>
                                    <select x-model="form.taskTemplate" style="width:100%;max-width:300px;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                        <option value="">Ninguna plantilla configurada</option>
                                    </select>
                                </div>

                                <!-- Photo Upload Area -->
                                <div style="border:2px dashed #334155;border-radius:8px;padding:32px;text-align:center;background:#0f172a;">
                                    <p style="font-size:14px;color:#94a3b8;margin:0;">Puedes adjuntar fotos y otros archivos en la orden.</p>
                                    <p style="font-size:12px;color:#64748b;margin:4px 0 16px;">Para habilitar esta función vincula nuestro software con <b>Amazon S3</b>.</p>
                                    <button type="button" style="background:#334155;color:white;border:none;border-radius:6px;padding:8px 16px;font-size:13px;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:8px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Configuración
                                    </button>
                                </div>
                            </div>

                            <!-- DIAGNOSTICO TAB -->
                            <div x-show="modalTab === 'diagnostico'">
                                <div style="border:1px solid #334155;border-radius:12px;padding:48px;text-align:center;background:rgba(15,23,42,0.5);position:relative;">
                                    <div style="margin-bottom:20px;display:flex;justify-content:center;">
                                        <div style="width:48px;height:48px;background:rgba(59,130,246,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#3b82f6;">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                    </div>
                                    <p style="font-size:15px;color:#f8fafc;font-weight:600;margin-bottom:8px;">Al crear una orden de trabajo, puedes realizar un chequeo o diagnóstico.</p>
                                    <p style="font-size:13px;color:#94a3b8;margin:0;">Actualmente, no hay ningún diagnóstico configurado como predeterminado.</p>
                                    
                                    <div style="position:absolute;bottom:12px;left:12px;">
                                        <div style="width:32px;height:32px;background:#334155;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- PREVENTIVOS TAB -->
                            <div x-show="modalTab === 'preventivos'">
                                <div style="border:1px solid #334155;border-radius:12px;padding:48px;text-align:center;background:rgba(15,23,42,0.5);position:relative;">
                                    <div style="margin-bottom:20px;display:flex;justify-content:center;">
                                        <div style="width:48px;height:48px;background:rgba(59,130,246,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#3b82f6;">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    </div>
                                    <p style="font-size:15px;color:#f8fafc;font-weight:600;margin-bottom:8px;">Puedes completar automáticamente una orden de trabajo a partir de un preventivo existente.</p>
                                    <p style="font-size:13px;color:#94a3b8;margin:0;">Primero, <b>selecciona el Equipo</b> para visualizar los preventivos disponibles.</p>
                                    
                                    <div style="position:absolute;bottom:12px;left:12px;">
                                        <div style="width:32px;height:32px;background:#334155;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Footer -->
                        <div style="padding:16px 24px;border-top:1px solid #334155;background:#1e293b;border-radius:0 0 12px 12px;display:flex;justify-content:flex-end;gap:12px;">
                            <button type="button" @click="resetForm(); showModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:8px 20px;font-size:14px;font-weight:500;cursor:pointer;">
                                Cancelar
                            </button>
                            <button type="button" @click="saveOrder()" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 24px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 6px -1px rgba(59,130,246,0.3);">
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Nuevo Cliente ============ -->
            <div x-show="showNewClientModal" x-cloak class="fixed inset-0 z-[120] overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showNewClientModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showNewClientModal = false"></div>
                    
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                    
                    <div x-show="showNewClientModal" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" 
                         class="inline-block align-middle bg-gray-900 rounded-2xl text-left shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-gray-800 overflow-hidden">
                        
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-gray-800/50 flex justify-between items-center bg-gray-900">
                            <h3 class="text-sm font-black text-white uppercase tracking-[0.2em]">Nuevo Cliente</h3>
                            <button @click="showNewClientModal = false" class="text-gray-500 hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="p-6 space-y-5 bg-gray-900">
                            <div class="relative group">
                                <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-400">Tipo <span class="text-red-500">*</span></label>
                                <select x-model="newClientForm.type" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 outline-none transition-all shadow-inner appearance-none cursor-pointer">
                                    <option value="Persona Física">Persona Física</option>
                                    <option value="Persona Moral">Persona Moral</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="relative group">
                                    <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-400">Nombre <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="newClientForm.name" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 outline-none transition-all shadow-inner">
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-400">Apellidos</label>
                                    <input type="text" x-model="newClientForm.surname" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 outline-none transition-all shadow-inner">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="relative group">
                                    <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-400">Teléfono</label>
                                    <input type="text" x-model="newClientForm.phone" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 outline-none transition-all shadow-inner">
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-400">Email</label>
                                    <input type="email" x-model="newClientForm.email" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 outline-none transition-all shadow-inner">
                                </div>
                            </div>

                            <div class="relative group">
                                <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-400">Nota Observación</label>
                                <textarea x-model="newClientForm.notes" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 p-4 outline-none transition-all shadow-inner min-h-[80px] resize-none"></textarea>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 border-t border-gray-800/50 flex justify-end gap-3 bg-gray-900/50 rounded-b-2xl">
                            <button type="button" @click="showNewClientModal = false" class="px-6 py-2 bg-gray-800 hover:bg-gray-700 text-gray-400 font-black uppercase text-[10px] tracking-widest rounded-xl transition-all border border-gray-700">
                                Cancelar
                            </button>
                            <button type="button" @click="saveNewClient()" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition-all shadow-lg shadow-blue-900/20 active:scale-95">
                                Guardar Cliente
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Creando Equipo ============ -->
            <div x-show="showNewEquipmentModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showNewEquipmentModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl z-20"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">
                        
                        <!-- Header -->
                        <div style="padding:16px 20px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
                            <h3 style="font-size:16px;font-weight:700;color:#f1f5f9;margin:0;">Creando Equipo</h3>
                            <button type="button" @click="showNewEquipmentModal = false" style="background:none;border:none;color:#94a3b8;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div style="padding:24px;display:flex;gap:24px;">
                            <!-- Column 1: Image Placeholder -->
                            <div style="flex-shrink:0;">
                                <div style="width:160px;height:160px;background:#0f172a;border-radius:12px;border:1px solid #334155;display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative;overflow:hidden;">
                                    <svg style="width:64px;height:64px;color:#334155;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <div style="position:absolute;bottom:8px;right:8px;background:#3b82f6;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                                        <svg style="width:14px;height:14px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Form Fields -->
                            <div style="flex:1;">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                    <!-- Marca -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Marca <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:4px;">
                                            <div style="position:relative;flex:1;">
                                                <div x-show="!brandAddMode">
                                                    <select x-model="newEquipmentForm.brand_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;appearance:none;">
                                                         <option value="" disabled selected>Seleccionar Marca</option>
                                                        <template x-for="b in brands" :key="b.id">
                                                            <option :value="b.id" x-text="b.name"></option>
                                                        </template>
                                                    </select>
                                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </span>
                                                </div>
                                                <div x-show="brandAddMode">
                                                    <input type="text" x-model="quickBrandName" placeholder="Nombre de la marca" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                                </div>
                                            </div>
                                            <div style="display:flex;gap:4px;">
                                                <button x-show="!brandAddMode" @click="brandAddMode = true" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                                                <button x-show="brandAddMode" @click="saveQuickBrand()" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l6-6a1 1 0 00-1.414-1.414L10 11.586l-2.293-2.293z"/><path fill-rule="evenodd" d="M5 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5zm2 0v10h8V5H7z" clip-rule="evenodd"/></svg></button>
                                                <button x-show="brandAddMode" @click="brandAddMode = false" type="button" style="background:#4b5563;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                                <button @click="refreshBrands()" type="button" :disabled="refreshingBrands" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;">
                                                    <svg :class="{ 'refreshing': refreshingBrands }" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modelo -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Modelo <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:4px;">
                                            <div style="position:relative;flex:1;">
                                                <div x-show="!modelAddMode">
                                                    <select x-model="newEquipmentForm.device_model_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;appearance:none;">
                                                         <option value="" disabled selected>Seleccionar Modelo</option>
                                                        <template x-for="m in deviceModels.filter(m => m.brand_id == newEquipmentForm.brand_id)" :key="m.id">
                                                            <option :value="m.id" x-text="m.name"></option>
                                                        </template>
                                                    </select>
                                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </span>
                                                </div>
                                                <div x-show="modelAddMode">
                                                    <input type="text" x-model="quickModelName" placeholder="Nombre del modelo" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                                </div>
                                            </div>
                                            <div style="display:flex;gap:4px;">
                                                <button x-show="!modelAddMode" @click="if(newEquipmentForm.brand_id) modelAddMode = true; else alert('Seleccione Marca primero');" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                                                <button x-show="modelAddMode" @click="saveQuickModel()" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l6-6a1 1 0 00-1.414-1.414L10 11.586l-2.293-2.293z"/><path fill-rule="evenodd" d="M5 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5zm2 0v10h8V5H7z" clip-rule="evenodd"/></svg></button>
                                                <button x-show="modelAddMode" @click="modelAddMode = false" type="button" style="background:#4b5563;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                                <button @click="refreshModels()" type="button" :disabled="refreshingModels" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;">
                                                    <svg :class="{ 'refreshing': refreshingModels }" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                    <!-- Tipo -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Tipo <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:4px;">
                                            <div style="position:relative;flex:1;">
                                                <div x-show="!typeAddMode">
                                                    <select x-model="newEquipmentForm.device_type_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;appearance:none;">
                                                         <option value="" disabled selected>Seleccionar Tipo</option>
                                                        <template x-for="t in deviceTypes" :key="t.id">
                                                            <option :value="t.id" x-text="t.name"></option>
                                                        </template>
                                                    </select>
                                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </span>
                                                </div>
                                                <div x-show="typeAddMode">
                                                    <input type="text" x-model="quickTypeName" placeholder="Nombre del tipo" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                                </div>
                                            </div>
                                            <div style="display:flex;gap:4px;">
                                                <button x-show="!typeAddMode" @click="typeAddMode = true" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                                                <button x-show="typeAddMode" @click="saveQuickType()" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l6-6a1 1 0 00-1.414-1.414L10 11.586l-2.293-2.293z"/><path fill-rule="evenodd" d="M5 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5zm2 0v10h8V5H7z" clip-rule="evenodd"/></svg></button>
                                                <button x-show="typeAddMode" @click="typeAddMode = false" type="button" style="background:#4b5563;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                                <button @click="refreshTypes()" type="button" :disabled="refreshingTypes" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;">
                                                    <svg :class="{ 'refreshing': refreshingTypes }" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Serie/IMEI Toggle -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Serie/IMEI</label>
                                        <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                                            <div class="relative inline-block w-10 align-middle select-none transition duration-200 ease-in">
                                                <input type="checkbox" id="toggle_serial" x-model="imeiEnabled" @change="toggleImei" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                                <label for="toggle_serial" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-600 cursor-pointer"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Identificador -->
                                <div style="margin-bottom:16px;">
                                    <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Identificador <span style="color:#ef4444;">*</span></label>
                                    <input type="text" x-model="newEquipmentForm.serial_number" :disabled="!imeiEnabled" :style="{ opacity: imeiEnabled ? 1 : 0.6, cursor: imeiEnabled ? 'text' : 'not-allowed' }" placeholder="Ej: SN12345678" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                </div>

                                <!-- Observaciones -->
                                <div>
                                    <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Observaciones</label>
                                    <textarea x-model="newEquipmentForm.observations" rows="3" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:none;"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div style="padding:16px 20px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:12px;background:rgba(15,23,42,0.1);border-radius:0 0 16px 16px;">
                            <button type="button" @click="showNewEquipmentModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:8px 16px;font-size:13px;font-weight:600;cursor:pointer;">Cancelar</button>
                            <button type="button" @click="saveNewEquipment()" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 20px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 6px -1px rgba(59,130,246,0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Ver Detalle ============ -->
            <div x-show="showViewModal" x-cloak class="fixed inset-0 z-[120] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showViewModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <div class="relative w-full max-w-lg z-10 text-left"
                         style="background:#2d3748;border-radius:24px;border:1px solid #4a5568;box-shadow:0 30px 60px rgba(0,0,0,0.8);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-90"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <!-- Header -->
                        <div style="padding:24px 24px 16px 24px;display:flex;align-items:center;justify-content:space-between;">
                            <div style="display:flex;align-items:center;gap:16px;">
                                <div style="width:44px;height:44px;border-radius:12px;background:#3b82f6;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(59,130,246,0.3);">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:24px;height:24px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <h3 style="font-size:24px;font-weight:800;color:white;margin:0;letter-spacing:-0.5px;">
                                    Orden <span style="color:#facc15;" x-text="'#' + String(viewingOrder.id || 0).padStart(4, '0')"></span>
                                </h3>
                            </div>
                            <button type="button" @click="showViewModal = false" style="width:36px;height:36px;border-radius:10px;background:#4a5568;display:flex;align-items:center;justify-content:center;color:#cbd5e0;border:none;cursor:pointer;transition:all 0.2s;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div style="height:1px;background:rgba(255,255,255,0.05);margin:0 24px;"></div>

                        <!-- Content Grid -->
                        <div style="padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                            <div>
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Cliente</label>
                                <p style="color:white;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.client"></p>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Modelo</label>
                                <p style="color:white;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.model"></p>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Responsable</label>
                                <p style="color:white;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.responsible || '—'"></p>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Precio</label>
                                <p style="color:#facc15;font-weight:800;font-size:20px;margin:0;" x-text="'$' + (viewingOrder.price || 0).toFixed(2)"></p>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Prioridad</label>
                                <p style="color:white;font-weight:700;font-size:16px;margin:0;text-transform:capitalize;" x-text="viewingOrder.priority"></p>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Estado</label>
                                <div>
                                    <span style="display:inline-block;padding:4px 14px;border-radius:12px;background:rgba(59,130,246,0.3);color:#93c5fd;font-weight:700;font-size:12px;border:1px solid rgba(59,130,246,0.5);text-transform:capitalize;" x-text="viewingOrder.status"></span>
                                </div>
                            </div>
                            <div style="grid-column:span 2;">
                                <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Descripción</label>
                                <p style="color:#cbd5e0;font-size:15px;line-height:1.6;font-weight:500;margin:0;" x-text="viewingOrder.description || '—'"></p>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div style="padding:24px;display:flex;justify-content:flex-end;">
                            <button @click="showViewModal = false" 
                                    style="padding:12px 32px;background:#4a5568;color:white;border-radius:12px;font-size:15px;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.2);transition:all 0.2s;display:flex;align-items:center;justify-content:center;">
                                Cerrar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Transferir o mover ============ -->
            <div x-show="showTransferModal" x-cloak class="fixed inset-0 z-[110] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showTransferModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-sm z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:20px 24px 10px;display:flex;align-items:center;justify-content:space-between;">
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0;">Transferir o mover</h3>
                            <button type="button" @click="showTransferModal = false" style="color:#9ca3af;border:none;background:none;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div style="padding:10px 24px 24px;">
                            <div style="position:relative;margin-bottom:20px;">
                                <label style="position:absolute;top:-8px;left:10px;font-size:11px;font-weight:600;color:#94a3b8;background:#1e293b;padding:0 6px;z-index:1;">Sucursal:</label>
                                <div style="display:flex;align-items:center;background:#0f172a;border:1px solid #334155;border-radius:10px;height:44px;padding:0 12px;">
                                    <select x-model="transferForm.branch_id" style="flex:1;background:transparent;border:none;color:#f1f5f9;font-size:13px;outline:none;appearance:none;-webkit-appearance:none;">
                                        <option value="" style="background:#1e293b;">Seleccione Sucursal</option>
                                        <template x-for="branch in branches" :key="branch.id">
                                            <option :value="branch.id" x-text="branch.name" style="background:#1e293b;"></option>
                                        </template>
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>

                            <div style="position:relative;margin-bottom:20px;">
                                <label style="position:absolute;top:-8px;left:10px;font-size:11px;font-weight:600;color:#94a3b8;background:#1e293b;padding:0 6px;z-index:1;">Áreas:</label>
                                <div style="display:flex;align-items:center;background:#0f172a;border:1px solid #334155;border-radius:10px;height:44px;padding:0 12px;">
                                    <select x-model="transferForm.area" style="flex:1;background:transparent;border:none;color:#f1f5f9;font-size:13px;outline:none;appearance:none;-webkit-appearance:none;">
                                        <option value="Entrada" style="background:#1e293b;">Entrada</option>
                                        <option value="Domicilio" style="background:#1e293b;">Domicilio</option>
                                        <option value="Reparación" style="background:#1e293b;">Reparación</option>
                                        <option value="Salida" style="background:#1e293b;">Salida</option>
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>

                            <div style="position:relative;margin-bottom:28px;">
                                <label style="position:absolute;top:-8px;left:10px;font-size:11px;font-weight:600;color:#94a3b8;background:#1e293b;padding:0 6px;z-index:1;">Estados:</label>
                                <div style="display:flex;align-items:center;background:#0f172a;border:1px solid #334155;border-radius:10px;height:44px;padding:0 12px;">
                                    <select x-model="transferForm.status" style="flex:1;background:transparent;border:none;color:#f1f5f9;font-size:13px;outline:none;appearance:none;-webkit-appearance:none;">
                                        <option value="entrada" style="background:#1e293b;">Entrada</option>
                                        <option value="Chequeo" style="background:#1e293b;">Chequeo</option>
                                        <option value="reparacion" style="background:#1e293b;">Reparando</option>
                                        <option value="espera" style="background:#1e293b;">Espera de Refacción</option>
                                        <option value="terminada" style="background:#1e293b;">Terminado</option>
                                        <option value="salida" style="background:#1e293b;">Entregado</option>
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>

                            <div x-show="['Reparación', 'Domicilio', 'Salida'].includes(transferForm.area)" 
                                 x-transition style="position:relative;margin-bottom:28px;">
                                <label style="position:absolute;top:-8px;left:10px;font-size:11px;font-weight:600;color:#94a3b8;background:#1e293b;padding:0 6px;z-index:1;">Responsable:</label>
                                <div style="display:flex;align-items:center;background:#0f172a;border:1px solid #334155;border-radius:10px;height:44px;padding:0 12px;">
                                    <select x-model="transferForm.responsible" style="flex:1;background:transparent;border:none;color:#f1f5f9;font-size:13px;outline:none;appearance:none;-webkit-appearance:none;">
                                        <option value="" style="background:#1e293b;">Seleccione Responsable</option>
                                        <template x-for="emp in employees" :key="emp.id">
                                            <option :value="emp.name + ' ' + (emp.surname || '')" x-text="emp.name + ' ' + (emp.surname || '')" style="background:#1e293b;"></option>
                                        </template>
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>

                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <button @click="showTransferModal = false" 
                                        style="padding:10px 20px;background:#334155;border:none;color:#f1f5f9;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;">
                                    Cancelar
                                </button>
                                <button @click="saveTransfer()" 
                                        style="padding:10px 20px;background:#3b82f6;border:none;color:#fff;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 12px rgba(59,130,246,0.3);">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Confirmar Eliminación ============ -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showDeleteModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-sm z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:24px;text-align:center;">
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(220,38,38,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;color:#f87171;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0 0 8px;">Eliminar Orden</h3>
                            <p style="color:#9ca3af;font-size:14px;margin:0 0 6px;">¿Eliminar la orden:</p>
                            <p style="color:#f87171;font-size:15px;font-weight:600;margin:0 0 20px;" x-text="'#' + String(deletingOrder.id || 0).padStart(4,'0') + ' — ' + deletingOrder.client"></p>
                            <p style="color:#6b7280;font-size:13px;margin:0 0 24px;">Esta acción no se puede deshacer.</p>
                            <div style="display:flex;gap:12px;justify-content:center;">
                                <button @click="showDeleteModal = false" style="padding:10px 24px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">Cancelar</button>
                                <button @click="deleteOrder()" style="padding:10px 24px;background:#dc2626;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 14px rgba(220,38,38,0.3);">Sí, eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Patrón de Desbloqueo ============ -->
            <div x-show="showPatternModal" x-cloak class="fixed inset-0 z-[100] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showPatternModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-sm z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.8);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:16px 20px;border-bottom:1px solid #374151;display:flex;align-items:center;justify-content:space-between;">
                            <h3 style="font-size:16px;font-weight:700;color:#f1f5f9;margin:0;">Seguridad</h3>
                            <button type="button" @click="showPatternModal = false" style="color:#9ca3af;border:none;background:none;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div style="padding:20px;">
                            <!-- Internal Password Layout Matching Image -->
                            <div style="position:relative;margin-bottom:24px;">
                                <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Contraseña</label>
                                <div style="display:flex;align-items:stretch;background:#0f172a;border:1px solid #3b82f6;border-radius:8px;overflow:hidden;height:38px;">
                                    <input type="text" x-model="form.password" placeholder="" style="flex:1;background:transparent;border:none;color:#f8fafc;font-size:13px;padding:0 12px;outline:none;">
                                    <div @click="showInternalPattern = !showInternalPattern" style="background:#334155;padding:0 12px;display:flex;align-items:center;justify-content:center;border-left:1px solid #475569;cursor:pointer;" title="Alternar Pizarra">
                                        <svg style="width:16px;height:16px;color:#f8fafc;" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5 5h2v2H5V5zm4 0h2v2H9V5zm4 0h2v2h-2V5zM5 9h2v2H5V9zm4 0h2v2H9V9zm4 0h2v2h-2V9zm-8 4h2v2H5v-2zm4 0h2v2H9v-2zm4 0h2v2h-2v-2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div x-show="showInternalPattern" x-cloak>
                                <p style="font-size:15px;font-weight:700;color:#f8fafc;margin-bottom:20px;">Patrón de desbloqueo</p>
                                
                                <!-- Drawing Board -->
                                <div style="background:#3b82f6;border-radius:12px;padding:30px;display:flex;justify-content:center;margin-bottom:20px;position:relative;user-select:none;">
                                    <div style="display:grid;grid-template-columns:repeat(3, 80px);grid-template-rows:repeat(3, 80px);justify-content:center;align-items:center;position:relative;z-index:2;width:240px;height:240px;"
                                         @mousedown="isDrawingPattern = true"
                                         @mouseup="isDrawingPattern = false"
                                         @mouseleave="isDrawingPattern = false">
                                        
                                        <!-- SVG Lines Overlay -->
                                        <svg style="position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:1;">
                                            <path :d="getPatternPath()" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <!-- SVG Dots for guaranteed rendering and visibility -->
                                        <div @mousedown="startPatternDrawing(1)" @mouseenter="addDotToPattern(1)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(1) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(1)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(2)" @mouseenter="addDotToPattern(2)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(2) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(2)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(3)" @mouseenter="addDotToPattern(3)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(3) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(3)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(4)" @mouseenter="addDotToPattern(4)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(4) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(4)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(5)" @mouseenter="addDotToPattern(5)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(5) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(5)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(6)" @mouseenter="addDotToPattern(6)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(6) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(6)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(7)" @mouseenter="addDotToPattern(7)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(7) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(7)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(8)" @mouseenter="addDotToPattern(8)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(8) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(8)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                        <div @mousedown="startPatternDrawing(9)" @mouseenter="addDotToPattern(9)" style="cursor:pointer;margin:auto;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" :style="currentPattern.includes(9) ? 'transform:scale(1.3);' : ''" style="transition:all 0.2s;">
                                                <circle cx="12" cy="12" r="8" fill="white" stroke="rgba(255,255,255,0.5)" stroke-width="2" style="opacity:1 !important;" />
                                                <circle x-show="currentPattern.includes(9)" cx="12" cy="12" r="3" fill="#3b82f6" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <div style="background:#dbeafe;border-radius:8px;padding:12px;border:1px solid #bfdbfe;margin-bottom:20px;">
                                    <p style="font-size:12px;color:#1e3a8a;text-align:center;line-height:1.5;margin:0;">
                                        Los números generados corresponden a la secuencia interpretada por el patrón de desbloqueo del cliente. Teniendo en cuenta al 1 en la esquina superior izquierda, y al 9 en la esquina inferior derecha.
                                    </p>
                                </div>
                            </div>

                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <button type="button" @click="clearPattern()" style="background:transparent;border:none;color:#9ca3af;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px;" title="Limpiar patrón">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Limpiar
                                </button>
                                <div style="display:flex;gap:12px;">
                                    <button type="button" @click="currentPattern = []; showPatternModal = false" style="background:transparent;border:none;color:#9ca3af;font-size:14px;font-weight:500;cursor:pointer;">Cancelar</button>
                                    <button type="button" @click="savePattern()" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 20px;font-size:14px;font-weight:600;cursor:pointer;">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Adelanto Abonado ============ -->
            <div x-show="showAdvanceModal" x-cloak class="fixed inset-0 z-[110] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showAdvanceModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-md z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.8);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:16px 20px;border-bottom:1px solid #374151;display:flex;align-items:center;justify-content:space-between;">
                            <h3 style="font-size:16px;font-weight:700;color:#f1f5f9;margin:0;">Adelanto abonado</h3>
                            <button type="button" @click="showAdvanceModal = false" style="color:#9ca3af;border:none;background:none;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div style="padding:24px;">
                            <div style="position:relative;margin-bottom:24px;">
                                <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">
                                    Adelanto <span style="color:#ef4444;">*</span>
                                </label>
                                <div style="display:flex;align-items:stretch;background:#0f172a;border:1px solid #3b82f6;border-radius:8px;overflow:hidden;height:42px;">
                                    <div style="padding:0 14px;display:flex;align-items:center;justify-content:center;color:#f8fafc;font-weight:bold;font-size:16px;border-right:1px solid #334155;background:rgba(255,255,255,0.05);">
                                        $
                                    </div>
                                    <input type="number" x-model="form.advance" step="0.01" 
                                           style="flex:1;background:transparent;border:none;color:#f8fafc;font-size:14px;padding:0 14px;outline:none;">
                                </div>
                            </div>

                            <div style="display:flex;justify-content:flex-end;gap:12px;">
                                <button type="button" @click="showAdvanceModal = false" 
                                        style="padding:10px 20px;background:#334155;border:none;color:#f8fafc;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">
                                    Cancelar
                                </button>
                                <button type="button" @click="showAdvanceModal = false; showPaymentModal = true" 
                                        style="padding:10px 20px;background:#3b82f6;border:none;color:white;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Método de pago ============ -->
            <div x-show="showPaymentModal" x-cloak class="fixed inset-0 z-[120] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showPaymentModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.8);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <!-- Header -->
                        <div style="padding:16px 20px;border-bottom:1px solid #374151;display:flex;align-items:center;justify-content:space-between;">
                            <h3 style="font-size:16px;font-weight:700;color:#f1f5f9;margin:0;">Método de pago</h3>
                            <button type="button" @click="showPaymentModal = false" style="color:#9ca3af;border:none;background:none;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div style="padding:24px;">
                            <!-- Summary Cards -->
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                                <div style="background:rgba(255,255,255,0.03);border:1px solid #374151;border-radius:12px;padding:20px;text-align:center;">
                                    <p style="text-transform:capitalize;font-size:13px;color:#9ca3af;margin-bottom:8px;font-weight:500;">Total</p>
                                    <p style="font-size:24px;color:#f8fafc;font-weight:700;margin:0;">$<span x-text="parseFloat(form.advance || 0).toFixed(2)"></span></p>
                                </div>
                                <div style="background:rgba(255,255,255,0.03);border:1px solid #374151;border-radius:12px;padding:20px;text-align:center;">
                                    <p style="text-transform:capitalize;font-size:13px;color:#9ca3af;margin-bottom:8px;font-weight:500;">Efectivo</p>
                                    <p style="font-size:24px;color:#f8fafc;font-weight:700;margin:0;">$<span x-text="parseFloat(form.advance || 0).toFixed(2)"></span></p>
                                </div>
                            </div>

                            <!-- Tabs -->
                            <div style="display:flex;border-bottom:1px solid #374151;margin-bottom:0;overflow-x:auto;">
                                <template x-for="tab in ['detalle', 'débito', 'crédito', 'cheque', 'cuentas', 'cuenta corriente']">
                                    <button type="button" @click="paymentTab = tab"
                                            :style="{
                                                padding: '10px 16px',
                                                fontSize: '13px',
                                                fontWeight: '600',
                                                color: paymentTab === tab ? '#3b82f6' : '#9ca3af',
                                                borderBottom: paymentTab === tab ? '2px solid #3b82f6' : 'none',
                                                background: 'none',
                                                borderTop: 'none', borderLeft: 'none', borderRight: 'none',
                                                cursor: 'pointer',
                                                whiteSpace: 'nowrap',
                                                textTransform: 'capitalize',
                                                transition: 'all 0.2s'
                                            }"
                                            x-text="tab === 'detalle' ? 'Detalle de pago' : tab">
                                    </button>
                                </template>
                            </div>

                            <!-- Content -->
                            <div style="background:rgba(15,23,42,0.3);border:1px solid #374151;border-top:none;border-radius:0 0 12px 12px;padding:20px;margin-bottom:24px;">
                                <div x-show="paymentTab === 'detalle'">
                                    <table style="width:100%;text-align:left;border-collapse:collapse;">
                                        <thead>
                                            <tr style="border-bottom:1px solid #374151;">
                                                <th style="padding:10px 0;font-size:12px;color:#f1f5f9;font-weight:700;text-transform:uppercase;">Forma de pago</th>
                                                <th style="padding:10px 0;font-size:12px;color:#f1f5f9;font-weight:700;text-transform:uppercase;">Descripción</th>
                                                <th style="padding:10px 0;font-size:12px;color:#f1f5f9;font-weight:700;text-transform:uppercase;text-align:right;">Importe</th>
                                            </tr>
                                        </thead>
                                        <tbody style="font-size:13px;color:#cbd5e1;">
                                            <tr style="border-bottom:1px solid rgba(55,65,81,0.5);">
                                                <td style="padding:12px 0;">-</td>
                                                <td style="padding:12px 0;">Subtotal</td>
                                                <td style="padding:12px 0;text-align:right;">$<span x-text="parseFloat(form.advance || 0).toFixed(2)"></span></td>
                                            </tr>
                                            <tr style="border-bottom:1px solid rgba(55,65,81,0.5);">
                                                <td style="padding:12px 0;">-</td>
                                                <td style="padding:12px 0;">Descuento</td>
                                                <td style="padding:12px 0;text-align:right;">$0.00</td>
                                            </tr>
                                            <tr style="border-bottom:1px solid rgba(55,65,81,0.5);">
                                                <td style="padding:12px 0;">-</td>
                                                <td style="padding:12px 0;">Subtotal con descuento</td>
                                                <td style="padding:12px 0;text-align:right;">$<span x-text="parseFloat(form.advance || 0).toFixed(2)"></span></td>
                                            </tr>
                                            <tr style="border-bottom:1px solid rgba(55,65,81,0.5);">
                                                <td style="padding:12px 0;font-weight:600;color:#f1f5f9;">Efectivo</td>
                                                <td style="padding:12px 0;">Saldo a pagar en efectivo</td>
                                                <td style="padding:12px 0;text-align:right;">$<span x-text="parseFloat(form.advance || 0).toFixed(2)"></span></td>
                                            </tr>
                                            <tr>
                                                <td style="padding:12px 0;">-</td>
                                                <td style="padding:12px 0;font-weight:700;color:#f1f5f9;">Total</td>
                                                <td style="padding:12px 0;text-align:right;font-weight:700;color:#f1f5f9;">$<span x-text="parseFloat(form.advance || 0).toFixed(2)"></span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <template x-if="paymentTab !== 'detalle'">
                                    <div style="padding:40px;text-align:center;color:#9ca3af;font-size:14px;">
                                        Opciones de <span x-text="paymentTab"></span> no implementadas.
                                    </div>
                                </template>
                            </div>

                            <!-- Footer -->
                            <div style="display:flex;justify-content:flex-end;gap:12px;">
                                <button type="button" @click="showPaymentModal = false" 
                                        style="padding:10px 24px;background:#334155;border:none;color:#f1f5f9;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">
                                    Cerrar
                                </button>
                                <button type="button" @click="showPaymentModal = false; showAdvanceModal = false" 
                                        style="padding:10px 24px;background:#3b82f6;border:none;color:white;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                                    Procesar ticket
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Éxito (Orden Generada) ============ -->
            <div x-show="showSuccessModal" x-cloak class="fixed inset-0 z-[130] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(15,23,42,0.95);" @click="showSuccessModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-lg z-10 text-center"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-90"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <!-- Icon -->
                        <div style="margin-bottom:24px;display:flex;justify-content:center;">
                            <div style="width:80px;height:80px;background:rgba(255,255,255,0.05);border-radius:20px;display:flex;align-items:center;justify-content:center;color:#f8fafc;border:1px solid rgba(255,255,255,0.1);">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:48px;height:48px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                        </div>

                        <!-- Title -->
                        <h2 style="font-size:24px;font-weight:700;color:#f8fafc;margin-bottom:12px;line-height:1.2;">
                            Orden Nº <span x-text="lastCreatedOrder.id"></span> ha sido generada exitosamente.
                        </h2>

                        <!-- Details -->
                        <div style="margin-bottom:32px;">
                            <p style="font-size:16px;color:#cbd5e1;margin:0 0 4px 0;">
                                <b>Cliente:</b> <span x-text="lastCreatedOrder.clientName"></span>
                            </p>
                            <p style="font-size:16px;color:#cbd5e1;margin:0;">
                                <b>Equipo:</b> <span x-text="lastCreatedOrder.equipmentName"></span>
                            </p>
                        </div>

                        <p style="font-size:15px;color:#94a3b8;margin-bottom:24px;">
                            Puedes continuar realizando alguna de las siguientes acciones:

                        <!-- Actions Grid -->
                        <div style="display:flex;flex-direction:column;gap:16px;align-items:center;">
                            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                                 <button type="button" @click="window.open('/ordenes/' + lastCreatedOrder.id + '/print-a4', '_blank')" 
                                         style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:10px 18px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                     <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                     Imprimir A4
                                 </button>
                                 <button type="button" @click="window.open('/ordenes/' + lastCreatedOrder.id + '/print-ticket', '_blank')" 
                                         style="background:#3b82f6;color:white;border:none;border-radius:8px;padding:10px 18px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                     <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                     Imprimir Ticket
                                 </button>
                                <button type="button" @click="showSuccessModal = false" 
                                        style="background:#3b82f6;color:white;border:none;border-radius:8px;padding:10px 24px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                    Orden
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </div>

                            <div style="display:flex;gap:12px;justify-content:center;">
                                <button type="button" @click="showSuccessModal = false" 
                                        style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:10px 24px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Cerrar
                                </button>
                                <button type="button" @click="showSuccessModal = false; showModal = true" 
                                        style="background:#3b82f6;color:white;border:none;border-radius:8px;padding:10px 24px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Crear nueva Orden
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============ MODAL: Confirmación de Entrega ============ -->
            <div x-show="showDeliveryModal" x-cloak class="fixed inset-0 z-[120] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showDeliveryModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-lg z-[121] p-8 text-center"
                         style="background:#2d3748;border-radius:24px;border:1px solid #4a5568;box-shadow:0 25px 50px -12px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                        
                        <h3 class="text-xl font-bold text-white mb-4">¿Confirma que está por entregar esta orden?</h3>
                        
                        <p class="text-sm font-bold text-red-500 mb-8 tracking-wide">
                            ¡Atención! Recuerde que esta acción es irreversible.
                        </p>

                        <div class="flex items-center justify-center gap-3 mb-8">
                            <input type="checkbox" x-model="confirmDeliveryCheckbox" id="confirmDelivery" 
                                   class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-green-500 focus:ring-green-500 focus:ring-offset-gray-800 transition-all cursor-pointer">
                            <label for="confirmDelivery" class="text-gray-200 text-sm font-medium cursor-pointer select-none">
                                Confirmo la entrega de esta orden
                            </label>
                        </div>

                        <div class="flex items-center justify-center gap-4">
                            <button type="button" @click="showDeliveryModal = false" 
                                    class="px-6 py-2.5 rounded-xl text-sm font-bold text-gray-300 bg-gray-700 hover:bg-gray-600 transition-all border border-gray-600">
                                Cancelar
                            </button>
                            <button type="button" 
                                    @click="confirmDelivery()"
                                    :disabled="!confirmDeliveryCheckbox"
                                    :class="!confirmDeliveryCheckbox ? 'opacity-50 cursor-not-allowed bg-green-900 text-green-300' : 'bg-green-500 hover:bg-green-600 text-white shadow-lg shadow-green-500/20 active:scale-95'"
                                    class="px-8 py-2.5 rounded-xl text-sm font-bold transition-all transform">
                                Aceptar
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ============ MODAL: Finalización con Éxito ============ -->
            <div x-show="showDeliverySuccessModal" x-cloak class="fixed inset-0 z-[130] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showDeliverySuccessModal = false; deliveryOrder = null"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl z-[131] p-0"
                         style="background:#2d3748;border-radius:24px;border:1px solid #4a5568;box-shadow:0 25px 50px -12px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                        
                        <!-- Top Handshake Section -->
                        <div class="p-8 text-center border-b border-gray-700">
                            <div class="flex justify-center mb-6">
                                <div class="bg-green-500/10 p-4 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11 17 2 2c.7.7 1.3 1 2 1a2 2 0 0 0 2-2c0-.7-.3-1.3-1-2l-2-2ZM13 17l-5-5M15 19l2 2M11 21l-2-2M15 13l-2-2M15 7l2 2c.7.7 1 1.3 1 2a2 2 0 0 1-2 2c-.7 0-1.3-.3-2-1l-2-2ZM3 11l2-2c.7-.7 1.3-1 2-1a2 2 0 0 1 2 2c0 .7-.3 1.3-1 2l-2 2ZM7 7l2-2M11 3l2 2M3 15h2M11 11l-2-2M19 13h2" />
                                    </svg>
                                </div>
                            </div>
                            
                            <h3 class="text-2xl font-black text-white uppercase tracking-wider mb-8">
                                FINALIZACIÓN DE LA ORDEN N° <span x-text="deliveryOrder?.id"></span>
                            </h3>

                            <div class="flex flex-col gap-4 items-center">
                                <button @click="window.open('/ordenes/' + deliveryOrder.id + '/print-withdrawal', '_blank')" 
                                        class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-3 rounded-xl font-bold flex items-center gap-3 transition-all border border-gray-600 w-full max-w-xs justify-center shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    Comprobante de retiro
                                </button>
                                
                                <button @click="window.open('/ordenes/' + deliveryOrder.id + '/print-invoice', '_blank')" 
                                        class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-3 rounded-xl font-bold flex items-center gap-3 transition-all border border-gray-600 w-full max-w-xs justify-center shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Factura
                                </button>
                            </div>
                        </div>

                        <!-- Bottom Preventive Section -->
                        <div class="p-6">
                            <div class="bg-gray-800/50 rounded-2xl border border-gray-700 p-4">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-blue-500/10 p-2 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <span class="text-white font-bold text-lg">Preventivos</span>
                                    </div>
                                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-bold flex items-center gap-2 transition-all shadow-lg active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Crear
                                    </button>
                                </div>
                                <div class="py-4 text-center">
                                    <p class="text-gray-500 text-sm italic">Ningún dato disponible</p>
                                </div>
                                
                                <div class="mt-4 flex justify-end">
                                    <button @click="showDeliverySuccessModal = false; deliveryOrder = null" 
                                            class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-xl text-sm font-bold transition-all border border-gray-600">
                                        Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Mis Órdenes ============ -->
            <div x-show="showMyOrdersModal" x-cloak class="fixed inset-0 z-[110] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showMyOrdersModal = false"></div>
                <div class="flex min-h-full items-start justify-center p-4 pt-10">
                    <div class="relative w-full max-w-5xl z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.7);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <!-- Header -->
                        <div style="padding:16px 24px;border-bottom:1px solid #374151;display:flex;align-items:center;justify-content:space-between;background:#111827;border-radius:16px 16px 0 0;">
                            <div style="display:flex;align-items:center;gap:15px;">
                                <div style="width:32px;height:32px;border-radius:8px;background:#3b82f6;display:flex;align-items:center;justify-content:center;color:white;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </div>
                                <div>
                                    <h3 style="font-size:20px;font-weight:700;color:#f1f5f9;margin:0;">Mis órdenes</h3>
                                    <div style="font-size:11px;color:#64748b;margin-top:2px;display:flex;align-items:center;gap:5px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px;" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                                        Principal <span style="font-size:8px;">›</span> Taller <span style="font-size:8px;">›</span> Órdenes <span style="font-size:8px;">›</span> <span style="color:#60a5fa;">Mis órdenes</span>
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="display:flex;align-items:center;gap:6px;margin-right:15px;">
                                    <button @click="window.open('/ordenes/resumen', '_blank')" title="Imprimir Resumen" style="color:#94a3b8;hover:color:white;cursor:pointer;background:none;border:none;"><svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg></button>
                                    <button @click="location.href='/ordenes/exportar/excel'" title="Descargar Excel" style="color:#94a3b8;hover:color:white;cursor:pointer;background:none;border:none;"><svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg></button>
                                </div>
                                <button type="button" @click="showMyOrdersModal = false" style="width:32px;height:32px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;color:#9ca3af;border:none;cursor:pointer;hover:background:#475569;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        <div style="padding:20px 24px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                                <h4 style="font-size:16px;font-weight:700;color:#f8fafc;margin:0;">Lista de Órdenes</h4>
                                <div style="position:relative;display:flex;gap:10px;align-items:center;">
                                    <div style="position:relative;">
                                        <span style="position:absolute;inset-y:0;left:0;padding-left:12px;display:flex;align-items:center;pointer-events:none;">
                                            <svg style="width:16px;height:16px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        </span>
                                        <input type="text" x-model="myOrdersSearch" placeholder="Buscar [ENTER]" style="background:#0f172a;border:1px solid #334155;color:#f1f5f9;font-size:14px;border-radius:10px;padding:9px 12px 9px 36px;outline:none;width:280px;box-shadow:inset 0 2px 4px rgba(0,0,0,0.1);">
                                    </div>
                                    <button @click="refreshOrders()" title="Refrescar lista" style="padding:9px;background:#1e293b;border:1px solid #334155;border-radius:10px;color:#94a3b8;cursor:pointer;">
                                        <svg xmlns="http://www.w3.org/2000/svg" :class="refreshingOrders ? 'refreshing' : ''" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div style="overflow-x:auto;">
                                <table style="width:100%;border-collapse:separate;border-spacing:0;">
                                    <thead>
                                        <tr>
                                            <th style="padding:12px;text-align:center;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">
                                               <div style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                                   <svg style="width:10px;height:10px;" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12a1 1 0 102 0V6.414l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L5 6.414V12zM15 8a1 1 0 10-2 0v5.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L15 13.586V8z"/></svg>
                                                   N°
                                               </div>
                                            </th>
                                            <th style="padding:12px;text-align:center;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">
                                                <div style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                                    <svg style="width:10px;height:10px;" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12a1 1 0 102 0V6.414l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L5 6.414V12zM15 8a1 1 0 10-2 0v5.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L15 13.586V8z"/></svg>
                                                    PRIORIDAD
                                                </div>
                                            </th>
                                            <th style="padding:12px;text-align:center;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">
                                                <div style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                                    <svg style="width:10px;height:10px;" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12a1 1 0 102 0V6.414l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L5 6.414V12zM15 8a1 1 0 10-2 0v5.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L15 13.586V8z"/></svg>
                                                    FINALIZACIÓN
                                                </div>
                                            </th>
                                            <th style="padding:12px;text-align:left;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">
                                                <div style="display:flex;align-items:center;gap:4px;">
                                                    <svg style="width:10px;height:10px;" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12a1 1 0 102 0V6.414l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L5 6.414V12zM15 8a1 1 0 10-2 0v5.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L15 13.586V8z"/></svg>                                                
                                                    CLIENTE
                                                </div>
                                            </th>
                                            <th style="padding:12px;text-align:left;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">DESCRIPCIÓN</th>
                                            <th style="padding:12px;text-align:left;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">ÁREA</th>
                                            <th style="padding:12px;text-align:center;font-size:10px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;border-bottom:2px solid #334155;">ACCIONES</th>
                                        </tr>
                                    </thead>
                                    <tbody style="background:#0f172a;">
                                        <template x-if="myFilteredOrders.length === 0">
                                            <tr><td colspan="7" style="padding:40px;text-align:center;"><div style="background:#1e293b;border-radius:12px;padding:24px;color:#64748b;font-size:14px;border:1px dashed #334155;">Ninguna orden encontrada</div></td></tr>
                                        </template>
                                        <template x-for="(order, index) in myFilteredOrders" :key="order.id">
                                            <tr x-data="{ showPrintMenu: false }" @click.away="showPrintMenu = false" style="border-bottom:1px solid #1e293b;transition:background 0.2s;" onmouseover="this.style.background='rgba(51,65,85,0.4)'" onmouseout="this.style.background=''">
                                                <td style="padding:14px 12px;text-align:center;">
                                                    <div style="display:flex;align-items:center;justify-content:center;gap:12px;">
                                                        <button @click="editOrder(order)" title="Editar" style="padding:6px;background:#334155;border-radius:6px;color:#94a3b8;cursor:pointer;border:none;display:flex;">
                                                            <svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        </button>
                                                        <span style="font-size:14px;font-weight:700;color:#f1f5f9;border-radius:4px;" x-text="index + 1"></span>
                                                    </div>
                                                </td>
                                                <td style="padding:14px 12px;text-align:center;">
                                                    <template x-if="new Date(order.promisedDate) < new Date() && !['Terminado', 'Entregado'].includes(order.status)">
                                                        <span style="background:#ef4444; color:#ffffff; padding:2px 10px; border-radius:12px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.02em;">Vencido</span>
                                                    </template>
                                                    <template x-if="!(new Date(order.promisedDate) < new Date() && !['Terminado', 'Entregado'].includes(order.status))">
                                                        <span :style="{
                                                            background: order.priority === 'alta' ? '#ef4444' : (order.priority === 'media' ? '#f59e0b' : '#4b5563'),
                                                            color: '#ffffff'
                                                        }" style="padding:2px 10px; border-radius:12px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.02em;" x-text="order.priority === 'alta' ? 'Alta' : order.priority === 'media' ? 'Media' : order.priority === 'normal' ? 'Normal' : order.priority"></span>
                                                    </template>
                                                </td>
                                                <td style="padding:14px 12px;text-align:center;color:#94a3b8;font-weight:500;" x-text="order.promisedDate || '—'"></td>
                                                <td style="padding:14px 12px;color:#e2e8f0;font-weight:600;" x-text="order.client"></td>
                                                <td style="padding:14px 12px;color:#94a3b8;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" x-text="order.description || '—'"></td>
                                                <td style="padding:14px 12px;color:#94a3b8;font-weight:500;" x-text="order.area || '—'"></td>
                                                <td style="padding:14px 12px;text-align:center;">
                                                    <div style="display:flex;align-items:center;justify-content:center;gap:12px;">
                                                        <button @click="viewOrder(order)" title="Ver Detalle" style="background:none;border:none;color:#64748b;cursor:pointer;padding:4px;display:flex;transition:color 0.2s;" onmouseover="this.style.color='#f1f5f9'" onmouseout="this.style.color='#64748b'">
                                                            <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                                </button>

                                                                <template x-if="order.area === 'Salida'">
                                                                    <button @click="openDeliveryModal(order)" title="Entrega" 
                                                                            style="background:#3b82f6; border:none; color:white; border-radius:8px; cursor:pointer; padding:6px; display:flex; transition:all 0.2s; box-shadow:0 4px 12px rgba(59,130,246,0.3);" 
                                                                            onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                                                        <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11 17 2 2c.7.7 1.3 1 2 1a2 2 0 0 0 2-2c0-.7-.3-1.3-1-2l-2-2ZM13 17l-5-5M15 19l2 2M11 21l-2-2M15 13l-2-2M15 7l2 2c.7.7 1 1.3 1 2a2 2 0 0 1-2 2c-.7 0-1.3-.3-2-1l-2-2ZM3 11l2-2c.7-.7 1.3-1 2-1a2 2 0 0 1 2 2c0 .7-.3 1.3-1 2l-2 2ZM7 7l2-2M11 3l2 2M3 15h2M11 11l-2-2M19 13h2" />
                                                                        </svg>
                                                                    </button>
                                                                </template>
                                                                
                                                                <div style="position:relative;">
                                                            <button @click="showPrintMenu = !showPrintMenu" title="Imprimir" style="background:none;border:none;color:#64748b;cursor:pointer;padding:4px;display:flex;transition:color 0.2s;" onmouseover="this.style.color='#f1f5f9'" onmouseout="this.style.color='#64748b'">
                                                                <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                            </button>
                                                            
                                                            <!-- Print Dropdown -->
                                                            <div x-show="showPrintMenu" 
                                                                 x-transition:enter="transition ease-out duration-100"
                                                                 x-transition:enter-start="opacity-0 scale-95"
                                                                 x-transition:enter-end="opacity-100 scale-100"
                                                                 style="position:absolute; right:0; top:100%; margin-top:8px; width:140px; background:#1e293b; border:1px solid #334155; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.5); z-index:50; overflow:hidden;">
                                                                <button @click="window.open('/ordenes/' + order.id + '/print-a4', '_blank'); showPrintMenu = false" style="width:100%; text-align:left; padding:10px 14px; background:none; border:none; color:#f1f5f9; font-size:12px; cursor:pointer; hover:background:#334155; display:flex; align-items:center; gap:8px;">
                                                                    <svg style="width:14px;height:14px;color:#94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> Formato A4
                                                                </button>
                                                                <button @click="window.open('/ordenes/' + order.id + '/print-ticket', '_blank'); showPrintMenu = false" style="width:100%; text-align:left; padding:10px 14px; background:none; border:none; color:#f1f5f9; font-size:12px; cursor:pointer; border-top:1px solid #334155; hover:background:#334155; display:flex; align-items:center; gap:8px;">
                                                                    <svg style="width:14px;height:14px;color:#94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg> Ticket
                                                                </button>
                                                                <button @click="window.open('/ordenes/' + order.id + '/quick-report', '_blank'); showPrintMenu = false" style="width:100%; text-align:left; padding:10px 14px; background:none; border:none; color:#f1f5f9; font-size:12px; cursor:pointer; border-top:1px solid #334155; hover:background:#334155; display:flex; align-items:center; gap:8px;">
                                                                    <svg style="width:14px;height:14px;color:#94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Resumen
                                                                </button>
                                                                <button @click="window.open('/ordenes/' + order.id + '/print-label', '_blank'); showPrintMenu = false" style="width:100%; text-align:left; padding:10px 14px; background:none; border:none; color:#f1f5f9; font-size:12px; cursor:pointer; border-top:1px solid #334155; hover:background:#334155; display:flex; align-items:center; gap:8px;">
                                                                    <svg style="width:14px;height:14px;color:#94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M7 7h.01M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg> Etiqueta
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function workOrderPageData() {
                        return {
                showModal: false,
                showViewModal: false,
                showDeleteModal: false,
                showMyOrdersModal: false,
                showDeliveryModal: false,
                showDeliverySuccessModal: false,
                deliveryOrder: null,
                confirmDeliveryCheckbox: false,
                showFilter: false,
                activeTab: 'entrada',
                search: '',
                myOrdersSearch: '',
                filterPriority: '',
                filterStatus: '',
                subFilter: 'all',
                showChequeo: true,
                editingOrder: null,
                viewingOrder: {},
                deletingOrder: {},
                modalTab: 'general',
                nextId: <?php echo e(($orders->max('id') ?? 1) + 1); ?>,
                showNewClientModal: false,
                showNewEquipmentModal: false,
                showAdvanceModal: false,
                showPaymentModal: false,
                showSuccessModal: false,
                showTransferModal: false,
                paymentTab: 'detalle',
                lastCreatedOrder: {
                    id: '2',
                    clientName: 'nohemi martinez ruiz',
                    equipmentName: 'Samsung a03s GENÉRICO'
                },
                clients: <?php echo json_encode($clients, 15, 512) ?>,
                brands: <?php echo json_encode($brands, 15, 512) ?>,
                branches: <?php echo json_encode($branches, 15, 512) ?>,
                employees: <?php echo json_encode($employees, 15, 512) ?>,
                deviceTypes: <?php echo json_encode($deviceTypes, 15, 512) ?>,
                deviceModels: <?php echo json_encode($deviceModels, 15, 512) ?>,
                equipment: <?php echo json_encode($equipment, 15, 512) ?>,
                transferForm: {
                    orderId: null,
                    branch_id: '',
                    area: '',
                    status: '',
                    responsible: ''
                },
                form: {
                    client: '',
                    model: '',
                    responsible: '',
                    price: 0,
                    priority: 'normal',
                    status: 'entrada',
                    description: '',
                    area: 'Entrada',
                    job: '',
                    generalDescription: '',
                    diagnostic: 'No',
                    warranty: 'No',
                    password: '',
                    accessories: '',
                    promisedDate: '',
                    budget: 0,
                    advance: 0,
                    taskTemplate: '',
                    branch_id: '',
                },
                newClientForm: {
                    type: 'Persona Física',
                    name: '',
                    surname: '',
                    phone: '',
                    email: '',
                    notes: '',
                },
                newEquipmentForm: {
                    brand_id: '',
                    device_model_id: '',
                    device_type_id: '',
                    identifier: '',
                    serial_number: '',
                    observations: '',
                    photo: null
                },
                brandAddMode: false,
                typeAddMode: false,
                modelAddMode: false,
                quickBrandName: '',
                quickTypeName: '',
                quickModelName: '',
                imeiEnabled: true,
                refreshingBrands: false,
                refreshingTypes: false,
                refreshingModels: false,
                refreshingOrders: false,
                showPatternModal: false,
                showInternalPattern: true,
                currentPattern: [],
                patternDots: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                isDrawingPattern: false,
                getPatternPath() {
                    const coords = {
                        1: [40, 40], 2: [120, 40], 3: [200, 40],
                        4: [40, 120], 5: [120, 120], 6: [200, 120],
                        7: [40, 200], 8: [120, 200], 9: [200, 200]
                    };
                    return this.currentPattern.map((dot, i) => {
                        const [x, y] = coords[dot];
                        return (i === 0 ? 'M' : 'L') + x + ' ' + y;
                    }).join(' ');
                },
                orders: <?php echo json_encode($orders, 15, 512) ?>.map(o => ({
                    id: o.id,
                    client_id: o.client_id,
                    equipment_id: o.equipment_id,
                    client: o.client ? (o.client.name + ' ' + (o.client.surname || '')).trim() : 'N/A',
                    model: o.equipment ? (
                        (o.equipment.brand?.name || '') + ' ' + 
                        (o.equipment.device_model?.name || '') + 
                        ' (' + (o.equipment.serial_number || '') + ')'
                    ).trim() : 'N/A',
                    responsible: o.responsible || '',
                    price: parseFloat(o.budget) || 0,
                    priority: o.priority,
                    status: o.status,
                    description: o.general_description || '',
                    area: o.area || '',
                    job: o.job || '',
                    generalDescription: o.general_description || '',
                    diagnostic: o.diagnostic || 'No',
                    warranty: o.warranty || 'No',
                    password: o.password || '',
                    accessories: o.accessories || '',
                    promisedDate: o.promised_date || '',
                    budget: parseFloat(o.budget) || 0,
                    advance: parseFloat(o.advance) || 0,
                    taskTemplate: o.task_template || '',
                    branch_id: o.branch_id || ''
                })),

                init() {
                    const params = new URLSearchParams(window.location.search);
                    if(params.has('search')) {
                        const s = params.get('search');
                        this.search = s;
                        setTimeout(() => {
                            const o = this.orders.find(ord => ord.id.toString() === s.toString());
                            if(o) this.viewOrder(o);
                        }, 500);
                    }

                    <?php if(isset($quoteData)): ?>
                        setTimeout(() => {
                            this.loadQuoteIntoOrder(<?php echo json_encode($quoteData, 15, 512) ?>);
                        }, 300);
                    <?php endif; ?>
                },

                loadQuoteIntoOrder(quote) {
                    this.resetForm();
                    if (quote.client) {
                        this.form.client = (quote.client.name + ' ' + (quote.client.surname || '')).trim();
                    }
                    
                    // Pequeño retraso para que Alpine filtre la lista de equipos según el cliente
                    setTimeout(() => {
                        if (quote.equipment) {
                            const brandName = quote.equipment.brand?.name || '';
                            const modelName = quote.equipment.device_model?.name || '';
                            const serial = quote.equipment.serial_number || '';
                            const equipmentString = (brandName + ' ' + modelName + ' (' + serial + ')').trim();
                            
                            this.form.model = equipmentString;
                            
                            // Jalamos las observaciones del equipo
                            let equipmentNotes = quote.equipment.observations || '';
                            
                            // Si el equipo tiene un identificador (IMEI/ID) diferente al serial, lo incluimos
                            if (quote.equipment.identifier && quote.equipment.identifier !== quote.equipment.serial_number) {
                                equipmentNotes += (equipmentNotes ? '\n' : '') + 'ID/IMEI: ' + quote.equipment.identifier;
                            }

                            // Si la cotización tiene notas generales, también las incluimos
                            if (quote.notes) {
                                equipmentNotes += (equipmentNotes ? '\n\n' : '') + 'Notas de cotización: ' + quote.notes;
                            }

                            this.form.generalDescription = equipmentNotes;
                        }
                    }, 200);
                    
                    this.form.budget = parseFloat(quote.total) || 0;
                    
                    // Extraer descripción de los servicios cotizados
                    let jobDesc = '';
                    if (Array.isArray(quote.sections)) {
                        quote.sections.forEach(sec => {
                            if (sec.items) {
                                sec.items.forEach(item => {
                                    jobDesc += (item.name || item.concept || '') + (item.category ? ' ['+item.category+']' : '') + '\n';
                                });
                            }
                        });
                    }
                    this.form.job = jobDesc.trim();
                    this.showModal = true;
                },

                get filteredOrders() {
                    return this.orders.filter(o => {
                        let matchTab = false;
                        if (this.activeTab === 'entrada') {
                            matchTab = (o.area === 'Entrada' || o.area === 'Domicilio');
                        } else if (this.activeTab === 'reparacion') {
                            matchTab = (o.area === 'Reparación');
                        } else if (this.activeTab === 'salida') {
                            matchTab = (o.area === 'Salida');
                        }
                        
                        if (!matchTab) return false;

                        const matchPriority = !this.filterPriority || o.priority === this.filterPriority;
                        if (!matchPriority) return false;

                        if (this.activeTab === 'entrada') {
                             if (this.subFilter === 'sin_estado' && o.diagnostic === 'Sí') return false;
                             if (!this.showChequeo && o.diagnostic === 'Sí') return false;
                        }

                        const q = this.search.toLowerCase();
                        const matchSearch = !q ||
                            o.client.toLowerCase().includes(q) ||
                            o.model.toLowerCase().includes(q) ||
                            (o.responsible || '').toLowerCase().includes(q) ||
                            String(o.id).includes(q);
                        return matchSearch;
                    });
                },

                getTabCount(tab) {
                    return this.orders.filter(o => {
                        if (tab === 'entrada') return (o.area === 'Entrada' || o.area === 'Domicilio');
                        if (tab === 'reparacion') return (o.area === 'Reparación');
                        if (tab === 'salida') return (o.area === 'Salida');
                        return false;
                    }).length;
                },

                get myFilteredOrders() {
                    const q = this.myOrdersSearch.toLowerCase();
                    return this.orders.filter(o => {
                        return !q ||
                            o.client.toLowerCase().includes(q) ||
                            o.model.toLowerCase().includes(q) ||
                            (o.description || '').toLowerCase().includes(q) ||
                            String(o.id).includes(q) ||
                            (o.area || '').toLowerCase().includes(q);
                    });
                },

                getTabSubCount(tab, sub) {
                    if (tab !== 'entrada') return 0;
                    if (sub === 'chequeo') return this.orders.filter(o => (o.area === 'Entrada' || o.area === 'Domicilio') && o.diagnostic === 'Sí').length;
                    if (sub === 'sin_estado') return this.orders.filter(o => (o.area === 'Entrada' || o.area === 'Domicilio') && o.diagnostic !== 'Sí').length;
                    return 0;
                },

                get myOrders() {
                    return this.orders;
                },

                get myFilteredOrders() {
                    const q = this.myOrdersSearch.toLowerCase();
                    return this.orders.filter(o =>
                        !q ||
                        o.client.toLowerCase().includes(q) ||
                        (o.description || '').toLowerCase().includes(q) ||
                        String(o.id).includes(q)
                    );
                },

                get dueSoonCount() {
                    return this.orders.filter(o => {
                        if (['Terminado', 'Entregado'].includes(o.status)) return false;
                        if (!o.promisedDate) return false;
                        const promised = new Date(o.promisedDate);
                        const today = new Date();
                        today.setHours(0,0,0,0);
                        const diffTime = promised.getTime() - today.getTime();
                        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                        return diffDays <= 1; // Overdue or 1 day away
                    }).length;
                },

                get openOrdersCount() {
                    return this.orders.filter(o => !['Terminado', 'Entregado'].includes(o.status)).length;
                },

                openDeliveryModal(order) {
                    this.deliveryOrder = order;
                    this.confirmDeliveryCheckbox = false;
                    this.showDeliveryModal = true;
                },

                async confirmDelivery() {
                    if (!this.confirmDeliveryCheckbox) return;
                    
                    try {
                        const response = await fetch(`/api/work-orders/${this.deliveryOrder.id}/deliver`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });

                        if (response.ok) {
                            // Update local state
                            const order = this.orders.find(o => o.id === this.deliveryOrder.id);
                            if (order) {
                                order.status = 'Entregado';
                                order.area = 'Entregado';
                            }
                            this.showDeliveryModal = false;
                            // Show success modal
                            this.showDeliverySuccessModal = true;
                            // Refresh
                            await this.refreshOrders();
                        } else {
                            alert('Error al procesar la entrega');
                        }
                    } catch (error) {
                        console.error('Error delivering order:', error);
                        alert('Error de red al procesar la entrega');
                    }
                },

                async saveOrder() {
                    if (!this.form.client || !this.form.model) {
                        alert('Seleccione Cliente y Equipo');
                        return;
                    }
                    
                    try {
                        const clientObj = this.clients.find(c => (c.name + ' ' + (c.surname || '')).trim() === this.form.client.trim());
                        const equipmentObj = this.equipment.find(e => {
                            const b = this.brands.find(br => br.id == e.brand_id)?.name || '';
                            const m = this.deviceModels.find(mo => mo.id == e.device_model_id)?.name || '';
                            return `${b} ${m} (${e.serial_number})` === this.form.model;
                        });

                        if (!clientObj || !equipmentObj) {
                            alert('No se pudo identificar el cliente o equipo');
                            return;
                        }

                        const formData = {
                            client_id: clientObj.id,
                            equipment_id: equipmentObj.id,
                            priority: this.form.priority,
                            status: this.form.status,
                            area: this.form.area,
                            job: this.form.job,
                            general_description: this.form.generalDescription,
                            diagnostic: this.form.diagnostic,
                            warranty: this.form.warranty,
                            password: this.form.password,
                            accessories: this.form.accessories,
                            promised_date: this.form.promisedDate,
                            budget: this.form.budget,
                            advance: this.form.advance,
                            task_template: this.form.taskTemplate,
                            responsible: this.form.responsible,
                            branch_id: this.form.branch_id
                        };

                        const url = this.editingOrder ? `/ordenes/${this.editingOrder.id}` : '/ordenes';
                        const method = this.editingOrder ? 'PUT' : 'POST';

                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            const savedOrder = data.order;
                            
                            const transformedOrder = {
                                id: savedOrder.id,
                                client: savedOrder.client ? (savedOrder.client.name + ' ' + (savedOrder.client.surname || '')).trim() : this.form.client,
                                model: savedOrder.equipment ? (
                                    (savedOrder.equipment.brand?.name || '') + ' ' + 
                                    (savedOrder.equipment.device_model?.name || '') + 
                                    ' (' + (savedOrder.equipment.serial_number || '') + ')'
                                ).trim() : this.form.model,
                                price: parseFloat(savedOrder.budget) || 0,
                                priority: savedOrder.priority,
                                status: savedOrder.status,
                                description: savedOrder.general_description || '',
                                area: savedOrder.area || '',
                                job: savedOrder.job || '',
                                generalDescription: savedOrder.general_description || '',
                                diagnostic: savedOrder.diagnostic || 'No',
                                warranty: savedOrder.warranty || 'No',
                                password: savedOrder.password || '',
                                accessories: savedOrder.accessories || '',
                                promisedDate: savedOrder.promised_date || '',
                                budget: parseFloat(savedOrder.budget) || 0,
                                advance: parseFloat(savedOrder.advance) || 0,
                                taskTemplate: savedOrder.task_template || '',
                                responsible: savedOrder.responsible || '',
                                branch_id: savedOrder.branch_id || ''
                            };
                            
                            if (this.editingOrder) {
                                const index = this.orders.findIndex(o => o.id === this.editingOrder.id);
                                if (index !== -1) {
                                    this.orders[index] = transformedOrder;
                                }
                            } else {
                                this.orders.unshift(transformedOrder);
                                this.lastCreatedOrder = {
                                    id: savedOrder.id,
                                    clientName: this.form.client,
                                    equipmentName: this.form.model
                                };
                                this.showSuccess();
                            }

                            this.showModal = false;
                            this.resetForm();
                        } else {
                            alert(data.message || 'Error al guardar la orden');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de conexión al guardar la orden');
                    }
                },

                showSuccess() {
                    this.showModal = false;
                    this.showAdvanceModal = false;
                    this.showPaymentModal = false;
                    this.showSuccessModal = true;
                },

                async saveNewClient() {
                    if (!this.newClientForm.name) {
                        alert('El nombre es obligatorio');
                        return;
                    }
                    
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch('/agenda/clientes', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.newClientForm)
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            const newClient = data.client;
                            // Add to local list if not already there
                            this.clients.push(newClient);
                            // Select it
                            this.form.client = newClient.name + ' ' + (newClient.surname || '');
                            // Close and reset
                            this.showNewClientModal = false;
                            this.newClientForm = { type: 'Persona Física', name: '', surname: '', phone: '', email: '', notes: '' };
                        } else {
                            const errorMsg = data.message || 'Error al guardar el cliente';
                            alert(errorMsg);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de conexión al guardar el cliente');
                    }
                },

                async saveNewEquipment() {
                    // Quick validation for required fields according to ref image (Marca, Modelo, Tipo, Identificador)
                    if (!this.newEquipmentForm.brand_id || !this.newEquipmentForm.device_model_id || !this.newEquipmentForm.device_type_id) {
                        alert('Por favor complete los campos obligatorios (Marca, Modelo, Tipo)');
                        return;
                    }

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        
                        // We need current client id if available
                        // This part is tricky because form.client is a string. 
                        // Let's find the client object from the string.
                        const clientObj = this.clients.find(c => (c.name + ' ' + (c.surname || '')).trim() === this.form.client.trim());
                        
                        if (!clientObj) {
                            alert('Por favor seleccione un cliente primero');
                            return;
                        }

                        const formData = {
                            ...this.newEquipmentForm,
                            client_id: clientObj.id
                        };

                        const response = await fetch('/equipos', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            const newEq = data.equipment;
                            this.equipment.push(newEq);
                            // We use model name + serial as the selection string for now
                            const brandName = this.brands.find(b => b.id == newEq.brand_id)?.name || '';
                            const modelName = this.deviceModels.find(m => m.id == newEq.device_model_id)?.name || '';
                            this.form.model = `${brandName} ${modelName} (${newEq.serial_number})`;
                            this.showNewEquipmentModal = false;
                            this.newEquipmentForm = { brand_id: '', device_model_id: '', device_type_id: '', identifier: '', serial_number: '', observations: '' };
                        } else {
                            alert(data.message || 'Error al guardar el equipo');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de conexión al guardar el equipo');
                    }
                },

                saveQuickBrand() {
                    if (!this.quickBrandName.trim()) return;
                    fetch('/quick-create/brand', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ name: this.quickBrandName })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.brands.push(data.brand);
                            this.newEquipmentForm.brand_id = data.brand.id;
                            this.quickBrandName = '';
                            this.brandAddMode = false;
                        } else {
                            alert(data.message || 'Error al guardar la marca');
                        }
                    });
                },

                saveQuickType() {
                    if (!this.quickTypeName.trim()) return;
                    fetch('/quick-create/type', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ name: this.quickTypeName })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.deviceTypes.push(data.type);
                            this.newEquipmentForm.device_type_id = data.type.id;
                            this.quickTypeName = '';
                            this.typeAddMode = false;
                        } else {
                            alert(data.message || 'Error al guardar el tipo');
                        }
                    });
                },

                saveQuickModel() {
                    if (!this.quickModelName.trim() || !this.newEquipmentForm.brand_id) return;
                    fetch('/quick-create/model', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ 
                            brand_id: this.newEquipmentForm.brand_id,
                            name: this.quickModelName 
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.deviceModels.push(data.model);
                            this.newEquipmentForm.device_model_id = data.model.id;
                            this.quickModelName = '';
                            this.modelAddMode = false;
                        } else {
                            alert(data.message || 'Error al guardar el modelo');
                        }
                    });
                },

                async refreshBrands() {
                    this.refreshingBrands = true;
                    try {
                        const r = await fetch('/api/brands');
                        this.brands = await r.json();
                    } catch (e) {
                        console.error('Error refreshing brands:', e);
                    } finally {
                        setTimeout(() => { this.refreshingBrands = false; }, 500);
                    }
                },

                async refreshTypes() {
                    this.refreshingTypes = true;
                    try {
                        const r = await fetch('/api/device-types');
                        this.deviceTypes = await r.json();
                    } catch (e) {
                        console.error('Error refreshing types:', e);
                    } finally {
                        setTimeout(() => { this.refreshingTypes = false; }, 500);
                    }
                },

                async refreshModels() {
                    this.refreshingModels = true;
                    try {
                        const r = await fetch('/api/device-models');
                        this.deviceModels = await r.json();
                    } catch (e) {
                        console.error('Error refreshing models:', e);
                    } finally {
                        setTimeout(() => { this.refreshingModels = false; }, 500);
                    }
                },

                async refreshOrders() {
                    this.refreshingOrders = true;
                    try {
                        const response = await fetch('/api/work-orders');
                        const data = await response.json();
                        this.orders = data.map(o => ({
                            id: o.id,
                            client_id: o.client_id,
                            equipment_id: o.equipment_id,
                            client: o.client ? (o.client.name + ' ' + (o.client.surname || '')).trim() : 'N/A',
                            model: o.equipment ? (
                                (o.equipment.brand?.name || '') + ' ' + 
                                (o.equipment.device_model?.name || '') + 
                                ' (' + (o.equipment.serial_number || '') + ')'
                            ).trim() : 'N/A',
                            responsible: o.responsible || '',
                            price: parseFloat(o.budget) || 0,
                            priority: o.priority,
                            status: o.status,
                            description: o.general_description || '',
                            area: o.area || '',
                            job: o.job || '',
                            generalDescription: o.general_description || '',
                            diagnostic: o.diagnostic || 'No',
                            warranty: o.warranty || 'No',
                            password: o.password || '',
                            accessories: o.accessories || '',
                            promisedDate: o.promised_date || '',
                            budget: parseFloat(o.budget) || 0,
                            advance: parseFloat(o.advance) || 0,
                            taskTemplate: o.task_template || '',
                            branch_id: o.branch_id || ''
                        }));
                    } catch (error) {
                        console.error('Error refreshing orders:', error);
                    } finally {
                        setTimeout(() => { this.refreshingOrders = false; }, 500);
                    }
                },

                toggleImei() {
                    if (!this.imeiEnabled) {
                        this.newEquipmentForm.serial_number = 'GENERICO';
                    } else {
                        this.newEquipmentForm.serial_number = '';
                    }
                },

                startPatternDrawing(dot) {
                    this.isDrawingPattern = true;
                    this.currentPattern = [dot];
                },

                addDotToPattern(dot) {
                    if (this.isDrawingPattern && !this.currentPattern.includes(dot)) {
                        this.currentPattern = [...this.currentPattern, dot];
                    }
                },

                stopPatternDrawing() {
                    this.isDrawingPattern = false;
                },

                savePattern() {
                    if (this.currentPattern.length > 0) {
                        this.form.password = this.currentPattern.join('');
                    }
                    this.showPatternModal = false;
                },

                clearPattern() {
                    this.currentPattern = [];
                },

                editOrder(order) {
                    this.editingOrder = order;
                    this.form = {
                        client: order.client,
                        model: order.model,
                        responsible: order.responsible || '',
                        price: order.price,
                        priority: order.priority,
                        status: order.status,
                        description: order.description || '',
                        area: order.area || 'Entrada',
                        job: order.job || '',
                        generalDescription: order.generalDescription || '',
                        diagnostic: order.diagnostic || 'No',
                        warranty: order.warranty || 'No',
                        password: order.password || '',
                        accessories: order.accessories || '',
                        promisedDate: order.promisedDate || '',
                        budget: order.budget || 0,
                        advance: order.advance || 0,
                        taskTemplate: order.taskTemplate || '',
                        branch_id: order.branch_id || ''
                    };
                    this.modalTab = 'general';
                    this.showModal = true;
                },

                viewOrder(order) {
                    this.viewingOrder = order;
                    this.showViewModal = true;
                },

                openTransferModal(order) {
                    this.transferForm.orderId = order.id;
                    this.transferForm.branch_id = order.branch_id || '';
                    this.transferForm.area = order.area || '';
                    this.transferForm.status = (order.status === 'entrada' && order.diagnostic === 'Sí') ? 'Chequeo' : (order.status || '');
                    this.transferForm.responsible = order.responsible || '';
                    this.showTransferModal = true;
                },

                async saveTransfer() {
                    try {
                        const orderId = this.transferForm.orderId;
                        const order = this.orders.find(o => o.id === orderId);
                        if (!order) return;

                        let finalStatus = this.transferForm.status;
                        let finalDiagnostic = order.diagnostic || 'No';

                        if (finalStatus === 'Chequeo') {
                            finalStatus = 'entrada';
                            finalDiagnostic = 'Sí';
                        } else if (finalStatus === 'entrada') {
                            finalDiagnostic = 'No';
                        }

                        // Send all fields to satisfy validation
                        const response = await fetch(`/ordenes/${orderId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                client_id: order.client_id,
                                equipment_id: order.equipment_id,
                                priority: order.priority,
                                status: finalStatus,
                                area: this.transferForm.area,
                                branch_id: this.transferForm.branch_id,
                                job: order.job,
                                general_description: order.generalDescription,
                                diagnostic: finalDiagnostic,
                                warranty: order.warranty,
                                password: order.password,
                                accessories: order.accessories,
                                promised_date: order.promisedDate,
                                budget: order.budget,
                                advance: order.advance,
                                task_template: order.taskTemplate,
                                responsible: this.transferForm.responsible
                            })
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            // Update local list
                            const index = this.orders.findIndex(o => o.id === orderId);
                            if (index !== -1) {
                                // Update all fields from response
                                Object.assign(this.orders[index], {
                                    status: data.order.status,
                                    area: data.order.area,
                                    branch_id: data.order.branch_id,
                                    diagnostic: data.order.diagnostic,
                                    responsible: data.order.responsible
                                });

                                // Auto-switch tab based on new area
                                if (data.order.area === 'Entrada' || data.order.area === 'Domicilio') {
                                    this.activeTab = 'entrada';
                                } else if (data.order.area === 'Reparación') {
                                    this.activeTab = 'reparacion';
                                } else if (data.order.area === 'Salida') {
                                    this.activeTab = 'salida';
                                }
                            }
                            this.showTransferModal = false;
                            // Add a small success notification if possible
                            if (typeof this.showSuccess === 'function') {
                                // But only if we want the full success modal
                                // For now just closing is enough as requested
                            }
                        } else {
                            alert(data.message || 'Error al actualizar el estado');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de conexión');
                    }
                },

                confirmDelete(order) {
                    this.deletingOrder = order;
                    this.showDeleteModal = true;
                },

                async deleteOrder() {
                    try {
                        const response = await fetch(`/ordenes/${this.deletingOrder.id}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            this.orders = this.orders.filter(o => o.id !== this.deletingOrder.id);
                            this.showDeleteModal = false;
                            this.deletingOrder = {};
                        } else {
                            alert(data.message || 'Error al eliminar la orden');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de conexión al eliminar la orden');
                    }
                },

                refreshPage() {
                    window.location.reload();
                },

                resetForm() {
                    this.editingOrder = null;
                    this.modalTab = 'general';
                    this.form = { 
                        client: '', 
                        model: '', 
                        responsible: '', 
                        price: 0, 
                        priority: 'normal', 
                        status: 'Sin Estado', 
                        description: '',
                        area: 'Entrada',
                        job: '',
                        generalDescription: '',
                        diagnostic: 'No',
                        warranty: 'No',
                        password: '',
                        accessories: '',
                        promisedDate: '',
                        budget: 0,
                        advance: 0,
                        taskTemplate: '',
                    };
                },
            };
        }
    </script>




 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/service_center/work_orders/index.blade.php ENDPATH**/ ?>
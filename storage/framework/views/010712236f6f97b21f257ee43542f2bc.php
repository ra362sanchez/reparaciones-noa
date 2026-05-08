<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta - Reparaciones NoA</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { background-color: #f3f4f6; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="font-sans antialiased text-gray-900" x-data="posSystem()">
    <?php
        $logoPath = public_path('images/LOGO3.png');
        $logoSrc = '';
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoSrc = 'data:image/png;base64,' . $logoData;
        }
    ?>
    
    <!-- Top Header -->
    <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between sticky top-0 z-40 shadow-sm">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-gray-800"><?php echo e(Auth::user()->name); ?> <?php echo e(Auth::user()->surname); ?></h1>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider flex items-center gap-1">
                        <span>Vendedor</span>
                        <span class="text-gray-300 mx-1">|</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <?php echo e($userBranch->name ?? 'Sucursal No Definida'); ?>

                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex bg-gray-100 p-1 rounded-xl gap-1">
                <!-- Dropdown Taller -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="px-4 py-2 bg-white text-gray-700 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm flex items-center gap-2 transition-all active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        Taller
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400 transition-transform" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-show="open" x-cloak 
                        x-transition:enter="transition ease-out duration-100" 
                        x-transition:enter-start="transform opacity-0 scale-95" 
                        x-transition:enter-end="transform opacity-100 scale-100" 
                        class="absolute left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                        <!-- Botón Entregar Orden que dispara el modal -->
                        <button @click="openOrdersModal = true; showConfirmModal = false; open = false" class="w-full flex items-center gap-3 px-4 py-2 text-[10px] font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0V12m-3 0a1.5 1.5 0 00-3 0v1.25m3-1.25V14m0-1.5V12m3 0a1.5 1.5 0 013 0v4.25m-3-4.25V15M9 11.5v2m6-2V13m-2-1.5v2" /></svg>
                            Entregar Orden
                        </button>
                        <button @click="rightPanelView = 'deliveredOrders'; fetchDeliveredOrders(); open = false" class="w-full flex items-center gap-3 px-4 py-2 text-[10px] font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                            Órdenes entregadas
                        </button>
                    </div>
                </div>

                <button @click="rightPanelView = 'comprobantes'; fetchInvoices()" class="px-4 py-2 text-gray-500 hover:text-gray-700 rounded-lg text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Comprobantes
                </button>
            </div>
            
            <!-- Botón de Caja Dinámico -->
            <?php if(!$currentRegister): ?>
                <button onclick="document.getElementById('modal-open-register-pos').classList.remove('hidden')" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-blue-900/40">
                    Abrir caja
                </button>
            <?php else: ?>
                <button @click="closeRegister()" class="p-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition-colors group relative" title="Cerrar Caja">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </button>
            <?php endif; ?>

            <button onclick="window.close()" class="p-2 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition-colors" title="Salir">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            </button>
        </div>
    </header>



    <!-- Modal: Abrir Caja (POS) -->
    <div id="modal-open-register-pos" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-[100] backdrop-blur-sm transition-all duration-300">
        <div class="bg-white rounded-3xl shadow-2xl p-8 w-full max-w-lg transform transition-all border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-gray-800 text-xl font-bold">¿Está seguro que desea abrir la caja?</h3>
                <button onclick="document.getElementById('modal-open-register-pos').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form action="<?php echo e(route('contable.caja_general.open')); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>
                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 mb-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sucursal</p>
                            <input type="text" value="<?php echo e($userBranch->name ?? 'PRINCIPAL'); ?>" class="w-full bg-transparent border-none p-0 text-gray-800 font-bold focus:ring-0" readonly>
                        </div>
                    </div>

                    <div class="relative mb-6">
                        <label class="absolute -top-2.5 left-3 px-1 bg-white text-[10px] font-black text-gray-500 uppercase tracking-widest z-10">Apertura</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">$</span>
                            <input type="number" step="0.01" name="opening_amount" required autofocus class="w-full bg-white border border-gray-200 rounded-xl text-sm text-gray-800 pl-8 pr-4 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none" placeholder="0.00">
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-gray-100 rounded-2xl border border-gray-200">
                        <input type="checkbox" name="take_from_accumulated" value="1" class="h-5 w-5 rounded border-gray-300 bg-white text-blue-600 focus:ring-blue-500 cursor-pointer">
                        <label class="text-[11px] text-gray-600 font-bold cursor-pointer">Extraer efectivo de caja acumulada</label>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modal-open-register-pos').classList.add('hidden')" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">Cancelar</button>
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-blue-900/40">Abrir caja</button>
                </div>
            </form>
        </div>
    </div>

    <main class="p-6 flex gap-6 h-[calc(100vh-64px)] overflow-hidden relative">
        
        <!-- Bloqueo si la caja está cerrada -->
        <?php if(!$currentRegister): ?>
            <div class="absolute inset-0 bg-white/40 backdrop-blur-[2px] z-30 flex flex-col items-center justify-center pointer-events-auto">
                <div class="bg-white p-8 rounded-3xl shadow-2xl border border-gray-100 flex flex-col items-center gap-6 max-w-sm text-center">
                    <div class="h-20 w-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">Caja Cerrada</h2>
                        <p class="text-xs text-gray-500 font-bold leading-relaxed">Para comenzar a vender, primero debes realizar la apertura de caja.</p>
                    </div>
                    <button onclick="document.getElementById('modal-open-register-pos').classList.remove('hidden')" class="w-full py-4 bg-blue-600 hover:bg-blue-500 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-blue-900/30">
                        Abrir caja ahora
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <!-- Left Panel: Product Grid -->
        <div class="flex-1 flex flex-col gap-6 overflow-hidden">
            <!-- Search & Filters -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 flex gap-4">
                <div class="relative flex-1">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </span>
                    <input type="text" x-model="search" placeholder="Buscar producto por nombre o código..." 
                        class="w-full bg-gray-50 border-none rounded-xl pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 transition-all outline-none">
                </div>
                <select x-model="categoryFilter" class="bg-gray-50 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Todas las categorías</option>
                    <?php $__currentLoopData = $products->pluck('category.name')->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat); ?>"><?php echo e($cat); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Grid -->
            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 pb-4">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <div @click="addToCart(product)" class="product-card bg-white rounded-2xl p-4 border border-gray-200 cursor-pointer transition-all flex flex-col gap-3 group">
                            <div class="aspect-square bg-gray-50 rounded-xl flex items-center justify-center relative overflow-hidden">
                                <template x-if="product.image">
                                    <img :src="product.image" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!product.image">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </template>
                                <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors"></div>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[32px]" x-text="product.name"></h3>
                                <div class="flex items-center justify-between mt-2">
                                    <p class="text-sm font-black text-green-600" x-text="formatCurrency(product.selling_price)"></p>
                                    <p class="text-[9px] font-bold text-gray-400 bg-gray-50 px-2 py-0.5 rounded" x-text="'Stock: ' + product.stock"></p>
                                </div>
                                <p class="text-[9px] text-gray-400 mt-1" x-text="product.barcode || product.sku"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Right Panel: Sales Ticket / Delivered Orders -->
        <div class="w-96 bg-white rounded-3xl shadow-xl border border-gray-200 flex flex-col overflow-hidden">
            
            <!-- VIEW: SALES TICKET -->
            <div x-show="rightPanelView === 'ticket'" class="flex-1 flex flex-col overflow-hidden" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <!-- Header Ticket -->
                <div class="bg-gray-800 p-6 text-white">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total a Pagar</p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400" x-text="'Items: ' + cart.length"></p>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-4xl font-black tracking-tight" x-text="formatCurrency(total)"></h2>
                    </div>
                    <div class="mt-2 flex items-center justify-between text-xs text-gray-400">
                        <span>Descuento: <span x-text="formatCurrency(discount)"></span></span>
                    </div>
                </div>

                <!-- Ticket Content -->
                <div class="flex-1 flex flex-col p-6 overflow-hidden">
                    <!-- Client Selector -->
                    <div class="relative mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Cliente</label>
                        </div>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input type="text" :value="selectedClient.name" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-700 outline-none" readonly>
                                <template x-if="selectedClient.id">
                                    <button @click="selectedClient = { name: 'Consumidor final', id: null }" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </template>
                            </div>
                            <button @click="showNewClientModal = true" class="p-3 bg-blue-600 text-white rounded-xl hover:bg-blue-500 transition-colors shadow-lg shadow-blue-900/20" title="Nuevo Cliente">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Order Badge (Visible if linked) -->
                    <template x-if="attachedOrder">
                        <div class="mb-6 p-4 bg-gray-50 border border-gray-100 rounded-2xl flex items-center justify-between group transition-all animate-in fade-in slide-in-from-top-2">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gray-100 text-gray-500 rounded-lg border border-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Orden Vinculada</p>
                                    <p class="text-xs font-bold text-gray-800" x-text="'N° ' + attachedOrder.id"></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button @click="showFinalizationModal = true" class="p-2 bg-gray-100 text-gray-400 hover:text-blue-500 hover:bg-white border border-gray-200 rounded-xl transition-all shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </button>
                                <button @click="Swal.fire({title: 'Detalle de Orden', html: `<div class='text-left text-sm'><p><b>Equipo:</b> ${attachedOrder.equipment?.brand?.name || ''} ${attachedOrder.equipment?.device_model?.name || ''}</p><p><b>Problema:</b> ${attachedOrder.problem || 'No especificado'}</p></div>`, icon: 'info'})" class="p-2 bg-gray-800 text-white hover:bg-gray-700 rounded-xl transition-all shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </button>
                                <button @click="removeAttachedOrder()" class="p-2 bg-red-50 text-red-400 hover:bg-red-500 hover:text-white border border-red-100 rounded-xl transition-all shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- Barcode Input -->
                    <div class="relative mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Código de Barra</label>
                        </div>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                            </span>
                            <input type="text" x-ref="barcodeInput" @keydown.enter="barcodeScan" x-model="barcodeInput" placeholder="Escanear o escribir..." 
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-12 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Cart Items -->
                    <div class="flex-1 overflow-y-auto min-h-[100px] border-t border-gray-100 py-4 custom-scrollbar">
                        <template x-if="cart.length === 0">
                            <div class="space-y-4">
                                <!-- Empty Cart Message -->
                                <div class="flex flex-col items-center justify-center py-8 text-gray-400 text-center px-6 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200">
                                    <div class="h-16 w-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    </div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest leading-relaxed">Aún no has agregado <span class="text-gray-600">productos</span> al ticket de venta. Agrega los productos necesarios para calcular correctamente el total.</p>
                                </div>

                                <!-- Last Sale Section (Visible if lastSale exists) -->
                                <template x-if="lastSale">
                                    <div class="p-6 bg-white border border-gray-100 rounded-3xl text-center shadow-sm animate-in fade-in slide-in-from-bottom-4 duration-500">
                                        <div class="h-12 w-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        </div>
                                        <h4 class="text-sm font-black text-gray-800 tracking-tight mb-1">Última venta realizada</h4>
                                        <p class="text-[10px] text-gray-500 font-bold mb-6">Imprime el comprobante de la última venta realizada.</p>
                                        
                                        <div class="flex flex-col gap-2">
                                            <button @click="printThermalTicket()" class="w-full py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                                Ticket térmico
                                            </button>
                                            <button @click="printA4Ticket()" class="w-full py-2.5 bg-green-900 hover:bg-green-950 text-white rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                                Ticket en A4
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <div class="space-y-3">
                            <template x-for="(item, index) in cart" :key="index">
                                <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-2xl border border-gray-100 group">
                                    <div class="flex-1">
                                        <h4 class="text-xs font-bold text-gray-800 line-clamp-1" x-text="item.name"></h4>
                                        <div class="flex items-center justify-between mt-1">
                                            <p class="text-[10px] font-black text-blue-600" x-text="formatCurrency(item.selling_price)"></p>
                                            <div class="flex items-center gap-2">
                                                <button @click="decrementItem(index)" class="h-6 w-6 flex items-center justify-center bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-100">-</button>
                                                <span class="text-xs font-bold w-4 text-center" x-text="item.quantity"></span>
                                                <button @click="incrementItem(index)" class="h-6 w-6 flex items-center justify-center bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-100">+</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button @click="removeFromCart(index)" class="p-2 text-gray-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Footer Ticket -->
                    <div class="border-t border-gray-100 pt-6 space-y-4">
                        <div class="flex justify-between items-center px-1">
                            <span class="text-xs font-bold text-gray-500">Subtotal</span>
                            <span class="text-xs font-bold text-gray-800" x-text="formatCurrency(subtotal)"></span>
                        </div>
                        <template x-if="attachedOrder && (attachedOrder.advance || attachedOrder.deposit)">
                            <div class="flex justify-between items-center px-1">
                                <span class="text-xs font-bold text-blue-600">Adelanto / Depósito</span>
                                <span class="text-xs font-bold text-blue-600" x-text="'- ' + formatCurrency(attachedOrder.advance || attachedOrder.deposit || 0)"></span>
                            </div>
                        </template>
                        <div class="flex justify-between items-center px-1">
                            <span class="text-xs font-bold text-gray-500">IVA (0%)</span>
                            <span class="text-xs font-bold text-gray-800">$ 0.00</span>
                        </div>
                        
                        <button @click="showPaymentModal = true" :disabled="cart.length === 0 && !attachedOrder" 
                            class="w-full py-4 bg-green-600 hover:bg-green-500 disabled:bg-gray-200 disabled:cursor-not-allowed text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-green-900/30 flex items-center justify-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            Cobrar
                        </button>
                    </div>
                </div>
            </div>

            <!-- VIEW: DELIVERED ORDERS -->
            <div x-show="rightPanelView === 'deliveredOrders'" class="flex-1 flex flex-col overflow-hidden" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-800 tracking-tight">Órdenes entregadas</h3>
                    <div class="flex items-center gap-2">
                        <button @click="rightPanelView = 'ticket'" class="p-2 text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-xl transition-all shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </button>
                        <button @click="fetchDeliveredOrders()" class="p-2 text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-xl transition-all shadow-sm" :class="{'animate-spin': loadingDelivered}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-6 custom-scrollbar bg-white">
                    <div class="overflow-hidden border border-gray-100 rounded-2xl">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-4">#</th>
                                    <th class="px-4 py-4">FECHA</th>
                                    <th class="px-4 py-4">CLIENTE</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-[10px]">
                                <template x-if="deliveredOrders.length === 0">
                                    <tr>
                                        <td colspan="3" class="px-4 py-10 text-center">
                                            <template x-if="loadingDelivered">
                                                <span class="text-gray-400 font-bold uppercase tracking-widest">Cargando...</span>
                                            </template>
                                            <template x-if="!loadingDelivered">
                                                <div class="bg-gray-100/50 py-3 rounded-xl">
                                                    <span class="text-gray-400 font-bold uppercase tracking-widest">Ningún dato disponible</span>
                                                </div>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="order in deliveredOrders" :key="order.id">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 font-black text-blue-600" x-text="order.id"></td>
                                        <td class="px-4 py-4 text-gray-500 font-bold" x-text="new Date(order.updated_at).toLocaleDateString()"></td>
                                        <td class="px-4 py-4 font-black text-gray-700 uppercase" x-text="(order.client?.name || '') + ' ' + (order.client?.surname || '')"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- VIEW: COMPROBANTES -->
            <div x-show="rightPanelView === 'comprobantes'" class="flex-1 flex flex-col overflow-hidden" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-800 tracking-tight">Comprobantes</h3>
                    <div class="flex items-center gap-2">
                        <button @click="printInvoicesReport()" class="p-2 text-blue-600 hover:text-blue-700 bg-blue-50 border border-blue-100 rounded-xl transition-all shadow-sm" title="Imprimir Reporte">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        </button>
                        <button @click="rightPanelView = 'ticket'" class="p-2 text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-xl transition-all shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-6 custom-scrollbar bg-white">
                    <!-- Message Box -->
                    <div class="mb-6 p-6 bg-gray-50 border border-gray-100 rounded-2xl text-center">
                        <p class="text-xs text-gray-500 font-bold">Aún no hay <span class="font-black text-gray-800">comprobantes</span> registrados en esta caja.</p>
                    </div>

                    <!-- Search and List -->
                    <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm">
                        <div class="flex flex-col gap-3 mb-6">
                            <!-- Filters: Day, Week, Month -->
                            <div class="flex gap-1 p-1 bg-gray-50 rounded-xl border border-gray-100">
                                <template x-for="f in [{id:'day', n:'Día'}, {id:'week', n:'Semana'}, {id:'month', n:'Mes'}]">
                                    <button @click="invoiceFilter = f.id; fetchInvoices()" 
                                            class="flex-1 py-1.5 px-2 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all"
                                            :class="invoiceFilter === f.id ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
                                            x-text="f.n">
                                    </button>
                                </template>
                            </div>

                            <div class="relative flex-1">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </span>
                                <input type="text" x-model="invoiceSearch" placeholder="Buscar..." class="w-full bg-gray-50 border border-gray-100 rounded-xl pl-9 pr-4 py-2 text-[10px] focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                        </div>

                        <div class="overflow-y-auto max-h-[calc(100vh-250px)] custom-scrollbar">
                            <table class="w-full text-left">
                                <thead class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 sticky top-0 bg-white">
                                    <tr>
                                        <th class="py-3 px-1">#</th>
                                        <th class="py-3">CLIENTE</th>
                                        <th class="py-3 text-right">TOTAL</th>
                                        <th class="py-3 text-center">ACCIÓN</th>
                                    </tr>
                                </thead>
                                <tbody class="text-[10px]">
                                    <template x-for="inv in filteredInvoices" :key="inv.id">
                                        <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors cursor-pointer group">
                                            <td class="py-3 font-bold text-gray-400" x-text="inv.id" @click="Swal.fire({title: 'Detalle Venta #' + inv.id, html: inv.details.map(d => `<div class='flex justify-between text-xs py-1 border-b'><span>${d.quantity}x ${d.description}</span><b>$${d.total}</b></div>`).join('')})"></td>
                                            <td class="py-3" @click="Swal.fire({title: 'Detalle Venta #' + inv.id, html: inv.details.map(d => `<div class='flex justify-between text-xs py-1 border-b'><span>${d.quantity}x ${d.description}</span><b>$${d.total}</b></div>`).join('')})">
                                                <p class="font-black text-gray-800 line-clamp-1" x-text="inv.client ? inv.client.name : 'Consumidor final'"></p>
                                                <p class="text-[8px] text-gray-400 font-bold" x-text="new Date(inv.created_at).toLocaleDateString()"></p>
                                            </td>
                                            <td class="py-3 text-right font-black text-gray-800" x-text="'$' + inv.total"></td>
                                            <td class="py-3 text-center">
                                                <div class="flex items-center justify-center gap-1">
                                                    <button @click.stop="reprintInvoice(inv, 'thermal')" class="p-1.5 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all" title="Re-imprimir Térmico">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                                    </button>
                                                    <button @click.stop="reprintInvoice(inv, 'a4')" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Re-imprimir A4">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="filteredInvoices.length === 0">
                                        <tr>
                                            <td colspan="3" class="py-10 text-center">
                                                <span class="text-gray-300 font-bold uppercase tracking-widest text-[9px]">No hay comprobantes</span>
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
    </main>

    <!-- MODAL: MÉTODO DE PAGO -->
    <div x-show="showPaymentModal" 
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak>
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl overflow-hidden animate-in zoom-in-95 duration-300" @click.away="showPaymentModal = false">
            <!-- Header -->
            <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100">
                <h3 class="text-lg font-black text-gray-800 tracking-tight">Método de pago</h3>
                <button @click="showPaymentModal = false" class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Body -->
            <div class="p-4 space-y-4">
                <!-- Summary Boxes -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-3 text-center shadow-sm">
                        <p class="text-[8px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Total a Pagar</p>
                        <h4 class="text-xl font-black text-gray-800" x-text="'$' + total.toFixed(2)"></h4>
                    </div>
                    <div class="bg-green-50 border border-green-100 rounded-xl p-3 text-center shadow-sm">
                        <p class="text-[8px] font-black text-green-600 uppercase tracking-[0.2em] mb-0.5">Cambio a Entregar</p>
                        <h4 class="text-xl font-black text-green-700" x-text="'$' + Math.max(0, (receivedAmount || 0) - total).toFixed(2)"></h4>
                    </div>
                </div>

                <!-- Input Efectivo Compacto -->
                <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                    <label class="block text-[8px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 text-center">Dinero Recibido</label>
                    <div class="relative max-w-[180px] mx-auto">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl font-black text-gray-300">$</span>
                        <input type="number" 
                               x-model.number="receivedAmount" 
                               class="w-full pl-8 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-2xl font-black text-center focus:ring-2 focus:ring-green-500/20 transition-all"
                               placeholder="0.00"
                               @focus="$event.target.select()">
                    </div>
                    
                    <!-- Botones rápidos compactos -->
                    <div class="mt-4 flex justify-center">
                        <button @click="receivedAmount = total" 
                                class="px-8 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-[10px] font-black transition-all shadow-md shadow-green-900/10 uppercase tracking-widest w-full">
                            PAGO EXACTO
                        </button>
                    </div>
                </div>

                <!-- Tabs/Payment Methods -->
                <div class="flex gap-1 p-1 bg-gray-50 rounded-xl border border-gray-100 overflow-x-auto">
                    <template x-for="tab in ['Efectivo', 'Débito', 'Crédito', 'Transferencia', 'QR']">
                        <button @click="paymentMethod = tab" 
                                class="flex-1 py-1.5 px-3 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all whitespace-nowrap"
                                :class="paymentMethod === tab ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
                                x-text="tab">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Footer con Botón Procesar -->
            <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-4">
                <div class="hidden sm:block">
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest">Resumen de venta</p>
                    <p class="text-[10px] font-black text-gray-800" x-text="cart.length + ' productos en carrito'"></p>
                </div>
                <div class="flex gap-2 w-full sm:w-auto">
                    <button @click="showPaymentModal = false" class="flex-1 sm:flex-none px-4 py-2 text-[10px] font-black text-gray-500 uppercase tracking-widest hover:text-gray-800 transition-colors">
                        Cancelar
                    </button>
                    <button @click="processPayment()" class="flex-1 sm:flex-none px-8 py-2 bg-green-600 hover:bg-green-500 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-green-900/20 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Procesar Ticket
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Lista de Órdenes -->
    <div x-show="openOrdersModal" 
        x-cloak 
        class="fixed inset-0 bg-black/60 flex items-center justify-center z-[9998] backdrop-blur-sm transition-all duration-300">
        <div @click.away="openOrdersModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl transform transition-all border border-gray-100 overflow-hidden mx-4">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h3 class="text-gray-800 text-lg font-bold">Lista de Órdenes</h3>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <input type="text" x-model="orderSearch" placeholder="Buscar [ENTER]" class="bg-white border border-gray-200 rounded-xl px-4 py-2 text-xs focus:ring-2 focus:ring-blue-500 outline-none w-64 transition-all">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </span>
                    </div>
                    <button class="p-2.5 text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-xl transition-all shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4.5h18M6 9h12M9 13.5h6M12 18h0" /></svg></button>
                    <button @click="location.reload()" class="p-2.5 text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-xl transition-all shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg></button>
                    <button @click="openOrdersModal = false" class="p-2.5 text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-xl transition-all shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>
            </div>

            <div class="p-8">
                <div class="overflow-hidden border border-gray-100 rounded-3xl shadow-inner bg-gray-50/30">
                    <table class="w-full text-left">
                        <thead class="bg-white text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-5">N°</th>
                                <th class="px-6 py-5">Equipo</th>
                                <th class="px-6 py-5">Cliente</th>
                                <th class="px-6 py-5 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            <template x-if="filteredOrders.length === 0">
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="h-12 w-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                            </div>
                                            <span class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">Ningún dato disponible</span>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template x-for="order in filteredOrders" :key="order.id">
                                <tr class="hover:bg-white transition-all group">
                                    <td class="px-6 py-5 font-bold text-gray-800" x-text="order.id"></td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-800" x-text="(order.equipment?.brand?.name || '') + ' ' + (order.equipment?.device_model?.name || '')"></span>
                                            <span class="text-[10px] text-gray-400 font-medium" x-text="'(' + (order.equipment?.serial_number || 'S/N') + ')'"></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="font-bold text-gray-600 uppercase" x-text="(order.client?.surname || '') + ' ' + (order.client?.name || '')"></span>
                                    </td>
                                    <td class="px-6 py-5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-4">
                                            <span class="font-black text-gray-800 text-sm" x-text="formatCurrency(order.budget)"></span>
                                            <button @click.stop="selectedOrder = order; showConfirmModal = true; openOrdersModal = false; confirmDelivery = false; replaceClient = false" class="px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 rounded-xl font-bold text-[10px] border border-gray-100 transition-all flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                                Seleccionar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 flex justify-end">
                    <button @click="openOrdersModal = false" class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Información de la Orden (Confirmación) -->
    <div x-show="showConfirmModal" 
        x-cloak 
        class="fixed inset-0 bg-black/90 flex items-center justify-center z-[9999] backdrop-blur-md transition-opacity duration-300">
        <div class="bg-gray-900 rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.5)] w-full max-w-sm transform transition-all border border-gray-800 overflow-hidden mx-4">
            <!-- Header Dark -->
            <div class="px-6 py-5 border-b border-gray-800 flex items-center justify-between bg-gray-800/30">
                <div>
                    <h3 class="text-white text-xs font-black uppercase tracking-[0.2em]">Entrega de Orden</h3>
                    <p class="text-[9px] text-gray-500 font-bold uppercase tracking-widest mt-0.5">Validación de Entrega</p>
                </div>
                <button @click="showConfirmModal = false" class="p-2 bg-gray-800/50 hover:bg-gray-800 text-gray-400 hover:text-white rounded-full transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="p-7">
                <!-- Alerta Dark Premium - Legibilidad Mejorada -->
                <div class="bg-orange-500/20 border border-orange-500/30 rounded-2xl p-5 mb-7 flex items-start gap-4 shadow-[0_0_30px_rgba(249,115,22,0.15)]">
                    <div class="bg-orange-500 p-2.5 rounded-xl text-white mt-0.5 shadow-lg shadow-orange-900/40 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div class="flex-1 text-left">
                        <h4 class="text-orange-400 text-xs font-black uppercase tracking-[0.1em] mb-1.5">¡Aviso Importante!</h4>
                        <p class="text-white text-xs font-bold leading-relaxed">
                            Los descuentos de esta orden se aplicarán automáticamente al ticket de venta actual.
                        </p>
                    </div>
                </div>

                <div class="text-center mb-6">
                    <h4 class="text-white text-base font-bold mb-1 tracking-tight">¿Confirmas la entrega?</h4>
                    <p class="text-red-500 text-[9px] font-black uppercase tracking-widest flex items-center justify-center gap-2">
                        <span class="h-1.5 w-1.5 bg-red-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(239,68,68,0.5)]"></span>
                        Acción Irreversible
                    </p>
                </div>

                <!-- Card de Info Dark -->
                <div class="bg-gray-800/40 rounded-2xl p-5 border border-gray-800/50 mb-7 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest">Orden N°</span>
                        <span class="bg-blue-600/20 text-blue-400 px-3 py-1 rounded-lg border border-blue-500/20 font-black text-xs" x-text="selectedOrder?.id"></span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest mt-0.5 shrink-0">Cliente</span>
                            <span class="text-gray-300 font-bold text-[10px] text-right" x-text="(selectedOrder?.client?.name || '') + ' ' + (selectedOrder?.client?.surname || '')"></span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest mt-0.5 shrink-0">Equipo</span>
                            <span class="text-gray-300 font-bold text-[10px] text-right" x-text="(selectedOrder?.equipment?.brand?.name || '') + ' ' + (selectedOrder?.equipment?.device_model?.name || '')"></span>
                        </div>
                    </div>
                </div>

                <!-- Checks Custom -->
                <div class="space-y-3 mb-8">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" x-model="confirmDelivery" class="h-4.5 w-4.5 rounded-lg border-gray-700 bg-gray-800 text-blue-600 focus:ring-blue-500/20 transition-all cursor-pointer">
                        <span class="text-[10px] text-gray-400 font-bold group-hover:text-gray-200 transition-colors text-left">Confirmo la entrega física del equipo</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" x-model="replaceClient" class="h-4.5 w-4.5 rounded-lg border-gray-700 bg-gray-800 text-blue-600 focus:ring-blue-500/20 transition-all cursor-pointer">
                        <span class="text-[10px] text-gray-400 font-bold group-hover:text-gray-200 transition-colors text-left">Asociar venta al cliente de la orden</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button @click="showConfirmModal = false" class="flex-1 py-4 bg-gray-800 hover:bg-gray-700 text-gray-400 hover:text-white rounded-2xl font-black text-[9px] uppercase tracking-widest transition-all border border-gray-700">
                        Cancelar
                    </button>
                    <button @click="confirmOrderDelivery()" 
                        :disabled="!confirmDelivery"
                        class="flex-[1.8] py-4 bg-blue-600 hover:bg-blue-500 disabled:bg-gray-800 disabled:text-gray-600 disabled:border-gray-800 disabled:cursor-not-allowed text-white rounded-2xl font-black text-[9px] uppercase tracking-widest transition-all shadow-xl shadow-blue-900/20 flex items-center justify-center gap-2 border border-blue-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Finalización de la Orden (Vista Rápida) -->
    <div x-show="showFinalizationModal" 
        x-cloak 
        class="fixed inset-0 bg-black/60 flex items-center justify-center z-[9999] backdrop-blur-sm transition-opacity duration-300">
        <div @click.away="showFinalizationModal = false" class="bg-white rounded-[2.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.3)] w-full max-w-2xl transform transition-all border border-gray-100 overflow-hidden mx-4">
            
            <div class="p-10 flex flex-col items-center">
                <!-- Icono Handshake -->
                <div class="bg-green-500/10 p-6 rounded-[2rem] text-green-600 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>

                <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tighter mb-4 text-center" x-text="'Finalización de la Orden N° ' + (attachedOrder?.id || '')"></h2>
                
                <button @click="window.open('/ordenes/' + attachedOrder.id + '/print-withdrawal', '_blank')" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-xl font-bold text-xs flex items-center gap-2 transition-all shadow-sm border border-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Comprobante de retiro
                </button>

                <!-- Seccion Preventivos -->
                <div class="w-full mt-12 border border-gray-100 rounded-[2rem] p-4 flex items-center justify-between bg-gray-50/50 shadow-inner">
                    <div class="flex items-center gap-4 px-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        <span class="text-gray-600 font-black text-lg">Preventivos</span>
                    </div>
                    <button class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl font-black text-xs flex items-center gap-2 transition-all shadow-lg shadow-blue-900/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Crear
                    </button>
                </div>

                <div class="w-full mt-10 flex justify-end">
                    <button @click="showFinalizationModal = false" class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Nuevo Cliente (Elegante & Compacto) -->
    <div x-show="showNewClientModal" x-cloak class="fixed inset-0 z-[10000] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div x-show="showNewClientModal" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" 
             class="bg-[#111827] rounded-[1.5rem] w-full max-w-lg border border-gray-800 shadow-2xl overflow-hidden">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-800 flex justify-between items-center bg-[#1a1f2c]">
                <h3 class="text-sm font-black text-white uppercase tracking-[0.2em]">Nuevo Cliente</h3>
                <button @click="showNewClientModal = false" class="text-gray-500 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-6">
                <!-- Top Section: Photo + Main Info -->
                <div class="flex gap-6">
                    <!-- Photo -->
                    <div class="w-24 h-24 bg-[#1f2937] rounded-2xl border border-gray-700 flex flex-col items-center justify-center cursor-pointer group hover:border-blue-500 transition-all flex-shrink-0 relative overflow-hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600 group-hover:text-blue-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-[8px] font-bold text-gray-500 uppercase">Foto</span>
                    </div>

                    <!-- Row 1 Fields -->
                    <div class="flex-1 space-y-4">
                        <div class="relative">
                            <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Tipo de Cliente</label>
                            <select x-model="newClientForm.type" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all appearance-none">
                                <option value="Persona Física">Persona Física</option>
                                <option value="Persona Moral">Persona Moral</option>
                            </select>
                        </div>
                        <div class="relative">
                            <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Nombre <span class="text-red-500">*</span></label>
                            <input type="text" x-model="newClientForm.name" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- Grid Fields -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="relative">
                        <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Apellido <span class="text-red-500">*</span></label>
                        <input type="text" x-model="newClientForm.surname" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                    </div>
                    <div class="relative">
                        <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Teléfono</label>
                        <input type="text" x-model="newClientForm.phone" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                    </div>
                </div>

                <div class="relative">
                    <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Correo Electrónico</label>
                    <input type="email" x-model="newClientForm.email" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                </div>

                <div class="relative">
                    <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Nota / Observación</label>
                    <textarea x-model="newClientForm.notes" rows="2" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold p-4 outline-none focus:border-blue-500 transition-all resize-none"></textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 border-t border-gray-800 flex justify-end gap-3 bg-[#1a1f2c]">
                <button type="button" @click="showNewClientModal = false" class="px-4 py-2 text-[10px] font-black text-gray-500 uppercase tracking-widest hover:text-white transition-colors">
                    Cancelar
                </button>
                <button type="button" @click="saveNewClient()" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white text-[10px] font-black uppercase tracking-widest rounded-lg transition-all shadow-lg shadow-blue-900/20 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    Guardar
                </button>
            </div>
        </div>
    </div>

    <script>
        function posSystem() {
            return {
                products: <?php echo json_encode($products, 15, 512) ?>,
                workOrders: <?php echo json_encode($workOrders, 15, 512) ?>,
                search: '',
                categoryFilter: '',
                barcodeInput: '',
                cart: [],
                discount: 0,
                selectedClient: { name: 'Consumidor final', id: null },
                attachedOrder: null,
                openOrdersModal: false,
                orderSearch: '',
                selectedOrder: null,
                showConfirmModal: false,
                showFinalizationModal: false,
                showNewClientModal: false,
                newClientForm: { type: 'Persona Física', name: '', surname: '', phone: '', email: '', notes: '' },
                confirmDelivery: false,
                replaceClient: false,
                rightPanelView: 'ticket', // 'ticket', 'deliveredOrders', 'comprobantes'
                logoSrc: '<?php echo e($logoSrc); ?>',
                deliveredOrders: [],
                loadingDelivered: false,
                invoices: [],
                loadingInvoices: false,
                invoiceSearch: '',
                invoiceFilter: 'day',
                showPaymentModal: false,
                receivedAmount: 0,
                paymentTab: 'Detalle de pago',
                lastSale: null,

                async fetchInvoices() {
                    this.loadingInvoices = true;
                    // Mock delay to simulate fetching
                    setTimeout(() => {
                        this.invoices = [];
                        this.loadingInvoices = false;
                    }, 500);
                },

                async fetchDeliveredOrders() {
                    this.loadingDelivered = true;
                    try {
                        const response = await fetch('<?php echo e(route('pos.delivered_orders')); ?>');
                        this.deliveredOrders = await response.json();
                    } catch (error) {
                        console.error('Error fetching delivered orders:', error);
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar las órdenes entregadas', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    } finally {
                        this.loadingDelivered = false;
                    }
                },

                async saveNewClient() {
                    if (!this.newClientForm.name) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'El nombre es obligatorio', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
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
                            // Select it in POS
                            this.selectedClient = {
                                id: newClient.id,
                                name: newClient.name + ' ' + (newClient.surname || '')
                            };
                            // Close and reset
                            this.showNewClientModal = false;
                            this.newClientForm = { type: 'Persona Física', name: '', surname: '', phone: '', email: '', notes: '' };
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Cliente Creado',
                                text: 'El cliente ha sido registrado y seleccionado.',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Error al guardar el cliente', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    }
                },

                confirmOrderDelivery() {
                    if (!this.selectedOrder) return;
                    
                    // Asociar Cliente si se seleccionó
                    if (this.replaceClient && this.selectedOrder.client) {
                        this.selectedClient = {
                            id: this.selectedOrder.client.id,
                            name: (this.selectedOrder.client.name || '') + ' ' + (this.selectedOrder.client.surname || '')
                        };
                    }

                    // Vincular Orden al sistema
                    this.attachedOrder = this.selectedOrder;

                    // Agregar el presupuesto como un item virtual al carrito si no está vacío
                    if (this.selectedOrder.budget > 0) {
                        this.cart.push({
                            id: 'WO-' + this.selectedOrder.id,
                            name: 'SERVICIO TÉCNICO: Orden N° ' + this.selectedOrder.id,
                            selling_price: this.selectedOrder.budget,
                            quantity: 1,
                            stock: 999,
                            is_work_order: true
                        });
                    }

                    // Cerrar modales
                    this.openOrdersModal = false;
                    this.showConfirmModal = false;
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Orden Vinculada',
                        text: 'La orden #' + this.selectedOrder.id + ' se ha añadido al ticket.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                },

                removeAttachedOrder() {
                    this.attachedOrder = null;
                    this.cart = this.cart.filter(item => !item.is_work_order);
                },

                get filteredProducts() {
                    return this.products.filter(p => {
                        const matchesSearch = p.name.toLowerCase().includes(this.search.toLowerCase()) || 
                                            (p.barcode && p.barcode.includes(this.search)) ||
                                            (p.sku && p.sku.includes(this.search));
                        const matchesCategory = this.categoryFilter === '' || (p.category && p.category.name === this.categoryFilter);
                        return matchesSearch && matchesCategory;
                    });
                },

                get filteredOrders() {
                    if (!this.orderSearch) return this.workOrders;
                    const s = this.orderSearch.toLowerCase();
                    return this.workOrders.filter(o => {
                        return o.id.toString().includes(s) || 
                               (o.client?.name || '').toLowerCase().includes(s) ||
                               (o.client?.surname || '').toLowerCase().includes(s) ||
                               (o.equipment?.brand?.name || '').toLowerCase().includes(s) ||
                               (o.equipment?.device_model?.name || '').toLowerCase().includes(s);
                    });
                },

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.selling_price * item.quantity), 0);
                },

                get total() {
                    const advance = this.attachedOrder ? (parseFloat(this.attachedOrder.advance) || parseFloat(this.attachedOrder.deposit) || 0) : 0;
                    return (this.subtotal - this.discount) - advance;
                },

                formatCurrency(val) {
                    return '$ ' + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
                },

                addToCart(product) {
                    const existing = this.cart.find(item => item.id === product.id);
                    if (existing) {
                        if (existing.quantity < product.stock) {
                            existing.quantity++;
                        } else {
                            Swal.fire({ icon: 'error', title: 'Stock insuficiente', text: 'No puedes agregar más de este producto.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        }
                    } else {
                        this.cart.push({ ...product, quantity: 1 });
                    }
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },

                incrementItem(index) {
                    const item = this.cart[index];
                    if (item.quantity < item.stock) {
                        item.quantity++;
                    }
                },

                decrementItem(index) {
                    const item = this.cart[index];
                    if (item.quantity > 1) {
                        item.quantity--;
                    }
                },

                get filteredInvoices() {
                    const s = this.invoiceSearch.toLowerCase();
                    return this.invoices.filter(i => {
                        const clientName = (i.client?.name || 'Consumidor final').toLowerCase();
                        return i.id.toString().includes(s) || clientName.includes(s);
                    });
                },

                fetchInvoices() {
                    this.loadingInvoices = true;
                    fetch(`<?php echo e(route('pos.get_invoices')); ?>?filter=${this.invoiceFilter}`)
                        .then(r => r.json())
                        .then(data => {
                            this.invoices = data;
                        })
                        .finally(() => {
                            this.loadingInvoices = false;
                        });
                },

                printInvoicesReport() {
                    if (this.invoices.length === 0) {
                        Swal.fire({
                            icon: 'info',
                            title: 'No hay ventas',
                            text: 'No hay ventas registradas en el periodo seleccionado para generar el reporte.',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        return;
                    }
                    
                    const periodNames = {
                        'day': 'DÍA',
                        'week': 'SEMANA',
                        'month': 'MES'
                    };
                    
                    const reportData = {
                        period: periodNames[this.invoiceFilter] || this.invoiceFilter.toUpperCase(),
                        date: new Date().toLocaleDateString(),
                        totalSales: this.invoices.length,
                        grandTotal: this.invoices.reduce((sum, inv) => sum + parseFloat(inv.total), 0),
                        sales: this.invoices.map(inv => ({
                            id: inv.id,
                            time: new Date(inv.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                            client: inv.client ? inv.client.name : 'Consumidor final',
                            total: parseFloat(inv.total),
                            received: parseFloat(inv.received || inv.total),
                            change: parseFloat(inv.change || 0),
                            items: inv.details.map(d => `${d.quantity}x ${d.description}`)
                        }))
                    };

                    const printWindow = window.open('', '_blank');
                    printWindow.document.write(`
                        <html>
                            <head>
                                <title>Reporte de Ventas - ${reportData.date}</title>
                                <style>
                                    body { font-family: 'Courier New', Courier, monospace; padding: 20px; font-size: 12px; }
                                    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
                                    table { width: 100%; border-collapse: collapse; }
                                    th { border-bottom: 1px solid #000; text-align: left; padding: 5px; }
                                    td { padding: 5px; vertical-align: top; border-bottom: 0.5px solid #eee; }
                                    .total-row { font-weight: bold; font-size: 14px; border-top: 2px solid #000; }
                                    .items { font-size: 10px; color: #555; }
                                </style>
                            </head>
                            <body>
                                <div class="header">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                        <div style="text-align: left;">
                                            <img src="${this.logoSrc}" style="height: 90px; object-contain: contain; margin-bottom: 10px;">
                                            <p style="margin: 0;">Fecha: ${reportData.date}</p>
                                        </div>
                                        <div style="text-align: right;">
                                            <h2 style="margin: 0;">REPARACIONES NOA</h2>
                                            <h3 style="margin: 5px 0;">REPORTE DE VENTAS (${reportData.period.toUpperCase()})</h3>
                                        </div>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Hora</th>
                                            <th>Cliente / Productos</th>
                                            <th style="text-align:right">Recibido</th>
                                            <th style="text-align:right">Cambio</th>
                                            <th style="text-align:right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${reportData.sales.map(s => `
                                            <tr>
                                                <td>${s.id}</td>
                                                <td>${s.time}</td>
                                                <td>
                                                    <strong>${s.client}</strong><br>
                                                    <span class="items">${s.items.join(', ')}</span>
                                                </td>
                                                <td style="text-align:right">$${s.received.toFixed(2)}</td>
                                                <td style="text-align:right">$${s.change.toFixed(2)}</td>
                                                <td style="text-align:right"><strong>$${s.total.toFixed(2)}</strong></td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                    <tfoot>
                                        <tr class="total-row">
                                            <td colspan="5" style="text-align:right">TOTAL GENERAL:</td>
                                            <td style="text-align:right">$${reportData.grandTotal.toFixed(2)}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div style="margin-top: 30px; text-align: center">
                                    <p>Total de operaciones: ${reportData.totalSales}</p>
                                </div>
                                <script>
                                    window.onload = function() {
                                        window.print();
                                        setTimeout(function() { window.close(); }, 500);
                                    };
                                <\/script>
                            </body>
                        </html>
                    `);
                    printWindow.document.close();
                },

                reprintInvoice(invoice, type) {
                    const saleData = {
                        id: invoice.id,
                        total: parseFloat(invoice.total),
                        subtotal: parseFloat(invoice.subtotal),
                        discount: parseFloat(invoice.discount),
                        date: new Date(invoice.created_at),
                        client: invoice.client ? invoice.client.name : 'Consumidor final',
                        items: invoice.details.map(d => ({
                            name: d.description,
                            selling_price: parseFloat(d.price),
                            quantity: d.quantity,
                            total: parseFloat(d.total)
                        })),
                        received: parseFloat(invoice.received || invoice.total),
                        change: parseFloat(invoice.change || 0)
                    };

                    if (type === 'thermal') {
                        window.dispatchEvent(new CustomEvent('print-ticket', { detail: saleData }));
                    } else {
                        window.dispatchEvent(new CustomEvent('print-a4-ticket', { detail: saleData }));
                    }
                },

                init() {
                    // Foco inicial en el input de código de barras
                    this.$nextTick(() => {
                        this.$refs.barcodeInput?.focus();
                    });

                    // Escuchar teclas globalmente para redirigir al input de código si no se está escribiendo en otro lado
                    window.addEventListener('keydown', (e) => {
                        const isInput = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName);
                        if (!isInput && e.key.length === 1) {
                            this.$refs.barcodeInput?.focus();
                        }
                    });
                    
                    // Cargar comprobantes iniciales
                    this.fetchInvoices();
                },

                barcodeScan() {
                    if (!this.barcodeInput) return;
                    
                    const s = this.barcodeInput.trim().toLowerCase();
                    const product = this.products.find(p => 
                        (p.barcode && p.barcode.toLowerCase() === s) || 
                        (p.sku && p.sku.toLowerCase() === s)
                    );

                    if (product) {
                        this.addToCart(product);
                        this.barcodeInput = '';
                        // Mantener el foco para el siguiente escaneo
                        this.$nextTick(() => this.$refs.barcodeInput?.focus());
                    } else {
                        Swal.fire({ 
                            icon: 'warning', 
                            title: 'No encontrado', 
                            text: 'El código "' + this.barcodeInput + '" no existe.', 
                            toast: true, 
                            position: 'top-end', 
                            showConfirmButton: false, 
                            timer: 2000 
                        });
                        this.barcodeInput = '';
                    }
                },

                closeRegister() {
                    Swal.fire({
                        title: '¿Cerrar Caja?',
                        text: "Esto terminará tu sesión actual de ventas.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Sí, cerrar caja',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "<?php echo e(route('contable.caja_general.index')); ?>";
                        }
                    });
                },

                processPayment() {
                    if (this.cart.length === 0 && !this.attachedOrder) return;

                    Swal.fire({
                        title: 'Procesando venta...',
                        text: 'Por favor espere',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch("<?php echo e(route('pos.process_sale')); ?>", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({
                            cart: this.cart,
                            total: this.total,
                            discount: this.discount,
                            clientId: this.selectedClient.id,
                            receivedAmount: this.receivedAmount,
                            attachedOrderId: this.attachedOrder ? this.attachedOrder.id : null
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const saleId = data.sale_id || Math.floor(Math.random() * 10000);
                            const saleData = {
                                id: saleId,
                                total: this.total,
                                subtotal: this.subtotal,
                                discount: this.discount,
                                date: new Date(),
                                client: this.selectedClient.name,
                                items: JSON.parse(JSON.stringify(this.cart)),
                                received: this.receivedAmount || this.total,
                                change: Math.max(0, (this.receivedAmount || 0) - this.total)
                            };

                            Swal.fire({
                                title: '¡Venta Exitosa!',
                                text: data.message || 'El comprobante se ha generado.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            
                            // Guardar datos de la última venta para la UI
                            this.lastSale = saleData;

                            // Actualizar stock localmente para feedback inmediato
                            this.cart.forEach(item => {
                                const product = this.products.find(p => p.id === item.id);
                                if (product) {
                                    product.stock -= item.quantity;
                                }
                            });

                            // Quitar la orden procesada de la lista local
                            if (this.attachedOrder) {
                                this.workOrders = this.workOrders.filter(o => o.id !== this.attachedOrder.id);
                            }

                            // Limpiar carrito y estados
                            this.cart = [];
                            this.attachedOrder = null;
                            this.discount = 0;
                            this.receivedAmount = 0;
                            this.selectedClient = { name: 'Consumidor final', id: null };
                            this.showPaymentModal = false;

                            // Recargar la lista de comprobantes
                            this.fetchInvoices();
                            
                            // Aquí se podría implementar una actualización de this.products
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo procesar la venta', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Hubo un problema de conexión con el servidor', 'error');
                    });
                },

                printThermalTicket() {
                    if (!this.lastSale) return;
                    document.getElementById('thermal-ticket').classList.add('print-active');
                    document.getElementById('a4-ticket').classList.remove('print-active');
                    window.dispatchEvent(new CustomEvent('print-ticket', { detail: this.lastSale }));
                },

                printA4Ticket() {
                    if (!this.lastSale) return;
                    document.getElementById('a4-ticket').classList.add('print-active');
                    document.getElementById('thermal-ticket').classList.remove('print-active');
                    window.dispatchEvent(new CustomEvent('print-a4-ticket', { detail: this.lastSale }));
                }
            }
        }
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }

        @media print {
            body > :not(.print-active) { display: none !important; }
            .print-active { 
                display: block !important; 
                visibility: visible !important;
                background: white;
            }
            .print-active * { visibility: visible !important; }
            
            /* Specific Thermal Styles */
            #thermal-ticket.print-active {
                position: absolute; 
                left: 0; 
                top: 0; 
                width: 80mm; 
                padding: 5mm;
            }
            @page { size: auto; margin: 0; }
        }

        .print-only { display: none; }
    </style>

    <!-- Hidden Thermal Ticket Template -->
    <div id="thermal-ticket" class="print-only text-black font-mono text-[10px]" x-data="{ sale: null }" @print-ticket.window="sale = $event.detail; $nextTick(() => { window.print(); })">
        <template x-if="sale">
            <div class="w-full text-center">
                <?php if($logoSrc): ?>
                    <img src="<?php echo e($logoSrc); ?>" class="w-40 mx-auto mb-4 block object-contain">
                <?php endif; ?>
                <h1 class="text-sm font-bold uppercase">REPARACIONES NOA</h1>
                <p class="font-bold mt-2" x-text="'Nº Comprobante ' + sale.id"></p>
                <p x-text="'Fecha y hora ' + new Date(sale.date).toLocaleString()"></p>
                <p class="mb-4">Comprobante sin valor fiscal</p>

                <div class="text-left border-t border-b border-black py-2 mb-2">
                    <p x-text="'Cliente: ' + sale.client"></p>
                </div>

                <table class="w-full text-[8px] mb-4">
                    <thead class="border-b border-black">
                        <tr>
                            <th class="text-left py-1">Código</th>
                            <th class="text-left py-1">Descripción</th>
                            <th class="text-right py-1">Cant.</th>
                            <th class="text-right py-1">Precio</th>
                            <th class="text-right py-1">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="item in sale.items" :key="item.id">
                            <tr>
                                <td class="py-1" x-text="item.barcode || item.sku || '-'"></td>
                                <td class="py-1" x-text="item.name"></td>
                                <td class="text-right py-1" x-text="item.quantity"></td>
                                <td class="text-right py-1" x-text="'$' + item.selling_price.toFixed(2)"></td>
                                <td class="text-right py-1" x-text="'$' + (item.selling_price * item.quantity).toFixed(2)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <div class="text-right space-y-1 mb-4">
                    <p class="font-bold" x-text="'Subtotal: $' + sale.subtotal.toFixed(2)"></p>
                    <p class="font-bold text-sm" x-text="'Total: $' + sale.total.toFixed(2)"></p>
                </div>

                <div class="text-left border-t border-black pt-2 mb-6">
                    <p class="font-bold uppercase text-[8px]">Resumen de pago</p>
                    <div class="flex justify-between">
                        <span>Paga con:</span>
                        <span x-text="'$' + (sale.received || 0).toFixed(2)"></span>
                    </div>
                    <div class="flex justify-between font-bold">
                        <span>Su cambio:</span>
                        <span x-text="'$' + (sale.change || 0).toFixed(2)"></span>
                    </div>
                </div>

                <div class="text-center text-[7px] text-gray-500 italic">
                    <p>Software de Gestión OnLine.</p>
                    <p>www.reparacionesnoa.com</p>
                </div>
            </div>
        </template>
    </div>

    <!-- Hidden A4 Ticket Template -->
    <div id="a4-ticket" class="print-only text-black font-sans p-12 bg-white" x-data="{ sale: null }" @print-a4-ticket.window="sale = $event.detail; $nextTick(() => { window.print(); })">
        <template x-if="sale">
            <div class="w-full max-w-[210mm] mx-auto min-h-[297mm] flex flex-col">
                <!-- Header -->
                <div class="flex items-center justify-between mb-8 pb-6 border-b-2 border-gray-200">
                    <div class="w-1/3">
                        <?php if($logoSrc): ?>
                            <img src="<?php echo e($logoSrc); ?>" class="h-24 object-contain">
                        <?php endif; ?>
                    </div>
                    <div class="w-1/3 flex flex-col items-center">
                        <div class="border-2 border-black w-20 h-20 flex flex-col items-center justify-center mb-1">
                            <span class="text-5xl font-black leading-none">X</span>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">COD. 000</p>
                    </div>
                    <div class="w-1/3 text-right">
                        <h2 class="text-2xl font-black uppercase tracking-tighter" x-text="'TICKET Nº' + String(sale.id).padStart(8, '0')"></h2>
                        <p class="text-xl font-bold text-gray-500 uppercase tracking-widest">Comprobante</p>
                        <p class="text-sm font-medium text-gray-400 mt-2" x-text="new Date(sale.date).toLocaleString()"></p>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-0 mb-8 border border-gray-200 rounded-xl overflow-hidden">
                    <div class="p-6 border-r border-gray-200">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-4 pb-2 border-b border-gray-100">Datos de la empresa</h3>
                        <div class="space-y-2 text-xs">
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Razón social:</span> <span class="font-black">REPRACIONES NOA</span></p>
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Dirección:</span> -</p>
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Teléfono:</span> -</p>
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Correo:</span> -</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-4 pb-2 border-b border-gray-100">Datos del cliente</h3>
                        <div class="space-y-2 text-xs">
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Nombre:</span> <span class="font-black" x-text="sale.client"></span></p>
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Domicilio:</span> -</p>
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Teléfono:</span> -</p>
                            <p><span class="font-bold text-gray-500 w-24 inline-block">Correo:</span> -</p>
                        </div>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="flex-1">
                    <table class="w-full text-left mb-6 border-collapse">
                        <thead>
                            <tr class="border-b-2 border-black text-[10px] font-black uppercase tracking-widest text-gray-600">
                                <th class="py-3 px-2">Código</th>
                                <th class="py-3 px-2">Concepto</th>
                                <th class="py-3 px-2 text-center">Cant.</th>
                                <th class="py-3 px-2 text-right">P.Unitario</th>
                                <th class="py-3 px-2 text-center">Desc.(%)</th>
                                <th class="py-3 px-2 text-center">IVA</th>
                                <th class="py-3 px-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                            <template x-for="item in sale.items" :key="item.id">
                                <tr class="border-b border-gray-100">
                                    <td class="py-4 px-2 font-medium text-gray-500" x-text="item.barcode || item.sku || '-'"></td>
                                    <td class="py-4 px-2 font-black uppercase" x-text="item.name"></td>
                                    <td class="py-4 px-2 text-center font-bold" x-text="item.quantity.toFixed(2)"></td>
                                    <td class="py-4 px-2 text-right font-medium" x-text="'$' + item.selling_price.toFixed(2)"></td>
                                    <td class="py-4 px-2 text-center text-gray-400 font-bold">0.00%</td>
                                    <td class="py-4 px-2 text-center text-gray-400 font-bold">0.00%</td>
                                    <td class="py-4 px-2 text-right font-black" x-text="'$' + (item.selling_price * item.quantity).toFixed(2)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="px-2">
                        <p class="text-[10px] text-gray-400 italic" x-text="'Ref. venta #' + sale.id"></p>
                    </div>
                </div>

                <!-- Totals Section -->
                <div class="flex justify-end gap-0 mt-12 mb-20">
                    <div class="w-80 space-y-4">
                        <div class="border-2 border-black p-5 space-y-3 bg-gray-50/50">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-black uppercase tracking-widest">Paga con</span>
                                <span class="text-sm font-black" x-text="'$' + (sale.received || 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                <span class="text-xs font-black uppercase tracking-widest text-green-600">Su cambio</span>
                                <span class="text-lg font-black text-green-700" x-text="'$' + (sale.change || 0).toFixed(2)"></span>
                            </div>
                        </div>
                        <div class="border-2 border-black p-5 space-y-3">
                            <div class="flex justify-between items-center text-gray-600">
                                <span class="text-[10px] font-black uppercase tracking-widest">Subtotal</span>
                                <span class="text-sm font-black" x-text="'$' + sale.subtotal.toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                <span class="text-xs font-black uppercase tracking-widest text-black">Importe Total</span>
                                <span class="text-2xl font-black text-black" x-text="'$' + sale.total.toFixed(2)"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-auto border-t-2 border-gray-100 pt-8 pb-4 text-center">
                    <p class="text-[9px] text-gray-400 max-w-2xl mx-auto italic leading-relaxed uppercase font-bold tracking-tight">
                        Este documento contiene información de propiedad exclusiva de REPRACIONES NOA esta información es personal y no puede ser difundida. Documento generado por la plataforma de gestión Gestioo.com, desarrollada por UniversoCreativo.
                    </p>
                    <p class="text-[10px] font-black mt-4 text-gray-300">Página 1 de 1</p>
                </div>
            </div>
        </template>
    </div>
</body>
</html>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/pos/ventas.blade.php ENDPATH**/ ?>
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
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center text-white px-2">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-white mb-1">Cotizaciones</h1>
                <div class="flex items-center gap-2 text-[11px] font-black uppercase tracking-[0.2em] text-gray-500">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-blue-500 transition-colors">Principal</a>
                    <span class="text-gray-800">/</span>
                    <span class="text-blue-600">Cotizaciones</span>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <div x-data="{ isCreating: false, isViewing: false }" @quote-view-changed.window="isCreating = $event.detail.isCreating; isViewing = $event.detail.isViewing" x-show="!isCreating && !isViewing">
                    <button @click="window.dispatchEvent(new CustomEvent('open-quote-builder'))" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-xl font-black text-[10px] text-white uppercase tracking-widest hover:bg-blue-500 active:scale-95 transition-all shadow-xl shadow-blue-900/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                        Nueva Cotización
                    </button>
                </div>
                <div x-data="{ isCreating: false, isViewing: false }" @quote-view-changed.window="isCreating = $event.detail.isCreating; isViewing = $event.detail.isViewing">
                    <button x-show="isCreating || isViewing" @click="window.dispatchEvent(new CustomEvent('close-quote-view'))" class="p-3 bg-gray-900 border border-gray-800 rounded-xl text-gray-400 hover:text-white transition-all active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    </button>
                </div>
                <button class="p-3 bg-gray-900 border border-gray-800 rounded-xl text-gray-400 hover:text-white transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8 bg-[#0a0f18] min-h-screen" x-data="quoteManager()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- VISTA LISTADO -->
            <div x-show="!isCreating && !isViewing" class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-xl border border-gray-800">
                <div class="p-6 border-b border-gray-800 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-white">Listado</h3>
                    <div class="relative w-64">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" class="w-full bg-gray-800 border-gray-700 rounded-lg text-sm text-white pl-10 focus:ring-blue-500" placeholder="Buscar [ENTER]">
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-900 border-b border-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-black uppercase tracking-widest text-gray-500">N°</th>
                                <th class="px-6 py-3 text-[10px] font-black uppercase tracking-widest text-gray-500">Fecha</th>
                                <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-widest text-gray-500">Estado</th>
                                <th class="px-6 py-3 text-[10px] font-black uppercase tracking-widest text-gray-500">Tipo</th>
                                <th class="px-6 py-3 text-[10px] font-black uppercase tracking-widest text-gray-500">Cliente</th>
                                <th class="px-6 py-3 text-right text-[10px] font-black uppercase tracking-widest text-gray-500">Importe</th>
                                <th class="px-6 py-3 text-right text-[10px] font-black uppercase tracking-widest text-gray-500">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $quotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-gray-800 rounded-lg text-gray-400 group-hover:text-blue-500 transition-colors">
                                            <?php if($quote->status === 'draft'): ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                            <?php else: ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            <?php endif; ?>
                                        </div>
                                        <span class="text-[11px] font-black text-white"><?php echo e($quote->id); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-[11px] font-bold text-gray-500">
                                    <?php echo e($quote->created_at->format('d/m/Y')); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center">
                                        <?php if($quote->status === 'draft'): ?>
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                Borrador
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-gray-300 uppercase tracking-widest">
                                                Generado
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                        $category = 'Cliente';
                                        if (is_array($quote->sections)) {
                                            foreach($quote->sections as $section) {
                                                if (isset($section['items']) && is_array($section['items'])) {
                                                    foreach($section['items'] as $item) {
                                                        if(($item['type'] ?? '') === 'service' && !empty($item['category'])) {
                                                            $category = $item['category'];
                                                            break 2;
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    ?>
                                    <span class="text-[11px] font-bold text-gray-500 uppercase tracking-widest"><?php echo e($category); ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-[11px] font-black text-gray-300 uppercase tracking-widest"><?php echo e($quote->client->name); ?> (<?php echo e($quote->client->curp ?? 'S/C'); ?>)</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-lg font-black text-blue-500 font-mono">$<?php echo e(number_format($quote->total, 2)); ?></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <?php if($quote->status === 'draft'): ?>
                                            <button @click="editQuote(<?php echo e(json_encode($quote->load(['client', 'equipment.brand', 'equipment.deviceModel']))); ?>)" class="p-2 bg-gray-800 text-gray-400 rounded-lg hover:text-white hover:bg-gray-700 transition-all active:scale-95" title="Editar Borrador">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                            </button>
                                        <?php else: ?>
                                            <button @click="viewQuote(<?php echo e(json_encode($quote->load(['client', 'equipment.brand', 'equipment.deviceModel']))); ?>)" class="p-2 bg-gray-800 text-gray-400 rounded-lg hover:text-white hover:bg-gray-700 transition-all active:scale-95" title="Ver Detalle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </button>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('quotes.pdf', $quote)); ?>" target="_blank" class="p-2 bg-gray-800 text-gray-400 rounded-lg hover:text-blue-500 hover:bg-gray-700 transition-all active:scale-95" title="Imprimir">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                        </a>
                                        <!-- Dropdown de Acciones -->
                                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                            <button @click="open = !open" class="p-2 bg-gray-800 text-gray-400 rounded-lg hover:text-white hover:bg-gray-700 transition-all active:scale-95">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                                            </button>
                                            
                                            <div x-show="open" 
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="transform opacity-0 scale-95"
                                                 x-transition:enter-end="transform opacity-100 scale-100"
                                                 x-cloak
                                                 class="absolute right-0 mt-2 w-48 bg-[#1e293b] border border-gray-700 rounded-xl shadow-2xl z-50 overflow-hidden">
                                                <div class="py-1">

                                                    <button @click="location.href='<?php echo e(route('work_orders.index')); ?>?quote_id=<?php echo e($quote->id); ?>'" class="flex items-center w-full px-4 py-3 text-[10px] font-black uppercase tracking-widest text-gray-300 hover:bg-gray-700/50 hover:text-white transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                                        Crear Orden
                                                    </button>
                                                    <div class="border-t border-gray-700/50"></div>
                                                    <button @click="deleteQuote(<?php echo e($quote->id); ?>)" class="flex items-center w-full px-4 py-3 text-[10px] font-black uppercase tracking-widest text-red-400 hover:bg-red-500/10 hover:text-red-500 transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                        Eliminar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        <p class="text-xl font-bold uppercase tracking-widest">No hay cotizaciones registradas</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- VISTA DETALLE (VER COTIZACIÓN) -->
            <div x-show="isViewing" x-cloak class="space-y-6 animate-fade-in">
                <!-- Header del Detalle -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-900/50 p-6 rounded-[2rem] border border-gray-800/50">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-600/20 text-blue-500 rounded-2xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white" x-text="'Cotización #' + viewingQuote?.quote_number"></h2>
                            <p class="text-xs text-gray-500 font-medium" x-text="'Generada el ' + (viewingQuote ? new Date(viewingQuote.created_at).toLocaleDateString() : '')"></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="px-4 py-2 bg-gray-800 text-gray-300 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-700 transition-all flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            Correo
                        </button>
                        <div class="px-4 py-2 bg-gray-800 text-gray-500 rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            Vistas: 0
                        </div>
                        <button @click="window.location.reload()" class="p-2 bg-gray-800 text-gray-400 rounded-xl hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        </button>
                    </div>
                </div>

                <!-- Cards Info Principal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Card Cliente -->
                    <div class="bg-gray-900/50 p-8 rounded-[2rem] border border-gray-800/50 flex items-center gap-6">
                        <div class="w-24 h-24 bg-gray-800 rounded-2xl flex items-center justify-center text-gray-500 overflow-hidden">
                             <template x-if="viewingQuote?.client?.photo">
                                <img :src="'/storage/' + viewingQuote.client.photo" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!viewingQuote?.client?.photo">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </template>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 bg-gray-700 text-[8px] font-black text-gray-400 uppercase rounded tracking-widest" x-text="viewingQuote?.client?.type || 'Persona'"></span>
                                <span class="text-[9px] font-bold text-blue-500 uppercase tracking-widest" x-text="viewingQuote?.client?.curp"></span>
                            </div>
                            <h3 class="text-xl font-bold text-white" x-text="viewingQuote?.client?.full_name || viewingQuote?.client?.name"></h3>
                            <div class="space-y-1">
                                <p class="text-[11px] text-gray-500 font-medium flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    <span x-text="viewingQuote?.client?.email"></span>
                                </p>
                                <p class="text-[11px] text-gray-500 font-medium flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    <span x-text="viewingQuote?.client?.phone"></span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Equipo -->
                    <div class="bg-gray-900/50 p-8 rounded-[2rem] border border-gray-800/50 flex items-center gap-6">
                        <div class="w-24 h-24 bg-gray-800 rounded-2xl flex items-center justify-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 bg-gray-700 text-[8px] font-black text-gray-400 uppercase rounded tracking-widest">CELULAR</span>
                            </div>
                            <h3 class="text-xl font-bold text-white" x-text="(viewingQuote?.equipment?.brand?.name || '') + ' ' + (viewingQuote?.equipment?.device_model?.name || '')"></h3>
                            <p class="text-[11px] text-gray-500 font-black uppercase tracking-widest flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" /></svg>
                                <span x-text="viewingQuote?.equipment?.device_type?.name || 'Genérico'"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Items -->
                <div class="bg-gray-900/50 rounded-[2.5rem] border border-gray-800/50 overflow-hidden shadow-2xl">
                    <div class="px-8 py-6 border-b border-gray-800/50 flex justify-between items-center">
                        <h3 class="text-sm font-black text-white uppercase tracking-[0.3em]">Cotización</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-800/30">
                                    <th class="px-8 py-5 text-left text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">Tipo</th>
                                    <th class="px-8 py-5 text-left text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">Descripción</th>
                                    <th class="px-8 py-5 text-center text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">Cantidad</th>
                                    <th class="px-8 py-5 text-right text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">P.Unitario</th>
                                    <th class="px-8 py-5 text-center text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">Descuento (%)</th>
                                    <th class="px-8 py-5 text-center text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">IVA (%)</th>
                                    <th class="px-8 py-5 text-right text-[9px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800/50">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800/30">
                                <template x-if="viewingQuote?.sections">
                                    <template x-for="section in viewingQuote.sections">
                                        <template x-for="item in section.items">
                                            <tr class="hover:bg-gray-800/20 transition-colors group">
                                                <td class="px-8 py-5">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-500 group-hover:bg-blue-600/10 group-hover:text-blue-500 transition-all">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                                        </div>
                                                        <span class="text-[11px] font-bold text-gray-400 capitalize" x-text="item.type === 'service' ? 'Servicio' : (item.type === 'product' ? 'Producto' : 'Adicional')"></span>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-5">
                                                    <div>
                                                        <p class="text-[11px] font-black text-white uppercase tracking-wider" x-text="item.desc"></p>
                                                        <p class="text-[9px] text-gray-500 font-medium mt-1" x-text="item.full_desc || '-'"></p>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-5 text-center">
                                                    <span class="text-[11px] font-black text-white" x-text="item.qty"></span>
                                                </td>
                                                <td class="px-8 py-5 text-right">
                                                    <span class="text-[11px] font-black text-white" x-text="'$ ' + parseFloat(item.price).toFixed(2)"></span>
                                                </td>
                                                <td class="px-8 py-5 text-center">
                                                    <span class="text-[11px] font-black text-gray-500" x-text="(item.discount || 0) + '.00%'"></span>
                                                </td>
                                                <td class="px-8 py-5 text-center">
                                                    <span class="text-[11px] font-black text-gray-500" x-text="(item.iva || 0) + '.00%'"></span>
                                                </td>
                                                <td class="px-8 py-5 text-right">
                                                    <span class="text-sm font-black text-blue-400" x-text="'$ ' + (item.price * item.qty).toFixed(2)"></span>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-800/30">
                                    <td colspan="7" class="px-8 py-6 text-right">
                                        <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest mr-4">Total</span>
                                        <span class="text-2xl font-black text-white" x-text="'$ ' + parseFloat(viewingQuote?.total || 0).toFixed(2)"></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Footer del Detalle (Plazos y Notas) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-800/50">
                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Tiempo de validez</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-xl font-black text-white" x-text="viewingQuote?.validity_days || '0'"></span>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Días</span>
                        </div>
                    </div>
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-800/50">
                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Tiempo de entrega</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-xl font-black text-white" x-text="viewingQuote?.delivery_days || '0'"></span>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Días</span>
                        </div>
                    </div>
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-800/50 lg:col-span-2">
                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Forma de pago</p>
                        <p class="text-sm font-bold text-white uppercase" x-text="viewingQuote?.payment_method || 'EFECTIVO'"></p>
                    </div>
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-800/50 lg:col-span-4">
                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Notas</p>
                        <p class="text-xs font-medium text-gray-400" x-text="viewingQuote?.notes || 'Sin notas adicionales'"></p>
                    </div>
                </div>
            </div>

            <!-- VISTA CREACIÓN (BUILDER) - RESTAURANDO DISEÑO ORIGINAL CON COLORES OSCUROS -->
            <div x-show="isCreating" x-cloak class="space-y-6 animate-fade-in">
                
                <!-- Card Cliente y Equipo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-stretch w-full">
                    <!-- Creando Cotización -->
                    <div class="bg-gray-900/50 p-10 rounded-[2.5rem] shadow-2xl border border-gray-800/50 space-y-8 flex flex-col justify-between">
                        <h4 class="text-lg font-bold text-white/90">
                            <span x-text="quote_id ? 'Cotización #' + quote_number : 'Creando Cotización'"></span>
                            <span x-show="quote_status === 'draft'" class="text-red-500 ml-2 text-sm">(Borrador)</span>
                        </h4>
                        <div class="flex flex-col md:flex-row gap-0">
                            <!-- Selector Tipo -->
                            <div class="md:w-[40%]">
                                <select class="w-full bg-[#1e293b] border border-gray-700/50 rounded-l-2xl rounded-r-none text-[11px] font-black text-gray-400 h-14 px-6 focus:ring-0 outline-none transition-all appearance-none cursor-pointer">
                                    <option>Cotizar a cliente</option>
                                </select>
                            </div>

                            <!-- Buscador Estilo Referencia -->
                            <div class="flex-1 flex items-center">
                                <div class="h-14 w-14 flex items-center justify-center bg-[#1e293b] border-y border-gray-700/50 text-gray-500">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                                <div class="relative flex-1">
                                    <input 
                                        type="text" 
                                        x-model="clientSearch" 
                                        @input.debounce.300ms="searchClients" 
                                        class="w-full bg-[#1e293b] border-y border-gray-700/50 border-x-0 text-xs text-white px-4 h-14 focus:ring-0 outline-none transition-all placeholder-gray-600 font-medium" 
                                        placeholder="Buscar por nombre o CURP" 
                                        autocomplete="off"
                                    >
                                    <!-- Resultados -->
                                    <div x-show="clientResults.length > 0" class="absolute z-50 w-full mt-2 bg-[#1e293b] border border-gray-700 rounded-2xl shadow-2xl max-h-60 overflow-y-auto overflow-hidden">
                                        <template x-for="client in clientResults" :key="client.id">
                                            <div @click="selectClient(client)" class="px-6 py-4 hover:bg-blue-600/10 cursor-pointer border-b border-gray-700 last:border-0 transition-colors">
                                                <div class="text-sm font-bold text-white" x-text="client.full_name"></div>
                                                <div class="text-[10px] text-gray-500 uppercase tracking-widest font-black mt-0.5" x-text="'CURP: ' + (client.curp || 'N/A')"></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <button @click="showClientModal = true" class="h-14 px-4 bg-blue-600 text-white rounded-r-2xl hover:bg-blue-500 transition-all shadow-xl shadow-blue-900/30 active:scale-95 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                </button>
                            </div>
                        </div>

                        <template x-if="selectedClient">
                            <div class="flex items-center gap-3 bg-blue-900/20 p-3 rounded-2xl border border-blue-800/30 animate-fade-in max-w-fit">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-xl flex items-center justify-center font-black text-[10px] shadow-lg" x-text="selectedClient.full_name.charAt(0)"></div>
                                <div>
                                    <p class="text-[10px] font-black text-white uppercase tracking-widest" x-text="selectedClient.full_name"></p>
                                    <p class="text-[8px] text-gray-500 font-bold uppercase tracking-widest mt-0.5" x-text="selectedClient.curp"></p>
                                </div>
                                <button @click="selectedClient = null; clientSearch = ''" class="ml-2 p-1.5 bg-gray-800/50 rounded-lg text-gray-500 hover:text-red-500 transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Equipo -->
                    <div class="bg-gray-900/50 p-10 rounded-[2.5rem] shadow-2xl border border-gray-800/50 space-y-8 flex flex-col justify-between">
                        <h4 class="text-lg font-bold text-white/90">Equipo</h4>
                        <div class="flex items-center">
                            <div class="h-14 w-14 flex items-center justify-center bg-[#1e293b] border border-gray-700/50 border-r-0 rounded-l-2xl text-gray-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" /></svg>
                            </div>
                            <div class="relative flex-1">
                                <input 
                                    type="text" 
                                    x-model="equipmentSearch" 
                                    @input.debounce.300ms="searchEquipment" 
                                    class="w-full bg-[#1e293b] border border-gray-700/50 rounded-r-none text-xs text-white px-4 h-14 focus:ring-0 outline-none transition-all placeholder-gray-600 font-medium" 
                                    placeholder="Buscar por serie/imei" 
                                    autocomplete="off"
                                >
                                <!-- Resultados Búsqueda Equipo -->
                                <div x-show="equipmentResults.length > 0" class="absolute z-50 w-full mt-2 bg-[#1e293b] border border-gray-700 rounded-2xl shadow-2xl max-h-60 overflow-y-auto overflow-hidden">
                                    <template x-for="e in equipmentResults" :key="e.id">
                                        <div @click="selectEquipment(e)" class="px-6 py-4 hover:bg-blue-600/10 cursor-pointer border-b border-gray-700 last:border-0 transition-colors">
                                            <div class="text-sm font-bold text-white" x-text="e.full_name"></div>
                                            <div class="text-[10px] text-gray-500 uppercase tracking-widest font-black mt-0.5" x-text="'Cliente: ' + e.client_name"></div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <button @click="showEquipmentModal = true" class="h-14 px-4 bg-blue-600 text-white rounded-r-2xl hover:bg-blue-500 transition-all shadow-xl shadow-blue-900/30 active:scale-95 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                            </button>
                        </div>

                        <template x-if="selectedEquipment">
                            <div class="flex items-center gap-3 bg-purple-900/20 p-3 rounded-2xl border border-purple-800/30 animate-fade-in max-w-fit">
                                <div class="w-8 h-8 bg-purple-600 text-white rounded-xl flex items-center justify-center shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" /></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-white uppercase tracking-widest" x-text="selectedEquipment.full_name"></p>
                                    <p class="text-[8px] text-gray-500 font-bold uppercase tracking-widest mt-0.5" x-text="'ID: ' + (selectedEquipment.identifier || 'N/A')"></p>
                                </div>
                                <button @click="selectedEquipment = null; equipmentSearch = ''" class="ml-2 p-1.5 bg-gray-800/50 rounded-lg text-gray-500 hover:text-red-500 transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Secciones -->
                <div class="space-y-6">
                    <template x-for="(section, sIndex) in sections" :key="section.id">
                        <div class="bg-gray-900 rounded-xl shadow-sm border border-gray-800 overflow-hidden">
                            <div class="px-8 py-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-800/20 border-b border-gray-800/50">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center gap-4 group/title">
                                        <div class="p-2 bg-gray-800 rounded-lg text-gray-500 group-focus-within/title:text-blue-500 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </div>
                                        <input type="text" x-model="section.name" class="bg-transparent font-black text-white border-none focus:ring-0 p-0 text-sm uppercase tracking-[0.2em] placeholder:text-gray-700" placeholder="Nombre de Sección">
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <button @click="addItem(sIndex, 'product')" class="flex items-center gap-1.5 px-4 py-2 bg-gray-800/50 text-gray-400 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all border border-gray-700/30">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg> Producto
                                    </button>
                                    <button @click="addItem(sIndex, 'service')" class="flex items-center gap-1.5 px-4 py-2 bg-gray-800/50 text-gray-400 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-purple-600 hover:text-white transition-all border border-gray-700/30">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg> Servicio
                                    </button>
                                    <button @click="addItem(sIndex, 'additional')" class="flex items-center gap-1.5 px-4 py-2 bg-gray-800/50 text-gray-400 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-amber-600 hover:text-white transition-all border border-gray-700/30">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg> Adicional
                                    </button>
                                </div>
                            </div>

                            <!-- Empty Items State -->
                            <div x-show="section.items.length === 0" class="p-12 text-center flex flex-col items-center justify-center gap-2 border-t border-gray-800">
                                <svg class="h-12 w-12 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                <p class="text-sm text-gray-500 uppercase font-bold tracking-widest">Sin conceptos agregados</p>
                            </div>

                            <!-- Table Items -->
                            <div x-show="section.items.length > 0" class="overflow-x-auto border-t border-gray-800">
                                <table class="w-full text-sm text-left">
                                    <thead class="bg-gray-900 text-xs font-bold text-gray-500 uppercase tracking-widest border-b border-gray-800">
                                        <tr>
                                            <th class="px-4 py-4">Tipo</th>
                                            <th class="px-4 py-4">Descripción</th>
                                            <th class="px-4 py-4 w-20 text-center">Cant.</th>
                                            <th class="px-4 py-4 text-right">P.Unitario</th>
                                            <th class="px-4 py-4 text-center">Desc. (%)</th>
                                            <th class="px-4 py-4 text-center">IVA (%)</th>
                                            <th class="px-4 py-4 text-right">Total</th>
                                            <th class="px-4 py-4 w-16 text-center"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-800">
                                        <template x-for="(item, iIndex) in section.items" :key="iIndex">
                                            <tr class="hover:bg-gray-800/30 transition-colors">
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <div class="p-1.5 rounded-lg bg-gray-800 border border-gray-700">
                                                            <svg x-show="item.type === 'product'" class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                                            <svg x-show="item.type === 'service'" class="h-4 w-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                            <svg x-show="item.type === 'additional'" class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                        </div>
                                                        <span class="text-[10px] font-black uppercase text-gray-500" x-text="item.type === 'product' ? 'Producto' : (item.type === 'service' ? 'Servicio' : 'Adicional')"></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="text" x-model="item.desc" class="w-full bg-transparent border-none p-0 text-[11px] text-white font-bold focus:ring-0" placeholder="...">
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="number" x-model.number="item.qty" class="w-full bg-gray-800 border-gray-700 rounded p-1.5 text-center text-sm text-white font-bold focus:ring-blue-500">
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <div class="flex items-center justify-end gap-1">
                                                        <span class="text-gray-500 font-bold text-xs">$</span>
                                                        <input type="number" x-model.number="item.price" class="w-20 bg-transparent border-none p-0 text-left text-sm text-white font-bold focus:ring-0">
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center justify-center gap-1">
                                                        <input type="number" x-model.number="item.discount" class="w-16 bg-gray-800 border-gray-700 rounded p-1.5 text-center text-sm text-white font-bold focus:ring-blue-500">
                                                        <span class="text-[10px] text-gray-500 font-bold">%</span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center justify-center gap-1 text-gray-400 font-bold text-xs">
                                                        <input type="number" x-model.number="item.iva" class="w-16 bg-transparent border-none p-0 text-center text-sm text-gray-400 font-bold focus:ring-0">
                                                        <span>%</span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 text-right font-black text-blue-500" x-text="formatMoney(calculateItemTotal(item))"></td>
                                                <td class="px-4 py-3 text-center">
                                                    <div class="flex items-center justify-center gap-2">
                                                        <button @click="openEditModal(sIndex, iIndex)" class="p-2 text-gray-600 hover:text-blue-500 transition-colors bg-gray-800/50 rounded-lg border border-gray-700/30">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                        </button>
                                                        <button @click="removeItem(sIndex, iIndex)" class="p-2 text-gray-600 hover:text-red-500 transition-colors bg-gray-800/50 rounded-lg border border-gray-700/30">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-6 py-4 bg-gray-900 flex justify-end items-center gap-2 border-t border-gray-800">
                                <span class="text-blue-500 font-black px-4 py-2 rounded-lg text-sm bg-blue-500/10 border border-blue-500/20">Subtotal Sección: <span x-text="formatMoney(calculateSectionSubtotal(sIndex))"></span></span>
                            </div>
                        </div>
                    </template>

                    <!-- Crear Sección -->
                    <div class="flex justify-center pt-4">
                        <button @click="addSection()" class="px-8 py-3 bg-gray-800 text-gray-400 rounded-xl font-bold hover:bg-gray-700 hover:text-white transition-all flex items-center gap-3 border border-gray-700/50 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                            Añadir Nueva Sección
                        </button>
                    </div>
                </div>

                <!-- Footer del Builder (Tiempos, Notas y Acciones) -->
                <div class="bg-gray-900 p-8 rounded-xl shadow-sm border border-gray-800 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Tiempos -->
                        <div class="flex flex-wrap gap-8">
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-500 uppercase tracking-widest">Tiempo de validez</label>
                                <div class="flex">
                                    <input type="number" x-model.number="terms.validity" class="w-20 bg-gray-800 border-gray-700 rounded-l-xl p-3 text-sm text-center text-white font-bold">
                                    <span class="bg-blue-600 text-white px-4 py-3 rounded-r-xl text-xs font-black uppercase flex items-center shadow-lg">Días</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-500 uppercase tracking-widest">Tiempo de entrega</label>
                                <div class="flex">
                                    <input type="number" x-model.number="terms.delivery" class="w-20 bg-gray-800 border-gray-700 rounded-l-xl p-3 text-sm text-center text-white font-bold">
                                    <span class="bg-blue-600 text-white px-4 py-3 rounded-r-xl text-xs font-black uppercase flex items-center shadow-lg">Días</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="text-xs font-black text-gray-500 uppercase tracking-widest ml-1">Forma de pago</label>
                            <textarea x-model="terms.payment" class="w-full bg-gray-800 border-gray-700 rounded-2xl text-sm p-5 h-28 focus:ring-blue-500 text-white font-bold resize-none shadow-inner" placeholder="Escriba los términos de pago..."></textarea>
                        </div>
                        <div class="space-y-3">
                            <label class="text-xs font-black text-gray-500 uppercase tracking-widest ml-1">Notas Internas / Observaciones</label>
                            <textarea x-model="terms.notes" class="w-full bg-gray-800 border-gray-700 rounded-2xl text-sm p-5 h-28 focus:ring-blue-500 text-white font-bold resize-none shadow-inner" placeholder="Notas que no aparecen en la impresión..."></textarea>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="flex flex-col sm:flex-row justify-end items-center gap-4 pt-8 border-t border-gray-800">
                        <div class="mr-auto">
                            <p class="text-xs font-black text-gray-500 uppercase tracking-widest">Total Cotizado</p>
                            <p class="text-3xl font-black text-blue-500" x-text="formatMoney(calculateTotal())"></p>
                        </div>
                        <button @click="isCreating = false" class="w-full sm:w-auto px-8 py-3 bg-gray-800 text-gray-500 rounded-xl font-black uppercase text-[10px] tracking-widest hover:text-white hover:bg-gray-700 transition-all active:scale-95 border border-gray-700/50">Cancelar</button>
                        <button @click="saveDraft()" class="w-full sm:w-auto px-8 py-3 bg-gray-800 text-blue-500 rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-blue-600 hover:text-white transition-all border border-gray-700/50 shadow-lg active:scale-95 flex items-center justify-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                            Guardar Borrador
                        </button>
                        <button @click="saveQuote()" class="w-full sm:w-auto px-10 py-3 bg-blue-600 text-white rounded-xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/40 active:scale-95 flex items-center justify-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 13l4 4L19 7" /></svg>
                            Guardar Cotización
                        </button>
                    </div>
                </div>

            </div>

            <!-- MODAL: CREANDO EQUIPO (DISEÑO COMPACTO PREMIUM) -->
            <div x-show="showEquipmentModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/90 backdrop-blur-sm" @click="showEquipmentModal = false"></div>
                <div x-show="showEquipmentModal" x-transition class="relative w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden border border-gray-700/30" style="background-color: #0f172a !important;">
                    <!-- Header -->
                    <div class="px-8 py-4 border-b border-gray-800 flex justify-between items-center" style="background-color: #0f172a !important;">
                        <h3 class="text-[11px] font-black text-white uppercase tracking-[0.2em]">Creando Equipo</h3>
                        <button @click="showEquipmentModal = false" class="text-gray-500 hover:text-white transition-colors bg-gray-800/30 p-1.5 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="p-8 space-y-6" style="background-color: #0f172a !important;">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                            <!-- Marca -->
                            <div class="space-y-2 relative" @click.away="showBrandDropdown = false">
                                <label class="text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">Marca *</label>
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <input 
                                            type="text" 
                                            x-model="brandSearch" 
                                            @focus="showBrandDropdown = true"
                                            @input="showBrandDropdown = true"
                                            placeholder="Buscar Marca..."
                                            class="w-full bg-[#1e293b] border border-gray-700/30 rounded-xl text-white text-xs h-11 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold" 
                                            style="background-color: #1e293b !important;"
                                        >
                                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                        </div>
                                        
                                        <!-- Dropdown -->
                                        <div x-show="showBrandDropdown" x-transition class="absolute z-[100] left-0 right-0 mt-2 bg-[#1e293b] border border-gray-700/50 rounded-xl shadow-2xl overflow-hidden max-h-64 overflow-y-auto custom-scrollbar">
                                            <template x-for="brand in filteredBrands" :key="brand.id">
                                                <button @click="selectBrand(brand)" class="w-full text-left px-4 py-3 text-xs text-white hover:bg-blue-600/20 transition-all border-b border-gray-700/30 font-medium" x-text="brand.name"></button>
                                            </template>
                                            <div x-show="brandSearch && !brandsList.some(b => b.name.toLowerCase() === brandSearch.toLowerCase())" class="p-2">
                                                <button @click="quickCreateBrand()" class="w-full py-3 bg-blue-600 text-white rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-blue-500 transition-all flex items-center justify-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                                    Crear <span x-text="brandSearch" class="truncate max-w-[100px]"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="fetchBrands()" class="w-11 h-11 bg-blue-600/10 text-blue-500 rounded-xl flex items-center justify-center hover:bg-blue-600/20 transition-all border border-blue-500/20 active:scale-95"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg></button>
                                </div>
                            </div>

                            <!-- Modelo -->
                            <div class="space-y-2 relative" @click.away="showModelDropdown = false">
                                <label class="text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">Modelo *</label>
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <input 
                                            type="text" 
                                            x-model="modelSearch" 
                                            @focus="showModelDropdown = true"
                                            @input="showModelDropdown = true"
                                            placeholder="Buscar Modelo..."
                                            :disabled="!equipmentForm.brand_id"
                                            class="w-full bg-[#1e293b] border border-gray-700/30 rounded-xl text-white text-xs h-11 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold disabled:opacity-30 disabled:cursor-not-allowed" 
                                            style="background-color: #1e293b !important;"
                                        >
                                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                        </div>

                                        <!-- Dropdown -->
                                        <div x-show="showModelDropdown" x-transition class="absolute z-[90] left-0 right-0 mt-2 bg-[#1e293b] border border-gray-700/50 rounded-xl shadow-2xl overflow-hidden max-h-64 overflow-y-auto custom-scrollbar">
                                            <template x-for="model in filteredModels" :key="model.id">
                                                <button @click="selectModel(model)" class="w-full text-left px-4 py-3 text-xs text-white hover:bg-blue-600/20 transition-all border-b border-gray-700/30 font-medium" x-text="model.name"></button>
                                            </template>
                                            <div x-show="modelSearch && !availableModels.some(m => m.name.toLowerCase() === modelSearch.toLowerCase()) && equipmentForm.brand_id" class="p-2">
                                                <button @click="quickCreateModel()" class="w-full py-3 bg-blue-600 text-white rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-blue-500 transition-all flex items-center justify-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                                    Crear <span x-text="modelSearch" class="truncate max-w-[100px]"></span>
                                                </button>
                                            </div>
                                            <div x-show="modelSearch && !availableModels.some(m => m.name.toLowerCase() === modelSearch.toLowerCase()) && !equipmentForm.brand_id" class="p-4 text-center text-[10px] text-gray-500 italic">
                                                Seleccione una marca primero para crear el modelo.
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="if(equipmentForm.brand_id) fetchModels(equipmentForm.brand_id)" class="w-11 h-11 bg-blue-600/10 text-blue-500 rounded-xl flex items-center justify-center hover:bg-blue-600/20 transition-all border border-blue-500/20 active:scale-95"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg></button>
                                </div>
                            </div>

                            <!-- Tipo -->
                            <div class="space-y-2 relative" @click.away="showTypeDropdown = false">
                                <label class="text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">Tipo *</label>
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <input 
                                            type="text" 
                                            x-model="typeSearch" 
                                            @focus="showTypeDropdown = true"
                                            @input="showTypeDropdown = true"
                                            placeholder="Buscar Tipo..."
                                            class="w-full bg-[#1e293b] border border-gray-700/30 rounded-xl text-white text-xs h-11 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold" 
                                            style="background-color: #1e293b !important;"
                                        >
                                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                        </div>

                                        <!-- Dropdown -->
                                        <div x-show="showTypeDropdown" x-transition class="absolute z-[80] left-0 right-0 mt-2 bg-[#1e293b] border border-gray-700/50 rounded-xl shadow-2xl overflow-hidden max-h-64 overflow-y-auto custom-scrollbar">
                                            <template x-for="type in filteredTypes" :key="type.id">
                                                <button @click="selectType(type)" class="w-full text-left px-4 py-3 text-xs text-white hover:bg-blue-600/20 transition-all border-b border-gray-700/30 font-medium" x-text="type.name"></button>
                                            </template>
                                            <div x-show="typeSearch && !deviceTypesList.some(t => t.name.toLowerCase() === typeSearch.toLowerCase())" class="p-2">
                                                <button @click="quickCreateType()" class="w-full py-3 bg-blue-600 text-white rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-blue-500 transition-all flex items-center justify-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                                    Crear <span x-text="typeSearch" class="truncate max-w-[100px]"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" @click="fetchDeviceTypes()" class="w-11 h-11 bg-blue-600/10 text-blue-500 rounded-xl flex items-center justify-center hover:bg-blue-600/20 transition-all border border-blue-500/20 active:scale-95"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg></button>
                                </div>
                            </div>

                            <!-- Serie/IMEI (Toggle) -->
                            <div class="space-y-2">
                                <label class="text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">¿Tiene Serie/IMEI?</label>
                                <div class="flex items-center h-11 px-3 bg-[#1e293b]/50 rounded-xl border border-gray-700/20">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" x-model="equipmentForm.hasSerial">
                                        <div class="w-9 h-5 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500 shadow-lg transition-all"></div>
                                        <span class="ml-3 text-[10px] font-bold uppercase transition-all" :class="equipmentForm.hasSerial ? 'text-green-400' : 'text-gray-500'" x-text="equipmentForm.hasSerial ? 'Activo' : 'Inactivo'"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Identificador -->
                        <div class="space-y-2">
                            <label class="text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">Identificador / Serie *</label>
                            <input type="text" x-model="equipmentForm.serial_number" class="w-full bg-[#1e293b] border border-gray-700/30 rounded-xl text-white text-xs h-11 px-5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold shadow-sm" placeholder="Ej: SN12345678" style="background-color: #1e293b !important;">
                        </div>

                        <!-- Observaciones -->
                        <div class="space-y-2">
                            <label class="text-[9px] font-black text-gray-500 uppercase tracking-widest ml-1">Observaciones</label>
                            <textarea x-model="equipmentForm.observations" rows="3" class="w-full bg-[#1e293b] border border-gray-700/30 rounded-xl text-white text-xs p-5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold resize-none shadow-sm" style="background-color: #1e293b !important;"></textarea>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-8 py-5 border-t border-gray-800 flex justify-end gap-4" style="background-color: #0f172a !important;">
                        <button @click="showEquipmentModal = false" class="px-6 py-2.5 bg-gray-800/50 text-gray-400 font-black text-[9px] uppercase tracking-widest rounded-xl hover:text-white transition-all border border-gray-700/30">Cancelar</button>
                        <button @click="saveQuickEquipment()" :disabled="savingEquipment" class="px-10 py-2.5 bg-blue-600 text-white font-black text-[9px] uppercase tracking-widest rounded-xl hover:bg-blue-500 transition-all shadow-xl shadow-blue-900/30 disabled:opacity-50 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Guardar
                        </button>
                    </div>
                </div>
            </div>

            <!-- MODAL: BUSCAR PRODUCTO (DISEÑO PREMIUM DARK - ESTRUCTURA BLANCA) -->
            <div x-show="showProductModal" x-cloak class="fixed inset-0 z-[110] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/90 backdrop-blur-sm" @click="showProductModal = false"></div>
                <div x-show="showProductModal" x-transition class="relative w-full max-w-4xl bg-[#111827] rounded-2xl shadow-2xl overflow-hidden border border-gray-800">
                    <!-- Header -->
                    <div class="px-8 py-4 border-b border-gray-800 flex justify-between items-center bg-[#111827]">
                        <div class="flex items-center gap-4 flex-1">
                            <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest">Productos</h3>
                            <div class="relative flex-1 max-w-md">
                                <input 
                                    type="text" 
                                    x-model="productSearch" 
                                    @input.debounce.300ms="searchProducts()"
                                    @keyup.enter="searchProducts()"
                                    placeholder="Escriba nombre, código o barra..."
                                    class="w-full bg-gray-800 border border-gray-700 rounded-lg text-sm text-white h-10 pl-4 pr-10 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all" 
                                >
                                <button @click="searchProducts()" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-blue-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </button>
                            </div>
                            <button @click="searchProducts()" class="p-2 bg-gray-100/10 hover:bg-blue-100/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:rotate-180 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            </button>
                        </div>
                        <button @click="showProductModal = false" class="ml-4 text-gray-400 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="max-h-[60vh] overflow-y-auto bg-[#111827]">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#1e293b]/50 border-b border-gray-800 text-gray-500 font-bold uppercase tracking-widest">
                                <tr>
                                    <th class="px-6 py-4">Código de Barra</th>
                                    <th class="px-6 py-4">Código</th>
                                    <th class="px-6 py-4">Descripción</th>
                                    <th class="px-6 py-4">Precio</th>
                                    <th class="px-6 py-4">Stock</th>
                                    <th class="px-6 py-4 w-24">Cant.</th>
                                    <th class="px-6 py-4 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                <template x-for="product in productResults" :key="product.id">
                                    <tr class="hover:bg-blue-600/10 transition-colors">
                                        <td class="px-6 py-4 text-gray-400 font-medium" x-text="product.barcode || '-'"></td>
                                        <td class="px-6 py-4 text-gray-400 font-medium" x-text="product.sku"></td>
                                        <td class="px-6 py-4 text-white font-bold" x-text="product.name"></td>
                                        <td class="px-6 py-4 text-blue-400 font-black" x-text="formatMoney(product.selling_price)"></td>
                                        <td class="px-6 py-4 text-gray-500" x-text="product.stock"></td>
                                        <td class="px-6 py-4">
                                            <input type="number" x-model.number="product.temp_qty" class="w-16 bg-gray-800 border border-gray-700 rounded px-2 py-1 text-center font-bold text-white outline-none focus:border-blue-500" value="1">
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <button @click="addProductToSection(product)" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 border border-blue-500 rounded-lg text-[10px] font-black uppercase tracking-widest text-white hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/20">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                                Agregar
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="productResults.length === 0 && !searchingProducts">
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-600 italic">
                                        Realice una búsqueda para ver resultados...
                                    </td>
                                </tr>
                                <tr x-show="searchingProducts">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL: BUSCAR SERVICIO (DISEÑO PREMIUM DARK - ESTRUCTURA GESTIOO) -->
            <div x-show="showServiceModal" x-cloak class="fixed inset-0 z-[110] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/90 backdrop-blur-sm" @click="showServiceModal = false"></div>
                <div x-show="showServiceModal" x-transition class="relative w-full max-w-4xl bg-[#111827] rounded-2xl shadow-2xl overflow-hidden border border-gray-800">
                    <!-- Header -->
                    <div class="px-8 py-4 border-b border-gray-800 flex justify-between items-center bg-[#111827]">
                        <div class="flex items-center gap-4 flex-1">
                            <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest">Servicios</h3>
                            <div class="relative flex-1 max-w-md">
                                <input 
                                    type="text" 
                                    x-model="serviceSearch" 
                                    @input.debounce.300ms="searchServices()"
                                    @keyup.enter="searchServices()"
                                    placeholder="Buscar [ENTER]"
                                    class="w-full bg-gray-800 border border-gray-700 rounded-lg text-sm text-white h-10 pl-4 pr-10 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all" 
                                >
                                <button @click="searchServices()" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-blue-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </button>
                            </div>
                            <button @click="searchServices()" class="p-2 bg-gray-100/10 hover:bg-blue-100/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:rotate-180 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            </button>
                        </div>
                        <button @click="showServiceModal = false" class="ml-4 text-gray-400 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="max-h-[60vh] overflow-y-auto bg-[#111827]">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#1e293b]/50 border-b border-gray-800 text-gray-500 font-bold uppercase tracking-widest">
                                <tr>
                                    <th class="px-6 py-4">Categoría</th>
                                    <th class="px-6 py-4">Descripción</th>
                                    <th class="px-6 py-4">Precio</th>
                                    <th class="px-6 py-4 w-24 text-center">Cant.</th>
                                    <th class="px-6 py-4 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                <template x-for="service in serviceResults" :key="service.id">
                                    <tr class="hover:bg-purple-600/10 transition-colors">
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 bg-gray-800/50 text-white rounded-lg text-[9px] font-black uppercase tracking-widest border border-gray-700/30" x-text="service.category || 'Sin Categoría'"></span>
                                        </td>
                                        <td class="px-6 py-4 text-white font-bold" x-text="service.name"></td>
                                        <td class="px-6 py-4 text-blue-400 font-black" x-text="formatMoney(service.price)"></td>
                                        <td class="px-6 py-4">
                                            <input type="number" x-model.number="service.temp_qty" class="w-16 bg-gray-800 border border-gray-700 rounded px-2 py-1 text-center font-bold text-white outline-none focus:border-blue-500 mx-auto block" value="1">
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <button @click="addServiceToSection(service)" class="inline-flex items-center gap-1.5 px-4 py-2 bg-purple-600 border border-purple-500 rounded-lg text-[10px] font-black uppercase tracking-widest text-white hover:bg-purple-500 transition-all shadow-lg shadow-purple-900/20">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                                Agregar
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="serviceResults.length === 0 && !searchingServices">
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-600 italic">
                                        Realice una búsqueda para ver resultados...
                                    </td>
                                </tr>
                                <tr x-show="searchingServices">
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL: CREANDO ADICIONAL (DISEÑO PREMIUM DARK) -->
            <div x-show="showAdditionalModal" x-cloak class="fixed inset-0 z-[130] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showAdditionalModal = false"></div>
                <div x-show="showAdditionalModal" x-transition class="relative w-full max-w-xl bg-[#111827] rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-800">
                    <!-- Header -->
                    <div class="px-8 py-6 flex justify-between items-center border-b border-gray-800/50">
                        <h1 class="text-lg font-bold text-white tracking-tight">Creando Adicional</h1>
                        <button @click="showAdditionalModal = false" class="text-gray-500 hover:text-white transition-colors p-2 hover:bg-gray-800 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="px-8 py-8 space-y-10">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-10">
                            <!-- Tipo -->
                            <div class="relative">
                                <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Tipo</span>
                                <select x-model="additionalForm.type" class="w-full bg-transparent border border-gray-800 rounded-xl h-12 px-5 text-xs font-bold text-white outline-none focus:border-blue-500/50 transition-all appearance-none cursor-pointer">
                                    <option value="product" class="bg-[#111827] text-white">Producto</option>
                                    <option value="service" class="bg-[#111827] text-white">Servicio</option>
                                    <option value="additional" class="bg-[#111827] text-white">Adicional</option>
                                </select>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </div>
                            </div>

                            <!-- Descripción -->
                            <div class="relative">
                                <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-blue-500 uppercase tracking-[0.2em] z-[20]">Descripción <span class="text-red-500">*</span></span>
                                <input type="text" x-model="additionalForm.desc" class="w-full bg-transparent border-2 border-blue-500 rounded-xl h-12 px-5 text-xs font-bold text-white outline-none focus:ring-4 focus:ring-blue-500/10 transition-all" placeholder="...">
                            </div>

                            <!-- Neto S/IVA -->
                            <div class="relative">
                                <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Neto S/IVA</span>
                                <div class="relative">
                                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-xs">$</span>
                                    <input type="number" x-model.number="additionalForm.price" class="w-full bg-transparent border border-gray-800 rounded-xl h-12 pl-8 pr-5 text-xs font-bold text-white outline-none focus:border-blue-500/50 transition-all">
                                </div>
                            </div>

                            <!-- IVA -->
                            <div class="relative">
                                <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">IVA</span>
                                <select x-model.number="additionalForm.iva" class="w-full bg-transparent border border-gray-800 rounded-xl h-12 px-5 text-xs font-bold text-white outline-none focus:border-blue-500/50 transition-all appearance-none cursor-pointer">
                                    <option value="0" class="bg-[#111827] text-white">0.00%</option>
                                    <option value="8" class="bg-[#111827] text-white">8.00%</option>
                                    <option value="16" class="bg-[#111827] text-white">16.00%</option>
                                </select>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </div>
                            </div>

                            <!-- Importe C/IVA -->
                            <div class="relative md:col-span-1 md:col-start-2">
                                <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Importe C/IVA</span>
                                <div class="relative">
                                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-xs">$</span>
                                    <input type="number" x-model.number="additionalForm.total" class="w-full bg-[#1e293b]/20 border border-gray-800 rounded-xl h-12 pl-8 pr-5 text-xs font-black text-blue-400 outline-none focus:border-blue-500/50 transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 pt-4">
                            <button @click="showAdditionalModal = false" class="px-8 py-2.5 bg-gray-800/50 text-gray-400 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-700 hover:text-white transition-all border border-gray-700/30">
                                Cancelar
                            </button>
                            <button @click="addAdditionalToSection()" class="px-8 py-2.5 bg-blue-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/20 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- MODAL: EDITAR PRODUCTO / SERVICIO (DISEÑO FIDELIDAD ALFA) -->
            <div x-show="showEditModal" x-cloak class="fixed inset-0 z-[120] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showEditModal = false"></div>
                <div x-show="showEditModal" x-transition class="relative w-full max-w-xl bg-[#111827] rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-800">
                    <!-- Header -->
                    <div class="px-8 py-6 flex justify-between items-center border-b border-gray-800/50">
                        <h1 class="text-lg font-bold text-white tracking-tight">Editando Producto</h1>
                        <button @click="showEditModal = false" class="text-gray-500 hover:text-white transition-colors p-2 hover:bg-gray-800 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <template x-if="editingItem.item">
                        <div class="px-8 py-8 space-y-10">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-10">
                                <!-- Tipo -->
                                <div class="relative">
                                    <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Tipo</span>
                                    <div class="w-full bg-[#1e293b]/30 border border-gray-800 rounded-xl h-12 px-5 flex items-center text-[11px] text-gray-500 font-bold" x-text="editingItem.item.type === 'product' ? 'Producto' : (editingItem.item.type === 'service' ? 'Servicio' : 'Adicional')"></div>
                                </div>

                                <!-- Descripción -->
                                <div class="relative">
                                    <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-blue-500 uppercase tracking-[0.2em] z-[20]">Descripción <span class="text-red-500">*</span></span>
                                    <input type="text" x-model="editingItem.item.desc" class="w-full bg-transparent border-2 border-blue-500 rounded-xl h-12 px-5 text-xs font-bold text-white outline-none focus:ring-4 focus:ring-blue-500/10 transition-all">
                                </div>

                                <!-- Neto S/IVA -->
                                <div class="relative">
                                    <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Neto S/IVA</span>
                                    <div class="relative">
                                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-xs">$</span>
                                        <input type="number" x-model.number="editingItem.item.price" class="w-full bg-transparent border border-gray-800 rounded-xl h-12 pl-8 pr-5 text-xs font-bold text-white outline-none focus:border-blue-500/50 transition-all">
                                    </div>
                                </div>

                                <!-- IVA -->
                                <div class="relative">
                                    <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">IVA</span>
                                    <select x-model.number="editingItem.item.iva" class="w-full bg-transparent border border-gray-800 rounded-xl h-12 px-5 text-xs font-bold text-white outline-none focus:border-blue-500/50 transition-all appearance-none cursor-pointer">
                                        <option value="0" class="bg-[#111827] text-white">0.00%</option>
                                        <option value="8" class="bg-[#111827] text-white">8.00%</option>
                                        <option value="16" class="bg-[#111827] text-white">16.00%</option>
                                    </select>
                                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>

                                <!-- Importe C/IVA -->
                                <div class="relative md:col-span-1 md:col-start-2">
                                    <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Importe C/IVA</span>
                                    <div class="relative">
                                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-xs">$</span>
                                        <div class="w-full bg-[#1e293b]/20 border border-gray-800 rounded-xl h-12 pl-8 pr-5 flex items-center text-xs font-black text-blue-400" x-text="(editingItem.item.price * (1 + editingItem.item.iva / 100)).toFixed(2)"></div>
                                    </div>
                                <!-- Descripción Detallada (Solo para Servicios) -->
                                <div class="relative md:col-span-2" x-show="editingItem.item.type === 'service'">
                                    <span class="absolute -top-2 left-6 px-1.5 bg-[#111827] text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] z-[20]">Descripción Detallada (PDF)</span>
                                    <textarea x-model="editingItem.item.full_desc" rows="3" class="w-full bg-transparent border border-gray-800 rounded-xl px-5 py-3 text-xs font-bold text-white outline-none focus:border-blue-500/50 transition-all resize-none" placeholder="Esta descripción aparecerá en el PDF..."></textarea>
                                </div>
                                 <!-- Footer -->
                            <div class="flex justify-end gap-3 pt-4 md:col-span-2">
                                <button @click="showEditModal = false" class="px-6 py-2.5 bg-gray-800/50 text-gray-400 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-700 hover:text-white transition-all border border-gray-700/30">
                                    Cancelar
                                </button>
                                <button @click="saveEdit()" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/20 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                    Guardar
                                </button>
                            </div>
                        </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- MODAL: RÁPIDO REGISTRO DE CLIENTE -->
            <div x-show="showClientModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/95 backdrop-blur-sm" @click="showClientModal = false"></div>
                <div x-show="showClientModal" x-transition class="relative w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden border border-gray-700/50" style="background-color: #111827 !important;">
                    <!-- Header -->
                    <div class="px-8 py-6 border-b border-gray-700/30 flex justify-between items-center" style="background-color: #111827 !important;">
                        <h3 class="text-sm font-black text-white uppercase tracking-[0.3em]">Nuevo Cliente</h3>
                    </div>

                    <!-- Body -->
                    <div class="p-8 space-y-8" style="background-color: #111827 !important;">
                        <div class="flex flex-col md:flex-row gap-8">
                            <!-- Photo Section -->
                            <div class="flex flex-col items-center gap-4 flex-shrink-0">
                                <div class="w-32 h-32 bg-gray-800/30 rounded-2xl border-2 border-dashed border-gray-700/50 flex flex-col items-center justify-center cursor-pointer relative overflow-hidden group hover:border-blue-500/50 transition-colors" @click="$refs.clientPhoto.click()">
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoPreview">
                                        <div class="flex flex-col items-center text-gray-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="text-[10px] font-black uppercase tracking-widest">Foto</span>
                                        </div>
                                    </template>
                                </div>
                                <input type="file" x-ref="clientPhoto" @change="handlePhotoChange" class="hidden" accept="image/*">
                                <button type="button" @click="$refs.clientPhoto.click()" class="text-[10px] font-black text-blue-500 hover:text-blue-400 uppercase tracking-widest transition-colors">Subir Fotografía</button>
                            </div>

                            <!-- Fields Section -->
                            <div class="flex-1 space-y-8">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-y-10 gap-x-6">
                                    <div class="relative group">
                                        <label class="absolute -top-3 left-4 px-2 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-all" style="background-color: #111827 !important;">Tipo de cliente</label>
                                        <select x-model="clientForm.type" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-14 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold appearance-none">
                                            <option value="Persona">Persona</option>
                                            <option value="Empresa">Empresa</option>
                                        </select>
                                    </div>
                                    <div class="relative group">
                                        <label class="absolute -top-3 left-4 px-2 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-all" style="background-color: #111827 !important;">Nombre *</label>
                                        <input type="text" x-model="clientForm.name" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-14 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold uppercase">
                                    </div>
                                    <div class="relative group">
                                        <label class="absolute -top-3 left-4 px-2 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-all" style="background-color: #111827 !important;">Apellido *</label>
                                        <input type="text" x-model="clientForm.surname" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-14 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold uppercase">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-6 pt-4">
                                    <div class="relative group">
                                        <label class="absolute -top-3 left-4 px-2 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-all" style="background-color: #111827 !important;">Teléfono</label>
                                        <input type="text" x-model="clientForm.phone" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-14 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold uppercase">
                                    </div>
                                    <div class="relative group">
                                        <label class="absolute -top-3 left-4 px-2 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-all" style="background-color: #111827 !important;">Correo electrónico</label>
                                        <input type="email" x-model="clientForm.email" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-14 px-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold uppercase">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="relative group pt-4">
                            <label class="absolute -top-3 left-4 px-2 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-all" style="background-color: #111827 !important;">Nota/Observación</label>
                            <textarea x-model="clientForm.notes" rows="4" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm p-4 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold resize-none"></textarea>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-8 py-6 border-t border-gray-700/30 flex justify-end gap-4" style="background-color: #111827 !important;">
                        <button @click="showClientModal = false" class="px-8 py-2.5 bg-[#2a3038] text-gray-400 font-black text-[10px] uppercase tracking-widest rounded-xl hover:text-white transition-all border border-gray-700/50">Cancelar</button>
                        <button @click="saveQuickClient()" :disabled="savingClient" class="px-10 py-2.5 bg-blue-600 text-white font-black text-[10px] uppercase tracking-widest rounded-xl hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/40 active:scale-95 disabled:opacity-50 flex items-center gap-3">
                            <svg x-show="!savingClient" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span x-show="!savingClient">Guardar</span>
                            <span x-show="savingClient" class="flex items-center gap-2">
                                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Guardando...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function quoteManager() {
            return {
                isCreating: false,
                isViewing: false,
                viewingQuote: null,
                quote_id: null,
                quote_number: null,
                quote_status: null,
                sections: [],
                clientSearch: '',
                clientResults: [],
                selectedClient: null,
                showClientModal: false,
                savingClient: false,
                photoPreview: null,
                
                // Equipment State
                equipmentSearch: '',
                equipmentResults: [],
                selectedEquipment: null,
                showEquipmentModal: false,
                savingEquipment: false,
                availableModels: [],
                brandsList: <?php echo json_encode($brands, 15, 512) ?>,
                deviceTypesList: <?php echo json_encode($deviceTypes, 15, 512) ?>,
                brandSearch: '',
                typeSearch: '',
                modelSearch: '',
                showBrandDropdown: false,
                showTypeDropdown: false,
                showModelDropdown: false,
                equipmentPhotoPreview: null,
                // Product Modal State
                showProductModal: false,
                showEditModal: false,
                savingQuote: false,
                productSearch: '',
                productResults: [],
                activeSectionIndex: null,
                searchingProducts: false,
                
                // Service Modal State
                showServiceModal: false,
                serviceSearch: '',
                serviceResults: [],
                searchingServices: false,
                
                // Additional Modal State
                showAdditionalModal: false,
                additionalForm: {
                    type: 'additional',
                    desc: '',
                    price: 0,
                    iva: 0,
                    total: 0
                },
                editingItem: {
                    item: null,
                    sIndex: null,
                    iIndex: null
                },

                equipmentForm: {
                    client_id: '',
                    brand_id: '',
                    device_model_id: '',
                    device_type_id: '',
                    serial_number: '',
                    identifier: '',
                    observations: '',
                    hasSerial: true
                },

                get filteredBrands() {
                    if (!this.brandSearch) return this.brandsList;
                    const search = this.brandSearch.toLowerCase();
                    return this.brandsList.filter(b => b.name.toLowerCase().includes(search));
                },

                get filteredTypes() {
                    if (!this.typeSearch) return this.deviceTypesList;
                    const search = this.typeSearch.toLowerCase();
                    return this.deviceTypesList.filter(t => t.name.toLowerCase().includes(search));
                },

                get filteredModels() {
                    if (!this.modelSearch) return this.availableModels;
                    const search = this.modelSearch.toLowerCase();
                    return this.availableModels.filter(m => m.name.toLowerCase().includes(search));
                },

                selectBrand(brand) {
                    this.equipmentForm.brand_id = brand.id;
                    this.brandSearch = brand.name;
                    this.showBrandDropdown = false;
                    this.fetchModels(brand.id);
                },

                selectType(type) {
                    this.equipmentForm.device_type_id = type.id;
                    this.typeSearch = type.name;
                    this.showTypeDropdown = false;
                },

                selectModel(model) {
                    this.equipmentForm.device_model_id = model.id;
                    this.modelSearch = model.name;
                    this.showModelDropdown = false;
                },

                quickCreateBrand() {
                    if (!this.brandSearch) return;
                    fetch('/quick-create/brand', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({ name: this.brandSearch })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.fetchBrands();
                            this.equipmentForm.brand_id = data.brand.id;
                            this.showBrandDropdown = false;
                            this.fetchModels(data.brand.id);
                            Swal.fire({
                                icon: 'success',
                                title: 'Marca Guardada',
                                text: 'La marca se ha creado con éxito',
                                timer: 2000,
                                showConfirmButton: false,
                                background: '#1e293b',
                                color: '#ffffff'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'No se pudo guardar la marca',
                                background: '#1e293b',
                                color: '#ffffff'
                            });
                        }
                    });
                },

                quickCreateType() {
                    if (!this.typeSearch) return;
                    fetch('/quick-create/type', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({ name: this.typeSearch })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.fetchDeviceTypes();
                            this.equipmentForm.device_type_id = data.type.id;
                            this.showTypeDropdown = false;
                            Swal.fire({ icon: 'success', title: 'Tipo Guardado', timer: 1500, showConfirmButton: false, background: '#1e293b', color: '#ffffff' });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: data.message, background: '#1e293b', color: '#ffffff' });
                        }
                    });
                },

                quickCreateModel() {
                    if (!this.modelSearch || !this.equipmentForm.brand_id) return;
                    fetch('/quick-create/model', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({ 
                            brand_id: this.equipmentForm.brand_id,
                            name: this.modelSearch 
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.fetchModels(this.equipmentForm.brand_id);
                            this.equipmentForm.device_model_id = data.model.id;
                            this.showModelDropdown = false;
                            Swal.fire({ icon: 'success', title: 'Modelo Guardado', timer: 1500, showConfirmButton: false, background: '#1e293b', color: '#ffffff' });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: data.message, background: '#1e293b', color: '#ffffff' });
                        }
                    });
                },

                clientForm: {
                    type: 'Persona',
                    name: '',
                    surname: '',
                    curp: '',
                    phone: '',
                    email: '',
                    notes: ''
                },
                terms: {
                    validity: <?php echo e($config['validity_days'] ?? 0); ?>,
                    delivery: <?php echo e($config['delivery_days'] ?? 0); ?>,
                    payment: '<?php echo e(addslashes($config['payment_method'] ?? '')); ?>',
                    notes: '<?php echo e(addslashes($config['notes'] ?? '')); ?>'
                },

                init() {
                    window.addEventListener('open-quote-builder', () => {
                        this.isCreating = true;
                        window.dispatchEvent(new CustomEvent('quote-view-changed', { detail: { isCreating: true, isViewing: false } }));
                    });

                    window.addEventListener('close-quote-view', () => {
                        if (this.isViewing) {
                            this.closeView();
                        } else {
                            this.isCreating = false;
                            window.dispatchEvent(new CustomEvent('quote-view-changed', { detail: { isCreating: false, isViewing: false } }));
                        }
                    });

                    window.addEventListener('quote-view-changed', (e) => {
                        this.isCreating = e.detail.isCreating;
                    });

                    this.$watch('isCreating', value => {
                        window.dispatchEvent(new CustomEvent('quote-view-changed', { detail: { isCreating: value } }));
                        if (value && this.sections.length === 0) {
                            this.addSection();
                        }
                    });

                    this.$watch('equipmentForm.hasSerial', value => {
                        if (!value) {
                            this.equipmentForm.serial_number = 'GENERICO';
                        } else {
                            if (this.equipmentForm.serial_number === 'GENERICO') {
                                this.equipmentForm.serial_number = '';
                            }
                        }
                    });

                    this.$watch('equipmentForm.brand_id', (value) => {
                        if (value) {
                            this.fetchModels(value);
                        } else {
                            this.availableModels = [];
                        }
                    });

                    // Additional Modal Watchers
                    this.$watch('additionalForm.price', value => {
                        const price = parseFloat(value) || 0;
                        const iva = parseFloat(this.additionalForm.iva) || 0;
                        this.additionalForm.total = (price * (1 + iva / 100)).toFixed(2);
                    });

                    this.$watch('additionalForm.iva', value => {
                        const price = parseFloat(this.additionalForm.price) || 0;
                        const iva = parseFloat(value) || 0;
                        this.additionalForm.total = (price * (1 + iva / 100)).toFixed(2);
                    });

                    this.$watch('additionalForm.total', value => {
                        const total = parseFloat(value) || 0;
                        const iva = parseFloat(this.additionalForm.iva) || 0;
                        // Avoid circular update if triggered by price watcher
                        const calculatedPrice = (total / (1 + iva / 100)).toFixed(2);
                        if (Math.abs(calculatedPrice - this.additionalForm.price) > 0.01) {
                            this.additionalForm.price = calculatedPrice;
                        }
                    });
                },

                searchClients() {
                    if (this.clientSearch.length < 2) {
                        this.clientResults = [];
                        return;
                    }
                    fetch(`<?php echo e(url('/clientes/buscar')); ?>?q=${this.clientSearch}`)
                    .then(r => r.json())
                    .then(data => {
                        this.clientResults = data.clients || [];
                    });
                },

                selectClient(client) {
                    this.selectedClient = client;
                    this.clientSearch = client.full_name;
                    this.clientResults = [];
                    this.equipmentForm.client_id = client.id;
                },

                searchEquipment() {
                    if (this.equipmentSearch.length < 2) {
                        this.equipmentResults = [];
                        return;
                    }
                    fetch(`<?php echo e(url('/equipos/buscar')); ?>?q=${this.equipmentSearch}`)
                    .then(r => r.json())
                    .then(data => {
                        this.equipmentResults = data.equipment || [];
                    });
                },

                selectEquipment(e) {
                    this.selectedEquipment = e;
                    this.equipmentSearch = e.full_name;
                    this.equipmentResults = [];
                    // Optionally auto-select client if equipment has one
                    if (!this.selectedClient && e.client_id) {
                        // We might need to fetch client details or they might be in e
                    }
                },

                searchProducts() {
                    if (this.productSearch.length < 1) {
                        this.productResults = [];
                        return;
                    }
                    this.searchingProducts = true;
                    fetch(`<?php echo e(route('products.index.search')); ?>?q=${this.productSearch}`)
                    .then(r => r.json())
                    .then(data => {
                        this.productResults = (data.products || []).map(p => ({ ...p, temp_qty: 1 }));
                    })
                    .finally(() => this.searchingProducts = false);
                },

                addProductToSection(product) {
                    if (this.activeSectionIndex === null || this.activeSectionIndex === undefined) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No hay una sección activa seleccionada.' });
                        return;
                    }
                    
                    const qty = parseFloat(product.temp_qty) || 1;
                    
                    if (!this.sections[this.activeSectionIndex]) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'La sección seleccionada ya no existe.' });
                        return;
                    }

                    this.sections[this.activeSectionIndex].items.push({
                        type: 'product',
                        desc: product.name,
                        qty: qty,
                        price: parseFloat(product.selling_price) || 0,
                        discount: 0,
                        iva: 0
                    });
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Añadido!',
                        text: `"${product.name}" se agregó a la cotización.`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true
                    });

                    this.productSearch = '';
                    this.productResults = [];
                },
                
                searchServices() {
                    if (this.serviceSearch.length < 1) {
                        this.serviceResults = [];
                        return;
                    }
                    this.searchingServices = true;
                    fetch(`<?php echo e(route('services.search')); ?>?q=${this.serviceSearch}`)
                    .then(r => r.json())
                    .then(data => {
                        this.serviceResults = (data.services || []).map(s => ({ ...s, temp_qty: 1 }));
                    })
                    .finally(() => this.searchingServices = false);
                },

                addServiceToSection(service) {
                    if (this.activeSectionIndex === null || this.activeSectionIndex === undefined) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No hay una sección activa seleccionada.' });
                        return;
                    }
                    
                    const qty = parseFloat(service.temp_qty) || 1;
                    
                    this.sections[this.activeSectionIndex].items.push({
                        type: 'service',
                        service_id: service.id,
                        desc: service.name,
                        full_desc: service.description || '',
                        category: service.category,
                        qty: qty,
                        price: parseFloat(service.price) || 0,
                        discount: 0,
                        iva: 0
                    });
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Añadido!',
                        text: `"${service.name}" se agregó a la cotización.`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true
                    });

                    this.showServiceModal = false;
                    this.serviceSearch = '';
                    this.serviceResults = [];
                },

                addAdditionalToSection() {
                    if (this.activeSectionIndex === null || this.activeSectionIndex === undefined) return;
                    
                    this.sections[this.activeSectionIndex].items.push({
                        type: this.additionalForm.type,
                        desc: this.additionalForm.desc,
                        qty: 1,
                        price: parseFloat(this.additionalForm.price) || 0,
                        discount: 0,
                        iva: parseFloat(this.additionalForm.iva) || 0
                    });

                    this.showAdditionalModal = false;
                    this.additionalForm = { type: 'additional', desc: '', price: 0, iva: 0, total: 0 };
                },

                openEditModal(sIndex, iIndex) {
                    this.showProductModal = false;
                    this.showEquipmentModal = false;
                    this.showClientModal = false;

                    const item = this.sections[sIndex].items[iIndex];
                    this.editingItem = {
                        item: { ...item }, // Clone to avoid direct mutation until saved
                        sIndex: sIndex,
                        iIndex: iIndex
                    };
                    this.showEditModal = true;
                },

                updateEditCalculations() {
                    if (!this.editingItem.item) return;
                    const item = this.editingItem.item;
                    // In the edit modal, "Importe C/IVA" is price * (1 + iva/100)
                    // We don't factor in QTY here because the modal shows Unit Price?
                    // Image shows "Importe C/IVA" 550.00 for "Neto" 550.00.
                    // I'll assume it's unit price.
                },

                saveEdit() {
                    const { sIndex, iIndex, item } = this.editingItem;
                    this.sections[sIndex].items[iIndex] = { ...item };
                    this.showEditModal = false;
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Actualizado',
                        text: 'El concepto ha sido actualizado.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                },

                fetchBrands() {
                    fetch('/api/brands')
                        .then(res => res.json())
                        .then(data => { this.brandsList = data; });
                },

                fetchDeviceTypes() {
                    fetch('/api/device-types')
                        .then(res => res.json())
                        .then(data => { this.deviceTypesList = data; });
                },

                fetchModels(brandId) {
                    fetch(`<?php echo e(url('/configuracion/marcas-modelos')); ?>/${brandId}/modelos`)
                    .then(r => r.json())
                    .then(data => {
                        this.availableModels = data.models || data || [];
                    });
                },

                saveQuickEquipment() {
                    if (this.selectedClient) {
                        this.equipmentForm.client_id = this.selectedClient.id;
                    }

                    // Validación de campos
                    const missing = [];
                    if (!this.equipmentForm.client_id) missing.push('Cliente (seleccione uno en la cotización)');
                    if (!this.equipmentForm.brand_id) missing.push('Marca (seleccione de la lista)');
                    if (!this.equipmentForm.device_model_id) missing.push('Modelo (seleccione de la lista)');
                    if (!this.equipmentForm.device_type_id) missing.push('Tipo (seleccione de la lista)');
                    if (!this.equipmentForm.serial_number) missing.push('Serie/Identificador');

                    if (missing.length > 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Campos Incompletos',
                            html: '<div class="text-left text-xs space-y-1">Faltan los siguientes campos obligatorios:<br><ul class="list-disc pl-5 mt-2"><li>' + missing.join('</li><li>') + '</li></ul></div>',
                            background: '#1e293b',
                            color: '#ffffff',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }

                    this.savingEquipment = true;

                    fetch('/equipos', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.equipmentForm)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Vincular equipo a la cotización
                            this.selectEquipment({
                                id: data.equipment.id,
                                full_name: `${data.equipment.brand.name} ${data.equipment.device_model.name} (${data.equipment.serial_number})`,
                                serial_number: data.equipment.serial_number,
                                identifier: data.equipment.identifier
                            });
                            
                            this.showEquipmentModal = false;
                            
                            // Reset formulario
                            this.equipmentForm = { 
                                client_id: this.selectedClient ? this.selectedClient.id : '', 
                                brand_id: '', 
                                device_model_id: '', 
                                device_type_id: '', 
                                serial_number: '', 
                                identifier: '', 
                                observations: '',
                                hasSerial: true
                            };
                            this.brandSearch = '';
                            this.modelSearch = '';
                            this.typeSearch = '';

                            Swal.fire({
                                icon: 'success',
                                title: '¡Guardado!',
                                text: 'Equipo registrado correctamente',
                                timer: 1500,
                                showConfirmButton: false,
                                background: '#1e293b',
                                color: '#ffffff'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        let msg = 'No se pudo guardar el equipo';
                        if (error.errors) {
                            msg = Object.values(error.errors).flat().join('<br>');
                        } else if (error.message) {
                            msg = error.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Registro',
                            html: '<div class="text-xs">' + msg + '</div>',
                            background: '#1e293b',
                            color: '#ffffff'
                        });
                    })
                    .finally(() => {
                        this.savingEquipment = false;
                    });
                },

                handleEquipmentPhotoChange(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => { this.equipmentPhotoPreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                },

                handlePhotoChange(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => { this.photoPreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                },

                saveQuickClient() {
                    if (!this.clientForm.name) {
                        alert('El nombre es obligatorio');
                        return;
                    }
                    this.savingClient = true;

                    const formData = new FormData();
                    Object.keys(this.clientForm).forEach(key => {
                        formData.append(key, this.clientForm[key]);
                    });

                    const fileInput = this.$refs.clientPhoto;
                    if (fileInput && fileInput.files[0]) {
                        formData.append('photo', fileInput.files[0]);
                    }

                    fetch('<?php echo e(route('agenda.clients.store')); ?>', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.selectClient({
                                id: data.client.id,
                                full_name: data.client.name + ' ' + (data.client.surname || ''),
                                curp: data.client.curp
                            });
                            this.showClientModal = false;
                            this.photoPreview = null;
                            this.clientForm = { type: 'Persona', name: '', surname: '', curp: '', phone: '', email: '', notes: '' };
                        } else {
                            alert(data.message || 'Error al guardar el cliente');
                        }
                    })
                    .catch(e => {
                        console.error(e);
                        alert('Error al conectar con el servidor');
                    })
                    .finally(() => this.savingClient = false);
                },

                addSection() {
                    this.sections.push({
                        id: Date.now(),
                        name: 'Nombre de Sección',
                        items: []
                    });
                },

                removeSection(index) {
                    this.sections.splice(index, 1);
                },

                addItem(sIndex, type) {
                    if (type === 'product') {
                        this.activeSectionIndex = sIndex;
                        this.showEditModal = false;
                        this.showServiceModal = false;
                        this.showEquipmentModal = false;
                        this.showClientModal = false;
                        this.showProductModal = true;
                        return;
                    }

                    if (type === 'service') {
                        this.activeSectionIndex = sIndex;
                        this.showEditModal = false;
                        this.showProductModal = false;
                        this.showEquipmentModal = false;
                        this.showClientModal = false;
                        this.showServiceModal = true;
                        return;
                    }

                    if (type === 'additional') {
                        this.activeSectionIndex = sIndex;
                        this.showEditModal = false;
                        this.showProductModal = false;
                        this.showServiceModal = false;
                        this.showEquipmentModal = false;
                        this.showClientModal = false;
                        this.showAdditionalModal = true;
                        return;
                    }

                    this.sections[sIndex].items.push({
                        type: type,
                        qty: 1,
                        desc: '',
                        price: 0,
                        discount: 0,
                        iva: 0
                    });
                },

                saveDraft() {
                    console.log('Iniciando guardado de borrador...');
                    try {
                        if (!this.selectedClient) {
                            Swal.fire({ icon: 'warning', title: 'Atención', text: 'Debes seleccionar un cliente para guardar el borrador', background: '#1e293b', color: '#ffffff' });
                            return;
                        }

                        const subtotal = parseFloat(this.calculateGrandSubtotal()) || 0;
                        const tax = parseFloat(this.calculateGrandTax()) || 0;
                        const total = parseFloat(this.calculateGrandTotal()) || 0;

                        console.log('Datos a enviar (Borrador):', { subtotal, tax, total });

                        fetch('<?php echo e(route("quotes.store")); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({
                                quote_id: this.quote_id,
                                client_id: this.selectedClient.id,
                                equipment_id: this.selectedEquipment ? this.selectedEquipment.id : null,
                                sections: this.sections,
                                subtotal: subtotal,
                                tax: tax,
                                total: total,
                                validity_days: this.terms.validity,
                                delivery_days: this.terms.delivery,
                                payment_method: this.terms.payment,
                                notes: this.terms.notes,
                                status: 'draft'
                            })
                        })
                        .then(async r => {
                            const data = await r.json();
                            if (!r.ok) throw new Error(data.message || 'Error desconocido en el servidor');
                            return data;
                        })
                        .then(data => {
                            if (data.success) {
                                this.quote_id = data.quote_id;
                                this.quote_number = data.quote_number;
                                this.quote_status = data.status;
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Borrador Guardado',
                                    text: 'La cotización se ha guardado como borrador #' + data.quote_number,
                                    timer: 2000,
                                    showConfirmButton: false,
                                    background: '#1e293b',
                                    color: '#ffffff'
                                });
                            } else {
                                Swal.fire({ icon: 'error', title: 'Error', text: data.message, background: '#1e293b', color: '#ffffff' });
                            }
                        })
                        .catch(err => {
                            console.error('Error en fetch:', err);
                            Swal.fire({ 
                                icon: 'error', 
                                title: 'Error al Guardar', 
                                text: err.message, 
                                background: '#1e293b', 
                                color: '#ffffff' 
                            });
                        });
                    } catch (e) {
                        console.error('Error en saveDraft:', e);
                        alert('Error crítico: ' + e.message);
                    }
                },

                saveQuote() {
                    console.log('Iniciando guardado de cotización final...');
                    try {
                        if (!this.selectedClient) {
                            Swal.fire({ icon: 'warning', title: 'Atención', text: 'Debes seleccionar un cliente para guardar la cotización', background: '#1e293b', color: '#ffffff' });
                            return;
                        }

                        const subtotal = parseFloat(this.calculateGrandSubtotal()) || 0;
                        const tax = parseFloat(this.calculateGrandTax()) || 0;
                        const total = parseFloat(this.calculateGrandTotal()) || 0;

                        console.log('Datos a enviar (Final):', { subtotal, tax, total });

                        fetch('<?php echo e(route("quotes.store")); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({
                                quote_id: this.quote_id,
                                client_id: this.selectedClient.id,
                                equipment_id: this.selectedEquipment ? this.selectedEquipment.id : null,
                                sections: this.sections,
                                subtotal: subtotal,
                                tax: tax,
                                total: total,
                                validity_days: this.terms.validity,
                                delivery_days: this.terms.delivery,
                                payment_method: this.terms.payment,
                                notes: this.terms.notes,
                                status: 'active'
                            })
                        })
                        .then(async r => {
                            const data = await r.json();
                            if (!r.ok) throw new Error(data.message || 'Error desconocido en el servidor');
                            return data;
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Cotización Guardada',
                                    text: 'La cotización #' + data.quote_number + ' se ha guardado correctamente.',
                                    timer: 2000,
                                    showConfirmButton: false,
                                    background: '#1e293b',
                                    color: '#ffffff'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({ icon: 'error', title: 'Error', text: data.message, background: '#1e293b', color: '#ffffff' });
                            }
                        })
                        .catch(err => {
                            console.error('Error en fetch:', err);
                            Swal.fire({ 
                                icon: 'error', 
                                title: 'Error al Guardar', 
                                text: err.message, 
                                background: '#1e293b', 
                                color: '#ffffff' 
                            });
                        });
                    } catch (e) {
                        console.error('Error en saveQuote:', e);
                        alert('Error crítico: ' + e.message);
                    }
                },

                editQuote(quote) {
                    this.quote_id = quote.id;
                    this.quote_number = quote.quote_number;
                    this.quote_status = quote.status;
                    this.selectedClient = quote.client ? {
                        id: quote.client.id,
                        full_name: (quote.client.name || '') + ' ' + (quote.client.surname || ''),
                        curp: quote.client.curp
                    } : null;
                    this.selectedEquipment = quote.equipment;
                    if (this.selectedEquipment) {
                        this.equipmentSearch = (this.selectedEquipment.brand?.name || '') + ' ' + (this.selectedEquipment.device_model?.name || '');
                    }
                    this.sections = quote.sections || [];
                    this.terms = {
                        validity: quote.validity_days || 0,
                        delivery: quote.delivery_days || 0,
                        payment: quote.payment_method || '',
                        notes: quote.notes || ''
                    };
                    this.isCreating = true;
                    this.isViewing = false;
                    window.dispatchEvent(new CustomEvent('quote-view-changed', { detail: { isCreating: true, isViewing: false } }));
                },

                viewQuote(quote) {
                    this.viewingQuote = quote;
                    this.isViewing = true;
                    window.dispatchEvent(new CustomEvent('quote-view-changed', { detail: { isCreating: false, isViewing: true } }));
                },

                closeView() {
                    this.isViewing = false;
                    this.viewingQuote = null;
                    window.dispatchEvent(new CustomEvent('quote-view-changed', { detail: { isCreating: false, isViewing: false } }));
                },

                deleteQuote(id) {
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: "Esta acción no se puede deshacer y eliminará la cotización permanentemente.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#334155',
                        confirmButtonText: 'SÍ, ELIMINAR',
                        cancelButtonText: 'CANCELAR',
                        background: '#1e293b',
                        color: '#ffffff'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch(`/cotizaciones/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(r => r.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        title: '¡Eliminado!',
                                        text: data.message,
                                        icon: 'success',
                                        timer: 2000,
                                        showConfirmButton: false,
                                        background: '#1e293b',
                                        color: '#ffffff'
                                    });
                                    // Refresh list
                                    setTimeout(() => window.location.reload(), 1500);
                                } else {
                                    Swal.fire({ icon: 'error', title: 'Error', text: data.message, background: '#1e293b', color: '#ffffff' });
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo conectar con el servidor', background: '#1e293b', color: '#ffffff' });
                            });
                        }
                    });
                },

                calculateItemTotal(item) {
                    const qty = parseFloat(item.qty) || 0;
                    const price = parseFloat(item.price) || 0;
                    const discount = parseFloat(item.discount) || 0;
                    const iva = parseFloat(item.iva) || 0;
                    
                    const subtotal = qty * price;
                    const discounted = subtotal * (1 - discount / 100);
                    const total = discounted * (1 + iva / 100);
                    return total;
                },

                removeItem(sIndex, iIndex) {
                    this.sections[sIndex].items.splice(iIndex, 1);
                },

                calculateSectionSubtotal(sIndex) {
                    return this.sections[sIndex].items.reduce((acc, item) => acc + this.calculateItemTotal(item), 0);
                },

                calculateGrandSubtotal() {
                    return this.sections.reduce((total, section) => {
                        return total + section.items.reduce((sTotal, item) => {
                            return sTotal + ((parseFloat(item.price) || 0) * (parseFloat(item.qty) || 0));
                        }, 0);
                    }, 0);
                },

                calculateGrandTax() {
                    return this.sections.reduce((total, section) => {
                        return total + section.items.reduce((sTotal, item) => {
                            const price = parseFloat(item.price) || 0;
                            const qty = parseFloat(item.qty) || 0;
                            const iva = parseFloat(item.iva) || 0;
                            return sTotal + (price * qty * (iva / 100));
                        }, 0);
                    }, 0);
                },

                calculateGrandTotal() {
                    return this.calculateGrandSubtotal() + this.calculateGrandTax();
                },

                calculateTotal() {
                    return this.calculateGrandTotal();
                },

                formatMoney(amount) {
                    return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(amount);
                },

                save(mode) {
                    alert('Cotización guardada como ' + mode);
                    this.isCreating = false;
                }
            }
        }
    </script>
</div>

    <style>
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
    <?php if(session('success')): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Guardado!',
            text: "<?php echo e(session('success')); ?>",
            background: '#1e293b',
            color: '#ffffff',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    <?php endif; ?>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/quotes/index.blade.php ENDPATH**/ ?>
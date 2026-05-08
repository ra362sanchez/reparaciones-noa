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
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">Administración de cajas</h2>
     <?php $__env->endSlot(); ?>

    <div class="py-4 bg-[#0a0f18] min-h-screen" x-data="{ view: '<?php echo e(request('view', 'list')); ?>' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <!-- VIEW: LISTA DE CAJAS (HISTORY) -->
            <div x-show="view === 'list'" x-cloak>
                <!-- Breadcrumbs / Title / Actions -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-white mb-0.5">Administración de cajas</h1>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                            <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-blue-500 transition-colors">Principal</a>
                            <span class="text-gray-800">/</span>
                            <span class="text-blue-600">Administración de Cajas</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <!-- Status Card -->
                    <div class="bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-2xl p-6">
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-gray-800 rounded-xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white uppercase tracking-tight"><?php echo e($userBranch->name ?? 'PRINCIPAL'); ?></h3>
                                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mt-1">Estado de caja diaria:</p>
                                    <?php if($currentRegister): ?>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="h-2 w-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]"></span>
                                            <span class="text-[10px] font-black text-green-500 uppercase tracking-widest">ABIERTA</span>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="h-2 w-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]"></span>
                                            <span class="text-[10px] font-black text-red-500 uppercase tracking-widest">CERRADA</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <button @click="view = 'dashboard'" class="p-2 bg-gray-800 rounded-xl text-gray-400 hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <?php if($currentRegister): ?>
                                    <button onclick="document.getElementById('modal-close-register').classList.remove('hidden')" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-red-900/30">Cerrar caja</button>
                                <?php else: ?>
                                    <button onclick="document.getElementById('modal-open-register').classList.remove('hidden')" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-blue-900/30">Abrir caja</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Accumulated Card -->
                    <div class="bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-2xl p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-2">Caja acumulada</p>
                                <h2 class="text-3xl font-black text-blue-500 tracking-tight accumulated-amount-text" id="accumulated-display-list">
                                    ••••••
                                </h2>
                            </div>
                            <div class="flex items-center gap-2">
                                <button onclick="toggleAmountVisibility()" class="p-2 bg-gray-800 rounded-xl text-gray-400 hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <a href="<?php echo e(route('contable.caja_acumulada.index')); ?>" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg font-black text-[10px] uppercase tracking-widest transition-all border border-gray-700">Administrar</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Bar -->
                <form method="GET" action="<?php echo e(route('contable.caja_general.index')); ?>" class="bg-gray-900 border border-gray-800 rounded-2xl p-4 flex justify-between items-center mb-6">
                    <div class="flex items-center gap-6">
                        <div class="relative">
                            <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10">Desde</label>
                            <input type="date" name="from" value="<?php echo e($from); ?>" class="bg-gray-800 border border-gray-700 rounded-xl text-xs text-white px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none min-w-[200px]">
                        </div>
                        <div class="relative">
                            <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10">Hasta</label>
                            <input type="date" name="to" value="<?php echo e($to); ?>" class="bg-gray-800 border border-gray-700 rounded-xl text-xs text-white px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none min-w-[200px]">
                        </div>
                    </div>
                    <button type="submit" class="p-3 bg-gray-800 border border-gray-700 rounded-xl text-gray-400 hover:text-white transition-all shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    </button>
                </form>

                <!-- Table: Lista de Cajas -->
                <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
                    <div class="p-6 border-b border-gray-800 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white uppercase tracking-tight">Lista de Cajas</h2>
                        <button class="p-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-400 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-800/30 text-[10px] font-black text-gray-500 uppercase tracking-widest border-b border-gray-800">
                                <tr>
                                    <th class="px-6 py-4">ESTADO</th>
                                    <th class="px-6 py-4">FECHA APERTURA</th>
                                    <th class="px-6 py-4">FECHA CIERRE</th>
                                    <th class="px-6 py-4 text-right">APERTURA ($)</th>
                                    <th class="px-6 py-4 text-right">CIERRE ($)</th>
                                    <th class="px-6 py-4 text-right">GANANCIA ($)</th>
                                    <th class="px-6 py-4"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                <?php $__currentLoopData = $registers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="group hover:bg-gray-800/40 transition-all cursor-pointer" @click="if('<?php echo e($reg->status); ?>' === 'abierta') { view = 'dashboard' }">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <?php if($reg->status === 'abierta'): ?>
                                                    <span class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                                                    <span class="text-[10px] font-black text-green-500 uppercase tracking-widest">ABIERTA</span>
                                                <?php else: ?>
                                                    <span class="h-2 w-2 rounded-full bg-gray-600"></span>
                                                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">CERRADA</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-medium text-gray-300"><?php echo e($reg->opened_at->format('d/m/Y H:i')); ?></td>
                                        <td class="px-6 py-4 text-xs font-medium text-gray-400"><?php echo e($reg->closed_at ? $reg->closed_at->format('d/m/Y H:i') : 'En curso'); ?></td>
                                        <td class="px-6 py-4 text-right text-xs font-bold text-white">$ <?php echo e(number_format($reg->opening_amount, 2)); ?></td>
                                        <td class="px-6 py-4 text-right text-xs font-bold text-blue-400">$ <?php echo e(number_format($reg->closing_amount, 2)); ?></td>
                                        <td class="px-6 py-4 text-right text-xs font-bold">
                                            <?php if($reg->status === 'cerrada'): ?>
                                                <span class="text-green-400">$ <?php echo e(number_format($reg->closing_amount - $reg->opening_amount, 2)); ?></span>
                                            <?php else: ?>
                                                <span class="text-gray-600">---</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="<?php echo e(route('contable.caja_general.index', ['register_id' => $reg->id, 'view' => 'dashboard'])); ?>" class="p-1.5 bg-gray-800 rounded-lg text-gray-500 group-hover:text-white transition-all inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- VIEW: DASHBOARD (CAJA GENERAL) -->
            <div x-show="view === 'dashboard'" x-cloak>
                <!-- Breadcrumbs / Title / Actions -->
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h1 class="text-xl font-bold tracking-tight text-white mb-0.5">Caja general</h1>
                        <div class="flex items-center gap-2 text-[9px] font-black uppercase tracking-[0.2em] text-gray-500">
                            <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-blue-500 transition-colors">Principal</a>
                            <span class="text-gray-800">/</span>
                            <span class="text-blue-600">Caja General</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <a href="<?php echo e(route('contable.caja_general.index', ['view' => 'list'])); ?>" class="p-2 bg-gray-900 border border-gray-800 rounded-lg text-gray-400 hover:text-white transition-all active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </a>
                        <button onclick="window.print()" class="p-2 bg-gray-900 border border-gray-800 rounded-lg text-gray-400 hover:text-white transition-all active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        </button>
                        <?php if($currentRegister && $currentRegister->status === 'abierta'): ?>
                            <button onclick="document.getElementById('modal-create-movement').classList.remove('hidden')" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-black text-[9px] text-white uppercase tracking-widest hover:bg-blue-500 active:scale-95 transition-all shadow-lg shadow-blue-900/40">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                Crear
                            </button>
                        <?php endif; ?>
                    </div>
            </div>

            <!-- Top Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Status Card -->
                <div class="bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-2xl p-6 relative overflow-hidden">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-gray-800 rounded-xl">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                    </div>
                                    <h3 class="text-base font-bold text-white uppercase tracking-tight"><?php echo e($userBranch->name ?? 'SANTA MARIA COLOTEPEC'); ?></h3>
                                </div>
                                <?php if($currentRegister && $currentRegister->status === 'cerrada'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-500/10 text-red-500 rounded-lg text-[10px] font-black uppercase tracking-widest border border-red-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        Cerrada
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if($currentRegister): ?>
                                <div class="flex gap-2">
                                    <!-- Ticket Apertura -->
                                    <div class="flex-1 bg-green-600 rounded-lg p-3 relative overflow-hidden group">
                                        <div class="relative z-10">
                                            <div class="flex items-center gap-2 text-white/70 mb-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                <span class="text-[9px] font-black uppercase tracking-widest"><?php echo e($currentRegister->opened_at->format('d/m/Y H:i')); ?> hs</span>
                                            </div>
                                            <p class="text-[10px] font-bold text-white uppercase tracking-tight truncate"><?php echo e($currentRegister->user->name); ?> <?php echo e($currentRegister->user->surname); ?></p>
                                        </div>
                                        <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        </div>
                                    </div>
                                    
                                    <?php if($currentRegister->status === 'cerrada'): ?>
                                        <!-- Ticket Cierre -->
                                        <div class="flex-1 bg-slate-700 rounded-lg p-3 relative overflow-hidden group border border-slate-600">
                                            <div class="relative z-10">
                                                <div class="flex items-center gap-2 text-blue-300 mb-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    <span class="text-[9px] font-black uppercase tracking-widest"><?php echo e($currentRegister->closed_at->format('d/m/Y H:i')); ?> hs</span>
                                                </div>
                                                <p class="text-[10px] font-bold text-white uppercase tracking-tight truncate"><?php echo e($currentRegister->user->name); ?> <?php echo e($currentRegister->user->surname); ?></p>
                                            </div>
                                            <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="ml-4">
                            <?php if($currentRegister && $currentRegister->status === 'abierta'): ?>
                                <button onclick="document.getElementById('modal-close-register').classList.remove('hidden')" 
                                    class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg font-black text-[9px] uppercase tracking-widest transition-all">
                                    Cerrar caja
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Total Card -->
                <div class="bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-2xl p-6 relative overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] mb-1">Total en caja</p>
                            <div class="flex items-center gap-3">
                                <h2 class="text-2xl font-black text-blue-500 tracking-tight" id="accumulated-display">
                                    ••••••
                                </h2>
                                <button onclick="toggleAmountVisibility()" class="p-1.5 bg-gray-800 rounded-lg text-gray-400 hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <?php if($currentRegister && $currentRegister->status === 'cerrada'): ?>
                                <p class="text-[9px] font-bold text-gray-500 mt-1">
                                    Arqueo $<?php echo e(number_format($currentRegister->closing_amount, 2)); ?> - 
                                    <?php
                                        $diff = $currentRegister->closing_amount - $currentRegister->opening_amount; // Simplification, should include movements
                                    ?>
                                    <?php if($diff > 0): ?>
                                        <span class="text-green-500">Sobra $<?php echo e(number_format($diff, 2)); ?></span>
                                    <?php elseif($diff < 0): ?>
                                        <span class="text-red-500">Falta $<?php echo e(number_format(abs($diff), 2)); ?></span>
                                    <?php else: ?>
                                        <span>Sin diferencia</span>
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <button onclick="document.getElementById('modal-detail-register').classList.remove('hidden')" 
                            class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg font-black text-[9px] uppercase tracking-widest transition-all border border-gray-700">
                            Ver Detalle
                        </button>
                    </div>
                    <div class="h-1.5 w-full bg-gray-800 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 65%"></div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" action="<?php echo e(route('contable.caja_general.index')); ?>" class="bg-gray-900 border border-gray-800 rounded-2xl p-4 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[9px] font-black text-gray-500 uppercase tracking-widest z-10">Desde</label>
                        <input type="date" name="from" value="<?php echo e($from); ?>" class="bg-gray-800 border border-gray-700 rounded-lg text-[11px] text-white px-3 py-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                    </div>
                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[9px] font-black text-gray-500 uppercase tracking-widest z-10">Hasta</label>
                        <input type="date" name="to" value="<?php echo e($to); ?>" class="bg-gray-800 border border-gray-700 rounded-lg text-[11px] text-white px-3 py-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                    </div>
                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[9px] font-black text-gray-500 uppercase tracking-widest z-10">Módulo</label>
                        <select name="module" class="bg-gray-800 border border-gray-700 rounded-lg text-[11px] text-white px-3 py-2 min-w-[150px] focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                            <option value="">Todos</option>
                            <option value="stock" <?php echo e(request('module') == 'stock' ? 'selected' : ''); ?>>Stock (Compras)</option>
                            <option value="pos" <?php echo e(request('module') == 'pos' ? 'selected' : ''); ?>>Punto de venta</option>
                            <option value="service" <?php echo e(request('module') == 'service' ? 'selected' : ''); ?>>Centro de Servicios</option>
                            <option value="manual" <?php echo e(request('module') == 'manual' ? 'selected' : ''); ?>>Movimientos manuales</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="p-2 bg-blue-600/10 border border-blue-500/20 rounded-lg text-blue-400 hover:bg-blue-600 hover:text-white transition-all shadow-lg shadow-blue-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                </button>
            </form>

            <!-- Tabs and Table -->
            <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden shadow-2xl shadow-black/20" x-data="{ tab: 'comprobantes' }">
                <div class="flex border-b border-gray-800 p-1.5 gap-1.5">
                    <button @click="tab = 'comprobantes'" :class="tab === 'comprobantes' ? 'bg-white text-gray-900' : 'text-gray-500 hover:text-gray-300'" class="px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all duration-300">
                        Comprobantes
                    </button>
                    <button @click="tab = 'pagos'" :class="tab === 'pagos' ? 'bg-white text-gray-900' : 'text-gray-500 hover:text-gray-300'" class="px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all duration-300">
                        Pagos
                    </button>
                    <button @click="tab = 'conceptos'" :class="tab === 'conceptos' ? 'bg-white text-gray-900' : 'text-gray-500 hover:text-gray-300'" class="px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all duration-300">
                        Conceptos
                    </button>
                </div>

                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-bold text-white uppercase tracking-tight" x-text="tab"></h2>
                        <button class="p-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-400 hover:text-white transition-all shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </button>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-gray-800/50">
                        <table class="w-full text-[11px] text-left text-gray-400">
                            <thead class="text-[9px] font-black text-gray-500 uppercase tracking-widest bg-gray-800/30 border-b border-gray-800">
                                <tr>
                                    <th class="px-4 py-3">N°</th>
                                    <th class="px-4 py-3">Letra</th>
                                    <th class="px-4 py-3">Fecha</th>
                                    <th class="px-4 py-3">Tipo</th>
                                    <th class="px-4 py-3">Cliente</th>
                                    <th class="px-4 py-3">Detalle</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-gray-900/20 group hover:bg-gray-800/40 transition-all border-b border-gray-800/50">
                                    <td colspan="7" class="px-4 py-8 text-center">
                                        <div class="flex flex-col items-center gap-3 text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            <span class="text-[9px] font-black uppercase tracking-widest">Ningún dato disponible en <span x-text="tab"></span></span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let amountVisible = false;
        // Accumulated is always the global balance
        const accumulatedVal = <?php echo e($accumulatedTotal ?? 0); ?>;
        const accumulatedFormatted = "$" + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(accumulatedVal);
        
        // Dashboard total (Opening + session movements) - For now just opening if no movements linked to session
        const dashVal = <?php echo e($currentRegister ? $currentRegister->opening_amount : 0); ?>;
        const dashFormatted = "$" + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(dashVal);

        function toggleAmountVisibility() {
            amountVisible = !amountVisible;
            const displayDash = document.getElementById('accumulated-display');
            const displayList = document.getElementById('accumulated-display-list');
            
            if (amountVisible) {
                if(displayDash) { displayDash.innerText = dashFormatted; displayDash.classList.add('animate-fade-in'); }
                if(displayList) { displayList.innerText = accumulatedFormatted; displayList.classList.add('animate-fade-in'); }
            } else {
                if(displayDash) displayDash.innerText = '••••••';
                if(displayList) displayList.innerText = '••••••';
            }
        }
    </script>

    <style>
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <!-- Modal: Creando Movimiento -->
    <div id="modal-create-movement" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50 backdrop-blur-sm transition-all duration-300">
        <div class="bg-gray-900 rounded-3xl shadow-2xl p-8 w-full max-w-lg transform transition-all border border-gray-800" x-data="{ movementType: 'ingreso' }">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-white text-xl font-bold">Creando Movimiento</h3>
                <button onclick="document.getElementById('modal-create-movement').classList.add('hidden')" class="text-gray-500 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form action="<?php echo e(route('contable.caja_general.store_movement')); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>
                <!-- Tipo de Movimiento Toggle -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Tipo de Movimiento<span class="text-red-500">*</span></label>
                    <div class="flex p-1 bg-gray-800 rounded-xl gap-1">
                        <button type="button" @click="movementType = 'ingreso'" 
                            :class="movementType === 'ingreso' ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:text-white'"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                            Ingreso
                        </button>
                        <button type="button" @click="movementType = 'egreso'" 
                            :class="movementType === 'egreso' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:text-white'"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" /></svg>
                            Egreso
                        </button>
                    </div>
                    <input type="hidden" name="type" :value="movementType">
                </div>

                <!-- Dinamic Type Select -->
                <div class="relative">
                    <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[9px] font-black text-gray-500 uppercase tracking-widest z-10" 
                        x-text="movementType === 'ingreso' ? 'Tipo de Ingreso *' : 'Tipo de Egreso *'"></label>
                    <select name="category_id" required class="w-full bg-gray-800 border border-gray-700 rounded-xl text-xs text-white px-4 py-3.5 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                        <option value="">Seleccionar</option>
                        <template x-if="movementType === 'ingreso'">
                            <?php $__currentLoopData = $incomeTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($type->id); ?>"><?php echo e($type->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </template>
                        <template x-if="movementType === 'egreso'">
                            <?php $__currentLoopData = $expenseTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($type->id); ?>"><?php echo e($type->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </template>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[9px] font-black text-gray-500 uppercase tracking-widest z-10">Descripción *</label>
                        <input type="text" name="description" required placeholder="Escriba aquí..." class="w-full bg-gray-800 border border-gray-700 rounded-xl text-xs text-white px-4 py-3.5 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                    </div>
                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[9px] font-black text-gray-500 uppercase tracking-widest z-10">Importe *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">$</span>
                            <input type="number" step="0.01" name="amount" required value="0.00" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-xs text-white pl-8 pr-4 py-3.5 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none text-right">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="document.getElementById('modal-create-movement').classList.add('hidden')" 
                        class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-gray-400 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">
                        Cancelar
                    </button>
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-blue-900/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-2 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Detalle Caja -->
    <div id="modal-detail-register" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50 backdrop-blur-sm transition-all duration-300">
        <div class="bg-gray-900 rounded-3xl shadow-2xl p-8 w-full max-w-2xl transform transition-all border border-gray-800">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-white text-xl font-bold">Detalle</h3>
                <button onclick="document.getElementById('modal-detail-register').classList.add('hidden')" class="text-gray-500 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="bg-gray-800/50 rounded-2xl border border-gray-700 overflow-hidden">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-[11px] font-black text-gray-500 uppercase tracking-widest bg-gray-800 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4">Forma de pago</th>
                            <th class="px-6 py-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Apertura de caja</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ <?php echo e(number_format($currentRegister ? $currentRegister->opening_amount : 0, 2)); ?></td>
                        </tr>
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Efectivo</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ 0.00</td>
                        </tr>
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Débito</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ 0.00</td>
                        </tr>
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Crédito</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ 0.00</td>
                        </tr>
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Cheques</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ 0.00</td>
                        </tr>
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Depósito/Transferencia</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ 0.00</td>
                        </tr>
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-300 font-medium">Cuenta corriente</td>
                            <td class="px-6 py-4 text-right text-white font-bold">$ 0.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end mt-8">
                <button onclick="document.getElementById('modal-detail-register').classList.add('hidden')" 
                    class="px-8 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-xl font-bold text-sm transition-all active:scale-95 border border-gray-700">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal: Abrir Caja -->
    <div id="modal-open-register" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50 backdrop-blur-sm transition-all duration-300">
        <div class="bg-gray-900 rounded-3xl shadow-2xl p-8 w-full max-w-lg transform transition-all border border-gray-800">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-white text-xl font-bold">Abrir caja</h3>
                <button onclick="document.getElementById('modal-open-register').classList.add('hidden')" class="text-gray-500 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form action="<?php echo e(route('contable.caja_general.open')); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>
                <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700 mb-6">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-blue-500/10 rounded-xl text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Sucursal</p>
                            <h4 class="text-white font-bold"><?php echo e($userBranch->name ?? 'PRINCIPAL'); ?></h4>
                        </div>
                    </div>

                    <div class="relative mb-6">
                        <label class="absolute -top-2.5 left-3 px-1 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10">Monto de apertura *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">$</span>
                            <input type="number" step="0.01" name="opening_amount" required autofocus class="w-full bg-gray-800 border border-gray-700 rounded-xl text-sm text-white pl-8 pr-4 py-4 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none" placeholder="0.00">
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-yellow-500/5 rounded-2xl border border-yellow-500/10">
                        <input type="checkbox" name="take_from_accumulated" value="1" class="h-5 w-5 rounded border-gray-700 bg-gray-800 text-blue-600 focus:ring-blue-500 cursor-pointer">
                        <label class="text-xs text-yellow-200 font-bold cursor-pointer">Extraer de caja acumulada</label>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modal-open-register').classList.add('hidden')" class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-gray-400 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">Cancelar</button>
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-blue-900/40">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Cerrar Caja -->
    <div id="modal-close-register" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-[60] backdrop-blur-sm transition-all duration-300">
        <div class="bg-gray-900 rounded-[2.5rem] shadow-2xl p-10 w-full max-w-xl transform transition-all overflow-hidden relative border border-gray-800">
            <button onclick="document.getElementById('modal-close-register').classList.add('hidden')" class="absolute top-6 right-8 text-gray-500 hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>

            <?php if($currentRegister): ?>
                <div class="text-center space-y-4">
                    <h3 class="text-xl font-bold text-white tracking-tight">¿Está seguro que desea cerrar la caja actual?</h3>
                    
                    <div class="space-y-1">
                        <p class="text-sm font-bold text-blue-400">Fecha apertura: <?php echo e($currentRegister->opened_at->format('d/m/Y H:i')); ?> hs</p>
                        <p class="text-sm text-gray-400">Responsable Apertura: <?php echo e($currentRegister->user->name); ?> <?php echo e($currentRegister->user->surname); ?></p>
                        <p class="text-sm text-gray-400">Apertura $<?php echo e(number_format($currentRegister->opening_amount, 2)); ?></p>
                    </div>

                    <form action="<?php echo e(route('contable.caja_general.close', $currentRegister)); ?>" method="POST" class="mt-8">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        
                        <div class="grid grid-cols-2 gap-6 mb-10">
                            <!-- Input: Total -->
                            <div class="relative">
                                <label class="absolute -top-2 left-3 px-1 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10">Total</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-4 text-gray-500 font-bold">$</span>
                                    <input type="text" readonly value="<?php echo e(number_format($currentRegister->opening_amount, 2, '.', '')); ?>" 
                                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl text-sm font-bold text-gray-400 pl-8 pr-4 py-3.5 outline-none">
                                </div>
                            </div>

                            <!-- Input: Total Arqueo -->
                            <div class="relative">
                                <label class="absolute -top-2 left-3 px-1 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10">Total Arqueo</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-4 text-gray-400 font-bold">$</span>
                                    <input type="number" step="0.01" name="closing_amount" required autofocus 
                                        class="w-full bg-gray-800 border-2 border-blue-600 rounded-xl text-sm font-bold text-white pl-8 pr-4 py-3.5 outline-none ring-4 ring-blue-600/10 focus:border-blue-500 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-center gap-4">
                            <button type="button" onclick="document.getElementById('modal-close-register').classList.add('hidden')" 
                                class="px-8 py-3 bg-gray-800 hover:bg-gray-700 text-gray-400 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all active:scale-95 border border-gray-700">
                                Cancelar
                            </button>
                            <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all active:scale-95 shadow-lg shadow-blue-900/40 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                                Confirmar
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/contable/caja_general/index.blade.php ENDPATH**/ ?>
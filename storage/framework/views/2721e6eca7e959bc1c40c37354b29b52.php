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
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    <?php echo e(__('Estadísticas de Servicio')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Centro de Servicios</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Estadísticas</span>
                </div>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="{ 
        tab: 'productos',
        period: '7d',
        chartType: 'barras',
        get labels() {
            if (this.period === '4w') {
                return ['20/03/26', '22/03/26', '24/03/26', '26/03/26', '28/03/26', '30/03/26', '01/04/26', '03/04/26', '05/04/26', '07/04/26', '09/04/26', '11/04/26', '13/04/26', '15/04/26'];
            } else if (this.period === '4m') {
                return ['Enero', 'Febrero', 'Marzo', 'Abril'];
            } else if (this.period === '6m') {
                return ['Nov 25', 'Dic 25', 'Ene 26', 'Feb 26', 'Mar 26', 'Abr 26'];
            } else if (this.period === '12m') {
                return ['May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic', 'Ene', 'Feb', 'Mar', 'Abr'];
            }
            return ['Viernes', 'Sábado', 'Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves'];
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filters -->
            <div class="flex gap-4 mb-6">
                <select x-model="period" class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none cursor-pointer">
                    <option value="7d">Últimos 7 días</option>
                    <option value="4w">Últimas 4 semanas</option>
                    <option value="4m">Últimos 4 meses</option>
                    <option value="6m">Últimos 6 meses</option>
                    <option value="12m">Últimos 12 meses</option>
                </select>
                <select x-model="chartType" class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-32 outline-none cursor-pointer">
                    <option value="barras">Barras</option>
                    <option value="lineas">Líneas</option>
                </select>
            </div>

            <!-- Resumen: 3 Tarjetas Restauradas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-[#1f2937] overflow-hidden shadow-sm sm:rounded-xl border border-[#374151] p-6 flex items-center justify-between">
                    <div>
                        <div class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-1">Taller</div>
                        <div class="text-white text-sm font-bold mb-2">Equipos registrados</div>
                        <div class="text-3xl font-bold text-blue-500"><?php echo e($equiposCount); ?></div>
                    </div>
                     <a href="<?php echo e(route('equipment.index')); ?>" class="p-2.5 rounded-xl bg-gray-800 border border-gray-700 hover:bg-gray-700 transition cursor-pointer" title="Ver Historial de Equipos">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </a>
                </div>
                 <!-- Card 2 -->
                <div class="bg-[#1f2937] overflow-hidden shadow-sm sm:rounded-xl border border-[#374151] p-6 flex items-center justify-between">
                     <div>
                        <div class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-1">Taller</div>
                        <div class="text-white text-sm font-bold mb-2">Clientes atendidos</div>
                        <div class="text-3xl font-bold text-blue-500"><?php echo e($clientesCount); ?></div>
                    </div>
                     <a href="<?php echo e(route('clients.index')); ?>" class="p-2.5 rounded-xl bg-gray-800 border border-gray-700 hover:bg-gray-700 transition cursor-pointer" title="Ver Historial de Clientes">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </a>
                </div>
                 <!-- Card 3 -->
                <div class="bg-[#1f2937] overflow-hidden shadow-sm sm:rounded-xl border border-[#374151] p-6 flex flex-col justify-between">
                     <div>
                        <div class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-1">Encuestas</div>
                        <div class="text-white text-sm font-bold mb-2">Valoración total</div>
                    </div>
                     <div class="flex justify-end mt-4">
                        <button class="bg-[#374151] hover:bg-gray-600 border border-gray-600 text-gray-200 font-bold py-1.5 px-4 rounded-lg text-sm transition-colors">
                            Puntuación -
                        </button>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Chart 1: Cantidad de Órdenes -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200 dark:border-gray-700 p-6 relative pb-10">
                    <!-- Flex Layout for Header and Legend inside document flow to avoid overlapping -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <div class="text-gray-800 dark:text-white text-lg font-bold">Cantidad de Órdenes</div>
                        <div class="flex space-x-4 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <div class="flex items-center"><span class="w-6 h-2.5 bg-blue-600 mr-2 rounded-[2px] shadow-sm"></span> Creadas</div>
                            <div class="flex items-center"><span class="w-6 h-2.5 bg-green-600 mr-2 rounded-[2px] shadow-sm"></span> Finalizadas</div>
                            <div class="flex items-center"><span class="w-6 h-2.5 bg-red-600 mr-2 rounded-[2px] shadow-sm"></span> Garantías</div>
                        </div>
                    </div>
                    
                    <!-- Fake Chart Mockup -->
                    <div class="relative h-48 mt-4">
                        <div class="absolute inset-0 flex flex-col justify-between">
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">1.0</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.8</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.6</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.4</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.2</span></div>
                            <div class="border-t border-gray-300 dark:border-gray-600 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.0</span></div>
                        </div>
                        
                        <!-- Line Chart Simulation (Only visible when lineas is selected) -->
                        <div x-show="chartType === 'lineas'" class="absolute bottom-0 left-0 right-0 border-b-2 border-blue-500 z-10 flex justify-between" x-transition>
                            <template x-for="item in labels" :key="item">
                                <div class="w-3 h-3 bg-blue-500 rounded-full border-2 border-white shadow transform translate-y-1.5 z-20"></div>
                            </template>
                        </div>
                    </div>
                    <!-- X-Axis Labels -->
                    <div class="flex justify-between text-[9px] uppercase tracking-wider text-gray-400 font-bold mt-4">
                        <template x-for="item in labels" :key="item">
                            <span x-text="item" class="-rotate-45 transform origin-top-left inline-block whitespace-nowrap pt-2" :class="period === '4w' ? 'text-[8px] max-w-[20px]' : ''"></span>
                        </template>
                    </div>
                </div>

                <!-- Chart 2: Comparativa de órdenes por sucursales -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200 dark:border-gray-700 p-6 relative pb-10">
                    <!-- Flex Layout for Header and Legend inside document flow to avoid overlapping -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <div class="text-gray-800 dark:text-white text-lg font-bold">Comparativa de órdenes por sucursales</div>
                        <div class="flex space-x-4 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <div class="flex items-center"><span class="w-6 h-2.5 bg-blue-600 mr-2 rounded-[2px] shadow-sm"></span> Creadas</div>
                            <div class="flex items-center"><span class="w-6 h-2.5 bg-green-600 mr-2 rounded-[2px] shadow-sm"></span> Finalizadas</div>
                            <div class="flex items-center"><span class="w-6 h-2.5 bg-red-600 mr-2 rounded-[2px] shadow-sm"></span> Garantías</div>
                        </div>
                    </div>

                    <!-- Fake Chart Mockup -->
                    <div class="relative h-48 mt-4">
                        <div class="absolute inset-0 flex flex-col justify-between">
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">1.0</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.8</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.6</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.4</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.2</span></div>
                            <div class="border-t border-gray-300 dark:border-gray-600 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.0</span></div>
                        </div>
                        
                        <!-- Line Chart Simulation -->
                        <div x-show="chartType === 'lineas'" class="absolute bottom-0 left-0 right-0 border-b-2 border-blue-500 z-10 flex justify-between" x-transition>
                            <template x-for="item in labels" :key="item">
                                <div class="w-3 h-3 bg-blue-500 rounded-full border-2 border-white shadow transform translate-y-1.5 z-20"></div>
                            </template>
                        </div>
                    </div>
                    <!-- X-Axis Labels -->
                    <div class="flex justify-between text-[9px] uppercase tracking-wider text-gray-400 font-bold mt-4">
                        <template x-for="item in labels" :key="item">
                            <span x-text="item" class="-rotate-45 transform origin-top-left inline-block whitespace-nowrap pt-2" :class="period === '4w' ? 'text-[8px] max-w-[20px]' : ''"></span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Chart 3 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200 dark:border-gray-700 p-6 relative pb-10">
                    <div class="text-gray-800 dark:text-white text-lg font-bold mb-8">Valoraciones de encuestas</div>
                    <div class="relative h-48 mt-4">
                        <div class="absolute inset-0 flex flex-col justify-between">
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">1.0</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.8</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.6</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.4</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.2</span></div>
                            <div class="border-t border-gray-300 dark:border-gray-600 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-7 font-medium">0.0</span></div>
                        </div>
                        
                        <!-- Line Chart Simulation -->
                        <div x-show="chartType === 'lineas'" class="absolute bottom-0 left-0 right-0 border-b-2 border-blue-500 z-10 flex justify-between" x-transition>
                            <template x-for="item in labels" :key="item">
                                <div class="w-3 h-3 bg-blue-500 rounded-full border-2 border-white shadow transform translate-y-1.5 z-20"></div>
                            </template>
                        </div>
                    </div>
                    <!-- X-Axis Labels -->
                    <div class="flex justify-between text-[9px] uppercase tracking-wider text-gray-400 font-bold mt-4">
                        <template x-for="item in labels" :key="item">
                            <span x-text="item" class="-rotate-45 transform origin-top-left inline-block whitespace-nowrap pt-2" :class="period === '4w' ? 'text-[8px] max-w-[20px]' : ''"></span>
                        </template>
                    </div>
                </div>

                <!-- Chart 4 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200 dark:border-gray-700 p-6 relative pb-10">
                    <div class="text-gray-800 dark:text-white text-lg font-bold mb-8">Valoraciones por sucursales</div>
                    <div class="relative h-48 mt-4">
                        <div class="absolute inset-0 flex flex-col justify-between">
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">1.0</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.9</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.8</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.7</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.6</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.5</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.4</span></div>
                            <div class="border-t border-gray-200 dark:border-gray-700 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.3</span></div>
                            <div class="border-t border-gray-300 dark:border-gray-600 w-full flex items-center"><span class="text-[10px] font-mono text-gray-400 -ml-8 font-medium">0.2</span></div>
                        </div>
                        
                        <!-- Line Chart Simulation -->
                        <div x-show="chartType === 'lineas'" class="absolute bottom-0 left-0 right-0 border-b-2 border-blue-500 z-10 flex justify-between" x-transition>
                            <template x-for="item in labels" :key="item">
                                <div class="w-3 h-3 bg-blue-500 rounded-full border-2 border-white shadow transform translate-y-1.5 z-20"></div>
                            </template>
                        </div>
                    </div>
                    <!-- X-Axis Labels -->
                    <div class="flex justify-between text-[9px] uppercase tracking-wider text-gray-400 font-bold mt-4">
                        <template x-for="item in labels" :key="item">
                            <span x-text="item" class="-rotate-45 transform origin-top-left inline-block whitespace-nowrap pt-2" :class="period === '4w' ? 'text-[8px] max-w-[20px]' : ''"></span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Tabbed Reports Section -->
            <div class="w-full">
                <!-- Tab Headers -->
                <div class="flex items-end pl-2">
                    <button @click="tab = 'productos'" 
                        :class="tab === 'productos' ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-t-xl px-6 py-3 font-medium text-sm' : 'bg-gray-100 dark:bg-gray-900 text-gray-500 rounded-t-xl px-6 py-3 font-medium text-sm hover:text-gray-700 dark:hover:text-gray-300 transition-colors'">
                        Productos y servicios
                    </button>
                    <button @click="tab = 'actividad'" 
                        :class="tab === 'actividad' ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-t-xl px-6 py-3 font-medium text-sm' : 'bg-gray-100 dark:bg-gray-900 text-gray-500 rounded-t-xl px-6 py-3 font-medium text-sm hover:text-gray-700 dark:hover:text-gray-300 transition-colors'">
                        Actividad y movimientos
                    </button>
                </div>
                
                <!-- Tab Panel: Productos y servicios -->
                <div x-show="tab === 'productos'" class="bg-white dark:bg-gray-800 rounded-2xl rounded-tl-none shadow-sm border border-gray-200 dark:border-gray-700 p-8" x-cloak>
                    <h3 class="text-xl font-medium text-gray-800 dark:text-white mb-6">Reporte general</h3>
                    
                    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl p-5 mb-8 flex gap-3 text-sm text-gray-600 dark:text-gray-400 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0 text-gray-700 dark:text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        <p>Este formulario permite generar reportes de productos, servicios y adicionales aplicado a órdenes bajo un periodo de tiempo.<br>Permitiendo de esta forma saber, cual es el producto y servicio más comercializado.</p>
                    </div>

                    <!-- Report Filters Form -->
                    <div class="flex flex-wrap items-end gap-6 mb-6">
                        <!-- Sucursal -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Sucursal</label>
                            <select class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-4 py-2.5 outline-none cursor-pointer">
                                <option>Todas</option>
                                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        
                        <!-- Tipo -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Tipo</label>
                            <select class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-4 py-2.5 outline-none cursor-pointer">
                                <option>Productos</option>
                                <option>Servicios</option>
                            </select>
                        </div>
                        
                        <!-- Origen -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Origen</label>
                            <select class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-4 py-2.5 outline-none cursor-pointer">
                                <option>Catálogo</option>
                                <option>Adicionales</option>
                            </select>
                        </div>
                        
                        <!-- Desde -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Desde</label>
                            <div class="relative">
                                <input type="date" value="2026-04-01" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 py-2.5 outline-none [color-scheme:light] dark:[color-scheme:dark]">
                            </div>
                        </div>

                        <!-- Hasta -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Hasta</label>
                            <div class="relative">
                                <input type="date" value="2026-04-16" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 py-2.5 outline-none [color-scheme:light] dark:[color-scheme:dark]">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end mt-8">
                        <button class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium py-2.5 px-5 rounded-lg flex items-center gap-2 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Descargar
                        </button>
                    </div>
                </div>

                <!-- Tab Panel: Actividad y movimientos -->
                <div x-show="tab === 'actividad'" class="bg-white dark:bg-gray-800 rounded-2xl rounded-tl-none shadow-sm border border-gray-200 dark:border-gray-700 p-8" x-cloak>
                    <h3 class="text-xl font-medium text-gray-800 dark:text-white mb-6">Reporte general</h3>
                    
                    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl p-5 mb-8 flex gap-3 text-sm text-gray-600 dark:text-gray-400 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0 text-gray-700 dark:text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        <p>Este formulario permite generar reportes de órdenes diarias, por periodo o por responsable.</p>
                    </div>

                    <!-- Report Filters Form -->
                    <div class="flex flex-wrap items-end gap-6 mb-6">
                        <!-- Tipo -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Tipo</label>
                            <select class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-4 py-2.5 outline-none cursor-pointer">
                                <option>Órdenes entregadas</option>
                                <option>Movimientos de áreas</option>
                                <option>Encuestas</option>
                            </select>
                        </div>
                        
                        <!-- Técnico -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Técnico</label>
                            <select class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-4 py-2.5 outline-none cursor-pointer">
                                <option>Todos</option>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> <?php echo e($user->surname ?? ''); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        
                        <!-- Sucursal -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Sucursal</label>
                            <select class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-4 py-2.5 outline-none cursor-pointer">
                                <option>Todas</option>
                                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        
                        <!-- Desde -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Desde</label>
                            <div class="relative">
                                <input type="date" value="2026-04-01" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 py-2.5 outline-none [color-scheme:light] dark:[color-scheme:dark]">
                            </div>
                        </div>

                        <!-- Hasta -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs text-gray-400 mb-1 ml-1">Hasta</label>
                            <div class="relative">
                                <input type="date" value="2026-04-16" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 py-2.5 outline-none [color-scheme:light] dark:[color-scheme:dark]">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end mt-8">
                        <button class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium py-2.5 px-5 rounded-lg flex items-center gap-2 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Descargar
                        </button>
                    </div>
                </div>
            </div>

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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/service_center/stats/index.blade.php ENDPATH**/ ?>
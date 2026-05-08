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
     <?php $__env->slot('header', null, []); ?> <h2 class="font-semibold text-xl text-gray-200 leading-tight">Estadísticas Contables</h2> <?php $__env->endSlot(); ?>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filters -->
            <div class="flex flex-wrap gap-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Sucursal</label>
                    <select class="bg-gray-800 border border-black rounded text-gray-200 text-sm px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option>Todas</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Rango</label>
                    <select class="bg-gray-800 border border-black rounded text-gray-200 text-sm px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option>Últimos 7 días</option>
                        <option>Últimos 30 días</option>
                        <option>Este mes</option>
                        <option>Este año</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Estilo</label>
                    <select class="bg-gray-800 border border-black rounded text-gray-200 text-sm px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option>Barras</option>
                        <option>Líneas</option>
                    </select>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                    $cards = [
                        ['label' => 'Balance de Ingresos / Egresos', 'tag' => 'Contable', 'value' => $stats['balance'], 'color' => 'blue'],
                        ['label' => 'Utilidad bruta', 'tag' => 'Contable', 'value' => $stats['gross_profit'], 'color' => 'blue'],
                        ['label' => 'Utilidad bruta (Taller)', 'tag' => 'Módulo', 'value' => $stats['taller_profit'], 'color' => 'purple'],
                        ['label' => 'Utilidad bruta (Punto de venta)', 'tag' => 'Módulo', 'value' => $stats['pos_profit'], 'color' => 'purple'],
                    ];
                ?>
                <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-gray-900 border border-black rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-0.5 text-xs rounded <?php echo e($card['color'] === 'blue' ? 'bg-blue-900 text-blue-300' : 'bg-purple-900 text-purple-300'); ?> font-semibold"><?php echo e($card['tag']); ?></span>
                            <span class="text-xs text-gray-400"><?php echo e($card['label']); ?></span>
                        </div>
                        <p class="text-2xl font-bold text-white">$<?php echo e(number_format($card['value'], 2)); ?></p>
                        <div class="flex gap-2 mt-1 text-xs">
                            <span class="text-green-400">▲ $0.00</span>
                            <span class="text-red-400">▼ $0.00</span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-900 border border-black rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-medium text-gray-200">Ingresos / Egresos</h3>
                        <div class="flex gap-3 text-xs text-gray-400">
                            <span class="flex items-center gap-1"><span class="w-3 h-2 bg-green-500 rounded inline-block"></span> Ingresos</span>
                            <span class="flex items-center gap-1"><span class="w-3 h-2 bg-red-500 rounded inline-block"></span> Egresos</span>
                        </div>
                    </div>
                    <div class="h-40 flex items-end gap-1">
                        <?php $__currentLoopData = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex-1 flex flex-col items-center gap-1">
                                <div class="w-full flex gap-0.5">
                                    <div class="flex-1 bg-green-600 opacity-40 rounded-t" style="height: <?php echo e(rand(5,40)); ?>px"></div>
                                    <div class="flex-1 bg-red-600 opacity-40 rounded-t" style="height: <?php echo e(rand(5,30)); ?>px"></div>
                                </div>
                                <span class="text-xs text-gray-500"><?php echo e($day); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div class="bg-gray-900 border border-black rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-medium text-gray-200">Costo / Utilidad / Ingreso</h3>
                        <select class="bg-gray-800 border border-black rounded text-gray-200 text-xs px-2 py-1">
                            <option>Todos</option>
                        </select>
                    </div>
                    <div class="h-40 flex items-end gap-1">
                        <?php $__currentLoopData = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex-1 flex flex-col items-center gap-1">
                                <div class="w-full flex gap-0.5">
                                    <div class="flex-1 bg-red-600 opacity-40 rounded-t" style="height: <?php echo e(rand(5,35)); ?>px"></div>
                                    <div class="flex-1 bg-blue-600 opacity-40 rounded-t" style="height: <?php echo e(rand(5,40)); ?>px"></div>
                                    <div class="flex-1 bg-green-600 opacity-40 rounded-t" style="height: <?php echo e(rand(5,45)); ?>px"></div>
                                </div>
                                <span class="text-xs text-gray-500"><?php echo e($day); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Tabs -->
            <div class="bg-gray-900 border border-black rounded-lg">
                <div class="flex border-b border-black">
                    <?php $__currentLoopData = ['Comprobantes','Pagos','Conceptos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="px-6 py-3 text-sm font-medium <?php echo e($loop->first ? 'text-yellow-400 border-b-2 border-yellow-400' : 'text-gray-400'); ?>"><?php echo e($t); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="p-6 text-center text-gray-500 text-sm">Ningún dato disponible</div>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/contable/stats/index.blade.php ENDPATH**/ ?>
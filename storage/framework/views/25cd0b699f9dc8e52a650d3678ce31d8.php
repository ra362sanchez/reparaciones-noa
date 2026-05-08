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
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">Administración de Cheques</h2>
            <a href="<?php echo e(route('contable.cheques.create')); ?>" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Crear
            </a>
        </div>
     <?php $__env->endSlot(); ?>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <!-- Tabs -->
            <div class="flex border-b border-black mb-4">
                <a href="<?php echo e(route('contable.cheques.index', array_merge(request()->query(), ['type'=>'emitido']))); ?>"
                   class="px-6 py-2 text-sm font-medium transition-colors <?php echo e($type === 'emitido' ? 'text-yellow-400 border-b-2 border-yellow-400' : 'text-gray-400 hover:text-gray-200'); ?>">Emitidos</a>
                <a href="<?php echo e(route('contable.cheques.index', array_merge(request()->query(), ['type'=>'recibido']))); ?>"
                   class="px-6 py-2 text-sm font-medium transition-colors <?php echo e($type === 'recibido' ? 'text-yellow-400 border-b-2 border-yellow-400' : 'text-gray-400 hover:text-gray-200'); ?>">Recibidos</a>
            </div>

            <!-- Filters -->
            <form method="GET" action="<?php echo e(route('contable.cheques.index')); ?>" class="flex flex-wrap gap-3 mb-4">
                <input type="hidden" name="type" value="<?php echo e($type); ?>">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Desde</label>
                    <input type="date" name="from" value="<?php echo e($from); ?>" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-2 py-1">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Hasta</label>
                    <input type="date" name="to" value="<?php echo e($to); ?>" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-2 py-1">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Estado</label>
                    <select name="status" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-2 py-1">
                        <?php $__currentLoopData = ['TODOS','pendiente','cobrado','rechazado','anulado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s); ?>" <?php echo e($status === $s ? 'selected' : ''); ?>><?php echo e(strtoupper($s)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-3 py-1.5 bg-gray-700 text-gray-200 rounded text-sm hover:bg-gray-600">Filtrar</button>
                </div>
            </form>

            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <div class="p-4 border-b border-black flex justify-between items-center">
                    <h3 class="text-base font-medium text-gray-200">Lista de <?php echo e(ucfirst($type)); ?>s</h3>
                    <form method="GET" action="<?php echo e(route('contable.cheques.index')); ?>">
                        <input type="hidden" name="type" value="<?php echo e($type); ?>">
                        <input type="text" name="search" placeholder="Buscar [ENTER]" value="<?php echo e(request('search')); ?>" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-6 py-3">Número</th>
                                <th class="px-6 py-3">Cuenta</th>
                                <th class="px-6 py-3">Concepto</th>
                                <th class="px-6 py-3">F. Emisión</th>
                                <th class="px-6 py-3">F. Pago</th>
                                <th class="px-6 py-3">Estado</th>
                                <th class="px-6 py-3 text-right">Importe</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $cheques; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cheque): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $statusColors = ['pendiente'=>'text-yellow-400','cobrado'=>'text-green-400','rechazado'=>'text-red-400','anulado'=>'text-gray-500'];
                                ?>
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4 font-bold text-white"><?php echo e($cheque->number); ?></td>
                                    <td class="px-6 py-4"><?php echo e($cheque->account ?? '-'); ?></td>
                                    <td class="px-6 py-4"><?php echo e($cheque->concept ?? '-'); ?></td>
                                    <td class="px-6 py-4"><?php echo e($cheque->issue_date->format('d/m/Y')); ?></td>
                                    <td class="px-6 py-4"><?php echo e($cheque->payment_date?->format('d/m/Y') ?? '-'); ?></td>
                                    <td class="px-6 py-4 font-semibold <?php echo e($statusColors[$cheque->status] ?? ''); ?>"><?php echo e(strtoupper($cheque->status)); ?></td>
                                    <td class="px-6 py-4 text-right font-bold text-green-400">$<?php echo e(number_format($cheque->amount, 2)); ?></td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="<?php echo e(route('contable.cheques.edit', $cheque)); ?>" class="text-blue-400 hover:underline text-xs">Editar</a>
                                        <form action="<?php echo e(route('contable.cheques.destroy', $cheque)); ?>" method="POST" class="inline" onsubmit="return confirm('¿Eliminar?')">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-400 hover:underline text-xs">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="8" class="px-6 py-6 text-center text-gray-500">Ningún dato disponible</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4"><?php echo e($cheques->links()); ?></div>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/contable/cheques/index.blade.php ENDPATH**/ ?>
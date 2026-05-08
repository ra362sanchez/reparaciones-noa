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
     <?php $__env->slot('header', null, []); ?> <h2 class="font-semibold text-xl text-gray-200 leading-tight">Configuración de Contable</h2> <?php $__env->endSlot(); ?>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <?php if(session('success')): ?>
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <!-- Tabs -->
            <?php
                $tabs = [
                    'income_types'  => 'Tipos de Ingresos',
                    'expense_types' => 'Tipos de Egresos',
                    'banks'         => 'Bancos',
                    'card_types'    => 'Tarjetas',
                ];
            ?>
            <div class="flex border-b border-black mb-4">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('contable.config.index', ['tab' => $key])); ?>"
                       class="px-5 py-2.5 text-sm font-medium transition-colors <?php echo e($tab === $key ? 'text-yellow-400 border-b-2 border-yellow-400' : 'text-gray-400 hover:text-gray-200'); ?>">
                        <?php echo e($label); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Tab Content -->
            <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black">

                <?php if($tab === 'income_types'): ?>
                    <?php echo $__env->make('contable.config.partials.type_table', [
                        'title'      => 'Tipos de Ingresos',
                        'items'      => $incomeTypes,
                        'storeRoute' => 'contable.config.income_types.store',
                        'deleteRoute'=> 'contable.config.income_types.destroy',
                        'paramName'  => 'incomeType',
                        'tab'        => 'income_types',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php elseif($tab === 'expense_types'): ?>
                    <?php echo $__env->make('contable.config.partials.type_table', [
                        'title'      => 'Tipos de Egresos',
                        'items'      => $expenseTypes,
                        'storeRoute' => 'contable.config.expense_types.store',
                        'deleteRoute'=> 'contable.config.expense_types.destroy',
                        'paramName'  => 'expenseType',
                        'tab'        => 'expense_types',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php elseif($tab === 'banks'): ?>
                    <?php echo $__env->make('contable.config.partials.banks_table', ['items' => $banks], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php elseif($tab === 'card_types'): ?>
                    <?php echo $__env->make('contable.config.partials.cards_table', ['items' => $cardTypes], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/contable/config/index.blade.php ENDPATH**/ ?>
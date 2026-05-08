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
     <?php $__env->slot('header', null, []); ?> <h2 class="font-semibold text-xl text-gray-200 leading-tight">Registrar Cheque</h2> <?php $__env->endSlot(); ?>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black p-6">
            <form method="POST" action="<?php echo e(route('contable.cheques.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Tipo</label>
                        <select name="type" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="emitido">Emitido</option>
                            <option value="recibido">Recibido</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Número</label>
                        <input type="text" name="number" value="<?php echo e(old('number')); ?>" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Cuenta</label>
                        <input type="text" name="account" value="<?php echo e(old('account')); ?>" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Estado</label>
                        <select name="status" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="pendiente">Pendiente</option>
                            <option value="cobrado">Cobrado</option>
                            <option value="rechazado">Rechazado</option>
                            <option value="anulado">Anulado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">F. Emisión</label>
                        <input type="date" name="issue_date" value="<?php echo e(old('issue_date', now()->format('Y-m-d'))); ?>" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">F. Pago</label>
                        <input type="date" name="payment_date" value="<?php echo e(old('payment_date')); ?>" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Concepto</label>
                    <input type="text" name="concept" value="<?php echo e(old('concept')); ?>" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Importe ($)</label>
                    <input type="number" step="0.01" name="amount" value="<?php echo e(old('amount', 0)); ?>" required min="0" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="flex justify-end gap-2">
                    <a href="<?php echo e(route('contable.cheques.index')); ?>" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600 text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">Guardar</button>
                </div>
            </form>
        </div>
    </div></div>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/contable/cheques/create.blade.php ENDPATH**/ ?>
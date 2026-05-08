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
                    <?php echo e(__('Configuración de Cotizaciones')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Cotizaciones</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Configuración</span>
                </div>
            </div>
            <div class="flex space-x-2">
                 <!-- Header Actions if any -->
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black p-6">
                
                <h3 class="text-lg font-medium text-gray-200 mb-6 px-1">Configuración</h3>

                <!-- Top Section: Small Inputs identical to image (INSIDE THE "BANNER"/CARD) -->
                <!-- Top Section: Fieldset Style Inputs identical to image (IN A ROW) -->
                <!-- Top Section: Fieldset Style Inputs identical to image (IN A ROW) -->
                <!-- Top Section: Fieldset Style Inputs (Corrected Grid Layout & Size) -->
                <!-- Top Section: Fieldset Style Inputs (Corrected Layout: No Wrap, Spacing) -->
                <form action="<?php echo e(route('quotes.config.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="flex flex-row w-full gap-2 mb-10 items-end">
                        <!-- Validity -->
                        <fieldset class="border border-black rounded-lg px-2 pb-1 pt-1 relative h-12 flex-1 min-w-0">
                            <legend class="text-[9px] font-bold text-gray-400 px-1 ml-1 leading-none uppercase whitespace-nowrap">Tiempo de validez <span class="text-red-500">*</span></legend>
                            <div class="flex items-center justify-between h-full -mt-2">
                                 <input type="number" name="validity_days" value="<?php echo e($config['validity_days'] ?? 0); ?>" class="bg-transparent border-none text-white text-[9px] font-bold focus:ring-0 p-0 w-full h-full appearance-none">
                                 <span class="text-gray-500 text-[9px] font-bold whitespace-nowrap pr-1">Dias</span>
                            </div>
                        </fieldset>

                        <!-- Delivery Time -->
                        <fieldset class="border border-black rounded-lg px-2 pb-1 pt-1 relative h-12 flex-1 min-w-0">
                            <legend class="text-[9px] font-bold text-gray-400 px-1 ml-1 leading-none uppercase whitespace-nowrap">Tiempo de entrega <span class="text-red-500">*</span></legend>
                            <div class="flex items-center justify-between h-full -mt-2">
                                 <input type="number" name="delivery_days" value="<?php echo e($config['delivery_days'] ?? 0); ?>" class="bg-transparent border-none text-white text-[9px] font-bold focus:ring-0 p-0 w-full h-full appearance-none">
                                 <span class="text-gray-500 text-[9px] font-bold whitespace-nowrap pr-1">Dias</span>
                            </div>
                        </fieldset>

                        <!-- Signature -->
                         <fieldset class="border border-black rounded-lg px-2 pb-1 pt-1 relative h-12 flex-1 min-w-0">
                            <legend class="text-[9px] font-bold text-gray-400 px-1 ml-1 leading-none uppercase whitespace-nowrap">Solicitar Firma</legend>
                            <select name="request_signature" class="bg-transparent border-none text-white text-[9px] font-bold focus:ring-0 p-0 w-full h-full -mt-2 appearance-none">
                                <option value="yes" <?php echo e(($config['request_signature'] ?? 'yes') === 'yes' ? 'selected' : ''); ?>>Si</option>
                                <option value="no" <?php echo e(($config['request_signature'] ?? '') === 'no' ? 'selected' : ''); ?>>No</option>
                            </select>
                             <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-1 text-gray-400">
                                 <svg class="fill-current h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </fieldset>

                        <!-- Product Code -->
                         <fieldset class="border border-black rounded-lg px-2 pb-1 pt-1 relative h-12 flex-1 min-w-0">
                            <legend class="text-[9px] font-bold text-gray-400 px-1 ml-1 leading-none uppercase whitespace-nowrap">Mostrar Código</legend>
                            <select name="show_product_code" class="bg-transparent border-none text-white text-[9px] font-bold focus:ring-0 p-0 w-full h-full -mt-2 appearance-none">
                                <option value="no" <?php echo e(($config['show_product_code'] ?? 'no') === 'no' ? 'selected' : ''); ?>>No</option>
                                <option value="yes" <?php echo e(($config['show_product_code'] ?? '') === 'yes' ? 'selected' : ''); ?>>Si</option>
                            </select>
                             <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-1 text-gray-400">
                                 <svg class="fill-current h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </fieldset>

                        <!-- Discriminate IVA -->
                         <fieldset class="border border-black rounded-lg px-2 pb-1 pt-1 relative h-12 flex-1 min-w-0">
                            <legend class="text-[9px] font-bold text-gray-400 px-1 ml-1 leading-none uppercase whitespace-nowrap">Discriminar IVA</legend>
                            <select name="discriminate_iva" class="bg-transparent border-none text-white text-[9px] font-bold focus:ring-0 p-0 w-full h-full -mt-2 appearance-none">
                                <option value="no" <?php echo e(($config['discriminate_iva'] ?? 'no') === 'no' ? 'selected' : ''); ?>>No</option>
                                <option value="yes" <?php echo e(($config['discriminate_iva'] ?? '') === 'yes' ? 'selected' : ''); ?>>Si</option>
                            </select>
                             <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-1 text-gray-400">
                                 <svg class="fill-current h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </fieldset>
                    </div>

                    <!-- Three Layouts (Fieldsets) Inside Banner -->
                    <div class="space-y-6">
                        <!-- Payment Method -->
                         <fieldset class="border-2 border-black rounded-lg px-4 pb-4 pt-1 relative">
                            <legend class="text-sm font-bold text-gray-200 px-2 ml-2">Forma de pago</legend>
                            <textarea name="payment_method" class="w-full bg-transparent border-none text-gray-300 focus:ring-0 h-24 resize-none text-sm p-0 mt-1" placeholder=""><?php echo e($config['payment_method'] ?? ''); ?></textarea>
                        </fieldset>

                        <!-- Notes -->
                         <fieldset class="border-2 border-black rounded-lg px-4 pb-4 pt-1 relative">
                            <legend class="text-sm font-bold text-gray-200 px-2 ml-2">Notas</legend>
                            <textarea name="notes" class="w-full bg-transparent border-none text-gray-300 focus:ring-0 h-24 resize-none text-sm p-0 mt-1" placeholder=""><?php echo e($config['notes'] ?? ''); ?></textarea>
                        </fieldset>

                         <!-- Terms and Conditions -->
                         <fieldset class="border-2 border-black rounded-lg px-4 pb-4 pt-1 relative">
                            <legend class="text-sm font-bold text-gray-200 px-2 ml-2">Términos y condiciones</legend>
                            <textarea name="terms" class="w-full bg-transparent border-none text-gray-300 focus:ring-0 h-24 resize-none text-sm p-0 mt-1" placeholder=""><?php echo e($config['terms'] ?? ''); ?></textarea>
                        </fieldset>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            Guardar
                        </button>
                    </div>
                </form>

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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/quotes/config.blade.php ENDPATH**/ ?>
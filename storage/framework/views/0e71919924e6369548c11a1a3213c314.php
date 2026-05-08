<div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden shadow-2xl max-w-lg w-full mx-auto" x-data="{ activeTab: 'stock' }">
    <!-- Header -->
    <div class="px-5 py-4 border-b border-gray-800 flex justify-between items-center">
        <h3 class="text-sm font-bold text-white">Ficha de producto</h3>
        <button onclick="window.dispatchEvent(new CustomEvent('close-product-modal'))" class="p-1.5 hover:bg-gray-800 text-gray-500 hover:text-white rounded-lg transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Product Info -->
    <div class="p-5">
        <div class="flex gap-4 mb-5">
            <!-- Product Icon -->
            <div class="w-16 h-16 bg-gray-800 rounded-xl border border-gray-700 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <!-- Product Details -->
            <div class="min-w-0">
                <h4 class="text-sm font-bold text-white leading-tight uppercase"><?php echo e($product->name); ?></h4>
                <div class="mt-1 space-y-0.5 text-[11px] text-gray-400">
                    <p>Cód. barra: <span class="text-gray-300 font-mono"><?php echo e($product->barcode ?? 'N/A'); ?></span></p>
                    <p>Cód. producto: <span class="text-gray-300"><?php echo e($product->id); ?></span></p>
                    <p>Stock Global: <span class="text-white font-bold"><?php echo e(number_format($product->stock, 0)); ?></span></p>
                    <p>Precio venta: <span class="text-green-400 font-bold">$<?php echo e(number_format($product->selling_price, 2)); ?></span></p>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-gray-800 mb-4">
            <button @click="activeTab = 'stock'"
                :class="activeTab === 'stock' ? 'text-blue-400 border-blue-400' : 'text-gray-500 border-transparent hover:text-gray-300'"
                class="px-4 py-2 text-xs font-bold border-b-2 transition-colors">
                Stock
            </button>
            <button @click="activeTab = 'info'"
                :class="activeTab === 'info' ? 'text-blue-400 border-blue-400' : 'text-gray-500 border-transparent hover:text-gray-300'"
                class="px-4 py-2 text-xs font-bold border-b-2 transition-colors">
                Detalles
            </button>
        </div>

        <!-- Stock Tab -->
        <div x-show="activeTab === 'stock'" x-transition>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="text-left py-2 text-xs font-bold text-gray-500 uppercase">Sucursal</th>
                        <th class="text-right py-2 text-xs font-bold text-gray-500 uppercase">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors">
                        <td class="py-2.5 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-500 shrink-0"></span>
                            <span class="text-gray-300 text-xs"><?php echo e($branch->name); ?></span>
                        </td>
                        <td class="py-2.5 text-right text-white font-bold text-xs"><?php echo e(number_format($branch->branch_stock ?? 0, 0)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <!-- Info Tab -->
        <div x-show="activeTab === 'info'" x-transition>
            <div class="space-y-3">
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Categoría</span>
                    <span class="text-gray-200 font-bold"><?php echo e($product->category->name ?? 'General'); ?></span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">SKU</span>
                    <span class="text-gray-200 font-mono"><?php echo e($product->sku ?? 'N/A'); ?></span>
                </div>
                <?php if($product->color): ?>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Color</span>
                    <span class="text-gray-200"><?php echo e($product->color); ?></span>
                </div>
                <?php endif; ?>
                <?php if($product->design): ?>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Diseño</span>
                    <span class="text-gray-200"><?php echo e($product->design); ?></span>
                </div>
                <?php endif; ?>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Unidad</span>
                    <span class="text-gray-200"><?php echo e($product->purchase_unit ?? 'PZA'); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/products/show.blade.php ENDPATH**/ ?>
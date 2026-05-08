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
                    <?php echo e(__('Editar Producto')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Productos</span>
                    <span class="mx-1">›</span>
                    <a href="<?php echo e(route('products.index.index')); ?>" class="hover:text-yellow-500">Administrar</a>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Editar</span>
                </div>
            </div>
            <a href="<?php echo e(route('products.index.index')); ?>" class="inline-flex items-center px-3 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg text-sm border border-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8" x-data="productForm()">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <form method="POST" action="<?php echo e(route('products.index.update', $product)); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- Tabs: Producto / Stock -->
                <div class="bg-gray-900 rounded-lg shadow-xl border border-black overflow-hidden" x-data="{ activeTab: 'producto' }">

                    <!-- Tab Headers -->
                    <div class="flex border-b border-black">
                        <button type="button" @click="activeTab = 'producto'"
                            :class="activeTab === 'producto'
                                ? 'bg-gray-900 text-gray-200 border-b-2 border-blue-500'
                                : 'bg-gray-800 text-gray-400 hover:text-gray-200'"
                            class="px-6 py-3.5 text-sm font-medium transition-colors focus:outline-none">
                            Producto
                        </button>
                        <button type="button" @click="activeTab = 'stock'"
                            :class="activeTab === 'stock'
                                ? 'bg-gray-900 text-gray-200 border-b-2 border-blue-500'
                                : 'bg-gray-800 text-gray-400 hover:text-gray-200'"
                            class="px-6 py-3.5 text-sm font-medium transition-colors focus:outline-none">
                            Stock
                        </button>
                    </div>

                    <!-- Tab: Producto -->
                    <div x-show="activeTab === 'producto'" class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre -->
                        <div class="relative mt-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Nombre <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="<?php echo e(old('name', $product->name)); ?>" required class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3">
                        </div>
                        <!-- Código de Barras -->
                        <div class="relative mt-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Código de Barras</label>
                            <input type="text" name="barcode" value="<?php echo e(old('barcode', $product->barcode)); ?>" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3">
                        </div>
                        <!-- Categoría -->
                        <div class="relative mt-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Categoría <span class="text-red-500">*</span></label>
                            <select name="category_id" id="cat_select" onchange="autoGenerarSKU()" required class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 appearance-none">
                                <option value="" data-desc="">Seleccionar Categoría</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" data-desc="<?php echo e($category->description); ?>" <?php echo e(old('category_id', $product->category_id) == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                        <!-- Marca -->
                        <div class="relative mt-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Marca</label>
                            <select name="brand_id" id="brand_select" onchange="autoGenerarSKU()" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 appearance-none">
                                <option value="">Sin marca</option>
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($brand->id); ?>" <?php echo e(old('brand_id', $product->brand_id) == $brand->id ? 'selected' : ''); ?>><?php echo e($brand->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                        <!-- Color -->
                        <div class="relative mt-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Color</label>
                            <input type="text" name="color" value="<?php echo e(old('color', $product->color)); ?>" placeholder="Color" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3">
                        </div>
                        <!-- Diseño -->
                        <div class="relative mt-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Diseño</label>
                            <input type="text" name="design" value="<?php echo e(old('design', $product->design)); ?>" placeholder="diseño" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3">
                        </div>
                        <!-- SKU -->
                        <div class="relative mt-2 md:col-span-2">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2 flex items-center gap-1">
                                SKU
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </label>
                            <input type="text" name="sku" id="sku_field" value="<?php echo e(old('sku', $product->sku)); ?>" placeholder="Selecciona categoría y marca, luego presiona Generar" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 pr-28 font-mono tracking-widest">
                            <button type="button" id="btn_generar_sku" onclick="generarSKU()" class="absolute right-2 top-1/2 -translate-y-1/2 px-3 py-1 bg-blue-700 hover:bg-blue-600 text-white text-xs rounded border border-blue-600 transition font-medium">
                                ⚡ Generar
                            </button>
                        </div>
                    </div>

                    <!-- Tab: Stock -->
                    <div x-show="activeTab === 'stock'" class="p-6 space-y-6">

                        <!-- Info note -->
                        <div class="flex items-center gap-3 p-4 bg-gray-800/10 rounded-lg border border-gray-800/50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-gray-400 font-medium tracking-tight">
                                Define la cantidad de stock inicial, mínima y máxima para cada sucursal de manera independiente.
                            </p>
                        </div>

                        <!-- Branches table -->
                        <div class="rounded-lg border border-gray-700 overflow-hidden">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-700 bg-gray-800/80">
                                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-200">Sucursal</th>
                                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-200 w-32">Stock Actual</th>
                                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-200 w-32">Stock Mín.</th>
                                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-200 w-32">Stock Máx.</th>
                                        <th class="px-6 py-4 w-24"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="border-b border-gray-700/50 hover:bg-gray-800/30 transition">
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <span class="text-gray-200 font-bold text-sm uppercase tracking-tight"><?php echo e($branch->name); ?></span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <input type="number" name="branches[<?php echo e($branch->id); ?>][stock]" value="<?php echo e(old('branches.'.$branch->id.'.stock', $branch->stock ?? 0)); ?>" min="0" step="0.01"
                                                class="w-full bg-gray-900 border border-gray-700 text-gray-200 text-sm rounded-lg text-right outline-none p-2 focus:ring-1 focus:ring-blue-500 transition shadow-inner">
                                        </td>
                                        <td class="px-4 py-4">
                                            <input type="number" name="branches[<?php echo e($branch->id); ?>][min_stock]" value="<?php echo e(old('branches.'.$branch->id.'.min_stock', $branch->min_stock ?? 0)); ?>" min="0" step="0.01"
                                                class="w-full bg-gray-900 border border-gray-700 text-gray-200 text-sm rounded-lg text-right outline-none p-2 focus:ring-1 focus:ring-blue-500 transition shadow-inner">
                                        </td>
                                        <td class="px-4 py-4">
                                            <input type="number" name="branches[<?php echo e($branch->id); ?>][max_stock]" value="<?php echo e(old('branches.'.$branch->id.'.max_stock', $branch->max_stock)); ?>" placeholder="0.00" min="0" step="0.01"
                                                class="w-full bg-gray-900 border border-gray-700 text-gray-200 text-sm rounded-lg text-right outline-none p-2 focus:ring-1 focus:ring-blue-500 transition shadow-inner">
                                        </td>
                                        <td class="px-4 py-4 text-right">
                                            <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-700 hover:bg-gray-600 text-gray-200 text-[10px] font-black uppercase tracking-widest rounded-lg transition border border-gray-600">
                                                <span class="text-blue-500 font-black">#</span>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-500 text-sm">No hay sucursales registradas</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Info note -->

                        <hr class="border-gray-700">

                        <!-- Información de Compra -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-300 mb-4">Información de Compra</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Unidad de Compra</label>
                                    <select name="purchase_unit" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 appearance-none">
                                        <?php $__currentLoopData = ['Unidad/es', 'Caja/s', 'Paquete/s', 'Par/es', 'Rollo/s', 'Litro/s' , 'Kilo/s', 'Metro/s']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($unit); ?>" <?php echo e(old('purchase_unit', $product->purchase_unit) == $unit ? 'selected' : ''); ?>><?php echo e($unit); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                        <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                    </div>
                                </div>
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Cantidad por pack</label>
                                    <input type="number" name="pack_quantity" value="<?php echo e(old('pack_quantity', $product->pack_quantity)); ?>" min="0" step="0.01" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3">
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-700">

                        <!-- Datos Económicos -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-300 mb-4">Datos económicos</h4>
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                <!-- Precio Costo -->
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Precio costo</label>
                                    <div class="flex items-center bg-gray-800 border border-gray-700 rounded-lg overflow-hidden focus-within:ring-1 focus-within:ring-blue-500">
                                        <span class="px-2 text-gray-400 text-sm border-r border-gray-700">$</span>
                                        <input type="number" name="cost_price" x-model="costPrice" @input="recalculate()" step="0.01" min="0" class="flex-1 bg-gray-800 text-gray-200 text-sm outline-none p-2.5 w-full">
                                    </div>
                                </div>
                                <!-- Ganancia % -->
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2 flex items-center gap-0.5">
                                        Ganancia
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </label>
                                    <div class="flex items-center bg-gray-800 border border-gray-700 rounded-lg overflow-hidden focus-within:ring-1 focus-within:ring-blue-500">
                                        <input type="number" name="profit_margin" x-model="profitMargin" @input="recalculate()" step="0.001" min="0" class="flex-1 bg-gray-800 text-gray-200 text-sm outline-none p-2.5 w-full">
                                        <span class="px-2 text-gray-400 text-sm border-l border-gray-700">%</span>
                                    </div>
                                </div>
                                <!-- Precio sin IVA -->
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Precio sin IVA</label>
                                    <div class="flex items-center bg-gray-800 border border-gray-700 rounded-lg overflow-hidden">
                                        <span class="px-2 text-gray-400 text-sm border-r border-gray-700">$</span>
                                        <input type="number" name="price_without_tax" :value="priceWithoutTax.toFixed(2)" readonly class="flex-1 bg-gray-800/50 text-gray-300 text-sm outline-none p-2.5 w-full cursor-not-allowed">
                                    </div>
                                </div>
                                <!-- IVA -->
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">IVA</label>
                                    <select name="tax_rate" x-model="taxRate" @change="recalculate()" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 appearance-none">
                                        <option value="0">0%</option>
                                        <option value="10.5">10.5%</option>
                                        <option value="21">21%</option>
                                        <option value="27">27%</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                                        <svg class="fill-current h-3 w-3" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                    </div>
                                </div>
                                <!-- Precio Final -->
                                <div class="relative mt-2">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Precio final</label>
                                    <div class="flex items-center bg-gray-800 border border-blue-600/50 rounded-lg overflow-hidden">
                                        <span class="px-2 text-gray-400 text-sm border-r border-gray-700">$</span>
                                        <input type="number" name="final_price" :value="finalPrice.toFixed(2)" readonly class="flex-1 bg-gray-800/50 text-blue-300 text-sm font-medium outline-none p-2.5 w-full cursor-not-allowed">
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="selling_price" :value="finalPrice.toFixed(2)">
                        </div>

                    </div>

                </div>

                <!-- Footer Actions -->
                <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-6 border-t border-gray-800">
                    <div class="flex items-center gap-2">
                        <!-- Empty space or option for edit if needed -->
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="<?php echo e(route('products.index.index')); ?>" class="px-8 py-2.5 bg-gray-200 hover:bg-white text-gray-800 rounded-lg text-sm font-black uppercase tracking-widest transition shadow-sm">
                            Cancelar
                        </a>
                        <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-black uppercase tracking-widest rounded-lg text-sm flex items-center gap-2 transition shadow-lg shadow-blue-900/20 active:translate-y-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            Guardar cambios
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        function productForm() {
            return {
                costPrice: <?php echo e(old('cost_price', $product->cost_price)); ?>,
                profitMargin: <?php echo e(old('profit_margin', $product->profit_margin)); ?>,
                taxRate: <?php echo e(floatval(str_replace('%', '', $product->tax_rate))); ?>,

                get priceWithoutTax() {
                    const cost = parseFloat(this.costPrice) || 0;
                    const margin = parseFloat(this.profitMargin) || 0;
                    return cost * (1 + margin / 100);
                },

                get finalPrice() {
                    const tax = parseFloat(this.taxRate) || 0;
                    return this.priceWithoutTax * (1 + tax / 100);
                },

                recalculate() {}
            }
        }

        // ── SKU Generation ───────────────────────────────────────────
        let skuTimer = null;

        function autoGenerarSKU() {
            clearTimeout(skuTimer);
            skuTimer = setTimeout(() => generarSKU(), 300);
        }

        async function generarSKU() {
            const catSelect   = document.getElementById('cat_select');
            const brandSelect = document.getElementById('brand_select');
            const skuField    = document.getElementById('sku_field');
            const btn         = document.getElementById('btn_generar_sku');

            const selectedOpt = catSelect.options[catSelect.selectedIndex];
            const categoryCode = selectedOpt?.dataset?.desc || '';
            const brandText    = brandSelect.options[brandSelect.selectedIndex]?.text || '';

            if (!catSelect.value || !categoryCode.trim()) {
                skuField.placeholder = 'Selecciona categoría y marca para generar SKU';
                return;
            }

            if (btn) { btn.disabled = true; btn.textContent = '...'; }

            try {
                const params = new URLSearchParams({
                    category_code: categoryCode,
                    brand_name:    brandText === 'Sin marca' ? '' : brandText,
                });

                const res  = await fetch(`<?php echo e(route('products.index.generate_sku')); ?>?${params}`, {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
                });
                const data = await res.json();

                skuField.value = data.sku;
                skuField.style.borderColor = '#3b82f6';
                setTimeout(() => { skuField.style.borderColor = ''; }, 1500);
            } catch(e) {
                console.error('Error generando SKU', e);
            } finally {
                if (btn) { btn.disabled = false; btn.innerHTML = '⚡ Generar'; }
            }
        }

    </script>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/products/edit.blade.php ENDPATH**/ ?>
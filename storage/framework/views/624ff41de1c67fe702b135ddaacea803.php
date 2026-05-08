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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    <?php echo e(__('Administración de Productos')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Productos</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Administrar</span>
                </div>
            </div>
            <div class="flex space-x-2">
                 <a href="#" class="inline-flex items-center px-4 py-2 bg-gray-700 border border-black rounded-md font-semibold text-xs text-gray-200 uppercase tracking-widest hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Exportar
                </a>
                <a href="<?php echo e(route('products.index.create')); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    + Crear
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="{ 
        showModal: false, 
        modalContent: '',
        loading: false,
        openProductModal(id) {
            this.showModal = true;
            this.loading = true;
            this.modalContent = '';
            fetch(`/productos/administrar/${id}`)
                .then(response => response.text())
                .then(html => {
                    this.modalContent = html;
                    this.loading = false;
                });
        }
    }" @close-product-modal.window="showModal = false">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filters (Optional, based on common UI) -->
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black mb-6 p-4">
                <h3 class="text-sm font-medium text-gray-400 mb-3">Filtros</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                     <div>
                        <select class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                            <option>Categorías (Todas)</option>
                            <!-- Iterate categories here -->
                        </select>
                    </div>
                     <div>
                        <select class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                            <option>Proveedor (Todos)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                
                <!-- List Header -->
                <div class="p-4 border-b border-black flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-200">Listado</h3>
                    <div class="flex space-x-2">
                         <div class="relative">
                            <input type="text" placeholder="Buscar [ENTER]" class="bg-gray-800 text-gray-300 border border-black rounded-md py-1 px-3 text-sm focus:outline-none focus:border-yellow-500">
                             <span class="absolute right-2 top-1.5 text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                        </div>
                         <?php if (isset($component)) { $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toolbar-icons','data' => ['exportRoute' => 'products.export']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toolbar-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exportRoute' => 'products.export']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3)): ?>
<?php $attributes = $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3; ?>
<?php unset($__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3)): ?>
<?php $component = $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3; ?>
<?php unset($__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3); ?>
<?php endif; ?>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3">Cód. Barra</th>
                                <th scope="col" class="px-6 py-3">Producto</th>
                                <th scope="col" class="px-6 py-3">Color</th>
                                <th scope="col" class="px-6 py-3">Diseño</th>
                                <th scope="col" class="px-6 py-3">Categoría</th>
                                <th scope="col" class="px-6 py-3 text-right">Stock</th>
                                <th scope="col" class="px-6 py-3 text-right">Precio</th>
                                <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4"><?php echo e($product->barcode ?? '-'); ?></td>
                                    <td class="px-6 py-4 font-medium text-gray-200"><?php echo e($product->name); ?></td>
                                    <td class="px-6 py-4"><?php echo e($product->color ?? '-'); ?></td>
                                    <td class="px-6 py-4"><?php echo e($product->design ?? '-'); ?></td>
                                    <td class="px-6 py-4"><?php echo e($product->category->name ?? '-'); ?></td>
                                    <td class="px-6 py-4 text-right">
                                         <span class="<?php echo e($product->stock <= 5 ? 'text-red-500 font-bold' : ''); ?>">
                                            <?php echo e($product->stock); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">$<?php echo e(number_format($product->selling_price, 2)); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-3">
                                            <!-- Editar -->
                                            <a href="<?php echo e(route('products.index.edit', $product)); ?>" class="text-blue-500 hover:text-blue-400 p-1 rounded-full hover:bg-blue-500/10 transition" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            
                                            <!-- Eliminar -->
                                            <form id="delete-form-<?php echo e($product->id); ?>" action="<?php echo e(route('products.index.destroy', $product)); ?>" method="POST" class="inline-block">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="button" 
                                                    onclick="confirmDelete(<?php echo e($product->id); ?>, '<?php echo e($product->name); ?>')"
                                                    class="text-red-500 hover:text-white p-2 rounded-lg hover:bg-red-600 transition-all duration-300 shadow-sm hover:shadow-red-500/50 border border-transparent hover:border-red-500" 
                                                    title="Eliminar Producto">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>

                                            <!-- Código de Barras -->
                                            <a href="<?php echo e(route('products.index.barcode', $product)); ?>" target="_blank" class="text-yellow-500 hover:text-white p-2 rounded-lg hover:bg-yellow-600 transition-all duration-300 shadow-sm hover:shadow-yellow-500/50 border border-transparent hover:border-yellow-500" title="Imprimir Etiqueta / Código de Barras">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                            </a>

                                            <!-- Bolsa de Compra (Ficha de Producto) -->
                                            <button @click="openProductModal(<?php echo e($product->id); ?>)" 
                                                class="text-green-500 hover:text-white p-2 rounded-lg hover:bg-green-600 transition-all duration-300 shadow-sm hover:shadow-green-500/50 border border-transparent hover:border-green-500" 
                                                title="Ver Ficha de Producto">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 118 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-gray-500 bg-gray-800">
                                        Ningún dato disponible
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <!-- Cierre de py-12 movido para incluir el modal -->

    <!-- Product Detail Modal -->
    <div x-show="showModal" 
        class="fixed inset-0 z-50 overflow-y-auto" 
        x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" 
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 transition-opacity bg-black/60 backdrop-blur-sm" 
                @click="showModal = false">
            </div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="showModal" 
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="inline-block align-middle transition-all transform w-full max-w-2xl">
                
                <!-- Loading State -->
                <div x-show="loading" class="bg-white rounded-xl p-12 shadow-2xl flex flex-col items-center justify-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                    <p class="text-gray-500 font-medium">Cargando ficha de producto...</p>
                </div>

                <!-- Modal Content -->
                <div x-show="!loading" x-html="modalContent"></div>
            </div>
        </div>
        </div>
    </div>
    <script>
        function confirmDelete(id, name) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: `El producto "${name}" será eliminado permanentemente.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#374151',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#111827',
                color: '#f3f4f6',
                customClass: {
                    popup: 'border border-gray-700 rounded-xl shadow-2xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/products/index.blade.php ENDPATH**/ ?>
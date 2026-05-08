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
                    <?php echo e(__('Administración de Refacciones')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Refacciones</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Administrar</span>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="<?php echo e(route('parts.create')); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    + Crear Refacción
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="{
        search: '',
        categoryFilter: '',
        get filteredParts() {
            return Array.from(document.querySelectorAll('tbody tr[data-part]')).forEach(row => {
                const name = row.dataset.name?.toLowerCase() || '';
                const barcode = row.dataset.barcode?.toLowerCase() || '';
                const sku = row.dataset.sku?.toLowerCase() || '';
                const category = row.dataset.category?.toLowerCase() || '';
                const s = this.search.toLowerCase();
                const matchesSearch = !s || name.includes(s) || barcode.includes(s) || sku.includes(s);
                const matchesCat = !this.categoryFilter || category === this.categoryFilter.toLowerCase();
                row.style.display = (matchesSearch && matchesCat) ? '' : 'none';
            });
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <?php if(session('success')): ?>
                <div class="mb-4 p-4 bg-green-900/50 border border-green-600 rounded-lg text-green-400 text-sm">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black mb-6 p-4">
                <h3 class="text-sm font-medium text-gray-400 mb-3">Filtros</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" x-model="search" @input="filteredParts" placeholder="Buscar por nombre, código o SKU..."
                            class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <select x-model="categoryFilter" @change="filteredParts"
                            class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="">Categorías (Todas)</option>
                            <?php $categories = \App\Models\Category::where('status', true)->orderBy('name')->get(); ?>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->name); ?>"><?php echo e($cat->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">

                <!-- List Header -->
                <div class="p-4 border-b border-black flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-200">Listado de Refacciones</h3>
                    <span class="text-xs text-gray-500"><?php echo e(count($parts)); ?> registro(s)</span>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3">SKU</th>
                                <th scope="col" class="px-6 py-3">Cód. Barra</th>
                                <th scope="col" class="px-6 py-3">Refacción</th>
                                <th scope="col" class="px-6 py-3">Marca</th>
                                <th scope="col" class="px-6 py-3">Modelo Compatible</th>
                                <th scope="col" class="px-6 py-3">Calidad</th>
                                <th scope="col" class="px-6 py-3">Categoría</th>
                                <th scope="col" class="px-6 py-3 text-right">Stock</th>
                                <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800"
                                    data-part="<?php echo e($part->id); ?>"
                                    data-name="<?php echo e($part->name); ?>"
                                    data-barcode="<?php echo e($part->barcode); ?>"
                                    data-sku="<?php echo e($part->sku); ?>"
                                    data-category="<?php echo e($part->category->name ?? ''); ?>">
                                    <td class="px-6 py-4 font-mono text-xs text-yellow-500"><?php echo e($part->sku ?? '-'); ?></td>
                                    <td class="px-6 py-4 text-xs"><?php echo e($part->barcode ?? '-'); ?></td>
                                    <td class="px-6 py-4 font-medium text-gray-200"><?php echo e($part->name); ?></td>
                                    <td class="px-6 py-4"><?php echo e($part->brand ?? '-'); ?></td>
                                    <td class="px-6 py-4"><?php echo e($part->compatible_model ?? '-'); ?></td>
                                    <td class="px-6 py-4">
                                        <?php if($part->quality): ?>
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                <?php echo e($part->quality === 'Original' ? 'bg-green-900/50 text-green-400 border border-green-700' : ''); ?>

                                                <?php echo e($part->quality === 'Genérica' ? 'bg-yellow-900/50 text-yellow-400 border border-yellow-700' : ''); ?>

                                                <?php echo e($part->quality === 'Premium' ? 'bg-blue-900/50 text-blue-400 border border-blue-700' : ''); ?>

                                                <?php echo e(!in_array($part->quality, ['Original', 'Genérica', 'Premium']) ? 'bg-gray-800 text-gray-400 border border-gray-700' : ''); ?>

                                            "><?php echo e($part->quality); ?></span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4"><?php echo e($part->category->name ?? '-'); ?></td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="<?php echo e($part->stock <= ($part->min_stock ?: 5) ? 'text-red-500 font-bold' : ''); ?>">
                                            <?php echo e($part->stock); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <!-- Editar -->
                                            <a href="<?php echo e(route('parts.edit', $part)); ?>" class="text-blue-500 hover:text-white p-2 rounded-lg hover:bg-blue-600 transition-all duration-300 border border-transparent hover:border-blue-500" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>

                                            <!-- Eliminar -->
                                            <form id="delete-part-<?php echo e($part->id); ?>" action="<?php echo e(route('parts.destroy', $part)); ?>" method="POST" class="inline-block">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="button"
                                                    onclick="confirmDeletePart(<?php echo e($part->id); ?>, '<?php echo e($part->name); ?>')"
                                                    class="text-red-500 hover:text-white p-2 rounded-lg hover:bg-red-600 transition-all duration-300 border border-transparent hover:border-red-500"
                                                    title="Eliminar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="9" class="px-6 py-8 text-center text-gray-500 bg-gray-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" /></svg>
                                        <p class="font-medium">No hay refacciones registradas</p>
                                        <p class="text-sm mt-1">Crea tu primera refacción con el botón "+ Crear Refacción"</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDeletePart(id, name) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: `La refacción "${name}" será eliminada permanentemente.`,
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
                    document.getElementById('delete-part-' + id).submit();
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/parts/index.blade.php ENDPATH**/ ?>
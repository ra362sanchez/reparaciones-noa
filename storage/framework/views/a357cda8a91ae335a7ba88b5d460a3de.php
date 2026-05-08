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
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                <?php echo e(__('Categorías de Servicios')); ?>

            </h2>
            <button x-data @click="$dispatch('open-category-modal')" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-black uppercase tracking-widest text-xs transition-all shadow-lg shadow-blue-900/20 active:translate-y-0.5">
                + Crear Categoría
            </button>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="categoryPage()" @open-category-modal.window="openModal()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <?php if(session('success')): ?>
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded-xl text-sm font-medium">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <!-- Search -->
                <div class="p-6 border-b border-black flex justify-between items-center">
                    <h3 class="text-base font-medium text-gray-200">Listado</h3>
                    <form method="GET" action="<?php echo e(route('service_categories.index')); ?>">
                        <input type="text" name="search" placeholder="Buscar [ENTER]" value="<?php echo e(request('search')); ?>"
                               class="bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-2 focus:ring-yellow-500/20 focus:border-yellow-500 px-4 py-2 transition-all">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-8 py-4 font-black tracking-widest">Nombre</th>
                                <th class="px-8 py-4 text-right font-black tracking-widest">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-gray-900 hover:bg-gray-800/50 transition-colors group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="p-2 bg-gray-800 rounded-lg text-gray-500 group-hover:text-blue-400 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                </svg>
                                            </div>
                                            <span class="font-bold text-gray-100 uppercase tracking-tight"><?php echo e($category->name); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex justify-end gap-1">
                                            <button @click="editCategory({ id: <?php echo e($category->id); ?>, name: '<?php echo e(addslashes($category->name)); ?>' })" class="p-2 bg-blue-600/10 border border-blue-500/30 rounded-lg text-blue-400 hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </button>
                                            <button @click="confirmDelete(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>')" class="p-2 bg-red-600/10 border border-red-500/30 rounded-lg text-red-500 hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Eliminar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="2" class="px-8 py-10 text-center text-gray-500">Ninguna categoría encontrada</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-black"><?php echo e($categories->links()); ?></div>
            </div>
        </div>

        <!-- Create / Edit Modal -->
        <div x-show="showModal" style="display:none;" class="fixed inset-0 z-[60] flex items-center justify-center p-4 shadow-3xl" x-cloak>
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>
            
            <div x-show="showModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative bg-gray-900 rounded-3xl shadow-4xl w-full max-w-md overflow-hidden flex flex-col border border-gray-800">
                
                <form :action="editing ? `<?php echo e(url('servicios-categorias')); ?>/${form.id}` : `<?php echo e(route('service_categories.store')); ?>`" method="POST">
                    <?php echo csrf_field(); ?>
                    <template x-if="editing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="p-8 pb-4">
                        <h3 class="text-2xl font-black text-white tracking-tight mb-2" x-text="editing ? 'Editar Categoría' : 'Nueva Categoría'"></h3>
                        <p class="text-sm text-gray-500 leading-relaxed mb-6">Define un nombre claro para organizar tus servicios adecuadamente.</p>
                        
                        <div class="space-y-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 ml-1">Nombre de la Categoría</label>
                            <input type="text" name="name" x-model="form.name" required placeholder="Ej: Cambio de Pantalla"
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl text-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all px-5 py-4 text-sm font-bold placeholder-gray-600">
                        </div>
                    </div>

                    <div class="p-8 pt-6 flex gap-3 bg-gray-900/50">
                        <button type="button" @click="showModal = false" class="flex-1 px-6 py-4 bg-gray-800 hover:bg-gray-700 text-gray-400 hover:text-white rounded-2xl font-black uppercase tracking-widest text-xs transition-all">
                            Cancelar
                        </button>
                        <button type="submit" class="flex-1 px-6 py-4 bg-blue-600 hover:bg-blue-500 text-white rounded-2xl font-black uppercase tracking-widest text-xs transition-all shadow-lg shadow-blue-900/40">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Modal -->
        <div x-show="showDeleteModal" style="display:none;" class="fixed inset-0 z-[70] flex items-center justify-center p-4" x-cloak>
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" @click="showDeleteModal = false"></div>
            <div x-show="showDeleteModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative bg-gray-900 rounded-3xl shadow-4xl w-full max-w-sm z-10 overflow-hidden border border-gray-800">
                
                <div class="p-8 text-center">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 bg-red-950/30 border border-red-500/20 rounded-3xl rotate-6 transform transition-transform hover:rotate-0">
                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-white mb-2 uppercase tracking-tighter">¿Eliminar Categoría?</h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-1">Borrarás permanentemente: <br><span class="text-red-400 font-black" x-text="categoryName"></span></p>
                    <p class="text-[10px] text-red-500/50 font-black uppercase tracking-widest mt-2">Esta acción no se puede deshacer</p>
                </div>

                <div class="p-8 pt-0 flex gap-3">
                    <button @click="showDeleteModal = false" class="flex-1 px-6 py-4 bg-gray-800 hover:bg-gray-700 text-gray-400 font-black uppercase tracking-widest text-xs rounded-2xl transition-all">
                        No, Salir
                    </button>
                    <form :action="deleteUrl" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="w-full px-6 py-4 bg-red-600 hover:bg-red-500 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-lg shadow-red-900/40 transition-all">
                            Sí, Borrar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function categoryPage() {
            return {
                showModal: false,
                editing: false,
                showDeleteModal: false,
                categoryName: '',
                deleteUrl: '',
                form: {
                    id: null,
                    name: ''
                },
                openModal() {
                    this.editing = false;
                    this.form = { id: null, name: '' };
                    this.showModal = true;
                },
                editCategory(category) {
                    this.editing = true;
                    this.form = { id: category.id, name: category.name };
                    this.showModal = true;
                },
                confirmDelete(id, name) {
                    this.categoryName = name;
                    this.deleteUrl = `<?php echo e(url('servicios-categorias')); ?>/${id}`;
                    this.showDeleteModal = true;
                }
            };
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/services/categories/index.blade.php ENDPATH**/ ?>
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
                    <?php echo e(__('Administración de Servicios')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-blue-400 transition">Principal</a>
                    <span class="mx-0.5">›</span>
                    <span class="text-blue-400 font-medium">Servicios</span>
                </div>
            </div>
            <div class="flex gap-2">
                <button x-data @click="$dispatch('open-service-modal')" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-black uppercase tracking-widest text-xs transition-all shadow-lg shadow-blue-900/20 active:translate-y-0.5 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Crear Servicio
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8" x-data="servicePage()" @open-service-modal.window="openModal()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                
                <!-- Table Header -->
                <div class="p-6 border-b border-black flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-200">Listado</h3>
                    <form method="GET" action="<?php echo e(route('services.index')); ?>" class="flex gap-3 items-center">
                        <!-- Category Filter -->
                        <div class="relative flex items-center group">
                            <div class="absolute left-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                            </div>
                            <select name="category" onchange="this.form.submit()" 
                                    class="pl-9 pr-10 py-2 bg-gray-800 border border-black rounded-xl text-gray-300 text-xs font-bold uppercase tracking-widest focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all appearance-none cursor-pointer min-w-[180px]">
                                <option value="">Todas las categorías</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->name); ?>" <?php echo e(request('category') == $cat->name ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="absolute right-3 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>

                        <!-- Search -->
                        <div class="relative">
                            <input type="text" name="search" placeholder="Buscar servicios..." value="<?php echo e(request('search')); ?>" 
                                   class="pl-4 pr-4 py-2 bg-gray-800 border border-black rounded-xl text-gray-200 text-xs font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all w-64 placeholder-gray-600">
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3">Nombre</th>
                                <th scope="col" class="px-6 py-3">Descripción</th>
                                <th scope="col" class="px-6 py-3">Categoría</th>
                                <th scope="col" class="px-6 py-3">Precio</th>
                                <th scope="col" class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800 transition-colors">
                                    <td class="px-6 py-4 font-medium text-white"><?php echo e($service->name); ?></td>
                                    <td class="px-6 py-4 text-xs text-gray-500 max-w-xs truncate"><?php echo e($service->description ?? '-'); ?></td>
                                    <td class="px-6 py-4">
                                        <?php if($service->category): ?>
                                            <span class="px-2.5 py-1 bg-blue-600/10 border border-blue-500/20 rounded-lg text-blue-400 text-xs font-bold"><?php echo e($service->category); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-600">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-green-400">$<?php echo e(number_format($service->price, 2)); ?></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-1">
                                            <button @click="editService(<?php echo e(json_encode($service)); ?>)" class="p-1.5 bg-blue-600/10 border border-blue-500/30 rounded-lg text-blue-400 hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </button>
                                            <button @click="confirmDelete(<?php echo e($service->id); ?>, '<?php echo e($service->name); ?>')" class="p-1.5 bg-red-600/10 border border-red-500/30 rounded-lg text-red-500 hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Eliminar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                            </svg>
                                            <span class="text-sm">Ningún servicio disponible</span>
                                            <button @click="openModal()" class="text-xs text-blue-400 hover:text-blue-300 underline">Crear el primero</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4">
                    <?php echo e($services->links()); ?>

                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════ -->
        <!-- Modal: Crear / Editar Servicio                 -->
        <!-- ═══════════════════════════════════════════════ -->
        <div x-show="showModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showModal = false"></div>
            
            <div x-show="showModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-gray-900 rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden border border-gray-800">
                
                <form :action="editing ? `<?php echo e(url('servicios')); ?>/${form.id}` : `<?php echo e(route('services.store')); ?>`" method="POST">
                    <?php echo csrf_field(); ?>
                    <template x-if="editing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white" x-text="editing ? 'Editando Servicio' : 'Creando Servicio'"></h3>
                            <p class="text-xs text-gray-500 mt-0.5">Ingresa los detalles del servicio y configura los precios.</p>
                        </div>
                        <button type="button" @click="showModal = false" class="p-1.5 rounded-lg hover:bg-gray-800 text-gray-500 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
                            <!-- Col izquierda: Datos del servicio -->
                            <div class="md:col-span-3 space-y-4">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Categoría <span class="text-red-500">*</span></label>
                                    <select name="category" x-model="form.category" required class="w-full bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all px-3 py-2.5 text-sm">
                                        <option value="">Seleccione categoría...</option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category->name); ?>"><?php echo e($category->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nombre <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" x-model="form.name" required placeholder="Nombre del servicio..."
                                           class="w-full bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all px-3 py-2.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Descripción</label>
                                    <textarea name="description" x-model="form.description" rows="3" placeholder="Describa el servicio..."
                                              class="w-full bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all px-3 py-2.5 text-sm resize-none"></textarea>
                                </div>
                            </div>

                            <!-- Col derecha: Precios -->
                            <div class="md:col-span-2">
                                <div class="bg-gray-800/40 p-4 rounded-xl border border-gray-800 space-y-3">
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1 text-center">Precio sin IVA</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">$</span>
                                            <input type="number" step="0.01" x-model.number="price_no_iva" @input="calculateFinal()"
                                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg text-gray-100 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 pl-7 pr-3 py-2.5 text-base font-bold text-center">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1 text-center">IVA</label>
                                        <select x-model.number="iva_percent" @change="calculateNoIva()"
                                                class="w-full bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3 py-2.5 text-sm text-center font-bold">
                                            <option value="0">0%</option>
                                            <option value="16">16%</option>
                                            <option value="8">8%</option>
                                        </select>
                                    </div>
                                    <div class="pt-3 border-t border-gray-700">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-blue-400 mb-1 text-center">Precio Final</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-blue-500 font-bold text-sm">$</span>
                                            <input type="number" step="0.01" name="price" x-model.number="form.price" @input="calculateNoIva()"
                                                   class="w-full bg-blue-600/10 border border-blue-500/30 rounded-lg text-blue-400 focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 pl-7 pr-3 py-2.5 text-lg font-black text-center">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t border-gray-800 flex justify-end gap-3">
                        <button type="button" @click="showModal = false" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-400 hover:text-white rounded-lg font-bold text-xs uppercase tracking-wider transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-bold text-xs uppercase tracking-wider transition-colors shadow-lg shadow-blue-900/30 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span x-text="editing ? 'Actualizar' : 'Guardar'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════ -->
        <!-- Modal: Confirmar Eliminación                   -->
        <!-- ═══════════════════════════════════════════════ -->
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
                    <h3 class="text-xl font-black text-white mb-2 uppercase tracking-tighter">¿Eliminar Servicio?</h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-1">Borrarás permanentemente: <br><span class="text-red-400 font-black" x-text="serviceName"></span></p>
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
        function servicePage() {
            return {
                showModal: false,
                editing: false,
                showDeleteModal: false,
                serviceName: '',
                deleteUrl: '',
                price_no_iva: 0,
                iva_percent: 0,
                form: { id: null, name: '', category: '', price: 0, description: '' },
                openModal() {
                    this.editing = false;
                    this.form = { id: null, name: '', category: '', price: 0, description: '' };
                    this.price_no_iva = 0;
                    this.iva_percent = 0;
                    this.showModal = true;
                },
                editService(service) {
                    this.editing = true;
                    this.form = { ...service };
                    this.iva_percent = 0;
                    this.calculateNoIva();
                    this.showModal = true;
                },
                confirmDelete(id, name) {
                    this.serviceName = name;
                    this.deleteUrl = `<?php echo e(url('servicios')); ?>/${id}`;
                    this.showDeleteModal = true;
                },
                calculateFinal() {
                    this.form.price = parseFloat((this.price_no_iva * (1 + this.iva_percent / 100)).toFixed(2));
                },
                calculateNoIva() {
                    this.price_no_iva = parseFloat((this.form.price / (1 + this.iva_percent / 100)).toFixed(2));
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/services/index.blade.php ENDPATH**/ ?>
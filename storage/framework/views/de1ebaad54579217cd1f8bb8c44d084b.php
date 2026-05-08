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
                    Niveles de acceso
                </h2>
                <div class="text-sm text-gray-400 mt-1 flex items-center gap-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span>›</span>
                    <span>Configuración</span>
                    <span>›</span>
                    <a href="<?php echo e(route('sistema.users.index')); ?>" class="hover:text-yellow-500">Usuarios</a>
                    <span>›</span>
                    <span class="text-yellow-500">Niveles de acceso</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <!-- Notification Bell -->
                <button class="p-1.5 text-gray-400 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>
                <!-- Back Button -->
                <a href="<?php echo e(route('sistema.users.index')); ?>" class="p-1.5 text-gray-400 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <!-- Create Button -->
                <button x-data @click="$dispatch('open-access-level-modal')" class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Crear
                </button>
                <!-- Help -->
                <button class="p-1.5 text-gray-400 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="accessLevelPageData()" @open-access-level-modal.window="showModal = true">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">

                <!-- Table Header -->
                <div class="p-5 bg-gray-900 border-b border-black flex justify-between items-center gap-4">
                    <div class="text-sm font-medium text-gray-200">Listado</div>
                    <div class="flex items-center gap-2">
                        <div class="relative w-56">
                            <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="bg-gray-800 border-black text-gray-200 text-xs rounded focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-8 py-2" placeholder="Buscar [ENTER]">
                        </div>
                        <button @click="window.location.reload()" class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition" title="Recargar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </button>

                        <!-- Download Dropdown -->
                        <div class="relative" x-data="{ showDownload: false }">
                            <button @click="showDownload = !showDownload" @click.outside="showDownload = false"
                                class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition" title="Descargar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="showDownload"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-1 w-44 bg-gray-800 border border-black rounded-lg shadow-xl z-50" style="display:none;">
                                <!-- Excel -->
                                <a href="<?php echo e(route('sistema.users.access-levels.export', 'excel')); ?>"
                                   class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-t-lg transition">
                                    <span class="flex items-center justify-center w-6 h-6 bg-green-700 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8.5 17l-1.5-2.5L5.5 17H4l2.1-3.5L4.1 10h1.5l1.4 2.4L8.4 10H10L8 13.5 10 17H8.5z"/>
                                        </svg>
                                    </span>
                                    Descargar Excel
                                </a>
                                <!-- PDF -->
                                <a href="<?php echo e(route('sistema.users.access-levels.export', 'pdf')); ?>"
                                   class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-b-lg transition">
                                    <span class="flex items-center justify-center w-6 h-6 bg-red-700 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM9 13H7v-1h2v1zm0-3H7V9h2v1zm5 6H7v-1h7v1zm0-3h-4v-1h4v1z"/>
                                        </svg>
                                    </span>
                                    Descargar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center gap-1">
                                        NIVEL DE ACCESO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center gap-1">
                                        DESCRIPCIÓN
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center gap-1">
                                        ESTADO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 text-right">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $accessLevels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition" x-show="!search || '<?php echo e(strtolower($level->name)); ?>'.includes(search.toLowerCase())">
                                <td class="px-6 py-3 font-medium text-gray-200"><?php echo e($level->name); ?></td>
                                <td class="px-6 py-3"><?php echo e($level->description ?? '—'); ?></td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center">
                                        <button @click="toggleStatus(<?php echo e($level->id); ?>)" 
                                                class="relative inline-flex h-5 w-10 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                                :class="<?php echo e($level->active ? 'true' : 'false'); ?> ? 'bg-green-600' : 'bg-gray-700'">
                                            <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                                  :class="<?php echo e($level->active ? 'true' : 'false'); ?> ? 'translate-x-5' : 'translate-x-0'"></span>
                                        </button>
                                        <span class="ml-2 text-[10px] uppercase font-bold <?php echo e($level->active ? 'text-green-400' : 'text-gray-500'); ?>">
                                            <?php echo e($level->active ? 'Activo' : 'Inactivo'); ?>

                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-right flex justify-end">
                                    <button @click="editLevel(<?php echo e(json_encode($level)); ?>)" class="p-1.5 bg-blue-600/10 border border-blue-500/30 rounded-lg text-blue-400 hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">
                                    Ningún dato disponible
                                </td>
                            </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

        <!-- Create / Edit Modal -->
        <div x-show="showModal" style="display:none;" class="fixed inset-0 z-[60] overflow-y-auto px-4 py-10 sm:px-0 flex justify-center" x-cloak>
            <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity" @click="closeModal()"></div>
            
            <div x-show="showModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative bg-gray-900 rounded-2xl shadow-3xl border border-gray-800 w-full max-w-6xl z-10 flex flex-col max-h-[90vh] my-auto overflow-hidden">
                
                <form method="POST" :action="editing ? `<?php echo e(url('sistema/usuarios/niveles-de-acceso')); ?>/${form.id}` : `<?php echo e(route('sistema.users.access-levels.store')); ?>`" class="flex flex-col overflow-hidden">
                    <?php echo csrf_field(); ?>
                    <template x-if="editing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <!-- Header (Fixed) -->
                    <div class="flex items-center justify-between px-8 py-5 border-b border-gray-800 bg-gray-900/80 backdrop-blur-md sticky top-0 z-20">
                        <div>
                            <h3 class="text-xl font-bold text-white tracking-tight" x-text="editing ? 'Editando Nivel de Acceso' : 'Nuevo Nivel de Acceso'"></h3>
                            <p class="text-xs text-gray-500 mt-1">Configura detalladamente los permisos de acceso y edición para este nivel.</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-3 bg-gray-800 px-4 py-2 rounded-xl border border-gray-700">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Activo</span>
                                <div class="relative inline-block w-10 select-none">
                                    <input type="checkbox" name="active" id="modal-active-toggle" :checked="form.active" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-2 appearance-none cursor-pointer" @change="form.active = $el.checked"/>
                                    <label for="modal-active-toggle" class="toggle-label block overflow-hidden h-5 rounded-full cursor-pointer transition-colors" :class="form.active ? 'bg-green-500' : 'bg-gray-600'"></label>
                                </div>
                            </div>
                            <button type="button" @click="closeModal()" class="p-2 text-gray-400 hover:text-white hover:bg-gray-800 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Content (Scrollable) -->
                    <div class="p-8 space-y-8 bg-gray-950/20 overflow-y-auto custom-scrollbar flex-1 max-h-[calc(90vh-100px)]">
                        
                        <!-- Basic Info Section -->
                        <div class="bg-gray-900/40 p-8 rounded-2xl border border-gray-800/50 shadow-2xl">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nombre del Nivel <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" x-model="form.name" required class="w-full bg-gray-950 border border-gray-800 text-gray-200 text-sm font-medium rounded-xl focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 px-4 py-3 placeholder-gray-700 shadow-inner" placeholder="Ej: Técnico Senior">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Descripción</label>
                                    <input type="text" name="description" x-model="form.description" class="w-full bg-gray-950 border border-gray-800 text-gray-200 text-sm font-medium rounded-xl focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 px-4 py-3 placeholder-gray-700 shadow-inner" placeholder="Opcional: detalles del rol...">
                                </div>
                            </div>
                            <div class="flex justify-end gap-3">
                                <button type="button" @click="closeModal()" class="px-8 py-2.5 bg-gray-800 border border-gray-700 text-gray-300 hover:text-white hover:bg-gray-700 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                                    Cancelar
                                </button>
                                <button type="submit" class="px-10 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-black uppercase tracking-widest flex items-center gap-2 transition-all shadow-lg shadow-blue-900/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    Guardar
                                </button>
                            </div>
                        </div>

                        <!-- Permissions Grid -->
                        <div class="space-y-6">
                            <h4 class="text-xs font-black text-blue-500 uppercase tracking-[0.2em] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Matriz de Permisos por Módulo
                            </h4>

                            <div class="grid grid-cols-1 gap-6">
                                <template x-for="module in modules" :key="module.key">
                                    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden shadow-lg hover:border-gray-700 transition-all duration-300">
                                        <!-- Module Header -->
                                        <div class="px-6 py-4 bg-gray-800/50 border-b border-gray-800 flex justify-between items-center">
                                            <div class="flex items-center gap-3">
                                                <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                                                <h5 class="text-sm font-extrabold text-white uppercase tracking-tight" x-text="module.name"></h5>
                                            </div>
                                            <div class="flex items-center gap-6">
                                                <div class="flex flex-col items-center gap-1.5">
                                                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Acceso</span>
                                                    <div class="relative inline-block w-9 select-none">
                                                        <input type="checkbox" :name="`permissions[${module.key}][access]`" value="1" 
                                                               :checked="form.permissions?.[module.key]?.access == 1"
                                                               @change="togglePermission(module.key, 'access', $el.checked)"
                                                               class="toggle-checkbox absolute block w-4 h-4 rounded-full bg-white border-2 appearance-none cursor-pointer"/>
                                                        <label class="toggle-label block overflow-hidden h-4 rounded-full cursor-pointer transition-colors" :class="form.permissions?.[module.key]?.access == 1 ? 'bg-green-500' : 'bg-gray-600'"></label>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col items-center gap-1.5">
                                                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Edición</span>
                                                    <div class="relative inline-block w-9 select-none">
                                                        <input type="checkbox" :name="`permissions[${module.key}][edit]`" value="1" 
                                                               :checked="form.permissions?.[module.key]?.edit == 1"
                                                               @change="togglePermission(module.key, 'edit', $el.checked)"
                                                               class="toggle-checkbox absolute block w-4 h-4 rounded-full bg-white border-2 appearance-none cursor-pointer"/>
                                                        <label class="toggle-label block overflow-hidden h-4 rounded-full cursor-pointer transition-colors" :class="form.permissions?.[module.key]?.edit == 1 ? 'bg-green-500' : 'bg-gray-600'"></label>
                                                    </div>
                                                </div>
                                                <button type="button" @click="toggleAllSubmodules(module.key)" class="p-1.5 text-gray-400 hover:text-white transition-colors" title="Invertir Selección">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Submodules List -->
                                        <template x-if="module.submodules.length > 0">
                                            <div class="px-6 py-4 bg-gray-900">
                                                <div class="bg-gray-950/50 rounded-xl border border-gray-800 overflow-hidden">
                                                    <table class="w-full text-left">
                                                        <thead>
                                                            <tr class="bg-gray-800/30">
                                                                <th class="px-4 py-2 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] w-1/2">Submódulos relacionados</th>
                                                                <th class="px-4 py-2 text-center text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">Acceso</th>
                                                                <th class="px-4 py-2 text-center text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">Edición</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-gray-800">
                                                            <template x-for="sub in module.submodules" :key="sub.key">
                                                                <tr class="hover:bg-gray-800/30 transition-colors">
                                                                    <td class="px-4 py-3 text-xs font-bold text-gray-300" x-text="sub.name"></td>
                                                                    <td class="px-4 py-3 text-center">
                                                                        <div class="relative inline-block w-8 select-none">
                                                                            <input type="checkbox" :name="`permissions[${module.key}][sub][${sub.key}][access]`" value="1" 
                                                                                   :checked="form.permissions?.[module.key]?.sub?.[sub.key]?.access == 1"
                                                                                   @change="toggleSubPermission(module.key, sub.key, 'access', $el.checked)"
                                                                                   class="toggle-checkbox absolute block w-3.5 h-3.5 rounded-full bg-white border appearance-none cursor-pointer"/>
                                                                            <label class="toggle-label block overflow-hidden h-3.5 rounded-full cursor-pointer transition-colors" :class="form.permissions?.[module.key]?.sub?.[sub.key]?.access == 1 ? 'bg-green-500' : 'bg-gray-600'"></label>
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-4 py-3 text-center">
                                                                        <div class="relative inline-block w-8 select-none">
                                                                            <input type="checkbox" :name="`permissions[${module.key}][sub][${sub.key}][edit]`" value="1" 
                                                                                   :checked="form.permissions?.[module.key]?.sub?.[sub.key]?.edit == 1"
                                                                                   @change="toggleSubPermission(module.key, sub.key, 'edit', $el.checked)"
                                                                                   class="toggle-checkbox absolute block w-3.5 h-3.5 rounded-full bg-white border appearance-none cursor-pointer"/>
                                                                            <label class="toggle-label block overflow-hidden h-3.5 rounded-full cursor-pointer transition-colors" :class="form.permissions?.[module.key]?.sub?.[sub.key]?.edit == 1 ? 'bg-green-500' : 'bg-gray-600'"></label>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                        </div>
                    </form>
                </div>
            </div>

        <!-- Delete Confirmation Modal -->

        </div>
    </div>

    <script>
        function accessLevelPageData() {
            return {
                showModal: false,
                editing: false,
                search: '',
                modules: <?php echo json_encode($modules, 15, 512) ?>,
                form: {
                    id: null,
                    name: '',
                    description: '',
                    active: true,
                    permissions: {}
                },
                init() {
                    window.addEventListener('open-access-level-modal', () => {
                        this.editing = false;
                        this.form = { id: null, name: '', description: '', active: true, permissions: {} };
                        this.showModal = true;
                    });
                },
                editLevel(level) {
                    this.editing = true;
                    // Ensure permissions is at least an empty object if null
                    this.form = { ...level, permissions: level.permissions || {} };
                    this.showModal = true;
                },
                closeModal() {
                    this.showModal = false;
                },
                togglePermission(moduleKey, type, checked) {
                    if (!this.form.permissions[moduleKey]) {
                        this.form.permissions[moduleKey] = { access: 0, edit: 0, sub: {} };
                    }
                    this.form.permissions[moduleKey][type] = checked ? 1 : 0;
                    
                    // Auto-toggle submodules if applicable
                    const module = this.modules.find(m => m.key === moduleKey);
                    if (module && module.submodules) {
                        module.submodules.forEach(sub => {
                            if (!this.form.permissions[moduleKey].sub) this.form.permissions[moduleKey].sub = {};
                            if (!this.form.permissions[moduleKey].sub[sub.key]) {
                                this.form.permissions[moduleKey].sub[sub.key] = { access: 0, edit: 0 };
                            }
                            this.form.permissions[moduleKey].sub[sub.key][type] = checked ? 1 : 0;
                        });
                    }
                },
                toggleSubPermission(moduleKey, subKey, type, checked) {
                    if (!this.form.permissions[moduleKey]) {
                        this.form.permissions[moduleKey] = { access: 0, edit: 0, sub: {} };
                    }
                    if (!this.form.permissions[moduleKey].sub) this.form.permissions[moduleKey].sub = {};
                    if (!this.form.permissions[moduleKey].sub[subKey]) {
                        this.form.permissions[moduleKey].sub[subKey] = { access: 0, edit: 0 };
                    }
                    this.form.permissions[moduleKey].sub[subKey][type] = checked ? 1 : 0;

                    // If any sub-permission is active, ensure the parent has access
                    if (checked && type === 'access') {
                        this.form.permissions[moduleKey].access = 1;
                    }
                },
                toggleAllSubmodules(moduleKey) {
                    const module = this.modules.find(m => m.key === moduleKey);
                    if (!module) return;
                    
                    const currentAccess = this.form.permissions[moduleKey]?.access == 1;
                    const nextState = currentAccess ? 0 : 1;
                    
                    this.togglePermission(moduleKey, 'access', nextState);
                    this.togglePermission(moduleKey, 'edit', nextState);
                },
                toggleStatus(id) {
                    fetch(`<?php echo e(url('sistema/usuarios/niveles-de-acceso')); ?>/${id}/toggle`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
                        }
                    }).then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        }
                    });
                }
            };
        }
    </script>
    <style>
        .toggle-checkbox { appearance: none; position: absolute; top: 0; left: 0; height: 1rem; width: 1rem; border-radius: 50%; background-color: white; border: 2px solid white; transition: all 0.3s; cursor: pointer; z-index: 10; }
        .toggle-checkbox:checked { left: 1.25rem; border-color: white; }
        .toggle-label { position: relative; display: block; height: 1rem; width: 2.25rem; background-color: #4b5563; border-radius: 9999px; transition: all 0.3s; }
    </style>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/sistema/access-levels/index.blade.php ENDPATH**/ ?>
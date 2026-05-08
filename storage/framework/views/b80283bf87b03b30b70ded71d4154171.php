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
                    <?php echo e(__('Usuarios del Sistema')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Configuración</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Usuarios</span>
                </div>
            </div>
            <div class="flex space-x-2">
                 <a href="<?php echo e(route('sistema.users.access-levels.index')); ?>" class="inline-flex items-center px-4 py-2 bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Niveles de acceso
                 </a>
                <button x-data @click="$dispatch('open-user-modal')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="userPageData()" @open-user-modal.window="openModal()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">
                
                <!-- Table Header / Actions -->
                <div class="p-6 bg-gray-900 border-b border-black flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-medium text-gray-200">
                        Listado
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <div class="relative w-full md:w-64">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" class="bg-gray-800 border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-10 p-2.5" placeholder="Buscar [ENTER]">
                        </div>
                             <!-- Filter Button -->
                        <button @click="showFilter = !showFilter" :class="showFilter ? 'bg-yellow-600 text-white border-yellow-500' : 'bg-gray-800 text-gray-400 border-black hover:text-white hover:bg-gray-700'" class="p-2.5 rounded-lg border transition" title="Filtrar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                        </button>
                        <!-- Refresh Button -->
                        <button @click="window.location.reload()" class="p-2.5 bg-gray-800 text-gray-400 rounded-lg hover:text-white hover:bg-gray-700 border border-black transition" title="Actualizar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <!-- Download Dropdown -->
                        <div class="relative" x-data="{ showDownload: false }">
                            <button @click="showDownload = !showDownload" @click.outside="showDownload = false"
                                class="p-2.5 bg-gray-800 text-gray-400 rounded-lg hover:text-white hover:bg-gray-700 border border-black transition" title="Descargar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                            <!-- Dropdown -->
                            <div x-show="showDownload"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-1 w-44 bg-gray-800 border border-black rounded-lg shadow-xl z-50" style="display:none;">
                                <a href="<?php echo e(route('sistema.users.export', 'excel')); ?>"
                                   class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-t-lg transition">
                                    <span class="flex items-center justify-center w-6 h-6 bg-green-700 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8.5 17l-1.5-2.5L5.5 17H4l2.1-3.5L4.1 10h1.5l1.4 2.4L8.4 10H10L8 13.5 10 17H8.5z"/></svg>
                                    </span>
                                    Descargar Excel
                                </a>
                                <a href="<?php echo e(route('sistema.users.export', 'pdf')); ?>"
                                   class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-b-lg transition">
                                    <span class="flex items-center justify-center w-6 h-6 bg-red-700 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM9 13H7v-1h2v1zm0-3H7V9h2v1zm5 6H7v-1h7v1zm0-3h-4v-1h4v1z"/></svg>
                                    </span>
                                    Descargar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Panel -->
                <div x-show="showFilter" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="px-6 py-3 bg-gray-800 border-b border-black flex flex-wrap gap-3 items-end" style="display:none;">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Nivel de acceso</label>
                        <select x-model="filterRole" class="bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-yellow-500 focus:border-yellow-500 px-2 py-1.5">
                            <option value="">Todos</option>
                            <option>Super-Administrador</option>
                            <option>Administrador</option>
                            <option>Vendedor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Estado</label>
                        <select x-model="filterStatus" class="bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-yellow-500 focus:border-yellow-500 px-2 py-1.5">
                            <option value="">Todos</option>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    <button @click="filterRole=''; filterStatus=''; showFilter=false" class="px-3 py-1.5 bg-gray-700 text-gray-300 hover:text-white hover:bg-gray-600 rounded text-xs border border-black transition">Limpiar filtros</button>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        NOMBRE COMPLETO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        USUARIO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        NIVEL DE ACCESO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        CORREO ELECTRÓNICO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        TELÉFONO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 text-right">
                                     <!-- Actions -->
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class='bg-gray-800 border-b border-black hover:bg-gray-700 transition' data-user='<?php echo json_encode($user, JSON_HEX_APOS, 512) ?>'>
                                <td class="px-6 py-4 font-medium text-gray-200 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                        <?php echo e($user->name); ?> <?php echo e($user->surname ?? ''); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-300">
                                    <?php echo e($user->username ?? '—'); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <?php echo e($user->role ?? '—'); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <?php if($user->access): ?>
                                            <div class="h-2.5 w-2.5 rounded-full bg-green-500 shrink-0"></div>
                                        <?php else: ?>
                                            <div class="h-2.5 w-2.5 rounded-full bg-red-500 shrink-0"></div>
                                        <?php endif; ?>
                                        <?php echo e($user->email); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-300">
                                    <?php echo e($user->phone ?? '—'); ?>

                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end items-center gap-2">
                                        <button @click="openBranchesModal(JSON.parse($el.closest('tr').getAttribute('data-user')))" class="inline-flex items-center px-3 py-1 bg-gray-700 border border-black rounded-md font-semibold text-xs text-gray-200 uppercase tracking-widest hover:bg-gray-600 hover:text-white transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            Sucursales
                                        </button>
                                        <button @click="openModal(JSON.parse($el.closest('tr').getAttribute('data-user')))" class="p-1.5 bg-blue-600 rounded-lg text-white hover:bg-blue-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <button @click="openDeleteModal(JSON.parse($el.closest('tr').getAttribute('data-user')))" class="p-1.5 bg-gray-700 border border-black rounded-lg text-gray-400 hover:text-red-500 hover:border-red-500" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-400">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create / Edit User Modal -->
        <div x-show="showCreateModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-70" @click="showCreateModal = false"></div>

            <!-- Modal Box -->
            <div x-show="showCreateModal"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-gray-800 rounded-xl shadow-2xl border border-black w-full max-w-2xl z-10">

                <form method="POST" :action="formData.id ? '<?php echo e(url('sistema/usuarios')); ?>/' + formData.id : '<?php echo e(route('sistema.users.store')); ?>'" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" :value="formData.id ? 'PUT' : 'POST'">

                    <!-- Header -->
                    <div class="flex items-center justify-between px-5 py-3 border-b border-black">
                        <h3 class="text-sm font-semibold text-gray-200" x-text="formData.id ? 'Editando Usuario' : 'Creando Usuario'"></h3>
                        <div class="flex items-center gap-2">
                            <button type="button" class="text-gray-400 hover:text-gray-200 p-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </button>
                            <button type="button" @click="showCreateModal = false" class="text-gray-400 hover:text-gray-200 p-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="px-5 py-4 flex gap-4">
                        <!-- Photo -->
                        <div class="flex flex-col items-center gap-1 flex-shrink-0">
                            <div class="w-20 h-20 bg-gray-700 rounded-lg border border-dashed border-gray-500 flex items-center justify-center cursor-pointer relative overflow-hidden group" @click="$refs.photoInput.click()">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!photoPreview">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </template>
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="text-white text-xs">Cambiar</span>
                                </div>
                            </div>
                            <input type="file" x-ref="photoInput" name="photo" class="hidden" @change="const file = $event.target.files[0]; if(file){ const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                            <button type="button" @click="$refs.photoInput.click()" class="p-1 bg-gray-700 rounded-full hover:bg-gray-600 text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                        </div>

                        <!-- Fields -->
                        <div class="flex-1 space-y-2">
                            <!-- Row 1: Nombre + Apellido -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Nombre <span class="text-red-400">*</span></label>
                                    <input type="text" name="name" x-model="formData.name" required class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Apellido <span class="text-red-400">*</span></label>
                                    <input type="text" name="surname" x-model="formData.surname" required class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                            </div>

                            <!-- Row 2: Nombre de Usuario + Nivel de acceso + Acceso -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Nombre de Usuario <span class="text-red-400">*</span></label>
                                    <input type="text" name="username" x-model="formData.username" required class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                                <div class="flex gap-2 items-end">
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-400 mb-0.5">Nivel de acceso</label>
                                        <select name="access_level_id" x-model="formData.access_level_id" required class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5 appearance-none">
                                            <option value="">Seleccionar nivel...</option>
                                            <template x-for="level in accessLevels" :key="level.id">
                                                <option :value="level.id" x-text="level.name"></option>
                                            </template>
                                        </select>
                                        <input type="hidden" name="role" value="Usuario">
                                    </div>
                                    <div class="flex flex-col items-center pb-0.5">
                                        <label class="block text-xs text-gray-400 mb-1">Acceso</label>
                                        <div class="relative inline-block w-9 select-none">
                                            <input type="checkbox" name="access" id="toggle" class="toggle-checkbox absolute block w-4 h-4 rounded-full bg-white border-2 appearance-none cursor-pointer" x-model="formData.access"/>
                                            <label for="toggle" class="toggle-label block overflow-hidden h-4 rounded-full bg-gray-600 cursor-pointer" :class="{ '!bg-green-500': formData.access }"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Email + Teléfono -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Correo electrónico <span class="text-red-400">*</span></label>
                                    <input type="email" name="email" x-model="formData.email" required class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Teléfono</label>
                                    <input type="text" name="phone" x-model="formData.phone" class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                            </div>

                            <a href="#" class="block text-blue-400 hover:text-blue-300 text-xs">Enviar correo electrónico de validación</a>
                        </div>
                    </div>

                    <!-- Security Section -->
                    <div class="px-5 pb-4">
                        <div class="border border-black rounded-lg p-3">
                            <p class="text-xs text-gray-300 font-medium mb-2">Configuración de Seguridad</p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Contraseña <span class="text-red-400" x-show="!formData.id">*</span></label>
                                    <input type="password" name="password" x-model="formData.password" :required="!formData.id" class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-400 mb-0.5">Confirmar Contraseña</label>
                                    <input type="password" name="password_confirmation" x-model="formData.password_confirmation" class="w-full bg-gray-900 border border-black text-gray-200 text-xs rounded focus:ring-blue-500 focus:border-blue-500 px-2 py-1.5">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end gap-2 px-5 py-3 border-t border-black bg-gray-800 rounded-b-xl">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-1.5 bg-gray-700 border border-black text-gray-300 hover:text-white hover:bg-gray-600 rounded text-xs font-medium transition">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-medium flex items-center gap-1.5 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sucursales Modal -->
        <div x-show="showBranchesModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-70" @click="showBranchesModal = false"></div>

            <!-- Modal Box -->
            <div x-show="showBranchesModal"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-gray-800 rounded-xl shadow-2xl border border-black w-full max-w-2xl z-10">

                <!-- Header -->
                <div class="flex items-center justify-between px-5 py-4 border-b border-black">
                    <h3 class="text-lg font-semibold text-gray-200">Sucursales</h3>
                    <div class="flex items-center gap-2">
                        <div class="relative">
                            <input type="text" x-model="branchSearch" class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 pl-3 pr-3 py-1.5 w-48" placeholder="Buscar [ENTER]">
                        </div>
                        <button @click="branchSearch = ''" class="p-1.5 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition" title="Actualizar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <button @click="showBranchesModal = false" class="p-1.5 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition" title="Cerrar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-900 border-b border-black">
                            <tr>
                                <th scope="col" class="px-5 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4" /></svg>
                                        SUCURSAL
                                    </div>
                                </th>
                                <th scope="col" class="px-5 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                        DIRECCIÓN
                                    </div>
                                </th>
                                <th scope="col" class="px-5 py-3 cursor-pointer hover:text-yellow-500 text-right">
                                    <div class="flex items-center justify-end">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                        ACCESO
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $allBranches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-black hover:bg-gray-700 transition"
                                x-show="!branchSearch || '<?php echo e(strtolower($branch->name)); ?>'.includes(branchSearch.toLowerCase())">
                                <td class="px-5 py-3 font-medium text-gray-200">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <?php echo e($branch->name); ?>

                                    </div>
                                </td>
                                <td class="px-5 py-3 text-gray-300"><?php echo e($branch->address ?? '—'); ?></td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex justify-end">
                                        <div class="relative inline-block w-10 select-none">
                                            <input type="checkbox"
                                                   :checked="branchUserAccess.includes(<?php echo e($branch->id); ?>)"
                                                   @change="toggleBranchAccess(<?php echo e($branch->id); ?>)"
                                                   class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-2 appearance-none cursor-pointer"
                                                   id="branch-toggle-<?php echo e($branch->id); ?>" />
                                            <label class="toggle-label block overflow-hidden h-5 rounded-full cursor-pointer transition-colors"
                                                   :class="branchUserAccess.includes(<?php echo e($branch->id); ?>) ? 'bg-green-500' : 'bg-gray-600'"
                                                   for="branch-toggle-<?php echo e($branch->id); ?>"></label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="flex justify-end px-5 py-3 border-t border-black">
                    <button @click="showBranchesModal = false" class="px-5 py-1.5 bg-gray-700 border border-black text-gray-300 hover:text-white hover:bg-gray-600 rounded text-sm font-medium transition">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    <!-- Delete User Modal -->
    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity" @click="showDeleteModal = false"></div>

        <!-- Modal Box -->
        <div x-show="showDeleteModal"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative bg-gray-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg w-full border border-gray-700">
            
            <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-800">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-900/40 sm:mx-0 sm:h-10 sm:w-10 border border-red-500/50">
                        <svg class="h-6 w-6 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-bold text-white uppercase tracking-tight">Eliminar Usuario</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-400">
                                ¿Estás seguro de que deseas eliminar permanentemente al usuario <span class="text-white font-bold" x-text="userToDelete ? userToDelete.name + ' ' + (userToDelete.surname || '') : ''"></span>? Esta acción no se puede deshacer.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-lg">
                <form :action="'<?php echo e(url('sistema/usuarios')); ?>/' + (userToDelete ? userToDelete.id : '')" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-8 py-2 bg-red-600 text-xs font-black uppercase tracking-widest text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto transition-all shadow-lg shadow-red-900/30">
                        ELIMINAR AHORA
                    </button>
                </form>
                <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-600 shadow-sm px-8 py-2 bg-gray-700 text-xs font-black uppercase tracking-widest text-gray-300 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:mt-0 sm:ml-3 sm:w-auto transition-all">
                    CANCELAR
                </button>
            </div>
        </div>
    </div>

    <script>
        function userPageData() {
            const storageUrl = '<?php echo e(asset('storage')); ?>';
            return {
                showCreateModal: false,
                showBranchesModal: false,
                showDeleteModal: false,
                showFilter: false,
                filterRole: '',
                filterStatus: '',
                photoPreview: null,
                branchSearch: '',
                branchUserId: null,
                branchUserAccess: [],
                userToDelete: null,
                accessLevels: <?php echo json_encode($accessLevels, 15, 512) ?>,
                formData: {
                    id: null, name: '', surname: '', username: '',
                    role: 'Usuario', access_level_id: '', access: true,
                    email: '', phone: '', password: '', password_confirmation: '', branches: []
                },
                openModal(user = null) {
                    this.showCreateModal = true;
                    if (user) {
                        this.photoPreview = user.photo_path ? storageUrl + '/' + user.photo_path : null;
                        this.formData = {
                            id: user.id,
                            name: user.name,
                            surname: user.surname ?? '',
                            username: user.username ?? '',
                            role: user.role ?? 'Usuario',
                            access_level_id: user.access_level_id ?? '',
                            access: user.access == 1,
                            email: user.email,
                            phone: user.phone ?? '',
                            password: '',
                            password_confirmation: '',
                            branches: (user.branches || []).map(b => b.id)
                        };
                    } else {
                        this.photoPreview = null;
                        this.formData = {
                            id: null, name: '', surname: '', username: '',
                            role: 'Usuario', access_level_id: '', access: true,
                            email: '', phone: '', password: '', password_confirmation: '', branches: []
                        };
                    }
                },
                openDeleteModal(user) {
                    this.userToDelete = user;
                    this.showDeleteModal = true;
                },
                openBranchesModal(user) {
                    this.branchUserId = user.id;
                    this.branchUserAccess = (user.branches || []).map(b => b.id);
                    this.branchSearch = '';
                    this.showBranchesModal = true;
                },
                toggleBranchAccess(branchId) {
                    const idx = this.branchUserAccess.indexOf(branchId);
                    if (idx > -1) {
                        this.branchUserAccess.splice(idx, 1);
                    } else {
                        this.branchUserAccess.push(branchId);
                    }
                    
                    // Save via AJAX and ensure IDs are numbers
                    fetch(`<?php echo e(url('sistema/usuarios')); ?>/${this.branchUserId}/sucursales`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ branches: this.branchUserAccess.map(id => Number(id)) })
                    }).then(response => {
                        if (response.ok) {
                            // Update the local user object in localUsers to reflect the change without refresh
                            const user = this.localUsers.find(u => u.id === this.branchUserId);
                            if (user) {
                                user.branches = this.branchUserAccess.map(id => ({ id: Number(id) }));
                            }
                        } else {
                            alert('Error al guardar acceso a sucursal');
                        }
                    });
                }
            };
        }
    </script>
    <style>
        .toggle-checkbox:checked {
            right: 0;
            border-color: #68D391;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #48bb78 !important; /* Green-500 equivalent */
        }
        
        .toggle-checkbox {
             appearance: none;
             position: absolute;
             top: 0;
             left: 0;
             height: 1.25rem;
             width: 1.25rem;
             border-radius: 50%;
             background-color: white;
             border: 2px solid white;
             transition: all 0.3s;
             cursor: pointer;
             z-index: 10;
        }
        .toggle-label {
             position: relative;
             display: block;
             height: 1.25rem;
             width: 2.5rem;
             background-color: #4b5563; /* Gray-600 */
             border-radius: 9999px;
             transition: all 0.3s;
        }
        .toggle-checkbox:checked {
            left: 1.25rem; 
            border-color: white; 
        }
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/users/index.blade.php ENDPATH**/ ?>
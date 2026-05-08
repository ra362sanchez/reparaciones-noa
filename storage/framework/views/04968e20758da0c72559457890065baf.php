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
    <script>
        function branchPageData() {
            return {
                showEditModal: false,
                isEditing: false,
                showUsersModal: false,
                showConfirmDelete: false,
                branchToProcess: null,
                editingBranch: {},
                localBranches: <?php echo json_encode($branches->load('users'), 15, 512) ?>,
                userSearch: '',
                currentBranchId: null,
                closeAllModals() {
                    this.showEditModal = false;
                    this.showUsersModal = false;
                    this.showConfirmDelete = false;
                },

                init() {
                    window.addEventListener('open-branch-create-modal', () => this.openCreateModal());
                },

                openCreateModal() {
                    this.closeAllModals();
                    this.isEditing = false;
                    this.editingBranch = {
                        name: '', country: 'México', state: 'Oaxaca', city: '',
                        address: '', zip_code: '', phone: '', email: '', is_active: true
                    };
                    this.showEditModal = true;
                },

                openEditModal(branchId) {
                    this.closeAllModals();
                    const branch = this.localBranches.find(b => b.id === branchId);
                    if (!branch) return;
                    this.isEditing = true;
                    this.editingBranch = { ...branch };
                    this.showEditModal = true;
                },

                async saveBranch() {
                    const url = this.isEditing 
                         ? `/sistema/sucursales/${this.editingBranch.id}` 
                         : '/sistema/sucursales';
                    const method = this.isEditing ? 'PUT' : 'POST';

                    try {
                        const res = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.editingBranch)
                        });

                        if (res.ok) {
                            window.location.reload();
                        } else {
                            const data = await res.json();
                            alert(data.message || 'Error al guardar sucursal');
                        }
                    } catch (e) {
                        alert('Error de conexión');
                    }
                },

                triggerDelete(branchId) {
                    this.closeAllModals();
                    const branch = this.localBranches.find(b => b.id === branchId);
                    if (!branch) return;
                    this.branchToProcess = branch;
                    this.showConfirmDelete = true;
                },

                async executeDelete() {
                    if (!this.branchToProcess) return;

                    try {
                        const res = await fetch(`/sistema/sucursales/${this.branchToProcess.id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (res.ok) {
                            window.location.reload();
                        } else {
                            alert('Error al eliminar sucursal');
                        }
                    } catch (e) {
                        alert('Error de conexión');
                    }
                },

                openUsersModal(branchId) {
                    this.closeAllModals();
                    const branch = this.localBranches.find(b => b.id === branchId);
                    if (!branch) return;
                    this.currentBranchId = branch.id;
                    this.authorizedUsers = (branch.users || []).map(u => u.id);
                    this.userSearch = '';
                    this.showUsersModal = true;
                },
                toggleUserAccess(userId) {
                    const idx = this.authorizedUsers.indexOf(userId);
                    if (idx > -1) {
                        this.authorizedUsers.splice(idx, 1);
                    } else {
                        this.authorizedUsers.push(userId);
                    }
                    fetch('/sistema/sucursales/' + this.currentBranchId + '/usuarios', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ users: this.authorizedUsers })
                    });
                }
            };
        }
    </script>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    <?php echo e(__('Configuración de Sucursales')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Configuración</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Sucursales</span>
                </div>
            </div>
            <div class="flex space-x-2">
                 <button onclick="window.dispatchEvent(new CustomEvent('open-branch-create-modal'))" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg shadow-blue-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Nueva Sucursal
                 </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="branchPageData()">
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
                        <?php if (isset($component)) { $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toolbar-icons','data' => ['exportRoute' => 'sistema.branches.export']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toolbar-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exportRoute' => 'sistema.branches.export']); ?>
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
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        NOMBRE
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        DIRECCIÓN
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    TELÉFONO
                                </th>
                                <th scope="col" class="px-6 py-3 text-center">
                                    ESTADO
                                </th>
                                <th scope="col" class="px-6 py-3 text-right">
                                    ACCIONES
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition">
                                <td class="px-6 py-4 font-medium text-gray-200 whitespace-nowrap flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <?php echo e($branch->name); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <?php echo e($branch->address ?? '—'); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <?php echo e($branch->phone ?? '—'); ?>

                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if($branch->is_active): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Activa
                                    </span>
                                    <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Inactiva
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <!-- Authorized Users Button -->
                                        <!-- Authorized Users Button -->
                                        <button @click="openUsersModal(<?php echo e($branch->id); ?>)" class="inline-flex items-center px-3 py-1 bg-gray-700 border border-black rounded-md font-semibold text-xs text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-600 hover:text-white focus:outline-none transition ease-in-out duration-150">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            Usuarios autorizados
                                        </button>
                                        <!-- Edit Button -->
                                        <button @click="openEditModal(<?php echo e($branch->id); ?>)" class="p-1.5 bg-blue-600 rounded-lg text-white hover:bg-blue-500 transition shadow-md shadow-blue-900/20" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-400">
                                    No hay sucursales registradas.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <!-- El cierre del py-12 se movió al final -->

        <!-- Authorized Users Modal -->
        <div x-show="showUsersModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-70" @click="showUsersModal = false"></div>

            <!-- Modal Box -->
            <div x-show="showUsersModal"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-gray-800 rounded-xl shadow-2xl border border-black w-full max-w-2xl z-10">

                <!-- Header -->
                <div class="flex items-center justify-between px-5 py-4 border-b border-black">
                    <h3 class="text-lg font-semibold text-gray-200">Usuarios Autorizados</h3>
                    <div class="flex items-center gap-2">
                        <div class="relative">
                            <input type="text" x-model="userSearch" class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 pl-3 pr-3 py-1.5 w-48" placeholder="Buscar [ENTER]">
                        </div>
                        <button @click="userSearch = ''" class="p-1.5 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition" title="Actualizar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <button @click="showUsersModal = false" class="p-1.5 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition" title="Cerrar">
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
                                        USUARIO
                                    </div>
                                </th>
                                <th scope="col" class="px-5 py-3 cursor-pointer hover:text-yellow-500">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                        NIVEL DE ACCESO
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
                            <?php $__currentLoopData = $allUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-black hover:bg-gray-700 transition"
                                x-show="!userSearch || '<?php echo e(strtolower($user->name . ' ' . ($user->surname ?? ''))); ?>'.includes(userSearch.toLowerCase())">
                                <td class="px-5 py-3 font-medium text-gray-200">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <?php echo e($user->name); ?> <?php echo e($user->surname ?? ''); ?>

                                    </div>
                                </td>
                                <td class="px-5 py-3 text-gray-300"><?php echo e($user->role ?? '—'); ?></td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex justify-end">
                                        <div class="relative inline-block w-10 select-none">
                                            <input type="checkbox"
                                                   :checked="authorizedUsers.includes(<?php echo e($user->id); ?>)"
                                                   @change="toggleUserAccess(<?php echo e($user->id); ?>)"
                                                   class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-2 appearance-none cursor-pointer"
                                                   id="user-toggle-<?php echo e($user->id); ?>" />
                                            <label class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-600 cursor-pointer"
                                                   :class="{ '!bg-green-500': authorizedUsers.includes(<?php echo e($user->id); ?>) }"
                                                   for="user-toggle-<?php echo e($user->id); ?>"></label>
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
                    <button @click="showUsersModal = false" class="px-5 py-1.5 bg-gray-700 border border-black text-gray-300 hover:text-white hover:bg-gray-600 rounded text-sm font-medium transition">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

        <!-- Edit Modal -->
        <div x-show="showEditModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showEditModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" @click="showEditModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showEditModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full border border-black">
                    <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-bold text-gray-200 mb-6 uppercase tracking-tight flex items-center gap-2" id="modal-title">
                                    <span x-text="isEditing ? 'Editando Sucursal' : 'Nueva Sucursal'"></span>
                                </h3>
                                <form @submit.prevent="saveBranch()">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Nombre de Sucursal -->
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Nombre de Sucursal <span class="text-red-500">*</span></label>
                                            <input type="text" x-model="editingBranch.name" required placeholder="Ej. Matriz Central" 
                                                class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 shadow-inner">
                                        </div>

                                        <!-- Dirección -->
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Dirección <span class="text-red-500">*</span></label>
                                            <input type="text" x-model="editingBranch.address" required placeholder="Calle, número y colonia"
                                                class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 shadow-inner">
                                        </div>

                                        <!-- Teléfono -->
                                        <div>
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Teléfono</label>
                                            <input type="text" x-model="editingBranch.phone" placeholder="(000) 000-0000"
                                                class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 shadow-inner">
                                        </div>

                                        <!-- Email -->
                                        <div>
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Email <span class="text-gray-600 text-[10px] lowercase">(opcional)</span></label>
                                            <input type="email" x-model="editingBranch.email" placeholder="ejemplo@sucursal.com"
                                                class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 shadow-inner">
                                        </div>

                                        <!-- Estado -->
                                        <div>
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Estado</label>
                                            <input type="text" x-model="editingBranch.state" placeholder="Ej. Oaxaca"
                                                class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 shadow-inner">
                                        </div>

                                        <!-- Campos secundarios (Opcionales / Colapsados o simples) -->
                                        <div class="md:col-span-2 grid grid-cols-2 gap-4 border-t border-gray-700/50 pt-4 mt-2">
                                            <div>
                                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Ciudad</label>
                                                <input type="text" x-model="editingBranch.city" class="bg-gray-900/50 border border-black text-gray-400 text-xs rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-2">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Estado / Activa</label>
                                                <div class="flex items-center gap-3 mt-1.5">
                                                    <label class="relative inline-flex items-center cursor-pointer">
                                                        <input type="checkbox" x-model="editingBranch.is_active" class="sr-only peer">
                                                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                                    </label>
                                                    <span class="text-xs font-bold" :class="editingBranch.is_active ? 'text-green-500' : 'text-red-500'" x-text="editingBranch.is_active ? 'Sucursal Activa' : 'Sucursal Inactiva'"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 flex flex-row-reverse gap-3">
                                        <button type="submit" class="inline-flex items-center px-10 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-black uppercase tracking-widest rounded-lg text-sm transition shadow-lg shadow-blue-900/30">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                            </svg>
                                            Guardar
                                        </button>
                                        <button type="button" @click="showEditModal = false" class="px-8 py-2.5 bg-gray-700 text-gray-300 font-black uppercase tracking-widest rounded-lg text-sm hover:bg-gray-600 transition">
                                            Cancelar
                                        </button>
                                    </div>
                                </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showConfirmDelete" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showConfirmDelete" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-black/80 transition-opacity" aria-hidden="true" @click="showConfirmDelete = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showConfirmDelete" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-700">
                <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-800">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-900/40 sm:mx-0 sm:h-10 sm:w-10 border border-red-500/50">
                            <svg class="h-6 w-6 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-bold text-white uppercase tracking-tight">Eliminar Sucursal</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-400">
                                    ¿Estás seguro de que deseas eliminar la sucursal <span class="text-white font-bold" x-text="branchToProcess ? branchToProcess.name : ''"></span>?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-lg">
                    <button type="button" @click="executeDelete()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-8 py-2 bg-red-600 text-xs font-black uppercase tracking-widest text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto transition-all shadow-lg shadow-red-900/30">
                        Eliminar
                    </button>
                    <button type="button" @click="showConfirmDelete = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-600 shadow-sm px-8 py-2 bg-gray-700 text-xs font-black uppercase tracking-widest text-gray-300 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:mt-0 sm:ml-3 sm:w-auto transition-all">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Style toggle -->
    <style>
        .toggle-checkbox:checked {
            right: 0;
            border-color: #68D391;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #48bb78 !important;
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
             background-color: #4b5563;
             border-radius: 9999px;
             transition: all 0.3s;
        }
        .toggle-checkbox:checked {
            left: 1.25rem; 
            border-color: white; 
        }
    </style>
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/branches/index.blade.php ENDPATH**/ ?>
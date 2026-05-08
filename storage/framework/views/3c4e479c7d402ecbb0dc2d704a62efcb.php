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
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">Usuarios del Punto de Venta</h2>
     <?php $__env->endSlot(); ?>
    <div class="py-12" x-data="posAuthorizedUsers()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <!-- Search -->
                <div class="p-6 border-b border-black flex justify-between items-center">
                    <h3 class="text-base font-medium text-gray-200">Listado</h3>
                    <form method="GET" action="<?php echo e(route('pos.authorized_users.index')); ?>">
                        <input type="text" name="search" placeholder="Buscar [ENTER]" value="<?php echo e(request('search')); ?>"
                               class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-6 py-3">Nombre Completo</th>
                                <th class="px-6 py-3">Nivel de Acceso</th>
                                <th class="px-6 py-3">Correo</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-full bg-gray-700 flex items-center justify-center text-xs text-yellow-400 font-bold">
                                                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                            </span>
                                            <span class="font-medium text-white"><?php echo e($user->name); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded bg-gray-700 text-yellow-300 font-semibold">
                                            <?php echo e($user->role ?? 'Super-Administrador'); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1 text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            <?php echo e($user->email); ?>

                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button @click="openBranchModal(<?php echo e(json_encode($user)); ?>)" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-yellow-400 text-xs rounded font-semibold inline-flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                            Permisos
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-gray-500">Ningún dato disponible</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4"><?php echo e($users->links()); ?></div>
            </div>
        </div>
        
        <!-- Branch Permissions Modal -->
        <div x-show="showBranchModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" x-cloak>
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="showBranchModal = false"></div>
            
            <div x-show="showBranchModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-gray-900 rounded-2xl shadow-3xl w-full max-w-2xl overflow-hidden flex flex-col border border-gray-800">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 flex items-center justify-between border-b border-gray-800 bg-gray-900/50">
                    <h3 class="text-lg font-bold text-white tracking-tight">Sucursales</h3>
                    
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <input type="text" x-model="branchSearch" placeholder="Buscar [ENTER]" 
                                   class="pl-10 pr-4 py-1.5 bg-gray-950 border border-gray-800 rounded-lg text-sm text-gray-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all w-48 placeholder-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3 top-2.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <button class="p-2 text-gray-500 hover:text-white hover:bg-gray-800 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="overflow-y-auto max-h-[50vh] p-6 bg-gray-950/20">
                    <table class="w-full text-sm">
                        <thead class="text-[10px] font-black uppercase text-gray-500 tracking-widest border-b border-gray-800">
                            <tr>
                                <th class="px-4 py-3 text-left">Sucursal</th>
                                <th class="px-4 py-3 text-left">Dirección</th>
                                <th class="px-4 py-3 text-right">Acceso</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <template x-for="branch in filteredBranches" :key="branch.id">
                                <tr class="hover:bg-gray-800/50 transition-colors group">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-gray-900 border border-gray-800 text-gray-500 flex items-center justify-center group-hover:bg-gray-800 group-hover:text-blue-400 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            </div>
                                            <span class="font-bold text-gray-200 tracking-tight" x-text="branch.name"></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-gray-500 text-xs font-medium" x-text="branch.address || '—'"></td>
                                    <td class="px-4 py-4 text-right">
                                        <button @click="toggleBranch(branch.id)" 
                                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                                :class="userBranches.includes(branch.id) ? 'bg-green-600' : 'bg-gray-700'">
                                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-lg ring-0 transition duration-200 ease-in-out"
                                                  :class="userBranches.includes(branch.id) ? 'translate-x-5' : 'translate-x-0'"></span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 border-t border-gray-800 flex justify-end items-center gap-3 bg-gray-900/50">
                    <button @click="showBranchModal = false" class="px-8 py-2 bg-gray-800 border border-gray-700 text-gray-300 hover:text-white hover:bg-gray-700 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function posAuthorizedUsers() {
            return {
                showBranchModal: false,
                branchSearch: '',
                currentUser: null,
                userBranches: [],
                allBranches: <?php echo json_encode($branches, 15, 512) ?>,
                openBranchModal(user) {
                    this.currentUser = user;
                    this.userBranches = (user.branches || []).map(b => b.id);
                    this.showBranchModal = true;
                },
                get filteredBranches() {
                    if (!this.branchSearch) return this.allBranches;
                    return this.allBranches.filter(b => b.name.toLowerCase().includes(this.branchSearch.toLowerCase()));
                },
                async toggleBranch(branchId) {
                    const isAdding = !this.userBranches.includes(branchId);
                    
                    if (isAdding) {
                        this.userBranches.push(branchId);
                    } else {
                        this.userBranches = this.userBranches.filter(id => id !== branchId);
                    }

                    try {
                        const response = await fetch(`<?php echo e(url('sistema/usuarios')); ?>/${this.currentUser.id}/sucursales`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({ branches: this.userBranches })
                        });
                        
                        if (!response.ok) throw new Error();
                        
                    } catch (error) {
                        // Revert on error
                        if (isAdding) {
                            this.userBranches = this.userBranches.filter(id => id !== branchId);
                        } else {
                            this.userBranches.push(branchId);
                        }
                        alert('Error al actualizar permisos');
                    }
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/pos/authorized_users/index.blade.php ENDPATH**/ ?>
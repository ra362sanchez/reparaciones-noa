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
                    <?php echo e(__('Agenda de clientes')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Agenda</span>
                    <span class="mx-1">›</span>
                    <span class="text-blue-500">Clientes</span>
                </div>
            </div>
            <div class="flex space-x-2">

                <!-- Create Button -->
                <button x-data @click="$dispatch('open-client-form')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6" x-data="clientPageData()" @open-client-form.window="showForm = true; resetForm()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- ===================== LIST VIEW ===================== -->
            <div x-show="!showForm">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <!-- Personas Card -->
                    <div class="bg-gray-800 bg-opacity-70 overflow-hidden rounded-xl border border-black p-5 flex items-center justify-between shadow-lg">
                        <div class="flex items-center">
                             <div class="text-gray-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="text-sm font-bold text-gray-300 uppercase tracking-widest">CLIENTES PERSONAS</div>
                        </div>
                        <div class="text-2xl font-bold text-white"><?php echo e($clientsPersonaCount ?? 0); ?></div>
                    </div>
                     <!-- Empresas Card -->
                     <div class="bg-gray-800 bg-opacity-70 overflow-hidden rounded-xl border border-black p-5 flex items-center justify-between shadow-lg">
                        <div class="flex items-center">
                             <div class="text-gray-400 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="text-sm font-bold text-gray-300 uppercase tracking-widest">CLIENTES EMPRESAS</div>
                        </div>
                         <div class="text-2xl font-bold text-white"><?php echo e($clientsEmpresaCount ?? 0); ?></div>
                    </div>
                </div>

                <div class="bg-[#1f2937] overflow-hidden shadow-2xl rounded-xl border border-black">
                    <!-- Table Header / Actions -->
                    <div class="p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="text-lg font-bold text-gray-100">Listado</div>
                        <div class="flex items-center gap-2 w-full md:w-auto">
                            <div class="relative w-full md:w-80">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input type="text" class="bg-gray-900 border border-black text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 shadow-sm" placeholder="Buscar [ENTER]">
                            </div>
                            <?php if (isset($component)) { $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toolbar-icons','data' => ['exportRoute' => 'agenda.clients.export']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toolbar-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exportRoute' => 'agenda.clients.export']); ?>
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
                    <div class="overflow-x-auto px-5 pb-6">
                        <table class="w-full text-sm text-left text-gray-400">
                            <thead class="text-xs text-gray-400 uppercase border-b border-transparent">
                                <tr>
                                    <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                        <div class="flex items-center font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2 text-gray-500 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 9l4-4 4 4" />
                                                <path d="M16 15l-4 4-4-4" />
                                            </svg>
                                            TIPO
                                        </div>
                                    </th>
                                    <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                        <div class="flex items-center font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2 text-gray-500 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 9l4-4 4 4" />
                                                <path d="M16 15l-4 4-4-4" />
                                            </svg>
                                            NOMBRE
                                        </div>
                                    </th>
                                    <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                        <div class="flex items-center font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2 text-gray-500 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 9l4-4 4 4" />
                                                <path d="M16 15l-4 4-4-4" />
                                            </svg>
                                            TELÉFONO
                                        </div>
                                    </th>
                                    <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                        <div class="flex items-center font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2 text-gray-500 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 9l4-4 4 4" />
                                                <path d="M16 15l-4 4-4-4" />
                                            </svg>
                                            CORREO
                                        </div>
                                    </th>
                                    <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                        <div class="flex items-center font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2 text-gray-500 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 9l4-4 4 4" />
                                                <path d="M16 15l-4 4-4-4" />
                                            </svg>
                                            NOTAS
                                        </div>
                                    <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group text-right">
                                        <div class="flex items-center justify-end font-bold">
                                            ACCIONES
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $clients ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition">
                                    <td class="py-3 px-2 text-gray-300">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php echo e($client->type === 'Empresa' ? 'bg-blue-900 text-blue-300' : 'bg-green-900 text-green-300'); ?>">
                                            <?php echo e($client->type ?? 'Persona'); ?>

                                        </span>
                                    </td>
                                    <td class="py-3 px-2 text-gray-200 font-medium"><?php echo e($client->name); ?> <?php echo e($client->surname ?? ''); ?></td>
                                    <td class="py-3 px-2 text-gray-300"><?php echo e($client->phone ?? '—'); ?></td>
                                    <td class="py-3 px-2 text-gray-300"><?php echo e($client->email ?? '—'); ?></td>
                                    <td class="py-3 px-2 text-gray-400 text-xs max-w-xs truncate"><?php echo e($client->notes ?? '—'); ?></td>
                                    <td class="py-3 px-2 text-right space-x-1 whitespace-nowrap">
                                        <button @click="editClient(<?php echo e(json_encode($client)); ?>)" class="p-1.5 bg-blue-600/20 text-blue-400 border border-blue-600/30 rounded-lg hover:bg-blue-600 hover:text-white transition shadow-sm" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <button @click="confirmDelete(<?php echo e(json_encode($client)); ?>)" class="p-1.5 bg-red-600/20 text-red-400 border border-red-600/30 rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="py-4">
                                        <div class="bg-[#374151] rounded-lg p-3 text-center text-gray-300 text-sm font-medium shadow-inner">
                                            Ningún dato disponible
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Confirmar Eliminación ============ -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showDeleteModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-sm z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:24px;text-align:center;">
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(220,38,38,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;color:#f87171;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0 0 8px;">Eliminar Cliente</h3>
                            <p style="color:#9ca3af;font-size:14px;margin:0 0 6px;">¿Eliminar al cliente:</p>
                            <p style="color:#f87171;font-size:15px;font-weight:600;margin:0 0 20px;" x-text="deletingClient.name + ' ' + (deletingClient.surname || '')"></p>
                            <p style="color:#6b7280;font-size:13px;margin:0 0 24px;">Esta acción no se puede deshacer.</p>
                            <div style="display:flex;gap:12px;justify-content:center;">
                                <button @click="showDeleteModal = false" style="padding:10px 24px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">Cancelar</button>
                                <button @click="deleteClient()" style="padding:10px 24px;background:#dc2626;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 14px rgba(220,38,38,0.3);">Sí, eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===================== CREATE/EDIT FORM (Elegante & Compacto) ===================== -->
            <div x-show="showForm" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-[1000] flex justify-center">
                <form method="POST" :action="isEditing ? `/agenda/clientes/${editId}` : '<?php echo e(route('agenda.clients.store')); ?>'" enctype="multipart/form-data" class="w-full max-w-lg">
                    <?php echo csrf_field(); ?>
                    <template x-if="isEditing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="bg-[#111827] rounded-[1.5rem] border border-gray-800 shadow-2xl overflow-hidden transform transition-all">
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-gray-800 bg-[#1a1f2c]">
                            <h3 class="text-sm font-black text-white uppercase tracking-[0.2em]" x-text="isEditing ? 'Editar Cliente' : 'Nuevo Cliente'"></h3>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Top Section: Photo + Main Info -->
                            <div class="flex gap-6">
                                <!-- Photo -->
                                <div class="w-24 h-24 bg-[#1f2937] rounded-2xl border border-gray-700 flex flex-col items-center justify-center cursor-pointer group hover:border-blue-500 transition-all flex-shrink-0 relative overflow-hidden" @click="$refs.clientPhoto.click()">
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoPreview">
                                        <div class="flex flex-col items-center text-gray-600 group-hover:text-blue-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="text-[8px] font-bold uppercase">Foto</span>
                                        </div>
                                    </template>
                                </div>
                                <input type="file" x-ref="clientPhoto" name="photo" class="hidden" accept="image/*" @change="const file = $event.target.files[0]; if(file){ const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">

                                <!-- Row 1 Fields -->
                                <div class="flex-1 space-y-4">
                                    <div class="relative">
                                        <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Tipo de Cliente</label>
                                        <select name="type" x-model="form.type" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all appearance-none cursor-pointer">
                                            <option value="Persona">Persona</option>
                                            <option value="Empresa">Empresa</option>
                                        </select>
                                    </div>
                                    <div class="relative">
                                        <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Nombre <span class="text-red-500">*</span></label>
                                        <input type="text" name="name" x-model="form.name" required class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                                    </div>
                                </div>
                            </div>

                            <!-- Grid Fields -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="relative">
                                    <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Apellido <span class="text-red-500">*</span></label>
                                    <input type="text" name="surname" x-model="form.surname" required class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                                </div>
                                <div class="relative">
                                    <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Teléfono</label>
                                    <input type="text" name="phone" x-model="form.phone" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                                </div>
                            </div>

                            <div class="relative">
                                <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Correo Electrónico</label>
                                <input type="email" name="email" x-model="form.email" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold h-10 px-4 outline-none focus:border-blue-500 transition-all">
                            </div>

                            <div class="relative">
                                <label class="absolute -top-2 left-3 bg-[#111827] px-1 text-[8px] font-black text-gray-500 uppercase tracking-widest z-10">Nota / Observación</label>
                                <textarea name="notes" x-model="form.notes" rows="2" class="w-full bg-[#1f2937] border border-gray-800 rounded-xl text-white text-xs font-bold p-4 outline-none focus:border-blue-500 transition-all resize-none"></textarea>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 border-t border-gray-800 bg-[#1a1f2c] flex justify-end gap-3">
                            <button type="button" @click="showForm = false" class="px-4 py-2 text-[10px] font-black text-gray-500 uppercase tracking-widest hover:text-white transition-colors">
                                Cancelar
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white text-[10px] font-black uppercase tracking-widest rounded-lg transition-all shadow-lg shadow-blue-900/20 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Guardar
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        function clientPageData() {
            return {
                showForm: false,
                showDeleteModal: false,
                isEditing: false,
                editId: null,
                deletingClient: {},
                activeTab: 'contacto',
                photoPreview: null,
                form: {
                    type: 'Persona',
                    name: '',
                    surname: '',
                    curp: '',
                    gender: 'Masculino',
                    birthdate: '',
                    notes: '',
                    country: 'México',
                    state: '',
                    city: '',
                    address: '',
                    zip_code: '',
                    phone: '',
                    mobile: '',
                    email: '',
                    website: '',
                    credit_limit: '',
                    balance: '0.00'
                },
                resetForm() {
                    this.isEditing = false;
                    this.showDeleteModal = false;
                    this.editId = null;
                    this.deletingClient = {};
                    this.activeTab = 'contacto';
                    this.photoPreview = null;
                    this.form = {
                        type: 'Persona',
                        name: '',
                        surname: '',
                        curp: '',
                        gender: 'Masculino',
                        birthdate: '',
                        notes: '',
                        country: 'México',
                        state: '',
                        city: '',
                        address: '',
                        zip_code: '',
                        phone: '',
                        mobile: '',
                        email: '',
                        website: '',
                        credit_limit: '',
                        balance: '0.00'
                    };
                },
                editClient(client) {
                    this.resetForm();
                    this.isEditing = true;
                    this.editId = client.id;
                    this.showForm = true;
                    
                    if (client.photo) {
                        this.photoPreview = `/storage/${client.photo}`;
                    }

                    // Populate form
                    Object.keys(this.form).forEach(key => {
                        if (client.hasOwnProperty(key)) {
                            this.form[key] = client[key] || '';
                        }
                    });
                    
                    // Specific overrides if needed
                    this.form.type = client.type || 'Persona';
                },
                confirmDelete(client) {
                    this.deletingClient = client;
                    this.showDeleteModal = true;
                },
                async deleteClient() {
                    const id = this.deletingClient.id;
                    try {
                        const response = await fetch(`/agenda/clientes/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            const error = await response.json();
                            alert(error.message || 'Error al eliminar el cliente');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de red al intentar eliminar el cliente');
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/agenda/clients/index.blade.php ENDPATH**/ ?>
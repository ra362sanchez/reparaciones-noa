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
    <style>
        .refreshing { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        /* Pill row styles */
        .pill-row {
            background-color: #1a202c; /* bg-gray-900 equivalent */
            border-radius: 9999px;
            margin-bottom: 0.5rem;
            border: 1px solid #2d3748; /* border-gray-800 equivalent */
            transition: all 0.2s;
        }
        .pill-row:hover {
            background-color: #2d3748;
            border-color: #4a5568;
        }
        .icon-circle {
            width: 28px;
            height: 28px;
            background-color: #2d3748;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
        }
        .action-btn-historial {
            background-color: #2d3748;
            color: #edf2f7;
            padding: 0.3rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.65rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            transition: background 0.2s;
        }
        .action-btn-historial:hover { background-color: #4a5568; }
        
        .action-btn-edit {
            background-color: #3182ce;
            color: white;
            padding: 0.4rem;
            border-radius: 0.5rem;
            transition: background 0.2s;
        }
        .action-btn-edit:hover { background-color: #2b6cb0; }

        .action-btn-delete {
            background-color: transparent;
            color: #718096;
            padding: 0.4rem;
            border-radius: 0.5rem;
            transition: color 0.2s;
        }
        .action-btn-delete:hover { color: #e53e3e; }
    </style>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-start">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-6 h-6 bg-blue-500/20 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-100">
                        Equipos (Historial)
                    </h2>
                </div>
                <div class="flex items-center text-xs text-gray-500 ml-8">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-blue-400 transition">Principal</a>
                    <span class="mx-1.5 opacity-50">›</span>
                    <span class="hover:text-blue-400 cursor-pointer">Taller</span>
                    <span class="mx-1.5 opacity-50">›</span>
                    <span class="text-blue-400 font-medium">Equipos</span>
                </div>
            </div>
            <div>
                <button x-data @click="$dispatch('open-new-equipment-modal')" 
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white px-5 py-2 rounded-lg font-bold text-sm transition-all shadow-lg shadow-blue-600/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="equipmentPageData()" @open-new-equipment-modal.window="resetNewEquipmentForm(); showNewEquipmentModal = true">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1a202c] shadow-2xl rounded-2xl border border-gray-800 overflow-hidden">
                
                <!-- Listado Header -->
                <div class="px-8 py-6 flex flex-col md:flex-row justify-between items-center bg-[#1a202c]">
                    <h3 class="text-xl font-bold text-gray-100">Listado</h3>
                    
                    <div class="flex items-center gap-3">
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-500 group-focus-within:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" 
                                class="bg-[#111827] border-none text-gray-200 text-sm rounded-xl focus:ring-2 focus:ring-blue-600 block w-full md:w-80 pl-11 p-3 transition-all placeholder:text-gray-600" 
                                placeholder="Buscar [ENTER]">
                        </div>
                        
                        <button @click="refreshAll()" class="p-3 bg-[#111827] text-gray-400 hover:text-white rounded-xl transition-colors border border-gray-800/50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" :class="{ 'refreshing': refreshing }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Table Content -->
                <div class="px-8 pb-8">
                    <table class="w-full text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 w-16"></th>
                                <th class="px-4 py-2 text-left">SERIE/IMEI</th>
                                <th class="px-4 py-2 text-left">MARCA</th>
                                <th class="px-4 py-2 text-left">MODELO</th>
                                <th class="px-4 py-2 text-left">TIPO</th>
                                <th class="px-4 py-2"></th>
                            </tr>
                        </thead>
                    </table>
                    
                    <div class="space-y-3">
                        <template x-for="item in filteredEquipment" :key="item.id">
                            <div class="pill-row px-6 py-3 flex items-center justify-between">
                                <div class="flex items-center gap-6 flex-1">
                                    <div class="icon-circle">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    
                                    <div class="w-1/4">
                                        <span class="text-gray-100 font-bold text-sm tracking-wider" x-text="item.serial_number"></span>
                                    </div>
                                    
                                    <div class="w-1/6">
                                        <span class="text-gray-400 text-sm font-medium" x-text="item.brand ? item.brand.name : '—'"></span>
                                    </div>
                                    
                                    <div class="w-1/6">
                                        <span class="text-gray-400 text-sm font-medium" x-text="item.device_model ? item.device_model.name : '—'"></span>
                                    </div>
                                    
                                    <div class="w-1/6">
                                        <span class="text-gray-500 text-xs font-semibold uppercase tracking-widest" x-text="item.device_type ? item.device_type.name : '—'"></span>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3">
                                    <button @click="loadHistory(item)" class="action-btn-historial group">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Historial
                                    </button>
                                    
                                    <button @click="editEquipment(item)" class="action-btn-edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    
                                    <button @click="deleteEquipment(item)" class="action-btn-delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                        
                        <!-- Empty State -->
                        <div x-show="filteredEquipment.length === 0" class="py-16 text-center bg-[#1a202c]/50 rounded-3xl border border-gray-800/50 border-dashed">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-700 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span class="text-gray-500 font-medium">No se encontraron equipos registrados</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Éxito ============ -->
            <div x-show="showSuccess" x-cloak class="fixed inset-0 flex items-center justify-center p-4" style="z-index: 9999;">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);" @click="showSuccess = false"></div>
                <div x-show="showSuccess"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-75"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-75"
                    style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);border:1px solid #334155;border-radius:16px;padding:40px 48px;text-align:center;box-shadow:0 25px 60px rgba(0,0,0,0.6),0 0 0 1px rgba(59,130,246,0.15);min-width:320px;max-width:420px;position:relative;overflow:hidden;z-index:10;">

                    <!-- Glow de fondo -->
                    <div style="position:absolute;inset:0;background:radial-gradient(circle at 50% 0%,rgba(34,197,94,0.12) 0%,transparent 70%);pointer-events:none;"></div>

                    <!-- Círculo animado -->
                    <div style="margin:0 auto 20px;width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#16a34a,#22c55e);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 12px rgba(34,197,94,0.12),0 8px 24px rgba(34,197,94,0.3);">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:36px;height:36px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <!-- Título -->
                    <h3 style="font-size:20px;font-weight:800;color:#f8fafc;margin:0 0 8px;letter-spacing:-0.3px;">¡Guardado!</h3>

                    <!-- Mensaje dinámico -->
                    <p x-text="successMessage" style="font-size:14px;color:#94a3b8;margin:0 0 24px;line-height:1.6;"></p>

                    <!-- Barra de progreso -->
                    <div style="height:3px;background:#1e3a2f;border-radius:999px;overflow:hidden;margin-bottom:20px;">
                        <div x-ref="progressBar" style="height:100%;background:linear-gradient(90deg,#16a34a,#4ade80);border-radius:999px;width:100%;transition:width 3s linear;"></div>
                    </div>

                    <!-- Botón cerrar -->
                    <button @click="showSuccess = false"
                        style="background:rgba(34,197,94,0.15);color:#4ade80;border:1px solid rgba(34,197,94,0.3);border-radius:8px;padding:9px 28px;font-size:14px;font-weight:700;cursor:pointer;letter-spacing:0.3px;"
                        onmouseover="this.style.background='rgba(34,197,94,0.25)'" onmouseout="this.style.background='rgba(34,197,94,0.15)'">
                        Entendido
                    </button>
                </div>
            </div>

            <!-- ============ MODAL: Error ============ -->
            <div x-show="showErrorModal" x-cloak class="fixed inset-0 flex items-center justify-center p-4" style="z-index: 9999;">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);" @click="showErrorModal = false"></div>
                <div x-show="showErrorModal"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-75"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-75"
                    style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);border:1px solid #334155;border-radius:16px;padding:40px 48px;text-align:center;box-shadow:0 25px 60px rgba(0,0,0,0.6),0 0 0 1px rgba(220,38,38,0.15);min-width:320px;max-width:420px;position:relative;overflow:hidden;z-index:10;">

                    <!-- Glow de fondo -->
                    <div style="position:absolute;inset:0;background:radial-gradient(circle at 50% 0%,rgba(239,68,68,0.12) 0%,transparent 70%);pointer-events:none;"></div>

                    <!-- Círculo animado -->
                    <div style="margin:0 auto 20px;width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#dc2626,#ef4444);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 12px rgba(239,68,68,0.12),0 8px 24px rgba(239,68,68,0.3);">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:36px;height:36px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>

                    <!-- Título -->
                    <h3 style="font-size:20px;font-weight:800;color:#f8fafc;margin:0 0 8px;letter-spacing:-0.3px;">¡Atención!</h3>

                    <!-- Mensaje dinámico -->
                    <p x-text="errorMessage" style="font-size:14px;color:#94a3b8;margin:0 0 24px;line-height:1.6;"></p>

                    <!-- Barra de progreso -->
                    <div style="height:3px;background:#3f1d1d;border-radius:999px;overflow:hidden;margin-bottom:20px;">
                        <div x-ref="errorProgressBar" style="height:100%;background:linear-gradient(90deg,#dc2626,#f87171);border-radius:999px;width:100%;transition:width 4s linear;"></div>
                    </div>

                    <!-- Botón cerrar -->
                    <button @click="showErrorModal = false"
                        style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:9px 28px;font-size:14px;font-weight:700;cursor:pointer;letter-spacing:0.3px;"
                        onmouseover="this.style.background='rgba(239,68,68,0.25)'" onmouseout="this.style.background='rgba(239,68,68,0.15)'">
                        Entendido
                    </button>
                </div>
            </div>

            <!-- ============ MODAL: Historial de Equipo ============ -->
            <div x-show="showHistoryModal" x-cloak class="fixed inset-0 z-[120] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showHistoryModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-5xl z-10"
                         style="background:#1e293b;border-radius:24px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">
                        
                        <!-- Header -->
                        <div class="flex items-center justify-between p-6 border-b border-gray-800">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-600/10 p-3 rounded-xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-white leading-none mb-1">Historial del Equipo</h2>
                                    <div class="text-sm text-gray-500">Registro de todas las órdenes de trabajo</div>
                                </div>
                            </div>
                            <button @click="showHistoryModal = false" class="text-gray-400 hover:text-white transition-colors p-2 hover:bg-gray-800 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-6">
                            <!-- Info Card -->
                            <template x-if="selectedHistory">
                                <div class="bg-[#111827]/80 rounded-[20px] p-5 border border-gray-800 flex items-center gap-5 mb-8">
                                    <div class="w-24 h-24 bg-[#1f2937] rounded-xl border border-gray-700 flex items-center justify-center flex-shrink-0 relative overflow-hidden">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <div class="absolute inset-0 flex items-center justify-center opacity-20 pointer-events-none">
                                             <svg style="width:120px;height:120px;color:rgba(255,255,255,0.05);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-2xl font-bold text-white mb-1" x-text="(selectedHistory.equipment.brand ? selectedHistory.equipment.brand.name : '') + ', ' + (selectedHistory.equipment.device_model ? selectedHistory.equipment.device_model.name : '')"></div>
                                        <div class="flex items-center gap-2">
                                            <div class="bg-gray-800 p-1.5 rounded-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                                            </div>
                                            <span class="text-gray-400 font-mono text-sm tracking-wider" x-text="selectedHistory.equipment.serial_number"></span>
                                        </div>
                                    </div>
                                    <div class="ml-auto">
                                        <button @click="editEquipment(selectedHistory.equipment); showHistoryModal = false;" class="bg-gray-800 border border-gray-700 p-2.5 rounded-xl hover:bg-gray-700 transition shadow-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div class="flex items-center justify-between mb-4 px-2">
                                <h3 class="text-lg font-bold text-gray-200">Lista de Órdenes</h3>
                                <button @click="loadHistory(selectedHistory.equipment)" class="p-2 text-gray-500 hover:text-blue-500 transition-colors bg-gray-900 border border-gray-800 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="overflow-hidden rounded-2xl border border-gray-800/50 shadow-xl bg-gray-900/40">
                                <table class="w-full text-sm text-left text-gray-400">
                                    <thead class="text-[11px] text-gray-500 uppercase font-bold bg-[#111827]/60 border-b border-gray-800">
                                        <tr>
                                            <th class="px-6 py-4 text-center w-16">N°</th>
                                            <th class="px-6 py-4">Fecha de Entrega</th>
                                            <th class="px-6 py-4">CURP/ID</th>
                                            <th class="px-6 py-4">Cliente</th>
                                            <th class="px-6 py-4 text-right">Precio</th>
                                            <th class="px-6 py-4 text-center w-32">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-800/60">
                                        <template x-if="loadingHistory">
                                            <tr>
                                                <td colspan="6" class="py-20 text-center">
                                                    <div class="flex flex-col items-center gap-3">
                                                        <div class="w-8 h-8 border-2 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                                                        <span class="text-gray-500 font-medium tracking-wide">Cargando historial...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template x-if="!loadingHistory && selectedHistory && selectedHistory.workOrders.length > 0">
                                            <template x-for="(order, index) in selectedHistory.workOrders" :key="order.id">
                                                <tr class="hover:bg-gray-800/30 transition-colors group">
                                                    <td class="px-6 py-4">
                                                        <div class="flex items-center justify-center gap-2">
                                                            <div class="bg-blue-600/10 text-blue-400 p-1 rounded transition-colors group-hover:bg-blue-600 group-hover:text-white">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <span class="font-bold text-gray-300" x-text="order.id"></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <span class="text-gray-400 font-medium" x-text="new Date(order.created_at).toLocaleDateString()"></span>
                                                    </td>
                                                    <td class="px-6 py-4 uppercase font-mono text-xs text-gray-500 tracking-wider" x-text="order.client ? (order.client.curp || '—') : '—'"></td>
                                                    <td class="px-6 py-4 font-bold text-gray-300" x-text="order.client ? order.client.name : '—'"></td>
                                                    <td class="px-6 py-4 text-right">
                                                        <span class="text-white font-bold" x-text="'$' + parseFloat(order.budget || 0).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <div class="flex items-center justify-center gap-2">
                                                            <button class="p-1.5 bg-gray-800 text-gray-400 border border-gray-700 rounded-md hover:bg-gray-700 hover:text-white transition shadow-sm">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                            </button>
                                                            <button class="flex items-center gap-2 px-3 py-1.5 bg-[#1d4ed8] hover:bg-[#2563eb] text-white text-[10px] font-bold uppercase tracking-wider rounded-lg transition-all shadow-lg hover:shadow-blue-500/20 active:scale-95">
                                                                Orden
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template x-if="!loadingHistory && selectedHistory && selectedHistory.workOrders.length === 0">
                                            <tr>
                                                <td colspan="6" class="py-20 text-center">
                                                    <div class="flex flex-col items-center gap-2 text-gray-600">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                        <span class="text-sm">No se encontraron órdenes para este equipo</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Confirmar Eliminación ============ -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[110] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showDeleteModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-sm z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:24px;text-align:center;">
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(220,38,38,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;color:#f87171;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                                </svg>
                            </div>
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0 0 8px;">Eliminar Equipo</h3>
                            <p style="color:#94a3b8;font-size:14px;margin:0 0 6px;">¿Está seguro de eliminar el equipo:</p>
                            <p style="color:#f87171;font-size:15px;font-weight:600;margin:0 0 20px;" x-text="deletingEquipment.serial_number"></p>
                            <p style="color:#64748b;font-size:13px;margin:0 0 24px;">Esta acción eliminará permanentemente el registro.</p>
                            <div style="display:flex;gap:12px;justify-content:center;">
                                <button @click="showDeleteModal = false" style="padding:10px 24px;background:#334155;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancelar</button>
                                <button @click="confirmDelete()" style="padding:10px 24px;background:#dc2626;border:none;color:#fff;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 14px rgba(220,38,38,0.3);">Sí, eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Creando Equipo ============ -->
            <div x-show="showNewEquipmentModal" x-cloak class="fixed inset-0 z-[100] overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showNewEquipmentModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-4xl z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">
                        
                        <!-- Header -->
                        <div style="padding:16px 20px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
                            <h3 style="font-size:16px;font-weight:700;color:#f1f5f9;margin:0;" x-text="editingId ? 'Editando Equipo' : 'Creando Equipo'"></h3>
                            <button type="button" @click="showNewEquipmentModal = false" style="background:none;border:none;color:#94a3b8;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div style="padding:24px;display:flex;gap:24px;">
                            <!-- Column 1: Image Placeholder -->
                            <div style="flex-shrink:0;">
                                <div style="width:160px;height:160px;background:#0f172a;border-radius:12px;border:1px solid #334155;display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative;overflow:hidden;">
                                    <svg style="width:64px;height:64px;color:#334155;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <div style="position:absolute;bottom:8px;right:8px;background:#3b82f6;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                                        <svg style="width:14px;height:14px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Form Fields -->
                            <div style="flex:1;">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                    <!-- Marca -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Marca <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:4px;">
                                            <div style="position:relative;flex:1;">
                                                <div x-show="!brandAddMode">
                                                    <select x-model="newEquipmentForm.brand_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;appearance:none;">
                                                         <option value="" disabled selected>Seleccionar Marca</option>
                                                        <template x-for="b in brands" :key="b.id">
                                                            <option :value="b.id" x-text="b.name"></option>
                                                        </template>
                                                    </select>
                                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </span>
                                                </div>
                                                <div x-show="brandAddMode">
                                                    <input type="text" x-model="quickBrandName" placeholder="Nombre de la marca" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                                </div>
                                            </div>
                                            <div style="display:flex;gap:4px;">
                                                <button x-show="!brandAddMode" @click="brandAddMode = true" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                                                <button x-show="brandAddMode" @click="saveQuickBrand()" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l6-6a1 1 0 00-1.414-1.414L10 11.586l-2.293-2.293z"/><path fill-rule="evenodd" d="M5 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5zm2 0v10h8V5H7z" clip-rule="evenodd"/></svg></button>
                                                <button x-show="brandAddMode" @click="brandAddMode = false" type="button" style="background:#4b5563;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                                <button @click="refreshBrands()" type="button" :disabled="refreshingBrands" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;">
                                                    <svg :class="{ 'refreshing': refreshingBrands }" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modelo -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Modelo <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:4px;">
                                            <div style="position:relative;flex:1;">
                                                <div x-show="!modelAddMode">
                                                    <select x-model="newEquipmentForm.device_model_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;appearance:none;">
                                                         <option value="" disabled selected>Seleccionar Modelo</option>
                                                        <template x-for="m in deviceModels.filter(m => m.brand_id == newEquipmentForm.brand_id)" :key="m.id">
                                                            <option :value="m.id" x-text="m.name"></option>
                                                        </template>
                                                    </select>
                                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </span>
                                                </div>
                                                <div x-show="modelAddMode">
                                                    <input type="text" x-model="quickModelName" placeholder="Nombre del modelo" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                                </div>
                                            </div>
                                            <div style="display:flex;gap:4px;">
                                                <button x-show="!modelAddMode" @click="if(newEquipmentForm.brand_id) modelAddMode = true; else alert('Seleccione Marca primero');" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                                                <button x-show="modelAddMode" @click="saveQuickModel()" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l6-6a1 1 0 00-1.414-1.414L10 11.586l-2.293-2.293z"/><path fill-rule="evenodd" d="M5 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5zm2 0v10h8V5H7z" clip-rule="evenodd"/></svg></button>
                                                <button x-show="modelAddMode" @click="modelAddMode = false" type="button" style="background:#4b5563;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                                <button @click="refreshModels()" type="button" :disabled="refreshingModels" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;">
                                                    <svg :class="{ 'refreshing': refreshingModels }" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                    <!-- Tipo -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Tipo <span style="color:#ef4444;">*</span></label>
                                        <div style="display:flex;gap:4px;">
                                            <div style="position:relative;flex:1;">
                                                <div x-show="!typeAddMode">
                                                    <select x-model="newEquipmentForm.device_type_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;appearance:none;">
                                                         <option value="" disabled selected>Seleccionar Tipo</option>
                                                        <template x-for="t in deviceTypes" :key="t.id">
                                                            <option :value="t.id" x-text="t.name"></option>
                                                        </template>
                                                    </select>
                                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </span>
                                                </div>
                                                <div x-show="typeAddMode">
                                                    <input type="text" x-model="quickTypeName" placeholder="Nombre del tipo" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                                </div>
                                            </div>
                                            <div style="display:flex;gap:4px;">
                                                <button x-show="!typeAddMode" @click="typeAddMode = true" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button>
                                                <button x-show="typeAddMode" @click="saveQuickType()" type="button" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l6-6a1 1 0 00-1.414-1.414L10 11.586l-2.293-2.293z"/><path fill-rule="evenodd" d="M5 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5zm2 0v10h8V5H7z" clip-rule="evenodd"/></svg></button>
                                                <button x-show="typeAddMode" @click="typeAddMode = false" type="button" style="background:#4b5563;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;"><svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                                <button @click="refreshTypes()" type="button" :disabled="refreshingTypes" style="background:#3b82f6;color:white;border:none;border-radius:4px;padding:4px 8px;cursor:pointer;">
                                                    <svg :class="{ 'refreshing': refreshingTypes }" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Serie/IMEI Toggle -->
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Serie/IMEI</label>
                                        <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                                            <div class="relative inline-block w-10 align-middle select-none transition duration-200 ease-in">
                                                <input type="checkbox" id="toggle_serial" x-model="imeiEnabled" @change="toggleImei" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                                <label for="toggle_serial" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-600 cursor-pointer"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Identificador -->
                                <div style="margin-bottom:16px;">
                                    <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Identificador <span style="color:#ef4444;">*</span></label>
                                    <input type="text" x-model="newEquipmentForm.serial_number" :disabled="!imeiEnabled" :style="{ opacity: imeiEnabled ? 1 : 0.6, cursor: imeiEnabled ? 'text' : 'not-allowed' }" placeholder="Ej: SN12345678" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                </div>

                                <!-- Observaciones -->
                                <div>
                                    <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Observaciones</label>
                                    <textarea x-model="newEquipmentForm.observations" rows="3" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:none;"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div style="padding:16px 20px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:12px;background:rgba(15,23,42,0.1);border-radius:0 0 16px 16px;">
                            <button type="button" @click="showNewEquipmentModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:8px 16px;font-size:13px;font-weight:600;cursor:pointer;">Cancelar</button>
                            <button type="button" @click="saveNewEquipment()" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 20px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 6px -1px rgba(59,130,246,0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function equipmentPageData() {
            return {
                showNewEquipmentModal: false,
                showDeleteModal: false,
                showHistoryModal: false,
                showSuccess: false,
                successMessage: '',
                showErrorModal: false,
                errorMessage: '',
                search: '',
                equipment: <?php echo json_encode($equipment, 15, 512) ?>,
                brands: <?php echo json_encode($brands, 15, 512) ?>,
                deviceTypes: <?php echo json_encode($deviceTypes, 15, 512) ?>,
                deviceModels: <?php echo json_encode($deviceModels, 15, 512) ?>,
                deletingEquipment: {},
                selectedHistory: null,
                loadingHistory: false,
                
                newEquipmentForm: {
                    brand_id: '',
                    device_model_id: '',
                    device_type_id: '',
                    identifier: '',
                    serial_number: '',
                    observations: ''
                },
                editingId: null,
                
                brandAddMode: false,
                modelAddMode: false,
                typeAddMode: false,
                quickBrandName: '',
                quickModelName: '',
                quickTypeName: '',
                refreshingBrands: false,
                refreshingModels: false,
                refreshingTypes: false,
                refreshing: false,
                imeiEnabled: true,

                async refreshAll() {
                    this.refreshing = true;
                    try {
                        await Promise.all([
                            this.refreshBrands(),
                            this.refreshModels(),
                            this.refreshTypes()
                        ]);
                    } finally {
                        setTimeout(() => this.refreshing = false, 800);
                    }
                },

                get filteredEquipment() {
                    const q = this.search.toLowerCase();
                    return this.equipment.filter(item => {
                        return !q || 
                            item.serial_number.toLowerCase().includes(q) ||
                            (item.brand && item.brand.name.toLowerCase().includes(q)) ||
                            (item.device_model && item.device_model.name.toLowerCase().includes(q)) ||
                            (item.identifier && item.identifier.toLowerCase().includes(q));
                    });
                },

                toggleImei() {
                    if (!this.imeiEnabled) {
                        this.newEquipmentForm.serial_number = 'GENERICO';
                    } else {
                        this.newEquipmentForm.serial_number = '';
                    }
                },

                showError(msg) {
                    this.errorMessage = msg;
                    this.showErrorModal = true;
                    if (this.$refs.errorProgressBar) {
                        this.$refs.errorProgressBar.style.transition = 'none';
                        this.$refs.errorProgressBar.style.width = '100%';
                        setTimeout(() => {
                            this.$refs.errorProgressBar.style.transition = 'width 4s linear';
                            this.$refs.errorProgressBar.style.width = '0%';
                        }, 50);
                    }
                    setTimeout(() => this.showErrorModal = false, 4000);
                },

                async saveNewEquipment() {
                    if (!this.newEquipmentForm.brand_id || !this.newEquipmentForm.device_model_id || !this.newEquipmentForm.serial_number) {
                        this.showError('Por favor complete los campos obligatorios (Marca, Modelo, Identificador/Serie).');
                        return;
                    }

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        
                        const formData = {
                            ...this.newEquipmentForm,
                            client_id: 1 // Placeholder
                        };

                        const url = this.editingId ? `/equipos/${this.editingId}` : '/equipos';
                        const method = this.editingId ? 'PUT' : 'POST';

                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            if (this.editingId) {
                                const index = this.equipment.findIndex(e => e.id === this.editingId);
                                if (index !== -1) this.equipment[index] = data.equipment;
                            } else {
                                this.equipment.unshift(data.equipment);
                            }
                            this.showNewEquipmentModal = false;
                            
                            this.successMessage = data.message || 'Equipo guardado correctamente';
                            this.showSuccess = true;
                            if (this.$refs.progressBar) {
                                this.$refs.progressBar.style.transition = 'none';
                                this.$refs.progressBar.style.width = '100%';
                                setTimeout(() => {
                                    this.$refs.progressBar.style.transition = 'width 3s linear';
                                    this.$refs.progressBar.style.width = '0%';
                                }, 50);
                            }
                            setTimeout(() => this.showSuccess = false, 3000);

                            this.resetNewEquipmentForm();
                        } else {
                            this.showError(data.message || 'Error al guardar el equipo');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.showError('Ocurrió un error de conexión al procesar la solicitud.');
                    }
                },

                editEquipment(item) {
                    this.editingId = item.id;
                    this.newEquipmentForm = {
                        brand_id: item.brand_id,
                        device_model_id: item.device_model_id,
                        device_type_id: item.device_type_id,
                        identifier: item.identifier,
                        serial_number: item.serial_number,
                        observations: item.observations
                    };
                    this.imeiEnabled = (item.serial_number !== 'GENERICO');
                    this.showNewEquipmentModal = true;
                },

                async loadHistory(item) {
                    this.showHistoryModal = true;
                    this.loadingHistory = true;
                    // Pre-fill equipment info if possible to avoid flicker
                    this.selectedHistory = { equipment: item, workOrders: [] };
                    
                    try {
                        const response = await fetch(`/equipos/${item.id}/history`);
                        const data = await response.json();
                        if (data.success) {
                            this.selectedHistory = data;
                        } else {
                            alert(data.message || 'Error al cargar historial');
                        }
                    } catch (error) {
                        alert('Error de conexión');
                    } finally {
                        this.loadingHistory = false;
                    }
                },

                deleteEquipment(item) {
                    this.deletingEquipment = item;
                    this.showDeleteModal = true;
                },

                async confirmDelete() {
                    const item = this.deletingEquipment;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch(`/equipos/${item.id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.equipment = this.equipment.filter(e => e.id !== item.id);
                            this.showDeleteModal = false;
                            this.deletingEquipment = {};
                        } else {
                            alert(data.message || 'Error al eliminar');
                        }
                    } catch (error) {
                        alert('Error de conexión');
                    }
                },

                resetNewEquipmentForm() {
                    this.newEquipmentForm = { brand_id: '', device_model_id: '', device_type_id: '', identifier: '', serial_number: '', observations: '' };
                    this.editingId = null;
                    this.brandAddMode = false;
                    this.modelAddMode = false;
                    this.typeAddMode = false;
                    this.quickBrandName = '';
                    this.quickModelName = '';
                    this.quickTypeName = '';
                    this.imeiEnabled = true;
                },

                async saveQuickBrand() {
                    if (!this.quickBrandName.trim()) return;
                    const r = await fetch('/quick-create/brand', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ name: this.quickBrandName })
                    });
                    const data = await r.json();
                    if (data.success) {
                        this.brands.push(data.brand);
                        this.newEquipmentForm.brand_id = data.brand.id;
                        this.quickBrandName = '';
                        this.brandAddMode = false;
                    }
                },

                async saveQuickModel() {
                    if (!this.quickModelName.trim() || !this.newEquipmentForm.brand_id) return;
                    const r = await fetch('/quick-create/model', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ brand_id: this.newEquipmentForm.brand_id, name: this.quickModelName })
                    });
                    const data = await r.json();
                    if (data.success) {
                        this.deviceModels.push(data.model);
                        this.newEquipmentForm.device_model_id = data.model.id;
                        this.quickModelName = '';
                        this.modelAddMode = false;
                    }
                },

                async saveQuickType() {
                    if (!this.quickTypeName.trim()) return;
                    const r = await fetch('/quick-create/type', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ name: this.quickTypeName })
                    });
                    const data = await r.json();
                    if (data.success) {
                        this.deviceTypes.push(data.type);
                        this.newEquipmentForm.device_type_id = data.type.id;
                        this.quickTypeName = '';
                        this.typeAddMode = false;
                    }
                },

                async refreshBrands() {
                    this.refreshingBrands = true;
                    try {
                        const r = await fetch('/api/brands');
                        this.brands = await r.json();
                    } finally {
                        setTimeout(() => this.refreshingBrands = false, 500);
                    }
                },

                async refreshModels() {
                    this.refreshingModels = true;
                    try {
                        const r = await fetch('/api/device-models');
                        this.deviceModels = await r.json();
                    } finally {
                        setTimeout(() => this.refreshingModels = false, 500);
                    }
                },

                async refreshTypes() {
                    this.refreshingTypes = true;
                    try {
                        const r = await fetch('/api/device-types');
                        this.deviceTypes = await r.json();
                    } finally {
                        setTimeout(() => this.refreshingTypes = false, 500);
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/service_center/equipment/index.blade.php ENDPATH**/ ?>
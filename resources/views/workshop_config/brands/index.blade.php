<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-white px-2">
            <div>
                <h2 class="font-black text-xl tracking-tight uppercase">
                    {{ __('Marcas y Modelos') }}
                </h2>
                <div class="text-[10px] text-gray-500 mt-1 flex items-center gap-1 uppercase tracking-[0.2em] font-bold">
                    <a href="{{ route('dashboard') }}" class="hover:text-emerald-400 transition">Principal</a>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <span>Configuración</span>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <span class="text-emerald-400">Marcas y Modelos</span>
                </div>
            </div>
            
            <div class="flex space-x-2">
                 <button onclick="window.openBrandModal()" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-xl font-black text-[10px] text-white uppercase tracking-widest hover:bg-blue-500 active:scale-95 transition-all shadow-xl shadow-blue-900/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    Añadir Marca
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="brandManager()" x-init="init()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Listado Card (Restaurado diseño original) -->
            <div class="bg-gray-900 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-800">
                
                <div class="p-6 bg-gray-900 border-b border-gray-800/50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.3em]">Listado de Marcas</h3>
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <div class="relative w-full md:w-80 group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-500 group-focus-within:text-emerald-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="w-full bg-gray-800 border border-gray-800 text-gray-200 text-sm rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 block py-2.5 px-12 outline-none transition-all shadow-inner font-bold uppercase tracking-widest placeholder:text-gray-600" placeholder="Buscar marca...">
                        </div>
                        <x-toolbar-icons exportRoute="brand_models.export" />
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead>
                            <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] bg-gray-800/30 border-b border-gray-800/50">
                                <th scope="col" class="px-8 py-4">Nombre de la Marca</th>
                                <th scope="col" class="px-8 py-4 text-center">Estado</th>
                                <th scope="col" class="px-8 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            <template x-for="brand in filteredBrands" :key="brand.id">
                                <tr class="hover:bg-gray-800/40 transition-colors group">
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-4 font-bold text-gray-200 group-hover:text-emerald-400 transition-colors uppercase tracking-widest text-xs" x-text="brand.name"></div>
                                    </td>
                                    <td class="px-8 py-4 text-center">
                                        <div class="flex items-center justify-center">
                                            <div @click="toggleStatus(brand)" :class="brand.active ? 'bg-emerald-500 shadow-lg shadow-emerald-900/40' : 'bg-gray-700'" class="relative inline-flex h-5 w-10 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out active:scale-95">
                                                <span :class="brand.active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-md transition duration-200 ease-in-out"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <div class="flex justify-end items-center gap-3">
                                            <button @click="window.openBrandModal(brand)" class="flex items-center gap-2 px-4 py-2 bg-gray-800 border border-gray-700 rounded-xl text-sky-400 hover:bg-sky-600 hover:text-white transition-all shadow-sm font-black text-[10px] uppercase tracking-widest">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Ver Modelos
                                            </button>
                                            <button @click="deleteBrand(brand.id)" class="p-2 bg-gray-800 border border-gray-700 rounded-xl text-red-500 hover:bg-red-600 hover:text-white transition-all active:scale-90 shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL DE CREACIÓN / EDICIÓN -->
            <div x-show="showModal" x-cloak class="fixed inset-0 z-[1000] overflow-y-auto font-sans" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div x-transition.opacity class="fixed inset-0 bg-black/80 backdrop-blur-md" @click="showModal = false"></div>
                    
                    <div x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="inline-block align-middle rounded-[2rem] text-left transform transition-all w-full max-w-4xl relative z-20 space-y-4">
                        
                        <!-- SECCIÓN 1: CREANDO MARCA -->
                        <div class="bg-gray-900 border border-gray-800 rounded-[2rem] p-8 shadow-2xl">
                            <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-6" x-text="isEditing ? 'Editando Marca' : 'Creando Marca'"></h3>
                            
                            <div class="space-y-6">
                                <!-- Fila Nombre y Estado -->
                                <div class="flex items-center gap-6">
                                    <div class="flex-grow relative group">
                                        <label class="absolute -top-2 left-4 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-colors">Nombre <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="formData.name" x-ref="nameInput" @keyup.enter="saveBrand('stay')" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-11 px-5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold uppercase placeholder:text-gray-600">
                                    </div>
                                    
                                    <div class="flex flex-col items-end gap-1 shrink-0 px-2 leading-none">
                                        <span class="text-[9px] font-black text-gray-600 uppercase tracking-widest">Estado</span>
                                        <button type="button" @click="formData.active = !formData.active" :class="formData.active ? 'bg-emerald-500' : 'bg-gray-700'" class="relative inline-flex h-5 w-10 shrink-0 cursor-pointer rounded-full transition-colors duration-200 active:scale-95 shadow-lg shadow-emerald-900/10">
                                            <span :class="formData.active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-md transition duration-200"></span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Botones de Acción de Marca -->
                                <div class="flex justify-end items-center gap-3 pt-4">
                                    <button type="button" @click="showModal = false" class="px-6 py-2.5 text-gray-500 font-black text-[10px] uppercase tracking-widest rounded-xl hover:text-white transition-all bg-gray-800/30 hover:bg-gray-800 border border-transparent">
                                        Cancelar
                                    </button>
                                    <button type="button" @click="saveBrand('close')" :disabled="saving" class="flex items-center gap-2 px-6 py-2.5 bg-gray-800 border border-gray-700 text-gray-300 font-black text-[10px] uppercase tracking-widest rounded-xl hover:bg-gray-700 hover:text-white transition-all active:scale-95 disabled:opacity-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                                        Guardar y cerrar
                                    </button>
                                    <button type="button" @click="saveBrand('stay')" :disabled="saving" class="flex items-center gap-2 px-8 py-2.5 bg-blue-600 border border-blue-500 text-white font-black text-[10px] uppercase tracking-widest rounded-xl hover:bg-blue-500 transition-all active:scale-95 shadow-xl shadow-blue-900/40 disabled:opacity-50">
                                        <svg x-show="!saving" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        <svg x-show="saving" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Guardar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- SECCIÓN 2: MODELOS -->
                        <div class="bg-gray-900 border border-gray-800 rounded-[2rem] p-8 shadow-2xl relative overflow-hidden">
                            <div class="flex justify-between items-center mb-6">
                                <h4 class="text-sm font-black text-gray-400 uppercase tracking-widest">Modelos</h4>
                                
                                <div class="flex items-center gap-2">
                                    <div class="group relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-3.5 w-3.5 text-gray-600 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                        </span>
                                        <input type="text" x-model="modelSearch" class="bg-gray-800 border border-gray-700/50 rounded-lg text-gray-300 text-[10px] font-bold uppercase tracking-widest py-2 pl-9 pr-3 outline-none focus:ring-1 focus:ring-blue-500 transition-all w-48 placeholder:text-gray-700" placeholder="Buscar [ENTER]">
                                    </div>
                                    <button type="button" @click="loadModels(formData.id)" class="p-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-500 hover:text-white transition-all active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                    </button>
                                    <button type="button" @click="addModelRow()" class="p-2 bg-blue-600 hover:bg-blue-500 border border-blue-500 rounded-lg text-white transition-all active:scale-95 shadow-lg shadow-blue-900/30">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Tabla Estilo Referencia -->
                            <div class="overflow-x-auto rounded-xl border border-gray-800/50">
                                <table class="w-full text-xs text-left">
                                    <thead>
                                        <tr class="text-[9px] font-black text-gray-500 uppercase tracking-widest bg-gray-800/30 border-b border-gray-800">
                                            <th scope="col" class="px-6 py-3 border-r border-gray-800/50">
                                                <span class="flex items-center gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                                    Nombre
                                                </span>
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-right">
                                                <span class="flex items-center justify-end gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" /></svg>
                                                    Estado
                                                </span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-800/30">
                                        <template x-for="(model, index) in filteredModalModels" :key="index">
                                            <tr class="hover:bg-gray-800/20 transition-colors group">
                                                <td class="px-6 py-3 cursor-pointer" @click="editModelRow(index, model)">
                                                    <span class="text-gray-300 font-bold uppercase" x-text="model.name"></span>
                                                </td>
                                                <td class="px-6 py-3 text-right">
                                                    <div class="flex items-center justify-end gap-4">
                                                        <div class="flex items-center gap-2 px-2">
                                                            <div :class="model.active ? 'bg-emerald-500 shadow-lg shadow-emerald-900/50' : 'bg-gray-700'" class="h-1.5 w-1.5 rounded-full transition-all"></div>
                                                            <span class="text-[9px] font-black uppercase tracking-widest transition-colors" :class="model.active ? 'text-emerald-500' : 'text-gray-600'" x-text="model.active ? 'Activo' : 'Inactivo'"></span>
                                                        </div>
                                                        <div class="flex justify-end items-center gap-1 border-l border-gray-800 ml-2 pl-3">
                                                            <button type="button" @click="editModelRow(index, model)" class="p-1.5 text-gray-600 hover:text-blue-400 hover:bg-blue-400/10 rounded-lg transition-all">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                            </button>
                                                            <button type="button" @click="removeModelRow(index, model)" class="p-1.5 text-gray-600 hover:text-red-500 hover:bg-red-500/10 rounded-lg transition-all">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="filteredModalModels.length === 0">
                                            <td colspan="2" class="px-6 py-10 text-center bg-gray-800/10 rounded-b-xl">
                                                <p class="text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] italic">Ningún dato disponible</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Éxito Toast (Flotante) -->
                        <div x-show="showSuccess" x-transition x-cloak class="fixed bottom-10 right-10 z-[10000] bg-emerald-500 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center gap-3 font-black text-[10px] uppercase tracking-widest border border-emerald-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                            Guardado correctamente
                        </div>

                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[2000] overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen p-4 text-center">
                    <div x-show="showDeleteModal" x-transition.opacity class="fixed inset-0 bg-black/95 backdrop-blur-sm" @click="showDeleteModal = false"></div>
                    <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="inline-block align-middle bg-gray-900 rounded-[2rem] text-center p-8 shadow-2xl transform transition-all w-full max-w-sm border border-gray-800 relative z-[161]">
                        <h3 class="text-xs font-black text-white uppercase tracking-widest mb-4">¿Eliminar Marca?</h3>
                        <p class="text-[9px] text-gray-500 font-bold uppercase tracking-widest mb-8 px-4 leading-relaxed">Se borrarán todos sus modelos asociados permanentemente.</p>
                        <div class="flex justify-center gap-3">
                            <button @click="showDeleteModal = false" class="px-6 py-2.5 bg-gray-800 text-gray-500 font-black uppercase text-[9px] tracking-widest rounded-xl border border-gray-700 transition-all">No</button>
                            <button @click="confirmDelete()" class="px-6 py-2.5 bg-red-600 text-white font-black uppercase text-[9px] tracking-widest rounded-xl hover:bg-red-500 transition-all active:scale-95">Si, Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL SECUNDARIO: CREANDO / EDITANDO MODELO (CAPA SUPREMA) -->
            <div x-show="showModelModal" x-cloak class="fixed inset-0 z-[5000] overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen p-4">
                    <!-- Backdrop negro casi total para máxima separación visual -->
                    <div x-show="showModelModal" x-transition.opacity class="fixed inset-0 bg-black/95 backdrop-blur-xl" @click="showModelModal = false"></div>
                    
                    <div x-show="showModelModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="inline-block align-middle bg-gray-900 border border-gray-800 rounded-[2.5rem] p-10 shadow-[0_0_50px_rgba(0,0,0,0.5)] transform transition-all w-full max-w-md relative z-[10000]">
                        
                        <div class="flex justify-between items-center mb-12">
                            <h3 class="text-[11px] font-black text-white uppercase tracking-[0.3em] bg-blue-600/10 px-4 py-1.5 rounded-full border border-blue-500/20" x-text="modelFormData.index === null ? 'Creando Modelo' : 'Editando Modelo'"></h3>
                            <button @click="showModelModal = false" class="text-gray-600 hover:text-white transition-colors p-2 hover:bg-gray-800 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="space-y-12">
                            <div class="flex items-center gap-8">
                                <div class="flex-grow relative group">
                                    <label class="absolute -top-2.5 left-5 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-colors">Nombre del Modelo <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="modelFormData.name" x-ref="modelNameInput" @keyup.enter="saveModelRow()" class="w-full bg-gray-800 border-2 border-gray-700 rounded-2xl text-gray-100 text-sm h-14 px-6 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all font-bold uppercase tracking-widest">
                                </div>

                                <div class="flex flex-col items-center gap-2 shrink-0 px-2 justify-center">
                                    <span class="text-[8px] font-black text-gray-600 uppercase tracking-widest">Estado</span>
                                    <button type="button" @click="modelFormData.active = !modelFormData.active" :class="modelFormData.active ? 'bg-emerald-500 shadow-[0_0_15px_rgba(16,185,129,0.3)]' : 'bg-gray-800 border border-gray-700'" class="relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full transition-all duration-300">
                                        <span :class="modelFormData.active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none mt-1 ml-1 inline-block h-5 w-5 transform rounded-full bg-white shadow-xl transition duration-300 ease-in-out"></span>
                                    </button>
                                </div>
                            </div>

                            <div class="flex justify-end gap-4 pt-4">
                                <button type="button" @click="showModelModal = false" class="px-8 py-3.5 bg-transparent text-gray-500 font-extrabold text-[10px] uppercase tracking-widest rounded-2xl hover:text-white transition-all border border-transparent hover:border-gray-800">Cancelar</button>
                                <button type="button" @click="saveModelRow()" class="flex items-center gap-3 px-12 py-3.5 bg-blue-600 text-white font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl hover:bg-blue-500 transition-all active:scale-95 shadow-2xl shadow-blue-900/60 border border-blue-400/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                    Guardar y Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function brandManager() {
            return {
                brands: @js($brands),
                search: '',
                showModal: false,
                saving: false,
                isEditing: false,
                showSuccess: false,
                formData: { id: null, name: '', active: true },
                modalModels: [],
                modelSearch: '',
                showDeleteModal: false,
                brandToDelete: null,

                // Estado para el modal de modelos
                showModelModal: false,
                modelFormData: { index: null, id: null, name: '', active: true },

                init() {
                    window.openBrandModal = (brand = null) => {
                        if (brand) {
                            this.isEditing = true;
                            this.formData = { id: brand.id, name: brand.name, active: !!brand.active };
                            this.loadModels(brand.id);
                        } else {
                            this.isEditing = false;
                            this.formData = { id: null, name: '', active: true };
                            this.modalModels = [];
                        }
                        this.modelSearch = '';
                        this.showSuccess = false;
                        this.showModal = true;
                        setTimeout(() => { if(this.$refs.nameInput) this.$refs.nameInput.focus(); }, 400);
                    };
                },

                loadModels(brandId) {
                    if (!brandId) return;
                    this.modalModels = [];
                    fetch(`{{ url('/configuracion/marcas-modelos') }}/${brandId}/modelos`)
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                this.modalModels = data.models.map(m => ({ ...m, active: !!m.active }));
                            }
                        });
                },

                get filteredBrands() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return this.brands;
                    return this.brands.filter(b => b.name.toLowerCase().includes(q));
                },

                get filteredModalModels() {
                    const q = this.modelSearch.trim().toLowerCase();
                    if (!q) return this.modalModels;
                    return this.modalModels.filter(m => m.name.toLowerCase().includes(q));
                },

                addModelRow() {
                    this.modelFormData = { index: null, id: null, name: '', active: true };
                    this.showModelModal = true;
                    setTimeout(() => { if(this.$refs.modelNameInput) this.$refs.modelNameInput.focus(); }, 350);
                },

                editModelRow(index, model) {
                    this.modelFormData = { index: index, id: model.id, name: model.name, active: !!model.active };
                    this.showModelModal = true;
                    setTimeout(() => { if(this.$refs.modelNameInput) this.$refs.modelNameInput.focus(); }, 350);
                },

                saveModelRow() {
                    if (!this.modelFormData.name.trim()) return;
                    
                    const modelData = { 
                        id: this.modelFormData.id, 
                        name: this.modelFormData.name.toUpperCase(), 
                        active: this.modelFormData.active 
                    };

                    if (this.modelFormData.index !== null) {
                        this.modalModels[this.modelFormData.index] = modelData;
                    } else {
                        this.modalModels.unshift(modelData);
                    }
                    
                    this.showModelModal = false;
                },

                removeModelRow(index, model) {
                    if (this.isEditing && model.id) {
                        if (!confirm('¿Seguro que deseas eliminar este modelo permanentemente?')) return;
                        fetch(`{{ url('/configuracion/modelos') }}/${model.id}`, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        }).then(r => r.json()).then(data => {
                            if (data.success) this.modalModels.splice(index, 1);
                        });
                    } else {
                        this.modalModels.splice(index, 1);
                    }
                },

                saveBrand(mode = 'close') {
                    if (!this.formData.name.trim()) {
                        alert('Por favor, ingresa el nombre de la marca');
                        return;
                    }
                    
                    this.saving = true;
                    this.showSuccess = false;

                    const isUpdating = !!(this.isEditing && this.formData.id);
                    const url = isUpdating 
                                ? `{{ url('/configuracion/marcas-modelos') }}/${this.formData.id}` 
                                : `{{ route('brand_models.store') }}`;
                    const method = isUpdating ? 'PUT' : 'POST';

                    const payload = {
                        name: this.formData.name.trim().toUpperCase(),
                        active: !!this.formData.active,
                        models: this.modalModels.filter(m => m.name && m.name.trim() !== '')
                    };

                    fetch(url, {
                        method: method,
                        headers: { 
                            'Content-Type': 'application/json', 
                            'Accept': 'application/json', 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(r => {
                        if (!r.ok) return r.json().then(err => { throw err; });
                        return r.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // SI EL MODO ES CERRAR, CERRAMOS DE INMEDIATO
                            if (mode === 'close') {
                                this.showModal = false;
                                // Recargamos para ver los cambios si es necesario, o simplemente actualizamos la lista
                                // Pero el usuario quiere que CIERRE.
                            } else {
                                this.showSuccess = true;
                                setTimeout(() => { this.showSuccess = false; }, 3000);
                            }

                            // Actualizar la lista en segundo plano
                            if (!isUpdating) {
                                this.brands.push(data.brand);
                                this.brands.sort((a, b) => a.name.localeCompare(b.name));
                                this.isEditing = true;
                                this.formData.id = data.brand.id;
                            } else {
                                const bIndex = this.brands.findIndex(b => b.id == this.formData.id);
                                if (bIndex !== -1) {
                                    this.brands[bIndex] = data.brand;
                                }
                            }

                            if (mode !== 'close' && data.brand.models) {
                                this.modalModels = data.brand.models.map(m => ({ ...m, active: !!m.active }));
                            }
                        } else {
                            alert(data.message || 'Error al guardar');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Error al guardar: ' + (err.message || 'Consulta la consola'));
                    })
                    .finally(() => {
                        this.saving = false;
                    });
                },

                toggleStatus(brand) {
                    brand.active = !brand.active;
                    fetch(`{{ url('/configuracion/marcas-modelos') }}/${brand.id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ name: brand.name, active: brand.active })
                    });
                },

                deleteBrand(id) {
                    this.brandToDelete = id;
                    this.showDeleteModal = true;
                },

                confirmDelete() {
                    if (!this.brandToDelete) return;
                    fetch(`{{ url('/configuracion/marcas-modelos') }}/${this.brandToDelete}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.brands = this.brands.filter(b => b.id !== this.brandToDelete);
                            this.showDeleteModal = false;
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>

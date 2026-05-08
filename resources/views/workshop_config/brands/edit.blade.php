<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-black text-xl text-white tracking-tight uppercase">
                    {{ __('Marcas') }}
                </h2>
                <div class="text-[10px] text-gray-500 mt-1 flex items-center gap-1 uppercase tracking-widest font-bold">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-400 transition font-bold">Principal</a>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <a href="{{ route('brand_models.index') }}" class="hover:text-blue-400 transition font-bold">Taller</a>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <span class="text-gray-500 font-bold uppercase">Marca</span>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <span class="text-blue-400 font-bold uppercase">Modelos</span>
                </div>
            </div>
            <div class="flex space-x-2">
                 <a href="{{ route('brand_models.index') }}" class="p-2.5 bg-gray-900 border border-gray-800 rounded-xl text-gray-500 hover:text-white hover:border-gray-700 transition cursor-pointer shadow-lg active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                 </a>
            </div>
        </div>
    </x-slot>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-8" x-data="brandEditor(@js($models))" x-init="init({{ $brand['id'] }}, '{{ addslashes($brand['name']) }}', {{ $brand['active'] ? 'true' : 'false' }})">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Card 1: Editando Marca (Premium & Spacious) -->
            <div class="bg-gray-900 rounded-[2.5rem] shadow-2xl border border-gray-800 p-8 md:p-10">
                <div class="mb-10">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-[0.3em]">Editando Marca</h3>
                </div>

                <div class="flex flex-col md:flex-row gap-8 items-start md:items-center">
                    <!-- Campo Nombre -->
                    <div class="flex-grow relative group w-full">
                        <label class="absolute -top-2.5 left-4 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] z-10 transition-colors group-focus-within:text-blue-400 flex items-center gap-1">
                            Nombre <span class="text-red-500 font-black">*</span>
                        </label>
                        <input type="text" x-model="name" class="w-full bg-gray-800/50 border border-gray-800 text-gray-100 text-sm rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 block px-6 h-14 outline-none transition-all shadow-inner hover:border-gray-700 font-bold uppercase tracking-widest">
                    </div>
                    
                    <!-- Estado Toggle -->
                    <div class="flex items-center gap-4 bg-gray-800/30 border border-gray-800 rounded-2xl px-6 h-14 min-w-[160px] justify-between">
                        <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Estado</span>
                        <button @click="active = !active" :class="active ? 'bg-emerald-500 shadow-lg shadow-emerald-900/40' : 'bg-gray-700'" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out active:scale-95">
                            <span :class="active ? 'translate-x-[20px]' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md transition duration-200 ease-in-out"></span>
                        </button>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-8 mt-10 border-t border-gray-800">
                    <!-- Delete Button -->
                    <button @click="deleteBrand()" type="button" class="p-3.5 bg-gray-800/50 border border-gray-800 text-gray-500 hover:bg-red-600/10 hover:text-red-500 hover:border-red-500/30 rounded-2xl transition-all shadow-sm active:scale-90 group" title="Eliminar Marca">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('brand_models.index') }}" class="px-8 py-3.5 bg-gray-800/50 hover:bg-gray-800 text-gray-400 font-black uppercase text-[10px] tracking-widest rounded-2xl transition-all border border-gray-800 hover:text-gray-200">
                            Cancelar
                        </a>
                        <button @click="save(true)" :disabled="saving" class="px-8 py-3.5 bg-gray-800/80 hover:bg-gray-700 text-gray-200 font-black uppercase text-[10px] tracking-widest rounded-2xl transition-all border border-gray-700 flex items-center gap-2.5 shadow-sm disabled:opacity-50 active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path d="M7 9a2 2 0 012-2h6a2 2 0 012 2v6a2 2 0 01-2 2H9a2 2 0 01-2-2V9z" /><path d="M5 3a2 2 0 00-2 2v6a2 2 0 002 2V5h8a2 2 0 00-2-2H5z" /></svg>
                            Guardar y cerrar
                        </button>
                        <button @click="save(false)" :disabled="saving" class="px-10 py-3.5 bg-blue-600 hover:bg-blue-500 text-white font-black uppercase text-[10px] tracking-widest rounded-2xl transition-all shadow-xl shadow-blue-900/30 active:scale-95 disabled:opacity-50 flex items-center gap-2.5">
                             <template x-if="saving">
                                <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </template>
                            <svg x-show="!saving" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6h5a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2h5v5.586L7.707 10.293z" /><path d="M11 2a1 1 0 00-2 0v8.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 10-1.414-1.414L11 10.586V2z" /></svg>
                            Guardar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 2: Modelos (Elegant Table) -->
            <div class="bg-gray-900 rounded-[2.5rem] shadow-2xl border border-gray-800 overflow-hidden">
                <div class="p-8 md:p-10 flex flex-col md:flex-row justify-between items-center gap-6 bg-gray-900/50">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-[0.3em]">Modelos</h3>
                    
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <div class="relative flex-1 md:w-80 group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-500 group-focus-within:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="w-full bg-gray-800/40 border border-gray-800 text-gray-200 text-sm rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 block py-3.5 pr-4 pl-12 outline-none transition-all shadow-inner font-bold uppercase tracking-wider" placeholder="Buscar modelo...">
                        </div>
                        <button type="button" @click="refreshModels" :disabled="isRefreshing" class="p-3.5 bg-gray-800 border border-gray-800 text-gray-500 hover:text-white rounded-2xl shadow-lg active:scale-90 transition-all group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-180 transition-transform duration-500" :class="isRefreshing ? 'animate-spin text-blue-500' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <button type="button" @click="addModel()" class="p-3.5 bg-blue-600 text-white rounded-2xl shadow-xl shadow-blue-900/30 active:scale-95 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead>
                            <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.25em] bg-gray-800/30 border-y border-gray-800/50">
                                <th scope="col" class="px-10 py-5">Nombre</th>
                                <th scope="col" class="px-10 py-5 text-center w-40">Estado</th>
                                <th scope="col" class="px-10 py-5 text-right w-40">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            <template x-for="model in filteredModels" :key="model.id">
                                <tr class="hover:bg-gray-800/40 transition-colors group">
                                    <td class="px-10 py-5">
                                        <div class="flex items-center gap-4 font-bold text-gray-200 group-hover:text-blue-400 transition-colors uppercase tracking-widest text-xs" x-text="model.name"></div>
                                    </td>
                                    <td class="px-10 py-5 text-center">
                                        <div class="flex items-center justify-center">
                                            <div @click="toggleModel(model)" :class="model.active ? 'bg-emerald-500 shadow-lg shadow-emerald-900/40' : 'bg-gray-700'" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out active:scale-95">
                                                <span :class="model.active ? 'translate-x-4' : 'translate-x-0'" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-md transition duration-200 ease-in-out"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-10 py-5 text-right">
                                        <div class="flex justify-end items-center gap-3">
                                            <button @click="editModel(model)" class="p-2.5 bg-gray-800/50 border border-gray-800 rounded-xl text-blue-500 hover:bg-blue-600 hover:text-white transition-all shadow-sm active:scale-90">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="deleteModel(model)" class="p-2.5 bg-gray-800/50 border border-gray-800 rounded-xl text-red-500 hover:bg-red-600 hover:text-white transition-all shadow-sm active:scale-90">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredModels.length === 0" x-cloak>
                                <td colspan="3" class="px-10 py-20 text-center bg-gray-950/20">
                                    <p class="text-[10px] text-gray-500 font-black uppercase tracking-[0.3em]">Ningún dato disponible</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Modal: Formulario de Modelo (Styled to match index) -->
            <div x-show="modelForm.show" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="modelForm.show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="closeModelForm()"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                    <div x-show="modelForm.show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" class="inline-block align-middle bg-gray-900 rounded-[2rem] text-left shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-800">
                        <!-- Header -->
                        <div class="px-8 py-5 border-b border-gray-800 flex justify-between items-center bg-gray-900 rounded-t-[2rem]">
                            <h3 class="text-sm font-black text-white uppercase tracking-[0.2em]" x-text="modelForm.title"></h3>
                            <button @click="closeModelForm()" class="text-gray-500 hover:text-white transition-colors p-1 bg-gray-800 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="p-10 space-y-8">
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-4 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] z-10 transition-colors group-focus-within:text-blue-400">Nombre del Modelo <span class="text-red-500 font-black">*</span></label>
                                <input type="text" x-model="modelForm.name" x-ref="modelNameInput" @keyup.enter="saveModelForm()" class="w-full bg-gray-800/50 border border-gray-800 rounded-2xl text-gray-100 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 h-14 px-6 outline-none transition-all shadow-inner font-bold uppercase tracking-widest">
                            </div>

                            <div class="flex items-center justify-between p-6 bg-gray-800/20 border border-gray-800 rounded-2xl">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none mb-1">Activo</span>
                                    <span class="text-[9px] text-gray-600 font-black uppercase tracking-widest">Habilitar en el sistema</span>
                                </div>
                                <button type="button" @click="modelForm.active = !modelForm.active" :class="modelForm.active ? 'bg-emerald-500 shadow-lg shadow-emerald-900/40' : 'bg-gray-700'" class="relative inline-flex h-6.5 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out active:scale-95">
                                    <span :class="modelForm.active ? 'translate-x-[22px]' : 'translate-x-0'" class="pointer-events-none inline-block h-5.5 w-5.5 transform rounded-full bg-white shadow-md transition duration-200 ease-in-out"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-8 py-6 border-t border-gray-800 flex justify-end gap-4 bg-gray-800/10 rounded-b-[2rem]">
                            <button type="button" @click="closeModelForm()" class="px-8 py-3 bg-gray-800/50 hover:bg-gray-800 text-gray-500 font-black uppercase text-[10px] tracking-widest rounded-xl transition-all border border-gray-800">
                                Cancelar
                            </button>
                            <button type="button" @click="saveModelForm()" :disabled="modelForm.saving" class="px-10 py-3 bg-blue-600 hover:bg-blue-500 text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition-all shadow-lg shadow-blue-900/40 active:scale-95 disabled:opacity-50 flex items-center gap-2">
                                <span x-show="!modelForm.saving">Guardar</span>
                                <svg x-show="modelForm.saving" class="animate-spin h-3.5 w-3.5 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-show="modelForm.saving">Guardando...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Global -->
            <div x-show="successMessage" x-cloak x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed bottom-6 right-6 z-[60]">
                <div class="bg-blue-600 text-white px-10 py-5 rounded-2xl shadow-2xl flex items-center gap-4 border border-blue-500/30 backdrop-blur-md">
                    <div class="p-2 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <span class="text-xs font-black uppercase tracking-[0.2em]">¡Cambios guardados!</span>
                </div>
            </div>
            
        </div>
    </div>
    
    <script>
        function brandEditor(initialModels) {
            return {
                id: null,
                name: '',
                active: false,
                saving: false,
                successMessage: false,
                isRefreshing: false,
                models: [],
                search: '',
                
                modelForm: { show: false, title: 'Creando Modelo', id: null, name: '', active: true, saving: false },

                init(id, name, active) {
                    this.id = id;
                    this.name = name;
                    this.active = active;
                    this.models = initialModels;
                },

                get filteredModels() {
                    if (this.search === '') return this.models;
                    const q = this.search.toLowerCase();
                    return this.models.filter(m => m.name.toLowerCase().includes(q));
                },

                get fetchHeaders() {
                    return { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' };
                },

                openConfirm(title, itemText, callback) {
                    Swal.fire({
                        title: title, text: itemText, icon: 'warning', showCancelButton: true,
                        confirmButtonColor: '#ef4444', cancelButtonColor: '#1f2937',
                        confirmButtonText: 'ELIMINAR', cancelButtonText: 'CANCELAR',
                        background: '#111827', color: '#f3f4f6', 
                        customClass: { popup: 'rounded-[1.5rem] border border-gray-800 shadow-2xl', confirmButton: 'rounded-xl font-black px-6 py-2.5 text-xs tracking-widest', cancelButton: 'rounded-xl font-black px-6 py-2.5 text-xs tracking-widest' }
                    }).then((result) => { if (result.isConfirmed) callback(); });
                },

                deleteBrand() {
                    this.openConfirm('¿ELIMINAR MARCA?', this.name, () => {
                        fetch(`{{ url('/configuracion/marcas-modelos') }}/${this.id}`, { method: 'DELETE', headers: this.fetchHeaders })
                        .then(r => r.json()).then(d => { if (d.success) window.location.href = "{{ route('brand_models.index') }}"; });
                    });
                },

                save(close = false) {
                    if (!this.name.trim()) return;
                    this.saving = true;
                    fetch(`{{ url('/configuracion/marcas-modelos') }}/${this.id}`, {
                        method: 'PUT', headers: this.fetchHeaders,
                        body: JSON.stringify({ name: this.name, active: this.active })
                    }).then(r => r.json()).then(data => {
                        this.saving = false;
                        if(data.success) {
                            if (close) window.location.href = "{{ route('brand_models.index') }}";
                            else { this.successMessage = true; setTimeout(() => { this.successMessage = false; }, 3000); }
                        }
                    }).catch(() => this.saving = false);
                },

                addModel() { this.openModelForm(); },
                editModel(model) { this.openModelForm(model); },
                openModelForm(model = null) {
                    if (model) { this.modelForm = { ...this.modelForm, title: 'EDITANDO MODELO', id: model.id, name: model.name, active: !!model.active }; }
                    else { this.modelForm = { ...this.modelForm, title: 'NUEVO MODELO', id: null, name: '', active: true }; }
                    this.modelForm.show = true;
                    setTimeout(() => this.$refs.modelNameInput.focus(), 200);
                },
                closeModelForm() { this.modelForm.show = false; },

                saveModelForm() {
                    if (!this.modelForm.name.trim()) return;
                    this.modelForm.saving = true;
                    let url = this.modelForm.id ? `{{ url('/configuracion/modelos') }}/${this.modelForm.id}` : `{{ url('/configuracion/marcas-modelos') }}/${this.id}/modelos`;
                    let method = this.modelForm.id ? 'PUT' : 'POST';

                    fetch(url, { method, headers: this.fetchHeaders, body: JSON.stringify({ name: this.modelForm.name, active: this.modelForm.active }) })
                    .then(r => r.json()).then(d => {
                        this.modelForm.saving = false;
                        if (d.success) {
                            if (this.modelForm.id) { let m = this.models.find(x => x.id === d.model.id); Object.assign(m, d.model); }
                            else { this.models.push(d.model); }
                            this.closeModelForm();
                        }
                    }).catch(() => this.modelForm.saving = false);
                },

                toggleModel(model) {
                    model.active = !model.active;
                    fetch(`{{ url('/configuracion/modelos') }}/${model.id}`, { method: 'PUT', headers: this.fetchHeaders, body: JSON.stringify({ name: model.name, active: model.active }) });
                },

                deleteModel(model) {
                    this.openConfirm('¿ELIMINAR MODELO?', model.name, () => {
                        fetch(`{{ url('/configuracion/modelos') }}/${model.id}`, { method: 'DELETE', headers: this.fetchHeaders })
                        .then(r => r.json()).then(d => { if (d.success) this.models = this.models.filter(m => m.id !== model.id); });
                    });
                },

                refreshModels() {
                    this.isRefreshing = true;
                    fetch(`{{ url('/configuracion/marcas-modelos') }}/${this.id}/modelos`)
                    .then(r => r.json()).then(data => { if (data.success) { this.models = data.models; } this.isRefreshing = false; })
                    .catch(() => this.isRefreshing = false);
                }
            };
        }
    </script>
</x-app-layout>

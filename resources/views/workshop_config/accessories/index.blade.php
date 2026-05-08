<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-white px-2">
            <div>
                <h2 class="font-black text-xl tracking-tight uppercase">
                    {{ __('Accesorios') }}
                </h2>
                <div class="text-[10px] text-gray-500 mt-1 flex items-center gap-1 uppercase tracking-[0.2em] font-bold">
                    <a href="{{ route('dashboard') }}" class="hover:text-emerald-400 transition">Principal</a>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <span>Configuración</span>
                    <span class="mx-0.5 text-gray-700">/</span>
                    <span class="text-emerald-400">Accesorios</span>
                </div>
            </div>
            
            <div class="flex space-x-2">
                 <button onclick="window.openAccessoryModal()" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-xl font-black text-[10px] text-white uppercase tracking-widest hover:bg-blue-500 active:scale-95 transition-all shadow-xl shadow-blue-900/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuevo Accesorio
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="accessoryManager()" x-init="init()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Listado Card -->
            <div class="bg-gray-900 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-800">
                
                <div class="p-6 bg-gray-900 border-b border-gray-800/50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.3em]">Listado de Accesorios</h3>
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <div class="relative w-full md:w-80 group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-500 group-focus-within:text-emerald-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="w-full bg-gray-800 border border-gray-800 text-gray-200 text-sm rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 block py-2.5 px-12 outline-none transition-all shadow-inner font-bold uppercase tracking-widest placeholder:text-gray-600" placeholder="Buscar accesorio...">
                        </div>
                        <x-toolbar-icons exportRoute="accessories.export" />
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead>
                            <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] bg-gray-800/30 border-b border-gray-800/50">
                                <th scope="col" class="px-8 py-4">Nombre del Accesorio</th>
                                <th scope="col" class="px-8 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            <template x-for="acc in filteredAccessories" :key="acc.id">
                                <tr class="hover:bg-gray-800/40 transition-colors group">
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-4 font-bold text-gray-200 group-hover:text-emerald-400 transition-colors uppercase tracking-widest text-xs" x-text="acc.name"></div>
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <div class="flex justify-end items-center gap-3">
                                            <button @click="window.openAccessoryModal(acc)" class="p-2 bg-gray-800 border border-gray-700 rounded-xl text-sky-400 hover:bg-sky-600 hover:text-white transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="deleteAccessory(acc.id)" class="p-2 bg-gray-800 border border-gray-700 rounded-xl text-red-500 hover:bg-red-600 hover:text-white transition-all active:scale-90 shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredAccessories.length === 0" x-cloak>
                                <td colspan="2" class="px-8 py-20 text-center">
                                    <p class="text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] italic">Ningún dato disponible</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL DE CREACIÓN / EDICIÓN -->
            <div x-show="showModal" x-cloak class="fixed inset-0 z-[1000] overflow-y-auto font-sans" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-black/80 backdrop-blur-md" @click="showModal = false"></div>
                    
                    <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="inline-block align-middle rounded-[2rem] text-left transform transition-all w-full max-w-lg relative z-20 space-y-4">
                        
                        <div class="bg-gray-900 border border-gray-800 rounded-[2rem] p-8 shadow-2xl">
                            <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-6" x-text="isEditing ? 'Editando Accesorio' : 'Creando Accesorio'"></h3>
                            
                            <div class="space-y-6">
                                <div class="relative group">
                                    <label class="absolute -top-2 left-4 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-500 transition-colors">Nombre <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="formData.name" x-ref="nameInput" @keyup.enter="save()" class="w-full bg-gray-800 border border-gray-700/50 rounded-xl text-gray-200 text-sm h-11 px-5 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all font-bold uppercase placeholder:text-gray-600">
                                </div>

                                <div class="flex justify-end items-center gap-3 pt-4">
                                    <button type="button" @click="showModal = false" class="px-6 py-2.5 text-gray-500 font-black text-[10px] uppercase tracking-widest rounded-xl hover:text-white transition-all bg-gray-800/30 hover:bg-gray-800 border border-transparent">
                                        Cancelar
                                    </button>
                                    <button type="button" @click="save()" :disabled="saving" class="flex items-center gap-2 px-8 py-2.5 bg-blue-600 border border-blue-500 text-white font-black text-[10px] uppercase tracking-widest rounded-xl hover:bg-blue-500 transition-all active:scale-95 shadow-xl shadow-blue-900/40 disabled:opacity-50">
                                        <svg x-show="!saving" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        <svg x-show="saving" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Guardar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Eliminación -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[2000] overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen p-4 text-center">
                    <div x-show="showDeleteModal" x-transition.opacity class="fixed inset-0 bg-black/95 backdrop-blur-sm" @click="showDeleteModal = false"></div>
                    <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="inline-block align-middle bg-gray-900 rounded-[2rem] text-center p-8 shadow-2xl transform transition-all w-full max-w-sm border border-gray-800 relative z-[161]">
                        <h3 class="text-xs font-black text-white uppercase tracking-widest mb-4">¿Eliminar Accesorio?</h3>
                        <p class="text-[9px] text-gray-500 font-bold uppercase tracking-widest mb-8 px-4 leading-relaxed">Esta acción no se puede deshacer.</p>
                        <div class="flex justify-center gap-3">
                            <button @click="showDeleteModal = false" class="px-6 py-2.5 bg-gray-800 text-gray-500 font-black uppercase text-[9px] tracking-widest rounded-xl border border-gray-700 transition-all">No</button>
                            <button @click="confirmDelete()" class="px-6 py-2.5 bg-red-600 text-white font-black uppercase text-[9px] tracking-widest rounded-xl hover:bg-red-500 transition-all active:scale-95">Si, Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function accessoryManager() {
            return {
                accessories: [],
                search: '',
                showModal: false,
                saving: false,
                isEditing: false,
                formData: { id: null, name: '' },
                showDeleteModal: false,
                accessoryToDelete: null,

                init() {
                    window.openAccessoryModal = (acc = null) => {
                        if (acc) {
                            this.isEditing = true;
                            this.formData = { id: acc.id, name: acc.name };
                        } else {
                            this.isEditing = false;
                            this.formData = { id: null, name: '' };
                        }
                        this.showModal = true;
                        setTimeout(() => { if(this.$refs.nameInput) this.$refs.nameInput.focus(); }, 400);
                    };
                    this.loadAccessories();
                },

                loadAccessories() {
                    fetch(`{{ url('/configuracion/accesorios/lista') }}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.accessories = data.accessories;
                        }
                    });
                },

                get filteredAccessories() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return this.accessories;
                    return this.accessories.filter(a => a.name.toLowerCase().includes(q));
                },

                save() {
                    if (!this.formData.name.trim()) {
                        alert('Por favor, ingresa el nombre del accesorio');
                        return;
                    }
                    
                    this.saving = true;
                    const isUpdating = !!(this.isEditing && this.formData.id);
                    const url = isUpdating 
                                ? `{{ url('/configuracion/accesorios') }}/${this.formData.id}` 
                                : `{{ url('/configuracion/accesorios') }}`;
                    const method = isUpdating ? 'PUT' : 'POST';

                    fetch(url, {
                        method: method,
                        headers: { 
                            'Content-Type': 'application/json', 
                            'Accept': 'application/json', 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                        },
                        body: JSON.stringify({ name: this.formData.name.toUpperCase() })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.loadAccessories();
                            this.showModal = false;
                        } else {
                            alert(data.message || 'Error al guardar');
                        }
                    })
                    .catch(() => alert('Error de conexión'))
                    .finally(() => {
                        this.saving = false;
                    });
                },

                deleteAccessory(id) {
                    this.accessoryToDelete = id;
                    this.showDeleteModal = true;
                },

                confirmDelete() {
                    if (!this.accessoryToDelete) return;
                    fetch(`{{ url('/configuracion/accesorios') }}/${this.accessoryToDelete}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.loadAccessories();
                            this.showDeleteModal = false;
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>

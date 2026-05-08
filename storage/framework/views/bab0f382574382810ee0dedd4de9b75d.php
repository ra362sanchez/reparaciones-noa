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
                    <?php echo e(__('Categorías de Productos')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Productos</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Categorías</span>
                </div>
            </div>
            <div class="flex space-x-2">
                <button onclick="window.dispatchEvent(new CustomEvent('open-create-category'))" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="categoryManager()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">

                <!-- Table Header / Actions -->
                <div class="p-6 bg-gray-900 border-b border-black flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-medium text-gray-200">Listado</div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <div class="relative w-full md:w-64">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="bg-gray-800 border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-10 p-2.5" placeholder="Buscar [ENTER]">
                        </div>

                        <!-- Refresh -->
                        <button @click="loadCategories()" title="Actualizar" class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </button>

                        <!-- Download Dropdown -->
                        <div class="relative" x-data="{ showDownload: false }">
                            <button @click="showDownload = !showDownload" @click.outside="showDownload = false" title="Descargar" class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </button>
                            <div x-show="showDownload" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-1 w-44 bg-gray-800 border border-black rounded-lg shadow-xl z-50" style="display:none;">
                                <a href="<?php echo e(route('products.categories.export', 'excel')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-t-lg transition">
                                    <span class="flex items-center justify-center w-6 h-6 bg-green-700 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8.5 17l-1.5-2.5L5.5 17H4l2.1-3.5L4.1 10h1.5l1.4 2.4L8.4 10H10L8 13.5 10 17H8.5z"/></svg>
                                    </span>
                                    Descargar Excel
                                </a>
                                <a href="<?php echo e(route('products.categories.export', 'pdf')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-b-lg transition">
                                    <span class="flex items-center justify-center w-6 h-6 bg-red-700 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM9 13H7v-1h2v1zm0-3H7V9h2v1zm5 6H7v-1h7v1zm0-3h-4v-1h4v1z"/></svg>
                                    </span>
                                    Descargar PDF
                                </a>
                            </div>
                        </div>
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
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3">DESCRIPCIÓN</th>
                                <th scope="col" class="px-6 py-3 text-center">ESTADO</th>
                                <th scope="col" class="px-6 py-3 text-right">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr x-show="filteredCategories.length === 0">
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400 bg-gray-800">
                                    <div class="max-w-sm mx-auto bg-gray-700 bg-opacity-50 rounded-lg p-6">Ningún dato disponible</div>
                                </td>
                            </tr>
                            <template x-for="(cat, index) in filteredCategories" :key="cat.id">
                                <tr :class="index % 2 === 0 ? 'bg-gray-800' : 'bg-gray-750'" class="border-b border-black hover:bg-gray-700 transition">
                                    <td class="px-6 py-3 font-medium text-gray-200 flex items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" /></svg>
                                        <span x-text="cat.name"></span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-400" x-text="cat.description || '—'"></td>
                                    <td class="px-6 py-3 text-center">
                                        <span x-show="cat.status" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-900/50 text-green-400 border border-green-700">Activo</span>
                                        <span x-show="!cat.status" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-900/50 text-red-400 border border-red-700">Inactivo</span>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button @click="openEdit(cat)" class="p-1.5 bg-blue-600 rounded text-white hover:bg-blue-500 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                            </button>
                                            <button @click="askDelete(cat)" class="p-1.5 bg-transparent border border-black rounded text-red-500 hover:text-red-400 hover:border-red-500 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create / Edit Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/75" @click="showModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" class="inline-block align-bottom bg-gray-900 rounded-3xl text-left shadow-4xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-800">
                    <!-- Header -->
                    <div class="px-8 py-5 border-b border-gray-800 flex justify-between items-center bg-gray-900 rounded-t-3xl">
                        <h3 class="text-sm font-black text-white uppercase tracking-[0.2em]" x-text="formData.id ? 'Editando Categoría' : 'Creando Categoría'"></h3>
                        <button @click="showModal = false" class="text-gray-500 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Nombre -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] z-10 transition-colors group-focus-within:text-blue-400">Nombre de la Categoría <span class="text-red-500">*</span></label>
                                <input type="text" x-model="formData.name" x-ref="nameInput" class="w-full bg-gray-800 border border-gray-700 rounded-2xl text-gray-200 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner hover:border-gray-600 font-bold">
                            </div>

                            <!-- Descripción -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] z-10 transition-colors group-focus-within:text-blue-400">Descripción (Opcional)</label>
                                <input type="text" x-model="formData.description" class="w-full bg-gray-800 border border-gray-700 rounded-2xl text-gray-200 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner hover:border-gray-600 font-bold">
                            </div>

                            <!-- Estado toggle -->
                            <div class="flex items-center justify-between p-4 bg-gray-800/40 border border-gray-800 rounded-2xl">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Activo</span>
                                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-tight" x-text="formData.status ? 'Visible en el sistema' : 'Oculto en el sistema'"></span>
                                </div>
                                <button type="button" @click="formData.status = !formData.status" :class="formData.status ? 'bg-blue-600 shadow-lg shadow-blue-900/40' : 'bg-gray-700'" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out active:scale-90">
                                    <span :class="formData.status ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md transition duration-200 ease-in-out"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-8 py-5 border-t border-gray-800 flex justify-end gap-3 bg-gray-800/20 rounded-b-3xl">
                        <button type="button" @click="showModal = false" class="px-8 py-3 bg-gray-800 hover:bg-gray-700 text-gray-400 font-black uppercase text-[10px] tracking-widest rounded-xl transition-all border border-gray-700">
                            Cancelar
                        </button>
                        <button type="button" @click="save()" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition-all shadow-lg active:scale-95 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/75" @click="showDeleteModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-xl transform sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-700">
                    <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6 border-b border-gray-800">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-900/30 sm:mx-0 sm:h-10 sm:w-10 border border-red-500/30">
                                <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-medium text-white">Eliminar Categoría</h3>
                                <p class="mt-2 text-sm text-gray-400">¿Estás seguro de que deseas eliminar esta categoría? Esta acción no se puede deshacer.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-lg">
                        <button type="button" @click="confirmDelete()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm transition-colors">Eliminar</button>
                        <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-600 shadow-sm px-4 py-2 bg-gray-700 text-base font-medium text-gray-300 hover:bg-gray-600 sm:mt-0 sm:w-auto sm:text-sm transition-colors">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Toast -->
        <div x-show="showToast" x-cloak x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed bottom-4 right-4 z-50">
            <div class="bg-emerald-600 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 border border-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span x-text="toastMessage" class="text-sm font-medium"></span>
            </div>
        </div>
    </div>

    <script>
        function categoryManager() {
            return {
                categories: [],
                search: '',
                showModal: false,
                showDeleteModal: false,
                catToDelete: null,
                showToast: false,
                toastMessage: '',
                toastTimeout: null,
                formData: { id: null, name: '', description: '', status: true },

                get filteredCategories() {
                    if (!this.search.trim()) return this.categories;
                    const q = this.search.toLowerCase();
                    return this.categories.filter(c =>
                        c.name.toLowerCase().includes(q) ||
                        (c.description && c.description.toLowerCase().includes(q))
                    );
                },

                init() {
                    window.addEventListener('open-create-category', () => this.openCreate());
                    this.loadCategories();
                },

                triggerToast(msg) {
                    this.toastMessage = msg;
                    this.showToast = true;
                    if (this.toastTimeout) clearTimeout(this.toastTimeout);
                    this.toastTimeout = setTimeout(() => { this.showToast = false; }, 4000);
                },

                loadCategories() {
                    fetch('<?php echo e(url("/productos/categorias/lista")); ?>')
                    .then(r => r.json())
                    .then(data => { this.categories = data; });
                },

                openCreate() {
                    this.formData = { id: null, name: '', description: '', status: true };
                    this.showModal = true;
                    setTimeout(() => { if (this.$refs.nameInput) this.$refs.nameInput.focus(); }, 100);
                },

                openEdit(cat) {
                    this.formData = { id: cat.id, name: cat.name, description: cat.description || '', status: !!cat.status };
                    this.showModal = true;
                    setTimeout(() => { if (this.$refs.nameInput) this.$refs.nameInput.focus(); }, 100);
                },

                save() {
                    if (!this.formData.name.trim()) {
                        alert('El nombre es requerido.');
                        return;
                    }

                    let url = '<?php echo e(url("/productos/categorias")); ?>';
                    let method = 'POST';
                    if (this.formData.id) {
                        url += '/' + this.formData.id;
                        method = 'PUT';
                    }

                    fetch(url, {
                        method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
                        body: JSON.stringify(this.formData)
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.showModal = false;
                            this.loadCategories();
                            this.triggerToast(data.message || 'Guardado correctamente.');
                        } else {
                            if (data.errors) alert(Object.values(data.errors)[0]);
                            else alert(data.message || 'Error al guardar');
                        }
                    }).catch(() => alert('Error de conexión'));
                },

                askDelete(cat) {
                    this.catToDelete = cat.id;
                    this.showDeleteModal = true;
                },

                confirmDelete() {
                    if (!this.catToDelete) return;
                    fetch('<?php echo e(url("/productos/categorias")); ?>/' + this.catToDelete, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.showDeleteModal = false;
                            this.catToDelete = null;
                            this.loadCategories();
                            this.triggerToast(data.message || 'Categoría eliminada.');
                        }
                    });
                }
            }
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/products/categories/index.blade.php ENDPATH**/ ?>
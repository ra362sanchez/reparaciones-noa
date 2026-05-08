<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    {{ __('Categorías de Empleados') }}
                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Agenda</span>
                    <span class="mx-1">›</span>
                    <a href="{{ route('agenda.employees.index') }}" class="hover:text-yellow-500">Empleados</a>
                    <span class="mx-1">›</span>
                    <span class="text-blue-500">Categorías</span>
                </div>
            </div>
            <div class="flex space-x-2">
                <!-- Back Button -->
                <a href="{{ route('agenda.employees.index') }}" class="inline-flex items-center p-2 bg-gray-700 border border-black rounded-md text-gray-300 hover:bg-gray-600 hover:text-white focus:outline-none transition ease-in-out duration-150" title="Volver a Empleados">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <!-- Create Button -->
                <button x-data @click="$dispatch('open-category-form')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="categoryPageData()" @open-category-form.window="showForm = true; formName = ''; editingId = null">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="bg-green-900 bg-opacity-50 border border-green-700 text-green-300 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="bg-[#1f2937] overflow-hidden shadow-2xl rounded-xl border border-black">

                <!-- Table Header -->
                <div class="p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-bold text-gray-100">
                        Listado
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <div class="relative w-full md:w-80">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="bg-gray-900 border border-black text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 shadow-sm" placeholder="Buscar [ENTER]">
                        </div>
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
                                        NOMBRE
                                    </div>
                                </th>
                                <th scope="col" class="py-3 px-2 text-right w-32">
                                    ACCIONES
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition">
                                <td class="py-3 px-2 text-gray-200 font-medium">
                                    <!-- Inline edit -->
                                    <template x-if="editingId === {{ $category->id }}">
                                        <form method="POST" action="{{ route('agenda.employee_categories.update', $category) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $category->name }}" class="bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 py-1.5 w-64" required autofocus>
                                            <button type="submit" class="p-1.5 bg-green-600 rounded-lg text-white hover:bg-green-500 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                            <button type="button" @click="editingId = null" class="p-1.5 bg-gray-600 rounded-lg text-white hover:bg-gray-500 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </form>
                                    </template>
                                    <template x-if="editingId !== {{ $category->id }}">
                                        <span>{{ $category->name }}</span>
                                    </template>
                                </td>
                                <td class="py-3 px-2 text-right">
                                    <template x-if="editingId !== {{ $category->id }}">
                                        <div class="flex justify-end gap-2">
                                            <button @click="editingId = {{ $category->id }}" class="p-1.5 bg-blue-600 rounded-lg text-white hover:bg-blue-500 transition" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </button>
                                            <button @click="confirmDelete({{ json_encode($category) }})" class="p-1.5 bg-red-600 rounded-lg text-white hover:bg-red-500 transition" title="Eliminar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </template>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="py-4">
                                    <div class="bg-[#374151] rounded-lg p-3 text-center text-gray-300 text-sm font-medium shadow-inner">
                                        Ningún dato disponible
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal for creating category -->
            <div x-show="showForm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-black bg-opacity-60" @click="showForm = false"></div>
                <!-- Modal Content -->
                <div class="relative bg-gray-800 rounded-xl border border-black p-6 w-full max-w-md mx-4 shadow-2xl z-10" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-semibold text-gray-200">Nueva Categoría</h3>
                        <button @click="showForm = false" class="text-gray-400 hover:text-white transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('agenda.employee_categories.store') }}">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-xs text-gray-400 mb-1">Nombre de la categoría <span class="text-red-400">*</span></label>
                            <input type="text" name="name" x-model="formName" required class="w-full bg-gray-900 border border-black text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 px-3 py-2.5" placeholder="Ej: Técnico, Administrador, Ventas...">
                            @error('name')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end gap-3">
                            <button type="button" @click="showForm = false" class="px-5 py-2 bg-gray-700 border border-black text-gray-300 hover:text-white hover:bg-gray-600 rounded-lg text-sm font-medium transition">
                                Cancelar
                            </button>
                            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-medium flex items-center gap-2 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Guardar
                            </button>
                        </div>
                    </form>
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
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0 0 8px;">Eliminar Categoría</h3>
                            <p style="color:#9ca3af;font-size:14px;margin:0 0 6px;">¿Eliminar la categoría:</p>
                            <p style="color:#f87171;font-size:15px;font-weight:600;margin:0 0 20px;" x-text="deletingCategory.name"></p>
                            <p style="color:#6b7280;font-size:13px;margin:0 0 24px;">Esta acción no se puede deshacer.</p>
                            <div style="display:flex;gap:12px;justify-content:center;">
                                <button @click="showDeleteModal = false" style="padding:10px 24px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">Cancelar</button>
                                <button @click="deleteCategory()" style="padding:10px 24px;background:#dc2626;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 14px rgba(220,38,38,0.3);">Sí, eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function categoryPageData() {
            return {
                showForm: false,
                showDeleteModal: false,
                formName: '',
                editingId: null,
                deletingCategory: {},
                search: '',
                confirmDelete(category) {
                    this.deletingCategory = category;
                    this.showDeleteModal = true;
                },
                async deleteCategory() {
                    const id = this.deletingCategory.id;
                    try {
                        const response = await fetch(`/agenda/empleados/categorias/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        });
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            const error = await response.json();
                            alert(error.message || 'Error al eliminar la categoría');
                        }
                    } catch (e) {
                        console.error('Error:', e);
                        alert('Error de red');
                    }
                }
            };
        }
    </script>
</x-app-layout>

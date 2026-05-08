<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    {{ __('Administración de Áreas') }}
                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Taller</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Áreas</span>
                </div>
            </div>
            <div class="flex space-x-2">
                 <button onclick="window.dispatchEvent(new CustomEvent('open-create-area-form'))" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="areaManager()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Area Form -->
            <div x-show="showForm" x-cloak x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="bg-gray-900 rounded-lg shadow-xl border border-black overflow-hidden">
                <div class="px-6 py-5 border-b border-black bg-gray-900">
                    <h3 class="text-xl font-medium text-gray-200" x-text="formTitle"></h3>
                </div>
                
                <div class="p-6 bg-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="md:col-span-3 relative mt-2 mb-4">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" x-model="formData.name" x-ref="nameInput" class="w-full bg-gray-800 border border-black text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block px-4 py-3 outline-none transition-colors">
                        </div>

                        <div class="md:col-span-1 relative mt-2 mb-4">
                            <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">
                                Orden
                            </label>
                            <select x-model="formData.order" class="w-full bg-gray-800 border border-black text-gray-200 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block px-4 py-3 outline-none transition-colors appearance-none">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="100">100</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col md:flex-row justify-end gap-3 pt-4 border-t border-gray-800">
                        <button type="button" @click="cancelForm()" class="px-5 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg text-sm font-medium transition-colors border border-gray-600">
                            Cancelar
                        </button>
                        <button type="button" @click="save(false)" class="px-5 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg text-sm font-medium transition-colors border border-gray-600">
                            <span x-text="formData.id ? 'Guardar y cerrar' : 'Guardar y abrir'"></span>
                        </button>
                        <button type="button" @click="save(true)" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm flex items-center justify-center gap-2 transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                            Guardar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Warning Banner -->
            <div x-show="showForm" x-cloak x-transition:enter="ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-orange-600/90 text-white px-5 py-4 rounded-lg flex items-center gap-3 shadow-md border border-orange-700 mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="text-sm">
                    <strong class="font-bold">Importante:</strong> Para que el área sea accesible desde el taller debe tener al menos un estado activo y un responsable asignado
                </div>
            </div>

            <!-- Estados Card -->
            <div x-show="showForm && formData.id" x-cloak class="bg-gray-900 rounded-lg shadow-xl border border-black overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-black bg-gray-900 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-200">Estados</h3>
                    <div class="flex gap-2">
                        <button @click="loadDependencies()" class="p-2 bg-gray-700 hover:bg-gray-600 rounded text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        </button>
                        <button @click="openStateForm()" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            Crear
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-400 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3">NOMBRE</th>
                                <th scope="col" class="px-6 py-3">DESCRIPCIÓN</th>
                                <th scope="col" class="px-6 py-3 text-right">COLOR</th>
                                <th scope="col" class="px-6 py-3 text-right">ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr x-show="states.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center bg-gray-800 rounded text-gray-500">Ningún dato disponible</td>
                            </tr>
                            <template x-for="state in states" :key="state.id">
                                <tr class="border-b border-gray-800 hover:bg-gray-800 transition">
                                    <td class="px-6 py-3 font-medium text-gray-200" x-text="state.name"></td>
                                    <td class="px-6 py-3 text-gray-400" x-text="state.description"></td>
                                    <td class="px-6 py-3 text-right">
                                        <span class="inline-block w-4 h-4 rounded-full" :style="'background-color: ' + state.color"></span>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                       <button @click="toggleStateActive(state)" :class="state.is_active ? 'bg-blue-600' : 'bg-gray-600'" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                                            <span aria-hidden="true" :class="state.is_active ? 'translate-x-4' : 'translate-x-0'" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Responsables Card -->
            <div x-show="showForm && formData.id" x-cloak class="bg-gray-900 rounded-lg shadow-xl border border-black overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-black bg-gray-900 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-200">Responsables</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-400 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3">NOMBRE</th>
                                <th scope="col" class="px-6 py-3">USUARIO</th>
                                <th scope="col" class="px-6 py-3 text-right"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="user in users" :key="user.id">
                                <tr class="border-b border-gray-800 bg-gray-850 hover:bg-gray-800 transition">
                                    <td class="px-6 py-3 font-medium text-gray-200 flex items-center gap-2">
                                         <svg class="h-4 w-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                                         <span x-text="user.name"></span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-400" x-text="user.email"></td>
                                    <td class="px-6 py-3 text-right">
                                       <button @click="toggleUserAssignment(user)" :class="user.is_assigned ? 'bg-blue-600' : 'bg-gray-600'" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                                            <span aria-hidden="true" :class="user.is_assigned ? 'translate-x-4' : 'translate-x-0'" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table Card -->
            <div x-show="!showForm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">
                
                <!-- Table Header / Actions -->
                <div class="p-6 bg-gray-900 border-b border-black flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-medium text-gray-200">
                        Lista de Áreas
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
                        <x-toolbar-icons exportRoute="areas.export" />
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500 w-3/4">
                                    <div class="flex items-center">
                                        NOMBRE
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </div>
                                </th>
                                 <th scope="col" class="px-6 py-3 cursor-pointer hover:text-yellow-500 text-center w-1/4">
                                    <div class="flex items-center justify-end"> <!-- Align rightish -->
                                        ORDEN
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(area, index) in areas" :key="area.id">
                            <tr :class="index % 2 === 0 ? 'bg-gray-800' : 'bg-gray-750'" class="border-b border-black hover:bg-gray-700 transition">
                                <td class="px-6 py-3 font-medium text-gray-200 flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <span x-text="area.name"></span>
                                </td>
                                <td class="px-6 py-3 text-right"> <!-- Align actions to right -->
                                    <div class="flex items-center justify-end gap-3">
                                        <span class="mr-4 text-gray-300 font-bold" x-text="area.order"></span>
                                        <button @click="editArea(area)" class="p-1.5 bg-blue-600 rounded text-white hover:bg-blue-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <button @click="deleteArea(area.id)" class="p-1.5 bg-transparent border border-black rounded text-red-500 hover:text-red-400 hover:border-red-500 transition-colors">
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

            <!-- State Modal -->
            <div x-show="showStateForm" x-cloak class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showStateForm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-black/75 transition-opacity" @click="showStateForm = false"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                    <div x-show="showStateForm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="inline-block align-bottom bg-gray-900 rounded-lg text-left shadow-xl transform sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-gray-700">
                        <div class="px-6 py-4 border-b border-gray-800 flex justify-between items-center bg-gray-900">
                            <h3 class="text-lg font-medium text-gray-200" x-text="stateFormData.id ? 'Editando Estado' : 'Creando Estado'"></h3>
                            <button @click="showStateForm = false" class="text-gray-400 hover:text-gray-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="flex flex-col gap-6">
                                <div class="flex flex-col sm:flex-row gap-5 items-start sm:items-end w-full">
                                    <div class="relative flex-1 w-full">
                                        <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2">Nombre <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="stateFormData.name" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3">
                                    </div>
                                    <div class="relative w-full sm:w-36">
                                        <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2 flex items-center gap-1">Color</label>
                                        <select x-model="stateFormData.color" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 appearance-none pl-10 h-[46px]">
                                            <option value="#EF4444">Rojo</option>
                                            <option value="#F59E0B">Naranja</option>
                                            <option value="#10B981">Verde</option>
                                            <option value="#3B82F6">Azul</option>
                                            <option value="#8B5CF6">Morado</option>
                                            <option value="#6B7280">Gris</option>
                                        </select>
                                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 rounded-full border border-gray-600 shadow-sm" :style="'background-color: ' + stateFormData.color"></div>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-center justify-center sm:mb-3 px-2">
                                        <label class="text-xs text-gray-400 mb-2">Estado</label>
                                        <button @click="stateFormData.is_active = !stateFormData.is_active" :class="stateFormData.is_active ? 'bg-blue-600' : 'bg-gray-600'" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                                            <span aria-hidden="true" :class="stateFormData.is_active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                        </button>
                                    </div>
                                </div>
                                <div class="relative w-full">
                                    <label class="absolute text-xs text-gray-400 bg-gray-900 px-1 left-3 -top-2 flex items-center gap-1">
                                        Descripción 
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </label>
                                    <textarea x-model="stateFormData.description" rows="3" class="w-full bg-gray-800 border border-gray-700 text-gray-200 text-sm rounded-lg focus:ring-blue-500 outline-none p-3 resize-none"></textarea>
                                </div>
                            </div>
                            <div class="mt-8 flex justify-end gap-3 pt-4 border-t border-gray-800">
                                <button type="button" @click="showStateForm = false" class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg text-sm font-medium transition-colors border border-gray-600">Cancelar</button>
                                <button type="button" @click="saveState()" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition-colors shadow-sm flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                                    Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/75 transition-opacity" aria-hidden="true" @click="showDeleteModal = false"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-700">
                        <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-800">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-900/30 sm:mx-0 sm:h-10 sm:w-10 border border-red-500/30">
                                    <svg class="h-6 w-6 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                    <h3 class="text-lg leading-6 font-medium text-white" id="modal-title">
                                        Eliminar Área
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-400">
                                            ¿Estás seguro de que deseas eliminar esta área? Esta acción no se puede deshacer.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-lg">
                            <button type="button" @click="confirmDelete()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors ring-offset-gray-900">
                                Eliminar
                            </button>
                            <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-600 shadow-sm px-4 py-2 bg-gray-700 text-base font-medium text-gray-300 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors ring-offset-gray-900">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Toast Notification -->
        <div x-show="showToast" x-cloak x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed bottom-4 right-4 z-50">
            <div class="bg-emerald-600 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 border border-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span x-text="toastMessage" class="text-sm font-medium"></span>
            </div>
        </div>
    </div>

    <!-- Script Alpine -->
    <script>
        function areaManager() {
            return {
                showForm: false,
                formTitle: 'Creando Área',
                formData: { id: null, name: '', order: '1' },
                areas: [],
                saving: false,
                showDeleteModal: false,
                areaToDelete: null,
                states: [],
                users: [],
                showStateForm: false,
                stateFormData: { id: null, name: '', description: '', color: '#10B981', is_active: true },
                showToast: false,
                toastMessage: '',
                toastTimeout: null,

                triggerToast(msg) {
                    this.toastMessage = msg;
                    this.showToast = true;
                    if(this.toastTimeout) clearTimeout(this.toastTimeout);
                    this.toastTimeout = setTimeout(() => { this.showToast = false; }, 4000);
                },

                init() {
                    window.addEventListener('open-create-area-form', () => this.createArea());
                    this.loadAreas();
                },

                loadAreas() {
                    fetch(`{{ url('/configuracion/areas/lista') }}`)
                    .then(r => r.json())
                    .then(data => {
                        if(data.success) {
                            this.areas = data.areas;
                        }
                    });
                },

                loadDependencies() {
                    if(!this.formData.id) return;
                    this.loadStates();
                    this.loadUsers();
                },

                loadStates() {
                    fetch(`{{ url('/configuracion/areas') }}/${this.formData.id}/estados`)
                    .then(r => r.json())
                    .then(data => { if(data.success) this.states = data.states; });
                },

                loadUsers() {
                    fetch(`{{ url('/configuracion/areas') }}/${this.formData.id}/usuarios`)
                    .then(r => r.json())
                    .then(data => { if(data.success) this.users = data.users; });
                },

                createArea() {
                    this.formTitle = 'Creando Área';
                    this.formData = { id: null, name: '', order: '1' };
                    this.states = [];
                    this.users = [];
                    this.showForm = true;
                    setTimeout(() => { if (this.$refs.nameInput) this.$refs.nameInput.focus() }, 100);
                },

                editArea(area) {
                    this.formTitle = 'Editando Área';
                    this.formData = { id: area.id, name: String(area.name), order: String(area.order) };
                    this.showForm = true;
                    this.loadDependencies();
                    setTimeout(() => { if (this.$refs.nameInput) this.$refs.nameInput.focus() }, 100);
                },

                cancelForm() {
                    this.showForm = false;
                },

                save(close = true) {
                    // Logic for main save or save and open
                    if (!this.formData.name.trim()) {
                        alert('El nombre es requerido.');
                        return;
                    }

                    if (close && !this.formData.id) {
                        // If save and close on create, just save it normally.
                    } else if (!close && this.formData.id) {
                        // They pressed save and close while editing
                        close = true; // Wait logic: if formData.id ? 'cerrar' : 'abrir'
                    }

                    this.saving = true;

                    let url = `{{ url('/configuracion/areas') }}`;
                    let method = 'POST';
                    if (this.formData.id) {
                        url += `/${this.formData.id}`;
                        method = 'PUT';
                    }

                    fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(this.formData)
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.saving = false;
                        if (data.success) {
                            this.loadAreas();
                            if (close) {
                                this.showForm = false;
                                this.triggerToast(data.message || 'Se ha guardado correctamente.');
                            } else {
                                this.formData.id = data.area ? data.area.id : this.formData.id;
                                this.loadDependencies();
                                this.triggerToast(data.message || 'Se ha creado el Área con éxito.');
                            }
                        } else {
                            if(data.errors) alert(Object.values(data.errors)[0]);
                            else alert(data.message || 'Error al guardar');
                        }
                    }).catch(e => {
                        this.saving = false;
                        alert('Error de conexión');
                    });
                },

                // Submodule logic
                toggleUserAssignment(user) {
                    let assign = !user.is_assigned;
                    fetch(`{{ url('/configuracion/areas') }}/${this.formData.id}/usuarios`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ user_id: user.id, assign: assign })
                    })
                    .then(r=>r.json()).then(data=>{
                        if(data.success) {
                            user.is_assigned = assign;
                            this.triggerToast(assign ? 'Se ha activado Responsable con éxito.' : 'Se ha desactivado Responsable con éxito.');
                        }
                    });
                },

                openStateForm() {
                    this.stateFormData = { id: null, name: '', description: '', color: '#10B981', is_active: true };
                    this.showStateForm = true;
                },

                saveState() {
                    if(!this.stateFormData.name.trim() || !this.stateFormData.color) return alert('Nombre y color son obligatorios.');
                    
                    let url = `{{ url('/configuracion/areas') }}/${this.formData.id}/estados`;
                    let method = 'POST';
                    if(this.stateFormData.id) {
                        url = `{{ url('/configuracion/estados') }}/${this.stateFormData.id}`;
                        method = 'PUT';
                    }
                    
                    fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(this.stateFormData)
                    })
                    .then(r=>r.json()).then(data=>{
                        if(data.success) {
                            this.showStateForm = false;
                            this.loadStates();
                            this.triggerToast(this.stateFormData.id ? 'Estado actualizado correctamente' : 'Estado creado con éxito');
                        } else {
                            alert(data.message || 'Error al guardar estado');
                        }
                    });
                },

                toggleStateActive(state) {
                    let st = {...state, is_active: !state.is_active};
                    fetch(`{{ url('/configuracion/estados') }}/${state.id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(st)
                    }).then(r=>r.json()).then(data=>{
                        if(data.success) {
                            state.is_active = st.is_active;
                            this.triggerToast(state.is_active ? 'Estado activado' : 'Estado desactivado');
                        }
                    });
                },

                deleteArea(id) {
                    this.areaToDelete = id;
                    this.showDeleteModal = true;
                },

                confirmDelete() {
                    if(!this.areaToDelete) return;
                    
                    fetch(`{{ url('/configuracion/areas') }}/${this.areaToDelete}`, {
                        method: 'DELETE',
                        headers: { 
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if(data.success) {
                            this.loadAreas();
                            this.showDeleteModal = false;
                            this.areaToDelete = null;
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>

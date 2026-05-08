<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Importador de Productos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Importer Card -->
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black mb-6">
                <div class="p-6 text-gray-200">
                    <h3 class="text-lg font-bold mb-4">Importador</h3>
                    
                    <form method="POST" action="{{ route('products.import.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                            <!-- File Input -->
                            <div class="lg:col-span-1">
                                <label class="block text-sm font-medium text-gray-400 mb-1">Archivo formato .XLSX *</label>
                                <input type="file" name="file" accept=".xlsx, .xls, .csv" required class="block w-full text-sm text-gray-400
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-md file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-gray-700 file:text-white
                                  hover:file:bg-gray-600
                                ">
                            </div>

                             <!-- Stock Action -->
                             <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Acción en stock</label>
                                <select name="stock_action" class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                                    <option value="add">Sumar al existente</option>
                                    <option value="replace">Reemplazar</option>
                                </select>
                            </div>

                            <!-- Existing Data Action -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Datos Existentes</label>
                                <select name="data_action" class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                                    <option value="replace">Reemplazar</option>
                                    <option value="keep">Mantener</option>
                                </select>
                            </div>

                            <!-- Branch -->
                             <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Sucursal *</label>
                                <select name="branch_id" class="w-full bg-gray-800 border border-black rounded text-gray-300 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                                    <option>Sucursal Principal</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Previsualizar / Importar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Template Info -->
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-200 mb-2">Plantilla de Importación</h3>
                    <p class="text-sm text-gray-400 mb-4">
                        Le brindamos una plantilla para la importación rápida de ítems al sistema, por favor respete la estructura del archivo para una correcta importación. Las columnas con el símbolo (*) son obligatorias; aquellos ítems que no posean información en ellas no serán importados.
                    </p>
                    <button class="inline-flex items-center px-4 py-2 bg-gray-700 border border-black rounded-md font-semibold text-xs text-gray-200 uppercase tracking-widest hover:bg-gray-600 focus:outline-none transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Descargar Plantilla
                    </button>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

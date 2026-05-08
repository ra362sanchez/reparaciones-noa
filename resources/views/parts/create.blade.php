<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    {{ __('Crear Refacción') }}
                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <a href="{{ route('parts.index') }}" class="hover:text-yellow-500">Refacciones</a>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Crear</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ activeTab: 'info' }">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-900/50 border border-red-600 rounded-lg text-red-400 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('parts.store') }}" method="POST">
                @csrf

                <!-- Tabs -->
                <div class="flex space-x-1 mb-6 bg-gray-900 p-1 rounded-xl border border-black w-fit">
                    <button type="button" @click="activeTab = 'info'"
                        :class="activeTab === 'info' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'"
                        class="px-6 py-2 rounded-lg text-sm font-bold uppercase tracking-wider transition-all">
                        Información General
                    </button>
                    <button type="button" @click="activeTab = 'stock'"
                        :class="activeTab === 'stock' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'"
                        class="px-6 py-2 rounded-lg text-sm font-bold uppercase tracking-wider transition-all">
                        Stock por Sucursal
                    </button>
                </div>

                <!-- Tab: Info General -->
                <div x-show="activeTab === 'info'" class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black"
                    x-data="{
                        categoryCode: '',
                        brandName: '{{ old('brand') }}',
                        sku: '{{ old('sku') }}',
                        categories: {
                            @foreach($categories as $cat)
                                '{{ $cat->id }}': '{{ $cat->description ?? $cat->name }}',
                            @endforeach
                        },
                        async updateSku() {
                            if (!this.categoryCode && !this.brandName) { this.sku = ''; return; }
                            try {
                                const res = await fetch(`{{ route('parts.generate_sku') }}?category_code=${encodeURIComponent(this.categoryCode)}&brand_name=${encodeURIComponent(this.brandName)}`);
                                const data = await res.json();
                                this.sku = data.sku;
                            } catch(e) {}
                        },
                        onCategoryChange(e) {
                            this.categoryCode = this.categories[e.target.value] || '';
                            this.updateSku();
                        },
                        onBrandInput() {
                            this.updateSku();
                        }
                    }">
                    <div class="p-6 space-y-6">
                        <h3 class="text-lg font-medium text-gray-200 border-b border-gray-700 pb-3">Datos de la Refacción</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nombre -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-400 mb-1">Nombre de la refacción *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Ej: Pantalla LCD iPhone 12">
                            </div>

                            <!-- Categoría -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Categoría</label>
                                <select name="category_id" @change="onCategoryChange($event)"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4">
                                    <option value="">Sin categoría</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Marca -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Marca</label>
                                <input type="text" name="brand" x-model="brandName" @input.debounce.400ms="onBrandInput()"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Ej: Apple, Samsung, Xiaomi">
                            </div>

                            <!-- SKU (auto-generado) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">SKU <span class="text-blue-500 text-xs">(auto-generado)</span></label>
                                <input type="text" name="sku" x-model="sku" readonly
                                    class="w-full bg-gray-700 border border-black rounded-lg text-yellow-400 text-sm font-mono py-3 px-4 cursor-not-allowed"
                                    placeholder="Se genera automáticamente">
                            </div>

                            <!-- Código de barras -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Código de barras</label>
                                <input type="text" name="barcode" value="{{ old('barcode') }}"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Escanear o ingresar manualmente">
                            </div>

                            <!-- Modelo compatible -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Modelo Compatible</label>
                                <input type="text" name="compatible_model" value="{{ old('compatible_model') }}"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Ej: iPhone 12 Pro Max">
                            </div>

                            <!-- Calidad -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Calidad</label>
                                <input type="text" name="quality" value="{{ old('quality') }}"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Ej: Original, Genérica, Premium">
                            </div>

                            <!-- Color -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Color</label>
                                <input type="text" name="color" value="{{ old('color') }}"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Ej: Negro, Blanco">
                            </div>

                            <!-- Notas -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-400 mb-1">Notas</label>
                                <textarea name="notes" rows="3"
                                    class="w-full bg-gray-800 border border-black rounded-lg text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                                    placeholder="Observaciones adicionales...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Stock por Sucursal -->
                <div x-show="activeTab === 'stock'" class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-200 border-b border-gray-700 pb-3 mb-6">Stock por Sucursal</h3>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-400">
                                <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                                    <tr>
                                        <th class="px-6 py-3">Sucursal</th>
                                        <th class="px-6 py-3 text-center">Stock Inicial</th>
                                        <th class="px-6 py-3 text-center">Stock Mínimo</th>
                                        <th class="px-6 py-3 text-center">Stock Máximo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($branches as $branch)
                                        <tr class="border-b border-gray-800">
                                            <td class="px-6 py-4 font-medium text-gray-200">{{ $branch->name }}</td>
                                            <td class="px-6 py-4">
                                                <input type="number" name="branches[{{ $branch->id }}][stock]" value="0" min="0"
                                                    class="w-24 mx-auto block bg-gray-800 border border-black rounded text-gray-200 text-sm text-center focus:ring-blue-500 focus:border-blue-500 py-2">
                                            </td>
                                            <td class="px-6 py-4">
                                                <input type="number" name="branches[{{ $branch->id }}][min_stock]" value="0" min="0"
                                                    class="w-24 mx-auto block bg-gray-800 border border-black rounded text-gray-200 text-sm text-center focus:ring-blue-500 focus:border-blue-500 py-2">
                                            </td>
                                            <td class="px-6 py-4">
                                                <input type="number" name="branches[{{ $branch->id }}][max_stock]" value="" min="0"
                                                    class="w-24 mx-auto block bg-gray-800 border border-black rounded text-gray-200 text-sm text-center focus:ring-blue-500 focus:border-blue-500 py-2"
                                                    placeholder="-">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex items-center justify-between">
                    <a href="{{ route('parts.index') }}" class="text-gray-400 hover:text-white text-sm font-medium transition-colors">
                        ← Volver al listado
                    </a>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center text-sm text-gray-400 cursor-pointer">
                            <input type="checkbox" name="keep_opening" value="1" class="mr-2 rounded bg-gray-800 border-gray-600 text-blue-600 focus:ring-blue-500">
                            Guardar y seguir creando
                        </label>
                        <button type="submit"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-blue-900/30">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            Guardar Refacción
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Ajuste de Stock
                </h2>
                <nav class="flex mt-1 text-sm font-medium text-gray-500" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-2">
                        <li class="inline-flex items-center">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center hover:text-blue-400 transition-colors">
                                <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                Principal
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 md:ml-2 text-gray-500">Stock</span>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-blue-400 md:ml-2 font-semibold">Ajustes</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('stock.adjustments.index') }}" class="bg-gray-800 p-2.5 rounded-xl border border-gray-700 text-gray-400 hover:text-white hover:bg-gray-700 transition shadow-lg flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="py-6 scroll-smooth" x-data="adjustmentForm()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Adjustment Header Card -->
            <div class="bg-gray-900 shadow-2xl sm:rounded-2xl border border-gray-800 overflow-hidden">
                <div class="p-8 border-b border-gray-800/50">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <span class="w-2 h-8 bg-blue-500 rounded-full"></span>
                        Creando Ajuste de Stock
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Sucursal -->
                        <div class="relative group">
                            <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-bold text-blue-400 uppercase tracking-widest z-10 transition-colors">Sucursal <span class="text-red-500">*</span></label>
                            <select x-model="form.branch_id" @change="updateBranchStock()" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-12 px-4 appearance-none shadow-inner transition-all hover:border-gray-600">
                                <option value="">Seleccione una sucursal</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <!-- Responsable -->
                        <div class="relative group">
                            <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10">Responsable</label>
                            <input type="text" value="{{ Auth::user()->name }}" disabled class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-400 text-sm h-12 px-4 cursor-not-allowed opacity-75">
                        </div>

                        <!-- Fecha de Ajuste -->
                        <div class="relative group text-left">
                            <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10">Fecha de Ajuste</label>
                            <input type="date" x-model="form.date" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm h-12 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/20 shadow-inner">
                        </div>

                        <!-- Observaciones -->
                        <div class="col-span-full relative group">
                            <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10">Observaciones</label>
                            <textarea x-model="form.note" placeholder="Escriba el motivo del ajuste..." rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-4 py-3 transition-all hover:border-gray-600 resize-none"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Card -->
            <div class="bg-gray-900 shadow-2xl sm:rounded-2xl border border-gray-800 overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-xl font-bold text-white tracking-tight flex items-center gap-2">
                            <span class="w-2 h-8 bg-blue-500 rounded-full"></span>
                            Productos
                        </h3>
                        
                        <button @click="showProductSearch = true" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-black uppercase tracking-[0.1em] transition-all flex items-center gap-2 shadow-lg shadow-blue-900/20 active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                            </svg>
                            Añadir Producto
                        </button>
                    </div>

                    <!-- Products Table -->
                    <div class="overflow-x-auto min-h-[300px]">
                        <template x-if="items.length > 0">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-gray-800/50">
                                        <th class="px-4 py-4 w-1/3">Producto</th>
                                        <th class="px-4 py-4 text-center">Stock Actual</th>
                                        <th class="px-4 py-4 text-center">Tipo</th>
                                        <th class="px-4 py-4 text-right">Cantidad</th>
                                        <th class="px-4 py-4 text-center">Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-800/50">
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="text-gray-300 hover:bg-gray-800/30 transition-colors group">
                                            <td class="px-4 py-5">
                                                <div class="font-bold text-white uppercase text-sm" x-text="item.name"></div>
                                                <div class="text-[9px] text-gray-600 font-mono tracking-tighter" x-text="item.sku"></div>
                                            </td>
                                            <td class="px-4 py-5 text-center">
                                                <span class="inline-flex items-center justify-center px-4 py-1.5 bg-gray-800 border border-gray-700 rounded-xl text-sm font-black text-gray-400" x-text="item.base_stock"></span>
                                            </td>
                                            <td class="px-4 py-5 text-center">
                                                <div class="flex items-center justify-center gap-1">
                                                    <button @click="item.type = 'add'" :class="item.type === 'add' ? 'bg-green-600 text-white border-green-500 shadow-lg shadow-green-900/30' : 'bg-gray-800 text-gray-500 border-gray-700'" class="w-8 h-8 rounded-lg border text-lg font-black transition-all">+</button>
                                                    <button @click="item.type = 'subtract'" :class="item.type === 'subtract' ? 'bg-red-600 text-white border-red-500 shadow-lg shadow-red-900/30' : 'bg-gray-800 text-gray-500 border-gray-700'" class="w-8 h-8 rounded-lg border text-lg font-black transition-all">-</button>
                                                </div>
                                            </td>
                                            <td class="px-4 py-5 text-right w-40">
                                                <input type="number" x-model="item.quantity" min="1" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-right text-gray-200 text-sm h-11 px-4 focus:ring-2 focus:ring-blue-500/20 font-bold">
                                            </td>
                                            <td class="px-4 py-5 text-center">
                                                <button @click="removeItem(index)" class="p-2 text-gray-600 hover:text-red-500 transition-colors">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </template>

                        <!-- Empty State -->
                        <template x-if="items.length === 0">
                            <div class="flex flex-col items-center justify-center py-20 bg-gray-950/30 rounded-3xl border-2 border-dashed border-gray-800 transition-all hover:border-gray-700 cursor-default group">
                                <div class="bg-gray-800 p-8 rounded-3xl border border-gray-700 mb-6 group-hover:scale-110 transition-transform duration-500">
                                    <svg class="h-16 w-16 text-gray-600 group-hover:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                                <h4 class="text-white font-black text-xl mb-2 uppercase tracking-tighter">Sin productos añadidos</h4>
                                <p class="text-gray-500 text-sm font-medium max-w-sm text-center leading-relaxed">Aún no se han agregado productos a este ajuste. Seleccione la sucursal y añada los productos sobre los cuales desea realizar la actualización de stock.</p>
                            </div>
                        </template>
                    </div>

                    <!-- Footer Actions -->
                    <div class="mt-12 flex justify-end items-center gap-4 border-t border-gray-800 pt-8">
                        <a href="{{ route('stock.adjustments.index') }}" class="px-8 py-3 bg-gray-800 hover:bg-gray-700 text-gray-400 font-black uppercase text-[10px] tracking-widest rounded-xl transition-all border border-gray-700">
                            Cancelar
                        </a>
                        <button @click="saveAdjustment()" :disabled="submitting || items.length === 0" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition-all shadow-lg active:scale-95 flex items-center gap-2">
                            <span x-show="!submitting">Guardar Ajuste</span>
                            <span x-show="submitting" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Procesando...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Search Modal -->
        <div x-show="showProductSearch" class="fixed inset-0 z-[60] overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showProductSearch" x-transition.opacity class="fixed inset-0 bg-black/80 backdrop-blur-md" @click="showProductSearch = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div x-show="showProductSearch" x-transition.scale.95 class="inline-block align-bottom bg-gray-900 rounded-3xl text-left overflow-hidden shadow-4xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-gray-800">
                    <div class="px-8 py-6 bg-gray-900 border-b border-gray-800">
                        <h3 class="text-xl font-bold text-white uppercase tracking-tight">Buscar Producto</h3>
                    </div>
                    <div class="p-8">
                        <div class="mb-6 relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                            <input type="text" x-model="searchQuery" placeholder="Escriba nombre, SKU o código de barras..." class="w-full bg-gray-800 border border-gray-700 rounded-2xl pl-12 pr-4 py-4 text-white text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder-gray-600 font-bold">
                        </div>

                        <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                            <template x-for="product in filteredProducts" :key="product.id">
                                <div @click="addItem(product)" class="flex items-center justify-between p-4 bg-gray-800/40 border border-gray-800 rounded-2xl hover:border-blue-500/50 hover:bg-gray-800/60 transition-all cursor-pointer group">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 bg-gray-900 rounded-xl flex items-center justify-center border border-gray-800 group-hover:border-blue-500/30 transition-all">
                                            <svg class="h-5 w-5 text-gray-600 group-hover:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-white group-hover:text-blue-400 transition-colors uppercase leading-none" x-text="product.name"></div>
                                            <div class="text-[9px] text-gray-600 mt-1 uppercase font-black tracking-tighter" x-text="'SKU: ' + product.sku"></div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xs font-black text-gray-400 uppercase tracking-widest">STOCK GLOBAL</div>
                                        <div class="text-white font-black text-lg" x-text="product.stock"></div>
                                    </div>
                                </div>
                            </template>
                            
                            <template x-if="filteredProducts.length === 0">
                                <div class="py-12 text-center">
                                    <p class="text-gray-500 italic font-bold uppercase text-[10px] tracking-[0.2em]">No se encontraron productos coincidentes</p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function adjustmentForm() {
            return {
                form: {
                    date: new Date().toISOString().split('T')[0],
                    branch_id: '',
                    note: ''
                },
                items: [],
                searchQuery: '',
                showProductSearch: false,
                submitting: false,
                products: @json($products),
                
                get filteredProducts() {
                    if (!this.searchQuery) return this.products.slice(0, 10);
                    const query = this.searchQuery.toLowerCase();
                    return this.products.filter(p => 
                        p.name.toLowerCase().includes(query) || 
                        p.sku.toLowerCase().includes(query) || 
                        (p.barcode && p.barcode.toLowerCase().includes(query))
                    ).slice(0, 10);
                },

                addItem(product) {
                    if (this.items.find(i => i.id === product.id)) {
                        alert('Este producto ya ha sido añadido.');
                        return;
                    }
                    this.items.push({
                        ...product,
                        base_stock: product.stock, // Fallback if branch stock not found
                        quantity: 1,
                        type: 'subtract'
                    });
                    this.showProductSearch = false;
                    this.searchQuery = '';
                    this.updateBranchStock();
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                },

                updateBranchStock() {
                    if (!this.form.branch_id) return;
                    
                    // We need to fetch the branch specific stock for added items
                    this.items.forEach((item, index) => {
                        // Normally we would hit an API, but for now we search in local data if available
                        // Or just show total if branch info not preloaded for each product
                        // Let's assume we want to guide the user to select branch first.
                    });
                },

                saveAdjustment() {
                    if (!this.form.branch_id) {
                        alert('Por favor, selecciona una sucursal.');
                        return;
                    }
                    if (this.items.length === 0) {
                        alert('Añade al menos un producto.');
                        return;
                    }

                    this.submitting = true;
                    
                    fetch('{{ route('stock.adjustments.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            branch_id: this.form.branch_id,
                            date: this.form.date,
                            note: this.form.note,
                            items: this.items.map(i => ({
                                id: i.id,
                                quantity: i.quantity,
                                type: i.type
                            }))
                        })
                    })
                    .then(response => {
                        if (response.ok) {
                            window.location.href = '{{ route('stock.adjustments.index') }}';
                        } else {
                            return response.json().then(data => {
                                throw new Error(data.message || 'Error al guardar el ajuste');
                            });
                        }
                    })
                    .catch(error => {
                        alert(error.message);
                        this.submitting = false;
                    });
                }
            }
        }
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #4b5563; }
        input[type=date]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }
    </style>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Ajuste de Precios
                </h2>
                <!-- Breadcrumbs -->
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
                                <span class="ml-1 md:ml-2 hover:text-blue-400 cursor-pointer transition-colors text-gray-500">Productos</span>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-blue-400 md:ml-2 font-semibold">Ajuste de Precios</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="flex items-center gap-2">
                 <button class="bg-gray-800 p-2 rounded-full border border-gray-700 text-gray-400 hover:text-white hover:bg-gray-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6" x-data="{ 
        showModal: false, 
        modalContent: '',
        loading: false,
        openProductModal(id) {
            this.showModal = true;
            this.loading = true;
            this.modalContent = '';
            fetch(`/productos/administrar/${id}`)
                .then(response => response.text())
                .then(html => {
                    this.modalContent = html;
                    this.loading = false;
                });
        }
    }" @close-product-modal.window="showModal = false">
        <!-- Main Adjustment Card -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-800">
                <div class="p-8">
                    <h3 class="text-xl font-bold text-white mb-6">Creando Ajuste de Precios</h3>
                    
                    <form action="{{ route('products.price_adjust.update') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
                            <!-- Category -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-xs font-semibold text-gray-500 group-focus-within:text-blue-400 transition-colors z-10">Categoría</label>
                                <select name="category_id" class="w-full bg-gray-900 border border-gray-700 rounded-xl text-gray-300 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 appearance-none">
                                    <option value="">Todos los Productos</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>

                            <!-- Provider -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-xs font-semibold text-gray-500 group-focus-within:text-blue-400 transition-colors z-10">Proveedores</label>
                                <select name="supplier_id" class="w-full bg-gray-900 border border-gray-700 rounded-xl text-gray-300 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 appearance-none">
                                    <option value="">Seleccione Proveedor</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>

                            <!-- Apply To -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-xs font-semibold text-gray-500 group-focus-within:text-blue-400 transition-colors z-10">Aplicar sobre</label>
                                <select name="apply_to" class="w-full bg-gray-900 border border-gray-700 rounded-xl text-gray-300 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 appearance-none">
                                    <option value="final_price">Precio Venta</option>
                                    <option value="profit_margin">Ganancia</option>
                                    <option value="cost_price">Precio Costo</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>

                            <!-- Operation -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-xs font-semibold text-gray-500 group-focus-within:text-blue-400 transition-colors z-10">Tipo de Ajuste</label>
                                <select name="operation" class="w-full bg-gray-900 border border-gray-700 rounded-xl text-gray-300 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 appearance-none">
                                    <option value="increase">Recargo</option>
                                    <option value="decrease">Descuento</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>

                            <!-- Amount -->
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-xs font-semibold text-gray-500 group-focus-within:text-red-400 transition-colors z-10">Ajuste <span class="text-red-500">*</span></label>
                                <input type="number" step="0.01" name="amount" placeholder="0.00" required class="w-full bg-gray-900 border border-gray-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 pl-4 pr-10 text-right">
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500 font-bold">%</div>
                            </div>
                        </div>

                        <!-- Recommendation Alert -->
                        <div class="flex items-center p-4 mb-8 text-sm text-gray-400 rounded-2xl bg-gray-950 border border-gray-800" role="alert">
                            <svg class="flex-shrink-0 inline w-5 h-5 mr-3 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            <div>
                                <span class="font-bold">Recomendación:</span> filtrar la búsqueda antes de ajustar para confirmar que se afecten los productos correctos.
                            </div>
                        </div>

                        <div class="flex justify-end items-center gap-4">
                            <button type="submit" name="action" value="filter" class="inline-flex items-center px-6 py-2.5 bg-gray-800 border border-gray-700 rounded-xl font-bold text-xs text-gray-300 uppercase tracking-widest hover:bg-gray-700 active:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500/20 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                Filtrar
                            </button>
                            <button type="submit" name="action" value="update" class="inline-flex items-center px-6 py-2.5 bg-blue-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition ease-in-out duration-150 shadow-[0_0_15px_-5px_#2563eb]">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Aplicar Ajuste
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Products List Card -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pb-12">
            <div class="bg-gray-900 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-800">
                <div class="p-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                        <h3 class="text-xl font-bold text-white">Productos</h3>
                        
                        <div class="flex items-center gap-3 w-full md:w-auto">
                            <form method="GET" action="{{ route('products.price_adjust.index') }}" class="relative flex-1 md:w-80 h-11">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar [ENTER]" class="block w-full h-full bg-gray-900 border border-gray-700 rounded-xl pl-10 text-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm">
                            </form>
                            <a href="{{ route('products.price_adjust.index') }}" class="h-11 w-11 flex items-center justify-center bg-gray-800 border border-gray-700 rounded-xl text-gray-400 hover:text-white transition group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-180 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-gray-800">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-800 text-gray-400 uppercase text-[11px] font-bold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4 w-12"></th>
                                    <th class="px-6 py-4">Cód. Barra</th>
                                    <th class="px-6 py-4">Cod. Producto</th>
                                    <th class="px-6 py-4">Producto</th>
                                    <th class="px-6 py-4 text-right">P. Costo</th>
                                    <th class="px-6 py-4 text-right">Ganancia</th>
                                    <th class="px-6 py-4 text-right">P. S/IVA</th>
                                    <th class="px-6 py-4 text-right">IVA</th>
                                    <th class="px-6 py-4 text-right">P. Venta</th>
                                    <th class="px-6 py-4 w-20"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($products as $product)
                                    <tr class="hover:bg-gray-800/50 transition-colors group">
                                        <td class="px-6 py-4">
                                            <button class="text-gray-600 hover:text-red-400 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 font-mono">{{ $product->barcode }}</td>
                                        <td class="px-6 py-4 text-gray-500 font-mono">{{ $product->sku }}</td>
                                        <td class="px-6 py-4">
                                            <span class="text-white font-semibold group-hover:text-blue-400 transition-colors">{{ $product->name }}</span>
                                            <div class="text-[10px] text-gray-500 uppercase">{{ $product->category->name ?? 'Sin Categoría' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-right font-medium text-gray-300 italic">${{ number_format($product->cost_price, 2) }}</td>
                                        <td class="px-6 py-4 text-right font-medium text-gray-300 italic">{{ number_format($product->profit_margin, 2) }}%</td>
                                        <td class="px-6 py-4 text-right font-medium text-gray-300 italic">${{ number_format($product->price_without_tax ?? 0, 2) }}</td>
                                        <td class="px-6 py-4 text-right font-medium text-gray-300 italic">{{ number_format($product->tax_rate ?? 0, 2) }}%</td>
                                        <td class="px-6 py-4 text-right font-bold text-white italic group-hover:text-blue-400">
                                            ${{ number_format($product->final_price ?? $product->selling_price, 2) }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button @click="openProductModal({{ $product->id }})" 
                                                class="p-2 bg-gray-800 hover:bg-green-600 hover:text-white rounded-lg text-green-500 transition shadow-lg"
                                                title="Ver Ficha de Producto">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 118 0v4M5 9h14l1 12H4L5 9z" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center gap-3">
                                                <svg class="h-12 w-12 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                                <span class="text-gray-600 font-medium italic">Ningún producto encontrado</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

    <!-- Product Detail Modal -->
    <div x-show="showModal" 
        class="fixed inset-0 z-50 overflow-y-auto" 
        x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" 
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 transition-opacity bg-black/60 backdrop-blur-sm" 
                @click="showModal = false">
            </div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="showModal" 
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="inline-block align-middle transition-all transform w-full max-w-lg">
                
                <!-- Loading State -->
                <div x-show="loading" class="bg-white rounded-xl p-12 shadow-2xl flex flex-col items-center justify-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                    <p class="text-gray-500 font-medium">Cargando ficha de producto...</p>
                </div>

                <!-- Modal Content -->
                <div x-show="!loading" x-html="modalContent"></div>
            </div>
        </div>
    </div>

                    @if($products->hasPages())
                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Specific styles for the dropdowns and numeric inputs to match reference -->
    <style>
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
        select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    </style>
</x-app-layout>
>

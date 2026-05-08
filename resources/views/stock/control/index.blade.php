<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Control de Stock
                </h2>
                <nav class="flex mt-1 text-xs font-medium text-gray-500" aria-label="Breadcrumb">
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
                                <span class="ml-1 md:ml-2 hover:text-blue-400 cursor-pointer transition-colors text-gray-500">Stock</span>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-blue-400 md:ml-2 font-semibold">Control por Sucursal</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.location.reload()" class="bg-gray-800 p-2.5 rounded-xl border border-gray-700 text-gray-400 hover:text-white hover:bg-gray-700 transition shadow-lg" title="Recargar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
                <div class="relative group">
                    <button class="bg-gray-800 p-2.5 rounded-xl border border-gray-700 text-gray-400 hover:text-white hover:bg-gray-700 transition shadow-lg flex items-center gap-2" title="Exportar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </x-slot>



    <div id="stock-control-container" class="py-6 space-y-6" 
        x-data="{ 
            showModal: false, 
            modalContent: '',
            loadingModal: false,
            openProductModal(id) {
                console.log('Opening product modal for ID:', id);
                this.showModal = true;
                this.loadingModal = true;
                this.modalContent = '';
                
                let url = '{{ route('products.index.show', ':id') }}'.replace(':id', id);
                
                fetch(url)
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.text();
                    })
                    .then(html => {
                        this.modalContent = html;
                        this.loadingModal = false;
                        // Manually re-initialize Alpine inside the newly injected HTML if needed
                        this.$nextTick(() => {
                            if (window.Alpine && typeof Alpine.initTree === 'function') {
                                Alpine.initTree(this.$refs.modalBody);
                            }
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching product modal:', error);
                        this.modalContent = `
                            <div class='bg-gray-900 border border-red-800/50 rounded-3xl p-12 text-center shadow-2xl'>
                                <div class='h-16 w-16 bg-red-900/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-red-800/30'>
                                    <svg class='h-8 w-8 text-red-500' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' /></svg>
                                </div>
                                <h3 class='text-white font-black text-xl mb-2'>Error de Conexión</h3>
                                <p class='text-gray-400 font-medium mb-6 uppercase text-[10px] tracking-widest'>No se pudo obtener la información del producto. Por favor, intente de nuevo.</p>
                                <button onclick='window.dispatchEvent(new CustomEvent(\"close-product-modal\"))' class='px-8 py-3 bg-gray-800 hover:bg-gray-700 text-white rounded-xl text-[10px] font-black uppercase tracking-widest transition-all'>Cerrar</button>
                            </div>
                        `;
                        this.loadingModal = false;
                    });
            }
        }"
        x-on:open-product="openProductModal($event.detail.id)"
        x-on:close-product-modal.window="showModal = false">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- List Card -->
            <div class="bg-gray-900 shadow-2xl sm:rounded-2xl border border-gray-800 overflow-hidden">
                <div class="p-6">
                    <!-- Filters & Search -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <h3 class="text-lg font-bold text-white">Listado</h3>
                        
                        <div class="flex flex-col md:flex-row items-center gap-4 w-full md:w-auto">
                            <!-- Branch Selector -->
                            <form method="GET" action="{{ route('stock.control.index') }}" class="relative w-full md:w-64 group">
                                <label class="absolute -top-2.5 left-3 px-2 bg-gray-900 text-[10px] font-bold text-blue-400 uppercase tracking-widest z-10">Sucursal Actual</label>
                                <select name="branch_id" onchange="this.form.submit()" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-11 px-4 appearance-none">
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ $selectedBranchId == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </form>

                            <!-- Search -->
                            <form method="GET" action="{{ route('stock.control.index') }}" class="relative flex-1 md:w-80 h-11">
                                <input type="hidden" name="branch_id" value="{{ $selectedBranchId }}">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar [ENTER]" class="block w-full h-full bg-gray-800 border border-gray-700 rounded-xl pl-10 pr-4 text-gray-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-medium">
                            </form>
                        </div>
                    </div>

                    <!-- Custom Tablet-style Table -->
                    <div class="space-y-3">
                        <!-- Table Headers -->
                        <div class="grid grid-cols-12 gap-x-4 px-6 py-3 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] items-center border-b border-gray-800/50 mb-2">
                            <div class="col-span-1 text-center">Acción</div>
                            <div class="col-span-2">Cód. Barra / SKU</div>
                            <div class="col-span-3">Producto / Categoría</div>
                            <div class="col-span-1 text-center">Estado</div>
                            <div class="col-span-1 text-center">Actual</div>
                            <div class="col-span-2 text-center">Mínimo</div>
                            <div class="col-span-2 text-center">Máximo</div>
                        </div>

                        <!-- Rows -->
                        @forelse($products as $product)
                            @php
                                $stock = $product->branch_stock ?? 0;
                                $min = $product->min_stock ?? 0;
                                $max = $product->max_stock;
                                
                                $status = 'Normal';
                                $statusColor = 'bg-green-500/20 text-green-400 border-green-500/30';
                                if ($stock <= $min) {
                                    $status = 'Bajo';
                                    $statusColor = 'bg-red-500/20 text-red-400 border-red-500/30';
                                } elseif ($max && $stock > $max) {
                                    $status = 'Excedido';
                                    $statusColor = 'bg-orange-500/20 text-orange-400 border-orange-500/30';
                                }
                            @endphp
                            <div x-data="{ 
                                    min: '{{ $min }}', 
                                    max: '{{ $max ?? '' }}', 
                                    saving: false,
                                    saved: false,
                                    save() {
                                        this.saving = true;
                                        this.saved = false;
                                        fetch('{{ route('stock.control.update-limits') }}', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                            },
                                            body: JSON.stringify({
                                                product_id: {{ $product->id }},
                                                branch_id: {{ $selectedBranchId }},
                                                min_stock: this.min,
                                                max_stock: this.max
                                            })
                                        }).then(() => {
                                            this.saving = false;
                                            this.saved = true;
                                            setTimeout(() => this.saved = false, 2000);
                                        });
                                    }
                                }" 
                                class="grid grid-cols-12 gap-x-4 bg-gray-950/40 hover:bg-gray-800/40 border border-gray-800/50 rounded-2xl p-4 items-center transition-all duration-300 group shadow-lg hover:shadow-blue-500/5 mb-3">
                                
                                <div class="col-span-1 flex justify-center">
                                    <button @click.stop="$dispatch('open-product', { id: {{ $product->id }} })" class="p-2.5 bg-gray-900 border border-gray-800 rounded-xl text-gray-500 hover:text-blue-400 hover:border-blue-500/30 transition shadow-inner">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="col-span-2">
                                    <div class="text-gray-400 font-mono text-[10px] tracking-tighter truncate">{{ $product->barcode ?? '—' }}</div>
                                </div>

                                <div class="col-span-3 text-left">
                                    <div class="text-white font-bold text-xs tracking-tight group-hover:text-blue-400 transition-colors uppercase leading-tight">{{ $product->name }}</div>
                                </div>

                                <div class="col-span-1 flex justify-center">
                                    <span class="px-2 py-1 text-[8px] font-black uppercase rounded-lg border {{ $statusColor }} shadow-lg shadow-black/20">
                                        {{ $status }}
                                    </span>
                                </div>

                                <div class="col-span-1 text-center">
                                    <div class="text-gray-100 font-black text-sm tabular-nums">{{ number_format($stock, 0) }}</div>
                                </div>

                                <div class="col-span-2 px-2">
                                    <input type="number" x-model="min" @input.debounce.1000ms="save()"
                                           class="w-full bg-gray-800 border border-gray-700 rounded-xl text-center text-white font-black text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 h-11 transition-all">
                                </div>

                                <div class="col-span-2 px-2 flex items-center gap-2">
                                    <input type="number" x-model="max" @input.debounce.1000ms="save()"
                                           class="w-full bg-gray-800 border border-gray-700 rounded-xl text-center text-white font-black text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 h-11 transition-all">
                                    
                                    <div class="w-10 flex items-center justify-center shrink-0">
                                        <!-- Real-time Status Indicator -->
                                        <div x-show="saving" class="animate-spin h-6 w-6 border-2 border-blue-500 border-t-transparent rounded-full font-bold"></div>
                                        
                                        <div x-show="saved && !saving" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100"
                                             class="flex items-center justify-center bg-green-500/30 text-green-400 p-2 rounded-xl border border-green-500/50 shadow-[0_0_20px_-3px_rgba(34,197,94,0.6)]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>

                                        <!-- Default Dot (dimmed) -->
                                        <div x-show="!saving && !saved" class="h-3 w-3 rounded-full bg-gray-800 border border-gray-700"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-950/40 border border-gray-800/50 rounded-2xl p-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-800 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <p class="text-gray-500 font-bold italic tracking-wide">No se encontraron productos para los filtros seleccionados.</p>
                            </div>
                        @endforelse
                    </div>

            </div>
        </div>

        <!-- Modal Ficha de Producto (Reused from ProductController) -->
        <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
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
                    class="inline-block align-middle transition-all transform w-full max-w-2xl">
                    
                    <div x-show="loadingModal" class="bg-gray-900 rounded-3xl p-12 shadow-2xl flex flex-col items-center justify-center border border-gray-800">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mb-4"></div>
                        <p class="text-gray-400 font-medium tracking-tight">Cargando ficha de producto...</p>
                    </div>

                    <div x-show="!loadingModal" x-html="modalContent" x-ref="modalBody" class="w-full"></div>
                </div>
            </div>
        </div>
    </div>
</div>

    <style>
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>

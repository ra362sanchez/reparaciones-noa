@php
    $exportExcelUrl = route('work_orders.export', ['format' => 'excel']);
    $exportPdfUrl   = route('work_orders.export', ['format' => 'pdf']);
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    {{ __('Órdenes entregadas') }}
                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-amber-500">Principal</a>
                    <span class="mx-1 text-gray-600">›</span>
                    <span class="text-gray-400">Taller</span>
                    <span class="mx-1 text-gray-600">›</span>
                    <a href="{{ route('work_orders.index') }}" class="hover:text-amber-500">Órdenes</a>
                    <span class="mx-1 text-gray-600">›</span>
                    <span class="text-blue-500 font-medium">Entregadas</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('work_orders.index') }}" class="p-2 rounded-lg bg-gray-800 border border-black text-gray-400 hover:text-white hover:bg-gray-700 transition" title="Volver">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ 
        activeTab: 'entregadas', 
        search: '', 
        fromDate: '{{ request('from', date('Y-m-01')) }}', 
        toDate: '{{ request('to', date('Y-m-d')) }}',
        showViewModal: false,
        showDeliverySuccessModal: false,
        viewingOrder: {},
        deliveryOrder: null,
        
        viewOrder(order) {
            this.viewingOrder = order;
            this.showViewModal = true;
        },
        
        showHandshake(order) {
            this.deliveryOrder = order;
            this.showDeliverySuccessModal = true;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Tabs Navigator -->
            <div class="flex items-center gap-2 p-1 bg-gray-900/50 rounded-xl w-fit border border-gray-800">
                <button @click="activeTab = 'entregadas'" 
                        :class="activeTab === 'entregadas' ? 'bg-blue-600/10 text-blue-400 border border-blue-600/20 shadow-lg' : 'text-gray-500 hover:text-gray-300'" 
                        class="px-5 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 uppercase tracking-tight">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Entregadas
                </button>
                <button @click="activeTab = 'eliminadas'" 
                        :class="activeTab === 'eliminadas' ? 'bg-red-600/10 text-red-400 border border-red-600/20 shadow-lg' : 'text-gray-500 hover:text-gray-300'" 
                        class="px-5 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 uppercase tracking-tight">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Eliminadas
                </button>
            </div>

            <!-- Enhanced Filter Module -->
            <div class="bg-[#1e293b] p-6 rounded-2xl border border-gray-800 shadow-2xl relative">
                <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end relative z-10">
                    <!-- Search Input -->
                    <div class="md:col-span-4 group">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-2.5 ml-1 italic">Búsqueda Rápida</label>
                        <div class="relative">
                            <input type="text" x-model="search" placeholder="Cliente o N° de orden..." 
                                   class="w-full pl-11 pr-4 py-3 bg-gray-900/80 border border-gray-700/50 rounded-xl text-gray-200 placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                            <div class="absolute left-4 top-3.5 text-gray-600 group-hover:text-blue-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Date From -->
                    <div class="md:col-span-2 group">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-2.5 ml-1 italic">Desde</label>
                        <div class="relative">
                            <input type="date" x-model="fromDate" class="w-full bg-gray-900/80 border border-gray-700/50 text-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 p-3 shadow-inner transition-all appearance-none cursor-pointer">
                            <div class="absolute right-3 top-3.5 text-gray-600 pointer-events-none group-hover:text-blue-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Date To -->
                    <div class="md:col-span-2 group">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-2.5 ml-1 italic">Hasta</label>
                        <div class="relative">
                            <input type="date" x-model="toDate" class="w-full bg-gray-900/80 border border-gray-700/50 text-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 p-3 shadow-inner transition-all appearance-none cursor-pointer">
                            <div class="absolute right-3 top-3.5 text-gray-600 pointer-events-none group-hover:text-blue-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="md:col-span-4 flex justify-end gap-3 pt-4 md:pt-0" x-data="{ showExportMenu: false }">
                        <button @click="window.location.href = '{{ route('work_orders.history') }}?from=' + fromDate + '&to=' + toDate" 
                                class="flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-black text-[10px] uppercase tracking-widest rounded-xl transition-all shadow-[0_0_20px_rgba(37,99,235,0.3)] active:scale-95 group/btn overflow-hidden relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-500"></div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Aplicar Filtro
                        </button>
                        
                        <div class="relative">
                            <button @click="showExportMenu = !showExportMenu" @click.away="showExportMenu = false"
                                    class="flex items-center gap-2 px-6 py-3 bg-gray-800 border border-gray-700 rounded-xl text-gray-300 font-black text-[10px] uppercase tracking-widest hover:text-white hover:border-emerald-500/50 transition-all shadow-lg active:scale-95">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Exportar
                            </button>
                            
                            <div x-show="showExportMenu" x-cloak
                                 class="absolute right-0 mt-3 w-56 bg-gray-800 border-2 border-gray-700/50 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] z-[100] overflow-hidden backdrop-blur-xl"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100">
                                <a :href="'{{ $exportExcelUrl }}?from=' + fromDate + '&to=' + toDate"
                                   class="flex items-center gap-4 px-5 py-4 text-xs text-gray-300 hover:bg-emerald-500/10 hover:text-emerald-400 transition-all font-black uppercase tracking-widest group/item">
                                    <div class="p-2 bg-emerald-500/10 rounded-lg group-hover/item:bg-emerald-500/20 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a2 2 0 00-2-2H5a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v8a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                    </div>
                                    Excel (CSV)
                                </a>
                                <div class="h-px bg-gray-700/50 mx-4"></div>
                                <a :href="'{{ $exportPdfUrl }}?from=' + fromDate + '&to=' + toDate"
                                   target="_blank"
                                   class="flex items-center gap-4 px-5 py-4 text-xs text-gray-300 hover:bg-red-500/10 hover:text-red-400 transition-all font-black uppercase tracking-widest group/item">
                                    <div class="p-2 bg-red-500/10 rounded-lg group-hover/item:bg-red-500/20 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                    </div>
                                    PDF (Reporte)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table UI Design -->
            <div class="bg-[#1e293b] rounded-2xl border border-gray-800 shadow-2xl overflow-hidden relative">
                <div class="p-6 border-b border-gray-800 flex justify-between items-center bg-gray-800/20">
                    <h3 class="text-lg font-black text-gray-200 uppercase tracking-tighter italic" x-text="activeTab === 'entregadas' ? 'Órdenes entregadas' : 'Archivo Eliminado'"></h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-separate border-spacing-0">
                        <thead class="bg-gray-800/80 text-gray-500 uppercase text-[10px] font-black tracking-widest border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-5 text-center w-16">N°</th>
                                <th class="px-6 py-5" x-text="activeTab === 'entregadas' ? 'FECHA ENTREGA' : 'FECHA ELIMINADA'"></th>
                                <th class="px-6 py-5 font-black">SERIE/IMEI</th>
                                <th class="px-6 py-5 text-indigo-400">MARCA</th>
                                <th class="px-6 py-5 text-indigo-400">MODELO</th>
                                <th class="px-6 py-5">CLIENTE</th>
                                <th class="px-6 py-5">CIERRE</th>
                                <th class="px-6 py-5 text-right pr-12">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            <!-- Delivered Tab -->
                            <template x-if="activeTab === 'entregadas'">
                                @forelse($deliveredOrders as $order)
                                <tr class="hover:bg-blue-500/5 transition-all group" 
                                    x-show="!search || (
                                        '{{ addslashes(strtolower((optional($order->client)->name ?? '') . ' ' . (optional($order->client)->surname ?? ''))) }}'.includes(search.toLowerCase()) || 
                                        '{{ $order->id }}'.includes(search)
                                    )">
                                    <td class="px-6 py-5 text-center font-black text-gray-500 group-hover:text-blue-400 transition">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></div>
                                            <span class="text-gray-400 font-medium">{{ $order->updated_at->format('d/m/Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-gray-400 tracking-wider font-mono text-xs">{{ optional($order->equipment)->serial_number ?? 'GENÉRICO' }}</td>
                                    <td class="px-6 py-5 font-black text-gray-200 uppercase text-xs">{{ optional(optional($order->equipment)->brand)->name ?? '—' }}</td>
                                    <td class="px-6 py-5 font-black text-gray-400 text-xs">{{ optional(optional($order->equipment)->deviceModel)->name ?? '—' }}</td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col">
                                            <span class="text-gray-200 font-bold text-xs uppercase">{{ optional($order->client)->name }} {{ optional($order->client)->surname }}</span>
                                            <span class="text-[10px] text-gray-500">{{ optional($order->client)->phone ?? 'Sin teléfono' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="px-2.5 py-1 bg-gray-700/40 text-gray-400 rounded-md text-[9px] font-black uppercase tracking-tighter border border-gray-600/30">
                                            {{ $order->area }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right pr-6">
                                        <div class="flex items-center justify-end gap-2 pr-4">
                                            <button @click='viewOrder({
                                                id: {{ $order->id }},
                                                client: "{{ addslashes((optional($order->client)->name ?? '') . ' ' . (optional($order->client)->surname ?? '')) }}",
                                                phone: "{{ optional($order->client)->phone ?? 'Sin teléfono' }}",
                                                model: "{{ addslashes((optional(optional($order->equipment)->brand)->name ?? '') . ' ' . (optional(optional($order->equipment)->deviceModel)->name ?? '')) }}",
                                                responsible: "{{ addslashes($order->responsible ?? '—') }}",
                                                price: {{ (float)$order->budget }},
                                                priority: "{{ $order->priority }}",
                                                status: "{{ $order->status }}",
                                                description: "{{ addslashes($order->general_description ?? '') }}"
                                            })' class="p-2 bg-gray-800/50 text-gray-500 rounded-lg hover:text-white hover:bg-blue-600 transition-all shadow-sm group/btn" title="Ver Detalles">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </button>
                                            <button @click='showHandshake({ id: {{ $order->id }} })' class="p-2 bg-gray-800/50 text-gray-500 rounded-lg hover:text-white hover:bg-amber-600 transition-all shadow-sm group/btn" title="Historial">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 013 0m-6 3V11m0 3.5V12" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center gap-3 opacity-20">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                            <span class="text-gray-400 italic text-sm font-medium">No se encontraron órdenes entregadas</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </template>

                            <!-- Deleted Tab -->
                            <template x-if="activeTab === 'eliminadas'">
                                @forelse($deletedOrders as $order)
                                <tr class="hover:bg-red-500/5 transition-all group bg-red-950/5" 
                                    x-show="!search || (
                                        '{{ addslashes(strtolower((optional($order->client)->name ?? '') . ' ' . (optional($order->client)->surname ?? ''))) }}'.includes(search.toLowerCase()) || 
                                        '{{ $order->id }}'.includes(search)
                                    )">
                                    <td class="px-6 py-5 text-center font-black text-gray-500 group-hover:text-red-400 transition">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <div class="w-1.5 h-1.5 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]"></div>
                                            <span class="text-gray-400 font-medium">{{ $order->deleted_at->format('d/m/Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-gray-600 tracking-wider font-mono text-xs italic">ARCHIVO ELIMINADO</td>
                                    <td class="px-6 py-5 font-black text-gray-500 line-through decoration-red-500/30 uppercase text-xs">{{ optional(optional($order->equipment)->brand)->name ?? '—' }}</td>
                                    <td class="px-6 py-5 font-black text-gray-500 line-through decoration-red-500/30 text-xs">{{ optional(optional($order->equipment)->deviceModel)->name ?? '—' }}</td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col opacity-50">
                                            <span class="text-gray-400 font-bold text-xs uppercase">{{ optional($order->client)->name }} {{ optional($order->client)->surname }}</span>
                                            <span class="text-[10px] text-gray-600">{{ optional($order->client)->phone ?? '—' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="px-2.5 py-1 bg-red-900/10 text-red-400/60 rounded-md text-[9px] font-black uppercase tracking-tighter border border-red-900/20">
                                            Eliminada
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right pr-6">
                                        <div class="flex items-center justify-end pr-4 text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-30" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 01-2 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" /></svg>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center gap-3 opacity-20">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            <span class="text-gray-400 italic text-sm font-medium">No hay registros eliminados</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ============ MODAL: Ver Detalle ============ -->
        <div x-show="showViewModal" x-cloak class="fixed inset-0 z-[120] overflow-y-auto" style="display:none;">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showViewModal = false"></div>
            <div class="flex min-h-full items-center justify-center p-4 text-center">
                <div class="relative w-full max-w-lg z-10 text-left"
                        style="background:#2d3748;border-radius:24px;border:1px solid #4a5568;box-shadow:0 30px 60px rgba(0,0,0,0.8);"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-90"
                        x-transition:enter-end="opacity-100 transform scale-100">

                    <!-- Header -->
                    <div style="padding:24px 24px 16px 24px;display:flex;align-items:center;justify-content:space-between;">
                        <div style="display:flex;align-items:center;gap:16px;">
                            <div style="width:44px;height:44px;border-radius:12px;background:#3b82f6;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(59,130,246,0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:24px;height:24px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <h3 style="font-size:24px;font-weight:800;color:white;margin:0;letter-spacing:-0.5px;">
                                Orden <span style="color:#facc15;" x-text="'#' + String(viewingOrder.id || 0).padStart(4, '0')"></span>
                            </h3>
                        </div>
                        <button type="button" @click="showViewModal = false" style="width:36px;height:36px;border-radius:10px;background:#4a5568;display:flex;align-items:center;justify-content:center;color:#cbd5e0;border:none;cursor:pointer;transition:all 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div style="height:1px;background:rgba(255,255,255,0.05);margin:0 24px;"></div>

                    <!-- Content Grid -->
                    <div style="padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Cliente</label>
                            <p style="color:white;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.client"></p>
                        </div>
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Teléfono</label>
                            <p style="color:#facc15;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.phone"></p>
                        </div>
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Modelo</label>
                            <p style="color:white;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.model"></p>
                        </div>
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Responsable</label>
                            <p style="color:white;font-weight:700;font-size:16px;margin:0;" x-text="viewingOrder.responsible || '—'"></p>
                        </div>
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Precio</label>
                            <p style="color:#facc15;font-weight:800;font-size:20px;margin:0;" x-text="'$' + (viewingOrder.price || 0).toFixed(2)"></p>
                        </div>
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Prioridad</label>
                            <p style="color:white;font-weight:700;font-size:16px;margin:0;text-transform:capitalize;" x-text="viewingOrder.priority"></p>
                        </div>
                        <div>
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Estado</label>
                            <div>
                                <span style="display:inline-block;padding:4px 14px;border-radius:12px;background:rgba(59,130,246,0.3);color:#93c5fd;font-weight:700;font-size:12px;border:1px solid rgba(59,130,246,0.5);text-transform:capitalize;" x-text="viewingOrder.status"></span>
                            </div>
                        </div>
                        <div style="grid-column:span 2;">
                            <label style="font-size:11px;color:#a0aec0;text-transform:uppercase;font-weight:800;letter-spacing:1px;display:block;margin-bottom:6px;">Descripción</label>
                            <p style="color:#cbd5e0;font-size:15px;line-height:1.6;font-weight:500;margin:0;" x-text="viewingOrder.description || '—'"></p>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div style="padding:24px;display:flex;justify-content:flex-end;">
                        <button @click="showViewModal = false" 
                                style="padding:12px 32px;background:#4a5568;color:white;border-radius:12px;font-size:15px;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.2);transition:all 0.2s;display:flex;align-items:center;justify-content:center;">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============ MODAL: Finalización con Éxito ============ -->
        <div x-show="showDeliverySuccessModal" x-cloak class="fixed inset-0 z-[130] overflow-y-auto" style="display:none;">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="showDeliverySuccessModal = false; deliveryOrder = null"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-2xl z-[131] p-0"
                        style="background:#2d3748;border-radius:24px;border:1px solid #4a5568;box-shadow:0 25px 50px -12px rgba(0,0,0,0.6);"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100">
                    
                    <!-- Top Handshake Section -->
                    <div class="p-8 text-center border-b border-gray-700">
                        <div class="flex justify-center mb-6">
                            <div class="bg-green-500/10 p-4 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11 17 2 2c.7.7 1.3 1 2 1a2 2 0 0 0 2-2c0-.7-.3-1.3-1-2l-2-2ZM13 17l-5-5M15 19l2 2M11 21l-2-2M15 13l-2-2M15 7l2 2c.7.7 1 1.3 1 2a2 2 0 0 1-2 2c-.7 0-1.3-.3-2-1l-2-2ZM3 11l2-2c.7-.7 1.3-1 2-1a2 2 0 0 1 2 2c0 .7-.3 1.3-1 2l-2 2ZM7 7l2-2M11 3l2 2M3 15h2M11 11l-2-2M19 13h2" />
                                </svg>
                            </div>
                        </div>
                        
                        <h3 class="text-2xl font-black text-white uppercase tracking-wider mb-8">
                            FINALIZACIÓN DE LA ORDEN N° <span x-text="deliveryOrder?.id"></span>
                        </h3>

                        <div class="flex flex-col gap-4 items-center">
                            <button @click="window.open('/ordenes/' + deliveryOrder.id + '/print-withdrawal', '_blank')" 
                                    class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-3 rounded-xl font-bold flex items-center gap-3 transition-all border border-gray-600 w-full max-w-xs justify-center shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                Comprobante de retiro
                            </button>
                            
                            <button @click="window.open('/ordenes/' + deliveryOrder.id + '/print-invoice', '_blank')" 
                                    class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-3 rounded-xl font-bold flex items-center gap-3 transition-all border border-gray-600 w-full max-w-xs justify-center shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Factura
                            </button>
                        </div>
                    </div>

                    <!-- Bottom Preventive Section -->
                    <div class="p-6">
                        <div class="bg-gray-800/50 rounded-2xl border border-gray-700 p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-500/10 p-2 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <span class="text-white font-bold text-lg">Preventivos</span>
                                </div>
                                <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-bold flex items-center gap-2 transition-all shadow-lg active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Crear
                                </button>
                            </div>
                            <div class="py-4 text-center">
                                <p class="text-gray-500 text-sm italic">Ningún dato disponible</p>
                            </div>
                            
                            <div class="mt-4 flex justify-end">
                                <button @click="showDeliverySuccessModal = false; deliveryOrder = null" 
                                        class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-xl text-sm font-bold transition-all border border-gray-600">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    {{ __('Actividad del cliente') }}
                </h2>
                <div class="text-sm text-gray-400 mt-1 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-0.5">›</span>
                    <span>Taller</span>
                    <span class="mx-0.5">›</span>
                    <a href="{{ route('clients.index') }}" class="hover:text-yellow-500">Clientes</a>
                    <span class="mx-0.5">›</span>
                    <span class="text-yellow-500">Actividad</span>
                </div>
            </div>
            <div class="flex gap-1.5">
                {{-- Volver --}}
                <a href="{{ route('clients.index') }}"
                   class="p-2 rounded-lg bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white hover:border-gray-500 transition"
                   title="Volver a Clientes">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                {{-- Imprimir --}}
                <button id="btn-print" onclick="printClientReport()"
                        class="p-2 rounded-lg bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white hover:border-gray-500 transition"
                        title="Imprimir">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </button>
                {{-- Descargar --}}
                <button onclick="exportClientToExcel()" class="p-2 rounded-lg bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white hover:border-gray-500 transition" title="Descargar Excel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </button>
                {{-- Ayuda --}}
                <button class="p-2 rounded-lg bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white hover:border-gray-500 transition" title="Ayuda">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="clientActivityData()">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Client Summary Card -->
            <div class="bg-[#1e2329] rounded-xl border border-gray-700/50 p-5 shadow-xl flex gap-5 items-start">

                <!-- Photo -->
                <div class="w-20 h-20 bg-[#2a3038] rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0 border border-gray-700">
                    @if($client->photo)
                        <img src="{{ asset('storage/' . $client->photo) }}" class="w-full h-full object-cover">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1 flex flex-col justify-center">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="px-2 py-0.5 bg-gray-700/80 text-gray-300 text-[10px] font-bold uppercase rounded border border-gray-600/50 tracking-wider">{{ $client->type }}</span>
                        <span class="text-gray-500 text-xs font-mono">{{ $client->curp ?: $client->id }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 uppercase tracking-wide">{{ $client->name }} {{ $client->surname }}</h3>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 text-gray-400 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <span>{{ $client->email ?: 'Sin correo' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-400 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            <span>{{ $client->phone ?: 'Sin teléfono' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons — esquina superior derecha de la tarjeta -->
                <div class="flex gap-1.5 flex-shrink-0 self-start">
                    <button @click="activeModal = 'contact'" class="p-2 rounded-lg bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white transition" title="Ficha de contacto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" /></svg>
                    </button>
                    <button @click="openEditModal()" class="p-2 rounded-lg bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white transition" title="Editar cliente">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                    </button>
                </div>
            </div>

            <!-- Tabbed Content -->
            <div class="bg-[#1e2329] rounded-2xl border border-gray-700/50 overflow-hidden shadow-xl">
                <!-- Tab Header -->
                <div class="flex border-b border-gray-700/50">
                    <button @click="activeTab = 'ordenes'" 
                            :class="activeTab === 'ordenes' ? 'text-white border-b-2 border-yellow-500 bg-white/5' : 'text-gray-400 hover:text-gray-200'"
                            class="px-8 py-4 text-sm font-bold transition">
                        Órdenes
                    </button>
                    <button @click="activeTab = 'equipos'" 
                            :class="activeTab === 'equipos' ? 'text-white border-b-2 border-yellow-500 bg-white/5' : 'text-gray-400 hover:text-gray-200'"
                            class="px-8 py-4 text-sm font-bold transition">
                        Equipos
                    </button>
                </div>

                <!-- Tab Panels -->
                <div class="p-6">
                    
                    <!-- Search & Actions -->
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="text-xl font-bold text-white">Listado</h4>
                        <div class="flex gap-2">
                            <div class="relative z-0">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </span>
                                <input type="text" x-model="search" placeholder="Buscar [ENTER]" class="bg-[#2a3038] border-gray-700 text-gray-300 text-xs rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-64 pl-10 p-2 outline-none">
                            </div>
                            <button @click="window.location.reload()" class="p-2 bg-[#2a3038] border border-gray-700 text-gray-400 hover:text-white rounded-lg transition" title="Actualizar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Panel: Órdenes -->
                    <div x-show="activeTab === 'ordenes'" x-cloak>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-bold text-gray-500 uppercase tracking-wider border-b border-gray-700/30">
                                        <th class="px-4 py-3 text-center">N°</th>
                                        <th class="px-4 py-3">INGRESO</th>
                                        <th class="px-4 py-3">SUCURSAL</th>
                                        <th class="px-4 py-3">N° SERIE</th>
                                        <th class="px-4 py-3">EQUIPO</th>
                                        <th class="px-4 py-3 text-center">ENTREGA</th>
                                        <th class="px-4 py-3">ESTADO</th>
                                        <th class="px-4 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-gray-300 divide-y divide-gray-700/30">
                                    @foreach($client->workOrders as $order)
                                        <tr class="hover:bg-white/5 transition group">
                                            <td class="px-4 py-4 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31-.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <span class="font-bold text-gray-400">{{ $order->id }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">{{ $order->created_at->format('d/m/Y') }}</td>
                                            <td class="px-4 py-4 text-xs">{{ $order->branch->name ?? '—' }}</td>
                                            <td class="px-4 py-4 font-mono text-xs uppercase">{{ $order->equipment->serial_number ?: 'GENÉRICO' }}</td>
                                            <td class="px-4 py-4">
                                                <span class="font-semibold text-gray-200">{{ $order->equipment->brand->name ?? '—' }} {{ $order->equipment->deviceModel->name ?? '—' }}</span>
                                            </td>
                                            <td class="px-4 py-4 text-center">—</td>
                                            <td class="px-4 py-4">
                                                <span class="px-3 py-1 bg-gray-800 text-gray-400 text-[11px] font-bold rounded-full border border-gray-700 uppercase">{{ $order->status }}</span>
                                            </td>
                                            <td class="px-4 py-4 text-right">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button @click='openOrderModal(@json($order))' class="p-1.5 bg-gray-800 text-gray-400 hover:text-white rounded-lg border border-gray-700 transition">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                    </button>
                                                    <a href="{{ route('work_orders.index') }}?search={{ $order->id }}" class="px-3 py-1 bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-bold rounded-lg shadow-lg flex items-center gap-1.5 transition">
                                                        Orden
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if($client->workOrders->isEmpty())
                                        <tr>
                                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                                No hay órdenes registradas para este cliente.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Panel: Equipos -->
                    <div x-show="activeTab === 'equipos'" x-cloak>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-bold text-gray-500 uppercase tracking-wider border-b border-gray-700/30">
                                        <th class="px-4 py-3">TIPO</th>
                                        <th class="px-4 py-3">MARCA</th>
                                        <th class="px-4 py-3">MODELO</th>
                                        <th class="px-4 py-3">SERIE/IMEI</th>
                                        <th class="px-4 py-3">OBSERVACIONES</th>
                                        <th class="px-4 py-3 text-right">HISTORIAL</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-gray-300 divide-y divide-gray-700/30">
                                    @foreach($client->equipment as $equip)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="px-4 py-4">
                                                <span class="px-2 py-0.5 bg-gray-800 text-gray-400 text-[10px] font-bold uppercase rounded-full border border-gray-700">{{ $equip->deviceType->name ?? '—' }}</span>
                                            </td>
                                            <td class="px-4 py-4 font-semibold text-gray-200">{{ $equip->brand->name ?? '—' }}</td>
                                            <td class="px-4 py-4 text-gray-300">{{ $equip->deviceModel->name ?? '—' }}</td>
                                            <td class="px-4 py-4 font-mono text-xs uppercase">{{ $equip->serial_number ?: 'GENÉRICO' }}</td>
                                            <td class="px-4 py-4 text-xs text-gray-500 truncate max-w-[200px]">{{ $equip->observations ?: 'Sin observaciones' }}</td>
                                            <td class="px-4 py-4 text-right">
                                                <button type="button" @click="loadHistory({{ $equip->id }})"
                                                        class="p-1.5 bg-gray-800 text-gray-400 hover:text-white hover:bg-blue-600 rounded-lg transition-all shadow-sm group" 
                                                        title="Ver Historial">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if($client->equipment->isEmpty())
                                        <tr>
                                            <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                                                No hay equipos registrados para este cliente.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        <!-- ============ MODALS (Moved to end for stacking safety) ============ -->

        <!-- MODAL: Ficha de Contacto -->
        <div x-show="activeModal === 'contact'" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);" @click="activeModal = null"></div>
            <div x-show="activeModal === 'contact'"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                class="relative w-[95%] max-w-[520px] bg-[#1e2329] border border-gray-700/50 rounded-2xl shadow-2xl overflow-hidden z-20 p-5">
                @include('service_center.clients.partials.contact_modal_content')
            </div>
        </div>

        <!-- MODAL: Ver Detalle de Orden -->
        <div x-show="activeModal === 'order'" x-cloak class="fixed inset-0 z-[999] overflow-y-auto">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="activeModal = null"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-4xl z-20 text-left flex flex-col h-auto max-h-[90vh]"
                     style="background:#2d333b;border-radius:16px;border:1px solid #444c56;box-shadow:0 30px 60px rgba(0,0,0,0.8);"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform scale-90"
                     x-transition:enter-end="opacity-100 transform scale-100">
                    @include('service_center.clients.partials.order_modal_content')
                </div>
            </div>
        </div>

        <!-- MODAL: EDITAR CONTACTO -->
        <div x-show="activeModal === 'edit'" x-cloak class="fixed inset-0 z-[999] overflow-y-auto">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);backdrop-filter:blur(4px);" @click="activeModal = null"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                 <div x-show="activeModal === 'edit'"
                      x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                      x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                      class="relative w-full max-w-3xl bg-[#1e2329] border border-gray-700/50 rounded-2xl shadow-2xl overflow-hidden z-20"
                      style="background-color: #1e2329 !important; opacity: 1 !important;">
                     @include('service_center.clients.partials.edit_modal_content')
                 </div>
            </div>
        </div>

        <!-- MODAL: Historial de Equipo -->
        <div x-show="activeModal === 'history'" x-cloak class="fixed inset-0 z-[999] overflow-y-auto">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="activeModal = null"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-5xl z-20"
                     style="background:#1e293b;border-radius:24px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100">
                    @include('service_center.clients.partials.history_modal_content')
                </div>
            </div>
        </div>

    </div>{{-- cierre div x-data --}}

    {{-- =========== ÁREA DE IMPRESIÓN =========== --}}

    <div id="print-area" style="display:none;">
        <div class="print-header">
            <img src="{{ asset('images/LOGO3.png') }}" class="print-logo" alt="Logo">
            <div class="print-client-info">
                <div class="print-client-label">DATOS DEL CLIENTE</div>
                <div class="print-client-name">{{ strtoupper($client->name . ' ' . $client->surname) }} - {{ $client->curp ?: 'ID:' . $client->id }}</div>
                <div class="print-client-date">Fecha Impresión: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        {{-- Tabla de órdenes --}}
        <table class="print-table">
            <thead>
                <tr><th colspan="9" class="print-table-title">Órdenes del cliente</th></tr>
                <tr class="print-table-head">
                    <th>Orden N°</th>
                    <th>Ingreso</th>
                    <th>Sucursal</th>
                    <th>N° Serie</th>
                    <th>Equipo</th>
                    <th>Egreso</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Condición</th>
                </tr>
            </thead>
            <tbody>
                @forelse($client->workOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>{{ $order->branch->name ?? '—' }}</td>
                    <td class="print-blue">{{ strtoupper($order->equipment->serial_number ?: 'CELULAR') }}</td>
                    <td>{{ ($order->equipment->brand->name ?? '') . ' ' . ($order->equipment->deviceModel->name ?? '') }}</td>
                    <td>{{ $order->delivered_at ? \Carbon\Carbon::parse($order->delivered_at)->format('d/m/Y') : '—' }}</td>
                    <td>{{ $order->job ?: ($order->diagnostic ?: '—') }}</td>
                    <td>{{ $order->status }}</td>
                    <td>Activa</td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:8px;">Sin órdenes registradas.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="height:16px;"></div>

        {{-- Tabla de equipos --}}
        <table class="print-table">
            <thead>
                <tr><th colspan="4" class="print-table-title">Equipos del Cliente</th></tr>
                <tr class="print-table-head">
                    <th>N° Serie</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Órdenes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($client->equipment as $equip)
                @php $equipOrderCount = $client->workOrders->where('equipment_id', $equip->id)->count(); @endphp
                <tr>
                    <td class="print-blue">{{ strtoupper($equip->serial_number ?: 'CELULAR') }}</td>
                    <td>{{ $equip->brand->name ?? '—' }}</td>
                    <td>{{ $equip->deviceModel->name ?? '—' }}</td>
                    <td class="print-orange">{{ $equipOrderCount }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;padding:8px;">Sin equipos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <style>
        [x-cloak] { display: none !important; }
        @media print {
            body > * { display: none !important; }
            #print-area { display: block !important; }
            #print-area * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
        #print-area {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #111;
            padding: 20px 30px;
            background: #fff;
        }
        .print-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 12px;
        }
        .print-logo { height: 70px; }
        .print-client-info { text-align: right; }
        .print-client-label { font-weight: bold; font-size: 13px; margin-bottom: 3px; }
        .print-client-name { font-size: 11px; color: #333; margin-bottom: 2px; }
        .print-client-date { font-size: 10px; color: #666; }
        .print-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 10.5px; }
        .print-table-title { background: #e8e8e8; font-weight: bold; text-align: center; padding: 5px; border: 1px solid #bbb; font-size: 12px; }
        .print-table-head th { background: #f2f2f2; font-weight: bold; padding: 4px 6px; border: 1px solid #bbb; text-align: left; font-size: 10px; }
        .print-table td { padding: 4px 6px; border: 1px solid #ddd; vertical-align: middle; }
        .print-table tr:nth-child(even) td { background: #fafafa; }
        .print-blue { color: #1a56db; }
        .print-orange { color: #d97706; font-weight: bold; }
    </style>

    <script>
        function printClientReport() {
            const printContent = document.getElementById('print-area').innerHTML;
            const printStyles = document.querySelector('style').innerHTML;
            const win = window.open('', '_blank', 'width=900,height=700');
            win.document.write(`
                <!DOCTYPE html>
                <html lang="es">
                <head>
                    <meta charset="UTF-8">
                    <title>Cliente - Reporte</title>
                    <style>
                        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; padding: 20px 30px; background: #fff; margin: 0; }
                        .print-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; border-bottom: 1px solid #ccc; padding-bottom: 12px; }
                        .print-logo { height: 70px; }
                        .print-client-info { text-align: right; }
                        .print-client-label { font-weight: bold; font-size: 13px; margin-bottom: 3px; }
                        .print-client-name { font-size: 11px; color: #333; margin-bottom: 2px; }
                        .print-client-date { font-size: 10px; color: #666; }
                        .print-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 10.5px; }
                        .print-table-title { background: #e8e8e8; font-weight: bold; text-align: center; padding: 5px; border: 1px solid #bbb; font-size: 12px; }
                        .print-table-head th { background: #f2f2f2; font-weight: bold; padding: 4px 6px; border: 1px solid #bbb; text-align: left; font-size: 10px; }
                        .print-table td { padding: 4px 6px; border: 1px solid #ddd; vertical-align: middle; }
                        .print-table tr:nth-child(even) td { background: #fafafa; }
                        .print-blue { color: #1a56db; }
                        .print-orange { color: #d97706; font-weight: bold; }
                        @media print { body { padding: 10px; } }
                    </style>
                </head>
                <body>${printContent}</body>
                </html>
            `);
            win.document.close();
            win.focus();
            setTimeout(() => { win.print(); win.close(); }, 400);
        }

        const CLIENT_DATA = @json($client);

        function exportClientToExcel() {
            let csvContent = "";
            // BOM para Excel (UTF-8)
            csvContent += "\ufeff";
            
            // Header info
            csvContent += "REPORTE DE ACTIVIDAD DEL CLIENTE\n";
            csvContent += "Cliente:," + CLIENT_DATA.name + " " + (CLIENT_DATA.surname || "") + "\n";
            csvContent += "ID/CURP:," + (CLIENT_DATA.curp || CLIENT_DATA.id) + "\n";
            csvContent += "Fecha Reporte:," + new Date().toLocaleDateString() + " " + new Date().toLocaleTimeString() + "\n\n";

            // Scrape tables from print-area
            const printArea = document.getElementById('print-area');
            const tables = printArea.querySelectorAll('table');
            
            tables.forEach((table, index) => {
                const rows = table.querySelectorAll('tr');
                rows.forEach(row => {
                    const cols = row.querySelectorAll('th, td');
                    const rowData = Array.from(cols).map(col => {
                        let text = col.innerText.trim().replace(/\n/g, " ").replace(/"/g, '""');
                        return '"' + text + '"';
                    }).join(",");
                    csvContent += rowData + "\n";
                });
                csvContent += "\n"; // Space between tables
            });

            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);
            link.setAttribute("href", url);
            link.setAttribute("download", "actividad_" + CLIENT_DATA.name.toLowerCase().replace(/\s+/g, '_') + ".csv");
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('clientActivityData', () => ({
                activeTab: 'ordenes',
                search: '',
                activeModal: null, // null, 'contact', 'order', 'edit', 'history'
                editEquipmentMode: false,
                savingEquipment: false,
                brands: [],
                deviceModels: [],
                deviceTypes: [],
                equipmentForm: { id: '', brand_id: '', device_model_id: '', device_type_id: '', serial_number: '', observations: '' },
                selectedOrder: null,
                selectedClient: CLIENT_DATA,
                isHistoryLoading: false,
                selectedHistory: null,

                init() {
                    console.log('Alpine Init: clientActivityData CARGADO');
                    window.activityApp = this; 
                    window.addEventListener('open-history', (e) => {
                        this.loadHistory(e.detail.id);
                    });
                    this.fetchEquipmentOptions();
                },

                async fetchEquipmentOptions() {
                    try {
                        const [b, t, m] = await Promise.all([
                            fetch('/api/brands').then(r => r.json()),
                            fetch('/api/device-types').then(r => r.json()),
                            fetch('/api/device-models').then(r => r.json()),
                        ]);
                        this.brands = b;
                        this.deviceTypes = t;
                        this.deviceModels = m;
                    } catch (e) { console.error('Error fetching options', e); }
                },

                openEquipmentEdit() {
                    this.equipmentForm.id = this.selectedHistory.equipment.id;
                    this.equipmentForm.brand_id = this.selectedHistory.equipment.brand_id;
                    this.equipmentForm.device_model_id = this.selectedHistory.equipment.device_model_id;
                    this.equipmentForm.device_type_id = this.selectedHistory.equipment.device_type_id;
                    this.equipmentForm.serial_number = this.selectedHistory.equipment.serial_number;
                    this.equipmentForm.observations = this.selectedHistory.equipment.observations;
                    this.editEquipmentMode = true;
                },

                async saveEquipment() {
                    this.savingEquipment = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                        const res = await fetch(`/equipos/${this.equipmentForm.id}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                            body: JSON.stringify(this.equipmentForm),
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.editEquipmentMode = false;
                            window.location.reload(); 
                        } else {
                            alert(data.message || 'Error al guardar');
                        }
                    } catch (e) {
                         alert('Error de conexión');
                    } finally {
                        this.savingEquipment = false;
                    }
                },
                
                printEquipment() {
                    const eq = this.selectedHistory.equipment;
                    const b_name = eq.brand ? eq.brand.name : '—';
                    const m_name = eq.deviceModel ? eq.deviceModel.name : (eq.device_model ? eq.device_model.name : '—');
                    const t_name = eq.deviceType ? eq.deviceType.name : (eq.device_type ? eq.device_type.name : '—');
                    let trs = '';
                    if (this.selectedHistory.workOrders.length > 0) {
                        this.selectedHistory.workOrders.forEach((o, index) => {
                            trs += `<tr>
                                    <td style="padding:8px; border:1px solid #ccc;">${index + 1}</td>
                                    <td style="padding:8px; border:1px solid #ccc;">${o.id}</td>
                                    <td style="padding:8px; border:1px solid #ccc;">${new Date(o.created_at).toLocaleDateString()}</td>
                                    <td style="padding:8px; border:1px solid #ccc;">${o.client ? (o.client.curp || o.client.id) : '—'}</td>
                                    <td style="padding:8px; border:1px solid #ccc;">${o.client ? (o.client.name + ' ' + (o.client.surname || '')).trim() : '—'}</td>
                                    <td style="padding:8px; border:1px solid #ccc;">$ ${parseFloat(o.budget || 0).toFixed(2)}</td>
                                </tr>`;
                        });
                    } else {
                        trs = `<tr><td colspan="6" style="text-align:center; padding:8px; border:1px solid #ccc;">Sin órdenes registradas</td></tr>`;
                    }
                    
                    const printWindow = window.open('', '_blank', 'width=900,height=700');
                    if(printWindow) {
                        printWindow.document.write(`
                            <html><head><title>Historial Equipo ${eq.serial_number}</title>
                            <style>
                                body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; color: #111; }
                                table { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left; }
                                th { background: #f2f2f2; font-weight: bold; }
                                * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                            </style>
                            </head><body>
                            <h2 style="margin-bottom:5px;">Historial de Equipo</h2>
                            <hr style="margin-bottom:15px; border:0; border-top:1px solid #ccc;">
                            <p style="font-size:14px; line-height: 1.6;">
                            <strong>N° Serie / IMEI:</strong> ${eq.serial_number} <br>
                            <strong>Marca:</strong> ${b_name} <br>
                            <strong>Modelo:</strong> ${m_name} <br>
                            <strong>Tipo:</strong> ${t_name} <br>
                            <strong>Observaciones:</strong> ${eq.observations || 'Sin observaciones'}
                            </p>
                            <table>
                                <thead>
                                    <tr>
                                        <th style="padding:8px; border:1px solid #ccc;">#</th>
                                        <th style="padding:8px; border:1px solid #ccc;">N° Orden</th>
                                        <th style="padding:8px; border:1px solid #ccc;">Fecha</th>
                                        <th style="padding:8px; border:1px solid #ccc;">CURP / ID</th>
                                        <th style="padding:8px; border:1px solid #ccc;">Cliente</th>
                                        <th style="padding:8px; border:1px solid #ccc;">Presupuesto</th>
                                    </tr>
                                </thead>
                                <tbody>${trs}</tbody>
                            </table>
                            <br>
                            <p style="text-align:center;color:#777;font-size:10px;">Generado el ${new Date().toLocaleString()}</p>
                            </body></html>
                        `);
                        printWindow.document.close();
                        printWindow.focus();
                        setTimeout(() => { printWindow.print(); printWindow.close(); }, 500);
                    } else {
                        alert("Por favor, permita las ventanas emergentes (pop-ups) para imprimir.");
                    }
                },

                editSaving: false,
                editForm: {
                    type:         CLIENT_DATA.type || 'Persona',
                    name:         CLIENT_DATA.name || '',
                    surname:      CLIENT_DATA.surname || '',
                    curp:         CLIENT_DATA.curp || '',
                    address:      CLIENT_DATA.address || '',
                    notes:        CLIENT_DATA.notes || '',
                    email:        CLIENT_DATA.email || '',
                    phone:        CLIENT_DATA.phone || '',
                    showNewEmail: false,
                    showNewPhone: false,
                },

                openOrderModal(order) {
                    console.log('Abriendo modal de orden...', order.id);
                    this.selectedOrder = order;
                    this.activeModal = 'order';
                },

                async loadHistory(equipmentId) {
                    console.log('loadHistory ejecutándose con ID:', equipmentId);
                    this.activeModal = 'history';
                    this.isHistoryLoading = true;
                    this.selectedHistory = null;
                    
                    try {
                        const response = await fetch(`{{ url('/equipos') }}/${equipmentId}/history`);
                        if (!response.ok) throw new Error('Network status: ' + response.status);
                        
                        const data = await response.json();
                        if (data.success) {
                            this.selectedHistory = data;
                        } else {
                            alert(data.message || 'Error al cargar historial');
                            this.activeModal = null;
                        }
                    } catch (error) {
                        console.error('History Fetch Error:', error);
                        alert('Error de conexión al cargar historial');
                        this.activeModal = null;
                    } finally {
                        this.isHistoryLoading = false;
                    }
                },

                openEditModal() {
                    console.log('Abriendo modal de edición...');
                    this.editForm.type    = CLIENT_DATA.type || 'Persona';
                    this.editForm.name    = CLIENT_DATA.name || '';
                    this.editForm.surname = CLIENT_DATA.surname || '';
                    this.editForm.curp    = CLIENT_DATA.curp || '';
                    this.editForm.address = CLIENT_DATA.address || '';
                    this.editForm.notes   = CLIENT_DATA.notes || '';
                    this.editForm.email   = CLIENT_DATA.email || '';
                    this.editForm.phone   = CLIENT_DATA.phone || '';
                    this.editForm.showNewEmail = false;
                    this.editForm.showNewPhone = false;
                    this.activeModal = 'edit';
                },

                async saveClient() {
                    this.editSaving = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                        const res = await fetch('{{ route("clients.update", $client) }}', {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                            body: JSON.stringify(this.editForm),
                        });
                        const data = await res.json();
                        if (data.success) { 
                            window.location.reload(); 
                        } else { 
                            alert(data.message || 'Error al guardar.'); 
                        }
                    } catch(e) { 
                        console.error('Save Error:', e);
                        alert('Error de conexión.'); 
                    } finally { 
                        this.editSaving = false; 
                    }
                },

                exportClientToExcel() {
                    let csvContent = "\ufeffREPORTE DE ACTIVIDAD DEL CLIENTE\n";
                    csvContent += "Cliente:," + this.selectedClient.name + " " + (this.selectedClient.surname || "") + "\n\n";
                    const tables = document.getElementById('print-area').querySelectorAll('table');
                    tables.forEach(table => {
                        table.querySelectorAll('tr').forEach(row => {
                            csvContent += Array.from(row.querySelectorAll('th, td')).map(col => {
                                return '"' + col.innerText.trim().replace(/"/g, '""') + '"';
                            }).join(",") + "\n";
                        });
                        csvContent += "\n";
                    });
                    const blob = new Blob([csvContent], { type: 'text/csv' });
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(blob);
                    link.download = "actividad_" + this.selectedClient.name.toLowerCase() + ".csv";
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            }));
        });
    </script>
</x-app-layout>

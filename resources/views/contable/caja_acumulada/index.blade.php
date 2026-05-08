<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">Caja acumulada</h2>
            <div class="flex gap-3">
                <a href="{{ route('contable.caja_acumulada.sync') }}"
                    class="px-6 py-2 bg-gray-800 hover:bg-gray-700 text-gray-400 hover:text-white rounded-lg font-black text-[10px] uppercase tracking-widest transition-all border border-gray-700 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Sincronizar Historial
                </a>
                <button onclick="document.getElementById('trigger-modal-btn').click()"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-blue-900/40 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-4 bg-[#0a0f18] min-h-screen"
        x-data="{ openModal: false, totalVisible: false, movementType: 'ingreso' }">
        <!-- Botón oculto que Alpine sí puede ver -->
        <button id="trigger-modal-btn" @click="openModal = true" class="hidden"></button>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <!-- Breadcrumbs -->
            <nav class="flex text-gray-500 text-[10px] font-black uppercase tracking-widest mb-2"
                aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="#" class="hover:text-white inline-flex items-center">
                            <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                </path>
                            </svg>
                            Principal
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center"><svg class="w-4 h-4 text-gray-600" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg><span class="ml-1 md:ml-2">Contable</span></div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center"><svg class="w-4 h-4 text-gray-600" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg><span class="ml-1 md:ml-2 text-blue-400">Caja acumulada</span></div>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-wrap gap-4">
                <!-- Total Card -->
                <div
                    class="flex-1 min-w-[300px] bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-3xl p-6 flex flex-col justify-between relative overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Total en caja
                            acumulada</p>
                        <div class="flex gap-2">
                            <button @click="window.location.reload()"
                                class="p-1.5 bg-gray-800 rounded-lg text-gray-500 hover:text-white transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg></button>
                            <button @click="totalVisible = !totalVisible"
                                class="p-1.5 bg-gray-800 rounded-lg text-gray-500 hover:text-white transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg></button>
                        </div>
                    </div>
                    <h2 class="text-3xl font-black text-blue-500 tracking-tighter"
                        x-text="totalVisible ? '$' + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format({{ $total }}) : '$••••••••'">
                    </h2>
                </div>

                <!-- Filters Card -->
                <div
                    class="bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-3xl p-6 flex flex-wrap items-end gap-4">
                    <form method="GET" action="{{ route('contable.caja_acumulada.index') }}"
                        class="flex flex-wrap items-end gap-4">
                        <div class="relative">
                            <label
                                class="absolute -top-2 left-3 px-1 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10">Desde</label>
                            <input type="date" name="from" value="{{ $from }}"
                                class="bg-gray-800 border border-gray-700 rounded-xl text-xs font-bold text-white px-4 py-2.5 outline-none focus:border-blue-500 transition-all">
                        </div>
                        <div class="relative">
                            <label
                                class="absolute -top-2 left-3 px-1 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10">Hasta</label>
                            <input type="date" name="to" value="{{ $to }}"
                                class="bg-gray-800 border border-gray-700 rounded-xl text-xs font-bold text-white px-4 py-2.5 outline-none focus:border-blue-500 transition-all">
                        </div>
                        <button type="submit"
                            class="p-2.5 bg-gray-800 hover:bg-gray-700 text-gray-400 rounded-xl transition-all active:scale-95 border border-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div
                class="bg-gray-900/50 backdrop-blur-xl border border-gray-800 rounded-[2.5rem] shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-800 flex justify-between items-center bg-gray-900/20">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest">Lista de Movimientos</h3>
                    <div class="flex gap-2">
                        <div class="relative">
                            <input type="text" placeholder="Buscar [ENTER]"
                                class="bg-gray-800 border-none rounded-xl text-[10px] font-bold text-white px-10 py-2.5 w-48 focus:ring-2 focus:ring-blue-500/20 transition-all placeholder-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-3.5 w-3.5 text-gray-500 absolute left-4 top-1/2 -translate-y-1/2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <button class="p-2 bg-gray-800 rounded-xl text-gray-400 hover:text-white transition-all"><svg
                                xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg></button>
                        <button class="p-2 bg-gray-800 rounded-xl text-gray-400 hover:text-white transition-all"><svg
                                xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg></button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800/30">
                                <th class="px-8 py-4 text-[9px] font-black text-gray-500 uppercase tracking-widest">
                                    Fecha</th>
                                <th class="px-8 py-4 text-[9px] font-black text-gray-500 uppercase tracking-widest">
                                    Usuario</th>
                                <th class="px-8 py-4 text-[9px] font-black text-gray-500 uppercase tracking-widest">
                                    Descripción</th>
                                <th
                                    class="px-8 py-4 text-right text-[9px] font-black text-gray-500 uppercase tracking-widest">
                                    Monto ($)</th>
                                <th
                                    class="px-8 py-4 text-right text-[9px] font-black text-gray-500 uppercase tracking-widest">
                                    Acumulado ($)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($movements as $mov)
                                <tr class="hover:bg-gray-800/40 transition-all">
                                    <td class="px-8 py-4 flex items-center gap-3">
                                        <div class="p-1.5 bg-gray-800 rounded-lg text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <span class="text-xs font-bold text-gray-300">{{ $mov->date->format('d/m/Y H:i') }}
                                            hs</span>
                                    </td>
                                    <td class="px-8 py-4 text-xs font-bold text-gray-400 uppercase">{{ $mov->user->name }}
                                        {{ $mov->user->surname }}</td>
                                    <td class="px-8 py-4 text-xs font-medium text-gray-300">{{ $mov->description }}</td>
                                    <td
                                        class="px-8 py-4 text-right text-xs font-black {{ $mov->amount >= 0 ? 'text-white' : 'text-gray-500' }}">
                                        $ {{ number_format($mov->amount, 2) }}
                                    </td>
                                    <td class="px-8 py-4 text-right text-xs font-black text-blue-400/70">
                                        $ {{ number_format($mov->cumulative_amount, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-4 border-t border-gray-800 bg-gray-900/20">
                    {{ $movements->links() }}
                </div>
            </div>
        </div>

        <!-- Modal: Creando Movimiento -->
        <div x-show="openModal"
            class="fixed inset-0 bg-black/90 backdrop-blur-md flex items-center justify-center z-[100]" x-cloak
            x-transition>
            <div @click.away="openModal = false"
                class="bg-gray-900 border border-gray-800 rounded-[1.5rem] shadow-2xl p-6 w-full max-w-md transform transition-all relative">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-black text-white uppercase tracking-tighter">Nuevo Movimiento</h3>
                        <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mt-0.5">Caja Acumulada
                        </p>
                    </div>
                    <button @click="openModal = false"
                        class="p-1.5 bg-gray-800/50 hover:bg-gray-800 text-gray-400 hover:text-white rounded-full transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('contable.caja_acumulada.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" :value="movementType">

                    <div class="space-y-6">
                        <!-- Tipo de Movimiento -->
                        <div>
                            <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-3">Tipo de
                                operación</p>
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" @click="movementType = 'ingreso'"
                                    :class="movementType === 'ingreso' ? 'bg-green-600/20 text-green-400 border-green-600/50 ring-2 ring-green-600/10' : 'bg-gray-800/30 text-gray-500 border-gray-700 opacity-60 hover:opacity-100'"
                                    class="py-3 rounded-xl border-2 font-black text-[10px] uppercase tracking-widest flex flex-col items-center gap-1.5 transition-all">
                                    <div :class="movementType === 'ingreso' ? 'bg-green-600 text-white' : 'bg-gray-700 text-gray-400'"
                                        class="p-1.5 rounded-lg transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>
                                    Ingreso
                                </button>
                                <button type="button" @click="movementType = 'egreso'"
                                    :class="movementType === 'egreso' ? 'bg-red-500/20 text-red-400 border-red-500/50 ring-2 ring-red-500/10' : 'bg-gray-800/30 text-gray-500 border-gray-700 opacity-60 hover:opacity-100'"
                                    class="py-3 rounded-xl border-2 font-black text-[10px] uppercase tracking-widest flex flex-col items-center gap-1.5 transition-all">
                                    <div :class="movementType === 'egreso' ? 'bg-red-500 text-white' : 'bg-gray-700 text-gray-400'"
                                        class="p-1.5 rounded-lg transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                        </svg>
                                    </div>
                                    Egreso
                                </button>
                            </div>
                        </div>

                        <!-- Inputs -->
                        <div class="space-y-5">
                            <div class="relative group">
                                <label
                                    class="absolute -top-1.5 left-4 px-2 bg-gray-900 text-[9px] font-black text-gray-500 group-focus-within:text-blue-600 uppercase tracking-widest z-10 transition-all">Descripción
                                    del movimiento</label>
                                <input type="text" name="description" required
                                    class="w-full bg-gray-800 border-none focus:ring-2 focus:ring-blue-600 rounded-xl text-[10px] font-bold text-white px-4 py-3 outline-none transition-all placeholder-gray-500"
                                    placeholder="Ej: Ajuste de saldo...">
                            </div>

                            <div class="relative group">
                                <label
                                    class="absolute -top-1.5 left-4 px-2 bg-gray-900 text-[9px] font-black text-gray-500 group-focus-within:text-blue-600 uppercase tracking-widest z-10 transition-all">Monto
                                    total ($)</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-black text-[10px] group-focus-within:text-blue-600 transition-colors">$</span>
                                    <input type="number" step="0.01" name="amount" required
                                        class="w-full bg-gray-800 border-none focus:ring-2 focus:ring-blue-600 rounded-xl text-[10px] font-bold text-white pl-8 pr-4 py-3 outline-none transition-all placeholder-gray-500"
                                        placeholder="0.00">
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-3 pt-2">
                            <button type="button" @click="openModal = false"
                                class="flex-1 py-3 bg-gray-800/50 hover:bg-gray-800 text-gray-400 font-black text-[10px] uppercase tracking-widest rounded-xl transition-all active:scale-95 border border-gray-700">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="flex-[1.5] py-3 bg-blue-600 hover:bg-blue-500 text-white font-black text-[10px] uppercase tracking-widest rounded-xl transition-all active:scale-95 shadow-lg shadow-blue-900/40 flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                Guardar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">WhatsApp / SMS</h2>
            <div class="text-sm text-gray-400 mt-1">
                <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                <span class="mx-1">›</span><span>Configuración</span>
                <span class="mx-1">›</span><span class="text-yellow-500">WhatsApp / SMS</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ tab: 'whatsapp' }">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <!-- Tabs -->
            <div class="border-b border-black flex gap-0">
                <button @click="tab='whatsapp'" :class="tab==='whatsapp' ? 'border-b-2 border-blue-500 text-blue-400' : 'text-gray-400 hover:text-gray-200'" class="px-5 py-3 text-sm font-medium focus:outline-none flex items-center gap-2">
                    WhatsApp
                    <span class="px-1.5 py-0.5 text-xs font-bold text-white bg-red-600 rounded">Beta</span>
                </button>
                <button @click="tab='sms'" :class="tab==='sms' ? 'border-b-2 border-blue-500 text-blue-400' : 'text-gray-400 hover:text-gray-200'" class="px-5 py-3 text-sm font-medium focus:outline-none">SMS</button>
            </div>

            <!-- Tab: WhatsApp -->
            <div x-show="tab==='whatsapp'">
                <!-- Stats Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                    <div class="bg-gray-900 border border-black rounded-lg p-5 text-center">
                        <p class="text-xs text-gray-400 mb-2">Mensajes enviados</p>
                        <p class="text-4xl font-bold text-white">{{ $stats['sent'] }}</p>
                    </div>
                    <div class="bg-gray-900 border border-black rounded-lg p-5 text-center">
                        <p class="text-xs text-gray-400 mb-2">Mensajes disponibles</p>
                        <p class="text-4xl font-bold text-green-400">{{ $stats['available'] }}</p>
                    </div>
                    <div class="bg-gray-900 border border-black rounded-lg p-5 flex flex-col items-center justify-center text-center">
                        <p class="text-xs text-gray-400 mb-3">Para adquirir mensajes de WhatsApp, dirígete a tu área de clientes en el sitio oficial de Gestio.</p>
                        <a href="#" class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded font-bold text-sm">Ir a "Área Cliente"</a>
                    </div>
                </div>

                <!-- History Table -->
                <div class="bg-gray-900 border border-black rounded-lg overflow-hidden">
                    <div class="p-4 border-b border-black flex justify-between items-center">
                        <h3 class="text-xs font-bold text-gray-300 uppercase tracking-widest">HISTORIAL DE WHATSAPP</h3>
                        <button class="p-1.5 bg-gray-800 rounded text-gray-400 hover:text-gray-200" onclick="window.location.reload()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-400">
                            <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                                <tr>
                                    <th class="px-6 py-3 cursor-pointer hover:text-yellow-500 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                        Fecha
                                    </th>
                                    <th class="px-6 py-3">Hora</th>
                                    <th class="px-6 py-3">Tipo</th>
                                    <th class="px-6 py-3">Teléfono</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $item)
                                    <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                        <td class="px-6 py-4">{{ $item->date }}</td>
                                        <td class="px-6 py-4">{{ $item->time }}</td>
                                        <td class="px-6 py-4">{{ $item->type }}</td>
                                        <td class="px-6 py-4">{{ $item->phone }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Ningún dato disponible</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab: SMS -->
            <div x-show="tab==='sms'" style="display:none">
                <div class="bg-gray-900 border border-black rounded-lg p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <p class="text-gray-500 text-sm">Módulo SMS — próximamente</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

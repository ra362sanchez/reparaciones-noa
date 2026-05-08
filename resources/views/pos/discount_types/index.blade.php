<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                {{ __('Tipos de Descuentos') }}
            </h2>
            <a href="{{ route('pos.discount_types.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Crear
            </a>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ showDeleteModal: false, deleteUrl: '', discountCode: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <!-- Search -->
                <div class="p-6 border-b border-black flex justify-between items-center">
                    <h3 class="text-base font-medium text-gray-200">Listado</h3>
                    <form method="GET" action="{{ route('pos.discount_types.index') }}">
                        <input type="text" name="search" placeholder="Buscar [ENTER]" value="{{ request('search') }}"
                               class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-6 py-3">Código</th>
                                <th class="px-6 py-3">Descripción</th>
                                <th class="px-6 py-3 text-right">Valor (%)</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($discountTypes as $discount)
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4 font-bold text-white">{{ $discount->code }}</td>
                                    <td class="px-6 py-4">{{ $discount->description }}</td>
                                    <td class="px-6 py-4 text-right text-yellow-400">{{ $discount->value }}%</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-1">
                                            <a href="{{ route('pos.discount_types.edit', $discount) }}" 
                                               class="p-1.5 bg-blue-600/10 border border-blue-500/30 rounded-lg text-blue-400 hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>
                                            <button type="button" @click="showDeleteModal = true; deleteUrl = '{{ route('pos.discount_types.destroy', $discount) }}'; discountCode = '{{ $discount->code }}'" 
                                                    class="p-1.5 bg-red-600/10 border border-red-500/30 rounded-lg text-red-500 hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Eliminar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-gray-500">Ningún dato disponible</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $discountTypes->links() }}</div>
            </div>
        </div>

        <!-- Premium Delete Modal -->
        <div x-show="showDeleteModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity" @click="showDeleteModal = false"></div>
            <div x-show="showDeleteModal"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                 class="relative bg-gray-900 rounded-xl shadow-2xl border border-gray-800 w-full max-w-sm z-10 overflow-hidden">
                
                <div class="relative p-8 px-10">
                    <!-- Decorative background element -->
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 bg-red-600/10 blur-[60px] rounded-full pointer-events-none"></div>
                    
                    <div class="relative">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-6 bg-red-950/30 border border-red-500/30 rounded-2xl rotate-3 transform transition-transform hover:rotate-0">
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </div>
                        
                        <h3 class="text-xl font-bold text-center text-white mb-3 tracking-tight">Confirmar Eliminación</h3>
                        <p class="text-sm text-center text-gray-400 leading-relaxed mb-1">
                            ¿Estás seguro de que deseas eliminar el tipo de descuento <span class="text-red-400 font-bold" x-text="discountCode"></span>?
                        </p>
                        <p class="text-[11px] text-center text-red-500/70 font-medium uppercase tracking-widest">
                            Esta acción es irreversible
                        </p>
                    </div>
                </div>

                <div class="flex p-6 pt-0 gap-4 relative z-10">
                    <button @click="showDeleteModal = false" class="flex-1 px-6 py-3 text-xs font-black uppercase tracking-widest text-gray-400 bg-gray-800/50 hover:bg-gray-800 hover:text-white border border-gray-700/50 rounded-xl transition-all">
                        Cancelar
                    </button>
                    <form :action="deleteUrl" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-6 py-3 text-xs font-black uppercase tracking-widest text-white bg-red-600 hover:bg-red-500 rounded-xl shadow-lg shadow-red-900/40 transition-all hover:-translate-y-0.5 active:translate-y-0">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

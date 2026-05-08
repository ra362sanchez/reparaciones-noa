<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                {{ __('Ajuste de Stock') }}
            </h2>
            <a href="{{ route('stock.adjustments.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold">
                + Nuevo Ajuste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3">Fecha</th>
                                <th scope="col" class="px-6 py-3">Responsable</th>
                                <th scope="col" class="px-6 py-3">Nota</th>
                                <th scope="col" class="px-6 py-3">Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($adjustments as $adjustment)
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4">{{ $adjustment->date->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">{{ $adjustment->user->name ?? 'Sistema' }}</td>
                                    <td class="px-6 py-4">{{ $adjustment->note }}</td>
                                    <td class="px-6 py-4">
                                        @if(is_array($adjustment->details))
                                            @foreach($adjustment->details as $detail)
                                                <div class="text-xs">
                                                    <span class="font-bold">{{ $detail['product_name'] ?? 'Producto' }}</span>: 
                                                    <span class="{{ ($detail['type'] ?? '') == 'add' ? 'text-green-500' : 'text-red-500' }}">
                                                        {{ ($detail['type'] ?? '') == 'add' ? '+' : '-' }}{{ $detail['quantity'] ?? 0 }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        Ningún dato disponible
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

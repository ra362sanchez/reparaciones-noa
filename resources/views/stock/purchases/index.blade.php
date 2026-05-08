<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                {{ __('Ingreso de Stock (Compras)') }}
            </h2>
            <a href="{{ route('stock.purchases.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold">
                + Nueva Compra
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
                                <th scope="col" class="px-6 py-3">N° Comprobante</th>
                                <th scope="col" class="px-6 py-3">Proveedor</th>
                                <th scope="col" class="px-6 py-3 text-right">Importe Total</th>
                                <th scope="col" class="px-6 py-3">Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchases as $purchase)
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4">{{ $purchase->date->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4">{{ $purchase->invoice_number ?? '-' }}</td>
                                    <td class="px-6 py-4 font-medium text-white">{{ $purchase->supplier->name ?? 'Desconocido' }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-green-400">${{ number_format($purchase->total_amount, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <div class="text-xs">
                                            @if(is_array($purchase->details))
                                                {{ count($purchase->details) }} productos
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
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

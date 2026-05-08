<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Cuenta Corriente</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <div class="p-6 border-b border-black flex justify-between items-center">
                    <h3 class="text-base font-medium text-gray-200">Listado</h3>
                    <div class="flex gap-2">
                        <form method="GET" action="{{ route('contable.current_accounts.index') }}">
                            <input type="text" name="search" placeholder="Buscar [ENTER]" value="{{ request('search') }}" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                        </form>
                        <a href="{{ route('contable.current_accounts.create') }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">+ Crear</a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-6 py-3">Nombre</th>
                                <th class="px-6 py-3">CURP/RFC</th>
                                <th class="px-6 py-3 text-right">Saldo</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($accounts as $account)
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4 font-medium text-white">{{ $account->name }}</td>
                                    <td class="px-6 py-4">{{ $account->curp_rfc ?? '-' }}</td>
                                    <td class="px-6 py-4 text-right font-bold {{ $account->balance >= 0 ? 'text-green-400' : 'text-red-400' }}">${{ number_format($account->balance, 2) }}</td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="{{ route('contable.current_accounts.edit', $account) }}" class="text-blue-400 hover:underline text-xs">Editar</a>
                                        <form action="{{ route('contable.current_accounts.destroy', $account) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:underline text-xs">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Ningún dato disponible</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $accounts->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

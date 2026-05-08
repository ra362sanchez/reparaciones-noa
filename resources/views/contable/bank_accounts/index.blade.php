<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">Cuentas Bancarias</h2>
            <a href="{{ route('contable.bank_accounts.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Crear
            </a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black">
                <div class="p-6 border-b border-black flex justify-between items-center">
                    <h3 class="text-base font-medium text-gray-200">Listado</h3>
                    <form method="GET" action="{{ route('contable.bank_accounts.index') }}">
                        <input type="text" name="search" placeholder="Buscar [ENTER]" value="{{ request('search') }}" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-6 py-3">Número</th>
                                <th class="px-6 py-3">Nombre</th>
                                <th class="px-6 py-3">Descripción</th>
                                <th class="px-6 py-3">Banco</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bankAccounts as $account)
                                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                                    <td class="px-6 py-4 font-bold text-white">{{ $account->number }}</td>
                                    <td class="px-6 py-4">{{ $account->name }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $account->description ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $account->bank ?? '-' }}</td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="{{ route('contable.bank_accounts.edit', $account) }}" class="text-blue-400 hover:underline text-xs">Editar</a>
                                        <form action="{{ route('contable.bank_accounts.destroy', $account) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:underline text-xs">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Ningún dato disponible</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $bankAccounts->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

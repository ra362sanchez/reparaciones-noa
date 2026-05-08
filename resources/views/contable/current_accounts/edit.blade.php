<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Editar Cuenta Corriente</h2></x-slot>
    <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black p-6">
            <form method="POST" action="{{ route('contable.current_accounts.update', $currentAccount) }}">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $currentAccount->name) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">CURP/RFC</label>
                        <input type="text" name="curp_rfc" value="{{ old('curp_rfc', $currentAccount->curp_rfc) }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Saldo</label>
                        <input type="number" step="0.01" name="balance" value="{{ old('balance', $currentAccount->balance) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('contable.current_accounts.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600 text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">Actualizar</button>
                </div>
            </form>
        </div>
    </div></div>
</x-app-layout>

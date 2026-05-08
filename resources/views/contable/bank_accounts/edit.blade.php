<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Editar Cuenta Bancaria</h2></x-slot>
    <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black p-6">
            <form method="POST" action="{{ route('contable.bank_accounts.update', $bankAccount) }}">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Número</label>
                        <input type="text" name="number" value="{{ old('number', $bankAccount->number) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Banco</label>
                        <input type="text" name="bank" value="{{ old('bank', $bankAccount->bank) }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $bankAccount->name) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Descripción</label>
                    <textarea name="description" rows="2" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">{{ old('description', $bankAccount->description) }}</textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('contable.bank_accounts.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600 text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">Actualizar</button>
                </div>
            </form>
        </div>
    </div></div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Editar Cheque</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black p-6">
            <form method="POST" action="{{ route('contable.cheques.update', $cheque) }}">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Tipo</label>
                        <select name="type" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="emitido" {{ $cheque->type === 'emitido' ? 'selected' : '' }}>Emitido</option>
                            <option value="recibido" {{ $cheque->type === 'recibido' ? 'selected' : '' }}>Recibido</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Número</label>
                        <input type="text" name="number" value="{{ old('number', $cheque->number) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Cuenta</label>
                        <input type="text" name="account" value="{{ old('account', $cheque->account) }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Estado</label>
                        <select name="status" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                            @foreach(['pendiente','cobrado','rechazado','anulado'] as $s)
                                <option value="{{ $s }}" {{ $cheque->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">F. Emisión</label>
                        <input type="date" name="issue_date" value="{{ old('issue_date', $cheque->issue_date->format('Y-m-d')) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">F. Pago</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', $cheque->payment_date?->format('Y-m-d')) }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Concepto</label>
                    <input type="text" name="concept" value="{{ old('concept', $cheque->concept) }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Importe ($)</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount', $cheque->amount) }}" required min="0" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('contable.cheques.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600 text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">Actualizar</button>
                </div>
            </form>
        </div>
    </div></div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Nuevo Movimiento — Caja Acumulada</h2></x-slot>
    <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black p-6">
            <form method="POST" action="{{ route('contable.caja_acumulada.store') }}">
                @csrf
                @if($errors->any())
                    <div class="mb-4 px-4 py-3 bg-red-900 border border-red-600 text-red-200 rounded text-sm">
                        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Fecha</label>
                        <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Tipo</label>
                        <select name="type" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="ingreso">Ingreso</option>
                            <option value="egreso">Egreso</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Descripción</label>
                    <input type="text" name="description" value="{{ old('description') }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Monto ($)</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" min="0.01" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('contable.caja_acumulada.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600 text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">Guardar</button>
                </div>
            </form>
        </div>
    </div></div>
</x-app-layout>

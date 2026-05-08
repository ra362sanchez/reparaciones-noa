<div class="p-4 border-b border-black flex justify-between items-center">
    <h3 class="text-base font-semibold text-gray-200">{{ $title }}</h3>
    <div class="flex gap-2">
        <form method="GET" action="{{ route('contable.config.index') }}">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" placeholder="Buscar [ENTER]" value="{{ request('search') }}" class="bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500 px-3 py-1.5">
        </form>
        <button onclick="document.getElementById('modal-{{ $tab }}').classList.remove('hidden')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">+ Crear</button>
    </div>
</div>

<div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-400">
        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
            <tr>
                <th class="px-6 py-3">Código</th>
                <th class="px-6 py-3">Descripción</th>
                <th class="px-6 py-3">Estado</th>
                <th class="px-6 py-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr class="bg-gray-900 border-b border-gray-800 hover:bg-gray-800">
                    <td class="px-6 py-4 font-bold text-white">{{ $item->code }}</td>
                    <td class="px-6 py-4">{{ $item->description }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 text-xs rounded {{ $item->active ? 'bg-green-800 text-green-300' : 'bg-gray-700 text-gray-400' }}">
                            {{ $item->active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route($deleteRoute, [$paramName => $item->id]) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar?')">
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
<div class="p-4">{{ $items->links() }}</div>

<!-- Create Modal -->
<div id="modal-{{ $tab }}" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
    <div class="bg-gray-900 border border-black rounded-lg p-6 w-full max-w-sm">
        <h3 class="text-gray-200 font-semibold mb-4">Nuevo Registro</h3>
        <form method="POST" action="{{ route($storeRoute) }}">
            @csrf
            <div class="mb-3">
                <label class="block text-xs text-gray-400 mb-1">Código</label>
                <input type="text" name="code" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500 text-sm">
            </div>
            <div class="mb-4">
                <label class="block text-xs text-gray-400 mb-1">Descripción</label>
                <input type="text" name="description" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500 text-sm">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-{{ $tab }}').classList.add('hidden')" class="px-3 py-1.5 bg-gray-700 text-gray-300 rounded text-sm">Cancelar</button>
                <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm">Guardar</button>
            </div>
        </form>
    </div>
</div>

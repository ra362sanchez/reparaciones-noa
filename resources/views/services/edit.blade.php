<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Editar Servicio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black p-6">
                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400 mb-1">Nombre del Servicio</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-400 mb-1">Categoría</label>
                            <input type="text" name="category" id="category" value="{{ old('category', $service->category) }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="price" class="block text-sm font-medium text-gray-400 mb-1">Precio ($)</label>
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $service->price) }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-400 mb-1">Descripción</label>
                        <textarea name="description" id="description" rows="3" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('services.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

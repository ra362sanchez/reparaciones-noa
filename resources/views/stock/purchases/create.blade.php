<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Registrar Nueva Compra') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-black p-6">
                <form method="POST" action="{{ route('stock.purchases.store') }}">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="supplier_id" class="block text-sm font-medium text-gray-400 mb-2">Proveedor</label>
                            <select name="supplier_id" id="supplier_id" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500" required>
                                <option value="">Seleccione...</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                ¿No existe? <a href="{{ route('agenda.suppliers.index') }}" class="text-blue-400 hover:underline">Crear proveedor</a>
                            </p>
                        </div>
                        <div>
                            <label for="invoice_number" class="block text-sm font-medium text-gray-400 mb-2">N° Comprobante / Factura</label>
                            <input type="text" name="invoice_number" id="invoice_number" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                        </div>
                        <div>
                            <label for="branch_id" class="block text-sm font-medium text-gray-400 mb-2">Sucursal receptora</label>
                            <select name="branch_id" id="branch_id" class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500" required>
                                <option value="">Seleccione...</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="date" class="block text-sm font-medium text-gray-400 mb-2">Fecha</label>
                            <input type="date" name="date" id="date" value="{{ date('Y-m-d') }}" required class="w-full bg-gray-800 border border-black rounded text-gray-200 focus:ring-yellow-500 focus:border-yellow-500">
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-gray-200 mb-4 border-b border-black pb-2">Productos</h3>
                    
                    <div id="products-container" class="space-y-4 mb-6">
                        <!-- Product Row Base -->
                        <div class="product-row grid grid-cols-12 gap-2 items-center bg-gray-800 p-3 rounded">
                            <div class="col-span-6">
                                <label class="block text-xs text-gray-500 mb-1">Producto</label>
                                <select name="products[0][id]" class="w-full bg-gray-700 border border-black rounded text-gray-200 text-sm" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} (Total: {{ $product->stock }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-500 mb-1">Cantidad</label>
                                <input type="number" name="products[0][quantity]" min="1" value="1" class="w-full bg-gray-700 border border-black rounded text-gray-200 text-sm" required>
                            </div>
                            <div class="col-span-3">
                                <label class="block text-xs text-gray-500 mb-1">Costo Unitario ($)</label>
                                <input type="number" step="0.01" name="products[0][cost_price]" min="0" class="w-full bg-gray-700 border border-black rounded text-gray-200 text-sm" required>
                            </div>
                            <div class="col-span-1 flex justify-center items-end h-full">
                                <!-- Remove button placeholder -->
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <button type="button" id="add-product-btn" class="text-sm text-blue-400 hover:text-blue-300 font-bold">
                            + Agregar otro producto
                        </button>
                    </div>

                    <div class="flex justify-end space-x-2 border-t border-black pt-4">
                        <a href="{{ route('stock.purchases.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded hover:bg-gray-600">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold">Guardar Compra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('add-product-btn').addEventListener('click', function() {
            const container = document.getElementById('products-container');
            const index = container.children.length;
            const newRow = container.firstElementChild.cloneNode(true);
            
            // Updating names
            newRow.querySelector('select').name = `products[${index}][id]`;
            newRow.querySelector('select').value = "";
            newRow.querySelector('input[type="number"][name*="[quantity]"]').name = `products[${index}][quantity]`;
            newRow.querySelector('input[type="number"][name*="[quantity]"]').value = "1";
            newRow.querySelector('input[type="number"][name*="[cost_price]"]').name = `products[${index}][cost_price]`;
            newRow.querySelector('input[type="number"][name*="[cost_price]"]').value = "";

            container.appendChild(newRow);
        });
    </script>
</x-app-layout>

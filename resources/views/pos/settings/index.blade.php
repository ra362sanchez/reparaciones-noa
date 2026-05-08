<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">Configuración de Punto de Venta</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black p-6">
                <h3 class="text-base font-semibold text-gray-200 mb-6 border-b border-black pb-3">Configuraciones</h3>
                <form method="POST" action="{{ route('pos.settings.update') }}">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Formato del Comprobante -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Formato del Comprobante <span class="text-gray-500">ⓘ</span></label>
                            <select name="receipt_format" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="thermal" {{ $settings->receipt_format === 'thermal' ? 'selected' : '' }}>Ticket Térmico</option>
                                <option value="a4" {{ $settings->receipt_format === 'a4' ? 'selected' : '' }}>Hoja A4</option>
                            </select>
                        </div>

                        <!-- Redondeo automático -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Redondeo automático <span class="text-gray-500">ⓘ</span></label>
                            <select name="auto_rounding" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="0" {{ !$settings->auto_rounding ? 'selected' : '' }}>No</option>
                                <option value="1" {{ $settings->auto_rounding ? 'selected' : '' }}>Sí</option>
                            </select>
                        </div>

                        <!-- Decimales del redondeo -->
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1">Decimales del redondeo <span class="text-gray-500">ⓘ</span></label>
                            <select name="rounding_decimals" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                                @for($i = 0; $i <= 4; $i++)
                                    <option value="{{ $i }}" {{ $settings->rounding_decimals == $i ? 'selected' : '' }}>{{ $i }} decimales</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <!-- Mostrar formas de pago en Ticket -->
                    <div class="flex items-center justify-between bg-gray-800 rounded px-4 py-3 mb-6">
                        <label class="text-sm text-gray-300">Mostrar formas de pago en Ticket</label>
                        <div class="relative">
                            <input type="hidden" name="show_payment_methods" value="0">
                            <input type="checkbox" name="show_payment_methods" id="show_payment_methods" value="1"
                                   {{ $settings->show_payment_methods ? 'checked' : '' }}
                                   class="sr-only peer">
                            <label for="show_payment_methods"
                                   class="relative inline-flex items-center w-11 h-6 cursor-pointer rounded-full bg-gray-600 peer-checked:bg-yellow-500 transition-colors duration-200 ease-in-out">
                                <span class="absolute left-0.5 top-0.5 bg-white w-5 h-5 rounded-full shadow transition-transform duration-200 ease-in-out peer-checked:translate-x-5"></span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

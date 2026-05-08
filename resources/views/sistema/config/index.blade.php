<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">Configuración del Sistema</h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span><span>Configuración</span>
                    <span class="mx-1">›</span><span class="text-yellow-500">Sistema</span>
                </div>
            </div>
            <button class="p-2 text-gray-400 hover:text-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </button>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ tab: 'general' }">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded text-sm">{{ session('success') }}</div>
            @endif

            <!-- Tabs -->
            <div class="border-b border-black flex gap-0">
                <button @click="tab='general'" :class="tab==='general' ? 'border-b-2 border-blue-500 text-blue-400' : 'text-gray-400 hover:text-gray-200'" class="px-5 py-3 text-sm font-medium focus:outline-none">General</button>
                <button @click="tab='impresion'" :class="tab==='impresion' ? 'border-b-2 border-blue-500 text-blue-400' : 'text-gray-400 hover:text-gray-200'" class="px-5 py-3 text-sm font-medium focus:outline-none">🖨 Impresión</button>
                <button @click="tab='seguridad'" :class="tab==='seguridad' ? 'border-b-2 border-blue-500 text-blue-400' : 'text-gray-400 hover:text-gray-200'" class="px-5 py-3 text-sm font-medium focus:outline-none">🔒 Seguridad</button>
            </div>

            <!-- Tab: General -->
            <div x-show="tab==='general'">
                <form method="POST" action="{{ route('sistema.config.update') }}">
                    @csrf @method('PUT')
                    <div class="space-y-6">

                        <!-- SISTEMA -->
                        <div class="bg-gray-900 border border-black rounded-lg p-5">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 border-b border-black pb-2">SISTEMA</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-1">País</label>
                                    <select name="country" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-2 py-2">
                                        <option {{ $config['country']==='México' ? 'selected' : '' }}>México</option>
                                        <option {{ $config['country']==='Argentina' ? 'selected' : '' }}>Argentina</option>
                                        <option {{ $config['country']==='Colombia' ? 'selected' : '' }}>Colombia</option>
                                        <option {{ $config['country']==='España' ? 'selected' : '' }}>España</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-400 mb-1">Moneda principal</label>
                                    <select name="currency" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-2 py-2">
                                        <option {{ $config['currency']==='Peso ($)' ? 'selected' : '' }}>Peso ($)</option>
                                        <option {{ $config['currency']==='Dólar (USD)' ? 'selected' : '' }}>Dólar (USD)</option>
                                        <option {{ $config['currency']==='Euro (€)' ? 'selected' : '' }}>Euro (€)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-400 mb-1">Zona horaria</label>
                                    <select name="timezone" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-2 py-2">
                                        <option {{ $config['timezone']==='America/Mexico_City' ? 'selected' : '' }}>America/Mexico_City</option>
                                        <option {{ $config['timezone']==='America/Buenos_Aires' ? 'selected' : '' }}>America/Buenos_Aires</option>
                                        <option {{ $config['timezone']==='America/Bogota' ? 'selected' : '' }}>America/Bogota</option>
                                        <option {{ $config['timezone']==='Europe/Madrid' ? 'selected' : '' }}>Europe/Madrid</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-400 mb-1">Lenguaje</label>
                                    <select name="language" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-2 py-2">
                                        <option {{ $config['language']==='Español' ? 'selected' : '' }}>Español</option>
                                        <option {{ $config['language']==='English' ? 'selected' : '' }}>English</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- EMPRESA -->
                        <div class="bg-gray-900 border border-black rounded-lg p-5">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 border-b border-black pb-2">EMPRESA</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-1">Empresa/Organización <span class="text-red-400">*</span></label>
                                    <input type="text" name="company_name" value="{{ $config['company_name'] }}" required class="w-full md:w-1/2 bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Dirección</label>
                                        <input type="text" name="address" value="{{ $config['address'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Localidad, Provincia (País)</label>
                                        <input type="text" name="city" value="{{ $config['city'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Sitio web</label>
                                        <input type="text" name="website" value="{{ $config['website'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Correo electrónico</label>
                                        <input type="email" name="email" value="{{ $config['email'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Teléfono</label>
                                        <input type="tel" name="phone" value="{{ $config['phone'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DATOS FISCALES -->
                        <div class="bg-gray-900 border border-black rounded-lg p-5">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 border-b border-black pb-2">DATOS FISCALES</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-400 mb-1">RFC</label>
                                    <input type="text" name="rfc" value="{{ $config['rfc'] }}" class="w-full md:w-1/2 bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Inicio de Actividades</label>
                                        <input type="date" name="fiscal_start" value="{{ $config['fiscal_start'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-400 mb-1">Dirección fiscal</label>
                                        <input type="text" name="fiscal_address" value="{{ $config['fiscal_address'] }}" class="w-full bg-gray-800 border border-black rounded text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded font-bold text-sm flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Guardar
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tab: Impresión -->
            <div x-show="tab==='impresion'" style="display:none">
                <div class="bg-gray-900 border border-black rounded-lg p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <p class="text-gray-500 text-sm">Configuración de impresión — próximamente</p>
                </div>
            </div>

            <!-- Tab: Seguridad -->
            <div x-show="tab==='seguridad'" style="display:none">
                <div class="bg-gray-900 border border-black rounded-lg p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p class="text-gray-500 text-sm">Configuración de seguridad — próximamente</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

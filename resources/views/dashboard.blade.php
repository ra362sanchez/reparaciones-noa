<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-400 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-2xl sm:rounded-xl border border-blue-700">
                <div class="p-6 text-blue-400">
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/LOGO3.png') }}" alt="Reparaciones NOA" class="w-40 h-auto mb-6">
                        <h3 class="text-3xl font-bold mb-2">¡Bienvenido a Reparaciones NOA!</h3>
                        <p class="text-gray-400 italic">Has iniciado sesión correctamente.</p>
                        <p class="mt-4 text-sm text-gray-500">Desde aquí podrás gestionar tus reparaciones.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

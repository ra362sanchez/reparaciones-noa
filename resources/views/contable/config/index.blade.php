<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Configuración de Contable</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded">{{ session('success') }}</div>
            @endif

            <!-- Tabs -->
            @php
                $tabs = [
                    'income_types'  => 'Tipos de Ingresos',
                    'expense_types' => 'Tipos de Egresos',
                    'banks'         => 'Bancos',
                    'card_types'    => 'Tarjetas',
                ];
            @endphp
            <div class="flex border-b border-black mb-4">
                @foreach($tabs as $key => $label)
                    <a href="{{ route('contable.config.index', ['tab' => $key]) }}"
                       class="px-5 py-2.5 text-sm font-medium transition-colors {{ $tab === $key ? 'text-yellow-400 border-b-2 border-yellow-400' : 'text-gray-400 hover:text-gray-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Tab Content -->
            <div class="bg-gray-900 shadow-sm sm:rounded-lg border border-black">

                @if($tab === 'income_types')
                    @include('contable.config.partials.type_table', [
                        'title'      => 'Tipos de Ingresos',
                        'items'      => $incomeTypes,
                        'storeRoute' => 'contable.config.income_types.store',
                        'deleteRoute'=> 'contable.config.income_types.destroy',
                        'paramName'  => 'incomeType',
                        'tab'        => 'income_types',
                    ])

                @elseif($tab === 'expense_types')
                    @include('contable.config.partials.type_table', [
                        'title'      => 'Tipos de Egresos',
                        'items'      => $expenseTypes,
                        'storeRoute' => 'contable.config.expense_types.store',
                        'deleteRoute'=> 'contable.config.expense_types.destroy',
                        'paramName'  => 'expenseType',
                        'tab'        => 'expense_types',
                    ])

                @elseif($tab === 'banks')
                    @include('contable.config.partials.banks_table', ['items' => $banks])

                @elseif($tab === 'card_types')
                    @include('contable.config.partials.cards_table', ['items' => $cardTypes])
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

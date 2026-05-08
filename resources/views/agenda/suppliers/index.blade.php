<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    {{ __('Agenda de Proveedores') }}
                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Agenda</span>
                    <span class="mx-1">›</span>
                    <span class="text-blue-500">Proveedores</span>
                </div>
            </div>
            <div class="flex space-x-2">
                <!-- Create Button -->
                <button x-data @click="$dispatch('open-supplier-form')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="supplierPageData()" @open-supplier-form.window="showModal = true">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="bg-green-900 bg-opacity-50 border border-green-700 text-green-300 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="bg-[#1f2937] overflow-hidden shadow-2xl rounded-xl border border-black">

                <!-- Table Header / Actions -->
                <div class="p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-bold text-gray-100">
                        Listado
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <div class="relative w-full md:w-80">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="bg-gray-900 border border-black text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 shadow-sm" placeholder="Buscar [ENTER]">
                        </div>
                        <x-toolbar-icons exportRoute="agenda.suppliers.export" />
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto px-5 pb-6">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-400 uppercase border-b border-transparent">
                            <tr>
                                <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                    <div class="flex items-center font-bold">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-2 text-gray-500 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 9l4-4 4 4" />
                                            <path d="M16 15l-4 4-4-4" />
                                        </svg>
                                        RAZÓN SOCIAL
                                    </div>
                                </th>
                                <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                    CONTACTO
                                </th>
                                <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                    TELÉFONO
                                </th>
                                <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                    CORREO
                                </th>
                                <th scope="col" class="py-3 px-2 cursor-pointer hover:text-white group">
                                    DOMICILIO
                                </th>
                                <th scope="col" class="py-3 px-2 text-center">
                                    ACCIONES
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers ?? [] as $supplier)
                            <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition"
                                x-show="!search || '{{ strtolower($supplier->name . ' ' . $supplier->contact_name . ' ' . $supplier->email) }}'.includes(search.toLowerCase())">
                                <td class="py-3 px-2 text-gray-200 font-medium">{{ $supplier->name }}</td>
                                <td class="py-3 px-2 text-gray-300">{{ $supplier->contact_name ?? '—' }}</td>
                                <td class="py-3 px-2 text-gray-300">{{ $supplier->phone ?? '—' }}</td>
                                <td class="py-3 px-2 text-gray-300">{{ $supplier->email ?? '—' }}</td>
                                <td class="py-3 px-2 text-gray-300">{{ $supplier->address ?? '—' }}</td>
                                <td class="py-3 px-2">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Editar --}}
                                        <button type="button"
                                            @click="openEditModal({
                                                id: {{ $supplier->id }},
                                                name: '{{ addslashes($supplier->name) }}',
                                                contact_name: '{{ addslashes($supplier->contact_name ?? '') }}',
                                                phone: '{{ addslashes($supplier->phone ?? '') }}',
                                                email: '{{ addslashes($supplier->email ?? '') }}',
                                                address: '{{ addslashes($supplier->address ?? '') }}'
                                            })"
                                            class="p-1.5 rounded-lg bg-blue-600 bg-opacity-20 text-blue-400 hover:bg-blue-600 hover:text-white border border-blue-600 border-opacity-40 transition-all duration-150" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        {{-- Eliminar --}}
                                        <button type="button"
                                            @click="openDeleteModal({{ $supplier->id }}, '{{ addslashes($supplier->name) }}')"
                                            class="p-1.5 rounded-lg bg-red-600 bg-opacity-20 text-red-400 hover:bg-red-600 hover:text-white border border-red-600 border-opacity-40 transition-all duration-150" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-4">
                                    <div class="bg-[#374151] rounded-lg p-3 text-center text-gray-300 text-sm font-medium shadow-inner">
                                        Ningún dato disponible
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ============ MODAL: Crear Proveedor ============ -->
            <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.75);" @click="showModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95">

                        <!-- Header -->
                        <div style="padding:16px 24px;border-bottom:1px solid #374151;display:flex;align-items:center;justify-content:space-between;">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:36px;height:36px;border-radius:8px;background:rgba(37,99,235,0.2);display:flex;align-items:center;justify-content:center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;color:#60a5fa;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0;">Crear Proveedor</h3>
                            </div>
                            <button type="button" @click="showModal = false" style="width:32px;height:32px;border-radius:8px;background:#374151;display:flex;align-items:center;justify-content:center;color:#9ca3af;border:none;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('agenda.suppliers.store') }}">
                            @csrf
                            <div style="padding:20px 24px;">

                                <!-- Razón Social -->
                                <div style="margin-bottom:16px;">
                                    <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Razón Social <span style="color:#f87171;">*</span></label>
                                    <input type="text" name="name" required style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                </div>

                                <!-- Contacto | Teléfono -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Nombre de Contacto</label>
                                        <input type="text" name="contact_name" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Teléfono</label>
                                        <input type="text" name="phone" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                </div>

                                <!-- Correo | Domicilio -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Correo Electrónico</label>
                                        <input type="email" name="email" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Domicilio</label>
                                        <input type="text" name="address" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                </div>

                            </div>

                            <!-- Footer -->
                            <div style="display:flex;justify-content:flex-end;gap:12px;padding:16px 24px;border-top:1px solid #374151;background:#1a2332;border-radius:0 0 16px 16px;">
                                <button type="button" @click="showModal = false" style="padding:10px 20px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">
                                    Cancelar
                                </button>
                                <button type="submit" style="padding:10px 20px;background:#2563eb;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 14px rgba(37,99,235,0.3);">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Guardar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Editar Proveedor ============ -->
            <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.75);" @click="showEditModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95">

                        <!-- Header -->
                        <div style="padding:16px 24px;border-bottom:1px solid #374151;display:flex;align-items:center;justify-content:space-between;">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:36px;height:36px;border-radius:8px;background:rgba(37,99,235,0.15);display:flex;align-items:center;justify-content:center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;color:#60a5fa;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </div>
                                <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0;">Editar Proveedor</h3>
                            </div>
                            <button type="button" @click="showEditModal = false" style="width:32px;height:32px;border-radius:8px;background:#374151;display:flex;align-items:center;justify-content:center;color:#9ca3af;border:none;cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form method="POST" :action="editActionUrl">
                            @csrf
                            @method('PUT')
                            <div style="padding:20px 24px;">

                                <!-- Razón Social -->
                                <div style="margin-bottom:16px;">
                                    <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Razón Social <span style="color:#f87171;">*</span></label>
                                    <input type="text" name="name" x-model="editSupplier.name" required style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                </div>

                                <!-- Contacto | Teléfono -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Nombre de Contacto</label>
                                        <input type="text" name="contact_name" x-model="editSupplier.contact_name" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Teléfono</label>
                                        <input type="text" name="phone" x-model="editSupplier.phone" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                </div>

                                <!-- Correo | Domicilio -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Correo Electrónico</label>
                                        <input type="email" name="email" x-model="editSupplier.email" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Domicilio</label>
                                        <input type="text" name="address" x-model="editSupplier.address" style="width:100%;background:#111827;border:1px solid #4b5563;color:#e5e7eb;font-size:14px;border-radius:8px;padding:10px 12px;outline:none;box-sizing:border-box;">
                                    </div>
                                </div>

                            </div>

                            <!-- Footer -->
                            <div style="display:flex;justify-content:flex-end;gap:12px;padding:16px 24px;border-top:1px solid #374151;background:#1a2332;border-radius:0 0 16px 16px;">
                                <button type="button" @click="showEditModal = false" style="padding:10px 20px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">
                                    Cancelar
                                </button>
                                <button type="submit" style="padding:10px 20px;background:#2563eb;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 14px rgba(37,99,235,0.3);">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Actualizar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Confirmar Eliminación ============ -->
            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.75);" @click="showDeleteModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-md z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.5);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95">

                        <div style="padding:24px;text-align:center;">
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(220,38,38,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;color:#f87171;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0 0 8px;">Eliminar Proveedor</h3>
                            <p style="color:#9ca3af;font-size:14px;margin:0 0 6px;">¿Estás seguro de que deseas eliminar a:</p>
                            <p style="color:#f87171;font-size:15px;font-weight:600;margin:0 0 20px;" x-text="deleteSupplierName"></p>
                            <p style="color:#6b7280;font-size:13px;margin:0 0 24px;">Esta acción no se puede deshacer.</p>

                            <form :action="deleteActionUrl" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <div style="display:flex;gap:12px;justify-content:center;">
                                    <button type="button" @click="showDeleteModal = false" style="padding:10px 24px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">
                                        Cancelar
                                    </button>
                                    <button type="submit" style="padding:10px 24px;background:#dc2626;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 14px rgba(220,38,38,0.3);">
                                        Sí, eliminar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function supplierPageData() {
            return {
                showModal: false,
                showEditModal: false,
                showDeleteModal: false,
                search: '',
                editActionUrl: '',
                deleteActionUrl: '',
                deleteSupplierName: '',
                editSupplier: {},

                openEditModal(supplier) {
                    this.editSupplier = { ...supplier };
                    this.editActionUrl = '/agenda/proveedores/' + supplier.id;
                    this.showEditModal = true;
                },

                openDeleteModal(id, name) {
                    this.deleteSupplierName = name;
                    this.deleteActionUrl = '/agenda/proveedores/' + id;
                    this.showDeleteModal = true;
                },
            };
        }
    </script>

</x-app-layout>

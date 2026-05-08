                    <!-- Header -->
                    <div class="flex items-center justify-between p-5 border-b border-gray-800/40 bg-[#14181f]/40 backdrop-blur-md">
                        <h2 class="text-lg font-bold text-gray-100 tracking-tight">Buscador</h2>
                        <div class="flex items-center gap-2">
                            {{-- Back --}}
                            <button class="p-2 bg-[#2a3038]/80 text-gray-400 hover:text-white rounded-full border border-gray-700/50 transition shadow-sm active:scale-95 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            </button>
                            {{-- Help --}}
                            <button class="p-2 bg-[#2a3038]/80 text-gray-400 hover:text-white rounded-full border border-gray-700/50 transition shadow-sm active:scale-95 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </button>
                            {{-- Close --}}
                            <button @click="activeModal = null" class="p-2 bg-[#2a3038]/80 text-red-400 hover:text-red-300 hover:bg-red-500/20 rounded-full border border-gray-700/50 hover:border-red-500/50 transition ml-1 shadow-sm active:scale-95 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-8">
                                            <!-- Info Card -->
                        <template x-if="selectedHistory">
                            <div>
                                <!-- View Mode -->
                                <div x-show="!editEquipmentMode" class="bg-[#1e2329]/90 rounded-[28px] p-6 border border-gray-700/40 relative mb-10 text-left shadow-2xl flex items-center justify-between">
                                    <div class="flex items-center gap-6">
                                        {{-- Device Snapshot --}}
                                        <div class="w-32 h-32 bg-white rounded-2xl flex items-center justify-center p-2.5 overflow-hidden shadow-2xl border border-gray-600/30 flex-shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15a2.25 2.25 0 002.25-2.25V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                                            </svg>
                                        </div>

                                        <div class="flex flex-col">
                                            <div class="mb-2">
                                                <span class="px-2 py-0.5 bg-gray-600/50 text-gray-200 text-[10px] font-bold uppercase rounded border border-gray-500/30 tracking-wider" x-text="selectedHistory.equipment.serial_number || 'GENÉRICO'"></span>
                                            </div>
                                            <h2 class="text-2xl font-black text-white leading-tight uppercase" x-text="(selectedHistory.equipment.brand ? selectedHistory.equipment.brand.name : '') + ', ' + (selectedHistory.equipment.deviceModel ? selectedHistory.equipment.deviceModel.name : 'N/A')"></h2>
                                            <div class="flex items-center gap-2 mt-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                                <span class="text-gray-400 font-bold text-xs uppercase" x-text="selectedHistory.equipment.device_type ? selectedHistory.equipment.device_type.name : 'Dispositivo'"></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- Card Actions --}}
                                    <div class="flex gap-2 absolute top-6 right-6">
                                        <button @click="printEquipment()" class="p-2.5 bg-[#2a3038] border border-gray-700/50 text-gray-400 hover:text-white rounded-xl transition shadow-lg" title="Imprimir equipo">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </button>
                                        <button @click="openEquipmentEdit()" class="p-2.5 bg-[#2a3038] border border-gray-700/50 text-gray-400 hover:text-white rounded-xl transition shadow-lg" title="Editar equipo">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Edit Mode -->
                                <div x-show="editEquipmentMode" x-cloak class="bg-[#1e2329]/90 rounded-[28px] p-6 border border-blue-500/50 relative mb-10 text-left shadow-2xl">
                                    <h3 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        Editar Datos de Equipo
                                    </h3>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 mb-1">Tipo</label>
                                            <select x-model="equipmentForm.device_type_id" class="w-full bg-[#111827] border border-gray-700 text-sm text-white rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="" disabled>Seleccionar Tipo</option>
                                                <template x-for="t in deviceTypes" :key="t.id">
                                                    <option :value="t.id" x-text="t.name"></option>
                                                </template>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 mb-1">Serie / IMEI</label>
                                            <input type="text" x-model="equipmentForm.serial_number" class="w-full bg-[#111827] border border-gray-700 text-sm text-white rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 mb-1">Marca</label>
                                            <select x-model="equipmentForm.brand_id" class="w-full bg-[#111827] border border-gray-700 text-sm text-white rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="" disabled>Seleccionar Marca</option>
                                                <template x-for="b in brands" :key="b.id">
                                                    <option :value="b.id" x-text="b.name"></option>
                                                </template>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 mb-1">Modelo</label>
                                            <select x-model="equipmentForm.device_model_id" class="w-full bg-[#111827] border border-gray-700 text-sm text-white rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="" disabled>Seleccionar Modelo</option>
                                                <template x-for="m in deviceModels.filter(m => m.brand_id == equipmentForm.brand_id)" :key="m.id">
                                                    <option :value="m.id" x-text="m.name"></option>
                                                </template>
                                            </select>
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-xs font-bold text-gray-400 mb-1">Observaciones</label>
                                            <textarea x-model="equipmentForm.observations" class="w-full bg-[#111827] border border-gray-700 text-sm text-white rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500" rows="2"></textarea>
                                        </div>
                                    </div>
                                    <div class="flex justify-end gap-2 mt-4 border-t border-gray-700 pt-4">
                                        <button @click="editEquipmentMode = false" class="px-4 py-2 bg-gray-800 text-gray-300 hover:text-white rounded-lg text-sm font-bold transition">Cancelar</button>
                                        <button @click="saveEquipment()" :disabled="savingEquipment" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-bold shadow-lg shadow-blue-500/20 transition flex items-center gap-2">
                                            <span x-show="!savingEquipment">Guardar Cambios</span>
                                            <span x-show="savingEquipment">Guardando...</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                                          <div class="px-1 mb-5 flex items-center justify-between">
                            <h3 class="text-[17px] font-bold text-white tracking-widest uppercase">Lista de Órdenes</h3>
                        </div>

                        <div class="overflow-hidden rounded-2xl border border-gray-700/40 shadow-inner bg-[#14181f]/40 backdrop-blur-sm">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="bg-gray-800/10 border-b border-gray-700/50">
                                        <th class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12l5 5L15 12H5z"/></svg>
                                                <span class="text-[10px] font-black text-white uppercase tracking-widest">N°</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-300 uppercase tracking-widest">CURP</th>
                                        <th class="px-6 py-4 text-left">
                                            <div class="flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12l5 5L15 12H5z"/></svg>
                                                <span class="text-[10px] font-black text-white uppercase tracking-widest">CLIENTE</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M5 12l5 5L15 12H5z"/></svg>
                                                <span class="text-[10px] font-black text-white uppercase tracking-widest">PRECIO</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-800/50">
                                    <template x-if="isHistoryLoading">
                                        <tr>
                                            <td colspan="5" class="py-32 text-center">
                                                <div class="flex flex-col items-center gap-4">
                                                    <div class="w-10 h-10 border-4 border-blue-500/30 border-t-blue-500 rounded-full animate-spin"></div>
                                                    <span class="text-gray-500 font-black text-[11px] tracking-widest uppercase">Consultando base de datos...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="!isHistoryLoading && selectedHistory && selectedHistory.workOrders.length > 0">
                                        <template x-for="(order, index) in selectedHistory.workOrders" :key="order.id">
                                                            <tr class="hover:bg-white/5 transition-colors group">
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center justify-center gap-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.9l-7.171 8.61a2.25 2.25 0 01-3.208 0l-1.03-1.03a2.25 2.25 0 010-3.208l8.61-7.171c.829-.686.991-1.874.9-2.95a4.5 4.5 0 014.484-4.884 5.25 5.25 0 015.25 5.25z" />
                                                        </svg>
                                                        <span class="font-bold text-[13px] text-gray-200" x-text="index + 1"></span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 font-mono text-xs text-gray-400" x-text="order.client ? (order.client.curp || order.client.id) : '—'"></td>
                                                <td class="px-6 py-4 font-black text-[13px] text-gray-300 uppercase tracking-tight" x-text="order.client ? (order.client.name + ' ' + (order.client.surname || '')).trim() : '—'"></td>
                                                <td class="px-6 py-4 text-right font-black text-[14px] text-gray-200" x-text="'$ ' + parseFloat(order.budget || 0).toFixed(2)"></td>
                                                <td class="px-6 py-4 text-right">
                                                    <div class="flex items-center justify-end gap-2">
                                                        {{-- Ver orden --}}
                                                        <button @click="openOrderModal(order)" class="p-1.5 bg-gray-800 text-gray-400 hover:text-white rounded-lg transition active:scale-90 border border-gray-700/50">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        </button>
                                                        {{-- Imprimir --}}
                                                        <a :href="'/ordenes/' + order.id + '/print-a4'" target="_blank" class="p-1.5 bg-gray-800 text-gray-400 hover:text-white rounded-lg transition active:scale-90 border border-gray-700/50">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                        </a>
                                                        {{-- Ir a la orden --}}
                                                        <a :href="'/ordenes?search=' + order.id" class="p-1.5 bg-[#0ea5e9] hover:bg-blue-500 text-white rounded-lg transition shadow-lg active:scale-90" title="Ver en módulo de órdenes">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template x-if="!isHistoryLoading && selectedHistory && selectedHistory.workOrders.length === 0">
                                        <tr>
                                            <td colspan="5" class="py-32 text-center text-gray-600">
                                                <div class="flex flex-col items-center gap-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                    <span class="text-sm font-semibold italic">Sin histórico de servicios registrado</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

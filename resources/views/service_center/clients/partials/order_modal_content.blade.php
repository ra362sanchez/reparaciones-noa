                        <!-- Header -->
                        <div style="padding:16px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #444c56;">
                            <h3 style="font-size:18px;font-weight:700;color:#cdd9e5;margin:0;">
                                Orden N° <span x-text="selectedOrder?.id"></span>
                            </h3>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="activeModal = null" class="text-gray-400 hover:text-white transition p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                </button>
                                <button type="button" class="text-gray-400 hover:text-white transition p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </button>
                                <button type="button" @click="activeModal = null" class="text-gray-400 hover:text-white transition p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="p-6 overflow-y-auto flex-1 text-left">
                            <!-- Cards Row -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <!-- Client Card -->
                                <div class="bg-[#22272e] border border-gray-700/50 rounded-xl p-4 flex gap-4">
                                    <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 bg-blue-900/40 text-blue-300 rounded-full text-[10px] font-bold">Persona</span>
                                            <span class="text-gray-400 text-xs font-mono" x-text="selectedOrder?.client?.curp || selectedOrder?.client?.id"></span>
                                        </div>
                                        <div class="text-white font-bold text-base mb-1" x-text="(selectedOrder?.client?.name + ' ' + (selectedOrder?.client?.surname || '')).trim()"></div>
                                        <div class="text-gray-400 text-[11px] flex items-center gap-1.5 mb-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            <span x-text="selectedOrder?.client?.email || 'Sin correo'"></span>
                                        </div>
                                        <div class="text-gray-400 text-[11px] flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                            <span x-text="selectedOrder?.client?.phone || 'Sin teléfono'"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Equipment Card -->
                                <div class="bg-[#22272e] border border-gray-700/50 rounded-xl p-4 flex gap-4">
                                    <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <div class="mb-1">
                                            <span class="px-2 py-0.5 bg-gray-800 text-gray-300 rounded-full text-[10px] font-bold" x-text="selectedOrder?.equipment?.deviceType?.name || 'equipo'"></span>
                                        </div>
                                        <div class="text-white font-bold text-base mb-1">
                                            <span x-text="selectedOrder?.equipment?.brand?.name || ''"></span>, <span x-text="selectedOrder?.equipment?.deviceModel?.name || ''"></span>
                                        </div>
                                        <div class="text-gray-400 text-[11px] flex items-center gap-1.5 mb-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                                            <span x-text="selectedOrder?.equipment?.serial_number || 'Genérico'"></span>
                                        </div>
                                        <div class="text-gray-400 text-[11px] flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                            <span x-text="selectedOrder?.password ? '******' : 'Sin contraseña'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Middle Details -->
                            <div class="bg-[#22272e] border border-gray-700/50 rounded-xl p-5 mb-6 text-[13px] grid grid-cols-1 lg:grid-cols-2 gap-6 relative">
                                <div class="space-y-2">
                                    <div class="flex"><span class="font-bold text-gray-300 w-36 text-left">Responsable:</span> <span class="text-gray-400" x-text="selectedOrder?.responsible || '—'"></span></div>
                                    <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span class="font-bold text-gray-300 w-30">Ingresado:</span> <span class="text-gray-400 ml-1" x-text="(selectedOrder?.created_at?.split('T')[0] || '') + ' ' + (selectedOrder?.created_at ? selectedOrder.created_at.substring(11, 16) : '') + ' hs'"></span></div>
                                    <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span class="font-bold text-gray-300 w-30">Fecha prometida:</span> <span class="text-gray-400 ml-1" x-text="selectedOrder?.promised_date ? selectedOrder.promised_date.split(' ')[0] : '—'"></span></div>
                                    <div class="flex"><span class="font-bold text-gray-300 w-36 text-left">Trabajo:</span> <span class="text-gray-400" x-text="selectedOrder?.job || '—'"></span></div>
                                    <div class="flex"><span class="font-bold text-gray-300 w-36 text-left">Descripción del estado:</span> <span class="text-gray-400" x-text="selectedOrder?.diagnostic || selectedOrder?.general_description || '—'"></span></div>
                                </div>
                                <div class="space-y-2 relative">
                                    <!-- Divider between columns on desktop -->
                                    <div class="hidden lg:block absolute left-[-12px] top-0 bottom-0 w-px bg-gray-700/50"></div>
                                    <div class="flex"><span class="font-bold text-gray-300 w-32 text-left">Presupuesto:</span> <span class="text-white font-semibold" x-text="selectedOrder?.budget ? '$' + Number(selectedOrder.budget).toFixed(2) : '$0.00'"></span></div>
                                    <div class="flex"><span class="font-bold text-gray-300 w-32 text-left">Adelanto:</span> <span class="text-white font-semibold" x-text="selectedOrder?.advance ? '$' + Number(selectedOrder.advance).toFixed(2) : '$0.00'"></span></div>
                                </div>
                                
                                <!-- Action / Status Bar at bottom of details -->
                                <div class="col-span-1 lg:col-span-2 mt-4 pt-4 border-t border-gray-700/50 flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center text-[11px] font-bold overflow-hidden rounded-md border border-gray-700">
                                        <div class="bg-blue-500 text-white px-4 py-1.5 relative">Reparación<div class="absolute right-[-8px] top-0 bottom-0 w-4 overflow-hidden"><div class="absolute h-full w-full bg-blue-500 transform rotate-45 border-t border-r border-gray-700 translate-x-[-50%]"></div></div></div>
                                        <div class="bg-[#2a3038] text-gray-400 px-6 py-1.5 pl-8">Chequeo</div>
                                    </div>
                                    <div class="flex gap-2">
                                        <button class="p-2 bg-[#2a3038] hover:bg-gray-700 text-gray-300 rounded-lg border border-gray-600 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                        </button>
                                        <a :href="'/centro-de-servicios/ordenes?search=' + selectedOrder?.id" class="px-4 py-1.5 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-lg transition flex items-center gap-2">
                                            Orden
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabs Section -->
                            <div class="bg-[#22272e] border border-gray-700/50 rounded-xl overflow-hidden" x-data="{ modalTab: 'productos' }">
                                <div class="flex border-b border-gray-700/50 bg-[#2d333b]">
                                    <button @click="modalTab = 'productos'" :class="modalTab === 'productos' ? 'text-white border-b-2 border-white bg-[#22272e]' : 'text-gray-400 hover:text-gray-200'" class="px-6 py-3 text-[13px] font-bold transition">Productos/Servicios</button>
                                    <button @click="modalTab = 'notas'" :class="modalTab === 'notas' ? 'text-white border-b-2 border-white bg-[#22272e]' : 'text-gray-400 hover:text-gray-200'" class="px-6 py-3 text-[13px] font-bold transition">Notas</button>
                                    <button @click="modalTab = 'digital'" :class="modalTab === 'digital' ? 'text-white border-b-2 border-white bg-[#22272e]' : 'text-gray-400 hover:text-gray-200'" class="px-6 py-3 text-[13px] font-bold transition">Orden digital</button>
                                </div>
                                <div class="p-4 bg-[#22272e]">
                                    <div x-show="modalTab === 'productos'" x-cloak>
                                        <table class="w-full text-left text-[13px]">
                                            <thead>
                                                <tr class="text-white border-b border-gray-700/50">
                                                    <th class="py-2 font-bold w-full">Descripción</th>
                                                    <th class="py-2 font-bold text-center w-20">Cant.</th>
                                                    <th class="py-2 font-bold text-right w-24">Importe</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y text-gray-400 divide-gray-700/20">
                                                <tr><td class="py-2" colspan="3"></td></tr>
                                            </tbody>
                                        </table>
                                        <div class="mt-4 border-t border-gray-700/50 pt-3 text-[13px] font-bold text-gray-300 w-full flex flex-col items-end space-y-2">
                                            <div class="flex justify-between w-64"><span class="text-white">Subtotal</span> <span x-text="selectedOrder?.budget ? '$' + Number(selectedOrder.budget).toFixed(2) : '$0.00'"></span></div>
                                            <div class="flex justify-between w-64"><span class="text-white">Adelanto</span> <span x-text="selectedOrder?.advance ? '-$' + Number(selectedOrder.advance).toFixed(2) : '-$0.00'"></span></div>
                                            <div class="flex justify-between w-64 pt-2 border-t border-gray-700/50"><span class="text-white">Total</span> <span x-text="'$' + (Number(selectedOrder?.budget || 0) - Number(selectedOrder?.advance || 0)).toFixed(2)"></span></div>
                                        </div>
                                    </div>
                                    <div x-show="modalTab === 'notas'" x-cloak class="text-[13px] text-gray-400">No hay notas registradas.</div>
                                    <div x-show="modalTab === 'digital'" x-cloak class="text-[13px] text-gray-400">No hay orden digital disponible.</div>
                                </div>
                            </div>
                        </div>

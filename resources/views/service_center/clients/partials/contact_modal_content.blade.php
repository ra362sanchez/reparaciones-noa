                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6 w-full">
                        <h3 class="text-[18px] font-semibold text-gray-100 tracking-wide">Ficha de contacto</h3>
                        <div class="flex flex-col items-end gap-2">
                            <div class="flex items-center gap-3">
                                <a :href="'data:text/vcard;charset=utf-8,' + encodeURIComponent('BEGIN:VCARD\nVERSION:3.0\nN:'+(selectedClient.surname||'') +';'+selectedClient.name+'\nTEL:'+(selectedClient.phone||'')+'\nEMAIL:'+(selectedClient.email||'')+'\nEND:VCARD')" :download="'vcard_' + selectedClient.name + '.vcf'" class="bg-[#2a3038] hover:bg-gray-600 text-gray-300 px-3 py-1.5 rounded-lg text-xs font-medium flex items-center gap-1.5 transition border border-gray-700/50">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Vcard
                                </a>
                                <!-- WhatsApp Icon -->
                                <a :href="selectedClient.phone ? 'https://wa.me/' + selectedClient.phone.replace(/\D/g,'') : '#'" target="_blank" class="text-gray-400 hover:text-green-500 transition p-1.5 rounded-full" title="WhatsApp">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
                                </a>
                                <button @click="activeModal = null" class="text-gray-400 hover:text-white transition p-1.5 rounded-full hover:bg-gray-700/50" title="Cerrar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Client Detail Card -->
                    <div class="bg-transparent border border-gray-600/50 rounded-[24px] p-5 flex relative group w-full mb-6">
                        <!-- Edit Button Top Right inside Card -->
                        <button @click="activeModal = 'edit'" class="absolute top-4 right-4 z-10 p-[7px] rounded-full text-gray-400 hover:text-white hover:bg-gray-700 transition border border-gray-500 bg-transparent" title="Editar Cliente">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-[14px] w-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                        </button>
                        <!-- Photo Placeholder - Vertical Pill -->
                        <div class="h-[80px] w-[38px] bg-gray-100 rounded-full flex flex-col items-center justify-center flex-shrink-0 mr-4 overflow-hidden">
                            <template x-if="selectedClient.photo">
                                <img :src="'/storage/' + selectedClient.photo" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!selectedClient.photo">
                                <div class="text-gray-300 flex flex-col items-center justify-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Info -->
                        <div class="flex-1 overflow-hidden flex flex-col justify-center">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="bg-[#414853] text-gray-300 text-[11px] font-medium px-2.5 py-0.5 rounded-full" x-text="selectedClient.type || 'Persona'"></span>
                                <span class="text-gray-400 text-[12px] font-mono" x-text="selectedClient.curp || selectedClient.id"></span>
                            </div>
                            <h4 class="text-gray-100 font-bold text-[18px] leading-tight mb-3 truncate" x-text="(selectedClient.name + ' ' + (selectedClient.surname || '')).trim()"></h4>
                            <div class="text-gray-300 text-[13px] flex items-center gap-2 mb-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span class="truncate" x-text="selectedClient.email || 'No cargado'"></span>
                            </div>
                            <div class="text-gray-300 text-[13px] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="truncate" x-text="selectedClient.phone || 'No cargado'"></span>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Section (QR + Tabs) -->
                    <div class="flex gap-5 w-full items-start" x-data="{ activeTab: 'info' }">
                        <!-- QR Code dynamically generated via API -->
                        <div class="bg-white p-1.5 rounded-[12px] h-[110px] w-[110px] flex-shrink-0 flex items-center justify-center shadow-inner">
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=150x150&color=000000&bgcolor=ffffff&data=' + encodeURIComponent('BEGIN:VCARD\nVERSION:3.0\nN:'+(selectedClient.surname||'') +';'+selectedClient.name+'\nTEL:'+(selectedClient.phone||'')+'\nEMAIL:'+(selectedClient.email||'')+'\nEND:VCARD')" class="w-full h-full rounded" alt="QR" />
                        </div>
                        
                        <div class="flex-1 flex flex-col relative mt-1">
                            <!-- Tabs / Icons -->
                            <div class="flex justify-between items-end px-3 w-full h-[36px] relative z-10 bottom-[-2px]">
                                <div class="flex gap-2 items-end h-full">
                                    <!-- Info Tab -->
                                    <button @click="activeTab = 'info'" 
                                        :class="activeTab === 'info' ? 'text-white border-gray-400 bg-transparent' : 'text-gray-400 hover:text-gray-300 border-transparent'" 
                                        class="h-9 w-10 flex items-center justify-center transition border-t border-l border-r rounded-t-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                                    </button>
                                    <!-- Phone Tab -->
                                    <button @click="activeTab = 'phone'" 
                                        :class="activeTab === 'phone' ? 'text-white border-gray-400 bg-transparent' : 'text-gray-400 hover:text-gray-300 border-transparent'" 
                                        class="h-9 w-10 flex items-center justify-center transition border-t border-l border-r rounded-t-lg mb-[-1px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.496-4.196-7.092-7.092l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                    </button>
                                    <!-- Email Tab -->
                                    <button @click="activeTab = 'email'" 
                                        :class="activeTab === 'email' ? 'text-white border-gray-400 bg-transparent' : 'text-gray-400 hover:text-gray-300 border-transparent'" 
                                        class="h-9 w-10 flex items-center justify-center transition border-t border-l border-r rounded-t-lg mb-[-1px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                                    </button>
                                </div>
                                <div class="flex h-full items-end">
                                    <!-- Location / Notes Tab (Web Icon) -->
                                    <button @click="activeTab = 'web'" 
                                        :class="activeTab === 'web' ? 'text-white border-gray-400 bg-transparent' : 'text-gray-400 hover:text-gray-300 border-transparent'" 
                                        class="h-9 w-10 flex items-center justify-center transition border-t border-l border-r rounded-t-lg mb-[-1px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Box Area -->
                            <div class="border border-gray-700/50 rounded-[12px] flex items-center justify-center h-[80px] bg-[#1a1f26] relative z-0">
                                <!-- Content: Info -->
                                <div x-show="activeTab === 'info'" class="w-full h-full p-4 flex items-center justify-center text-center">
                                    <span class="text-[14px] font-medium text-white break-words overflow-hidden" x-text="selectedClient.notes || 'No posee Información adicional.'"></span>
                                </div>

                                <!-- Content: Phone -->
                                <div x-show="activeTab === 'phone'" x-cloak class="w-full h-full p-4 flex flex-col items-center justify-center text-center">
                                    <span class="text-[17px] font-semibold text-white tracking-wide" x-text="selectedClient.phone || 'No registrado'"></span>
                                    <div class="flex gap-4 mt-3" x-show="selectedClient.phone">
                                        <a :href="'tel:' + selectedClient.phone" class="text-[13px] text-gray-300 hover:text-white transition cursor-pointer">Llamar</a>
                                        <button @click="navigator.clipboard.writeText(selectedClient.phone); alert('Copiado')" class="text-[13px] text-gray-300 hover:text-white transition cursor-pointer">Copiar</button>
                                    </div>
                                </div>

                                <!-- Content: Email -->
                                <div x-show="activeTab === 'email'" x-cloak class="w-full h-full p-4 flex flex-col items-center justify-center text-center">
                                    <span class="text-[16px] font-medium text-white truncate w-[90%] tracking-wide" x-text="selectedClient.email || 'No registrado'"></span>
                                    <div class="mt-3" x-show="selectedClient.email">
                                        <a :href="'mailto:' + selectedClient.email" class="text-[13px] text-gray-300 hover:text-white transition cursor-pointer">Enviar Correo</a>
                                    </div>
                                </div>

                                <!-- Content: Web/Location -->
                                <div x-show="activeTab === 'web'" x-cloak class="w-full h-full p-4 flex items-center justify-center text-center">
                                    <span class="text-[14px] font-medium text-white tracking-wide">No posee Acceso.</span>
                                </div>
                            </div>

                        </div>
                    </div>

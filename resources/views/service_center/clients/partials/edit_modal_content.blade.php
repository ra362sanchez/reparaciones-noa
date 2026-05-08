                {{-- Header --}}
                <div class="px-6 py-4 flex items-center justify-between border-b border-gray-700/50">
                    <h3 class="text-lg font-bold text-gray-100">Editar Contacto</h3>
                    <button @click="activeModal = null" class="text-gray-500 hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-6">
                    <div class="flex gap-8 mb-6">
                        {{-- Photo Section --}}
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-32 h-32 bg-white rounded-lg flex items-center justify-center overflow-hidden border border-gray-600">
                                <template x-if="selectedClient.photo">
                                    <img :src="'/storage/' + selectedClient.photo" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!selectedClient.photo">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 opacity-30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15a2.25 2.25 0 002.25-2.25V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                                        </svg>
                                    </div>
                                </template>
                            </div>
                            <button class="w-8 h-8 rounded bg-gray-700 hover:bg-gray-600 flex items-center justify-center text-white transition active:scale-90 border border-gray-600 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                        </div>

                {{-- Fields Column --}}
                <div class="flex-1 space-y-6">
                    {{-- Row 1: Tipo, Nombre, Apellido --}}
                    <div class="flex gap-4">
                        <div class="w-[30%] relative border border-gray-600 rounded-lg bg-[#1e2329] h-[64px]">
                            <label class="absolute -top-2.5 left-3 bg-[#1e2329] px-2 text-[11px] font-bold text-gray-400 z-10">Tipo de Cliente</label>
                            <select x-model="editForm.type" class="w-full h-full bg-transparent border-none text-white text-[14px] focus:ring-0 outline-none px-4 pt-5 pb-1 cursor-pointer">
                                <option value="Persona">Persona</option>
                                <option value="Empresa">Empresa</option>
                            </select>
                        </div>
                        <div class="w-[35%] relative border border-gray-600 rounded-lg bg-[#1e2329] h-[64px]">
                            <label class="absolute -top-2.5 left-3 bg-[#1e2329] px-2 text-[11px] font-bold text-gray-400 z-10">Nombre <span class="text-red-500 font-bold">*</span></label>
                            <input type="text" x-model="editForm.name" class="w-full h-full bg-transparent border-none text-white text-[14px] focus:ring-0 outline-none px-4 pt-5 pb-1">
                        </div>
                        <div class="flex-1 relative border border-gray-600 rounded-lg bg-[#1e2329] h-[64px]">
                            <label class="absolute -top-2.5 left-3 bg-[#1e2329] px-2 text-[11px] font-bold text-gray-400 z-10">Apellido <span class="text-red-500 font-bold">*</span></label>
                            <input type="text" x-model="editForm.surname" class="w-full h-full bg-transparent border-none text-white text-[14px] focus:ring-0 outline-none px-4 pt-5 pb-1">
                        </div>
                    </div>

                    {{-- Row 2: CURP, Dirección --}}
                    <div class="flex gap-4">
                        <div class="w-[40%] relative border border-gray-600 rounded-lg bg-[#1e2329] h-[64px]">
                            <label class="absolute -top-2.5 left-3 bg-[#1e2329] px-2 text-[11px] font-bold text-gray-400 z-10">CURP <span class="text-red-500 font-bold">*</span></label>
                            <input type="text" x-model="editForm.curp" class="w-full h-full bg-transparent border-none text-white font-mono text-[14px] focus:ring-0 outline-none px-4 pt-5 pb-1 uppercase">
                        </div>
                        <div class="flex-1 relative border border-gray-600 rounded-lg bg-[#1e2329] h-[64px]">
                            <label class="absolute -top-2.5 left-3 bg-[#1e2329] px-2 text-[11px] font-bold text-gray-400 z-10">Dirección</label>
                            <input type="text" x-model="editForm.address" class="w-full h-full bg-transparent border-none text-white text-[14px] focus:ring-0 outline-none px-4 pt-5 pb-1">
                        </div>
                    </div>

                    {{-- Row 3: Nota --}}
                    <div class="relative border border-gray-600 rounded-lg bg-[#1e2329]">
                        <label class="absolute -top-2.5 left-3 bg-[#1e2329] px-2 text-[11px] font-bold text-gray-400 z-10">Nota/observación</label>
                        <textarea x-model="editForm.notes" rows="4" class="w-full bg-transparent border-none text-gray-200 text-[14px] focus:ring-0 outline-none px-4 pt-5 pb-2 resize-none"></textarea>
                    </div>
                </div>
            </div>

            {{-- Banner --}}
            <div class="bg-green-700 rounded-xl py-2.5 px-6 mb-5 text-center text-[13px] text-white shadow-lg border border-green-600/30">
                <p>El teléfono <span class="font-bold text-green-100">predeterminado</span> para envío de SMS y Whatsapp es <span class="font-bold underline text-green-500" x-text="editForm.phone"></span></p>
            </div>

                    {{-- Bottom Sections --}}
                    <div class="flex gap-10">
                        {{-- Emails --}}
                        <div class="flex-1 text-left">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-[11px] font-bold text-gray-200 uppercase tracking-wider">CORREOS ELECTRÓNICOS</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="space-y-2 mb-3">
                                <template x-if="editForm.email">
                                    <div class="flex items-center gap-2 bg-[#14181f] border border-gray-700 rounded-lg px-3 py-1.5 group">
                                        <span class="flex-1 text-[13px] text-gray-300" x-text="editForm.email"></span>
                                        <button @click="editForm.email = ''" class="text-gray-500 hover:text-red-400 p-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Phones --}}
                        <div class="flex-1 text-left">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-[11px] font-bold text-gray-200 uppercase tracking-wider">TELÉFONOS</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="space-y-2 mb-3">
                                <template x-if="editForm.phone">
                                    <div class="flex items-center gap-2 bg-[#14181f] border border-gray-700 rounded-lg px-3 py-1.5 group">
                                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                        <span class="flex-1 text-[13px] text-gray-300" x-text="editForm.phone"></span>
                                        <button @click="editForm.phone = ''" class="text-gray-500 hover:text-red-400 p-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-8 py-4 flex items-center justify-end gap-3 bg-[#14181f]/80 border-t border-gray-700/30">
                    <button @click="activeModal = null" class="px-5 py-2 text-[13px] font-bold text-gray-400 hover:text-white bg-gray-700/30 hover:bg-gray-700/50 rounded-lg transition border border-gray-600/30">
                        Cancelar
                    </button>
                    <button @click="saveClient()" :disabled="editSaving" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-[13px] font-bold rounded-lg flex items-center gap-2 transition shadow-lg shadow-blue-900/20 active:scale-95 border border-blue-500/30">
                        <svg x-show="!editSaving" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <div x-show="editSaving" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                        <span x-text="editSaving ? 'Guardando...' : 'Guardar'"></span>
                    </button>
                </div>

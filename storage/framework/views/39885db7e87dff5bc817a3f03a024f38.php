<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    <?php echo e(__('Historial de Clientes')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Centro de Servicios</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Clientes</span>
                </div>
            </div>
             <div class="flex space-x-2" x-data>
                <button @click="$dispatch('open-client-form')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuevo Cliente
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="clientPageData()" @open-client-form.window="showForm = true; resetForm()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- List Table -->
            <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">
                
                <!-- Table Header / Actions -->
                <div class="p-6 bg-gray-900 border-b border-black flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-medium text-gray-200">
                        Clientes
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <div class="relative w-full md:w-64">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="search" class="bg-gray-800 border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-10 p-2.5" placeholder="Buscar Cliente...">
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    CURP / ID
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    NOMBRE
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    APELLIDO
                                </th>
                                <th scope="col" class="px-6 py-3 text-right">
                                    ACCIONES
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="client in filteredClients" :key="client.id">
                                <tr class="bg-gray-800 border-b border-black hover:bg-gray-700 transition">
                                    <td class="px-6 py-4 font-medium text-gray-200 whitespace-nowrap flex items-center gap-2">
                                         <div @click="showContactCard(client)" class="h-8 w-8 rounded-full bg-blue-600/20 flex items-center justify-center text-xs font-bold text-blue-400 border border-blue-600/30 cursor-pointer hover:bg-blue-500/30 transition shadow-sm" title="Ver Ficha de Contacto">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                                            </svg>
                                        </div>
                                        <span x-text="client.curp || client.id"></span>
                                    </td>
                                    <td class="px-6 py-4" x-text="client.name"></td>
                                    <td class="px-6 py-4" x-text="client.surname || '—'"></td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <button @click="editClient(client)" class="p-1.5 bg-blue-600/20 text-blue-400 border border-blue-600/30 rounded-lg hover:bg-blue-600 hover:text-white transition shadow-sm" title="Editar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <button @click="confirmDelete(client)" class="p-1.5 bg-red-600/20 text-red-400 border border-red-600/30 rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <a href="<?php echo e(route('clients.activity', $client->id ?? 0)); ?>" :href="'/clientes/' + client.id + '/actividad'" class="inline-flex items-center px-3 py-1 bg-gray-700 border border-black rounded-md font-semibold text-xs text-gray-200 uppercase tracking-widest hover:bg-gray-600 hover:text-white transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Historial
                                        </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ============ MODAL: Ficha de Contacto ============ -->
            <div x-show="showContactCardModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);" @click="showContactCardModal = false"></div>
                
                <div x-show="showContactCardModal"
                    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-[95%] max-w-[850px] bg-[#1e2329] border border-gray-700/50 rounded-2xl shadow-2xl overflow-hidden z-10 p-7">

                    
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
                                <button @click="showContactCardModal = false" class="text-gray-400 hover:text-white transition p-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Client Detail Card -->
                    <div class="bg-transparent border border-gray-600/50 rounded-[24px] p-5 flex relative group w-full mb-6">
                        <!-- Edit Button Top Right inside Card -->
                        <button @click="showContactCardModal = false; editClient(selectedClient)" class="absolute top-4 right-4 z-10 p-[7px] rounded-full text-gray-400 hover:text-white hover:bg-gray-700 transition border border-gray-500 bg-transparent" title="Editar Cliente">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-[14px] w-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                        </button>
                        <!-- Photo Placeholder - Vertical Pill -->
                        <div class="h-[100px] w-[46px] bg-white rounded-full flex flex-col items-center justify-center flex-shrink-0 mr-5 overflow-hidden">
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
                    <div class="flex gap-6 w-full" x-data="{ activeTab: 'web' }">
                        <!-- QR Code dynamically generated via API -->
                        <div class="bg-white p-2 rounded-[16px] h-[160px] w-[160px] flex-shrink-0 flex items-center justify-center shadow-inner">
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=250x250&color=000000&bgcolor=ffffff&data=' + encodeURIComponent('BEGIN:VCARD\nVERSION:3.0\nN:'+(selectedClient.surname||'') +';'+selectedClient.name+'\nTEL:'+(selectedClient.phone||'')+'\nEMAIL:'+(selectedClient.email||'')+'\nEND:VCARD')" class="w-full h-full rounded-lg" alt="QR" />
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
                            <div class="border border-gray-300 rounded-[16px] flex items-center justify-center h-[120px] bg-transparent relative z-0">
                                <!-- Content: Info -->
                                <div x-show="activeTab === 'info'" class="w-full h-full p-4 flex items-center justify-center text-center">
                                    <span class="text-[14px] font-medium text-white break-words overflow-hidden" x-text="selectedClient.notes || 'No hay información adicional.'"></span>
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

                </div>
            </div>

            <!-- ============ MODAL: Confirmar Eliminación ============ -->

            <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
                <div class="fixed inset-0" style="background:rgba(0,0,0,0.8);" @click="showDeleteModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-sm z-10"
                         style="background:#1e293b;border-radius:16px;border:1px solid #374151;box-shadow:0 25px 60px rgba(0,0,0,0.6);"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100">

                        <div style="padding:24px;text-align:center;">
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(220,38,38,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;color:#f87171;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <h3 style="font-size:18px;font-weight:700;color:#f1f5f9;margin:0 0 8px;">Eliminar Cliente</h3>
                            <p style="color:#9ca3af;font-size:14px;margin:0 0 6px;">¿Eliminar al cliente:</p>
                            <p style="color:#f87171;font-size:15px;font-weight:600;margin:0 0 20px;" x-text="deletingClient.name + ' ' + (deletingClient.surname || '')"></p>
                            <p style="color:#6b7280;font-size:13px;margin:0 0 24px;">Esta acción no se puede deshacer.</p>
                            <div style="display:flex;gap:12px;justify-content:center;">
                                <button @click="showDeleteModal = false" style="padding:10px 24px;background:#374151;border:1px solid #4b5563;color:#d1d5db;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">Cancelar</button>
                                <button @click="deleteClient()" style="padding:10px 24px;background:#dc2626;border:none;color:#fff;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 14px rgba(220,38,38,0.3);">Sí, eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ MODAL: Crear/Editar Cliente ============ -->
            <div x-show="showForm" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showForm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showForm = false"></div>
                    
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                    
                    <div x-show="showForm" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95" 
                         class="inline-block align-middle bg-gray-900 rounded-2xl text-left shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full border border-gray-800 overflow-hidden">
                        
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-gray-800/50 flex justify-between items-center bg-gray-900">
                            <h3 class="text-sm font-black text-white uppercase tracking-[0.2em]" x-text="isEditing ? 'Editar Cliente' : 'Nuevo Cliente'"></h3>
                            <button @click="showForm = false" class="text-gray-500 hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="p-8 bg-gray-900 max-h-[calc(100vh-200px)] overflow-y-auto">
                            <div class="flex flex-col md:flex-row gap-8">
                                <!-- Photo Section -->
                                <div class="flex flex-col items-center gap-4 flex-shrink-0">
                                    <div class="w-32 h-32 bg-gray-800 rounded-2xl border-2 border-dashed border-gray-700 flex items-center justify-center cursor-pointer relative overflow-hidden group hover:border-blue-500 transition-colors" @click="$refs.clientPhoto.click()">
                                        <template x-if="photoPreview">
                                            <img :src="photoPreview" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!photoPreview">
                                            <div class="flex flex-col items-center text-gray-600 group-hover:text-blue-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                <span class="text-[10px] font-black uppercase tracking-widest">Foto</span>
                                            </div>
                                        </template>
                                        <div class="absolute inset-0 bg-blue-600/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <span class="text-white text-[10px] font-black uppercase tracking-[0.2em] bg-blue-600 px-3 py-1 rounded-full">Cambiar</span>
                                        </div>
                                    </div>
                                    <input type="file" x-ref="clientPhoto" @change="handlePhotoChange" class="hidden" accept="image/*">
                                    <button type="button" @click="$refs.clientPhoto.click()" class="text-[10px] font-black text-blue-400 hover:text-blue-300 uppercase tracking-widest transition-colors">Subir Fotografía</button>
                                </div>

                                <!-- Fields Section -->
                                <div class="flex-1 space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="relative group">
                                            <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-400 transition-colors">Tipo</label>
                                            <select x-model="form.type" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner appearance-none cursor-pointer">
                                                <option value="Persona">Persona</option>
                                                <option value="Empresa">Empresa</option>
                                            </select>
                                        </div>
                                        <div class="relative group">
                                            <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-400 transition-colors">Nombre <span class="text-red-500">*</span></label>
                                            <input type="text" x-model="form.name" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner">
                                        </div>
                                        <div class="relative group">
                                            <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-400 transition-colors">Apellido</label>
                                            <input type="text" x-model="form.surname" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="relative group">
                                            <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-400 transition-colors">Teléfono</label>
                                            <input type="text" x-model="form.phone" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner">
                                        </div>
                                        <div class="relative group">
                                            <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-400 transition-colors">Email</label>
                                            <input type="email" x-model="form.email" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 h-12 px-4 outline-none transition-all shadow-inner">
                                        </div>
                                    </div>

                                    <div class="relative group">
                                        <label class="absolute -top-2 left-3 px-2 bg-gray-900 text-[10px] font-bold text-gray-500 uppercase tracking-widest z-10 group-focus-within:text-blue-400 transition-colors">Notas</label>
                                        <textarea x-model="form.notes" rows="3" class="w-full bg-gray-800 border border-gray-700 rounded-xl text-gray-200 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 p-4 outline-none transition-all shadow-inner resize-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 border-t border-gray-800/50 flex justify-end gap-3 bg-gray-900/50 rounded-b-2xl">
                            <button type="button" @click="showForm = false" class="px-6 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-400 font-black uppercase text-[10px] tracking-widest rounded-xl transition-all border border-gray-700">
                                Cancelar
                            </button>
                            <button type="button" @click="saveClient()" :disabled="saving" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition-all shadow-lg shadow-blue-900/20 active:scale-95 disabled:opacity-50 flex items-center gap-2">
                                <template x-if="!saving">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                        <span x-text="isEditing ? 'Actualizar' : 'Guardar'"></span>
                                    </div>
                                </template>
                                <template x-if="saving">
                                    <div class="flex items-center gap-2">
                                        <svg class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        <span>Guardando...</span>
                                    </div>
                                </template>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function clientPageData() {
            return {
                showForm: false,
                showDeleteModal: false,
                showContactCardModal: false,
                selectedClient: {},
                saving: false,
                showContactCard(client) {
                    this.selectedClient = client;
                    this.showContactCardModal = true;
                },
                isEditing: false,
                editId: null,
                deletingClient: {},
                search: '',
                photoPreview: null,
                clients: <?php echo json_encode($clients, 15, 512) ?>,
                form: {
                    type: 'Persona',
                    name: '',
                    surname: '',
                    phone: '',
                    email: '',
                    notes: ''
                },
                get filteredClients() {
                    if (!this.search) return this.clients;
                    const s = this.search.toLowerCase();
                    return this.clients.filter(c => 
                        c.name.toLowerCase().includes(s) || 
                        (c.surname && c.surname.toLowerCase().includes(s)) ||
                        (c.curp && c.curp.toLowerCase().includes(s)) ||
                        (c.phone && c.phone.replace(/\D/g,'').includes(s.replace(/\D/g,'')))
                    );
                },
                resetForm() {
                    this.isEditing = false;
                    this.showDeleteModal = false;
                    this.editId = null;
                    this.deletingClient = {};
                    this.photoPreview = null;
                    this.form = {
                        type: 'Persona',
                        name: '',
                        surname: '',
                        phone: '',
                        email: '',
                        notes: ''
                    };
                    const fileInput = document.querySelector('input[type="file"]');
                    if (fileInput) fileInput.value = '';
                },
                handlePhotoChange(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => { this.photoPreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                },
                editClient(client) {
                    this.resetForm();
                    this.isEditing = true;
                    this.editId = client.id;
                    this.showForm = true;
                    if (client.photo) this.photoPreview = `/storage/${client.photo}`;
                    
                    this.form.type = client.type || 'Persona';
                    this.form.name = client.name;
                    this.form.surname = client.surname || '';
                    this.form.phone = client.phone || '';
                    this.form.email = client.email || '';
                    this.form.notes = client.notes || '';
                },
                async saveClient() {
                    if (!this.form.name) {
                        alert('El nombre es obligatorio');
                        return;
                    }

                    this.saving = true;
                    const formData = new FormData();
                    Object.keys(this.form).forEach(key => formData.append(key, this.form[key]));
                    
                    const fileInput = document.querySelector('input[type="file"]');
                    if (fileInput && fileInput.files[0]) {
                        formData.append('photo', fileInput.files[0]);
                    }

                    if (this.isEditing) {
                        formData.append('_method', 'PUT');
                    }

                    const url = this.isEditing ? `/agenda/clientes/${this.editId}` : '<?php echo e(route('agenda.clients.store')); ?>';

                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            if (this.isEditing) {
                                const index = this.clients.findIndex(c => c.id == this.editId);
                                if (index !== -1) this.clients[index] = data.client;
                            } else {
                                this.clients.unshift(data.client);
                            }
                            this.showForm = false;
                            this.resetForm();
                        } else {
                            alert(data.message || 'Error al guardar el cliente');
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Error de red al intentar guardar');
                    } finally {
                        this.saving = false;
                    }
                },
                confirmDelete(client) {
                    this.deletingClient = client;
                    this.showDeleteModal = true;
                },
                async deleteClient() {
                    const id = this.deletingClient.id;
                    try {
                        const response = await fetch(`/agenda/clientes/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            }
                        });
                        if (response.ok) {
                            this.clients = this.clients.filter(c => c.id != id);
                            this.showDeleteModal = false;
                        } else {
                            alert('Error al eliminar el cliente');
                        }
                    } catch (e) { alert('Error de red'); }
                }
            };
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/service_center/clients/index.blade.php ENDPATH**/ ?>
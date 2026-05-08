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
    <style>[x-cloak]{display:none!important}</style>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                    <?php echo e(__('Mantenimientos Preventivos')); ?>

                </h2>
                <div class="text-sm text-gray-400 mt-1">
                    <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-500">Principal</a>
                    <span class="mx-1">›</span>
                    <span>Centro de Servicios</span>
                    <span class="mx-1">›</span>
                    <span class="text-yellow-500">Preventivos</span>
                </div>
            </div>
            <div class="flex space-x-2">
                <button x-data @click="$dispatch('open-preventivo-form')"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuevo Preventivo
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="preventivosData()"
         @open-preventivo-form.window="resetForm(); showModal = true"
         @keydown.escape.window="resetForm(); showModal = false">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <!-- Estado Card -->
                <div class="bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-black p-4 flex items-center gap-4">
                    <div class="p-3 rounded-full mr-1 flex-shrink-0"
                        :class="preventives.length === 0 ? 'bg-green-500 bg-opacity-20' : 'bg-green-500 bg-opacity-20'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wide">Estado</div>
                        <div class="text-sm font-bold text-white leading-tight">
                            ¡Todo en orden!
                            <span x-show="preventives.length > 0"
                                class="text-blue-400 font-semibold cursor-pointer hover:underline"
                                x-text="preventives.length + (preventives.length === 1 ? ' Próximo' : ' Próximos')">
                            </span>
                            <span x-show="preventives.length === 0" class="text-gray-500 font-normal text-xs">Sin registros</span>
                        </div>
                    </div>
                </div>

                <!-- Total de preventivos Card -->
                <div class="bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-black p-4 flex items-center gap-4">
                    <div class="p-3 rounded-full bg-gray-700 mr-1 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wide">Total de preventivos</div>
                        <div class="text-sm font-bold leading-tight">
                            <span class="text-blue-400 cursor-pointer hover:underline"
                                x-text="preventives.length + (preventives.length === 1 ? ' Pendiente' : ' Pendientes')">
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Equipos Card -->
                <div class="bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-black p-4 flex items-center gap-4">
                    <div class="p-3 rounded-full bg-gray-700 mr-1 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wide">Equipos</div>
                        <div class="text-sm font-bold leading-tight">
                            <span class="text-blue-400 cursor-pointer hover:underline"
                                x-text="uniqueEquipmentCount + (uniqueEquipmentCount === 1 ? ' Equipo' : ' Equipos')">
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabs -->
            <div class="mb-4 border-b border-black">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
                    <li class="mr-2">
                        <button class="inline-block p-4 rounded-t-lg border-b-2 border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Vencidos
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-btn-pendientes" onclick="switchPrevTab('pendientes')" class="inline-block p-4 rounded-t-lg border-b-2 border-gray-300 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Pendientes
                        </button>
                    </li>
                    <li class="mr-2">
                        <button id="tab-btn-ejecucion" onclick="switchPrevTab('ejecucion')" class="inline-block p-4 rounded-t-lg border-b-2 flex items-center gap-1 border-transparent text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            En ejecución
                        </button>
                    </li>
                </ul>
            </div>

            <div id="tab-pendientes-content" class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">

                <!-- Table Header / Actions -->
                <div class="p-6 bg-gray-900 border-b border-black flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-lg font-medium text-gray-200">
                        Pendientes
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <div class="relative w-full md:w-64">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" class="bg-gray-800 border-black text-gray-200 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full pl-10 p-2.5" placeholder="Buscar [ENTER]">
                        </div>
                        <?php if (isset($component)) { $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toolbar-icons','data' => ['exportRoute' => 'preventives.export']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toolbar-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exportRoute' => 'preventives.export']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3)): ?>
<?php $attributes = $__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3; ?>
<?php unset($__attributesOriginalfdfe3ce84282bdec05ba8ee464ffbed3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3)): ?>
<?php $component = $__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3; ?>
<?php unset($__componentOriginalfdfe3ce84282bdec05ba8ee464ffbed3); ?>
<?php endif; ?>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    <div class="flex items-center">FECHA
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    <div class="flex items-center">CLIENTE
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    <div class="flex items-center">SERIE/IMEI
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    <div class="flex items-center">EQUIPO
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 cursor-pointer hover:text-white">
                                    <div class="flex items-center">DESCRIPCIÓN
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 text-center">AUTO</th>
                                <th scope="col" class="px-6 py-3 text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="preventives.length === 0">
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400 bg-gray-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                        Ningún dato disponible
                                    </td>
                                </tr>
                            </template>
                            <template x-for="p in preventives" :key="p.id">
                                <tr class="border-b border-gray-700 hover:bg-gray-750 transition-colors" style="hover:background:#1f2937;">
                                    
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-shrink-0 w-7 h-7 rounded bg-gray-700 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <span class="text-gray-300 text-sm" x-text="p.maintenance_date"></span>
                                        </div>
                                    </td>
                                    
                                    <td class="px-4 py-3 text-gray-300 text-sm" x-text="p.client_name"></td>
                                    
                                    <td class="px-4 py-3 text-gray-300 text-sm font-mono" x-text="p.serial_number"></td>
                                    
                                    <td class="px-4 py-3 text-gray-300 text-sm" x-text="p.brand_model"></td>
                                    
                                    <td class="px-4 py-3 text-gray-300 text-sm max-w-xs" x-text="p.job"></td>
                                    
                                    <td class="px-4 py-3 text-center">
                                        <span
                                            :class="p.auto_schedule ? 'bg-green-500' : 'bg-gray-500'"
                                            class="inline-block w-3 h-3 rounded-full"
                                            :title="p.auto_schedule ? 'Auto agenda activa' : 'Sin auto agenda'"
                                        ></span>
                                    </td>
                                    
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-1">
                                            
                                            <button type="button" title="Crear orden de trabajo"
                                                @click.prevent="window._playPrev({id:p.id,client_id:p.client_id,client_name:p.client_name,equipment_id:p.equipment_id,serial_number:p.serial_number,brand_model:p.brand_model,job:p.job,start_date:p.start_date,maintenance_date:p.maintenance_date,years:p.years,months:p.months,days:p.days,auto_schedule:p.auto_schedule})"
                                                class="p-1.5 rounded text-gray-400 hover:text-green-400 hover:bg-gray-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </button>
                                            
                                            <button type="button" title="Ver detalle"
                                                @click.prevent="window._viewPrev({id:p.id,client_id:p.client_id,client_name:p.client_name,equipment_id:p.equipment_id,serial_number:p.serial_number,brand_model:p.brand_model,job:p.job,start_date:p.start_date,maintenance_date:p.maintenance_date,maintenance_date_raw:p.maintenance_date_raw,years:p.years,months:p.months,days:p.days,fixed:p.fixed,auto_schedule:p.auto_schedule})"
                                                class="p-1.5 rounded text-gray-400 hover:text-blue-400 hover:bg-gray-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            
                                            <button type="button" title="Editar"
                                                @click.prevent="window._editPrev({id:p.id,client_id:p.client_id,equipment_id:p.equipment_id,job:p.job,start_date:p.start_date,maintenance_date_raw:p.maintenance_date_raw,years:p.years,months:p.months,days:p.days,auto_schedule:p.auto_schedule})"
                                                class="p-1.5 rounded text-gray-400 hover:text-yellow-400 hover:bg-gray-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            
                                            <button type="button" title="Eliminar"
                                                @click.prevent="window._delPrev({id:p.id,client_name:p.client_name,job:p.job})"
                                                class="p-1.5 rounded text-gray-400 hover:text-red-400 hover:bg-gray-700 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div id="tab-ejecucion-content" style="display:none;" class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-black">
                <div class="p-6 bg-gray-900 border-b border-black flex justify-between items-center">
                    <div class="text-lg font-medium text-gray-200 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        En ejecución
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-gray-800 border-b border-black">
                            <tr>
                                <th class="px-4 py-3 w-8"></th>
                                <th class="px-4 py-3">CLIENTE</th>
                                <th class="px-4 py-3">SERIE/IMEI</th>
                                <th class="px-4 py-3">EQUIPO</th>
                                <th class="px-4 py-3">DESCRIPCIÓN</th>
                                <th class="px-4 py-3 text-center">ORDEN Nº</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $inProgressData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors">
                                <td class="px-4 py-3"><div class="w-3 h-3 rounded-sm bg-green-500"></div></td>
                                <td class="px-4 py-3 font-medium text-gray-200"><?php echo e($row['client_name']); ?></td>
                                <td class="px-4 py-3 font-mono text-xs text-gray-400"><?php echo e($row['serial_number']); ?></td>
                                <td class="px-4 py-3 text-gray-300"><?php echo e($row['equipment']); ?></td>
                                <td class="px-4 py-3 text-gray-400"><?php echo e($row['description']); ?></td>
                                <td class="px-4 py-3 text-center text-gray-200 font-bold"><?php echo e($row['order_id']); ?></td>
                                <td class="px-4 py-3">
                                    <a href="/ordenes" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded-lg transition-colors">
                                        Orden
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <p class="font-medium text-sm">No hay preventivos en ejecución</p>
                                    <p class="text-xs mt-1 text-gray-600">Cuando una orden relacionada pase a área Reparación aparecerá aquí</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ============ MODAL: Agregar Preventivo ============ -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0" style="background:rgba(0,0,0,0.85);" @click="resetForm(); showModal = false"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-2xl z-10"
                     style="background:#1e293b;border-radius:12px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 transform scale-100"
                     x-transition:leave-end="opacity-0 transform scale-95">

                    <!-- Header -->
                    <div style="padding:16px 24px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;background:#1e293b;border-radius:12px 12px 0 0;">
                        <h3 style="font-size:18px;font-weight:700;color:#f8fafc;margin:0;">Agregar Preventivo</h3>
                        <button type="button" @click="resetForm(); showModal = false" style="color:#94a3b8;border:none;background:none;cursor:pointer;padding:4px;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div style="padding:24px;background:#1e293b;max-height:calc(100vh - 200px);overflow-y:auto;">

                        <!-- Cliente + Equipo Row -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

                            <!-- Cliente -->
                            <div>
                                <label style="display:block;font-size:12px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Cliente <span style="color:#ef4444;">*</span>
                                </label>
                                <div style="display:flex;gap:8px;">
                                    <div style="position:relative;flex:1;">
                                        <span style="position:absolute;inset-y:0;left:0;padding-left:10px;display:flex;align-items:center;pointer-events:none;">
                                            <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        </span>
                                        <select x-model="form.client_id"
                                            style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px 8px 32px;outline:none;appearance:none;">
                                            <option value="">Buscar por nombre o CURP</option>
                                            <template x-for="c in clients" :key="c.id">
                                                <option :value="c.id" x-text="c.name + ' ' + (c.surname || '')"></option>
                                            </template>
                                        </select>
                                        <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                            <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </span>
                                    </div>
                                    <button type="button"
                                        @click="openClientModal()"
                                        style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 12px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;display:flex;align-items:center;gap:4px;"
                                        onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                        <svg style="width:12px;height:12px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Crear
                                    </button>
                                </div>
                            </div>

                            <!-- Equipo -->
                            <div>
                                <label style="display:block;font-size:12px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Equipo <span style="color:#ef4444;">*</span>
                                </label>
                                <div style="display:flex;gap:8px;">
                                    <div style="position:relative;flex:1;">
                                        <span style="position:absolute;inset-y:0;left:0;padding-left:10px;display:flex;align-items:center;pointer-events:none;">
                                            <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        </span>
                                        <select x-model="form.equipment_id"
                                            style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px 8px 32px;outline:none;appearance:none;">
                                            <option value="">Buscar por serie/imei</option>
                                            <template x-for="eq in filteredEquipment" :key="eq.id">
                                                <option :value="eq.id" x-text="(eq.brand_name || '') + ' ' + (eq.model_name || '') + ' (' + (eq.serial_number || '') + ')'"></option>
                                            </template>
                                        </select>
                                        <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                            <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </span>
                                    </div>
                                    <button type="button"
                                        @click="openEquipmentModal()"
                                        style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 12px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;display:flex;align-items:center;gap:4px;"
                                        onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                                        <svg style="width:12px;height:12px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Crear
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Trabajo (textarea) -->
                        <div style="margin-bottom:20px;border:1px solid #334155;border-radius:8px;padding:12px 16px;position:relative;">
                            <label style="position:absolute;top:-10px;left:12px;font-size:12px;font-weight:700;color:#f8fafc;background:#1e293b;padding:0 6px;display:flex;align-items:center;gap:6px;">
                                Trabajo <span style="color:#ef4444;">*</span>
                                <svg style="width:13px;height:13px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                            </label>
                            <textarea x-model="form.job" rows="4" placeholder="Trabajo a realizar"
                                style="width:100%;background:transparent;border:none;color:#f8fafc;font-size:13px;outline:none;resize:none;padding-top:4px;">
                            </textarea>
                        </div>

                        <!-- Fecha inicio / Fijar / Años / Meses / Días / Fecha Mantenimiento -->
                        <div style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:16px;margin-bottom:20px;">

                            <!-- Fecha de Inicio -->
                            <div style="min-width:150px;">
                                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Fecha de Inicio <span style="color:#ef4444;">*</span>
                                </label>
                                <div style="position:relative;">
                                    <input type="date" x-model="form.start_date"
                                        style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 12px;outline:none;color-scheme:dark;">
                                </div>
                            </div>

                            <!-- Fijar toggle -->
                            <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
                                <label style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;">Fijar</label>
                                <div style="display:flex;align-items:center;gap:6px;">
                                    <button type="button" @click="form.fixed = !form.fixed"
                                        :style="form.fixed ? 'background:#3b82f6;' : 'background:#475569;'"
                                        style="width:42px;height:22px;border-radius:999px;border:none;cursor:pointer;position:relative;transition:background 0.2s;">
                                        <span :style="form.fixed ? 'left:22px;' : 'left:2px;'"
                                            style="position:absolute;top:2px;width:18px;height:18px;background:white;border-radius:50%;transition:left 0.2s;"></span>
                                    </button>
                                    <span style="font-size:12px;color:#94a3b8;" x-text="form.fixed ? 'Sí' : 'No'"></span>
                                </div>
                            </div>

                            <!-- Años -->
                            <div>
                                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.5px;">Años</label>
                                <div style="position:relative;">
                                    <select x-model="form.years"
                                        style="background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 28px 7px 10px;outline:none;appearance:none;min-width:64px;">
                                        <template x-for="n in 6" :key="n-1">
                                            <option :value="n-1" x-text="n-1"></option>
                                        </template>
                                    </select>
                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </div>
                            </div>

                            <!-- Meses -->
                            <div>
                                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.5px;">Meses</label>
                                <div style="position:relative;">
                                    <select x-model="form.months"
                                        style="background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 28px 7px 10px;outline:none;appearance:none;min-width:64px;">
                                        <template x-for="n in 13" :key="n-1">
                                            <option :value="n-1" x-text="n-1"></option>
                                        </template>
                                    </select>
                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </div>
                            </div>

                            <!-- Días -->
                            <div>
                                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.5px;">Días</label>
                                <div style="position:relative;">
                                    <select x-model="form.days"
                                        style="background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 28px 7px 10px;outline:none;appearance:none;min-width:64px;">
                                        <template x-for="n in 32" :key="n-1">
                                            <option :value="n-1" x-text="n-1"></option>
                                        </template>
                                    </select>
                                    <span style="position:absolute;inset-y:0;right:0;padding-right:8px;display:flex;align-items:center;pointer-events:none;">
                                        <svg style="width:12px;height:12px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </div>
                            </div>

                            <!-- Fecha de Mantenimiento -->
                            <div style="min-width:160px;">
                                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Fecha de Mantenimiento <span style="color:#ef4444;">*</span>
                                </label>
                                <input type="date" x-model="form.maintenance_date"
                                    style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 12px;outline:none;color-scheme:dark;">
                            </div>
                        </div>

                        <!-- Auto agenda toggle -->
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
                            <button type="button" @click="form.auto_schedule = !form.auto_schedule"
                                :style="form.auto_schedule ? 'background:#3b82f6;' : 'background:#475569;'"
                                style="width:42px;height:22px;border-radius:999px;border:none;cursor:pointer;position:relative;transition:background 0.2s;flex-shrink:0;">
                                <span :style="form.auto_schedule ? 'left:22px;' : 'left:2px;'"
                                    style="position:absolute;top:2px;width:18px;height:18px;background:white;border-radius:50%;transition:left 0.2s;"></span>
                            </button>
                            <span style="font-size:13px;color:#cbd5e1;font-weight:500;">Auto agenda <span style="font-size:11px;color:#64748b;">(Automático)</span></span>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div style="padding:16px 24px;border-top:1px solid #334155;background:#1e293b;border-radius:0 0 12px 12px;display:flex;justify-content:flex-end;gap:12px;">
                        <button type="button" @click="resetForm(); showModal = false"
                            style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:8px 20px;font-size:14px;font-weight:500;cursor:pointer;"
                            onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#334155'">
                            Cancelar
                        </button>
                        <button type="button" @click="savePreventivo()"
                            :disabled="saving"
                            style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 24px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 6px -1px rgba(59,130,246,0.3);"
                            onmouseover="if(!this.disabled) this.style.background='#2563eb'" onmouseout="if(!this.disabled) this.style.background='#3b82f6'">
                            <span x-show="!saving">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;display:inline;margin-right:6px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Guardar
                            </span>
                            <span x-show="saving">Guardando...</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>

    
    <div x-show="showClientModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto">
        <div class="fixed inset-0" style="background:rgba(0,0,0,0.75);" @click="showClientModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md z-10" style="background:#1e293b;border-radius:12px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.6);">
                <div style="padding:14px 20px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
                    <h3 style="font-size:16px;font-weight:700;color:#f8fafc;margin:0;">Crear Cliente</h3>
                    <button @click="showClientModal = false" style="color:#94a3b8;background:none;border:none;cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div style="padding:20px;display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div style="grid-column:1/-1;">
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Tipo <span style="color:#ef4444;">*</span></label>
                        <select x-model="clientForm.type" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                            <option value="Persona">Persona</option>
                            <option value="Empresa">Empresa</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Nombre <span style="color:#ef4444;">*</span></label>
                        <input type="text" x-model="clientForm.name" placeholder="Nombre" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Apellido</label>
                        <input type="text" x-model="clientForm.surname" placeholder="Apellido" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Teléfono</label>
                        <input type="text" x-model="clientForm.phone" placeholder="Teléfono" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Email</label>
                        <input type="email" x-model="clientForm.email" placeholder="correo@ejemplo.com" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                </div>
                <div style="padding:14px 20px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:10px;">
                    <button @click="showClientModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:7px 18px;font-size:13px;cursor:pointer;" onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#334155'">Cancelar</button>
                    <button @click="saveClient()" :disabled="savingClient" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:7px 20px;font-size:13px;font-weight:600;cursor:pointer;" onmouseover="if(!this.disabled) this.style.background='#2563eb'" onmouseout="if(!this.disabled) this.style.background='#3b82f6'">
                        <span x-show="!savingClient">Guardar Cliente</span><span x-show="savingClient">Guardando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <div x-show="showEquipmentModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto">
        <div class="fixed inset-0" style="background:rgba(0,0,0,0.75);" @click="showEquipmentModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md z-10" style="background:#1e293b;border-radius:12px;border:1px solid #334155;box-shadow:0 25px 50px -12px rgba(0,0,0,0.6);">
                <div style="padding:14px 20px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
                    <h3 style="font-size:16px;font-weight:700;color:#f8fafc;margin:0;">Crear Equipo</h3>
                    <button @click="showEquipmentModal = false" style="color:#94a3b8;background:none;border:none;cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div style="padding:20px;display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Marca <span style="color:#ef4444;">*</span></label>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <select x-model="equipmentForm.brand_id" @change="loadModels()" style="flex:1;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                <option value="">Seleccionar...</option>
                                <template x-for="b in brands" :key="b.id"><option :value="b.id" x-text="b.name"></option></template>
                            </select>
                            <button type="button" @click="showNewBrand = !showNewBrand"
                                style="flex-shrink:0;background:#1e3a5f;color:#60a5fa;border:1px solid #334155;border-radius:6px;padding:6px 8px;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;"
                                title="Crear nueva marca">+ Marca</button>
                        </div>
                        
                        <div x-show="showNewBrand" style="margin-top:8px;display:flex;gap:6px;">
                            <input type="text" x-model="newBrandName" placeholder="Nombre de la marca"
                                style="flex:1;background:#0f172a;border:1px solid #3b82f6;color:#f8fafc;font-size:12px;border-radius:6px;padding:6px 10px;outline:none;">
                            <button type="button" @click="createBrand()"
                                style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:6px 12px;font-size:12px;font-weight:700;cursor:pointer;">Guardar</button>
                            <button type="button" @click="showNewBrand = false; newBrandName = ''"
                                style="background:#475569;color:white;border:none;border-radius:6px;padding:6px 10px;font-size:12px;cursor:pointer;">✕</button>
                        </div>
                    </div>

                    
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Modelo <span style="color:#ef4444;">*</span></label>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <select x-model="equipmentForm.device_model_id" style="flex:1;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                                <option value="">Seleccionar...</option>
                                <template x-for="m in brandModels" :key="m.id"><option :value="m.id" x-text="m.name"></option></template>
                            </select>
                            <button type="button" @click="showNewModel = !showNewModel" :disabled="!equipmentForm.brand_id"
                                style="flex-shrink:0;background:#1e3a5f;color:#60a5fa;border:1px solid #334155;border-radius:6px;padding:6px 8px;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;"
                                :title="equipmentForm.brand_id ? 'Crear nuevo modelo' : 'Selecciona primero una marca'">+ Modelo</button>
                        </div>
                        
                        <div x-show="showNewModel && equipmentForm.brand_id" style="margin-top:8px;display:flex;gap:6px;">
                            <input type="text" x-model="newModelName" placeholder="Nombre del modelo"
                                style="flex:1;background:#0f172a;border:1px solid #3b82f6;color:#f8fafc;font-size:12px;border-radius:6px;padding:6px 10px;outline:none;">
                            <button type="button" @click="createModel()"
                                style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:6px 12px;font-size:12px;font-weight:700;cursor:pointer;">Guardar</button>
                            <button type="button" @click="showNewModel = false; newModelName = ''"
                                style="background:#475569;color:white;border:none;border-radius:6px;padding:6px 10px;font-size:12px;cursor:pointer;">✕</button>
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Tipo <span style="color:#ef4444;">*</span></label>
                        <select x-model="equipmentForm.device_type_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                            <option value="">Seleccionar...</option>
                            <template x-for="t in deviceTypes" :key="t.id"><option :value="t.id" x-text="t.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">
                            Serie / IMEI
                            
                            <span style="margin-left:8px;display:inline-flex;align-items:center;gap:5px;font-weight:500;color:#64748b;">
                                <span x-text="hasImei ? 'Tiene IMEI' : 'Sin IMEI (Genérico)'" style="font-size:10px;"></span>
                                <button type="button" @click="toggleImei()"
                                    :style="hasImei
                                        ? 'background:#3b82f6;justify-content:flex-end;'
                                        : 'background:#475569;justify-content:flex-start;'"
                                    style="width:32px;height:17px;border-radius:999px;border:none;cursor:pointer;display:inline-flex;align-items:center;padding:2px;transition:background 0.2s;">
                                    <span style="width:13px;height:13px;border-radius:50%;background:white;display:block;"></span>
                                </button>
                            </span>
                        </label>
                        <input type="text" x-model="equipmentForm.serial_number"
                            :disabled="!hasImei"
                            :placeholder="hasImei ? 'Número de serie o IMEI' : 'GENERICO (automático)'"
                            :style="!hasImei ? 'opacity:0.45;cursor:not-allowed;' : ''"
                            style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                    <div style="grid-column:1/-1;">
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:5px;text-transform:uppercase;">Cliente <span style="color:#ef4444;">*</span></label>
                        <select x-model="equipmentForm.client_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;">
                            <option value="">Seleccionar cliente...</option>
                            <template x-for="c in clients" :key="c.id"><option :value="c.id" x-text="c.name + ' ' + (c.surname || '')"></option></template>
                        </select>
                    </div>
                </div>
                <div style="padding:14px 20px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:10px;">
                    <button @click="showEquipmentModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:7px 18px;font-size:13px;cursor:pointer;" onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#334155'">Cancelar</button>
                    <button @click="saveEquipment()" :disabled="savingEquipment" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:7px 20px;font-size:13px;font-weight:600;cursor:pointer;" onmouseover="if(!this.disabled) this.style.background='#2563eb'" onmouseout="if(!this.disabled) this.style.background='#3b82f6'">
                        <span x-show="!savingEquipment">Guardar Equipo</span><span x-show="savingEquipment">Guardando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    </div>

    
    <div x-show="showSuccess" x-cloak
        class="fixed inset-0 z-[70] flex items-center justify-center"
        style="background:rgba(0,0,0,0.55);"
        @click.self="showSuccess = false">

        <div x-show="showSuccess"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-75"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-75"
            style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);border:1px solid #334155;border-radius:16px;padding:40px 48px;text-align:center;box-shadow:0 25px 60px rgba(0,0,0,0.6),0 0 0 1px rgba(59,130,246,0.15);min-width:320px;max-width:420px;position:relative;overflow:hidden;">

            
            <div style="position:absolute;inset:0;background:radial-gradient(circle at 50% 0%,rgba(34,197,94,0.12) 0%,transparent 70%);pointer-events:none;"></div>

            
            <div style="margin:0 auto 20px;width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#16a34a,#22c55e);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 12px rgba(34,197,94,0.12),0 8px 24px rgba(34,197,94,0.3);">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:36px;height:36px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            
            <h3 style="font-size:20px;font-weight:800;color:#f8fafc;margin:0 0 8px;letter-spacing:-0.3px;">¡Guardado!</h3>

            
            <p x-text="successMessage" style="font-size:14px;color:#94a3b8;margin:0 0 24px;line-height:1.6;"></p>

            
            <div style="height:3px;background:#1e3a2f;border-radius:999px;overflow:hidden;margin-bottom:20px;">
                <div x-ref="progressBar" style="height:100%;background:linear-gradient(90deg,#16a34a,#4ade80);border-radius:999px;width:100%;transition:width 3s linear;"></div>
            </div>

            
            <button @click="showSuccess = false"
                style="background:rgba(34,197,94,0.15);color:#4ade80;border:1px solid rgba(34,197,94,0.3);border-radius:8px;padding:9px 28px;font-size:14px;font-weight:700;cursor:pointer;letter-spacing:0.3px;"
                onmouseover="this.style.background='rgba(34,197,94,0.25)'" onmouseout="this.style.background='rgba(34,197,94,0.15)'">
                Entendido
            </button>
        </div>
    </div>

    
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto">
        <div class="fixed inset-0" style="background:rgba(0,0,0,0.7);" @click="showEditModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl z-10"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                style="background:#1e293b;border-radius:14px;border:1px solid #334155;box-shadow:0 25px 60px rgba(0,0,0,0.6);">
                <div style="padding:16px 22px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:8px;background:rgba(251,191,36,0.15);display:flex;align-items:center;justify-content:center;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;color:#fbbf24;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <h3 style="font-size:16px;font-weight:800;color:#f8fafc;margin:0;">Editar Preventivo</h3>
                    </div>
                    <button @click="showEditModal = false" style="color:#64748b;background:none;border:none;cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div style="padding:22px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="grid-column:1/-1;">
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Cliente <span style="color:#ef4444;">*</span></label>
                        <select x-model="editForm.client_id" @change="editForm.equipment_id = ''" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                            <option value="">Seleccionar...</option>
                            <template x-for="c in clients" :key="c.id"><option :value="String(c.id)" x-text="c.name + ' ' + (c.surname || '')"></option></template>
                        </select>
                    </div>
                    <div style="grid-column:1/-1;">
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Equipo <span style="color:#ef4444;">*</span></label>
                        <select x-model="editForm.equipment_id" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                            <option value="">Seleccionar...</option>
                            <template x-for="e in equipment.filter(e => !editForm.client_id || String(e.client_id) === String(editForm.client_id))" :key="e.id">
                                <option :value="String(e.id)" x-text="(e.brand_name||'') + ' ' + (e.model_name||'') + ' — ' + e.serial_number"></option>
                            </template>
                        </select>
                    </div>
                    <div style="grid-column:1/-1;">
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Descripción <span style="color:#ef4444;">*</span></label>
                        <textarea x-model="editForm.job" rows="3" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:vertical;box-sizing:border-box;" placeholder="Describir el trabajo..."></textarea>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Fecha Inicio <span style="color:#ef4444;">*</span></label>
                        <input type="date" x-model="editForm.start_date" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Fecha Mantenimiento <span style="color:#ef4444;">*</span></label>
                        <input type="date" x-model="editForm.maintenance_date" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;">
                    </div>
                    <div style="grid-column:1/-1;">
                        <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Frecuencia</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                            <div><label style="display:block;font-size:10px;color:#64748b;margin-bottom:4px;">Años</label><input type="number" x-model.number="editForm.years" min="0" max="10" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;"></div>
                            <div><label style="display:block;font-size:10px;color:#64748b;margin-bottom:4px;">Meses</label><input type="number" x-model.number="editForm.months" min="0" max="12" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;"></div>
                            <div><label style="display:block;font-size:10px;color:#64748b;margin-bottom:4px;">Días</label><input type="number" x-model.number="editForm.days" min="0" max="31" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;"></div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <label style="font-size:12px;font-weight:600;color:#94a3b8;">Programación Automática</label>
                        <button type="button" @click="editForm.auto_schedule = !editForm.auto_schedule"
                            :style="editForm.auto_schedule ? 'background:#3b82f6;justify-content:flex-end;' : 'background:#475569;justify-content:flex-start;'"
                            style="width:36px;height:20px;border-radius:999px;border:none;cursor:pointer;display:inline-flex;align-items:center;padding:2px;transition:background 0.2s;">
                            <span style="width:16px;height:16px;border-radius:50%;background:white;display:block;"></span>
                        </button>
                    </div>
                </div>
                <div style="padding:14px 22px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:10px;">
                    <button @click="showEditModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:9px 20px;font-size:13px;cursor:pointer;font-weight:500;" onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#334155'">Cancelar</button>
                    <button @click="saveEdit()" :disabled="savingEdit"
                        style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#0f172a;border:none;border-radius:8px;padding:9px 24px;font-size:13px;font-weight:700;cursor:pointer;"
                        onmouseover="this.style.filter='brightness(1.15)'" onmouseout="this.style.filter=''">
                        <span x-show="!savingEdit">💾 Actualizar</span><span x-show="savingEdit">Guardando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center">
        <div class="fixed inset-0" style="background:rgba(0,0,0,0.7);" @click="showDeleteModal = false"></div>
        <div class="relative z-10 w-full max-w-sm mx-4"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            style="background:linear-gradient(135deg,#0f172a,#1e293b);border:1px solid #7f1d1d;border-radius:16px;padding:36px 32px;text-align:center;box-shadow:0 25px 60px rgba(239,68,68,0.2);position:relative;overflow:hidden;">
            <div style="position:absolute;inset:0;border-radius:16px;background:radial-gradient(circle at 50% 0%,rgba(239,68,68,0.1) 0%,transparent 65%);pointer-events:none;"></div>
            <div style="margin:0 auto 18px;width:66px;height:66px;border-radius:50%;background:linear-gradient(135deg,#dc2626,#ef4444);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 12px rgba(239,68,68,0.1),0 8px 24px rgba(239,68,68,0.35);">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:32px;height:32px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 style="font-size:19px;font-weight:800;color:#f8fafc;margin:0 0 8px;position:relative;">¿Eliminar preventivo?</h3>
            <p style="font-size:13px;color:#94a3b8;margin:0 0 6px;line-height:1.6;position:relative;">Esta acción es <strong style="color:#f87171;">irreversible</strong>. Se eliminará:</p>
            <p x-text="deleteTarget ? deleteTarget.client_name + ' — ' + deleteTarget.job : ''"
               style="font-size:13px;color:#fca5a5;font-weight:600;margin:0 0 26px;word-break:break-word;position:relative;"></p>
            <div style="display:flex;gap:10px;justify-content:center;position:relative;">
                <button @click="showDeleteModal = false" style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:9px 22px;font-size:13px;font-weight:500;cursor:pointer;" onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#334155'">Cancelar</button>
                <button @click="confirmDeleteAction()" :disabled="deleting"
                    style="background:linear-gradient(135deg,#dc2626,#ef4444);color:white;border:none;border-radius:8px;padding:9px 24px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 12px rgba(239,68,68,0.4);"
                    onmouseover="this.style.filter='brightness(1.1)'" onmouseout="this.style.filter=''">
                    <span x-show="!deleting">🗑 Sí, eliminar</span><span x-show="deleting">Eliminando...</span>
                </button>
            </div>
        </div>
    </div>

    </div>

    <script>
        function preventivosData() {
            return {
                /* ── Estado principal ── */
                activeView: 'pendientes',
                showModal:        false,
                saving:           false,

                /* ── Modal Éxito ── */
                showSuccess:      false,
                successMessage:   '',

                /* ── Sub-modal Cliente ── */
                showClientModal:  false,
                savingClient:     false,
                clientForm:       { type: 'Persona', name: '', surname: '', phone: '', email: '' },

                /* ── Sub-modal Equipo ── */
                showEquipmentModal: false,
                savingEquipment:    false,
                brands:             [],
                deviceTypes:        [],
                brandModels:        [],
                showNewBrand:       false,
                newBrandName:       '',
                showNewModel:       false,
                newModelName:       '',
                hasImei:            true,
                equipmentForm:      { brand_id: '', device_model_id: '', device_type_id: '', serial_number: '', client_id: '' },

                /* ── Modal Editar ── */
                showEditModal:    false,
                savingEdit:       false,
                editingId:        null,
                editForm:         {},

                /* ── Modal Eliminar ── */
                showDeleteModal:  false,
                deleting:         false,
                deleteTarget:     null,

                /* ── Datos reactivos ── */
                clients:    <?php echo json_encode($clients, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP, 512) ?>,
                equipment:  <?php echo json_encode($equipment, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP, 512) ?>,
                preventives:<?php echo json_encode($preventivesData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP, 512) ?>,

                /* ── Formulario Nuevo Preventivo ── */
                form: {
                    client_id:        '',
                    equipment_id:     '',
                    job:              '',
                    start_date:       '<?php echo e(now()->toDateString()); ?>',
                    fixed:            false,
                    years:            0,
                    months:           0,
                    days:             0,
                    maintenance_date: '<?php echo e(now()->toDateString()); ?>',
                    auto_schedule:    false,
                },

                /* ── Getters ── */
                get filteredEquipment() {
                    if (!this.form.client_id) return this.equipment;
                    return this.equipment.filter(e => String(e.client_id) === String(this.form.client_id));
                },

                get uniqueEquipmentCount() {
                    const ids = new Set(this.preventives.map(p => p.serial_number));
                    return ids.size;
                },

                /* ── CRUD Preventivos ── */
                resetForm() {
                    this.form = {
                        client_id: '', equipment_id: '', job: '',
                        start_date: new Date().toISOString().split('T')[0],
                        fixed: false, years: 0, months: 0, days: 0,
                        maintenance_date: new Date().toISOString().split('T')[0],
                        auto_schedule: false,
                    };
                },

                async savePreventivo() {
                    if (!this.form.client_id || !this.form.equipment_id || !this.form.job.trim()) {
                        alert('Por favor completa: Cliente, Equipo y Trabajo.');
                        return;
                    }
                    this.saving = true;
                    try {
                        const res = await fetch('/preventivos', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                client_id:        this.form.client_id,
                                equipment_id:     this.form.equipment_id,
                                job:              this.form.job,
                                start_date:       this.form.start_date,
                                fixed:            this.form.fixed ? 1 : 0,
                                years:            this.form.years,
                                months:           this.form.months,
                                days:             this.form.days,
                                maintenance_date: this.form.maintenance_date,
                                auto_schedule:    this.form.auto_schedule ? 1 : 0,
                            }),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.preventives.push(data.preventive);
                            this.resetForm();
                            this.showModal = false;
                            this.showSuccessModal('El preventivo fue registrado correctamente.');
                        } else {
                            alert(data.message || 'Error al guardar el preventivo.');
                        }
                    } catch (e) {
                        alert('Error de conexión al guardar el preventivo.');
                    } finally {
                        this.saving = false;
                    }
                },

                /* ── EDITAR ── */
                openEditModal(p) {
                    this.editingId = p.id;
                    this.editForm = {
                        client_id:        String(p.client_id || ''),
                        equipment_id:     String(p.equipment_id || ''),
                        job:              p.job || '',
                        start_date:       p.start_date || '',
                        maintenance_date: p.maintenance_date_raw || '',
                        fixed:            p.fixed || false,
                        years:            p.years || 0,
                        months:           p.months || 0,
                        days:             p.days || 0,
                        auto_schedule:    p.auto_schedule || false,
                    };
                    this.showEditModal = true;
                },

                async saveEdit() {
                    if (!this.editForm.client_id || !this.editForm.equipment_id || !this.editForm.job.trim()) {
                        alert('Cliente, Equipo y Descripción son requeridos.');
                        return;
                    }
                    this.savingEdit = true;
                    try {
                        const res = await fetch('/preventivos/' + this.editingId, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.editForm),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            const idx = this.preventives.findIndex(p => p.id === this.editingId);
                            if (idx !== -1) this.preventives.splice(idx, 1, data.preventive);
                            this.showEditModal = false;
                            this.showSuccessModal('Preventivo actualizado correctamente.');
                        } else {
                            alert(data.message || 'Error al actualizar.');
                        }
                    } catch (e) {
                        alert('Error de conexión.');
                    } finally {
                        this.savingEdit = false;
                    }
                },

                /* ── ELIMINAR ── */
                openDeleteModal(p) {
                    this.deleteTarget = p;
                    this.showDeleteModal = true;
                },

                async confirmDeleteAction() {
                    if (!this.deleteTarget) return;
                    this.deleting = true;
                    try {
                        const res = await fetch('/preventivos/' + this.deleteTarget.id, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            const tid = this.deleteTarget.id;
                            this.preventives = this.preventives.filter(p => p.id !== tid);
                            this.showDeleteModal = false;
                            this.deleteTarget = null;
                        } else {
                            alert(data.message || 'Error al eliminar.');
                        }
                    } catch (e) {
                        alert('Error de conexión.');
                    } finally {
                        this.deleting = false;
                    }
                },

                /* ── Modal Éxito ── */
                showSuccessModal(message) {
                    this.successMessage = message;
                    this.showSuccess = true;
                    this.$nextTick(() => {
                        const bar = this.$refs.progressBar;
                        if (bar) {
                            bar.style.transition = 'none';
                            bar.style.width = '100%';
                            setTimeout(() => {
                                bar.style.transition = 'width 3s linear';
                                bar.style.width = '0%';
                            }, 50);
                        }
                    });
                    setTimeout(() => { this.showSuccess = false; }, 3300);
                },

                /* ── Sub-modal Cliente ── */
                openClientModal() {
                    this.clientForm = { type: 'Persona', name: '', surname: '', phone: '', email: '' };
                    this.showClientModal = true;
                },

                async saveClient() {
                    if (!this.clientForm.name.trim()) { alert('El nombre es requerido.'); return; }
                    this.savingClient = true;
                    try {
                        const res = await fetch('/agenda/clientes', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.clientForm),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.clients.push({ id: data.client.id, name: data.client.name, surname: data.client.surname || '' });
                            this.form.client_id = String(data.client.id);
                            this.showClientModal = false;
                        } else {
                            alert(data.message || 'Error al crear el cliente.');
                        }
                    } catch (e) { alert('Error de conexión.'); }
                    finally { this.savingClient = false; }
                },

                /* ── Sub-modal Equipo ── */
                async openEquipmentModal() {
                    this.equipmentForm = { brand_id: '', device_model_id: '', device_type_id: '', serial_number: '', client_id: this.form.client_id || '' };
                    this.brandModels = [];
                    this.showNewBrand = false;
                    this.showNewModel = false;
                    this.newBrandName = '';
                    this.newModelName = '';
                    this.hasImei = true;
                    try {
                        const [bRes, tRes] = await Promise.all([fetch('/api/brands'), fetch('/api/device-types')]);
                        this.brands = await bRes.json();
                        this.deviceTypes = await tRes.json();
                    } catch(e) {}
                    this.showEquipmentModal = true;
                },

                toggleImei() {
                    this.hasImei = !this.hasImei;
                    this.equipmentForm.serial_number = this.hasImei ? '' : 'GENERICO';
                },

                async loadModels() {
                    this.brandModels = [];
                    this.equipmentForm.device_model_id = '';
                    if (!this.equipmentForm.brand_id) return;
                    try {
                        const res = await fetch('/api/device-models?brand_id=' + this.equipmentForm.brand_id);
                        const all = await res.json();
                        this.brandModels = all.filter(m => String(m.brand_id) === String(this.equipmentForm.brand_id));
                    } catch(e) {}
                },

                async createBrand() {
                    if (!this.newBrandName.trim()) { alert('Escribe el nombre de la marca.'); return; }
                    try {
                        const res = await fetch('/quick-create/brand', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ name: this.newBrandName.trim() }),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.brands.push(data.brand);
                            this.equipmentForm.brand_id = String(data.brand.id);
                            this.newBrandName = '';
                            this.showNewBrand = false;
                            await this.loadModels();
                        } else { alert(data.message || 'Error al crear la marca.'); }
                    } catch(e) { alert('Error de conexión.'); }
                },

                async createModel() {
                    if (!this.newModelName.trim()) { alert('Escribe el nombre del modelo.'); return; }
                    if (!this.equipmentForm.brand_id) { alert('Selecciona una marca primero.'); return; }
                    try {
                        const res = await fetch('/quick-create/model', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ name: this.newModelName.trim(), brand_id: this.equipmentForm.brand_id }),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.brandModels.push(data.model);
                            this.equipmentForm.device_model_id = String(data.model.id);
                            this.newModelName = '';
                            this.showNewModel = false;
                        } else { alert(data.message || 'Error al crear el modelo.'); }
                    } catch(e) { alert('Error de conexión.'); }
                },

                async saveEquipment() {
                    if (!this.equipmentForm.brand_id || !this.equipmentForm.device_model_id || !this.equipmentForm.device_type_id || !this.equipmentForm.serial_number.trim() || !this.equipmentForm.client_id) {
                        alert('Completa todos los campos requeridos.');
                        return;
                    }
                    this.savingEquipment = true;
                    try {
                        const res = await fetch('/equipos', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.equipmentForm),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            const eq = data.equipment;
                            const brand = this.brands.find(b => String(b.id) === String(eq.brand_id));
                            const model = this.brandModels.find(m => String(m.id) === String(eq.device_model_id));
                            this.equipment.push({
                                id: eq.id, client_id: eq.client_id,
                                serial_number: eq.serial_number,
                                brand_name: brand ? brand.name : '',
                                model_name: model ? model.name : '',
                            });
                            this.form.equipment_id = String(eq.id);
                            this.showEquipmentModal = false;
                        } else {
                            alert(data.message || 'Error al crear el equipo.');
                        }
                    } catch(e) { alert('Error de conexión.'); }
                    finally { this.savingEquipment = false; }
                },
            };
        }
        window.preventivosData = preventivosData;
    </script>





<script>
    window._allClients   = <?php echo json_encode($clients, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP, 512) ?>;
    window._allEquipment = <?php echo json_encode($equipment, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP, 512) ?>;
</script>





            

            <!-- Modal Nueva Orden de Trabajo desde Preventivo -->
<div id="no-modal" style="display:none;position:fixed;inset:0;z-index:9996;background:rgba(0,0,0,0.85);align-items:center;justify-content:center;overflow-y:auto;padding:16px;">
        <div style="position:relative;width:100%;max-width:900px;margin:auto;background:#1e293b;border-radius:12px;border:1px solid #334155;box-shadow:0 25px 50px rgba(0,0,0,0.5);align-self:center;">

            <!-- Header -->
            <div style="padding:16px 24px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;background:#1e293b;border-radius:12px 12px 0 0;">
                <h3 style="font-size:18px;font-weight:600;color:#f8fafc;margin:0;">Creando Orden</h3>
                <button onclick="document.getElementById('no-modal').style.display='none'" style="color:#94a3b8;border:none;background:none;cursor:pointer;padding:4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Tab Navigation -->
            <div style="display:flex;gap:4px;padding:0 12px;background:#1e293b;border-bottom:1px solid #334155;">
                <button onclick="noTab('general')" id="no-tab-general"
                    style="padding:12px 16px;font-size:13px;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:8px;color:#eab308;border-bottom:2px solid #eab308;font-weight:700;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    General
                </button>
                <button onclick="noTab('diagnostico')" id="no-tab-diagnostico"
                    style="padding:12px 16px;font-size:13px;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:8px;color:#94a3b8;border-bottom:2px solid transparent;font-weight:500;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Diagn&#243;stico
                </button>
                <button onclick="noTab('preventivos')" id="no-tab-preventivos"
                    style="padding:12px 16px;font-size:13px;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:8px;color:#94a3b8;border-bottom:2px solid transparent;font-weight:500;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Preventivos <span id="no-tab-prev-badge" style="background:#334155;color:#94a3b8;font-size:10px;font-weight:700;padding:1px 6px;border-radius:4px;margin-left:2px;">1</span>
                </button>
            </div>

            <!-- Content Area -->
            <div style="padding:24px;background:#1e293b;max-height:calc(100vh - 220px);overflow-y:auto;">

                <!-- TAB GENERAL -->
                <div id="no-panel-general">

                    <!-- Cliente + Equipo -->
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                        <!-- Cliente -->
                        <div style="position:relative;">
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Cliente <span style="color:#ef4444;">*</span></label>
                            <div style="display:flex;gap:8px;">
                                <div style="position:relative;flex:1;">
                                    <select id="no-client-sel" onchange="noFilterEquip(this.value,null)"
                                        style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;appearance:none;box-sizing:border-box;"></select>
                                    <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                        <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <!-- Equipo -->
                        <div style="position:relative;">
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Equipo <span style="color:#ef4444;">*</span></label>
                            <div style="display:flex;gap:8px;">
                                <div style="position:relative;flex:1;">
                                    <select id="no-equip-sel"
                                        style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;appearance:none;box-sizing:border-box;"></select>
                                    <span style="position:absolute;inset-y:0;right:0;padding-right:10px;display:flex;align-items:center;pointer-events:none;">
                                        <svg style="width:14px;height:14px;color:#64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Prioridad / Area / Estado -->
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Prioridad</label>
                            <select id="no-priority" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                <option value="normal">Normal</option>
                                <option value="media">Media</option>
                                <option value="alta">Alta</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Área</label>
                            <select id="no-area" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                <option value="Entrada">Entrada</option>
                                <option value="Domicilio">Domicilio</option>
                                <option value="Reparación">Reparación</option>
                                <option value="Salida">Salida</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Estado</label>
                            <select id="no-status" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;">
                                <option value="Sin Estado">Sin Estado</option>
                                <option value="Chequeo">Chequeo</option>
                            </select>
                        </div>
                    </div>

                    <!-- Trabajo + Descripcion -->
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Trabajo <span style="color:#ef4444;">*</span> <span style="font-size:10px;color:#64748b;">(Trabajo a realizar)</span></label>
                            <textarea id="no-job" rows="3" placeholder="Trabajo a realizar..."
                                style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:none;box-sizing:border-box;"></textarea>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Descripción <span style="font-size:10px;color:#64748b;">(Estado general)</span></label>
                            <textarea id="no-desc" rows="3" placeholder="Estado general del equipo..."
                                style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:none;box-sizing:border-box;"></textarea>
                        </div>
                    </div>

                    <!-- Diagnostico / Garantia / Contrasena -->
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div style="position:relative;margin-top:4px;">
                            <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Diagnóstico</label>
                            <select id="no-diagnostic" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:8px;padding:8px 12px;outline:none;height:38px;appearance:none;">
                                <option value="No">No</option>
                                <option value="Sí">Sí</option>
                            </select>
                        </div>
                        <div style="position:relative;margin-top:4px;">
                            <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Garantía</label>
                            <select id="no-warranty" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:8px;padding:8px 12px;outline:none;height:38px;appearance:none;">
                                <option value="No">No</option>
                                <option value="Sí">Sí</option>
                            </select>
                        </div>
                        <div style="position:relative;margin-top:4px;">
                            <label style="position:absolute;top:-8px;left:10px;font-size:12px;font-weight:600;color:#f8fafc;background:#1e293b;padding:0 6px;z-index:1;">Contraseña</label>
                            <input type="text" id="no-password" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:8px;padding:8px 12px;outline:none;height:38px;box-sizing:border-box;">
                        </div>
                    </div>

                    <!-- Accesorios / Fecha / Presupuesto / Adelanto -->
                    <div style="display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Accesorios entregados</label>
                            <input type="text" id="no-accessories" placeholder="Ej: Cargador, Funda..."
                                style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Fecha prometida</label>
                            <input type="date" id="no-promised-date"
                                style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 12px;outline:none;color-scheme:dark;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Presupuesto</label>
                            <div style="position:relative;">
                                <span style="position:absolute;inset-y:0;left:0;padding-left:10px;display:flex;align-items:center;font-size:13px;color:#64748b;">$</span>
                                <input type="number" id="no-budget" step="0.01" value="0"
                                    style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px 8px 22px;outline:none;box-sizing:border-box;">
                            </div>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;">Adelanto</label>
                            <div style="position:relative;">
                                <span style="position:absolute;inset-y:0;left:0;padding-left:10px;display:flex;align-items:center;font-size:13px;color:#64748b;">$</span>
                                <input type="number" id="no-advance" step="0.01" value="0"
                                    style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px 8px 22px;outline:none;box-sizing:border-box;">
                            </div>
                        </div>
                    </div>

                    <!-- Zona archivos -->
                    <div style="border:2px dashed #334155;border-radius:8px;padding:24px;text-align:center;background:#0f172a;">
                        <p style="font-size:14px;color:#94a3b8;margin:0;">Puedes adjuntar fotos y otros archivos en la orden.</p>
                        <p style="font-size:12px;color:#64748b;margin:4px 0 0;">Para habilitar esta función vincula nuestro software con <b>Amazon S3</b>.</p>
                    </div>
                </div>

                <!-- TAB DIAGNOSTICO -->
                <div id="no-panel-diagnostico" style="display:none;">
                    <div style="border:1px solid #334155;border-radius:12px;padding:48px;text-align:center;background:rgba(15,23,42,0.5);">
                        <div style="margin-bottom:16px;display:flex;justify-content:center;">
                            <div style="width:48px;height:48px;background:rgba(59,130,246,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#3b82f6;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:28px;height:28px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                        </div>
                        <p style="font-size:15px;color:#f8fafc;font-weight:600;margin-bottom:8px;">Al crear una orden de trabajo, puedes realizar un chequeo o diagnóstico.</p>
                        <p style="font-size:13px;color:#94a3b8;margin:0;">Actualmente, no hay ningún diagnóstico configurado como predeterminado.</p>
                    </div>
                </div>

                <!-- TAB PREVENTIVOS -->
                <div id="no-panel-preventivos" style="display:none;">
                    <!-- Header de tabla -->
                    <div style="display:grid;grid-template-columns:28px 130px 1fr 220px;padding:6px 12px;border-bottom:1px solid #1e293b;">
                        <div></div>
                        <div style="font-size:10px;font-weight:900;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;display:flex;align-items:center;gap:4px;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:10px;height:10px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Fecha
                        </div>
                        <div style="font-size:10px;font-weight:900;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;">Descripción</div>
                        <div style="font-size:10px;font-weight:900;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;">Cliente</div>
                    </div>
                    <!-- Fila del preventivo -->
                    <div id="no-prev-row" style="display:grid;grid-template-columns:28px 130px 1fr 220px;padding:14px 12px;align-items:center;background:#0f172a;border-radius:0 0 8px 8px;">
                        <div>
                            <div style="width:14px;height:14px;background:#22c55e;border-radius:3px;"></div>
                        </div>
                        <div id="no-prev-start" style="font-size:13px;color:#e2e8f0;font-weight:500;"></div>
                        <div id="no-prev-job" style="font-size:13px;color:#e2e8f0;padding-right:12px;"></div>
                        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;">
                            <span id="no-prev-client" style="font-size:12px;color:#94a3b8;text-align:right;"></span>
                            <button id="no-quitar-btn" onclick="noQuitarPreventivo()"
                                style="font-size:12px;color:#94a3b8;background:none;border:none;cursor:pointer;padding:0;"
                                onmouseover="this.style.color='#f87171'" onmouseout="this.style.color='#94a3b8'">
                                — Quitar
                            </button>
                        </div>
                    </div>
                </div>

            <!-- Error Banner -->
            <div id="no-err" style="display:none;margin:0 24px 8px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:10px 14px;color:#f87171;font-size:13px;"></div>

            <!-- Footer -->
            <div style="padding:16px 24px;border-top:1px solid #334155;background:#1e293b;border-radius:0 0 12px 12px;display:flex;justify-content:flex-end;gap:12px;">
                <button onclick="document.getElementById('no-modal').style.display='none'"
                    style="background:#334155;color:#f8fafc;border:none;border-radius:6px;padding:8px 20px;font-size:14px;font-weight:500;cursor:pointer;">Cancelar</button>
                <button id="no-save-btn" onclick="window._saveNewOrder()"
                    style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 24px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 6px rgba(59,130,246,0.3);">
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
window._noAllEquip = [];

function noTab(tab) {
    ['general','diagnostico','preventivos'].forEach(function(t) {
        document.getElementById('no-panel-' + t).style.display = (t === tab) ? 'block' : 'none';
        var btn = document.getElementById('no-tab-' + t);
        if (t === tab) {
            btn.style.color = '#eab308';
            btn.style.borderBottom = '2px solid #eab308';
            btn.style.fontWeight = '700';
        } else {
            btn.style.color = '#94a3b8';
            btn.style.borderBottom = '2px solid transparent';
            btn.style.fontWeight = '500';
        }
    });
}

window._openNewOrder = function(p) {
    // Reset
    document.getElementById('no-job').value         = p.job || '';
    document.getElementById('no-desc').value        = '';
    document.getElementById('no-priority').value    = 'normal';
    document.getElementById('no-area').value        = 'Entrada';
    document.getElementById('no-status').value      = 'Sin Estado';
    document.getElementById('no-diagnostic').value  = 'No';
    document.getElementById('no-warranty').value    = 'No';
    document.getElementById('no-password').value    = '';
    document.getElementById('no-accessories').value = '';
    document.getElementById('no-promised-date').value = '';
    document.getElementById('no-budget').value      = '0';
    document.getElementById('no-advance').value     = '0';
    document.getElementById('no-err').style.display = 'none';
    var btn = document.getElementById('no-save-btn');
    btn.disabled = false;
    btn.textContent = 'Guardar';

    // Poblar clientes
    var clients = window._allClients || [];
    var cSel = document.getElementById('no-client-sel');
    cSel.innerHTML = '<option value="">Seleccionar cliente...</option>';
    clients.forEach(function(cl) {
        var op = document.createElement('option');
        op.value = cl.id;
        op.textContent = ((cl.name||'') + ' ' + (cl.surname||'')).trim();
        cSel.appendChild(op);
    });
    cSel.value = String(p.client_id || '');

    // Poblar equipos filtrados
    window._noAllEquip = window._allEquipment || [];
    noFilterEquip(p.client_id, p.equipment_id);

    // Poblar tabla del panel Preventivos
    document.getElementById('no-prev-client').textContent = p.client_name || '—';

    document.getElementById('no-prev-start').textContent = p.maintenance_date || p.start_date || '—';
    document.getElementById('no-prev-job').textContent    = p.job || '—';

    // Mostrar pestaña general
    noTab('general');
    document.getElementById('no-modal').style.display = 'flex';
};

function noQuitarPreventivo() {
    var row = document.getElementById('no-prev-row');
    if (row) row.style.opacity = '0.3';
    var btn = document.getElementById('no-quitar-btn');
    if (btn) {
        btn.textContent = '+ Seleccionar';
        btn.style.color = '#34d399';
        btn.onclick = noSeleccionarPreventivo;
        btn.onmouseover = function() { this.style.color='#6ee7b7'; };
        btn.onmouseout  = function() { this.style.color='#34d399'; };
    }
    var badge = document.getElementById('no-tab-prev-badge');
    if (badge) badge.textContent = '0';
}

function noSeleccionarPreventivo() {
    var row = document.getElementById('no-prev-row');
    if (row) row.style.opacity = '1';
    var btn = document.getElementById('no-quitar-btn');
    if (btn) {
        btn.textContent = '\u2014 Quitar';
        btn.style.color = '#94a3b8';
        btn.onclick = noQuitarPreventivo;
        btn.onmouseover = function() { this.style.color='#f87171'; };
        btn.onmouseout  = function() { this.style.color='#94a3b8'; };
    }
    var badge = document.getElementById('no-tab-prev-badge');
    if (badge) badge.textContent = '1';
    var p = window._currentPrevData;
    if (p) {
        var jEl = document.getElementById('no-job');
        if (jEl) jEl.value = p.job || '';
        var cSel = document.getElementById('no-client-sel');
        if (cSel) { cSel.value = String(p.client_id || ''); }
        noFilterEquip(p.client_id, p.equipment_id);
    }
    noTab('general');
}

function noFilterEquip(clientId, selectId) {
    var eSel = document.getElementById('no-equip-sel');
    eSel.innerHTML = '<option value="">Seleccionar equipo...</option>';
    (window._noAllEquip || []).forEach(function(e) {
        if (!clientId || String(e.client_id) === String(clientId)) {
            var op = document.createElement('option');
            op.value = e.id;
            var label = ((e.brand_name||'') + ' ' + (e.model_name||'')).trim();
            op.textContent = label ? label + ' — ' + (e.serial_number||'') : (e.serial_number || String(e.id));
            eSel.appendChild(op);
        }
    });
    if (selectId) eSel.value = String(selectId);
}

window._saveNewOrder = function() {
    var client_id    = document.getElementById('no-client-sel').value;
    var equipment_id = document.getElementById('no-equip-sel').value;
    var job          = (document.getElementById('no-job').value || '').trim();
    var errEl        = document.getElementById('no-err');

    if (!client_id || !equipment_id || !job) {
        errEl.textContent   = 'Completa los campos obligatorios: Cliente, Equipo y Trabajo.';
        errEl.style.display = 'block';
        noTab('general');
        return;
    }
    errEl.style.display = 'none';

    var btn = document.getElementById('no-save-btn');
    btn.disabled    = true;
    btn.textContent = 'Guardando\u2026';

    var csrfToken = '<?php echo e(csrf_token()); ?>';

    var payload = {
        client_id:           client_id,
        equipment_id:        equipment_id,
        job:                 job,
        general_description: document.getElementById('no-desc')         ? document.getElementById('no-desc').value         : '',
        priority:            document.getElementById('no-priority')       ? document.getElementById('no-priority').value       : 'normal',
        area:                document.getElementById('no-area')           ? document.getElementById('no-area').value           : 'Entrada',
        status:              document.getElementById('no-status')         ? document.getElementById('no-status').value         : 'Sin Estado',
        diagnostic:          document.getElementById('no-diagnostic')     ? document.getElementById('no-diagnostic').value     : '',
        warranty:            document.getElementById('no-warranty')       ? document.getElementById('no-warranty').value       : 'No',
        password:            document.getElementById('no-password')       ? document.getElementById('no-password').value       : '',
        accessories:         document.getElementById('no-accessories')    ? document.getElementById('no-accessories').value    : '',
        promised_date:       document.getElementById('no-promised-date')  ? document.getElementById('no-promised-date').value  : '',
        budget:              document.getElementById('no-budget')         ? (document.getElementById('no-budget').value || 0)  : 0,
        advance:             document.getElementById('no-advance')        ? (document.getElementById('no-advance').value || 0) : 0
    };

    fetch('/ordenes', {
        method: 'POST',
        headers: {
            'Content-Type':  'application/json',
            'X-CSRF-TOKEN':  csrfToken,
            'Accept':        'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(function(r) {
        if (!r.ok && r.status !== 422) {
            return r.text().then(function(txt) {
                throw new Error('HTTP ' + r.status + ': ' + txt.substring(0, 120));
            });
        }
        return r.json();
    })
    .then(function(data) {
        if (data.success) {
            document.getElementById('no-modal').style.display = 'none';
            var toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;background:linear-gradient(135deg,#10b981,#059669);color:white;padding:14px 22px;border-radius:10px;font-size:13px;font-weight:700;box-shadow:0 8px 25px rgba(16,185,129,0.4);display:flex;align-items:center;gap:10px;';
            toast.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> \u00a1Orden #' + data.order.id + ' creada!';
            document.body.appendChild(toast);
            setTimeout(function() { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 4000);
        } else {
            var msgs = data.errors ? Object.values(data.errors).flat().join(' \u2014 ') : (data.message || 'Error al guardar.');
            errEl.textContent   = msgs;
            errEl.style.display = 'block';
            btn.disabled        = false;
            btn.textContent     = 'Guardar';
            noTab('general');
        }
    })
    .catch(function(err) {
        errEl.textContent   = 'Error: ' + (err.message || 'Intenta de nuevo.');
        errEl.style.display = 'block';
        btn.disabled        = false;
        btn.textContent     = 'Guardar';
        noTab('general');
    });
};
</script>

<!-- Modal Vista Preventivo -->
<div id="view-modal" style="display:none;position:fixed;inset:0;z-index:9997;background:rgba(0,0,0,0.8);align-items:center;justify-content:center;overflow-y:auto;">
    <div style="position:relative;background:#1e293b;border:1px solid #334155;border-radius:16px;max-width:560px;width:95%;margin:32px auto;box-shadow:0 25px 60px rgba(0,0,0,0.6);overflow:hidden;">
        <!-- Header gradient -->
        <div style="padding:20px 24px;background:linear-gradient(135deg,#0f172a,#1e3a5f);border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:38px;height:38px;border-radius:10px;background:rgba(59,130,246,0.2);display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;color:#60a5fa;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 style="font-size:15px;font-weight:800;color:#f8fafc;margin:0;">Detalle del Preventivo</h3>
                    <p id="view-id-label" style="font-size:11px;color:#64748b;margin:2px 0 0;"></p>
                </div>
            </div>
            <button onclick="document.getElementById('view-modal').style.display='none'" style="color:#64748b;background:rgba(100,116,139,0.1);border:none;border-radius:8px;width:30px;height:30px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;">&times;</button>
        </div>

        <!-- Body -->
        <div style="padding:24px;display:flex;flex-direction:column;gap:0;">

            <!-- Cliente y Equipo -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1px;background:#334155;border-radius:10px;overflow:hidden;margin-bottom:16px;">
                <div style="background:#0f172a;padding:14px 16px;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">Cliente</p>
                    <p id="view-client" style="font-size:13px;font-weight:600;color:#f1f5f9;margin:0;"></p>
                </div>
                <div style="background:#0f172a;padding:14px 16px;border-left:1px solid #1e293b;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">Equipo</p>
                    <p id="view-equip" style="font-size:13px;font-weight:600;color:#f1f5f9;margin:0;"></p>
                    <p id="view-serial" style="font-size:11px;color:#94a3b8;margin:3px 0 0;"></p>
                </div>
            </div>

            <!-- Descripcion -->
            <div style="background:#0f172a;border:1px solid #334155;border-radius:10px;padding:14px 16px;margin-bottom:16px;">
                <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 6px;">&#128196; Descripci&#243;n del trabajo</p>
                <p id="view-job" style="font-size:13px;color:#e2e8f0;margin:0;line-height:1.6;white-space:pre-wrap;"></p>
            </div>

            <!-- Fechas -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1px;background:#334155;border-radius:10px;overflow:hidden;margin-bottom:16px;">
                <div style="background:#0f172a;padding:14px 16px;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">&#128197; Fecha inicio</p>
                    <p id="view-start" style="font-size:14px;font-weight:700;color:#60a5fa;margin:0;"></p>
                </div>
                <div style="background:#0f172a;padding:14px 16px;border-left:1px solid #1e293b;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">&#128198; Pr&#243;ximo mantenimiento</p>
                    <p id="view-maint" style="font-size:14px;font-weight:700;color:#34d399;margin:0;"></p>
                </div>
            </div>

            <!-- Frecuencia y estados -->
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:1px;background:#334155;border-radius:10px;overflow:hidden;margin-bottom:0;">
                <div style="background:#0f172a;padding:12px 14px;text-align:center;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">A&#241;os</p>
                    <p id="view-years" style="font-size:20px;font-weight:900;color:#f1f5f9;margin:0;"></p>
                </div>
                <div style="background:#0f172a;padding:12px 14px;text-align:center;border-left:1px solid #1e293b;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">Meses</p>
                    <p id="view-months" style="font-size:20px;font-weight:900;color:#f1f5f9;margin:0;"></p>
                </div>
                <div style="background:#0f172a;padding:12px 14px;text-align:center;border-left:1px solid #1e293b;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">D&#237;as</p>
                    <p id="view-days" style="font-size:20px;font-weight:900;color:#f1f5f9;margin:0;"></p>
                </div>
                <div style="background:#0f172a;padding:12px 14px;text-align:center;border-left:1px solid #1e293b;">
                    <p style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.6px;margin:0 0 4px;">Auto-prog.</p>
                    <p id="view-auto" style="font-size:12px;font-weight:800;margin:4px 0 0;padding:3px 8px;border-radius:20px;display:inline-block;"></p>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div style="padding:16px 24px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:10px;background:#0f172a;">
            <button onclick="document.getElementById('view-modal').style.display='none'" style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:9px 22px;font-size:13px;cursor:pointer;font-weight:500;">Cerrar</button>
            <button id="view-edit-btn" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#0f172a;border:none;border-radius:8px;padding:9px 22px;font-size:13px;font-weight:700;cursor:pointer;">
                &#9998; Editar
            </button>
        </div>
    </div>
</div>

<script>
window._viewCurrentP = null;

function _viewFormatDate(d) {
    if (!d) return '—';
    // si viene como "dd/mm/yyyy" ya formateada
    if (/^\d{2}\/\d{2}\/\d{4}$/.test(d)) return d;
    // sino, intentar parsear
    var parts = d.substring(0, 10).split('-');
    if (parts.length === 3) return parts[2] + '/' + parts[1] + '/' + parts[0];
    return d;
}

window._viewPrev = function(p) {
    window._viewCurrentP = p;

    document.getElementById('view-id-label').textContent  = 'ID #' + p.id;
    document.getElementById('view-client').textContent    = p.client_name || '—';
    document.getElementById('view-equip').textContent     = p.brand_model || '—';
    document.getElementById('view-serial').textContent    = p.serial_number ? 'Serie: ' + p.serial_number : '';
    document.getElementById('view-job').textContent       = p.job || '—';
    document.getElementById('view-start').textContent     = _viewFormatDate(p.start_date);
    document.getElementById('view-maint').textContent     = p.maintenance_date || _viewFormatDate(p.maintenance_date_raw);
    document.getElementById('view-years').textContent     = p.years  || 0;
    document.getElementById('view-months').textContent    = p.months || 0;
    document.getElementById('view-days').textContent      = p.days   || 0;

    var autoEl = document.getElementById('view-auto');
    var isAuto = p.auto_schedule ? true : false;
    autoEl.textContent = isAuto ? 'Activa' : 'No';
    autoEl.style.background = isAuto ? 'rgba(52,211,153,0.15)' : 'rgba(100,116,139,0.15)';
    autoEl.style.color      = isAuto ? '#34d399' : '#94a3b8';

    // Boton Editar dentro del modal de vista
    document.getElementById('view-edit-btn').onclick = function() {
        document.getElementById('view-modal').style.display = 'none';
        if (window._editPrev) window._editPrev(p);
    };

    document.getElementById('view-modal').style.display = 'flex';
};
</script>

<!-- Modal Editar Nativo -->
<div id="edit-modal" style="display:none;position:fixed;inset:0;z-index:9998;background:rgba(0,0,0,0.75);align-items:center;justify-content:center;overflow-y:auto;">
    <div style="position:relative;background:#1e293b;border:1px solid #334155;border-radius:14px;padding:0;max-width:600px;width:95%;margin:32px auto;box-shadow:0 25px 60px rgba(0,0,0,0.6);">
        <!-- Header -->
        <div style="padding:16px 22px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:34px;height:34px;border-radius:8px;background:rgba(251,191,36,0.15);display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;color:#fbbf24;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <h3 style="font-size:16px;font-weight:800;color:#f8fafc;margin:0;">Editar Preventivo</h3>
            </div>
            <button onclick="document.getElementById('edit-modal').style.display='none'" style="color:#64748b;background:none;border:none;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
        </div>
        <!-- Body -->
        <div style="padding:22px;display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div style="grid-column:1/-1;">
                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Cliente <span style="color:#ef4444;">*</span></label>
                <select id="edit-client" onchange="window._editFilterEquip()" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;"></select>
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Equipo <span style="color:#ef4444;">*</span></label>
                <select id="edit-equip" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;"></select>
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Descripci&#243;n <span style="color:#ef4444;">*</span></label>
                <textarea id="edit-job" rows="3" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;resize:vertical;box-sizing:border-box;" placeholder="Describir el trabajo..."></textarea>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Fecha Inicio <span style="color:#ef4444;">*</span></label>
                <input type="date" id="edit-start" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Fecha Mantenimiento <span style="color:#ef4444;">*</span></label>
                <input type="date" id="edit-maint" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:8px 12px;outline:none;box-sizing:border-box;">
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block;font-size:11px;font-weight:700;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Frecuencia</label>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:10px;color:#64748b;margin-bottom:4px;">A&#241;os</label>
                        <input type="number" id="edit-years" min="0" max="10" value="0" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:10px;color:#64748b;margin-bottom:4px;">Meses</label>
                        <input type="number" id="edit-months" min="0" max="12" value="0" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:10px;color:#64748b;margin-bottom:4px;">D&#237;as</label>
                        <input type="number" id="edit-days" min="0" max="31" value="0" style="width:100%;background:#0f172a;border:1px solid #334155;color:#f8fafc;font-size:13px;border-radius:6px;padding:7px 10px;outline:none;box-sizing:border-box;">
                    </div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;grid-column:1/-1;">
                <label style="font-size:12px;font-weight:600;color:#94a3b8;">Programaci&#243;n Autom&#225;tica</label>
                <button type="button" id="edit-auto-btn" onclick="window._toggleAutoEdit()" style="width:36px;height:20px;border-radius:999px;border:none;cursor:pointer;display:inline-flex;align-items:center;padding:2px;background:#475569;justify-content:flex-start;transition:background 0.2s;">
                    <span style="width:16px;height:16px;border-radius:50%;background:white;display:block;"></span>
                </button>
                <input type="hidden" id="edit-auto" value="0">
            </div>
        </div>
        <!-- Footer -->
        <div style="padding:14px 22px;border-top:1px solid #334155;display:flex;justify-content:flex-end;gap:10px;">
            <button onclick="document.getElementById('edit-modal').style.display='none'" style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:9px 20px;font-size:13px;cursor:pointer;font-weight:500;">Cancelar</button>
            <button id="edit-save-btn" onclick="window._saveEdit()" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#0f172a;border:none;border-radius:8px;padding:9px 24px;font-size:13px;font-weight:700;cursor:pointer;">
                &#128190; Actualizar
            </button>
        </div>
    </div>
</div>

<script>
window._editCurrentId = null;

window._editPrev = function(p) {
    window._editCurrentId = p.id;

    var clients = window._allClients   || [];
    var equips  = window._allEquipment || [];

    // Poblar select de Clientes desde datos globales Blade
    var clientSel = document.getElementById('edit-client');
    clientSel.innerHTML = '<option value="">Seleccionar...</option>';
    clients.forEach(function(cl) {
        var op = document.createElement('option');
        op.value = String(cl.id);
        op.textContent = ((cl.name || '') + ' ' + (cl.surname || '')).trim();
        clientSel.appendChild(op);
    });
    clientSel.value = String(p.client_id || '');

    // Poblar select de Equipos filtrado por cliente actual
    window._editAllEquip = equips;
    var equipSel = document.getElementById('edit-equip');
    equipSel.innerHTML = '<option value="">Seleccionar...</option>';
    equips.forEach(function(e) {
        if (!p.client_id || String(e.client_id) === String(p.client_id)) {
            var op = document.createElement('option');
            op.value = String(e.id);
            var label = ((e.brand_name || '') + ' ' + (e.model_name || '')).trim();
            op.textContent = label ? label + ' \u2014 ' + (e.serial_number || '') : (e.serial_number || '');
            equipSel.appendChild(op);
        }
    });
    equipSel.value = String(p.equipment_id || '');

    // Rellenar campos de texto y fecha
    document.getElementById('edit-job').value    = p.job || '';
    // start_date puede venir como "2024-01-15" o ISO, tomamos los primeros 10 chars
    var sd = p.start_date || '';
    document.getElementById('edit-start').value  = sd.substring(0, 10);
    document.getElementById('edit-maint').value  = p.maintenance_date_raw || '';
    document.getElementById('edit-years').value  = p.years  || 0;
    document.getElementById('edit-months').value = p.months || 0;
    document.getElementById('edit-days').value   = p.days   || 0;

    var autoVal = p.auto_schedule ? 1 : 0;
    document.getElementById('edit-auto').value   = autoVal;
    var autoBtn = document.getElementById('edit-auto-btn');
    autoBtn.style.background     = autoVal ? '#3b82f6' : '#475569';
    autoBtn.style.justifyContent = autoVal ? 'flex-end' : 'flex-start';

    document.getElementById('edit-modal').style.display = 'flex';
};

window._editFilterEquip = function() {
    var clientId = document.getElementById('edit-client').value;
    var equipSel = document.getElementById('edit-equip');
    var prevEquipId = equipSel.value; // guardar selección actual
    equipSel.innerHTML = '<option value="">Seleccionar...</option>';

    var equips = window._editAllEquip || [];
    equips.forEach(function(e) {
        if (!clientId || String(e.client_id) === String(clientId)) {
            var op = document.createElement('option');
            op.value = String(e.id);
            op.textContent = ((e.brand_name || '') + ' ' + (e.model_name || '')).trim() + ' — ' + (e.serial_number || '');
            equipSel.appendChild(op);
        }
    });
    // Restaurar selección si sigue disponible
    equipSel.value = prevEquipId;
};

window._toggleAutoEdit = function() {
    var inp = document.getElementById('edit-auto');
    var btn = document.getElementById('edit-auto-btn');
    var val = inp.value === '1' ? 0 : 1;
    inp.value = val;
    btn.style.background = val ? '#3b82f6' : '#475569';
    btn.style.justifyContent = val ? 'flex-end' : 'flex-start';
};

window._saveEdit = function() {
    var client_id    = document.getElementById('edit-client').value;
    var equipment_id = document.getElementById('edit-equip').value;
    var job          = document.getElementById('edit-job').value.trim();
    var start_date   = document.getElementById('edit-start').value;
    var maint_date   = document.getElementById('edit-maint').value;

    if (!client_id || !equipment_id || !job || !start_date || !maint_date) {
        alert('Por favor completa todos los campos requeridos.');
        return;
    }

    var btn = document.getElementById('edit-save-btn');
    btn.disabled = true;
    btn.textContent = 'Guardando...';

    fetch('/preventivos/' + window._editCurrentId, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            client_id:        client_id,
            equipment_id:     equipment_id,
            job:              job,
            start_date:       start_date,
            maintenance_date: maint_date,
            years:            parseInt(document.getElementById('edit-years').value)  || 0,
            months:           parseInt(document.getElementById('edit-months').value) || 0,
            days:             parseInt(document.getElementById('edit-days').value)   || 0,
            auto_schedule:    document.getElementById('edit-auto').value === '1' ? 1 : 0,
            fixed:            0
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            document.getElementById('edit-modal').style.display = 'none';
            window.location.reload();
        } else {
            alert(data.message || 'Error al actualizar.');
            btn.disabled = false;
            btn.innerHTML = '&#128190; Actualizar';
        }
    })
    .catch(function() {
        alert('Error de conexión.');
        btn.disabled = false;
        btn.innerHTML = '&#128190; Actualizar';
    });
};
</script>

<!-- Modal Eliminar Nativo -->
<div id="del-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.75);align-items:center;justify-content:center;">
    <div style="position:relative;background:linear-gradient(135deg,#0f172a,#1e293b);border:1px solid #7f1d1d;border-radius:16px;padding:36px 32px;text-align:center;max-width:380px;width:90%;box-shadow:0 25px 60px rgba(239,68,68,0.25);overflow:hidden;">
        <div style="position:absolute;inset:0;background:radial-gradient(circle at 50% 0%,rgba(239,68,68,0.12) 0%,transparent 65%);pointer-events:none;"></div>
        <div style="margin:0 auto 18px;width:66px;height:66px;border-radius:50%;background:linear-gradient(135deg,#dc2626,#ef4444);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 12px rgba(239,68,68,0.1);">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:32px;height:32px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 style="font-size:19px;font-weight:800;color:#f8fafc;margin:0 0 8px;position:relative;">&#191;Eliminar preventivo?</h3>
        <p style="font-size:13px;color:#94a3b8;margin:0 0 6px;line-height:1.6;position:relative;">Esta acci&#243;n es <strong style="color:#f87171;">irreversible</strong>. Se eliminar&#225;:</p>
        <p id="del-name" style="font-size:13px;color:#fca5a5;font-weight:600;margin:0 0 26px;word-break:break-word;position:relative;"></p>
        <div style="display:flex;gap:10px;justify-content:center;position:relative;">
            <button onclick="document.getElementById('del-modal').style.display='none'" style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:9px 22px;font-size:13px;font-weight:500;cursor:pointer;">Cancelar</button>
            <button id="del-confirm-btn" style="background:linear-gradient(135deg,#dc2626,#ef4444);color:white;border:none;border-radius:8px;padding:9px 24px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 12px rgba(239,68,68,0.4);">
                &#128465; S&#237;, eliminar
            </button>
        </div>
    </div>
</div>

<script>

window._playPrev = function(p) {
    window._openNewOrder(p);
};
window._delPrev = function(p) {
    var id = p.id;
    var nameEl = document.getElementById('del-name');
    if (nameEl) nameEl.textContent = (p.client_name || '') + ' — ' + (p.job || '');
    var modal = document.getElementById('del-modal');
    modal.style.display = 'flex';
    var btn = document.getElementById('del-confirm-btn');
    btn.disabled = false;
    btn.innerHTML = '&#128465; Sí, eliminar';
    btn.onclick = function() {
        btn.disabled = true;
        btn.textContent = 'Eliminando...';
        fetch('/preventivos/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                modal.style.display = 'none';
                // Recargar la pagina para reflejar el cambio
                window.location.reload();
            } else {
                alert(data.message || 'Error al eliminar.');
                btn.disabled = false;
                btn.innerHTML = '&#128465; Sí, eliminar';
            }
        })
        .catch(function() {
            alert('Error de conexión.');
            btn.disabled = false;
            btn.innerHTML = '&#128465; Sí, eliminar';
        });
    };
};

function switchPrevTab(tab) {
    var pendDiv = document.getElementById('tab-pendientes-content');
    var execDiv = document.getElementById('tab-ejecucion-content');
    var pendBtn  = document.getElementById('tab-btn-pendientes');
    var execBtn  = document.getElementById('tab-btn-ejecucion');

    if (tab === 'pendientes') {
        if (pendDiv) pendDiv.style.display = '';
        if (execDiv) execDiv.style.display = 'none';
        if (pendBtn) { pendBtn.className = pendBtn.className.replace('border-transparent text-gray-400','border-gray-300 text-white'); pendBtn.style.borderBottomColor='#d1d5db'; pendBtn.style.color='white'; }
        if (execBtn) { execBtn.style.borderBottomColor='transparent'; execBtn.style.color='#9ca3af'; }
    } else {
        if (pendDiv) pendDiv.style.display = 'none';
        if (execDiv) execDiv.style.display = '';
        if (execBtn) { execBtn.style.borderBottomColor='#4ade80'; execBtn.style.color='#4ade80'; }
        if (pendBtn) { pendBtn.style.borderBottomColor='transparent'; pendBtn.style.color='#9ca3af'; }
    }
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
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/service_center/preventives/index.blade.php ENDPATH**/ ?>
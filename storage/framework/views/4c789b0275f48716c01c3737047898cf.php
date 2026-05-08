<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'exportRoute' => null,
    'filters' => [],
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'exportRoute' => null,
    'filters' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!-- Refresh Button -->
<button @click="window.location.reload()" class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition" title="Actualizar">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
    </svg>
</button>

<!-- Download Dropdown -->
<?php if($exportRoute): ?>
<div class="relative" x-data="{ showDownload: false }">
    <button @click="showDownload = !showDownload" @click.outside="showDownload = false"
        class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition" title="Descargar">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
    </button>
    <div x-show="showDownload"
         x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 mt-1 w-44 bg-gray-800 border border-black rounded-lg shadow-xl z-50" style="display:none;">
        <a href="<?php echo e(route($exportRoute, 'excel')); ?>" target="_blank"
           class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-t-lg transition">
            <span class="flex items-center justify-center w-6 h-6 bg-green-700 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8.5 17l-1.5-2.5L5.5 17H4l2.1-3.5L4.1 10h1.5l1.4 2.4L8.4 10H10L8 13.5 10 17H8.5z"/></svg>
            </span>
            Descargar Excel
        </a>
        <a href="<?php echo e(route($exportRoute, 'pdf')); ?>" target="_blank"
           class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-gray-200 hover:bg-gray-700 rounded-b-lg transition">
            <span class="flex items-center justify-center w-6 h-6 bg-red-700 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM9 13H7v-1h2v1zm0-3H7V9h2v1zm5 6H7v-1h7v1zm0-3h-4v-1h4v1z"/></svg>
            </span>
            Descargar PDF
        </a>
    </div>
</div>
<?php else: ?>
<button class="p-2 bg-gray-800 text-gray-400 rounded hover:text-white hover:bg-gray-700 border border-black transition" title="Descargar" disabled>
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
    </svg>
</button>
<?php endif; ?>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/components/toolbar-icons.blade.php ENDPATH**/ ?>
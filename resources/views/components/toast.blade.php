@props(['type' => 'success', 'message' => ''])

@php
    $icons = [
        'success' => '<path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>',
        'info' => '<path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 7a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1 7H9v-5h2v5Z"/>',
        'warning' => '<path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/>',
        'danger' => '<path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z"/>',
    ];

    $colors = [
        'success' => 'bg-green-50 text-green-700 border border-green-200',
        'info' => 'bg-blue-50 text-blue-700 border border-blue-200',
        'warning' => 'bg-orange-50 text-orange-700 border border-orange-200',
        'danger' => 'bg-red-50 text-red-700 border border-red-200',
    ];

    $iconColors = [
        'success' => 'bg-green-100 text-green-500',
        'info' => 'bg-blue-100 text-blue-500',
        'warning' => 'bg-orange-100 text-orange-500',
        'danger' => 'bg-red-100 text-red-500',
    ];
@endphp

<div 
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 4000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-x-5"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-5"
    class="flex items-center w-full max-w-xs p-4 mb-4 rounded-lg shadow-sm {{ $colors[$type] }}"
    role="alert"
>
    <!-- Icon -->
    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-full {{ $iconColors[$type] }}">
        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            {!! $icons[$type] !!}
        </svg>
    </div>

    <!-- Message -->
    <div class="ms-3 text-sm font-medium">
        {{ $message }}
    </div>

    <!-- Close button -->
    <button type="button" @click="show = false"
        class="ms-auto text-gray-400 hover:text-gray-700 rounded-lg p-1.5 hover:bg-gray-100 transition">
        <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
</div>

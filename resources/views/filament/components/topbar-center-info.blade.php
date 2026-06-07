@php
$today = now();
@endphp

<div class="pointer-events-none absolute inset-y-0 left-1/2 hidden -translate-x-1/2 xl:flex items-center">
    <div class="flex items-center gap-2 rounded-xl border border-gray-200/80 bg-white/85 px-3 py-1.5 shadow-sm backdrop-blur dark:border-white/10 dark:bg-gray-900/85">
        <span class="max-w-44 truncate whitespace-nowrap text-sm font-semibold text-gray-950 dark:text-white">
            {{ $activeAcademicSession ?: 'No active session' }}
        </span>

        <span class="text-gray-300 dark:text-gray-600">|</span>

        <span class="whitespace-nowrap text-sm font-medium text-gray-700 dark:text-gray-200">
            {{ $today->format('d M Y') }}
        </span>

        <span class="text-gray-300 dark:text-gray-600">|</span>

        <span class="whitespace-nowrap text-sm font-medium text-gray-700 dark:text-gray-200">
            {{ $today->format('l') }}
        </span>
    </div>
</div>
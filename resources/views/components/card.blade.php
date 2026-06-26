@props(['title' => null, 'actions' => null])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800']) }}>
    @if ($title || $actions)
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3 dark:border-gray-700">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">{{ $title }}</h3>
            <div>{{ $actions }}</div>
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>

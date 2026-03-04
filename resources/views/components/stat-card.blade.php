@props([
    'label',
    'value' => '0',
    'iconBg' => 'bg-indigo-50',
    'iconColor' => 'text-indigo-600',
    'footer' => null,
])

<div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $value }}</p>
        </div>
        <div class="rounded-full {{ $iconBg }} p-3">
            {{ $icon }}
        </div>
    </div>
    @if($footer)
        <div class="mt-3 text-sm text-gray-400">{{ $footer }}</div>
    @else
        <div class="mt-3 flex items-center gap-1 text-sm">
            {{ $slot }}
        </div>
    @endif
</div>

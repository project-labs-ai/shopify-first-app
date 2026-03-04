@props([
    'title',
    'action' => null,
    'actionUrl' => '#',
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-sm ring-1 ring-gray-200']) }}>
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-900">{{ $title }}</h3>
        @if($action)
            <a href="{{ $actionUrl }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">{{ $action }}</a>
        @endif
    </div>
    <div class="divide-y divide-gray-100">
        {{ $slot }}
    </div>
</div>

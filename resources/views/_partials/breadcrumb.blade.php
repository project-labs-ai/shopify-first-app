@php
    $shopifyParams = array_filter(request()->only(['host', 'shop', 'embedded', 'token']));
@endphp
<nav aria-label="Breadcrumb" class="px-4 sm:px-6 lg:px-8 py-3">
    <ol class="flex items-center gap-1.5 text-sm">
        <li>
            <a href="{{ route('home', $shopifyParams) }}" class="text-gray-400 hover:text-gray-500">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7z" clip-rule="evenodd"/>
                </svg>
            </a>
        </li>
        @hasSection('breadcrumb')
            @yield('breadcrumb')
        @else
            <li class="flex items-center gap-1.5">
                <svg class="h-4 w-4 text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06z" clip-rule="evenodd"/>
                </svg>
                <span class="font-medium text-gray-700">@yield('title')</span>
            </li>
        @endif
    </ol>
</nav>

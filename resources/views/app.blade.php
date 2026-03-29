<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="shopify-api-key" content="{{ \Osiset\ShopifyApp\Util::getShopifyConfig('api_key', $shopDomain ?? Auth::user()->name ) }}"/>

        <title>{{ config('shopify-app.app_name') }}</title>

        {{-- Shopify App Bridge --}}
        <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script>

        {{-- Vite Assets --}}
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @yield('styles')
    </head>

    <body>
        {{-- Shopify Title Bar --}}
        @include('_partials.title-bar')

        {{-- Navigation --}}
        @include('_partials.nav')

        {{-- Breadcrumb --}}
        @include('_partials.breadcrumb')

        {{-- Page Content --}}
        <div class="px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </div>

        {{-- Shopify Token Handler --}}
        @if(\Osiset\ShopifyApp\Util::isMPAApplication())
            @include('shopify-app::partials.token_handler')
        @endif

        {{-- Configure Theme Modal --}}
        @include('_partials.configure-modal')

        {{-- Scripts --}}
        @yield('scripts')

        <script>
            document.addEventListener('click', function(e) {
                const profileDropdown = document.getElementById('profile-dropdown');
                const profileMenu = document.getElementById('profile-menu');
                if (profileDropdown && profileMenu && !profileDropdown.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }

                const exportDropdown = document.getElementById('export-dropdown');
                const exportMenu = document.getElementById('export-menu');
                if (exportDropdown && exportMenu && !exportDropdown.contains(e.target)) {
                    exportMenu.classList.add('hidden');
                }
            });
        </script>
    </body>
</html>

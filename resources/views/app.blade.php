<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="shopify-api-key" content="{{ \Osiset\ShopifyApp\Util::getShopifyConfig('api_key', $shopDomain ?? Auth::user()->name ) }}"/>
        <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script>
        <title>{{ config('shopify-app.app_name') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        @yield('styles')
    </head>

    <body>
        <ui-title-bar title="@yield('title')">
            <button onclick="console.log('Secondary action')">Secondary action</button>
            <button variant="primary" onclick="console.log('Primary action')">
                Primary action
            </button>
        </ui-title-bar>
        @include('_partials.nav')

        <div class="px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </div>

        @if(\Osiset\ShopifyApp\Util::isMPAApplication())
            @include('shopify-app::partials.token_handler')
        @endif
        @yield('scripts')
    </body>
</html>
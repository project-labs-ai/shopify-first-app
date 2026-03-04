@php
    $shopifyParams = array_filter(request()->only(['host', 'shop', 'embedded', 'token']));
@endphp
<nav class="bg-white border-b border-gray-200">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left: Logo + Nav Links -->
            <div class="flex items-stretch gap-8">
                <div class="flex shrink-0 items-center">
                    <svg class="h-8 w-8 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                    <span class="ml-2 text-xl font-bold text-gray-900">Wishlist</span>
                </div>
                <div class="hidden sm:flex sm:items-stretch sm:gap-1">
                    <a href="{{ route('home', $shopifyParams) }}" class="inline-flex items-center border-b-2 px-3 pt-1 text-sm font-medium transition {{ request()->routeIs('home') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">Dashboard</a>
                    <a href="{{ route('products', $shopifyParams) }}" class="inline-flex items-center border-b-2 px-3 pt-1 text-sm font-medium transition {{ request()->routeIs('products') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">Products</a>
                    <a href="{{ route('customers', $shopifyParams) }}" class="inline-flex items-center border-b-2 px-3 pt-1 text-sm font-medium transition {{ request()->routeIs('customers') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">Customers</a>
                    <a href="{{ route('analytics', $shopifyParams) }}" class="inline-flex items-center border-b-2 px-3 pt-1 text-sm font-medium transition {{ request()->routeIs('analytics') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">Analytics</a>
                    <a href="{{ route('settings', $shopifyParams) }}" class="inline-flex items-center border-b-2 px-3 pt-1 text-sm font-medium transition {{ request()->routeIs('settings') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">Settings</a>
                </div>
            </div>

            <!-- Right: Notifications + Profile -->
            <div class="hidden sm:flex sm:items-center sm:gap-4">
                <button type="button" class="relative rounded-full bg-white p-1.5 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <span class="sr-only">View notifications</span>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <!-- Profile Dropdown -->
                <div class="relative" id="profile-dropdown">
                    <button type="button" onclick="document.getElementById('profile-menu').classList.toggle('hidden')" class="flex items-center gap-3 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span class="sr-only">Open user menu</span>
                        <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center">
                            <span class="text-sm font-medium text-white">U</span>
                        </div>
                    </button>

                    <div id="profile-menu" class="hidden absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Your Profile</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Settings</a>
                        <div class="border-t border-gray-100"></div>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Sign out</a>
                    </div>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="sr-only">Open main menu</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden sm:hidden border-t border-gray-200">
        <div class="space-y-1 pb-3 pt-2">
            <a href="{{ route('home', $shopifyParams) }}" class="block border-l-4 py-2 pl-3 pr-4 text-base font-medium {{ request()->routeIs('home') ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700' }}">Dashboard</a>
            <a href="{{ route('products', $shopifyParams) }}" class="block border-l-4 py-2 pl-3 pr-4 text-base font-medium {{ request()->routeIs('products') ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700' }}">Products</a>
            <a href="{{ route('customers', $shopifyParams) }}" class="block border-l-4 py-2 pl-3 pr-4 text-base font-medium {{ request()->routeIs('customers') ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700' }}">Customers</a>
            <a href="{{ route('analytics', $shopifyParams) }}" class="block border-l-4 py-2 pl-3 pr-4 text-base font-medium {{ request()->routeIs('analytics') ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700' }}">Analytics</a>
            <a href="{{ route('settings', $shopifyParams) }}" class="block border-l-4 py-2 pl-3 pr-4 text-base font-medium {{ request()->routeIs('settings') ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700' }}">Settings</a>
        </div>
        <div class="border-t border-gray-200 pb-3 pt-4">
            <div class="flex items-center px-4">
                <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center">
                    <span class="text-sm font-medium text-white">U</span>
                </div>
                <div class="ml-3">
                    <div class="text-base font-medium text-gray-800">User</div>
                    <div class="text-sm font-medium text-gray-500">user@example.com</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <a href="#" class="block px-4 py-2 text-base font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-700">Your Profile</a>
                <a href="#" class="block px-4 py-2 text-base font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-700">Settings</a>
                <a href="#" class="block px-4 py-2 text-base font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-700">Sign out</a>
            </div>
        </div>
    </div>
</nav>

<script>
    // Close profile dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('profile-dropdown');
        const menu = document.getElementById('profile-menu');
        if (dropdown && menu && !dropdown.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>

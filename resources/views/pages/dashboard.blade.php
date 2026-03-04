@extends('app')
@section('title', 'Dashboard')
@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Today's Wishlists</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">0</p>
                </div>
                <div class="rounded-full bg-indigo-50 p-3">
                    <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-sm">
                <svg class="h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 17a.75.75 0 0 1-.75-.75V5.612L5.29 9.77a.75.75 0 0 1-1.08-1.04l5.25-5.5a.75.75 0 0 1 1.08 0l5.25 5.5a.75.75 0 1 1-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0 1 10 17z" clip-rule="evenodd"/>
                </svg>
                <span class="text-green-600 font-medium">0%</span>
                <span class="text-gray-400">vs yesterday</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Yesterday's Wishlists</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">0</p>
                </div>
                <div class="rounded-full bg-amber-50 p-3">
                    <svg class="h-5 w-5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-sm">
                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 10z" clip-rule="evenodd"/>
                </svg>
                <span class="text-gray-500 font-medium">0%</span>
                <span class="text-gray-400">vs prior day</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Wishlists</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">0</p>
                </div>
                <div class="rounded-full bg-emerald-50 p-3">
                    <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-sm">
                <span class="text-gray-400">All time</span>
            </div>
        </div>
    </div>

    {{-- Two Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Top Wishlisted Products --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900">Top Wishlisted Products</h3>
                <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all</a>
            </div>
            <div class="divide-y divide-gray-100">
                <div class="flex items-center justify-center py-12 text-sm text-gray-400">
                    No wishlisted products yet
                </div>
                {{-- Example row (will be populated with real data)
                <div class="flex items-center gap-4 px-5 py-3">
                    <div class="h-10 w-10 rounded-md bg-gray-100 flex-shrink-0"></div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 truncate">Product Name</p>
                        <p class="text-xs text-gray-500">Added 12 times</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">12</span>
                </div>
                --}}
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900">Recent Activity</h3>
            </div>
            <div class="divide-y divide-gray-100">
                <div class="flex items-center justify-center py-12 text-sm text-gray-400">
                    No recent activity
                </div>
                {{-- Example activity item (will be populated with real data)
                <div class="flex items-start gap-3 px-5 py-3">
                    <div class="mt-0.5 rounded-full bg-indigo-50 p-1.5">
                        <svg class="h-3.5 w-3.5 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-gray-700"><span class="font-medium">John</span> added <span class="font-medium">Product</span> to wishlist</p>
                        <p class="text-xs text-gray-400 mt-0.5">2 minutes ago</p>
                    </div>
                </div>
                --}}
            </div>
        </div>
    </div>

    {{-- Unique Customers + Conversion Rate --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Unique Customers</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">0</p>
                </div>
                <div class="rounded-full bg-violet-50 p-3">
                    <svg class="h-5 w-5 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-400">Customers with wishlists</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Conversion Rate</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">0%</p>
                </div>
                <div class="rounded-full bg-rose-50 p-3">
                    <svg class="h-5 w-5 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-400">Wishlists converted to orders</div>
        </div>
    </div>
@endsection
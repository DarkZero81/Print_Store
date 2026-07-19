<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('app.admin.dashboard') }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100 font-sans antialiased">
    <div class="flex min-h-screen">
        <aside class="w-60 shrink-0 border-e border-gray-200 bg-white">
            <div class="border-b border-gray-200 p-4">
                <a href="{{ route('home') }}" class="block text-lg font-bold text-gray-900">
                    {{ config('app.name') }}
                </a>
                <p class="text-xs text-gray-500">{{ __('app.admin.dashboard') }}</p>
            </div>

            <nav class="space-y-1 p-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                    {{ __('app.admin.dashboard') }}
                </a>
                <a href="{{ route('admin.products') }}" class="block rounded-md px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.products') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                    {{ __('app.admin.products') }}
                </a>
                <a href="{{ route('admin.categories') }}" class="block rounded-md px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.categories') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                    {{ __('app.admin.categories') }}
                </a>
                <a href="{{ route('admin.tags') }}" class="block rounded-md px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.tags') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                    {{ __('app.admin.tags') }}
                </a>
                <a href="{{ route('admin.sizes') }}" class="block rounded-md px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.sizes') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                    {{ __('app.admin.sizes') }}
                </a>
                <a href="{{ route('admin.promos') }}" class="block rounded-md px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.promos') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                    {{ __('app.admin.promos') }}
                </a>

                <div class="my-2 border-t border-gray-200"></div>

                <a href="{{ route('home') }}" class="block rounded-md px-3 py-2 font-medium text-gray-500 hover:bg-gray-100">
                    &larr; {{ __('app.nav.home') }}
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>

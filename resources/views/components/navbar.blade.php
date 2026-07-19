@php
    $locale = app()->getLocale();
@endphp

<header class="sticky top-0 z-40 border-b border-gray-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="text-lg font-bold text-gray-900">
            {{ __('app.app_name') }}
        </a>

        <div class="flex items-center gap-2 sm:gap-4">
            <a href="{{ route('catalog') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                {{ __('app.nav.catalog') }}
            </a>

            @auth
                <a href="{{ route('favorites.index') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                    {{ __('app.nav.favorites') }}
                </a>

                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50">
                        {{ __('app.nav.admin') }}
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                        {{ __('app.nav.logout') }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                    {{ __('app.nav.login') }}
                </a>
                <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    {{ __('app.nav.register') }}
                </a>
            @endauth

            <div class="flex items-center rounded-md border border-gray-200">
                <a href="{{ route('locale.switch', 'ar') }}"
                   class="px-2 py-1 text-xs font-medium {{ $locale === 'ar' ? 'bg-gray-900 text-white' : 'text-gray-600' }} rounded-s-md">
                    ع
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                   class="px-2 py-1 text-xs font-medium {{ $locale === 'en' ? 'bg-gray-900 text-white' : 'text-gray-600' }} rounded-e-md">
                    EN
                </a>
            </div>
        </div>
    </nav>
</header>

@php
    $navCategories = \App\Models\Category::ordered()->get();
@endphp

@if ($navCategories->isNotEmpty())
    <div class="border-b border-gray-200 bg-gray-50">
        <nav class="mx-auto flex max-w-7xl items-center gap-1 overflow-x-auto px-4 py-2 sm:px-6 lg:px-8">
            <a href="{{ route('catalog') }}"
               class="whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-white hover:text-gray-900">
                {{ __('app.catalog.all_categories') }}
            </a>
            @foreach ($navCategories as $navCategory)
                <a href="{{ route('categories.show', $navCategory->slug) }}"
                   class="whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-white hover:text-gray-900">
                    {{ $navCategory->name }}
                </a>
            @endforeach
        </nav>
    </div>
@endif

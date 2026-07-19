<div>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ __('app.admin.dashboard') }}</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">{{ __('app.admin.products') }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $productsCount }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">{{ __('app.admin.categories') }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $categoriesCount }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">{{ __('app.admin.promos') }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $promosCount }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">{{ __('app.home.featured') }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $featuredCount }}</p>
        </div>
    </div>
</div>

<div>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ __('app.catalog.title') }}</h1>

    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <input type="search" wire:model.live="search" placeholder="{{ __('app.catalog.search') }}"
               class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 lg:max-w-sm" />

        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="categoryId" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="">{{ __('app.catalog.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="tagId" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="">{{ __('app.catalog.all_tags') }}</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>

            <button wire:click="clearFilters" class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                {{ __('app.common.cancel') }}
            </button>
        </div>
    </div>

    @if ($products->isEmpty())
        <p class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">
            {{ __('app.catalog.empty') }}
        </p>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <livewire:product-card :product="$product" :key="'cat-'.$product->id" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>

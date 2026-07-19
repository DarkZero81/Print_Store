<div>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ __('app.favorites.title') }}</h1>

    @if ($favorites->isEmpty())
        <div class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center">
            <p class="text-gray-500">{{ __('app.favorites.empty') }}</p>
            <a href="{{ route('catalog') }}" class="mt-3 inline-block font-medium text-indigo-600 hover:underline">
                {{ __('app.favorites.empty_cta') }}
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($favorites as $favorite)
                @php $product = $favorite->product; @endphp
                <div class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
                    <a href="{{ route('products.show', $product->slug) }}" class="h-20 w-16 shrink-0 overflow-hidden rounded-md bg-gray-100">
                        @if ($product->coverUrl())
                            <img src="{{ $product->coverUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                        @endif
                    </a>

                    <div class="min-w-0 flex-1">
                        <a href="{{ route('products.show', $product->slug) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                            {{ $product->name }}
                        </a>
                        <p class="text-sm font-semibold text-gray-700">{{ number_format($product->price, 2) }}</p>
                        @if ($favorite->custom_size)
                            <p class="text-xs text-indigo-600">{{ __('app.product.custom_size') }}: {{ $favorite->custom_size }}</p>
                        @endif
                    </div>

                    <button wire:click="remove({{ $product->id }})" wire:confirm="{{ __('app.common.confirm_delete') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50">
                        {{ __('app.common.delete') }}
                    </button>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $favorites->links() }}
        </div>
    @endif
</div>

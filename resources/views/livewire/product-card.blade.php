<article class="group flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
    <a href="{{ route('products.show', $product->slug) }}" class="block aspect-[4/5] overflow-hidden bg-gray-100">
        @if ($product->coverUrl())
            <img src="{{ $product->coverUrl() }}" alt="{{ $product->name }}"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy" />
        @else
            <div class="flex h-full w-full items-center justify-center text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-12 w-12">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                </svg>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs text-gray-500">
            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-indigo-600">
                {{ $product->category->name }}
            </a>
        </p>
        <a href="{{ route('products.show', $product->slug) }}" class="mt-1 line-clamp-2 font-medium text-gray-900 hover:text-indigo-600">
            {{ $product->name }}
        </a>
        <div class="mt-auto flex items-center justify-between pt-3">
            <span class="text-lg font-bold text-gray-900">{{ number_format($product->price, 2) }}</span>
            <livewire:favorite-button :product="$product" :key="'fav-'.$product->id" />
        </div>
    </div>
</article>

<div class="space-y-8">
    <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:underline">
        &larr; {{ __('app.product.back') }}
    </a>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- Gallery --}}
        <div>
            <div class="aspect-[4/5] overflow-hidden rounded-xl border border-gray-200 bg-gray-100">
                @if ($images->isNotEmpty())
                    <img src="{{ $images->get($activeImage, $images->first())->url() }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                @elseif ($product->coverUrl())
                    <img src="{{ $product->coverUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                @else
                    <div class="flex h-full w-full items-center justify-center text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-16 w-16">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                        </svg>
                    </div>
                @endif
            </div>

            @if ($images->count() > 1)
                <div class="mt-3 flex gap-2 overflow-x-auto">
                    @foreach ($images as $index => $image)
                        <button wire:click="selectImage({{ $index }})"
                                class="h-16 w-16 shrink-0 overflow-hidden rounded-md border-2 {{ $activeImage === $index ? 'border-indigo-600' : 'border-transparent' }}">
                            <img src="{{ $image->url() }}" alt="" class="h-full w-full object-cover" />
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Details --}}
        <div class="space-y-5">
            <div>
                <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                <h1 class="mt-1 text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
            </div>

            <p class="text-2xl font-bold text-gray-900">{{ number_format($product->price, 2) }}</p>

            <div>
                <h2 class="mb-1 text-sm font-semibold text-gray-700">{{ __('app.product.description') }}</h2>
                <p class="whitespace-pre-line text-gray-600">{{ $product->description }}</p>
            </div>

            @if ($product->sizes->isNotEmpty())
                <div>
                    <h2 class="mb-2 text-sm font-semibold text-gray-700">{{ __('app.product.size') }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->sizes as $size)
                            <span class="inline-flex items-center rounded-full border border-gray-300 px-3 py-1 text-sm text-gray-700">
                                {{ $size->label }}
                                @if ($size->width_cm && $size->height_cm)
                                    ({{ $size->width_cm }}×{{ $size->height_cm }} cm)
                                @endif
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($product->tags->isNotEmpty())
                <div class="flex flex-wrap gap-2">
                    @foreach ($product->tags as $tag)
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif

            <div>
                <livewire:favorite-button :product="$product" :key="'show-'.$product->id" />
            </div>
        </div>
    </div>
</div>

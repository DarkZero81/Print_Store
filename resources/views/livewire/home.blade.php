<div class="space-y-12">
    {{-- Categories --}}
    @if ($categories->isNotEmpty())
        <section>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-6 text-center font-medium text-gray-800 shadow-sm transition hover:border-indigo-300 hover:text-indigo-600">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Hero / Promos --}}
    <section>
        <div class="mb-4 flex items-end justify-between">
            <h2 class="text-xl font-bold text-gray-900">{{ __('app.home.promos') }}</h2>
        </div>

        @if ($promos->isEmpty())
            <p class="rounded-lg border border-dashed border-gray-300 bg-white p-6 text-center text-gray-500">
                {{ __('app.home.no_promos') }}
            </p>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($promos as $promo)
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        @if ($promo->image)
                            <img src="{{ asset('storage/'.$promo->image) }}" alt="{{ $promo->title }}" class="h-32 w-full object-cover" />
                        @endif
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900">{{ $promo->title }}</h3>
                            <p class="mt-1 line-clamp-3 text-sm text-gray-600">{{ $promo->body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Featured products --}}
    <section>
        <div class="mb-4 flex items-end justify-between">
            <h2 class="text-xl font-bold text-gray-900">{{ __('app.home.featured') }}</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-medium text-indigo-600 hover:underline">
                {{ __('app.home.view_all') }}
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($featured as $product)
                <livewire:product-card :product="$product" :key="'home-'.$product->id" />
            @endforeach
        </div>
    </section>

    {{-- Latest products --}}
    <section>
        <div class="mb-4 flex items-end justify-between">
            <h2 class="text-xl font-bold text-gray-900">{{ __('app.nav.catalog') }}</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-medium text-indigo-600 hover:underline">
                {{ __('app.home.view_all') }}
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($latest as $product)
                <livewire:product-card :product="$product" :key="'latest-'.$product->id" />
            @endforeach
        </div>
    </section>
</div>

<div>
    <button type="button" wire:click="toggle"
            class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition
                   {{ $isFavorite ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
             stroke="currentColor" class="h-4 w-4">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
        </svg>
        {{ $isFavorite ? __('app.product.remove_favorite') : __('app.product.add_favorite') }}
    </button>

    @auth
        <button type="button" wire:click="$toggle('showCustom')"
                class="ms-2 text-xs font-medium text-indigo-600 hover:underline">
            {{ __('app.product.custom_size') }}
        </button>

        @if ($showCustom)
            <div class="mt-2">
                <input type="text" wire:model="customSize"
                       placeholder="{{ __('app.product.custom_size_placeholder') }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('customSize') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        @endif
    @else
        <p class="mt-2 text-xs text-gray-500">{{ __('app.product.login_to_favorite') }}</p>
    @endauth
</div>

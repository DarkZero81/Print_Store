<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('app.admin.products') }}</h1>
        @if (! $showForm)
            <button wire:click="create" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                + {{ __('app.admin.create') }}
            </button>
        @endif
    </div>

    @if (session('message'))
        <div class="mb-4 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('message') }}</div>
    @endif

    @if ($showForm)
        <form wire:submit="save" class="mb-8 space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.auth.name') }} (AR)</label>
                    <input type="text" wire:model="name_ar" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                    @error('name_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.auth.name') }} (EN)</label>
                    <input type="text" wire:model="name_en" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                    @error('name_en') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.product.description') }} (AR)</label>
                    <textarea wire:model="description_ar" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                    @error('description_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.product.description') }} (EN)</label>
                    <textarea wire:model="description_en" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                    @error('description_en') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.catalog.all_categories') }}</label>
                    <select wire:model="category_id" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.product.size') }}</label>
                    <input type="number" step="0.01" wire:model="price" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                    @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" wire:model="featured" class="rounded border-gray-300 text-indigo-600" />
                    {{ __('app.home.featured') }}
                </label>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.product.size') }}</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($sizes as $size)
                        <label class="inline-flex items-center gap-1 rounded-md border border-gray-300 px-3 py-1 text-sm">
                            <input type="checkbox" value="{{ $size->id }}" wire:model="sizeIds" class="rounded border-gray-300 text-indigo-600" />
                            {{ $size->label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.admin.tags') }}</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <label class="inline-flex items-center gap-1 rounded-md border border-gray-300 px-3 py-1 text-sm">
                            <input type="checkbox" value="{{ $tag->id }}" wire:model="tagIds" class="rounded border-gray-300 text-indigo-600" />
                            {{ $tag->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.admin.products') }} — {{ 'Images' }}</label>
                <input type="file" multiple wire:model="newImages" class="block w-full text-sm text-gray-500 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-600" />
                @error('newImages.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

                @if (count($newImages))
                    <div class="mt-3 flex gap-2">
                        @foreach ($newImages as $image)
                            <img src="{{ $image->temporaryUrl() }}" class="h-20 w-20 rounded-md object-cover" />
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex gap-2">
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    {{ __('app.admin.save') }}
                </button>
                <button type="button" wire:click="create" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    {{ __('app.admin.cancel') }}
                </button>
            </div>
        </form>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-start text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start">{{ 'Image' }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.auth.name') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.catalog.all_categories') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.product.size') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.home.featured') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.common.edit') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($product->coverUrl())
                                <img src="{{ $product->coverUrl() }}" class="h-12 w-12 rounded-md object-cover" alt="" />
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->price }}</td>
                        <td class="px-4 py-3">
                            @if ($product->featured)
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-700">✓</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-end">
                            <button wire:click="edit({{ $product->id }})" class="font-medium text-indigo-600 hover:underline">{{ __('app.common.edit') }}</button>
                            <button wire:click="delete({{ $product->id }})" wire:confirm="{{ __('app.common.confirm_delete') }}" class="ms-3 font-medium text-rose-600 hover:underline">{{ __('app.common.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">{{ __('app.catalog.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>

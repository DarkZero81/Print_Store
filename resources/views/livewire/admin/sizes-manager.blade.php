<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('app.admin.sizes') }}</h1>
        @if (! $showForm)
            <button wire:click="create" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">+ {{ __('app.admin.create') }}</button>
        @endif
    </div>

    @if ($showForm)
        <form wire:submit="save" class="mb-8 grid gap-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Label' }}</label>
                <input type="text" wire:model="label" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('label') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Width (cm)' }}</label>
                <input type="number" step="0.1" wire:model="width_cm" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('width_cm') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Height (cm)' }}</label>
                <input type="number" step="0.1" wire:model="height_cm" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('height_cm') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Price modifier' }}</label>
                <input type="number" step="0.01" wire:model="price_modifier" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('price_modifier') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" wire:model="is_default" class="rounded border-gray-300 text-indigo-600" />
                    {{ 'Default size' }}
                </label>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">{{ __('app.admin.save') }}</button>
                <button type="button" wire:click="create" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.admin.cancel') }}</button>
            </div>
        </form>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-start">{{ 'Label' }}</th>
                    <th class="px-4 py-3 text-start">{{ 'Dimensions' }}</th>
                    <th class="px-4 py-3 text-start">{{ 'Price modifier' }}</th>
                    <th class="px-4 py-3 text-start">{{ 'Default' }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.common.edit') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($sizes as $size)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $size->label }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            @if ($size->width_cm && $size->height_cm)
                                {{ $size->width_cm }}×{{ $size->height_cm }} cm
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $size->price_modifier ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($size->is_default)
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-700">✓</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-end">
                            <button wire:click="edit({{ $size->id }})" class="font-medium text-indigo-600 hover:underline">{{ __('app.common.edit') }}</button>
                            <button wire:click="delete({{ $size->id }})" wire:confirm="{{ __('app.common.confirm_delete') }}" class="ms-3 font-medium text-rose-600 hover:underline">{{ __('app.common.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('app.catalog.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $sizes->links() }}</div>
</div>

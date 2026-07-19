<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('app.admin.categories') }}</h1>
        @if (! $showForm)
            <button wire:click="create" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">+ {{ __('app.admin.create') }}</button>
        @endif
    </div>

    @if (session('message'))
        <div class="mb-4 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('message') }}</div>
    @endif

    @if ($showForm)
        <form wire:submit="save" class="mb-8 grid gap-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:grid-cols-2">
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
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Slug</label>
                <input type="text" wire:model="slug" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Sort order' }}</label>
                <input type="number" wire:model="sort_order" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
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
                    <th class="px-4 py-3 text-start">{{ 'Slug' }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.auth.name') }} (AR)</th>
                    <th class="px-4 py-3 text-start">{{ __('app.auth.name') }} (EN)</th>
                    <th class="px-4 py-3 text-end">{{ __('app.common.edit') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $category->name_ar }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $category->name_en }}</td>
                        <td class="px-4 py-3 text-end">
                            <button wire:click="edit({{ $category->id }})" class="font-medium text-indigo-600 hover:underline">{{ __('app.common.edit') }}</button>
                            <button wire:click="delete({{ $category->id }})" wire:confirm="{{ __('app.common.confirm_delete') }}" class="ms-3 font-medium text-rose-600 hover:underline">{{ __('app.common.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">{{ __('app.catalog.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $categories->links() }}</div>
</div>

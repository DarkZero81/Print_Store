<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('app.admin.promos') }}</h1>
        @if (! $showForm)
            <button wire:click="create" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">+ {{ __('app.admin.create') }}</button>
        @endif
    </div>

    @if ($showForm)
        <form wire:submit="save" class="mb-8 grid gap-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Title' }} (AR)</label>
                <input type="text" wire:model="title_ar" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('title_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Title' }} (EN)</label>
                <input type="text" wire:model="title_en" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                @error('title_en') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Body' }} (AR)</label>
                <textarea wire:model="body_ar" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Body' }} (EN)</label>
                <textarea wire:model="body_en" rows="3" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ 'Image' }}</label>
                <input type="file" wire:model="image" class="block w-full text-sm text-gray-500 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-600" />
                @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" wire:model="active" class="rounded border-gray-300 text-indigo-600" />
                    {{ 'Active' }}
                </label>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">{{ __('app.admin.save') }}</button>
                <button type="button" wire:click="create" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.admin.cancel') }}</button>
            </div>
        </form>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($promos as $promo)
            <div class="flex gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                @if ($promo->image)
                    <img src="{{ asset('storage/'.$promo->image) }}" class="h-20 w-20 rounded-md object-cover" alt="" />
                @endif
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <p class="font-medium text-gray-900">{{ $promo->title }}</p>
                        @if ($promo->active)
                            <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-700">✓</span>
                        @endif
                    </div>
                    <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $promo->body }}</p>
                    <div class="mt-2 flex gap-3">
                        <button wire:click="edit({{ $promo->id }})" class="text-sm font-medium text-indigo-600 hover:underline">{{ __('app.common.edit') }}</button>
                        <button wire:click="delete({{ $promo->id }})" wire:confirm="{{ __('app.common.confirm_delete') }}" class="text-sm font-medium text-rose-600 hover:underline">{{ __('app.common.delete') }}</button>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500">{{ __('app.home.no_promos') }}</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $promos->links() }}</div>
</div>

<div class="mx-auto max-w-md">
    <h1 class="mb-6 text-center text-2xl font-bold">{{ __('app.auth.register_title') }}</h1>

    <form wire:submit="register" class="space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.auth.name') }}</label>
            <input type="text" wire:model="name"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.auth.email') }}</label>
            <input type="email" wire:model="email"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.auth.password') }}</label>
            <input type="password" wire:model="password"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('app.auth.confirm_password') }}</label>
            <input type="password" wire:model="password_confirmation"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
        </div>

        <button type="submit"
                class="w-full rounded-md bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-500">
            {{ __('app.auth.submit_register') }}
        </button>

        <p class="text-center text-sm text-gray-500">
            {{ __('app.auth.has_account') }}
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline">{{ __('app.nav.login') }}</a>
        </p>
    </form>
</div>

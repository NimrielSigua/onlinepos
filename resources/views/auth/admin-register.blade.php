<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('Admin Register') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Create an administrator account') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="admin_secret" :value="__('Admin Secret Key')" />
            <x-text-input id="admin_secret" class="block mt-1 w-full" type="password" name="admin_secret" required />
            <x-input-error :messages="$errors->get('admin_secret')" class="mt-2" />
            <p class="mt-1 text-xs text-gray-500">{{ __('Set in your .env as ADMIN_REGISTER_SECRET') }}</p>
        </div>

        <p class="mt-4 text-xs text-gray-500">
            {{ __('A verification email will be sent after registration.') }}
        </p>

        <x-primary-button class="w-full justify-center mt-6 !bg-gray-800 hover:!bg-gray-700">
            {{ __('Create Admin Account') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600">
        <a href="{{ route('admin.login') }}" class="text-green-600 hover:text-green-700 font-medium">{{ __('Already have an account? Admin Login') }}</a>
    </div>
</x-guest-layout>

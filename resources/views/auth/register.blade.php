<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('Create Account') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Register as a customer to start shopping') }}</p>
    </div>

    <x-google-auth-button role="user" />

    <x-auth-divider>{{ __('or register with email') }}</x-auth-divider>

    <form method="POST" action="{{ route('register') }}">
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

        <p class="mt-4 text-xs text-gray-500">
            {{ __('A verification email will be sent after registration.') }}
        </p>

        <x-primary-button class="w-full justify-center mt-6 !bg-green-600 hover:!bg-green-700">
            {{ __('Register') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600">
        <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">{{ __('Already registered? Log in') }}</a>
    </div>
</x-guest-layout>

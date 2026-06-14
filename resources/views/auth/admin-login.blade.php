<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('Admin Login') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Sign in to manage products, orders, and reports') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <x-google-auth-button role="admin" />

    <x-auth-divider>{{ __('or sign in with email') }}</x-auth-divider>

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            <a class="text-sm text-green-600 hover:text-green-700 underline" href="{{ route('password.request') }}">
                {{ __('Forgot password?') }}
            </a>
        </div>

        <x-primary-button class="w-full justify-center mt-6 !bg-gray-800 hover:!bg-gray-700">
            {{ __('Admin Log in') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600 space-y-2">
        <p>
            {{ __('Need an admin account?') }}
            <a href="{{ route('admin.register') }}" class="text-gray-800 hover:text-green-600 font-medium">{{ __('Admin Register') }}</a>
        </p>
        <p>
            <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">{{ __('Back to User Login') }}</a>
        </p>
    </div>
</x-guest-layout>

<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('User Login') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Sign in to browse products and place orders') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <x-google-auth-button role="user" />

    <x-auth-divider>{{ __('or sign in with email') }}</x-auth-divider>

    <form method="POST" action="{{ route('login') }}">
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

            @if (Route::has('password.request'))
                <a class="text-sm text-green-600 hover:text-green-700 underline" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center mt-6 !bg-green-600 hover:!bg-green-700">
            {{ __('Log in') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600 space-y-2">
        <p>
            {{ __('No account?') }}
            <a href="{{ route('register') }}" class="text-green-600 hover:text-green-700 font-medium">{{ __('Register') }}</a>
        </p>
        <p>
            {{ __('Admin?') }}
            <a href="{{ route('admin.login') }}" class="text-gray-800 hover:text-green-600 font-medium">{{ __('Admin Login') }}</a>
        </p>
    </div>
</x-guest-layout>

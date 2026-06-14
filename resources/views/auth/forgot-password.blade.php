<x-guest-layout>
    <div class="mb-4 text-center">
        <h1 class="text-xl font-bold text-gray-800">{{ __('Forgot Password') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Enter your email and we will send you a reset link.') }}</p>
    </div>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center mt-6 !bg-green-600 hover:!bg-green-700">
            {{ __('Email Password Reset Link') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">{{ __('Back to Login') }}</a>
    </div>
</x-guest-layout>

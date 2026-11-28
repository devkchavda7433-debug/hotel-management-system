<x-guest-layout>
    <!-- Hotel System Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Hotel Management System</h1>
        <p class="text-gray-600">Sign in to access the hotel dashboard</p>
    </div>

    <!-- Demo Credentials Note -->
    @if(app()->environment('local'))
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h3 class="font-medium text-blue-800 mb-1">Demo Credentials</h3>
            <p class="text-sm text-blue-700">
                <span class="font-mono">admin@hotel.com</span> / <span class="font-mono">password</span> (Admin)<br>
                <span class="font-mono">staff@hotel.com</span> / <span class="font-mono">password</span> (Staff)<br>
                <span class="font-mono">guest@hotel.com</span> / <span class="font-mono">password</span> (Guest)
            </p>
        </div>
    @endif

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-gray-500 hover:text-gray-800" href="{{ route('home') }}">
                ← Back to Website
            </a>

            <div class="flex items-center space-x-3">
                <a class="underline text-sm text-amber-600 hover:text-amber-800" href="{{ route('register') }}">
                    New User? Register
                </a>
                <x-primary-button>
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>

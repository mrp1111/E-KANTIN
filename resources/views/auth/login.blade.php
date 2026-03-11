<x-guest-layout>
    <div class="flex flex-col items-center justify-center min-h-screen py-8 px-4">
        <div class="w-full max-w-md bg-white dark:bg-[#161615] rounded-2xl shadow-lg p-8 border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="flex flex-col items-center mb-6">
                <div class="rounded-full bg-orange-100 p-3 mb-2">
                    <span class="text-3xl">🍽️</span>
                </div>
                <h1 class="text-2xl font-bold text-orange-600 dark:text-orange-400 mb-1">Masuk ke Kantin</h1>
                <p class="text-sm text-gray-500 dark:text-gray-300 text-center">Selamat datang kembali! Silakan login untuk memesan makanan favoritmu di Kantin.</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-orange-600 dark:text-orange-400" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-orange-600 dark:text-orange-400" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mt-2">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-300">{{ __('Remember me') }}</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-orange-500 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <div class="flex items-center justify-center mt-6">
                    <x-primary-button class="w-full bg-orange-500 hover:bg-orange-600 border-0 text-white font-bold py-2 rounded-lg transition">{{ __('Log in') }}</x-primary-button>
                </div>
            </form>
        </div>
        <p class="mt-6 text-center text-sm text-gray-400">Belum punya akun? <a href="{{ route('register') }}" class="text-orange-500 hover:text-orange-700 font-semibold">Daftar sekarang</a></p>
    </div>
</x-guest-layout>

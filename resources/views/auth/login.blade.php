<x-guest-layout>

    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900">
            Masuk ke <span class="text-green-600">ScanKopi</span>
        </h1>

        <p class="mt-3 text-sm leading-relaxed text-gray-600">
            Silakan masuk untuk mengakses sistem deteksi penyakit tanaman kopi.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                Alamat Email
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan alamat email"
                required
                autofocus
                autocomplete="username"
                class="block w-full h-12 px-4 text-sm text-gray-700 bg-white border border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-2 focus:ring-green-500"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                Kata Sandi
            </label>

            <input
                id="password"
                type="password"
                name="password"
                placeholder="Masukkan kata sandi"
                required
                autocomplete="current-password"
                class="block w-full h-12 px-4 text-sm text-gray-700 bg-white border border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-2 focus:ring-green-500"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500"
                >

                <span class="text-sm text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-green-600 hover:text-green-700"
                >
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="pt-1">
            <button
                type="submit"
                class="flex w-full h-12 min-h-[48px] items-center justify-center rounded-xl bg-gradient-to-r from-green-500 to-yellow-500 px-4 text-sm font-bold leading-normal text-white shadow-md transition duration-300 hover:from-green-600 hover:to-yellow-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            >
                Masuk ke ScanKopi
            </button>
        </div>

    </form>

</x-guest-layout>

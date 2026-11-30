<nav x-data="{ mobileOpen: false, userMenuOpen: false, scrolled: false }"
    @scroll.window="scrolled = window.pageYOffset > 20"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-lg' : 'bg-white/95 backdrop-blur-sm'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">

    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('dashboard') : route('home')) : route('landing') }}"
                    class="flex items-center gap-2">

                    <img src="{{ asset('images/logo-scankopi.png') }}"
                        alt="Logo ScanKopi"
                        class="object-contain w-12 h-12">

                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-green-800">
                            ScanKopi
                        </span>
                        <span class="-mt-1 text-xs text-gray-500">
                            Sistem Deteksi Penyakit Tanaman Kopi
                        </span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex md:items-center md:space-x-5 md:ml-auto md:mr-0 md:translate-x-4">

                @auth
                    @if (auth()->user()->role === 'admin')

                        <a href="{{ route('dashboard') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('admin.users.*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Kelola Pekerja
                        </a>

                    @elseif (auth()->user()->role === 'pekerja')

                        <a href="{{ route('home') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('home') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('scan') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('scan') || request()->routeIs('scan.process') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Scan
                        </a>

                        <a href="{{ route('scan.history') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('scan.history') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Riwayat Analisis
                        </a>

                        <a href="{{ route('diseases.info') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('diseases.info') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Solusi Penyakit
                        </a>

                        <a href="{{ route('articles') }}"
                            class="px-3 py-2 text-sm font-medium rounded-lg transition
                            {{ request()->routeIs('articles*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:text-green-700' }}">
                            Panduan Perawatan
                        </a>

                    @endif
                @else

                    <a href="{{ route('landing') }}"
                        class="px-4 py-2 text-base font-semibold text-gray-700 transition rounded-lg hover:bg-green-50 hover:text-green-700">
                        Beranda
                    </a>

                    <a href="{{ route('login') }}"
                        class="px-4 py-2 text-base font-semibold text-gray-700 transition rounded-lg hover:bg-green-50 hover:text-green-700">
                        Login
                    </a>

                @endauth
            </div>

            <!-- Desktop User Menu -->
            @auth
                <div class="items-center hidden md:flex md:ml-0">
                    <div class="relative">

                        <button type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            @click.away="userMenuOpen = false"
                            class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">

                            <div class="flex items-center justify-center w-8 h-8 text-white bg-green-600 rounded-full">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <span>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 15) }}</span>
                            <span>⌄</span>
                        </button>

                        <div x-show="userMenuOpen"
                            x-transition
                            x-cloak
                            class="absolute right-0 z-50 w-56 p-2 mt-2 bg-white border border-gray-100 shadow-xl rounded-xl">

                            <div class="px-3 py-2 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ auth()->user()->email }}
                                </p>
                                <p class="mt-1 text-xs font-medium text-green-700">
                                    {{ ucfirst(auth()->user()->role) }}
                                </p>
                            </div>

                            @if (auth()->user()->role === 'pekerja')
                                <a href="{{ route('profile.index') }}"
                                    class="block px-3 py-2 mt-2 text-sm text-gray-700 rounded-lg hover:bg-green-50">
                                    Profile
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full px-3 py-2 mt-1 text-sm text-left text-red-600 rounded-lg hover:bg-red-50">
                                    Logout
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @endauth

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="p-2 text-gray-700 rounded-lg hover:bg-gray-100">

                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileOpen"
        x-transition
        x-cloak
        class="border-t border-gray-100 md:hidden bg-white">

        <div class="px-4 py-3 space-y-1">

            @auth
                @if (auth()->user()->role === 'admin')

                    <a href="{{ route('dashboard') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Kelola Pekerja
                    </a>

                @elseif (auth()->user()->role === 'pekerja')

                    <a href="{{ route('home') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Dashboard
                    </a>

                    <a href="{{ route('scan') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Scan
                    </a>

                    <a href="{{ route('scan.history') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Riwayat Analisis
                    </a>

                    <a href="{{ route('diseases.info') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Solusi Penyakit
                    </a>

                    <a href="{{ route('articles') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Panduan Perawatan
                    </a>

                    <a href="{{ route('profile.index') }}"
                        class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                        Profile
                    </a>

                @endif

                <div class="pt-3 mt-2 border-t border-gray-100">
                    <p class="px-3 text-sm font-semibold text-gray-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="px-3 mb-2 text-xs text-gray-500">
                        {{ auth()->user()->email }}
                    </p>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full px-3 py-3 text-sm font-medium text-left text-red-600 rounded-lg hover:bg-red-50">
                            Logout
                        </button>
                    </form>
                </div>

            @else

                <a href="{{ route('landing') }}"
                    class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                    Beranda
                </a>

                <a href="{{ route('login') }}"
                    class="block px-3 py-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-green-50">
                    Login
                </a>

            @endauth

        </div>
    </div>
</nav>

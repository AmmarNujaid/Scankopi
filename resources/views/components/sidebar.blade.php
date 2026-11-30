<aside class="fixed inset-y-0 left-0 w-64 bg-white border-r">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 bg-green-600">
        <span class="text-xl font-bold text-white">Admin Panel</span>
    </div>

    <!-- Navigation -->
    <nav class="px-4 py-6 space-y-1">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-700' : '' }}">
            Dashboard
        </a>

        <!-- Manajemen Akun -->
        <a href="{{ route('admin.users.index') }}"
            class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 {{ request()->routeIs('admin.users.*') ? 'bg-green-50 text-green-700' : '' }}">
            Manajemen Akun
        </a>

        <!-- Riwayat Hasil Analisis -->
        <a href="{{ route('admin.scan-history.index') }}"
            class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 {{ request()->routeIs('admin.scan-history.*') ? 'bg-green-50 text-green-700' : '' }}">
            Riwayat Hasil Analisis
        </a>

        <!-- Manajemen Penyakit -->
        <a href="{{ route('admin.diseases.index') }}"
            class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 {{ request()->routeIs('admin.diseases.*') ? 'bg-green-50 text-green-700' : '' }}">
            Manajemen Penyakit
        </a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit"
                class="flex items-center w-full px-4 py-2 text-gray-700 rounded-lg hover:bg-red-50 hover:text-red-700">
                Logout
            </button>
        </form>
    </nav>
</aside>

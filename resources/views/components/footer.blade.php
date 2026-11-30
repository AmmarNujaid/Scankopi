<footer class="bg-green-950 text-white">
    <div class="px-4 py-12 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-10 md:grid-cols-3">

            <!-- About ScanKopi -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo-scankopi.png') }}"
                        alt="Logo ScanKopi"
                        class="object-contain w-16 h-16">

                    <div>
                        <h2 class="text-2xl font-bold text-white">
                            ScanKopi
                        </h2>
                        <p class="text-xs text-green-300">
                            Sistem Deteksi Penyakit Tanaman Kopi
                        </p>
                    </div>
                </div>

                <p class="text-sm leading-relaxed text-green-100">
                    ScanKopi merupakan sistem deteksi penyakit tanaman kopi
                    menggunakan teknologi kecerdasan buatan untuk membantu
                    pekerja mengenali penyakit berdasarkan citra daun kopi.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-yellow-400">
                    Navigasi
                </h3>

                <ul class="space-y-3 text-sm">

                    @guest
                        <li>
                            <a href="{{ route('landing') }}"
                                class="text-green-100 transition hover:text-yellow-400">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}"
                                class="text-green-100 transition hover:text-yellow-400">
                                Login
                            </a>
                        </li>
                    @endguest

                    @auth
                        @if (auth()->user()->role === 'admin')
                            <li>
                                <a href="{{ route('dashboard') }}"
                                    class="text-green-100 transition hover:text-yellow-400">
                                    Dashboard Admin
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users.index') }}"
                                    class="text-green-100 transition hover:text-yellow-400">
                                    Kelola Pekerja
                                </a>
                            </li>
                        @elseif (auth()->user()->role === 'pekerja')
                            <li>
                                <a href="{{ route('home') }}"
                                    class="text-green-100 transition hover:text-yellow-400">
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('scan') }}"
                                    class="text-green-100 transition hover:text-yellow-400">
                                    Scan Tanaman Kopi
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('scan.history') }}"
                                    class="text-green-100 transition hover:text-yellow-400">
                                    Riwayat Analisis
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('articles') }}"
                                    class="text-green-100 transition hover:text-yellow-400">
                                    Panduan Perawatan
                                </a>
                            </li>
                        @endif
                    @endauth

                </ul>
            </div>

            <!-- Information -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-yellow-400">
                    Informasi Sistem
                </h3>

                <ul class="space-y-3 text-sm text-green-100">
                    <li>
                        <span class="font-medium text-white">Teknologi:</span>
                        Artificial Intelligence (CNN)
                    </li>
                    <li>
                        <span class="font-medium text-white">Objek Deteksi:</span>
                        Penyakit Daun Kopi
                    </li>
                    <li>
                        <span class="font-medium text-white">Kategori:</span>
                        Cercospora, Rust, dan Phoma
                    </li>
                </ul>
            </div>

        </div>

        <!-- Copyright -->
        <div class="pt-6 mt-10 border-t border-green-800">
            <p class="text-sm text-center text-green-300">
                &copy; {{ date('Y') }} ScanKopi.
                Sistem Deteksi Penyakit Tanaman Kopi.
            </p>
        </div>

    </div>
</footer>

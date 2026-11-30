<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Dashboard Admin
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan aktivitas dan pengelolaan sistem ScanKopi.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <!-- Welcome Banner -->
        <section
            class="mb-10 flex min-h-[160px] flex-col justify-center rounded-2xl shadow-md"
            style="background: #15803d; padding: 32px; color: #ffffff;"
        >
            <p class="text-sm font-medium" style="color: #dcfce7;">
                Selamat datang di ScanKopi
            </p>

            <h3 class="mt-3 text-2xl font-bold sm:text-3xl"
                style="color: #ffffff;">
                Dashboard Administrator
            </h3>

            <p class="mt-3 max-w-3xl text-sm leading-6"
               style="color: #f0fdf4;">
                Pantau data pekerja, hasil analisis penyakit tanaman kopi,
                dan panduan perawatan melalui satu halaman.
            </p>
        </section>

        <!-- Statistics -->
        <section class="mb-10">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800">
                    Ringkasan Sistem
                </h3>
                <p class="mt-2 text-sm text-gray-500">
                    Informasi keseluruhan data yang tercatat.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                <!-- Total Workers -->
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Akun Pekerja
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $stats['total_users'] ?? 0 }}
                    </p>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <span class="text-xs font-medium text-green-600">
                            Data akun pekerja
                        </span>
                    </div>
                </div>

                <!-- Total Scans -->
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Hasil Analisis
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $stats['total_scans'] ?? 0 }}
                    </p>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <span class="text-xs font-medium text-yellow-600">
                            Riwayat pemindaian
                        </span>
                    </div>
                </div>

                <!-- Total Guides -->
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Panduan Perawatan
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $stats['total_articles'] ?? 0 }}
                    </p>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <span class="text-xs font-medium text-emerald-600">
                            Artikel dan informasi perawatan
                        </span>
                    </div>
                </div>

            </div>
        </section>

        <!-- Recent Activities -->
        <section>
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-800">
                    Aktivitas Terbaru
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Informasi aktivitas terbaru yang tercatat dalam sistem.
                </p>
            </div>

            <div class="grid w-full grid-cols-1 gap-4 lg:grid-cols-2">

                <!-- Recent Scans -->
                <div class="w-full min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex min-h-[76px] items-center justify-between gap-4 border-b border-gray-100 px-5 py-4">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-gray-800">
                                Hasil Analisis Terbaru
                            </h4>

                            <p class="mt-2 text-xs text-gray-500">
                                Lima pemindaian terakhir
                            </p>
                        </div>

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="5" y="4" width="14" height="17" rx="2"/>
                                <path d="M9 4V2h6v2"/>
                            </svg>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse ($stats['recent_scans'] ?? [] as $scan)
                            <div style="padding: 16px 20px;"
                                class="flex min-w-0 items-center justify-between gap-3 transition hover:bg-gray-50">

                                <div class="min-w-0 flex-1">
                                    <p class="break-words font-semibold text-gray-800">
                                        {{ $scan->user?->name ?? 'Akun pekerja dihapus' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $scan->created_at?->diffForHumans() ?? '-' }}
                                    </p>
                                </div>

                                <span class="max-w-[45%] shrink-0 whitespace-normal break-words rounded-full bg-green-50 px-3 py-1.5 text-center text-xs font-semibold text-green-700">
                                    {{ $scan->disease?->name ?? 'Tidak teridentifikasi' }}
                                </span>
                            </div>
                        @empty
                            <div class="flex min-h-[145px] items-center justify-center px-5 py-8 text-center">
                                <p class="text-sm text-gray-500">
                                    Belum ada hasil analisis.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Workers -->
                <div class="w-full min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex min-h-[76px] items-center justify-between gap-4 border-b border-gray-100 px-5 py-4">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-gray-800">
                                Akun Pekerja Terbaru
                            </h4>

                            <p class="mt-2 text-xs text-gray-500">
                                Lima akun pekerja terakhir
                            </p>
                        </div>

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-yellow-100 text-yellow-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="8" r="3"/>
                                <path d="M3 20v-1a6 6 0 0 1 12 0v1"/>
                                <path d="M16 5.5a3 3 0 0 1 0 5.8"/>
                                <path d="M18 14a5 5 0 0 1 3 4.5V20"/>
                            </svg>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse ($stats['recent_users'] ?? [] as $user)
                            <div class="flex min-w-0 items-center justify-between gap-3 px-7 py-5 transition hover:bg-gray-50">

                                <div class="flex min-w-0 flex-1 items-center gap-4 pl-2">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 font-bold text-green-700">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="break-words font-semibold text-gray-800">
                                            {{ $user->name }}
                                        </p>

                                        <p class="break-all text-xs text-gray-500">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                    Pekerja
                                </span>
                            </div>
                        @empty
                            <div class="flex min-h-[145px] items-center justify-center px-5 py-8 text-center">
                                <p class="text-sm text-gray-500">
                                    Belum ada akun pekerja.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </section>

    </div>
</x-admin-layout>

<x-admin-layout>
    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">
                Riwayat Hasil Analisis
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                Lihat seluruh riwayat hasil analisis penyakit tanaman kopi dari Pekerja.
            </p>
        </div>

        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Pekerja
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Hasil Deteksi
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Confidence
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Tanggal Analisis
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($scans as $scan)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $scan->user?->name ?? 'Akun pekerja dihapus' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $scan->disease?->name ?? 'Tidak teridentifikasi' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $scan->confidence !== null
                                            ? number_format($scan->confidence, 2) . '%'
                                            : '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $scan->created_at->format('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-sm text-center text-gray-500">
                                        Belum ada riwayat hasil analisis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $scans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

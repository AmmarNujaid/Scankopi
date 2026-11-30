<x-admin-layout>
    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Manajemen Panduan Perawatan
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Kelola informasi dan panduan perawatan tanaman kopi.
                </p>
            </div>

            <a href="{{ route('admin.articles.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Panduan
            </a>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="p-4 mt-6 text-sm text-green-700 bg-green-100 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 mt-6 text-sm text-red-700 bg-red-100 rounded-md">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Panduan -->
        <div class="mt-8 overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Judul Panduan
                                </th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Dibuat Oleh
                                </th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Tanggal Dibuat
                                </th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($articles as $article)
                                <tr>
                                    <!-- Judul dan Gambar -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            @if ($article->image_url)
                                                <img
                                                    class="object-cover w-16 h-16 rounded-lg"
                                                    src="{{ asset('storage/' . $article->image_url) }}"
                                                    alt="{{ $article->title }}"
                                                >
                                            @endif

                                            <div class="{{ $article->image_url ? 'ml-4' : '' }}">
                                                <p class="text-sm font-medium text-gray-900">
                                                    {{ $article->title }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Pembuat -->
                                    <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                                        {{ $article->user?->name ?? 'Admin tidak tersedia' }}
                                    </td>

                                    <!-- Tanggal -->
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $article->created_at->format('d M Y') }}
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-4">
                                            <a href="{{ route('admin.articles.edit', $article) }}"
                                                class="font-medium text-blue-600 hover:text-blue-800">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.articles.destroy', $article) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus panduan {{ addslashes($article->title) }}?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="font-medium text-red-600 hover:text-red-800">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-sm text-center text-gray-500">
                                        Belum ada panduan perawatan yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $articles->links() }}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

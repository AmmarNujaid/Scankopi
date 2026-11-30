<x-admin-layout>
    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8"
        x-data="{
            showDeleteModal: false,
            deleteUrl: '',
            deleteName: '',
            deleteEmail: '',

            openDeleteModal(url, name, email) {
                this.deleteUrl = url;
                this.deleteName = name;
                this.deleteEmail = email;
                this.showDeleteModal = true;
            }
        }"
        @keydown.escape.window="showDeleteModal = false">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Manajemen Akun Pekerja
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Kelola akun Pekerja ScanKopi.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
                class="px-4 py-2 text-sm font-medium text-white transition bg-green-600 rounded-md hover:bg-green-700">
                + Tambah Akun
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

        <!-- Tabel -->
        <div class="mt-8 overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Nama
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Email
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">
                                    Tanggal Bergabung
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-center text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($users as $user)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900 whitespace-nowrap">
                                        {{ $user->name }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="font-medium text-blue-600 hover:text-blue-800">
                                                Edit
                                            </a>

                                            <button
                                                type="button"
                                                @click="openDeleteModal(
                                                    '{{ route('admin.users.destroy', $user->id) }}',
                                                    @js($user->name),
                                                    @js($user->email)
                                                )"
                                                class="font-medium text-red-600 hover:text-red-800">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-sm text-center text-gray-500">
                                        Belum ada akun Pekerja.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <div
            x-cloak
            x-show="showDeleteModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            style="display: none;">

            <!-- Background Overlay -->
            <div
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"
                @click="showDeleteModal = false">
            </div>

            <!-- Modal Content -->
            <div
                x-show="showDeleteModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative z-10 w-full max-w-md p-6 bg-white shadow-2xl rounded-2xl">

                <!-- Icon -->
                <div class="flex justify-center mb-4">
                    <div class="flex items-center justify-center w-14 h-14 bg-red-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7 text-red-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14" />
                        </svg>
                    </div>
                </div>

                <!-- Title -->
                <div class="text-center">
                    <h3 class="text-xl font-bold text-gray-900">
                        Konfirmasi Hapus Akun
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Apakah kamu yakin ingin menghapus akun pekerja berikut?
                    </p>
                </div>

                <!-- Informasi Akun -->
                <div class="p-4 mt-5 border border-gray-200 rounded-xl bg-gray-50">
                    <p class="text-sm font-semibold text-gray-900"
                        x-text="deleteName"></p>

                    <p class="mt-1 text-sm text-gray-600"
                        x-text="deleteEmail"></p>
                </div>

                <!-- Warning -->
                <div class="p-3 mt-4 text-sm leading-relaxed text-red-700 bg-red-50 rounded-lg">
                    Akun pekerja akan dihapus dari sistem. Riwayat hasil analisis tetap dipertahankan.
                </div>

                <!-- Buttons -->
                <div class="flex flex-col-reverse gap-3 mt-6 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="showDeleteModal = false"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 transition bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </button>

                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full px-5 py-2.5 text-sm font-semibold text-white transition bg-red-600 rounded-lg hover:bg-red-700">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>

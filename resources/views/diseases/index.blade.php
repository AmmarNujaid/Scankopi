@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 pt-24 pb-12">
    <div class="max-w-7xl px-4 mx-auto sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <p class="text-sm font-semibold tracking-wide text-green-700 uppercase">
                Pusat Informasi ScanKopi
            </p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Solusi Penyakit Tanaman Kopi
            </h1>
            <p class="mt-2 text-gray-600">
                Kenali gejala penyakit daun kopi dan pelajari cara penanganannya.
            </p>
        </div>

        <!-- Disease Cards -->
        @if ($diseases->isEmpty())
            <div class="p-8 text-center bg-white border border-gray-200 rounded-2xl">
                <p class="font-medium text-gray-700">
                    Belum ada informasi penyakit yang tersedia.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($diseases as $disease)
                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">

                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-50 rounded-full">
                                    Informasi Penyakit
                                </span>
                                <span class="text-sm text-gray-400">
                                    #{{ $loop->iteration }}
                                </span>
                            </div>

                            <h2 class="mb-3 text-xl font-bold text-gray-900">
                                {{ $disease->name }}
                            </h2>

                            <div class="mb-5">
                                <h3 class="mb-2 text-sm font-semibold text-gray-800">
                                    Deskripsi
                                </h3>
                                <p class="text-sm leading-relaxed text-gray-600">
                                    {{ $disease->description ?: 'Belum tersedia.' }}
                                </p>
                            </div>

                            <div class="mb-5">
                                <h3 class="mb-2 text-sm font-semibold text-gray-800">
                                    Gejala
                                </h3>
                                <p class="text-sm leading-relaxed text-gray-600 whitespace-pre-line">
                                    {{ $disease->symptoms ?: 'Belum tersedia.' }}
                                </p>
                            </div>

                            <div class="p-4 bg-green-50 rounded-xl">
                                <h3 class="mb-2 text-sm font-semibold text-green-800">
                                    <span class="mr-1">✓</span> Solusi dan Penanganan
                                </h3>
                                <p class="text-sm leading-relaxed text-gray-700 whitespace-pre-line">
                                    {{ $disease->treatment ?: 'Belum tersedia.' }}
                                </p>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection

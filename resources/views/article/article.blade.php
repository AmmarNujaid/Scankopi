@extends('layouts.app')

@section('content')
    <div class="relative isolate min-h-screen overflow-hidden bg-gradient-to-br from-green-50 via-white to-yellow-50 pt-32 pb-12">

        <!-- Background Decoration -->
        <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
            <div class="absolute -left-24 -top-20 h-72 w-72 rounded-full bg-green-200 opacity-40 blur-3xl"></div>
            <div class="absolute -bottom-20 -right-20 h-72 w-72 rounded-full bg-yellow-200 opacity-40 blur-3xl"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-14 text-center">
                    <span class="mb-4 inline-block text-lg font-extrabold uppercase tracking-[0.2em] text-green-700 sm:text-xl">
                        Panduan ScanKopi
                    </span>

                <h1 class="mb-5 text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                        Panduan Perawatan
                    <span class="bg-gradient-to-r from-green-600 via-green-500 to-yellow-500 bg-clip-text text-transparent">
                        Tanaman Kopi
                    </span>
                </h1>

                <p class="mx-auto max-w-2xl text-base leading-relaxed text-gray-600 sm:text-lg">
                    Temukan informasi dan panduan perawatan tanaman kopi,
                    mulai dari pencegahan penyakit hingga pemeliharaan kesehatan tanaman.
                </p>
            </div>

            <!-- Articles Grid -->
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">

                @forelse ($articles as $article)
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                        <!-- Article Image -->
                        <div class="relative h-56 shrink-0 overflow-hidden bg-gradient-to-br from-green-100 via-green-50 to-yellow-100">

                            @if ($article->image_url)
                                <img
                                    src="{{ asset('storage/' . $article->image_url) }}"
                                    alt="{{ $article->title }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center text-green-700">
                                    <svg
                                        class="mb-3 h-16 w-16 opacity-70"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.3"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 20A7 7 0 0 1 4 13c0-4 4-8 8-9 1 5 6 8 6 12a6 6 0 0 1-7 4Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 16c2-2 4-3 7-4"/>
                                    </svg>

                                    <span class="text-sm font-semibold">
                                        Panduan Tanaman Kopi
                                    </span>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                        </div>

                        <!-- Article Content -->
                        <div class="flex flex-1 flex-col p-6">

                            <h2 class="mb-3 text-lg font-bold leading-snug text-gray-900 transition-colors group-hover:text-green-700">
                                {{ $article->title }}
                            </h2>

                            <p class="mb-6 flex-1 text-sm leading-relaxed text-gray-600">
                                {{ Str::limit(strip_tags($article->content), 150) }}
                            </p>

                            <!-- Author and Date -->
                            <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-4">

                                <div class="flex min-w-0 items-center gap-2">

                                    <!-- Circular Admin Avatar -->
                                    <div
                                        style="width: 36px; height: 36px; min-width: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background-color: #16a34a;"
                                    >
                                        <span class="text-sm font-bold text-white">
                                            {{ strtoupper(substr($article->user?->name ?? 'A', 0, 1)) }}
                                        </span>
                                    </div>

                                    <span class="truncate text-sm text-gray-600">
                                        {{ $article->user?->name ?? 'Admin ScanKopi' }}
                                    </span>
                                </div>

                                <span class="shrink-0 text-xs text-gray-500">
                                    {{ $article->created_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>

                            <!-- Read More -->
                            <div class="mt-5">
                                <a
                                    href="{{ route('articles.show', $article) }}"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 transition hover:text-green-900"
                                >
                                    Baca selengkapnya

                                    <svg
                                        class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 12h14m-7-7 7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </article>

                @empty
                    <div class="col-span-full rounded-2xl border border-gray-100 bg-white px-6 py-16 text-center shadow-sm">
                        <svg
                            class="mx-auto mb-4 h-16 w-16 text-gray-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.5V20m0-13.5C10.5 5 8 4.5 5 5v12c3-.5 5.5 0 7 1.5m0-12C13.5 5 16 4.5 19 5v12c-3-.5-5.5 0-7 1.5"/>
                        </svg>

                        <h3 class="mb-2 text-xl font-bold text-gray-800">
                            Belum Ada Panduan Perawatan
                        </h3>

                        <p class="text-sm text-gray-500">
                            Informasi perawatan tanaman kopi akan segera tersedia.
                        </p>
                    </div>
                @endforelse

            </div>

            <!-- Pagination -->
            @if ($articles->hasPages())
                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection

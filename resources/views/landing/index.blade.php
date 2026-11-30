@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative flex items-center min-h-[650px] md:min-h-[700px] overflow-hidden bg-green-950">

        <!-- Background Image -->
        <div class="absolute inset-0">
            <img
                src="{{ asset('images/hero-scankopi.png') }}"
                alt="Perkebunan kopi"
                class="object-cover w-full h-full opacity-60">

            <div class="absolute inset-0 bg-gradient-to-r from-green-950 via-green-950/75 to-green-950/20"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 w-full px-4 py-20 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="max-w-3xl animate-slide-in-left">

                <span class="inline-block px-4 py-2 mb-6 text-sm font-semibold text-white border border-green-300/50 rounded-full bg-green-950/80 shadow-lg backdrop-blur-sm">
                <span class="inline-block w-2 h-2 mr-2 bg-green-400 rounded-full"></span>
                    Sistem Deteksi Penyakit Daun Kopi
                </span>

                <h1 class="mb-6 text-4xl font-extrabold leading-tight text-white md:text-6xl">
                    Kenali Penyakit Kopi,
                    <span class="text-green-400">Jaga Kualitas Tanaman.</span>
                </h1>

                <p class="max-w-2xl mb-8 text-lg leading-relaxed text-white drop-shadow-md md:text-xl">
                    ScanKopi membantu proses identifikasi penyakit pada daun kopi
                    menggunakan teknologi Convolutional Neural Network (CNN).
                    Cukup unggah gambar daun kopi untuk mendapatkan hasil analisis.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-4">

                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}"
                                class="px-8 py-4 font-semibold text-green-950 transition transform bg-green-400 rounded-xl hover:bg-green-300 hover:scale-105">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('scan') }}"
                                class="px-8 py-4 font-semibold text-green-950 transition transform bg-green-400 rounded-xl hover:bg-green-300 hover:scale-105">
                                Mulai Deteksi
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                             style="background-color: #16a34a; color: white;"
                            class="px-8 py-4 font-semibold rounded-xl shadow-lg transition-all duration-300 hover:scale-105">
                            Mulai Sekarang
                        </a>
                    @endauth

                    <a href="#fitur"
                        style="background-color: #14532d; color: white; border: 1px solid #166534;"
                        class="px-8 py-4 font-semibold rounded-xl shadow-lg transition-all duration-300 hover:scale-105">
                        Pelajari Fitur
                    </a>

                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-20 bg-gray-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto mb-16 text-center animate-on-scroll">
                <span class="font-semibold tracking-wider text-green-600 uppercase">Fitur ScanKopi</span>
                <h2 class="mt-3 mb-5 text-3xl font-extrabold text-gray-900 md:text-4xl">
                    Solusi Cerdas untuk Tanaman Kopi
                </h2>
                <p class="text-lg leading-relaxed text-gray-600">
                    ScanKopi menyediakan fitur untuk membantu proses identifikasi
                    penyakit daun kopi serta memberikan informasi penanganannya.
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-3">

    <!-- Feature 1 -->
    <div class="p-8 bg-white border border-gray-100 shadow-lg animate-on-scroll card-hover rounded-2xl">
        <div class="flex items-center justify-center w-16 h-16 mb-6 bg-gradient-to-r from-green-500 to-yellow-500 rounded-2xl">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 3H5a2 2 0 0 0-2 2v4m14-6h2a2 2 0 0 1 2 2v4M3 15v4a2 2 0 0 0 2 2h4m10-6v4a2 2 0 0 1-2 2h-4M8 12h8m-4-4v8" />
            </svg>
        </div>

        <h3 class="mb-4 text-2xl font-bold text-gray-900">Deteksi Penyakit</h3>
        <p class="leading-relaxed text-gray-600">
            Unggah gambar daun kopi untuk mendapatkan hasil identifikasi
            penyakit menggunakan model CNN.
        </p>
    </div>

    <!-- Feature 2 -->
    <div class="p-8 bg-white border border-gray-100 shadow-lg animate-on-scroll card-hover rounded-2xl animation-delay-200">
        <div class="flex items-center justify-center w-16 h-16 mb-6 bg-green-600 rounded-2xl shadow-md">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" stroke-width="2"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 7v5l3 2"/>
            </svg>
        </div>

        <h3 class="mb-4 text-2xl font-bold text-gray-900">Riwayat Pemindaian</h3>
        <p class="leading-relaxed text-gray-600">
            Lihat kembali riwayat hasil analisis yang pernah dilakukan
            untuk memudahkan pemantauan.
        </p>
    </div>

    <!-- Feature 3 -->
    <div class="p-8 bg-white border border-gray-100 shadow-lg animate-on-scroll card-hover rounded-2xl animation-delay-400">
        <div class="flex items-center justify-center w-16 h-16 mb-6 bg-gradient-to-r from-green-500 to-yellow-500 rounded-2xl">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
        </div>

        <h3 class="mb-4 text-2xl font-bold text-gray-900">Panduan Perawatan</h3>
        <p class="leading-relaxed text-gray-600">
            Pelajari informasi penyakit, gejala, solusi penanganan,
            dan panduan perawatan tanaman kopi.
        </p>
    </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="py-20 bg-gradient-animated">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-12 text-center animate-on-scroll">
                <h2 class="text-3xl font-extrabold text-white md:text-4xl">
                    ScanKopi dalam Angka
                </h2>
                <p class="mt-3 text-white/80">
                    Ringkasan data yang tercatat dalam sistem.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-8 md:grid-cols-3">
                <div class="text-center animate-on-scroll">
                    <div class="mb-2 text-white number-counter"
                        data-target="{{ $activeUsers ?? 0 }}">0</div>
                    <div class="font-medium text-white/90">Akun Pekerja</div>
                </div>

                <div class="text-center animate-on-scroll animation-delay-100">
                    <div class="mb-2 text-white number-counter"
                        data-target="{{ $averageAccuracy ?? 0 }}">0</div>
                    <div class="font-medium text-white/90">Rata-rata Confidence</div>
                </div>

                <div class="text-center animate-on-scroll animation-delay-200">
                    <div class="mb-2 text-white number-counter"
                        data-target="{{ $detectedDiseases ?? 0 }}">0</div>
                    <div class="font-medium text-white/90">Jenis Penyakit Terdeteksi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-green-950">
        <div class="max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
            <div class="animate-on-scroll">
                <span class="text-2xl font-bold tracking-widest text-green-400 uppercase">
                    ScanKopi
                </span>

                <h2 class="mt-4 mb-6 text-3xl font-bold text-white md:text-4xl">
                    Mulai Identifikasi Penyakit
                    <span class="text-green-400">Daun Kopi Anda.</span>
                </h2>

                <p class="mb-8 text-lg leading-relaxed text-gray-300">
                    Manfaatkan teknologi deteksi berbasis CNN untuk membantu
                    mengenali penyakit pada daun kopi dan memperoleh informasi
                    penanganan yang sesuai.
                </p>

                @guest
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center px-8 py-4 font-semibold text-white
                        bg-gradient-to-r from-green-500 via-lime-500 to-yellow-500
                        rounded-xl shadow-lg shadow-green-900/30
                        transition-all duration-300
                        hover:from-green-400 hover:via-lime-400 hover:to-yellow-400
                        hover:shadow-xl hover:-translate-y-1">
                        Login ke ScanKopi
                    </a>
                @else
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}"
                            class="inline-block px-8 py-4 font-semibold text-white transition transform shadow-lg bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl hover:from-green-600 hover:to-emerald-700 hover:scale-105">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('scan') }}"
                            class="inline-block px-8 py-4 font-semibold text-white transition transform shadow-lg bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl hover:from-green-600 hover:to-emerald-700 hover:scale-105">
                            Mulai Deteksi
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(34, 197, 94, 0.3); }
            50% { box-shadow: 0 0 40px rgba(34, 197, 94, 0.6); }
        }

        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.8s ease-out;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.8s ease-out;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animate-pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite;
        }

        .animate-bounce-gentle {
            animation: bounceGentle 2s ease-in-out infinite;
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }

        .bg-gradient-animated {
            background: linear-gradient(-45deg, #22c55e, #16a34a, #eab308, #ca8a04);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .number-counter {
            font-weight: 700;
            font-size: 2.5rem;
        }

        .animation-delay-100 { animation-delay: 100ms; }
        .animation-delay-200 { animation-delay: 200ms; }
        .animation-delay-300 { animation-delay: 300ms; }
        .animation-delay-400 { animation-delay: 400ms; }
        .animation-delay-500 { animation-delay: 500ms; }
        .animation-delay-1000 { animation-delay: 1000ms; }
        .animation-delay-2000 { animation-delay: 2000ms; }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });

            // Counter animation, supports decimal values
            function animateCounter(element, target, duration = 2000) {
                let startTime = null;

                function updateCounter(timestamp) {
                    if (!startTime) startTime = timestamp;

                    const progress = Math.min((timestamp - startTime) / duration, 1);
                    const currentValue = target * progress;

                    element.textContent = Number.isInteger(target)
                        ? Math.floor(currentValue)
                        : currentValue.toFixed(2);

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        element.textContent = Number.isInteger(target)
                            ? target
                            : target.toFixed(2);
                    }
                }

                requestAnimationFrame(updateCounter);
            }

            // Start counters when statistics become visible
            const statsSection = document.getElementById('stats');

            if (statsSection) {
                const statsObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            statsSection.querySelectorAll('.number-counter').forEach(counter => {
                                const target = parseFloat(counter.getAttribute('data-target')) || 0;
                                animateCounter(counter, target);
                            });

                            statsObserver.unobserve(statsSection);
                        }
                    });
                }, { threshold: 0.5 });

                statsObserver.observe(statsSection);
            }

            // Smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const target = document.querySelector(this.getAttribute('href'));

                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endpush

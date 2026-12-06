<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiagaShop - Belanja Mudah, Bisnis Terarah</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon-transparent.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans antialiased text-gray-900">
    <nav class="bg-white border-b border-gray-200" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between">
            <a class="text-2xl font-bold" href="{{ url('/') }}">NiagaShop</a>

            <button type="button"
                class="lg:hidden p-2 rounded-md border border-gray-300"
                @click="open = !open"
                :aria-expanded="open"
                aria-controls="mainNavbar"
                aria-label="Buka menu navigasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div id="mainNavbar"
                class="hidden w-full flex-col gap-4 mt-4 lg:flex lg:flex-row lg:w-auto lg:items-center lg:mt-0"
                :class="{ 'hidden': !open, 'flex': open }">

                <a href="{{ url('/') }}" class="text-gray-600 hover:text-gray-900">
                    Beranda
                </a>

                <a href="{{ route('catalog.index') }}" class="text-gray-600 hover:text-gray-900">
                    Produk
                </a>

                <a href="#tentang-kami" class="text-gray-600 hover:text-gray-900">
                    Tentang Kami
                </a>

                @auth
                    <a href="{{ route('dashboard') }}"
                        class="bg-gray-900 text-white px-5 py-2 rounded-lg hover:bg-gray-700">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="border border-gray-300 px-5 py-2 rounded-lg hover:bg-gray-100">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-gray-900 text-white px-5 py-2 rounded-lg hover:bg-gray-700">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-12">
                <div>
                    <span class="text-gray-500 text-sm font-semibold tracking-wide">
                        SOLUSI BELANJA DAN MANAJEMEN PERDAGANGAN
                    </span>

                    <h1 class="text-4xl sm:text-5xl font-bold mt-4 leading-tight">
                        Belanja Mudah,<br>
                        Bisnis Lebih Terarah.
                    </h1>

                    <p class="text-gray-600 text-lg mt-5 mb-8">
                        Temukan kebutuhan produk Anda dan nikmati proses
                        transaksi yang praktis melalui NiagaShop.
                    </p>

                    <a href="{{ route('catalog.index') }}" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-700">
                        Lihat Produk
                    </a>
                </div>

                <div>
                    <div class="bg-gray-100 rounded-xl p-12 text-center">
                        <h2 class="text-3xl font-semibold">NiagaShop</h2>
                        <p class="text-gray-600 mt-3">
                            Platform penjualan dan pengelolaan persediaan
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang-kami" class="bg-white border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h5 class="text-xl font-semibold mb-3">
                            Produk Terorganisir
                        </h5>
                        <p class="text-gray-600">
                            Informasi produk dan kategori tersusun dengan rapi.
                        </p>
                    </div>

                    <div>
                        <h5 class="text-xl font-semibold mb-3">
                            Transaksi Praktis
                        </h5>
                        <p class="text-gray-600">
                            Proses pemesanan dan pembayaran lebih mudah.
                        </p>
                    </div>

                    <div>
                        <h5 class="text-xl font-semibold mb-3">
                            Pengelolaan Terpadu
                        </h5>
                        <p class="text-gray-600">
                            Mendukung pengelolaan penjualan dan persediaan.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="max-w-7xl mx-auto px-6 py-6 border-t border-gray-200">
        <p class="text-gray-500 text-sm">
            &copy; {{ date('Y') }} NiagaShop. All rights reserved.
        </p>
    </footer>
</body>
</html>

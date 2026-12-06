<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>NiagaShop</title>

        <link rel="icon" type="image/png"
            href="{{ asset('favicon-transparent.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-gray-900">

        <div class="min-h-screen bg-gray-100">

            <nav x-data="{ open: false }"
                class="bg-white border-b border-gray-200">

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div class="flex justify-between items-center h-16">

                        <div class="shrink-0 flex items-center">

                            <a href="{{ url('/') }}">
                                <x-application-logo />
                            </a>

                        </div>

                        <div class="hidden sm:flex items-center gap-6">

                            <a href="{{ url('/') }}"
                                class="text-sm font-medium text-gray-600 hover:text-gray-900">
                                Beranda
                            </a>

                            <a href="{{ route('catalog.index') }}"
                                class="text-sm font-medium text-gray-900">
                                Produk
                            </a>

                            <a href="{{ route('login') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Login
                            </a>

                            @if (Route::has('register'))

                                <a href="{{ route('register') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700">
                                    Register
                                </a>

                            @endif

                        </div>

                        <div class="flex items-center sm:hidden">

                            <button
                                type="button"
                                x-on:click="open = !open"
                                x-bind:aria-expanded="open.toString()"
                                aria-label="Buka menu navigasi"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:bg-gray-100">

                                <svg class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        x-show="!open"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />

                                    <path
                                        x-show="open"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />

                                </svg>

                            </button>

                        </div>

                    </div>

                </div>

                <div
                    :class="{ 'block': open, 'hidden': !open }"
                    class="hidden sm:hidden border-t border-gray-200">

                    <div class="px-4 py-3 space-y-2">

                        <a href="{{ url('/') }}"
                            class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">
                            Beranda
                        </a>

                        <a href="{{ route('catalog.index') }}"
                            class="block px-3 py-2 text-sm font-medium text-gray-900 bg-gray-100 rounded-md">
                            Produk
                        </a>

                        <a href="{{ route('login') }}"
                            class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">
                            Login
                        </a>

                        @if (Route::has('register'))

                            <a href="{{ route('register') }}"
                                class="block px-3 py-2 text-sm font-medium text-white bg-gray-900 rounded-md">
                                Register
                            </a>

                        @endif

                    </div>

                </div>

            </nav>

            @isset($header)

                <header class="bg-white border-b border-gray-200">

                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>

                </header>

            @endisset

            <main>
                {{ $slot }}
            </main>

        </div>

    </body>
</html>

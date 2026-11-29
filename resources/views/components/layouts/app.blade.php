<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{config('services.ga4.measurementId')}}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', "{{config('services.ga4.measurementId')}}");
        </script>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? ($headerTitle ?? 'Dashboard') }} | {{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://api.fontshare.com/v2/css?f[]=satoshi@300,301,400,401,500,501,700,701,900,901&display=swap" rel="stylesheet">

        <!-- Favicon and App Icons -->
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/mtd.png') }}">
        <meta name="msapplication-TileColor" content="#042f2e">
        <meta name="theme-color" content="#042f2e">

        {{-- font awesome --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        {{-- select2 cdn --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            primary: '#059669',
                            primary2: '#10b981',
                        },
                        fontFamily: {
                            sans: ['Satoshi', 'sans-serif'],
                        },
                    }
                }
            }
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        <style>
            * {
                font-family: 'Satoshi', sans-serif;
            }

            [x-cloak] {
                display: none !important;
            }

            meta[name="theme-color"] {
                content: "#ffffff" !important;
            }

            /* Custom slim scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: rgba(148, 163, 184, 0.4);
                border-radius: 9999px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: rgba(100, 116, 139, 0.6);
            }
        </style>

        @stack('styles')

    </head>

    <body class="text-slate-900 bg-slate-50/80 antialiased selection:bg-emerald-500 selection:text-white min-h-screen">

        <x-side-bar />

        <div class="lg:ml-72 min-h-screen flex flex-col">
            @if (session('success'))
            <div x-data="modalTimeout" x-init="show()">
                <div x-show="showModal" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     x-on:click.away="showModal = false"
                     class="fixed top-5 z-50 left-4 right-4 sm:left-auto sm:right-6 sm:w-full sm:max-w-md bg-white p-4 border border-emerald-200 border-l-4 border-l-emerald-600 rounded-2xl shadow-xl text-slate-800 flex items-start gap-3">
                    <div class="h-8 w-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <span class="fa fa-check"></span>
                    </div>
                    <div class="flex-1 text-sm font-medium pt-0.5">
                        <p class="font-bold text-slate-900">Success</p>
                        <p class="text-slate-600 mt-0.5">{{ session('success') }}</p>
                    </div>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">
                        <span class="fa fa-xmark"></span>
                    </button>
                </div>
            </div>
            @endif

            @if (session('error'))
            <div x-data="modalTimeout" x-init="show()">
                <div x-show="showModal" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     x-on:click.away="showModal = false"
                     class="fixed top-5 z-50 left-4 right-4 sm:left-auto sm:right-6 sm:w-full sm:max-w-md bg-white p-4 border border-rose-200 border-l-4 border-l-rose-600 rounded-2xl shadow-xl text-slate-800 flex items-start gap-3">
                    <div class="h-8 w-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <span class="fa fa-triangle-exclamation"></span>
                    </div>
                    <div class="flex-1 text-sm font-medium pt-0.5">
                        <p class="font-bold text-slate-900">Notice</p>
                        <p class="text-slate-600 mt-0.5">{{ session('error') }}</p>
                    </div>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">
                        <span class="fa fa-xmark"></span>
                    </button>
                </div>
            </div>
            @endif

            <x-header :headerTitle="$headerTitle ?? ''" />

            <main class="flex-1 pb-28 lg:pb-12">
                {{ $slot ?? '' }}
                @yield('content')
            </main>

            <x-bottom-nav />
        </div>

        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <x-livewire-alert::scripts />

        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('modalTimeout', () => ({
                    showModal: false,
                    show() {
                        this.showModal = true;
                        setTimeout(() => {
                            this.showModal = false;
                        }, 4000);
                    },
                }));
            });

            function copyToClipboard(text) {
                const textarea = document.createElement("textarea");
                textarea.value = text;
                textarea.style.position = "fixed";
                textarea.style.opacity = "0";
                document.body.appendChild(textarea);
                textarea.select();

                try {
                    document.execCommand("copy");
                    const el = document.getElementById('copy');
                    const elClasses = document.querySelectorAll('.copy');

                    if (el) {
                        el.innerText = "Copied!";
                    }

                    elClasses.forEach(element => {
                        element.innerText = "Copied!";
                    });
                } catch (err) {
                    console.error("Failed to copy text to clipboard", err);
                }

                document.body.removeChild(textarea);
            }
        </script>
        @stack('scripts')
    </body>

</html>

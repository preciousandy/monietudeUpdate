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
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Secure Payment' }} | {{ config('app.name') }}</title>

    <!-- Favicon and App Icons -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/mtd.png') }}">

    <!-- Fonts & Icons -->
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@300,301,400,401,500,501,700,701,900,901&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    <style>
      html, body {
        background-color: #f8fafc !important;
        min-height: 100vh;
      }
      * {
        font-family: 'Satoshi', sans-serif;
      }
      [x-cloak] {
        display: none !important;
      }
    </style>
    @stack('styles')
  </head>

  <body class="bg-slate-50 text-gray-900 antialiased min-h-screen">

    @if (session('success'))
    <div x-data="modalTimeout" x-init="show()">
      <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-300" x-on:click.away="showModal = false" class="fixed top-10 z-50 left-10 right-10 bg-green-50 p-4 border-l-4 border-green-700 rounded-md shadow-lg text-green-800 font-medium max-w-2xl mx-auto">
        <div class="modal-content">
          <p>{{session('success') }}</p>
        </div>
      </div>
    </div>
    @endif

    @if (session('error'))
    <div x-data="modalTimeout" x-init="show()">
      <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-300" x-on:click.away="showModal = false" class="fixed top-10 z-50 left-10 right-10 bg-red-50 p-4 border-l-4 border-red-700 rounded-md shadow-lg text-red-800 font-medium max-w-2xl mx-auto">
        <div class="modal-content">
          <p>{{session('error') }}</p>
        </div>
      </div>
    </div>
    @endif

    <main class="min-h-screen py-6 flex flex-col justify-center items-center px-3 sm:px-4">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @stack('scripts')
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
    </script>
  </body>
</html>

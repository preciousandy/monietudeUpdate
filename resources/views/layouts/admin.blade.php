<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Favicon and App Icons -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/mtd.png') }}">
    <meta name="msapplication-TileColor" content="#042f2e">
    <meta name="theme-color" content="#042f2e">

    <!-- Fonts -->
    {{-- <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=raleway:400,500,600,700,800&display=swap" rel="stylesheet" /> --}}

    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@300,301,400,401,500,501,700,701,900,901&display=swap" rel="stylesheet">

    {{-- font awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    <style>
      /* html {
        scroll-behavior: smooth;
      } */

      * {
        font-family: 'Satoshi', sans-serif;
      }

      [x-cloak] {
        display: none;
      }

      meta[name="theme-color"] {
        content: "#ffffff" !important;
      }
    </style>

    @stack('styles')
  </head>

  <body class="bg-slate-100 text-black min-h-screen w-full max-w-full overflow-x-hidden antialiased" x-data="{ mobileSidebarOpen: false }" @toggle-mobile-sidebar.window="mobileSidebarOpen = !mobileSidebarOpen" @keydown.escape.window="mobileSidebarOpen = false">

    @if (session('success'))
    <div x-data="modalTimeout" x-init="show()">
      <!-- Modal -->
      <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-300" x-on:click.away="showModal = false" class=" fixed top-10 z-50 left-4 right-4 sm:left-10 sm:right-10 bg-green-50 p-4 border-l-4 border-green-700 rounded-md shadow-2xl text-green-800 font-medium max-w-2xl mx-auto">
        <div class="modal-content">
          <p>{{session('success') }}</p>
        </div>
      </div>
    </div>
    @endif

    @if (session('error'))
    <div x-data="modalTimeout" x-init="show()">
      <!-- Modal -->
      <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-300" x-on:click.away="showModal = false" class=" fixed top-10 z-50 left-4 right-4 sm:left-10 sm:right-10 bg-red-50 p-4 border-l-4 border-red-700 rounded-md shadow-lg text-red-800 font-medium max-w-2xl mx-auto">
        <div class="modal-content">
          <p>{{session('error') }}</p>
        </div>
      </div>
    </div>
    @endif

    <livewire:admin.admin-side-bar />

    <!-- Mobile Sidebar Overlay -->
    <div x-show="mobileSidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden" @click="mobileSidebarOpen = false" x-cloak>
    </div>

    <!-- Mobile Sidebar -->
    <div x-show="mobileSidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-slate-900 text-slate-300 lg:hidden overflow-y-auto shadow-2xl border-r border-slate-800" x-cloak style="background-color: #0f172a; color: #cbd5e1; border-right: 1px solid #1e293b;">

      <div class="flex items-center justify-between p-4 border-b border-slate-800 sticky top-0 bg-slate-900 z-10" style="border-bottom: 1px solid #1e293b; background-color: #0f172a;">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center text-lg font-extrabold tracking-tight text-white" style="color: #ffffff;">
          <img src="{{asset('logo/pzwhlogo.png')}}" alt="Logo" class="h-8 mr-2.5 object-contain" onerror="this.onerror=null; this.src='{{asset('logo/mtd.png')}}';">
          <span class="truncate max-w-[130px]">{{ config('app.name') }}</span>
          <span class="ml-2 text-xs uppercase px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 font-bold border border-emerald-500/30 shrink-0" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">Admin</span>
        </a>
        <button @click="mobileSidebarOpen = false" class="text-slate-400 hover:text-white focus:outline-none p-1.5 rounded-lg hover:bg-slate-800 transition" aria-label="Close sidebar">
          <i class="fa fa-times text-lg"></i>
        </button>
      </div>

      <div class="p-3">
        <livewire:admin.admin-mobile-menu />
      </div>
    </div>

    <div class="lg:ml-72 min-w-0 w-full max-w-full overflow-x-hidden flex flex-col min-h-screen">

      <x-adminheader />

      <main class="flex-1 p-2 sm:p-4 md:p-6 w-full max-w-full min-w-0">
        {{ $slot ?? '' }}
        @yield('content')
      </main>
    </div>

      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      <x-livewire-alert::scripts />
      @stack('scripts')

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

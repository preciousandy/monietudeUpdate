@php
    $routeName = request()->route() ? request()->route()->getName() : '';
    $pageTitle = 'Control Panel';
    $pageIcon = 'fa-gauge';

    if (request()->routeIs('admin.dashboard')) {
        $pageTitle = 'Dashboard Overview';
        $pageIcon = 'fa-chart-pie';
    } elseif (request()->routeIs('admin.cash-flow')) {
        $pageTitle = 'Cash Flow & Settlements';
        $pageIcon = 'fa-scale-balanced';
    } elseif (request()->routeIs('admin.income-log')) {
        $pageTitle = 'Income Log';
        $pageIcon = 'fa-sack-dollar';
    } elseif (request()->routeIs('admin.users.*')) {
        $pageTitle = 'User Management';
        $pageIcon = 'fa-users';
    } elseif (request()->routeIs('admin.emails')) {
        $pageTitle = 'Email Center';
        $pageIcon = 'fa-envelope';
    } elseif (request()->routeIs('admin.kyc-verification')) {
        $pageTitle = 'KYC Verification';
        $pageIcon = 'fa-id-card';
    } elseif (request()->routeIs('admin.transactions')) {
        $pageTitle = 'User Transactions';
        $pageIcon = 'fa-credit-card';
    } elseif (request()->routeIs('admin.payment-transactions')) {
        $pageTitle = 'Payment Transactions';
        $pageIcon = 'fa-wallet';
    } elseif (request()->routeIs('admin.settlement-accounts')) {
        $pageTitle = 'Settlement Accounts';
        $pageIcon = 'fa-university';
    } elseif (request()->routeIs('admin.all-feedbacks')) {
        $pageTitle = 'Users Feedback';
        $pageIcon = 'fa-comments';
    } elseif (request()->routeIs('admin.live-support')) {
        $pageTitle = 'Live Support';
        $pageIcon = 'fa-headset';
    } elseif (request()->routeIs('admin.error-logs')) {
        $pageTitle = 'Error Logs';
        $pageIcon = 'fa-bug';
    } elseif (request()->routeIs('admin.manage-roles-and-permissions')) {
        $pageTitle = 'Roles & Permissions';
        $pageIcon = 'fa-key';
    } elseif (request()->routeIs('admin.website-content')) {
        $pageTitle = 'Website Content';
        $pageIcon = 'fa-globe';
    } elseif (request()->routeIs('admin.slides')) {
        $pageTitle = 'Manage Slides';
        $pageIcon = 'fa-image';
    } elseif (request()->routeIs('admin.settings')) {
        $pageTitle = 'System Settings';
        $pageIcon = 'fa-gear';
    }
@endphp

<nav class="bg-white sticky top-0 z-20 shadow-xs border-b border-slate-200 w-full" style="background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <header class="flex justify-between items-center px-3 sm:px-4 lg:px-8 py-2.5 sm:py-3 w-full max-w-full">
        <!-- Left: Mobile menu toggle, mobile logo, desktop breadcrumbs -->
        <div class="flex items-center min-w-0 gap-2">
            <!-- Mobile menu button for sidebar --> 
            <button @click="$dispatch('toggle-mobile-sidebar')" class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none p-1.5 sm:p-2 rounded-xl hover:bg-slate-100 transition shrink-0" aria-label="Toggle Navigation">
               <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <a href="{{route('home')}}" class="font-bold flex items-center gap-1.5 sm:gap-2 lg:hidden truncate">
                <span class="text-slate-900 text-sm sm:text-base font-extrabold truncate max-w-[120px] sm:max-w-none">{{ config('app.name') }}</span>
                <span class="text-[10px] sm:text-xs uppercase px-1.5 sm:px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold border border-emerald-200 shrink-0">Admin</span>
            </a>

            <!-- Dynamic Breadcrumb Bar -->
            <div class="hidden sm:flex items-center gap-2 text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition border border-slate-200 shadow-2xs">
                    <i class="fa fa-home text-xs text-slate-500"></i>
                    <span>Admin</span>
                </a>
                <i class="fa fa-chevron-right text-[10px] text-slate-400"></i>
                <span class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 font-extrabold border border-emerald-200/80 shadow-2xs">
                    <i class="fa {{ $pageIcon }} text-xs text-emerald-600"></i>
                    <span>{{ $pageTitle }}</span>
                </span>
            </div>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            <livewire:admin.fix-storage-link />

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-2 sm:gap-3 p-1 sm:p-1.5 rounded-xl hover:bg-slate-100 transition border border-transparent hover:border-slate-200">
                        <div class="relative shrink-0">
                            <img src="{{auth()->user()->profile_photo}}" alt="" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(trim(auth()->user()->first_name . ' ' . auth()->user()->last_name) ?: 'Admin') }}&background=059669&color=ffffff&rounded=true&bold=true';" class="h-8 w-8 sm:h-9 sm:w-9 rounded-xl object-cover ring-2 ring-emerald-500/30">
                            <span class="absolute bottom-0 right-0 w-2 sm:w-2.5 h-2 sm:h-2.5 bg-emerald-500 rounded-full ring-2 ring-white"></span>
                        </div>
                        <div class="hidden sm:flex flex-col text-left">
                            <span class="font-bold text-xs text-slate-900 leading-tight">{{auth()->user()->first_name}} {{auth()->user()->last_name}}</span>
                            <span class="text-[11px] text-slate-500">Administrator</span>
                        </div>
                        <span class="fa fa-chevron-down text-[10px] sm:text-xs text-slate-400 ml-0.5 sm:ml-1"></span>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="text-xs font-semibold text-slate-900">{{auth()->user()->email}}</p>
                    </div>

                    <x-dropdown-link :href="route('admin.edit-profile')" class="text-xs text-slate-700 flex items-center">
                        <span class="fa fa-user mr-2 text-slate-400"></span> {{ __('Profile Settings') }}
                    </x-dropdown-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-xs text-rose-600 flex items-center">
                            <span class="fa fa-right-from-bracket mr-2 text-rose-500"></span> {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </header>
</nav>
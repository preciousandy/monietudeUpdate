<div class="min-h-screen fixed z-10 w-72 bg-slate-900 text-slate-300 p-5 hidden lg:block overflow-y-auto h-full border-r border-slate-800 shadow-xl" style="background-color: #0f172a; color: #cbd5e1; border-right: 1px solid #1e293b;">

    <a href="{{ route('admin.dashboard') }}" class="flex items-center text-xl font-extrabold tracking-tight text-white mb-8 px-2" style="color: #ffffff;">
        <img src="{{asset('logo/mtd.png')}}" alt="Logo" class="h-10 mr-3 object-contain" onerror="this.onerror=null; this.src='{{asset('logo/pzwhlogo.png')}}';">
        <span>{{ config('app.name') }}</span>
        <span class="ml-2 text-xs uppercase px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 font-bold border border-emerald-500/30" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">Admin</span>
    </a>

    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 mb-2">Main Menu</div>

    <ul class="space-y-1.5">
        <li class="w-full">
            <a href="{{route('admin.dashboard')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.dashboard'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.dashboard'),
            ])>
                <span class="fa fa-tachometer-alt text-base w-5 text-center"></span>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="w-full">
            <a href="{{route('admin.cash-flow')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.cash-flow'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.cash-flow'),
            ])>
                <span class="fa fa-scale-balanced text-base w-5 text-center"></span>
                <span>Cash Flow & Settlements</span>
            </a>
        </li>

        <li class="w-full">
            <a href="{{route('admin.income-log')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.income-log'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.income-log'),
            ])>
                <span class="fa fa-sack-dollar text-base w-5 text-center"></span>
                <span>Income Log</span>
            </a>
        </li>

        @can('view_users')
        <li class="w-full">
            <a href="{{route('admin.users.index')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.users.*'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.users.*'),
            ])>
                <span class="fa fa-users text-base w-5 text-center"></span>
                <span>Users</span>
            </a>
        </li>
        @endcan

        <li class="w-full">
            <a href="{{route('admin.emails')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.emails'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.emails'),
            ])>
                <span class="fa fa-envelope text-base w-5 text-center"></span>
                <span>Email Center</span>
            </a>
        </li>

        @can('manage_kyc')
        <li class="w-full">
            <a href="{{route('admin.kyc-verification')}}" @class([
                'flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.kyc-verification'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.kyc-verification'),
            ])>
                <span class="flex items-center gap-3">
                    <span class="fa fa-id-card text-base w-5 text-center"></span>
                    <span>KYC Verification</span>
                </span>
                @if ($pendingKycCount >= 1)
                <span class="bg-rose-500 text-white text-xs px-2 py-0.5 rounded-full font-bold shadow-sm">
                    {{$pendingKycCount}}
                </span>
                @endif
            </a>
        </li>
        @endcan

        @can('view_user_transactions')
        <li class="w-full">
            <a href="{{route('admin.transactions')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.transactions'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.transactions'),
            ])>
                <span class="fa fa-credit-card text-base w-5 text-center"></span>
                <span>User Transactions</span>
            </a>
        </li>
        @endcan

        @can('view_user_payments')
        <li class="w-full">
            <a href="{{route('admin.payment-transactions')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.payment-transactions'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.payment-transactions'),
            ])>
                <span class="fa fa-wallet text-base w-5 text-center"></span>
                <span>Payment Transactions</span>
            </a>
        </li>
        @endcan

        <li class="w-full">
            <a href="{{route('admin.settlement-accounts')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.settlement-accounts'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.settlement-accounts'),
            ])>
                <span class="fa fa-university text-base w-5 text-center"></span>
                <span>Settlement Accounts</span>
            </a>
        </li>

        <li class="w-full">
            <a href="{{route('admin.virtual-accounts')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.virtual-accounts'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.virtual-accounts'),
            ])>
                <span class="fa fa-id-card text-base w-5 text-center"></span>
                <span>Virtual Accounts</span>
            </a>
        </li>

        @can('view_users_feedback')
        <li class="w-full">
            <a href="{{route('admin.all-feedbacks')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.all-feedbacks'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.all-feedbacks'),
            ])>
                <span class="fa fa-comments text-base w-5 text-center"></span>
                <span>Users Feedback</span>
            </a>
        </li>
        @endcan

        @can('manage_live_support')
        <li class="w-full">
            <a href="{{route('admin.live-support')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.live-support'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.live-support'),
            ])>
                <span class="fa fa-headset text-base w-5 text-center"></span>
                <span>Live Support</span>
            </a>
        </li>
        @endcan

        @can('manage_error_logs')
        <li class="w-full">
            <a href="{{route('admin.error-logs')}}" @class([
                'flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.error-logs'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.error-logs'),
            ])>
                <span class="flex items-center gap-3">
                    <span class="fa fa-bug text-base w-5 text-center"></span>
                    <span>Error Logs</span>
                </span>
                @if ($openErrorsCount >= 1)
                <span class="bg-rose-500 text-white text-xs px-2 py-0.5 rounded-full font-bold shadow-sm">
                    {{$openErrorsCount}}
                </span>
                @endif
            </a>
        </li>
        @endcan

        <div class="pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3">System & Settings</div>

        @can('view_roles_and_permissions')
        <li class="w-full">
            <a href="{{route('admin.manage-roles-and-permissions')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.manage-roles-and-permissions'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.manage-roles-and-permissions'),
            ])>
                <span class="fa fa-key text-base w-5 text-center"></span>
                <span>Roles & Permissions</span>
            </a>
        </li>
        @endcan

        @can('manage_website_content')
        <li class="w-full">
            <a href="{{route('admin.website-content')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.website-content'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.website-content'),
            ])>
                <span class="fa fa-globe text-base w-5 text-center"></span>
                <span>Website Content</span>
            </a>
        </li>
        <li class="w-full">
            <a href="{{route('admin.slides')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.slides'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.slides'),
            ])>
                <span class="fa fa-image text-base w-5 text-center"></span>
                <span>Manage Slides</span>
            </a>
        </li>
        @endcan

        @can('view_settings')
        <li class="w-full">
            <a href="{{route('admin.settings')}}" @class([
                'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                'bg-emerald-500/10 text-emerald-400 font-semibold border-r-4 border-emerald-500 shadow-sm' => request()->routeIs('admin.settings'),
                'text-slate-400 hover:text-slate-100 hover:bg-slate-800/60' => !request()->routeIs('admin.settings'),
            ])>
                <span class="fa fa-gear text-base w-5 text-center"></span>
                <span>Settings</span>
            </a>
        </li>
        @endcan
    </ul>
</div>

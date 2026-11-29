<div class="fixed bottom-0 left-0 right-0 z-20 bg-white/95 backdrop-blur-md px-2 py-2 lg:hidden shadow-[0_-8px_24px_rgba(15,23,42,0.06)] border-t border-slate-200/80 print:hidden">
    <div class="grid grid-cols-5 items-center max-w-md mx-auto">

        <a href="{{ route('home') }}"
           @class([
               'flex flex-col items-center justify-center py-1.5 rounded-xl transition-all duration-200',
               'text-slate-400 hover:text-slate-700' => !request()->routeIs('home'),
               'text-emerald-600 font-bold bg-emerald-50/70' => request()->routeIs('home'),
           ])
        >
            <span class="fa fa-house text-base"></span>
            <span class="text-[11px] mt-1 leading-none">Home</span>
        </a>

        <a href="{{ route('gateway.transactions') }}"
           @class([
               'flex flex-col items-center justify-center py-1.5 rounded-xl transition-all duration-200',
               'text-slate-400 hover:text-slate-700' => !request()->routeIs('gateway.transactions'),
               'text-emerald-600 font-bold bg-emerald-50/70' => request()->routeIs('gateway.transactions'),
           ])
        >
            <span class="fa fa-receipt text-base"></span>
            <span class="text-[11px] mt-1 leading-none">Payments</span>
        </a>

        <a href="{{ route('transfer.index') }}"
           @class([
               'flex flex-col items-center justify-center py-1.5 rounded-xl transition-all duration-200',
               'text-slate-400 hover:text-slate-700' => !request()->routeIs('transfer.*'),
               'text-emerald-600 font-bold bg-emerald-50/70' => request()->routeIs('transfer.*'),
           ])
        >
            <span class="fa fa-paper-plane text-base"></span>
            <span class="text-[11px] mt-1 leading-none">Withdraw</span>
        </a>

        <a href="{{ route('gateway.virtual-accounts') }}"
           @class([
               'flex flex-col items-center justify-center py-1.5 rounded-xl transition-all duration-200',
               'text-slate-400 hover:text-slate-700' => !request()->routeIs('gateway.virtual-accounts'),
               'text-emerald-600 font-bold bg-emerald-50/70' => request()->routeIs('gateway.virtual-accounts'),
           ])
        >
            <span class="fa fa-building-columns text-base"></span>
            <span class="text-[11px] mt-1 leading-none">Accounts</span>
        </a>

        <a href="{{ route('profile') }}"
           @class([
               'flex flex-col items-center justify-center py-1.5 rounded-xl transition-all duration-200',
               'text-slate-400 hover:text-slate-700' => !request()->routeIs('profile*'),
               'text-emerald-600 font-bold bg-emerald-50/70' => request()->routeIs('profile*'),
           ])
        >
            <span class="fa fa-user-circle text-base"></span>
            <span class="text-[11px] mt-1 leading-none">Profile</span>
        </a>

    </div>
</div>

<div wire:loading.flex {{ $attributes }} class="fixed inset-0 z-[9999999] bg-slate-900/40 backdrop-blur-sm justify-center items-center flex" style="display: none;">
    <div class="flex flex-col items-center justify-center p-6 bg-white rounded-2xl shadow-2xl border border-gray-100">
        <!-- Modern Premium Ring Spinner -->
        <div class="relative w-16 h-16">
            <!-- Outer track -->
            <div class="absolute inset-0 rounded-full border-4 border-gray-100"></div>
            <!-- Spinning colored arc -->
            <div class="absolute inset-0 rounded-full border-4 border-t-emerald-600 border-r-transparent border-b-transparent border-l-transparent animate-spin"></div>
        </div>
        <span class="mt-4 text-sm font-semibold text-gray-700 tracking-wide animate-pulse">Processing...</span>
    </div>
</div>
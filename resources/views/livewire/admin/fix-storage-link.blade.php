<div>
    <button wire:click="fixLink" wire:loading.attr="disabled" class="{{ $buttonClass ?: 'px-2.5 sm:px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold border border-amber-300/80 text-xs rounded-xl transition flex items-center gap-1.5 shadow-2xs' }}" title="Re-create public storage symlink for broken images & media">
        <span wire:loading.remove wire:target="fixLink" class="flex items-center gap-1.5">
            <i class="fa fa-link text-amber-600"></i> <span class="hidden sm:inline">{{ $buttonText }}</span>
        </span>
        <span wire:loading wire:target="fixLink" class="flex items-center gap-1.5">
            <i class="fa fa-spinner fa-spin text-amber-600"></i> <span class="hidden sm:inline">Linking...</span>
        </span>
    </button>
</div>

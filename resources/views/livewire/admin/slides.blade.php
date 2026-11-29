<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Manage Slides</h1>
    </div>

    <!-- Add/Edit Slide Form -->
    <div class="bg-white border border-gray-300 rounded-xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold">{{ $editingSlideId ? 'Edit Slide' : 'Add New Slide' }}</h3>
            @if($editingSlideId)
                <button wire:click="resetForm" class="text-gray-600 hover:text-gray-800">Cancel</button>
            @endif
        </div>

        <form wire:submit.prevent="saveSlide" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" wire:model="title" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="Enter slide title">
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Sort Order</label>
                    <input type="number" wire:model="sort_order" min="0" class="w-full border-gray-300 rounded-lg shadow-sm">
                    @error('sort_order') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea wire:model="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="Enter slide description"></textarea>
                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Image</label>
                @if($existingImage)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $existingImage) }}" class="h-32 object-cover rounded-lg">
                    </div>
                @endif
                <input type="file" wire:model="image" class="w-full border-gray-300 rounded-lg shadow-sm">
                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" wire:model="is_active" id="is_active" class="rounded border-gray-300 text-[#0f766e] focus:ring-[#0f766e]">
                <label for="is_active" class="ml-2 text-sm text-gray-700">Active</label>
            </div>

            <div class="flex justify-end">
                <x-primary-button type="submit" class="px-8 py-3">
                    <span class="fa fa-save mr-2"></span>{{ $editingSlideId ? 'Update Slide' : 'Add Slide' }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <!-- Slides List -->
    <div class="bg-white border border-gray-300 rounded-xl p-6 shadow-sm">
        <h3 class="text-lg font-semibold mb-4">Slides</h3>
        @if($slides->count() === 0)
            <p class="text-gray-500 text-center py-8">No slides added yet. Add your first slide above!</p>
        @else
            <div class="divide-y divide-gray-200">
                @foreach($slides as $slide)
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            @if($slide->image_path)
                                <img src="{{ asset('storage/' . $slide->image_path) }}" class="w-24 h-16 object-cover rounded-lg">
                            @endif
                            <div>
                                <div class="font-semibold text-gray-800">{{ $slide->title ?? 'Untitled' }}</div>
                                <div class="text-sm text-gray-500">{{ $slide->description }}</div>
                                <div class="text-xs text-gray-400 mt-1">Sort: {{ $slide->sort_order }} • {{ $slide->is_active ? 'Active' : 'Inactive' }}</div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="editSlide({{ $slide->id }})" class="text-[#0f766e] hover:text-[#0d6d65]">
                                <span class="fa fa-edit"></span>
                            </button>
                            <button wire:click="deleteSlide({{ $slide->id }})" onclick="return confirm('Are you sure you want to delete this slide?')" class="text-red-500 hover:text-red-700">
                                <span class="fa fa-trash"></span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

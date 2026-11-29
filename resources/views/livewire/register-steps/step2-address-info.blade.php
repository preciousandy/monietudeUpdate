<div class="space-y-4">
    <h4 class="text-xl font-semibold mb-4 border-b pb-2">Address Details</h4>

    <div>
        <x-input-label for="city" :value="__('City')" />
        <x-text-input id="city" class="block w-full mt-1" type="text" wire:model="city" required placeholder="e.g., Abuja" />
        <x-input-error :messages="$errors->get('city')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="state" :value="__('State')" />
        <select id="state" wire:model.live="state" class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-2.5 text-sm bg-white" required>
            <option value="">-- Select State --</option>
            @foreach($statesList as $st)
                <option value="{{ $st }}">{{ $st }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('state')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="lga" :value="__('Local Government Area (LGA)')" />
        @if(!empty($lgasList))
            <select id="lga" wire:model="lga" class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-2.5 text-sm bg-white" required>
                <option value="">-- Select LGA --</option>
                @foreach($lgasList as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
        @else
            <x-text-input id="lga" class="block w-full mt-1" type="text" wire:model="lga" required placeholder="e.g., Select State first" />
        @endif
        <x-input-error :messages="$errors->get('lga')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="postal_code" :value="__('Postal Code')" />
        <x-text-input id="postal_code" class="block w-full mt-1" type="text" wire:model="postal_code" required placeholder="e.g., 100001" />
        <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
    </div>
</div>
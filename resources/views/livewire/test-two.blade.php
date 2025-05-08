<div wire:poll.1000ms> {{-- Poll every second --}}
    <div class="mt-4">
        <label for="region_id" class="block text-sm font-medium text-gray-700">
            ပြည်နယ်/တိုင်းဒေသကြီး
        </label>
        <select id="region_id" name="region_id" wire:model="region_id" required
                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50">
            <option value="">-- ပြည်နယ်/တိုင်းဒေသကြီး ရွေးပါ --</option>
            @foreach ($regions ?? [] as $region)
                <option value="{{ $region->id }}">{{ $region->name }}</option>
            @endforeach
        </select>
        @error('region_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-4">
        <label for="township_id" class="block text-sm font-medium text-gray-700">
            မြို့/မြို့နယ်
        </label>
        <select id="township_id" name="township_id" wire:model="township_id" required
                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50">
            <option value="">-- မြို့/မြို့နယ် ရွေးပါ --</option>
            @foreach ($townships ?? [] as $township)
                <option value="{{ $township->id }}">{{ $township->name }}</option>
            @endforeach
        </select>
        @error('township_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

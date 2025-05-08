<div>
    <div>
        <x-searchSelect required wire:model.live="region_id" :values="$regions"
            property="current_address_region_id" placeholder="ပြည်နယ်/တိုင်းဒေသကြီး"
            name="current_address_region_id" class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('regions')" />
    </div>

    <div>
        <x-select required wire:model="township_id" :values="$townships"
            placeholder="မြို့/မြို့နယ်" name="current_address_township_or_town_id"
            class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('township_id')" />
    </div>
</div>

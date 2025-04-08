<div class="w-full">
    <div class="m-3">
        <a href="{{ route('staff', ['status' => 5]) }}" wire:navigate
            class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">
            Back
        </a>
    </div>
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            @include('table', [
                'data_values' => $internal_transfers,
                'modal' => 'modals/internal_transfer_modal',
                'id' => $internal_transfer_id,
                'title' => 'ဌာနတွင်းပြောင်းရွှေ့မှုများ',
                'search_id' => 'internal_transfer_search',
                'columns' => [
                    'စဉ်',
                    'ဝန်ထမ်းအမည်',
                    'ယခင်ဌာန',
                    'ယခင်ရာထူး',
                    'ပြောင်းရွှေ့ဌာန',
                    'ပြောင်းရွှေ့ရာထူး',
                    'မှတ်ချက်',
                    'လုပ်ဆောင်ချက်',
                ],
                'column_vals' => ['staff', 'fromDivision', 'fromRank','toDivision' , 'toRank','remark'],
            ])
        </div>
    </div>
</div>

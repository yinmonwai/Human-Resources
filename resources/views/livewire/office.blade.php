<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            @include('table',[
                'data_values' => $offices,
                'modal' => 'modals/office_modal',
                'id' => $office_id,
                'title' => 'ရုံး',
                'search_id' => 'office_search',
                'columns' => ['စဉ်', 'ရုံး', 'လုပ်ဆောင်ချက်'],
                'column_vals' => ['name'],
            ])
        </div>
    </div>
</div>

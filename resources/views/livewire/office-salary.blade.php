<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- @dd($office_salary_id) --}}
            @include('table_report', [
                'data_values' => $office_salary ?? [],
                'modal' => 'modals/officesalary_modal',
                'id' => $office_salary_id ?? null,
                'title' => 'လစာအချုပ်',
                'search_id' => 'office_salary_search',
                'columns' => ['စဉ်', 'ရုံးချုပ်','လစာနှုန်း','လ','ရန်ကုန်တိုင်း'],
                'column_vals' => ['ho', 'payscale_id','salary_date','yangon'],
            ])
        </div>
    </div>
</div>
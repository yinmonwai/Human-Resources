<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
             {{-- <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>  --}}
            <br><br>
            <h1 class="font-bold text-center text-base">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                <br>
                {{ is_null($selectedRankId) ? 'ဝန်ထမ်း' : getRankById($selectedRankId)->name }}များစာရင်း
            </h1>
            <x-select-nrc wire:model.live="selectedRankId" :values="$ranks" placeholder='အားလုံး' />
            <h1 class=" text-end ">
                ရက်စွဲ - {{ getTdyDateInMyanmarYearMonthDay(1) }}
            </h1>

            <table class="md:w-full mt-3">
                <thead>
                    <tr>
                        <th class="border border-black text-center p-2">စဥ်</th>
                        <th class="border border-black text-left p-2">အမည်/ရာထူး</th>
                        <th class="border border-black text-left p-2">မူလဌာန</th>
                        <th class="border border-black text-center p-2">ခုနှစ်<br>မှ-ထိ</th>
                        <th class="border border-black text-left p-2">ပြောင်းရွေ့ဌာန</th>
                        <th class="border border-black text-center p-2">ခုနှစ်<br>မှ-ထိ</th>
                        <th class="border border-black text-center p-2">လက်ရှိဌာန<br>ရောက်ရှိ ရက်စွဲ</th>
                        <th class="border border-black text-center p-2">မှတ်ချက်</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffs as $staff)
                        @php
                            $latestDepartment = $staff->working_departments->sortByDesc('from_date')->first();
                        @endphp
                        <tr>
                            <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                            <td class="border border-black text-left p-2">
                                {{ $staff->name }} <br>
                                {{ $staff->currentRank?->name }}
                            </td>
                            <td class="border border-black text-left p-2">
                                {{ $staff->working_departments->first()?->department_name ?? '' }}
                                
                            </td>
                            <td class="border border-black text-center p-2">
                                @if ($staff->working_departments->isNotEmpty())
                                    @php
                                        $firstWorkingDepartment = $staff->working_departments->first();
                                    @endphp
                                  
                                    {{ formatDMYmm($firstWorkingDepartment->from_date) }}
                                    မှ
                                    <br>
                                    {{formatDMYmm($firstWorkingDepartment->to_date) }}
                                    ထိ
                                @else
                                    -
                                @endif
                            </td>
                            @php
                            $departments = $staff->working_departments;
                            $count = $departments->count();
                            @endphp
                            <td class="border border-black text-left p-2">

                                {{-- @foreach ($staff->working_departments as $oldPost)
                                    {{ $oldPost->department_name ?? '' }}
                                @endforeach --}}
                                {{-- @if($count > 2)
                                @foreach ($departments->slice(1, $count - 2) as $middlePost)
                                {{ $middlePost->department_name ?? '' }}
                               @endforeach
                               @endif --}}
                               @if($count > 2)
                           @foreach ($departments->slice(1, $count - 2) as $middlePost)
                           {{ $middlePost->department_name ?? '' }}
                            @if (!$loop->last)<br>@endif
                            @endforeach
                            @endif


                            </td>
                            @php
                            $departments = $staff->working_departments;
                            $count = $departments->count();
                            @endphp

                            <td class="border border-black text-left p-2">

                                {{-- @foreach ($staff->working_departments as $oldPost)
                                    {{ ($oldPost->from_date ? formatDMYmm($oldPost->from_date):'-')}}
                                        'မှ'<br>
                                        {{
                                        ($oldPost->to_date ? formatDMYmm($oldPost->to_date) : '') .
                                        'ထိ' }}
                                    <br>
                                @endforeach --}}
                                @if($count > 2)
                                @foreach ($departments->slice(1, $count - 2) as $oldPost)
                                {{ $oldPost->from_date ? formatDMYmm($oldPost->from_date) : '-' }} မှ<br>
                                {{ $oldPost->to_date ? formatDMYmm($oldPost->to_date) : '' }} ထိ
                                 <br>
                              @endforeach
                              @endif

                            </td>


                            </td>

                            <td class="border border-black text-center p-2">
                                {{ $latestDepartment->department_name ?? '-'}}

                                <br>
                                {{ $latestDepartment?->from_date ? formatDMYmm($latestDepartment->from_date) : '' }}
                            </td>
                            <td class="border border-black text-center p-2"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $staffs->links('pagination') }}
            </div>
        </div>
    </div>
</div>
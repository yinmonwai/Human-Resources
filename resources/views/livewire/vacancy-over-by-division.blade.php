<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> 
             {{-- <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>  --}}
            <br><br>

            <div>
                {{-- <div class="w-1/3">
                    <x-select wire:model="letter_type_id" :values="$letter_types" placeholder="စာအဆင့်အတန်းရွေးပါ"
                        id="letter_type_id" name="letter_type_id" class="mt-11 block w-full" />
                    <x-input-error class="mt-2" :messages="$errors->get('letter_type_id')" />
                </div> --}}
                 <h1 class="font-bold text-center text-base">
                 
                    {{ is_null($selectedDivisionId) ? '' :  getDivisionBy($selectedDivisionId)->name 
                 }}
                </h1> 
                <h1 class="font-bold text-center text-base">

                  {{  is_null($selectedDivisionId) ? '' : '  ဖွဲ့စည်းပုံ ၊ ခွင့်ပြု ၊ လစ်လပ်အင်အားစာရင်း'}}
                               
                    
                </h1>
                <x-select wire:model.live="selectedDivisionId" :values="$divisions" />
    <h1 class=" text-end ">
        ရက်စွဲ - {{getTdyDateInMyanmarYearMonthDay(2)}}
    </h1>
            </div>
            <div class="overflow-x-auto mt-6">
                <table class="min-w-full border border-black">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-black text-center p-2">စဥ်</th>
                            <th class="border border-black text-center p-2">ရာထူးအမည်</th>
                            <th class="border border-black text-center p-2">ဖွဲ့စည်းပုံ</th>

                            <th class="border border-black text-center p-2">ခန့်ထားအင်အား</th>
                            <th class="border border-black text-center p-2">လစ်လပ်</th>
                            <th class="border border-black text-center p-2">မှတ်ချက် </th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
<<<<<<< Updated upstream
                        $index = 0;
=======
>>>>>>> Stashed changes
                        function getDivisionStaffCount($rank, $divisionId = 1) {
                            return $rank->staffs->where('current_division_id', $divisionId)->count();
                        }
                    @endphp
                    
                    @foreach ([$first_payscales, $second_payscales] as $payscales)
                        @foreach ($payscales as $payscale)
                            @foreach($payscale->ranks->filter(function($rank) use ($selectedDivisionId) {
                                return $rank->is_dica == 1 && ($selectedDivisionId == 1 || !in_array($rank->id, [1, 2]));
                            }) as $rank)
                                @php
<<<<<<< Updated upstream
                                    $allowed = $allowed = $rank->divisionRanks->where('division_id', $selectedDivisionId)->sum('allowed_qty');
                                    $count = getDivisionStaffCount($rank, $selectedDivisionId);
                                    $diff = $count - $allowed;
                                @endphp
                    
                    @if($allowed || $count)
                                <tr>
                                    <td class="border border-black p-2">{{ en2mm( ++$index) }}</td>
                                    <td class="border border-black p-2">{{ $rank->name }}</td>
                                    <td class="border border-black text-right p-2">{{ $allowed ? en2mm($allowed) : '-' }}</td>
                                    <td class="border border-black text-right p-2">{{ $count ? en2mm($count) : '-' }}</td>
                                    <td class="border border-black text-right p-2">{{ $diff ?$diff > 0? '(+)'.en2mm($diff):en2mm($diff) :'-' }}</td>
                                    <td class="border border-black p-2"></td>
                                </tr>
                    @endif
                            @endforeach
                            
=======
                                    $allowed = $rank->allowed_qty;
                                    $count = getDivisionStaffCount($rank, 1);
                                    $diff = $count - $allowed;
                                @endphp
                    
                                <tr>
                                    <td class="border border-black p-2">{{ en2mm(++$count) }}</td>
                                    <td class="border border-black p-2">{{ $rank->name }}</td>
                                    <td class="border border-black text-right p-2">{{ $allowed ? en2mm($allowed) : '' }}</td>
                                    <td class="border border-black text-right p-2">{{ $count ? en2mm($count) : '' }}</td>
                                    <td class="border border-black text-right p-2">{{ $diff ? en2mm($diff) : '' }}</td>
                                    <td class="border border-black p-2"></td>
                                </tr>
                            @endforeach
>>>>>>> Stashed changes
                        @endforeach
                    @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">ပေါင်း</td>
                            <td class="border border-black text-right p-2">
                                {{
                                    en2mm(
                                        $first_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                            return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                return $rank->divisionRanks->where('division_id', $selectedDivisionId)->sum('allowed_qty');
                                            });
                                        })
                                        +
                                        $second_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                            return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                return $rank->divisionRanks->where('division_id', $selectedDivisionId)->sum('allowed_qty');
                                            });
                                        })
                                    )
                                }}
                            </td>
                            <td class="border border-black text-right p-2">
                                {{
                                    en2mm(
                                        $first_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                            return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                return $rank->staffs->filter(function($staff) use ($selectedDivisionId) {
                                                    return $staff->current_division_id == $selectedDivisionId;
                                                })->count();
                                            });
                                        }) 
                                        +
                                        $second_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                            return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                return $rank->staffs->filter(function($staff) use ($selectedDivisionId) {
                                                    return $staff->current_division_id == $selectedDivisionId;
                                                })->count();
                                            });
                                        })
                                    )
                                }}
                            </td>
                            <td class="border border-black text-right p-2">
                                {{ 
                                    en2mm(
                                        (
                                            $first_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                                return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                    return $rank->staffs->filter(function($staff) use ($selectedDivisionId) {
                                                        return $staff->current_division_id == $selectedDivisionId;
                                                    })->count();
                                                });
                                            }) +
                                            $second_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                                return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                    return $rank->staffs->filter(function($staff) use ($selectedDivisionId) {
                                                        return $staff->current_division_id == $selectedDivisionId;
                                                    })->count();
                                                });
                                            }) -
                                            (
                                                $first_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                                    return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                        return $rank->divisionRanks->where('division_id', $selectedDivisionId)->sum('allowed_qty');
                                                    });
                                                }) +
                                                $second_payscales->sum(function($payscale) use ($selectedDivisionId) {
                                                    return $payscale->ranks->sum(function($rank) use ($selectedDivisionId) {
                                                        return $rank->divisionRanks->where('division_id', $selectedDivisionId)->sum('allowed_qty');
                                                    });
                                                })
                                            )
                                        )
                                    ) 
                                }}
                                
                            </td>
                            <td class="border border-black p-2"></td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

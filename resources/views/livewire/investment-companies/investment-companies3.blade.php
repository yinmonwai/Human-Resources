<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <input type="month" wire:model.live='filterRange'>
            
            <h1 class="font-semibold text-base mb-2 text-center">ရင်နှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
            <h1 class="font-semibold text-base mb-2 text-center">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h1>
            <h1 class="font-semibold text-base mb-2 text-center">
                {{ mmDateFormat($year, $month) }}ရှိ ဝန်ထမ်းအင်အားစာရင်း</h1>
            <br><br>
            <div class="w-full mb-4">
              
                
                <div class="w-full rounded-lg">
                    <table class="w-full text-center">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 border border-black">စဉ်</th>
                                <th class="p-2 border border-black">ရာထူးအမည်</th>
                                <th class="p-2 border border-black">လစာနှုန်း (ကျပ်)</th>
                                <th class="p-2 border border-black">ခွင့်ပြုအင်အား</th>
                                <th class="p-2 border border-black">ခန့်ပြီးအင်အား</th>
                                <th class="p-2 border border-black">လစ်လပ်အင်အား</th>
                            </tr>
                        </thead>
                        <tbody class="text-center h-8 p-2">
                            @foreach ($first_ranks as $rank)
                            <tr>
                                <td class="border border-black p-2">{{en2mm(++$count)}}</td>
                                <td class="border border-black p-2">{{$rank->name}}</td>
                                <td class="border border-black p-2">{{$rank->payscale?->name}}</td>
                                <td class="border border-black p-2">{{en2mm($rank->allowed_qty)}}</td>
                                 @php
                             // Total staff
                               $totalStaff = $rank->staffs->count();
                              $withRetireType = $rank->staffs->whereNotNull('retire_type_id')->count();
                             $staffcount1 = $totalStaff - $withRetireType;
                                 @endphp
                                <td class="border border-black p-2">{{ $staffcount1 ? en2mm($staffcount1): '-'}}</td>
                                @php
                                $totalcount1=- $rank->allowed_qty + $staffcount1
                                $totalcount1=- $rank->allowed_qty + $staffcount1
                                @endphp
                                <td class="border border-black p-2">{{ $totalcount1  ? en2mm($totalcount1) : '-'}}</td>
                            </tr>
                            @endforeach
                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="3">{{$first_ranks[0]->staff_type->name}}စုစုပေါင်း</td>
                                @php
                                $firsttotalAllowQty= $first_ranks->sum('allowed_qty')
                                @endphp

                                <td class="border border-black p-2 font-semibold">{{ $firsttotalAllowQty ? en2mm($firsttotalAllowQty) : '-'}}</td>
                              
                                @php
  
                                   $firstrankstaffcount1 = $first_ranks->sum(fn($rank) => $rank->staffs->count());

                                    // Retired staff in all first payscales
                                    $retiredCount = $first_ranks->sum(fn($rank) => $rank->staffs->whereNotNull('retire_type_id')->count());
                                     $firsttotalStaff = $firstrankstaffcount1 - $retiredCount;
                                        @endphp
                                <td class="border border-black p-2 font-semibold">{{ $firsttotalStaff ? en2mm($firsttotalStaff) : '-'}}</td>

                                <td class="border border-black p-2 font-semibold">{{ en2mm( - $firsttotalAllowQty + $firsttotalStaff) }}</td>
                            </tr>
                            @foreach ($second_ranks as $rank)
                                <tr>
                                    <td class="border border-black p-2">{{en2mm(++$count)}}</td>
                                    <td class="border border-black p-2">{{$rank->name}}</td>
                                    <td class="border border-black p-2">{{$rank->payscale?->name}}</td>
                                    <td class="border border-black p-2">{{en2mm($rank->allowed_qty)}}</td>
                                     @php
                             // Total staff
                               $totalStaff = $rank->staffs->count();
                              $withRetireType = $rank->staffs->whereNotNull('retire_type_id')->count();
                             $staffcount2 = $totalStaff - $withRetireType;
                                 @endphp
                                    <td class="border border-black p-2">{{ $staffcount2 ? en2mm($staffcount2) : '-'}}</td>
                                  
                                    @php
                                    $result = -$rank->allowed_qty + $staffcount2;
                                @endphp
                                
                                <td class="border border-black p-2">
                                    {{$result ? en2mm($result) : '-'}}
                                </td>
                                

                                </tr>
                            @endforeach
                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="3">{{$second_ranks[0]->staff_type->name}}စုစုပေါင်း</td>
                                <td class="border border-black p-2 font-semibold">{{ en2mm($second_ranks->sum('allowed_qty')) }}</td>

                                 @php
  
                                   $secondrankstaffcount = $second_ranks->sum(fn($rank) => $rank->staffs->count());

                                    // Retired staff in all first payscales
                                    $retiredCount = $second_ranks->sum(fn($rank) => $rank->staffs->whereNotNull('retire_type_id')->count());
                                     $secondtotalStaff = $secondrankstaffcount - $retiredCount;
                                        @endphp
                                <td class="border border-black p-2 font-semibold">{{ $secondtotalStaff ? en2mm($secondtotalStaff):'-'}}</td>
                                <td class="border border-black p-2 font-semibold">{{ en2mm( - $second_ranks->sum('allowed_qty') +$secondtotalStaff  ) }}</td>
                            </tr>

                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="3">စုစုပေါင်း</td>
                                <td class="border border-black p-2 font-semibold">{{ en2mm($first_ranks->sum('allowed_qty') + $second_ranks->sum('allowed_qty')) }}</td>
                                <td class="border border-black p-2 font-semibold">{{ $secondtotalStaff+$firsttotalStaff ? en2mm($secondtotalStaff+$firsttotalStaff):'-' }}</td>
                                @php
                                $totalstaff=$firsttotalStaff-$firsttotalAllowQty +$secondtotalStaff-$second_ranks->sum('allowed_qty');
                                @endphp

                                <td class="border border-black p-2 font-semibold">{{ $totalstaff ? en2mm($totalstaff) : '-'}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

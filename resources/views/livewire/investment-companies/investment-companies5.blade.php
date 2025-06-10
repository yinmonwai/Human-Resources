<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>


            <div class="w-full mb-4">
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h1>
                <h2 class="font-semibold text-base mb-2 text-center">ဝန်ထမ်းအင်အားစာရင်း</h2>
                <div class="w-full rounded-lg">
                    <table class="w-full text-center">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 border border-black">စဉ်</th>
                                <th class="p-2 border border-black">ရာထူး</th>
                                <th class="p-2 border border-black">ခွင့်ပြုအင်အား</th>
                                <th class="p-2 border border-black">ခန့်ပြီးအင်အား</th>
                                <th class="p-2 border border-black">လစ်လပ်အင်အား</th>
                            </tr>
                        </thead>
                        <tbody class="text-center h-8 p-2">


                            <tr>
                                <td class="border border-black p-2">၁</td>
                                <td class="border border-black p-2">အမြဲတမ်းအတွင်းဝန်</td>
                                <td class="border border-black p-2">-</td>
                                <td class="border border-black p-2">-</td>
                                <td class="border border-black p-2">-</td>
                            </tr>
                            @php
                                $filteredPayscales = $payscales->filter(function ($payscale) {
                                    $rankName = $payscale->ranks[0]->name;
                                    return $rankName !== 'နေ့စား' && !Str::contains($rankName, 'နှင့် အဆင့်တူ');
                                });

                                $totalAllowedQty = $filteredPayscales->sum('allowed_qty');
                                $totalStaffCount = $filteredPayscales->sum(fn($payscale) => $payscale->staff->count());
                                   $withRetireType = $filteredPayscales->flatMap->staff->whereNotNull('retire_type_id')->count();
                                $finalStaffCount = $totalStaffCount-$withRetireType;

                            @endphp
                            @php
                                $count = 1;
                            @endphp

                            @foreach ($filteredPayscales as $index => $payscale)
                                @php
                                    $rankName = $payscale->ranks[0]->name;
                                @endphp

                                <tr>
                                    <td class="border border-black p-2">{{ en2mm(++$count) }}</td>
                                    <td class="border border-black p-2">
                                        @if ($index == 0)
                                            {{ $rankName }} /<br> ဦးဆောင်ညွှန်ကြားရေးမှူးနှင့်အဆင့်တူ
                                        @else
                                            {{ $rankName }}နှင့်အဆင့်တူ
                                        @endif
                                    </td>
                                    <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                                     @php
                             // Total staff
                               $totalStaff = $payscale->staff->count();
                              $withRetireType = $payscale->staff->whereNotNull('retire_type_id')->count();
                             $staffcount = $totalStaff - $withRetireType;
                                 @endphp
                                    <td class="border border-black p-2">{{ $staffcount ? en2mm($staffcount):'-'}}</td>
                                    @php
                                    $staffVacancy =$staffcount - $payscale->allowed_qty
                                    @endphp
                                    <td class="border border-black p-2">
                                       {{ $staffVacancy ? en2mm($staffVacancy):'-'}}</td>
                                </tr>
                            @endforeach

                            <tr>
                                <td colspan="2" style="font-weight: bold;" class="border border-black p-2">စုစုပေါင်း
                                </td>

                                <td style="font-weight:bold;" class="border border-black p-2">
                                    {{ $totalAllowedQty ? en2mm($totalAllowedQty) : '-' }}</td>
                                <td style="font-weight:bold;" class="border border-black p-2">

                                    @php

                                   $firstpayscalestaffcount1 = 
                                   $filteredPayscales->sum(fn($scale) => $scale->staff->count());

                                    // Retired staff in all first payscales
                                    $retiredCount = 
                                    $filteredPayscales->sum(fn($scale) => $scale->staff->whereNotNull('retire_type_id')->count());

                                       // Staff excluding retired
                                     $finalStaffCount = $firstpayscalestaffcount1 - $retiredCount;
                                        @endphp
                                    {{ $finalStaffCount ? en2mm($finalStaffCount) : '-' }}</td>
                                <td style="font-weight:bold;" class="border border-black p-2">
                                    {{ en2mm($finalStaffCount - $totalAllowedQty) }}</td>
                            </tr>


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

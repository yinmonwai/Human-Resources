<div class="w-full">
    <br>
    <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="md:w-full p-4">
            <h2 class="font-bold text-center text-sm mb-3">
                {{ en2mm($selectedFinancialYear) }} ဘဏ္ဍာရေးနှစ်အတွက် လစာထုတ်ယူမည့်စာရင်း
            </h2>

            <div class="w-48">
                <select wire:model.live="selectedFinancialYear"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">ဘဏ္ဍာရေးနှစ်ရွေးပါ </option>
                    @foreach ($financialYears as $year)
                        <option value="{{ $year['display'] }}">{{ $year['display'] }}</option>
                    @endforeach
                </select>
            </div><br><br>
            <table class="w-full mb-4 mt-4">
                <tr class="flex justify-between">
                    <td class="md:w-2/5">အမည်</td>
                    <td class="md:w-5">-</td>
                    <td class="md:w-3/5">{{ $staff->name ?? '' }}</td>
                </tr>
                <tr class="flex justify-between">

                    <td class="md:w-2/5">ရာထူး</td>
                    <td class="md:w-5">-</td>
                    <td class="md:w-3/5">{{ $staff->currentRank?->name }}</td>
                </tr>
                <tr class="flex justify-between">

                    <td class="md:w-2/5">လစာနှုန်း</td>
                    <td class="md:w-5">-</td>
                    <td class="md:w-3/5">{{ $staff->payscale->name }}</td>
                </tr>
            </table>
            <table class="md:w-full mt-5 ">
                @php
                    $months = [
                        '04' => '4', //April
                        '05' => '5', //May
                        '06' => '6', //June
                        '07' => '7', //July
                        '08' => '8', //August
                        '09' => '9', //September
                        '10' => '10', //October
                        '11' => '11', //November
                        '12' => '12', //December
                        '01' => '1', //January
                        '02' => '2', //February
                        '03' => '3', //March
                    ];
                    $baseYear = now()->year;
                    if ($selectedFinancialYear) {
                        $baseYear = (int) substr($selectedFinancialYear, 0, 4);
                    }
                @endphp
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black text-center p-2">စဥ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">လအမည်</th>
                        <th rowspan="2" class="border border-black text-center p-2">လက်ရှိလစာနှုန်း</th>
                        <th rowspan="2" class="border border-black text-center p-2">ထောက်ပံ့ကြေး</th>
                        <th rowspan="2" class="border border-black text-center p-2">အသက်အာမခံ<br>ဖြတ်တောက်ငွေ</th>
                        <th colspan="2" class="border border-black text-center p-2">ခွင့်</th>
                        <th rowspan="2" class="border border-black text-center p-2">ဝင်‌ငွေခွန်<br>ဖြတ်တောက်ငွေ</th>
                        <th rowspan="2" class="border border-black text-center p-2">၂လစာချေးငွေ</th>
                        <th rowspan="2" class="border border-black text-center p-2">အသားတင် လစာ</th>
                        <th rowspan="2" class="border border-black text-center p-2">မှတ်ချက်</th>
                    </tr>
                    <tr>
                        <th class="border border-black text-center p-2">လုပ်သက်ခွင့်</th>
                        <th class="border border-black text-center p-2">လစာမဲ့ခွင့်</th>
                    </tr>
                </thead>
                <tbody>


                    @php
                        $months = [
                            '04' => '4', // April
                            '05' => '5', // May
                            '06' => '6', // June
                            '07' => '7', // July
                            '08' => '8', // August
                            '09' => '9', // September
                            '10' => '10', // October
                            '11' => '11', // November
                            '12' => '12', // December
                            '01' => '1', // January
                            '02' => '2', // February
                            '03' => '3', // March
                        ];

                        $baseYear = now()->year;
                        if ($selectedFinancialYear) {
                            $baseYear = (int) substr($selectedFinancialYear, 0, 4);
                        }
                    @endphp

                    @php
                        $count = 1;
                    @endphp


                    @foreach ($months as $num => $monthName)
                        @php
                            $displayYear = $num >= '04' ? $baseYear : $baseYear + 1;
                            $key = $displayYear . '-' . $num;
                            $salary = $salariesByMonth[$key] ?? null;
                        @endphp

                        <tr>
                            <td class="border border-black text-center p-2">{{ en2mm($count++) }}</td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm($monthName) }} / {{ en2mm($displayYear) }}
                            </td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm($salary->current_salary ?? 0) }}
                            </td>
                            <td class="border border-black text-center p-2">
                            </td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm($salary->deduction_insurance ?? 0) }}
                            </td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm($salary->seniority_deduction ?? 0) }}
                            </td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm($salary->unleave_deduction ?? 0) }}
                            </td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm($salary->deduction_tax ?? 0) }}
                            </td>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">
                                {{ en2mm(($salary->current_salary ?? 0) + ($salary->addition ?? 0) - ($salary->deduction_insurance ?? 0) - ($salary->seniority_deduction ?? 0) - ($salary->unleave_deduction ?? 0) - ($salary->deduction_tax ?? 0)) }}
                            </td>
                            <td class="border border-black text-center p-2"></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">
                            စုစုပေါင်း
                        </td>

                        <td class="border border-black text-center p-2">

                        </td>
                        <td class="border border-black text-center p-2">

                        </td>
                        <td class="border border-black text-center p-2">

                        </td>
                        <td class="border border-black text-center p-2">

                        </td>
                        <td class="border border-black text-center p-2">

                        </td>
                        <td class="border border-black text-center p-2">

                        </td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                    </tr>


                </tbody>
            </table>

        </div>
    </div>
</div>

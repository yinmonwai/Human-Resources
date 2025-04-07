<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button> <br><br>
            <h1 class="font-bold text-center text-sm mb-2">
                ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ်</h1>
            <h2 class="font-bold text-center text-sm mb-2">ရန်ကုန်ရုံးချုပ်ရှိဝန်ထမ်းများ၏ {{ $monthName }} လစာရင်း
            </h2>
            <br><br>
            <div class="w-48">
                <input type="month" wire:model.live='selectedMonth'
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div><br>
            <table class="md:w-full">
                <thead>
                    <tr>
                        <th class="border border-black text-center p-2">စဥ်</th>
                        <th class="border border-black text-left p-1">အမည်</th>
                        <th class="border border-black text-left p-1">ရာထူး</th>
                        <th class="border border-black text-left p-1">မှုရင်းလစာ</th>
                        <th class="border border-black text-left p-1">နှစ်တိုး</th>
                        <th class="border border-black text-left p-1">လစာပေးငွေ </th>
                        <th class="border border-black text-left p-1">ခွင့်လစာ<br>ဖြတ်တောက်ငွေ</th>
                        <th class="border border-black text-left p-1">လစာပေး‌ငွေ</th>
                        <th class="border border-black text-left p-1">ဝင်ငွေခွန်</th>
                        <th class="border border-black text-left p-1">အသက်<br>
                            အာမခံကြေး</th>
                        <th class="border border-black text-left p-1">၂လစာချေးငွေ<br>ဖြတ်တောက်ခြင်း</th>
                        <th class="border border-black text-left p-1">လစာပေးငွေ </th>
                        <th class="border border-black text-left p-1">အပိုထောက်ပံ့ငွေ</th>
                        <th class="border border-black text-left p-1">လစာ+ထောက်ပံ့ငွေ</th>
                        <th class="border border-black text-left p-1">လက်မှတ်</th>
                        <th class="border border-black text-left p-1">မှတ်ချက် </th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td class="border border-black text-right p-1"></td>
                        <td class="border border-black text-left p-1">1</td>
                        <td class="border border-black text-left p-1">2</td>
                        <td class="border border-black text-left p-1">3</td>
                        <td class="border border-black text-left p-1">4</td>
                        <td class="border border-black text-left p-1">5</td>
                        <td class="border border-black text-left p-1">6</td>
                        <td class="border border-black text-left p-1">7
                        </td>
                        <td class="border border-black text-left p-1">8
                        </td>
                        <td class="border border-black text-left p-1">9
                        </td>
                        <td class="border border-black text-left p-1">10
                        </td>
                        <td class="border border-black text-left p-1">11
                        </td>
                        <td class="border border-black text-right p-1">12</td>
                        <td class="border border-black text-left p-1">13</td>
                        <td class="border border-black text-left p-1">14</td>
                        <td class="border border-black text-left p-1">15</td>
                    </tr>
                    <tr>
                        <td class="border border-black text-right p-1"></td>
                        <td class="border border-black text-left p-1"></td>
                        <td class="border border-black text-left p-1"></td>
                        <td class="border border-black text-left p-1"></td>
                        <td class="border border-black text-left p-1"></td>
                        <td class="border border-black text-left p-1">(3+4)</td>
                        <td class="border border-black text-left p-1"></td>
                        <td class="border border-black text-left p-1">(5-6)
                        </td>
                        <td class="border border-black text-left p-1">
                        </td>
                        <td class="border border-black text-left p-1">
                        </td>
                        <td class="border border-black text-left p-1">
                        </td>
                        <td class="border border-black text-left p-1">(7-8-9-10)
                        </td>
                        <td class="border border-black text-right p-1"></td>
                        <td class="border border-black text-left p-1">(11+12)</td>
                        <td class="border border-black text-left p-1"></td>
                        <td class="border border-black text-left p-1"></td>
                    </tr>
                  @if($monthName)
                    @php
                        $totalMinSalary1 = 0;
                        $totalIncrement1 = 0;
                        $totalBaseSalary1 = 0;
                        $totalDeduction1 = 0;
                        $totalActualSalary1 = 0;
                        $totalDeductionTax1 = 0;
                        $totalDeductionInsurance1 = 0;
                        $totalFirstSalary1 = 0;
                        $totalAddition1 = 0;
                        $totalRealSalary1 = 0;
                    @endphp

                    @foreach ($first_salaries as $salary)
                        @php
                            $baseSalary1 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary1 = $baseSalary1 - $salary->deduction;
                            $totalSalary1 = $actualSalary1 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary1 = $totalSalary1 + $salary->addition;
                            $totalMinSalary1 += $salary->staff->payscale->min_salary;
                            $totalIncrement1 += $salary->staff->payscale->increment;
                            $totalBaseSalary1 += $baseSalary1;
                            $totalDeduction1 += $salary->deduction;
                            $totalActualSalary1 += $actualSalary1;
                            $totalDeductionTax1 += $salary->deduction_tax;
                            $totalDeductionInsurance1 += $salary->deduction_insurance;
                            $totalFirstSalary1 += $totalSalary1;
                            $totalAddition1 += $salary->addition;
                            $totalRealSalary1 += $totalFinalSalary1;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary1) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary1) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary1) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary1) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalfirstStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance1) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition1) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary1) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>
                    @php
                        $totalMinSalary2 = 0;
                        $totalIncrement2 = 0;
                        $totalBaseSalary2 = 0;
                        $totalDeduction2 = 0;
                        $totalActualSalary2 = 0;
                        $totalDeductionTax2 = 0;
                        $totalDeductionInsurance2 = 0;
                        $totalFirstSalary2 = 0;
                        $totalAddition2 = 0;
                        $totalRealSalary2 = 0;
                    @endphp

                    @foreach ($second_salaries as $salary)
                        @php
                            $baseSalary2 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary2 = $baseSalary2 - $salary->deduction;
                            $totalSalary2 = $actualSalary2 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary2 = $totalSalary2 + $salary->addition;

                            $totalMinSalary2 += $salary->staff->payscale->min_salary;
                            $totalIncrement2 += $salary->staff->payscale->increment;
                            $totalBaseSalary2 += $baseSalary2;
                            $totalDeduction2 += $salary->deduction;
                            $totalActualSalary2 += $actualSalary2;
                            $totalDeductionTax2 += $salary->deduction_tax;
                            $totalDeductionInsurance2 += $salary->deduction_insurance;
                            $totalFirstSalary2 += $totalSalary2;
                            $totalAddition2 += $salary->addition;
                            $totalRealSalary2 += $totalFinalSalary2;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary2) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary2) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary2) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary2) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalsecondStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance2) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition2) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary2) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>


                    @php
                        $totalMinSalary3 = 0;
                        $totalIncrement3 = 0;
                        $totalBaseSalary3 = 0;
                        $totalDeduction3 = 0;
                        $totalActualSalary3 = 0;
                        $totalDeductionTax3 = 0;
                        $totalDeductionInsurance3 = 0;
                        $totalFirstSalary3 = 0;
                        $totalAddition3 = 0;
                        $totalRealSalary3 = 0;
                    @endphp

                    @foreach ($third_salaries as $salary)
                        @php
                            $baseSalary3 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary3 = $baseSalary3 - $salary->deduction;
                            $totalSalary3 = $actualSalary3 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary3 = $totalSalary3 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary3 += $salary->staff->payscale->min_salary;
                            $totalIncrement3 += $salary->staff->payscale->increment;
                            $totalBaseSalary3 += $baseSalary3;
                            $totalDeduction3 += $salary->deduction;
                            $totalActualSalary3 += $actualSalary3;
                            $totalDeductionTax3 += $salary->deduction_tax;
                            $totalDeductionInsurance3 += $salary->deduction_insurance;
                            $totalFirstSalary3 += $totalSalary3;
                            $totalAddition3 += $salary->addition;
                            $totalRealSalary3 += $totalFinalSalary3;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary3) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary3) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary3) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary3) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalthirdStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance3) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition3) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary3) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>


                    @php
                        $totalMinSalary4 = 0;
                        $totalIncrement4 = 0;
                        $totalBaseSalary4 = 0;
                        $totalDeduction4 = 0;
                        $totalActualSalary4 = 0;
                        $totalDeductionTax4 = 0;
                        $totalDeductionInsurance4 = 0;
                        $totalFirstSalary4 = 0;
                        $totalAddition4 = 0;
                        $totalRealSalary4 = 0;
                    @endphp

                    @foreach ($fourth_salaries as $salary)
                        @php
                            $baseSalary4 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary4 = $baseSalary4 - $salary->deduction;
                            $totalSalary4 = $actualSalary4 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary4 = $totalSalary4 + $salary->addition;
                            $totalMinSalary4 += $salary->staff->payscale->min_salary;
                            $totalIncrement4 += $salary->staff->payscale->increment;
                            $totalBaseSalary4 += $baseSalary4;
                            $totalDeduction4 += $salary->deduction;
                            $totalActualSalary4 += $actualSalary4;
                            $totalDeductionTax4 += $salary->deduction_tax;
                            $totalDeductionInsurance4 += $salary->deduction_insurance;
                            $totalFirstSalary4 += $totalSalary4;
                            $totalAddition4 += $salary->addition;
                            $totalRealSalary4 += $totalFinalSalary4;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary4) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary4) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary4) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary4) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalfourthStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance4) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition4) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary4) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>
                    @php
                        $totalMinSalary5 = 0;
                        $totalIncrement5 = 0;
                        $totalBaseSalary5 = 0;
                        $totalDeduction5 = 0;
                        $totalActualSalary5 = 0;
                        $totalDeductionTax5 = 0;
                        $totalDeductionInsurance5 = 0;
                        $totalFirstSalary5 = 0;
                        $totalAddition5 = 0;
                        $totalRealSalary5 = 0;
                    @endphp

                    @php
                        $totalMinSalary5 = 0;
                        $totalIncrement5 = 0;
                        $totalBaseSalary5 = 0;
                        $totalDeduction5 = 0;
                        $totalActualSalary5 = 0;
                        $totalDeductionTax5 = 0;
                        $totalDeductionInsurance5 = 0;
                        $totalFirstSalary5 = 0;
                        $totalAddition5 = 0;
                        $totalRealSalary5 = 0;
                        
                    @endphp

                    @foreach ($five_salaries as $salary)
                        @php
                            $baseSalary5 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary5 = $baseSalary5 - $salary->deduction;
                            $totalSalary5 = $actualSalary5 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary5 = $totalSalary5 + $salary->addition;
                            $totalMinSalary5 += $salary->staff->payscale->min_salary;
                            $totalIncrement5 += $salary->staff->payscale->increment;
                            $totalBaseSalary5 += $baseSalary5;
                            $totalDeduction5 += $salary->deduction;
                            $totalActualSalary5 += $actualSalary5;
                            $totalDeductionTax5 += $salary->deduction_tax;
                            $totalDeductionInsurance5 += $salary->deduction_insurance;
                            $totalFirstSalary5 += $totalSalary5;
                            $totalAddition5 += $salary->addition;
                            $totalRealSalary5 += $totalFinalSalary5;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary5) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary5) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary5) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary5) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalfiveStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance5) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition5) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary5) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>
                    @php

                        $totalMinSalary6 = 0;
                        $totalIncrement6 = 0;
                        $totalBaseSalary6 = 0;
                        $totalDeduction6 = 0;
                        $totalActualSalary6 = 0;
                        $totalDeductionTax6 = 0;
                        $totalDeductionInsurance6 = 0;
                        $totalFirstSalary6 = 0;
                        $totalAddition6 = 0;
                        $totalRealSalary6 = 0;
                       
                    @endphp

                    @foreach ($six_salaries as $salary)
                        @php
                            $baseSalary6 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary6 = $baseSalary6 - $salary->deduction;
                            $totalSalary6 = $actualSalary6 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary6 = $totalSalary6 + $salary->addition;
                            $totalMinSalary6 += $salary->staff->payscale->min_salary;
                            $totalIncrement6 += $salary->staff->payscale->increment;
                            $totalBaseSalary6 += $baseSalary6;
                            $totalDeduction6 += $salary->deduction;
                            $totalActualSalary6 += $actualSalary6;
                            $totalDeductionTax6 += $salary->deduction_tax;
                            $totalDeductionInsurance6 += $salary->deduction_insurance;
                            $totalFirstSalary6 += $totalSalary6;
                            $totalAddition6 += $salary->addition;
                            $totalRealSalary6 += $totalFinalSalary6;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary6) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary6) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary6) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary6) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalsixStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance6) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition6) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary6) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>


                    @php
                        $totalMinSalaryEmployee = 0;
                        $totalIncrementEmployee = 0;
                        $totalBaseSalaryEmployee = 0;
                        $totalDeductionEmployee = 0;
                        $totalActualSalaryEmployee = 0;
                        $totalDeductionTaxEmployee = 0;
                        $totalDeductionInsuranceEmployee = 0;
                        $totalFirstSalaryEmployee = 0;
                        $totalAdditionEmployee = 0;
                        $totalRealSalaryEmployee = 0;
                        $totalEmployeeStaff =0;
                    @endphp

                    @php
                        $totalMinSalaryEmployee +=
                            $totalMinSalary1 +
                            $totalMinSalary2 +
                            $totalMinSalary3 +
                            $totalMinSalary4 +
                            $totalMinSalary5 +
                            $totalMinSalary6;
                        $totalIncrementEmployee +=
                            $totalIncrement1 +
                            $totalIncrement2 +
                            $totalIncrement3 +
                            $totalIncrement4 +
                            $totalIncrement5 +
                            $totalIncrement6;
                        $totalBaseSalaryEmployee +=
                            $totalBaseSalary1 +
                            $totalBaseSalary2 +
                            $totalBaseSalary3 +
                            $totalBaseSalary4 +
                            $totalBaseSalary5 +
                            $totalBaseSalary6;
                        $totalDeductionEmployee +=
                            $totalDeduction1 +
                            $totalDeduction2 +
                            $totalDeduction3 +
                            $totalDeduction4 +
                            $totalDeduction5 +
                            $totalDeduction6;
                        $totalActualSalaryEmployee +=
                            $totalActualSalary1 +
                            $totalActualSalary2 +
                            $totalActualSalary3 +
                            $totalActualSalary4 +
                            $totalActualSalary5 +
                            $totalActualSalary6;
                        $totalDeductionTaxEmployee +=
                            $totalDeductionTax1 +
                            $totalDeductionTax2 +
                            $totalDeductionTax3 +
                            $totalDeductionTax4 +
                            $totalDeductionTax5 +
                            $totalDeductionTax6;
                        $totalDeductionInsuranceEmployee +=
                            $totalDeductionInsurance1 +
                            $totalDeductionInsurance2 +
                            $totalDeductionInsurance3 +
                            $totalDeductionInsurance4 +
                            $totalDeductionInsurance5 +
                            $totalDeductionInsurance6;
                        $totalFirstSalaryEmployee +=
                            $totalFirstSalary1 +
                            $totalFirstSalary2 +
                            $totalFirstSalary3 +
                            $totalFirstSalary4 +
                            $totalFirstSalary5 +
                            $totalFirstSalary6;
                        $totalAdditionEmployee +=
                            $totalAddition1 +
                            $totalAddition2 +
                            $totalAddition3 +
                            $totalAddition4 +
                            $totalAddition5 +
                            $totalAddition6;
                        $totalRealSalaryEmployee +=
                            $totalRealSalary1 +
                            $totalRealSalary2 +
                            $totalRealSalary3 +
                            $totalRealSalary4 +
                            $totalRealSalary5 +
                            $totalRealSalary6;
                        $totalEmployeeStaff +=
                            $totalfirstStaff +
                            $totalsecondStaff +
                            $totalthirdStaff +
                            $totalfourthStaff +
                            $totalfiveStaff +
                            $totalsixStaff;
                    @endphp


                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">အရာထမ်းစုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalEmployeeStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalaryEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrementEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalaryEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalaryEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTaxEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsuranceEmployee) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalaryEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAdditionEmployee) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalaryEmployee) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary7 = 0;
                        $totalIncrement7 = 0;
                        $totalBaseSalary7 = 0;
                        $totalDeduction7 = 0;
                        $totalActualSalary7 = 0;
                        $totalDeductionTax7 = 0;
                        $totalDeductionInsurance7 = 0;
                        $totalFirstSalary7 = 0;
                        $totalAddition7 = 0;
                        $totalRealSalary7 = 0;
                       
                    @endphp

                    @foreach ($seven_salaries as $salary)
                        @php
                            $baseSalary7 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary7 = $baseSalary7 - $salary->deduction;
                            $totalSalary7 = $actualSalary7 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary7 = $totalSalary7 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary7 += $salary->staff->payscale->min_salary;
                            $totalIncrement7 += $salary->staff->payscale->increment;
                            $totalBaseSalary7 += $baseSalary7;
                            $totalDeduction7 += $salary->deduction;
                            $totalActualSalary7 += $actualSalary7;
                            $totalDeductionTax7 += $salary->deduction_tax;
                            $totalDeductionInsurance7 += $salary->deduction_insurance;
                            $totalFirstSalary7 += $totalSalary7;
                            $totalAddition7 += $salary->addition;
                            $totalRealSalary7 += $totalFinalSalary7;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary7) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary7) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary7) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary7) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalsevenStaff) }}</td>
                        
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance7) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition7) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary7) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary8 = 0;
                        $totalIncrement8 = 0;
                        $totalBaseSalary8 = 0;
                        $totalDeduction8 = 0;
                        $totalActualSalary8 = 0;
                        $totalDeductionTax8 = 0;
                        $totalDeductionInsurance8 = 0;
                        $totalFirstSalary8 = 0;
                        $totalAddition8 = 0;
                        $totalRealSalary8 = 0;
                        
                    @endphp

                    @foreach ($eight_salaries as $salary)
                        @php
                            $baseSalary8 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary8 = $baseSalary8 - $salary->deduction;
                            $totalSalary8 = $actualSalary8 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary8 = $totalSalary8 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary8 += $salary->staff->payscale->min_salary;
                            $totalIncrement8 += $salary->staff->payscale->increment;
                            $totalBaseSalary8 += $baseSalary8;
                            $totalDeduction8 += $salary->deduction;
                            $totalActualSalary8 += $actualSalary8;
                            $totalDeductionTax8 += $salary->deduction_tax;
                            $totalDeductionInsurance8 += $salary->deduction_insurance;
                            $totalFirstSalary8 += $totalSalary8;
                            $totalAddition8 += $salary->addition;
                            $totalRealSalary8 += $totalFinalSalary8;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary8) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary8) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary8) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary8) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaleightStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance8) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition8) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary8) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary9 = 0;
                        $totalIncrement9 = 0;
                        $totalBaseSalary9 = 0;
                        $totalDeduction9 = 0;
                        $totalActualSalary9 = 0;
                        $totalDeductionTax9 = 0;
                        $totalDeductionInsurance9 = 0;
                        $totalFirstSalary9 = 0;
                        $totalAddition9 = 0;
                        $totalRealSalary9 = 0;
                       
                    @endphp

                    @foreach ($nine_salaries as $salary)
                        @php
                            $baseSalary9 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary9 = $baseSalary9 - $salary->deduction;
                            $totalSalary9 = $actualSalary9 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary9 = $totalSalary9 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary9 += $salary->staff->payscale->min_salary;
                            $totalIncrement9 += $salary->staff->payscale->increment;
                            $totalBaseSalary9 += $baseSalary9;
                            $totalDeduction9 += $salary->deduction;
                            $totalActualSalary9 += $actualSalary9;
                            $totalDeductionTax9 += $salary->deduction_tax;
                            $totalDeductionInsurance9 += $salary->deduction_insurance;
                            $totalFirstSalary9 += $totalSalary9;
                            $totalAddition9 += $salary->addition;
                            $totalRealSalary9 += $totalFinalSalary9;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary9) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary9) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary9) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary9) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalnineStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance9) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition9) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary9) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary10 = 0;
                        $totalIncrement10 = 0;
                        $totalBaseSalary10 = 0;
                        $totalDeduction10 = 0;
                        $totalActualSalary10 = 0;
                        $totalDeductionTax10 = 0;
                        $totalDeductionInsurance10 = 0;
                        $totalFirstSalary10 = 0;
                        $totalAddition10 = 0;
                        $totalRealSalary10 = 0;
                        
                    @endphp

                    @foreach ($ten_salaries as $salary)
                        @php
                            $baseSalary10 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary10 = $baseSalary10 - $salary->deduction;
                            $totalSalary10 = $actualSalary10 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary10 = $totalSalary10 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary10 += $salary->staff->payscale->min_salary;
                            $totalIncrement10 += $salary->staff->payscale->increment;
                            $totalBaseSalary10 += $baseSalary10;
                            $totalDeduction10 += $salary->deduction;
                            $totalActualSalary10 += $actualSalary10;
                            $totalDeductionTax10 += $salary->deduction_tax;
                            $totalDeductionInsurance10 += $salary->deduction_insurance;
                            $totalFirstSalary10 += $totalSalary10;
                            $totalAddition10 += $salary->addition;
                            $totalRealSalary10 += $totalFinalSalary10;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary10) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary10) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary10) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary10) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaltenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance10) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition10) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary10) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary11 = 0;
                        $totalIncrement11 = 0;
                        $totalBaseSalary11 = 0;
                        $totalDeduction11 = 0;
                        $totalActualSalary11 = 0;
                        $totalDeductionTax11 = 0;
                        $totalDeductionInsurance11 = 0;
                        $totalFirstSalary11 = 0;
                        $totalAddition11 = 0;
                        $totalRealSalary11 = 0;
                       
                    @endphp

                    @foreach ($eleven_salaries as $salary)
                        @php
                            $baseSalary11 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary11 = $baseSalary11 - $salary->deduction;
                            $totalSalary11 = $actualSalary11 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary11 = $totalSalary11 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary11 += $salary->staff->payscale->min_salary;
                            $totalIncrement11 += $salary->staff->payscale->increment;
                            $totalBaseSalary11 += $baseSalary11;
                            $totalDeduction11 += $salary->deduction;
                            $totalActualSalary11 += $actualSalary11;
                            $totalDeductionTax11 += $salary->deduction_tax;
                            $totalDeductionInsurance11 += $salary->deduction_insurance;
                            $totalFirstSalary11 += $totalSalary11;
                            $totalAddition11 += $salary->addition;
                            $totalRealSalary11 += $totalFinalSalary11;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary11) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary11) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary11) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary11) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalelevenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance11) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition11) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary11) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary12 = 0;
                        $totalIncrement12 = 0;
                        $totalBaseSalary12 = 0;
                        $totalDeduction12 = 0;
                        $totalActualSalary12 = 0;
                        $totalDeductionTax12 = 0;
                        $totalDeductionInsurance12 = 0;
                        $totalFirstSalary12 = 0;
                        $totalAddition12 = 0;
                        $totalRealSalary12 = 0;
                    @endphp

                    @foreach ($twelve_salaries as $salary)
                        @php
                            $baseSalary12 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary12 = $baseSalary12 - $salary->deduction;
                            $totalSalary12 = $actualSalary12 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary12 = $totalSalary12 + $salary->addition;

                            // Summing up values for totals
                            $totalMinSalary12 += $salary->staff->payscale->min_salary;
                            $totalIncrement12 += $salary->staff->payscale->increment;
                            $totalBaseSalary12 += $baseSalary12;
                            $totalDeduction12 += $salary->deduction;
                            $totalActualSalary12 += $actualSalary12;
                            $totalDeductionTax12 += $salary->deduction_tax;
                            $totalDeductionInsurance12 += $salary->deduction_insurance;
                            $totalFirstSalary12 += $totalSalary12;
                            $totalAddition12 += $salary->addition;
                            $totalRealSalary12 += $totalFinalSalary12;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary12) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary12) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary12) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary12) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaltwelveStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance12) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition12) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary12) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary13 = 0;
                        $totalIncrement13 = 0;
                        $totalBaseSalary13 = 0;
                        $totalDeduction13 = 0;
                        $totalActualSalary13 = 0;
                        $totalDeductionTax13 = 0;
                        $totalDeductionInsurance13 = 0;
                        $totalFirstSalary13 = 0;
                        $totalAddition13 = 0;
                        $totalRealSalary13 = 0;
                    @endphp

                    @foreach ($thirteen_salaries as $salary)
                        @php
                            $baseSalary13 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary13 = $baseSalary13 - $salary->deduction;
                            $totalSalary13 = $actualSalary13 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary13 = $totalSalary13 + $salary->addition;
                            $totalMinSalary13 += $salary->staff->payscale->min_salary;
                            $totalIncrement13 += $salary->staff->payscale->increment;
                            $totalBaseSalary13 += $baseSalary13;
                            $totalDeduction13 += $salary->deduction;
                            $totalActualSalary13 += $actualSalary13;
                            $totalDeductionTax13 += $salary->deduction_tax;
                            $totalDeductionInsurance13 += $salary->deduction_insurance;
                            $totalFirstSalary13 += $totalSalary13;
                            $totalAddition13 += $salary->addition;
                            $totalRealSalary13 += $totalFinalSalary13;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary13) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary13) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary13) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary13) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalthirteenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance13) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition13) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary13) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary14 = 0;
                        $totalIncrement14 = 0;
                        $totalBaseSalary14 = 0;
                        $totalDeduction14 = 0;
                        $totalActualSalary14 = 0;
                        $totalDeductionTax14 = 0;
                        $totalDeductionInsurance14 = 0;
                        $totalFirstSalary14 = 0;
                        $totalAddition14 = 0;
                        $totalRealSalary14 = 0;
                    @endphp

                    @foreach ($fourthteen_salaries as $salary)
                        @php
                            $baseSalary14 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary14 = $baseSalary14 - $salary->deduction;
                            $totalSalary14 = $actualSalary14 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary14 = $totalSalary14 + $salary->addition;
                            $totalMinSalary14 += $salary->staff->payscale->min_salary;
                            $totalIncrement14 += $salary->staff->payscale->increment;
                            $totalBaseSalary14 += $baseSalary14;
                            $totalDeduction14 += $salary->deduction;
                            $totalActualSalary14 += $actualSalary14;
                            $totalDeductionTax14 += $salary->deduction_tax;
                            $totalDeductionInsurance14 += $salary->deduction_insurance;
                            $totalFirstSalary14 += $totalSalary14;
                            $totalAddition14 += $salary->addition;
                            $totalRealSalary14 += $totalFinalSalary14;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary14) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary14) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary14) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary14) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalfourthteenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance14) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition14) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary14) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary15 = 0;
                        $totalIncrement15 = 0;
                        $totalBaseSalary15 = 0;
                        $totalDeduction15 = 0;
                        $totalActualSalary15 = 0;
                        $totalDeductionTax15 = 0;
                        $totalDeductionInsurance15 = 0;
                        $totalFirstSalary15 = 0;
                        $totalAddition15 = 0;
                        $totalRealSalary15 = 0;
                    @endphp

                    @foreach ($fifthteen_salaries as $salary)
                        @php
                            $baseSalary15 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary15 = $baseSalary15 - $salary->deduction;
                            $totalSalary15 = $actualSalary15 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary15 = $totalSalary15 + $salary->addition;
                            $totalMinSalary15 += $salary->staff->payscale->min_salary;
                            $totalIncrement15 += $salary->staff->payscale->increment;
                            $totalBaseSalary15 += $baseSalary15;
                            $totalDeduction15 += $salary->deduction;
                            $totalActualSalary15 += $actualSalary15;
                            $totalDeductionTax15 += $salary->deduction_tax;
                            $totalDeductionInsurance15 += $salary->deduction_insurance;
                            $totalFirstSalary15 += $totalSalary15;
                            $totalAddition15 += $salary->addition;
                            $totalRealSalary15 += $totalFinalSalary15;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary15) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary15) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary15) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary15) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalfifthteenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance15) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition15) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary15) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>


                    @php

                        $totalMinSalary16 = 0;
                        $totalIncrement16 = 0;
                        $totalBaseSalary16 = 0;
                        $totalDeduction16 = 0;
                        $totalActualSalary16 = 0;
                        $totalDeductionTax16 = 0;
                        $totalDeductionInsurance16 = 0;
                        $totalFirstSalary16 = 0;
                        $totalAddition16 = 0;
                        $totalRealSalary16 = 0;
                    @endphp

                    @foreach ($sixteen_salaries as $salary)
                        @php
                            $baseSalary16 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary16 = $baseSalary16 - $salary->deduction;
                            $totalSalary16 = $actualSalary16 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary16 = $totalSalary16 + $salary->addition;
                            $totalMinSalary16 += $salary->staff->payscale->min_salary;
                            $totalIncrement16 += $salary->staff->payscale->increment;
                            $totalBaseSalary16 += $baseSalary16;
                            $totalDeduction16 += $salary->deduction;
                            $totalActualSalary16 += $actualSalary16;
                            $totalDeductionTax16 += $salary->deduction_tax;
                            $totalDeductionInsurance16 += $salary->deduction_insurance;
                            $totalFirstSalary16 += $totalSalary16;
                            $totalAddition16 += $salary->addition;
                            $totalRealSalary16 += $totalFinalSalary16;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary16) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary16) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary16) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary16) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalsixteenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance16) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition16) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary16) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary17 = 0;
                        $totalIncrement17 = 0;
                        $totalBaseSalary17 = 0;
                        $totalDeduction17 = 0;
                        $totalActualSalary17 = 0;
                        $totalDeductionTax17 = 0;
                        $totalDeductionInsurance17 = 0;
                        $totalFirstSalary17 = 0;
                        $totalAddition17 = 0;
                        $totalRealSalary17 = 0;
                    @endphp

                    @foreach ($seventeen_salaries as $salary)
                        @php
                            $baseSalary17 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary17 = $baseSalary17 - $salary->deduction;
                            $totalSalary17 = $actualSalary17 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary17 = $totalSalary17 + $salary->addition;
                            $totalMinSalary17 += $salary->staff->payscale->min_salary;
                            $totalIncrement17 += $salary->staff->payscale->increment;
                            $totalBaseSalary17 += $baseSalary17;
                            $totalDeduction17 += $salary->deduction;
                            $totalActualSalary17 += $actualSalary17;
                            $totalDeductionTax17 += $salary->deduction_tax;
                            $totalDeductionInsurance17 += $salary->deduction_insurance;
                            $totalFirstSalary17 += $totalSalary17;
                            $totalAddition17 += $salary->addition;
                            $totalRealSalary17 += $totalFinalSalary17;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary17) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary17) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary17) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary17) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalseventeenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance17) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition17) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary17) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary18 = 0;
                        $totalIncrement18 = 0;
                        $totalBaseSalary18 = 0;
                        $totalDeduction18 = 0;
                        $totalActualSalary18 = 0;
                        $totalDeductionTax18 = 0;
                        $totalDeductionInsurance18 = 0;
                        $totalFirstSalary18 = 0;
                        $totalAddition18 = 0;
                        $totalRealSalary18 = 0;
                       
                    @endphp

                    @foreach ($eighteen_salaries as $salary)
                        @php
                            $baseSalary18 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary18 = $baseSalary18 - $salary->deduction;
                            $totalSalary18 = $actualSalary18 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary18 = $totalSalary18 + $salary->addition;
                            $totalMinSalary18 += $salary->staff->payscale->min_salary;
                            $totalIncrement18 += $salary->staff->payscale->increment;
                            $totalBaseSalary18 += $baseSalary18;
                            $totalDeduction18 += $salary->deduction;
                            $totalActualSalary18 += $actualSalary18;
                            $totalDeductionTax18 += $salary->deduction_tax;
                            $totalDeductionInsurance18 += $salary->deduction_insurance;
                            $totalFirstSalary18 += $totalSalary18;
                            $totalAddition18 += $salary->addition;
                            $totalRealSalary18 += $totalFinalSalary18;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary18) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary18) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary18) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary18) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaleighteenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance18) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition18) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary18) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary19 = 0;
                        $totalIncrement19 = 0;
                        $totalBaseSalary19 = 0;
                        $totalDeduction19 = 0;
                        $totalActualSalary19 = 0;
                        $totalDeductionTax19 = 0;
                        $totalDeductionInsurance19 = 0;
                        $totalFirstSalary19 = 0;
                        $totalAddition19 = 0;
                        $totalRealSalary19 = 0;
                        
                    @endphp

                    @foreach ($nineteen_salaries as $salary)
                        @php
                            $baseSalary19 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary19 = $baseSalary19 - $salary->deduction;
                            $totalSalary19 = $actualSalary19 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary19 = $totalSalary19 + $salary->addition;
                            $totalMinSalary19 += $salary->staff->payscale->min_salary;
                            $totalIncrement19 += $salary->staff->payscale->increment;
                            $totalBaseSalary19 += $baseSalary19;
                            $totalDeduction19 += $salary->deduction;
                            $totalActualSalary19 += $actualSalary19;
                            $totalDeductionTax19 += $salary->deduction_tax;
                            $totalDeductionInsurance19 += $salary->deduction_insurance;
                            $totalFirstSalary19 += $totalSalary19;
                            $totalAddition19 += $salary->addition;
                            $totalRealSalary19 += $totalFinalSalary19;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary19) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary19) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary19) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary19) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalnineteenStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance19) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition19) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary19) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary20 = 0;
                        $totalIncrement20 = 0;
                        $totalBaseSalary20 = 0;
                        $totalDeduction20 = 0;
                        $totalActualSalary20 = 0;
                        $totalDeductionTax20 = 0;
                        $totalDeductionInsurance20 = 0;
                        $totalFirstSalary20 = 0;
                        $totalAddition20 = 0;
                        $totalRealSalary20 = 0;
                    @endphp

                    @foreach ($twenty_salaries as $salary)
                        @php
                            $baseSalary20 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary20 = $baseSalary20 - $salary->deduction;
                            $totalSalary20 = $actualSalary20 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary20 = $totalSalary20 + $salary->addition;
                            $totalMinSalary20 += $salary->staff->payscale->min_salary;
                            $totalIncrement20 += $salary->staff->payscale->increment;
                            $totalBaseSalary20 += $baseSalary20;
                            $totalDeduction20 += $salary->deduction;
                            $totalActualSalary20 += $actualSalary20;
                            $totalDeductionTax20 += $salary->deduction_tax;
                            $totalDeductionInsurance20 += $salary->deduction_insurance;
                            $totalFirstSalary20 += $totalSalary20;
                            $totalAddition20 += $salary->addition;
                            $totalRealSalary20 += $totalFinalSalary20;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary20) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary20) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary20) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary20) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaltwentyStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance20) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition20) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary20) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary21 = 0;
                        $totalIncrement21 = 0;
                        $totalBaseSalary21 = 0;
                        $totalDeduction21 = 0;
                        $totalActualSalary21 = 0;
                        $totalDeductionTax21 = 0;
                        $totalDeductionInsurance21 = 0;
                        $totalFirstSalary21 = 0;
                        $totalAddition21 = 0;
                        $totalRealSalary21 = 0;
                    @endphp

                    @foreach ($twentyone_salaries as $salary)
                        @php
                            $baseSalary21 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary21 = $baseSalary21 - $salary->deduction;
                            $totalSalary21 = $actualSalary21 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary21 = $totalSalary21 + $salary->addition;
                            $totalMinSalary21 += $salary->staff->payscale->min_salary;
                            $totalIncrement21 += $salary->staff->payscale->increment;
                            $totalBaseSalary21 += $baseSalary21;
                            $totalDeduction21 += $salary->deduction;
                            $totalActualSalary21 += $actualSalary21;
                            $totalDeductionTax21 += $salary->deduction_tax;
                            $totalDeductionInsurance21 += $salary->deduction_insurance;
                            $totalFirstSalary21 += $totalSalary21;
                            $totalAddition21 += $salary->addition;
                            $totalRealSalary21 += $totalFinalSalary21;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary21) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary21) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary21) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary21) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaltwentyoneStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance21) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition21) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary21) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php

                        $totalMinSalary22 = 0;
                        $totalIncrement22 = 0;
                        $totalBaseSalary22 = 0;
                        $totalDeduction22 = 0;
                        $totalActualSalary22 = 0;
                        $totalDeductionTax22 = 0;
                        $totalDeductionInsurance22 = 0;
                        $totalFirstSalary22 = 0;
                        $totalAddition22 = 0;
                        $totalRealSalary22 = 0;
                    @endphp

                    @foreach ($twentytwo_salaries as $salary)
                        @php
                            $baseSalary22 = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                            $actualSalary22 = $baseSalary22 - $salary->deduction;
                            $totalSalary22 = $actualSalary22 - $salary->deduction_tax - $salary->deduction_insurance;
                            $totalFinalSalary22 = $totalSalary22 + $salary->addition;
                            $totalMinSalary22 += $salary->staff->payscale->min_salary;
                            $totalIncrement22 += $salary->staff->payscale->increment;
                            $totalBaseSalary22 += $baseSalary22;
                            $totalDeduction22 += $salary->deduction;
                            $totalActualSalary22 += $actualSalary22;
                            $totalDeductionTax22 += $salary->deduction_tax;
                            $totalDeductionInsurance22 += $salary->deduction_insurance;
                            $totalFirstSalary22 += $totalSalary22;
                            $totalAddition22 += $salary->addition;
                            $totalRealSalary22 += $totalFinalSalary22;
                        @endphp

                        <tr>
                            <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->min_salary) }}
                            </td>
                            <td class="border border-black p-2">{{ en2mm($salary->staff->payscale->increment) }}</td>
                            <td class="border border-black p-2">{{ en2mm($baseSalary22) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                            <td class="border border-black p-2">{{ en2mm($actualSalary22) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($totalSalary22) }}</td>
                            <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                            <td class="border border-black p-2">{{ en2mm($totalFinalSalary22) }}</td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totaltwentytwoStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalary22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrement22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalary22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeduction22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalary22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTax22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsurance22) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalary22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAddition22) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalary22) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php
                        $totalMinSalaryOfficer = 0;
                        $totalIncrementOfficer = 0;
                        $totalBaseSalaryOfficer = 0;
                        $totalDeductionOfficer = 0;
                        $totalActualSalaryOfficer = 0;
                        $totalDeductionTaxOfficer = 0;
                        $totalDeductionInsuranceOfficer = 0;
                        $totalFirstSalaryOfficer = 0;
                        $totalAdditionOfficer = 0;
                        $totalRealSalaryOfficer = 0;
                        $totalOfficerStaff = 0;
                    @endphp

                    @php
                        $totalMinSalaryOfficer +=
                            $totalMinSalary7 +
                            $totalMinSalary8 +
                            $totalMinSalary9 +
                            $totalMinSalary10 +
                            $totalMinSalary11 +
                            $totalMinSalary12 +
                            $totalMinSalary13 +
                            $totalMinSalary14 +
                            $totalMinSalary15 +
                            $totalMinSalary16 +
                            $totalMinSalary17 +
                            $totalMinSalary18 +
                            $totalMinSalary19 +
                            $totalMinSalary20 +
                            $totalMinSalary21 +
                            $totalMinSalary22;
                        $totalIncrementOfficer +=
                            $totalIncrement7 +
                            $totalIncrement8 +
                            $totalIncrement9 +
                            $totalIncrement10 +
                            $totalIncrement11 +
                            $totalIncrement12 +
                            $totalIncrement13 +
                            $totalIncrement14 +
                            $totalIncrement15 +
                            $totalIncrement16 +
                            $totalIncrement17 +
                            $totalIncrement18 +
                            $totalIncrement19 +
                            $totalIncrement20 +
                            $totalIncrement21 +
                            $totalIncrement22;
                        $totalBaseSalaryOfficer +=
                            $totalBaseSalary7 +
                            $totalBaseSalary8 +
                            $totalBaseSalary9 +
                            $totalBaseSalary10 +
                            $totalBaseSalary11 +
                            $totalBaseSalary12 +
                            $totalBaseSalary13 +
                            $totalBaseSalary14 +
                            $totalBaseSalary15 +
                            $totalBaseSalary16 +
                            $totalBaseSalary17 +
                            $totalBaseSalary18 +
                            $totalBaseSalary19 +
                            $totalBaseSalary20 +
                            $totalBaseSalary21 +
                            $totalBaseSalary22;
                        $totalDeductionOfficer +=
                            $totalDeduction7 +
                            $totalDeduction8 +
                            $totalDeduction9 +
                            $totalDeduction10 +
                            $totalDeduction11 +
                            $totalDeduction12 +
                            $totalDeduction13 +
                            $totalDeduction14 +
                            $totalDeduction15 +
                            $totalDeduction16 +
                            $totalDeduction17 +
                            $totalDeduction18 +
                            $totalDeduction19 +
                            $totalDeduction20 +
                            $totalDeduction21 +
                            $totalDeduction22;
                        $totalActualSalaryOfficer +=
                            $totalActualSalary7 +
                            $totalActualSalary8 +
                            $totalActualSalary9 +
                            $totalActualSalary10 +
                            $totalActualSalary11 +
                            $totalActualSalary12 +
                            $totalActualSalary13 +
                            $totalActualSalary14 +
                            $totalActualSalary15 +
                            $totalActualSalary16 +
                            $totalActualSalary17 +
                            $totalActualSalary18 +
                            $totalActualSalary19 +
                            $totalActualSalary20 +
                            $totalActualSalary21 +
                            $totalActualSalary22;
                        $totalDeductionTaxOfficer +=
                            $totalDeductionTax7 +
                            $totalDeductionTax8 +
                            $totalDeductionTax9 +
                            $totalDeductionTax10 +
                            $totalDeductionTax11 +
                            $totalDeductionTax12 +
                            $totalDeductionTax13 +
                            $totalDeductionTax14 +
                            $totalDeductionTax15 +
                            $totalDeductionTax16 +
                            $totalDeductionTax17 +
                            $totalDeductionTax18 +
                            $totalDeductionTax19 +
                            $totalDeductionTax20 +
                            $totalDeductionTax21 +
                            $totalDeductionTax22;
                        $totalDeductionInsuranceOfficer +=
                            $totalDeductionInsurance7 +
                            $totalDeductionInsurance8 +
                            $totalDeductionInsurance9 +
                            $totalDeductionInsurance10 +
                            $totalDeductionInsurance11 +
                            $totalDeductionInsurance12 +
                            $totalDeductionInsurance13 +
                            $totalDeductionInsurance14 +
                            $totalDeductionInsurance15 +
                            $totalDeductionInsurance16 +
                            $totalDeductionInsurance17 +
                            $totalDeductionInsurance18 +
                            $totalDeductionInsurance19 +
                            $totalDeductionInsurance20 +
                            $totalDeductionInsurance21 +
                            $totalDeductionInsurance22;
                        $totalFirstSalaryOfficer +=
                            $totalFirstSalary7 +
                            $totalFirstSalary8 +
                            $totalFirstSalary9 +
                            $totalFirstSalary10 +
                            $totalFirstSalary11 +
                            $totalFirstSalary12 +
                            $totalFirstSalary13 +
                            $totalFirstSalary14 +
                            $totalFirstSalary15 +
                            $totalFirstSalary16 +
                            $totalFirstSalary17 +
                            $totalFirstSalary18 +
                            $totalFirstSalary19 +
                            $totalFirstSalary20 +
                            $totalFirstSalary21 +
                            $totalFirstSalary22;
                        $totalAdditionOfficer +=
                            $totalAddition7 +
                            $totalAddition8 +
                            $totalAddition9 +
                            $totalAddition10 +
                            $totalAddition11 +
                            $totalAddition12 +
                            $totalAddition13 +
                            $totalAddition14 +
                            $totalAddition15 +
                            $totalAddition16 +
                            $totalAddition17 +
                            $totalAddition18 +
                            $totalAddition19 +
                            $totalAddition20 +
                            $totalAddition21 +
                            $totalAddition22;
                        $totalRealSalaryOfficer +=
                            $totalRealSalary7 +
                            $totalRealSalary8 +
                            $totalRealSalary9 +
                            $totalRealSalary10 +
                            $totalRealSalary11 +
                            $totalRealSalary12 +
                            $totalRealSalary13 +
                            $totalRealSalary14 +
                            $totalRealSalary15 +
                            $totalRealSalary16 +
                            $totalRealSalary17 +
                            $totalRealSalary18 +
                            $totalRealSalary19 +
                            $totalRealSalary20 +
                            $totalRealSalary21 +
                            $totalRealSalary22;
                        $totalOfficerStaff +=
                            $totalsevenStaff +
                            $totaleightStaff +
                            $totalnineStaff +
                            $totaltenStaff +
                            $totalelevenStaff +
                            $totaltwelveStaff +
                            $totalthirteenStaff +
                            $totalfourthteenStaff +
                            $totalfifthteenStaff +
                            $totalsixteenStaff +
                            $totalseventeenStaff +
                            $totaleighteenStaff +
                            $totalnineteenStaff +
                            $totaltwentyStaff +
                            $totaltwentyoneStaff +
                            $totaltwentytwoStaff;
                    @endphp


                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">အမှုထမ်းစုစုပေါင်း</td>
                        <td class="border border-black p-2">{{ en2mm($totalOfficerStaff) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalMinSalaryOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalIncrementOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalBaseSalaryOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalActualSalaryOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionTaxOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalDeductionInsuranceOfficer) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($totalFirstSalaryOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalAdditionOfficer) }}</td>
                        <td class="border border-black p-2">{{ en2mm($totalRealSalaryOfficer) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>

                    @php
                        $finalMinSalary = 0;
                        $finalIncrement = 0;
                        $finalBaseSalary = 0;
                        $finalDeducation = 0;
                        $finalActualSalary = 0;
                        $finalDeductionTax = 0;
                        $finalDeductionInsurance = 0;
                        $finalFirstSalary = 0;
                        $finalAddition = 0;
                        $finalRealSalary = 0;
                        $finalStaff = 0;
                    @endphp

                    @php
                        $finalMinSalary += $totalMinSalaryOfficer + $totalMinSalaryEmployee;
                        $finalIncrement += $totalIncrementOfficer + $totalIncrementEmployee;
                        $finalBaseSalary += $totalBaseSalaryOfficer + $totalBaseSalaryEmployee;
                        $finalDeducation += $totalDeductionOfficer + $totalDeductionEmployee;
                        $finalActualSalary += $totalActualSalaryOfficer + $totalActualSalaryEmployee;
                        $finalDeductionTax += $totalDeductionTaxOfficer + $totalDeductionTaxEmployee;
                        $finalDeductionInsurance += $totalDeductionInsuranceOfficer + $totalDeductionInsuranceEmployee;
                        $finalFirstSalary += $totalFirstSalaryOfficer + $totalFirstSalaryEmployee;
                        $finalAddition += $totalAdditionOfficer + $totalAdditionEmployee;
                        $finalRealSalary += $totalRealSalaryOfficer + $totalRealSalaryEmployee;
                        $finalStaff +=$totalEmployeeStaff+$totalOfficerStaff;
                    @endphp

                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">စုစုပေါင်း(အရာထမ်း+အမှုထမ်း)</td>
                        <td class="border border-black p-2">{{en2mm($finalStaff)}}</td>
                        <td class="border border-black p-2">{{ en2mm($finalMinSalary) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalIncrement) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalBaseSalary) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalDeducation) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalActualSalary) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalDeductionTax) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalDeductionInsurance) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($finalFirstSalary) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalAddition) }}</td>
                        <td class="border border-black p-2">{{ en2mm($finalRealSalary) }}</td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                    </tr>
                    @endif


                </tbody>
            </table>

        </div>
    </div>
</div>

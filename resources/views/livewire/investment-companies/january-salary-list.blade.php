
    <div class="overflow-x-auto p-4">
        {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button>
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
            <br><br> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br> 
         <h1 class="text-center text-black font-semibold text-base">{{ $budgetYear ?? '' }} {{ $monthName }} လ အတွက် ရင်းနှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာနမှ<br>ဒုတိယဦးစီးမှူး၊ဌာနခွဲစာရေး နှင့် စာရင်းကိုင်(၁/၂/၃)၊အကြီးတန်းစာရေး,ယာဉ်မောင်း(၄),<br>အငယ်တန်းစာရေးနှင့်ယာဉ်မောင်း(၅)များ၏လစာစာရင်း</h1> 
       

         <div class="flex items-center gap-4">
            <div class="w-48">
                <select wire:model.live="divisionId"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="" style="color: grey;">ဌာနခွဲများအားလုံး</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-48">
                <input type="month" wire:model.live='selectedMonth' class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
        </div><br><br>
        <table class="table-auto w-full border-collapse border border-black">
            <thead>
                    <tr>
                        <th rowspan="2" class="border border-black p-2 text-center">ဌာနစုနှင့် အမှုထမ်း<br> အမည်</th>
                        <th rowspan="2" class="border border-black p-2 text-center">ရာထူးအမည်</th>
                        <th colspan="2" class="border border-black p-2 text-center">အလုပ်ခွင်<br>ကာလအတွက်<br>တောင်းခံသော<br>လစာ</th>
                        <th colspan="2" class="border border-black p-2 text-center">ခွင့်ကာလအတွက်<br>တောင်းခံသော<br>လစာ</th>
                        <th colspan="2" class="border border-black p-2 text-center">ဖြည့်စွက်စရိတ်</th>
                        <th colspan="2" class="border border-black p-2 text-center">၀၃.အောက်ရှိ<br>စရိတ်များ
                        </th>
                        <th colspan="2" class="border border-black p-2 text-center">ပုံသေ<br>ခရီးစရိတ်နှင့်<br>လစဥ်စရိတ်</th>
                        <th colspan="2" class="border border-black p-2 text-center">အပို<br>ထောက်ပံ့<br>ငွေ</th>
                        <th colspan="2" class="border border-black p-2 text-center">စုစုပေါင်း<br>တောင်းခံငွေ
                        </th>
                        <th colspan="2" class="border border-black p-2 text-center">ဖြတ်တောက်ငွေ<br>ဇယားအရ<br>စုစုပေါင်း</th>
                        <th colspan="2" class="border border-black p-2 text-center">အသားတင်<br>ပေးရန်ငွေ</th>
                        <th rowspan="2" class="border border-black p-2 text-center">မှတ်ချက်</th>
                        <th rowspan="2" class="border border-black p-2 text-center">တောင်းခံရရှိကြောင်း ဝန်ခံချက်</th>
                    </tr>
                    <tr>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>


                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>

                    </tr>
            </thead>
            <tbody>

                {{-- @php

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
                $totalsevenStaff = 0;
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
            </tr> --}}



            
            @php
                $totalBaseSalary7 = 0;
                $totalDeduction7 = 0;
                $totalActualSalary7 = 0;
                $totalAddition7 = 0;
                $totalRealSalary7 = 0;
                $totalsevenStaff = 0;
            @endphp
                
                    <tr>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                        <td class="border border-black p-2 text-center"></td>
                    </tr>
               
                <tr>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                </tr>

            </tbody>
        </table>
    </div>

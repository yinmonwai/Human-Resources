
    <div class="overflow-x-auto p-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br> 
         <h1 class="text-center text-black font-semibold text-base">{{ $budgetYear ?? '' }} {{ $monthName }} လ အတွက် ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာနမှ<br>ဒုတိယဦးစီးမှူး၊ဌာနခွဲစာရေး နှင့် စာရင်းကိုင်(၁/၂/၃)၊အကြီးတန်းစာရေး,ယာဉ်မောင်း(၄),<br>အငယ်တန်းစာရေးနှင့်ယာဉ်မောင်း(၅)များ၏လစာစာရင်း</h1> 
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
                @php
                $totalBaseSalary = 0;
                $totalDeduction = 0;
                $totalActualSalary = 0;
                $totalAddition = 0;
                $totalRealSalary = 0;
            @endphp
            
            @foreach ($low_salaries as $salary)
                @php
                    $baseSalary = $salary->staff->payscale->min_salary + $salary->staff->payscale->increment;
                    $actualSalary = $baseSalary + $salary->addition;
                    $finalSalary = $actualSalary - $salary->deduction;
            
                  
                    $totalBaseSalary += $baseSalary;
                    $totalDeduction += $salary->deduction;
                    $totalActualSalary += $actualSalary;
                    $totalAddition += $salary->addition;
                    $totalRealSalary += $finalSalary;
                @endphp
                <tr>
                    <td class="border border-black p-2 text-center">{{$salary->division?->name}}<br>{{$salary->staff->name}}</td>
                    <td class="border border-black p-2 text-center">{{$salary->rank->name}}</td>
                    <td class="border border-black p-2 text-center">{{ en2mm($baseSalary) }}</td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center">{{ en2mm($salary->deduction) }}</td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center">{{en2mm($salary->addition)}}</td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center">{{en2mm($actualSalary)}}</td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center">{{en2mm($salary->deduction)}}</td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center">{{en2mm($finalSalary)}}</td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                    <td class="border border-black p-2 text-center"></td>
                </tr>
            @endforeach
            
            <tr>
                <td class="border border-black p-2 text-center">စုစုပေါင်း ({{en2mm($totalStaff)}}) ဦး</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center">{{en2mm($totalBaseSalary)}}</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center">{{en2mm($totalDeduction)}}</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center">{{en2mm($totalAddition)}}</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center">{{en2mm($totalActualSalary)}}</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center">{{en2mm($totalDeduction)}}</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center">{{en2mm($totalRealSalary)}}</td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
                <td class="border border-black p-2 text-center"></td>
            </tr>  
            
            </tbody>
        </table>
    </div>

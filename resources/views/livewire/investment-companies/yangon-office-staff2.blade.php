<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <h1 class="font-bold text-center text-sm mb-2">
                ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{$budgetYear?? ""}} ဘဏ္ဍာရေးနှစ်</h1>
            <h2 class="font-bold text-center text-sm mb-2">ရန်ကုန်ရုံးချုပ်ရှိ နေ့စားဝန်ထမ်း ({{ en2mm($staffCount) }})  ဦး၏ {{$monthName}} လစာရင်း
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

            <table class="md:w-full">
                <thead>
                    <tr>
                        <th class="border border-black text-center p-2">စဥ်</th>
                        <th class="border border-black text-center p-2">အမည်</th>
                        <th class="border border-black text-center p-2">ဌာန</th>
                        <th class="border border-black text-center p-2">ရုံးတက်ရက်</th>
                        <th class="border border-black text-center p-2">နေ့စားလစာငွေ</th>
                        <th class="border border-black text-center p-2">အပိုထောက်ပံ့ငွေ</th>
                        <th class="border border-black text-center p-2">ရရှိမည့်လစာငွေ</th>
                        <th class="border border-black text-center p-2">လက်မှတ်</th>
                        <th class="border border-black text-center p-2">မှတ်ချက်</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2">၁</td>
                        <td class="border border-black text-center p-2">၂</td>
                        <td class="border border-black text-center p-2">၃</td>
                        <td class="border border-black text-center p-2">၄</td>
                        <td class="border border-black text-center p-2">၅</td>
                        <td class="border border-black text-center p-2">၆</td>
                        <td class="border border-black text-center p-2">၇</td>
                        <td class="border border-black text-center p-2">၈</td>
                        <td class="border border-black text-center p-2">၉</td>
                    </tr>
                    @php
                  $totalCurrentSalaryDay = 0;
                  $totalActualCurrentSalary = 0;
                  $totalAddition = 0;
                  $totalSalary = 0;
                     @endphp
                    @foreach($salaries as $salary)
                    <tr>
                        <td class="border border-black text-center p-2">{{en2mm($loop->index+1)}}</td>
                        <td class="border border-black text-center p-2">{{$salary->staff->name}}</td>
                        <td class="border border-black text-center p-2">{{$salary->division?->name}}</td>
                        <td class="border border-black text-center p-2"> {{en2mm($salary->current_salary_day)}}</td>
                        @php
                        $totalCurrentSalaryDay += $salary->current_salary_day;
                        @endphp
                        <td class="border border-black text-center p-2">{{en2mm($salary->current_salary)}}</td>
                        @php
                        $totalActualCurrentSalary += $salary->current_salary;
                         @endphp
                        <td class="border border-black text-center p-2">{{en2mm($salary->addition)}}</td>
                        @php
                        $totalAddition += $salary->addition;
                        @endphp
                        <td class="border border-black text-center p-2">  {{en2mm($salary->current_salary+$salary->addition)}}</td>
                        @php
                        $totalSalary += $salary->current_salary+$salary->addition;
                        @endphp
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                    </tr>
                    @endforeach
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td colspan="2" class="border border-black text-center p-2">စုစုပေါင်း({{ en2mm($staffCount) }}) ဦး</td>
                        
                        <td class="border border-black text-center p-2">{{en2mm($totalCurrentSalaryDay)}}</td>
                        <td class="border border-black text-center p-2">{{en2mm($totalActualCurrentSalary)}}</td>
                        <td class="border border-black text-center p-2">{{en2mm($totalAddition)}}</td>
                        <td class="border border-black text-center p-2">{{en2mm($totalSalary)}}</td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                    </tr>
                </tbody>
            </table>
            <p class="font-bold text-base">တစ်ရက်လျှင် ၄၈၀၀ နှုန်း +အပိုထောက်ပံ့ကြေး ၁၀၀၀ = ၅၈၀၀</p>

        </div>
    </div>
</div>

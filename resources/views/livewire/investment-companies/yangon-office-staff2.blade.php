<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button>
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
            <br><br> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <h1 class="font-bold text-center text-sm mb-2">
                ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{$budgetYear?? ""}} ဘဏ္ဍာရေးနှစ်</h1>
            <h2 class="font-bold text-center text-sm mb-2">ရန်ကုန်ရုံးချုပ်ရှိ နေ့စားဝန်ထမ်း ({{ $staffCount }}) ဦး၏ {{$monthName}} လစာရင်း
                
                
                <br><br>
                <input type="Month" wire:model.live='selectedMonth' :values="selectedMonth" class="mb-4">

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
                    @foreach($staffs as $staff)
                    <tr>
                        <td class="border border-black text-center p-2">{{en2mm($loop->index+1)}}</td>
                        <td class="border border-black text-center p-2">{{$staff->name}}</d>
                        <td class="border border-black text-center p-2">{{$staff->current_division->name}}</td>
                        <td class="border border-black text-center p-2">
                            @foreach($staff->salaries as $salary)
                            <div>
                                <span>
                            {{$salary->current_salary_day}}
                        </span>
                        </div>
                        @php
                 $totalCurrentSalaryDay += $salary->current_salary_day;
                      @endphp
                            @endforeach
                        </td>
                        <td class="border border-black text-right p-2">
                            @foreach($staff->salaries as $salary)
                            <div>
                                <span>
                                    {{$salary->actual_current_salary}}
                        </span>
                        </div>
                        @php
                        $totalActualCurrentSalary += $salary->actual_current_salary;
                             @endphp
                            @endforeach
                        </td>

                        <td class="border border-black text-right p-2">
                            @foreach($staff->salaries as $salary)
                            <div>
                                <span>
                                    {{$salary->addition}}
                        </span>
                        </div>
                        @php
                 $totalAddition += $salary->addition;
                      @endphp
                            @endforeach
                        </td>
                        <td class="border border-black text-right p-2">

                            @foreach($staff->salaries as $salary)
                            <div>
                                <span>
                                    {{$salary->actual_current_salary+$salary->addition}}
                        </span>
                        </div>
                        @php
                        $totalSalary += $salary->actual_current_salary+$salary->addition;
                             @endphp
                            @endforeach
                        </td>
                      
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2"></td>
                    </tr>
                   
                    @endforeach
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td colspan="2" class="border border-black text-center p-2">စုစုပေါင်း ({{ $staffCount }}) ဦး</td>
                        
                        <td class="border border-black text-right p-2">{{en2mm($totalCurrentSalaryDay)}}</td>
                        <td class="border border-black text-right p-2">{{en2mm($totalActualCurrentSalary)}}</td>
                        <td class="border border-black text-right p-2">{{en2mm($totalAddition)}}</td>
                        <td class="border border-black text-right p-2">{{en2mm($totalSalary)}}</td>
                        <td class="border border-black text-right p-2"></td>
                    </tr>
                </tbody>
            </table>
            <p class="font-bold text-base">တစ်ရက်လျှင် ၄၈၀၀ နှုန်း +အပိုထောက်ပံ့ကြေး ၁၀၀၀ = ၅၈၀၀</p>

        </div>
    </div>
</div>

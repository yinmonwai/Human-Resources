<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <h1 class="font-bold text-center text-sm mb-4">ရင်းနှီးမြှုပ်နှံမှုနှင့်
                ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                {{ $staff?->name }}
                {{ $staff?->currentRank?->name }} ၏ {{ en2mm($selectedYear) }}ခုနှစ် ၊
                {{ $monthName }}လ အတွက်
                လစာစာရင်းညှိနှိုင်းခြင်း။

            </h1>
            <div class="w-48">
                <input type="month" wire:model.live='selectedMonth'
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div><br>
            <table class="md:w-full text-sm">
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black text-center p-2">စဥ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">လစာထုတ်ယူသည့် လ/နှစ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">ထုတ်ယူရမည့်<br>လစာနှုန်း</th>
                        <th colspan="2" class="border border-black text-center p-2">ထုတ်ပေးရမည့်<br>လစာနှုန်း</th>
                        <th class="border border-black text-center p-2">ထုတ်ယူခဲ့ပြီး<br>လစာနှုန်း</th>
                        <th colspan="2" class="border border-black text-center p-2">ထုတ်ယူပြီး<br>လစာငွေ</th>
                        <th colspan="2" class="border border-black text-center p-2">ခြားနားလစာငွေ</th>
                    </tr>
                    <tr>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-left p-2">ပြား</th>
                        <th class="border border-black text-right p-2"></th>
                        <th class="border border-black text-right p-2">ကျပ်</th>
                        <th class="border border-black text-right p-2">ပြား</th>
                        <th class="border border-black text-right p-2">ကျပ်</th>
                        <th class="border border-black text-right p-2">ပြား</th>
                    </tr>
                </thead>
                <tbody>


                    @foreach ($staff->salaries as $salary)
    @php
        if ($salary->previous_salary_before_promotion && $salary->previous_salary_before_promotion_day) {
            $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
            $actualPromotionRate = number_format(
                floatval(($salary->previous_salary_before_promotion * $salary->previous_salary_before_promotion_day) / $daysInMonth),
                2, '.', ''
            );
            [$pointFront, $pointBack] = explode('.', $actualPromotionRate);
        } else {
            $pointFront = $pointBack = 0;
        }

        if ($salary->current_salary && $salary->current_salary_day) {
            $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
            $actualSalaryRate = number_format(
                floatval(($salary->current_salary * $salary->current_salary_day) / $daysInMonth),
                2, '.', ''
            );
            [$pointFront2, $pointBack2] = explode('.', $actualSalaryRate);
            [$pointFront3, $pointBack3] = explode('.', $actualSalaryRate);
        } else {
            $pointFront2 = $pointBack2 = $pointFront3 = $pointBack3 = 0;
        }

        $totalactualSalary = 0;
        $totalactualSalary += $salary->actual_salary;
    @endphp

    @if ($selectedMonth)
        <tr>
            <td class="border border-black text-right p-2">၁</td>
            <td class="border border-black text-left p-2">
                {{ formatDMYmm($salary->before_promotion_from_date) }} မှ<br>
                {{ formatDMYmm($salary->before_promotion_to_date) }} ထိ<br>
                ({{ en2mm($salary->previous_salary_before_promotion_day) }}) ရက်
            </td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->previous_salary_before_promotion) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointFront) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointBack) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->actual_salary) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">
                {{ en2mm($pointFront + $pointFront2 + $pointFront3 - $salary->actual_salary) }}
            </td>
            <td class="border border-black text-right p-2">
                {{ en2mm($pointBack + $pointBack2 + $pointBack3) }}
            </td>
        </tr>
    @endif

    @if ($selectedMonth)
        <tr>
            <td class="border border-black text-right p-2">၁</td>
            <td class="border border-black text-left p-2">
                {{ formatDMYmm($salary->before_increment_from_date) }} မှ<br>
                {{ formatDMYmm($salary->before_increment_to_date) }} ထိ<br>
                ({{ en2mm($salary->previous_salary_before_increment_day) }}) ရက်
            </td>
            <td class="border border-black text-right p-2">
                {{ en2mm($salary->previous_salary_before_increment) }}
            </td>

            @php
                if ($salary->previous_salary_before_increment && $salary->previous_salary_before_increment_day) {
                    $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                    $actualIncrementRate = number_format(
                        floatval(($salary->previous_salary_before_increment * $salary->previous_salary_before_increment_day) / $daysInMonth),
                        2, '.', ''
                    );
                    [$pointFront2, $pointBack2] = explode('.', $actualIncrementRate);
                } else {
                    $pointFront2 = $pointBack2 = 0;
                }
            @endphp

            <td class="border border-black text-right p-2">{{ en2mm($pointFront2) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointBack2) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->actual_salary) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">
                {{ en2mm($pointFront + $pointFront2 + $pointFront3 - $totalactualSalary) }}
            </td>
            <td class="border border-black text-right p-2">
                {{ en2mm($pointBack + $pointBack2 + $pointBack3) }}
            </td>
        </tr>
        @endif

        <tr>
            <td class="border border-black text-right p-2">၂</td>
            <td class="border border-black text-left p-2">
                {{ formatDMYmm($salary->current_salary_from_date) }} မှ<br>
                {{ formatDMYmm($salary->current_salary_to_date) }} ထိ<br>
                ({{ en2mm($salary->current_salary_day) }}) ရက်
            </td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->current_salary) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointFront3) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointBack3) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2"></td>
        </tr>

@endforeach

                  
                       
                        {{-- @foreach ($this->staff->salaries as $salary) 
                         @php
                        if (
                            $salary->previous_salary_before_promotion &&
                            $salary->previous_salary_before_promotion_day
                        ) {
                            $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                            $actualPromotionRate = number_format(
                                floatval(
                                    ($salary->previous_salary_before_promotion *
                                        $salary->previous_salary_before_promotion_day) /
                                        $daysInMonth,
                                ),
                                2,
                                '.',
                                '',
                            );
    
                            [$pointFront, $pointBack] = explode('.', $actualPromotionRate);
                        } else {
                            $pointFront = $pointBack = null;
                        }
                    @endphp
    
                        @php
                        if (
                            $salary->current_salary &&
                            $salary->current_salary_day
                        ) {
                            $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                            $actualSalaryRate = number_format(
                                floatval(
                                    ($salary->current_salary *
                                        $salary->current_salary_day) /
                                        $daysInMonth,
                                ),
                                2,
                                '.',
                                '',
                            );
    
                            [$pointFront2, $pointBack2] = explode('.', $actualSalaryRate);
                        } else {
                            $pointFront2 = $pointBack2 = null;
                        }
                    @endphp
                        @php
                        if (
                            $salary->current_salary &&
                            $salary->current_salary_day
                        ) {
                            $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                            $actualSalaryRate = number_format(
                                floatval(
                                    ($salary->current_salary *
                                        $salary->current_salary_day) /
                                        $daysInMonth,
                                ),
                                2,
                                '.',
                                '',
                            );
    
                            [$pointFront3, $pointBack3] = explode('.', $actualSalaryRate);
                        } else {
                            $pointFront3 = $pointBack3 = null;
                        }
                    @endphp

                     @php
                   $totalactualSalary = 0;
                      @endphp
                       @php
                     $totalactualSalary += $salary->actual_salary;
                        @endphp

@if($selectedMonth)
                            <tr>
                                <td class="border border-black text-right p-2">၁</td>

                                <td class="border border-black text-left p-2">
                                    {{ formatDMYmm($salary->before_promotion_from_date) }} မှ<br>
                                    {{ formatDMYmm($salary->before_promotion_to_date) }} ထိ<br>
                                    ({{ en2mm($salary->previous_salary_before_promotion_day) }})
                                    ရက်
                                </td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($salary->previous_salary_before_promotion) }}
                                </td>

                               

                                <td class="border border-black text-right p-2">
                                    {{ en2mm($pointFront) }}
                                </td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($pointBack) }}
                                </td>

                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($salary->actual_salary) }}
                                </td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($pointFront+$pointFront2+$pointFront3 - $salary->actual_salary) }}
                                </td>
                                <td class="border border-black text-right p-2">{{en2mm($pointBack+$pointBack2+$pointBack3)}}</td>
                            </tr>
                            @endif
                            @if($selectedMonth)
                            <tr>
                                <td class="border border-black text-right p-2">၁</td>

                                <td class="border border-black text-left p-2">
                                    {{ formatDMYmm($salary->before_increment_from_date) }} မှ<br>
                                    {{ formatDMYmm($salary->before_increment_to_date) }} ထိ<br>
                                    ({{ en2mm($salary->previous_salary_before_increment_day) }})
                                    ရက်
                                </td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($salary->previous_salary_before_increment) }}
                                </td>

                                @php
                                    if (
                                        $salary->previous_salary_before_increment &&
                                        $salary->previous_salary_before_increment_day
                                    ) {
                                        $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                                        $actualIncrementRate = number_format(
                                            floatval(
                                                ($salary->previous_salary_before_increment *
                                                    $salary->previous_salary_before_increment_day) /
                                                    $daysInMonth,
                                            ),
                                            2,
                                            '.',
                                            '',
                                        );

                                        [$pointFront2, $pointBack2] = explode('.', $actualIncrementRate);
                                    } else {
                                        $pointFront2 = $pointBack2 = null;
                                    }
                                @endphp

                                <td class="border border-black text-right p-2">
                                    {{ en2mm($pointFront2) }}
                                </td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($pointBack2) }}
                                </td>

                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($salary->actual_salary) }}
                                </td>
                              
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($pointFront+$pointFront2+$pointFront3 - $totalactualSalary) }}</td>
                                <td class="border border-black text-right p-2">{{en2mm($pointBack+$pointBack2+$pointBack3)}}</td>
                            </tr>
                            <tr>
                                <td class="border border-black text-right p-2">၂</td>

                                <td class="border border-black text-left p-2">
                                    {{ formatDMYmm($salary->current_salary_from_date) }} မှ<br>
                                    {{ formatDMYmm($salary->current_salary_to_date) }} ထိ<br>
                                    ({{ en2mm($salary->current_salary_day) }})ရက်
                                </td>
                                <td class="border border-black text-right p-2">
                                    {{ en2mm($salary->current_salary) }}
                                </td>
                                <td class="border border-black text-right p-2">

                                    {{ en2mm($pointFront3) }}
                                </td>
                                <td class="border border-black text-right p-2">{{en2mm($pointBack3)}}</td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2">
                                </td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                            @endif
                            <tr>
                                <td class="border border-black text-right p-2"></td>

                                <td class="border border-black text-left p-2">

                                </td>
                                <td class="border border-black text-right p-2">

                                </td>
                                <td class="border border-black text-right p-2">

                                    {{ en2mm($pointFront+$pointFront2+$pointFront3) }} 
                                </td>
                               
                                <td class="border border-black text-right p-2">{{en2mm($pointBack+$pointBack2+$pointBack3)}}</td>
                                <td class="border border-black text-right p-2"></td>
                               
                                <td class="border border-black text-right p-2">{{ en2mm($totalactualSalary) }}
                                </td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2"></td>
                            </tr> 
                            @endforeach --}}
                          
                             
                        {{-- @foreach ($this->staff->salaries as $salary) 
                            @php
    $totalActualSalary = $salary->actual_salary ?? 0;
    $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;

    function calcRate($amount, $days, $daysInMonth) {
        if ($amount && $days) {
            $rate = ($amount * $days) / $daysInMonth;
            return explode('.', number_format($rate, 2, '.', ''));
        }
        return [null, null];
    }

    [$pointFront1, $pointBack1] = calcRate($salary->previous_salary_before_promotion, $salary->previous_salary_before_promotion_day, $daysInMonth);
    [$pointFront2, $pointBack2] = calcRate($salary->previous_salary_before_increment, $salary->previous_salary_before_increment_day, $daysInMonth);
    [$pointFront3, $pointBack3] = calcRate($salary->current_salary, $salary->current_salary_day, $daysInMonth);

    $diffFront = ($pointFront1 + $pointFront2 + $pointFront3) - $totalActualSalary;
    $diffBack = $pointBack1 + $pointBack2 + $pointBack3;
@endphp
@if($selectedMonth)
<tr>
    <td class="border border-black text-right p-2">၁</td>
    <td class="border border-black text-left p-2">
        {{ formatDMYmm($salary->before_promotion_from_date) }} မှ<br>
        {{ formatDMYmm($salary->before_promotion_to_date) }} ထိ<br>
        ({{ en2mm($salary->previous_salary_before_promotion_day) }}) ရက်
    </td>
    <td class="border border-black text-right p-2">{{ en2mm($salary->previous_salary_before_promotion) }}</td>
    <td class="border border-black text-right p-2">{{ en2mm($pointFront1) }}</td>
    <td class="border border-black text-right p-2">{{ en2mm($pointBack1) }}</td>
    <td class="border border-black text-right p-2"></td>
    <td class="border border-black text-right p-2">{{ en2mm($salary->actual_salary) }}</td>
    <td class="border border-black text-right p-2"></td>
    <td class="border border-black text-right p-2">{{ en2mm($diffFront) }}</td>
    <td class="border border-black text-right p-2">{{ en2mm($diffBack) }}</td>
</tr>
@endif
 @if($selectedMonth)
<tr>
    <td class="border border-black text-right p-2">၁</td>
    <td class="border border-black text-left p-2">
        {{ formatDMYmm($salary->before_increment_from_date) }} မှ<br>
        {{ formatDMYmm($salary->before_increment_to_date) }} ထိ<br>
        ({{ en2mm($salary->previous_salary_before_promotion_day) }}) ရက်
    </td>
    <td class="border border-black text-right p-2">{{ en2mm($salary->previous_salary_before_increment) }}</td>
    <td class="border border-black text-right p-2">{{ en2mm($pointFront2) }}</td>
    <td class="border border-black text-right p-2">{{ en2mm($pointBack2) }}</td>
    <td class="border border-black text-right p-2"></td>
    <td class="border border-black text-right p-2">{{ en2mm($salary->actual_salary) }}</td>
    <td class="border border-black text-right p-2"></td>
    <td class="border border-black text-right p-2">{{ en2mm($diffFront) }}</td>
    <td class="border border-black text-right p-2">{{ en2mm($diffBack) }}</td>
</tr>
@endif

                        @endforeach --}}

                        {{-- @php
    function calcRate($amount, $days, $daysInMonth) {
        if ($amount && $days) {
            $rate = ($amount * $days) / $daysInMonth;
            return explode('.', number_format($rate, 2, '.', ''));
        }
        return [null, null];
    }
@endphp

@foreach ($this->staff->salaries as $salary) 
    @php
        $totalActualSalary = $salary->actual_salary ?? 0;
        $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;

        [$pointFront1, $pointBack1] = calcRate($salary->previous_salary_before_promotion, $salary->previous_salary_before_promotion_day, $daysInMonth);
        [$pointFront2, $pointBack2] = calcRate($salary->previous_salary_before_increment, $salary->previous_salary_before_increment_day, $daysInMonth);
        [$pointFront3, $pointBack3] = calcRate($salary->current_salary, $salary->current_salary_day, $daysInMonth);

        $diffFront = ($pointFront1 + $pointFront2 + $pointFront3) - $totalActualSalary;
        $diffBack = $pointBack1 + $pointBack2 + $pointBack3;
    @endphp

    @if($selectedMonth)
        <tr>
            <td class="border border-black text-right p-2">၁</td>
            <td class="border border-black text-left p-2">
                {{ formatDMYmm($salary->before_promotion_from_date) }} မှ<br>
                {{ formatDMYmm($salary->before_promotion_to_date) }} ထိ<br>
                ({{ en2mm($salary->previous_salary_before_promotion_day) }}) ရက်
            </td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->previous_salary_before_promotion) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointFront1) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointBack1) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->actual_salary) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">{{ en2mm($diffFront) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($diffBack) }}</td>
        </tr>
    @endif

    @if($selectedMonth)
        <tr>
            <td class="border border-black text-right p-2">၁</td>
            <td class="border border-black text-left p-2">
                {{ formatDMYmm($salary->before_increment_from_date) }} မှ<br>
                {{ formatDMYmm($salary->before_increment_to_date) }} ထိ<br>
                ({{ en2mm($salary->previous_salary_before_promotion_day) }}) ရက်
            </td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->previous_salary_before_increment) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointFront2) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($pointBack2) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">{{ en2mm($salary->actual_salary) }}</td>
            <td class="border border-black text-right p-2"></td>
            <td class="border border-black text-right p-2">{{ en2mm($diffFront) }}</td>
            <td class="border border-black text-right p-2">{{ en2mm($diffBack) }}</td>
        </tr>
    @endif
@endforeach --}}

                       
                </tbody>
            </table>

        </div>
    </div>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>March Salary List</title>
    <style type="text/css">
        body {
            font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }
        h1 {
            font-weight: bold;
            text-align: center;
            font-size: 0.875rem;
            margin-bottom: 1rem; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem; 
        }
        th, td {
            border: 1px solid black;
            padding: 0.5rem;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-left {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        select, input[type="month"] {
            padding: 0.5rem;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <table class="">
        <tr>
            <th colspan="10" style="font-weight:bold;">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်
                ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br> 
                {{$staff?->name}}
                {{$staff?->currentRank?->name}}  ၏  {{ en2mm($selectedYear) }} ခုနှစ်၊
                {{ $monthName }}
                လစာစာရင်းညှိနှုန်းခြင်း။ 
            </th> 
        </tr>
    </table>
    <table>
        <thead>
            <tr>
                <th rowspan="2">စဥ်</th>
                <th rowspan="2">လစာထုတ်ယူ<br>သည့် လ/နှစ်</th>
                <th rowspan="2">ထုတ်ယူရမည့်<br>လစာနှုန်း</th>
                <th colspan="2">ထုတ်ပေးရမည့်<br>လစာနှုန်း</th>
                <th>ထုတ်ယူခဲ့ပြီး<br>လစာနှုန်း</th>
                <th colspan="2">ထုတ်ယူပြီး<br>လစာငွေ</th>
                <th colspan="2">ခြားနားလစာငွေ</th>
            </tr>
            <tr>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th></th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
            </tr>
        </thead>
        <tbody>
            @if ($selectedMonth)
                   
            @foreach ($staff->salaries as $salary)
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
                <tr>
                    <td>၁</td>

                    <td>
                        {{ formatDMYmm($salary->before_promotion_from_date) }} မှ<br>
                        {{ formatDMYmm($salary->before_promotion_to_date) }} ထိ<br>
                        ({{ en2mm($salary->previous_salary_before_promotion_day) }})
                        ရက်
                    </td>
                    <td>
                        {{ en2mm($salary->previous_salary_before_promotion) }}
                    </td>

                   

                    <td>
                        {{ en2mm($pointFront) }}
                    </td>
                    <td>
                        {{ en2mm($pointBack) }}
                    </td>

                    <td></td>
                    <td>
                        {{ en2mm($salary->actual_salary) }}
                    </td>
                    <td></td>
                    <td>
                        {{ en2mm($pointFront+$pointFront2+$pointFront3 - $salary->actual_salary) }}
                    </td>
                    <td>{{en2mm($pointBack+$pointBack2+$pointBack3)}}</td>
                </tr>

                <tr>
                    <td>၁</td>

                    <td>
                        {{ formatDMYmm($salary->before_increment_from_date) }} မှ<br>
                        {{ formatDMYmm($salary->before_increment_to_date) }} ထိ<br>
                        ({{ en2mm($salary->previous_salary_before_increment_day) }})
                        ရက်
                    </td>
                    <td>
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

                    <td>
                        {{ en2mm($pointFront2) }}
                    </td>
                    <td>
                        {{ en2mm($pointBack2) }}
                    </td>

                    <td></td>
                    <td>
                        {{ en2mm($salary->actual_salary) }}
                    </td>
                  
                    <td></td>
                    <td>
                        {{ en2mm($pointFront+$pointFront2+$pointFront3 - $totalactualSalary) }}</td>
                    <td>{{en2mm($pointBack+$pointBack2+$pointBack3)}}</td>
                </tr>
                <tr>
                    <td>၂</td>

                    <td>
                        {{ formatDMYmm($salary->current_salary_from_date) }} မှ<br>
                        {{ formatDMYmm($salary->current_salary_to_date) }} ထိ<br>
                        ({{ en2mm($salary->current_salary_day) }})ရက်
                    </td>
                    <td>
                        {{ en2mm($salary->current_salary) }}
                    </td>
                    <td>

                        {{ en2mm($pointFront3) }}
                    </td>
                    <td>{{en2mm($pointBack3)}}</td>
                    <td></td>
                    <td>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>

                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                        {{ en2mm($pointFront+$pointFront2+$pointFront3) }} 
                    </td>
                   
                    <td>{{en2mm($pointBack+$pointBack2+$pointBack3)}}</td>
                    <td></td>
                   
                    <td>{{ en2mm($totalactualSalary) }}
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endforeach
        @endif
        </tbody>
    </table>
</body>
</html>



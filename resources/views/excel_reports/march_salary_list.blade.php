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
            @if($selectedMonth)
                @foreach($staff->salaries as $salary)
                    <tr>
                        <td class="border border-black text-right p-2">၁</td>
                        <td class="border border-black text-left p-2">
                            {{formatDMYmm($salary->before_promotion_from_date)}} မှ<br> 
                            {{ formatDMYmm($salary->before_promotion_to_date)}} ထိ<br>
                            ({{en2mm($salary->previous_salary_before_promotion_day)}})ရက်
                        </td>
                        <td class="border border-black text-right p-2">{{en2mm($salary->previous_salary_before_promotion)}}</td>
                        <td class="border border-black text-right p-2">  
                            @php
                            if ($salary->previous_salary_before_promotion && $salary->previous_salary_before_promotion_day) {
                                $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                                $actualPromotionRate = number_format(
                                    floatval(($salary->previous_salary_before_promotion * $salary->previous_salary_before_promotion_day) / $daysInMonth),
                                    2, '.', ''
                                );
                            } else {
                                $actualPromotionRate = null;
                            }
                            @endphp
                            {{ en2mm($actualPromotionRate ?? '-') }}
                        </td>
                        <td class="border border-black text-right p-2">{{ en2mm($actualPromotionRate ?? '-') }}</td>
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2">
                            {{en2mm($salary->actual_salary)}}
                        </td>
                        <td class="border border-black text-right p-2"></td>  
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2"></td>                    
                    </tr>
                    <tr>
                        <td class="border border-black text-right p-2">၂</td>
                        <td class="border border-black text-left p-2">
                            {{formatDMYmm($salary->current_salary_from_date)}} မှ<br> 
                            {{ formatDMYmm($salary->current_salary_to_date)}} ထိ<br>
                            ({{en2mm($salary->current_salary_day)}})ရက်
                        </td>
                        <td class="border border-black text-right p-2">{{en2mm($salary->current_salary)}}</td>
                        <td class="border border-black text-right p-2">
                            @php
                            if ($salary->current_salary && $salary->current_salary_day) {
                                $daysInMonth = \Carbon\Carbon::parse($salary->salary_month)->daysInMonth;
                                $actualSalaryRate = number_format(
                                    floatval(($salary->current_salary * $salary->current_salary_day) / $daysInMonth),
                                    2, '.', ''
                                );
                            } else {
                                $actualSalaryRate = null;
                            }
                            @endphp
                            {{ en2mm($actualSalaryRate ?? '-') }}
                        </td>
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2"></td>  
                        <td class="border border-black text-right p-2"></td>
                        <td class="border border-black text-right p-2"></td>                    
                    </tr>
                @endforeach
            @endif 
        </tbody>
    </table>
</body>
</html>



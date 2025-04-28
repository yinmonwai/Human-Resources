
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Finance Salary List</title>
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
            <th colspan="11" style="font-weight:bold;">
                {{ en2mm($selectedFinancialYear) }} ခု၊ ဘဏ္ဍာရေးနှစ်လစာ  
            </th> 
        </tr>
    </table>
    <table>
        <thead>
            <tr>
                <th rowspan="2">စဥ်</th>
                <th rowspan="2">လအမည်</th>
                <th rowspan="2">လက်ရှိလစာနှုန်း</th>
                <th rowspan="2">ထောက်ပံ့ကြေး</th>
                <th rowspan="2">အသက်အာမခံ<br>ဖြတ်တောက်ငွေ</th>
                <th colspan="2">ခွင့်</th>
                <th rowspan="2">ဝင်‌ငွေခွန်<br>ဖြတ်တောက်ငွေ</th>
                <th rowspan="2">၂လစာချေးငွေ</th>
                <th rowspan="2">အသားတင်လစာ</th>
                <th rowspan="2">မှတ်ချက်</th>
            </tr>
            <tr>
                <th>လုပ်သက်ခွင့်</th>
                <th>လစာမဲ့ခွင့်</th>
            </tr>
        </thead>
        <tbody>
            @php
            $months = [
                '04' => '4',  // April
                '05' => '5',  // May
                '06' => '6',  // June
                '07' => '7',  // July
                '08' => '8',  // August
                '09' => '9',  // September
                '10' => '10', // October
                '11' => '11', // November
                '12' => '12', // December
                '01' => '1',  // January
                '02' => '2',  // February
                '03' => '3',  // March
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
                    $displayYear = ($num >= '04') ? $baseYear : $baseYear + 1;
                    $key = $displayYear . '-' . $num;
                    $salary = $salariesByMonth[$key] ?? null;
                @endphp
        
                <tr>
                    <td>{{ en2mm($count++) }}</td>
                    <td>
                        {{ en2mm($monthName) }} / {{ en2mm($displayYear) }}
                    </td>
        
                    <td>
                        {{ en2mm($salary->current_salary ?? 0) }}
                    </td>
                    <td>
                        {{ en2mm($salary->addition ?? 0) }}
                    </td>
                    <td>
                        {{ en2mm($salary->deduction_insurance ?? 0) }}
                    </td>
                    <td>
                        {{ en2mm($salary->seniority_deduction ?? 0) }}
                    </td>
                    <td>
                        {{ en2mm($salary->unleave_deduction ?? 0) }}
                    </td>
                    <td>
                        {{ en2mm($salary->deduction_tax ?? 0) }}
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endforeach

            <tr>
                <td></td>
                <td>
                   စုစုပေါင်း
                </td>
        
                <td>
                   
                </td>
                <td>
                    
                </td>
                <td>
                  
                </td>
                <td>
                   
                </td>
                <td>
                  
                </td>
                <td>
                 
                </td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        
        </tbody>
    </table>
</body>
</html>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>January Salary List</title>
    <style type="text/css">
        
        body {
           font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }
        h1 {
            text-align: center;
            color: black;
            font-weight: 600;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        th {
            font-weight: bold;
        }

        th[rowspan="2"], td[rowspan="2"] {
            vertical-align: middle;
        }

        th[colspan="2"], td[colspan="2"] {
            text-align: center;
        }

        td.text-right {
            text-align: right;
        }


    </style>
</head>
<body>
        <table class="">
            <tr>
                <th colspan="22" style="font-weight:bold;">
                    ၂၀၂၄ ခုနှစ်၊ ဇန်နဝါရီ လ အတွက် ရင်းနှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာနမှ<br>ဒုတိယဦးစီးမှူး၊ ဌာနခွဲစာရေး နှင့် စာရင်းကိုင်(၁/၂/၃)၊ အကြီးတန်းစာရေး, ယာဉ်မောင်း(၄),<br>အငယ်တန်းစာရေးနှင့်ယာဉ်မောင်း(၅)များ၏ လစာစာရင်း
                </th> 
            </tr>
        </table>

    <table>
        <thead>
            <tr>
                <th rowspan="2">ဌာနစုနှင့် အမှုထမ်း<br>အမည်</th>
                <th rowspan="2">ရာထူးအမည်</th>
                <th colspan="2">အလုပ်ခွင်<br>ကာလအတွက်<br>တောင်းခံသော<br>လစာ</th>
                <th colspan="2">ခွင့်ကာလအတွက်<br>တောင်းခံသော<br>လစာ</th>
                <th colspan="2">ဖြည့်စွက်စရိတ်</th>
                <th colspan="2">၀၃.အောက်ရှိ<br>စရိတ်များ</th>
                <th colspan="2">ပုံသေ<br>ခရီးစရိတ်နှင့်<br>လစဥ်စရိတ်</th>
                <th colspan="2">အပို<br>ထောက်ပံ့<br>ငွေ</th>
                <th colspan="2">စုစုပေါင်း<br>တောင်းခံငွေ</th>
                <th colspan="2">ဖြတ်တောက်ငွေ<br>ဇယားအရ<br>စုစုပေါင်း</th>
                <th colspan="2">အသားတင်<br>ပေးရန်ငွေ</th>
                <th rowspan="2">မှတ်ချက်</th>
                <th rowspan="2">တောင်းခံ<br>ရရှိကြောင်း<br>ဝန်ခံချက်</th>
            </tr>
            <tr>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
                <th>ကျပ်</th>
                <th>ပြား</th>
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
                    <td>{{$salary->division?->name}}<br>{{$salary->staff->name}}</td>
                    <td>{{$salary->rank->name}}</td>
                    <td>{{ en2mm($baseSalary) }}</td>
                    <td></td>
                    <td>{{ en2mm($salary->deduction) }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{en2mm($salary->addition)}}</td>
                    <td></td>
                    <td>{{en2mm($actualSalary)}}</td>
                    <td></td>
                    <td>{{en2mm($salary->deduction)}}</td>
                    <td></td>
                    <td>{{en2mm($finalSalary)}}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endforeach
            
            <tr>
                <td>စုစုပေါင်း ({{en2mm($totalStaff)}}) ဦး</td>
                <td></td>
                <td>{{en2mm($totalBaseSalary)}}</td>
                <td></td>
                <td>{{en2mm($totalDeduction)}}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>{{en2mm($totalAddition)}}</td>
                <td></td>
                <td>{{en2mm($totalActualSalary)}}</td>
                <td></td>
                <td>{{en2mm($totalDeduction)}}</td>
                <td></td>
                <td>{{en2mm($totalRealSalary)}}</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>  
        </tbody>
    </table>
</body>
</html>


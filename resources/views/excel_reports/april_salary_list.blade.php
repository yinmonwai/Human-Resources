<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Staff Salary List</title>
    <style type="text/css">
      
        body {
           font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        th {
            font-weight: bold;
        }

        .header-row {
            background-color: #f0f0f0;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>
        <table class="">
            <tr>
                <th colspan="15" style="font-weight:bold;">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ်
                </th> 
            </tr>
            <tr>
                <th colspan="15" style="font-weight:bold;">
                    ရန်ကုန်ရုံးချုပ်ရှိဝန်ထမ်းများ၏ {{ $monthName }} လစာရင်း
                </th> 
            </tr>
        </table>
        

        <table>
            <thead>
                <tr>
                    <th>စဉ်</th>
                    <th>အမည်</th>
                    <th>ဌာန</th>
                    <th>ရာထူး</th>
                    <th>မူရင်းလစာ</th>
                    <th>ခွင့်လစာ<br>တောက်ဖြတ်ငွေ</th>
                    <th>လစာပေးငွေ</th>
                    <th>ဝင်ငွေခွန်</th>
                    <th>အသက်အာမခံကြေး</th>
                    <th>၂လစာချေးငွေ<br>ဖြတ်တောက်ခြင်း</th>
                    <th>လစာ‌ပေးငွေ</th>
                    <th>အပိုထောက်ပံ့ငွေ</th>
                    <th>ထောက်ပံ့ငွေ+လစာ</th>
                    <th>လက်မှတ်</th>
                    <th>မှတ်ချက်</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($salaries as $salary)
                @php
                    $baseSalary = 0;
                    $actualSalary = 0;
                @endphp
                @php
                    $baseSalary = $salary->current_salary - $salary->deduction;
                    $actualSalary = $baseSalary - $salary->deduction_tax - $salary->deduction_insurance;
                @endphp
                <tr>
                    <td>{{ en2mm($loop->index + 1) }}</td>
                    <td>{{ $salary->staff?->name }}</td>
                    <td>{{ $salary->division?->name}}</td>
                    <td>{{ $salary->rank->name }}</td>
                    <td>{{ en2mm($salary->current_salary) }}</td>
                    <td>{{ en2mm($salary->deduction) }}</td>
                    <td>{{ en2mm(en2mm($baseSalary)) }}</td>
                    <td>{{ en2mm($salary->deduction_tax) }}</td>
                    <td>{{ en2mm($salary->deduction_insurance) }}</td>
                    <td></td>
                    <td>{{ en2mm($actualSalary) }}</td>
                    <td>{{ en2mm($salary->addition) }}</td>
                    <td>{{ en2mm($actualSalary + $salary->addition) }}</td>
                    <td></td>
                    <td></td>
                </tr>
            @endforeach
    
            </tbody>
        </table>
   
</body>

</html>

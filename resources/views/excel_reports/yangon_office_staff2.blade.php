<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1, h2 {
            text-align: center;
            font-weight: bold;
        }
        h1 {
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-sm {
            font-size: 12px;
        }
        .mb-2 {
            margin-bottom: 10px;
        }
        .mb-4 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<table class="">
    <tr>
        <th colspan="9" style="font-weight:bold;">
            ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ်
        </th> 
    </tr>
    <tr>
        <th colspan="9" style="font-weight:bold;">
            ရန်ကုန်ရုံးချုပ်ရှိ နေ့စားဝန်ထမ်း ({{ en2mm($staffCount) }}) ဦး၏  {{ $monthName }} လစာရင်း
        </th>
    </tr>
    
</table>
<br>
<table>
    <thead>
        <tr>
            <th>စဥ်</th>
            <th>အမည်</th>
            <th>ဌာန</th>
            <th>ရုံးတက်ရက်</th>
            <th>နေ့စားလစာငွေ</th>
            <th>အပိုထောက်ပံ့ငွေ</th>
            <th>ရရှိမည့်လစာငွေ</th>
            <th>လက်မှတ်</th>
            <th>မှတ်ချက်</th>
        </tr>
    </thead>
    <tbody>
        <tr class="font-bold">
            <td>၁</td>
            <td>၂</td>
            <td>၃</td>
            <td>၄</td>
            <td>၅</td>
            <td>၆</td>
            <td>၇</td>
            <td>၈</td>
            <td>၉</td>
        </tr>
        {{-- @php
        $totalCurrentSalaryDay = 0;
        $totalActualCurrentSalary = 0;
        $totalAddition = 0;
        $totalSalary = 0;
        @endphp
        @foreach($staffs as $staff)
        <tr>
            <td>{{en2mm($loop->index+1)}}</td>
            <td>{{$staff->name}}</td>
            <td>{{$staff->current_division->name}}</td>
            <td>
                @foreach($staff->salaries as $salary)
                <div>
                    <span>{{$salary->current_salary_day}}</span>
                </div>
                @php
                $totalCurrentSalaryDay += $salary->current_salary_day;
                @endphp
                @endforeach
            </td>
            <td class="text-right">
                @foreach($staff->salaries as $salary)
                <div>
                    <span>{{$salary->actual_current_salary}}</span>
                </div>
                @php
                $totalActualCurrentSalary += $salary->actual_current_salary;
                @endphp
                @endforeach
            </td>

            <td class="text-right">
                @foreach($staff->salaries as $salary)
                <div>
                    <span>{{$salary->addition}}</span>
                </div>
                @php
                $totalAddition += $salary->addition;
                @endphp
                @endforeach
            </td>
            <td class="text-right">
                @foreach($staff->salaries as $salary)
                <div>
                    <span>{{$salary->actual_current_salary + $salary->addition}}</span>
                </div>
                @php
                $totalSalary += $salary->actual_current_salary + $salary->addition;
                @endphp
                @endforeach
            </td>
            <td></td>
            <td></td>
        </tr>
        @endforeach
        <tr class="font-bold">
            <td></td>
            <td></td>
            <td colspan="2">စုစုပေါင်း ({{ en2mm($staffCount) }}) ဦး</td>
            <td class="text-right">{{en2mm($totalCurrentSalaryDay)}}</td>
            <td class="text-right">{{en2mm($totalActualCurrentSalary)}}</td>
            <td class="text-right">{{en2mm($totalAddition)}}</td>
            <td class="text-right">{{en2mm($totalSalary)}}</td>
            <td></td>
        </tr> --}}
        @php
        $totalCurrentSalaryDay = 0;
        $totalActualCurrentSalary = 0;
        $totalAddition = 0;
        $totalSalary = 0;
           @endphp
          @foreach($salaries as $salary)
          <tr>
              <td>{{en2mm($loop->index+1)}}</td>
              <td>{{$salary->staff->name}}</td>
              <td>{{$salary->division?->name}}</td>
              <td> {{en2mm($salary->current_salary_day)}}</td>
              @php
              $totalCurrentSalaryDay += $salary->current_salary_day;
              @endphp
              <td>{{en2mm($salary->current_salary)}}</td>
              @php
              $totalActualCurrentSalary += $salary->current_salary;
               @endphp
              <td>{{en2mm($salary->addition)}}</td>
              @php
              $totalAddition += $salary->addition;
              @endphp
              <td>  {{en2mm($salary->current_salary+$salary->addition)}}</td>
              @php
              $totalSalary += $salary->current_salary+$salary->addition;
              @endphp
              <td></td>
              <td></td>
          </tr>
          @endforeach
          <tr class="font-bold">
              <td></td>
              <td colspan="2">စုစုပေါင်း({{ en2mm($staffCount) }}) ဦး</td>
              
              <td>{{en2mm($totalCurrentSalaryDay)}}</td>
              <td>{{en2mm($totalActualCurrentSalary)}}</td>
              <td>{{en2mm($totalAddition)}}</td>
              <td>{{en2mm($totalSalary)}}</td>
              <td></td>
              <td></td>
          </tr>
    </tbody>
</table>

</body>
</html>

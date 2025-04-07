<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Staff Salary</title>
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
            <th colspan="7" style="font-weight:bold;">
                ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{ $menPowers->firstWhere('id', $selectedMenPower)?->name }}
            </th> 
        </tr>
        <tr>
            <th colspan="7" style="font-weight:bold;">
                အဖွဲ့အစည်း-ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                ဝန်ကြီးဌာနအမည်-ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
            </th> 
        </tr>
    </table>
        

        <table>
            <thead>
                <tr>
                    <th rowspan="2">အမှတ်<br>စဥ်</th>
                    <th rowspan="2">လစာနှုန်း(ကျပ်)</th>
                    <th colspan="3">
                        ခန့်ပြီးအင်အား<br>{{ $budgetYear ?? '' }}
                        <br>{{ formatDMYmm($monthNumber) }}
                    </th>
                    <th rowspan="2">
                        <br>{{ formatDMYmm($monthNumber) }} ရက်နေ့တွင်<br>အမှန်တကယ်ထုတ်ပေး<br>ရမည့်လစာငွေ<br>(ကျပ်သန်း)
                    </th>
                    <th rowspan="2">မှတ်ချက်</th>
                </tr>
              
                <tr>
                    <th>ကျား</th>
                    <th>မ</th>
                    <th>ပေါင်း</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>၁</td>
                    <td>၂</td>
                    <td>၃</td>
                    <td>၄</td>
                    <td>၅</td>
                    <td>၆</td>
                    <td>၇</td>
                </tr>
                @if ($selectedMenPower == 1)
                    @php
                        $start = 1;

                    @endphp
                    @php
                        $totalfirstsalary = 0;
                    @endphp
                    @foreach ($first_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}
                            </td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }}
                            </td>
                            <td>
                                {{ en2mm($payscale->staff->count()) }}
                            </td>

                            @foreach ($first_office_salaries as $salary)
                                @php
                                    $totalfirstsalary += $salary->yangon;
                                @endphp
                                <td>
                                    {{ en2mm($totalfirstsalary) }}
                                </td>
                            @endforeach

                            <td></td>
                        </tr>
                    @endforeach



                    @php
                        $totalsecondsalary = 0;
                    @endphp
                    @foreach ($second_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($second_office_salaries as $salary)
                                @php
                                    $totalsecondsalary += $salary->yangon;
                                @endphp

                                <td>{{ en2mm($totalsecondsalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach

                    @php
                        $totalthirdsalary = 0;
                    @endphp
                    @foreach ($third_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($third_office_salaries as $salary)
                                @php
                                    $totalthirdsalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totalthirdsalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach


                    @php
                        $totalfourthsalary = 0;
                    @endphp

                    @foreach ($fourth_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>

                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}
                            </td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }}
                            </td>
                            <td>
                                {{ en2mm($payscale->staff->count()) }}
                            </td>

                            @foreach ($fourth_office_salaries as $salary)
                                @php
                                    $totalfourthsalary += $salary->yangon;
                                @endphp
                                <td>
                                    {{ en2mm($totalfourthsalary) }}
                                </td>
                            @endforeach

                            <td></td>
                        </tr>
                    @endforeach



                    @php
                        $totalfifthsalary = 0;
                    @endphp
                    @foreach ($fifth_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>

                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($fifth_office_salaries as $salary)
                                @php
                                    $totalfifthsalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totalfifthsalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach


                    @php
                        $totalsixsalary = 0;
                    @endphp
                    @foreach ($six_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>

                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($six_office_salaries as $salary)
                                @php
                                    $totalsixsalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totalsixsalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach
                    @php
                        $totalOfficerSalary = 0;
                    @endphp
                    @php
                        $totalOfficerSalary +=
                            $totalfirstsalary +
                            $totalsecondsalary +
                            $totalthirdsalary +
                            $totalfourthsalary +
                            $totalfifthsalary +
                            $totalsixsalary;
                    @endphp

                    <tr>
                        <td></td>
                        <td>
                            အရာထမ်းစုစုပေါင်း</td>

                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}

                        </td>
                        <td>{{ en2mm($totalOfficerSalary) }}
                        </td>
                        <td>
                        </td>
                    </tr>


                    @php
                        $totalsevensalary = 0;
                    @endphp
                    @foreach ($seven_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($seven_office_salaries as $salary)
                                @php
                                    $totalsevensalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totalsevensalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach

                    @php
                        $totaleightsalary = 0;
                    @endphp
                    @foreach ($eight_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($eight_office_salaries as $salary)
                                @php
                                    $totaleightsalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totaleightsalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach


                    @php
                        $totalninesalary = 0;
                    @endphp
                    @foreach ($nine_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>

                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($nine_office_salaries as $salary)
                                @php
                                    $totalninesalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totalninesalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach

                    @php
                        $totaltensalary = 0;
                    @endphp
                    @foreach ($ten_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($ten_office_salaries as $salary)
                                @php
                                    $totaltensalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totaltensalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach

                    @php
                        $totalelevensalary = 0;
                    @endphp
                    @foreach ($eleven_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($eleven_office_salaries as $salary)
                                @php
                                    $totalelevensalary += $salary->yangon;

                                @endphp
                                <td>{{ en2mm($totalelevensalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach


                    @php
                        $totaltwelvesalary = 0;
                    @endphp
                    @foreach ($twelve_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($twelve_office_salaries as $salary)
                                @php
                                    $totaltwelvesalary += $salary->yangon;
                                @endphp
                                <td>{{ en2mm($totaltwelvesalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach
                    @php
                        $totalEmployeeSalary = 0;
                        $totalEmployeeSalary +=
                            $totalsevensalary +
                            $totaleightsalary +
                            $totalninesalary +
                            $totaltensalary +
                            $totalelevensalary +
                            $totaltwelvesalary;
                    @endphp
                    <tr>
                        <td></td>
                        <td>
                            အမှုထမ်းစုစုပေါင်း</td>

                        <td>
                            {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>

                        <td>
                            {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}

                        </td>
                        <td> {{ en2mm($totalEmployeeSalary) }}
                        </td>
                        <td>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            စုစုပေါင်း</td>

                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>

                        <td>
                        {{ en2mm($totalOfficerSalary+$totalEmployeeSalary)}}
                        </td>
                        <td>
                        </td>
                    </tr>
                @endif
                @if ($selectedMenPower == 2)
                    @php
                        $totalthirteensalary = 0;
                    @endphp
                    @foreach ($thirteen_payscales as $index => $payscale)
                        <tr>
                            <td>{{ en2mm($index + 1) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td>
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td> {{ en2mm($payscale->staff->count()) }} </td>


                            @foreach ($thirteen_office_salaries as $salary)
                                @php
                                    $totalthirteensalary +=
                                        $salary->ho +
                                        $salary->yangon +
                                        $salary->npt +
                                        $salary->mdy +
                                        $salary->shan +
                                        $salary->mon +
                                        $salary->aya +
                                        $salary->sagaing +
                                        $salary->tanintharyi +
                                        $salary->kayin +
                                        $salary->bago +
                                        $salary->magway +
                                        $salary->kayar +
                                        $salary->kachin +
                                        $salary->rakhine +
                                        $salary->chin;

                                @endphp
                                <td>{{ en2mm($totalthirteensalary) }}
                                </td>
                            @endforeach
                            <td>

                            </td>

                        </tr>
                    @endforeach



                    <tr>
                        <td></td>
                        <td>
                            စုစုပေါင်း</td>

                        <td>
                            {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        <td>
                            {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        @php
                            $totallabourStaff = 0;
                        @endphp
                        @php
                            $totallabourStaff += $totalthirteensalary;
                        @endphp

                        <td>{{ en2mm($totallabourStaff) }}
                        </td>
                        <td>
                        </td>
                    </tr>

                @endif

                @if ($selectedMenPower == 1)
                    <tr>
                        <td></td>
                        <td>(၁လအတွက်လစာစရိတ်(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>

                        </td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁နှစ်အတွက်လစာစရိတ်(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>

                        </td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁လအတွက်ချီးမြှင့်ငွေ(ကျပ်သန်း))</td>
                        <td> </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁နှစ်အတွက်ချီးမြှင့်ငွေ(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁လအတွက်ဒေသစရိတ်(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁နှစ်အတွက်ဒေသစရိတ်(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁လအတွက်ထောက်ပံကြေး(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>


                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td>(၁နှစ်အတွက်ထောက်ပံကြေး(ကျပ်သန်း))</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
</body>
</html>

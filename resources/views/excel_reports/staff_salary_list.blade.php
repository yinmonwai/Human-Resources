<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Staff Salary List</title>
    <style type="text/css">
        
        body {
           
            font-size: 13px;
        }

        h1,
        h2 {
            font-size: 14px;
            text-align: center;
            margin-bottom: 8px;
        }

        h1 {
            margin-bottom: 4px;
        }

        .table-container {
            width: 100%;
            margin: 0 auto;
            border-collapse: collapse;
            font-size: 12px;
            text-align: center;
        }

        .table-container th,
        .table-container td {
            border: 1px solid black;
            padding: 4px;
        }

        .table-container th {
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
        <table class="">
            <tr>
                <th colspan="10" style="font-weight:bold;">
                    နိုင်ငံတော်စီမံအုပ်ချုပ်ရေးကောင်စီလက်ထက်<br>ရင်းနှီးမြှုပ်နှံမှုနှင့်
            နိုင်ငံခြားစီးပွားဆက်သွယ်‌ရေးဝန်ကြီးဌာန၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန၏
                </th> 
            </tr>
            <tr>
                <th colspan="10" style="font-weight:bold;">
                    လစာ၊ ဘွဲ့အလိုက် ချီးမြှင့်ငွေနှင့်
                အခြားချီးမြှင့်ငွေ/စရိတ်များ ရရှိသည့်<br>ဝန်ထမ်းဦးရေနှင့် စုစုပေါင်း လစာစရိတ်စာရင်းချုပ်({{ formatDMYmm($monthNumber)}})
                </th>
            </tr>
            
        </table>
        <table class="table-container">
            <thead>
                <tr>
                    <th>စဥ်</th>
                    <th>လစာနှုန်း</th>
                    <th>ရာထူးအဆင့်</th>
                    <th>ခွင့်ပြု</th>
                    <th>ခန့်ပြီး</th>
                    <th>လစာ</th>
                    <th>ဘွဲ့အလိုက်<br>ချီးမြှင့်ငွေ</th>
                    <th>အခြားချီးမြှင့်ငွေ/စရိတ်များ</th>
                    <th>ဒေသစရိတ်</th>
                    <th>လစာနှင့်<br>စရိတ်ပေါင်း</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $start=1;
                    @endphp
                    @php
                        $totalhighsalary1 = 0;
                    @endphp
                    @foreach ($first_payscales as $payscale)
                        <tr>
                            <td>{{en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>{{ $payscale->ranks[0]->name }} </td>
                            <td>{{ en2mm($payscale->allowed_qty) }}</td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($first_office_salaries as $salary)
                                <td>

                                    @php
                                        $totalhighsalary1 +=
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
                                    <div>
                                        <span>
                                            {{ en2mm($totalhighsalary1) }}</span>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ en2mm($totalhighsalary1) }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    @php
                        $totalhighsalary2 = 0;
                    @endphp

                    @foreach ($second_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>{{ $payscale->ranks[0]->name }} </td>
                            <td>{{ en2mm($payscale->allowed_qty) }}</td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($second_office_salaries as $salary)
                                <td>
                                    @php
                                        $totalhighsalary2 +=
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
                                    <div>
                                        <span>
                                            {{ en2mm($totalhighsalary2) }}</span>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ en2mm($totalhighsalary2) }}</td>
                            @endforeach
                        </tr>
                    @endforeach


                    @php
                        $totalhighsalary3 = 0;
                    @endphp

                    @foreach ($third_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>{{ $payscale->ranks[0]->name }} </td>
                            <td>{{ en2mm($payscale->allowed_qty) }}</td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($third_office_salaries as $salary)
                                <td>
                                    @php
                                        $totalhighsalary3 +=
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
                                    <div>
                                        <span>
                                            {{ en2mm($totalhighsalary3) }}</span>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ en2mm($totalhighsalary3) }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    @php
                        $totalhighsalary4 = 0;
                    @endphp

                    @foreach ($fourth_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>{{ $payscale->ranks[0]->name }} </td>
                            <td>{{ en2mm($payscale->allowed_qty) }}</td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($fourth_office_salaries as $salary)
                                <td>
                                    @php
                                        $totalhighsalary4 +=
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
                                    <div>
                                        <span>
                                            {{ en2mm($totalhighsalary4) }}</span>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ en2mm($totalhighsalary4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    @php
                        $totalhighsalary5 = 0;
                    @endphp

                    @foreach ($fifth_payscales as $payscale)
                        <tr>
                            <td>{{ en2mm($start++) }}</td>
                            <td>{{ $payscale->name }}</td>
                            <td>{{ $payscale->ranks[0]->name }} </td>
                            <td>{{ en2mm($payscale->allowed_qty) }}</td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($fifth_office_salaries as $salary)
                                <td>
                                    @php
                                        $totalhighsalary5 +=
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
                                    <div>
                                        <span>
                                            {{ en2mm($totalhighsalary5) }}</span>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ en2mm($totalhighsalary5) }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    @php
                    $totalhighsalary6 = 0;
                @endphp

                @foreach ($six_payscales as $payscale)
                    <tr>
                        <td>{{ en2mm($start++) }}</td>
                        <td>{{ $payscale->name }}</td>
                        <td>{{ $payscale->ranks[0]->name }} </td>
                        <td>{{ en2mm($payscale->allowed_qty) }}</td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                        @foreach ($six_office_salaries as $salary)
                            <td>
                                @php
                                    $totalhighsalary6 +=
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
                                <div>
                                    <span>
                                        {{ en2mm($totalhighsalary6) }}</span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>{{ en2mm($totalhighsalary6) }}</td>
                        @endforeach
                    </tr>
                @endforeach 
                @php
                $totalOfficerSalary = 0; 
                $totalOfficerSalary += $totalhighsalary1 + $totalhighsalary2 + $totalhighsalary3 + $totalhighsalary4 + $totalhighsalary5 + $totalhighsalary6;
            @endphp
            
                <tr>
                    <td></td>
                    <td>
                        အရာထမ်းစုစုပေါင်း</td>
                    <td>-</td>
                    <td>
                        {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')) }}
                    </td>
                    <td>
                        {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td>{{en2mm($totalOfficerSalary)}}
                    </td>
                    <td>

                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>{{en2mm($totalOfficerSalary)}}
                    </td>
                </tr> 
                @php
                $totalhighsalary7 = 0;
            @endphp

            @foreach ($seven_payscales as $payscale)
                <tr>
                    <td>{{ en2mm($start++) }}</td>
                    <td>{{ $payscale->name }}</td>
                    <td>{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                    <td>{{ en2mm($payscale->allowed_qty) }}</td>
                    <td>{{ en2mm($payscale->staff->count()) }}</td>
                    @foreach ($seven_office_salaries as $salary)
                        <td>
                            @php
                                $totalhighsalary7 +=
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
                            <div>
                                <span>
                                    {{ en2mm($totalhighsalary7) }}</span>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>{{ en2mm($totalhighsalary7) }}</td>
                    @endforeach
                </tr>
            @endforeach 


            @php
            $totalhighsalary8 = 0;
        @endphp

        @foreach ($eight_payscales as $payscale)
            <tr>
                <td>{{ en2mm($start++) }}</td>
                <td>{{ $payscale->name }}</td>
                <td>{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td>{{ en2mm($payscale->allowed_qty) }}</td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($eight_office_salaries as $salary)
                    <td>
                        @php
                            $totalhighsalary8 +=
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
                        <div>
                            <span>
                                {{ en2mm($totalhighsalary8) }}</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ en2mm($totalhighsalary8) }}</td>
                @endforeach
            </tr>
        @endforeach 

        @php
            $totalhighsalary9 = 0;
        @endphp

        @foreach ($nine_payscales as $payscale)
            <tr>
                <td>{{ en2mm($start++) }}</td>
                <td>{{ $payscale->name }}</td>
                <td>{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td>{{ en2mm($payscale->allowed_qty) }}</td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($nine_office_salaries as $salary)
                    <td>
                        @php
                            $totalhighsalary9 +=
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
                        <div>
                            <span>
                                {{ en2mm($totalhighsalary9) }}</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ en2mm($totalhighsalary9) }}</td>
                @endforeach
            </tr>
        @endforeach
        
        @php
            $totalhighsalary10 = 0;
        @endphp

        @foreach ($ten_payscales as $payscale)
            <tr>
                <td>{{ en2mm($start++) }}</td>
                <td>{{ $payscale->name }}</td>
                <td>{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td>{{ en2mm($payscale->allowed_qty) }}</td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($ten_office_salaries as $salary)
                    <td>
                        @php
                            $totalhighsalary10 +=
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
                        <div>
                            <span>
                                {{ en2mm($totalhighsalary10) }}</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ en2mm($totalhighsalary10) }}</td>
                @endforeach
            </tr>
        @endforeach

        @php
            $totalhighsalary11 = 0;
        @endphp

        @foreach ($eleven_payscales as $payscale)
            <tr>
                <td>{{ en2mm($start++) }}</td>
                <td>{{ $payscale->name }}</td>
                <td>{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td>{{ en2mm($payscale->allowed_qty) }}</td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($eleven_office_salaries as $salary)
                    <td>
                        @php
                            $totalhighsalary11 +=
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
                        <div>
                            <span>
                                {{ en2mm($totalhighsalary11) }}</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ en2mm($totalhighsalary11) }}</td>
                @endforeach
            </tr>
        @endforeach


        @php
            $totalhighsalary12 = 0;
        @endphp

        @foreach ($twelve_payscales as $payscale)
            <tr>
                <td>{{ en2mm($start++) }}</td>
                <td>{{ $payscale->name }}</td>
                <td>{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td>{{ en2mm($payscale->allowed_qty) }}</td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($twelve_office_salaries as $salary)
                    <td>
                        @php
                            $totalhighsalary12 +=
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
                        <div>
                            <span>
                                {{ en2mm($totalhighsalary12) }}</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ en2mm($totalhighsalary12) }}</td>
                @endforeach
            </tr>
        @endforeach


        @php
                $totalEmployeeSalary = 0; 
                $totalEmployeeSalary += $totalhighsalary7 + $totalhighsalary8 + $totalhighsalary9 + $totalhighsalary10 + $totalhighsalary11 + $totalhighsalary12;
            @endphp
            
                <tr>
                    <td></td>
                    <td>
                        အမှုထမ်းစုစုပေါင်း</td>
                    <td>-</td>
                    <td>
                        {{ en2mm($seven_payscales->sum('allowed_qty') + $eight_payscales->sum('allowed_qty')+($nine_payscales->sum('allowed_qty'))+$ten_payscales->sum('allowed_qty')+$eleven_payscales->sum('allowed_qty')+$twelve_payscales->sum('allowed_qty')) }}
                    </td>
                    <td>
                        {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td>{{en2mm($totalEmployeeSalary)}}
                    </td>
                    <td>

                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>{{en2mm($totalEmployeeSalary)}}
                    </td>
                </tr> 
                    <tr>
                        <td></td>
                        <td>
                            စုစုပေါင်း</td>
                        <td>-</td>
                        <td>
                            {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }} 
                        </td>
                        <td>
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                        </td>
                        <td>{{en2mm($totalEmployeeSalary+$totalOfficerSalary)}}
                        </td>
                        <td>

                        </td>
                        <td>
                        </td>
                        <td>
                        </td>
                        <td>{{en2mm($totalEmployeeSalary+$totalOfficerSalary)}}
                        </td>
                    </tr> 
                    <tr>
                        <td></td>
                        <td>ထောက်ပံ့ကြေး</td>
                        <td>-</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
            </tbody>
        </table>
    
</body>

</html>

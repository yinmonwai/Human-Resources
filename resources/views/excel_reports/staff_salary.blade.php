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
                <th colspan="8" style="font-weight:bold;">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ် ၊ {{ $monthName }} လ 
                </th> 
            </tr>
            <tr>
                <th colspan="8" style="font-weight:bold;">
                    ဝန်ထမ်းအင်အား နှင့် လစာထုတ်ပေးမှုအခြေအနေ
                </th> 
            </tr>
        </table>
        

        <table>
            <thead>
                <tr>
                    <th rowspan="2">စဥ်</th>
                    <th rowspan="2">လစာနှုန်း</th>
                    <th colspan="6">({{ en2mm($monthNumber)}} ရက်နေ့ရှိအင်အားစာရင်း)
                    </th>
                </tr>
                <tr>
                    <th>ဖွဲ့စည်းပုံခွင့်ပြုအင်အား</th>
                    <th>ခန့်ထားအင်အား</th>
                    <th>မိမိဌာနမှ
                        လစာကျခံပြီး<br>အခြားဌာနမှ<br>တွဲဖက်အင်အား</th>
                    <th>မိမိဌာနမှ
                        လစာ<br>ကျခံခြင်းမရှိပဲအခြား<br>ဌာနသို့တွဲဖက်အင်အား</th>
                    <th>လစာထုတ်ပေးအင်အား</th>
                    <th>အမှန်တကယ်<br>ထုတ်ပေးခဲ့သည့်<br>လစာ(ကျပ်သန်း)
                    </th>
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
                        <td>{{ en2mm($payscale->allowed_qty) }}</td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                        
                            <td>

                               
                                
                            </td>
                            <td></td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                           
                           
                         @foreach ($first_office_salaries as $salary)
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
                        <td>{{ en2mm($payscale->allowed_qty) }}</td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                      
                            <td>
                                
                                
                            </td>
                            <td></td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($second_office_salaries as $salary)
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
                        <td>{{ en2mm($payscale->allowed_qty) }}</td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                       
                            <td>
                                
                                
                            </td>
                            <td></td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($third_office_salaries as $salary)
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
                        <td>{{ en2mm($payscale->allowed_qty) }}</td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                     
                            <td>
                               
                               
                            </td>
                            <td></td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($fourth_office_salaries as $salary)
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
                        <td>{{ en2mm($payscale->allowed_qty) }}</td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                      
                            <td>
                                
                                
                            </td>
                            <td></td>
                            <td>{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($fifth_office_salaries as $salary)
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
                    
                    <td>{{ en2mm($payscale->allowed_qty) }}</td>
                    <td>{{ en2mm($payscale->staff->count()) }}</td>
                    
                        <td>
                            
                            
                        </td>
                       
                        <td></td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                        @foreach ($six_office_salaries as $salary)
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
                        <td>{{ en2mm($totalhighsalary6) }}</td>
                    @endforeach
                </tr>
            @endforeach 
            @php
            $totalOfficerSalary = 0; 
            $totalOfficerSalary += $totalhighsalary1 + $totalhighsalary2 + $totalhighsalary3 + $totalhighsalary4 + $totalhighsalary5 + $totalhighsalary6;
        @endphp
        
            <tr>
                <td class="border border-black p-2 font-semibold"></td>
                <td class="border border-black p-2 font-semibold">
                    အရာထမ်းစုစုပေါင်း</td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')) }}
                </td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())) }}
                </td>
                <td class="border border-black p-2 font-semibold">
                </td>
                <td class="border border-black p-2 font-semibold">

                </td>
                <td class="border border-black p-2 font-semibold"> {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())) }}
                </td>
                <td class="border border-black p-2 font-semibold">{{en2mm($totalOfficerSalary)}}
                </td>
            </tr> 
            @php
            $totalhighsalary7 = 0;
        @endphp

        @foreach ($seven_payscales as $payscale)
            <tr>
                <td>{{ en2mm($start++) }}</td>
                <td>{{ $payscale->name }}</td>
                <td>{{ en2mm($payscale->allowed_qty) }}</td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
              
                    <td>
                       
                        
                    </td>
                    <td></td>
                    <td>{{ en2mm($payscale->staff->count()) }}</td>
                    @foreach ($seven_office_salaries as $salary)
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
            <td>{{ en2mm($payscale->allowed_qty) }}</td>
            <td>{{ en2mm($payscale->staff->count()) }}</td>
          
                <td>
                    
                    
                </td>
                <td></td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($eight_office_salaries as $salary)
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
            <td>{{ en2mm($payscale->allowed_qty) }}</td>
            <td>{{ en2mm($payscale->staff->count()) }}</td>
           
                <td>
                   
                    
                </td>
                <td></td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($nine_office_salaries as $salary)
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
            <td>{{ en2mm($payscale->allowed_qty) }}</td>
            <td>{{ en2mm($payscale->staff->count()) }}</td>
           
                <td>
                   
                </td>
                <td></td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($ten_office_salaries as $salary)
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
            <td>{{ en2mm($payscale->allowed_qty) }}</td>
            <td>{{ en2mm($payscale->staff->count()) }}</td>
            
                <td>
                    
                    
                </td>
              
                <td></td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($eleven_office_salaries as $salary)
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
            <td>{{ en2mm($payscale->allowed_qty) }}</td>
            <td>{{ en2mm($payscale->staff->count()) }}</td>
          
                <td>
                    
                   
                </td>
                <td></td>
                <td>{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($twelve_office_salaries as $salary)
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
                <td>
                    {{ en2mm($seven_payscales->sum('allowed_qty') + $eight_payscales->sum('allowed_qty')+($nine_payscales->sum('allowed_qty'))+$ten_payscales->sum('allowed_qty')+$eleven_payscales->sum('allowed_qty')+$twelve_payscales->sum('allowed_qty')) }}
                </td>
                <td>
                    {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                </td>
                <td>

                </td>
                <td>
                </td>
                <td>
                    {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                </td>
                <td>{{en2mm($totalEmployeeSalary)}}
                </td>
            </tr> 
                <tr>
                    <td></td>
                    <td>
                        စုစုပေါင်း</td>
                    <td>
                        {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }} 
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    
                    <td>

                    </td>
                    <td>
                    </td>
                    <td>{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td>{{en2mm($totalEmployeeSalary+$totalOfficerSalary)}}
                    </td>
                </tr> 

                @php
                $totalhighsalary13 = 0;
            @endphp
    
            @foreach ($thirteen_payscales as $payscale)
                <tr>
                    <td></td>
                    <td>နေ့စား</td>
                    <td>{{ en2mm($payscale->allowed_qty) }}</td>
                    <td>{{ en2mm($payscale->staff->count()) }}</td>
                  
                        <td>
                            
                           
                        </td>
                        <td></td>
                        <td>{{ en2mm($payscale->staff->count()) }}</td>
                        @foreach ($thirteen_office_salaries as $salary)
                        @php
                                $totalhighsalary13 +=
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
                        <td>{{ en2mm($totalhighsalary13) }}</td>
                    @endforeach
                </tr>
            @endforeach
            @php
            $totallabour = 0;
        @endphp
        
        @php
            $totallabour += $totalhighsalary13;
        @endphp
        
            <tr>
                <td></td>
                <td>
                    စုစုပေါင်း</td>
                <td>
                    {{ en2mm($thirteen_payscales->sum('allowed_qty')) }}
                </td>
                <td>
                    {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->count())) }}
                </td>
                <td>
                </td>
                <td>

                </td>
                <td> {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->count())) }}
                </td>
                <td>{{en2mm($totallabour)}}
                </td>
            </tr> 


               
                <tr>
                    <td></td>
                    <td>ထောက်ပံ့ကြေး(အမြဲတမ်း)</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td></td>
                    <td>ထောက်ပံ့ကြေး(နေ့စား)</td>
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

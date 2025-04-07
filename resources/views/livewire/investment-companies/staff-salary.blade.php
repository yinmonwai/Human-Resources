<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br> 
            <h1 class="font-bold text-center text-base mb-3">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                {{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ် ၊ {{ $monthName }} လ <br>ဝန်ထမ်းအင်အား နှင့် လစာထုတ်ပေးမှုအခြေအနေ</h1>

            <input type="month" wire:model.live="selectedMonth" class="mb-4">
            <table class="md:w-full mb-4">
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black text-center p-2">စဥ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">လစာနှုန်း</th>
                        <th colspan="6" class="border border-black text-center p-2">({{ formatDMYmm($monthNumber)}} ရက်နေ့ရှိအင်အားစာရင်း)
                        </th>
                    </tr>
                    <tr>
                        <th class="border border-black text-center p-2">ဖွဲ့စည်းပုံခွင့်ပြုအင်အား</th>
                        <th class="border border-black text-center p-2">ခန့်ထားအင်အား</th>
                        <th class="border border-black text-center p-2">မိမိဌာနမှ
                            လစာကျခံပြီး<br>အခြားဌာနမှ<br>တွဲဖက်အင်အား</th>
                        <th class="border border-black text-center p-2">မိမိဌာနမှ
                            လစာ<br>ကျခံခြင်းမရှိပဲအခြား<br>ဌာနသို့တွဲဖက်အင်အား</th>
                        <th class="border border-black text-center p-2">လစာထုတ်ပေးအင်အား</th>
                        <th class="border border-black text-center p-2">အမှန်တကယ်<br>ထုတ်ပေးခဲ့သည့်<br>လစာ(ကျပ်သန်း)
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2">၁</td>
                        <td class="border border-black text-center p-2">၂</td>
                        <td class="border border-black text-center p-2">၃</td>
                        <td class="border border-black text-center p-2">၄</td>
                        <td class="border border-black text-center p-2">၅</td>
                        <td class="border border-black text-center p-2">၆</td>
                        <td class="border border-black text-center p-2">၇</td>
                        <td class="border border-black text-center p-2">၈</td>
                    </tr>
                
                    

            @php
                    $start=1;
                    @endphp
                    @php
                        $totalhighsalary1 = 0;
                    @endphp
                    @foreach ($first_payscales as $payscale)
                        <tr>
                            <td class="border border-black p-2">{{en2mm($start++) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                            
                                <td class="border border-black p-2">

                                   
                                    
                                </td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                               
                               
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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary1) }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    @php
                        $totalhighsalary2 = 0;
                    @endphp

                    @foreach ($second_payscales as $payscale)
                        <tr>
                            <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                          
                                <td class="border border-black p-2">
                                    
                                    
                                </td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary2) }}</td>
                            @endforeach
                        </tr>
                    @endforeach


                    @php
                        $totalhighsalary3 = 0;
                    @endphp

                    @foreach ($third_payscales as $payscale)
                        <tr>
                            <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                           
                                <td class="border border-black p-2">
                                    
                                    
                                </td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary3) }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    @php
                        $totalhighsalary4 = 0;
                    @endphp

                    @foreach ($fourth_payscales as $payscale)
                        <tr>
                            <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                         
                                <td class="border border-black p-2">
                                   
                                   
                                </td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    @php
                        $totalhighsalary5 = 0;
                    @endphp

                    @foreach ($fifth_payscales as $payscale)
                        <tr>
                            <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                          
                                <td class="border border-black p-2">
                                    
                                    
                                </td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary5) }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    @php
                    $totalhighsalary6 = 0;
                @endphp

                @foreach ($six_payscales as $payscale)
                    <tr>
                        <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                        <td class="border border-black p-2">{{ $payscale->name }}</td>
                        
                        <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                        <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                        
                            <td class="border border-black p-2">
                                
                                
                            </td>
                           
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                            <td class="border border-black p-2">{{ en2mm($totalhighsalary6) }}</td>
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
                    <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                    <td class="border border-black p-2">{{ $payscale->name }}</td>
                    <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                  
                        <td class="border border-black p-2">
                           
                            
                        </td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                        <td class="border border-black p-2">{{ en2mm($totalhighsalary7) }}</td>
                    @endforeach
                </tr>
            @endforeach 


            @php
            $totalhighsalary8 = 0;
        @endphp

        @foreach ($eight_payscales as $payscale)
            <tr>
                <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                <td class="border border-black p-2">{{ $payscale->name }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
              
                    <td class="border border-black p-2">
                        
                        
                    </td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                    <td class="border border-black p-2">{{ en2mm($totalhighsalary8) }}</td>
                @endforeach
            </tr>
        @endforeach 

        @php
            $totalhighsalary9 = 0;
        @endphp

        @foreach ($nine_payscales as $payscale)
            <tr>
                <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                <td class="border border-black p-2">{{ $payscale->name }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
               
                    <td class="border border-black p-2">
                       
                        
                    </td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                  
                    <td class="border border-black p-2">{{ en2mm($totalhighsalary9) }}</td>
                @endforeach
            </tr>
        @endforeach
        
        @php
            $totalhighsalary10 = 0;
        @endphp

        @foreach ($ten_payscales as $payscale)
            <tr>
                <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                <td class="border border-black p-2">{{ $payscale->name }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
               
                    <td class="border border-black p-2">
                       
                    </td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                    <td class="border border-black p-2">{{ en2mm($totalhighsalary10) }}</td>
                @endforeach
            </tr>
        @endforeach

        @php
            $totalhighsalary11 = 0;
        @endphp

        @foreach ($eleven_payscales as $payscale)
            <tr>
                <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                <td class="border border-black p-2">{{ $payscale->name }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                
                    <td class="border border-black p-2">
                        
                        
                    </td>
                  
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                    <td class="border border-black p-2">{{ en2mm($totalhighsalary11) }}</td>
                @endforeach
            </tr>
        @endforeach


        @php
            $totalhighsalary12 = 0;
        @endphp

        @foreach ($twelve_payscales as $payscale)
            <tr>
                <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                <td class="border border-black p-2">{{ $payscale->name }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
              
                    <td class="border border-black p-2">
                        
                       
                    </td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                    <td class="border border-black p-2">{{ en2mm($totalhighsalary12) }}</td>
                @endforeach
            </tr>
        @endforeach


        @php
                $totalEmployeeSalary = 0; 
                $totalEmployeeSalary += $totalhighsalary7 + $totalhighsalary8 + $totalhighsalary9 + $totalhighsalary10 + $totalhighsalary11 + $totalhighsalary12;
            @endphp
            
                <tr>
                    <td class="border border-black p-2 font-semibold"></td>
                    <td class="border border-black p-2 font-semibold">
                        အမှုထမ်းစုစုပေါင်း</td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($seven_payscales->sum('allowed_qty') + $eight_payscales->sum('allowed_qty')+($nine_payscales->sum('allowed_qty'))+$ten_payscales->sum('allowed_qty')+$eleven_payscales->sum('allowed_qty')+$twelve_payscales->sum('allowed_qty')) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">

                    </td>
                    <td class="border border-black p-2 font-semibold">
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">{{en2mm($totalEmployeeSalary)}}
                    </td>
                </tr> 
                    <tr>
                        <td class="border border-black p-2 font-semibold"></td>
                        <td class="border border-black p-2 font-semibold">
                            စုစုပေါင်း</td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }} 
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                        </td>
                        
                        <td class="border border-black p-2 font-semibold">

                        </td>
                        <td class="border border-black p-2 font-semibold">
                        </td>
                        <td class="border border-black p-2 font-semibold">{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">{{en2mm($totalEmployeeSalary+$totalOfficerSalary)}}
                        </td>
                    </tr> 

                    @php
                    $totalhighsalary13 = 0;
                @endphp
        
                @foreach ($thirteen_payscales as $payscale)
                    <tr>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2">နေ့စား</td>
                        <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                        <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                      
                            <td class="border border-black p-2">
                                
                               
                            </td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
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
                            <td class="border border-black p-2">{{ en2mm($totalhighsalary13) }}</td>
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
                    <td class="border border-black p-2 font-semibold"></td>
                    <td class="border border-black p-2 font-semibold">
                        စုစုပေါင်း</td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($thirteen_payscales->sum('allowed_qty')) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                    </td>
                    <td class="border border-black p-2 font-semibold">

                    </td>
                    <td class="border border-black p-2 font-semibold"> {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">{{en2mm($totallabour)}}
                    </td>
                </tr> 


                   
                    <tr>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2 font-semibold">ထောက်ပံ့ကြေး(အမြဲတမ်း)</td>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                    </tr>

                    <tr>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2 font-semibold">ထောက်ပံ့ကြေး(နေ့စား)</td>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                    </tr>

       

                </tbody>
            </table>

        </div>
    </div>
</div>

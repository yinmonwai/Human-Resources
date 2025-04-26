<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button><br><br> 
            <h1 class="font-bold text-center text-sm mb-2">
                ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                <br> {{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ်
            </h1>
            <h2 class="font-bold text-center text-sm mb-2">
                ရန်ကုန်ရုံးချုပ်ရှိဝန်ထမ်းများ၏ {{ $monthName }} လစာရင်း
            </h2>

            <input type="month" wire:model.live="selectedMonth" class="mb-4">
            <table class="md:w-full text-sm">
                <thead>
                    <tr>
                        <th class="border border-black text-center p-2">စဥ်</th>
                        <th class="border border-black text-center p-2">လစာနှုန်း</th>
                        <th class="border border-black text-center p-2">ရန်ကုန်</th>
                        <th class="border border-black text-center p-2">ရန်ကုန်တိုင်း</th>
                        <th class="border border-black text-center p-2">နေပြည်တော်</th>
                        <th class="border border-black text-center p-2">မန္တလေး</th>
                        <th class="border border-black text-center p-2">ရှမ်း</th>
                        <th class="border border-black text-center p-2">မွန်</th>
                        <th class="border border-black text-center p-2">ဧရာဝတီ</th>
                        <th class="border border-black text-center p-2">စစ်ကိုင်း</th>
                        <th class="border border-black text-center p-2">တနင်သာရီ</th>
                        <th class="border border-black text-center p-2">ကရင်</th>
                        <th class="border border-black text-center p-2">ပဲခူး</th>
                        <th class="border border-black text-center p-2">မကွေး</th>
                        <th class="border border-black text-center p-2">ကယား</th>
                        <th class="border border-black text-center p-2">ကချင်</th>
                        <th class="border border-black text-center p-2">ရခိုင်</th>
                        <th class="border border-black text-center p-2">ချင်း</th>
                        <th class="border border-black text-center p-2">စုစုပေါင်း</th>
                        <th class="border border-black text-center p-2">ချင်းဒေသစရိတ်</th>
                    </tr>
                </thead>
                <tbody>


                    @if ($selectedMonth)
                        @php
                            $start = 1;
                        @endphp


                        @php
                            $totalfirstsalary = 0;
                            $totalho1 = 0;
                            $totalyangon1 = 0;
                            $totalnpt1 = 0;
                            $totalmdy1 = 0;
                            $totalshan1 = 0;
                            $totalmon1 = 0;
                            $totalaya1 = 0;
                            $totalsagaing1 = 0;
                            $totaltanintharyi1 = 0;
                            $totalkayin1 = 0;
                            $totalbago1 = 0;
                            $totalmagway1 = 0;
                            $totalkayar1 = 0;
                            $totalkachin1 = 0;
                            $totalrakhine1 = 0;
                            $totalchin1 = 0;
                        @endphp

                        @foreach ($first_office_salaries as $salary)
                            @php
                                $totalho1 += $salary->ho;
                                $totalyangon1 += $salary->yangon;
                                $totalnpt1 += $salary->npt;
                                $totalmdy1 += $salary->mdy;
                                $totalshan1 += $salary->shan;
                                $totalmon1 += $salary->mon;
                                $totalaya1 += $salary->aya;
                                $totalsagaing1 += $salary->sagaing;
                                $totaltanintharyi1 += $salary->tanintharyi;
                                $totalkayin1 += $salary->kayin;
                                $totalbago1 += $salary->bago;
                                $totalmagway1 += $salary->magway;
                                $totalkayar1 += $salary->kayar;
                                $totalkachin1 += $salary->kachin;
                                $totalrakhine1 += $salary->rakhine;
                                $totalchin1 += $salary->chin;

                                $totalfirstsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2"></td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                         <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                          
                            <td class="border border-black text-right p-2">
                                @foreach($first_payscales as $payscale)
                                {{en2mm($payscale->staff->count())}}
                                @endforeach
                            </td>
                           
                            <td class="border border-black text-right p-2"> {{ en2mm($firstcount1)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount2)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount3)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount4)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount5)}}
                            </td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount6)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount7)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount8)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount9)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount10)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount11)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount12)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount13)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count())+$firstcount1+$firstcount2+$firstcount3+$firstcount4+$firstcount5+$firstcount6+$firstcount7+$firstcount8+$firstcount9+$firstcount10+$firstcount11+$firstcount12+$firstcount13+$firstcount14+$firstcount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr> 



                        
                        @php
                            $totalsecondsalary = 0;
                            $totalho2 = 0;
                            $totalyangon2 = 0;
                            $totalnpt2 = 0;
                            $totalmdy2 = 0;
                            $totalshan2 = 0;
                            $totalmon2 = 0;
                            $totalaya2 = 0;
                            $totalsagaing2 = 0;
                            $totaltanintharyi2 = 0;
                            $totalkayin2 = 0;
                            $totalbago2 = 0;
                            $totalmagway2 = 0;
                            $totalkayar2 = 0;
                            $totalkachin2 = 0;
                            $totalrakhine2 = 0;
                            $totalchin2 = 0;
                        @endphp

                        @foreach ($second_office_salaries as $salary)
                            @php
                                $totalho2 += $salary->ho;
                                $totalyangon2 += $salary->yangon;
                                $totalnpt2 += $salary->npt;
                                $totalmdy2 += $salary->mdy;
                                $totalshan2 += $salary->shan;
                                $totalmon2 += $salary->mon;
                                $totalaya2 += $salary->aya;
                                $totalsagaing2 += $salary->sagaing;
                                $totaltanintharyi2 += $salary->tanintharyi;
                                $totalkayin2 += $salary->kayin;
                                $totalbago2 += $salary->bago;
                                $totalmagway2 += $salary->magway;
                                $totalkayar2 += $salary->kayar;
                                $totalkachin2 += $salary->kachin;
                                $totalrakhine2 += $salary->rakhine;
                                $totalchin2 += $salary->chin;

                                $totalsecondsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalsecondsalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                            
                        @endforeach

                         <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                          
                            <td class="border border-black text-right p-2">
                                @foreach($second_payscales as $payscale)
                                {{en2mm($payscale->staff->count())}}
                                @endforeach
                            </td>
                         
                            <td class="border border-black text-right p-2">{{en2mm($secondcount1)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($secondcount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount10)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($secondcount11)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($secondcount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($secondcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($second_payscales->sum(fn($scale) => $scale->staff->count())+$secondcount1+$secondcount2+$secondcount3+$secondcount4+$secondcount5+$secondcount6+$secondcount7+$secondcount8+$secondcount9+$secondcount10+$secondcount11+$secondcount12+$secondcount13+$secondcount14+$secondcount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr> 
                        


                        @php
                            $totalthirdsalary = 0;
                            $totalho3 = 0;
                            $totalyangon3 = 0;
                            $totalnpt3 = 0;
                            $totalmdy3 = 0;
                            $totalshan3 = 0;
                            $totalmon3 = 0;
                            $totalaya3 = 0;
                            $totalsagaing3 = 0;
                            $totaltanintharyi3 = 0;
                            $totalkayin3 = 0;
                            $totalbago3 = 0;
                            $totalmagway3 = 0;
                            $totalkayar3 = 0;
                            $totalkachin3 = 0;
                            $totalrakhine3 = 0;
                            $totalchin3 = 0;
                        @endphp

                        @foreach ($third_office_salaries as $salary)
                            @php
                                $totalho3 += $salary->ho;
                                $totalyangon3 += $salary->yangon;
                                $totalnpt3 += $salary->npt;
                                $totalmdy3 += $salary->mdy;
                                $totalshan3 += $salary->shan;
                                $totalmon3 += $salary->mon;
                                $totalaya3 += $salary->aya;
                                $totalsagaing3 += $salary->sagaing;
                                $totaltanintharyi3 += $salary->tanintharyi;
                                $totalkayin3 += $salary->kayin;
                                $totalbago3 += $salary->bago;
                                $totalmagway3 += $salary->magway;
                                $totalkayar3 += $salary->kayar;
                                $totalkachin3 += $salary->kachin;
                                $totalrakhine3 += $salary->rakhine;
                                $totalchin3 += $salary->chin;

                                $totalthirdsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalthirdsalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach

                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($third_payscales as $payscale)
                                {{en2mm($payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{en2mm($thirdcount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirdcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($third_payscales->sum(fn($scale) => $scale->staff->count())+$thirdcount1+$thirdcount2+$thirdcount3+$thirdcount4+$thirdcount5+$thirdcount6+$thirdcount7+$thirdcount8+$thirdcount9+$thirdcount10+$thirdcount11+$thirdcount12+$thirdcount13+$thirdcount14+$thirdcount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        @php
                            $totalfourthsalary = 0;
                            $totalho4 = 0;
                            $totalyangon4 = 0;
                            $totalnpt4 = 0;
                            $totalmdy4 = 0;
                            $totalshan4 = 0;
                            $totalmon4 = 0;
                            $totalaya4 = 0;
                            $totalsagaing4 = 0;
                            $totaltanintharyi4 = 0;
                            $totalkayin4 = 0;
                            $totalbago4 = 0;
                            $totalmagway4 = 0;
                            $totalkayar4 = 0;
                            $totalkachin4 = 0;
                            $totalrakhine4 = 0;
                            $totalchin4 = 0;
                        @endphp

                        @foreach ($fourth_office_salaries as $salary)
                            @php
                                $totalho4 += $salary->ho;
                                $totalyangon4 += $salary->yangon;
                                $totalnpt4 += $salary->npt;
                                $totalmdy4 += $salary->mdy;
                                $totalshan4 += $salary->shan;
                                $totalmon4 += $salary->mon;
                                $totalaya4 += $salary->aya;
                                $totalsagaing4 += $salary->sagaing;
                                $totaltanintharyi4 += $salary->tanintharyi;
                                $totalkayin4 += $salary->kayin;
                                $totalbago4 += $salary->bago;
                                $totalmagway4 += $salary->magway;
                                $totalkayar4 += $salary->kayar;
                                $totalkachin4 += $salary->kachin;
                                $totalrakhine4 += $salary->rakhine;
                                $totalchin4 += $salary->chin;

                                $totalthirdsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalfourthsalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach

                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($fourth_payscales as $payscale)
                                {{en2mm($payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{en2mm($fourthcount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourthcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fourthcount1+$fourthcount2+$fourthcount3+$fourthcount4+$fourthcount5+$fourthcount6+$fourthcount7+$fourthcount8+$fourthcount9+$fourthcount10+$fourthcount11+$fourthcount12+$fourthcount13+$fourthcount14+$fourthcount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        @php
                            $totalfifthsalary = 0;
                            $totalho5 = 0;
                            $totalyangon5 = 0;
                            $totalnpt5 = 0;
                            $totalmdy5 = 0;
                            $totalshan5 = 0;
                            $totalmon5 = 0;
                            $totalaya5 = 0;
                            $totalsagaing5 = 0;
                            $totaltanintharyi5 = 0;
                            $totalkayin5 = 0;
                            $totalbago5 = 0;
                            $totalmagway5 = 0;
                            $totalkayar5 = 0;
                            $totalkachin5 = 0;
                            $totalrakhine5 = 0;
                            $totalchin5 = 0;
                        @endphp

                        @foreach ($fifth_office_salaries as $salary)
                            @php
                                $totalho5 += $salary->ho;
                                $totalyangon5 += $salary->yangon;
                                $totalnpt5 += $salary->npt;
                                $totalmdy5 += $salary->mdy;
                                $totalshan5 += $salary->shan;
                                $totalmon5 += $salary->mon;
                                $totalaya5 += $salary->aya;
                                $totalsagaing5 += $salary->sagaing;
                                $totaltanintharyi5 += $salary->tanintharyi;
                                $totalkayin5 += $salary->kayin;
                                $totalbago5 += $salary->bago;
                                $totalmagway5 += $salary->magway;
                                $totalkayar5 += $salary->kayar;
                                $totalkachin5 += $salary->kachin;
                                $totalrakhine5 += $salary->rakhine;
                                $totalchin5 += $salary->chin;

                                $totalfifthsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalfifthsalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">
                                @foreach($five_payscales as $payscale)
                                {{en2mm($payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($fivecount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($five_payscales->sum(fn($scale) => $scale->staff->count())+$fivecount1+$fivecount2+$fivecount3+$fivecount4+$fivecount5+$fivecount6+$fivecount7+$fivecount8+$fivecount9+$fivecount10+$fivecount11+$fivecount12+$fivecount13+$fivecount14+$fivecount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        @php
                            $totalsixsalary = 0;
                            $totalho6 = 0;
                            $totalyangon6 = 0;
                            $totalnpt6 = 0;
                            $totalmdy6 = 0;
                            $totalshan6 = 0;
                            $totalmon6 = 0;
                            $totalaya6 = 0;
                            $totalsagaing6 = 0;
                            $totaltanintharyi6 = 0;
                            $totalkayin6 = 0;
                            $totalbago6 = 0;
                            $totalmagway6 = 0;
                            $totalkayar6 = 0;
                            $totalkachin6 = 0;
                            $totalrakhine6 = 0;
                            $totalchin6 = 0;
                        @endphp

                        @foreach ($six_office_salaries as $salary)
                            @php
                                $totalho6 += $salary->ho;
                                $totalyangon6 += $salary->yangon;
                                $totalnpt6 += $salary->npt;
                                $totalmdy6 += $salary->mdy;
                                $totalshan6 += $salary->shan;
                                $totalmon6 += $salary->mon;
                                $totalaya6 += $salary->aya;
                                $totalsagaing6 += $salary->sagaing;
                                $totaltanintharyi6 += $salary->tanintharyi;
                                $totalkayin6 += $salary->kayin;
                                $totalbago6 += $salary->bago;
                                $totalmagway6 += $salary->magway;
                                $totalkayar6 += $salary->kayar;
                                $totalkachin6 += $salary->kachin;
                                $totalrakhine6 += $salary->rakhine;
                                $totalchin6 += $salary->chin;

                                $totalsixsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalsixsalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($six_payscales as $payscale)
                                {{en2mm($payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount4)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($sixcount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sixcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($six_payscales->sum(fn($scale) => $scale->staff->count())+$sixcount1+$sixcount2+$sixcount3+$sixcount4+$sixcount5+$sixcount6+$sixcount7+$sixcount8+$sixcount9+$sixcount10+$sixcount11+$sixcount12+$sixcount13+$sixcount14+$fivecount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>
                    
                     
                        @php
                            $finaltotalho = 0;
                            $finaltotalyangon = 0;
                            $finaltotalnpt = 0;
                            $finaltotalmdy = 0;
                            $finaltotalshan = 0;
                            $finaltotalmon = 0;
                            $finaltotalaya = 0;
                            $finaltotalsagaing = 0;
                            $finaltotaltanintharyi = 0;
                            $finaltotalkayin = 0;
                            $finaltotalbago = 0;
                            $finaltotalmagway = 0;
                            $finaltotalkayar = 0;
                            $finaltotalkachin = 0;
                            $finaltotalrakhine = 0;
                            $finaltotalchin = 0;
                            $finalOfficer = 0;
                        @endphp

                        @php
                            $finaltotalho += $totalho1 + $totalho2 + $totalho3 + $totalho4 + $totalho5 + $totalho6;
                            $finaltotalyangon +=
                                $totalyangon1 +
                                $totalyangon2 +
                                $totalyangon3 +
                                $totalyangon4 +
                                $totalyangon5 +
                                $totalyangon6;
                            $finaltotalnpt +=
                                $totalnpt1 + $totalnpt2 + $totalnpt3 + $totalnpt4 + $totalnpt5 + $totalnpt6;
                            $finaltotalmdy +=
                                $totalmdy1 + $totalmdy2 + $totalmdy3 + $totalmdy4 + $totalmdy5 + $totalmdy6;
                            $finaltotalshan +=
                                $totalshan1 + $totalshan2 + $totalshan3 + $totalshan4 + $totalshan5 + $totalshan6;
                            $finaltotalmon +=
                                $totalmon1 + $totalmon2 + $totalmon3 + $totalmon4 + $totalmon5 + $totalmon6;
                            $finaltotalaya +=
                                $totalaya1 + $totalaya2 + $totalaya3 + $totalaya4 + $totalaya5 + $totalaya6;
                            $finaltotalsagaing +=
                                $totalsagaing1 +
                                $totalsagaing2 +
                                $totalsagaing3 +
                                $totalsagaing4 +
                                $totalsagaing5 +
                                $totalsagaing6;
                            $finaltotaltanintharyi +=
                                $totaltanintharyi1 +
                                $totaltanintharyi2 +
                                $totaltanintharyi3 +
                                $totaltanintharyi4 +
                                $totaltanintharyi5 +
                                $totaltanintharyi6;
                            $finaltotalkayin +=
                                $totalkayin1 + $totalkayin2 + $totalkayin3 + $totalkayin4 + $totalkayin5 + $totalkayin6;
                            $finaltotalbago +=
                                $totalbago1 + $totalbago2 + $totalbago3 + $totalbago4 + $totalbago5 + $totalbago6;
                            $finaltotalmagway +=
                                $totalmagway1 +
                                $totalmagway2 +
                                $totalmagway3 +
                                $totalmagway4 +
                                $totalmagway5 +
                                $totalmagway6;
                            $finaltotalkayar +=
                                $totalkayar1 + $totalkayar2 + $totalkayar3 + $totalkayar4 + $totalkayar5 + $totalkayar6;
                            $finaltotalkachin +=
                                $totalkachin1 +
                                $totalkachin2 +
                                $totalkachin3 +
                                $totalkachin4 +
                                $totalkachin5 +
                                $totalkachin6;
                            $finaltotalrakhine +=
                                $totalrakhine1 +
                                $totalrakhine2 +
                                $totalrakhine3 +
                                $totalrakhine4 +
                                $totalrakhine5 +
                                $totalrakhine6;
                            $finaltotalchin +=
                                $totalchin1 + $totalchin2 + $totalchin3 + $totalchin4 + $totalchin5 + $totalchin6;
                            $finalOfficer +=
                                $finaltotalho +
                                $finaltotalyangon +
                                $finaltotalnpt +
                                $finaltotalmdy +
                                $finaltotalshan +
                                $finaltotalmon +
                                $finaltotalaya +
                                $finaltotalsagaing +
                                $finaltotaltanintharyi +
                                $finaltotalkayin +
                                $finaltotalbago +
                                $finaltotalmagway +
                                $finaltotalkayar +
                                $finaltotalkachin +
                                $finaltotalrakhine +
                                $finaltotalchin;

                        @endphp

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalho) }}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($finaltotalyangon) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalnpt) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalmdy) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalshan) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalmon) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalaya) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalsagaing) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotaltanintharyi) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalkayin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalbago) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalmagway) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalkayar) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalkachin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finaltotalrakhine) }}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($finaltotalchin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalOfficer) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">စုစုပေါင်းအရာထမ်း</td>
                            <td class="border border-black text-right p-2">{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count())+$second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$five_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count()))}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount1+$secondcount1+$thirdcount1+$fourthcount1+$fivecount1+$sixcount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount2+$secondcount2+$thirdcount2+$fourthcount2+$fivecount2+$sixcount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount3+$secondcount3+$thirdcount3+$fourthcount3+$fivecount3+$sixcount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount4+$secondcount4+$thirdcount4+$fourthcount4+$fivecount4+$sixcount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount5+$secondcount5+$thirdcount5+$fourthcount5+$fivecount5+$sixcount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount6+$secondcount6+$thirdcount6+$fourthcount6+$fivecount6+$sixcount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount7+$secondcount7+$thirdcount7+$fourthcount7+$fivecount7+$sixcount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount8+$secondcount8+$thirdcount8+$fourthcount8+$fivecount8+$sixcount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount9+$secondcount9+$thirdcount9+$fourthcount9+$fivecount9+$sixcount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount10+$secondcount10+$thirdcount10+$fourthcount10+$fivecount10+$sixcount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount11+$secondcount11+$thirdcount11+$fourthcount11+$fivecount11+$sixcount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount12+$secondcount12+$thirdcount12+$fourthcount12+$fivecount12+$sixcount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount13+$secondcount13+$thirdcount13+$fourthcount13+$fivecount13+$sixcount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount14+$secondcount14+$thirdcount14+$fourthcount14+$fivecount14+$sixcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount15+$secondcount15+$thirdcount15+$fourthcount15+$fivecount15+$sixcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count())+$second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$five_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$firstcount1+$secondcount1+$thirdcount1+$fourthcount1+$fivecount1+$sixcount1+$firstcount2+$secondcount2+$thirdcount2+$fourthcount2+$fivecount2+$sixcount2+$firstcount3+$secondcount3+$thirdcount3+$fourthcount3+$fivecount3+$sixcount3+$firstcount4+$secondcount4+$thirdcount4+$fourthcount4+$fivecount4+$sixcount4+$firstcount5+$secondcount5+$thirdcount5+$fourthcount5+$fivecount5+$sixcount5+$firstcount6+$secondcount6+$thirdcount6+$fourthcount6+$fivecount6+$sixcount6+$firstcount7+$secondcount7+$thirdcount7+$fourthcount7+$fivecount7+$sixcount7+$firstcount8+$secondcount8+$thirdcount8+$fourthcount8+$fivecount8+$sixcount8+$firstcount9+$secondcount9+$thirdcount9+$fourthcount9+$fivecount9+$sixcount9+$firstcount10+$secondcount10+$thirdcount10+$fourthcount10+$fivecount10+$sixcount10+$firstcount11+$secondcount11+$thirdcount11+$fourthcount11+$fivecount11+$sixcount11+$firstcount12+$secondcount12+$thirdcount12+$fourthcount12+$fivecount12+$sixcount12+$firstcount13+$secondcount13+$thirdcount13+$fourthcount13+$fivecount13+$sixcount13+$firstcount14+$secondcount14+$thirdcount14+$fourthcount14+$fivecount14+$sixcount14+$firstcount15+$secondcount15+$thirdcount15+$fourthcount15+$fivecount15+$sixcount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>



                        @php
                            $totalsevensalary = 0;
                            $totalho7 = 0;
                            $totalyangon7 = 0;
                            $totalnpt7 = 0;
                            $totalmdy7 = 0;
                            $totalshan7 = 0;
                            $totalmon7 = 0;
                            $totalaya7 = 0;
                            $totalsagaing7 = 0;
                            $totaltanintharyi7 = 0;
                            $totalkayin7 = 0;
                            $totalbago7 = 0;
                            $totalmagway7 = 0;
                            $totalkayar7 = 0;
                            $totalkachin7 = 0;
                            $totalrakhine7 = 0;
                            $totalchin7 = 0;
                        @endphp

                        @foreach ($seven_office_salaries as $salary)
                            @php
                                $totalho7 += $salary->ho;
                                $totalyangon7 += $salary->yangon;
                                $totalnpt7 += $salary->npt;
                                $totalmdy7 += $salary->mdy;
                                $totalshan7 += $salary->shan;
                                $totalmon7 += $salary->mon;
                                $totalaya7 += $salary->aya;
                                $totalsagaing7 += $salary->sagaing;
                                $totaltanintharyi7 += $salary->tanintharyi;
                                $totalkayin7 += $salary->kayin;
                                $totalbago7 += $salary->bago;
                                $totalmagway7 += $salary->magway;
                                $totalkayar7 += $salary->kayar;
                                $totalkachin7 += $salary->kachin;
                                $totalrakhine7 += $salary->rakhine;
                                $totalchin7 += $salary->chin;

                                $totalsevensalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalsevensalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">
                                @foreach($seven_payscales as $seven_payscale)
                                {{en2mm($seven_payscale->staff->count())}}
                                @endforeach
                            </td>
                            <td class="border border-black text-right p-2">{{en2mm($sevencount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count())+$sevencount1+$sevencount2+$sevencount3+$sevencount4+$sevencount5+$sevencount6+$sevencount7+$sevencount8+$sevencount9+$sevencount10+$sevencount11+$sevencount12+$sevencount13+$sevencount14+$sevencount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        @php
                            $totaleightsalary = 0;
                            $totalho8 = 0;
                            $totalyangon8 = 0;
                            $totalnpt8 = 0;
                            $totalmdy8 = 0;
                            $totalshan8 = 0;
                            $totalmon8 = 0;
                            $totalaya8 = 0;
                            $totalsagaing8 = 0;
                            $totaltanintharyi8 = 0;
                            $totalkayin8 = 0;
                            $totalbago8 = 0;
                            $totalmagway8 = 0;
                            $totalkayar8 = 0;
                            $totalkachin8 = 0;
                            $totalrakhine8 = 0;
                            $totalchin8 = 0;
                        @endphp

                        @foreach ($eight_office_salaries as $salary)
                            @php
                                $totalho8 += $salary->ho;
                                $totalyangon8 += $salary->yangon;
                                $totalnpt8 += $salary->npt;
                                $totalmdy8 += $salary->mdy;
                                $totalshan8 += $salary->shan;
                                $totalmon8 += $salary->mon;
                                $totalaya8 += $salary->aya;
                                $totalsagaing8 += $salary->sagaing;
                                $totaltanintharyi8 += $salary->tanintharyi;
                                $totalkayin8 += $salary->kayin;
                                $totalbago8 += $salary->bago;
                                $totalmagway8 += $salary->magway;
                                $totalkayar8 += $salary->kayar;
                                $totalkachin8 += $salary->kachin;
                                $totalrakhine8 += $salary->rakhine;
                                $totalchin8 += $salary->chin;

                                $totaleightsalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totaleightsalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2"> @foreach($eight_payscales as $eight_payscale)
                                {{en2mm($eight_payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eightcount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eight_payscales->sum(fn($scale) => $scale->staff->count())+$eightcount1+$eightcount2+$eightcount3+$eightcount4+$eightcount5+$eightcount6+$eightcount7+$eightcount8+$eightcount9+$eightcount10+$eightcount11+$eightcount12+$eightcount13+$eightcount14+$eightcount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        @php
                            $totalninesalary = 0;
                            $totalho9 = 0;
                            $totalyangon9 = 0;
                            $totalnpt9 = 0;
                            $totalmdy9 = 0;
                            $totalshan9 = 0;
                            $totalmon9 = 0;
                            $totalaya9 = 0;
                            $totalsagaing9 = 0;
                            $totaltanintharyi9 = 0;
                            $totalkayin9 = 0;
                            $totalbago9 = 0;
                            $totalmagway9 = 0;
                            $totalkayar9 = 0;
                            $totalkachin9 = 0;
                            $totalrakhine9 = 0;
                            $totalchin9 = 0;
                        @endphp

                        @foreach ($nine_office_salaries as $salary)
                            @php
                                $totalho9 += $salary->ho;
                                $totalyangon9 += $salary->yangon;
                                $totalnpt9 += $salary->npt;
                                $totalmdy9 += $salary->mdy;
                                $totalshan9 += $salary->shan;
                                $totalmon9 += $salary->mon;
                                $totalaya9 += $salary->aya;
                                $totalsagaing9 += $salary->sagaing;
                                $totaltanintharyi9 += $salary->tanintharyi;
                                $totalkayin9 += $salary->kayin;
                                $totalbago9 += $salary->bago;
                                $totalmagway9 += $salary->magway;
                                $totalkayar9 += $salary->kayar;
                                $totalkachin9 += $salary->kachin;
                                $totalrakhine9 += $salary->rakhine;
                                $totalchin9 += $salary->chin;

                                $totalninesalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalninesalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($nine_payscales as $nine_payscale)
                                {{en2mm($nine_payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ninecount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($nine_payscales->sum(fn($scale) => $scale->staff->count())+$ninecount1+$ninecount2+$ninecount3+$ninecount4+$ninecount5+$ninecount6+$ninecount7+$ninecount8+$ninecount9+$ninecount10+$ninecount11+$ninecount12+$ninecount13+$ninecount14+$ninecount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        @php
                            $totaltensalary = 0;
                            $totalho10 = 0;
                            $totalyangon10 = 0;
                            $totalnpt10 = 0;
                            $totalmdy10 = 0;
                            $totalshan10 = 0;
                            $totalmon10 = 0;
                            $totalaya10 = 0;
                            $totalsagaing10 = 0;
                            $totaltanintharyi10 = 0;
                            $totalkayin10 = 0;
                            $totalbago10 = 0;
                            $totalmagway10 = 0;
                            $totalkayar10 = 0;
                            $totalkachin10 = 0;
                            $totalrakhine10 = 0;
                            $totalchin10 = 0;
                        @endphp

                        @foreach ($ten_office_salaries as $salary)
                            @php
                                $totalho10 += $salary->ho;
                                $totalyangon10 += $salary->yangon;
                                $totalnpt10 += $salary->npt;
                                $totalmdy10 += $salary->mdy;
                                $totalshan10 += $salary->shan;
                                $totalmon10 += $salary->mon;
                                $totalaya10 += $salary->aya;
                                $totalsagaing10 += $salary->sagaing;
                                $totaltanintharyi10 += $salary->tanintharyi;
                                $totalkayin10 += $salary->kayin;
                                $totalbago10 += $salary->bago;
                                $totalmagway10 += $salary->magway;
                                $totalkayar10 += $salary->kayar;
                                $totalkachin10 += $salary->kachin;
                                $totalrakhine10 += $salary->rakhine;
                                $totalchin10 += $salary->chin;

                                $totaltensalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totaltensalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($ten_payscales as $ten_payscale)
                                {{en2mm($ten_payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($tencount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($ten_payscales->sum(fn($scale) => $scale->staff->count())+$tencount1+$tencount2+$tencount3+$tencount4+$tencount5+$tencount6+$tencount7+$tencount8+$tencount9+$tencount10+$tencount11+$tencount12+$tencount13+$tencount14+$tencount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        @php
                            $totalelevensalary = 0;
                            $totalho11 = 0;
                            $totalyangon11 = 0;
                            $totalnpt11 = 0;
                            $totalmdy11 = 0;
                            $totalshan11 = 0;
                            $totalmon11 = 0;
                            $totalaya11 = 0;
                            $totalsagaing11 = 0;
                            $totaltanintharyi11 = 0;
                            $totalkayin11 = 0;
                            $totalbago11 = 0;
                            $totalmagway11 = 0;
                            $totalkayar11 = 0;
                            $totalkachin11 = 0;
                            $totalrakhine11 = 0;
                            $totalchin11 = 0;
                        @endphp

                        @foreach ($eleven_office_salaries as $salary)
                            @php
                                $totalho11 += $salary->ho;
                                $totalyangon11 += $salary->yangon;
                                $totalnpt11 += $salary->npt;
                                $totalmdy11 += $salary->mdy;
                                $totalshan11 += $salary->shan;
                                $totalmon11 += $salary->mon;
                                $totalaya11 += $salary->aya;
                                $totalsagaing11 += $salary->sagaing;
                                $totaltanintharyi11 += $salary->tanintharyi;
                                $totalkayin11 += $salary->kayin;
                                $totalbago11 += $salary->bago;
                                $totalmagway11 += $salary->magway;
                                $totalkayar11 += $salary->kayar;
                                $totalkachin11 += $salary->kachin;
                                $totalrakhine11 += $salary->rakhine;
                                $totalchin11 += $salary->chin;

                                $totalelevensalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalelevensalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($eleven_payscales as $eleven_payscale)
                                {{en2mm($eleven_payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($elevencount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($eleven_payscales->sum(fn($scale) => $scale->staff->count())+$elevencount1+$elevencount2+$elevencount3+$elevencount4+$elevencount5+$elevencount6+$elevencount7+$elevencount8+$elevencount9+$elevencount10+$elevencount11+$elevencount12+$elevencount13+$elevencount14+$elevencount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        @php
                            $totaltwelvesalary = 0;
                            $totalho12 = 0;
                            $totalyangon12 = 0;
                            $totalnpt12 = 0;
                            $totalmdy12 = 0;
                            $totalshan12 = 0;
                            $totalmon12 = 0;
                            $totalaya12 = 0;
                            $totalsagaing12 = 0;
                            $totaltanintharyi12 = 0;
                            $totalkayin12 = 0;
                            $totalbago12 = 0;
                            $totalmagway12 = 0;
                            $totalkayar12 = 0;
                            $totalkachin12 = 0;
                            $totalrakhine12 = 0;
                            $totalchin12 = 0;
                        @endphp

                        @foreach ($twelve_office_salaries as $salary)
                            @php
                                $totalho12 += $salary->ho;
                                $totalyangon12 += $salary->yangon;
                                $totalnpt12 += $salary->npt;
                                $totalmdy12 += $salary->mdy;
                                $totalshan12 += $salary->shan;
                                $totalmon12 += $salary->mon;
                                $totalaya12 += $salary->aya;
                                $totalsagaing12 += $salary->sagaing;
                                $totaltanintharyi12 += $salary->tanintharyi;
                                $totalkayin12 += $salary->kayin;
                                $totalbago12 += $salary->bago;
                                $totalmagway12 += $salary->magway;
                                $totalkayar12 += $salary->kayar;
                                $totalkachin12 += $salary->kachin;
                                $totalrakhine12 += $salary->rakhine;
                                $totalchin12 += $salary->chin;

                                $totaltwelvesalary +=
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

                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($start++) }}</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totaltwelvesalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">@foreach($twelve_payscales as $twelve_payscale)
                                {{en2mm($twelve_payscale->staff->count())}}
                                @endforeach</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelvecount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($twelve_payscales->sum(fn($scale) => $scale->staff->count())+$twelvecount1+$twelvecount2+$twelvecount3+$twelvecount4+$twelvecount5+$twelvecount6+$twelvecount7+$twelvecount8+$twelvecount9+$twelvecount10+$twelvecount11+$twelvecount12+$twelvecount13+$twelvecount14+$twelvecount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>



                        @php
                            $finalEmployeeho = 0;
                            $finalEmployeeyangon = 0;
                            $finalEmployeenpt = 0;
                            $finalEmployeemdy = 0;
                            $finalEmployeeshan = 0;
                            $finalEmployeemon = 0;
                            $finalEmployeeaya = 0;
                            $finalEmployeesagaing = 0;
                            $finalEmployeetanintharyi = 0;
                            $finalEmployeekayin = 0;
                            $finalEmployeebago = 0;
                            $finalEmployeemagway = 0;
                            $finalEmployeekayar = 0;
                            $finalEmployeekachin = 0;
                            $finalEmployeerakhine = 0;
                            $finalEmployeechin = 0;
                            $finalEmployee = 0;
                        @endphp

                        @php
                            $finalEmployeeho +=
                                $totalho7 + $totalho8 + $totalho9 + $totalho10 + $totalho11 + $totalho12;
                            $finalEmployeeyangon +=
                                $totalyangon7 +
                                $totalyangon8 +
                                $totalyangon9 +
                                $totalyangon10 +
                                $totalyangon11 +
                                $totalyangon12;
                            $finalEmployeenpt +=
                                $totalnpt7 + $totalnpt8 + $totalnpt9 + $totalnpt10 + $totalnpt11 + $totalnpt12;
                            $finalEmployeemdy +=
                                $totalmdy7 + $totalmdy8 + $totalmdy9 + $totalmdy10 + $totalmdy11 + $totalmdy12;
                            $finalEmployeeshan +=
                                $totalshan7 + $totalshan8 + $totalshan9 + $totalshan10 + $totalshan11 + $totalshan12;
                            $finalEmployeemon +=
                                $totalmon7 + $totalmon8 + $totalmon9 + $totalmon10 + $totalmon11 + $totalmon12;
                            $finalEmployeeaya +=
                                $totalaya7 + $totalaya8 + $totalaya9 + $totalaya10 + $totalaya11 + $totalaya12;
                            $finalEmployeesagaing +=
                                $totalsagaing7 +
                                $totalsagaing8 +
                                $totalsagaing9 +
                                $totalsagaing10 +
                                $totalsagaing11 +
                                $totalsagaing12;
                            $finalEmployeetanintharyi +=
                                $totaltanintharyi7 +
                                $totaltanintharyi8 +
                                $totaltanintharyi9 +
                                $totaltanintharyi10 +
                                $totaltanintharyi11 +
                                $totaltanintharyi12;
                            $finalEmployeekayin +=
                                $totalkayin7 +
                                $totalkayin8 +
                                $totalkayin9 +
                                $totalkayin10 +
                                $totalkayin11 +
                                $totalkayin12;
                            $finalEmployeebago +=
                                $totalbago7 + $totalbago8 + $totalbago9 + $totalbago10 + $totalbago11 + $totalbago12;
                            $finalEmployeemagway +=
                                $totalmagway7 +
                                $totalmagway8 +
                                $totalmagway9 +
                                $totalmagway10 +
                                $totalmagway11 +
                                $totalmagway12;
                            $finalEmployeekayar +=
                                $totalkayar7 +
                                $totalkayar8 +
                                $totalkayar9 +
                                $totalkayar10 +
                                $totalkayar11 +
                                $totalkayar12;

                            $finalEmployeekachin +=
                                $totalkachin7 +
                                $totalkachin8 +
                                $totalkachin9 +
                                $totalkachin10 +
                                $totalkachin11 +
                                $totalkachin12;
                            $finalEmployeerakhine +=
                                $totalrakhine7 +
                                $totalrakhine8 +
                                $totalrakhine9 +
                                $totalrakhine10 +
                                $totalrakhine11 +
                                $totalrakhine12;

                            $finalEmployeechin +=
                                $totalchin7 + $totalchin8 + $totalchin9 + $totalchin10 + $totalchin11 + $totalchin12;
                            $finalEmployee +=
                                $finalEmployeeho +
                                $finalEmployeeyangon +
                                $finalEmployeenpt +
                                $finalEmployeemdy +
                                $finalEmployeeshan +
                                $finalEmployeemon +
                                $finalEmployeeaya +
                                $finalEmployeesagaing +
                                $finalEmployeetanintharyi +
                                $finalEmployeekayin +
                                $finalEmployeebago +
                                $finalEmployeemagway +
                                $finalEmployeekayar +
                                $finalEmployeekachin +
                                $finalEmployeerakhine +
                                $finalEmployeechin;

                        @endphp

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeeho) }}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($finalEmployeeyangon) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeenpt) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeemdy) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeeshan) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeemon) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeeaya) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeesagaing) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeetanintharyi) }}
                            </td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeekayin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeebago) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeemagway) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeekayar) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeekachin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployeerakhine) }}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($finalEmployeechin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($finalEmployee) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">စုစုပေါင်းအမှုထမ်း</td>
                            <td class="border border-black text-right p-2">{{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count())+$eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count()))}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount1+$eightcount1+$ninecount1+$tencount1+$elevencount1+$twelvecount1)}} </td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount2+$eightcount2+$ninecount2+$tencount2+$elevencount2+$twelvecount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount3+$eightcount3+$ninecount3+$tencount3+$elevencount3+$twelvecount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount4+$eightcount4+$ninecount4+$tencount4+$elevencount4+$twelvecount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount5+$eightcount5+$ninecount5+$tencount5+$elevencount5+$twelvecount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount6+$eightcount6+$ninecount6+$tencount6+$elevencount6+$twelvecount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount7+$eightcount7+$ninecount7+$tencount7+$elevencount7+$twelvecount7)}}</td>
                            <td class="border border-black text-right p-2">
                                {{ en2mm($sevencount8+$eightcount8+$ninecount8+$tencount8+$elevencount8+$twelvecount8)}}
                            </td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount9+$eightcount9+$ninecount9+$tencount9+$elevencount9+$twelvecount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount10+$eightcount10+$ninecount10+$tencount10+$elevencount10+$twelvecount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount11+$eightcount11+$ninecount11+$tencount11+$elevencount11+$twelvecount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount12+$eightcount12+$ninecount12+$tencount12+$elevencount12+$twelvecount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount13+$eightcount13+$ninecount13+$tencount13+$elevencount13+$twelvecount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount14+$eightcount14+$ninecount14+$tencount14+$elevencount14+$twelvecount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($sevencount15+$eightcount15+$ninecount15+$tencount15+$elevencount15+$twelvecount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count())+$eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())+$sevencount1+$eightcount1+$ninecount1+$tencount1+$elevencount1+$twelvecount1+$sevencount2+$eightcount2+$ninecount2+$tencount2+$elevencount2+$twelvecount2+$sevencount3+$eightcount3+$ninecount3+$tencount3+$elevencount3+$twelvecount3+$sevencount4+$eightcount4+$ninecount4+$tencount4+$elevencount4+$twelvecount4+$sevencount5+$eightcount5+$ninecount5+$tencount5+$elevencount5+$twelvecount5+$sevencount6+$eightcount6+$ninecount6+$tencount6+$elevencount6+$twelvecount6+$sevencount7+$eightcount7+$ninecount7+$tencount7+$elevencount7+$twelvecount7+$sevencount8+$eightcount8+$ninecount8+$tencount8+$elevencount8+$twelvecount8+$sevencount9+$eightcount9+$ninecount9+$tencount9+$elevencount9+$twelvecount9+$sevencount10+$eightcount10+$ninecount10+$tencount10+$elevencount10+$twelvecount10+$sevencount11+$eightcount11+$ninecount11+$tencount11+$elevencount11+$twelvecount11+$sevencount12+$eightcount12+$ninecount12+$tencount12+$elevencount12+$twelvecount12+$sevencount13+$eightcount13+$ninecount13+$tencount13+$elevencount13+$twelvecount13+$sevencount14+$eightcount14+$ninecount14+$tencount14+$elevencount14+$twelvecount14+$sevencount15+$eightcount15+$ninecount15+$tencount15+$elevencount15+$twelvecount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        @php
                            $totalho = 0;
                            $totalyangon = 0;
                            $totalnpt = 0;
                            $totalmdy = 0;
                            $totalshan = 0;
                            $totalmon = 0;
                            $totalaya = 0;
                            $totalsagaing = 0;
                            $totaltanintharyi = 0;
                            $totalkayin = 0;
                            $totalbago = 0;
                            $totalmagway = 0;
                            $totalkayar = 0;
                            $totalkachin = 0;
                            $totalrakhine = 0;
                            $totalchin = 0;
                            $total = 0;
                        @endphp

                        @php
                            $totalho += $finaltotalho + $finalEmployeeho;
                            $totalyangon += $finaltotalyangon + $finalEmployeeyangon;
                            $totalnpt += $finaltotalnpt + $finalEmployeenpt;
                            $totalmdy += $finaltotalmdy + $finalEmployeemdy;
                            $totalshan += $finaltotalshan + $finalEmployeeshan;
                            $totalmon += $finaltotalmon + $finalEmployeemon;
                            $totalaya += $finaltotalaya + $finalEmployeeaya;
                            $totalsagaing += $finaltotalsagaing + $finalEmployeesagaing;
                            $totaltanintharyi += $finaltotaltanintharyi + $finalEmployeetanintharyi;
                            $totalkayin += $finaltotalkayin + $finalEmployeekayin;
                            $totalbago += $finaltotalbago + $finalEmployeebago;
                            $totalmagway += $finaltotalmagway + $finalEmployeemagway;
                            $totalkayar += $finaltotalkayar + $finalEmployeekayar;

                            $totalkachin += $finaltotalkachin + $finalEmployeekachin;
                            $totalrakhine += $finaltotalrakhine + $finalEmployeerakhine;

                            $totalchin += $finaltotalchin + $finalEmployeechin;
                            $total +=
                                $totalho +
                                $totalyangon +
                                $totalnpt +
                                $totalmdy +
                                $totalshan +
                                $totalmon +
                                $totalaya +
                                $totalsagaing +
                                $totaltanintharyi +
                                $totalkayin +
                                $totalbago +
                                $totalmagway +
                                $totalkayar +
                                $totalkachin +
                                $totalrakhine +
                                $totalchin;

                        @endphp

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalho) }}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($totalyangon) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalnpt) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalmdy) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalshan) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalmon) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalaya) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalsagaing) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totaltanintharyi) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalkayin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalbago) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalmagway) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalkayar) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalkachin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($totalrakhine) }}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($totalchin) }}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($total) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>
                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">စုစုပေါင်း</td>
                            <td class="border border-black text-right p-2">{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count())+$second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$five_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count())+$eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count()))}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount1+$secondcount1+$thirdcount1+$fourthcount1+$fivecount1+$sixcount1+$sevencount1+$eightcount1+$ninecount1+$tencount1+$elevencount1+$twelvecount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount2+$secondcount2+$thirdcount2+$fourthcount2+$fivecount2+$sixcount2+$sevencount2+$eightcount2+$ninecount2+$tencount2+$elevencount2+$twelvecount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount3+$secondcount3+$thirdcount3+$fourthcount3+$fivecount3+$sixcount3+$sevencount3+$eightcount3+$ninecount3+$tencount3+$elevencount3+$twelvecount3)}}</td>
                            <td class="border border-black text-right p-2">{{en2mm($firstcount4+$secondcount4+$thirdcount4+$fourthcount4+$fivecount4+$sixcount4+$sevencount4+$eightcount4+$ninecount4+$tencount4+$elevencount4+$twelvecount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount5+$secondcount5+$thirdcount5+$fourthcount5+$fivecount5+$sixcount5+$sevencount5+$eightcount5+$ninecount5+$tencount5+$elevencount5+$twelvecount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount6+$secondcount6+$thirdcount6+$fourthcount6+$fivecount6+$sixcount6+$sevencount6+$eightcount6+$ninecount6+$tencount6+$elevencount6+$twelvecount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount7+$secondcount7+$thirdcount7+$fourthcount7+$fivecount7+$sixcount7+$sevencount7+$eightcount7+$ninecount7+$tencount7+$elevencount7+$twelvecount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount8+$secondcount8+$thirdcount8+$fourthcount8+$fivecount8+$sixcount8+$sevencount8+$eightcount8+$ninecount8+$tencount8+$elevencount8+$twelvecount8)}}
                            </td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount9+$secondcount9+$thirdcount9+$fourthcount9+$fivecount9+$sixcount9+$sevencount9+$eightcount9+$ninecount9+$tencount9+$elevencount9+$twelvecount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount10+$secondcount10+$thirdcount10+$fourthcount10+$fivecount10+$sixcount10+$sevencount10+$eightcount10+$ninecount10+$tencount10+$elevencount10+$twelvecount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount11+$secondcount11+$thirdcount11+$fourthcount11+$fivecount11+$sixcount11+$sevencount11+$eightcount11+$ninecount11+$tencount11+$elevencount11+$twelvecount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount12+$secondcount12+$thirdcount12+$fourthcount12+$fivecount12+$sixcount12+$sevencount12+$eightcount12+$ninecount12+$tencount12+$elevencount12+$twelvecount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount13+$secondcount13+$thirdcount13+$fourthcount13+$fivecount13+$sixcount13+$sevencount13+$eightcount13+$ninecount13+$tencount13+$elevencount13+$twelvecount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($firstcount14+$secondcount14+$thirdcount14+$fourthcount14+$fivecount14+$sixcount14+$sevencount14+$eightcount14+$ninecount14+$tencount14+$elevencount14+$twelvecount14)}}</td>
                            <td class="border border-black text-right p-2"> {{ en2mm($firstcount15+$secondcount15+$thirdcount15+$fourthcount15+$fivecount15+$sixcount15+$sevencount15+$eightcount15+$ninecount15+$tencount15+$elevencount15+$twelvecount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count())+$second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$five_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$firstcount1+$secondcount1+$thirdcount1+$fourthcount1+$fivecount1+$sixcount1+$firstcount2+$secondcount2+$thirdcount2+$fourthcount2+$fivecount2+$sixcount2+$firstcount3+$secondcount3+$thirdcount3+$fourthcount3+$fivecount3+$sixcount3+$firstcount4+$secondcount4+$thirdcount4+$fourthcount4+$fivecount4+$sixcount4+$firstcount5+$secondcount5+$thirdcount5+$fourthcount5+$fivecount5+$sixcount5+$firstcount6+$secondcount6+$thirdcount6+$fourthcount6+$fivecount6+$sixcount6+$firstcount7+$secondcount7+$thirdcount7+$fourthcount7+$fivecount7+$sixcount7+$firstcount8+$secondcount8+$thirdcount8+$fourthcount8+$fivecount8+$sixcount8+$firstcount9+$secondcount9+$thirdcount9+$fourthcount9+$fivecount9+$sixcount9+$firstcount10+$secondcount10+$thirdcount10+$fourthcount10+$fivecount10+$sixcount10+$firstcount11+$secondcount11+$thirdcount11+$fourthcount11+$fivecount11+$sixcount11+$firstcount12+$secondcount12+$thirdcount12+$fourthcount12+$fivecount12+$sixcount12+$firstcount13+$secondcount13+$thirdcount13+$fourthcount13+$fivecount13+$sixcount13+$firstcount14+$secondcount14+$thirdcount14+$fourthcount14+$fivecount14+$sixcount14+$firstcount15+$secondcount15+$thirdcount15+$fourthcount15+$fivecount15+$sixcount15+$seven_payscales->sum(fn($scale) => $scale->staff->count())+$eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())+$sevencount1+$eightcount1+$ninecount1+$tencount1+$elevencount1+$twelvecount1+$sevencount2+$eightcount2+$ninecount2+$tencount2+$elevencount2+$twelvecount2+$sevencount3+$eightcount3+$ninecount3+$tencount3+$elevencount3+$twelvecount3+$sevencount4+$eightcount4+$ninecount4+$tencount4+$elevencount4+$twelvecount4+$sevencount5+$eightcount5+$ninecount5+$tencount5+$elevencount5+$twelvecount5+$sevencount6+$eightcount6+$ninecount6+$tencount6+$elevencount6+$twelvecount6+$sevencount7+$eightcount7+$ninecount7+$tencount7+$elevencount7+$twelvecount7+$sevencount8+$eightcount8+$ninecount8+$tencount8+$elevencount8+$twelvecount8+$sevencount9+$eightcount9+$ninecount9+$tencount9+$elevencount9+$twelvecount9+$sevencount10+$eightcount10+$ninecount10+$tencount10+$elevencount10+$twelvecount10+$sevencount11+$eightcount11+$ninecount11+$tencount11+$elevencount11+$twelvecount11+$sevencount12+$eightcount12+$ninecount12+$tencount12+$elevencount12+$twelvecount12+$sevencount13+$eightcount13+$ninecount13+$tencount13+$elevencount13+$twelvecount13+$sevencount14+$eightcount14+$ninecount14+$tencount14+$elevencount14+$twelvecount14+$sevencount15+$eightcount15+$ninecount15+$tencount15+$elevencount15+$twelvecount15)}}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        @php
                            $totalthirteensalary = 0;
                            $totalho13 = 0;
                            $totalyangon13 = 0;
                            $totalnpt13 = 0;
                            $totalmdy13 = 0;
                            $totalshan13 = 0;
                            $totalmon13 = 0;
                            $totalaya13 = 0;
                            $totalsagaing13 = 0;
                            $totaltanintharyi13 = 0;
                            $totalkayin13 = 0;
                            $totalbago13 = 0;
                            $totalmagway13 = 0;
                            $totalkayar13 = 0;
                            $totalkachin13 = 0;
                            $totalrakhine13 = 0;
                            $totalchin13 = 0;
                        @endphp

                        @foreach ($thirteen_office_salaries as $salary)
                            @php
                                $totalho13 += $salary->ho;
                                $totalyangon13 += $salary->yangon;
                                $totalnpt13 += $salary->npt;
                                $totalmdy13 += $salary->mdy;
                                $totalshan13 += $salary->shan;
                                $totalmon13 += $salary->mon;
                                $totalaya13 += $salary->aya;
                                $totalsagaing13 += $salary->sagaing;
                                $totaltanintharyi13 += $salary->tanintharyi;
                                $totalkayin13 += $salary->kayin;
                                $totalbago13 += $salary->bago;
                                $totalmagway13 += $salary->magway;
                                $totalkayar13 += $salary->kayar;
                                $totalkachin13 += $salary->kachin;
                                $totalrakhine13 += $salary->rakhine;
                                $totalchin13 += $salary->chin;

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

                            <tr>
                                <td class="border border-black text-center p-2">နေ့စား</td>
                                <td class="border border-black text-left p-2">{{ $salary->payscale->name }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->ho) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->yangon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->npt) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mdy) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->shan) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->mon) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->aya) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->sagaing) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->tanintharyi) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->bago) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->magway) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kayar) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->kachin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->rakhine) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($salary->chin) }}</td>
                                <td class="border border-black text-right p-2">{{ en2mm($totalthirteensalary) }}</td>
                                <td class="border border-black text-right p-2"></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2">
                                @foreach($thirteen_payscales as $thirteen_payscale)
                                {{ en2mm($thirteen_payscale->staff->count())}}
                                @endforeach
                            </td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount1)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount2)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount3)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount4)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount5)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount6)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount7)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount8)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount9)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount10)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount11)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount12)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount13)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount14)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteencount15)}}</td>
                            <td class="border border-black text-right p-2">{{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->count())+$thirteencount1+$thirteencount2+$thirteencount3+$thirteencount4+$thirteencount5+$thirteencount6+$thirteencount7+$thirteencount8+$thirteencount9+$thirteencount10+$thirteencount11+$thirteencount12+$thirteencount13+$thirteencount14+$thirteencount15) }}</td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">နေ့စားထောက်ပံ့ကြေး</td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"> </td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"> </td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">နေ့စား(၅၈၀၀)နှုန်း</td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"> </td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">၁၂လ လစာ</td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"> </td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2">ထောက်ပံ့ကြေး</td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"> </td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-left p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"> </td>
                            <td class="border border-black text-right p-2"></td>
                            <td class="border border-black text-right p-2"></td>
                        </tr>
                    @endif
                </tbody>
            </table>

        </div>
    </div>
</div>

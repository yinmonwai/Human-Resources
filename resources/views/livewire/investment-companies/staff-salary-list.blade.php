<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <h1 class="text-center text-sm mb-2">
                နိုင်ငံတော်စီမံအုပ်ချုပ်ရေးကောင်စီလက်ထက်<br>ရင်းနှီးမြှုပ်နှံမှုနှင့်
                နိုင်ငံခြားစီးပွားဆက်သွယ်‌ရေးဝန်ကြီးဌာန၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန၏
            </h1>
            <h2 class="font-bold text-center text-sm mb-4">လစာ၊ ဘွဲ့အလိုက် ချီးမြှင့်ငွေနှင့်
                အခြားချီးမြှင့်ငွေ/စရိတ်များ ရရှိသည့်<br>ဝန်ထမ်းဦးရေနှင့် စုစုပေါင်း လစာစရိတ်စာရင်းချုပ်({{ formatDMYmm($monthNumber)}})
            </h2>
            <input type="month" wire:model.live="selectedMonth" class="mb-4">
            <table class="md:w-full font-bold text-sm">
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black text-center p-2">စဥ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">လစာနှုန်း</th>
                        <th rowspan="2" class="border border-black text-center p-2">ရာထူးအဆင့်</th>
                        <th colspan="2" class="border border-black text-center p-2">ဦးရေ</th>
                        <th rowspan="2" class="border border-black text-center p-2">လစာ</th>
                        <th rowspan="2" class="border border-black text-center p-2">ဘွဲ့အလိုက်<br>ချီးမြှင့်ငွေ</th>
                        <th rowspan="2" class="border border-black text-center p-2">အခြားချီးမြှင့်ငွေ/စရိတ်များ</th>
                        <th rowspan="2" class="border border-black text-center p-2">ဒေသစရိတ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">လစာနှင့်စရိတ်ပေါင်း</th>
                    </tr>
                    <tr>
                        <th class="border border-black text-center p-2">ခွင့်ပြု</th>
                        <th class="border border-black text-center p-2">ခန့်ပြီး</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-black text-center p-2">၁</td>
                        <td class="border border-black text-center p-2">၂</td>
                        <td class="border border-black text-center p-2">၃</td>
                        <td class="border border-black text-center p-2">၄</td>
                        <td class="border border-black text-center p-2">၅</td>
                        <td class="border border-black text-center p-2">၆</td>
                        <td class="border border-black text-center p-2">၇</td>
                        <td class="border border-black text-center p-2">၈</td>
                        <td class="border border-black text-center p-2">၁၁</td>
                        <td class="border border-black text-center p-2">၁၂=၆+၇+၈+၉+၁၀+၁၁</td>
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
                            <td class="border border-black p-2">{{ $payscale->ranks[0]->name }} </td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($first_office_salaries as $salary)
                                <td class="border border-black p-2">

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
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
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
                            <td class="border border-black p-2">{{ $payscale->ranks[0]->name }} </td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($second_office_salaries as $salary)
                                <td class="border border-black p-2">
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
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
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
                            <td class="border border-black p-2">{{ $payscale->ranks[0]->name }} </td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($third_office_salaries as $salary)
                                <td class="border border-black p-2">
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
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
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
                            <td class="border border-black p-2">{{ $payscale->ranks[0]->name }} </td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($fourth_office_salaries as $salary)
                                <td class="border border-black p-2">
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
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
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
                            <td class="border border-black p-2">{{ $payscale->ranks[0]->name }} </td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                            @foreach ($fifth_office_salaries as $salary)
                                <td class="border border-black p-2">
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
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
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
                        <td class="border border-black p-2">{{ $payscale->ranks[0]->name }} </td>
                        <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                        <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                        @foreach ($six_office_salaries as $salary)
                            <td class="border border-black p-2">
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
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
                            <td class="border border-black p-2"></td>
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
                    <td class="border border-black p-2 font-semibold">-</td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">{{en2mm($totalOfficerSalary)}}
                    </td>
                    <td class="border border-black p-2 font-semibold">

                    </td>
                    <td class="border border-black p-2 font-semibold">
                    </td>
                    <td class="border border-black p-2 font-semibold">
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
                    <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                    <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                    @foreach ($seven_office_salaries as $salary)
                        <td class="border border-black p-2">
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
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
                        <td class="border border-black p-2"></td>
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
                <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($eight_office_salaries as $salary)
                    <td class="border border-black p-2">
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
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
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
                <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($nine_office_salaries as $salary)
                    <td class="border border-black p-2">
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
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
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
                <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($ten_office_salaries as $salary)
                    <td class="border border-black p-2">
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
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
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
                <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($eleven_office_salaries as $salary)
                    <td class="border border-black p-2">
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
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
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
                <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}နှင့်အဆင့်တူ </td>
                <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                @foreach ($twelve_office_salaries as $salary)
                    <td class="border border-black p-2">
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
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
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
                    <td class="border border-black p-2 font-semibold">-</td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($seven_payscales->sum('allowed_qty') + $eight_payscales->sum('allowed_qty')+($nine_payscales->sum('allowed_qty'))+$ten_payscales->sum('allowed_qty')+$eleven_payscales->sum('allowed_qty')+$twelve_payscales->sum('allowed_qty')) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">{{en2mm($totalEmployeeSalary)}}
                    </td>
                    <td class="border border-black p-2 font-semibold">

                    </td>
                    <td class="border border-black p-2 font-semibold">
                    </td>
                    <td class="border border-black p-2 font-semibold">
                    </td>
                    <td class="border border-black p-2 font-semibold">{{en2mm($totalEmployeeSalary)}}
                    </td>
                </tr> 
                    <tr>
                        <td class="border border-black p-2 font-semibold"></td>
                        <td class="border border-black p-2 font-semibold">
                            စုစုပေါင်း</td>
                        <td class="border border-black p-2 font-semibold">-</td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty')+($third_payscales->sum('allowed_qty'))+$fourth_payscales->sum('allowed_qty')+$fifth_payscales->sum('allowed_qty')+$six_payscales->sum('allowed_qty')+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }} 
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count()) + $second_payscales->sum(fn($scale) => $scale->staff->count())+$third_payscales->sum(fn($scale) => $scale->staff->count())+$fourth_payscales->sum(fn($scale) => $scale->staff->count())+$fifth_payscales->sum(fn($scale) => $scale->staff->count())+$six_payscales->sum(fn($scale) => $scale->staff->count())+$seven_payscales->sum(fn($scale) => $scale->staff->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->count())+$nine_payscales->sum(fn($scale) => $scale->staff->count())+$ten_payscales->sum(fn($scale) => $scale->staff->count())+$eleven_payscales->sum(fn($scale) => $scale->staff->count())+$twelve_payscales->sum(fn($scale) => $scale->staff->count())) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">{{en2mm($totalEmployeeSalary+$totalOfficerSalary)}}
                        </td>
                        <td class="border border-black p-2 font-semibold">

                        </td>
                        <td class="border border-black p-2 font-semibold">
                        </td>
                        <td class="border border-black p-2 font-semibold">
                        </td>
                        <td class="border border-black p-2 font-semibold">{{en2mm($totalEmployeeSalary+$totalOfficerSalary)}}
                        </td>
                    </tr> 
                    <tr>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2 font-semibold">ထောက်ပံ့ကြေး</td>
                        <td class="border border-black  p-2 font-semibold">-</td>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2 font-semibold"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                        <td class="border border-black  p-2"></td>
                    </tr>

                </tbody>
            </table>
            <div class="mx-60 my-8">
                <div class="flex justify-end mb-2">
                    <p class="md:w-1/5 ">လက်မှတ်</p>
                    <p class="md:w-5 ">၊</p>
                    <p></p>
                </div>

                <div class="flex justify-end mb-2">
                    <p class="md:w-1/5 ">အမည်</p>
                    <p class="md:w-5 ">၊</p>
                    <p></p>
                </div>

                <div class="flex justify-end mb-2">
                    <p class="md:w-1/5 ">ရာထူး</p>
                    <p class="md:w-5 ">၊</p>
                    <p></p>
                </div>

                <div class="flex justify-end mb-2">
                    <p class="md:w-1/5 ">ဆက်သွယ်ရန်ဖုန်း</p>
                    <p class="md:w-5 ">၊</p>
                    <p></p>
                </div>
            </div>
        </div>
    </div>
</div>

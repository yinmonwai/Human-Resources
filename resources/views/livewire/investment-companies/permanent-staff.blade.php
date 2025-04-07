<div class="w-full">
    <div class="md:w-full h-[83vh] overflow-y-auto">
        <br>
        <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
        <br><br>

        <h1 class="font-bold text-center text-base my-2">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h1>
        <h2 class="text-center text-base mb-2">{{ $menPowers->firstWhere('id', $selectedMenPower)?->name }}</h2>
        <div class="flex justify-start space-x-4 mb-2 px-16">
            <p class="md:w-1/5">အဖွဲ့အစည်း</p>
            <p class="md:w-6">-</p>
            <p>ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
        </div>
        <div class="flex justify-start space-x-4 px-16">
            <p class="md:w-1/5">ဝန်ကြီးဌာနအမည်</p>
            <p class="md:w-6">-</p>
            <p>ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</p>
        </div><br>


        <div class="flex gap-4 items-center mb-4 mx-8">
            <div>
                <input type="month" wire:model.live="selectedMonth" class="border rounded px-2 py-1">
            </div>
            <div>
                <select wire:model.live="selectedMenPower" class="border rounded px-2 py-1">
                    <option value="">ဝန်ထမ်းအင်အားအမျိုးအစားရွေးပါ</option>
                    @foreach ($menPowers as $power)
                        <option value="{{ $power->id }}">{{ $power->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <table class="md:w-full mx-8 my-2">
            <thead>
                <tr class="font-bold">
                    <th rowspan="3" class="border border-black text-center p-2">အမှတ်စဥ်</th>
                    <th rowspan="3" class="border border-black text-center p-2">လစာနှုန်း(ကျပ်)</th>
                    <th colspan="4" class="border border-black text-center p-2">{{ $budgetYear ?? '' }}
                        <br>{{ formatDMYmm($monthNumber) }} </th>
                    <th rowspan="3" class="border border-black text-center p-2">
                        <br>{{ formatDMYmm($monthNumber) }} ရက်နေ့တွင်အမှန်<br>တကယ်ထုတ်ပေး<br>ရမည့်လစာငွေ<br>(ကျပ်သန်း)
                    </th>
                    <th rowspan="3" class="border border-black text-center p-2">မှတ်ချက်</th>
                </tr>
                <tr class="font-bold">
                    <th rowspan="2" class="border border-black text-center p-2">ခွင့်ပြု</th>
                    <th colspan="3" class="border border-black text-center p-2">ခန့်ပြီး</th>
                </tr>
                <tr class="font-bold">
                    <th class="border border-black text-center p-2">ကျား</th>
                    <th class="border border-black text-center p-2">မ</th>
                    <th class="border border-black text-center p-2">ပေါင်း</th>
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
               

                @if ($selectedMenPower == 1)
                    @php
                        $start = 1;
                    @endphp
                    @php
                        $totalhighsalary1 = 0;
                    @endphp
                    @foreach ($first_payscales as $payscale)
                        <tr>
                            <td class="border border-black p-2">{{ en2mm($start++) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>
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
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary2) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary3) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary4) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary5) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary6) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

                        </tr>
                    @endforeach

                    @php
                        $totalOfficerSalary = 0;
                        $totalOfficerSalary +=
                            $totalhighsalary1 +
                            $totalhighsalary2 +
                            $totalhighsalary3 +
                            $totalhighsalary4 +
                            $totalhighsalary5 +
                            $totalhighsalary6;
                    @endphp
                    <tr>
                        <td class="border border-black p-2 font-semibold"></td>
                        <td class="border border-black p-2 font-semibold">
                            အရာထမ်းစုစုပေါင်း</td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty') + $third_payscales->sum('allowed_qty') + $fourth_payscales->sum('allowed_qty') + $fifth_payscales->sum('allowed_qty') + $six_payscales->sum('allowed_qty')) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}

                        </td>
                        <td class="border border-black p-2 font-semibold"> {{ en2mm($totalOfficerSalary) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary7) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary8) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary9) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary10) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary11) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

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
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary12) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

                        </tr>
                    @endforeach
                    @php
                        $totalEmployeeSalary = 0;
                        $totalEmployeeSalary +=
                            $totalhighsalary7 +
                            $totalhighsalary8 +
                            $totalhighsalary9 +
                            $totalhighsalary10 +
                            $totalhighsalary11 +
                            $totalhighsalary12;
                    @endphp
                    <tr>
                        <td class="border border-black p-2 font-semibold"></td>
                        <td class="border border-black p-2 font-semibold">
                            အမှုထမ်းစုစုပေါင်း</td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($seven_payscales->sum('allowed_qty') + $eight_payscales->sum('allowed_qty') + $nine_payscales->sum('allowed_qty') + $ten_payscales->sum('allowed_qty') + $eleven_payscales->sum('allowed_qty') + $twelve_payscales->sum('allowed_qty')) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>
                        {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) + $twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        <td class="border border-black p-2 font-semibold">

                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}

                        </td>
                        <td class="border border-black p-2 font-semibold"> {{ en2mm($totalEmployeeSalary) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black p-2 font-semibold"></td>
                        <td class="border border-black p-2 font-semibold">
                            စုစုပေါင်း</td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty') + $third_payscales->sum('allowed_qty') + $fourth_payscales->sum('allowed_qty') + $fifth_payscales->sum('allowed_qty') + $six_payscales->sum('allowed_qty') + $seven_payscales->sum('allowed_qty') + $eight_payscales->sum('allowed_qty') + $nine_payscales->sum('allowed_qty') + $ten_payscales->sum('allowed_qty') + $eleven_payscales->sum('allowed_qty') + $twelve_payscales->sum('allowed_qty')) }}

                        </td>

                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) +$first_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$second_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$third_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fourth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$fifth_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$six_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$seven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eight_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$nine_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$ten_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$eleven_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count()) +$twelve_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                        </td>

                        <td class="border border-black p-2 font-semibold">
                            {{ en2mm($totalEmployeeSalary + $totalOfficerSalary) }}
                        </td>
                        <td class="border border-black p-2 font-semibold">
                        </td>
                    </tr>
                @endif
                @if ($selectedMenPower == 2)
                    @php
                        $totalhighsalary13 = 0;
                    @endphp
                    @foreach ($thirteen_payscales as $index => $payscale)
                        <tr>
                            <td class="border border-black p-2">{{ en2mm($index + 1) }}</td>
                            <td class="border border-black p-2">{{ $payscale->name }}</td>
                            <td class="border border-black p-2">{{ en2mm($payscale->allowed_qty) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                            <td class="border border-black p-2">
                                {{ en2mm($payscale->staff->where('gender_id', 2)->count()) }} </td>
                            <td class="border border-black p-2"> {{ en2mm($payscale->staff->count()) }} </td>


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
                                <td class="border border-black p-2">{{ en2mm($totalhighsalary13) }}
                                </td>
                            @endforeach
                            <td class="border border-black p-2">

                            </td>

                        </tr>
                    @endforeach
              


                <tr>
                    <td class="border border-black p-2 font-semibold"></td>
                    <td class="border border-black p-2 font-semibold">
                        စုစုပေါင်း</td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($thirteen_payscales->sum('allowed_qty')) }}

                    </td>

                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                        {{ en2mm($thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 1)->count()) + $thirteen_payscales->sum(fn($scale) => $scale->staff->where('gender_id', 2)->count())) }}
                    </td>
                    @php
                        $totallabourStaff = 0;
                    @endphp
                    @php
                        $totallabourStaff += $totalhighsalary13;
                    @endphp

                    <td class="border border-black p-2 font-semibold">{{ en2mm($totallabourStaff) }}
                    </td>
                    <td class="border border-black p-2 font-semibold">
                    </td>
                </tr>

                @endif

                @if ($selectedMenPower == 1)
                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁လအတွက်လစာစရိတ်(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black p-2">

                    </td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁နှစ်အတွက်လစာစရိတ်(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black p-2">

                    </td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁လအတွက်ချီးမြှင့်ငွေ(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"> </td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁နှစ်အတွက်ချီးမြှင့်ငွေ(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁လအတွက်ဒေသစရိတ်(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁နှစ်အတွက်ဒေသစရိတ်(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁လအတွက်ထောက်ပံကြေး(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>

                <tr>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">(၁နှစ်အတွက်ထောက်ပံကြေး(ကျပ်သန်း))</td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2"></td>
                    <td class="border border-black text-center p-2">


                    </td>
                </tr>
                @endif
            </tbody>
        </table>

        <div class="flex flex-col ml-96 mt-12">
            <div class="flex flex-row mb-2">
                <p class="md:w-1/5">လက်မှတ်</p>
                <p class="md:w-5">၊</p>
                <p></p>
            </div>

            <div class="flex flex-row mb-2">
                <p class="md:w-1/5">အမည်</p>
                <p class="md:w-5">၊</p>
                <p>
                </p>
            </div>

            <div class="flex flex-row mb-2">
                <p class="md:w-1/5">ရာထူး</p>
                <p class="md:w-5">၊</p>
                <p></p>
            </div>

            <div class="flex flex-row mb-2">
                <p class="md:w-1/5">ဖုန်းနံပါတ်</p>
                <p class="md:w-5">၊</p>
                <p></p>
            </div>
        </div>

    </div>
</div>

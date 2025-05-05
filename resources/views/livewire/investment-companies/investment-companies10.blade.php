<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <input type="month" wire:model.live='filterRange'>
            
            <div class="w-full mb-4">
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန<br>
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                </h1>
                    <h3 class="font-semibold text-base mb-2 text-center">{{ mmDateFormat($year, $month) }} </h3>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black p-2">စဉ်</th>
                        <th rowspan="2" class="border border-black p-2">ဦးစီးဌာန</th>
                        <th colspan="3" class="border border-black p-2">အမြဲတမ်းအတွင်းဝန်/<br>ညွှန်ကြားရေးမှူးချုပ်</th>
                        <th colspan="3" class="border border-black p-2">
                            ဒုတိယအမြဲတမ်းအတွင်းဝန်/<br>ဒုတိယညွှန်ကြားရေးမှူးချုပ်</th>
                        <th colspan="3" class="border border-black p-2">လက်ထောက်အတွင်းဝန်/<br>ညွှန်ကြားရေးမှူး</th>
                        <th colspan="3" class="border border-black p-2">ဒုတိယညွှန်ကြားရေးမှူး</th>
                        <th colspan="3" class="border border-black p-2">လက်ထောက်<br>ညွှန်ကြားရေးမှူး</th>
                        <th colspan="3" class="border border-black p-2">ဦးစီးအရာရှိ</th>
                        <th colspan="3" class="border border-black p-2">အရာရှိပေါင်း</th>
                        <th colspan="3" class="border border-black p-2">အမှုထမ်းပေါင်း</th>
                        <th colspan="3" class="border border-black p-2">စုစုပေါင်း</th>
                    </tr>
                    <tr>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-black p-2 text-right">၁</td>
                        <td class="border border-black p-2 text-center">ရင်းနှီးမြှုပ်နှံမှုနှင့်<br>ကုမ္ပဏီများ<br>ညွှန်ကြားမှုဦးစီးဌာန</td>
                        @php
                        $firstAllowQty=$first_ranks->where('id', 1)->first()->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$firstAllowQty ? en2mm($firstAllowQty):'-' }}</td>
                        @php
                        $firststaffcount1=$first_ranks->where('id', 1)->first()->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firststaffcount1 ? en2mm($firststaffcount1):'-' }}</td>
                        @php
                        $firstpolo=($first_ranks->where('id', 1)->first())->allowed_qty - ($first_ranks->where('id', 1)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstpolo ? en2mm($firstpolo) :'-' }}</td>
                        @php
                        $secondAllowQty=($first_ranks->where('id', 2)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondAllowQty ? en2mm($secondAllowQty):'-' }}</td>
                        @php
                        $secondstaffcount=($first_ranks->where('id', 2)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondstaffcount ? en2mm($secondstaffcount):'-' }}</td>
                        @php
                        $secondpolo =($first_ranks->where('id', 2)->first())->allowed_qty - ($first_ranks->where('id', 2)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondpolo ? en2mm($secondpolo) :'-' }}</td>
                        @php
                        $thirdAllowQty=($first_ranks->where('id', 3)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdAllowQty ? en2mm($thirdAllowQty) :'-'}}</td>
                        @php
                        $thirdstaffcount =($first_ranks->where('id', 3)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdstaffcount ? en2mm($thirdstaffcount) :'-' }}</td>
                        @php
                        $thirdpolo = ($first_ranks->where('id', 3)->first())->allowed_qty - ($first_ranks->where('id', 3)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdpolo ? en2mm($thirdpolo):'-' }}</td>
                        @php
                        $fourthAllowQty = ($first_ranks->where('id', 4)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$fourthAllowQty ? en2mm($fourthAllowQty) : '-' }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 4)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 4)->first())->allowed_qty - ($first_ranks->where('id', 4)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 5)->first())->allowed_qty) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 5)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 5)->first())->allowed_qty - ($first_ranks->where('id', 5)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 6)->first())->allowed_qty) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 6)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 6)->first())->allowed_qty - ($first_ranks->where('id', 6)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($first_ranks->sum('allowed_qty')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($first_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->sum('allowed_qty')) - $first_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($second_ranks->sum('allowed_qty')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($second_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($second_ranks->sum('allowed_qty')) - $second_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($all_ranks->sum('allowed_qty')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($all_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($all_ranks->sum('allowed_qty')) - $all_ranks->sum('staffs_count')) }}</td>
                    </tr>
                    <tr>
                        <td class="border border-black p-2 text-right"></td>
                        <td class="border border-black p-2 text-center">စုစုပေါင်း</td>
                        @php
                        $totalfirstAllowQty =($first_ranks->where('id', 1)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$totalfirstAllowQty ? en2mm($totalfirstAllowQty):'-' }}</td>
                        @php
                        $totalfirststaffcount =($first_ranks->where('id', 1)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $totalfirststaffcount ? en2mm($totalfirststaffcount):'-' }}</td>
                        @php
                        $totalfirstpolo =($first_ranks->where('id', 1)->first())->allowed_qty - ($first_ranks->where('id', 1)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $totalfirstpolo ? en2mm($totalfirstpolo):'-' }}</td>
                        @php
                        $totalsecondAllowQty =($first_ranks->where('id', 2)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $totalsecondAllowQty ? en2mm($totalsecondAllowQty):'-' }}</td>
                        @php
                        $totalsecondstaffcount =($first_ranks->where('id', 2)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $totalsecondstaffcount ? en2mm($totalsecondstaffcount):'-' }}</td>
                        @php
                        $totalsecondpolo = ($first_ranks->where('id', 2)->first())->allowed_qty - ($first_ranks->where('id', 2)->first())->staffs->count()
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $totalsecondpolo ? en2mm($totalsecondpolo):'-' }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 3)->first())->allowed_qty) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 3)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 3)->first())->allowed_qty - ($first_ranks->where('id', 3)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 4)->first())->allowed_qty) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 4)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 4)->first())->allowed_qty - ($first_ranks->where('id', 4)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 5)->first())->allowed_qty) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 5)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 5)->first())->allowed_qty - ($first_ranks->where('id', 5)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 6)->first())->allowed_qty) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 6)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->where('id', 6)->first())->allowed_qty - ($first_ranks->where('id', 6)->first())->staffs->count()) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($first_ranks->sum('allowed_qty')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($first_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($first_ranks->sum('allowed_qty')) - $first_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($second_ranks->sum('allowed_qty')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($second_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($second_ranks->sum('allowed_qty')) - $second_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($all_ranks->sum('allowed_qty')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm($all_ranks->sum('staffs_count')) }}</td>
                        <td class="border border-black p-2 text-right">{{ en2mm(($all_ranks->sum('allowed_qty')) - $all_ranks->sum('staffs_count')) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

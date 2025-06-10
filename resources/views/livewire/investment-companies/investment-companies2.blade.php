{{-- <div class="w-full"> --}}
<div class="flex justify-center w-full h-[83vh] overflow-y-auto">
    <div class="w-full mx-auto px-3 py-4">
        {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
        {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
        <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
        <br><br>
        <div class="md:w-full mb-4">
            <h1 class="font-semibold text-base mb-2">
                ဝန်ကြီးဌာန၊ရင်းနှီးမြုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
            </h1>
            <h1 class="font-semibold text-base mb-2">ဦးစီးဌာန ၊ ရင်းနှီးမြှုပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
            </h1>

            <div class="w-full rounded-lg">
                <table class="md:w-full">
                    <thead>
                        <tr>
                            <th rowspan="2" class="border border-black text-center p-2">စဉ်</th>
                            <th rowspan="2" class="border border-black text-center p-2">လစာနှုန်း (ကျပ်)</th>
                            <th rowspan="2" class="border border-black text-center p-2">ခန့်ပြီး</th>
                            <th colspan="2" class="border border-black text-center p-2">ကချင်</th>
                            <th colspan="2" class="border border-black text-center p-2">ကယား</th>
                            <th colspan="2" class="border border-black text-center p-2">ကရင်</th>
                            <th colspan="2" class="border border-black text-center p-2">ချင်း</th>
                            <th colspan="2" class="border border-black text-center p-2">မွန်</th>
                            <th colspan="2" class="border border-black text-center p-2">ရခိုင်</th>
                            <th colspan="2" class="border border-black text-center p-2">ရှမ်း</th>
                            <th colspan="2" class="border border-black text-center p-2">စစ်ကိုင်း</th>
                            <th colspan="2" class="border border-black text-center p-2">မန္တလေး</th>
                            <th colspan="2" class="border border-black text-center p-2">နေပြည်တော်</th>
                            <th colspan="2" class="border border-black text-center p-2">ရန်ကုန်</th>
                            <th colspan="2" class="border border-black text-center p-2">ရန်ကုန်ရုံးချုပ်</th>
                            <th colspan="2" class="border border-black text-center p-2">မကွေး</th>
                            <th colspan="2" class="border border-black text-center p-2">ပဲခူး</th>
                            <th colspan="2" class="border border-black text-center p-2">တနင်သာရီ</th>
                            <th colspan="2" class="border border-black text-center p-2">ဧရာဝတီ</th>
                            <th rowspan="2" class="border border-black text-center p-2">စုစုပေါင်း</th>

                        </tr>
                        <tr>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                            <th class="border border-black text-center p-2">ကျား</th>
                            <th class="border border-black text-center p-2">မ</th>
                        </tr>
                    </thead>
                    <tbody class="text-center h-8 p-2">

                        {{-- <tr class="">
                                <td class="p-2 border border-black">၁</td>
                                <td class="p-2 border border-black">၂</td>
                                <td class="p-2 border border-black text-right">၃</td>
                                <td class="p-2 border border-black text-right">၄</td>
                                <td class="p-2 border border-black text-right">၅</td>
                                <td class="p-2 border border-black text-right">၆</td>
                                <td class="p-2 border border-black text-right">၇</td>
                                <td class="p-2 border border-black text-right">၈</td>
                                <td class="p-2 border border-black text-right">၉</td>
                                <td class="p-2 border border-black text-right">၁၀</td>
                                <td class="p-2 border border-black text-right">၁၁</td>
                                <td class="p-2 border border-black text-right">၁၂</td>
                                <td class="p-2 border border-black text-right">၁၃</td>
                                <td class="p-2 border border-black text-right">၁၄</td>
                                <td class="p-2 border border-black text-right">၁၅</td>
                                <td class="p-2 border border-black text-right">၁၆</td>
                                <td class="p-2 border border-black text-right">၁၇</td>
                                <td class="p-2 border border-black text-right">၁၈</td>
                                <td class="p-2 border border-black text-right">၁၉</td>
                                <td class="p-2 border border-black text-right">၂၀</td>
                                <td class="p-2 border border-black text-right">၂၁</td>
                                <td class="p-2 border border-black text-right">၂၂</td>
                                <td class="p-2 border border-black text-right">၂၃</td>
                                <td class="p-2 border border-black text-right">၂၄</td>
                                <td class="p-2 border border-black text-right">၂၅</td>
                                <td class="p-2 border border-black text-right">၂၆</td>
                                <td class="p-2 border border-black text-right">၂၇</td>
                                <td class="p-2 border border-black text-right">၂၈</td>
                                <td class="p-2 border border-black text-right">၂၉</td>
                                <td class="p-2 border border-black text-right">၃၀</td>
                                <td class="p-2 border border-black text-right">၃၁</td>
                                <td class="p-2 border border-black text-right">၃၂</td>
                                <td class="p-2 border border-black text-right">၃၃</td>
                                <td class="p-2 border border-black text-right">၃၄</td>
                                <td class="p-2 border border-black text-right">၃၅</td>
                                <td class="p-2 border border-black text-right">၃၆</td>
                              
                            </tr> --}}

                        @foreach ($first_payscales as $payscale)
                            <tr>
                                <td class="border border-black p-2">{{ en2mm(++$count) }}</td>
                                <td class="border border-black p-2">{{ $payscale->name }}</td>



                                @php
                                    $firstkachincount1 = $kachin_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstkachincount2 = $kachin_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstkayahcount1 = $kayah_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstkayahcount2 = $kayah_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstkayincount1 = $kayin_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstkayincount2 = $kayin_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstchincount1 = $chin_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstchincount2 = $chin_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstmoncount1 = $mon_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstmoncount2 = $mon_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstrakhinecount1 = $rakhine_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstrakhinecount2 = $rakhine_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstshancount1 = $shan_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstsagaingcount1 = $sagaing_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstshancount2 = $shan_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstnptcount1 = $npt_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstmdycount2 = $mdy_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstmdycount1 = $mdy_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstsagaingcount2 = $sagaing_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstygncount2 = $ygn_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstygncount1 = $ygn_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstnptcount2 = $npt_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstmagcount1 = $mag_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstheadcount2 = $head_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();
                                    $firstheadcount1 = $head_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();  
                                    $firstpagucount2 = $pagu_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstpagucount1 = $pagu_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstmagcount2 = $mag_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstayacount2 = $aya_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firstayacount1 = $aya_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firsttntycount2 = $tnty_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $firsttntycount1 = $tnty_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $total_staffscount2 = $total_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $total_staffscount1 = $total_staffs
                                        ->where('gender_id', 1)
                                        ->where('payscale_id', $payscale->id)
                                        ->whereNull('retire_type_id')
                                        ->count();
                                @endphp

                                <td class="border border-black p-2">
                                    {{ $total_staffscount1 + $total_staffscount2 ? en2mm($total_staffscount1 + $total_staffscount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstkachincount1 ? en2mm($firstkachincount1) : '-' }}</td>

                                <td class="border border-black p-2">
                                    {{ $firstkachincount2 ? en2mm($firstkachincount2) : '-' }}</td>

                                <td class="border border-black p-2">
                                    {{ $firstkayahcount1 ? en2mm($firstkayahcount1) : '-' }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $firstkayahcount2 ? en2mm($firstkayahcount2) : '-' }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $firstkayincount1 ? en2mm($firstkayincount1) : '-' }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $firstkayincount2 ? en2mm($firstkayincount2) : '-' }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $firstchincount1 ? en2mm($firstchincount1) : '-' }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $firstchincount2 ? en2mm($firstchincount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstmoncount1 ? en2mm($firstmoncount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstmoncount2 ? en2mm($firstmoncount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstrakhinecount1 ? en2mm($firstrakhinecount1) : '-' }}</td>

                                <td class="border border-black p-2">
                                    {{ $firstrakhinecount2 ? en2mm($firstrakhinecount2) : '-' }}</td>

                                <td class="border border-black p-2">
                                    {{ $firstshancount1 ? en2mm($firstshancount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstshancount2 ? en2mm($firstshancount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstsagaingcount1 ? en2mm($firstsagaingcount1) : '-' }}</td>
                                @php

                                @endphp
                                <td class="border border-black p-2">
                                    {{ $firstsagaingcount2 ? en2mm($firstsagaingcount2) : '-' }}</td>

                                <td class="border border-black p-2">
                                    {{ $firstmdycount1 ? en2mm($firstmdycount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstmdycount2 ? en2mm($firstmdycount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstnptcount1 ? en2mm($firstnptcount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstnptcount2 ? en2mm($firstnptcount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstygncount1 ? en2mm($firstygncount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstygncount2 ? en2mm($firstygncount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstheadcount1 ? en2mm($firstheadcount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstheadcount2 ? en2mm($firstheadcount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstmagcount1 ? en2mm($firstmagcount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstmagcount2 ? en2mm($firstmagcount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstpagucount1 ? en2mm($firstpagucount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstpagucount2 ? en2mm($firstpagucount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firsttntycount1 ? en2mm($firsttntycount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firsttntycount2 ? en2mm($firsttntycount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstayacount1 ? en2mm($firstayacount1) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $firstayacount2 ? en2mm($firstayacount2) : '-' }}
                                </td>
                                <td class="border border-black p-2">
                                    {{ $total_staffscount1 + $total_staffscount2 ? en2mm($total_staffscount1 + $total_staffscount2) : '-' }}
                                </td>


                            </tr>
                        @endforeach
                        <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">
                                {{ $first_payscales[0]->staff_type->name }}ပေါင်း</td>

                            @php
                                $firstkachincount1 = $kachin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstkachincount2 = $kachin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstkayahcount1 = $kayah_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstkayahcount2 = $kayah_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstkayincount1 = $kayin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstkayincount2 = $kayin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstchincount1 = $chin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstchincount2 = $chin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstmoncount1 = $mon_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstmoncount2 = $mon_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstrakhinecount1 = $rakhine_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstrakhinecount2 = $rakhine_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstshancount1 = $shan_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $firstshancount2 = $shan_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstsagaingcount1 = $sagaing_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstsagaingcount2 = $sagaing_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstmdycount1 = $mdy_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstmdycount2 = $mdy_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstnptcount1 = $npt_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstnptcount2 = $npt_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstygncount1 = $ygn_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstygncount2 = $ygn_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstheadcount1 = $head_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstheadcount2 = $head_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstmagcount1 = $mag_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstmagcount2 = $mag_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstpagucount1 = $pagu_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstpagucount2 = $pagu_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firsttntycount1 = $tnty_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firsttntycount2 = $tnty_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstayacount1 = $aya_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firstayacount2 = $aya_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firsttotalstaff1 = $total_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $firsttotalstaff2 = $total_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                            @endphp

                            <td class="border border-black p-2 font-semibold">
                                {{ $firsttotalstaff1 + $firsttotalstaff2 ? en2mm($firsttotalstaff1 + $firsttotalstaff2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstkachincount1 ? en2mm($firstkachincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstkachincount2 ? en2mm($firstkachincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstkayahcount1 ? en2mm($firstkayahcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstkayahcount2 ? en2mm($firstkayahcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstkayincount1 ? en2mm($firstkayincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstkayincount2 ? en2mm($firstkayincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstchincount1 ? en2mm($firstchincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstchincount2 ? en2mm($firstchincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstmoncount1 ? en2mm($firstmoncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstmoncount2 ? en2mm($firstmoncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstrakhinecount1 ? en2mm($firstrakhinecount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstrakhinecount2 ? en2mm($firstrakhinecount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstshancount1 ? en2mm($firstshancount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstshancount2 ? en2mm($firstshancount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstsagaingcount1 ? en2mm($firstsagaingcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstsagaingcount2 ? en2mm($firstsagaingcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstmdycount1 ? en2mm($firstmdycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstmdycount2 ? en2mm($firstmdycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstnptcount1 ? en2mm($firstnptcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstnptcount2 ? en2mm($firstnptcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstygncount1 ? en2mm($firstygncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstygncount2 ? en2mm($firstygncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstheadcount1 ? en2mm($firstheadcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstheadcount2 ? en2mm($firstheadcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstmagcount1 ? en2mm($firstmagcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstmagcount2 ? en2mm($firstmagcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstpagucount1 ? en2mm($firstpagucount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstpagucount2 ? en2mm($firstpagucount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firsttntycount1 ? en2mm($firsttntycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firsttntycount2 ? en2mm($firsttntycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstayacount1 ? en2mm($firstayacount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firstayacount2 ? en2mm($firstayacount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $firsttotalstaff1 + $firsttotalstaff2 ? en2mm($firsttotalstaff1 + $firsttotalstaff2) : '-' }}
                            </td>
                        </tr>
                        @foreach ($second_payscales as $payscale)
                            <tr>
                                <td class="border border-black p-2">{{ en2mm(++$count) }}</td>
                                <td class="border border-black p-2">{{ $payscale->name }}</td>
                                @php
                                    $regions = [
                                        'kachin' => $kachin_staffs,
                                        'kayah' => $kayah_staffs,
                                        'kayin' => $kayin_staffs,
                                        'chin' => $chin_staffs,
                                        'mon' => $mon_staffs,
                                        'rakhine' => $rakhine_staffs,
                                        'shan' => $shan_staffs,
                                        'sagaing' => $sagaing_staffs,
                                        'mdy' => $mdy_staffs,
                                        'npt' => $npt_staffs,
                                        'ygn' => $ygn_staffs,
                                        'head' => $head_staffs,
                                        'mag' => $mag_staffs,
                                        'pagu' => $pagu_staffs,
                                        'tnty' => $tnty_staffs,
                                        'aya' => $aya_staffs,
                                    ];

                                    $counts = [];

                                    foreach ($regions as $key => $collection) {
                                        $counts[$key][1] = $collection
                                            ->where('gender_id', 1)
                                            ->whereNull('retire_type_id')
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                        $counts[$key][2] = $collection
                                            ->where('gender_id', 2)
                                            ->whereNull('retire_type_id')
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    }

                                    $total_staffscount1 = $total_staffs
                                        ->where('gender_id', 1)
                                        ->whereNull('retire_type_id')
                                        ->where('payscale_id', $payscale->id)
                                        ->count();
                                    $total_staffscount2 = $total_staffs
                                        ->where('gender_id', 2)
                                        ->whereNull('retire_type_id')
                                        ->where('payscale_id', $payscale->id)
                                        ->count();
                                @endphp

                                <td class="border border-black p-2">
                                    {{ $total_staffscount1 + $total_staffscount2 ? en2mm($total_staffscount1 + $total_staffscount2) : '-' }}
                                </td>

                                @foreach (array_keys($regions) as $region)
                                    <td class="border border-black p-2">
                                        {{ $counts[$region][1] ? en2mm($counts[$region][1]) : '-' }}</td>
                                    <td class="border border-black p-2">
                                        {{ $counts[$region][2] ? en2mm($counts[$region][2]) : '-' }}</td>
                                @endforeach

                                <td class="border border-black p-2">
                                    {{ $total_staffscount1 + $total_staffscount2 ? en2mm($total_staffscount1 + $total_staffscount2) : '-' }}
                                </td>
                        @endforeach
                        <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">
                                {{ $second_payscales[0]->staff_type->name }}ပေါင်း</td>

                            @php
                                $secondkachincount1 = $kachin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondkachincount2 = $kachin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondkayahcount1 = $kayah_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondkayahcount2 = $kayah_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondkayincount1 = $kayin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondkayincount2 = $kayin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondchincount1 = $chin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondchincount2 = $chin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondmoncount1 = $mon_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondmoncount2 = $mon_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondrakhinecount1 = $rakhine_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondrakhinecount2 = $rakhine_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondshancount1 = $shan_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondshancount2 = $shan_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondsagaingcount1 = $sagaing_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondsagaingcount2 = $sagaing_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondmdycount1 = $mdy_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondmdycount2 = $mdy_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondnptcount1 = $npt_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondnptcount2 = $npt_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondygncount1 = $ygn_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondygncount2 = $ygn_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondheadcount1 = $head_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondheadcount2 = $head_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondmagcount1 = $mag_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondmagcount2 = $mag_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondpagucount1 = $pagu_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondpagucount2 = $pagu_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondtntycount1 = $tnty_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondtntycount2 = $tnty_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondayacount1 = $aya_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondayacount2 = $aya_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();

                                $secondtotalstaff1 = $total_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                $secondtotalstaff2 = $total_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                            @endphp

                            <td class="border border-black p-2 font-semibold">
                                {{ $secondtotalstaff1 + $secondtotalstaff2 ? en2mm($secondtotalstaff1 + $secondtotalstaff2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondkachincount1 ? en2mm($secondkachincount1) : '-' }}
                            </td>

                            <td class="border border-black p-2 font-semibold">
                                {{ $secondkachincount2 ? en2mm($secondkachincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondkayahcount1 ? en2mm($secondkayahcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondkayahcount2 ? en2mm($secondkayahcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondkayincount1 ? en2mm($firstkayincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondkayincount2 ? en2mm($secondkayincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondchincount1 ? en2mm($secondchincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondchincount2 ? en2mm($secondchincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondmoncount1 ? en2mm($secondmoncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondmoncount2 ? en2mm($secondmoncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondrakhinecount1 ? en2mm($secondrakhinecount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondrakhinecount2 ? en2mm($secondrakhinecount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondshancount1 ? en2mm($secondshancount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondshancount2 ? en2mm($secondshancount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondsagaingcount1 ? en2mm($secondsagaingcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondsagaingcount2 ? en2mm($secondsagaingcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondmdycount1 ? en2mm($secondmdycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondmdycount2 ? en2mm($secondmdycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondnptcount1 ? en2mm($secondnptcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondnptcount2 ? en2mm($secondnptcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondygncount1 ? en2mm($secondygncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondygncount2 ? en2mm($secondygncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondheadcount1 ? en2mm($secondheadcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondheadcount2 ? en2mm($secondheadcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondmagcount1 ? en2mm($secondmagcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondmagcount2 ? en2mm($secondmagcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondpagucount1 ? en2mm($secondpagucount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondpagucount2 ? en2mm($secondpagucount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondtntycount1 ? en2mm($secondtntycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondtntycount2 ? en2mm($secondtntycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondayacount1 ? en2mm($secondayacount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondayacount2 ? en2mm($secondayacount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $secondtotalstaff1 + $secondtotalstaff2 ? en2mm($secondtotalstaff1 + $secondtotalstaff2) : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">ပေါင်း</td>
                            @php
                                $totalkachinecount1 =
                                    $kachin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $kachin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();
                                     $totalkachinecount2 =
                                    $kachin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $kachin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalkayahcount1 =
                                    $kayah_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $kayah_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalkayahcount2 =
                                    $kayah_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $kayah_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalkayincount1 =
                                    $kayin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $kayin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalkayincount2 =
                                    $kayin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $kayin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalchincount1 =
                                    $chin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $chin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalmoncount1 =
                                    $mon_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $mon_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();
                                    
                                    $totalchincount2 =
                                    $chin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $chin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalmoncount2 =
                                    $mon_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $mon_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalrakhinecount1 =
                                    $rakhine_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $rakhine_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalrakinecount2 =
                                    $rakhine_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $rakhine_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalshancount1 =
                                    $shan_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $shan_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                        $totalshancount2 =
                                    $shan_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $shan_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                     $totalsagaingcount1 =
                                    $sagaing_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $sagaing_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalsagaingcount2 =
                                    $sagaing_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $sagaing_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalmdycount1 =
                                    $mdy_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $mdy_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalmdycount2 =
                                    $mdy_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $mdy_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalnptcount1 =
                                    $npt_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $npt_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();
                                    $totalnptcount2 =
                                    $npt_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $npt_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalygncount1 =
                                    $ygn_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $ygn_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalygncount2 =
                                    $ygn_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $ygn_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalheadcount1 =
                                    $head_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $head_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalheadcount2 =
                                    $head_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $head_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalmagcount1 =
                                    $mag_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $mag_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalmagcount2 =
                                    $mag_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $mag_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalpagucount1 =
                                    $pagu_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $pagu_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalpagucount2 =
                                    $pagu_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $pagu_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totaltntycount1 =
                                    $tnty_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $tnty_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totaltntycount2 =
                                    $tnty_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $tnty_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalayacount1 =
                                    $aya_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $aya_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalayacount2 =
                                    $aya_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $aya_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalstaffcount1 =
                                    $total_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $total_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                                    $totalstaffcount2 =
                                    $total_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count() +
                                    $total_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->whereNull('retire_type_id')
                                        ->count();

                            @endphp

                            <td class="border border-black p-2 font-semibold">
                                {{ $totalstaffcount1 + $totalstaffcount2 ? en2mm($totalstaffcount1 + $totalstaffcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalkachinecount1 ? en2mm($totalkachinecount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalkachinecount2 ? en2mm($totalkachinecount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalkayahcount1 ? en2mm($totalkayahcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalkayahcount2 ? en2mm($totalkayahcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalkayincount1 ? en2mm($totalkayincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalkayincount2 ? en2mm($totalkayincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalchincount1 ? en2mm($totalchincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalchincount2 ? en2mm($totalchincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalmoncount1 ? en2mm($totalmoncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalmoncount2 ? en2mm($totalmoncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalrakhinecount1 ? en2mm($totalrakhinecount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalrakinecount2 ? en2mm($totalrakinecount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalshancount1 ? en2mm($totalshancount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalshancount2 ? en2mm($totalshancount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalsagaingcount1 ? en2mm($totalsagaingcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalsagaingcount2 ? en2mm($totalsagaingcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalmdycount1 ? en2mm($totalmdycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalmdycount2 ? en2mm($totalmdycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalnptcount1 ? en2mm($totalnptcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalnptcount2 ? en2mm($totalnptcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalygncount1 ? en2mm($totalygncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalygncount2 ? en2mm($totalygncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalheadcount1 ? en2mm($totalheadcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalheadcount2 ? en2mm($totalheadcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalmagcount1 ? en2mm($totalmagcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalmagcount2 ? en2mm($totalmagcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalpagucount1 ? en2mm($totalpagucount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalpagucount2 ? en2mm($totalpagucount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totaltntycount1 ? en2mm($totaltntycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totaltntycount2 ? en2mm($totaltntycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalayacount1 ? en2mm($totalayacount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalayacount2 ? en2mm($totalayacount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $totalstaffcount1 + $totalstaffcount2 ? en2mm($totalstaffcount1 + $totalstaffcount2) : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">
                                {{ $third_payscales[0]->staff_type->name }}</td>
                            @php
                                $thirdkachincount1 = $kachin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdkachincount2 = $kachin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdkayahcount1 = $kayah_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdkayahcount2 = $kayah_staffs
                                    ->where('gender_id', 2)
                                    ->whereNull('retire_type_id')
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->count();
                                    $thirdkayincount1 = $kayin_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdkayincount2 = $kayin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdchincount1 = $chin_staffs
                                    ->where('gender_id', 1)
                                    ->whereNull('retire_type_id')
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->count();
                                    $thirdchincount2 = $chin_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdmoncount1 = $mon_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdmoncount2 = $mon_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdrakhinecount1 = $rakhine_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdrakhinecount2 = $rakhine_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdshancount1 = $shan_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdshancount2 = $shan_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdsagaingcount1 = $sagaing_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdsagaingcount2 = $sagaing_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdmdycount1 = $mdy_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdmdycount2 = $mdy_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdnptcount1 = $npt_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdnptcount2 = $npt_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdygncount1 = $ygn_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdygncount2 = $ygn_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdheadcount1 = $head_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdheadcount2 = $head_staffs
                                    ->where('gender_id', 2)
                                    ->whereNull('retire_type_id')
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->count();
                                    $thirdmagcount1 = $mag_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdmagcount2 = $mag_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdpagucount1 = $pagu_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdpagucount2 = $pagu_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdtntycount1 = $tnty_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdtntycount2 = $tnty_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdayacount1 = $aya_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdayacount2 = $aya_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdtotalstaffcount1 = $total_staffs
                                    ->where('gender_id', 1)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                                    $thirdtotalstaffcount2 = $total_staffs
                                    ->where('gender_id', 2)
                                    ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                    ->whereNull('retire_type_id')
                                    ->count();
                            @endphp
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdtotalstaffcount1 + $thirdtotalstaffcount2 ? en2mm($thirdtotalstaffcount1 + $thirdtotalstaffcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdkachincount1 ? en2mm($thirdkachincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdkachincount2 ? en2mm($thirdkachincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdkayahcount1 ? en2mm($thirdkayahcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdkayahcount2 ? en2mm($thirdkayahcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdkayincount1 ? en2mm($thirdkayincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdkayincount2 ? en2mm($thirdkayincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdchincount1 ? en2mm($thirdchincount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdchincount2 ? en2mm($thirdchincount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdmoncount1 ? en2mm($thirdmoncount) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdmoncount2 ? en2mm($thirdmoncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdrakhinecount1 ? en2mm($thirdrakhinecount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdrakhinecount2 ? en2mm($thirdrakhinecount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdshancount1 ? en2mm($thirdshancount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdshancount2 ? en2mm($thirdshancount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdsagaingcount1 ? en2mm($thirdsagaingcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdsagaingcount2 ? en2mm($thirdsagaingcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdmdycount1 ? en2mm($thirdmdycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdmdycount2 ? en2mm($thirdmdycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdnptcount1 ? en2mm($thirdnptcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdnptcount2 ? en2mm($thirdnptcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdygncount1 ? en2mm($thirdygncount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdygncount2 ? en2mm($thirdygncount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdheadcount1 ? en2mm($thirdheadcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdheadcount2 ? en2mm($thirdheadcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdmagcount1 ? en2mm($thirdmagcount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdmagcount2 ? en2mm($thirdmagcount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdpagucount1 ? en2mm($thirdpagucount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdpagucount2 ? en2mm($thirdpagucount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdtntycount1 ? en2mm($thirdtntycount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdtntycount2 ? en2mm($thirdtntycount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdayacount1 ? en2mm($thirdayacount1) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdayacount2 ? en2mm($thirdayacount2) : '-' }}
                            </td>
                            <td class="border border-black p-2 font-semibold">
                                {{ $thirdtotalstaffcount1 + $thirdtotalstaffcount2 ? en2mm($thirdtotalstaffcount1 + $thirdtotalstaffcount2) : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- </div> --}}

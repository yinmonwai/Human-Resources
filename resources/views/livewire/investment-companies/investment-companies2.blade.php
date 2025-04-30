<div class="w-full">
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
                <h1 class="font-semibold text-base mb-2">ဦးစီးဌာန ၊ ရင်းနှီးမြှပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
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
                                {{-- <th class="border border-black text-center p-2">ကျား</th>
                                <th class="border border-black text-center p-2">မ</th> --}}
                            </tr>
                        </thead>
                        <tbody class="text-center h-8 p-2">

                            <tr class="">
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
                              
                            </tr>

                            @foreach ($first_payscales as $payscale)
                                <tr>
                                    <td class="border border-black p-2">{{ en2mm(++$count) }}</td>
                                    <td class="border border-black p-2">{{ $payscale->name }}</td>
                                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                                    @php
                                        $kachincount1 = $kachin_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $kachincount1 ? en2mm($kachincount1) : '-' }}</td>
                                    @php
                                        $kachincount2 = $kachin_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $kachincount2 ? en2mm($kachincount2) : '-' }}</td>


                                    @php
                                        $kayahcount1 = $kayah_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayahcount1 ? en2mm($kayahcount1) : '-' }}
                                    </td>
                                    @php
                                        $kayahcount2 = $kayah_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayahcount2 ? en2mm($kayahcount2) : '-' }}
                                    </td>
                                    @php
                                        $kayincount1 = $kayin_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayincount1 ? en2mm($kayincount1) : '-' }}
                                    </td>
                                    @php
                                        $kayincount2 = $kayin_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayincount2 ? en2mm($kayincount2) : '-' }}
                                    </td>
                                    @php
                                        $chincount1 = $chin_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $chincount1 ? en2mm($chincount1) : '-' }}
                                    </td>
                                    @php
                                        $chincount2 = $chin_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $chincount2 ? en2mm($chincount2) : '-' }}
                                    </td>
                                    @php
                                        $moncount1 = $mon_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $moncount1 ? en2mm($moncount1) : '-' }}
                                    </td>
                                    @php
                                        $moncount2 = $mon_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $moncount2 ? en2mm($moncount2) : '-' }}
                                    </td>
                                    @php
                                        $rakhinecount1 = $rakhine_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $rakhinecount1 ? en2mm($rakhinecount1) : '-' }}</td>
                                    @php
                                        $rakhinecount2 = $rakhine_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $rakhinecount2 ? en2mm($rakhinecount2) : '-' }}</td>
                                    @php
                                        $shancount1 = $shan_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $shancount1 ? en2mm($shancount1) : '-' }}
                                    </td>
                                    @php
                                        $shancount2 = $shan_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $shancount2 ? en2mm($shancount2) : '-' }}
                                    </td>
                                    @php
                                        $sagaingcount1 = $sagaing_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $sagaingcount1 ? en2mm($sagaingcount1) : '-' }}</td>
                                    @php
                                        $sagaingcount2 = $sagaing_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $sagaingcount2 ? en2mm($sagaingcount2) : '-' }}</td>
                                    @php
                                        $mdycount1 = $mdy_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $mdycount1 ? en2mm($mdycount1) : '-' }}
                                    </td>
                                    @php
                                        $mdycount2 = $mdy_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $mdycount2 ? en2mm($mdycount2) : '-' }}
                                    </td>
                                    @php
                                        $nptcount1 = $npt_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $nptcount1 ? en2mm($nptcount1) : '-' }}
                                    </td>
                                    @php
                                        $nptcount2 = $npt_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $nptcount2 ? en2mm($nptcount2) : '-' }}
                                    </td>
                                    @php
                                        $ygncount1 = $ygn_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ygncount1 ? en2mm($ygncount1) : '-' }}
                                    </td>
                                    @php
                                        $ygncount2 = $ygn_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ygncount2 ? en2mm($ygncount2) : '-' }}
                                    </td>
                                    @php
                                        $headcount1 = $head_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $headcount1 ? en2mm($headcount1) : '-' }}
                                    </td>
                                    @php
                                        $headcount2 = $head_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $headcount2 ? en2mm($headcount2) : '-' }}
                                    </td>
                                    @php
                                        $magcount1 = $mag_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $magcount1 ? en2mm($magcount1) : '-' }}
                                    </td>
                                    @php
                                        $magcount2 = $mag_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $magcount2 ? en2mm($magcount2) : '-' }}
                                    </td>
                                    @php
                                        $pagucount1 = $pagu_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $pagucount1 ? en2mm($pagucount1) : '-' }}
                                    </td>
                                    @php
                                        $pagucount2 = $pagu_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $pagucount2 ? en2mm($pagucount2) : '-' }}
                                    </td>
                                    @php
                                        $tntycount1 = $tnty_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $tntycount1 ? en2mm($tntycount1) : '-' }}
                                    </td>
                                    @php
                                        $tntycount2 = $tnty_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $tntycount2 ? en2mm($tntycount2) : '-' }}
                                    </td>
                                    @php
                                        $ayacount1 = $aya_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ayacount1 ? en2mm($ayacount1) : '-' }}
                                    </td>
                                    @php
                                        $ayacount2 = $aya_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ayacount2 ? en2mm($ayacount2) : '-' }}
                                    </td>
                                    @php
                                        $total_staffscount1 = $total_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                     @php
                                     $total_staffscount2 = $total_staffs
                                         ->where('gender_id', 2)
                                         ->where('payscale_id', $payscale->id)
                                         ->count();
                                 @endphp
                                    <td class="border border-black p-2">
                                       {{ $total_staffscount1+$total_staffscount2 ? en2mm($total_staffscount1+$total_staffscount2) : '-'}}</td>
                                   
                                    {{-- <td class="border border-black p-2">
                                        {{ $total_staffscount2 ? en2mm($total_staffscount2) : '-' }}</td> --}}
                                </tr>
                            @endforeach
                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="2">
                                    {{ $first_payscales[0]->staff_type->name }}ပေါင်း</td>
                                <td class="border border-black p-2 font-semibold">
                                    {{ en2mm($first_payscales->sum(fn($scale) => $scale->staff->count())) }}</td>
                                @php
                                    $firstkachincount1 = $kachin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstkachincount1 ? en2mm($firstkachincount1) : '-' }}
                                </td>
                                @php
                                    $firstkachincount2 = $kachin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstkachincount2 ? en2mm($firstkachincount2) : '-' }}
                                </td>
                                @php
                                    $firstkayahcount1 = $kayah_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstkayahcount1 ? en2mm($firstkayahcount1) : '-' }}
                                </td>
                                @php
                                    $firstkayahcount2 = $kayah_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstkayahcount2 ? en2mm($firstkayahcount2) : '-' }}
                                </td>
                                @php
                                    $firstkayincount1 = $kayin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstkayincount1 ? en2mm($firskayincount1) : '-' }}
                                </td>
                                @php
                                    $firstkayincount2 = $kayin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstkayincount2 ? en2mm($firstkayincount2) : '-' }}
                                </td>
                                @php
                                    $firstchincount1 = $chin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstchincount1 ? en2mm($firstchincount1) : '-' }}
                                </td>
                                @php
                                    $firstchincount2 = $chin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstchincount2 ? en2mm($firstchincount2) : '-' }}
                                </td>
                                @php
                                    $firstmoncount1 = $mon_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstmoncount1 ? en2mm($firstmoncount1) : '-' }}
                                </td>
                                @php
                                    $firstmoncount2 = $mon_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstmoncount2 ? en2mm($firstmoncount2) : '-' }}
                                </td>
                                @php
                                    $firstrakhinecount1 = $rakhine_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstrakhinecount1 ? en2mm($firstrakhinecount1) : '-' }}
                                </td>
                                @php
                                    $firstrakhinecount2 = $rakhine_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstrakhinecount2 ? en2mm($firstrakhinecount2) : '-' }}
                                </td>
                                @php
                                    $firstshancount1 = $shan_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstshancount1 ? en2mm($firstshancount1) : '-' }}
                                </td>
                                @php
                                    $firstshancount2 = $shan_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstshancount2 ? en2mm($firstshancount2) : '-' }}
                                </td>
                                @php
                                    $firstsagaingcount1 = $sagaing_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstsagaingcount1 ? en2mm($firstsagaingcount1) : '-' }}
                                </td>
                                @php
                                    $firstsagaingcount2 = $sagaing_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstsagaingcount2 ? en2mm($firstsagaingcount2) : '-' }}
                                </td>
                                @php
                                    $firstmdycount1 = $mdy_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstmdycount1 ? en2mm($firstmdycount1) : '-' }}
                                </td>
                                @php
                                    $firstmdycount2 = $mdy_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstmdycount2 ? en2mm($firstmdycount2) : '-' }}
                                </td>
                                @php
                                    $firstnptcount1 = $npt_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstnptcount1 ? en2mm($firstnptcount1) : '-' }}
                                </td>
                                @php
                                    $firstnptcount2 = $npt_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstnptcount2 ? en2mm($firstnptcount2) : '-' }}
                                </td>
                                @php
                                    $firstygncount1 = $ygn_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstygncount1 ? en2mm($firstygncount1) : '-' }}
                                </td>
                                @php
                                    $firstygncount2 = $ygn_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstygncount2 ? en2mm($firstygncount2) : '-' }}
                                </td>
                                @php
                                    $firstheadcount1 = $head_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstheadcount1 ? en2mm($firstheadcount1) : '-' }}
                                </td>
                                @php
                                    $firstheadcount2 = $head_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstheadcount2 ? en2mm($firstheadcount2) : '-' }}
                                </td>
                                @php
                                    $firstmagcount1 = $mag_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstmagcount1 ? en2mm($firstmagcount1) : '-' }}
                                </td>
                                @php
                                    $firstmagcount2 = $mag_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstmagcount2 ? en2mm($firstmagcount2) : '-' }}
                                </td>
                                @php
                                    $firstpagucount1 = $pagu_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstpagucount1 ? en2mm($firstpagucount1) : '-' }}
                                </td>
                                @php
                                    $firstpagucount2 = $pagu_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstpagucount2 ? en2mm($firstpagucount2) : '-' }}
                                </td>
                                @php
                                    $firsttntycount1 = $tnty_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firsttntycount1 ? en2mm($firsttntycount1) : '-' }}
                                </td>
                                @php
                                    $firsttntycount2 = $tnty_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firsttntycount2 ? en2mm($firsttntycount2) : '-' }}
                                </td>
                                @php
                                    $firstayacount1 = $aya_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstayacount1 ? en2mm($firstayacount1) : '-' }}
                                </td>
                                @php
                                    $firstayacount2 = $aya_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firstayacount2 ? en2mm($firstayacount2) : '-' }}
                                </td>
                                @php
                                    $firsttotalstaff1 = $total_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                  @php
                                  $firsttotalstaff2 = $total_staffs
                                      ->where('gender_id', 2)
                                      ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                      ->count();
                              @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $firsttotalstaff1+$firsttotalstaff2 ? en2mm($firsttotalstaff1+$firsttotalstaff2) : '-' }}
                                </td>
                              
                                {{-- <td class="border border-black p-2 font-semibold">
                                    {{ $firsttotalstaff2 ? en2mm($firsttotalstaff2) : '-' }}
                                </td> --}}
                            </tr>









                            @foreach ($second_payscales as $payscale)
                                <tr>
                                    <td class="border border-black p-2">{{ en2mm(++$count) }}</td>
                                    <td class="border border-black p-2">{{ $payscale->name }}</td>
                                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                                    @php
                                        $kachincount1 = $kachin_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $kachincount1 ? en2mm($kachincount1) : '-' }}</td>
                                    @php
                                        $kachincount2 = $kachin_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $kachincount2 ? en2mm($kachincount2) : '-' }}</td>


                                    @php
                                        $kayahcount1 = $kayah_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayahcount1 ? en2mm($kayahcount1) : '-' }}
                                    </td>
                                    @php
                                        $kayahcount2 = $kayah_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayahcount2 ? en2mm($kayahcount2) : '-' }}
                                    </td>
                                    @php
                                        $kayincount1 = $kayin_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayincount1 ? en2mm($kayincount1) : '-' }}
                                    </td>
                                    @php
                                        $kayincount2 = $kayin_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $kayincount2 ? en2mm($kayincount2) : '-' }}
                                    </td>
                                    @php
                                        $chincount1 = $chin_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $chincount1 ? en2mm($chincount1) : '-' }}
                                    </td>
                                    @php
                                        $chincount2 = $chin_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $chincount2 ? en2mm($chincount2) : '-' }}
                                    </td>
                                    @php
                                        $moncount1 = $mon_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $moncount1 ? en2mm($moncount1) : '-' }}
                                    </td>
                                    @php
                                        $moncount2 = $mon_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $moncount2 ? en2mm($moncount2) : '-' }}
                                    </td>
                                    @php
                                        $rakhinecount1 = $rakhine_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $rakhinecount1 ? en2mm($rakhinecount1) : '-' }}</td>
                                    @php
                                        $rakhinecount2 = $rakhine_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $rakhinecount2 ? en2mm($rakhinecount2) : '-' }}</td>
                                    @php
                                        $shancount1 = $shan_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $shancount1 ? en2mm($shancount1) : '-' }}
                                    </td>
                                    @php
                                        $shancount2 = $shan_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $shancount2 ? en2mm($shancount2) : '-' }}
                                    </td>
                                    @php
                                        $sagaingcount1 = $sagaing_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $sagaingcount1 ? en2mm($sagaingcount1) : '-' }}</td>
                                    @php
                                        $sagaingcount2 = $sagaing_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">
                                        {{ $sagaingcount2 ? en2mm($sagaingcount2) : '-' }}</td>
                                    @php
                                        $mdycount1 = $mdy_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $mdycount1 ? en2mm($mdycount1) : '-' }}
                                    </td>
                                    @php
                                        $mdycount2 = $mdy_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $mdycount2 ? en2mm($mdycount2) : '-' }}
                                    </td>
                                    @php
                                        $nptcount1 = $npt_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $nptcount1 ? en2mm($nptcount1) : '-' }}
                                    </td>
                                    @php
                                        $nptcount2 = $npt_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $nptcount2 ? en2mm($nptcount2) : '-' }}
                                    </td>
                                    @php
                                        $ygncount1 = $ygn_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ygncount1 ? en2mm($ygncount1) : '-' }}
                                    </td>
                                    @php
                                        $ygncount2 = $ygn_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ygncount2 ? en2mm($ygncount2) : '-' }}
                                    </td>
                                    @php
                                        $headcount1 = $head_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $headcount1 ? en2mm($headcount1) : '-' }}
                                    </td>
                                    @php
                                        $headcount2 = $head_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $headcount2 ? en2mm($headcount2) : '-' }}
                                    </td>
                                    @php
                                        $magcount1 = $mag_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $magcount1 ? en2mm($magcount1) : '-' }}
                                    </td>
                                    @php
                                        $magcount2 = $mag_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $magcount2 ? en2mm($magcount2) : '-' }}
                                    </td>
                                    @php
                                        $pagucount1 = $pagu_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $pagucount1 ? en2mm($pagucount1) : '-' }}
                                    </td>
                                    @php
                                        $pagucount2 = $pagu_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $pagucount2 ? en2mm($pagucount2) : '-' }}
                                    </td>
                                    @php
                                        $tntycount1 = $tnty_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $tntycount1 ? en2mm($tntycount1) : '-' }}
                                    </td>
                                    @php
                                        $tntycount2 = $tnty_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $tntycount2 ? en2mm($tntycount2) : '-' }}
                                    </td>
                                    @php
                                        $ayacount1 = $aya_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ayacount1 ? en2mm($ayacount1) : '-' }}
                                    </td>
                                    @php
                                        $ayacount2 = $aya_staffs
                                            ->where('gender_id', 2)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    <td class="border border-black p-2">{{ $ayacount2 ? en2mm($ayacount2) : '-' }}
                                    </td>
                                    @php
                                        $total_staffscount1 = $total_staffs
                                            ->where('gender_id', 1)
                                            ->where('payscale_id', $payscale->id)
                                            ->count();
                                    @endphp
                                    @php
                                    $total_staffscount2 = $total_staffs
                                        ->where('gender_id', 2)
                                        ->where('payscale_id', $payscale->id)
                                        ->count();
                                @endphp
                                    <td class="border border-black p-2">
                                        {{ $total_staffscount1+$total_staffscount2 ? en2mm($total_staffscount1+$total_staffscount2):'-'}}</td>
                                    
                                    {{-- <td class="border border-black p-2">
                                        {{ $total_staffscount2 ? en2mm($total_staffscount2) : '-' }}</td> --}}
                                </tr>
                            @endforeach
                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="2">
                                    {{ $second_payscales[0]->staff_type->name }}ပေါင်း</td>
                                <td class="border border-black p-2 font-semibold">
                                    {{ en2mm($second_payscales->sum(fn($scale) => $scale->staff->count())) }}</td>
                                @php
                                    $secondkachincount1 = $kachin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondkachincount1 ? en2mm($secondkachincount1) : '-' }}
                                </td>
                                @php
                                    $secondkachincount2 = $kachin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondkachincount2 ? en2mm($secondkachincount2) : '-' }}
                                </td>
                                @php
                                    $secondkayahcount1 = $kayah_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondkayahcount1 ? en2mm($secondkayahcount1) : '-' }}
                                </td>
                                @php
                                    $secondkayahcount2 = $kayah_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondkayahcount2 ? en2mm($secondkayahcount2) : '-' }}
                                </td>
                                @php
                                    $secondkayincount1 = $kayin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondkayincount1 ? en2mm($firskayincount1) : '-' }}
                                </td>
                                @php
                                    $secondkayincount2 = $kayin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondkayincount2 ? en2mm($secondkayincount2) : '-' }}
                                </td>
                                @php
                                    $secondchincount1 = $chin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondchincount1 ? en2mm($secondchincount1) : '-' }}
                                </td>
                                @php
                                    $secondchincount2 = $chin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondchincount2 ? en2mm($secondchincount2) : '-' }}
                                </td>
                                @php
                                    $secondmoncount1 = $mon_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondmoncount1 ? en2mm($secondmoncount1) : '-' }}
                                </td>
                                @php
                                    $secondmoncount2 = $mon_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondmoncount2 ? en2mm($secondmoncount2) : '-' }}
                                </td>
                                @php
                                    $secondrakhinecount1 = $rakhine_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondrakhinecount1 ? en2mm($secondrakhinecount1) : '-' }}
                                </td>
                                @php
                                    $secondrakhinecount2 = $rakhine_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondrakhinecount2 ? en2mm($secondrakhinecount2) : '-' }}
                                </td>
                                @php
                                    $secondshancount1 = $shan_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondshancount1 ? en2mm($secondshancount1) : '-' }}
                                </td>
                                @php
                                    $secondshancount2 = $shan_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondshancount2 ? en2mm($secondshancount2) : '-' }}
                                </td>
                                @php
                                    $secondsagaingcount1 = $sagaing_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondsagaingcount1 ? en2mm($secondsagaingcount1) : '-' }}
                                </td>
                                @php
                                    $secondsagaingcount2 = $sagaing_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondsagaingcount2 ? en2mm($secondsagaingcount2) : '-' }}
                                </td>
                                @php
                                    $secondmdycount1 = $mdy_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondmdycount1 ? en2mm($secondmdycount1) : '-' }}
                                </td>
                                @php
                                    $secondmdycount2 = $mdy_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondmdycount2 ? en2mm($secondmdycount2) : '-' }}
                                </td>
                                @php
                                    $secondnptcount1 = $npt_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondnptcount1 ? en2mm($secondnptcount1) : '-' }}
                                </td>
                                @php
                                    $secondnptcount2 = $npt_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondnptcount2 ? en2mm($secondnptcount2) : '-' }}
                                </td>
                                @php
                                    $secondygncount1 = $ygn_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondygncount1 ? en2mm($secondygncount1) : '-' }}
                                </td>
                                @php
                                    $secondygncount2 = $ygn_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondygncount2 ? en2mm($secondygncount2) : '-' }}
                                </td>
                                @php
                                    $secondheadcount1 = $head_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondheadcount1 ? en2mm($secondheadcount1) : '-' }}
                                </td>
                                @php
                                    $secondheadcount2 = $head_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondheadcount2 ? en2mm($secondheadcount2) : '-' }}
                                </td>
                                @php
                                    $secondmagcount1 = $mag_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondmagcount1 ? en2mm($secondmagcount1) : '-' }}
                                </td>
                                @php
                                    $secondmagcount2 = $mag_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondmagcount2 ? en2mm($secondmagcount2) : '-' }}
                                </td>
                                @php
                                    $secondpagucount1 = $pagu_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondpagucount1 ? en2mm($secondpagucount1) : '-' }}
                                </td>
                                @php
                                    $secondpagucount2 = $pagu_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondpagucount2 ? en2mm($secondpagucount2) : '-' }}
                                </td>
                                @php
                                    $secondtntycount1 = $tnty_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondtntycount1 ? en2mm($secondtntycount1) : '-' }}
                                </td>
                                @php
                                    $secondtntycount2 = $tnty_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondtntycount2 ? en2mm($secondtntycount2) : '-' }}
                                </td>
                                @php
                                    $secondayacount1 = $aya_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondayacount1 ? en2mm($secondayacount1) : '-' }}
                                </td>
                                @php
                                    $secondayacount2 = $aya_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondayacount2 ? en2mm($secondayacount2) : '-' }}
                                </td>
                                @php
                                    $secondtotalstaff1 = $total_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                 @php
                                 $secondtotalstaff2 = $total_staffs
                                     ->where('gender_id', 2)
                                     ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                     ->count();
                             @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $secondtotalstaff1+$secondtotalstaff2 ? en2mm($secondtotalstaff1+$secondtotalstaff2):'-' }}
                                </td>
                               
                                {{-- <td class="border border-black p-2 font-semibold">
                                    {{ $secondtotalstaff2 ? en2mm($secondtotalstaff2) : '-' }}
                                </td> --}}
                            </tr>
                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="2">ပေါင်း</td>
                                <td class="border border-black p-2 font-semibold">
                                    {{ en2mm($second_payscales->sum(fn($scale) => $scale->staff->count()) + $first_payscales->sum(fn($scale) => $scale->staff->count())) }}
                                </td>
                                @php
                                    $totalkachinecount1 =
                                        $kachin_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $kachin_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalkachinecount1 ? en2mm($totalkachinecount1) : '-' }}
                                </td>
                                @php
                                    $totalkachinecount2 =
                                        $kachin_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $kachin_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalkachinecount2 ? en2mm($totalkachinecount2) : '-' }}
                                </td>
                                @php
                                    $totalkayahcount1 =
                                        $kayah_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $kayah_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalkayahcount1 ? en2mm($totalkayahcount1) : '-' }}
                                </td>
                                @php
                                    $totalkayahcount2 =
                                        $kayah_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $kayah_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalkayahcount2 ? en2mm($totalkayahcount2) : '-' }}
                                </td>
                                @php
                                    $totalkayincount1 =
                                        $kayin_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $kayin_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalkayincount1 ? en2mm($totalkayincount1) : '-' }}
                                </td>
                                @php
                                    $totalkayincount2 =
                                        $kayin_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $kayin_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalkayincount2 ? en2mm($totalkayincount2) : '-' }}
                                </td>
                                @php
                                    $totalchincount1 =
                                        $chin_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $chin_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalchincount1 ? en2mm($totalchincount1) : '-' }}
                                </td>
                                @php
                                    $totalchincount2 =
                                        $chin_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $chin_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalchincount2 ? en2mm($totalchincount2) : '-' }}
                                </td>
                                @php
                                    $totalmoncount1 =
                                        $mon_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $mon_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalmoncount1 ? en2mm($totalmoncount1) : '-' }}
                                </td>
                                @php
                                    $totalmoncount2 =
                                        $mon_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $mon_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalmoncount2 ? en2mm($totalmoncount2) : '-' }}
                                </td>
                                @php
                                    $totalrakhinecount1 =
                                        $rakhine_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $rakhine_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalrakhinecount1 ? en2mm($totalrakhinecount1) : '-' }}
                                </td>
                                @php
                                    $totalrakinecount2 =
                                        $rakhine_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $rakhine_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalrakinecount2 ? en2mm($totalrakinecount2) : '-' }}
                                </td>
                                @php
                                    $totalshancount1 =
                                        $shan_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $shan_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalshancount1 ? en2mm($totalshancount1) : '-' }}
                                </td>
                                @php
                                    $totalshancount2 =
                                        $shan_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $shan_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalshancount2 ? en2mm($totalshancount2) : '-' }}
                                </td>
                                @php
                                    $totalsagaingcount1 =
                                        $sagaing_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $sagaing_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalsagaingcount1 ? en2mm($totalsagaingcount1) : '-' }}
                                </td>
                                @php
                                    $totalsagaingcount2 =
                                        $sagaing_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $sagaing_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalsagaingcount2 ? en2mm($totalsagaingcount2) : '-' }}
                                </td>
                                @php
                                    $totalmdycount1 =
                                        $mdy_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $mdy_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalmdycount1 ? en2mm($totalmdycount1) : '-' }}
                                </td>
                                @php
                                    $totalmdycount2 =
                                        $mdy_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $mdy_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalmdycount2 ? en2mm($totalmdycount2) : '-' }}
                                </td>
                                @php
                                    $totalnptcount1 =
                                        $npt_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $npt_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalnptcount1 ? en2mm($totalnptcount1) : '-' }}
                                </td>
                                @php
                                    $totalnptcount2 =
                                        $npt_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $npt_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalnptcount2 ? en2mm($totalnptcount2) : '-' }}
                                </td>
                                @php
                                    $totalygncount1 =
                                        $ygn_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $ygn_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalygncount1 ? en2mm($totalygncount1) : '-' }}
                                </td>
                                @php
                                    $totalygncount2 =
                                        $ygn_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $ygn_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalygncount2 ? en2mm($totalygncount2) : '-' }}
                                </td>
                                @php
                                    $totalheadcount1 =
                                        $head_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $head_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalheadcount1 ? en2mm($totalheadcount1) : '-' }}
                                </td>
                                @php
                                    $totalheadcount2 =
                                        $head_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $head_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalheadcount2 ? en2mm($totalheadcount2) : '-' }}
                                </td>
                                @php
                                    $totalmagcount1 =
                                        $mag_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $mag_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalmagcount1 ? en2mm($totalmagcount1) : '-' }}
                                </td>
                                @php
                                    $totalmagcount2 =
                                        $mag_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $mag_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalmagcount2 ? en2mm($totalmagcount2) : '-' }}
                                </td>
                                @php
                                    $totalpagucount1 =
                                        $pagu_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $pagu_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalpagucount1 ? en2mm($totalpagucount1) : '-' }}
                                </td>
                                @php
                                    $totalpagucount2 =
                                        $pagu_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $pagu_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalpagucount2 ? en2mm($totalpagucount2) : '-' }}
                                </td>
                                @php
                                    $totaltntycount1 =
                                        $tnty_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $tnty_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totaltntycount1 ? en2mm($totaltntycount1) : '-' }}
                                </td>
                                @php
                                    $totaltntycount2 =
                                        $tnty_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $tnty_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totaltntycount2 ? en2mm($totaltntycount2) : '-' }}
                                </td>
                                @php
                                    $totalayacount1 =
                                        $aya_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $aya_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalayacount1 ? en2mm($totalayacount1) : '-' }}
                                </td>
                                @php
                                    $totalayacount2 =
                                        $aya_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $aya_staffs
                                            ->where('gender_id', 2)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalayacount2 ? en2mm($totalayacount2) : '-' }}
                                </td>
                                @php
                                    $totalstaffcount1 =
                                        $total_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                            ->count() +
                                        $total_staffs
                                            ->where('gender_id', 1)
                                            ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                            ->count();
                                @endphp
                                 @php
                                 $totalstaffcount2 =
                                     $total_staffs
                                         ->where('gender_id', 2)
                                         ->whereIn('payscale_id', $second_payscales->pluck('id'))
                                         ->count() +
                                     $total_staffs
                                         ->where('gender_id', 2)
                                         ->whereIn('payscale_id', $first_payscales->pluck('id'))
                                         ->count();
                             @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $totalstaffcount1+$totalstaffcount2 ? en2mm($totalstaffcount1+$totalstaffcount2) : '-'}}
                                </td>
                               
                                {{-- <td class="border border-black p-2 font-semibold">
                                    {{ $totalstaffcount2 ? en2mm($totalstaffcount2) : '-' }}
                                </td> --}}
                            </tr>

                            {{-- @foreach ($third_payscales as $payscale)
                            <tr>
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2">{{$payscale->name}}</td>
                                <td class="border border-black p-2">{{en2mm($payscale->allowed_qty)}}</td>
                                <td class="border border-black p-2">{{en2mm($kachin_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($kachin_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($kayah_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($kayah_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($kayin_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($kayin_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($chin_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($chin_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($mon_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($mon_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($rakhine_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($rakhine_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($shan_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($shan_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($sagaing_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($sagaing_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($mdy_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($mdy_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($npt_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($npt_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($ygn_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($ygn_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($head_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($head_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($mag_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($mag_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($pagu_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($pagu_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($tnty_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($tnty_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($aya_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($aya_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($total_staffs->where('gender_id', 1)->where('payscale_id', $payscale->id)->count())}}</td>
                                <td class="border border-black p-2">{{en2mm($total_staffs->where('gender_id', 2)->where('payscale_id', $payscale->id)->count())}}</td>
                            </tr>
                        @endforeach --}}
                            <tr>
                                <td class="border border-black p-2 font-semibold" colspan="2">
                                    {{ $third_payscales[0]->staff_type->name }}</td>
                                <td class="border border-black p-2 font-semibold">
                                    {{ en2mm($third_payscales->sum(fn($scale) => $scale->staff->count())) }}</td>
                                @php
                                    $thirdkachincount1 = $kachin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdkachincount1 ? en2mm($thirdkachincount1) : '-' }}
                                </td>
                                @php
                                    $thirdkachincount2 = $kachin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdkachincount2 ? en2mm($thirdkachincount2) : '-' }}
                                </td>
                                @php
                                    $thirdkayahcount1 = $kayah_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdkayahcount1 ? en2mm($thirdkayahcount1) : '-' }}
                                </td>
                                @php
                                    $thirdkayahcount2 = $kayah_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdkayahcount2 ? en2mm($thirdkayahcount2) : '-' }}
                                </td>
                                @php
                                    $thirdkayincount1 = $kayin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdkayincount1 ? en2mm($thirdkayincount1) : '-' }}
                                </td>
                                @php
                                    $thirdkayincount2 = $kayin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdkayincount2 ? en2mm($thirdkayincount2) : '-' }}
                                </td>
                                @php
                                    $thirdchincount1 = $chin_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdchincount1 ? en2mm($thirdchincount1) : '-' }}
                                </td>
                                @php
                                    $thirdchincount2 = $chin_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdchincount2 ? en2mm($thirdchincount2) : '-' }}
                                </td>
                                @php
                                    $thirdmoncount1 = $mon_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdmoncount1 ? en2mm($thirdmoncount) : '-' }}
                                </td>
                                @php
                                    $thirdmoncount2 = $mon_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdmoncount2 ? en2mm($thirdmoncount2) : '-' }}
                                </td>
                                @php
                                    $thirdrakhinecount1 = $rakhine_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdrakhinecount1 ? en2mm($thirdrakhinecount1) : '-' }}
                                </td>
                                @php
                                    $thirdrakhinecount2 = $rakhine_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdrakhinecount2 ? en2mm($thirdrakhinecount2) : '-' }}
                                </td>
                                @php
                                    $thirdshancount1 = $shan_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdshancount1 ? en2mm($thirdshancount1) : '-' }}
                                </td>
                                @php
                                    $thirdshancount2 = $shan_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdshancount2 ? en2mm($thirdshancount2) : '-' }}
                                </td>
                                @php
                                    $thirdsagaingcount1 = $sagaing_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdsagaingcount1 ? en2mm($thirdsagaingcount1) : '-' }}
                                </td>
                                @php
                                    $thirdsagaingcount2 = $sagaing_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdsagaingcount2 ? en2mm($thirdsagaingcount2) : '-' }}
                                </td>
                                @php
                                    $thirdmdycount1 = $mdy_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdmdycount1 ? en2mm($thirdmdycount1) : '-' }}
                                </td>
                                @php
                                    $thirdmdycount2 = $mdy_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdmdycount2 ? en2mm($thirdmdycount2) : '-' }}
                                </td>
                                @php
                                    $thirdnptcount1 = $npt_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdnptcount1 ? en2mm($thirdnptcount1) : '-' }}
                                </td>
                                @php
                                    $thirdnptcount2 = $npt_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdnptcount2 ? en2mm($thirdnptcount2) : '-' }}
                                </td>
                                @php
                                    $thirdygncount1 = $ygn_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdygncount1 ? en2mm($thirdygncount1) : '-' }}
                                </td>
                                @php
                                    $thirdygncount2 = $ygn_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdygncount2 ? en2mm($thirdygncount2) : '-' }}
                                </td>
                                @php
                                    $thirdheadcount1 = $head_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdheadcount1 ? en2mm($thirdheadcount1) : '-' }}
                                </td>
                                @php
                                    $thirdheadcount2 = $head_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdheadcount2 ? en2mm($thirdheadcount2) : '-' }}
                                </td>
                                @php
                                    $thirdmagcount1 = $mag_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdmagcount1 ? en2mm($thirdmagcount1) : '-' }}
                                </td>
                                @php
                                    $thirdmagcount2 = $mag_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdmagcount2 ? en2mm($thirdmagcount2) : '-' }}
                                </td>
                                @php
                                    $thirdpagucount1 = $pagu_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdpagucount1 ? en2mm($thirdpagucount1) : '-' }}
                                </td>
                                @php
                                    $thirdpagucount2 = $pagu_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdpagucount2 ? en2mm($thirdpagucount2) : '-' }}
                                </td>
                                @php
                                    $thirdtntycount1 = $tnty_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdtntycount1 ? en2mm($thirdtntycount1) : '-' }}
                                </td>
                                @php
                                    $thirdtntycount2 = $tnty_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdtntycount2 ? en2mm($thirdtntycount2) : '-' }}
                                </td>
                                @php
                                    $thirdayacount1 = $aya_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdayacount1 ? en2mm($thirdayacount1) : '-' }}
                                </td>
                                @php
                                    $thirdayacount2 = $aya_staffs
                                        ->where('gender_id', 2)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdayacount2 ? en2mm($thirdayacount2) : '-' }}
                                </td>
                                @php
                                    $thirdtotalstaffcount1 = $total_staffs
                                        ->where('gender_id', 1)
                                        ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                        ->count();
                                @endphp
                                 @php
                                 $thirdtotalstaffcount2 = $total_staffs
                                     ->where('gender_id', 2)
                                     ->whereIn('payscale_id', $third_payscales->pluck('id'))
                                     ->count();
                             @endphp
                                <td class="border border-black p-2 font-semibold">
                                    {{ $thirdtotalstaffcount1+$thirdtotalstaffcount2 ? en2mm($thirdtotalstaffcount1+$thirdtotalstaffcount2): '-' }}
                                </td>
                               
                              
                            </tr>




                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

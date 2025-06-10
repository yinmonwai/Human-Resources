<body>
    <div class="container">

        <div class="table-container">
            <table class="">
                <tr>
                    <th style="font-weight:bold;" colspan="50">
                        ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                    </th>
                </tr>
                <tr>
                    <th style="font-weight:bold;" colspan="50">
                        တိုင်းဒေသကြီး/ပြည်နယ်ညွှန်ကြားရေးမှူးရုံးများ၏ ဖွဲ့စည်းပုံ၊ ခန့်အပ်၊ ပို/လို အင်အားစာရင်း
                    </th>
                </tr>
                <tr>
                    <th style="font-weight:bold;" colspan="50">
                        @php
                            use Carbon\Carbon;
                        @endphp
                        {{ formatDMYmm(Carbon::now()) }}
                    </th>
                </tr>
            </table>
            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="font-weight:bold;">စဥ်</th>
                        <th rowspan="2" style="font-weight:bold;">ရာထူး</th>
                        <th colspan="3" style="font-weight:bold;">ရန်ကုန်</th>
                        <th colspan="3" style="font-weight:bold;">နေပြည်တော်</th>
                        <th colspan="3" style="font-weight:bold;">မန္တလေးတိုင်း</th>
                        <th colspan="3" style="font-weight:bold;">ရှမ်းပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">မွန်ပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">ဧရာဝတီတိုင်း</th>
                        <th colspan="3" style="font-weight:bold;">စစ်ကိုင်းတိုင်း</th>
                        <th colspan="3" style="font-weight:bold;">တနင်္သာရီတိုင်း</th>
                        <th colspan="3" style="font-weight:bold;">ကရင်ပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">ပဲခူးတိုင်း</th>
                        <th colspan="3" style="font-weight:bold;">မကွေးတိုင်း</th>
                        <th colspan="3" style="font-weight:bold;">ကယားပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">ကချင်ပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">ရခိုင်ပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">ချင်းပြည်နယ်</th>
                        <th colspan="3" style="font-weight:bold;">စုစုပေါင်း</th>
                    </tr>
                    <tr>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                        <th style="font-weight:bold;">ဖွဲ့</th>
                        <th style="font-weight:bold;">ခန့်</th>
                        <th style="font-weight:bold;">ပို/လို</th>
                    </tr>
                </thead>
                <tbody>
                     @php
                        $total_allowed_qty = 0;
                        $_total_allowed_qty = 0;
                        $total_yangon = 0;
                        $total_nay_pyi_thaw = 0;
                        $total_mandalay = 0;
                        $total_shan = 0;
                        $total_mon = 0;
                        $total_aya = 0;
                        $total_sagaing = 0;
                        $total_tanindaryi = 0;
                        $total_kayin = 0;
                        $total_bago = 0;
                        $total_magway = 0;
                        $total_kayah = 0;
                        $total_kachin = 0;
                        $total_rakhine = 0;
                        $total_chin = 0;
                        $total_all = 0;
                        $total_allowed_quantity_by_rank = 0;
                    @endphp


                    @foreach ($ranks as $rank)
                        @php
                            $withRetireType1 = $rank->staffs->where('current_division_id', 12)->whereNotNull('retire_type_id')->count();
                            $count_yangon = $rank->staffs->where('current_division_id', 12)->count()-$withRetireType1;
                            $withRetireType2 = $rank->staffs->where('current_division_id', 13)->whereNotNull('retire_type_id')->count();
                            $count_nay_pyi_thaw =$rank->staffs->where('current_division_id', 13)->count()-$withRetireType2 ;
                            $withRetireType3 = $rank->staffs->where('current_division_id', 14)->whereNotNull('retire_type_id')->count();
                            $count_mandalay = $rank->staffs->where('current_division_id', 14)->count()-$withRetireType3;
                             $withRetireType4 = $rank->staffs->where('current_division_id', 15)->whereNotNull('retire_type_id')->count();
                            $count_shan = $rank->staffs->where('current_division_id', 15)->count()-$withRetireType4;
                             $withRetireType5 = $rank->staffs->where('current_division_id', 16)->whereNotNull('retire_type_id')->count();
                            $count_mon = $rank->staffs->where('current_division_id', 16)->count()-$withRetireType5;
                            $withRetireType6 = $rank->staffs->where('current_division_id', 17)->whereNotNull('retire_type_id')->count();
                            $count_aya = $rank->staffs->where('current_division_id', 17)->count()-$withRetireType6;
                            $withRetireType7 = $rank->staffs->where('current_division_id', 18)->whereNotNull('retire_type_id')->count();
                            $count_sagaing = $rank->staffs->where('current_division_id', 18)->count()-$withRetireType7;
                             $withRetireType8 = $rank->staffs->where('current_division_id', 19)->whereNotNull('retire_type_id')->count();
                            $count_tanindaryi = $rank->staffs->where('current_division_id', 19)->count()-$withRetireType8;
                            $withRetireType9 = $rank->staffs->where('current_division_id', 20)->whereNotNull('retire_type_id')->count();
                            $count_kayin = $rank->staffs->where('current_division_id', 20)->count()-$withRetireType9;
                            $withRetireType10 = $rank->staffs->where('current_division_id', 21)->whereNotNull('retire_type_id')->count();
                            $count_bago = $rank->staffs->where('current_division_id', 21)->count()-$withRetireType10;
                            $withRetireType11 = $rank->staffs->where('current_division_id', 22)->whereNotNull('retire_type_id')->count();
                            $count_magway = $rank->staffs->where('current_division_id', 22)->count()-$withRetireType11;
                            $withRetireType12 = $rank->staffs->where('current_division_id', 23)->whereNotNull('retire_type_id')->count();
                            $count_kayah = $rank->staffs->where('current_division_id', 23)->count()-$withRetireType12;
                            $withRetireType13 = $rank->staffs->where('current_division_id', 24)->whereNotNull('retire_type_id')->count();
                            $count_kachin = $rank->staffs->where('current_division_id', 24)->count()-$withRetireType13;
                            $withRetireType14 = $rank->staffs->where('current_division_id', 25)->whereNotNull('retire_type_id')->count();
                            $count_rakhine = $rank->staffs->where('current_division_id', 25)->count()-$withRetireType14;
                            $withRetireType15 = $rank->staffs->where('current_division_id', 26)->whereNotNull('retire_type_id')->count();
                            $count_chin = $rank->staffs->where('current_division_id', 26)->count()-$withRetireType15;
                            $count_total =$count_yangon+$count_nay_pyi_thaw+ $count_mandalay+$count_shan+$count_mon+$count_aya+$count_sagaing+$count_tanindaryi+$count_kayin+$count_bago+ $count_magway+$count_kayah+$count_kachin+$count_rakhine+$count_chin;
                        @endphp
                        @php
                            $total_allowed_quantity_by_rank = $rank->allowed_qty * 15;
                        @endphp
                        <tr>
                            <td>{{ en2mm($loop->index + 1) }}</td>
                            <td>{{ $rank->name }}</td>
                                @php
                                $ygnAllowQty=$rank->ranks->where('division_id', 12)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $ygnAllowQty ? en2mm($ygnAllowQty):'-' }}
                            </td>
                            @php
                            $khantygnstaff=$count_yangon
                            @endphp
                            <td>{{ $khantygnstaff ? en2mm($khantygnstaff):'-' }}</td>
                            @php
                            $ygnpolo=$khantygnstaff - $ygnAllowQty
                            @endphp
                            <td>
                                {{ $ygnpolo ?$ygnpolo > 0 ? '(+)'. en2mm($ygnpolo):en2mm($ygnpolo):'-' }}</td>
                                @php
                                $nptAllowQty=$rank->ranks->where('division_id', 13)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $nptAllowQty ? en2mm($nptAllowQty):'-' }}</td>
                                @php
                                $khantnpt=$count_nay_pyi_thaw
                                @endphp
                            <td>{{ $khantnpt ? en2mm($khantnpt):'-' }}</td>
                            
                            @php
                            $nptpolo=$khantnpt -$nptAllowQty
                            @endphp

                            <td>
                                {{ $nptpolo ? $nptpolo > 0 ? '(+)'. en2mm($nptpolo): en2mm($nptpolo):'-' }}</td>
                                @php
                                $mdyAllowQty=$rank->ranks->where('division_id', 14)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $mdyAllowQty ? en2mm($mdyAllowQty):'-' }}</td>
                                @php
                                $khantmdy=$count_mandalay
                                @endphp
                            <td>{{ $khantmdy ? en2mm($khantmdy):'-' }}</td>
                            
                            @php
                            $mdypolo=$khantmdy - $mdyAllowQty
                            @endphp
                            <td>
                                {{ $mdypolo ? $mdypolo > 0 ? '(+)'. en2mm($mdypolo): en2mm($mdypolo):'-' }}</td>
                                @php
                                $shanAllowQty=$rank->ranks->where('division_id', 15)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $shanAllowQty ? en2mm($shanAllowQty):'-' }}</td>
                                @php
                                $khantshan=$count_shan
                                @endphp
                            <td>{{$khantshan ? en2mm($khantshan):'-' }}</td>
                            @php
                            $shanpolo=$khantshan - $shanAllowQty
                            @endphp
                            <td>
                                {{ $shanpolo ? $shanpolo > 0 ? '(+)'. en2mm($shanpolo):en2mm($shanpolo):'-' }}</td>
                                @php
                                $monAllowQty=$rank->ranks->where('division_id', 16)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $monAllowQty ? en2mm($monAllowQty):'-' }}</td>
                                @php
                                    $khantmon=$count_mon
                                @endphp
                            <td>{{ $khantmon ? en2mm($khantmon):'-' }}</td>
                            
                            @php
                            $monpolo =$khantmon - $monAllowQty
                            @endphp
                            <td>
                                {{ $monpolo ?$monpolo > 0 ? '(+)'. en2mm($monpolo): en2mm($monpolo):'-'}}</td>
                                @php
                                $ayaAllowQty=$rank->ranks->where('division_id', 17)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $ayaAllowQty ? en2mm($ayaAllowQty):'-' }}</td>
                                @php
                                    $khantaya =$count_aya
                                @endphp
                            <td>{{ $khantaya ? en2mm($khantaya):'-' }}</td>
                            @php
                            $ayapolo=$count_aya - ($rank->getDivisionRankById(17)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $ayapolo ?$ayapolo > 0 ? '(+)'. en2mm($ayapolo): en2mm($ayapolo):'-' }}</td>
                                @php
                                $sagaingAllowQty=$rank->ranks->where('division_id', 18)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $sagaingAllowQty ? en2mm($sagaingAllowQty):'-' }}</td>
                                @php
                                $khantsagaing=$count_sagaing
                                @endphp
                            <td>{{ $khantsagaing ? en2mm($khantsagaing):'-' }}</td>
                            @php
                                $sagaingpolo = $count_sagaing - ($rank->getDivisionRankById(18)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $sagaingpolo ?$sagaingpolo > 0 ? '(+)'. en2mm($sagaingpolo): en2mm($sagaingpolo) :'-' }}</td>
                                @php
                                $tanindaryiAllowQty=$rank->ranks->where('division_id', 19)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $tanindaryiAllowQty ? en2mm($tanindaryiAllowQty):'-' }}</td>
                                @php
                                $khanttanindaryi=$count_tanindaryi
                                @endphp
                            <td>{{ $khanttanindaryi ? en2mm($khanttanindaryi):'-'}}</td>
                            
                            @php
                            $tanindaryipolo=$count_tanindaryi - ($rank->getDivisionRankById(19)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $tanindaryipolo ?$tanindaryipolo > 0 ? '(+)'. en2mm($tanindaryipolo): en2mm($tanindaryipolo):'-' }}</td>
                                @php
                                $kayinAllowQty=$rank->ranks->where('division_id', 20)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $kayinAllowQty ? en2mm($kayinAllowQty):'-' }}</td>
                                @php
                                $khantkayin =$count_kayin
                                @endphp
                            <td>{{$khantkayin ? en2mm($khantkayin):'-'}}</td>
                            @php
                            $kayinpolo = $count_kayin - ($rank->getDivisionRankById(20)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $kayinpolo ?$kayinpolo > 0 ? '(+)'. en2mm($kayinpolo): en2mm($kayinpolo):'-' }}</td>
                                @php
                                $bagoAllowQty=$rank->ranks->where('division_id', 21)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $bagoAllowQty ? en2mm($bagoAllowQty):'-' }}</td>
                                @php
                                $khantbago =$count_bago
                                @endphp
                            <td>{{ $khantbago ? en2mm($khantbago):'-' }}</td>
                            @php
                            $bagopolo =$count_bago - ($rank->getDivisionRankById(21)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $bagopolo ? $bagopolo > 0 ? '(+)'. en2mm($bagopolo): en2mm($bagopolo):'-'}}</td>
                                @php
                                $magwayAllowQty=$rank->ranks->where('division_id', 22)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $magwayAllowQty ? en2mm($magwayAllowQty):'-' }}</td>
                                @php
                                $khantmagway =$count_magway
                                @endphp
                            <td>{{ $khantmagway ? en2mm($khantmagway):'-' }}</td>
                            @php
                                $magwaypolo =$count_magway - ($rank->getDivisionRankById(22)?->allowed_qty)
                            @endphp
                            <td>
                               {{ $magwaypolo ?$magwaypolo > 0 ? '(+)'. en2mm($magwaypolo): en2mm($magwaypolo):'-'}}</td>
                               @php
                               $kayahAllowQty =$rank->ranks->where('division_id', 23)->first()?->allowed_qty
                               @endphp
                            <td>
                                {{ $kayahAllowQty ? en2mm($kayahAllowQty):'-' }}</td>
                                @php
                                $khantkayah = $count_kayah
                                @endphp
                            <td>{{$khantkayah ? en2mm($khantkayah):'-'}}</td>
                            @php
                            $kayahpolo = $count_kayah -($rank->getDivisionRankById(23)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $kayahpolo ?$kayahpolo > 0 ? '(+)'. en2mm($kayahpolo): en2mm($kayahpolo):'-' }}</td>
                                @php
                                $kachinAllowQty = $rank->ranks->where('division_id', 24)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $kachinAllowQty ? en2mm($kachinAllowQty):'-' }}</td>
                                @php
                                $khantkachin = $count_kachin
                                @endphp
                            <td>{{ $khantkachin ? en2mm($khantkachin):'-' }}</td>
                            @php
                            $kachinpolo= $count_kachin -($rank->getDivisionRankById(24)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $kachinpolo ?$kachinpolo > 0 ? '(+)'. en2mm($kachinpolo): en2mm($kachinpolo):'-'}}
                            </td>
                            @php
                            $rakhineAllowQty = $rank->ranks->where('division_id', 25)->first()?->allowed_qty
                            @endphp
                            <td>
                                {{ $rakhineAllowQty ? en2mm($rakhineAllowQty):'-'}}</td>
                                @php
                                  $khantrakhine = $count_rakhine
                                @endphp
                            <td>{{ $khantrakhine ? en2mm($khantrakhine):'-'}}</td>
                            @php
                            $rakhinepolo = $count_rakhine - ($rank->getDivisionRankById(25)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $rakhinepolo ?$rakhinepolo > 0 ? '(+)'. en2mm($rakhinepolo): en2mm($rakhinepolo):'-' }}</td>
                                @php
                                $chinAllowQty = $rank->ranks->where('division_id', 26)->first()?->allowed_qty
                                @endphp
                            <td>
                                {{ $chinAllowQty ? en2mm($chinAllowQty):'-' }}</td>
                                @php
                                $khantchin = $count_chin
                                @endphp
                            <td>{{ $khantchin ? en2mm($khantchin):'-' }}</td>
                            @php
                            $chinpolo = $count_chin - ($rank->getDivisionRankById(26)?->allowed_qty)
                            @endphp
                            <td>
                                {{ $chinpolo ?$chinpolo > 0 ? '(+)'. en2mm($chinpolo): en2mm($chinpolo):'-'}}</td>
                                @php
                                $totalAllowQty = $rank->getRankByDivRange(12,26)->sum('allowed_qty')
                                @endphp
                            <td>
                                {{ $totalAllowQty ? en2mm($totalAllowQty) : '-' }}</td>
                                @php
                                $totalcount = $count_total
                                @endphp
                            <td>{{ $totalcount ? en2mm($totalcount):'-'}}</td>
                            @php
                            $totalpolo = $count_total - ($rank->getRankByDivRange(12,26)->sum('allowed_qty'))
                            @endphp
                            <td>
                                {{ $totalpolo ?$totalpolo > 0 ? '(+)'. en2mm($totalpolo): en2mm($totalpolo):'-' }}</td>
                        </tr>
                        @php
                            $total_allowed_qty += $rank->allowed_qty;
                            $_total_allowed_qty += $total_allowed_quantity_by_rank;
                            $total_yangon += $count_yangon;
                            $total_nay_pyi_thaw += $count_nay_pyi_thaw;
                            $total_mandalay += $count_mandalay;
                            $total_shan += $count_shan;
                            $total_mon += $count_mon;
                            $total_aya += $count_aya;
                            $total_sagaing += $count_sagaing;
                            $total_tanindaryi += $count_tanindaryi;
                            $total_kayin += $count_kayin;
                            $total_bago += $count_bago;
                            $total_magway += $count_magway;
                            $total_kayah += $count_kayah;
                            $total_kachin += $count_kachin;
                            $total_rakhine += $count_rakhine;
                            $total_chin += $count_chin;
                            $total_all += $count_total;
                        @endphp
                    @endforeach
                    <tr class="font-bold">
                        <td></td>
                        <td>စုစုပေါင်း</td>
                        @php
                            $ygnAllowQty = getTotalAllowQtyByDivId(12)
                        @endphp
                        <td>{{ $ygnAllowQty ? en2mm($ygnAllowQty):'-' }}</td>
                        @php
                        $totalygncount = $total_yangon
                        @endphp
                        <td>{{ $totalygncount ? en2mm($totalygncount):'-' }}</td>
                        @php
                        $totalygnpolo = getTotalAllowQtyByDivId(12) - $total_yangon 
                        @endphp
                        <td>
                            {{ $totalygnpolo ? en2mm($totalygnpolo):'-' }}</td>
                            @php
                            $totalnptAllowQty = getTotalAllowQtyByDivId(13)
                            @endphp
                        <td>{{ $totalnptAllowQty ? en2mm($totalnptAllowQty):'-' }}</td>
                        @php
                        $totalnptcount = $total_nay_pyi_thaw
                        @endphp
                        <td>{{ $totalnptcount ? en2mm($totalnptcount):'-' }}</td>
                        @php
                           $totalnptpolo =  getTotalAllowQtyByDivId(13) - $total_nay_pyi_thaw 
                        @endphp
                        <td>
                            {{ $totalnptpolo ? en2mm($totalnptpolo):'-' }}</td>
                            @php
                            $totalmdyAllowQty = getTotalAllowQtyByDivId(14)
                            @endphp
                        <td>{{ $totalmdyAllowQty ? en2mm($totalmdyAllowQty):'-' }}</td>
                        @php
                            $totalmdycount = $total_mandalay
                        @endphp
                        <td>{{ $totalmdycount ? en2mm($totalmdycount):'-'}}</td>
                        @php
                            $totalmdypolo =  getTotalAllowQtyByDivId(14) - $total_mandalay 
                        @endphp
                        <td>
                            {{ $totalmdypolo  ? en2mm($totalmdypolo) :'-' }}</td>
                            @php
                            $totalshanAllowQty = getTotalAllowQtyByDivId(15)
                            @endphp
                        <td>{{ $totalshanAllowQty ? en2mm($totalshanAllowQty):'-' }}</td>
                        @php
                        $totalshancount = $total_shan
                        @endphp
                        <td>{{ $totalshancount ? en2mm($totalshancount):'-' }}</td>
                        @php
                        $totalshanpolo = getTotalAllowQtyByDivId(15)  -  $total_shan 
                        @endphp
                        <td>{{ $totalshanpolo ? en2mm($totalshanpolo):'-' }}
                        </td>
                        @php
                        $totalmonAllowQty = getTotalAllowQtyByDivId(16)
                        @endphp
                        <td>{{ $totalmonAllowQty ? en2mm($totalmonAllowQty):'-' }}</td>
                        @php
                            $totalmoncount = $total_mon
                        @endphp
                        <td>{{ $totalmoncount ? en2mm($totalmoncount):'-' }}</td>
                        @php
                        $totalmonpolo = getTotalAllowQtyByDivId(16)  -  $total_mon
                        @endphp
                        <td>{{ $totalmonpolo  ?en2mm($totalmonpolo):'-' }}
                        </td>
                        @php
                        $totalayaAllowQty = getTotalAllowQtyByDivId(17)
                        @endphp
                        <td>{{ $totalayaAllowQty ? en2mm($totalayaAllowQty):'-' }}</td>
                        @php
                        $totalayacount = $total_aya
                        @endphp
                        <td>{{ $totalayacount ? en2mm($totalayacount):'-' }}</td>
                        @php
                        $totalayapolo = getTotalAllowQtyByDivId(17)  -  $total_aya 
                        @endphp
                        <td>{{ $totalayapolo ? en2mm($totalayapolo) :'-' }}
                        </td>
                        @php
                        $totalsagaingAllowQty = getTotalAllowQtyByDivId(18)
                        @endphp
                        <td>{{ $totalsagaingAllowQty ? en2mm($totalsagaingAllowQty):'-' }}</td>
                        @php
                        $totalsagaingcount = $total_sagaing
                        @endphp
                        <td>{{ $totalsagaingcount ? en2mm($totalsagaingcount):'-'}}</td>
                        @php
                        $totalsagaingpolo = getTotalAllowQtyByDivId(18) - $total_sagaing 
                        @endphp
                        <td>
                            {{ $totalsagaingpolo ? en2mm($totalsagaingpolo):'-'}}</td>
                            @php
                            $totaltanindaryiAllowQty = getTotalAllowQtyByDivId(19)
                            @endphp
                        <td>{{ $totaltanindaryiAllowQty ? en2mm($totaltanindaryiAllowQty):'-' }}</td>
                        @php
                        $totaltanindaryicount = $total_tanindaryi
                        @endphp
                        <td>{{ $totaltanindaryicount ? en2mm($totaltanindaryicount) :'-'}}</td>
                        @php
                        $totaltanindaryipolo = getTotalAllowQtyByDivId(19) - $total_tanindaryi  
                        @endphp
                        <td>
                            {{ $totaltanindaryipolo ? en2mm($totaltanindaryipolo):'-' }}</td>
                            @php
                            $totalkayinAllowQty = getTotalAllowQtyByDivId(20)
                            @endphp
                        <td>{{ $totalkayinAllowQty ? en2mm($totalkayinAllowQty):'-' }}</td>
                        @php
                        $totalkayincount = $total_kayin
                        @endphp
                        <td>{{ $totalkayincount ? en2mm($totalkayincount):'-' }}</td>
                        @php
                        $totalkayinpolo = getTotalAllowQtyByDivId(20) - $total_kayin  
                        @endphp
                        <td>{{ $totalkayinpolo ? en2mm($totalkayinpolo):'-' }}
                        </td>
                        @php
                        $totalbagoAllowQty = getTotalAllowQtyByDivId(21)
                        @endphp
                        <td>{{ $totalbagoAllowQty ? en2mm($totalbagoAllowQty): '-' }}</td>
                        @php
                        $totalbagocount = $total_bago
                        @endphp
                        <td>{{ $totalbagocount  ? en2mm($totalbagocount) : '-' }}</td>
                        @php
                        $totalbagopolo = getTotalAllowQtyByDivId(21) - $total_bago  
                        @endphp
                        <td>{{ $totalbagopolo ? en2mm($totalbagopolo):'-' }}
                        </td>
                        @php
                        $totalmagwayAllowQty = getTotalAllowQtyByDivId(22)
                        @endphp
                        <td>{{ $totalmagwayAllowQty ? en2mm($totalmagwayAllowQty):'-' }}</td>
                        @php
                        $totalmagwaycount = $total_magway
                        @endphp
                        <td>{{ $totalmagwaycount ? en2mm($totalmagwaycount):'-' }}</td>
                        @php
                        $totalmagwaypolo = getTotalAllowQtyByDivId(22) - $total_magway 
                        @endphp
                        <td>
                            {{ $totalmagwaypolo ? en2mm($totalmagwaypolo):'-' }}</td>
                            @php
                            $totalkayahAllowQty = getTotalAllowQtyByDivId(23)
                            @endphp
                        <td>{{ $totalkayahAllowQty ? en2mm($totalkayahAllowQty):'-' }}</td>
                        @php
                        $totalkayahcount = $total_kayah
                        @endphp
                        <td>{{ $totalkayahcount ? en2mm($totalkayahcount):'-' }}</td>
                        @php
                        $totalkayahpolo = getTotalAllowQtyByDivId(23) - $total_kayah 
                        @endphp
                        <td>{{$totalkayahpolo ? en2mm($totalkayahpolo):'-' }}
                        </td>
                        @php
                        $totalkachinAllowQty = getTotalAllowQtyByDivId(24)
                        @endphp
                        <td>{{ $totalkachinAllowQty ? en2mm($totalkachinAllowQty):'' }}</td>
                        @php
                        $totalkachincount =$total_kachin 
                        @endphp
                        <td>{{ $totalkachincount ? en2mm($totalkachincount) :'-' }}</td>
                        @php
                        $totalkachinpolo =$totalkachinAllowQty- $totalkachincount
                        @endphp
                        <td>
                            {{ $totalkachinpolo ? en2mm($totalkachinpolo):'-' }}</td>
                            @php
                                $totalrakhineAllowQty = getTotalAllowQtyByDivId(25)
                            @endphp
                        <td>{{ $totalrakhineAllowQty ? en2mm($totalrakhineAllowQty):'-' }}</td>
                        @php
                        $totalrakhinecount = $total_rakhine
                        @endphp
                        <td>{{ $totalrakhinecount ? en2mm($totalrakhinecount):'-' }}</td>
                        @php
                           $totalrakhinepolo =getTotalAllowQtyByDivId(25) - $total_rakhine  
                        @endphp
                        <td>
                            {{ $totalrakhinepolo ? en2mm($totalrakhinepolo):'-'}}</td>
                            @php
                            $totalchinAllowQty = getTotalAllowQtyByDivId(26)
                            @endphp
                        <td>{{ $totalchinAllowQty ? en2mm($totalchinAllowQty) :'-'}}</td>
                        @php
                        $totalchincount = $total_chin
                        @endphp
                        <td>{{ $totalchincount ? en2mm($totalchincount):'-' }}</td>
                        @php
                            $totalchinpolo = getTotalAllowQtyByDivId(26) - $total_chin
                        @endphp
                        <td>{{ $totalchinpolo ? en2mm($totalchinpolo):'-'}}
                        </td>
                        @php
                        $totalFinalAllowQty = getTotalAllowQtyByDivIdRange(12,26)
                        @endphp
                        <td>{{ $totalFinalAllowQty ? en2mm($totalFinalAllowQty):'-' }}</td>
                        @php
                        $totalFinalcount =$total_all 
                        @endphp
                        <td>{{ $totalFinalcount ? en2mm($totalFinalcount):'-'}}</td>
                        @php
                        $totalFinalpolo = getTotalAllowQtyByDivIdRange(12,26) - $total_all
                        @endphp
                        <td>{{ $totalFinalpolo ? en2mm($totalFinalpolo):'-' }}
                        </td>
                    </tr>
                </tbody>
            </table>
</body>

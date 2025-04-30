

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
                        {{formatDMYmm(Carbon::now())}}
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
                    @endphp
                    @foreach ($ranks as $rank)
                                        @php
                                            $count_yangon = $yangon->where('id', $rank->id)->count();
                                            $count_nay_pyi_thaw = $nay_pyi_thaw->where('id', $rank->id)->count();
                                            $count_mandalay = $mandalay->where('id', $rank->id)->count();
                                            $count_shan = $shan->where('id', $rank->id)->count();
                                            $count_mon = $mon->where('id', $rank->id)->count();
                                            $count_aya = $aya->where('id', $rank->id)->count();
                                            $count_sagaing = $sagaing->where('id', $rank->id)->count();
                                            $count_tanindaryi = $tanindaryi->where('id', $rank->id)->count();
                                            $count_kayin = $kayin->where('id', $rank->id)->count();
                                            $count_bago = $bago->where('id', $rank->id)->count();
                                            $count_magway = $magway->where('id', $rank->id)->count();
                                            $count_kayah = $kayah->where('id', $rank->id)->count();
                                            $count_kachin = $kachin->where('id', $rank->id)->count();
                                            $count_rakhine = $rakhine->where('id', $rank->id)->count();
                                            $count_chin = $chin->where('id', $rank->id)->count();
                                            $count_total = $total->where('id', $rank->id)->count();
                                        @endphp
                                        <tr>
                                            <td>{{ en2mm($loop->index + 1) }}</td>
                                            <td>{{ $rank->name }}</td>

                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 12)->first()?->allowed_qty) }}
                                            </td>
                                            <td>{{ en2mm($count_yangon) }}</td>
                                            <td>
                                                {{ en2mm($count_yangon - $rank->getDivisionRankById(12)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 13)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_nay_pyi_thaw) }}</td>
                                            <td>
                                                {{ en2mm($count_nay_pyi_thaw - $rank->getDivisionRankById(13)?->allowed_qty ) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 14)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_mandalay) }}</td>
                                            <td>
                                                {{ en2mm($count_mandalay - $rank->getDivisionRankById(14)?->allowed_qty ) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 15)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_shan) }}</td>
                                            <td>
                                                {{ en2mm($count_shan - $rank->getDivisionRankById(15)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 16)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_mon) }}</td>
                                            <td>
                                                {{ en2mm($count_mon - $rank->getDivisionRankById(16)?->allowed_qty ) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 17)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_aya) }}</td>
                                            <td>
                                                {{ en2mm($count_aya - $rank->getDivisionRankById(17)?->allowed_qty ) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 18)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_sagaing) }}</td>
                                            <td>
                                                {{ en2mm($count_sagaing - $rank->getDivisionRankById(18)?->allowed_qty ) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 19)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_tanindaryi) }}</td>
                                            <td>
                                                {{ en2mm($count_tanindaryi - $rank->getDivisionRankById(19)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 20)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_kayin) }}</td>
                                            <td>
                                                {{ en2mm($count_kayin - $rank->getDivisionRankById(20)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 21)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_bago) }}</td>
                                            <td>
                                                {{ en2mm($count_bago - $rank->getDivisionRankById(21)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 22)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_magway) }}</td>
                                            <td>
                                                {{ en2mm($count_magway - $rank->getDivisionRankById(22)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 23)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_kayah) }}</td>
                                            <td>
                                                {{ en2mm($count_kayah - $rank->getDivisionRankById(23)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 24)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_kachin) }}</td>
                                            <td>
                                                {{ en2mm($count_kachin - $rank->getDivisionRankById(24)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 25)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_rakhine) }}</td>
                                            <td>
                                                {{ en2mm($count_rakhine - $rank->getDivisionRankById(25)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->ranks->where('division_id', 26)->first()?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_chin) }}</td>
                                            <td>
                                                {{ en2mm($count_chin - $rank->getDivisionRankById(26)?->allowed_qty) }}</td>
                                            <td>
                                                {{ en2mm($rank->getRankByDivRange(12,26)->sum('allowed_qty')) }}</td>
                                            <td>{{ en2mm($count_total) }}</td>
                                            <td>
                                                {{ en2mm($count_total - $rank->getRankByDivRange(12,26)->sum('allowed_qty')) }}</td>
                                        </tr>
                                        @php
                                            $total_allowed_qty += $rank->allowed_qty;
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


                        <td style="font-weight:bold;"></td>
                        <td style="font-weight:bold;">စုစုပေါင်း</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(12)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_yangon) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_yangon -getTotalAllowQtyByDivId(12)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(13)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_nay_pyi_thaw) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_nay_pyi_thaw -getTotalAllowQtyByDivId(13)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(14)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_mandalay) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_mandalay -getTotalAllowQtyByDivId(14)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(15)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_shan) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_shan -getTotalAllowQtyByDivId(15)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(16)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_mon) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_mon -getTotalAllowQtyByDivId(16)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(17)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_aya) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_aya -getTotalAllowQtyByDivId(17)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(18)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_sagaing) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_sagaing -getTotalAllowQtyByDivId(18)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(19)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_tanindaryi) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_tanindaryi -getTotalAllowQtyByDivId(19)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(20)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_kayin) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_kayin -getTotalAllowQtyByDivId(20)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(21)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_bago) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_bago -getTotalAllowQtyByDivId(21)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(22)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_magway) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_magway -getTotalAllowQtyByDivId(22)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(23)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_kayah) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_kayah -getTotalAllowQtyByDivId(23)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(24)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_kachin) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_kachin -getTotalAllowQtyByDivId(24)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(25)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_rakhine) }}</td>
                        <td style="font-weight:bold;">
                            {{ en2mm($total_rakhine -getTotalAllowQtyByDivId(25)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivId(26)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_chin) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_chin -getTotalAllowQtyByDivId(26)) }}
                        </td>
                        <td style="font-weight:bold;">{{ en2mm(getTotalAllowQtyByDivIdRange(12,26)) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_all) }}</td>
                        <td style="font-weight:bold;">{{ en2mm($total_all - getTotalAllowQtyByDivIdRange(12,26)) }}
                        </td>




                    </tr>
                </tbody>
            </table>
</body>



    
        <div class="">
            <div class="">
                {{-- <table class="tabletitle">
                    <tr>
                        <th colspan="20" rowspan="2" >
                           
                            ဝန်ကြီးဌာန၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန<br>
                            ဦးစီးဌာန ၊ ရင်းနှီးမြှုပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                        </th>
                     
                    </tr>
                </table> --}}
                <table class="">
                    <tr>
                        <th colspan="20">
                            ကန့်သတ်<br>၂
                        </th>
                    </tr>
                    
                </table>
                {{-- <tr>
                    <th colspan="20">
                        @php
                        use Carbon\Carbon;
                        @endphp
                        {{formatDMYmm(Carbon::now())}}
                    </th>
                </tr> --}}

                <table class="">
                    <tr>
                        <th colspan="10">
                            ဝန်ကြီးဌာန၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                        </th>
                        <th colspan="10">
                            @php
                            use Carbon\Carbon;
                            @endphp
                            {{formatDMYmm(Carbon::now())}}
                        </th>
                    </tr>
                    <tr>
                        <th colspan="10">
                            ဦးစီးဌာန ၊ ရင်းနှီးမြှုပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                        </th>
                        <th colspan="10">
                            ခွင့်ပြု
                        </th>
                    </tr>
                </table>
                
                <div class="">
                    {{-- <div class="title">ဦးစီးဌာန ၊ ရင်းနှီးမြှပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</div> --}}

                    <table>
                        <thead>
                            <tr>
                                <th style="font-weight:bold;">အ<br>မှတ်<br>စဥ်</th>
                                <th style="font-weight:bold;">လစာနှုန်း (ကျပ်)</th>
                                <th style="font-weight:bold;">ခွင့်ပြု<br>အင်အား</th>
                                <th style="font-weight:bold;">ကချင်</th>
                                <th style="font-weight:bold;">ကယား</th>
                                <th style="font-weight:bold;">ကရင်</th>
                                <th style="font-weight:bold;">ချင်း</th>
                                <th style="font-weight:bold;">မွန်</th>
                                <th style="font-weight:bold;">ရခိုင်</th>
                                <th style="font-weight:bold;">ရှမ်း</th>
                                <th style="font-weight:bold;">စစ်ကိုင်း</th>
                                <th style="font-weight:bold;">မန္တလေး</th>
                                <th style="font-weight:bold;">နေပြည်<br>တော်</th>
                                <th style="font-weight:bold;">ရန်ကုန်</th>
                                <th style="font-weight:bold;">ရန်ကုန်<br>ရုံးချုပ်</th>
                                <th style="font-weight:bold;">မကွေး</th>
                                <th style="font-weight:bold;">ပဲခူး</th>
                                <th style="font-weight:bold;">တနင်္သာရီ</th>
                                <th style="font-weight:bold;">ဧရာဝတီ</th>
                                <th style="font-weight:bold;">စုစုပေါင်း</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr class="">
                                <td style="font-weight:bold;">၁</td>
                                <td style="font-weight:bold;">၂</td>
                                <td style="font-weight:bold;">၃</td>
                                <td style="font-weight:bold;">၄</td>
                                <td style="font-weight:bold;">၅</td>
                                <td style="font-weight:bold;">၆</td>
                                <td style="font-weight:bold;">၇</td>
                                <td style="font-weight:bold;">၈</td>
                                <td style="font-weight:bold;">၉</td>
                                <td style="font-weight:bold;">၁၀</td>
                                <td style="font-weight:bold;">၁၁</td>
                                <td style="font-weight:bold;">၁၂</td>
                                <td style="font-weight:bold;">၁၃</td>
                                <td style="font-weight:bold;">၁၄</td>
                                <td style="font-weight:bold;">၁၅</td>
                                <td style="font-weight:bold;">၁၆</td>
                                <td style="font-weight:bold;">၁၇</td>
                                <td style="font-weight:bold;">၁၈</td>
                                <td style="font-weight:bold;">၁၉</td>
                                <td style="font-weight:bold;">၂၀</td>
                            </tr>

                            @php
                            $totalkachinAllowQty1 = 0;
                            $totalkayahAllowQty1 = 0;
                            $totalkayinAllowQty1 = 0;
                            $totalchinAllowQty1 = 0;
                            $totalmonAllowQty1 = 0;
                            $totalrakhineAllowQty1 = 0;
                            $totalrakhineAllowQty1 = 0;
                            $totalshanAllowQty1 = 0;
                            $totalsagaingAllowQty1 = 0;
                            $totalmdyAllowQty1 = 0;
                            $totalnptAllowQty1 = 0;
                            $totalygnAllowQty1 = 0;
                            $totalmagAllowQty1 = 0;
                            $totalpaguAllowQty1 = 0;
                            $totaltntyAllowQty1 = 0;
                            $totalayaAllowQty1 = 0;
                            $firsttotalstaff = 0;
                        @endphp
                        @php
                            $totalfirstAllowQty = 0;
                        @endphp


                        @php
                            $totalkachinAllowQty2 = 0;
                            $totalkayahAllowQty2 = 0;
                            $totalkayinAllowQty2 = 0;
                            $totalchinAllowQty2 = 0;
                            $totalmonAllowQty2 = 0;
                            $totalrakhineAllowQty2 = 0;
                            $totalrakhineAllowQty2 = 0;
                            $totalshanAllowQty2 = 0;
                            $totalsagaingAllowQty2 = 0;
                            $totalmdyAllowQty2 = 0;
                            $totalnptAllowQty2 = 0;
                            $totalygnAllowQty2 = 0;
                            $totalmagAllowQty2 = 0;
                            $totalpaguAllowQty2 = 0;
                            $totaltntyAllowQty2 = 0;
                            $totalayaAllowQty2 = 0;
                            $secondtotalstaff = 0;
                        @endphp
                        @php
                            $totalsecondAllowQty = 0;
                        @endphp

                        @foreach ($first_ranks as $rank)
                            <tr>
                                <td>{{ en2mm(++$count) }}</td>
                                <td>{{ $rank->payscale->name }}</td>
                                <td>{{ en2mm($rank->allowed_qty) }}</td>
                                @php
                                    $kachinAllowQty1 = $rank->getDivisionRankById(24)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $kachinAllowQty1 ? en2mm($kachinAllowQty1) : '-' }}</td>
                                @php
                                    $kayahAllowQty1 = $rank->getDivisionRankById(23)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $kayahAllowQty1 ? en2mm($kayahAllowQty1) : '-' }}</td>
                                @php
                                    $kayinAllowQty1 = $rank->getDivisionRankById(20)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $kayinAllowQty1 ? en2mm($kayinAllowQty1) : '-' }}</td>
                                @php
                                    $chinAllowQty1 = $rank->getDivisionRankById(26)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $chinAllowQty1 ? en2mm($chinAllowQty1) : '-' }}</td>
                                @php
                                    $monAllowQty1 = $rank->getDivisionRankById(16)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $monAllowQty1 ? en2mm($monAllowQty1) : '-' }}</td>
                                @php
                                    $rakhineAllowQty1 = $rank->getDivisionRankById(25)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $rakhineAllowQty1 ? en2mm($rakhineAllowQty1) : '-' }}</td>
                                @php
                                    $shanAllowQty1 = $rank->getDivisionRankById(15)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $shanAllowQty1 ? en2mm($shanAllowQty1) : '-' }}</td>
                                @php
                                    $sagaingAllowQty1 = $rank->getDivisionRankById(18)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $sagaingAllowQty1 ? en2mm($sagaingAllowQty1) : '-' }}</td>
                                @php
                                    $mdyAllowQty1 = $rank->getDivisionRankById(14)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $mdyAllowQty1 ? en2mm($mdyAllowQty1) : '-' }}</td>
                                @php
                                    $nptAllowQty1 = $rank->getDivisionRankById(13)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $nptAllowQty1 ? en2mm($nptAllowQty1) : '-' }}</td>
                                @php
                                    $ygnAllowQty1 = $rank->getDivisionRankById(12)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $ygnAllowQty1 ? en2mm($ygnAllowQty1) : '-' }}</td>
                                @php
                                    $totalAllowQty = $rank->getRankByDivRange(1, 11)->sum('allowed_qty');
                                @endphp
                                <td>
                                    {{ $totalAllowQty ? en2mm($totalAllowQty) : '-' }}</td>
                                @php
                                    $magAllowQty1 = $rank->getDivisionRankById(22)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $magAllowQty1 ? en2mm($magAllowQty1) : '-' }}</td>
                                @php
                                    $paguAllowQty1 = $rank->getDivisionRankById(21)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $paguAllowQty1 ? en2mm($paguAllowQty1) : '-' }}</td>
                                @php
                                    $tntyAllowQty1 = $rank->getDivisionRankById(19)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $tntyAllowQty1 ? en2mm($tntyAllowQty1) : '-' }}</td>
                                @php
                                    $ayaAllowQty1 = $rank->getDivisionRankById(17)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $ayaAllowQty1 ? en2mm($ayaAllowQty1) : '-' }}</td>
                                @php
                                    $totalFinalfirststaff =
                                        $kachinAllowQty1 +
                                        $kayahAllowQty1 +
                                        $kayinAllowQty1 +
                                        $chinAllowQty1 +
                                        $monAllowQty1 +
                                        $rakhineAllowQty1 +
                                        $shanAllowQty1 +
                                        $sagaingAllowQty1 +
                                        $mdyAllowQty1 +
                                        $nptAllowQty1 +
                                        $ygnAllowQty1 +
                                        $totalAllowQty +
                                        $magAllowQty1 +
                                        $paguAllowQty1 +
                                        $tntyAllowQty1 +
                                        $ayaAllowQty1;
                                @endphp
                                <td>
                                    {{ $totalFinalfirststaff ? en2mm($totalFinalfirststaff) : '-' }}</td>
                            </tr>
                            @php
                                $totalkachinAllowQty1 += $kachinAllowQty1;
                                $totalkayahAllowQty1 += $kayahAllowQty1;
                                $totalkayinAllowQty1 += $kayinAllowQty1;
                                $totalchinAllowQty1 += $chinAllowQty1;
                                $totalmonAllowQty1 += $monAllowQty1;
                                $totalrakhineAllowQty1 += $rakhineAllowQty1;
                                $totalshanAllowQty1 += $shanAllowQty1;
                                $totalsagaingAllowQty1 += $sagaingAllowQty1;
                                $totalmdyAllowQty1 += $mdyAllowQty1;
                                $totalnptAllowQty1 += $nptAllowQty1;
                                $totalygnAllowQty1 += $ygnAllowQty1;
                                $totalmagAllowQty1 += $magAllowQty1;
                                $totalpaguAllowQty1 += $paguAllowQty1;
                                $totaltntyAllowQty1 += $tntyAllowQty1;
                                $totalayaAllowQty1 += $ayaAllowQty1;
                                $firsttotalstaff +=
                                    $kachinAllowQty1 +
                                    $kayahAllowQty1 +
                                    $kayinAllowQty1 +
                                    $chinAllowQty1 +
                                    $monAllowQty1 +
                                    $rakhineAllowQty1 +
                                    $shanAllowQty1 +
                                    $sagaingAllowQty1 +
                                    $mdyAllowQty1 +
                                    $nptAllowQty1 +
                                    $ygnAllowQty1 +
                                    $magAllowQty1 +
                                    $paguAllowQty1 +
                                    $tntyAllowQty1;
                            @endphp

                            @php
                                $totalfirstAllowQty += $totalAllowQty;
                            @endphp
                        @endforeach
                        <tr>
                            <td colspan="2" style="font-weight:bold">
                                {{ $first_ranks[0]->staff_type->name }}ပေါင်း</td>

                            <td>
                                {{ en2mm($first_ranks->sum('allowed_qty')) }}</td>

                            <td>
                                {{ $totalkachinAllowQty1 ? en2mm($totalkachinAllowQty1) : '-' }}
                            </td>
                            <td>
                                {{ $totalkayahAllowQty1 ? en2mm($totalkayahAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalkayinAllowQty1 ? en2mm($totalkayinAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalchinAllowQty1 ? en2mm($totalchinAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalmonAllowQty1 ? en2mm($totalmonAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalrakhineAllowQty1 ? en2mm($totalrakhineAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalshanAllowQty1 ? en2mm($totalshanAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalsagaingAllowQty1 ? en2mm($totalsagaingAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalmdyAllowQty1 ? en2mm($totalmdyAllowQty1) : '-' }}
                            </td>
                            <td>
                                {{ $totalnptAllowQty1 ? en2mm($totalnptAllowQty1) : '-' }}
                            </td>
                            <td>
                                {{ $totalygnAllowQty1 ? en2mm($totalygnAllowQty1) : '-' }}
                            </td>
                            <td>
                                {{ $totalfirstAllowQty ? en2mm($totalfirstAllowQty) : '-' }}
                            </td>
                            <td>
                                {{ $totalmagAllowQty1 ? en2mm($totalmagAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totalpaguAllowQty1 ? en2mm($totalpaguAllowQty1) : '-' }}
                            </td>

                            <td>
                                {{ $totaltntyAllowQty1 ? en2mm($totaltntyAllowQty1) : '-' }}
                            </td>
                            <td>
                                {{ $totalayaAllowQty1 ? en2mm($totalayaAllowQty1) : '-' }}
                            </td>
                            @php
                                $firsttotalstaff =
                                    $totalkachinAllowQty1 +
                                    $totalkayahAllowQty1 +
                                    $totalkayinAllowQty1 +
                                    $totalchinAllowQty1 +
                                    $totalmonAllowQty1 +
                                    $totalrakhineAllowQty1 +
                                    $totalshanAllowQty1 +
                                    $totalsagaingAllowQty1 +
                                    $totalmdyAllowQty1 +
                                    $totalnptAllowQty1 +
                                    $totalygnAllowQty1 +
                                    $totalfirstAllowQty +
                                    $totalmagAllowQty1 +
                                    $totalpaguAllowQty1 +
                                    $totaltntyAllowQty1 +
                                    $totalayaAllowQty1;
                            @endphp
                            <td>
                                {{ $firsttotalstaff ? en2mm($firsttotalstaff) : '-' }}
                            </td>
                        </tr>

                        @foreach ($second_ranks as $rank)
                            <tr>
                                <td>{{ en2mm(++$count) }}</td>
                                <td>{{ $rank->payscale->name }}</td>
                                <td>{{ en2mm($rank->allowed_qty) }}</td>
                                @php
                                    $kachinAllowQty2 = $rank->getDivisionRankById(24)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $kachinAllowQty2 ? en2mm($kachinAllowQty2) : '-' }}</td>
                                @php
                                    $kayahAllowQty2 = $rank->getDivisionRankById(23)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $kayahAllowQty2 ? en2mm($kayahAllowQty2) : '-' }}</td>
                                @php
                                    $kayinAllowQty2 = $rank->getDivisionRankById(20)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $kayinAllowQty2 ? en2mm($kayinAllowQty2) : '-' }}</td>
                                @php
                                    $chinAllowQty2 = $rank->getDivisionRankById(26)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $chinAllowQty2 ? en2mm($chinAllowQty2) : '-' }}</td>
                                @php
                                    $monAllowQty2 = $rank->getDivisionRankById(16)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $monAllowQty2 ? en2mm($monAllowQty2) : '-' }}</td>
                                @php
                                    $rakhineAllowQty2 = $rank->getDivisionRankById(25)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $rakhineAllowQty2 ? en2mm($rakhineAllowQty2) : '-' }}</td>
                                @php
                                    $shanAllowQty2 = $rank->getDivisionRankById(15)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $shanAllowQty2 ? en2mm($shanAllowQty2) : '-' }}</td>
                                @php
                                    $sagaingAllowQty2 = $rank->getDivisionRankById(18)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $sagaingAllowQty2 ? en2mm($sagaingAllowQty2) : '-' }}</td>
                                @php
                                    $mdyAllowQty2 = $rank->getDivisionRankById(14)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $mdyAllowQty2 ? en2mm($mdyAllowQty2) : '-' }}</td>
                                @php
                                    $nptAllowQty2 = $rank->getDivisionRankById(13)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $nptAllowQty2 ? en2mm($nptAllowQty2) : '-' }}</td>
                                @php
                                    $ygnAllowQty2 = $rank->getDivisionRankById(12)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $ygnAllowQty2 ? en2mm($ygnAllowQty2) : '-' }}</td>

                                @php
                                    $headAllowQty2 = $rank->getRankByDivRange(1, 11)->sum('allowed_qty');
                                @endphp
                                <td>
                                    {{ $headAllowQty2 ? en2mm($headAllowQty2) : '-' }}</td>
                                @php
                                    $magAllowQty2 = $rank->getDivisionRankById(22)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $magAllowQty2 ? en2mm($magAllowQty2) : '-' }}</td>
                                @php
                                    $paguAllowQty2 = $rank->getDivisionRankById(21)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $paguAllowQty2 ? en2mm($paguAllowQty2) : '-' }}</td>
                                @php
                                    $tntyAllowQty2 = $rank->getDivisionRankById(19)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $tntyAllowQty2 ? en2mm($tntyAllowQty2) : '-' }}</td>
                                @php
                                    $ayaAllowQty2 = $rank->getDivisionRankById(17)?->allowed_qty;
                                @endphp
                                <td>
                                    {{ $ayaAllowQty2 ? en2mm($ayaAllowQty2) : '-' }}</td>
                                @php
                                    $totalFinalsecondstaff =
                                        $kachinAllowQty2 +
                                        $kayahAllowQty2 +
                                        $kayinAllowQty2 +
                                        $chinAllowQty2 +
                                        $monAllowQty2 +
                                        $rakhineAllowQty2 +
                                        $shanAllowQty2 +
                                        $sagaingAllowQty2 +
                                        $mdyAllowQty2 +
                                        $nptAllowQty2 +
                                        $ygnAllowQty2 +
                                        $headAllowQty2 +
                                        $magAllowQty2 +
                                        $paguAllowQty2 +
                                        $tntyAllowQty2 +
                                        $ayaAllowQty2;
                                @endphp
                                <td>
                                    {{ $totalFinalsecondstaff ? en2mm($totalFinalsecondstaff) : '-' }}</td>
                            </tr>

                            @php
                                $totalkachinAllowQty2 += $kachinAllowQty2;
                                $totalkayahAllowQty2 += $kayahAllowQty2;
                                $totalkayinAllowQty2 += $kayinAllowQty2;
                                $totalchinAllowQty2 += $chinAllowQty2;
                                $totalmonAllowQty2 += $monAllowQty2;
                                $totalrakhineAllowQty2 += $rakhineAllowQty2;
                                $totalshanAllowQty2 += $shanAllowQty2;
                                $totalsagaingAllowQty2 += $sagaingAllowQty2;
                                $totalmdyAllowQty2 += $mdyAllowQty2;
                                $totalnptAllowQty2 += $nptAllowQty2;
                                $totalygnAllowQty2 += $ygnAllowQty2;
                                $totalmagAllowQty2 += $magAllowQty2;
                                $totalpaguAllowQty2 += $paguAllowQty2;
                                $totaltntyAllowQty2 += $tntyAllowQty2;
                                $totalayaAllowQty2 += $ayaAllowQty2;
                                $secondtotalstaff +=
                                    $kachinAllowQty2 +
                                    $kayahAllowQty2 +
                                    $kayinAllowQty2 +
                                    $chinAllowQty2 +
                                    $monAllowQty2 +
                                    $rakhineAllowQty2 +
                                    $shanAllowQty2 +
                                    $sagaingAllowQty2 +
                                    $mdyAllowQty2 +
                                    $nptAllowQty2 +
                                    $ygnAllowQty2 +
                                    $magAllowQty2 +
                                    $paguAllowQty2 +
                                    $tntyAllowQty2;
                            @endphp
                            @php
                                $totalsecondAllowQty += $headAllowQty2;
                            @endphp
                        @endforeach
                        @php
                            $secondFinalAllowQty2 = 0;
                        @endphp
                        <tr>
                            <td colspan="2" style="font-weight:bold">
                                {{ $second_ranks[0]->staff_type->name }}ပေါင်း</td>
                            <td>
                                {{ en2mm($second_ranks->sum('allowed_qty')) }}</td>
                            <td>
                                {{ $totalkachinAllowQty2 ? en2mm($totalkachinAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalkayahAllowQty2 ? en2mm($totalkayahAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalkayinAllowQty2 ? en2mm($totalkayinAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalchinAllowQty2 ? en2mm($totalchinAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalmonAllowQty2 ? en2mm($totalmonAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalrakhineAllowQty2 ? en2mm($totalrakhineAllowQty2) : '-' }}
                            </td>

                            <td>
                                {{ $totalshanAllowQty2 ? en2mm($totalshanAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalsagaingAllowQty2 ? en2mm($totalsagaingAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalmdyAllowQty2 ? en2mm($totalmdyAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalnptAllowQty2 ? en2mm($totalnptAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalygnAllowQty2 ? en2mm($totalygnAllowQty2) : '-' }}
                            </td>

                            <td>
                                {{ $totalsecondAllowQty ? en2mm($totalsecondAllowQty) : '-' }}
                            </td>
                            <td>
                                {{ $totalmagAllowQty2 ? en2mm($totalmagAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalpaguAllowQty2 ? en2mm($totalpaguAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totaltntyAllowQty2 ? en2mm($totaltntyAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalayaAllowQty2 ? en2mm($totalayaAllowQty2) : '-' }}
                            </td>
                            @php
                                $secondFinalAllowQty2 +=
                                    $totalkachinAllowQty2 +
                                    $totalkayahAllowQty2 +
                                    $totalkayinAllowQty2 +
                                    $totalchinAllowQty2 +
                                    $totalmonAllowQty2 +
                                    $totalrakhineAllowQty2 +
                                    $totalshanAllowQty2 +
                                    $totalsagaingAllowQty2 +
                                    $totalmdyAllowQty2 +
                                    $totalnptAllowQty2 +
                                    $totalygnAllowQty2 +
                                    $totalsecondAllowQty +
                                    $totalmagAllowQty2 +
                                    $totalpaguAllowQty2 +
                                    $totaltntyAllowQty2 +
                                    $totalayaAllowQty2;
                            @endphp
                            <td>
                                {{ $secondFinalAllowQty2 ? en2mm($secondFinalAllowQty2) : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-weight:bold">
                                ပေါင်း
                            </td>

                            <td>
                                {{ en2mm($first_ranks->sum('allowed_qty') + $second_ranks->sum('allowed_qty')) }}
                            </td>
                            <td>
                                {{ $totalkachinAllowQty1 + $totalkachinAllowQty2 ? en2mm($totalkachinAllowQty1 + $totalkachinAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalkayahAllowQty1 + $totalkayahAllowQty2 ? en2mm($totalkayahAllowQty1 + $totalkayahAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalkayinAllowQty1 + $totalkayinAllowQty2 ? en2mm($totalkayinAllowQty1 + $totalkayinAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalchinAllowQty1 + $totalchinAllowQty2 ? en2mm($totalchinAllowQty1 + $totalchinAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalmonAllowQty1 + $totalmonAllowQty2 ? en2mm($totalmonAllowQty1 + $totalmonAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalrakhineAllowQty1 + $totalrakhineAllowQty2 ? en2mm($totalrakhineAllowQty1 + $totalrakhineAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalshanAllowQty1 + $totalshanAllowQty2 ? en2mm($totalshanAllowQty1 + $totalshanAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalsagaingAllowQty1 + $totalsagaingAllowQty2 ? en2mm($totalsagaingAllowQty1 + $totalsagaingAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalmdyAllowQty1 + $totalmdyAllowQty2 ? en2mm($totalmdyAllowQty1 + $totalmdyAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalnptAllowQty1 + $totalnptAllowQty2 ? en2mm($totalnptAllowQty1 + $totalnptAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalygnAllowQty1 + $totalygnAllowQty2 ? en2mm($totalygnAllowQty1 + $totalygnAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalfirstAllowQty + $totalsecondAllowQty ? en2mm($totalfirstAllowQty + $totalsecondAllowQty) : '-' }}
                            </td>
                            <td>
                                {{ $totalmagAllowQty1 + $totalmagAllowQty2 ? en2mm($totalmagAllowQty1 + $totalmagAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalpaguAllowQty1 + $totalpaguAllowQty2 ? en2mm($totalpaguAllowQty1 + $totalpaguAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totaltntyAllowQty1 + $totaltntyAllowQty2 ? en2mm($totaltntyAllowQty1 + $totaltntyAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $totalayaAllowQty1 + $totalayaAllowQty2 ? en2mm($totalayaAllowQty1 + $totalayaAllowQty2) : '-' }}
                            </td>
                            <td>
                                {{ $firsttotalstaff + $secondFinalAllowQty2 ? en2mm($firsttotalstaff + $secondFinalAllowQty2) : '-' }}
                            </td>
                        </tr>
                        
                       
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
   


<body>
    <div class="container">

        <div class="table-container">
            <table class="">
                <tr>
                    <th style="font-weight:bold;" colspan="38">
                        ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                    </th>
                </tr>
                <tr>
                    <th style="font-weight:bold;" colspan="38">
                        ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာနရှိ(ရုံးချုပ်)၏ ဖွဲ့စည်းပုံ၊ ခန့်အပ်၊
                        ပို/လို အင်အားစာရင်း
                    </th>
                </tr>
                <tr>
                    <th style="font-weight:bold;" colspan="38">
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
                        <th colspan="3" style="font-weight:bold;">စီမံ</th>
                        <th colspan="3" style="font-weight:bold;">ရင်းနှီး(၁)</th>
                        <th colspan="3" style="font-weight:bold;">ရင်းနှီး(၂)</th>
                        <th colspan="3" style="font-weight:bold;">ရင်းနှီး(၃)</th>
                        <th colspan="3" style="font-weight:bold;">ရင်းနှီး(၄)</th>
                        <th colspan="3" style="font-weight:bold;">မူဝါဒ</th>
                        <th colspan="3" style="font-weight:bold;">ရင်းနှီးမြှင့်တင်</th>
                        <th colspan="3" style="font-weight:bold;">ရင်းနှီးကြီးကြပ်</th>
                        <th colspan="3" style="font-weight:bold;">စီမံကိန်း</th>
                        <th colspan="3" style="font-weight:bold;">ကုမ္ပဏီ</th>
                        <th colspan="3" style="font-weight:bold;">HR</th>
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
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total_allowed_qty = 0;
                        $total_si_man = 0;
                        $total_yinn_1 = 0;
                        $total_yinn_2 = 0;
                        $total_yinn_3 = 0;
                        $total_yinn_4 = 0;
                        $total_mu_warda = 0;
                        $total_yinn_mhyint_tin = 0;
                        $total_yinn_kyee_kyat = 0;
                        $total_si_man_kaine = 0;
                        $total_company = 0;
                        $total_hr = 0;
                        $total_all = 0;
                    @endphp
                    @foreach ($ranks as $rank)
                                        @php
                                            $count_si_man = $si_man->where('id', $rank->id)->count();
                                            $count_yinn_1 = $yinn_1->where('id', $rank->id)->count();
                                            $count_yinn_2 = $yinn_2->where('id', $rank->id)->count();
                                            $count_yinn_3 = $yinn_3->where('id', $rank->id)->count();
                                            $count_yinn_4 = $yinn_4->where('id', $rank->id)->count();
                                            $count_mu_warda = $mu_warda->where('id', $rank->id)->count();
                                            $count_yinn_mhyint_tin = $yinn_mhyint_tin->where('id', $rank->id)->count();
                                            $count_yinn_kyee_kyat = $yinn_kyee_kyat->where('id', $rank->id)->count();
                                            $count_si_man_kaine = $si_man_kaine->where('id', $rank->id)->count();
                                            $count_company = $company->where('id', $rank->id)->count();
                                            $count_hr = $hr->where('id', $rank->id)->count();
                                            $count_total = $total->where('id', $rank->id)->count();
                                        @endphp
                                        <tr>

                                            <td>{{ en2mm($loop->index + 1) }}</td>
                                            <td>{{ $rank->name }}</td>
                                             @php
                                             $firstAllowQty=$rank->getDivisionRankById(1)?->allowed_qty
                                             @endphp
                                            <td>{{ $firstAllowQty ? en2mm($firstAllowQty):'-'}}</td>
                                            @php
                                            $khantsiman=$count_si_man
                                            @endphp
                                            <td>{{ $khantsiman ? en2mm($khantsiman) : '-'}}</td>
                                            @php
                                            $simanpolo=$rank->getDivisionRankById(1)?->allowed_qty -  $count_si_man 
                                            @endphp
                                            <td>{{ $simanpolo ? en2mm($simanpolo) :'-'}}
                                            </td>
                                            @php
                                            $secondAllowQty=$rank->getDivisionRankById(2)?->allowed_qty
                                            @endphp
                                            <td>{{ $secondAllowQty ? en2mm($secondAllowQty):'-'}}</td>
                                            @php
                                                $khantyinn1=$count_yinn_1
                                            @endphp
                                            <td>{{ $khantyinn1 ? en2mm($khantyinn1):'-'}}</td>
                                            @php
                                            $yinn1polo=$rank->getDivisionRankById(2)?->allowed_qty -  $count_yinn_1 
                                            @endphp
                                            <td>{{ $yinn1polo ? en2mm($yinn1polo) :'-'}}
                                            </td>
                                            @php
                                            $thirdAllowQty=$rank->getDivisionRankById(3)?->allowed_qty
                                            @endphp
                                            <td>{{ $thirdAllowQty ? en2mm($thirdAllowQty):'-'}}</td>
                                            @php
                                            $khantyinn2=$count_yinn_2
                                            @endphp
                                            <td>{{ $khantyinn2 ? en2mm($khantyinn2):'-'}}</td>
                                            @php
                                            $yinn2polo=$rank->getDivisionRankById(3)?->allowed_qty -  $count_yinn_2
                                            @endphp
                                            <td>{{ $yinn2polo ? en2mm($yinn2polo) : '-'}}
                                            </td>
                                            @php
                                            $fourthAllowQty=$rank->getDivisionRankById(4)?->allowed_qty
                                            @endphp
                                            <td>{{ $fourthAllowQty ? en2mm($fourthAllowQty):'-'}}</td>
                                            @php
                                            $khantyinn3 =$count_yinn_3
                                            @endphp
                                            <td>{{ $khantyinn3 ? en2mm($khantyinn3):'-'}}</td>
                                            @php
                                            $yinn3polo =$rank->getDivisionRankById(4)?->allowed_qty -  $count_yinn_3
                                            @endphp
                                            <td>{{ $yinn3polo ? en2mm($yinn3polo) :'-'}}
                                            </td>
                                            @php
                                            $fiveAllowQty=$rank->getDivisionRankById(5)?->allowed_qty
                                            @endphp
                                            <td>{{ $fiveAllowQty ? en2mm($fiveAllowQty):'-'}}</td>
                                            @php
                                            $khantyinn4=$count_yinn_4
                                            @endphp
                                            <td>{{ $khantyinn4 ? en2mm($khantyinn4):'-'}}</td>
                                            @php
                                            $yinn4polo= $rank->getDivisionRankById(5)?->allowed_qty -  $count_yinn_4
                                            @endphp
                                            <td>{{ $yinn4polo ? en2mm($yinn4polo) :'-'}}
                                            </td>
                                            @php
                                            $sixAllowQty=$rank->getDivisionRankById(6)?->allowed_qty
                                            @endphp
                                            <td>{{ $sixAllowQty ? en2mm($sixAllowQty):'-'}}</td>
                                            @php
                                            $khantmuwarda =$count_mu_warda
                                            @endphp
                                            <td>{{ $khantmuwarda ? en2mm($khantmuwarda): '-'}}</td>
                                            @php
                                            $muwardapolo=$rank->getDivisionRankById(6)?->allowed_qty - $count_mu_warda
                                            @endphp
                                            <td>
                                               {{ $muwardapolo ? en2mm($muwardapolo):'-'}}</td>
                                            @php
                                            $sevenAllowQty=$rank->getDivisionRankById(7)?->allowed_qty
                                            @endphp
                                            <td>{{ $sevenAllowQty ? en2mm($sevenAllowQty):'-'}}</td>
                                            @php
                                            $khantyinnmhyinttin=$count_yinn_mhyint_tin
                                            @endphp
                                            <td>{{ $khantyinnmhyinttin ? en3mm($khantyinnmhyinttin):'-'}}</td>
                                            @php
                                            $yinnmhyinttinpolo=$rank->getDivisionRankById(7)?->allowed_qty -  $count_yinn_mhyint_tin
                                            @endphp
                                            <td>
                                               {{ $yinnmhyinttinpolo ? en2mm($yinnmhyinttinpolo): '-'}}</td>
                                               @php
                                               $eightAllowQty=$rank->getDivisionRankById(8)?->allowed_qty
                                               @endphp
                                            <td>{{ $eightAllowQty ? en2mm($eightAllowQty):'-'}}</td>
                                            @php
                                            $khantyinnkyeekyat=$count_yinn_kyee_kyat
                                            @endphp
                                            <td>{{ $khantyinnkyeekyat ? en2mm($khantyinnkyeekyat):'-'}}</td>
                                            @php
                                                $yinnkyeekyatpolo= $rank->getDivisionRankById(8)?->allowed_qty -  $count_yinn_kyee_kyat
                                            @endphp
                                            <td>
                                                {{ $yinnkyeekyatpolo ? en2mm($yinnkyeekyatpolo):'-'}}</td>
                                                @php
                                                    $nineAllowQty=$rank->getDivisionRankById(9)?->allowed_qty
                                                @endphp
                                            <td>{{ $nineAllowQty ? en2mm($nineAllowQty):'-'}}</td>
                                            @php
                                            $khantsimankaine=$count_si_man_kaine
                                            @endphp
                                            <td>{{ $khantsimankaine ? en2mm($khantsimankaine):'-'}}</td>
                                            @php
                                            $simankainepolo= $rank->getDivisionRankById(9)?->allowed_qty -  $count_si_man_kaine
                                            @endphp
                                            <td>
                                                {{ $simankainepolo ? en2mm($simankainepolo):'-'}}</td>
                                                @php
                                                $tenAllowQty=$rank->getDivisionRankById(10)?->allowed_qty
                                                @endphp
                                            <td>{{ $tenAllowQty ? en2mm($tenAllowQty):'-'}}</td>
                                            @php
                                            $khantcompany=$count_company
                                            @endphp
                                            <td>{{ $khantcompany ? en2mm($khantcompany):'-'}}</td>
                                            @php
                                                $companypolo=$rank->getDivisionRankById(10)?->allowed_qty -  $count_company 
                                            @endphp
                                            <td>{{ $companypolo ? en2mm($companypolo) :'-'}}
                                            </td>
                                            @php
                                            $elevenAllowQty=$rank->getDivisionRankById(11)?->allowed_qty
                                            @endphp
                                            <td>{{ $elevenAllowQty ? en2mm($elevenAllowQty) :'-'}}</td>
                                            @php
                                            $khanthr=$count_hr
                                            @endphp
                                            <td>{{ $khanthr ? en2mm($khanthr):'-'}}</td>
                                            @php
                                            $hrpolo=$rank->getDivisionRankById(11)?->allowed_qty -  $count_hr
                                            @endphp
                                            <td>{{ $hrpolo ? en2mm($hrpolo):'-'}}</td>
                                            @php
                                            $totalAllowQty=$rank->getRankByDivRange(1,11)->sum('allowed_qty')
                                            @endphp
                                            <td>{{ $totalAllowQty ? en2mm($totalAllowQty):'-'}}</td>
                                            @php
                                            $totalkhantcount =$count_total
                                            @endphp
                                            <td>{{ $totalkhantcount ? en2mm($totalkhantcount):'-'}}</td>
                                            @php
                                            $totalpolo=$rank->getRankByDivRange(1,11)->sum('allowed_qty') -  $count_total
                                            @endphp
                                            <td>{{ $totalpolo ? en2mm($totalpolo) :'-'}}
                                            </td>
                                        </tr>
                        @php
                            $total_allowed_qty += $rank->allowed_qty;
                            $total_si_man += $count_si_man;
                            $total_yinn_1 += $count_yinn_1;
                            $total_yinn_2 += $count_yinn_2;
                            $total_yinn_3 += $count_yinn_3;
                            $total_yinn_4 += $count_yinn_4;
                            $total_mu_warda += $count_mu_warda;
                            $total_yinn_mhyint_tin += $count_yinn_mhyint_tin;
                            $total_yinn_kyee_kyat += $count_yinn_kyee_kyat;
                            $total_si_man_kaine += $count_si_man_kaine;
                            $total_company += $count_company;
                            $total_hr += $count_hr;
                            $total_all += $count_total;
                        @endphp
                    @endforeach
                    <tr class="font-bold">
                        <td></td>
                        <td>စုစုပေါင်း</td>
                        @php
                        $totalsimanAllowQty=getTotalAllowQtyByDivId(1)
                        @endphp
                        <td>{{ $totalsimanAllowQty ? en2mm($totalsimanAllowQty) :'-' }}</td>
                        @php
                        $totalkhantsiman=$total_si_man
                        @endphp
                        <td>{{ $totalkhantsiman ? en2mm($totalkhantsiman):'-'}}</td>
                        @php
                        $totalsimanpolo=getTotalAllowQtyByDivId(1) - $total_si_man
                        @endphp
                        <td>{{ $totalsimanpolo ? en2mm($totalsimanpolo):'-'}}
                        </td>
                        @php
                        $totalyinn1AllowQty=getTotalAllowQtyByDivId(2)
                        @endphp
                        <td>{{$totalyinn1AllowQty ? en2mm($totalyinn1AllowQty) :'-' }}</td>
                        @php
                          $totalkhantyinn1=  $total_yinn_1
                        @endphp
                        <td>{{ $totalkhantyinn1 ? en2mm($totalkhantyinn1):'-' }}</td>
                        @php
                        $totalyinn1polo=getTotalAllowQtyByDivId(2)  - $total_yinn_1
                        @endphp
                        <td>{{ $totalyinn1polo ? en2mm($totalyinn1polo) :'-'}}
                        </td>
                        @php
                        $totalyinn2AllowQty=getTotalAllowQtyByDivId(3)
                        @endphp
                        <td>{{ $totalyinn2AllowQty ? en2mm($totalyinn2AllowQty):'-'}}</td>
                        @php
                            $totalkhantyinn2=$total_yinn_2
                        @endphp
                        <td>{{ $totalkhantyinn2 ? en2mm($totalkhantyinn2):'-'}}</td>
                        @php
                        $totalyinn2polo =getTotalAllowQtyByDivId(3) - $total_yinn_2 
                        @endphp
                        <td>{{ $totalyinn2polo ? en2mm($totalyinn2polo):'-'}}
                        </td>
                        @php
                            $totalyinn3AllowQty=getTotalAllowQtyByDivId(4)
                        @endphp
                        <td>{{ $totalyinn3AllowQty ? en2mm($totalyinn3AllowQty):'-'}}</td>
                        @php
                        $totalkhantyinn3=$total_yinn_3
                        @endphp
                        <td>{{ $totalkhantyinn3 ? en2mm($totalkhantyinn3):'-'}}</td>
                        @php
                        $totalyinn3polo=getTotalAllowQtyByDivId(4) - $total_yinn_3
                        @endphp
                        <td>{{ $totalyinn3polo ? en2mm($totalyinn3polo) :'-'}}
                        </td>
                        @php
                        $totalyinn4AllowQty=getTotalAllowQtyByDivId(5)
                        @endphp
                        <td>{{ $totalyinn4AllowQty ? en2mm($totalyinn4AllowQty):'-'}}</td>
                        @php
                        $totalkhantyinn4 =$total_yinn_4
                        @endphp
                        <td>{{ $totalkhantyinn4 ? en2mm($totalkhantyinn4):'-' }}</td>
                        @php
                        $totalyinn4polo=getTotalAllowQtyByDivId(5) - $total_yinn_4 
                        @endphp
                        <td>{{ $totalyinn4polo ? en2mm($totalyinn4polo):'-'}}
                        </td>
                        @php
                        $totalmuwardaAllowQty=getTotalAllowQtyByDivId(6)
                        @endphp
                        <td>{{ $totalmuwardaAllowQty ? en2mm($totalmuwardaAllowQty):'-'}}</td>
                        @php
                        $totalkhantmuwarda=$total_mu_warda
                        @endphp
                        <td>{{ $totalkhantmuwarda ? en2mm($totalkhantmuwarda):'-' }}</td>
                        @php
                        $totalmuwardapolo=getTotalAllowQtyByDivId(6) -  $total_mu_warda 
                        @endphp
                        <td>
                            {{ $totalmuwardapolo ? en2mm($totalmuwardapolo):'-'}}</td>
                            @php
                            $totalyinnmhyinttin=getTotalAllowQtyByDivId(7)
                            @endphp
                        <td>{{ $totalyinnmhyinttin ? en2mm($totalyinnmhyinttin):'-' }}</td>
                        @php
                        $totalkhantyinnmhyinttin=$total_yinn_mhyint_tin
                        @endphp
                        <td>{{ $totalkhantyinnmhyinttin ? en2mm($totalkhantyinnmhyinttin):'-' }}</td>
                        @php
                          $totalyinnmhyinttinpolo=getTotalAllowQtyByDivId(7) -  $total_yinn_mhyint_tin  
                        @endphp
                        <td>
                          {{ $totalyinnmhyinttinpolo ? en2mm($totalyinnmhyinttinpolo):'-'}}</td>
                          @php
                            $totalyinnkyeekyatAllowQty=getTotalAllowQtyByDivId(8)
                          @endphp
                        <td>{{ $totalyinnkyeekyatAllowQty ? en2mm($totalyinnkyeekyatAllowQty):'-'}}</td>
                        @php
                        $totalkhantyinnkyeekyat=$total_yinn_kyee_kyat
                        @endphp
                        <td>{{ $totalkhantyinnkyeekyat ? en2mm($totalkhantyinnkyeekyat):'-' }}</td>
                        @php
                        $totalyinnkyeekyatpolo=getTotalAllowQtyByDivId(8) -  $total_yinn_kyee_kyat  
                        @endphp
                        <td>
                            {{ $totalyinnkyeekyatpolo ? en2mm($totalyinnkyeekyatpolo):'-' }}</td>
                            @php
                            $totalsimankaineAllowQty=getTotalAllowQtyByDivId(9)
                            @endphp
                        <td>{{ $totalsimankaineAllowQty ? en2mm($totalsimankaineAllowQty):'-'}}</td>
                        @php
                            $totalkhantsimankaine=$total_si_man_kaine
                        @endphp
                        <td>{{ $totalkhantsimankaine ? en2mm($totalkhantsimankaine):'-' }}</td>
                        @php
                        $totalsimankainepolo=getTotalAllowQtyByDivId(9) -  $total_si_man_kaine 
                        @endphp
                        <td>
                            {{ $totalsimankainepolo ? en2mm($totalsimankainepolo):'-'}}</td>
                            @php
                            $totalcompanyAllowQty=getTotalAllowQtyByDivId(10)
                            @endphp
                        <td>{{ $totalcompanyAllowQty ? en2mm($totalcompanyAllowQty):'-' }}</td>
                        @php
                        $totalkhantcompany=$total_company
                        @endphp
                        <td>{{ $totalkhantcompany ? en2mm($totalkhantcompany):'-'}}</td>
                        @php
                        $totalcompanypolo=getTotalAllowQtyByDivId(10) - $total_company
                        @endphp
                        <td>{{$totalcompanypolo ? en2mm($totalcompanypolo):'-' }}
                        </td>
                        @php
                        $totalhrAllowQty=getTotalAllowQtyByDivId(11)
                        @endphp
                        <td>{{ $totalhrAllowQty ? en2mm($totalhrAllowQty):'-' }}</td>
                        @php
                           $totalkhanthr= $total_hr
                        @endphp
                        <td>{{ $totalkhanthr ? en2mm($totalkhanthr):'-' }}</td>
                        @php
                        $totalhrpolo=getTotalAllowQtyByDivId(11) - $total_hr
                        @endphp
                        <td>{{ $totalhrpolo ? en2mm($totalhrpolo):'-' }}</td>
                        @php
                        $totalFinalAllowQty=getTotalAllowQtyByDivIdRange(1,11)
                        @endphp
                        <td>{{ $totalFinalAllowQty ? en2mm($totalFinalAllowQty):'-' }}</td>
                        @php
                        $totalFinalKhant=$total_all
                        @endphp
                        <td>{{ $totalFinalKhant ? en2mm($totalFinalKhant):'-' }}</td>
                        @php
                        $totalFinalpolo=getTotalAllowQtyByDivIdRange(1,11) - $total_all
                        @endphp
                        <td>{{ $totalFinalpolo ? en2mm($totalFinalpolo):'-' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

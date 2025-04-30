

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
                                            <td>{{ en2mm($rank->getDivisionRankById(1)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_si_man) }}</td>
                                            <td>{{ en2mm( $rank->getDivisionRankById(1)?->allowed_qty -  $count_si_man ) }}
                                            </td>
                                            <td>{{ en2mm($rank->getDivisionRankById(2)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_yinn_1) }}</td>
                                            <td>{{ en2mm( $rank->getDivisionRankById(2)?->allowed_qty -  $count_yinn_1 ) }}
                                            </td>
                                            <td>{{ en2mm($rank->getDivisionRankById(3)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_yinn_2) }}</td>
                                            <td>{{ en2mm( $rank->getDivisionRankById(3)?->allowed_qty -  $count_yinn_2 ) }}
                                            </td>
                                            <td>{{ en2mm($rank->getDivisionRankById(4)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_yinn_3) }}</td>
                                            <td>{{ en2mm( $rank->getDivisionRankById(4)?->allowed_qty -  $count_yinn_3 ) }}
                                            </td>
                                            <td>{{ en2mm($rank->getDivisionRankById(5)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_yinn_4) }}</td>
                                            <td>{{ en2mm( $rank->getDivisionRankById(5)?->allowed_qty -  $count_yinn_4 ) }}
                                            </td>
                                            <td>{{ en2mm($rank->getDivisionRankById(6)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_mu_warda) }}</td>
                                            <td>
                                                {{ en2mm($rank->getDivisionRankById(6)?->allowed_qty - $count_mu_warda ) }}</td>

                                            <td>{{ en2mm($rank->getDivisionRankById(7)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_yinn_mhyint_tin) }}</td>
                                            <td>
                                                {{ en2mm( $rank->getDivisionRankById(7)?->allowed_qty -  $count_yinn_mhyint_tin ) }}</td>
                                            <td>{{ en2mm($rank->getDivisionRankById(8)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_yinn_kyee_kyat) }}</td>
                                            <td>
                                                {{ en2mm( $rank->getDivisionRankById(8)?->allowed_qty -  $count_yinn_kyee_kyat ) }}</td>
                                            <td>{{ en2mm($rank->getDivisionRankById(9)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_si_man_kaine) }}</td>
                                            <td>
                                                {{ en2mm( $rank->getDivisionRankById(9)?->allowed_qty -  $count_si_man_kaine ) }}</td>
                                            <td>{{ en2mm($rank->getDivisionRankById(10)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_company) }}</td>
                                            <td>{{ en2mm($rank->getDivisionRankById(10)?->allowed_qty -  $count_company  ) }}
                                            </td>
                                            <td>{{ en2mm($rank->getDivisionRankById(11)?->allowed_qty) }}</td>
                                            <td>{{ en2mm($count_hr) }}</td>
                                            <td>{{ en2mm($rank->getDivisionRankById(11)?->allowed_qty -  $count_hr ) }}</td>
                                            <td>{{ en2mm( $rank->getRankByDivRange(1,11)->sum('allowed_qty') ) }}</td>
                                            <td>{{ en2mm($count_total) }}</td>
                                            <td>{{ en2mm($rank->getRankByDivRange(1,11)->sum('allowed_qty') -  $count_total ) }}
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
                         <td style="font-weight: bold;">စုစုပေါင်း</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(1)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_si_man) }}</td>
                         <td style="font-weight: bold;">{{ en2mm( getTotalAllowQtyByDivId(1) - $total_si_man ) }}
                         </td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(2)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_yinn_1) }}</td>
                         <td style="font-weight: bold;">{{ en2mm( getTotalAllowQtyByDivId(2)  - $total_yinn_1 ) }}
                         </td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(3)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_yinn_2) }}</td>
                         <td style="font-weight: bold;">{{ en2mm( getTotalAllowQtyByDivId(3) - $total_yinn_2 ) }}
                         </td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(4)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_yinn_3) }}</td>
                         <td style="font-weight: bold;">{{ en2mm( getTotalAllowQtyByDivId(4) - $total_yinn_3 ) }}
                         </td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(5)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_yinn_4) }}</td>
                         <td style="font-weight: bold;">{{ en2mm( getTotalAllowQtyByDivId(5) - $total_yinn_4 ) }}
                         </td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(6)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_mu_warda) }}</td>
                         <td style="font-weight: bold;">
                             {{ en2mm(getTotalAllowQtyByDivId(6) -  $total_mu_warda  ) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(7)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_yinn_mhyint_tin) }}</td>
                         <td style="font-weight: bold;">
                             {{ en2mm(getTotalAllowQtyByDivId(7) -  $total_yinn_mhyint_tin  ) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(8)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_yinn_kyee_kyat) }}</td>
                         <td style="font-weight: bold;">
                             {{ en2mm(getTotalAllowQtyByDivId(8) -  $total_yinn_kyee_kyat  ) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(9)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_si_man_kaine) }}</td>
                         <td style="font-weight: bold;">
                             {{ en2mm(getTotalAllowQtyByDivId(9) -  $total_si_man_kaine  ) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(10)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_company) }}</td>
                         <td style="font-weight: bold;">{{ en2mm( getTotalAllowQtyByDivId(10) - $total_company ) }}
                         </td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(11)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_hr) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivId(11) - $total_hr ) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivIdRange(1,11)) }}</td>
                         <td style="font-weight: bold;">{{ en2mm($total_all) }}</td>
                         <td style="font-weight: bold;">{{ en2mm(getTotalAllowQtyByDivIdRange(1,11) - $total_all ) }}
                         </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

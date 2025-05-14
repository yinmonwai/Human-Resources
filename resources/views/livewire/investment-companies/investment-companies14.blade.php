    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <h1 class="font-semibold text-base mb-2 text-center">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
            <h1 class="font-semibold text-base mb-2 text-center">ရင်နှီးမြှုပ်နှံမှုနှင့်
                ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာနရှိ(ရုံးချုပ်)၏ ဖွဲ့စည်းပုံ၊ခန့်အပ် ပို/လို အင်အားစာရင်း</h1>
            <table class="md:w-full">
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black text-center p-2">စဉ်</th>
                        <th rowspan="2" class="border border-black text-center p-2">ရာထူး</th>
                        <th colspan="3" class="border border-black text-center p-2">စီမံ</th>
                        <th colspan="3" class="border border-black text-center p-2">ရင်းနှီး(၁)</th>
                        <th colspan="3" class="border border-black text-center p-2">ရင်းနှီး(၂)</th>
                        <th colspan="3" class="border border-black text-center p-2">ရင်းနှီး(၃)</th>
                        <th colspan="3" class="border border-black text-center p-2">ရင်းနှီး(၄)</th>
                        <th colspan="3" class="border border-black text-center p-2">မူဝါဒ</th>
                        <th colspan="3" class="border border-black text-center p-2">ရင်းနှီးမြှင့်တင်</th>
                        <th colspan="3" class="border border-black text-center p-2">ရင်းနှီးကြီးကြပ်</th>
                        <th colspan="3" class="border border-black text-center p-2">စီမံကိန်း</th>
                        <th colspan="3" class="border border-black text-center p-2">ကုမ္ပဏီ</th>
                        <th colspan="3" class="border border-black text-center p-2">HR</th>
                        <th colspan="3" class="border border-black text-center p-2">စုစုပေါင်း</th>
                    </tr>
                    <tr>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-left p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
                        <th class="border border-black text-center p-2">ဖွဲ့</th>
                        <th class="border border-black text-center p-2">ခန့်</th>
                        <th class="border border-black text-center p-2">ပို/လို</th>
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
                                         $withRetireType1 = $rank->staffs->where('current_division_id', 1)->whereNotNull('retire_type_id')->count();
                                        $count_si_man = $rank->staffs->where('current_division_id', 1)->count()- $withRetireType1;
                                        // $count_yinn_1 = $yinn_1->where('id', $rank->id)->count();
                                      
                                        $withRetireType2 = $rank->staffs->where('current_division_id', 2)->whereNotNull('retire_type_id')->count();
                                        $count_yinn_1=$rank->staffs->where('current_division_id', 2)->count() - $withRetireType2;
                                            
                                            $withRetireType3 = $rank->staffs->where('current_division_id', 3)->whereNotNull('retire_type_id')->count();
                                            $count_yinn_2 = $rank->staffs->where('current_division_id', 3)->count()-$withRetireType3;
                                              
                                            $withRetireType4 = $rank->staffs->where('current_division_id', 4)->whereNotNull('retire_type_id')->count();
                                            $count_yinn_3 = $rank->staffs->where('current_division_id', 4)->count()-$withRetireType4;

                                            $withRetireType5 = $rank->staffs->where('current_division_id', 5)->whereNotNull('retire_type_id')->count();
                                            $count_yinn_4 = $rank->staffs->where('current_division_id', 5)->count()-$withRetireType5;

                                            $withRetireType6 = $rank->staffs->where('current_division_id', 6)->whereNotNull('retire_type_id')->count();
                                            $count_mu_warda = $rank->staffs->where('current_division_id', 6)->count()-$withRetireType6;

                                            $withRetireType7 = $rank->staffs->where('current_division_id', 7)->whereNotNull('retire_type_id')->count();
                                            $count_yinn_mhyint_tin =$rank->staffs->where('current_division_id', 7)->count()-$withRetireType7;
                                            $withRetireType8 = $rank->staffs->where('current_division_id', 8)->whereNotNull('retire_type_id')->count();
                                            $count_yinn_kyee_kyat = $rank->staffs->where('current_division_id',8)->count()-$withRetireType8;
                                            // $count_si_man_kaine = $si_man_kaine->where('id', $rank->id)->count();
                                            $withRetireType9 = $rank->staffs->where('current_division_id', 9)->whereNotNull('retire_type_id')->count();
                                            $count_si_man_kaine=$rank->staffs->where('current_division_id',9)->count()-$withRetireType9;
                                             $withRetireType10 = $rank->staffs->where('current_division_id', 10)->whereNotNull('retire_type_id')->count();
                                            $count_company =$rank->staffs->where('current_division_id',10)->count()-$withRetireType10 ;
                                            $withRetireType11 = $rank->staffs->where('current_division_id', 11)->whereNotNull('retire_type_id')->count();
                                            $count_hr =$rank->staffs->where('current_division_id',11)->count()-$withRetireType11 ;
                                            $count_total =$count_si_man+$count_yinn_1+$count_yinn_2+$count_yinn_3+$count_yinn_4+$count_mu_warda+$count_yinn_mhyint_tin+$count_yinn_kyee_kyat+$count_si_man_kaine+$count_company+$count_hr ;
                                        @endphp 
                                        <tr>

                                            <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                            <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                                             @php
                                             $firstAllowQty=$rank->getDivisionRankById(1)?->allowed_qty
                                             @endphp
                                            <td class="border border-black text-center p-2">{{ $firstAllowQty ? en2mm($firstAllowQty):'-'}}</td>
                                               @php
                                              $khantsiman=$count_si_man
                                              @endphp 

                                            <td class="border border-black text-center p-2">{{ $khantsiman ? en2mm($khantsiman) : '-'}}</td>
                                            @php
                                            $simanpolo= $khantsiman - ($rank->getDivisionRankById(1)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $simanpolo ? $simanpolo > 0? '(+)'.en2mm($simanpolo):en2mm($simanpolo) :'-'}}
                                            </td>
                                            @php
                                            $secondAllowQty=$rank->getDivisionRankById(2)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $secondAllowQty ? en2mm($secondAllowQty):'-'}}</td>
                                            @php
                                                $khantyinn1=$count_yinn_1
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantyinn1 ? en2mm($khantyinn1):'-'}}</td>
                                            @php
                                            $yinn1polo=$count_yinn_1 -($rank->getDivisionRankById(2)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $yinn1polo ? $yinn1polo > 0? '(+)'.en2mm($yinn1polo): en2mm($yinn1polo) :'-'}}
                                            </td>
                                            @php
                                            $thirdAllowQty=$rank->getDivisionRankById(3)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $thirdAllowQty ? en2mm($thirdAllowQty):'-'}}</td>
                                            @php
                                            $khantyinn2=$count_yinn_2
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantyinn2 ? en2mm($khantyinn2):'-'}}</td>
                                            @php
                                            $yinn2polo= $count_yinn_2 - ($rank->getDivisionRankById(3)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $yinn2polo ? $yinn2polo > 0? '(+)'.en2mm($yinn2polo): en2mm($yinn2polo) : '-'}}
                                            </td>
                                            @php
                                            $fourthAllowQty=$rank->getDivisionRankById(4)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $fourthAllowQty ? en2mm($fourthAllowQty):'-'}}</td>
                                            @php
                                            $khantyinn3 =$count_yinn_3
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantyinn3 ? en2mm($khantyinn3):'-'}}</td>
                                            @php
                                            $yinn3polo = $count_yinn_3 - ($rank->getDivisionRankById(4)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $yinn3polo ? $yinn3polo > 0? '(+)'.en2mm($yinn3polo): en2mm($yinn3polo) :'-'}}
                                            </td>
                                            @php
                                            $fiveAllowQty=$rank->getDivisionRankById(5)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $fiveAllowQty ? en2mm($fiveAllowQty):'-'}}</td>
                                            @php
                                            $khantyinn4=$count_yinn_4
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantyinn4 ? en2mm($khantyinn4):'-'}}</td>
                                            @php
                                            $yinn4polo= $count_yinn_4 - ($rank->getDivisionRankById(5)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $yinn4polo ? $yinn4polo > 0? '(+)'.en2mm($yinn4polo): en2mm($yinn4polo) :'-'}}
                                            </td>
                                            @php
                                            $sixAllowQty=$rank->getDivisionRankById(6)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $sixAllowQty ? en2mm($sixAllowQty):'-'}}</td>
                                            @php
                                            $khantmuwarda =$count_mu_warda
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantmuwarda ? en2mm($khantmuwarda): '-'}}</td>
                                            @php
                                            $muwardapolo=$count_mu_warda - ($rank->getDivisionRankById(6)?->allowed_qty )
                                            @endphp
                                            <td class="border border-black text-center p-2">
                                               {{ $muwardapolo ? en2mm($muwardapolo):'-'}}</td>
                                            @php
                                            $sevenAllowQty=$rank->getDivisionRankById(7)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $sevenAllowQty ? en2mm($sevenAllowQty):'-'}}</td>
                                            @php
                                            $khantyinnmhyinttin=$count_yinn_mhyint_tin
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantyinnmhyinttin ? en2mm($khantyinnmhyinttin):'-'}}</td>
                                            @php
                                            $yinnmhyinttinpolo=$count_yinn_mhyint_tin - ($rank->getDivisionRankById(7)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">
                                               {{ $yinnmhyinttinpolo ? $yinnmhyinttinpolo > 0? '(+)'.en2mm($yinnmhyinttinpolo): en2mm($yinnmhyinttinpolo): '-'}}</td>
                                               @php
                                               $eightAllowQty=$rank->getDivisionRankById(8)?->allowed_qty
                                               @endphp
                                            <td class="border border-black text-center p-2">{{ $eightAllowQty ? en2mm($eightAllowQty):'-'}}</td>
                                            @php
                                            $khantyinnkyeekyat=$count_yinn_kyee_kyat
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantyinnkyeekyat ? en2mm($khantyinnkyeekyat):'-'}}</td>
                                            @php
                                                $yinnkyeekyatpolo= $count_yinn_kyee_kyat - ($rank->getDivisionRankById(8)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">
                                                {{ $yinnkyeekyatpolo ? $yinnkyeekyatpolo > 0? '(+)'.en2mm($yinnkyeekyatpolo): en2mm($yinnkyeekyatpolo):'-'}}</td>
                                                @php
                                                    $nineAllowQty=$rank->getDivisionRankById(9)?->allowed_qty
                                                @endphp
                                            <td class="border border-black text-center p-2">{{ $nineAllowQty ? en2mm($nineAllowQty):'-'}}</td>
                                            @php
                                            $khantsimankaine=$count_si_man_kaine
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantsimankaine ? en2mm($khantsimankaine):'-'}}</td>
                                            @php
                                            $simankainepolo=  $count_si_man_kaine -($rank->getDivisionRankById(9)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">
                                                {{ $simankainepolo ? $simankainepolo > 0? '(+)'.en2mm($simankainepolo): en2mm($simankainepolo):'-'}}</td>
                                                @php
                                                $tenAllowQty=$rank->getDivisionRankById(10)?->allowed_qty
                                                @endphp
                                            <td class="border border-black text-center p-2">{{ $tenAllowQty ? en2mm($tenAllowQty):'-'}}</td>
                                            @php
                                            $khantcompany=$count_company
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khantcompany ? en2mm($khantcompany):'-'}}</td>
                                            @php
                                                $companypolo=$count_company - ($rank->getDivisionRankById(10)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $companypolo ? en2mm($companypolo) :'-'}}
                                            </td>
                                            @php
                                            $elevenAllowQty=$rank->getDivisionRankById(11)?->allowed_qty
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $elevenAllowQty ? en2mm($elevenAllowQty) :'-'}}</td>
                                            @php
                                            $khanthr=$count_hr
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $khanthr ? en2mm($khanthr):'-'}}</td>
                                            @php
                                            $hrpolo=$count_hr - ($rank->getDivisionRankById(11)?->allowed_qty)
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $hrpolo ? $hrpolo > 0? '(+)'.en2mm($hrpolo): en2mm($hrpolo):'-'}}</td>
                                            @php
                                            $totalAllowQty=$rank->getRankByDivRange(1,11)->sum('allowed_qty')
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $totalAllowQty ? en2mm($totalAllowQty):'-'}}</td>
                                            @php
                                            $totalkhantcount =$count_total
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $totalkhantcount ? en2mm($totalkhantcount):'-'}}</td>
                                            @php
                                            $totalpolo=$count_total - ($rank->getRankByDivRange(1,11)->sum('allowed_qty'))
                                            @endphp
                                            <td class="border border-black text-center p-2">{{ $totalpolo ? $totalpolo > 0? '(+)'.en2mm($totalpolo): en2mm($totalpolo) :'-'}}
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
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">စုစုပေါင်း</td>
                        @php
                        $totalsimanAllowQty=getTotalAllowQtyByDivId(1)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalsimanAllowQty ? en2mm($totalsimanAllowQty) :'-' }}</td>
                        @php
                        $totalkhantsiman=$total_si_man
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantsiman ? en2mm($totalkhantsiman):'-'}}</td>
                        @php
                        $totalsimanpolo=getTotalAllowQtyByDivId(1) - $total_si_man
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalsimanpolo ? en2mm($totalsimanpolo):'-'}}
                        </td>
                        @php
                        $totalyinn1AllowQty=getTotalAllowQtyByDivId(2)
                        @endphp
                        <td class="border border-black text-center p-2">{{$totalyinn1AllowQty ? en2mm($totalyinn1AllowQty) :'-' }}</td>
                        @php
                          $totalkhantyinn1=  $total_yinn_1
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantyinn1 ? en2mm($totalkhantyinn1):'-' }}</td>
                        @php
                        $totalyinn1polo=getTotalAllowQtyByDivId(2)  - $total_yinn_1
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn1polo ? en2mm($totalyinn1polo) :'-'}}
                        </td>
                        @php
                        $totalyinn2AllowQty=getTotalAllowQtyByDivId(3)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn2AllowQty ? en2mm($totalyinn2AllowQty):'-'}}</td>
                        @php
                            $totalkhantyinn2=$total_yinn_2
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantyinn2 ? en2mm($totalkhantyinn2):'-'}}</td>
                        @php
                        $totalyinn2polo =getTotalAllowQtyByDivId(3) - $total_yinn_2 
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn2polo ? en2mm($totalyinn2polo):'-'}}
                        </td>
                        @php
                            $totalyinn3AllowQty=getTotalAllowQtyByDivId(4)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn3AllowQty ? en2mm($totalyinn3AllowQty):'-'}}</td>
                        @php
                        $totalkhantyinn3=$total_yinn_3
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantyinn3 ? en2mm($totalkhantyinn3):'-'}}</td>
                        @php
                        $totalyinn3polo=getTotalAllowQtyByDivId(4) - $total_yinn_3
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn3polo ? en2mm($totalyinn3polo) :'-'}}
                        </td>
                        @php
                        $totalyinn4AllowQty=getTotalAllowQtyByDivId(5)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn4AllowQty ? en2mm($totalyinn4AllowQty):'-'}}</td>
                        @php
                        $totalkhantyinn4 =$total_yinn_4
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantyinn4 ? en2mm($totalkhantyinn4):'-' }}</td>
                        @php
                        $totalyinn4polo=getTotalAllowQtyByDivId(5) - $total_yinn_4 
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinn4polo ? en2mm($totalyinn4polo):'-'}}
                        </td>
                        @php
                        $totalmuwardaAllowQty=getTotalAllowQtyByDivId(6)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalmuwardaAllowQty ? en2mm($totalmuwardaAllowQty):'-'}}</td>
                        @php
                        $totalkhantmuwarda=$total_mu_warda
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantmuwarda ? en2mm($totalkhantmuwarda):'-' }}</td>
                        @php
                        $totalmuwardapolo=getTotalAllowQtyByDivId(6) -  $total_mu_warda 
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalmuwardapolo ? en2mm($totalmuwardapolo):'-'}}</td>
                            @php
                            $totalyinnmhyinttin=getTotalAllowQtyByDivId(7)
                            @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinnmhyinttin ? en2mm($totalyinnmhyinttin):'-' }}</td>
                        @php
                        $totalkhantyinnmhyinttin=$total_yinn_mhyint_tin
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantyinnmhyinttin ? en2mm($totalkhantyinnmhyinttin):'-' }}</td>
                        @php
                          $totalyinnmhyinttinpolo=getTotalAllowQtyByDivId(7) -  $total_yinn_mhyint_tin  
                        @endphp
                        <td class="border border-black text-center p-2">
                          {{ $totalyinnmhyinttinpolo ? en2mm($totalyinnmhyinttinpolo):'-'}}</td>
                          @php
                            $totalyinnkyeekyatAllowQty=getTotalAllowQtyByDivId(8)
                          @endphp
                        <td class="border border-black text-center p-2">{{ $totalyinnkyeekyatAllowQty ? en2mm($totalyinnkyeekyatAllowQty):'-'}}</td>
                        @php
                        $totalkhantyinnkyeekyat=$total_yinn_kyee_kyat
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantyinnkyeekyat ? en2mm($totalkhantyinnkyeekyat):'-' }}</td>
                        @php
                        $totalyinnkyeekyatpolo=getTotalAllowQtyByDivId(8) -  $total_yinn_kyee_kyat  
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalyinnkyeekyatpolo ? en2mm($totalyinnkyeekyatpolo):'-' }}</td>
                            @php
                            $totalsimankaineAllowQty=getTotalAllowQtyByDivId(9)
                            @endphp
                        <td class="border border-black text-center p-2">{{ $totalsimankaineAllowQty ? en2mm($totalsimankaineAllowQty):'-'}}</td>
                        @php
                            $totalkhantsimankaine=$total_si_man_kaine
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantsimankaine ? en2mm($totalkhantsimankaine):'-' }}</td>
                        @php
                        $totalsimankainepolo=getTotalAllowQtyByDivId(9) -  $total_si_man_kaine 
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalsimankainepolo ? en2mm($totalsimankainepolo):'-'}}</td>
                            @php
                            $totalcompanyAllowQty=getTotalAllowQtyByDivId(10)
                            @endphp
                        <td class="border border-black text-center p-2">{{ $totalcompanyAllowQty ? en2mm($totalcompanyAllowQty):'-' }}</td>
                        @php
                        $totalkhantcompany=$total_company
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhantcompany ? en2mm($totalkhantcompany):'-'}}</td>
                        @php
                        $totalcompanypolo=getTotalAllowQtyByDivId(10) - $total_company
                        @endphp
                        <td class="border border-black text-center p-2">{{$totalcompanypolo ? en2mm($totalcompanypolo):'-' }}
                        </td>
                        @php
                        $totalhrAllowQty=getTotalAllowQtyByDivId(11)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalhrAllowQty ? en2mm($totalhrAllowQty):'-' }}</td>
                        @php
                           $totalkhanthr= $total_hr
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalkhanthr ? en2mm($totalkhanthr):'-' }}</td>
                        @php
                        $totalhrpolo=getTotalAllowQtyByDivId(11) - $total_hr
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalhrpolo ? en2mm($totalhrpolo):'-' }}</td>
                        @php
                        $totalFinalAllowQty=getTotalAllowQtyByDivIdRange(1,11)
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalFinalAllowQty ? en2mm($totalFinalAllowQty):'-' }}</td>
                        @php
                        $totalFinalKhant=$total_all
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalFinalKhant ? en2mm($totalFinalKhant):'-' }}</td>
                        @php
                        $totalFinalpolo=getTotalAllowQtyByDivIdRange(1,11) - $total_all
                        @endphp
                        <td class="border border-black text-center p-2">{{ $totalFinalpolo ? en2mm($totalFinalpolo):'-' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

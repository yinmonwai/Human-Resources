<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <div class="w-full mb-4">
                <h2 class="font-semibold text-base">ဝန်ကြီးဌာန၊ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h2>
                <h2 class="font-semibold text-base">ဦးစီးဌာန ၊ ရင်းနှီးမြှပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h2>
                <table class="w-full text-center">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 border border-black">အမှတ်စဉ်</th>
                            <th class="p-2 border border-black">လစာနှုန်း (ကျပ်)</th>
                            <th class="p-2 border border-black">ခွင့်ပြုအင်အား</th>
                            <th class="p-2 border border-black">ကချင်</th>
                            <th class="p-2 border border-black">ကယား</th>
                            <th class="p-2 border border-black">ကရင်</th>
                            <th class="p-2 border border-black">ချင်း</th>
                            <th class="p-2 border border-black">မွန်</th>
                            <th class="p-2 border border-black">ရခိုင်</th>
                            <th class="p-2 border border-black">ရှမ်း</th>
                            <th class="p-2 border border-black">စစ်ကိုင်း</th>
                            <th class="p-2 border border-black">မန္တလေး</th>
                            <th class="p-2 border border-black">နေပြည်တော်</th>
                            <th class="p-2 border border-black">ရန်ကုန်</th>
                            <th class="p-2 border border-black">ရန်ကုန်ရုံးချုပ်</th>
                            <th class="p-2 border border-black">မကွေး</th>
                            <th class="p-2 border border-black">ပဲခူး</th>
                            <th class="p-2 border border-black">တနင်္သာရီ</th>
                            <th class="p-2 border border-black">ဧရာဝတီ</th>
                            <th class="p-2 border border-black">စုစုပေါင်း</th>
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
                            </tr>
                            @php
                            $totalkachinAllowQty1 = 0;
                            $totalkayahAllowQty1 =0;
                            $totalkayinAllowQty1 =0;
                            $totalchinAllowQty1 =0;
                            $totalmonAllowQty1 =0;
                            $totalrakhineAllowQty1=0;
                            $totalrakhineAllowQty1 =0;
                            $totalshanAllowQty1 =0;
                            $totalsagaingAllowQty1=0;
                            $totalmdyAllowQty1=0;
                            $totalnptAllowQty1 =0;
                            $totalygnAllowQty1=0;
                            $totalmagAllowQty1=0;
                            $totalpaguAllowQty1=0;
                            $totaltntyAllowQty1 =0;
                            $totalayaAllowQty1=0;
                            $firsttotalstaff =0;
                            @endphp
                        @foreach ($first_ranks as $rank)
                        
                                <tr>
                                <td class="border border-black p-2">{{en2mm(++$count)}}</td>
                                <td class="border border-black p-2">{{$rank->payscale->name}}</td>
                                <td class="border border-black p-2 text-right">{{en2mm($rank->allowed_qty)}}</td>
                                @php
                                $kachinAllowQty1=$rank->getDivisionRankById(24)?->allowed_qty
                                @endphp 
                                <td class="border border-black p-2 text-right">{{ $kachinAllowQty1 ? en2mm($kachinAllowQty1):'-'}}</td>
                                @php
                                $kayahAllowQty1 = $rank->getDivisionRankById(23)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $kayahAllowQty1 ? en2mm($kayahAllowQty1):'-'}}</td>
                                @php
                                $kayinAllowQty1 = $rank->getDivisionRankById(20)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $kayinAllowQty1 ? en2mm($kayinAllowQty1):'-'}}</td>
                                @php
                                $chinAllowQty1 = $rank->getDivisionRankById(26)?->allowed_qty
                                @endphp
                                 <td class="border border-black p-2 text-right">{{ $chinAllowQty1 ? en2mm($chinAllowQty1):'-'}}</td>
                                 @php
                                 $monAllowQty1 = $rank->getDivisionRankById(16)?->allowed_qty
                                 @endphp
                                <td class="border border-black p-2 text-right">{{ $monAllowQty1 ? en2mm($monAllowQty1):'-'}}</td>
                                @php
                                $rakhineAllowQty1 = $rank->getDivisionRankById(25)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $rakhineAllowQty1 ? en2mm($rakhineAllowQty1):'-'}}</td>
                                @php
                                $shanAllowQty1 = $rank->getDivisionRankById(15)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $shanAllowQty1  ? en2mm($shanAllowQty1):'-'}}</td>
                                @php
                                $sagaingAllowQty1 = $rank->getDivisionRankById(18)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $sagaingAllowQty1 ? en2mm($sagaingAllowQty1) :'-'}}</td>
                                @php
                                $mdyAllowQty1 = $rank->getDivisionRankById(14)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $mdyAllowQty1 ? en2mm($mdyAllowQty1):'-'}}</td>
                                @php
                                $nptAllowQty1 = $rank->getDivisionRankById(13)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $nptAllowQty1 ? en2mm($nptAllowQty1):'-'}}</td>
                                @php
                                $ygnAllowQty1 = $rank->getDivisionRankById(12)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $ygnAllowQty1 ? en2mm($ygnAllowQty1):'-'}}</td>
                                @php
                                     $firstAllowQty=$rank->getDivisionRankById(1)?->allowed_qty 
                                    @endphp
                                <td class="border border-black p-2 text-right">{{ $firstAllowQty ? en2mm($firstAllowQty):'-'}}</td>
                                @php
                                $magAllowQty1 = $rank->getDivisionRankById(22)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $magAllowQty1 ? en2mm($magAllowQty1):'-'}}</td>
                                @php
                                $paguAllowQty1 = $rank->getDivisionRankById(21)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $paguAllowQty1 ? en2mm($paguAllowQty1) :'-'}}</td>
                                @php
                                $tntyAllowQty1 = $rank->getDivisionRankById(19)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $tntyAllowQty1 ? en2mm($tntyAllowQty1):'-'}}</td>
                                @php
                                $ayaAllowQty1 = $rank->getDivisionRankById(17)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $ayaAllowQty1 ? en2mm($ayaAllowQty1):'-'}}</td>
                               
                                <td class="border border-black p-2 text-right"></td> 
                            </tr>

                         
                            
                            @php
                            $totalkachinAllowQty1 += $kachinAllowQty1;
                            $totalkayahAllowQty1 +=$kayahAllowQty1;
                            $totalkayinAllowQty1 +=$kayinAllowQty1;
                            $totalchinAllowQty1 += $chinAllowQty1;
                            $totalmonAllowQty1 +=$monAllowQty1;
                            $totalrakhineAllowQty1 +=$rakhineAllowQty1;
                            $totalshanAllowQty1 +=$shanAllowQty1;
                            $totalsagaingAllowQty1 +=$sagaingAllowQty1;
                            $totalmdyAllowQty1 +=$mdyAllowQty1;
                            $totalnptAllowQty1 +=$nptAllowQty1;
                            $totalygnAllowQty1 +=$ygnAllowQty1;
                            $totalmagAllowQty1 +=$magAllowQty1;
                            $totalpaguAllowQty1 +=$paguAllowQty1;
                            $totaltntyAllowQty1 +=$tntyAllowQty1;
                            $firsttotalstaff +=$kachinAllowQty1+$kayahAllowQty1+$kayinAllowQty1+$chinAllowQty1+$monAllowQty1+$rakhineAllowQty1+$shanAllowQty1+$sagaingAllowQty1+$mdyAllowQty1+$nptAllowQty1+$ygnAllowQty1+$magAllowQty1+$paguAllowQty1+$tntyAllowQty1;

                            @endphp   
                        @endforeach
                         <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">{{$first_ranks[0]->staff_type->name}}ပေါင်း</td>
                            
                            <td class="border border-black p-2 font-semibold text-right">{{ en2mm($first_ranks->sum('allowed_qty')) }}</td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalkachinAllowQty1 ? en2mm($totalkachinAllowQty1):'-'}}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                               {{  $totalkayahAllowQty1 ? en2mm($totalkayahAllowQty1):'-'}}
                            </td>
                          
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalkayinAllowQty1 ? en2mm($totalkayinAllowQty1):'-'}}
                            </td>
                             
                             <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalchinAllowQty1 ? en2mm($totalchinAllowQty1) :'-'}}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalmonAllowQty1 ? en2mm($totalmonAllowQty1):'-'}}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalrakhineAllowQty1 ? en2mm($totalrakhineAllowQty1):'-' }}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalshanAllowQty1 ? en2mm($totalshanAllowQty1):'-' }}
                            </td>
                            
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalsagaingAllowQty1 ? en2mm($totalsagaingAllowQty1):'-'}}
                            </td>
                            
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalmdyAllowQty1 ? en2mm($totalmdyAllowQty1):'-'}}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalnptAllowQty1 ? en2mm($totalnptAllowQty1) : '-'}}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                             {{ $totalygnAllowQty1 ? en2mm($totalygnAllowQty1):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                             
                            </td>
                            
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalmagAllowQty1 ? en2mm($totalmagAllowQty1):'-' }}
                            </td>
                            
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalpaguAllowQty1 ? en2mm($totalpaguAllowQty1):'-'}}
                            </td> 
                             
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totaltntyAllowQty1 ? en2mm($totaltntyAllowQty1) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalayaAllowQty1 ? en2mm($totalayaAllowQty1):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $firsttotalstaff ? en2mm($firsttotalstaff):'-' }}
                            </td> 
                        </tr> 
                        
                         
                         

                        @foreach ($second_ranks as $rank)
                            <tr>
                                <td class="border border-black p-2">{{en2mm(++$count)}}</td>
                                <td class="border border-black p-2">{{$rank->payscale->name}}</td>
                                <td class="border border-black p-2 text-right">{{en2mm($rank->allowed_qty)}}</td>
                                @php
                                $kachinAllowQty = $rank->getDivisionRankById(24)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{$kachinAllowQty ? en2mm($kachinAllowQty):'-'}}</td>
                                @php
                                $kayahAllowQty = $rank->getDivisionRankById(23)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $kayahAllowQty ? en2mm($kayahAllowQty):'-'}}</td>
                                @php
                                $kayinAllowQty = $rank->getDivisionRankById(20)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $kayinAllowQty ? en2mm($kayinAllowQty):'-'}}</td>
                                @php
                                $chinAllowQty = $rank->getDivisionRankById(26)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $chinAllowQty ? en2mm($chinAllowQty):'-'}}</td>
                                @php
                                $monAllowQty = $rank->getDivisionRankById(16)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $monAllowQty ? en2mm($monAllowQty):'-'}}</td>
                                @php
                                $rakhineAllowQty = $rank->getDivisionRankById(25)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $rakhineAllowQty ? en2mm($rakhineAllowQty):'-'}}</td>
                                @php
                                $shanAllowQty = $rank->getDivisionRankById(15)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $shanAllowQty ? en2mm($shanAllowQty):'-'}}</td>
                                @php
                                $sagaingAllowQty = $rank->getDivisionRankById(18)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $sagaingAllowQty ? en2mm($sagaingAllowQty):'-'}}</td>
                                @php
                                $mdyAllowQty = $rank->getDivisionRankById(14)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $mdyAllowQty ? en2mm($mdyAllowQty):'-'}}</td>
                                @php
                                $nptAllowQty = $rank->getDivisionRankById(13)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $nptAllowQty ? en2mm($nptAllowQty):'-'}}</td>
                                @php
                                    $ygnAllowQty=$rank->getDivisionRankById(12)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $ygnAllowQty ? en2mm($ygnAllowQty):'-'}}</td>
                                @php
                                $headstaffAllowedQty=$rank->getDivisionRankById(1)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $headstaffAllowedQty ? en2mm($headstaffAllowedQty):'-'}}</td>
                                @php
                                $magAllowQty = $rank->getDivisionRankById(22)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $magAllowQty ? en2mm($magAllowQty):'-'}}</td>
                                @php
                                $paguAllowQty=$rank->getDivisionRankById(21)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $paguAllowQty ? en2mm($paguAllowQty):'-'}}</td>
                                @php
                                $tntyAllowQty = $rank->getDivisionRankById(19)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $tntyAllowQty ? en2mm($tntyAllowQty):'-'}}</td>
                                @php
                                $ayaAllowQty = $rank->getDivisionRankById(17)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $ayaAllowQty ? en2mm($ayaAllowQty):'-'}}</td>

                                <td class="border border-black p-2 text-right"></td>
                            </tr>
                        @endforeach
                         <tr>
                            <td class="border border-black p-2 font-semibold " colspan="2">{{$second_ranks[0]->staff_type->name}}ပေါင်း</td>
                            <td class="border border-black p-2 font-semibold text-right">{{ en2mm($second_ranks->sum('allowed_qty')) }}</td>
                             <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               
                            </td>
                        </tr>  
                        {{-- <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">
                              ပေါင်း
                            </td>

                            <td class="border border-black p-2 font-semibold text-right">{{ en2mm( $first_payscales->sum('allowed_qty') +  $second_payscales->sum('allowed_qty')) }}</td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm(
                                    $kachin_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                    +
                                    $kachin_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                    ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm(
                                    $kayah_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                    +
                                    $kayah_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()

                                    ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm(
                                    $kayin_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count() + 
                                    $kayin_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()

                                    ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($chin_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $chin_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($mon_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $mon_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($rakhine_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $rakhine_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($shan_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $shan_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($sagaing_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $sagaing_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($mdy_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $mdy_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($npt_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $npt_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($ygn_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $ygn_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($head_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $head_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($mag_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $mag_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($pagu_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $pagu_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($tnty_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $tnty_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($aya_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $aya_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ en2mm($total_staffs->whereIn('payscale_id', $second_payscales->pluck('id'))->count()
                                +
                                $total_staffs->whereIn('payscale_id', $first_payscales->pluck('id'))->count()
                                ) }}
                            </td>
                        </tr>  --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

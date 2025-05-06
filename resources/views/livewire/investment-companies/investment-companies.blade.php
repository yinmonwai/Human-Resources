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
                            @php
                            $totalfirstAllowQty =0;
                            @endphp


@php
$totalkachinAllowQty2 = 0;
$totalkayahAllowQty2 =0;
$totalkayinAllowQty2 =0;
$totalchinAllowQty2 =0;
$totalmonAllowQty2 =0;
$totalrakhineAllowQty2=0;
$totalrakhineAllowQty2 =0;
$totalshanAllowQty2 =0;
$totalsagaingAllowQty2=0;
$totalmdyAllowQty2=0;
$totalnptAllowQty2 =0;
$totalygnAllowQty2=0;
$totalmagAllowQty2=0;
$totalpaguAllowQty2=0;
$totaltntyAllowQty2 =0;
$totalayaAllowQty2=0;
$secondtotalstaff =0;
@endphp
@php
$totalsecondAllowQty =0;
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
                                $totalAllowQty=$rank->getRankByDivRange(1,11)->sum('allowed_qty')
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $totalAllowQty ? en2mm($totalAllowQty): '-'}}</td>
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
                                @php
                                $totalFinalfirststaff =$kachinAllowQty1+ $kayahAllowQty1 +$kayinAllowQty1+$chinAllowQty1+$monAllowQty1+$rakhineAllowQty1+$shanAllowQty1+$sagaingAllowQty1+$mdyAllowQty1+$nptAllowQty1+$ygnAllowQty1+$totalAllowQty+$magAllowQty1+$paguAllowQty1+ $tntyAllowQty1+$ayaAllowQty1
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $totalFinalfirststaff ? en2mm($totalFinalfirststaff):'-'}}</td> 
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
                            $totalayaAllowQty1 +=$ayaAllowQty1;
                            $firsttotalstaff +=$kachinAllowQty1+$kayahAllowQty1+$kayinAllowQty1+$chinAllowQty1+$monAllowQty1+$rakhineAllowQty1+$shanAllowQty1+$sagaingAllowQty1+$mdyAllowQty1+$nptAllowQty1+$ygnAllowQty1+$magAllowQty1+$paguAllowQty1+$tntyAllowQty1;
                            @endphp   
                            
                            @php
                            $totalfirstAllowQty +=$totalAllowQty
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
                             {{ $totalfirstAllowQty ? en2mm($totalfirstAllowQty):'-'}}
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
                            @php
                            $firsttotalstaff =$totalkachinAllowQty1 + $totalkayahAllowQty1+$totalkayinAllowQty1+$totalchinAllowQty1+$totalmonAllowQty1+$totalrakhineAllowQty1+$totalshanAllowQty1+$totalsagaingAllowQty1+$totalmdyAllowQty1+$totalnptAllowQty1+$totalygnAllowQty1+$totalfirstAllowQty+$totalmagAllowQty1+$totalpaguAllowQty1+$totaltntyAllowQty1+$totalayaAllowQty1
                            @endphp
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $firsttotalstaff ? en2mm($firsttotalstaff) :'-'}}
                            </td> 
                        </tr> 
                     
                        @foreach ($second_ranks as $rank)
                            <tr>
                                <td class="border border-black p-2">{{en2mm(++$count)}}</td>
                                <td class="border border-black p-2">{{$rank->payscale->name}}</td>
                                <td class="border border-black p-2 text-right">{{en2mm($rank->allowed_qty)}}</td>
                                @php
                                $kachinAllowQty2 = $rank->getDivisionRankById(24)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{$kachinAllowQty2 ? en2mm($kachinAllowQty2):'-'}}</td>
                                @php
                                $kayahAllowQty2 = $rank->getDivisionRankById(23)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $kayahAllowQty2 ? en2mm($kayahAllowQty2):'-'}}</td>
                                @php
                                $kayinAllowQty2 = $rank->getDivisionRankById(20)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $kayinAllowQty2 ? en2mm($kayinAllowQty2):'-'}}</td>
                                @php
                                $chinAllowQty2 = $rank->getDivisionRankById(26)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $chinAllowQty2 ? en2mm($chinAllowQty2):'-'}}</td>
                                @php
                                $monAllowQty2 = $rank->getDivisionRankById(16)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $monAllowQty2 ? en2mm($monAllowQty2):'-'}}</td>
                                @php
                                $rakhineAllowQty2 = $rank->getDivisionRankById(25)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $rakhineAllowQty2 ? en2mm($rakhineAllowQty2):'-'}}</td>
                                @php
                                $shanAllowQty2 = $rank->getDivisionRankById(15)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $shanAllowQty2 ? en2mm($shanAllowQty2):'-'}}</td>
                                @php
                                $sagaingAllowQty2 = $rank->getDivisionRankById(18)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $sagaingAllowQty2 ? en2mm($sagaingAllowQty2):'-'}}</td>
                                @php
                                $mdyAllowQty2 = $rank->getDivisionRankById(14)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $mdyAllowQty2 ? en2mm($mdyAllowQty2):'-'}}</td>
                                @php
                                $nptAllowQty2 = $rank->getDivisionRankById(13)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $nptAllowQty2 ? en2mm($nptAllowQty2):'-'}}</td>
                                @php
                                    $ygnAllowQty2=$rank->getDivisionRankById(12)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $ygnAllowQty2 ? en2mm($ygnAllowQty2):'-'}}</td>
                                
                                @php
                                $headAllowQty2=$rank->getRankByDivRange(1,11)->sum('allowed_qty')
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $headAllowQty2 ? en2mm($headAllowQty2):'-'}}</td>
                                @php
                                $magAllowQty2 = $rank->getDivisionRankById(22)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $magAllowQty2 ? en2mm($magAllowQty2):'-'}}</td>
                                @php
                                $paguAllowQty2=$rank->getDivisionRankById(21)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $paguAllowQty2 ? en2mm($paguAllowQty2):'-'}}</td>
                                @php
                                $tntyAllowQty2 = $rank->getDivisionRankById(19)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $tntyAllowQty2 ? en2mm($tntyAllowQty2):'-'}}</td>
                                @php
                                $ayaAllowQty2 = $rank->getDivisionRankById(17)?->allowed_qty
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $ayaAllowQty2 ? en2mm($ayaAllowQty2):'-'}}</td>
                                @php
                                $totalFinalsecondstaff =$kachinAllowQty2+$kayahAllowQty2+$kayinAllowQty2+$chinAllowQty2+$monAllowQty2+$rakhineAllowQty2+$shanAllowQty2+$sagaingAllowQty2+$mdyAllowQty2+$nptAllowQty2+$ygnAllowQty2+$headAllowQty2+$magAllowQty2+$paguAllowQty2+$tntyAllowQty2+$ayaAllowQty2 
                                @endphp
                                <td class="border border-black p-2 text-right">{{ $totalFinalsecondstaff ? en2mm($totalFinalsecondstaff):'-'}}</td>
                            </tr>

                            @php
                            $totalkachinAllowQty2 += $kachinAllowQty2;
                            $totalkayahAllowQty2 +=$kayahAllowQty2;
                            $totalkayinAllowQty2 +=$kayinAllowQty2;
                            $totalchinAllowQty2 += $chinAllowQty2;
                            $totalmonAllowQty2 +=$monAllowQty2;
                            $totalrakhineAllowQty2 +=$rakhineAllowQty2;
                            $totalshanAllowQty2 +=$shanAllowQty2;
                            $totalsagaingAllowQty2 +=$sagaingAllowQty2;
                            $totalmdyAllowQty2 +=$mdyAllowQty2;
                            $totalnptAllowQty2 +=$nptAllowQty2;
                            $totalygnAllowQty2 +=$ygnAllowQty2;
                            $totalmagAllowQty2 +=$magAllowQty2;
                            $totalpaguAllowQty2 +=$paguAllowQty2;
                            $totaltntyAllowQty2 +=$tntyAllowQty2;
                            $totalayaAllowQty2 +=$ayaAllowQty2;
                            $secondtotalstaff +=$kachinAllowQty2+$kayahAllowQty2+$kayinAllowQty2+$chinAllowQty2+$monAllowQty2+$rakhineAllowQty2+$shanAllowQty2+$sagaingAllowQty2+$mdyAllowQty2+$nptAllowQty2+$ygnAllowQty2+$magAllowQty2+$paguAllowQty2+$tntyAllowQty2;
                            @endphp   
                            @php
                            $totalsecondAllowQty +=$headAllowQty2
                            @endphp
                        @endforeach
                        @php
                        $secondFinalAllowQty2 =0;
                      @endphp
                         <tr>
                            <td class="border border-black p-2 font-semibold " colspan="2">{{$second_ranks[0]->staff_type->name}}ပေါင်း</td>
                            <td class="border border-black p-2 font-semibold text-right">{{ en2mm($second_ranks->sum('allowed_qty')) }}</td>
                             <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalkachinAllowQty2 ? en2mm($totalkachinAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalkayahAllowQty2 ? en2mm($totalkayahAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $totalkayinAllowQty2 ? en2mm($totalkayinAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $totalchinAllowQty2 ? en2mm($totalchinAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalmonAllowQty2 ? en2mm($totalmonAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalrakhineAllowQty2 ? en2mm($totalrakhineAllowQty2) : '-'}}
                            </td>

                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalshanAllowQty2 ? en2mm($totalshanAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalsagaingAllowQty2 ? en2mm($totalsagaingAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalmdyAllowQty2 ? en2mm($totalmdyAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $totalnptAllowQty2 ? en2mm($totalnptAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalygnAllowQty2 ? en2mm($totalygnAllowQty2) :'-'}}
                            </td>
                           
                            <td class="border border-black p-2 font-semibold text-right">
                           {{ $totalsecondAllowQty ? en2mm($totalsecondAllowQty) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $totalmagAllowQty2 ? en2mm($totalmagAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalpaguAllowQty2 ? en2mm($totalpaguAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                          {{ $totaltntyAllowQty2 ? en2mm($totaltntyAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalayaAllowQty2 ? en2mm($totalayaAllowQty2):'-'}}
                            </td>
                            @php
                              $secondFinalAllowQty2 +=$totalkachinAllowQty2+$totalkayahAllowQty2+$totalkayinAllowQty2+$totalchinAllowQty2+$totalmonAllowQty2+$totalrakhineAllowQty2+$totalshanAllowQty2+$totalsagaingAllowQty2+$totalmdyAllowQty2+$totalnptAllowQty2+$totalygnAllowQty2+$totalsecondAllowQty+$totalmagAllowQty2+$totalpaguAllowQty2+$totaltntyAllowQty2+$totalayaAllowQty2
                            @endphp
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $secondFinalAllowQty2 ? en2mm($secondFinalAllowQty2):'-'}}
                            </td>
                        </tr>  
                         <tr>
                            <td class="border border-black p-2 font-semibold" colspan="2">
                              ပေါင်း
                            </td>

                            <td class="border border-black p-2 font-semibold text-right">{{ en2mm( $first_ranks->sum('allowed_qty') +  $second_ranks->sum('allowed_qty')) }}</td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalkachinAllowQty1+$totalkachinAllowQty2 ? en2mm($totalkachinAllowQty1+$totalkachinAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{$totalkayahAllowQty1+$totalkayahAllowQty2 ? en2mm($totalkayahAllowQty1+$totalkayahAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{$totalkayinAllowQty1+$totalkayinAllowQty2 ? en2mm($totalkayinAllowQty1+$totalkayinAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{$totalchinAllowQty1+$totalchinAllowQty2 ? en2mm($totalchinAllowQty1+$totalchinAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{$totalmonAllowQty1+$totalmonAllowQty2 ? en2mm($totalmonAllowQty1+$totalmonAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalrakhineAllowQty1+$totalrakhineAllowQty2 ? en2mm($totalrakhineAllowQty1+$totalrakhineAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalshanAllowQty1+$totalshanAllowQty2 ? en2mm($totalshanAllowQty1+$totalshanAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalsagaingAllowQty1+$totalsagaingAllowQty2 ? en2mm($totalsagaingAllowQty1+$totalsagaingAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                              {{ $totalmdyAllowQty1+$totalmdyAllowQty2 ? en2mm($totalmdyAllowQty1+$totalmdyAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalnptAllowQty1+$totalnptAllowQty2 ? en2mm($totalnptAllowQty1+$totalnptAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{ $totalygnAllowQty1+$totalygnAllowQty2 ? en2mm($totalygnAllowQty1+$totalygnAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalfirstAllowQty+$totalsecondAllowQty ? en2mm($totalfirstAllowQty+$totalsecondAllowQty):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{$totalmagAllowQty1+$totalmagAllowQty2 ? en2mm($totalmagAllowQty1+$totalmagAllowQty2) :'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalpaguAllowQty1+$totalpaguAllowQty2 ? en2mm($totalpaguAllowQty1+$totalpaguAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                               {{$totaltntyAllowQty1+$totaltntyAllowQty2 ? en2mm($totaltntyAllowQty1+$totaltntyAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $totalayaAllowQty1+$totalayaAllowQty2 ? en2mm($totalayaAllowQty1+$totalayaAllowQty2):'-'}}
                            </td>
                            <td class="border border-black p-2 font-semibold text-right">
                                {{ $firsttotalstaff+$secondFinalAllowQty2 ? en2mm($firsttotalstaff+$secondFinalAllowQty2):'-'}}
                            </td>
                        </tr> 
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="">

    <div class="">
        <table class="">
            <tr>
                <th colspan="6" style="font-weight:bold">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                </th>
            </tr>
            <tr>
                <th colspan="6" style="font-weight:bold">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                </th>
            </tr>
            <tr>
                <th colspan="6" style="font-weight:bold">
                    နေပြည်တော်ရှိ အရာထမ်း/ အမှုထမ်း ဝန်ထမ်းအင်အားစာရင်း
                </th>
            </tr>
            <tr>
                <th colspan="6">
                    ရက်စွဲ၊ {{ formatDMYmm(\Carbon\Carbon::now()) }}
                </th>
            </tr>
        </table>
        <table>
            <thead>
                <tr>
                    <th style="font-weight:bold">စဥ်</th>
                    <th style="font-weight:bold">ရာထူး/အဆင့်</th>
                    <th style="font-weight:bold">အိမ်ထောင်သည်</th>
                    <th style="font-weight:bold">လူပျို</th>
                    <th style="font-weight:bold">အပျို</th>
                    <th style="font-weight:bold">စုစုပေါင်း</th>
                </tr>
            </thead>
            <tbody class="text-center h-8 p-2">
                 @foreach ($first_payscales as $payscale)
                            <tr>
                                <td>{{ en2mm(++$count) }}</td>
                                <td>
                                    @foreach ($payscale->ranks as $rank)

                                        {{ $rank->name1 ? $rank->name1 . ' / ' . $rank->name2 : $rank->name }}
                                        @if (!$loop->last)
                                             @break
                                        @endif
                                    @endforeach
                                </td>
                                 @php
                                 $firstMarried = $payscale->staff->where('current_division_id', 13)->where('marital_status_id', 6)->count()
                                 @endphp
                                <td>
                                    {{ $firstMarried ? en2mm($firstMarried):'-'}}
                                </td>
                                @php
                                $firstYoungMan = $payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id', 1)->where('gender_id', 1)->count()
                                @endphp
                                <td>
                                    {{ $firstYoungMan ? en2mm($firstYoungMan):'-'}}
                                </td>
                                @php
                                   $firstSingle =  $payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id',2)->where('gender_id', 2)->count()
                                @endphp
                                <td>
                                    {{ $firstSingle ? en2mm($firstSingle):'-'}}
                                </td>
                                @php
                                    $totalfirststaff = 0;

                                @endphp
                                @php
                                $totalfirststaff =$firstMarried+$firstYoungMan+$firstSingle; 
                                @endphp

                                <td>
                                    {{ $totalfirststaff ? en2mm($totalfirststaff):'-'}}
                                </td>

                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td></td>
                            <td style="font-weight: bold">အရာထမ်းပေါင်း</td>
                            @php
                            $totalMarried = 
                                    $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->where('marital_status_id', 6)->count(),
                        )
                            @endphp
                            <td>
                               {{ $totalMarried ? en2mm($totalMarried):'-'}}
                            </td>
                            @php
                                $totalYoungMan = $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id', 1)->where('gender_id', 1)->count(),
                                    )
                            @endphp
                            <td>
                                {{ $totalYoungMan ? en2mm($totalYoungMan):'-'}}
                            </td>
                            @php
                                $totalSingle = $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 26)->whereIn('marital_status_id', [1, 2, 3, 4, 5])->where('gender_id', 2)->count(),
                                    )
                            @endphp
                            <td>
                                {{ $totalSingle ? en2mm($totalSingle):'-'}}
                            </td>
                            @php
                            $totalcount1=0;
                            @endphp
                            @php
                            $totalcount1 += $totalfirststaff;
                            @endphp
                            <td>
                                {{ $totalcount1 ? en2mm($totalcount1):'-' }}

                            </td>

                        </tr>

                        @foreach ($second_payscales as $payscale)
                            <tr>
                                <td>{{ en2mm(++$count) }}</td>
                                <td class="border border-black p-2">
                                    @foreach ($payscale->ranks as $rank)
                                    @if($rank->name == 'စာရင်းကိုင်(၄)')
                                    {{'အငယ်တန်းစာရေး/စာရင်းကိုင်(၄)/စက်ပြင်(၄)' }}
                                        @break
                                    @elseif($rank->name == 'ဒုတိယဦးစီးမှူး')
                                    {{'ဒုတိယဦးစီးမှူး/ဌာနခွဲစာရေး/စာရင်းကိုင်(၂)' }}
                                        @break
                                        @elseif($rank->name == 'ရုံးအုပ်')
                                    {{'ဦးစီးမှူး / ရုံးအုပ် / စာရင်းကိုင်(၁)' }}
                                        @break
                                    @else
                                        {{$rank->name}}
                                    @endif
                                        @if($rank->name == 'အကြီးတန်းစာ‌ရေး')
                                            {{'/ဓါတ်ပုံကျွမ်းကျင်(၃)/ဗွီဒီယိုကျွမ်းကျင်(၃)' }}
                                        @endif
                                       
                                        @if (!$loop->last)
                                            {{ '/' }}
                                        @endif
                                    @endforeach
                                </td>
                                @php
                                $secondMarried = $payscale->staff->where('current_division_id', 13)->where('marital_status_id', 6)->count();
                                @endphp
                                <td>
                                    {{ $secondMarried ? en2mm($secondMarried):'-' }}
                                </td>
                                @php
                                $secondYoungMan = $payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id', 1)->where('gender_id', 1)->count();
                                @endphp
                                <td>
                                    {{ $secondYoungMan ? en2mm($secondYoungMan):'-'}}
                                </td>
                                @php
                                $secondSingle =$payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id',  2)->where('gender_id', 2)->count();
                                @endphp
                                <td>
                                    {{ $secondSingle ? en2mm($secondSingle):'-' }}
                                </td>
                                @php
                                   $totalsecondstaff =$secondMarried+$secondYoungMan+$secondSingle;  
                                @endphp

                                <td>
                                    {{ $totalsecondstaff ? en2mm($totalsecondstaff):'-' }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td></td>
                            <td style="font:weight:bold">အမှုထမ်းပေါင်း</td>
                            @php
                            $totalsecondMarried = $second_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->where('marital_status_id', 6)->count(),
                        );
                            @endphp
                            <td>
                                {{ $totalsecondMarried ? en2mm($totalsecondMarried):'-'}}
                            </td>
                            @php
                            $totalsecondYoungMan = $second_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',1)->where('gender_id', 1)->count(),
                        );
                            @endphp
                            <td>
                               {{ $totalsecondYoungMan ? en2mm($totalsecondYoungMan):'-'}}
                            </td>
                            @php
                            $totalsecondSingle = $second_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',2)->where('gender_id', 2)->count(),
                        );
                            @endphp
                            <td>
                               {{ $totalsecondSingle ? en2mm($totalsecondSingle):'-'}}
                            </td>
                            @php
                           $finalsecondstaff =0;
                           @endphp
                           @php
                           $finalsecondstaff +=$totalsecondstaff;
                           @endphp
                            <td>
                                {{ $finalsecondstaff ? en2mm($finalsecondstaff):'-' }}

                            </td>
                        </tr>
                        <tr class="font-bold">
                            <td></td>
                            <td style="font-weight:bold">စုစုပေါင်း</td>
                            @php
                            $finalMarried = $first_payscales->sum($payscale->staff->where('current_division_id', 26)->where('marital_status_id', 6)->count()) +
                                        $second_payscales->sum(
                                            $payscale->staff->where('current_division_id', 26)->where('marital_status_id', 6)->count(),
                        );
                            @endphp
                            <td>
                                {{ $finalMarried ? en2mm($finalMarried):'-'}}
                            </td>
                            @php
                              $finalYoungMan = $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',1)->where('gender_id', 1)->count(),
                                    ) +
                                        $second_payscales->sum(
                                            fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',  1)->where('gender_id', 1)->count(),
                        );  
                            @endphp
                            <td>
                                {{$finalYoungMan ? en2mm($finalYoungMan):'-'}}
                            </td>
                            @php
                            $finalSingle = $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',2)->where('gender_id', 2)->count(),
                                    ) +
                                        $second_payscales->sum(
                                            fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id', 2)->where('gender_id', 2)->count(),
                        );
                            @endphp
                            <td>
                                {{ $finalSingle ? en2mm($finalSingle):'-'}}
                            </td>
                            @php
                            $finaltotal = $finalsecondstaff+$totalcount1;
                            @endphp
                            <td>
                                {{ $finaltotal ? en2mm($finaltotal) : '-' }}
                            </td>
                        </tr>
            </tbody>
        </table>
    </div>
</div>

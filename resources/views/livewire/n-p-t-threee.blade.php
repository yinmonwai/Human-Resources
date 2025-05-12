<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>

            <h1 class="font-semibold text-base mb-2 text-center">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
            <h1 class="font-semibold text-base mb-2 text-center">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h1>
            <h2 class="font-semibold text-base mb-2 text-center">နေပြည်တော်ရှိ အရာထမ်း / အမှုထမ်း ဝန်ထမ်းအင်အားစာရင်း
            </h2>

            <div>
                <div>

                </div>
            </div>

            <div class="overflow-x-auto mt-6">
                <table class="min-w-full border border-black">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-black text-center p-2">စဉ်</th>
                            <th class="border border-black text-center p-2">ရာထူး/အဆင့်</th>
                            <th class="border border-black text-center p-2">အိမ်ထောင်သည်</th>

                            <th class="border border-black text-center p-2">လူပျို</th>
                            <th class="border border-black text-center p-2">အပျို</th>
                            <th class="border border-black text-center p-2">စုစုပေါင်း </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($first_payscales as $payscale)
                            <tr>
                                <td class="border border-black p-2 text-center">{{ en2mm(++$count) }}</td>
                                <td class="border border-black p-2 text-start">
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
                                <td class="border border-black p-2 text-center">
                                    {{ $firstMarried ? en2mm($firstMarried):'-'}}
                                </td>
                                @php
                                $firstYoungMan = $payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id', 1)->where('gender_id', 1)->count()
                                @endphp
                                <td class="border border-black p-2 text-center">
                                    {{ $firstYoungMan ? en2mm($firstYoungMan):'-'}}
                                </td>
                                @php
                                   $firstSingle =  $payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id',2)->where('gender_id', 2)->count()
                                @endphp
                                <td class="border border-black p-2 text-center">
                                    {{ $firstSingle ? en2mm($firstSingle):'-'}}
                                </td>
                                @php
                                    $totalfirststaff = 0;

                                @endphp
                                @php
                                $totalfirststaff =$firstMarried+$firstYoungMan+$firstSingle; 
                                @endphp

                                <td class="border border-black p-2 text-center">
                                    {{ $totalfirststaff ? en2mm($totalfirststaff):'-'}}
                                </td>

                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">အရာထမ်းပေါင်း</td>
                            @php
                            $totalMarried = 
                                    $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->where('marital_status_id', 6)->count(),
                        )
                            @endphp
                            <td class="border border-black text-center p-2">
                               {{ $totalMarried ? en2mm($totalMarried):'-'}}
                            </td>
                            @php
                                $totalYoungMan = $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id', 1)->where('gender_id', 1)->count(),
                                    )
                            @endphp
                            <td class="border border-black text-center p-2">
                                {{ $totalYoungMan ? en2mm($totalYoungMan):'-'}}
                            </td>
                            @php
                                $totalSingle = $first_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 26)->whereIn('marital_status_id', [1, 2, 3, 4, 5])->where('gender_id', 2)->count(),
                                    )
                            @endphp
                            <td class="border border-black  p-2 text-center">
                                {{ $totalSingle ? en2mm($totalSingle):'-'}}
                            </td>
                            @php
                            $totalcount1=0;
                            @endphp
                            @php
                            $totalcount1 += $totalfirststaff;
                            @endphp
                            <td class="border border-black p-2 text-center">
                                {{ $totalcount1 ? en2mm($totalcount1):'-' }}

                            </td>

                        </tr>

                        @foreach ($second_payscales as $payscale)
                            <tr>
                                <td class="border border-black p-2 text-center">{{ en2mm(++$count) }}</td>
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
                                <td class="border border-black p-2 text-center">
                                    {{ $secondMarried ? en2mm($secondMarried):'-' }}
                                </td>
                                @php
                                $secondYoungMan = $payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id', 1)->where('gender_id', 1)->count();
                                @endphp
                                <td class="border border-black p-2 text-center">
                                    {{ $secondYoungMan ? en2mm($secondYoungMan):'-'}}
                                </td>
                                @php
                                $secondSingle =$payscale->staff->where('current_division_id', 13)->whereIn('marital_status_id',  2)->where('gender_id', 2)->count();
                                @endphp
                                <td class="border border-black p-2 text-center">
                                    {{ $secondSingle ? en2mm($secondSingle):'-' }}
                                </td>
                                @php
                                   $totalsecondstaff =$secondMarried+$secondYoungMan+$secondSingle;  
                                @endphp

                                <td class="border border-black p-2 text-center">
                                    {{ $totalsecondstaff ? en2mm($totalsecondstaff):'-' }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">အမှုထမ်းပေါင်း</td>
                            @php
                            $totalsecondMarried = $second_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->where('marital_status_id', 6)->count(),
                        );
                            @endphp
                            <td class="border border-black  p-2 text-center">
                                {{ $totalsecondMarried ? en2mm($totalsecondMarried):'-'}}
                            </td>
                            @php
                            $totalsecondYoungMan = $second_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',1)->where('gender_id', 1)->count(),
                        );
                            @endphp
                            <td class="border border-black  p-2 text-center">
                               {{ $totalsecondYoungMan ? en2mm($totalsecondYoungMan):'-'}}
                            </td>
                            @php
                            $totalsecondSingle = $second_payscales->sum(
                                        fn($p) => $p->staff->where('current_division_id', 13)->whereIn('marital_status_id',2)->where('gender_id', 2)->count(),
                        );
                            @endphp
                            <td class="border border-black  p-2 text-center">
                               {{ $totalsecondSingle ? en2mm($totalsecondSingle):'-'}}
                            </td>
                            @php
                           $finalsecondstaff =0;
                           @endphp
                           @php
                           $finalsecondstaff +=$totalsecondstaff;
                           @endphp
                            <td class="border border-black p-2 text-center">
                                {{ $finalsecondstaff ? en2mm($finalsecondstaff):'-' }}

                            </td>
                        </tr>
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">စုစုပေါင်း</td>
                            @php
                            $finalMarried = $first_payscales->sum($payscale->staff->where('current_division_id', 26)->where('marital_status_id', 6)->count()) +
                                        $second_payscales->sum(
                                            $payscale->staff->where('current_division_id', 26)->where('marital_status_id', 6)->count(),
                        );
                            @endphp
                            <td class="border border-black text-center p-2">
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
                            <td class="border border-black text-center p-2">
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
                            <td class="border border-black text-center p-2">
                                {{ $finalSingle ? en2mm($finalSingle):'-'}}
                            </td>
                            @php
                            $finaltotal = $finalsecondstaff+$totalcount1;
                            @endphp
                            <td class="border border-black text-center p-2">
                                {{ $finaltotal ? en2mm($finaltotal) : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

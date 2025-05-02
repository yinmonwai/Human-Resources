<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <input type="month" wire:model.live='filterRange'>
            <div class="w-full mb-4">
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>ဌာနအလို က် 
                    နေပြည်တော်သို့ပြောင်းရွေ့ရောက်ရှိအင်အားစာရင်း</h1>
                    <h3 class="font-semibold text-base mb-2 text-center">{{ mmDateFormat($year, $month) }} </h3>
              
                <div class="w-full rounded-lg">                  
                    <table class="md:w-full">
                        <thead>
                            <tr>
                                <th rowspan="3" class="border border-black text-center p-2">စဉ်</th>
                                <th rowspan="3" class="border border-black text-center p-2">ဌာန</th>
                                <th colspan="8" class="border border-black text-center p-2">အိမ်ထောင်သည်</th>
                                <th colspan="2" class="border border-black text-center p-2">အရာရှိ</th>
                                <th rowspan="3" class="border border-black text-center p-2">
                                    အမှုထမ်း<br>အိမ်ထောင်<br>သည်များ</th>
                                <th colspan="2" class="border border-black text-center p-2">အမှုထမ်း</th>
                                <th rowspan="3" class="border border-black text-center p-2">စုစုပေါင်း</th>
                            </tr>
                            <tr>
                                <th rowspan="2" class="border border-black text-center p-2">ဝန်ကြီး</th>
                                <th rowspan="2" class="border border-black text-center p-2">ဒု-ဝန်ကြီး</th>
                                <th rowspan="2" class="border border-black text-center p-2">ညွှန်ချုပ်</th>
                                <th rowspan="2" class="border border-black text-center p-2">ဒု-ညွှန်ချုပ်</th>
                                <th rowspan="2" class="border border-black text-center p-2">ညွှန်မှူး</th>
                                <th rowspan="2" class="border border-black text-center p-2">ဒု-ညွှန်မှူး</th>
                                <th rowspan="2" class="border border-black text-center p-2">လ/ထ ညွှန်မှူး</th>
                                <th rowspan="2" class="border border-black text-center p-2">ဦးစီးအရာရှိ</th>
                                <th colspan="2" class="border border-black text-center p-2">ပျို</th>
                                <th colspan="2" class="border border-black text-center p-2">ပျို</th>
                            </tr>
                            <tr>
                                <th class="border border-black text-center p-2">ကျား</th>
                                <th class="border border-black text-center p-2">မ</th>
                                <th class="border border-black text-center p-2">ကျား</th>
                                <th class="border border-black text-center p-2">မ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-black text-center p-2">၁</td>
                                <td class="border border-black text-center p-2">ရင်းနှီးမြှပ်နှံမှုနှင့်<br>ကုမ္ပဏီများညွှန်ကြားမှု<br>ဦးစီးဌာန</td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2">-</td>
                                <td class="border border-black text-center p-2">-</td>
                                @php
                                $firstcount3 =($first_ranks->where('id', 3)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()
                                @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $firstcount3 ? en2mm($firstcount3) : '-'}}
                                </td>
                                @php
                                $firstcount4=($first_ranks->where('id', 4)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()
                                @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $firstcount4 ? en2mm($firstcount4) : '-'}}
                                </td>
                                @php
                                $firstcount5=($first_ranks->where('id', 5)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $firstcount5 ? en2mm($firstcount5):'-'}}</td>
                                @php
                                $firstcount6=($first_ranks->where('id', 6)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $firstcount6 ? en2mm($firstcount6):'-'}}</td>
                                @php
                                $totalfirstcount1=$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())
                                @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totalfirstcount1 ? en2mm($totalfirstcount1) :'-'}}
                                </td>
                                @php
                                $totalfirstcount2 =$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 2)->count())
                                @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totalfirstcount2 ? en2mm($totalfirstcount2) : '-'}}
                                </td>
                                @php
                                $secondstaffcount1=$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',6)->where('current_division_id',13)->count())
                                @endphp
                                <td class="border border-black text-center p-2">{{ $secondstaffcount1 ? en2mm($secondstaffcount1):'-'}}</td>
                                @php
                                $secondstaffcount2 =$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())
                                @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $secondstaffcount2 ? en2mm($secondstaffcount2) : '-'}}
                                </td>
                                @php
                                $secondstaffcount3 =$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',2)->where('current_division_id',13)->where('gender_id', 2)->count())
                                @endphp
                                <td class="border border-black text-center p-2">
                                  {{ $secondstaffcount3 ? en2mm($secondstaffcount3) : '-'}}
                                </td>
                                @php
                                $totalstaffcount=($first_ranks->where('id', 3)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()+($first_ranks->where('id', 4)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()+($first_ranks->where('id', 5)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()+($first_ranks->where('id', 6)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()+$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())+$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 2)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',6)->where('current_division_id',13)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',2)->where('current_division_id',13)->where('gender_id', 2)->count())
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalstaffcount ? en2mm($totalstaffcount) : '-'}}</td>
                            </tr>
                            {{-- <tr>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2">-</td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2">-</td>
                                <td class="border border-black text-center p-2">-</td>
                                <td class="border border-black text-center p-2">{{ en2mm(($first_ranks->where('id', 3)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()) }}</td>
                                <td class="border border-black text-center p-2">{{ en2mm(($first_ranks->where('id', 4)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()) }}</td>
                                <td class="border border-black text-center p-2">{{ en2mm(($first_ranks->where('id', 5)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()) }}</td>
                                <td class="border border-black text-center p-2">{{ en2mm(($first_ranks->where('id', 6)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()) }}</td>
                                <td class="border border-black text-center p-2">
                                    {{ en2mm($first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())) }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ en2mm($first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',2)->where('current_division_id',13)->where('gender_id', 2)->count())) }}
                                </td>
                                <td class="border border-black text-center p-2">{{ en2mm($second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',6)->where('current_division_id',13)->count())) }}</td>
                                <td class="border border-black text-center p-2">
                                    {{ en2mm($second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())) }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ en2mm($second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 2)->count())) }}
                                </td>
                                @php
                                $totalstaffcount=($first_ranks->where('id', 3)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()+($first_ranks->where('id', 4)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()+($first_ranks->where('id', 5)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()+($first_ranks->where('id', 6)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()+$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())+$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 2)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',6)->where('current_division_id',13)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',2)->where('current_division_id',13)->where('gender_id', 2)->count())
                                @endphp
                                <td class="border border-black text-center p-2"> {{ $totalstaffcount ? en2mm($totalstaffcount):'-'}}</td>
                            </tr>
                          --}}
                          <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">-</td>
                            <td class="border border-black text-center p-2">-</td>
                            @php
                            $firstcount3 =($first_ranks->where('id', 3)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()
                            @endphp
                            <td class="border border-black text-center p-2">
                               {{ $firstcount3 ? en2mm($firstcount3) : '-'}}
                            </td>
                            @php
                            $firstcount4=($first_ranks->where('id', 4)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()
                            @endphp
                            <td class="border border-black text-center p-2">
                                {{ $firstcount4 ? en2mm($firstcount4) : '-'}}
                            </td>
                            @php
                            $firstcount5=($first_ranks->where('id', 5)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()
                            @endphp
                            <td class="border border-black text-center p-2">{{ $firstcount5 ? en2mm($firstcount5):'-'}}</td>
                            @php
                            $firstcount6=($first_ranks->where('id', 6)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()
                            @endphp
                            <td class="border border-black text-center p-2">{{ $firstcount6 ? en2mm($firstcount6):'-'}}</td>
                            @php
                            $totalfirstcount1=$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())
                            @endphp
                            <td class="border border-black text-center p-2">
                                {{ $totalfirstcount1 ? en2mm($totalfirstcount1) :'-'}}
                            </td>
                            @php
                            $totalfirstcount2 =$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 2)->count())
                            @endphp
                            <td class="border border-black text-center p-2">
                                {{ $totalfirstcount2 ? en2mm($totalfirstcount2) : '-'}}
                            </td>
                            @php
                            $secondstaffcount1=$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',6)->where('current_division_id',13)->count())
                            @endphp
                            <td class="border border-black text-center p-2">{{ $secondstaffcount1 ? en2mm($secondstaffcount1):'-'}}</td>
                            @php
                            $secondstaffcount2 =$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())
                            @endphp
                            <td class="border border-black text-center p-2">
                                {{ $secondstaffcount2 ? en2mm($secondstaffcount2) : '-'}}
                            </td>
                            @php
                            $secondstaffcount3 =$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',2)->where('current_division_id',13)->where('gender_id', 2)->count())
                            @endphp
                            <td class="border border-black text-center p-2">
                              {{ $secondstaffcount3 ? en2mm($secondstaffcount3) : '-'}}
                            </td>
                            @php
                            $totalstaffcount=($first_ranks->where('id', 3)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()+($first_ranks->where('id', 4)->first())->staffs->where('marital_status_id', 6)->where('current_division_id', 13)->count()+($first_ranks->where('id', 5)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()+($first_ranks->where('id', 6)->first())->staffs->where('marital_status_id',6)->where('current_division_id',13)->count()+$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())+$first_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 2)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',6)->where('current_division_id',13)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',1)->where('current_division_id',13)->where('gender_id', 1)->count())+$second_ranks->sum(fn($rank) => $rank->staffs->where('marital_status_id',2)->where('current_division_id',13)->where('gender_id', 2)->count())
                            @endphp
                            <td class="border border-black text-center p-2">{{ $totalstaffcount ? en2mm($totalstaffcount) : '-'}}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

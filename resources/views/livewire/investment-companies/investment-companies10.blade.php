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
                    ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန<br>
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                </h1>
                    <h3 class="font-semibold text-base mb-2 text-center">{{ mmDateFormat($year, $month) }} </h3>

            <table>
                <thead>
                    <tr>
                        <th rowspan="2" class="border border-black p-2">စဉ်</th>
                        <th rowspan="2" class="border border-black p-2">ဦးစီးဌာန</th>
                        <th colspan="3" class="border border-black p-2">အမြဲတမ်းအတွင်းဝန်/<br>ညွှန်ကြားရေးမှူးချုပ်</th>
                        <th colspan="3" class="border border-black p-2">
                            ဒုတိယအမြဲတမ်းအတွင်းဝန်/<br>ဒုတိယညွှန်ကြားရေးမှူးချုပ်</th>
                        <th colspan="3" class="border border-black p-2">လက်ထောက်အတွင်းဝန်/<br>ညွှန်ကြားရေးမှူး</th>
                        <th colspan="3" class="border border-black p-2">ဒုတိယညွှန်ကြားရေးမှူး</th>
                        <th colspan="3" class="border border-black p-2">လက်ထောက်<br>ညွှန်ကြားရေးမှူး</th>
                        <th colspan="3" class="border border-black p-2">ဦးစီးအရာရှိ</th>
                        <th colspan="3" class="border border-black p-2">အရာရှိပေါင်း</th>
                        <th colspan="3" class="border border-black p-2">အမှုထမ်းပေါင်း</th>
                        <th colspan="3" class="border border-black p-2">စုစုပေါင်း</th>
                    </tr>
                    <tr>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                        <th class="border border-black p-1">ခွင့်ပြု</th>
                        <th class="border border-black p-1">ခန့်အပ်</th>
                        <th class="border border-black p-1">ပို/လို</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-black p-2 text-right">၁</td>
                        <td class="border border-black p-2 text-center">ရင်းနှီးမြှုပ်နှံမှုနှင့်<br>ကုမ္ပဏီများ<br>ညွှန်ကြားမှုဦးစီးဌာန</td>
                        @php
                        $firstAllowQty=$first_ranks->where('id', 1)->first()->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$firstAllowQty ? en2mm($firstAllowQty):'-' }}</td>
                        @php
                        $totalStaff=$first_ranks->where('id', 1)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',1)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $firststaffcount1= $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firststaffcount1 ? en2mm($firststaffcount1):'-' }}</td>
                        @php
                        $firstpolo=$firststaffcount1-$first_ranks->where('id', 1)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstpolo ? en2mm($firstpolo) :'-' }}</td>
                        @php
                        $secondAllowQty=($first_ranks->where('id', 2)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondAllowQty ? en2mm($secondAllowQty):'-' }}</td>
                        {{-- @php
                        $secondstaffcount=($first_ranks->where('id', 2)->first())->staffs->count()
                        @endphp --}}
                        @php
                        $totalStaff=$first_ranks->where('id', 2)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',2)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $secondstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondstaffcount ? en2mm($secondstaffcount):'-' }}</td>
                        @php
                        $secondpolo =$secondstaffcount-$first_ranks->where('id', 2)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondpolo ? en2mm($secondpolo) :'-' }}</td>
                        @php
                        $thirdAllowQty=($first_ranks->where('id', 3)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdAllowQty ? en2mm($thirdAllowQty) :'-'}}</td>
                        {{-- @php
                        $thirdstaffcount =($first_ranks->where('id', 3)->first())->staffs->count()
                        @endphp --}}
                         @php
                        $totalStaff=$first_ranks->where('id', 3)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',3)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $thirdstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdstaffcount ? en2mm($thirdstaffcount) :'-' }}</td>
                        @php
                        $thirdpolo =$thirdstaffcount - $first_ranks->where('id', 3)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdpolo ? en2mm($thirdpolo):'-' }}</td>
                        @php
                        $fourthAllowQty = ($first_ranks->where('id', 4)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$fourthAllowQty ? en2mm($fourthAllowQty) : '-' }}</td>
                        {{-- @php
                        $fourthstaffcount = ($first_ranks->where('id', 4)->first())->staffs->count()
                        @endphp --}}
                         @php
                        $totalStaff=$first_ranks->where('id', 4)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',4)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fourthstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fourthstaffcount ? en2mm($fourthstaffcount) :'-' }}</td>
                        @php
                        $fourthpolo =$fourthstaffcount - $first_ranks->where('id', 4)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fourthpolo ? en2mm($fourthpolo) :'-' }}</td>
                        @php
                        $fiveAllowQty =($first_ranks->where('id', 5)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fiveAllowQty ? en2mm($fiveAllowQty) :'-' }}</td>
                        {{-- @php
                        $fivestaffcount = ($first_ranks->where('id', 5)->first())->staffs->count()
                        @endphp --}}
                         @php
                        $totalStaff=$first_ranks->where('id', 5)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',5)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fivestaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fivestaffcount ? en2mm($fivestaffcount) :'-' }}</td>
                        @php
                        $fivepolo =$fivestaffcount - $first_ranks->where('id', 5)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fivepolo ? en2mm($fivepolo) :'-' }}</td>
                        @php
                        $sixAllowQty = ($first_ranks->where('id', 6)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $sixAllowQty ? en2mm($sixAllowQty):'-' }}</td>
                        {{-- @php
                        $sixstaffcount = ($first_ranks->where('id', 6)->first())->staffs->count()
                        @endphp --}}
                          @php
                        $totalStaff=$first_ranks->where('id', 6)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',6)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $sixstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $sixstaffcount ? en2mm($sixstaffcount):'-' }}</td>
                        @php
                        $sixpolo =$sixstaffcount - $first_ranks->where('id', 6)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $sixpolo ? en2mm($sixpolo) :'-' }}</td>
                        @php
                        $firstfinalAllowQty = $first_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstfinalAllowQty ? en2mm($firstfinalAllowQty) :'-' }}</td>
                        @php
                        $firstfinalcount=$first_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $first_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $firstcount =  $firstfinalcount- $withRetireType
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstcount ? en2mm($firstcount) :'-' }}</td>
                        @php
                        $firstfinalpolo = $firstcount - $first_ranks->sum('allowed_qty'); 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstfinalpolo ? en2mm($firstfinalpolo) :'-' }}</td>
                        @php
                        $secondfinalAllowQty = $second_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondfinalAllowQty ? en2mm($secondfinalAllowQty) :'-' }}</td>
                        {{-- @php
                        $secondfinalcount = $second_ranks->sum('staffs_count')
                        @endphp --}}
                          @php
                        $secondfinalcount=$second_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $second_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $secondcount =  $secondfinalcount- $withRetireType
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondcount ? en2mm($secondcount) :'-'}}</td>
                        @php
                        $secondfinalpolo =$secondcount- $second_ranks->sum('allowed_qty');
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondfinalpolo ? en2mm($secondfinalpolo) :'-' }}</td>
                        @php
                        $finalAllowQty = $all_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $finalAllowQty ? en2mm($finalAllowQty) :'-' }}</td>
                        @php
                         $finalstaffcount = $all_ranks->sum('staffs_count');
                        $withRetireType = $all_ranks->flatMap(function ($rank) {
                        return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                        $totalstaffcount = $finalstaffcount - $withRetireType;
                          @endphp

                        <td class="border border-black p-2 text-right">
                            {{ $totalstaffcount ? en2mm($totalstaffcount) : '-' }}
                        </td>

                        @php
                        $finalpolo =$totalstaffcount- $all_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $finalpolo ? en2mm($finalpolo):'-'}}</td>
                    </tr>

                     <tr>
                        <td class="border border-black p-2 text-right"></td>
                        <td class="border border-black p-2 text-center">စုစုပေါင်း</td>
                        @php
                        $firstAllowQty=$first_ranks->where('id', 1)->first()->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$firstAllowQty ? en2mm($firstAllowQty):'-' }}</td>
                        @php
                        $totalStaff=$first_ranks->where('id', 1)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',1)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $firststaffcount1= $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firststaffcount1 ? en2mm($firststaffcount1):'-' }}</td>
                        @php
                        $firstpolo=$firststaffcount1-$first_ranks->where('id', 1)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstpolo ? en2mm($firstpolo) :'-' }}</td>
                        @php
                        $secondAllowQty=($first_ranks->where('id', 2)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondAllowQty ? en2mm($secondAllowQty):'-' }}</td>
                        @php
                        $totalStaff=$first_ranks->where('id', 2)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',2)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $secondstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondstaffcount ? en2mm($secondstaffcount):'-' }}</td>
                        @php
                        $secondpolo =$secondstaffcount-$first_ranks->where('id', 2)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondpolo ? en2mm($secondpolo) :'-' }}</td>
                        @php
                        $thirdAllowQty=($first_ranks->where('id', 3)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdAllowQty ? en2mm($thirdAllowQty) :'-'}}</td>
                         @php
                        $totalStaff=$first_ranks->where('id', 3)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',3)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $thirdstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdstaffcount ? en2mm($thirdstaffcount) :'-' }}</td>
                        @php
                        $thirdpolo =$thirdstaffcount - $first_ranks->where('id', 3)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $thirdpolo ? en2mm($thirdpolo):'-' }}</td>
                        @php
                        $fourthAllowQty = ($first_ranks->where('id', 4)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{$fourthAllowQty ? en2mm($fourthAllowQty) : '-' }}</td>
                         @php
                        $totalStaff=$first_ranks->where('id', 4)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',4)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fourthstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fourthstaffcount ? en2mm($fourthstaffcount) :'-' }}</td>
                        @php
                        $fourthpolo =$fourthstaffcount - $first_ranks->where('id', 4)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fourthpolo ? en2mm($fourthpolo) :'-' }}</td>
                        @php
                        $fiveAllowQty =($first_ranks->where('id', 5)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fiveAllowQty ? en2mm($fiveAllowQty) :'-' }}</td>
                         @php
                        $totalStaff=$first_ranks->where('id', 5)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',5)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fivestaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fivestaffcount ? en2mm($fivestaffcount) :'-' }}</td>
                        @php
                        $fivepolo =$fivestaffcount - $first_ranks->where('id', 5)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $fivepolo ? en2mm($fivepolo) :'-' }}</td>
                        @php
                        $sixAllowQty = ($first_ranks->where('id', 6)->first())->allowed_qty
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $sixAllowQty ? en2mm($sixAllowQty):'-' }}</td>
                        {{-- @php
                        $sixstaffcount = ($first_ranks->where('id', 6)->first())->staffs->count()
                        @endphp --}}
                          @php
                        $totalStaff=$first_ranks->where('id', 6)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',6)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $sixstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $sixstaffcount ? en2mm($sixstaffcount):'-' }}</td>
                        @php
                        $sixpolo =$sixstaffcount - $first_ranks->where('id', 6)->first()->allowed_qty 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $sixpolo ? en2mm($sixpolo) :'-' }}</td>
                        @php
                        $firstfinalAllowQty = $first_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstfinalAllowQty ? en2mm($firstfinalAllowQty) :'-' }}</td>
                        @php
                        $firstfinalcount=$first_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $first_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $firstcount =  $firstfinalcount- $withRetireType
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstcount ? en2mm($firstcount) :'-' }}</td>
                        @php
                        $firstfinalpolo = $firstcount - $first_ranks->sum('allowed_qty'); 
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $firstfinalpolo ? en2mm($firstfinalpolo) :'-' }}</td>
                        @php
                        $secondfinalAllowQty = $second_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondfinalAllowQty ? en2mm($secondfinalAllowQty) :'-' }}</td>
                        {{-- @php
                        $secondfinalcount = $second_ranks->sum('staffs_count')
                        @endphp --}}
                          @php
                        $secondfinalcount=$second_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $second_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $secondcount =  $secondfinalcount- $withRetireType
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondcount ? en2mm($secondcount) :'-'}}</td>
                        @php
                        $secondfinalpolo =$secondcount- $second_ranks->sum('allowed_qty');
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $secondfinalpolo ? en2mm($secondfinalpolo) :'-' }}</td>
                        @php
                        $finalAllowQty = $all_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $finalAllowQty ? en2mm($finalAllowQty) :'-' }}</td>
                        @php
                         $finalstaffcount = $all_ranks->sum('staffs_count');
                        $withRetireType = $all_ranks->flatMap(function ($rank) {
                        return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                        $totalstaffcount = $finalstaffcount - $withRetireType;
                          @endphp

                        <td class="border border-black p-2 text-right">
                            {{ $totalstaffcount ? en2mm($totalstaffcount) : '-' }}
                        </td>

                        @php
                        $finalpolo =$totalstaffcount- $all_ranks->sum('allowed_qty')
                        @endphp
                        <td class="border border-black p-2 text-right">{{ $finalpolo ? en2mm($finalpolo):'-'}}</td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

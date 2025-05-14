
    <style type="text/css">
        page{
            background: white;
        }

        page[size="A4"] {
            width: 210mm;
            height: 297mm;
        }

        @media print {
            body, page {
                margin: 0;
                box-shadow: 0;
            }
        }

        body {
           font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th[rowspan="2"] {
            vertical-align: middle;
        }
        th[colspan="3"] {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        thead th {
            padding: 12px;
        }
        tbody td {
            padding: 10px;
        }
    </style>
</head>
<body>

    <div class="container">
            
        <div class="table-container">

            <table class="">
                <tr>
                    <th colspan="26" style="font-weight:bold;">
                        ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                    </th> 
                </tr>
                <tr>
                    <th colspan="26" style="font-weight:bold;">
                        ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                    </th>
                </tr>
                <tr>
                    <th colspan="26" style="font-weight:bold;">
                        {{mmDateFormat($year,$month)}}
                    </th>
                </tr>
            </table>
    
        <table>
            <thead>
                <tr>
                    <th rowspan="3" style="font-weight:bold;">စဥ်</th>
                    <th rowspan="3" style="font-weight:bold;">ဦစီးဌာန</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">အမြဲတမ်းအတွင်းဝန်/<br>ညွှန်ကြားရေးမှူးချုပ်</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">ဒုတိယအမြဲတမ်းအတွင်းဝန်/<br>ဒုတိယညွှန်ကြားရေးမှူးချုပ်</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">လက်ထောက်အတွင်းဝန်/<br>ညွှန်ကြားရေးမှူး</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">ဒုတိယညွှန်ကြားရေးမှူး</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">လက်ထောက်<br>ညွှန်ကြားရေးမှူး</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">ဦးစီးအရာရှိ</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">အရာရှိပေါင်း</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">အမှုထမ်းပေါင်း</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">စုစုပေါင်း</th>
                </tr>
            </thead>
            <tbody>
                <tr></tr>
                <tr>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                    <th style="font-weight:bold;">ခွင့်ပြု</th>
                    <th style="font-weight:bold;">ခန့်အပ်</th>
                    <th style="font-weight:bold;">ပို/လို</th>
                </tr>
                <tr>
                        <td>၁</td>
                        <td>ရင်းနှီးမြှုပ်နှံမှုနှင့်<br>ကုမ္ပဏီများ<br>ညွှန်ကြားမှုဦးစီးဌာန</td>
                        @php
                        $firstAllowQty=$first_ranks->where('id', 1)->first()->allowed_qty
                        @endphp
                        <td>{{$firstAllowQty ? en2mm($firstAllowQty):'-' }}</td>
                        @php
                        $totalStaff=$first_ranks->where('id', 1)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',1)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $firststaffcount1= $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $firststaffcount1 ? en2mm($firststaffcount1):'-' }}</td>
                        @php
                        $firstpolo=$firststaffcount1-$first_ranks->where('id', 1)->first()->allowed_qty 
                        @endphp
                        <td>{{ $firstpolo ? en2mm($firstpolo) :'-' }}</td>
                        @php
                        $secondAllowQty=($first_ranks->where('id', 2)->first())->allowed_qty
                        @endphp
                        <td>{{ $secondAllowQty ? en2mm($secondAllowQty):'-' }}</td>
                        {{-- @php
                        $secondstaffcount=($first_ranks->where('id', 2)->first())->staffs->count()
                        @endphp --}}
                        @php
                        $totalStaff=$first_ranks->where('id', 2)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',2)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $secondstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $secondstaffcount ? en2mm($secondstaffcount):'-' }}</td>
                        @php
                        $secondpolo =$secondstaffcount-$first_ranks->where('id', 2)->first()->allowed_qty 
                        @endphp
                        <td>{{ $secondpolo ? en2mm($secondpolo) :'-' }}</td>
                        @php
                        $thirdAllowQty=($first_ranks->where('id', 3)->first())->allowed_qty
                        @endphp
                        <td>{{ $thirdAllowQty ? en2mm($thirdAllowQty) :'-'}}</td>
                        {{-- @php
                        $thirdstaffcount =($first_ranks->where('id', 3)->first())->staffs->count()
                        @endphp --}}
                         @php
                        $totalStaff=$first_ranks->where('id', 3)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',3)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $thirdstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $thirdstaffcount ? en2mm($thirdstaffcount) :'-' }}</td>
                        @php
                        $thirdpolo =$thirdstaffcount - $first_ranks->where('id', 3)->first()->allowed_qty 
                        @endphp
                        <td>{{ $thirdpolo ? en2mm($thirdpolo):'-' }}</td>
                        @php
                        $fourthAllowQty = ($first_ranks->where('id', 4)->first())->allowed_qty
                        @endphp
                        <td>{{$fourthAllowQty ? en2mm($fourthAllowQty) : '-' }}</td>
                        {{-- @php
                        $fourthstaffcount = ($first_ranks->where('id', 4)->first())->staffs->count()
                        @endphp --}}
                         @php
                        $totalStaff=$first_ranks->where('id', 4)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',4)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fourthstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $fourthstaffcount ? en2mm($fourthstaffcount) :'-' }}</td>
                        @php
                        $fourthpolo =$fourthstaffcount - $first_ranks->where('id', 4)->first()->allowed_qty 
                        @endphp
                        <td>{{ $fourthpolo ? en2mm($fourthpolo) :'-' }}</td>
                        @php
                        $fiveAllowQty =($first_ranks->where('id', 5)->first())->allowed_qty
                        @endphp
                        <td>{{ $fiveAllowQty ? en2mm($fiveAllowQty) :'-' }}</td>
                        {{-- @php
                        $fivestaffcount = ($first_ranks->where('id', 5)->first())->staffs->count()
                        @endphp --}}
                         @php
                        $totalStaff=$first_ranks->where('id', 5)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',5)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fivestaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $fivestaffcount ? en2mm($fivestaffcount) :'-' }}</td>
                        @php
                        $fivepolo =$fivestaffcount - $first_ranks->where('id', 5)->first()->allowed_qty 
                        @endphp
                        <td>{{ $fivepolo ? en2mm($fivepolo) :'-' }}</td>
                        @php
                        $sixAllowQty = ($first_ranks->where('id', 6)->first())->allowed_qty
                        @endphp
                        <td>{{ $sixAllowQty ? en2mm($sixAllowQty):'-' }}</td>
                        {{-- @php
                        $sixstaffcount = ($first_ranks->where('id', 6)->first())->staffs->count()
                        @endphp --}}
                          @php
                        $totalStaff=$first_ranks->where('id', 6)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',6)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $sixstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $sixstaffcount ? en2mm($sixstaffcount):'-' }}</td>
                        @php
                        $sixpolo =$sixstaffcount - $first_ranks->where('id', 6)->first()->allowed_qty 
                        @endphp
                        <td>{{ $sixpolo ? en2mm($sixpolo) :'-' }}</td>
                        @php
                        $firstfinalAllowQty = $first_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $firstfinalAllowQty ? en2mm($firstfinalAllowQty) :'-' }}</td>
                        @php
                        $firstfinalcount=$first_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $first_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $firstcount =  $firstfinalcount- $withRetireType
                        @endphp
                        <td>{{ $firstcount ? en2mm($firstcount) :'-' }}</td>
                        @php
                        $firstfinalpolo = $firstcount - $first_ranks->sum('allowed_qty'); 
                        @endphp
                        <td>{{ $firstfinalpolo ? en2mm($firstfinalpolo) :'-' }}</td>
                        @php
                        $secondfinalAllowQty = $second_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $secondfinalAllowQty ? en2mm($secondfinalAllowQty) :'-' }}</td>
                        {{-- @php
                        $secondfinalcount = $second_ranks->sum('staffs_count')
                        @endphp --}}
                          @php
                        $secondfinalcount=$second_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $second_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $secondcount =  $secondfinalcount- $withRetireType
                        @endphp
                        <td>{{ $secondcount ? en2mm($secondcount) :'-'}}</td>
                        @php
                        $secondfinalpolo =$secondcount- $second_ranks->sum('allowed_qty');
                        @endphp
                        <td>{{ $secondfinalpolo ? en2mm($secondfinalpolo) :'-' }}</td>
                        @php
                        $finalAllowQty = $all_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $finalAllowQty ? en2mm($finalAllowQty) :'-' }}</td>
                        @php
                         $finalstaffcount = $all_ranks->sum('staffs_count');
                        $withRetireType = $all_ranks->flatMap(function ($rank) {
                        return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                        $totalstaffcount = $finalstaffcount - $withRetireType;
                          @endphp

                        <td>
                            {{ $totalstaffcount ? en2mm($totalstaffcount) : '-' }}
                        </td>

                        @php
                        $finalpolo =$totalstaffcount- $all_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $finalpolo ? en2mm($finalpolo):'-'}}</td>
                    </tr>

                     <tr>
                        <td></td>
                        <td>စုစုပေါင်း</td>
                        @php
                        $firstAllowQty=$first_ranks->where('id', 1)->first()->allowed_qty
                        @endphp
                        <td>{{$firstAllowQty ? en2mm($firstAllowQty):'-' }}</td>
                        @php
                        $totalStaff=$first_ranks->where('id', 1)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',1)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $firststaffcount1= $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $firststaffcount1 ? en2mm($firststaffcount1):'-' }}</td>
                        @php
                        $firstpolo=$firststaffcount1-$first_ranks->where('id', 1)->first()->allowed_qty 
                        @endphp
                        <td>{{ $firstpolo ? en2mm($firstpolo) :'-' }}</td>
                        @php
                        $secondAllowQty=($first_ranks->where('id', 2)->first())->allowed_qty
                        @endphp
                        <td>{{ $secondAllowQty ? en2mm($secondAllowQty):'-' }}</td>
                        @php
                        $totalStaff=$first_ranks->where('id', 2)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',2)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $secondstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $secondstaffcount ? en2mm($secondstaffcount):'-' }}</td>
                        @php
                        $secondpolo =$secondstaffcount-$first_ranks->where('id', 2)->first()->allowed_qty 
                        @endphp
                        <td>{{ $secondpolo ? en2mm($secondpolo) :'-' }}</td>
                        @php
                        $thirdAllowQty=($first_ranks->where('id', 3)->first())->allowed_qty
                        @endphp
                        <td>{{ $thirdAllowQty ? en2mm($thirdAllowQty) :'-'}}</td>
                         @php
                        $totalStaff=$first_ranks->where('id', 3)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',3)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $thirdstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $thirdstaffcount ? en2mm($thirdstaffcount) :'-' }}</td>
                        @php
                        $thirdpolo =$thirdstaffcount - $first_ranks->where('id', 3)->first()->allowed_qty 
                        @endphp
                        <td>{{ $thirdpolo ? en2mm($thirdpolo):'-' }}</td>
                        @php
                        $fourthAllowQty = ($first_ranks->where('id', 4)->first())->allowed_qty
                        @endphp
                        <td>{{$fourthAllowQty ? en2mm($fourthAllowQty) : '-' }}</td>
                         @php
                        $totalStaff=$first_ranks->where('id', 4)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',4)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fourthstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $fourthstaffcount ? en2mm($fourthstaffcount) :'-' }}</td>
                        @php
                        $fourthpolo =$fourthstaffcount - $first_ranks->where('id', 4)->first()->allowed_qty 
                        @endphp
                        <td>{{ $fourthpolo ? en2mm($fourthpolo) :'-' }}</td>
                        @php
                        $fiveAllowQty =($first_ranks->where('id', 5)->first())->allowed_qty
                        @endphp
                        <td>{{ $fiveAllowQty ? en2mm($fiveAllowQty) :'-' }}</td>
                         @php
                        $totalStaff=$first_ranks->where('id', 5)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',5)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $fivestaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $fivestaffcount ? en2mm($fivestaffcount) :'-' }}</td>
                        @php
                        $fivepolo =$fivestaffcount - $first_ranks->where('id', 5)->first()->allowed_qty 
                        @endphp
                        <td>{{ $fivepolo ? en2mm($fivepolo) :'-' }}</td>
                        @php
                        $sixAllowQty = ($first_ranks->where('id', 6)->first())->allowed_qty
                        @endphp
                        <td>{{ $sixAllowQty ? en2mm($sixAllowQty):'-' }}</td>
                        {{-- @php
                        $sixstaffcount = ($first_ranks->where('id', 6)->first())->staffs->count()
                        @endphp --}}
                          @php
                        $totalStaff=$first_ranks->where('id', 6)->first()->staffs->count();
                        $withRetireType = $first_ranks->where('id',6)->first()->staffs->whereNotNull('retire_type_id')->count();
                        $sixstaffcount = $totalStaff-$withRetireType;
                        @endphp
                        <td>{{ $sixstaffcount ? en2mm($sixstaffcount):'-' }}</td>
                        @php
                        $sixpolo =$sixstaffcount - $first_ranks->where('id', 6)->first()->allowed_qty 
                        @endphp
                        <td>{{ $sixpolo ? en2mm($sixpolo) :'-' }}</td>
                        @php
                        $firstfinalAllowQty = $first_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $firstfinalAllowQty ? en2mm($firstfinalAllowQty) :'-' }}</td>
                        @php
                        $firstfinalcount=$first_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $first_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $firstcount =  $firstfinalcount- $withRetireType
                        @endphp
                        <td>{{ $firstcount ? en2mm($firstcount) :'-' }}</td>
                        @php
                        $firstfinalpolo = $firstcount - $first_ranks->sum('allowed_qty'); 
                        @endphp
                        <td>{{ $firstfinalpolo ? en2mm($firstfinalpolo) :'-' }}</td>
                        @php
                        $secondfinalAllowQty = $second_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $secondfinalAllowQty ? en2mm($secondfinalAllowQty) :'-' }}</td>
                        {{-- @php
                        $secondfinalcount = $second_ranks->sum('staffs_count')
                        @endphp --}}
                          @php
                        $secondfinalcount=$second_ranks->sum('staffs_count');
                        //  $withRetireType = $first_ranks->staffs->whereNotNull('retire_type_id')->count();
                        $withRetireType = $second_ranks->flatMap(function ($rank) { return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                         $secondcount =  $secondfinalcount- $withRetireType
                        @endphp
                        <td>{{ $secondcount ? en2mm($secondcount) :'-'}}</td>
                        @php
                        $secondfinalpolo =$secondcount- $second_ranks->sum('allowed_qty');
                        @endphp
                        <td>{{ $secondfinalpolo ? en2mm($secondfinalpolo) :'-' }}</td>
                        @php
                        $finalAllowQty = $all_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $finalAllowQty ? en2mm($finalAllowQty) :'-' }}</td>
                        @php
                         $finalstaffcount = $all_ranks->sum('staffs_count');
                        $withRetireType = $all_ranks->flatMap(function ($rank) {
                        return $rank->staffs;})->whereNotNull('retire_type_id')->count();
                        $totalstaffcount = $finalstaffcount - $withRetireType;
                          @endphp

                        <td>
                            {{ $totalstaffcount ? en2mm($totalstaffcount) : '-' }}
                        </td>

                        @php
                        $finalpolo =$totalstaffcount- $all_ranks->sum('allowed_qty')
                        @endphp
                        <td>{{ $finalpolo ? en2mm($finalpolo):'-'}}</td>
                    </tr>
                    
                    
            </tbody>
        </table>

        </div>
    </div>
</body>
</html>


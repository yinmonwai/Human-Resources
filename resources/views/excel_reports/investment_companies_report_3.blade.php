<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <div class="">
        <table class="">
            <tr>
                <th colspan="6" style="font-weight:bold">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                </th>
            </tr>
            <tr>
                <th colspan="6" style="font-weight:bold">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                </th>
            </tr>
            <tr>
                <th colspan="6" style="font-weight:bold;">
                    {{ mmDateFormatYearMonthDay(\Carbon\Carbon::now()->year, \Carbon\Carbon::now()->month, en2mm(\Carbon\Carbon::now()->day)) }}ရက်နေ့ရှိ
                    ဝန်ထမ်းအင်အားစာရင်း
                </th>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th style="font-weight:bold;">စဥ်</th>
                    <th style="font-weight:bold;">ရာထူးအမည်</th>
                    <th style="font-weight:bold;">လစာနှုန်း (ကျပ်)</th>
                    <th style="font-weight:bold;">ခွင့်ပြု <br> အင်အား</th>
                    <th style="font-weight:bold;">ခန့်ပြီး <br> အင်အား</th>
                    <th style="font-weight:bold;">လစ်လပ် <br> အင်အား</th>
                </tr>
            </thead>
            <tbody>
                <tr></tr>
                 @foreach ($first_ranks as $rank)
                            <tr>
                                <td>{{en2mm(++$count)}}</td>
                                <td>{{$rank->name}}</td>
                                <td>{{$rank->payscale?->name}}</td>
                                <td>{{en2mm($rank->allowed_qty)}}</td>
                                 @php
                             // Total staff
                               $totalStaff = $rank->staffs->count();
                              $withRetireType = $rank->staffs->whereNotNull('retire_type_id')->count();
                             $staffcount1 = $totalStaff - $withRetireType;
                                 @endphp
                                <td>{{ $staffcount1 ? en2mm($staffcount1): '-'}}</td>
                                @php
                                $totalcount1=- $rank->allowed_qty + $staffcount1
                                @endphp
                                <td>{{ $totalcount1  ? en2mm($totalcount1) : '-'}}</td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" style="font-weight: bold">{{$first_ranks[0]->staff_type->name}}စုစုပေါင်း</td>
                                @php
                                $firsttotalAllowQty=$first_ranks->sum('allowed_qty')
                                @endphp
                                <td style="font-weight: bold">{{ $firsttotalAllowQty ? en2mm($firsttotalAllowQty) : '-'}}</td>
                              
                                @php
  
                                   $firstrankstaffcount1 = $first_ranks->sum(fn($rank) => $rank->staffs->count());

                                    // Retired staff in all first payscales
                                    $retiredCount = $first_ranks->sum(fn($rank) => $rank->staffs->whereNotNull('retire_type_id')->count());
                                     $firsttotalStaff = $firstrankstaffcount1 - $retiredCount;
                                        @endphp
                                <td style="font-weight: bold">{{ $firsttotalStaff ? en2mm($firsttotalStaff) : '-'}}</td>

                                <td style="font-weight: bold">{{ en2mm( - $firsttotalAllowQty + $firsttotalStaff) }}</td>
                            </tr>
                            @foreach ($second_ranks as $rank)
                                <tr>
                                    <td>{{en2mm(++$count)}}</td>
                                    <td>{{$rank->name}}</td>
                                    <td>{{$rank->payscale?->name}}</td>
                                    <td>{{en2mm($rank->allowed_qty)}}</td>
                                     @php
                             // Total staff
                               $totalStaff = $rank->staffs->count();
                              $withRetireType = $rank->staffs->whereNotNull('retire_type_id')->count();
                             $staffcount2 = $totalStaff - $withRetireType;
                                 @endphp
                                    <td>{{ $staffcount2 ? en2mm($staffcount2) : '-'}}</td>
                                  
                                    @php
                                    $result = -$rank->allowed_qty + $staffcount2;
                                @endphp
                                
                                <td>
                                    {{$result ? en2mm($result) : '-'}}
                                </td>
                                

                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" style="font-weight: bold">{{$second_ranks[0]->staff_type->name}}စုစုပေါင်း</td>
                                <td style="font-weight: bold">{{ en2mm($second_ranks->sum('allowed_qty')) }}</td>

                                 @php
  
                                   $secondrankstaffcount = $second_ranks->sum(fn($rank) => $rank->staffs->count());

                                    // Retired staff in all first payscales
                                    $retiredCount = $second_ranks->sum(fn($rank) => $rank->staffs->whereNotNull('retire_type_id')->count());
                                     $secondtotalStaff = $secondrankstaffcount - $retiredCount;
                                        @endphp
                                <td style="font-weight: bold">{{ $secondtotalStaff ? en2mm($secondtotalStaff):'-'}}</td>
                                <td style="font-weight: bold">{{ en2mm( - $second_ranks->sum('allowed_qty') +$secondtotalStaff  ) }}</td>
                            </tr>

                            <tr>
                                <td colspan="3" style="font-weight: bold">စုစုပေါင်း</td>
                                <td style="font-weight: bold">{{ en2mm($first_ranks->sum('allowed_qty') + $second_ranks->sum('allowed_qty')) }}</td>
                                <td style="font-weight: bold">{{ $secondtotalStaff+$firsttotalStaff ? en2mm($secondtotalStaff+$firsttotalStaff):'-' }}</td>
                                @php
                                $totalstaff=$firsttotalStaff-$firsttotalAllowQty +$secondtotalStaff-$second_ranks->sum('allowed_qty');
                                @endphp

                                <td style="font-weight: bold">{{ $totalstaff ? en2mm($totalstaff) : '-'}}</td>
                            </tr>
            </tbody>
        </table>
    </div>
</body>

</html>

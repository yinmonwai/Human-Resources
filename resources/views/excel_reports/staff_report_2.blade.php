<!DOCTYPE html>
<html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        </head>
        <body>
            <div class="table-container">
                <table>
                    <tr>
                        <th colspan="11" style="font-weight:bold;">
                            ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                        </th>
                    </tr>
                    <tr>
                        <th colspan="11" style="font-weight:bold;">
                            {{formatDMYmm(Carbon\Carbon::now())}} ရက်နေ့၏ ဝန်ထမ်းများစာရင်း
                        </th>
                    </tr>
                </table>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="font-weight:bold;">စဉ်</th>
                            <th style="font-weight:bold;">အမည်</th>
                            <th style="font-weight:bold;">ရာထူး</th>
                            <th style="font-weight:bold;">နိုင်ငံသားစိစစ်ရေး<br>အမှတ်</th>
                            <th style="font-weight:bold;">မွေးသက္ကရာဇ်</th>
                            <th style="font-weight:bold;">အလုပ်စတင်<br>ဝင်ရောက်သည့်<br>ရက်စွဲ</th>
                            <th style="font-weight:bold;">လက်ရှိ<br>အဆင့်ရ<br>ရက်စွဲ</th>
                            <th style="font-weight:bold;">ဌာနခွဲ</th>
                            <th style="font-weight:bold;">ပညာအရည်အချင်း</th>
                            <th style="font-weight:bold;">ပင်စင်ပြည့်<br>သည့်နေ့စွဲ</th>
                            <th style="font-weight:bold;">မှတ်ချက်</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staffs as $staff)
                        <tr>
                            <td>{{ en2mm($loop->index + 1)}}</td>
                            <td>{{$staff->name}}</td>
                            <td>{{$staff->currentRank?->name}}</td>
                            <td>{{$staff->nrc_region_id?->name . $staff->nrc_township_code?->name . $staff->nrc_sign?->name .en2mm( $staff->nrc_code ) }}</td>
                            @php
                                    $dob = \Carbon\Carbon::parse($staff->dob);
                                    $now = \Carbon\Carbon::now();
                                    $years = $dob->diff($now)->y;
                                    $months = ceil($dob->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';
                                @endphp
                            <td>
                                {{formatDMYmm($staff->dob)}}
                                <br>
                                {{ en2mm($age) }}
                            </td>
                            @php
                                    $government_staff_started_date = \Carbon\Carbon::parse($staff->government_staff_started_date,);
                                    $now = \Carbon\Carbon::now();
                                    $years = $government_staff_started_date->diff($now)->y;
                                    $months = ceil($government_staff_started_date->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';
                                @endphp
                            <td>
                                {{formatDMYmm($staff->government_staff_started_date)}}
                                <br>
                                {{ en2mm($age) }}
                            </td>
                            @php
                                    $current_rank_date = \Carbon\Carbon::parse($staff->current_rank_date);
                                    $now = \Carbon\Carbon::now();
                                    $years = $current_rank_date->diff($now)->y;
                                    $months = ceil($current_rank_date->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';

                                @endphp
                            <td>
                                {{-- {{formatDMYmm($staff->postings->sortByDesc('from_date')
                                ->slice(1, 1)
                                ->first()?->from_date)}}
                                <br>
                                {{dateDiffYMDWithoutDays(Carbon\Carbon::parse($staff->postings->sortByDesc('from_date')->first()?->from_date)->format('j-n-Y') , now())}} --}}
                                {{formatDMYmm($staff->current_rank_date)}}
                                <br>
                                {{ en2mm($age) }}

                            </td>
                            <td>{{$staff->current_division?->name}}</td>
                            <td>
                                @foreach ($staff->staff_educations as  $key=>  $edu)
                                    <div class="mb-2">
                                        <span>{{ $edu->education?->name }}</span>
                                        @if($key > 0 ) 
                                        ,
                                        @endif 
                                    </div>
                                @endforeach
                            </td>
                             <td>
                                {{ formatDMYmm(Carbon\Carbon::parse($staff->dob)->addYears($pension)->format('d-m-Y')) }}
                            </td> 
                            
                        </tr>
                      @endforeach
                    </tbody>
                </table>
            </div>
        </body>
</html>

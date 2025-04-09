

<div class="container">
        
    <div class="table-container">

        <table class="">
            <tr>
                <th colspan="23" style="font-weight:bold;">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                </th> 
            </tr>
            <tr>
                <th colspan="23" style="font-weight:bold;">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန၏ ဝန်ထမ်းအင်အားပြုန်းတီးမှုအခြေအနေနှင့် ဝန်ထမ်းအင်အားစာရင်းချုပ်
                </th>
            </tr>
        </table>
        <table class="border-collapse">
            <thead>
                <tr>
                    <th rowspan="3" style="font-weight:bold;">စဉ်</th>
                    <th rowspan="3" style="font-weight:bold;">အကြောင်းအရာ</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">{{ en2mm((int)$day) }}-{{ mmMonth($month) }}-{{ en2mm($year) }}ထိ<br>အင်အား</th>     <th rowspan="2" colspan="2" style="font-weight:bold;">အသစ်ခန့်အပ်</th>
                    <th rowspan="2" colspan="2" style="font-weight:bold;">အခြားဌာနမှ<br>ရောက်ရှိ</th>
                    <th rowspan="2" colspan="2" style="font-weight:bold;">အခြားဌာနသို့<br>ပြောင်းရွေ့ခြင်း</th>
                    <th rowspan="2" colspan="2" style="font-weight:bold;">ပင်စင်ခံစားခြင်း</th>
                    <th rowspan="2" colspan="2" style="font-weight:bold;">နုတ်ထွက်ခြင်း</th>
                    <th rowspan="2" colspan="2" style="font-weight:bold;">ထုတ်ပယ်ခြင်း/<br>ထုတ်ပစ်ခြင်း</th>
                    <th rowspan="2" colspan="2" style="font-weight:bold;">ကွယ်လွန်ခြင်း</th>
                    <th rowspan="2" colspan="3" style="font-weight:bold;">{{en2mm((int)$toDay)}}-{{mmMonth($Tomonth)}}-{{en2mm($Toyear)}}ထိအင်အားစုစုပေါင်း</th>
                    <th rowspan="3" style="font-weight:bold;">မှတ်ချက်</th>
                </tr>
                <tr></tr>
                <tr>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ပေါင်း</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ရာ</th>
                    <th style="font-weight:bold;">မှု</th>
                    <th style="font-weight:bold;">ပေါင်း</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>၁</td>
                    <td>၂</td>
                    <td>၃</td>
                    <td>၄</td>
                    <td>၅(၃+၄)</td>
                    <td>၆</td>
                    <td>၇</td>
                    <td>၈</td>
                    <td>၉</td>
                    <td>၁၀</td>
                    <td>၁၁</td>
                    <td>၁၂</td>
                    <td>၁၃</td>
                    <td>၁၄</td>
                    <td>၁၅</td>
                    <td>၁၆</td>
                    <td>၁၇</td>
                    <td>၁၈</td>
                    <td>၁၉</td>
                    <td>၂၀<br>(၃+၆+၈)-(၁၀+၁၂+၁၄+၁၆+၁၈)</td>
                    <td>၂၁<br>(၄+၇+၉)-(၁၁+၁၃+၁၅+၁၇+၁၉)</td>
                    <td>၂၂<br>(၂၀+၂၁)</td>
                    <td>၂၃</td>
                </tr>
                {{-- <tr>
                    <td rowspan="2">၁</td>
                    <td>လုပ်သက်၁၀နှစ်အထက်</td>
                    <td>{{ en2mm($high_dlimit_staffs) }}</td>
                    <td>{{ en2mm($low_dlimit_staffs) }}</td>
                    <td>{{ en2mm($high_dlimit_staffs + $low_dlimit_staffs) }}</td>
                    <td>{{ en2mm($high_new_staffs) }}</td>
                    <td>{{ en2mm($low_new_staffs) }}</td>
                    <td>{{ en2mm($high_transfer_new_staffs) }}</td>
                    <td>{{ en2mm($low_transfer_new_staffs) }}</td>
                    <td>{{ en2mm($high_leave_staffs) }}</td>
                    <td>{{ en2mm($low_leave_staffs) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($high_q->whereIn('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($high_dlimit2_staffs) }}</td>
                    <td>{{ en2mm($low_dlimit2_staffs) }}</td>
                    <td>{{ en2mm($high_dlimit2_staffs + $low_dlimit2_staffs) }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>လုပ်သက်၁၀နှစ်အောက်</td>
                    <td>{{ en2mm($high_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($low_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($high_dlimit_staffs2 + $low_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($high_new_staffs2) }}</td>
                    <td>{{ en2mm($low_new_staffs2) }}</td>
                    <td>{{ en2mm($high_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($low_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($high_leave_staffs2) }}</td>
                    <td>{{ en2mm($low_leave_staffs2) }}</td>
                    <td>{{ en2mm($high_q2->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($high_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($high_q2->whereIn('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($high_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($high_dlimit2_staffs) }}</td>
                    <td>{{ en2mm($low_dlimit2_staffs) }}</td>
                    <td>{{ en2mm($high_dlimit2_staffs + $low_dlimit2_staffs) }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>စုစုပေါင်း</td>
                    <td>{{ en2mm($high_dlimit_staffs + $high_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($low_dlimit_staffs + $low_dlimit_staffs2) }}</td>
                    <td>{{ en2mm(($high_dlimit_staffs + $low_dlimit_staffs) + ($high_dlimit_staffs2 + $low_dlimit_staffs2)) }}</td>
                    <td>{{ en2mm($high_new_staffs + $high_new_staffs2) }}</td>
                    <td>{{ en2mm($low_new_staffs + $low_new_staffs2) }}</td>
                    <td>{{ en2mm($high_transfer_new_staffs + $high_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($low_transfer_new_staffs + $low_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($high_leave_staffs + $high_leave_staffs2) }}</td>
                    <td>{{ en2mm($low_leave_staffs + $low_leave_staffs2) }}</td>
                    <td>{{ en2mm(($high_q->where('retire_type_id', 5)->count()) + ($high_q2->where('retire_type_id', 5)->count())) }}</td>
                    <td>{{ en2mm(($low_q->where('retire_type_id', 5)->count()) + ($low_q2->where('retire_type_id', 5)->count())) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 2)->count() + $high_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 2)->count() + $low_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($high_q->whereIn('retire_type_id', [3, 4])->count() + $high_q2->whereIn('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', [3, 4])->count() + $low_q2->where('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 1)->count() + $high_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 1)->count() + $low_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($high_dlimit2_staffs + $high_dlimit2_staffs2) }}</td>
                    <td>{{ en2mm($low_dlimit2_staffs + $low_dlimit2_staffs2) }}</td>
                    <td>{{ en2mm(($high_dlimit2_staffs + $low_dlimit2_staffs) + ($high_dlimit2_staffs2 + $low_dlimit2_staffs2)) }}</td>
                    <td></td>
                </tr> --}}

                <tr>
                    <td rowspan="2">၁</td>
                    <td>လုပ်သက်၁၀နှစ်အထက်</td>
                    <td>{{ en2mm($high_dlimit_staffs) }}</td>
                    <td>{{ en2mm($low_dlimit_staffs) }}</td>
                    <td>{{ en2mm($high_dlimit_staffs + $low_dlimit_staffs) }}</td>
                    <td>{{ en2mm($high_new_staffs) }}</td>
                    <td>{{ en2mm($low_new_staffs) }}</td>
                    <td>{{ en2mm($high_transfer_new_staffs) }}</td>
                    <td>{{ en2mm($low_transfer_new_staffs) }}</td>
                    <td>{{ en2mm($high_leave_staffs) }}</td>
                    <td>{{ en2mm($low_leave_staffs) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($high_q->whereIn('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 1)->count()) }}</td>
                    <td>
                    @php
                   $count1 = $high_q->where('retire_type_id', 5)->count();
                   $count2 = $high_q->where('retire_type_id', 2)->count();
                   $count3 = $high_q->whereIn('retire_type_id', [3, 4])->count();
                   $count4 = $high_q->where('retire_type_id', 1)->count();
                   $total1 = $high_dlimit_staffs + $low_dlimit_staffs + $high_new_staffs +$high_transfer_new_staffs - $high_leave_staffs + $count1 + $count2 + $count3 +$count4;
                 @endphp
                {{en2mm($total1) }}
                    </td>
                     <td>
                        @php
                        $count1 = $low_q->where('retire_type_id', 5)->count();
                        $count2 = $low_q->where('retire_type_id', 2)->count();
                        $count3 = $low_q->whereIn('retire_type_id', [3, 4])->count();
                        $count4 = $low_q->where('retire_type_id', 1)->count();
 
                        $total2 = $low_dlimit_staffs2 +$low_new_staffs2 +            $low_transfer_new_staffs - $low_leave_staffs2 + $count1 + $count2 + $count3 +                    $count4;
                      @endphp
                     {{en2mm($total2) }}
                     </td>
                    <td>{{ en2mm($total1+$total2) }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>လုပ်သက်၁၀နှစ်အောက်</td>
                    <td>{{ en2mm($high_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($low_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($high_dlimit_staffs2 + $low_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($high_new_staffs2) }}</td>
                    <td>{{ en2mm($low_new_staffs2) }}</td>
                    <td>{{ en2mm($high_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($low_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($high_leave_staffs2) }}</td>
                    <td>{{ en2mm($low_leave_staffs2) }}</td>
                    <td>{{ en2mm($high_q2->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', 5)->count()) }}</td>
                    <td>{{ en2mm($high_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($high_q2->whereIn('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($high_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($low_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>
                        @php
                   $count1 = $high_q2->where('retire_type_id', 5)->count();
                   $count2 = $high_q2->where('retire_type_id', 2)->count();
                   $count3 = $high_q2->whereIn('retire_type_id', [3, 4])->count();
                   $count4 = $high_q2->where('retire_type_id', 1)->count();
                   $total3 = $high_dlimit_staffs2 + $low_dlimit_staffs2 + $high_new_staffs2 +$high_transfer_new_staffs2 - $high_leave_staffs2 + $count1 + $count2 + $count3 +                    $count4;
                 @endphp
                      
                        {{ en2mm($total3)}}
                    </td>
                    <td>
                        @php
                        $count1 = $low_q2->where('retire_type_id', 5)->count();
                        $count2 = $low_q2->where('retire_type_id', 2)->count();
                        $count3 = $low_q2->whereIn('retire_type_id', [3, 4])->count();
                        $count4 = $low_q2->where('retire_type_id', 1)->count();
                        $total4 = $low_dlimit_staffs2 + $low_dlimit_staffs2 + $low_new_staffs2 +                    $low_transfer_new_staffs2 - $low_leave_staffs2 + $count1 + $count2 + $count3 +$count4;
                      @endphp
                        {{en2mm($total4)}}
                    </td>
                    <td>{{en2mm($total3+$total4)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>စုစုပေါင်း</td>
                    <td>{{ en2mm($high_dlimit_staffs + $high_dlimit_staffs2) }}</td>
                    <td>{{ en2mm($low_dlimit_staffs + $low_dlimit_staffs2) }}</td>
                    <td>{{ en2mm(($high_dlimit_staffs + $low_dlimit_staffs) + ($high_dlimit_staffs2 + $low_dlimit_staffs2)) }}</td>
                    <td>{{ en2mm($high_new_staffs + $high_new_staffs2) }}</td>
                    <td>{{ en2mm($low_new_staffs + $low_new_staffs2) }}</td>
                    <td>{{ en2mm($high_transfer_new_staffs + $high_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($low_transfer_new_staffs + $low_transfer_new_staffs2) }}</td>
                    <td>{{ en2mm($high_leave_staffs + $high_leave_staffs2) }}</td>
                    <td>{{ en2mm($low_leave_staffs + $low_leave_staffs2) }}</td>
                    <td>{{ en2mm(($high_q->where('retire_type_id', 5)->count()) + ($high_q2->where('retire_type_id', 5)->count())) }}</td>
                    <td>{{ en2mm(
                        ($low_q->where('retire_type_id', 5)->count()) + ($low_q2->where('retire_type_id', 5)->count())) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 2)->count() + $high_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 2)->count() + $low_q2->where('retire_type_id', 2)->count()) }}</td>
                    <td>{{ en2mm($high_q->whereIn('retire_type_id', [3, 4])->count() + $high_q2->whereIn('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', [3, 4])->count() + $low_q2->where('retire_type_id', [3, 4])->count()) }}</td>
                    <td>{{ en2mm($high_q->where('retire_type_id', 1)->count() + $high_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{ en2mm($low_q->where('retire_type_id', 1)->count() + $low_q2->where('retire_type_id', 1)->count()) }}</td>
                    <td>{{en2mm($total1+$total3)}}</td>
                    <td>{{ en2mm($total2+$total4) }}</td>
                    <td>{{ en2mm($total1+$total3+$total2+$total4)}}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        
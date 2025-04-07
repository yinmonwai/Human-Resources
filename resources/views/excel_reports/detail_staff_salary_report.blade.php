<table>
    <tr>
        <td colspan="2">တီ၊ အက်ဖ်၊ အမှတ်-17။</td>
        <td colspan="6" style="text-align: center fontweight: bold">(မြန်မာနိုင်ငံ ငွေတိုက်လက်စွဲ ဥပဒေအပိုဒ်-9)</td>
    </tr>
</table>
<table class="border-none mb-4">
    <tr>
        <td></td>
        <td>ဝန်ထမ်းများ၏ လစာငွေတောင်းခံလွှာ</td>
    </tr>
    <tr>
        <td colspan="2" class="font-bold">ဝန်ထမ်းအမည် {{ $name ?? '' }}</td>
    </tr>
    <tr>
        <td colspan="2">
            မြို့နယ် {{ $department ?? '' }}
        </td>
        <td></td>
        <td colspan="5">ကိုယ်ပိုင်အမှတ်…….…..……...……..
        </td>
    </tr>
    <tr></tr>
    <tr>
        <td class="font-bold" colspan="3" rowspan="3">ငွေစာရင်း‌ခေါင်းစဉ်</td>
        <td class="font-bold" colspan="4">ငွေပေးလွှာအမှတ်................</td>
    </tr>
    <tr>
        <td class="font-bold" colspan="4">ချက်လက်မှတ်အမှတ်................</td>
    </tr>
    <tr>
        <td class="font-bold" colspan="4">နေ့စွဲ၊ {{ $date }} ................</td>
    </tr>
    <tr>
        <td colspan="4">နေ့စွဲ၊ {{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လအတွက်
            တောင်းခံအပ်ပါသည် (ကာလကိုဖော်ပြရန်)</td>
        <td>လစာနှုန်း</td>
        <td></td>
        <td colspan="2">ငွေပေါင်း</td>
    </tr>

    <tr>
        <td colspan="2">{{$rank ?? ""}} အဖြစ် ကျွန်ုပ်၏လစာ</td>
        <td>....</td>
        <td></td>
        <td>ကျပ်</td>
        <td>ပြား</td>
        <td>ကျပ်</td>
        <td>ပြား</td>
    </tr>
    <tr>
        <td class="font-bold" rowspan="3">လစာအဖြစ် သတ်မှတ်ထားသော အခြားလစဥ် <br>
            ဝင်ငွေများ (သီးခြားဖော်ပြရန်)</td>
        <td>(က)</td>
        <td>လစာ</td>
        <td> ......</td>
        <td>{{$salary ?? ""}}</td>
        <td>-</td>
        <td>{{$salary ?? ""}}</td>
        <td>-</td>
    </tr>
    <tr>
        <td>(ခ) </td>
        <td> ........</td>
        <td> ........</td>
    </tr>
    <tr>
        <td>(ဂ)</td>
        <td> ........</td>
        <td> ......</td>
    </tr>
    <tr>
        <td>အပိုထောက်ပံ့ငွေ</td>
    </tr>
    <tr>
        <td rowspan="7">ယခင်လမှ ဝင်ငွေခွန် အားလစာ စရိတ်တွင်<br>
            ပြန်ပေါင်းထည့် ထားပါသည်</td>
        <td></td>
        <td>.....</td>
        <td>.....</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td>.....</td>
    </tr>

    <tr>
        <td></td>
        <td>.....</td>
        <td>.....</td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr>
        <td></td>
        <td></td>
        <td colspan="2">စုစုပေါင်းတောင်းခံလွှာ</td>
        <td></td>
        <td>{{ $salary ?? '' }}</td>
    </tr>
    
    <tr>
        <td colspan="5">နှုတ်-ကျောဘက်တွင် အသေးစိတ် ဖော်ပြထားသောရံပုံငွေ
            နှင့်အခြားဖြတ်တောက်မှုများ၏စုစုပေါင်း</td>
        <td></td>
        @if (get2monthDeduction($month, $year) > 0)
                                <td >{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                                <td ></td>
                            @else
                                <td ></td>
                                <td ></td>
                            @endif
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2">အသားတင်တောင်းခံငွေ</td>
        <td></td>
        <td>{{ en2mmKyat($actualSalary) }}</td>
        <td>{{ en2mmk($actualSalary) }}</td>
    </tr>
    <tr>
        <td>
            ကျပ်(စာဖြင့်) {{ toMMText($actualSalary) }}တိတိ<br>
        </td>
    </tr>
    <tr>
        <td> နေ့စွဲ၊{{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လ</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="4">ထိုးမြဲလက်မှတ်နှင့်ရာထူး</td>
    </tr>
    <tr>
        <td class="font-bold" colspan="5">ငွေပေါင်းကျပ်(စာဖြင့်){{ toMMText($actualSalary) }}တိတိကို
            လက်ခံရရှိပါကြောင်း</td>
            <td></td>
        <td class="font-bold" rowspan="3"></td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr>
        <td>နေ့စွဲ၊{{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လ</td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="4">ငွေတောင်းခံသူလက်မှတ်</td>
    </tr>
    <tr>
        <td class="font-bold" colspan="8" rowspan="2">
            ချက်လက်မှတ်ကို...............ဘဏ်ရှိစာရင်းအမှတ်...........သို့ပို့ပေးပါရန်
            <br>‌ေမတ္တာရပ်ခံအပ်ပါသည်
        </td>
    </tr>
    <tr></tr>
    <tr>
        <td>နေ့စွဲ၊ {{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လ</td>
        <td></td>
        <td></td>
        <td></td>
        <td class="font-bold" colspan="4">ငွေတောင်းခံသူလက်မှတ်</td>
    </tr>
    <tr>
        <td class="font-bold" colspan="2" rowspan="3">ကျပ်({{ en2mm($actualSalary) }})ကျပ်
            {{ toMMText($actualSalary) }}တိတိကို <br>ထုတ်ပေးပါ။
        </td>
        <td class="font-bold" colspan="5">စစ်ဆေးပြီး ဌစ-ပုံစံ ၉-တွင် ရေးသွင်းပြီး</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td>စာရင်းကိုင်</td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr>
        <td class="text-center" colspan="2">နေ့စွဲ...................................စစ်ဆေးသူ ငွေထုတ်သူအရာရှိ</td>
        <td class="text-center" colspan="6">နေ့စွဲ...................................ငွေထုတ်သူအရာရှိ</td>
    </tr>
</table>


{{-- <table>
            <thead>
                <tr>
                    <th colspan="4" rowspan="3">ရှေ့မျက်နှာတွင် ဖော်ပြထားသည့် ရံပုံငွေနှင့်<br> အခြားဖြတ်တောက်ငွေများ၏ အသေးစိတ်<br> စာရင်း။</th>
                    <th></th>
                    <th>ကျပ်</th>
                    <th>ပြား</th>
                </tr>
            </thead>
        
            <tbody>
                <tr></tr>
                <tr></tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>ကျပ်</td>
                    <td>ပြား</td>
                    <td></td>
                    <td>({{ en2mm($month) }}-{{ en2mm($year) }})</td>
                    <td>{{ $salary ?? '' }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>၁။</td>
                    <td>အသက်အာမခံ...</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၂။</td>
                    <td>ဝင်ငွေခွန်...</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၃။</td>
                    <td>အိမ်လုံခ...</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၄။</td>
                    <td>အိုနာစာရံပုံငွေ...</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၅။</td>
                    <td>နယ်ပြောင်းရွေ့ရာတွင်လစာ...</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၆။</td>
                    <td>နယ်ပြောင်းရွေ့ရာတွင်ခရီးစရိတ်</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၇။</td>
                    <td>နယ်လှည့်ခရီးစရိတ်</td>
                    <td></td><td></td><td></td><td>ပေါင်း-</td><td>{{ $salary ?? '' }}</td><td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>၈။</td>
                    <td>မီးဘေး လေဘေး ‌ရေဘေး</td>
                    <td></td><td></td><td></td><td>မြီရှင်</td><td></td><td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td><td></td><td>၁။</td><td>အသက်အာမခံ...</td><td></td><td></td>
                </tr>
                <tr>
                    <td>၉။</td>
                    <td>မိုးတွင်းရိတ်ခါသိုလှောင်‌ရေးအတွက်</td>
                    <td></td><td></td><td>၂။</td><td>ဝင်ငွေခွန်...</td><td></td><td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td><td></td><td>၃။</td><td>အိမ်လုံခ...</td><td></td><td></td>
                </tr>
                <tr>
                    <td>၁၀။</td>
                    <td>ပိုငွေများပြန်လည်ဖြတ်တောက်ခြင်း</td>
                    <td></td><td></td><td>၄။</td><td>အိုနာစာရံပုံငွေ...</td><td></td><td></td>
                </tr>
                <tr>
                    <td>၁၁။</td>
                    <td>ခွင့်လစာ</td>
                    <td></td><td></td><td>၅။</td><td>နယ်ပြောင်းရွေ့ရာတွင်လစာ...</td><td></td><td></td>
                </tr>
                <tr>
                    <td>၁၂။</td>
                    <td>နှစ်လစာအတိုးမဲ့ထုတ်ချေးငွေပြန်လည်ဖြတ်တောက်ခြင်း</td>
                    <td>{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                    <td></td><td></td><td>ကြိုတင်ထုတ်ပေးငွေ</td><td></td><td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>၆။</td>
                    <td>နယ်ပြောင်းရွေ့ရာတွင်ခရီးစရိတ်</td>
                    <td></td>
                    <td></td>
                </tr>    
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td>
                    <td></td>
                </tr> 
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>၇။</td>
                    <td>နယ်လှည့်ခရီးစရိတ်</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>၈။</td>
                    <td>မီးဘေး လေဘေး ‌ရေဘေး</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>၉။</td>
                    <td>မိုးတွင်းရိတ်ခါသိုလှောင်‌ရေးအတွက်</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>ကြိုတင်ထုတ်ပေးငွေ</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>၁၀။</td>
                    <td>ပိုငွေများပြန်လည်ဖြတ်တောက်ခြင်း</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>၁၁။</td>
                    <td>ခွင့်လစာ</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>ပေါင်း-</td>
                    <td>{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                    <td></td>
                    <td>၁၂။</td>
                    <td>နှစ်လစာအတိုးမဲ့ထုတ်ချေးငွေပြန်လည်ဖြတ်တောက်ခြင်း</td>
                    <td>{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>‌နေ့စွဲ  {{$date}}  ငွေတောင်းခံသူလက်မှတ်။	</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>ပေါင်း-</td>
                    <td>{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                    <td></td>
                </tr>
                <tr>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td></td>
                   <td>အသားတင်ထုတ်ပေးငွေ ...</td>
                   <td>{{ en2mmKyat($actualSalary) }}</td>
                    <td>{{ en2mmk($actualSalary) }}</td>
                </tr>                
            </tbody>
        </table> --}}

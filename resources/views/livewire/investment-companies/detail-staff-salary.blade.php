<div class=" mx-auto p-6 bg-white border border-gray-300 shadow-md  w-full h-[83vh] overflow-y-auto">
    <x-primary-button type="button" wire:click="go_excel()">EXCEL</x-primary-button><br>
    <h1 class="text-center font-bold text-xl mb-4 ">ဝန်ထမ်းများ၏ လစာငွေတောင်းခံလွှာ</h1>
    <div class="mb-2">
        <label class="block font-semibold">ဝန်ထမ်းအမည် {{ $name ?? '' }}<br>

        </label>

        <p class="text-justify">
            <span> မြို့နယ် {{ $department ?? '' }}</span>
        </p>

    </div>


    <hr class="border-black">
    <div class="mb-4">

        <div class="flex justify-between mt-2">
            <div class="w-1/2">

            </div>
            <div class="w-1/2">
                <label class="block font-semibold">ငွေစာရင်း‌ခေါင်းစဉ်</label>

            </div>
            <div class="w-1/2 pl-4">
                <label class="block font-semibold">ငွေပေးလွှာအမှတ်................</label>
                <label class="block font-semibold">ချက်လက်မှတ်အမှတ်................</label>
                <label class="block font-semibold">နေ့စွဲ၊ {{ $date }}................</label>

            </div>
        </div>
    </div>
    <hr class="border-black">
    <div class="mb-4">

        <div class="flex justify-between mt-2">
            <div class="w-1/2">
                <label class="block font-semibold">
                    နေ့စွဲ၊{{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လအတွက် တောင်းခံအပ်ပါသည်(ကာလကိုဖော်ပြရန်)<br>
                    ...............................<br>
                    {{ $current_rank->name ?? ''}} အဖြစ် ကျွန်ုပ်၏လစာ<br>
                    ...............................<br>
                    လစာအဖြစ် သတ်မှတ်ထားသော အခြားလစဉ်<br>
                    ဝင်ငွေများ(သီးခြားဖော်ပြရန်)<br>
                    ယခင်လမှ ဝင်ငွေခွန် အားလစာ စရိတ်တွင်<br>
                    ပြန်ပေါင်းထည့်ထားပါသည်
                </label>
            </div>
            <div class="w-1/2">
                (က) လစာ ......<br>
                (ခ) .... ........<br>
                (ဂ)..... ......<br>
                ...... .......<br>
                ..... ........<br>
                ..... ........<br>
            </div>
            <div class="w-1/2 pl-4">

                <table class="table-auto w-full border-collapse border border-black">
                    <thead>
                        <div class="font-semibold">လစာနှုန်း :</div>
                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>

                        <th class="border border-black text-center p-2">ကျပ်</th>
                        <th class="border border-black text-center p-2">ပြား</th>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-black text-center p-2">{{ $salary ?? '' }}</td>
                            <td class="border border-black text-center p-2"></td>

                            <td class="border border-black text-center p-2">{{ $salary ?? '' }}</td>
                            <td class="border border-black text-center p-2"></td>

                        </tr>
                        <tr>
                            <td>စုစုပေါင်းတောင်းခံလွှာ
                            </td>
                            <td></td>
                            <td class="border border-black text-center p-2">{{ $salary ?? '' }}</td>
                            <td class="border border-black text-center p-2"></td>
                        </tr>
                        <tr>
                            <td class="p-2">နှုတ်-ကျောဘက်တွင် အသေးစိတ် ဖော်ပြထားသောရံပုံငွေ
                                နှင့်အခြားဖြတ်တောက်မှုများ၏စုစုပေါင်း</td>
                            <td class="p-2"></td>
                            @if (get2monthDeduction($month, $year) > 0)
                                <td class="border border-black p-2">{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                                <td class="border border-black p-2"></td>
                            @else
                                <td class="border border-black p-2"></td>
                                <td class="border border-black p-2"></td>
                            @endif
                        </tr>
                        <tr>
                            <td class="p-2">အသားတင်တောင်းခံငွေ</td>
                            <td class="p-2"></td>
                            <td class="border border-black p-2">{{ en2mmKyat($actualSalary) }}</td>
                                <td class="border border-black p-2">{{ en2mmk($actualSalary) }}</td>
                        </tr>
                    </tbody>
                </table>



            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="flex justify-between mt-2">

            <div class="w-1/2">
                <p>ကျပ်(စာဖြင့်) {{ ToMMKText($actualSalary) }}တိတိ<br>
                    နေ့စွဲ၊{{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လ<br>
                    ...................
                </p>
            </div>
            <div class="w-1/2 pl-4">
                ထိုးမြဲလက်မှတ်နှင့်ရာထူး
            </div>
        </div>
    </div>
    <hr class="border-black">



    <div class="mb-4">

        <div class="flex justify-between mt-2">
            <div class="w-1/2">
                <label class="block font-semibold">ငွေပေါင်းကျပ်(စာဖြင့်){{ ToMMKText($actualSalary) }}တိတိကို
                    လက်ခံရရှိပါကြောင်း</label>

            </div>

            <div class="w-1/2 pl-4">
                <label class="block font-semibold">ငွေတောင်းခံသူလက်မှတ်</label>
            </div>

        </div>
    </div>
    <div class="mb-4">

        <div class="flex justify-between mt-2">
            <div class="w-1/2">
                <label
                    class="block font-semibold">နေ့စွဲ၊{{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လ<br>..................</label>

            </div>

        </div>

        <hr class="border-black">

        <div class="mb-4">
            <div class="flex justify-between mt-2">
                <div class="w-1/2">
                    <label
                        class="block font-semibold">ချက်လက်မှတ်ကို...............ဘဏ်ရှိစာရင်းအမှတ်...........သို့ပို့ပေးပါရန်<br>‌မေတ္တာရပ်ခံအပ်ပါသည်</label>

                </div>
                <div class="w-1/2 pl-4">
                    <label class="block font-semibold">ငွေတောင်းခံသူလက်မှတ်</label>
                </div>
            </div>
        </div>
        <div class="mb-4">
            <div class="flex justify-between mt-2">
                <div class="w-1/2">
                    <label class="block font-semibold">နေ့စွဲ၊{{ en2mm($year) }}ခုနှစ်၊{{ $monthName }}လ<br>
                        ...................</label>

                </div>

            </div>

        </div>
        <hr class="border-black">

        <div class="mb-4">
            <div class="flex justify-between mt-2">
                <div class="w-1/2">
                    <label class="block font-semibold">ကျပ်({{en2mm($actualSalary)}})ကျပ် {{ToMMKText($actualSalary)}}တိတိကို
                        ထုတ်ပေးပါ။</label>

                </div>
                <div class="w-1/2 pl-4">
                    <label class="block font-semibold">စစ်ဆေးပြီး ဌစ-ပုံစံ ၉-တွင် ရေးသွင်းပြီး<br>စာရင်းကိုင်</label>
                </div>
            </div>
        </div>



        <div class="flex justify-between mt-8">
            <div class="text-center">
                <p>နေ့စွဲ...................................စစ်ဆေးသူ ငွေထုတ်သူအရာရှိ</p>

            </div>
            <div class="text-center">
                <p>နေ့စွဲ...................................ငွေထုတ်သူအရာရှိ</p>

            </div>
        </div>
        <br><br>

        <div class="container mx-auto">
            <table class="md:w-full border-collapse table-auto">
                <thead>
                    <tr>
                        <th class=" p-2" colspan="5">ရှေ့မျက်နှာတွင် ဖော်ပြထားသည့် ရံပုံငွေနှင့်
                            အခြားဖြတ်တောက်ငွေများ၏ အသေးစိတ်
                            စာရင်း။ </th>
                        <th class="border-r border-black p-2"></th>
                        <th class="border-r border-t border-black p-2">ကျပ်</th>
                        <th class="border-r border-t border-black p-2">ပြား</th>
                    </tr>
                    </tr>
                </thead>

            <tbody class=""> 
                    <tr>
                        <td class="p-2 border-r border-l border-t border-black"></td>
                        <td class="p-2 border-r border-t border-black"></td>
                        <td class="p-2 border-r border-t border-black">ကျပ်</td>
                        <td class="p-2 border-r border-t border-black">ပြား</td>
                        <td class="p-2 border-r border-t border-black"></td>
                        <td class="p-2 border-r border-t border-black">({{ en2mm($month) }}-{{ en2mm($year) }})</td>
                        <td class="p-2 border-r border-t border-black">{{ $salary ?? '' }}</td>
                        <td class="p-2 border-r border-t border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black" >၁။</td>
                        <td class="p-2 border-r border-black" >အသက်အာမခံ...</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black" >၂။</td>
                        <td class="p-2 border-r border-black" >ဝင်ငွေခွန်...</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black" >၃။</td>
                        <td class="p-2 border-r border-black" >အိမ်လုံခ...</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black" >၄။</td>
                        <td class="p-2 border-r border-black" >အိုနာစာရံပုံငွေ...</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black" >၅။</td>
                        <td class="p-2 border-r border-black" >နယ်ပြောင်းရွေ့ရာတွင်လစာ...</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၆။</td>
                        <td class="p-2 border-r border-black">နယ်ပြောင်းရွေ့ရာတွင်ခရီးစရိတ်</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-b border-black"></td>
                        <td class="p-2 border-r border-b border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၇။</td>
                        <td class="p-2 border-r border-black">နယ်လှည့်ခရီးစရိတ်</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-b border-black"></td>
                        <td class="p-2 border-r border-b border-black">ပေါင်း-</td>
                        <td class="p-2 border-r border-b border-black">{{ $salary ?? '' }}</td>
                        <td class="p-2 border-r border-b border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၈။</td>
                        <td class="p-2 border-r border-black">မီးဘေး လေဘေး ‌ရေဘေး</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black text-center">မြီရှင်</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black" >၁။</td>
                        <td class="p-2 border-r border-black" >အသက်အာမခံ...</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၉။</td>
                        <td class="p-2 border-r border-black">မိုးတွင်းရိတ်ခါသိုလှောင်‌ရေးအတွက်</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black" >၂။</td>
                        <td class="p-2 border-r border-black" >ဝင်ငွေခွန်...</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black" >၃။</td>
                        <td class="p-2 border-r border-black" >အိမ်လုံခ...</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၁၀။</td>
                        <td class="p-2 border-r border-black">ပိုငွေများပြန်လည်ဖြတ်တောက်ခြင်း</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black" >၄။</td>
                        <td class="p-2 border-r border-black" >အိုနာစာရံပုံငွေ...</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၁၁။</td>
                        <td class="p-2 border-r border-black">ခွင့်လစာ</td>
                        <td class="p-2 border-r  border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black" >၅။</td>
                        <td class="p-2 border-r border-black" >နယ်ပြောင်းရွေ့ရာတွင်လစာ...</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black">၁၂။</td>
                        <td class="p-2 border-r border-black">နှစ်လစာအတိုးမဲ့ထုတ်ချေးငွေပြန်လည်ဖြတ်တောက်ခြင်း</td>
                        <td class="p-2 border-r border-t border-black">{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                        <td class="p-2 border-r border-t border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr> 
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r  border-black"></td>
                        <td class="p-2 border-r border-black">၆။</td>
                        <td class="p-2 border-r border-black">နယ်ပြောင်းရွေ့ရာတွင်ခရီးစရိတ်</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>    
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr> 
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">၇။</td>
                        <td class="p-2 border-r border-black">နယ်လှည့်ခရီးစရိတ်</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">၈။</td>
                        <td class="p-2 border-r border-black">မီးဘေး လေဘေး ‌ရေဘေး</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black" ></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">၉။</td>
                        <td class="p-2 border-r border-black">မိုးတွင်းရိတ်ခါသိုလှောင်‌ရေးအတွက်</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black" ></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">ကြိုတင်ထုတ်ပေးငွေ</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black" ></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">၁၀။</td>
                        <td class="p-2 border-r border-black">ပိုငွေများပြန်လည်ဖြတ်တောက်ခြင်း</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black" ></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">၁၁။</td>
                        <td class="p-2 border-r border-black">ခွင့်လစာ</td>
                        <td class="p-2 border-r border-black" ></td>
                        <td class="p-2 border-r border-black" ></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-r border-l border-black"></td>
                        <td class="p-2 border-r border-black text-right">ပေါင်း-</td>
                        <td class="p-2 border-r border-black">{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-black">၁၂။</td>
                        <td class="p-2 border-r border-black">နှစ်လစာအတိုးမဲ့ထုတ်ချေးငွေပြန်လည်ဖြတ်တောက်ခြင်း</td>
                        <td class="p-2 border-r border-black">{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                        <td class="p-2 border-r border-black"></td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td class="border-b border-black"></td>
                        <td class="border-b border-black"></td>
                        <td class="border-b border-black"></td>
                        <td class="border-b border-black"></td>
                        <td></td>
                        <td></td>
                        <td class="border-b border-r border-black"></td>
                        <td class="border-b border-r border-black"></td>
                    </tr>
                    <tr>
                        <td class="p-2 border-black"></td>
                        <td class="p-2 border-black"></td>
                        <td class="p-2 border-black"></td>
                        <td class="p-2 border-r border-black"></td>
                        <td class="p-2 border-r border-b border-black"></td>
                        <td class="p-2 border-r border-b border-black text-right">ပေါင်း-</td>
                        <td class="p-2 border-r border-b border-black">{{ en2mm(get2monthDeduction($month, $year)) }}</td>
                        <td class="p-2 border-r border-b border-black"></td>
                    </tr>
                    <tr>
                       <td></td>
                       <td></td>
                       <td></td>
                       <td></td>
                       <td></td>
                       <td class="text-center">အသားတင်ထုတ်ပေးငွေ ...</td>
                       <td class="border-b border-r border-l border-black">{{ en2mm($actualSalary) }}</td>
                       <td class="border-b border-r border-black">{{ $pyar }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

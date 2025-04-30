<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
          {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
          <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
          <br><br>
            <input type="month" wire:model.live='filterRange'>

            <div class="w-full mb-4">
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
                <h2 class="font-semibold text-base mb-2 text-center"> 
                    {{ mmDateFormat($year ?? now()->year, $month ?? now()->month) }}
                    အတွင်း တာဝန်ပျက်ကွက်သူဝန်ထမ်းများအား
                    အရေးယူဆောင်ရွက်ပြီးစီးမှုနှင့် ဆောင်ရွက်ဆဲစာရင်း</h2>
                <div class="w-full rounded-lg">
                    <table>
                        <thead>
                            <tr>
                                <th rowspan="2" class="border border-black text-center p-2">စဉ်</th>
                                <th rowspan="2" class="border border-black text-center p-2">ဌာနအမည်</th>
                                <th colspan="7" class="border border-black text-center p-2">နိုင်ငံ့ဝန်ထမ်းဥပ‌‌ဒေနည်းဉပဒေအရ အရေးယူမှုပြီးစီးမှု</th>
                                <th rowspan="2" class="border border-black text-center p-2">ပုဒ်မ၅၀၅ဖြင့်အရေးယူပြီးစီးမှု</th>
                                <th rowspan="2" class="border border-black text-center p-2">အရေးယူဆောင်ရွက်ဆဲအင်အား</th>
                                <th rowspan="2" class="border border-black text-center p-2">စုစုပေါင်း</th>
                            </tr>
                            <tr>
                                <th class="border border-black text-center p-2">စာဖြင့် သတိပေးခြင်း</th>
                                <th class="border border-black text-center p-2">နှစ်တိုးလစာ<br>ရပ်ဆိုင်းခြင်း</th>
                                <th class="border border-black text-center p-2">ရာထူးတိုးမြှင့်ခြင်းကိုရပ်ဆိုင်းခြင်း</th>
                                <th class="border border-black text-center p-2">လစာနှုန်းအတွင်းလစာလျှော့ချခြင်း</th>
                                <th class="border border-black text-center p-2">ရာထူးအဆင့်လျှော့ချခြင်း</th>
                                <th class="border border-black text-center p-2">ရာထူးမှထုတ်ပယ်ခြင်း</th>
                                <th class="border border-black text-center p-2">ရာထူးအဖြစ်မှထုတ်ပစ်ခြင်း</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-black text-center p-2">(က)</td>
                                <td class="border border-black text-center p-2">ရင်းနှီးမြှပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</td>
                                @php
                                $firstpenalty=$punishments->where('penalty_type_id', 1)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $firstpenalty ? en2mm($firstpenalty) : '-'}}</td>
                                @php
                                $secondpenalty=$punishments->where('penalty_type_id', 2)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $secondpenalty ? en2mm($secondpenalty):'-'}}</td>
                                @php
                                $thirdpenalty=$punishments->where('penalty_type_id', 3)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $thirdpenalty ? en2mm($thirdpenalty):'-'}}</td>
                                @php
                                $fourthpenalty=$punishments->where('penalty_type_id', 4)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $fourthpenalty ? en2mm($fourthpenalty):'-'}}</td>\
                                @php
                                $fivepenalty=$punishments->where('penalty_type_id', 5)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $fivepenalty ? en2mm($fivepenalty):'-'}}</td>
                                @php
                                $sixpenalty=$punishments->where('penalty_type_id', 8)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $sixpenalty ? en2mm($sixpenalty):'-'}}</td>
                                @php
                                $sevenpenalty =$punishments->where('penalty_type_id', 9)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $sevenpenalty ? en2mm($sevenpenalty):'-'}}</td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                            </tr>
                            <tr>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2">စုစုပေါင်း</td>
                                @php
                                $totalfirstpenalty=$punishments->where('penalty_type_id', 1)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalfirstpenalty ? en2mm($totalfirstpenalty): '-'}}</td>
                                @php
                                $totalsecondpenalty =$punishments->where('penalty_type_id', 2)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalsecondpenalty ? en2mm($totalsecondpenalty) : '-'}}</td>
                                @php
                                $totalthirdpenalty=$punishments->where('penalty_type_id', 3)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalthirdpenalty ? en2mm($totalthirdpenalty):'-'}}</td>
                                @php
                                $totalfourthpenalty = $punishments->where('penalty_type_id', 4)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalfourthpenalty ? en2mm($totalfourthpenalty) : '-'}}</td>
                                @php
                                $totalfivepenalty =$punishments->where('penalty_type_id', 5)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalfivepenalty ? en2mm($totalfivepenalty) : '-'}}</td>
                                @php
                                    $totalsixpenalty = $punishments->where('penalty_type_id', 8)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalsixpenalty ? en2mm($totalsixpenalty) : '-'}}</td>
                                @php
                                    $totalsevenpenalty = $punishments->where('penalty_type_id', 9)->count()
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalsevenpenalty ? en2mm($totalsevenpenalty):'-'}}</td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

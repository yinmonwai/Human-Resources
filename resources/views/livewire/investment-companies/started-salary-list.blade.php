<div class="w-full">
    <x-primary-button type="button" class="mt-5 mx-5" wire:click="go_excel()">Excel</x-primary-button>
    <br><br>
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
       
            <div class="md:w-full p-4">
                <h1 class="text-center text-black font-semibold text-base">ရင်းနှီးမြှပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန<br>ရင်းနှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>စတင်ခန့်ထားသည့်ဝန်ထမ်းများ၏လစာတွက်ချက်မှု</h1>
                
                <table class="w-full mb-4 mt-4">
                    <tr class="flex justify-between">
                        <td class="md:w-2/5">အမည်</td>
                        <td class="md:w-5">-</td>
                        <td class="md:w-3/5">{{ $staff->name ?? "" }}</td>
                    </tr>
                    <tr class="flex justify-between">
                        
                        <td class="md:w-2/5">ရာထူး</td>
                        <td class="md:w-5">-</td>
                        <td class="md:w-3/5">{{ $staff->currentRank?->name }}</td>
                    </tr>
                    <tr class="flex justify-between">
                        
                        <td class="md:w-2/5">စတင်ထမ်းဆောင်သည့်နေ့</td>
                        <td class="md:w-5">-</td>
                        <td class="md:w-3/5">{{formatDMYmm($staff->government_staff_started_date) }}</td>
                    </tr>
                    <tr class="flex justify-between">
                        <td class="md:w-2/5">ရုံးမိန့်</td>
                        <td class="md:w-5">-</td>
                        <td class="md:w-3/5"></td>
                    </tr>
                    <tr class="flex justify-between">
                        <td class="md:w-2/5">{{ $monthName }}လ လစာ</td>
                        <td class="md:w-5">=</td>
                        <td class="md:w-3/5">{{ en2mm(number_format($staff->current_salary * (25/$days), 2)) }}</td>
                    </tr>
                    <tr class="flex justify-between">
                        
                        <td class="md:w-2/5">ဖေဖော်ဝါရီလ အပိုထောက်ပံ့ငွေ</td>
                        @if($addition !== null)
                        <td class="md:w-5">=</td>
                        <td class="md:w-3/5">{{ en2mm(number_format($addition * (25/$days), 2)) }}</td>
                        @endif
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
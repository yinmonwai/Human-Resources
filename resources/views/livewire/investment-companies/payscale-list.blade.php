{{-- <div class="flex items-center justify-center min-h-screen "> --}}
<div class="w-full  bg-white p-10 h-[90vh] overflow-y-auto">
    {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
    <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
    <br><br>
    <h1 class="font-bold text-center text-base mb-4">လစာအပေါ်ဝင်ငွေခွန်တွက်ချက်မှုပုံစံ</h1>
    <div class="w-48 mb-4 flex gap-4">
        <input type="month" wire:model="selectedMonth" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

        <button wire:click="searchSalaries"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"><i class="fa-solid fa-magnifying-glass"></i>Search</button>
    </div>
  
<table class="w-full mb-4 border border-collapse">
    <tbody>
        <tr class="border-b">
            <td class="md:w-1/3 p-2">အမည်</td>
            <td class="p-2">{{ $name ?? "" }}</td>
        </tr>
        <tr class="border-b">
            <td class="p-2">ရာထူး</td>
            <td class="p-2">{{ $rank ?? "" }}</td>
        </tr>
        <tr class="border-b">
            <td class="p-2">လစာနှုန်း</td>
            <td class="p-2">{{ $payscale ?? "" }}</td>
        </tr>

        @if ($salaries->isNotEmpty())
            <tr>
                <td colspan="2" class="p-2 font-bold">Salary Records</td>
            </tr>
            <tr class="text-left border-b">
                <th class="p-2">Month</th>
                <th class="p-2">Salary</th>
            </tr>
            @foreach ($salaries as $salary)
                <tr class="border-b">
                    <td class="p-2">{{ \Carbon\Carbon::parse($salary->salary_month)->format('M-y') }}</td>
                    <td class="p-2">{{ $salary->current_salary }}</td>
                </tr>
            @endforeach
            <tr class="font-bold">
                <td class="p-2">Total</td>
                <td class="p-2">{{ $total_salary }}</td>
            </tr>
            <tr>
                <td>တစ်နှစ်တာအတွင်းဝင်‌ငွေစုစုပေါင်း</td>
                <td>{{ en2mm($total_salary) }}</td>
            </tr>
        @else
            <tr>
                <td>တစ်နှစ်တာအတွင်းဝင်‌ငွေစုစုပေါင်း</td>
                <td></td>
            </tr>
        @endif

        @if(isset($tax_relief_20_percent))
            <tr>
                <td>အခြေခံသက်သာခွင့်</td>
                <td>{{ number_format($tax_relief_20_percent, 2) }}</td>
            </tr>
        @endif

        <tr>
            <td>အတူနေမိဘအတွက်သက်သာခွင့်<br>(တစ်ဦး၁၀၀၀၀၀၀စီ*ဦး)</td>
            <td></td>
        </tr>
        <tr>
            <td>အိမ်ထောင်ဖက်အတွက်သက်သာခွင့်</td>
            <td>၁၀၀၀၀</td>
        </tr>
        <tr>
            <td>သားသမီး၂ဦးအတွက်သက်သာခွင့်<br>(တစ်ဉီး၅၀၀၀၀၀စီ*ဦး)</td>
            <td>၁၀၀၀၀</td>
        </tr>
        <tr>
            <td>(နှုတ်)သက်သာခွင့်စုစုပေါင်း</td>
            <td>၃၃၉၂၀၀၀</td>
        </tr>
        <tr>
            <td>အခွန်စည်းကြပ်ရန်စုငွေ</td>
            <td>၃၅၆၈၀၀၀</td>
        </tr>
        <tr>
            <td>ကျပ်သိန်း၂၀အထိ(၀%)ဖြင့်</td>
            <td>၀</td>
        </tr>
        <tr>
            <td>၂၀၀၀၀၀၁ မှ၅၀၀၀၀၀၀အထိ</td>
            <td></td>
        </tr>
        <tr>
            <td>၅%ဖြင့်</td>
            <td></td>
        </tr>
        <tr>
            <td>တစ်နှစ်ကျသင့်အခွန်</td>
            <td>၇၈၄၀၀</td>
        </tr>
        <tr>
            <td>တစ်လကျသင့်အခွန်</td>
            <td>၆၅၃၃</td>
        </tr>
        <tr>
            <td>အတူနေမိဘ</td>
            <td>သန်းခေါင်းစာရင်းတွင်ပါရမည်</td>
        </tr>
        <tr>
            <td>အိမ်ထောင်ဖက်</td>
            <td>ဝင်ငွေမရှိသူဖြစ်ရမည်</td>
        </tr>
        <tr>
            <td>သားသမီး</td>
            <td>ဝင်ငွေမရှိသူဖြစ်ရမည်</td>
        </tr>
    </tbody>
</table>

<h1 class="font-bold mt-4">မှတ်ပုံတင်မိတ္တူ၊သန်ခေါင်စာရင်းမိတ္တူ ၂စုံစီကူးပေးပါရန်</h1>

<table class="w-full mt-2 border border-collapse">
    <tbody>
        <tr>
            <td class="p-2">၁မှ ၂၀၀၀၀၀၀ အထိ</td>
            <td class="p-2">၀%</td>
        </tr>
        <tr>
            <td class="p-2">၂၀၀၀၀၀၁မှ ၅၀၀၀၀၀၀အထိ</td>
            <td class="p-2">၅%</td>
        </tr>
        <tr>
            <td class="p-2">၅၀၀၀၀၀၁မှ ၁၀၀၀၀၀၀၀အထိ</td>
            <td class="p-2">၁၀%</td>
        </tr>
        <tr>
            <td class="p-2">၁၀၀၀၀၀၀၁မှ ၂၀၀၀၀၀၀၀အထိ</td>
            <td class="p-2">၁၅%</td>
        </tr>
        <tr>
            <td class="p-2">၂၀၀၀၀၀၀၁မှ ၃၀၀၀၀၀၀၀အထိ</td>
            <td class="p-2">၂၀%</td>
        </tr>
        <tr>
            <td class="p-2">၃၀၀၀၀၀၀၁နှင့်အထက်</td>
            <td class="p-2">၂၅%</td>
        </tr>
    </tbody>
</table>

</div>
{{-- </div> --}}

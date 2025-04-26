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
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အမည်</label>

        <label class="md:w-full">{{ $name ?? ""}}</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">ရာထူး</label>

        <label class="md:w-full">{{ $rank ?? "" }}</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">လစာနှုန်း</label>

        <label class="md:w-full">{{ $payscale ?? ""}}</label>
    </div>
    @if ($salaries->isNotEmpty())
    <table class="w-full mb-4">
        <thead>
            <tr class="text-left border-b">
                <th class="w-1/3 p-2">Month</th>
                <th class="p-2">Salary</th>
            </tr>
        </thead>
        <tbody>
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
        </tbody>
    </table>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">တစ်နှစ်တာအတွင်းဝင်‌ငွေစုစုပေါင်း</label>
        <label class="md:w-1/3 text-left">=</label>
        <label class="md:w-full">{{ en2mm($total_salary) }}</label>
    </div>
    @else
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">တစ်နှစ်တာအတွင်းဝင်‌ငွေစုစုပေါင်း</label>
        <label class="md:w-1/3 text-left">=</label>
        <label class="md:w-full"></label>
    </div>
    @endif

    @if(isset($tax_relief_20_percent) && $tax_relief_20_percent != null)
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အခြေခံသက်သာခွင့်</label>
        <label class="md:w-1/3 text-left">=</label>
        <label class="md:w-full">{{ number_format($tax_relief_20_percent, 2) }}</label>
    </div>
@endif

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အတူနေမိဘအတွက်သက်သာခွင့်<br>(တစ်ဦး၁၀၀၀၀၀၀စီ*ဦး)</label>

        <label class="md:w-full"></label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အိမ်ထောင်ဖက်အတွက်သက်သာခွင့်</label>

        <label class="md:w-full">၁၀၀၀၀</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">သားသမီး၂ဦးအတွက်သက်သာခွင့်<br>(တစ်ဉီး၅၀၀၀၀၀စီ*ဦး)</label>
        <!-- <label class="md:w-1/3">-</label> -->
        <label class="md:w-full text-left">၁၀၀၀၀</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">(နှုတ်)သက်သာခွင့်စုစုပေါင်း</label>
        <label class="md:w-1/3 text-left">-</label>
        <label class="md:w-full text-left">၃၃၉၂၀၀၀</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အခွန်စည်းကြပ်ရန်စုငွေ</label>
        <label class="md:w-1/3 text-left">-</label>
        <label class="md:w-full">၃၅၆၈၀၀၀</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">ကျပ်သိန်း၂၀အထိ(၀%)ဖြင့်</label>
        <label class="md:w-1/3 text-left">-</label>
        <label class="md:w-full">၀</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၂၀၀၀၀၀၁ မှ၅၀၀၀၀၀၀အထိ</label>

        <label class="md:w-full"></label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၅%ဖြင့်</label>

        <label class="md:w-full"></label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">တစ်နှစ်ကျသင့်အခွန်</label>
        <label class="md:w-1/3 text-left">=</label>
        <label class="md:w-full">၇၈၄၀၀</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">တစ်လကျသင့်အခွန်</label>
        <label class="md:w-1/3 text-left">=</label>
        <label class="md:w-full">၆၅၃၃</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အတူနေမိဘ</label>

        <label class="md:w-full">သန်းခေါင်းစာရင်းတွင်ပါရမည်</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">အိမ်ထောင်ဖက်</label>

        <label class="md:w-full">ဝင်ငွေမရှိသူဖြစ်ရမည်</label>
    </div>

    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 ">သားသမီး</label>

        <label class="md:w-full">ဝင်ငွေမရှိသူဖြစ်ရမည်</label>
    </div>
    <h1>မှတ်ပုံတင်မိတ္တူ၊သန်ခေါင်စာရင်းမိတ္တူ ၂စုံစီကူးပေးပါရန်</h1>
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၁မှ ၂၀၀၀၀၀၀ အထိ</label>

        <label class="md:w-full">၀%</label>
    </div>
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၂၀၀၀၀၀၁မှ ၅၀၀၀၀၀၀အထိ</label>

        <label class="md:w-full">၅%</label>
    </div>
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၅၀၀၀၀၀၁မှ ၁၀၀၀၀၀၀၀အထိ </label>

        <label class="md:w-full">၁၀%</label>
    </div>
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၁၀၀၀၀၀၀၁မှ ၂၀၀၀၀၀၀၀အထိ</label>

        <label class="md:w-full">၁၅%</label>
    </div>
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၂၀၀၀၀၀၀၁မှ ၃၀၀၀၀၀၀၀အထိ</label>

        <label class="md:w-full">၂၀%</label>
    </div>
    <div class="flex justify-between w-full mb-4">
        <label for="name" class="md:w-1/3 text-left">၃၀၀၀၀၀၀၁နှင့်အထက်</label>

        <label class="md:w-full">၂၅%</label>
    </div>
</div>
{{-- </div> --}}

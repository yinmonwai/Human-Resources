<div class="fixed z-50 inset-0 overflow-y-auto bg-gray-900 bg-opacity-20 flex justify-center items-center text-left "
    wire:ignore.self>
    <!-- Modal Content -->
    <div class="bg-white w-[60%] dark:bg-gray-800 rounded-lg shadow-xl p-4 h-auto overflow-y-auto">
        <!-- Modal Content -->
        <h2 class="mb-4 text-lg font-semibold text-gray-500 uppercase dark:text-white font-arial">{{ $modal_title }}
        </h2>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <button type="button" class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 15)">ကိုယ်ရေးမှတ်တမ်း(၁၅)ချက်</button>
            <button type="button" class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 17)">ကိုယ်ရေးမှတ်တမ်း(၁၇)ချက်</button>
            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 18)">ကိုယ်ရေးမှတ်တမ်း(၁၈)ချက်</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 20)">ကိုယ်ရေးမှတ်တမ်း(၁၉)ချက်(၁)</button>
            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 19)">ကိုယ်ရေးမှတ်တမ်း(၁၉)ချက်(၂)</button>
            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 53)">ကိုယ်‌ရေးမှတ်တမ်း(၅၃)ချက်</button>
            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, 68)">ကိုယ်ရေးမှတ်တမ်း(၆၈)ချက်</button>

            @if(isHRAdmin() || isSuperAdmin())

                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_leave_3')">L04 ဝန်ထမ်းအမည်နှင့်ပတ်သက်သည့်ခွင့်အခြေပြုဇယား</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_staff_list_2')">ဝန်ထမ်းလုပ်သက်အတွက်အမှတ်ပေးခြင်း</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_calculation_system')">လုပ်သက်မှတ်တွက်ချက်မှုစနစ်သစ်</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_payscale_list')"> F11 လစာအပေါ်ဝင်ငွေခွန်တွက်ချက်မှုပုံစံ</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_salary_list')"> F12 ပျှမ်းမျှလစာတွက်ချက်မှုဇယား</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_no_salary_leave')">F13 လစာမဲ့ ခွင့်လစာ တွက်ချက်မှုဇယား</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_started_salary_list')">F14 စတင်ခန့်ထားသည့်ဝန်ထမ်းများ၏လစာတွက်ချက်မှု</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_finance_salary_list')">F15 ဘဏ္ဍာရေးနှစ်အတွက် လစာငွေထုတ်ယူမည့် စာရင်း</button>
                <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_detail_staff_salary')">F17 ဝန်ထမ်းများ၏လစာငွေတောင်းခံလွှာ</button>
                
               
               
            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_last_pay_main')">F18 Last Pay Certificate</button>
                

            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_salary-negotiation-promotion')">
                F19 လစာညှိနှိုင်း(ရာထူးတိုး)
            </button>
            <button type="button"
                class="w-full h-auto py-2 text-white bg-blue-500 rounded font-arial hover:bg-blue-600"
                wire:click="go_report({{ $staff_id }}, '_salary-adjustment-annual-increase')">
                F20 လစာညှိနှိုင်း(နှစ်တိုး)
            </button>
               
                   @endif
        </div>
        <button type="button" wire:click="$set('open_staff_report', false)"
            class="px-4 py-2 text-white bg-gray-500 rounded font-arial hover:bg-gray-600">Cancel</button>
    </div>
</div>

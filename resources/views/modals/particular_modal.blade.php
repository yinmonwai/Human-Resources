<div class="fixed w-screen h-screen inset-0 flex items-center justify-center bg-gray-600 bg-opacity-75 z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
    <div class="flex flex-col gap-2 items-center justify-center ">
        <h1 class="text-green-600 font-semibold font-arial text-lg">
            သွားရောက်ခဲ့သည့်အကြောင်း
        </h1>
        <div class="font-arial text-gray-600 text-sm mt-5">
            {{$fullText}}
        </div>
    </div>
    <div class="flex flex-row items-center gap-2 justify-center mt-5">
        <button type="button" wire:click="{{ $cancel_action }}"
            class="px-4 py-2 text-white bg-gray-500 rounded font-arial hover:bg-gray-600">ထွက်ရန်</button>
    </div>
    </div>

</div>

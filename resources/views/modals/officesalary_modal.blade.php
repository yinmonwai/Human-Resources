<div class="fixed z-50 inset-0 overflow-y-auto bg-gray-900 bg-opacity-20 flex justify-center items-center text-left"
    wire:ignore.self>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-[60%] p-4 h-[83vh] overflow-y-auto">
        <h2 class="text-lg font-semibold mb-4 text-gray-500 dark:text-white font-arial uppercase">{{ $modal_title }}
        </h2>
        <form wire:submit.prevent="{{ $submit_form }}">
            <div class="overflow-x-auto">
                {{-- first Row --}}
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="ho"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရုံးချုပ်</label>
                            <input type="number" step="0.0001" name="ygn" wire:model.live="ho"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="payscale_id"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">လစာနှုန်း</label>
                            <select wire:model="payscale_id"
                                class="text-sm font-arial block w-full mb-4 p-2.5 bg-gray-50 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                            <option value="" selected>Select Payscale</option>
                            @foreach ($payscales as $payscale_item)
                                <option value="{{ $payscale_item->id }}">
                                    {{ $payscale_item->name }}
                                </option>
                            @endforeach
                        </select> 
                        @error('payscale_id') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="salary_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">လ</label>
                            <input type="month" wire:model.live="salary_date" id="salary_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                            @error('salary_date') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="yangon"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရန်ကုန်တိုင်း</label>
                            <input type="number" step="0.0001" name="yangon" wire:model.live="yangon" id="yangon"
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                {{-- second Row --}}
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="npt"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">နေပြည်တော်</label>
                            <input type="number" step="0.0001" name="npt" wire:model.live="npt" id="npt"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="mdy"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မန္တလေး</label>
                            <input type="number" step="0.0001" name="mdy" wire:model.live="mdy" id="mdy"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="shan"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရှမ်း</label>
                            <input type="number" step="0.0001" name="shan" wire:model.live="shan" id="shan"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="mon"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မွန်</label>
                            <input type="number" step="0.0001" name="mon" wire:model.live="mon" id="mon"
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                {{-- third Row --}}
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="aya"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဧရာဝတီ</label>
                            <input type="number" step="0.0001" name="aya" wire:model.live="aya" id="aya"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="sagaing"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">စစ်ကိုင်း</label>
                            <input type="number" step="0.0001" name="sagaing" wire:model.live="sagaing" id="sagaing"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="tanintharyi"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">တနင်္သာရီ</label>
                            <input type="number" step="0.0001" name="tanintharyi" wire:model.live="tanintharyi" id="tanintharyi"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="kayin"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ကရင်</label>
                            <input type="number" step="0.0001" name="kayin" wire:model.live="kayin" id="kayin"
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                {{-- fourth Row --}}
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="bago"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ပဲခူး</label>
                            <input type="number" step="0.0001" name="bago" wire:model.live="bago" id="bago"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="magway"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မကွေး</label>
                            <input type="number" step="0.0001" name="magway" wire:model.live="magway" id="magway"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="kayar"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ကယား</label>
                            <input type="number" step="0.0001" name="kayar" wire:model.live="kayar" id="kayar"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="kachin"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ကချင်</label>
                            <input type="number" step="0.0001" name="kachin" wire:model.live="kachin" id="kachin"
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                {{-- last Row --}}
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="rakhine"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရခိုင်</label>
                            <input type="number" step="0.0001" name="rakhine" wire:model.live="rakhine" id="rakhine"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="chin"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ချင်း</label>
                            <input type="number" step="0.0001" name="chin" wire:model.live="chin" id="chin"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="total_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">စုစုပေါင်း</label>
                            <input type="number" step="0.0001" name="total_salary" wire:model.live="total_salary" id="total_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                </div>
                
            </div>

            <!-- buttons -->
            <div class="flex gap-5 mb-4">
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">{{ $submit_button_text }}</button>
                    {{-- @dd($cancel_action)  --}}
                    <button type="button" wire:click= "close_modal"
                    class="font-arial bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">ထွက်ရန်</button>
            </div>
        </form>
    </div>
</div>

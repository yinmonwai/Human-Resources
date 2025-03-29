<div class="fixed z-50 inset-0 overflow-y-auto bg-gray-900 bg-opacity-20 flex justify-center items-center text-left"
    wire:ignore.self>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-[60%] p-4 h-[83vh] overflow-y-auto">
        <h2 class="text-lg font-semibold mb-4 text-gray-500 dark:text-white font-arial uppercase">{{ $modal_title }}
        </h2>
        <form wire:submit.prevent="{{ $submit_form }}">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Region</th>
                            <th class="px-4 py-2">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-4 py-2">ရုံးချုပ်</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="ygn" wire:model.live="ho" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">လစာနှုန်း</td>
                            <td class="px-4 py-2">
                                <select wire:model="payscale_id" disable
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                            <option value="" selected>Select Payscale</option>
                            @foreach ($payscales as $payscale_item)
                                <option value="{{ $payscale_item->id }}">
                                    {{ $payscale_item->name }}
                                </option>
                            @endforeach
                        </select>                        
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">လ</td>
                            <td class="px-4 py-2">
                                <x-date-select wire:model.live="salary_date" id="salary_date" disable
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ရန်ကုန်တိုင်း</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="yangon" wire:model.live="yangon" id="yangon" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">နေပြည်တော်</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="npt" wire:model.live="npt" id="npt" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">မန္တလေး</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="mdy" wire:model.live="mdy" id="mdy" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ရှမ်း</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="shan" wire:model.live="shan" id="shan" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">မွန်</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="mon" wire:model.live="mon" id="mon" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ဧရာဝတီ</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="aya" wire:model.live="aya" id="aya" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">စစ်ကိုင်း</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="sagaing" wire:model.live="sagaing" id="sagaing" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">တနင်္သာရီ</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="tanintharyi" wire:model.live="tanintharyi" id="tanintharyi" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ကရင်</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="kayin" wire:model.live="kayin" id="kayin" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ပဲခူး</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="bago" wire:model.live="bago" id="bago" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">မကွေး</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="magway" wire:.live="magway" id="magway" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ကယား</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="kayar" wire:model.live="kayar" id="kayar" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ကချင်</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="kachin" wire:model.live="kachin" id="kachin" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ရခိုင်</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="rakhine" wire:model.live="rakhine" id="rakhine" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">ချင်း</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="chin" wire:model.live="chin" id="chin" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">စုစုပေါင်း</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.0001" name="total" wire:model.live="total" id="total" disable
                                    class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- buttons -->
            <div class="flex gap-5 mb-4">
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">{{ $submit_button_text }}</button>
                    <button type="button" wire:click="{{ $cancel_action }}"
                    class="font-arial bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">ထွက်ရန်</button>
            </div>
        </form>
    </div>
</div>

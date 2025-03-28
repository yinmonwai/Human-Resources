<div class="fixed z-50 inset-0 overflow-y-auto bg-gray-900 bg-opacity-20 flex justify-center items-center text-left"
    wire:ignore.self>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-[60%] p-4 h-[83vh] overflow-y-auto">
        <h2 class="text-lg font-semibold mb-4 text-gray-500 dark:text-white font-arial uppercase">{{ $modal_title }}</h2>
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
                            <td class="px-4 py-2">Yangon</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="yangon" wire:model="yangon" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">NPT</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="npt" wire:model="npt" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">MDY</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="mdy" wire:model="mdy" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Shan</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="shan" wire:model="shan" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">MOM</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="mom" wire:model="mom" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">AYA</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="aya" wire:model="aya" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Sagaing</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="sagaing" wire:model="sagaing" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Tanintharyi</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="tanintharyi" wire:model="tanintharyi" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Kayin</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="kayin" wire:model="kayin" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Bago</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="bago" wire:model="bago" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Magway</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="magway" wire:model="magway" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Kayar</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="kayar" wire:model="kayar" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Kachin</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="kachin" wire:model="kachin" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Rakhine</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="Rakhine" wire:model="Rakhine" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Chin</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="Chin" wire:model="Chin" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Total</td>
                            <td class="px-4 py-2">
                                <input type="number" step="0.01" name="totla" wire:model="totla" class="w-full p-2 border rounded">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Submit</button>
            </div>
        </form>
    </div>
</div>

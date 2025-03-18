{{-- <div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <div class="mb-4 flex justify-between">
                <div class="w-1/2">
                    <select
                        wire:model.live="division_id"
                        class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                        <option value="" selected></option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}"> {{ $division->name }} </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-300 p-2">စဉ်</th>
                        <th class="border border-gray-300 p-2">ဌာန</th>
                        <th class="border border-gray-300 p-2">ရာထူး</th>
                        <th class="border border-gray-300 p-2">ဖွဲ့စည်းပုံ</th>
                        <th class="border border-gray-300 p-2">လုပ်ဆောင်ချက်</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($division_ranks as $index => $division_rank)
                        <tr>
                            <td class="border border-gray-300 p-2">{{ en2mm($index + 1) }}</td>
                            <td class="border border-gray-300 p-2">{{ $division_rank->division->name }}</td>
                            <td class="border border-gray-300 p-2">{{ $division_rank->rank->name }}</td>
                            <td class="border border-gray-300 p-2">{{ $division_rank->allowed_qty }}</td>
                            <td class="border border-gray-300 p-2">
                                <button wire:click="edit_modal({{ $division_rank->id }})"
                                    class="bg-green-500 text-white px-3 py-1 rounded"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                      </svg>
                                      </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $division_ranks->links() }}
            </div>
        </div>
    </div>
</div> --}}

<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">

           
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-green-600">
                        <th class="border border-gray-300 p-2 text-white">စဉ်</th>
                        <th class="border border-gray-300 p-2 text-white">ဌာနခွဲ</th>
                        <th class="border border-gray-300 p-2 text-white">ရာထူး</th>
                        <th class="border border-gray-300 p-2 text-white">ဖွဲ့စည်းပုံ</th>
                        <th class="border border-gray-300 p-2 text-white">လုပ်ဆောင်ချက်</th>
                    </tr>

                    <div class="mb-4 flex justify-between">
                        <div class="w-1/2">
                             <select
                                wire:model.live="division_id"
                                class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-green-500 focus:border-green-500 w-40">
                                <option value="" selected></option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}"> {{ $division->name }} </option>
                                @endforeach
                            </select>

                          
                        </div>
                    </div>
                </thead>
                <tbody>
                    @foreach ($division_ranks as $index => $division_rank)
                        <tr>
                            <td class="border border-gray-300 p-2">{{ en2mm($index + 1) }}</td>
                            <td class="border border-gray-300 p-2">{{ $division_rank->division->name }}</td>
                            <td class="border border-gray-300 p-2">{{ $division_rank->rank->name }}</td>
                            <td class="border border-gray-300 p-2" style="text-align:center;">{{ $division_rank->allowed_qty }}</td>
                            <td class="border border-gray-300 p-2" style="text-align:center;">
                                <button wire:click="edit_modal({{ $division_rank->id }})"
                                    class="bg-green-500 text-white px-3 py-1 rounded">Edit
                                      </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $division_ranks->links() }}
        </div>
       
    </div>
</div>





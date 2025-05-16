<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <div>

                <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
                <br><br>
                <h1 class="text-center text-sm font-bold ">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
                <h1 class="text-center text-sm font-bold mt-2">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                </h1>
                <h1 class="text-center text-sm font-bold mt-2">
                    ထူးချွန်ဆုရရှိသူများစာရင်း</h1>




                <div class="overflow-x-auto mt-6">
                    <table class="min-w-full border border-black">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-black text-center p-2">စဉ်</th>
                                <th class="border border-black text-center p-2">အမည်/ရာထူး</th>
                                <th class="border border-black text-center p-2">ဌာနခွဲ</th>
                                <th class="border border-black text-center p-2">မှ</th>
                                <th class="border border-black text-center p-2">ထိ</th>
                                <th class="border border-black text-center p-2">သင်တန်း
                                    အမှတ်စဉ်</th>
                                <th class="border border-black text-center p-2">အဆင့်</th>

                            </tr>
                        </thead>

                        <tbody>
                            @if (!empty($staffs) && is_iterable($staffs))
                                @php $counter = 1; @endphp
                                @foreach ($staffs as $staff)
                                    @php
                                        $firstTraining = $staff?->trainings
                                            ->whereIn('training_location_id', [1, 2])
                                            ->first();
                                    @endphp

                                    @if ($firstTraining)
                                        <tr>
                                            <td class="border border-black text-center p-1">{{ en2mm($counter) }}</td>
                                            <td class="border border-black text-left p-1">
                                                {{ $staff?->name }}<br>
                                                {{ $staff->currentRank?->name }}
                                            </td>
                                            <td class="border border-black text-left p-1">
                                                {{ $staff->current_division->name ?? '' }}</td>
                                            <td class="border border-black text-center p-2">
                                                {{ formatDMYmm($firstTraining->from_date) }}</td>
                                            <td class="border border-black text-center p-2">
                                                {{ formatDMYmm($firstTraining->to_date) }}</td>
                                            <td class="border border-black text-center p-2">{{ $firstTraining->batch }}
                                            </td>
                                            <td class="border border-black text-center p-2">{{ $firstTraining->remark }}
                                            </td>
                                        </tr>
                                        @php $counter++; @endphp
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="text-center">မရှိပါ။</td>
                                </tr>
                            @endif
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>

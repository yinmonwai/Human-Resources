<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>


            <h1 class="text-center mt-2 text-sm font-bold">
                ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                {{ formatDMYmm(Carbon\Carbon::now()) }} ရက်နေ့
                <strong>{{ $ranks->firstWhere('id', $rankId)?->name }}</strong>များ၏ လက်ရှိဌာနသို့
                ရောက်ရှိတာဝန်ထမ်းဆောင်သည့်စာရင်း
            </h1>


            <div class="flex items-center space-x-6 mb-6 mt-10">
                <div class="w-48">
                    <select wire:model.live="rankId"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

                        <option value="" style="color: grey;">ရာထူးများအားလုံး</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                        @endforeach
                    </select>
                </div>


                <div class="w-48">
                    <select wire:model.live="divId"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">ဌာနခွဲ</option>
                        @foreach ($divis as $divi)
                            <option value="{{ $divi->id }}">{{ $divi->name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="overflow-x-auto mt-2">
                <table class="min-w-full border border-gray-300 border-collapse table-auto">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">စဉ်</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">အမည်</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ရာထူး</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                နိုင်ငံသားစိစစ်ရေး<br>အမှတ်
                            </th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">မွေးနေ့သက္ကရာဇ်</th>

                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                အလုပ်စတင်<br>ဝင်ရောက်သည့်<br>ရက်စွဲ</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">လက်ရှိ<br>အဆင့်ရ<br>ရက်စွဲ
                            </th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                လက်ရှိဌာန<br>ရောက်ရှိ<br>ရက်စွဲ
                            </th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ဌာနခွဲ</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ပညာအရည်အချင်း</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ပင်စင်ပြည့်သည့်နေ့စွဲ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staffs as $staff)
                            <tr>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ en2mm($loop->index + 1) }}
                                </td>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">{{ $staff->name }}
                                </td>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ $staff->current_rank?->name }}
                                </td>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ $staff->nrc_region_id->name . $staff->nrc_township_code->name . $staff->nrc_sign->name . $staff->nrc_code }}
                                </td>
                                @php
                                    $dob = \Carbon\Carbon::parse($staff->dob);
                                    $now = \Carbon\Carbon::now();
                                    $years = $dob->diff($now)->y;
                                    $months = ceil($dob->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';
                                @endphp
                                {{-- <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ formatDMYmm($staff->dob) }}<br>{{ en2mm($age) }}
                                </td> --}}
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ formatDMYmm($staff->dob) }}<br>{{ en2mm($age) }}
                                </td>
                                @php
                                    $government_staff_started_date = \Carbon\Carbon::parse($staff->government_staff_started_date,);
                                    $now = \Carbon\Carbon::now();
                                    $years = $government_staff_started_date->diff($now)->y;
                                    $months = ceil($government_staff_started_date->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';
                                @endphp
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ formatDMYmm($staff->government_staff_started_date) }}
                                    <br>
                                    {{ en2mm($age) }}
                                </td>
                                @php
                                    $current_rank_date = \Carbon\Carbon::parse($staff->current_rank_date);
                                    $now = \Carbon\Carbon::now();
                                    $years = $current_rank_date->diff($now)->y;
                                    $months = ceil($current_rank_date->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';

                                @endphp
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ formatDMYmm($staff->current_rank_date) }}
                                    <br>{{ en2mm($age) }}
                                </td>
                                @php
                                    $join_date = \Carbon\Carbon::parse($staff->join_date);
                                    $now = \Carbon\Carbon::now();
                                    $years = $join_date->diff($now)->y;
                                    $months = ceil($join_date->copy()->addYears($years)->diffInMonths($now));
                                    $age = $years . ' နှစ် ၊ ' . $months . ' လ';
                                @endphp
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ formatDMYmm($staff->join_date) }}<br>
                                    {{ en2mm($age) }}
                                </td>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    {{ $staff->current_division?->name }}
                                </td>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">
                                    @foreach ($staff->staff_educations as $edu)
                                        <div class="mb-2">

                                            <span>{{ $edu->education?->name }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="text-sm text-left font-medium text-gray-600 px-2 py-3">

                                    {{ formatDMYmm(Carbon\Carbon::parse($staff->dob)->addYears($pension)->format('d-m-Y')) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

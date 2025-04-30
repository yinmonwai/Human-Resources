<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <input type="month" wire:model.live='filterRange'>
        

            <div class="w-full mb-4">
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
                <h1 class="font-semibold text-base mb-2 text-center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h1>
                <h3 class="font-semibold text-base mb-2 text-center">{{ mmDateFormat($year, $month) }} </h3>
                <div class="w-full rounded-lg">
                    <table class="md:w-auto">
                        <thead>
                            <tr>
                                <th rowspan="3" class="border border-black text-center p-2">စဉ်</th>
                                <th rowspan="3" class="border border-black text-center p-2">ဌာန</th>
                                <th colspan="3" class="border border-black text-center p-2">မူလအင်အား</th>
                                <th colspan="9" class="border border-black text-center p-2">ပြုန်းတီးအင်အား</th>
                                <th colspan="3" class="border border-black text-center p-2">ထပ်မံခန့်ထားခြင်း</th>
                                <th colspan="6" class="border border-black text-center p-2">ပြောင်းရွေ့အင်အား</th>
                                <th colspan="3" class="border border-black text-center p-2">လက်ကျန်အင်အား</th>
                            </tr>
                            <tr>
                                <th rowspan="2" class="border border-black text-center p-2">အရာရှိ</th>
                                <th rowspan="2" class="border border-black text-center p-2">အခြား</th>
                                <th rowspan="2" class="border border-black text-center p-2">ပေါင်း</th>
                                <th colspan="2" class="border border-black text-center p-2">သေဆုံး</th>
                                <th colspan="2" class="border border-black text-center p-2">နုတ်ထွက်</th>
                                <th colspan="2" class="border border-black text-center p-2">ထုတ်ပစ်</th>
                                <th colspan="2" class="border border-black text-center p-2">ပင်စင်</th>
                                <th rowspan="2" class="border border-black text-center p-2">ပေါင်း</th>
                                <th rowspan="2" class="border border-black text-center p-2">အရာရှိ</th>
                                <th rowspan="2" class="border border-black text-center p-2">အခြား</th>
                                <th rowspan="2" class="border border-black text-center p-2">ပေါင်း</th>
                                <th colspan="3" class="border border-black text-center p-2">ထွက်ခွာ</th>
                                <th colspan="3" class="border border-black text-center p-2">ရောက်ရှိ</th>
                                <th rowspan="2" class="border border-black text-center p-2">အရာရှိ</th>
                                <th rowspan="2" class="border border-black text-center p-2">အခြား</th>
                                <th rowspan="2" class="border border-black text-center p-2">ပေါင်း</th>
                            </tr>
                            <tr>
                                <th class="border border-black text-center p-2">ရှိ</th>
                                <th class="border border-black text-center p-2">ခြား</th>
                                <th class="border border-black text-center p-2">ရှိ</th>
                                <th class="border border-black text-center p-2">ခြား</th>
                                <th class="border border-black text-center p-2">ရှိ</th>
                                <th class="border border-black text-center p-2">ခြား</th>
                                <th class="border border-black text-center p-2">ရှိ</th>
                                <th class="border border-black text-center p-2">ခြား</th>
                                <th class="border border-black text-center p-2">ရှိ</th>
                                <th class="border border-black text-center p-2">ခြား</th>
                                <th class="border border-black text-center p-2">ပေါင်း</th>
                                <th class="border border-black text-center p-2">ရှိ</th>
                                <th class="border border-black text-center p-2">ခြား</th>
                                <th class="border border-black text-center p-2">ပေါင်း</th>
                            </tr>
                        </thead>
                        <tbody class="md:w-auto">
                            <tr>
                                <td class="border border-black text-center p-2">{{en2mm(++$count)}}</td>
                                <td class="border border-black text-center p-2">
                                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</td>
                                    @php
                                    $highstaff1 =$high_staffs
                                    @endphp
                                <td class="border border-black text-center p-2">{{ $highstaff1 ? en2mm($highstaff1):'-'}}</td>
                                @php
                                $lowstaff1 =$low_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $lowstaff1 ? en2mm($lowstaff1) : '-'}}</td>
                                @php
                                $totalhighlowstaff1 =$high_staffs + $low_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalhighlowstaff1 ? en2mm($totalhighlowstaff1) : '-'}}
                                </td>
                                @php
                                $highreducedstaff1 =$high_reduced_staffs->where('retire_type_id', 1)->count()
                                @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $highreducedstaff1 ? en2mm($highreducedstaff1) : '-'}}</td>
                                    @php
                                    $lowreducedstaff1=$low_reduced_staffs->where('retire_type_id', 1)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $lowreducedstaff1 ? en2mm($lowreducedstaff1):'-'}}</td>
                                    @php
                                    $highreducedstaff2=$high_reduced_staffs->where('retire_type_id', 2)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $highreducedstaff2 ? en2mm($highreducedstaff2):'-'}}</td>
                                    @php
                                    $lowreducedstaff2=$low_reduced_staffs->where('retire_type_id', 2)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $lowreducedstaff2 ? en2mm($lowreducedstaff2):'-'}}</td>
                                   @php
                                   $highreducedstaff3 =$high_reduced_staffs->where('retire_type_id', 4)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $highreducedstaff3 ? en2mm($highreducedstaff3):'-'}}</td>
                                   @php
                                   $lowreducedstaff3 =$low_reduced_staffs->where('retire_type_id', 4)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $lowreducedstaff3 ? en2mm($lowreducedstaff3) : '-'}}</td>
                                    @php
                                    $highreducedstaff4 =$high_reduced_staffs->where('retire_type_id', 5)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $highreducedstaff4 ? en2mm($highreducedstaff4):'-'}}</td>
                                   @php
                                   $lowreducedstaff4=$low_reduced_staffs->where('retire_type_id', 5)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $lowreducedstaff4 ? en2mm($lowreducedstaff4):'-'}}</td>
                                    @php
                                    $totalreducedstaff=$total_reduced_staffs->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totalreducedstaff ? en2mm($totalreducedstaff):'-'}}</td>
                                    @php
                                    $highnewstaff=$high_new_staffs
                                    @endphp
                                <td class="border border-black text-center p-2">{{ $highnewstaff ? en2mm($highnewstaff):'-'}}</td>
                                @php
                                $lownewstaff=$low_new_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $lownewstaff ? en2mm($lownewstaff):'-'}}</td>
                                @php
                                $totalnewstaff=$total_new_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalnewstaff ? en2mm($totalnewstaff):'-'}}</td>
                                @php
                                $highleavestaff=$high_leave_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $highleavestaff ? en2mm($highleavestaff):'-'}}</td>
                                @php
                                $lowleavestaff=$low_leave_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $lowleavestaff ? en2mm($lowleavestaff):'-'}}</td>
                                @php
                                $totalleavestaff=$total_leave_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalleavestaff ? en2mm($totalleavestaff):'-'}}</td>
                                @php
                                $hightransferstaff=$high_transfer_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $hightransferstaff ? en2mm($hightransferstaff):'-'}}</td>
                                @php
                                $lowtransferstaff=$low_transfer_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $lowtransferstaff ? en2mm($lowtransferstaff): '-'}}</td>
                                @php
                                $totaltransferstaff=$total_transfer_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totaltransferstaff ? en2mm($totaltransferstaff) :'-'}}
                                </td>
                                @php
                                $highleftstaff=$high_left_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $highleftstaff ? en2mm($highleftstaff):'-'}}</td>
                                @php
                                $lowleftstaff=$low_left_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $lowleftstaff ? en2mm($lowleftstaff):'-'}}</td>
                                @php
                                $totalleftstaff=$total_left_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalleftstaff ? en2mm($totalleftstaff) : '-'}}</td>
                            </tr>
                            <tr class="font-bold">

                                <td class="border border-black text-center p-2"></td>
                                <td class="border border-black text-center p-2"></td>
                                @php
                                $highstaff2 =$high_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $highstaff2 ? en2mm($highstaff2) : '-'}}</td>
                                @php
                                $lowstaff2 =$low_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $lowstaff2 ? en2mm($lowstaff2):'-'}}</td>
                                @php
                                $highlowstaff2=$high_staffs + $low_staffs
                                @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $highlowstaff2 ? en2mm($highlowstaff2) : '-'}}</td>
                                   @php
                                   $totalhighreducedstaff1=$high_reduced_staffs->where('retire_type_id', 1)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $totalhighreducedstaff1 ? en2mm($totalhighreducedstaff1):'-'}}</td>
                                   @php
                                   $totallowreducedstaff1=$low_reduced_staffs->where('retire_type_id', 1)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $totallowreducedstaff1 ? en2mm($totallowreducedstaff1):'-'}}</td>
                                   @php
                                   $totalhighreducedstaff2 =$high_reduced_staffs->where('retire_type_id', 2)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totalhighreducedstaff2 ? en2mm($totalhighreducedstaff2):'-'}}</td>
                                    @php
                                    $totallowreducedstaff2=$low_reduced_staffs->where('retire_type_id', 2)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totallowreducedstaff2 ? en2mm($totallowreducedstaff2) : '-'}}</td>
                                    @php
                                    $totalhighreducedstaff3=$high_reduced_staffs->where('retire_type_id', 4)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totalhighreducedstaff3 ? en2mm($totalhighreducedstaff3): '-'}}</td>
                                    @php
                                    $totallowreducedstaff3=$low_reduced_staffs->where('retire_type_id', 4)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totallowreducedstaff3 ? en2mm($totallowreducedstaff3):'-'}}</td>
                                    @php
                                    $totalhighreducedstaff4 =$high_reduced_staffs->where('retire_type_id', 5)->count()
                                    @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $totalhighreducedstaff4 ? en2mm($totalhighreducedstaff4):'-'}}</td>
                                   @php
                                   $totallowreducedstaff4=$low_reduced_staffs->where('retire_type_id', 5)->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                   {{ $totallowreducedstaff4 ? en2mm($totallowreducedstaff4):'-'}}</td>
                                   @php
                                   $totalreducedstaff2=$total_reduced_staffs->count()
                                   @endphp
                                <td class="border border-black text-center p-2">
                                    {{ $totalreducedstaff2 ? en2mm($totalreducedstaff2):'-' }}</td>
                                    @php
                                    $totalhighnewstaff=$high_new_staffs
                                    @endphp
                                <td class="border border-black text-center p-2">{{ $totalhighnewstaff ? en2mm($totalhighnewstaff):'-'}}</td>
                                @php
                                    $totallownewstaff=$low_new_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totallownewstaff ? en2mm($totallownewstaff):'-'}}</td>
                                @php
                                $totalnewstaff2=$total_new_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalnewstaff2 ? en2mm($totalnewstaff2):'-'}}</td>
                                @php
                                $totalhighleavestaff=$high_leave_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalhighleavestaff ? en2mm($totalhighleavestaff):'-'}}</td>
                                @php
                                $totallowleavestaff=$low_leave_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totallowleavestaff ? en2mm($totallowleavestaff):'-'}}</td>
                                @php
                                    $totalleavestaff2=$total_leave_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalleavestaff2 ? en2mm($totalleavestaff2):'-'}}</td>
                                @php
                                $totalhightransferstaff=$high_transfer_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalhightransferstaff ? en2mm($totalhightransferstaff) : '-'}}
                                </td>
                                @php
                                $totallowtransferstaff=$low_transfer_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totallowtransferstaff ? en2mm($totallowtransferstaff):'-'}}</td>
                                @php
                                $totaltransferstaff2=$totalhightransferstaff+$totallowtransferstaff
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totaltransferstaff2 ? en2mm($totaltransferstaff2) : '-'}}
                                </td>
                                @php
                                $totalhighleftstaff=$high_left_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalhighleftstaff ? en2mm($totalhighleftstaff):'-'}}</td>
                                @php
                                $totallowleftstaff=$low_left_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totallowleftstaff ? en2mm($totallowleftstaff):'-'}}</td>
                                @php
                                $totalleftstaff2=$total_left_staffs
                                @endphp
                                <td class="border border-black text-center p-2">{{ $totalleftstaff2 ? en2mm($totalleftstaff2):'-'}}</td>
                            </tr>
                        </tbody>
                    </table>


                </div>
                <br>
            </div>

        </div>
    </div>
</div>

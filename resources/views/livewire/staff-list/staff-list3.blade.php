<div class="w-full p-2">
    {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
    <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
    {{-- <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button> --}}
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <h2 class="font-semibold text-center">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုးဦးစီးဌာန</h2>

            <h2 class="font-semibold text-center">အရာထမ်း၊ အမှုထမ်း ကျား/မ စာရင်း(အချုပ်)</h2>
          <h1 class=" text-end">
            {{getTdyDateInMyanmarYearMonthDay(2)}}
          </h1>
            <table class="md:w-full">
                <thead>
                    <tr>
                    <th class="border border-black text-center p-2">စဉ်</th>
                    <th class="border border-black text-center p-2">ရာထူးအမည်</th>
                    <th class="border border-black text-center p-2">ကျား</th>
                    <th class="border border-black text-center p-2">မ</th>
                    <th class="border border-black text-center p-2">စုစုပေါင်း</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($first_ranks as $rank)
                        <tr>
                            <td class="border border-black text-center p-2">
                                {{en2mm(++$count) }}
                                 </td>
                            <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                            @php
                            $retireMale = $staff->where('current_rank_id', $rank->id)->where('gender_id', 1)->whereNotNull('retire_type_id')->count();

                            $malestaff = $rank->staffs->where('gender_id', 1)->count();
                            $malestaffcount1 = $malestaff - $retireMale;
                            @endphp
                            <td class="border border-black text-center p-2">{{ $malestaffcount1 ? en2mm($malestaffcount1):'-' }}</td>
                            @php
                            $retireFemale = $staff->where('current_rank_id', $rank->id)->where('gender_id', 2)->whereNotNull('retire_type_id')->count();
                            $femalestaff = $rank->staffs->where('gender_id', 2)->count();
                            $femalestaffcount1 = $femalestaff - $retireFemale;
                            @endphp
                            <td class="border border-black text-center p-2">{{ $femalestaffcount1 ? en2mm($femalestaffcount1): '-' }}</td>
                            @php
                            // $totalstaffcount1 = $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count()
                            $totalstaffcount1 = $malestaffcount1 + $femalestaffcount1
                            @endphp
                            <td class="border border-black text-center p-2">{{ $totalstaffcount1 ? en2mm($totalstaffcount1):'-' }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">အရာထမ်းပေါင်း</td>
                        @php
                        $totalOfficermalestaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->whereNull('retire_type_id')->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalOfficermalestaff ? en2mm($totalOfficermalestaff) :'-' }}
                        </td>
                        @php
                        $totalOfficerfemalestaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->whereNull('retire_type_id')->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{  $totalOfficerfemalestaff ? en2mm($totalOfficerfemalestaff):'-'}}
                        </td>
                        @php
                        // $totalOfficercount = $first_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count() - $rank->staffs->whereNotNull('retire_type_id')->count())
                        $totalOfficercount = $totalOfficermalestaff + $totalOfficerfemalestaff
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalOfficercount ? en2mm($totalOfficercount):'-' }}
                        </td>
                    </tr>
                    @foreach ($second_ranks as $rank)
                        <tr>
                            <td class="border border-black text-center p-2">
                                {{en2mm(++$count) }}
                            </td>
                            <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                            @php
                            $retireMale2 = $staff->where('current_rank_id', $rank->id)->where('gender_id', 1)->whereNotNull('retire_type_id')->count();
                            $malestaff2=$rank->staffs->where('gender_id', 1)->count();
                            $malestaffcount2 = $malestaff2 - $retireMale2;
                            @endphp

                            <td class="border border-black text-center p-2">{{ $malestaffcount2 ? en2mm($malestaffcount2) :'-'}}</td>
                            @php
                            $retireFemale2 = $staff->where('current_rank_id', $rank->id)->where('gender_id', 2)->whereNotNull('retire_type_id')->count();
                            $femalestaff2 = $rank->staffs->where('gender_id', 2)->count();
                            $femalestaffcount2 = $femalestaff2 - $retireFemale2;
                            @endphp
                            <td class="border border-black text-center p-2">{{ $femalestaffcount2 ? en2mm($femalestaffcount2) :'-' }}</td>
                            @php
                            // $Employeestaff = $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count()
                            $Employeestaff = $malestaffcount2 + $femalestaffcount2
                            @endphp
                            <td class="border border-black text-center p-2">{{  $Employeestaff ? en2mm($Employeestaff) :'-' }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">အမှုထမ်းပေါင်း</td>
                        @php
                        $totalEmployeemalestaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->whereNull('retire_type_id')->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalEmployeemalestaff ? en2mm($totalEmployeemalestaff):'-' }}
                        </td>
                        @php
                        $totalEmployeefemalestaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->whereNull('retire_type_id')->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $totalEmployeefemalestaff ? en2mm($totalEmployeefemalestaff) :'-' }}
                        </td>
                        @php
                        // $totalEmployestaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count())
                        $totalEmployestaff = $totalEmployeemalestaff + $totalEmployeefemalestaff
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{  $totalEmployestaff ?  en2mm( $totalEmployestaff) :'-' }}
                        </td>
                    </tr>
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">ပေါင်း</td>
                        @php
                        $finalmalestaff = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->whereNull('retire_type_id')->count())
                        // $finalmalefemalestaff = $totalOfficermalestaff + $totalEmployeemalestaff;
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $finalmalestaff ? en2mm($finalmalestaff):'' }}
                        </td>
                        @php
                        $finalfemalestaff = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->whereNull('retire_type_id')->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $finalfemalestaff ? en2mm($finalfemalestaff) :'-'}}
                        </td>
                        @php
                        // $finalmalefemalestaff = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count())
                        $finalmalefemalestaff = $finalmalestaff + $finalfemalestaff
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $finalmalefemalestaff ? en2mm($finalmalefemalestaff) :'-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">နေ့စား</td>
                        @php
                            $labourmaleStaff = $third_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $labourmaleStaff ? en2mm($labourmaleStaff) :'-' }}
                        </td>
                        @php
                        $labourfemaleStaff = $third_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $labourfemaleStaff ? en2mm($labourfemaleStaff) :'-' }}
                        </td>
                        @php
                        $labourmalefemaleStaff = $third_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count())
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $labourmalefemaleStaff ? en2mm($labourmalefemaleStaff) :'-' }}
                        </td>
                    </tr>
                </tbody>
              </table>
        </div>
    </div>
</div>


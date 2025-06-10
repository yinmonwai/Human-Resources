<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
            <br><br>
            {{-- <select class="  " wire:model.live='selectedDivisionId' id="">
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}">
                        {{ $division->name }}
                    </option>
                @endforeach
            </select>
            <br> --}}
            <x-select wire:model.live="selectedDivisionId" :values="$divisions" />

            <h1 class="font-bold text-center text-base mb-4">
<<<<<<< Updated upstream
                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
=======
                ရင်းနှီးမြှပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
>>>>>>> Stashed changes
                {{ getDivisionBy($selectedDivisionId)->name }}
                ကျားမအင်အားစာရင်း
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
                    @php
                        use App\Models\Rank;
                    @endphp
                    @php
                    $count=1;
                    @endphp
                    @foreach ($first_ranks as $rank)
                        @php
<<<<<<< Updated upstream
                             $male = $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
                                ->where('gender_id', 1)
                                ->whereNull('retire_type_id')
                                ->count();
                            $female = $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
                                ->where('gender_id', 2)
                                ->whereNull('retire_type_id')
                                ->count();
                            $total = $male + $female;

                            $includefirstRank = false;

                            if ($selectedDivisionId == 1) {
                                $includefirstRank = true;
                            } elseif ($rank->staffs->whereNotIn('current_rank_id', [1, 2])->isNotEmpty()) {
                                $includefirstRank = true;
                            }
                        @endphp

                        @if ($includefirstRank)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($count++) }}</td>
                                <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                                <td class="border border-black text-center p-2">{{ $male ? en2mm($male) : '-' }}</td>
                                <td class="border border-black text-center p-2">{{ $female ? en2mm($female) : '-' }}</td>
                                <td class="border border-black text-center p-2">{{ $total ? en2mm($total) : '-' }}</td>
=======
                            $male = $rank->staffs->where('current_division_id', 11)->where('gender_id', 1)->count();
                            $female = $rank->staffs->where('current_division_id', 11)->where('gender_id', 2)->count();
                            $total = $male + $female;
                        @endphp

                        @if ($total > 0)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                                <td class="border border-black text-center p-2">
                                    {{ $male ? en2mm($male) : '' }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $female ? en2mm($female) : '' }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $total ? en2mm($total) : '' }}
                                </td>
>>>>>>> Stashed changes
                            </tr>
                        @endif
                    @endforeach

<<<<<<< Updated upstream
                    {{-- First Rank Total --}}
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">စုစုပေါင်း အရာထမ်း</td>
                        @php
                        $OfficerMaleStaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $selectedDivisionId)->where('gender_id', 1)->whereNull('retire_type_id')->count());
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $OfficerMaleStaff ? en2mm($OfficerMaleStaff) :'-' }}
                        </td>
                        @php
                            $OfficerFemaleStaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $selectedDivisionId)->where('gender_id', 2)->whereNull('retire_type_id')->count());
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $OfficerFemaleStaff ? en2mm($OfficerFemaleStaff) : '-'}}
                        </td>
                        @php
                        $OfficerMaleFemaleStaff =$first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $selectedDivisionId)->whereIn('gender_id', [1, 2])->whereNull('retire_type_id')->count()); 
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $OfficerMaleFemaleStaff ? en2mm($OfficerMaleFemaleStaff) :'-' }}
                        </td>
                    </tr>
                       @php
                    $index=1;
                    @endphp
                    @foreach ($second_ranks as $rank)
                        @php
                             $male = $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
                                ->where('gender_id', 1)
                                ->whereNull('retire_type_id')
                                ->count();
                            $female = $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
                                ->where('gender_id', 2)
                                ->whereNull('retire_type_id')
                                ->count();
                            $total = $male + $female;

                            $includesecondRank = false;

                            if ($selectedDivisionId == 1) {
                                $includesecondRank = true;
                            } elseif ($rank->staffs->whereNotIn('current_rank_id', [1, 2])->isNotEmpty()) {
                                $includesecondRank = true;
                            }
                        @endphp

                        @if ($includesecondRank)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($index++) }}</td>
                                <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                                <td class="border border-black text-center p-2">{{ $male ? en2mm($male) : '-' }}</td>
                                <td class="border border-black text-center p-2">{{ $female ? en2mm($female) : '-' }}</td>
                                <td class="border border-black text-center p-2">{{ $total ? en2mm($total) : '-' }}</td>
                            </tr>
                        @endif
                    @endforeach
                    <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">စုစုပေါင်း အမှုထမ်း</td>
                        @php
                        $EmployeeMaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $selectedDivisionId)->where('gender_id', 1)->count());
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $EmployeeMaleStaff ? en2mm($EmployeeMaleStaff) :'-' }}
                        </td>
                        @php
                        $EmployeeFemaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $selectedDivisionId)->where('gender_id', 2)->count());
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $EmployeeFemaleStaff ? en2mm($EmployeeFemaleStaff):'-'}}
                        </td>
                        @php
                        $EmployeeMaleFemaleStaff =  $second_ranks->sum(
                                    fn($rank) => $rank->staffs->where('current_division_id', $selectedDivisionId)->whereIn('gender_id', [1, 2])->count(),
                    );
                        @endphp
                        <td class="border border-black text-center p-2">
                            {{ $EmployeeMaleFemaleStaff ? en2mm($EmployeeMaleFemaleStaff):'-' }}
                        </td>
                    </tr>
                   
                  

                    @php
                        $male = $third_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
                                ->where('gender_id', 1)
                                ->whereNull('retire_type_id')
                                ->count(),
                        );
                        $female = $third_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
                                ->where('gender_id', 2)
                                ->whereNull('retire_type_id')
                                ->count(),
                        );
                        $Labourtotal = $male + $female;
                    @endphp

                    @if ($Labourtotal > 0)
                        <tr>
                            <td class="border border-black text-center p-2">၁</td>
                            <td class="border border-black text-center p-2">နေ့စား</td>
                            <td class="border border-black text-center p-2">{{ $male ? en2mm($male):'-' }}</td>
                            <td class="border border-black text-center p-2">{{ $female ? en2mm($female):'-' }}</td>
                            <td class="border border-black text-center p-2">{{ $Labourtotal ? en2mm($Labourtotal):'-' }}</td>
                        </tr>
                    @endif
                      <tr>
                            <td class="border border-black text-center p-2">၂</td>
                            <td class="border border-black text-center p-2">လုပ်အားပေး</td>
                            <td class="border border-black text-center p-2">-</td>
                            <td class="border border-black text-center p-2">-</td>
                            <td class="border border-black text-center p-2">-</td>
                        </tr>
                         @php
                        $male = $first_second_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', $selectedDivisionId)
=======
                    {{-- <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">စုစုပေါင်း အရာထမ်း</td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 1)->count())) }}
                        </td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 2)->count())) }}
                        </td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 1)->count() + $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 2)->count())) }}
                        </td>
                    </tr> --}}
                    @foreach ($second_ranks as $rank)
                        @php
                            $male = $rank->staffs->where('current_division_id', 11)->where('gender_id', 1)->count();
                            $female = $rank->staffs->where('current_division_id', 11)->where('gender_id', 2)->count();
                            $total = $male + $female;
                        @endphp

                        @if ($total > 0)
                            <tr>
                                <td class="border border-black text-center p-2">
                                    {{ en2mm($loop->index + 1 + $first_ranks->count()) }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $rank->name }}</td>
                                <td class="border border-black text-center p-2">
                                    {{ $male ? en2mm($male) : '' }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $female ? en2mm($female) : '' }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $total ? en2mm($total) : '' }}
                                </td>
                            </tr>
                        @endif
                    @endforeach

                    {{-- <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">စုစုပေါင်း အမှုထမ်း</td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 1)->count())) }}
                        </td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 2)->count())) }}
                        </td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 1)->count() + $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 2)->count())) }}
                        </td>
                    </tr> --}}
                    @php
                        $male = $first_second_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', 11)
>>>>>>> Stashed changes
                                ->where('gender_id', 1)
                                ->whereNull('retire_type_id')
                                ->count(),
                        );
                        $female = $first_second_ranks->sum(
                            fn($rank) => $rank->staffs
<<<<<<< Updated upstream
                                ->where('current_division_id', $selectedDivisionId)
=======
                                ->where('current_division_id', 11)
>>>>>>> Stashed changes
                                ->where('gender_id', 2)
                                ->whereNull('retire_type_id')
                                ->count(),
                        );
                        $total = $male + $female;
                    @endphp

                    @if ($total > 0)
                        <tr class="font-bold">
                            <td class="border border-black text-center p-2"></td>
<<<<<<< Updated upstream
                            <td class="border border-black text-center p-2">စုစုပေါင်းဝန်ထမ်းဦးရေ</td>
                            <td class="border border-black text-center p-2">{{ $male ? en2mm($male):'-' }}</td>
                            <td class="border border-black text-center p-2">{{ $female ? en2mm($female) :'-' }}</td>
                            <td class="border border-black text-center p-2">{{ $total ? en2mm($total) :'-' }}</td>
                        </tr>
                    @endif
=======
                            <td class="border border-black text-center p-2">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2">{{ $male ? en2mm($male) : '' }}</td>
                            <td class="border border-black text-center p-2">{{ $female ? en2mm($female) : '' }}</td>
                            <td class="border border-black text-center p-2">{{ en2mm($total) }}</td>
                        </tr>
                    @endif

                    @php
                        $male = $third_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', 11)
                                ->where('gender_id', 1)
                                ->count(),
                        );
                        $female = $third_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', 11)
                                ->where('gender_id', 2)
                                ->count(),
                        );
                        $Labourtotal = $male + $female;
                    @endphp

                    @if ($Labourtotal > 0)
                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2">နေ့စား</td>
                            <td class="border border-black text-center p-2">{{ en2mm($male) }}</td>
                            <td class="border border-black text-center p-2">{{ en2mm($female) }}</td>
                            <td class="border border-black text-center p-2">{{ en2mm($total) }}</td>
                        </tr>
                    @endif

                    {{-- <tr class="font-bold">
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">စုစုပေါင်း ဝန်ထမ်းဦးရေ</td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($all_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 1)->count())) }}
                        </td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($all_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 2)->count())) }}
                        </td>
                        <td class="border border-black text-center p-2">
                            {{ en2mm($all_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 1)->count() + $rank->staffs->where('current_division_id',
                            11)->where('gender_id', 2)->count())) }}
                        </td>
                    </tr> --}}
>>>>>>> Stashed changes
                </tbody>
            </table>
        </div>
    </div>
</div>

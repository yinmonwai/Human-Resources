<div class="w-full">
    {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button>
    <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
    <br><br> --}}<br>
    <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
    <br><br>
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <h1 class="font-bold text-center text-sm mb-3">ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
            </h1>
            <h1 class="font-bold text-center text-sm mb-3">{{ en2mm($selectedFinancialYear) }} ခု၊ ဘဏ္ဍာရေးနှစ်လစာ
            </h1>
            <div class="w-48">
                <select wire:model.live="selectedFinancialYear"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">ဘဏ္ဍာရေးနှစ်ရွေးပါ </option>
                    @foreach ($financialYears as $year)
                        <option value="{{ $year['display'] }}">{{ $year['display'] }}</option>
                    @endforeach
                </select>
            </div><br><br>
            <table class="md:w-full">
                <thead>
                    <tr>
                        <th class="border border-black text-center p-2">စဥ်</th>
                        <th class="border border-black text-center p-2">GivenName</th>
                        <th class="border border-black text-center p-2">ရာထူး</th>
                        <th class="border border-black text-center p-2">April</th>
                        <th class="border border-black text-center p-2">May</th>
                        <th class="border border-black text-center p-2">June</th>
                        <th class="border border-black text-center p-2">July</th>
                        <th class="border border-black text-center p-2">August</th>
                        <th class="border border-black text-center p-2">September</th>
                        <th class="border border-black text-center p-2">October</th>
                        <th class="border border-black text-center p-2">November</th>
                        <th class="border border-black text-center p-2">December</th>
                        <th class="border border-black text-center p-2">January</th>
                        <th class="border border-black text-center p-2">February</th>
                        <th class="border border-black text-center p-2">March</th>
                        <th class="border border-black text-center p-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($selectedFinancialYear)

                        @php
                            $total_salary1 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );

                            $grouped_salaries = $first_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp

                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary1 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalfirstStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthNum)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthNum]) }}</td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary1) }}</td>
                        </tr>


                        @php
                            $total_salary2 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $second_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary2 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach

                        {{-- Totals Row --}}
                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalsecondStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary2) }}</td>
                        </tr>

                        @php
                            $total_salary3 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $third_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary3 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach

                        {{-- Totals Row --}}
                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalthirdStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary3) }}</td>
                        </tr>






                        @php
                            $total_salary4 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $fourth_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary4 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalfourthStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary4) }}</td>
                        </tr>


                      
                        @php
                            $total_salary5 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $five_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary5 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalfiveStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary5) }}</td>
                        </tr>

                        @php
                            $total_salary6 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $six_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary5 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalsixStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary6) }}</td>
                        </tr>

                      
                    @php
                    // Initialize totals
                    $totalOfficerStaff = 0;
                    $totalOfficerSalary = 0;
                    
                    // Initialize monthly totals with zero for each month (04 to 03)
                    $monthly_totals = array_fill_keys(
                        ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                        0,
                    );
                    
                    // Add all staff totals for all months
                    $totalOfficerStaff +=
                        $totalfirstStaff +
                        $totalsecondStaff +
                        $totalthirdStaff +
                        $totalfourthStaff +
                        $totalfiveStaff +
                        $totalsixStaff;
                    
                    // Add all salary totals for all months
                    $totalOfficerSalary +=
                        $total_salary1 +
                        $total_salary2 +
                        $total_salary3 +
                        $total_salary4 +
                        $total_salary5 +
                        $total_salary6;
                    
                        $grouped_salaries = $first_salaries->merge($second_salaries)
    ->merge($third_salaries)
    ->merge($fourth_salaries)
    ->merge($five_salaries)
    ->merge($six_salaries)
    ->groupBy(fn($salary) => $salary->staff->id . '-' . $salary->rank->id);

                    
                  
                    foreach ($grouped_salaries as $group) {
                        foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $num) {

                            $salary = $group->firstWhere(
                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                            );
                    
                            if ($salary) {
                                $monthly_totals[$num] += $salary->actual_salary;
                            }
                        }
                    }
                    @endphp
                    
                    <tr>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2 font-bold">အရာထမ်း</td>
                    
                       
                        <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalOfficerStaff) }}</td>
                    
                                             @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                            <td class="border border-black text-center p-2 font-bold">
                               
                                {{ en2mm($monthly_totals[$monthKey]) }}
                            </td>
                        @endforeach
                        <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalOfficerSalary) }}</td>
                    </tr>
                    
                


                        
                        @php
                            $total_salary7 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $seven_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary7 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalsevenStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary7) }}</td>
                        </tr>

                     
                        @php
                            $total_salary8 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $eight_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary8 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totaleightStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary8) }}</td>
                        </tr>

                     
                        @php
                            $total_salary9 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $nine_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary9 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalnineStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary9) }}</td>
                        </tr>

                     

                        @php
                            $total_salary10 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $ten_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary10 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totaltenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary10) }}
                            </td>
                        </tr>

                       

                        @php
                            $total_salary11 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $eleven_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary11 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalelevenStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary11) }}
                            </td>
                        </tr>

                        {{-- @php
            $total_salary12 = 0;
            $grouped_salaries = $twelve_salaries->groupBy(
                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
            );
        @endphp

        @foreach ($grouped_salaries as $group)
            <tr>
                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                @php $row_salary = 0; @endphp

                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                    <td class="border border-black text-center p-2">
                        @php
                            $salary = $group->firstWhere(
                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                            );
                        @endphp
                        @if ($salary)
                            {{ en2mm($salary->actual_salary) }}
                            @php
                                $row_salary += $salary->actual_salary;
                                $total_salary12 += $salary->actual_salary;
                            @endphp
                        @else
                            -
                        @endif
                    </td>
                @endforeach

                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
            </tr>
        @endforeach

        <tr>
            <td class="border border-black text-center p-2"></td>
            <td class="border border-black text-center p-2 font-bold"></td>
            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totaltwelveStaff) }}</td>

            @for ($i = 0; $i < 12; $i++)
                <td class="border border-black text-center p-2"></td>
            @endfor

            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary12) }}</td>

        </tr> --}}

                        @php
                            $total_salary12 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $twelve_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary12 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totaltwelveStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary12) }}
                            </td>
                        </tr>

                        {{-- @php
        $total_salary13 = 0;
        $grouped_salaries = $thirteen_salaries->groupBy(
            fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
        );
    @endphp

    @foreach ($grouped_salaries as $group)
        <tr>
            <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
            <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
            <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

            @php $row_salary = 0; @endphp

            @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                <td class="border border-black text-center p-2">
                    @php
                        $salary = $group->firstWhere(
                            fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                        );
                    @endphp
                    @if ($salary)
                        {{ en2mm($salary->actual_salary) }}
                        @php
                            $row_salary += $salary->actual_salary;
                            $total_salary13 += $salary->actual_salary;
                        @endphp
                    @else
                        -
                    @endif
                </td>
            @endforeach

            <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
        </tr>
    @endforeach --}}

                        {{-- <tr>
        <td class="border border-black text-center p-2"></td>
        <td class="border border-black text-center p-2 font-bold"></td>
        <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalthirteenStaff) }}</td>

        @for ($i = 0; $i < 12; $i++)
            <td class="border border-black text-center p-2"></td>
        @endfor

        <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary13) }}</td>

    </tr> --}}
                        @php
                            $total_salary13 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $thirteen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary13 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totalthirteenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary13) }}
                            </td>
                        </tr>


                        {{-- @php
        $total_salary14 = 0;
        $grouped_salaries = $fourthteen_salaries->groupBy(
            fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
        );
    @endphp

    @foreach ($grouped_salaries as $group)
        <tr>
            <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
            <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}</td>
            <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}</td>

            @php $row_salary = 0; @endphp

            @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                <td class="border border-black text-center p-2">
                    @php
                        $salary = $group->firstWhere(
                            fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                        );
                    @endphp
                    @if ($salary)
                        {{ en2mm($salary->actual_salary) }}
                        @php
                            $row_salary += $salary->actual_salary;
                            $total_salary14 += $salary->actual_salary;
                        @endphp
                    @else
                        -
                    @endif
                </td>
            @endforeach

            <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}</td>
        </tr>
    @endforeach

    <tr>
        <td class="border border-black text-center p-2"></td>
        <td class="border border-black text-center p-2 font-bold"></td>
        <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalfourthteenStaff) }}</td>

        @for ($i = 0; $i < 12; $i++)
            <td class="border border-black text-center p-2"></td>
        @endfor

        <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary14) }}</td>

    </tr> --}}

                        @php
                            $total_salary14 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $fourthteen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary14 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totalfourthteenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary14) }}
                            </td>
                        </tr>



                        @php
                            $total_salary15 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $fifthteen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary15 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totalfifthteenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary15) }}
                            </td>
                        </tr>



                        @php
                            $total_salary16 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $sixteen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary16 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalsixteenStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary16) }}
                            </td>
                        </tr>





                        @php
                            $total_salary17 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $seventeen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary17 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totalseventeenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary17) }}
                            </td>
                        </tr>



                        @php
                            $total_salary18 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $eighteen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary18 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totaleighteenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary18) }}
                            </td>
                        </tr>



                        @php
                            $total_salary19 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $nineteen_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary19 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totalnineteenStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary19) }}
                            </td>
                        </tr>



                        @php
                            $total_salary20 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $twenty_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary20 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totaltwentyStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary20) }}
                            </td>
                        </tr>


                        @php
                            $total_salary21 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $twentyone_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary21 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totaltwentyoneStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary21) }}
                            </td>
                        </tr>

                     

                        @php
                            $total_salary22 = 0;
                            $monthly_totals = array_fill_keys(
                                ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                                0,
                            );
                            $grouped_salaries = $twentytwo_salaries->groupBy(
                                fn($salary) => $salary->staff->id . '-' . $salary->rank->id,
                            );
                        @endphp

                        @foreach ($grouped_salaries as $group)
                            <tr>
                                <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                                <td class="border border-black text-center p-2">{{ $group->first()->staff->name }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $group->first()->rank->name }}
                                </td>

                                @php $row_salary = 0; @endphp

                                @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                    <td class="border border-black text-center p-2">
                                        @php
                                            $salary = $group->firstWhere(
                                                fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                            );
                                        @endphp
                                        @if ($salary)
                                            {{ en2mm($salary->actual_salary) }}
                                            @php
                                                $row_salary += $salary->actual_salary;
                                                $total_salary22 += $salary->actual_salary;
                                                $monthly_totals[$num] += $salary->actual_salary;
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach

                                <td class="border border-black text-center p-2 font-bold">{{ en2mm($row_salary) }}
                                </td>
                            </tr>
                        @endforeach


                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း</td>
                            <td class="border border-black text-center p-2 font-bold">
                                {{ en2mm($totaltwentytwoStaff) }}</td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($total_salary22) }}
                            </td>
                        </tr>

                       
                        @php
                        // Initialize totals
                        $totalEmployeeStaff = 0;
                        $totalEmployeeSalary = 0;
                        
                        // Initialize monthly totals with zero for each month (04 to 03)
                        $monthly_totals = array_fill_keys(
                            ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                            0,
                        );
                        $totalEmployeeStaff +=
                            $totalsevenStaff +
                            $totaleightStaff +
                            $totalnineStaff +
                            $totaltenStaff +
                            $totalelevenStaff +
                             +$totaltwelveStaff + $totalthirteenStaff + $totalfourthteenStaff+$totalfifthteenStaff+$totalsixteenStaff+$totalseventeenStaff+$totaleighteenStaff+$totalnineteenStaff+$totaltwentyStaff+$totaltwentyoneStaff+$totaltwentytwoStaff;
                        
                        // Add all salary totals for all months
                        $totalEmployeeSalary +=
                            $total_salary7 +
                            $total_salary8 +
                            $total_salary9 +
                            $total_salary10 +
                            $total_salary11 +
                            $total_salary12+$total_salary13+$total_salary14+$total_salary15+$total_salary16+$total_salary17+$total_salary18+$total_salary19+$total_salary20+$total_salary21+$total_salary22;
                        
                            $grouped_salaries = $seven_salaries->merge($eight_salaries) ->merge($nine_salaries)->merge($ten_salaries)->merge($eleven_salaries)->merge($twelve_salaries)->merge($thirteen_salaries)->merge($fourthteen_salaries)->merge($fifthteen_salaries)->merge($sixteen_salaries)->merge($seventeen_salaries)->merge($eighteen_salaries)->merge($nineteen_salaries)->merge($twenty_salaries)->merge($twentyone_salaries)->merge($twentytwo_salaries)->groupBy(fn($salary) => $salary->staff->id . '-' . $salary->rank->id);
                      
                        foreach ($grouped_salaries as $group) {
                            foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $num) {
    
                                $salary = $group->firstWhere(
                                    fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                );
                        
                                if ($salary) {
                                    $monthly_totals[$num] += $salary->actual_salary;
                                }
                            }
                        }
                        @endphp
                        
                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">အမှုထမ်း</td>
                        
                           
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalEmployeeStaff) }}</td>
                        
                                                 @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                   
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalEmployeeSalary) }}</td>
                        </tr>

                        @php
                            $totalFinalStaff = 0;
                            $totalFinalSalary = 0;
                        @endphp

                        @php
                            $totalFinalStaff += $totalOfficerStaff + $totalEmployeeStaff;
                            $totalFinalSalary += $totalOfficerSalary + $totalEmployeeSalary;

                            $monthly_totals = array_fill_keys(
                            ['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'],
                            0,
                        );
                        
                        
                            $grouped_salaries =  $first_salaries->merge($second_salaries)->merge($third_salaries)->merge($fourth_salaries)->merge($five_salaries)->merge($six_salaries)->merge($seven_salaries)->merge($eight_salaries) ->merge($nine_salaries)->merge($ten_salaries)->merge($eleven_salaries)->merge($twelve_salaries)->merge($thirteen_salaries)->merge($fourthteen_salaries)->merge($fifthteen_salaries)->merge($sixteen_salaries)->merge($seventeen_salaries)->merge($eighteen_salaries)->merge($nineteen_salaries)->merge($twenty_salaries)->merge($twentyone_salaries)->merge($twentytwo_salaries)->groupBy(fn($salary) => $salary->staff->id . '-' . $salary->rank->id);
                      
                        foreach ($grouped_salaries as $group) {
                            foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $num) {
    
                                $salary = $group->firstWhere(
                                    fn($s) => \Carbon\Carbon::parse($s->salary_month)->format('m') === $num,
                                );
                        
                                if ($salary) {
                                    $monthly_totals[$num] += $salary->actual_salary;
                                }
                            }
                        }



                        @endphp

                        <tr>
                            <td class="border border-black text-center p-2"></td>
                            <td class="border border-black text-center p-2 font-bold">စုစုပေါင်း(အမှုထမ်း+အရာထမ်း)</td>
                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalFinalStaff) }}
                            </td>

                            @foreach (['04', '05', '06', '07', '08', '09', '10', '11', '12', '01', '02', '03'] as $monthKey)
                                <td class="border border-black text-center p-2 font-bold">
                                    {{ en2mm($monthly_totals[$monthKey]) }}
                                </td>
                            @endforeach

                            <td class="border border-black text-center p-2 font-bold">{{ en2mm($totalFinalSalary) }}
                            </td>
                        </tr>
                    @endif

                </tbody>
            </table>
        </div>
    </div>
</div>

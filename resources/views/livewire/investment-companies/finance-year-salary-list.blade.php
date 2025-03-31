<div class="w-full">
    {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button>
    <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
    <br><br> --}}
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <h1 class="font-bold text-center text-sm mb-3">ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
            </h1>
            <h1 class="font-bold text-center text-sm mb-3">{{en2mm($selectedFinancialYear)}} ခု၊ ဘဏ္ဍာရေးနှစ်လစာ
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
                    @php $total_salary = 0; @endphp
                    @foreach ($first_salaries as $salary)
                        <tr>
                            <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black text-center p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black text-center p-2">{{ $salary->rank->name }}</td>
                            @php $row_salary = 0; @endphp
                            @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                <td class="border border-black text-center p-2">
                                    @if (\Carbon\Carbon::parse($salary->salary_month)->format('m') == $num)
                                        {{ en2mm($salary->actual_salary) }}
                                        @php
                                            $row_salary += $salary->actual_salary;
                                            $total_salary += $salary->actual_salary;
                                        @endphp
                                    @endif
                                </td>
                            @endforeach
                            <td class="border border-black text-center p-2">{{ en2mm($total_salary) }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">{{ en2mm($totalfirstStaff) }}</td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                    </tr>

                    @php $total_salary = 0; @endphp
                    @foreach ($second_salaries as $salary)
                        <tr>
                            <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black text-center p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black text-center p-2">{{ $salary->rank->name }}</td>
                            @php $row_salary = 0; @endphp
                            @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                <td class="border border-black text-center p-2">
                                    @if (\Carbon\Carbon::parse($salary->salary_month)->format('m') == $num)
                                        {{ en2mm($salary->actual_salary) }}
                                        @php
                                            $row_salary += $salary->actual_salary;
                                            $total_salary += $salary->actual_salary;
                                        @endphp
                                    @endif
                                </td>
                            @endforeach
                            <td class="border border-black text-center p-2">{{ en2mm($total_salary) }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">{{ en2mm($totalsecondStaff) }}</td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                    </tr>
                    @php $total_salary = 0; @endphp
                    @foreach ($third_salaries as $salary)
                        <tr>
                            <td class="border border-black text-center p-2">{{ en2mm($loop->index + 1) }}</td>
                            <td class="border border-black text-center p-2">{{ $salary->staff->name }}</td>
                            <td class="border border-black text-center p-2">{{ $salary->rank->name }}</td>
                            @php $row_salary = 0; @endphp
                            @foreach (['04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December', '01' => 'January', '02' => 'February', '03' => 'March'] as $num => $month)
                                <td class="border border-black text-center p-2">
                                    @if (\Carbon\Carbon::parse($salary->salary_month)->format('m') == $num)
                                        {{ en2mm($salary->actual_salary) }}
                                        @php
                                            $row_salary += $salary->actual_salary;
                                            $total_salary += $salary->actual_salary;
                                        @endphp
                                    @endif
                                </td>
                            @endforeach
                            <td class="border border-black text-center p-2">{{ en2mm($total_salary) }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2">{{ en2mm($totalthirdStaff) }}</td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                        <td class="border border-black text-center p-2"></td>
                    </tr>
                </tbody>

            </table>
        </div>
    </div>
</div>

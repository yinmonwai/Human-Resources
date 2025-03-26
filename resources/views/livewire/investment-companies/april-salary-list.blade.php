<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button>
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
            <br><br> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <h1 class="font-bold text-center text-sm mb-2">
                ရင်းနှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>{{ $budgetYear ?? '' }} ဘဏ္ဍာရေးနှစ်</h1>
            <h2 class="font-bold text-center text-sm mb-2">ရန်ကုန်ရုံးချုပ်ရှိဝန်ထမ်းများ၏ {{ $monthName }} လစာရင်း
                {{-- {{ \Carbon\Carbon::parse($month)->translatedFormat('F')}} --}}
                <br><br>
                <input type="Month" wire:model.live='selectedMonth' :values="selectedMonth" class="mb-4">
                <table class="md:w-full font-bold text-sm mb-4">
                    <thead>
                        <tr>
                            <th rowspan="2" class="border border-black text-center p-2">စဉ်</th>
                            <th rowspan="2" class="border border-black text-center p-2">အမည်</th>
                            <th rowspan="2" class="border border-black text-center p-2">ဌာန</th>
                            <th rowspan="2" class="border border-black text-center p-2">ရာထူး</th>
                            <th rowspan="2" class="border border-black text-center p-2">မူရင်းလစာ</th>
                            <th rowspan="2" class="border border-black text-center p-2">ခွင့်လစာ<br>တောက်ဖြတ်ငွေ</th>
                            <th rowspan="2" class="border border-black text-center p-2">လစာပေးငွေ</th>
                            <th rowspan="2" class="border border-black text-center p-2">ဝင်ငွေခွန်</th>
                            <th rowspan="2" class="border border-black text-center p-2">အသက်အာမခံကြေး</th>
                            <th rowspan="2" class="border border-black text-center p-2">၂လစာချေးငွေဖြတ်တောက်ငွေ</th>

                            <th rowspan="2" class="border border-black text-center p-2">လစာ‌ပေးငွေ</th>
                            <th rowspan="2" class="border border-black text-center p-2">အပိုထောက်ပံ့ငွေ</th>
                            <th rowspan="2" class="border border-black text-center p-2">ထောက်ပံ့ငွေ+လစာ</th>
                            <th rowspan="2" class="border border-black text-center p-2">လက်မှတ်</th>
                            <th rowspan="2" class="border border-black text-center p-2">မှတ်ချက်</th>

                        </tr>

                    </thead>
                    <tbody>

                        <div class="w-48">
                            <select wire:model.live="divisionId"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="" style="color: grey;">ဌာနခွဲများအားလုံး</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>

        </div><br>

        @foreach ($salaries as $salary)
            @php
                $baseSalary = 0;
                $actualSalary = 0;
            @endphp
            @php
                $baseSalary = $salary->current_salary - $salary->deduction;

                //  dd($baseSalary);
                $actualSalary = $baseSalary - $salary->deduction_tax - $salary->deduction_insurance;
                //  dd($actualSalary);
            @endphp
            <tr>
                <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                <td class="border border-black p-2">{{ $salary->staff->name?? '' }}</td>
                <td class="border border-black p-2">{{ $salary->division?->name }}</td>
                <td class="border border-black p-2">{{ $salary->rank->name }}</td>
                <td class="border border-black p-2">{{ en2mm($salary->current_salary) }}</td>
                <td class="border border-black p-2">{{ en2mm($salary->deduction) }}</td>
                <td class="border border-black p-2">{{ en2mm(en2mm($baseSalary)) }}</td>
                <td class="border border-black p-2">{{ en2mm($salary->deduction_tax) }}</td>
                <td class="border border-black p-2">{{ en2mm($salary->deduction_insurance) }}</td>
                <td class="border border-black p-2"></td>
                <td class="border border-black p-2">{{ en2mm($actualSalary) }}</td>
                <td class="border border-black p-2">{{ en2mm($salary->addition) }}</td>
                <td class="border border-black p-2">{{ en2mm($actualSalary + $salary->addition) }}</td>
                <td class="border border-black p-2"></td>
                <td class="border border-black p-2"></td>
            </tr>
        @endforeach

        </tbody>
        </table>
    </div>
</div>
</div>

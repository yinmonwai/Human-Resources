@php
    use Carbon\Carbon;
@endphp
<div class=" h-[83vh] overflow-y-auto w-full px-3 ">
    <div class="flex space-x-4 fixed bg-[#f6f3f3] w-screen p-5">
        <button wire:click="changeCurrentPage(1)"
            class="px-4 py-2 bg-blue-500 text-white font-medium rounded-lg shadow hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400 @if ($currentPage == 1) bg-blue-600 @endif">
            စာကြမ်း
        </button>

        <button wire:click="changeCurrentPage(2)"
            class="px-4 py-2 bg-blue-500 text-white font-medium rounded-lg shadow hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400 @if ($currentPage == 2) bg-blue-600 @endif">
            form
        </button>
    </div>

    @if ($currentPage == 1)
        <div class=" mx-auto p-6 bg-white border border-gray-300 shadow-md w-full h-[83vh] overflow-y-auto mt-16">
            <x-primary-button type="button" wire:click="go_pdf({{$staff->id}})">PDF</x-primary-button>
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button><br> --}}
            <h1 class="text-center font-bold text-xl mb-4">Last Pay Certificate</h1>

            <div class="mb-2">
                <label class="block font-semibold">
                    Certificate of
                    {{-- {{ $staff->gender->id == 1 ? 'ဦး' : 'ဒေါ်' }} --}}
                    {{ $staff->name }}

                    ({{ $staff->currentRank->name ?? '' }} )

                </label>

                <p class="text-justify">
                    <span> of the {{ $staff->current_division->name }}<br>
                        proceeding on


                        သို့ ပြောင်းရွေ့တာဝန်ထမ်းဆောင်ခြင်း <br>to-


                        {{ $toDivisionName }}

                        {{-- ordered_date --}}
                        {{ en2mm($ordered_date) ?? '_________' }}
                        စာအမှတ်၊
                        ({{ en2mm($order_no) ?? '_________' }})
                    </span>
                </p>

            </div>



            <div class="mb-4">
                <p><strong>2.</strong> He has been paid up to-
                    {{-- till to date  --}}
                    {{ en2mm($paid_up_to_date) ?? '_________' }}
                    {{-- {{en2mm($paid_up_to_date) ?? '_________'}} --}}
                    <br> at the following rates:
                </p>
                <div class="flex justify-between mt-2">
                    <div class="w-1/2">
                        <label class="block font-semibold">Pay</label>

                    </div>
                    <div class="w-1/2">
                        <label class="block font-semibold">Particulars</label>
                        <p>................</p>
                        <p>................</p>
                    </div>
                    <div class="w-1/2 pl-4">
                        <label class="block font-semibold">Rate</label>
                        {{ en2mm($amount) ?? '_________' }} / -- ({{ $staff->payscale->name ?? '' }})<br>
                        {{ en2mm($actualAmount) ?? '_________' }} / -- ({{ ToMMKText($actualAmount) }} တိတိ)
                    </div>
                </div>
                <div class="flex justify-between mt-2">
                    <div class="w-1/2">
                        <label class="block font-semibold">Officiating Pay</label>

                    </div>
                    <div class="w-1/2">
                        <label class="block font-semibold">Particulars</label>
                        <p>................</p>

                    </div>
                    <div class="w-1/2 pl-4">
                        <label class="block font-semibold">Rate</label>
                        <p>.................</p>
                    </div>
                </div>
                <div class="flex justify-between mt-2">
                    <div class="w-1/2">
                        <label class="block font-semibold">Special Pay</label>

                    </div>
                    <div class="w-1/2">
                        <label class="block font-semibold">Particulars</label>
                        <p>................</p>

                    </div>
                    <div class="w-1/2 pl-4">
                        <label class="block font-semibold">Rate</label>
                        <p>.................</p>
                    </div>

                </div>

            </div>
            <div class="w-1/2">

                <p>
                    နိုင်ငံ့ဝန်ထမ်းထောက်ပံ့ကြေး
                    {{ en2mm(getStartOfMonth($staff->payUpToDate->last()?->paid_up_to_date)) }}
                    မှ

                    {{ en2mm($staff->payUpToDate->last()?->paid_up_to_date) }}
                    ထိ
                    {{ en2mm($actualaddition ?? '-') }}
                    အားထုတ်ပေးပြီးဖြစ်ပါသည်
                    <br>
                </p>
            </div>

            <div class="mb-4">
                <p><strong>3.</strong> He made over charge of the office of <span class="underline">
                        {{ $staff->current_division->name }}
                    </span><br> on the <span class="underline">နံနက်ပိုင်း
                    </span> noon of <span class="underline">
                        {{ en2mm(getNextDay($staff->payUpToDate->last()?->paid_up_to_date)) }}
                    </span>.</p>
            </div>

            <div class="mb-4">
                <p><strong>4.</strong> Recoveries are to be made from the pay of the Government servant as detailed on
                    the reverse.</p>
            </div>

            <div class="mb-4">
                <p><strong>5.</strong> He has been paid leave salary as detailed below. Deductions have been made as
                    noted on the reverse:</p>
                <div class="flex justify-between mt-2">
                    <div class="w-1/2">
                        <label class="block font-semibold">Officiating Pay</label>

                    </div>
                    <div class="w-1/2">
                        <label class="block font-semibold">Particulars</label>
                        <p>................</p>

                    </div>
                    <div class="w-1/2 pl-4">
                        <label class="block font-semibold">Rate</label>
                        <p>.................</p>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <p><strong>6.</strong> He is entitled to draw the following:
                    {{ en2mm($paid_up_to_date) }}
                    အထိ လစာထုတ် ပေးပြီး ဖြစ်ပါသည်</p>

            </div>
            <div class="mb-4">
                <p><strong>7.</strong>The details of the income-tax revocered from him up to the date from the beginning
                    of the current year are noted on the reverse.</p>

            </div>

            <div class="mb-4">
                <p><strong>7(a).</strong> He has taken <span>..........</span> days casual leave during the current
                    year.</p>
            </div>

            <div class="mb-4">
                <p><strong>8.</strong> He/I assumed charge of the office of <span>...................</span><br> on the
                    <span>.....................</span> noon of <span>..............</span>.</p>
            </div>

            <div class="flex justify-between mt-8">
                <div class="text-center">
                    <p>...................................</p>
                    <p class="font-semibold">(Signature)</p>
                    <p class="text-sm">(Designation)</p>
                </div>
                <div class="text-center">
                    <p>...................................</p>
                    <p class="font-semibold">(Signature of Head of Office/Gazetted Officer)</p>
                    <p class="text-sm">(Designation)</p>
                </div>
            </div>

            <h2 class="text-center font-bold text-xl mb-4">REVERSE</h2>
            <h3 class="text-center font-semibold mb-4">Details of Recoveries</h3>


            <div class="mb-2">
                <label class="block font-semibold">Nature of recovery
                    {{-- {{ $staff->gender->id == 1 ? 'ဦး' : 'ေဒါ်' }} / --}}
                    {{ $staff->name }}

                    ({{ $staff->current_rank->name ?? '' }} )
                </label>

                <p class="text-justify">
                    <span> Amount
                        K........................................................................................<br>To
                        be recovered in ........................... instalments.</span>
                </p>

            </div>



            <!-- Deductions Details -->
            <div class="mb-4">
                <p class="font-semibold text-center">Deductions made from leave salary</p>
            </div>
            <div class="flex justify-between mt-2">
                <div class="w-1/2">
                    <label class="block font-semibold">From</label>

                </div>
                <div class="w-1/2">
                    <label class="block font-semibold">to</label>
                </div>
                <div class="w-1/2 pl-4">
                    <label class="block font-semibold">on account of K</label>
                </div>
            </div>
            <div class="flex justify-between mt-2">
                <div class="w-1/2">
                    <label class="block font-semibold">From</label>

                </div>
                <div class="w-1/2">
                    <label class="block font-semibold">to</label>
                </div>
                <div class="w-1/2 pl-4">
                    <label class="block font-semibold">on account of K</label>
                </div>
            </div>
            <div class="flex justify-between mt-2">
                <div class="w-1/2">
                    <label class="block font-semibold">From</label>

                </div>
                <div class="w-1/2">
                    <label class="block font-semibold">to</label>
                </div>
                <div class="w-1/2 pl-4">
                    <label class="block font-semibold">on account of K</label>
                </div>
            </div>


            <!-- Pay and Deductions Table -->
            <div class="overflow-x-auto mb-6">
                <table class="w-full border border-gray-300">
                    <thead>
                        <tr class="bg-white">
                            <th class="border border-gray-300 p-2 text-center">Names of months</th>
                            <th class="border border-gray-300 p-2 text-center">Pay</th>
                            <th class="border border-gray-300 p-2 text-center">အပိုထောက်<br>
                                ပံ့ကြေး</th>
                            <th class="border border-gray-300 p-2 text-center">Gratuity, Fee, etc.</th>
                            <th class="border border-gray-300 p-2 text-center">Funds and other Deductions</th>
                            <th class="border border-gray-300 p-2 text-center">Amount of income-tax recovered</th>
                            <th class="border border-gray-300 p-2 text-center">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                            <tr>
                                <td class="border border-gray-300 p-2">
                                @foreach ($year as $y)
                                <div class="grid grid-cols-3 gap-2 mx-2 mb-2">
                                    <div class="text-lg">{{ Carbon::parse($y)->format('F')}}</div>
                                    <div class="text-lg"> - </div>
                                    <div class="text-lg">{{ Carbon::parse($y)->format('Y')}}</div>
                                </div>
                                @endforeach
                                <div class="grid grid-cols-3 gap-2 mx-2 mb-2">
                                    <div class="text-lg">{{ Carbon::parse($paid_up_to_date)->format('F')}}</div>
                                    <div class="text-lg"> - </div>
                                    <div class="text-lg">{{ Carbon::parse($paid_up_to_date)->format('Y')}}</div>
                                </div>
                            </td>
                            <td class="border border-gray-300 p-2">
                                @foreach ($actual_current_salary as $month => $salary)
                                <div class="text-lg text-center mb-2">{{ en2mm($salary ?? '-') }}</div>
                                @endforeach
                                <div class="text-lg text-center mb-2">{{ en2mm($actualAmount ?? '-') }}</div>
                            </td>

                            <td class="border border-gray-300 p-2">
                                @foreach ($addition as $month => $additions)
                                <div class="text-lg text-center mb-2">{{ en2mm($additions ?? '-') }}</div>
                                @endforeach
                                <div class="text-lg text-center mb-2">{{ en2mm($actualaddition ?? '-') }}</div>
                            </td>
                            <td class="border border-gray-300 p-2">
                                @foreach ($gratuity as $month => $gratuities)
                                <div class="text-lg text-center mb-2">{{ en2mm($gratuities ?? '-') }}</div>
                                @endforeach
                                <div class="text-lg text-center mb-2">{{ en2mm($actualgratuity ?? '-') }}</div>
                            </td>
                            <td class="border border-gray-300 p-2">
                                
                            </td>
                            <td class="border border-gray-300 p-2">
                                @foreach ($tax as $month => $taxs)
                                <div class="text-lg text-center mb-2">{{ en2mm($taxs ?? '-') }}</div>
                                @endforeach
                                <div class="text-lg text-center mb-2">{{ en2mm($actualTax ?? '-') }}</div>
                            </td>

                            <td class="border border-gray-300 p-2">
                                @foreach ($year as $y)
                                <div class="text-lg text-center mb-2">-</div>
                                @endforeach
                                <div class="text-md text-center mb-2">{{ en2mm($staff->payUpToDate->last()?->paid_up_to_date) ?? '_________' }} အထိလစာပေးပြီး</div>
                            </td>
                            </tr>
                       
                    </tbody>
                </table>
            </div>

            <!-- Instructions Section -->
            <div class="mt-6">
                <h3 class="font-semibold mb-2 text-center">INSTRUCTIONS</h3>
                <ol class="list-decimal list-inside space-y-2">
                    <li>If the Government servant is employed at Rangoon, the certificate should be given by the
                        Accountant-General, Burma. If elsewhere, by the Treasury Officer concerned.</li>

                    <li>If he has to pass through Rangoon in proceeding to duty in another province, the certificate
                        should be given by the officer-in-charge of the Treasury from which he last drew pay, and
                        countersigned by the Accountant-General, Burma.</li>

                    <li class="mt-2">Exception._As an exception to Rules (1) and (2) above, the last pay certificates
                        of non-gazette officers transferred from one province or circle of audit to another, or from one
                        place to another in the same province or circle of audit, may be given by the head of the
                        office, and need not be counter-signed by the Audit Officer concerned.</li>

                    <li class="mt-2">A Government servant who has drawn his leave salary in India should before
                        returning to duty obtain a last pay certificate from the Audit Officer by whom or within whose
                        jurisdiction his leave salary was last paid.</li>
                </ol>
            </div>
        </div>
    @else
        @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif        
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-[60%] p-4  h-[83vh] overflow-y-auto mx-auto mt-16">
        <h2 class="text-lg font-semibold mb-4 text-gray-500 dark:text-white font-arial uppercase">Last Pay Certificate
        </h2>
        <form wire:submit='submitForm'>
                    <div class="mb-4">
                        <label for="division_id" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">
                            ပြောင်းရွေ့တာဝန်ထမ်းဆောင်ခြင်း
                        </label>
                        <select name="division_id" wire:model='to_division_id'
                        class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}">
                                    {{ $division->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="ordered_date" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">Ordered Date</label>
                <x-date-select id="ordered_date" name="ordered_date" wire:model.live="ordered_date"
                class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required/>
                    </div>

                    <div class="mb-4">
                        <label for="order_no" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">Order Number</label>
                <input type="text" id="order_no" wire:model="order_no"
                class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" 
                    placeholder="Enter order number" required>
                    </div>

                    <div class="mb-4">
                        <label for="before_increment_from_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">transfer date</label>
                            <x-date-select id="transfer_date" name="transfer_date" wire:model.live="transfer_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required/>
                    </div>
                    <div class="mb-4">
                        <label for="before_increment_to_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">Paid Up To Date</label>
                            <x-date-select id="paid_up_to_date" name="paid_up_to_date" wire:model.live="paid_up_to_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required/>
                    </div>
                    <div class="mb-4">
                        <label for="previous_salary_before_increment_day"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">Amount</label>

                            <input type="number" id="amount" wire:model="amount"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required/>
                    </div>
            <div class="flex gap-5 mb-4">
                @if ($certificate == null)
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">
                    Save
                </button>
                @else
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">
                    Update
                </button>
                @endif
                <a href="{{ route('pdf_staff_report_last_pay_main',['staff_id' => $staff->id]) }}" wire:navigate>
                <button type="button"
                    class="font-arial bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</button></a>
            </div>
        </form>
    </div>
{{-- </div> --}}


    @endif

    <script>
        window.addEventListener('alert', event => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: event.detail.message,
                timer: 3000,
                showConfirmButton: false
            });
        });
    </script>
</div>

<div class="w-full">
<div class="overflow-x-auto  h-[95vh] overflow-y-auto">
    <br>
    {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
    <x-primary-button type="button" class="ml-5" wire:click="go_word()">WORD</x-primary-button>
      {{-- <x-primary-button type="button" class="ml-5" wire:click="go_excel()">Excel</x-primary-button>  --}}
   <br>
    <table class="w-full border-collapse border border-black mt-4 ml-5">
        
        <p class="text-center text-xl">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>ရာထူးအလိုက် အသက်အုပ်စုစာရင်း</p>
        <thead class="bg-white">
            <tr>
                <th class="border border-black p-2" rowspan="3">စဉ်</th>
                <th class="border border-black p-2" rowspan="3">ရာထူး</th>
                <th class="border border-black p-2" rowspan="3">ခန့်ပြီးအင်အား</th>
                <th class="border border-black p-2" rowspan="3">ကျား</th>
                <th class="border border-black p-2" rowspan="3">မ</th>
                <th class="border border-black p-2" colspan="5">အသက်အုပ်စု</th>
                <th class="border border-black p-2" colspan="2">မသန်စွမ်း</th>
            </tr>
            <tr>
                
                <th class="border border-black p-2" rowspan="2">၁၈ - ၃၀</th>
                <th class="border border-black p-2" rowspan="2">၃၁ - ၄၀</th>
                <th class="border border-black p-2" rowspan="2">၄၁ - ၅၀</th>
                <th class="border border-black p-2" rowspan="2">၅၁ - ၆၀</th>
                <th class="border border-black p-2" rowspan="2">၆၁ အထက်</th>
                <th class="border border-black p-2" rowspan="2">ကျား</th>
                <th class="border border-black p-2" rowspan="2">မ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payscales as $payscale)
{{-- 
            @php

            $retire = App\Models\Staff::where('payscale_id', $payscale->id)->whereNotNull('retire_type_id')->count();
            @endphp --}}
                <tr>
                    <td class="border border-black p-2">{{ en2mm($loop->index + 1) }}</td>
                    <td class="border border-black p-2">{{ $payscale->ranks[0]->name }}</td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->count()) }}</td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->where('gender_id', 1)->count()) }}</td>
                    <td class="border border-black p-2">{{ en2mm($payscale->staff->where('gender_id', 2)->count()) }}</td>
                    <td class="border border-black p-2">
                        {{ en2mm($payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 18 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 30
                        )->count()) }}
                    </td>

                    <td class="border border-black p-2">
                        {{ en2mm($payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 31 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 40
                        )->count()) }}
                    </td>
                    <td class="border border-black p-2">
                        {{ en2mm($payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 41 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 50
                        )->count()) }}
                    </td>
                    <td class="border border-black p-2">
                        {{ en2mm($payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 51 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 60
                        )->count()) }}
                    </td>
                    <td class="border border-black p-2">
                        {{ en2mm($payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 61
                        )->count()) }}
                    </td>
                    <td class="border border-black p-2"></td>
                    <td class="border border-black p-2"></td>
                </tr>
            @endforeach
            <tr>
                <td class="border border-black p-2 font-semibold" colspan="2">စုစုပေါင်း</td>
                <td class="border border-black p-2 font-semibold">{{ en2mm($payscales->sum(fn($payscale) => $payscale->staff->count())) }}</td>
                <td class="border border-black p-2 font-semibold">{{ en2mm($payscales->sum(fn($payscale) => $payscale->staff->where('gender_id', 1)->count())) }}</td>
                <td class="border border-black p-2 font-semibold">{{ en2mm($payscales->sum(fn($payscale) => $payscale->staff->where('gender_id', 2)->count())) }}</td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm(
                        $payscales->sum(fn($payscale) => $payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 18 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 30
                            )->count())
                    ) }}
                </td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm(
                        $payscales->sum(fn($payscale) => $payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 31 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 40
                            )->count())
                    ) }}
                </td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm(
                        $payscales->sum(fn($payscale) => $payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 41 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 50
                            )->count())
                    ) }}
                </td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm(
                        $payscales->sum(fn($payscale) => $payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 51 &&
                            \Carbon\Carbon::parse($staff->dob)->age <= 60
                            )->count())
                    ) }}
                </td>
                <td class="border border-black p-2 font-semibold">
                    {{ en2mm(
                        $payscales->sum(fn($payscale) => $payscale->staff->filter(fn($staff) =>
                            \Carbon\Carbon::parse($staff->dob)->age >= 61
                            )->count())
                    ) }}
                </td>
                <td class="border border-black p-2 font-semibold"></td>
                <td class="border border-black p-2 font-semibold"></td>
            </tr>
        </tbody>
    </table>
</div>
</div>
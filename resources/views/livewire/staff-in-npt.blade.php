<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            {{-- <x-primary-button type="button" wire:click="go_pdf()">PDF</x-primary-button> --}}
            {{-- <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
            <br><br> --}}
            <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button>
            <br><br>
            <h1 class="font-semibold text-base mb-1 text-center">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</h1>
            <h1 class="font-semibold text-base mb-1 text-center">
                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h1>
            <h2 class="font-semibold text-base mb-1 text-center">နေပြည်တော်တွင် တာဝန်ထမ်းဆောင်လျက်ရှိသည့် ဝန်ထမ်းအင်အားစာရင်း
            </h2>

            <div>

            </div> 
            <div class="overflow-x-auto mt-6">
                <table class="min-w-full border border-black">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-black text-center p-2">စဥ်</th>
                            <th class="border border-black text-center p-2">အမည် /ရာထူး /ဌာန</th>
                            <th class="border border-black text-center p-2">အိမ်ထောင်ရှိ /မရှိ </th>
                            
                            <th class="border border-black text-center p-2">နေပြည်တော် တွင်နေထိုင်သည့်နေရပ်လိပ်စာ</th>
                            <th class="border border-black text-center p-2">မှတ်ချက်</th>
                        </tr>
                    </thead>
                   
                    <tbody>
                        
                            @foreach($this->staffs as $staff)
                                <tr>
                                    <td class="border border-black text-right p-1">{{ en2mm($loop->index + 1) }}</td>
                                    <td class="border border-black text-right p-1">{{ $staff->name }}/{{ $staff->currentRank?->name}}/{{$staff->current_department?->name}}</td>
                                    <td class="border border-black text-right p-1">{{ $staff->marital_statuses?->name ? 'ရှိ' : 'မရှိ' }}</td>
                                    <td class="border border-black text-right p-1">
                                         {{ implode(', ', array_filter([
                                            $staff->current_address_street,
                                            $staff->current_address_ward,
                                            $staff->current_address_township_or_town?->name,
                                            $staff->current_address_region?->name
                                        ])) }} 
                                    </td>

                                    <td class="border border-black text-right p-1">
                                   </td>
                                </tr>
                            @endforeach   
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


















<div class="w-full">
    <div class="flex justify-center w-full h-[83vh] overflow-y-auto">
        <div class="w-full mx-auto px-3 py-4">
            <x-primary-button type="button" wire:click="go_word()">WORD</x-primary-button>
            {{-- <x-primary-button type="button" wire:click="go_excel()">Excel</x-primary-button> --}}
            <br><br>
            <h2 class="font-semibold text-base text-center">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</h2>
            <h2 class="font-semibold text-base text-center">ဘွဲ့ရရှိသူများစာရင်း</h2>
            <br>
            <div class="flex justify-around my-3">
                <div class=" w-96 mr-6">

                    {{-- <x-select placeholder="" class="block w-full mt-1" property=""
                        :values="$" /> --}}
                        <select wire:model.live="education_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="" style="color: grey;">ပညာအရည်အချင်း</option>
                            @foreach ($educations as $education)
                                <option value="{{ $education->id }}">{{ $education->name }}</option>
                            @endforeach
                        </select>
                </div>
                <div class="w-96 mr-6">
                    {{-- <x-select placeholder="" class="block w-full mt-1"
                        property="" :values="$" /> --}}
                        <select wire:model.live="education_type_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="" style="color: grey;">ပညာအရည်အချင်းအမျိုးအစား</option>
                            @foreach ($education_types as $education_type)
                                <option value="{{ $education_type->id }}">{{ $education_type->name }}</option>
                            @endforeach
                        </select>


                </div>
                <div class="w-96 mr-6">

                    <select wire:model.live="education_group_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" style="color: grey;">ပညာအရည်အချင်းအုပ်စု</option>
                        @foreach ($education_groups as $education_group)
                            <option value="{{ $education_group->id }}">{{ $education_group->name }}</option>
                        @endforeach
                    </select>



                    {{-- <x-select placeholder="" class="block w-full mt-1" property=""
                        :values="$" /> --}}
                </div>
            </div>


            <table class="md:w-full">
                <thead>
                    <tr>
                        <th class="border border-black p-2 text-center">စဉ်</th>
                        <th class="border border-black p-2 text-center">အမည်</th>
                        <th class="border border-black p-2 text-center">ရာထူး</th>
                        <th class="border border-black p-2 text-center">ပညာအရည်အချင်း</th>
                        <th class="border border-black p-2 text-center">နိုင်ငံ</th>
                        <th class="border border-black p-2 text-center">မှတ်ချက်</th>
                    </tr>
                </thead>
                <tbody>
                    @php $serialNumber = 1; @endphp

                    @foreach ($staffs as $staff)
                        <tr>
                            <td class="border border-black p-2 text-center">{{ en2mm($serialNumber++) }}</td>
                            <td class="border border-black p-2 text-center">{{ $staff->name }}</td>
                            <td class="border border-black p-2 text-center">
                                {{ $staff->current_rank?->name }}
                            </td>

                            @php
                                $educationNames = $staff->staff_educations
                                    ->map(fn($edu) => $edu->education?->name)
                                    ->filter()
                                    ->implode(', ');
                            @endphp

                            <td class="border border-black p-2 text-center">
                                {{ $educationNames }}
                            </td>

                            @php
                                $abroadCountryNames = $staff->abroads
                                    ->flatMap(fn($abroad) => $abroad->countries->pluck('name'))
                                    ->unique()
                                    ->implode(', ');
                            @endphp

                            <td class="border border-black p-2 text-center">
                                {{ $abroadCountryNames }}
                            </td>

                            <td class="border border-black p-2 text-center"></td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>

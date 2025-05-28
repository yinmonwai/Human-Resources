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
                    {{-- <select wire:model.live="education_id"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" style="color: grey;">ပညာအရည်အချင်း</option>
                        @foreach ($educations as $education)
                            <option value="{{ $education->id }}">{{ $education->name }}</option>
                        @endforeach
                    </select> --}}
                    <x-searchSelect required wire:model.live="education_id" :values=" $educations"
                    property="education_id" placeholder="ပညာအရည်အချင်း"
                    name="education_id" class="block w-full mt-1" />
                </div>
                <div class="w-96 mr-6">
                    {{-- <select wire:model.live="education_type_id"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" style="color: grey;">ပညာအရည်အချင်းအမျိုးအစား</option>
                        @foreach ($education_types as $education_type)
                            <option value="{{ $education_type->id }}">{{ $education_type->name }}</option>
                        @endforeach
                    </select> --}}
                    <x-searchSelect required wire:model.live="education_type_id" :values=" $education_types"
                    property="education_type_id" placeholder="ပညာအရည်အချင်းအမျိုးအစား"
                    name="education_type_id" class="block w-full mt-1" />
                </div>
                <div class="w-96 mr-6">
                    {{-- <select wire:model.live="education_group_id"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" style="color: grey;">ပညာအရည်အချင်းအုပ်စု</option>
                        @foreach ($education_groups as $education_group)
                            <option value="{{ $education_group->id }}">{{ $education_group->name }}</option>
                        @endforeach
                    </select> --}}

                    <x-searchSelect required wire:model.live="education_group_id" :values=" $education_groups"
                    property="education_group_id" placeholder="ပညာအရည်အချင်းအမျိုးအစား"
                    name="education_group_id" class="block w-full mt-1" />
                </div>
            </div>
            <table class="md:w-full">
                <thead>
                    <tr>
                        <th class="border border-black p-2 text-center">စဉ်</th>
                        <th class="border border-black p-2 text-center">အမည်/ရာထူး</th>

                        <th class="border border-black p-2 text-center">ရရှိသောဘွဲ့</th>
                        <th class="border border-black p-2 text-center">ခုနှစ်</th>
                        <th class="border border-black p-2 text-center">နိုင်ငံ</th>
                        <th class="border border-black p-2 text-center">တက္ကသိုလ်/ကျောင်း</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $serialNumber = 1;
                    @endphp

                    @foreach ($staffs as $staff)
                        @php
    $eduCount = $staff->staff_educations->count();
    $filteredSchools = $staff->schools->where('education_type_id', '<', 11)->values();
      $schoolCount = $staff->schools->where('education_type_id', '<', 11)->count();
    $maxRows = max($eduCount, $schoolCount);
@endphp

@if ($maxRows > 0)
    @for ($i = 0; $i < $maxRows; $i++)
        <tr>
            {{-- Serial Number --}}
           @if ($i === 0)
                <td class="border border-black text-center p-2" rowspan="{{ $maxRows }}">
                    {{ en2mm($serialNumber++) }}
                </td>
            @endif

            {{-- Staff Name & Rank --}}
            @if ($i === 0)
                <td class="border border-black text-center p-2" rowspan="{{ $maxRows }}">
                    {{ $staff->name }}<br>
                    {{ $staff->current_rank?->name }}
                </td>
            @endif

            {{-- Education Name --}}
            <td class="border border-black text-center p-2">
                {{ $staff->staff_educations[$i]->education->name ?? '' }}
            </td>

            {{-- School To Date --}}
            <td class="border border-black text-center p-2">
                {{ isset($filteredSchools[$i]) ? en2mm($filteredSchools[$i]->to_date) : '' }}
            </td>

            {{-- Country Name --}}
            <td class="border border-black text-center p-2">
                {{ $staff->staff_educations[$i]->country->name ?? '' }}
            </td>

            <td class="border border-black text-center p-2">
                {{ $filteredSchools[$i]->school_name ?? '' }}
            </td>
            
        </tr>
    @endfor
@endif

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

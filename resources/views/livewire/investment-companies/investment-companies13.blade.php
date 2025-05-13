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
                        <select wire:model.live="education_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="" style="color: grey;">ပညာအရည်အချင်း</option>
                            @foreach ($educations as $education)
                                <option value="{{ $education->id }}">{{ $education->name }}</option>
                            @endforeach
                        </select>
                </div>
                <div class="w-96 mr-6">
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
                </div>
            </div>


            <table class="md:w-full">
                <thead>
                    <tr>
                        <th class="border border-black p-2 text-center">စဉ်</th>
                        <th class="border border-black p-2 text-center">အမည်/ရာထူး</th>
                        {{-- <th class="border border-black p-2 text-center">ရာထူး</th> --}}
                        <th class="border border-black p-2 text-center">ရရှိသောဘွဲ့</th>
                        <th class="border border-black p-2 text-center">နိုင်ငံ</th>
                        <th class="border border-black p-2 text-center">တက္ကသိုလ်/ကျောင်း</th>
                    </tr>
                </thead>
                <tbody>
                     {{-- @foreach ($staffs as $staff)
                            @php
                            $firstTraining = $staff?->trainings
                            ->whereIn(
                            'training_location_id',
                            $trainingLocation == "" ? [1, 2, 3] : $trainingLocation,
                            )->first();
                            @endphp
                            @if ($firstTraining)
                            <tr>
                                <td class="border border-black border-b-0 text-center p-1">
                                    {{ en2mm($loop->index + 1) }}
                                </td>
                                <td class="border border-black border-b-0 text-left p-1">
                                    {{ $staff->name }}
                                </td>
                                <td class="border border-black border-b-0 text-left p-1">
                                    {{ $staff->currentRank?->name }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $firstTraining->diploma_name }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ formatDMYmm($firstTraining->from_date) }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ formatDMYmm($firstTraining->to_date) }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $firstTraining->location }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $firstTraining->training_location?->name }}
                                </td>

                                <td class="border border-black text-center p-2">
                                    {{ $firstTraining->remark }}
                                </td>
                            </tr>

                            <!-- For remaining trainings, create new rows -->
                            @foreach ($staff->trainings->whereIn('training_location_id', $trainingLocation == "" ? [1, 2, 3] : $trainingLocation)->skip(1) as $training)
                            <tr>
                                <td class="border border-black border-b-0 border-t-0 text-center p-1">

                                </td>
                                <td class="border border-black border-b-0 border-t-0 text-left p-1">

                                </td>
                                <td class="border border-black border-b-0 border-t-0 text-left p-1">

                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $training->training_type->name == 'အခြား' ? $training->diploma_name : $training->training_type->name }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ formatDMYmm($training->from_date) }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ formatDMYmm($training->to_date) }}
                                </td>
                                <td class="border border-black text-center p-2">{{ $training->location }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $training->training_location?->name }}
                                </td>
                                <td class="border border-black text-center p-2">
                                    {{ $training->remark }}
                                </td>
                            </tr>
                            @endforeach
                            @endif
                            @endforeach --}}















                    @php $serialNumber = 1; @endphp
                     @if ($firstTraining)
                    @foreach ($staffs as $staff)
                     @php
                            $firstEducation?->staff_educations
                            ->first();
                            @endphp
                        <tr>
                            <td class="border border-black p-2 text-center">{{ en2mm($serialNumber++) }}</td>
                            <td class="border border-black p-2 text-center">{{ $staff->name }}<br>{{ $staff->current_rank?->name}}</td>
                            {{-- <td class="border border-black p-2 text-center">
                                {{ $staff->current_rank?->name }}
                            </td> --}}

                            @php
                                $educationNames = $staff->staff_educations
                                    ->map(fn($edu) => $edu->education?->name)
                                    ->filter()
                                    ->implode(', ');
                            @endphp

                            <td class="border border-black p-2 text-center">
                                {{ $educationNames }}
                            </td>
                            <td class="border border-black p-2 text-center">
                               @foreach($staff->staff_educations as $education)
                                {{ $education->country?->name }}
                               @endforeach
                            </td>
                            <td class="border border-black p-2 text-center"></td>
                        </tr>
                    @endforeach
                    @endif

                </tbody>
            </table>
        </div>
    </div>
</div>

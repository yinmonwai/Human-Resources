<div class="fixed z-50 inset-0 overflow-y-auto bg-gray-900 bg-opacity-20 flex justify-center items-center text-left "
    wire:ignore.self>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-[60%] p-4  h-[83vh] overflow-y-auto">
        <h2 class="text-lg font-semibold mb-4 text-gray-500 dark:text-white font-arial uppercase">{{ $modal_title }}
        </h2>
        <form wire:submit.prevent="{{ $submit_form }}">

            @if ($currentRankId == 23)
                <div class="flex gap-5 mb-4">
                    <div class="mb-4 hidden">
                        <div class="relative hidden">
                            <label for="name"
                                class="block mb-1 text-gray-600 dark:text-green-500 font-arial">အမည်</label>
                            <input type="text" wire:model="staff_name" value="{{ $staff->id }}"
                                placeholder="{{ $staff->name }}" hidden
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50" />
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="rank"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရာထူး</label>

                        <div class="relative">
                            <select wire:model="currentRankId" id="currentRankId"
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                                @foreach ($ranks as $rank)
                                    <option value="{{ $rank->id }}"
                                        {{ $rank->id == $currentRankId ? 'selected' : '' }}> {{ $rank->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="division"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဌာနခွဲ</label>
                        <div class="relative">
                            <select wire:model="currentDivisionId"
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}"
                                        {{ $division->id == $currentDivisionId ? 'selected' : '' }}>
                                        {{ $division->name }} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="salary_month"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">လအမည်</label>
                        <input type="month" wire:model.live="salary_month" id="salary_month"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                        @error('salary_month')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="current_salary_day"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရက်ပေါင်း</label>
                        <x-text-input wire:model.live="current_salary_day" id="current_salary_day"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="current_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ယူရမည့်လစာနှုန်း</label>
                        <input type="number" wire:model.live="current_salary" id="current_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="actual_current_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ပေးရမည့်လစာ</label>
                        <input type="number" wire:model="actual_current_salary" readonly id="actual_current_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>

                    <div class="mb-4">
                        <label for="addition" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">အခြား
                            ချီးမြှင့်ငွေ</label>
                        <input type="number" wire:model.live="addition" id="addition"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="total_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">စုစုပေါင်းလစာ</label>
                        <input type="text" wire:model.live="total_salary" id="total_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="actual_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">အမှန်တကယ်လစာ</label>
                        <input type="number" wire:model.live="actual_salary" id="actual_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="current_salary_day"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ခြားနားလစာ</label>
                        <x-text-input wire:model.live="difference" id="difference" readonly
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />

                    </div>
                </div>
            @else
          

                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <div class="relative hidden">
                            <label for="name"
                                class="block mb-1 text-gray-600 dark:text-green-500 font-arial">အမည်</label>
                            <input type="text" wire:model="staff_name" value="{{ $staff->id }}"
                                placeholder="{{ $staff->name }}" hidden
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50" />
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="rank"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရာထူး</label>
                        <div class="relative">
                            <select wire:model="currentRankId" id="currentRankId"
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                                @foreach ($ranks as $rank)
                                    <option value="{{ $rank->id }}"
                                        {{ $rank->id == $currentRankId ? 'selected' : '' }}> {{ $rank->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="division"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဌာနခွဲ</label>
                        <div class="relative">
                            <select wire:model="currentDivisionId"
                                class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}"
                                        {{ $division->id == $currentDivisionId ? 'selected' : '' }}>{{ $division->name }} 
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="salary_month"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">လအမည်</label>
                        <input type="month" wire:model.live="salary_month" id="salary_month" value=""
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                        @error('salary_month')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <h2 class="font-semibold text-lg text-gray-600 dark:text-green-500 font-arial mb-4">နှစ်မတိုးခင်လစာ
                </h2>
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="before_increment_from_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မှ</label>
                        <x-date-select wire:model.live="before_increment_from_date" id="before_increment_from_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="before_increment_to_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထိ</label>
                        <x-date-select wire:model.live="before_increment_to_date" id="before_increment_to_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="previous_salary_before_increment_day"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရက်ပေါင်း</label>

                        <x-text-input wire:model.live="previous_salary_before_increment_day"
                            id="previous_salary_before_increment_day" readonly
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                        @error('previous_salary_before_increment_day')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="previous_salary_before_increment"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ယူရမည့်လစာနှုန်း</label>
                        <input type="number" wire:model.live="previous_salary_before_increment"
                            id="previous_salary_before_increment"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                    <div class="mb-4">
                        <label for="actual_before_increment_rate"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ပေးရမည့်လစာ</label>
                        <input type="number" wire:model="actual_before_increment_rate"
                            id="actual_before_increment_rate" readonly
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                <hr class="mb-3">

                <h2 class="font-semibold text-lg text-gray-600 dark:text-green-500 font-arial mb-4">ရာထူးမတိုးခင်လစာ
                </h2>
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="before_promotion_from_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မှ</label>
                        <x-date-select wire:model.live="before_promotion_from_date" id="before_promotion_from_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="before_promotion_to_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထိ</label>
                        <x-date-select wire:model.live="before_promotion_to_date" id="before_promotion_to_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="previous_salary_before_promotion_day"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရက်ပေါင်း</label>
                        <x-text-input wire:model.live="previous_salary_before_promotion_day"
                            id="previous_salary_before_promotion_day" readonly
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                        @error('current_salary_day')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="previous_salary_before_promotion"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ယူရမည့်လစာနှုန်း</label>
                        <input type="number" wire:model.live="previous_salary_before_promotion"
                            id="previous_salary_before_promotion"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('previous_salary_before_promotion')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="actual_promition_rate"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ပေးရမည့်လစာ</label>
                        <input type="number" wire:model="actual_promition_rate" readonly id="actual_promition_rate"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                <hr class="mb-3">
                <h2 class="font-semibold text-lg text-gray-600 dark:text-green-500 font-arial mb-4">လက်ရှိလစာ</h2>
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="current_salary_from_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မှ</label>
                        <x-date-select wire:model.live="current_salary_from_date" id="current_salary_from_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="current_salary_to_date"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထိ</label>
                        <x-date-select wire:model.live="current_salary_to_date" id="current_salary_to_date"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                    </div>
                    <div class="mb-4">
                        <label for="current_salary_day"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရက်ပေါင်း</label>
                        <x-text-input wire:model.live="current_salary_day" id="current_salary_day" readonly
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                        @error('current_salary_day')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="current_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ယူရမည့်လစာနှုန်း</label>
                        <input type="number" wire:model.live="current_salary" id="current_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('current_salary')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="actual_current_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ထုတ်ပေးရမည့်လစာ</label>
                        <input type="number" wire:model="actual_current_salary" readonly id="actual_current_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                    </div>
                </div>
                <hr class="mb-3">
                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="addition" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">အခြား
                            ချီးမြှင့်ငွေ</label>
                        <input type="number" step="0.01" wire:model.live="addition" id="addition"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('addition')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="addition_education"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဘွဲ့အလိုက်
                            ချီးမြှင့်ငွေ</label>
                        <input type="number" step="0.01" wire:model.live="addition_education" id="addition_education"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('addition_education')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="addition_ration"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ရိက္ခာစရိတ်</label>
                        <input type="number" step="0.01" wire:model.live="addition_ration" id="addition_ration"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('addition_ration')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="deduction"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဖြတ်တောက်ငွေ</label>
                        <input type="number" step="0.01" wire:model.live="deduction" id="deduction"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('deduction')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="deduction_insurance"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဖြတ်တောက်ငွေ
                            (အသက်အာမခံကြေး)</label>
                        <input type="number" step="0.01" wire:model.live="deduction_insurance" id="deduction_insurance"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('deduction_insurance')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="deduction_tax"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဖြတ်တောက်ငွေ
                            (၀င်ငွေခွန်)</label>
                        <input type="number" step="0.01" wire:model.live="deduction_tax" id="deduction_tax"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('deduction_tax')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="seniority_deduction"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">လုပ်သက်ခွင့်ဖြတ်တောက်ငွေ
                           </label>
                        <input type="number" step="0.01" wire:model.live="seniority_deduction" id="seniority_deduction"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('seniority_deduction')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="unleave_deduction"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">လစာမဲ့ခွင့်ဖြတ်တောက်ငွေ
                            </label>
                        <input type="number" step="0.01" wire:model.live="unleave_deduction" id="unleave_deduction"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('unleave_deduction')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex gap-5 mb-4">
                    <div class="mb-4">
                        <label for="total_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">စုစုပေါင်းလစာ</label>
                        <input type="text" wire:model.live="total_salary" id="total_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                            @error('total_salary')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="actual_salary"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">အမှန်တကယ်လစာ</label>
                        <input type="number" wire:model.live="actual_salary" id="actual_salary"
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        @error('actual_salary')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="difference"
                            class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ခြားနားလစာ</label>
                        <x-text-input wire:model.live="difference" id="difference" value="$difference" readonly
                            class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" />
                        @error('difference')
                            <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            @endif
            <div class="flex gap-5 mb-4">
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">{{ $submit_button_text }}</button>
                <button type="button" wire:click="close_modal"
                    class="font-arial bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">ထွက်ရန်</button>
            </div>
        </form>
    </div>
</div>

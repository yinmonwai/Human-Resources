 <div class='ms-20 w-full h-[83vh] overflow-y-auto'>

     <div>
         <div class="col-span-4 mt-6 cursor-pointer relative" x-data="{ isUploading: false }"
             @click="isUploading = true; $refs.photo.click()">
             @if ($staff_photo && $photo == null)
                 <img src="{{ asset('storage/upload/' . $staff_photo) }}"
                     class="w-20 h-20 mb-4 border-2 border-green-400 rounded-full dark:border-green-600 hover:opacity-50">
             @else
                 <img src="{{ $photo ? $photo->temporaryUrl() : asset('img/user.png') }}"
                     class="w-20 h-20 mb-4 border-2 border-green-400 rounded-full dark:border-green-600 hover:opacity-50">
             @endif
             <div
                 class="absolute top-0 left-0 w-20 h-20 rounded-full flex items-center justify-center bg-black bg-opacity-50 opacity-0 hover:opacity-100">
                 <i class="fa-solid fa-camera text-white opacity-75 text-2xl"></i>
             </div>
             <input type="file" wire:model="photo" id="photo" accept=".jpg, .jpeg, .png" name="photo"
                 x-ref="photo" class="hidden" />
             <x-input-error class="mt-1" :messages="$errors->get('photo')" />
         </div>
         <div class="flex gap-5 ms">
             <div class="mt-4">
                 <x-input-label for="အမည်" :value="__('အမည်')" />
                 <x-text-input wire:model="name" id="name" name="name" type="text"
                     class="mt-3 block w-full" />
                 <x-input-error class="mt-2" :messages="$errors->get('name')" />
             </div>
             <div class="mt-4">
                 <x-input-label for="မွေးသက္ကရာဇ်" :value="__('မွေးသက္ကရာဇ်')" />

                 <x-date-select id="dob" name="dob" wire:model.live="dob" class="mt-2 block w-full" />


                 <x-input-error class="mt-2" :messages="$errors->get('dob')" />
             </div>

             <div class="mt-4">
                 <x-input-label for="နေ့စားအဖြစ်စတင်ခန့်အပ်သည့်နေ့" :value="__('နေ့စားအဖြစ်စတင်ခန့်အပ်သည့်‌နေ့  (ရက် ၊ လ ၊ နှစ်)')" />

                 <x-date-select id="government_staff_started_date" name="government_staff_started_date"
                     wire:model.live="government_staff_started_date" class="mt-2 block w-full" />
                 <x-input-error class="mt-2" :messages="$errors->get('government_staff_started_date')" />
             </div>

         </div>
         <div class="col-span-4 mt-4">
             <x-input-label :value="__('နိုင်ငံသားစိစစ်ရေးကတ်ပြားအမှတ်(တိုင်းဒေသကြီး/ပြည်နယ်, မြို့/မြို့နယ်, အမှတ်အသား, ကုဒ်)')" />
             <div class="flex flex-row gap-4">
                 <div class="w-40">
                     <x-select-nrc wire:model.change="nrc_region_id" :values="$nrc_region_ids" placeholder="Select Region ID"
                         id="nrc_region_id" name="nrc_region_id" class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_region_id')" />
                 </div>
                 <div class="w-40">
                     <x-select wire:model.change="nrc_township_code_id" :values="$nrc_township_codes"
                         placeholder="Select Township Code" id="nrc_township_code_id" name="nrc_township_code_id"
                         class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_township_code_id')" />
                 </div>
                 <div class="w-40">
                     <x-select wire:model.change="nrc_sign_id" :values="$nrc_signs" placeholder="Select Sign"
                         id="nrc_sign_id" name="nrc_sign_id" class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_sign_id')" />
                 </div>
                 <div class="w-40">
                     <x-nrc-input wire:model="nrc_code" id="nrc_code" name="nrc_code" placeholder="Code" type="text"
                         class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_code')" />
                 </div>
             </div>
             <br>
             {{-- @dd($_nrc_front) --}}
             {{-- @dd($nrc_front, $nrc_back,$nrc_sign_id, $nrc_signs, $nrc_code, $current_address_township_or_town_id, $current_address_region_id); --}}
             <div class="grid grid-cols-2 gap-4">
                 <!-- NRC Front Section -->
                 <div class="flex flex-col">
                     <div class="mb-4">
                         <label for="nrc_front" class="cursor-pointer">
                             @if ($nrc_front && !is_string($nrc_front))
                                 <!-- Show preview of newly selected file -->
                                 <div
                                     class="border-gray-400 rounded-md w-48 h-36 border-2 flex flex-row justify-center items-center">
                                     <img src="{{ $nrc_front->temporaryUrl() }}" class="w-48 h-36 hover:opacity-50">
                                 </div>
                             @elseif ($_nrc_front)
                                 <div
                                     class="border-gray-400 rounded-md w-48 h-36 border-2 flex flex-row justify-center items-center">
                                     <img src="{{ asset('storage/upload/' . $_nrc_front) }}"
                                         class="w-48 h-36 border-2 border-gray-400 rounded-md hover:opacity-50">
                                 </div>
                             @else
                                 <div
                                     class="border-gray-400 rounded-md w-48 h-36 border-2 flex flex-row justify-center items-center">
                                     <img src="{{ asset('img/img.png') }}" class="w-48 h-36 hover:opacity-50">
                                 </div>
                             @endif
                         </label>
                     </div>
                     <x-input-label for="nrc_front" :value="__('နိုင်ငံသားစိစစ်ရေးကတ်ပြား (အရှေ့ဘက်)')" />

                     <input wire:model='nrc_front' id="nrc_front" accept=".jpg, .jpeg, .png" name="nrc_front"
                         type="file" class="hidden" />
                     <x-input-error class="mt-1" :messages="$errors->get('nrc_front')" />
                 </div>

                 <!-- NRC Back Section -->
                 <div class="flex flex-col">
                     <div class="mb-4">
                         <label for="nrc_back" class="cursor-pointer">
                             @if ($nrc_back && is_object($nrc_back))
                                 <div
                                     class="border-gray-400 rounded-md w-48 h-36 border-2 flex flex-row justify-center items-center">
                                     <img src="{{ $nrc_back->temporaryUrl() }}" class="w-48 h-36 hover:opacity-50">
                                 </div>
                             @elseif ($_nrc_back)
                                 <div
                                     class="border-gray-400 rounded-md w-48 h-36 border-2 flex flex-row justify-center items-center">
                                     <img src="{{ asset('storage/upload/' . $_nrc_back) }}"
                                         class="w-48 h-36 hover:opacity-50">
                                 </div>
                             @else
                                 <div
                                     class="border-gray-400 rounded-md w-48 h-36 border-2 flex flex-row justify-center items-center">
                                     <img src="{{ asset('img/img.png') }}" class="w-48 h-36 hover:opacity-50">
                                 </div>
                             @endif
                         </label>
                         <input wire:model="nrc_back" id="nrc_back" type="file" class="hidden"
                             accept=".jpg,.jpeg,.png" />
                     </div>
                     <x-input-label for="nrc_back" :value="__('နိုင်ငံသားစိစစ်ရေးကတ်ပြား (အနောက်ဘက်)')" />
                     <input wire:model='nrc_back' id="nrc_back" accept=".jpg, .jpeg, .png" name="nrc_back"
                         type="file" class="hidden" />
                     <x-input-error class="mt-1" :messages="$errors->get('nrc_back')" />
                 </div>
             </div>

             {{-- <p>Bound department ID: {{ $current_department_id }}</p> --}}


             <div class="flex gap-5">
                 <div class="mt-4">
                     <x-input-label for="လက်ရှိဌာန" :value="__('တာဝန်ထမ်းဆောင်သည့်ဌာန')" />
                     <x-select-nrc wire:model="current_department_id" :values="$dica_departments"
                         placeholder="တာဝန်ထမ်းဆောင်သည့်ဌာနရွေးပါ" name="current_department_id"
                         class="mt-1 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('current_department_id')" />
                 </div>
                 <div class="mt-4">
                     <x-input-label for="current_division_id" :value="__('တာဝန်ထမ်းဆောင်သည့်ဌာနခွဲ')" />
                     <x-select wire:model="current_division_id" :values="$divisions"
                         placeholder="တာဝန်ထမ်းဆောင်သည့်ဌာနခွဲ‌ရွေးပါ" name="current_division_id"
                         class="mt-1 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('current_division_id')" />
                 </div>

             </div>

             <div class="col-span-3 mt-4">
                 <x-input-label :value="__(
                     'လက်ရှိနေရပ်လိပ်စာ အပြည့်အစုံ (လမ်း,ရပ်ကွက်,မြို့/မြို့နယ်,ခရိုင်,ပြည်နယ်/တိုင်းဒေသကြီး)',
                 )" />
                 <div class="flex flex-row gap-2 mt-2">
                     <div>
                         <x-select wire:model.change="current_address_region_id" :values="$regions"
                             placeholder="ပြည်နယ်/တိုင်းဒေသကြီး" id="current_address_region_id"
                             name="current_address_region_id" class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('current_address_region_id')" />
                     </div>
                     <div>
                         <x-select wire:model="current_address_township_or_town_id" :values="$current_address_townships"
                             placeholder="မြို့/မြို့နယ်" id="current_address_township_or_town_id"
                             name="current_address_township_or_town_id" class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('current_address_township_or_town_id')" />
                     </div>
                     <div>
                         <x-text-input wire:model="current_address_ward" placeholder="ရပ်ကွက်"
                             id="current_address_ward" name="current_address_ward" type="text"
                             class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('current_address_ward')" />
                     </div>
                     <div>
                         <x-text-input wire:model="current_address_street" placeholder="လမ်း"
                             id="current_address_street" name="current_address_street" type="text"
                             class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('current_address_street')" />
                     </div>
                 </div>
             </div>
             <div class="col-span-3 mt-4">
                 <x-input-label :value="__(
                     'အမြဲတမ်းနေရပ်လိပ်စာ အပြည့်အစုံ (လမ်း,ရပ်ကွက်,မြို့/မြို့နယ်,ခရိုင်,ပြည်နယ်/တိုင်းဒေသကြီး)',
                 )" />
                 <div class="flex flex-row gap-2 mt-2">
                     <div>
                         <x-select wire:model.change="permanent_address_region_id" :values="$regions"
                             placeholder="ပြည်နယ်/တိုင်းဒေသကြီး" id="permanent_address_region_id"
                             name="permanent_address_region_id" class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('permanent_address_region_id')" />
                     </div>
                     <div>
                         <x-select wire:model="permanent_address_township_or_town_id" :values="$permanent_address_townships"
                             placeholder="မြို့/မြို့နယ်" id="permanent_address_township_or_town_id"
                             name="permanent_address_township_or_town_id" class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('permanent_address_township_or_town_id')" />
                     </div>
                     <div>
                         <x-text-input wire:model="permanent_address_ward" placeholder="ရပ်ကွက်"
                             id="permanent_address_ward" name="permanent_address_ward" type="text"
                             class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('permanent_address_ward')" />
                     </div>
                     <div>
                         <x-text-input wire:model="permanent_address_street" placeholder="လမ်း"
                             id="permanent_address_street" name="permanent_address_street" type="text"
                             class="mt-1 block w-full" />
                         <x-input-error class="mt-2" :messages="$errors->get('permanent_address_street')" />
                     </div>
                 </div>
             </div>

         </div>
         <div class="mt-4">
             <x-input-label for="ဖုန်းနံပါတ်" :value="__('ဖုန်းနံပါတ်')" />
             <x-text-input wire:model="phone" id="phone" name="phone" type="text"
                 class="mt-2 block w-full" />
             <x-input-error class="mt-2" :messages="$errors->get('phone')" />
         </div>


         {{-- <div class="w-full h-auto py-5   ">
             <div class="pb-2 flex flex-row items-center gap-2 mb-3 font-arial font-semibold text-sm">
                 <x-input-label :value="__('နေခဲ့ဖူးသောကျောင်းများ (ခုနှစ်၊ သက္ကရာဇ် ဖော်ပြရန်)')" class="font-semibold" />
                 <button wire:click='add_schools_modal("multiple_modal")' type="button"
                     class="text-green-500 bg-transparent border border-gray-300 hover:bg-green-200 hover:text-green-700 focus:ring-2 focus:outline-none focus:ring-green-300 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center dark:text-green-800 dark:border-gray-200 dark:hover:text-green-700 dark:focus:ring-green-700 dark:hover:bg-green-200 dark:bg-gray-200">
                     <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" class="w-4 h-4">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                     </svg>
                     <span class="sr-only">Add Icon</span>
                 </button>
             </div>
             @include('livewire/tables/multiple', [
                 'column_names' => [
                     'ဘွဲ့အုပ်စု',
                     'ဘွဲ့အမျိုးအစား',
                     'ရရှိခဲ့သောဘွဲ့အမည်',
                     'ကျောင်းအမည်',
                     'မြို့',
                     'မှ',
                     'ထိ',
                     'မှတ်ချက်',
                 ],
                 'columns' => [
                     'education_group',
                     'education_type',
                     'education',
                     'school_name',
                     'town',
                     'from_date',
                     'to_date',
                     'remark',
                 ],
                 'column_vals' => $schools,
                 'add_modal' => 'add_schools_modal',
                 'del_method' => 'removeSchool',
             ])
         </div> --}}

         <x-primary-button wire:click='submit' class="mt-4">{{ $staff ? 'Update' : 'Save' }}</x-primary-button>
     </div>
 </div>

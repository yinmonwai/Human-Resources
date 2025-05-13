 <div class='flex justify-center w-full h-[83vh] overflow-y-auto'>

     <div>

         <div class="mt-4">
             <x-input-label for="အမည်" :value="__('အမည်')" />
             <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-3 block w-full" />
             <x-input-error class="mt-2" :messages="$errors->get('name')" />
         </div>
         <div class="mt-4">
             <x-input-label for="မွေးသက္ကရာဇ်" :value="__('မွေးသက္ကရာဇ်')" />

             <x-date-select id="dob" name="dob" wire:model.live="dob" class="mt-2 block w-full" />


             <x-input-error class="mt-2" :messages="$errors->get('dob')" />
         </div>
         <div class="col-span-4 mt-4">
             <x-input-label :value="__('နိုင်ငံသားစိစစ်ရေးကတ်ပြားအမှတ်(တိုင်းဒေသကြီး/ပြည်နယ်, မြို့/မြို့နယ်, အမှတ်အသား, ကုဒ်)')" />
             <div class="flex flex-row justify-center gap-4">
                 <div class="w-full">
                     <x-select wire:model.change="nrc_region_id" :values="$nrc_region_ids" placeholder="Select Region ID"
                         id="nrc_region_id" name="nrc_region_id" class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_region_id')" />
                 </div>
                 <div class="w-full">
                     <x-select wire:model.change="nrc_township_code_id" :values="$nrc_township_codes"
                         placeholder="Select Township Code" id="nrc_township_code_id" name="nrc_township_code_id"
                         class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_township_code_id')" />
                 </div>
                 <div class="w-full">
                     <x-select wire:model.change="nrc_sign_id" :values="$nrc_signs" placeholder="Select Sign"
                         id="nrc_sign_id" name="nrc_sign_id" class="mt-3 block w-full" required />
                     <x-input-error class="mt-2" :messages="$errors->get('nrc_sign_id')" />
                 </div>
                 <div class="w-full">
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

         <x-primary-button wire:click='submit' class="mt-4">{{ $staff ? 'Update' : 'Save' }}</x-primary-button>
     </div>
 </div>

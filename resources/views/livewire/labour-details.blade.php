 <div class=' w-full   '>

     <div class="h-[83vh] overflow-y-auto">

    <div class="grid grid-cols-4 gap-x-6 gap-y-4 py-5 px-10">
    <div class="col-span-4 cursor-pointer relative" x-data="{ isUploading: false }"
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
        <input type="file" wire:model="photo" id="photo" accept=".jpg, .jpeg, .png" name="photo" x-ref="photo"
            class="hidden" />
        <x-input-error class="mt-1" :messages="$errors->get('photo')" />
    </div>
    <div>
        <x-input-label for="အမည်" :value="__('အမည်')"/>
        <x-text-input wire:model="name" id="name" name="name" type="text" class="block w-full mt-1"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" required />
    </div>
    <div>
        <x-input-label for="ငယ်အမည်" :value="__('ငယ်အမည်')" />
        <x-text-input wire:model="nick_name" id="nick_name" name="nick_name" type="text" class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('nick_name')" />
    </div>
    <div>
        <x-input-label for="အခြားအမည်" :value="__('အခြားအမည်')" />
        <x-text-input wire:model="other_name" id="other_name" name="other_name" type="text"
            class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('other_name')" />
    </div>
    {{-- <div>
        <x-input-label for="ဝန်ထမ်းအမှတ်" :value="__('ဝန်ထမ်းအမှတ်')" />
        <x-text-input wire:model="staff_no" id="staff_no" name="staff_no" type="text" class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('staff_no')" />
    </div> --}}
    <div>
        <x-input-label for="မွေးသက္ကရာဇ်" :value="__('မွေးသက္ကရာဇ် (ရက် ၊ လ ၊ နှစ်)')" />
        <x-date-select wire:model="dob" id="dob" name="dob" class="block w-full mt-1" required
            placeholder="dd-mm-yyyy" />
        <x-input-error class="mt-2" :messages="$errors->get('dob')" required />
    </div>
    {{-- <div>
        <x-input-label for="Attendid" :value="__('Attend Id')" />
        <x-text-input wire:model="attendid" id="attendid" name="attendid" type="text" class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('attendid')" />
    </div> --}}
    {{-- <div>
        <x-input-label for="GPMSဝန်ထမ်းအမှတ်" :value="__('GPMS ဝန်ထမ်းအမှတ်')" />
        <x-text-input wire:model="gpms_staff_no" id="gpms_staff_no" name="gpms_staff_no" type="text"
            class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('gpms_staff_no')" />
    </div> --}}

    <div>
        <x-input-label for="ကျား/မ" :value="__('ကျား/မ')" />
        <x-select wire:model="gender_id" :values="$genders" placeholder="ကျား/မရွေးပါ" name="gender_id"
            class="block w-full mt-1" required/>
        <x-input-error class="mt-2" :messages="$errors->get('gender_id')" />
    </div>
    <div>
        <x-input-label for="လူမျိုး" :value="__('လူမျိုး')" />
        <x-searchSelect placeholder="လူမျိုးရွေးပါ" :values="$ethnics" property="ethnic_id"
            class="block w-full p-2 mt-1 text-sm border rounded font-arial" />
        <x-input-error class="mt-2" :messages="$errors->get('ethnic_id')" required/>
    </div>
    <div>
        <x-input-label for="ဘာသာ" :value="__('ဘာသာ')" />
        <x-select-nrc wire:model="religion_id" :values="$religions" placeholder="ဘာသာရွေးပါ" name="religion_id"
            class="block w-full mt-1" required/>
        <x-input-error class="mt-2 min-w" :messages="$errors->get('religion_id')" />
    </div>
    <div>
        <x-input-label :value="__('အရပ်အမြင့်(ပေ, လက်မ)')" />
        <div class="flex flex-row gap-2">
            <div>
                <x-text-input wire:model="height_feet" placeholder="ပေ" id="height_feet" name="height_feet"
                    type="number" class="block mt-1" required />
                <x-input-error class="mt-2" :messages="$errors->get('height_feet')" required />
            </div>
            <div>
                <x-text-input wire:model="height_inch" placeholder="လက်မ" id="height_inch" name="height_inch"
                    type="number" class="block mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('height_inch')" />
            </div>
        </div>
    </div>
    <div>
        <x-input-label for="ဆံပင်အရောင်" :value="__('ဆံပင်အရောင်')" />
        <x-text-input wire:model="hair_color" id="hair_color" name="hair_color" type="text"
            class="block w-full mt-1" required />
        <x-input-error class="mt-2" :messages="$errors->get('hair_color')" required />
    </div>
    <div>
        <x-input-label for="မျက်စိအရောင်" :value="__('မျက်စိအရောင်')" />
        <x-text-input wire:model="eye_color" id="eye_color" name="eye_color" type="text"
            class="block w-full mt-1" required />
        <x-input-error class="mt-2" :messages="$errors->get('eye_color')" required />
    </div>
    <div>
        <x-input-label for="ထင်ရှားသည့်အမှတ်အသား" :value="__('ထင်ရှားသည့်အမှတ်အသား')" />
        <x-text-input wire:model="prominent_mark" id="prominent_mark" name="prominent_mark" type="text"
            class="block w-full mt-1" required />
        <x-input-error class="mt-2" :messages="$errors->get('prominent_mark')" required />
    </div>
    <div>
        <x-input-label for="အသားအရောင်" :value="__('အသားအရောင်')" />
        <x-text-input wire:model="skin_color" id="skin_color" name="skin_color" type="text"
            class="block w-full mt-1" required />
        <x-input-error class="mt-2" :messages="$errors->get('skin_color')" required />
    </div>
    <div>
        <x-input-label for="ကိုယ်အလေးချိန် (ပေါင်)" :value="__('ကိုယ်အလေးချိန် (ပေါင်)')" />
        <x-text-input wire:model="weight" placeholder="ကိုယ်အလေးချိန်" id="weight" name="weight" type="text"
            class="block w-full mt-1" required />
        <x-input-error class="mt-2" :messages="$errors->get('weight')" required />
    </div>
    <div>
        <x-input-label for="သွေးအုပ်စု" :value="__('သွေးအုပ်စု')" />
        <x-select wire:model="blood_type_id" :values="$blood_types" placeholder="သွေးအုပ်စုရွေးပါ" id="blood_type_id"
            name="blood_type_id" class="block w-full mt-1" required/>
        <x-input-error class="mt-2" :messages="$errors->get('blood_type_id')" />
    </div>
    <div>
        <x-input-label for="အိမ်ထောင်သည်" :value="__('အိမ်ထောင်သည်')" />
        <x-select wire:model="marital_status_id" :values="$marital_statuses" placeholder="အိမ်ထောင်သည်ရွေးပါ"
            id="marital_status_id" name="marital_status_id" class="block w-full mt-1" required/>
        <x-input-error class="mt-2" :messages="$errors->get('marital_status_id')" />
    </div>
    <div>
        <x-input-label for="ခင်ပွန်း/ဇနီး" :value="__('ခင်ပွန်း/ဇနီးအမည်')" />
        <x-text-input wire:model="spouse_name" id="spouse_name" name="spouse_name" type="text"
            class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('spouse_name')" />
    </div>
    <div>
        <x-input-label for="မွေးဖွားရာဇာတိ" :value="__('မွေးဖွားရာဇာတိ')" />
        <x-text-input wire:model="place_of_birth" id="place_of_birth" name="place_of_birth"
            class="block w-full mt-1" required />
        <x-input-error class="mt-2" :messages="$errors->get('place_of_birth')" required />
    </div>

    <div>
        <x-input-label for="နေ့စားအဖြစ်စတင်ခန့်အပ်သည့်နေ့" :value="__('နေ့စားအဖြစ်စတင်ခန့်အပ်သည့်နေ့ (ရက် ၊ လ ၊ နှစ်)')" />
        <x-date-select wire:model="current_rank_date" id="current_rank_date" class="mt-1 block w-full" required/>
        <x-input-error class="mt-2" :messages="$errors->get('current_rank_date')" />
    </div>

    <div class="col-span-4">
        <div class="block">
            <x-input-label class="mt-4" :value="__('နိုင်ငံသားစိစစ်ရေးကတ်ပြားအမှတ်(တိုင်းဒေသကြီး/ပြည်နယ်, မြို့/မြို့နယ်, အမှတ်အသား, ကုဒ်)')" />
            <div class="flex flex-row gap-4 mt-3">
                <x-select-nrc wire:model.live="nrc_region_id" :values="$nrc_region_ids" placeholder="Region ID"
                    id="nrc_region_id" name="nrc_region_id" class="block w-40 mt-1" required />

                <x-input-error class="mt-2" :messages="$errors->get('nrc_region_id')" />

                <x-select wire:model="nrc_township_code_id" :values="$nrc_township_codes" placeholder="Township Code"
                    id="nrc_township_code_id" name="nrc_township_code_id" class="block w-40 mt-1" required />

                <x-input-error class="mt-2" :messages="$errors->get('nrc_township_code_id')" />

                <x-select wire:model="nrc_sign_id" :values="$nrc_signs" placeholder="Sign" id="nrc_sign_id"
                    name="nrc_sign_id" class="block w-20 mt-1" required />
                <x-input-error class="mt-2" :messages="$errors->get('nrc_sign_id')" />
                <div class="w-40">
                    <x-nrc-input wire:model="nrc_code" id="nrc_code" placeholder="Code" name="nrc_code"
                        type="text" class="block w-full mt-1" required />
                </div>
            </div>
        </div>
        <br>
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
    </div>
    <div class="col-span-4 my-2">
        <div class="flex gap-4 ">
            <div>
                <x-input-label for="ဖုန်းနံပါတ်" :value="__('ဖုန်းနံပါတ်')" />
                <x-text-input wire:model="phone" id="phone" name="phone" type="text" class="block mt-1"
                    required />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
            <div>
                <x-input-label for="လက်ကိုင်ဖုန်း" :value="__('လက်ကိုင်ဖုန်း')" />
                <x-text-input wire:model="mobile" id="mobile" name="mobile" type="text"
                    class="block mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('mobile')" />
            </div>
            <div>
                <x-input-label for="အီးမေးလ်" :value="__('အီးမေးလ်')" />
                <x-text-input wire:model="email" id="email" name="email" type="text" class="block mt-1" required />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
        </div>
    </div>
    <div class="col-span-4">
        <x-input-label :value="__(
            'လက်ရှိနေရပ်လိပ်စာ အပြည့်အစုံ (ပြည်နယ်/တိုင်းဒေသကြီး,ခရိုင်,မြို့/မြို့နယ်,ရပ်ကွက်,လမ်း,အိမ်နံပါတ်)',
        )" />
        <div class="grid grid-cols-5 gap-5">
            <div>
                <x-searchSelect required wire:model.live="current_address_region_id" :values="$regions"
                    property="current_address_region_id" placeholder="ပြည်နယ်/တိုင်းဒေသကြီး"
                    name="current_address_region_id" class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('current_address_region_id')" />
            </div>
            <div>
                <x-select required wire:model="current_address_township_or_town_id" :values="$current_address_townships"
                    placeholder="မြို့/မြို့နယ်" name="current_address_township_or_town_id"
                    class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('current_address_township_or_town_id')" />
            </div>
            <div>
                <x-text-input wire:model="current_address_ward" placeholder="ရပ်ကွက်/ရွာ" id="current_address_ward"
                    name="current_address_ward" type="text" class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('current_address_ward')" />
            </div>
            <div>
                <x-text-input wire:model="current_address_street" placeholder="လမ်း" id="current_address_street"
                    name="current_address_street" type="text" class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('current_address_street')" />
            </div>
            <div>
                <x-text-input wire:model="current_address_house_no" placeholder="အိမ်နံပါတ်"
                    id="current_address_house_no" name="current_address_house_no" type="text"
                    class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('current_address_house_no')" />
            </div>
        </div>
    </div>
    <div class="col-span-4">
        <x-input-label :value="__(
            'အမြဲတမ်းနေရပ်လိပ်စာ အပြည့်အစုံ (ပြည်နယ်/တိုင်းဒေသကြီး,ခရိုင်,မြို့/မြို့နယ်,ရပ်ကွက်,လမ်း,အိမ်နံပါတ်)',
        )" />
        <div class="grid grid-cols-5 gap-4">
            <div>
                <x-searchSelect required wire:model.live="permanent_address_region_id" :values="$regions"
                    property="permanent_address_region_id" placeholder="ပြည်နယ်/တိုင်းဒေသကြီး"
                    name="permanent_address_region_id" class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('permanent_address_region_id')" />
            </div>
            <div>
                <x-select required wire:model="permanent_address_township_or_town_id" :values="$permanent_address_townships"
                    placeholder="မြို့/မြို့နယ်" name="permanent_address_township_or_town_id"
                    class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('permanent_address_township_or_town_id')" />
            </div>
            <div>
                <x-text-input wire:model="permanent_address_ward" placeholder="ရပ်ကွက်/ရွာ"
                    id="permanent_address_ward" name="permanent_address_ward" type="text"
                    class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('permanent_address_ward')" />
            </div>
            <div>
                <x-text-input wire:model="permanent_address_street" placeholder="လမ်း" id="permanent_address_street"
                    name="permanent_address_street" type="text" class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('permanent_address_street')" />
            </div>
            <div>
                <x-text-input wire:model="permanent_address_house_no" placeholder="အိမ်နံပါတ်"
                    id="permanent_address_house_no" name="permanent_address_house_no" type="text"
                    class="block w-full mt-1" />
                <x-input-error class="mt-2" :messages="$errors->get('permanent_address_house_no')" />
            </div>
        </div>
    </div>
    <div class="col-span-2">
        <x-input-label for="ယခင်နေခဲ့ဖူးသောဒေသနှင့် နေရပ်လိပ်စာ အပြည့်အစုံ" :value="__('ယခင်နေခဲ့ဖူးသောဒေသနှင့် နေရပ်လိပ်စာ အပြည့်အစုံ')" />
        <x-textarea-input wire:model="previous_addresses" id="previous_addresses" name="previous_addresses"
            class="block w-full mt-1" />
        <x-input-error class="mt-2" :messages="$errors->get('previous_addresses')" />
    </div>
    <div class="col-span-2"></div>
    
</div>

 @if(Auth::user()->role_id ==4)
         <x-primary-button wire:click='submit' class="mt-4 ms-4">{{ $staff ? 'Update' : 'Save' }}</x-primary-button>
     @endif

 </div>

 </div>

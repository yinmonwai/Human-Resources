<div class="fixed z-50 inset-0 overflow-y-auto bg-gray-900 bg-opacity-20 flex justify-center items-center text-left " wire:ignore.self>
    <!-- Modal Content -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl  w-[35rem]  p-4  h-[83vh] overflow-y-auto">
        <!-- Modal Content -->
        <h2 class="text-lg font-semibold mb-4 text-gray-500 dark:text-white font-arial uppercase">{{ $modal_title }}</h2>
        <form wire:submit.prevent="{{$submit_form}}">



           <div class=" flex  gap-x-4">
            <div class="mb-4">
                <label for="from_rank_id" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ယခင်ရာထူး</label>
                <div class="relative">

                    <select
                        wire:model="from_rank_id"
                        class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                        <option value="" selected>ယခင်ရာထူး</option>
                        @foreach ($allRanks as $rank)
                            <option value="{{ $rank->id }}"> {{ $rank->name }} </option>
                        @endforeach
                    </select>
                </div>
                @error('from_rank_id') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror

            </div>
            
            <div class="mb-4">
                <label for="from_division_id" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ယခင်ဌာန</label>
                


                <div class="relative">
                    <select
                        wire:model="from_division_id"
                        class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                        <option value="" selected>ယခင်ဌာန</option>
                        @foreach ($all_divisions as $division)
                            <option value="{{ $division->id }}"> {{ $division->name }} </option>
                        @endforeach
                    </select>
                </div>

                @error('from_division_id') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror
            </div>
           </div>


         <div class=" flex gap-x-4">
            <div class="mb-4">
                <label for="to_rank_id" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဌာနတွင်းပြောင်းရွှေ့ရာထူး</label>
                <div class="relative">
                    <select
                        wire:model="to_rank_id"
                        id='to_rank_id'
                        class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                        <option value="" selected>ဌာနတွင်းပြောင်းရွှေ့ရာထူး</option>
                        @foreach ($allRanks as $rank)
                            <option value="{{ $rank->id }}"> {{ $rank->name }} </option>
                        @endforeach
                    </select>
                </div>

                @error('to_rank_id') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror


            </div>

            <div class="mb-4">
                <label for="to_division_id" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဌာနတွင်းပြောင်းရွှေ့ဌာန</label>
                


                <div class="relative">
                    <select
                        wire:model="to_division_id"
                        class="text-sm font-arial block w-full mb-4 p-2.5 border border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50">
                        <option value="" selected>ဌာနတွင်းပြောင်းရွှေ့ဌာန</option>
                        @foreach ($all_divisions as $division)
                            <option value="{{ $division->id }}"> {{ $division->name }} </option>
                        @endforeach
                    </select>
                </div>

                @error('to_division_id') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror
            </div>
         </div>
         
            <div class="mb-4">
                <label for="transfer_date" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">ဌာနတွင်းပြောင်းရွှေ့သည့်နေ့  (ရက် ၊ လ ၊ နှစ်)</label>
                <x-date-select wire:model="transfer_date" id="transfer_date" name="transfer_date" class="mt-1 block w-full"/>

                @error('transfer_date') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror
            </div>

                  
            <div class="mb-4">
                <label for="remark" class="block mb-1 text-gray-600 dark:text-green-500 font-arial">မှတ်ချက်</label>
                <input type="text" wire:model="remark" id="remark" class="font-arial bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                @error('remark') <span class="mt-1 text-red-500 text-xs font-arial font-semibold">{{ $message }}</span> @enderror
            </div>



            <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded font-arial">{{ $submit_button_text }}</button>
            <button type="button" wire:click="{{ $cancel_action }}" class="font-arial bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">ထွက်ရန်</button>
        </form>
    </div>
</div>

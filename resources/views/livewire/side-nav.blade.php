<aside id="side_bar" class="transition-[width] duration-700 ease-in-out left-0 z-40 overflow-hidden
           {{ $collapsed ? 'w-32' : 'w-72' }} {{ isset($header) ? 'h-[83vh]' : 'h-[100vh]' }}">
    <div class="overflow-y-auto py-5 px-3 h-full bg-green-700 border-r border-gray-200">
            <div class="relative py-3 sm:max-w-xl mx-auto">
                <nav>
                    <button class="text-gray-500 w-10 h-10 relative focus:outline-none bg-white bg-opacity-25 rounded-md" wire:click="toggleNav">
                        <span class="sr-only">Open main menu</span>
                        <div class="block w-5 absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <span aria-hidden="true"
                                class="block absolute h-0.5 w-5 bg-yellow-300 transform transition duration-500 ease-in-out
                                {{ !$collapsed ? 'rotate-45' : '-translate-y-1.5' }}">
                            </span>
                            <span aria-hidden="true"
                                class="block absolute h-0.5 w-5 bg-yellow-300 transform transition duration-500 ease-in-out
                                {{ !$collapsed ? 'opacity-0' : '' }}">
                            </span>
                            <span aria-hidden="true"
                                class="block absolute h-0.5 w-5 bg-yellow-300 transform transition duration-500 ease-in-out
                                {{ !$collapsed ? '-rotate-45' : 'translate-y-1.5' }}">
                            </span>
                        </div>                        
                    </button>
                </nav>
            </div>
        {{-- </button> --}}
        @if (!$collapsed)
        <ul class="space-y-2 w">
            @if(isSuperAdmin() || isHRAdmin() || isHRRD())
            <li>
                <livewire:side-nav-drop-down label="အပြင်အဆင်များ"
                    icon='
                        <i class="fa-solid fa-gear size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '

                    :lists="[
        
        ['group'=>'Location','route_name' => 'region', 'name' => 'တိုင်းဒေသကြီး/ပြည်နယ်'],
        ['group'=>'Location','route_name' => 'district', 'name' => 'ခရိုင်'],
        ['group'=>'Location','route_name' => 'township', 'name' => 'မြို့/မြို့နယ်'],
        ['group'=>'Location','route_name' => 'training_location', 'name' => 'တည်နေရာ'],
        

        ['group'=>'Awards','route_name' => 'award_type', 'name' => 'ဘွဲ့တံဆိပ်အမျိုးအစား'],
        ['group'=>'Awards','route_name' => 'award', 'name' => 'ဘွဲ့တံဆိပ်'],
        
        ['group'=>'Education','route_name' => 'education_group', 'name' => 'ဘွဲ့အုပ်စု'],
        ['group'=>'Education','route_name' => 'education_type', 'name' => 'ဘွဲ့အမျိုးအစား'],
        ['group'=>'Education','route_name' => 'education', 'name' => 'ဘွဲ့'],
        ['group'=>'Education','route_name' => 'training_type', 'name' => 'သင်တန်းအမျိုးအစား'],

        // ['group'=>'Roles and Responsibilities','route_name' => 'post', 'name' => 'တာဝန်'],
        ['group'=>'Roles and Responsibilities','route_name' => 'ministry', 'name' => 'ဝန်ကြီးဌာန'],
        ['group'=>'Roles and Responsibilities','route_name' => 'department', 'name' => 'ဌာန'],
        ['group'=>'Roles and Responsibilities','route_name' => 'division', 'name' => 'ဌာနခွဲ'],
        ['group'=>'Roles and Responsibilities','route_name' => 'section', 'name' => 'ဌာနစိတ်'],
        
        ['group'=>'Staff and Compensation','route_name' => 'staff_type', 'name' => 'ဝန်ထမ်းအမျိုးအစား'],
        ['group'=>'Staff and Compensation','route_name' => 'payscale', 'name' => 'လစာနှုန်း'],
        ['group'=>'Staff and Compensation','route_name' => 'rank', 'name' => 'ရာထူး'],
        ['group'=>'Staff and Compensation','route_name' => 'division_rank', 'name' => 'ဌာနအလိုက်ဖွဲ့စည်းပုံ'],

        ['group'=>'Staff and Compensation','route_name' => 'penalty_type', 'name' => 'ပြစ်ဒဏ်အမျိုးအစား'],

        ['group'=>'pension','route_name' => 'pension_type', 'name' => 'ပင်စင်အမျိုးအစား'],
        ['group'=>'pension','route_name' => 'pension_year', 'name' => 'ပင်စင်နှစ်'],
    
        ['group'=>'Demographics','route_name' => 'country', 'name' => 'နိုင်ငံ'],
        ['group'=>'Demographics','route_name' => 'nationality', 'name' => 'နိုင်ငံသား'],
        ['group'=>'Demographics','route_name' => 'ethnic', 'name' => 'လူမျိုး'],
        ['group'=>'Demographics','route_name' => 'religion', 'name' => 'ဘာသာ'],
        ['group'=>'Demographics','route_name' => 'gender', 'name' => 'ကျား/မ'],
        ['group'=>'Demographics','route_name' => 'blood_type', 'name' => 'သွေးအုပ်စု'],
        ['group'=>'Demographics','route_name' => 'language', 'name' => 'ဘာသာစကား'],
    
        ['group'=>'Relation','route_name' => 'marital_status', 'name' => 'အိမ်ထောင်ရေးအခြေအနေ'],
        ['group'=>'Relation','route_name' => 'relation_type', 'name' => 'တော်စပ်ပုံအမျိုးအစား'],
        ['group'=>'Relation','route_name' => 'relation', 'name' => 'တော်စပ်ပုံ'],

        ['group'=>'Others','route_name' => 'leave_type', 'name' => 'ခွင့်အမျိုးအစား'],
        ['group'=>'Others','route_name' => 'letter_type', 'name' => 'စာအဆင့်အတန်း'],
        ['group'=>'Others','route_name' => 'difficulty_level', 'name' => 'အခက်အခဲအဆင့်'],

        ['group'=>'Others','route_name' => 'office', 'name' => 'ရုံး'],

        
                    ]"/>
            </li>
            @endif

            <li>
                <a href="{{ route('staff' , ['status'=> 1]) }}" class="{{request()->routeIs('staff') ? 'bg-white/90 text-green-700' : 'text-white'}} font-arial flex items-center p-2 font-semibold rounded-lg hover:bg-gray-100 hover:text-green-700 group" wire:navigate>
                    <i class="fa-solid fa-user-tie size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    <span class="ml-3 flex-1 text-sm"> ဝန်ထမ်း</span>
                </a>
            </li>

            @if(isFinanceAdmin())
            <li>
                <livewire:side-nav-button label="လစာအချုပ်"
                    icon='
                        <i class="fa-solid fa-money-check-dollar size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '
                    route_name="officesalary"
                    count="" />
            </li>
            @endif
             @if(!isFinanceAdmin())
            <li>
                <livewire:side-nav-button label="နေ့စား"
                    icon='
                        <i class="fa-solid fa-user size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '
                    route_name="labour"
                    count="" />
            </li>
            @endif
            @if(isAdmins())
            <li>
                @php
                $lists = [
                ];

                if (isHRAdmin() ) {
                $lists =  [
                ['group'=>'', 'route_name' => 'report', 'name' => 'ဝန်ထမ်းရေးရာ'],
                ['group'=>'', 'route_name' => 'attend_training', 'name' => 'သင်တန်းတက်ရောက်'],
                ['group'=>'', 'route_name' => 'pension', 'name' => 'ပြုန်းတီးစာရင်း'],
                ['group'=>'', 'route_name' => 'travel_abroad', 'name' => 'နိုင်ငံခြားသွားရောက်မှုများ'],
                ['group'=>'', 'route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],
                ['group'=>'', 'route_name' => 'staff_strength_list', 'name' => 'ဝန်ထမ်းအင်အားစာရင်း'],
                ['group'=>'', 'route_name' => 'employee_information', 'name' => 'ဝန်ထမ်းအချက်အလက်များ'],
                ['group'=>'', 'route_name' => 'personnel_account', 'name' => 'ဝန်ထမ်းရေးရာ+ငွေစာရင်း'],

                ];
                }

                if (isHRRD() ) {
                $lists =  [
                ['group'=>'', 'route_name' => 'attend_training', 'name' => 'သင်တန်းတက်ရောက်'],
                ['group'=>'', 'route_name' => 'travel_abroad', 'name' => 'နိုင်ငံခြားသွားရောက်မှုများ'],
                ];
                }

                if (isFinanceAdmin()) {
                $lists =
                [['route_name' => 'personnel_account', 'name' => 'ဝန်ထမ်းရေးရာ+ငွေစာရင်း'],

                [
                'route_name' => 'finance', 'name' => 'ငွေစာရင်း'

                ],
                ['route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],


                ];

                }
                if (isSuperAdmin()) {
                $lists =  $lists = [
                ['group'=>'', 'route_name' => 'report', 'name' => 'ဝန်ထမ်းရေးရာ'],
                ['group'=>'', 'route_name' => 'attend_training', 'name' => 'သင်တန်းတက်ရောက်'],
                ['group'=>'', 'route_name' => 'pension', 'name' => 'ပြုန်းတီးစာရင်း'],
                ['group'=>'', 'route_name' => 'travel_abroad', 'name' => 'နိုင်ငံခြားသွားရောက်မှုများ'],
                ['group'=>'', 'route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],
                ['group'=>'', 'route_name' => 'staff_strength_list', 'name' => 'ဝန်ထမ်းအင်အားစာရင်း'],
                ['group'=>'', 'route_name' => 'employee_information', 'name' => 'ဝန်ထမ်းအချက်အလက်များ'],
                ['group'=>'', 'route_name' => 'personnel_account', 'name' => 'ဝန်ထမ်းရေးရာ+ငွေစာရင်း'],
                ['group'=>'', 'route_name' => 'finance', 'name' => 'ငွေစာရင်း'],
                // ['route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],

                ];
                }



                @endphp

                <livewire:side-nav-drop-down label="အစီရင်ခံစာများ"
                    icon='
                        <i class="fa-solid fa-file size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '
                    :lists="$lists" />
            </li>

            @endif

            @if(isSuperAdmin())
                <li>
                    <livewire:side-nav-button label="အသုံးပြုသူများ"
                        icon='
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-yellow-300 group-hover:text-yellow-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        '
                        route_name="user_create"
                         count=""
    
                        />
                </li>
            </li>

            @endif
        </ul>
        @else
        <ul class="space-y-2 transition-all duration-300 ease-in-out">
            @if(isSuperAdmin() || isHRAdmin() || isHRRD())
            <li>
            <livewire:side-nav-drop-down 
    label=""
    icon='
        <i class="fa-solid fa-gear size-2 text-yellow-300 group-hover:text-yellow-500"></i>
    '
    :lists="[
        
        ['group'=>'Location','route_name' => 'region', 'name' => 'တိုင်းဒေသကြီး/ပြည်နယ်'],
        ['group'=>'Location','route_name' => 'district', 'name' => 'ခရိုင်'],
        ['group'=>'Location','route_name' => 'township', 'name' => 'မြို့/မြို့နယ်'],
        ['group'=>'Location','route_name' => 'training_location', 'name' => 'တည်နေရာ'],
        

        ['group'=>'Awards','route_name' => 'award_type', 'name' => 'ဘွဲ့တံဆိပ်အမျိုးအစား'],
        ['group'=>'Awards','route_name' => 'award', 'name' => 'ဘွဲ့တံဆိပ်'],
        
        ['group'=>'Education','route_name' => 'education_group', 'name' => 'ဘွဲ့အုပ်စု'],
        ['group'=>'Education','route_name' => 'education_type', 'name' => 'ဘွဲ့အမျိုးအစား'],
        ['group'=>'Education','route_name' => 'education', 'name' => 'ဘွဲ့'],
        ['group'=>'Education','route_name' => 'training_type', 'name' => 'သင်တန်းအမျိုးအစား'],

        // ['group'=>'Roles and Responsibilities','route_name' => 'post', 'name' => 'တာဝန်'],
        ['group'=>'Roles and Responsibilities','route_name' => 'ministry', 'name' => 'ဝန်ကြီးဌာန'],
        ['group'=>'Roles and Responsibilities','route_name' => 'department', 'name' => 'ဌာန'],
        ['group'=>'Roles and Responsibilities','route_name' => 'division', 'name' => 'ဌာနခွဲ'],
        ['group'=>'Roles and Responsibilities','route_name' => 'section', 'name' => 'ဌာနစိတ်'],
        
        ['group'=>'Staff and Compensation','route_name' => 'staff_type', 'name' => 'ဝန်ထမ်းအမျိုးအစား'],
        ['group'=>'Staff and Compensation','route_name' => 'payscale', 'name' => 'လစာနှုန်း'],
        ['group'=>'Staff and Compensation','route_name' => 'rank', 'name' => 'ရာထူး'],
        ['group'=>'Staff and Compensation','route_name' => 'division_rank', 'name' => 'ဌာနအလိုက်ဖွဲ့စည်းပုံ'],

        ['group'=>'Staff and Compensation','route_name' => 'penalty_type', 'name' => 'ပြစ်ဒဏ်အမျိုးအစား'],

        ['group'=>'pension','route_name' => 'pension_type', 'name' => 'ပင်စင်အမျိုးအစား'],
        ['group'=>'pension','route_name' => 'pension_year', 'name' => 'ပင်စင်နှစ်'],
    
        ['group'=>'Demographics','route_name' => 'country', 'name' => 'နိုင်ငံ'],
        ['group'=>'Demographics','route_name' => 'nationality', 'name' => 'နိုင်ငံသား'],
        ['group'=>'Demographics','route_name' => 'ethnic', 'name' => 'လူမျိုး'],
        ['group'=>'Demographics','route_name' => 'religion', 'name' => 'ဘာသာ'],
        ['group'=>'Demographics','route_name' => 'gender', 'name' => 'ကျား/မ'],
        ['group'=>'Demographics','route_name' => 'blood_type', 'name' => 'သွေးအုပ်စု'],
        ['group'=>'Demographics','route_name' => 'language', 'name' => 'ဘာသာစကား'],
    
        ['group'=>'Relation','route_name' => 'marital_status', 'name' => 'အိမ်ထောင်ရေးအခြေအနေ'],
        ['group'=>'Relation','route_name' => 'relation_type', 'name' => 'တော်စပ်ပုံအမျိုးအစား'],
        ['group'=>'Relation','route_name' => 'relation', 'name' => 'တော်စပ်ပုံ'],

        ['group'=>'Others','route_name' => 'leave_type', 'name' => 'ခွင့်အမျိုးအစား'],
        ['group'=>'Others','route_name' => 'letter_type', 'name' => 'စာအဆင့်အတန်း'],
        ['group'=>'Others','route_name' => 'difficulty_level', 'name' => 'အခက်အခဲအဆင့်'],

        
                    ]"/>
            </li>
            @endif

            <li>
                <a href="{{ route('staff' , ['status'=> 1]) }}" class="{{request()->routeIs('staff') ? 'bg-white/90 text-green-700' : 'text-white'}} font-arial flex items-center p-2 font-semibold rounded-lg hover:bg-gray-100 hover:text-green-700 group" wire:navigate>
                    <i class="fa-solid fa-user-tie size-2 text-yellow-300 group-hover:text-yellow-500"></i>

                    <!-- <span class="ml-3 flex-1 text-sm"> ဝန်ထမ်း</span> -->
                </a>
            </li>

            @if(isFinanceAdmin())
            <li>
                <livewire:side-nav-button label=""
                    icon='
                        <i class="fa-solid fa-money-check-dollar size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '
                    route_name="officesalary"
                    count="" />
            </li>
            @endif

            <li>
                <livewire:side-nav-button label=""
                    icon='
                        <i class="fa-solid fa-user size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '
                    route_name="labour"
                    count="" />
            </li>

            @if(isAdmins())
            <li>
                @php
                $lists = [

                ];

                if (isHRAdmin() ) {
                $lists = [
                ['group'=>'', 'route_name' => 'report', 'name' => 'ဝန်ထမ်းရေးရာ'],
                ['group'=>'', 'route_name' => 'attend_training', 'name' => 'သင်တန်းတက်ရောက်'],
                ['group'=>'', 'route_name' => 'pension', 'name' => 'ပြုန်းတီးစာရင်း'],
                ['group'=>'', 'route_name' => 'travel_abroad', 'name' => 'နိုင်ငံခြားသွားရောက်မှုများ'],
                ['group'=>'', 'route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],
                ['group'=>'', 'route_name' => 'staff_strength_list', 'name' => 'ဝန်ထမ်းအင်အားစာရင်း'],
                ['group'=>'', 'route_name' => 'employee_information', 'name' => 'ဝန်ထမ်းအချက်အလက်များ'],
                ['group'=>'', 'route_name' => 'personnel_account', 'name' => 'ဝန်ထမ်းရေးရာ+ငွေစာရင်း'],

                ];
                }

                if (isHRRD() ) {
                $lists = [
                ['group'=>'', 'route_name' => 'attend_training', 'name' => 'သင်တန်းတက်ရောက်'],
                ['group'=>'', 'route_name' => 'travel_abroad', 'name' => 'နိုင်ငံခြားသွားရောက်မှုများ'],

                ];
                }

                if (isFinanceAdmin()) {
                $lists =
                [['route_name' => 'personnel_account', 'name' => 'ဝန်ထမ်းရေးရာ+ငွေစာရင်း'],

                [
                'route_name' => 'finance', 'name' => 'ငွေစာရင်း'

                ],
                ['route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],


                ];

                }


                if (isSuperAdmin()) {
                $lists = [
                ['group'=>'', 'route_name' => 'report', 'name' => 'ဝန်ထမ်းရေးရာ'],
                ['group'=>'', 'route_name' => 'attend_training', 'name' => 'သင်တန်းတက်ရောက်'],
                ['group'=>'', 'route_name' => 'pension', 'name' => 'ပြုန်းတီးစာရင်း'],
                ['group'=>'', 'route_name' => 'travel_abroad', 'name' => 'နိုင်ငံခြားသွားရောက်မှုများ'],
                ['group'=>'', 'route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],
                ['group'=>'', 'route_name' => 'staff_strength_list', 'name' => 'ဝန်ထမ်းအင်အားစာရင်း'],
                ['group'=>'', 'route_name' => 'employee_information', 'name' => 'ဝန်ထမ်းအချက်အလက်များ'],
                ['group'=>'', 'route_name' => 'personnel_account', 'name' => 'ဝန်ထမ်းရေးရာ+ငွေစာရင်း'],
                ['group'=>'', 'route_name' => 'finance', 'name' => 'ငွေစာရင်း'],
                // ['route_name' => 'employee_taking_leave', 'name' => 'ခွင့်ယူသည့်ဝန်ထမ်းစာရင်း'],

                ];
                }



                @endphp

                <livewire:side-nav-drop-down label=""
                    icon='
                        <i class="fa-solid fa-file size-2 text-yellow-300 group-hover:text-yellow-500"></i>
                    '
                    :lists="$lists" />
            </li>

            @endif

            @if(isSuperAdmin())
            <li>
                <livewire:side-nav-drop-down label=""
                    icon='
                        <i class="fa-solid fa-users size-2 text-yellow-300 group-hover:text-yellow-500"></i>

                    '
                    :lists="[
                        ['route_name' => 'user_create', 'name' => 'user_create'],
                    ]" />
            </li>

            @endif
        </ul>
        @endif
    </div>
</aside>
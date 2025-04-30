<div class="w-full overflow-y-auto">
    
    <div class="flex justify-center items-center mb-4 mt-2"><br>
        <h2 class="text-xl font-bold text-gray-700">ဝန်ထမ်းရေးရာ Reports</h2>
       
    </div>

    <div class="overflow-x-auto mt-6 h-[80vh]">
        <table class="min-w-full overflow-y-scroll border-collapse border border-gray-200">
            <thead class="bg-green-700">
                <tr>
                    <th class="px-4 py-2 border border-gray-200 text-left text-sm font-semibold text-white">
                        No
                    </th>
                    <th class="px-4 py-2 border border-gray-200 text-left text-sm font-semibold text-white">
                        CodeNo
                    </th>
                    <th class="px-4 py-2 border border-gray-200 text-left text-sm font-semibold text-white">
                        Report Name
                    </th>
                    <th class="px-4 py-2 border border-gray-200 text-left text-sm font-semibold text-white">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>

                @foreach ($reports as $index => $report)
                    <tr class=" {{ $loop->odd ? 'bg-gray-50' : 'bg-white' }} hover:bg-[#dedede]">
                        <td class="px-4 py-2 border border-gray-200 text-sm text-gray-700">
                            {{ en2mm($index + 1) }}
                        </td>
                        <td class="px-4 py-2 border border-gray-200 text-sm text-gray-700">
                          {{ 'PA' . str_pad($report['id'], 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-4 py-2 border border-gray-200 text-sm text-gray-700">
                            {{ $report['name'] }}
                        </td>
                        <td class="px-4 py-2 border border-gray-200 text-sm">
                            <a href="#"
                                class="bg-green-700 text-white px-3 py-1 rounded hover:bg-green-500 focus:outline-none"
                                wire:click.prevent="showReport({{ $report['id'] }})">
                                <span>Show</span>
                            </a>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
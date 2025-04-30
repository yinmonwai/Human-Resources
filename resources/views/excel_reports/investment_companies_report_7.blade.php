

    <style type="text/css">
        page{
            background: white;
        }

        page[size="A4"] {
            width: 210mm;
            height: 297mm;
        }

        @media print {
            body, page {
                margin: 0;
                box-shadow: 0;
            }
        }

        body {
           font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }

        .container {
            width: 100%;
            margin-bottom: 16px;
        }

        h1, h3 {
            font-weight: 400;
            font-size: 16px;
            text-align: center;
            margin-bottom: 8px;
        }

        .table-container {
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            font-weight: bold;
        }

        .font-bold {
            font-weight: bold;
        }



    </style>
</head>
<body>
        <div class="container">
            <div class="table-container">
                <table class="">
                    <tr>
                        <th colspan="26" style="font-weight:bold;">
                            ရင်းနှီးမြှုပ်နှံမှုနှင့် နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                        </th> 
                    </tr>
                    <tr>
                        <th colspan="26" style="font-weight:bold;">
                            ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                        </th>
                    </tr>
                    <tr>
                        <th colspan="26" style="font-weight:bold;">
                            {{mmDateFormat($year,$month)}}
                        </th>
                    </tr>
                </table>

                <table>
                    <thead>
                        <tr>
                            <th rowspan="3" style="font-weight:bold;">စဥ်</th>
                            <th rowspan="3" style="font-weight:bold;">ဌာန</th>
                            <th colspan="3" style="font-weight:bold;">မူလအင်အား</th>
                            <th colspan="9" style="font-weight:bold;">ပြုန်းတီးအင်အား</th>
                            <th colspan="3" style="font-weight:bold;">ထပ်မံခန့်ထားခြင်း</th>
                            <th colspan="6" style="font-weight:bold;">ပြောင်းရွေ့အင်အား</th>
                            <th colspan="3" style="font-weight:bold;">လက်ကျန်အင်အား</th>
                        </tr>
                        <tr>
                            <th rowspan="2" style="font-weight:bold;">အရာရှိ</th>
                            <th rowspan="2" style="font-weight:bold;">အခြား</th>
                            <th rowspan="2" style="font-weight:bold;">ပေါင်း</th>
                            <th colspan="2" style="font-weight:bold;">သေဆုံး</th>
                            <th colspan="2" style="font-weight:bold;">နုတ်ထွက်</th>
                            <th colspan="2" style="font-weight:bold;">ထုတ်ပစ်</th>
                            <th colspan="2" style="font-weight:bold;">ပင်စင်</th>
                            <th rowspan="2" style="font-weight:bold;">ပေါင်း</th>
                            <th rowspan="2" style="font-weight:bold;">အရာရှိ</th>
                            <th rowspan="2" style="font-weight:bold;">အခြား</th>
                            <th rowspan="2" style="font-weight:bold;">ပေါင်း</th>
                            <th colspan="3" style="font-weight:bold;">ထွက်ခွာ</th>
                            <th colspan="3" style="font-weight:bold;">ရောက်ရှိ</th>
                            <th rowspan="2" style="font-weight:bold;">အရာရှိ</th>
                            <th rowspan="2" style="font-weight:bold;">အခြား</th>
                            <th rowspan="2" style="font-weight:bold;">ပေါင်း</th>
                        </tr>
                        <tr>
                            <th style="font-weight:bold;">ရှိ</th>
                            <th style="font-weight:bold;">ခြား</th>
                            <th style="font-weight:bold;">ရှိ</th>
                            <th style="font-weight:bold;">ခြား</th>
                            <th style="font-weight:bold;">ရှိ</th>
                            <th style="font-weight:bold;">ခြား</th>
                            <th style="font-weight:bold;">ရှိ</th>
                            <th style="font-weight:bold;">ခြား</th>
                            <th style="font-weight:bold;">ရှိ</th>
                            <th style="font-weight:bold;">ခြား</th>
                            <th style="font-weight:bold;">ပေါင်း</th>
                            <th style="font-weight:bold;">ရှိ</th>
                            <th style="font-weight:bold;">ခြား</th>
                            <th style="font-weight:bold;">ပေါင်း</th>
                        </tr>
                    </thead>
                    
                    <tbody class="md:w-auto">
                        <tr>
                            @php
                            $count=1;
                            @endphp
                            <td>{{en2mm(++$count)}}</td>
                            <td>
                                ရင်းနှီးမြှုပ်နှံမှုနှင့်<br>ကုမ္ပဏီများ<br>ညွှန်ကြားမှုဦးစီးဌာန</td>
                                @php
                                $highstaff1 =$high_staffs
                                @endphp
                            <td>{{ $highstaff1 ? en2mm($highstaff1):'-'}}</td>
                            @php
                            $lowstaff1 =$low_staffs
                            @endphp
                            <td>{{ $lowstaff1 ? en2mm($lowstaff1) : '-'}}</td>
                            @php
                            $totalhighlowstaff1 =$high_staffs + $low_staffs
                            @endphp
                            <td>{{ $totalhighlowstaff1 ? en2mm($totalhighlowstaff1) : '-'}}
                            </td>
                            @php
                            $highreducedstaff1 =$high_reduced_staffs->where('retire_type_id', 1)->count()
                            @endphp
                            <td>
                                {{ $highreducedstaff1 ? en2mm($highreducedstaff1) : '-'}}</td>
                                @php
                                $lowreducedstaff1=$low_reduced_staffs->where('retire_type_id', 1)->count()
                                @endphp
                            <td>
                                {{ $lowreducedstaff1 ? en2mm($lowreducedstaff1):'-'}}</td>
                                @php
                                $highreducedstaff2=$high_reduced_staffs->where('retire_type_id', 2)->count()
                                @endphp
                            <td>
                                {{ $highreducedstaff2 ? en2mm($highreducedstaff2):'-'}}</td>
                                @php
                                $lowreducedstaff2=$low_reduced_staffs->where('retire_type_id', 2)->count()
                                @endphp
                            <td>
                               {{ $lowreducedstaff2 ? en2mm($lowreducedstaff2):'-'}}</td>
                               @php
                               $highreducedstaff3 =$high_reduced_staffs->where('retire_type_id', 4)->count()
                               @endphp
                            <td>
                               {{ $highreducedstaff3 ? en2mm($highreducedstaff3):'-'}}</td>
                               @php
                               $lowreducedstaff3 =$low_reduced_staffs->where('retire_type_id', 4)->count()
                               @endphp
                            <td>
                                {{ $lowreducedstaff3 ? en2mm($lowreducedstaff3) : '-'}}</td>
                                @php
                                $highreducedstaff4 =$high_reduced_staffs->where('retire_type_id', 5)->count()
                                @endphp
                            <td>
                               {{ $highreducedstaff4 ? en2mm($highreducedstaff4):'-'}}</td>
                               @php
                               $lowreducedstaff4=$low_reduced_staffs->where('retire_type_id', 5)->count()
                               @endphp
                            <td>
                                {{ $lowreducedstaff4 ? en2mm($lowreducedstaff4):'-'}}</td>
                                @php
                                $totalreducedstaff=$total_reduced_staffs->count()
                                @endphp
                            <td>
                                {{ $totalreducedstaff ? en2mm($totalreducedstaff):'-'}}</td>
                                @php
                                $highnewstaff=$high_new_staffs
                                @endphp
                            <td>{{ $highnewstaff ? en2mm($highnewstaff):'-'}}</td>
                            @php
                            $lownewstaff=$low_new_staffs
                            @endphp
                            <td>{{ $lownewstaff ? en2mm($lownewstaff):'-'}}</td>
                            @php
                            $totalnewstaff=$total_new_staffs
                            @endphp
                            <td>{{ $totalnewstaff ? en2mm($totalnewstaff):'-'}}</td>
                            @php
                            $highleavestaff=$high_leave_staffs
                            @endphp
                            <td>{{ $highleavestaff ? en2mm($highleavestaff):'-'}}</td>
                            @php
                            $lowleavestaff=$low_leave_staffs
                            @endphp
                            <td>{{ $lowleavestaff ? en2mm($lowleavestaff):'-'}}</td>
                            @php
                            $totalleavestaff=$total_leave_staffs
                            @endphp
                            <td>{{ $totalleavestaff ? en2mm($totalleavestaff):'-'}}</td>
                            @php
                            $hightransferstaff=$high_transfer_staffs
                            @endphp
                            <td>{{ $hightransferstaff ? en2mm($hightransferstaff):'-'}}</td>
                            @php
                            $lowtransferstaff=$low_transfer_staffs
                            @endphp
                            <td>{{ $lowtransferstaff ? en2mm($lowtransferstaff): '-'}}</td>
                            @php
                            $totaltransferstaff=$total_transfer_staffs
                            @endphp
                            <td>{{ $totaltransferstaff ? en2mm($totaltransferstaff) :'-'}}
                            </td>
                            @php
                            $highleftstaff=$high_left_staffs
                            @endphp
                            <td>{{ $highleftstaff ? en2mm($highleftstaff):'-'}}</td>
                            @php
                            $lowleftstaff=$low_left_staffs
                            @endphp
                            <td>{{ $lowleftstaff ? en2mm($lowleftstaff):'-'}}</td>
                            @php
                            $totalleftstaff=$total_left_staffs
                            @endphp
                            <td>{{ $totalleftstaff ? en2mm($totalleftstaff) : '-'}}</td>
                        </tr>
                        <tr class="font-bold">

                            <td></td>
                            <td></td>
                            @php
                            $highstaff2 =$high_staffs
                            @endphp
                            <td>{{ $highstaff2 ? en2mm($highstaff2) : '-'}}</td>
                            @php
                            $lowstaff2 =$low_staffs
                            @endphp
                            <td>{{ $lowstaff2 ? en2mm($lowstaff2):'-'}}</td>
                            @php
                            $highlowstaff2=$high_staffs + $low_staffs
                            @endphp
                            <td>
                               {{ $highlowstaff2 ? en2mm($highlowstaff2) : '-'}}</td>
                               @php
                               $totalhighreducedstaff1=$high_reduced_staffs->where('retire_type_id', 1)->count()
                               @endphp
                            <td>
                               {{ $totalhighreducedstaff1 ? en2mm($totalhighreducedstaff1):'-'}}</td>
                               @php
                               $totallowreducedstaff1=$low_reduced_staffs->where('retire_type_id', 1)->count()
                               @endphp
                            <td>
                               {{ $totallowreducedstaff1 ? en2mm($totallowreducedstaff1):'-'}}</td>
                               @php
                               $totalhighreducedstaff2 =$high_reduced_staffs->where('retire_type_id', 2)->count()
                               @endphp
                            <td>
                                {{ $totalhighreducedstaff2 ? en2mm($totalhighreducedstaff2):'-'}}</td>
                                @php
                                $totallowreducedstaff2=$low_reduced_staffs->where('retire_type_id', 2)->count()
                                @endphp
                            <td>
                                {{ $totallowreducedstaff2 ? en2mm($totallowreducedstaff2) : '-'}}</td>
                                @php
                                $totalhighreducedstaff3=$high_reduced_staffs->where('retire_type_id', 4)->count()
                                @endphp
                            <td>
                                {{ $totalhighreducedstaff3 ? en2mm($totalhighreducedstaff3): '-'}}</td>
                                @php
                                $totallowreducedstaff3=$low_reduced_staffs->where('retire_type_id', 4)->count()
                                @endphp
                            <td>
                                {{ $totallowreducedstaff3 ? en2mm($totallowreducedstaff3):'-'}}</td>
                                @php
                                $totalhighreducedstaff4 =$high_reduced_staffs->where('retire_type_id', 5)->count()
                                @endphp
                            <td>
                               {{ $totalhighreducedstaff4 ? en2mm($totalhighreducedstaff4):'-'}}</td>
                               @php
                               $totallowreducedstaff4=$low_reduced_staffs->where('retire_type_id', 5)->count()
                               @endphp
                            <td>
                               {{ $totallowreducedstaff4 ? en2mm($totallowreducedstaff4):'-'}}</td>
                               @php
                               $totalreducedstaff2=$total_reduced_staffs->count()
                               @endphp
                            <td>
                                {{ $totalreducedstaff2 ? en2mm($totalreducedstaff2):'-' }}</td>
                                @php
                                $totalhighnewstaff=$high_new_staffs
                                @endphp
                            <td>{{ $totalhighnewstaff ? en2mm($totalhighnewstaff):'-'}}</td>
                            @php
                                $totallownewstaff=$low_new_staffs
                            @endphp
                            <td>{{ $totallownewstaff ? en2mm($totallownewstaff):'-'}}</td>
                            @php
                            $totalnewstaff2=$total_new_staffs
                            @endphp
                            <td>{{ $totalnewstaff2 ? en2mm($totalnewstaff2):'-'}}</td>
                            @php
                            $totalhighleavestaff=$high_leave_staffs
                            @endphp
                            <td>{{ $totalhighleavestaff ? en2mm($totalhighleavestaff):'-'}}</td>
                            @php
                            $totallowleavestaff=$low_leave_staffs
                            @endphp
                            <td>{{ $totallowleavestaff ? en2mm($totallowleavestaff):'-'}}</td>
                            @php
                                $totalleavestaff2=$total_leave_staffs
                            @endphp
                            <td>{{ $totalleavestaff2 ? en2mm($totalleavestaff2):'-'}}</td>
                            @php
                            $totalhightransferstaff=$high_transfer_staffs
                            @endphp
                            <td>{{ $totalhightransferstaff ? en2mm($totalhightransferstaff) : '-'}}
                            </td>
                            @php
                            $totallowtransferstaff=$low_transfer_staffs
                            @endphp
                            <td>{{ $totallowtransferstaff ? en2mm($totallowtransferstaff):'-'}}</td>
                            @php
                            $totaltransferstaff2=$totalhightransferstaff+$totallowtransferstaff
                            @endphp
                            <td>{{ $totaltransferstaff2 ? en2mm($totaltransferstaff2) : '-'}}
                            </td>
                            @php
                            $totalhighleftstaff=$high_left_staffs
                            @endphp
                            <td>{{ $totalhighleftstaff ? en2mm($totalhighleftstaff):'-'}}</td>
                            @php
                            $totallowleftstaff=$low_left_staffs
                            @endphp
                            <td>{{ $totallowleftstaff ? en2mm($totallowleftstaff):'-'}}</td>
                            @php
                            $totalleftstaff2=$total_left_staffs
                            @endphp
                            <td>{{ $totalleftstaff2 ? en2mm($totalleftstaff2):'-'}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>




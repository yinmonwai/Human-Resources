<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
    body {
        font-family: 'pyidaungsu', sans-serif !important;
        font-size: 13px;
    }

    h1 {
        text-align: center;
        font-size: 1rem;
        font-weight: bold;
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #ccc;
    }

    th,
    td {
        padding: 10px;
        text-align: left;
        font-size: 0.875rem;
        font-weight: 500;
        color: #555;
        border: 1px solid #ccc;
    }

    th {
        background-color: #f2f2f2;
        font-weight: 600;
    }

    .text-center {
        text-align: center;
    }

    .text-bold {
        font-weight: bold;
    }

    .bg-gray {
        background-color: #f2f2f2;
    }
</style>
</head>
<body>
    <div class="table-container">
        <table class="">
            <tr>
                <th colspan="11" style="font-weight:bold; align:center">
                    ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                </th>
            </tr>
            <tr>
                <th colspan="11" style="font-weight:bold; align:center">
                    {{formatDMYmm(Carbon\Carbon::now())}}ရက်နေ့ လက်ရှိဌာနသို့ ရောက်ရှိတာဝန်ထမ်းဆောင်သည့်စာရင်း
                </th>
            </tr>

        </table>

        <table>
            <thead>
                <tr class="bg-gray">
                    <th>စဥ်</th>
                    <th>အမည်</th>
                    <th>ရာထူး</th>
                    <th>နိုင်ငံသားစိစစ်ရေး<br>အမှတ်</th>
                    <th>မွေးနေ့သက္ကရာဇ်</th>
                    <th>အလုပ်စတင်<br>ဝင်ရောက်သည့်<br>ရက်စွဲ</th>
                    <th>လက်ရှိ<br>အဆင့်ရ<br>ရက်စွဲ</th>
                    <th>လက်ရှိဌာန<br>ရောက်ရှိ<br>ရက်စွဲ</th>
                    <th>ဌာနခွဲ</th>
                    <th>ပညာအရည်အချင်း</th>
                    <th>ပင်စင်ပြည့်<br>သည့်နေ့စွဲ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffs as $staff)
                          <tr>
                                <td>
                                    {{ en2mm($loop->index + 1) }}
                                </td>
                                <td>{{ $staff->name }}
                                </td>
                                <td>
                                    {{ $staff->current_rank?->name }}
                                </td>
                                <td>
                                    {{ $staff->nrc_region_id->name . $staff->nrc_township_code->name . $staff->nrc_sign->name . $staff->nrc_code }}
                                </td>
                                @php
                                    $dob = \Carbon\Carbon::parse($staff->dob);
                                    $now = \Carbon\Carbon::now()->endOfMonth();
                                    // $years = $dob->diff($now)->y;
                                    $diff = $dob->diff($now);
                                    // $months = ceil($dob->copy()->addYears($years)->diffInMonths($now));
                                    $age = $diff->y . ' နှစ် ၊ ' . $diff->m . ' လ';
                                @endphp
                                {{-- <td>
                                    {{ formatDMYmm($staff->dob) }}<br>{{ en2mm($age) }}
                                </td> --}}
                                <td>
                                    {{ formatDMYmm($staff->dob) }}<br>{{ en2mm($age) }}
                                </td>
                                @php
                                    $government_staff_started_date = \Carbon\Carbon::parse($staff->government_staff_started_date,);
                                    $now = \Carbon\Carbon::now()->endOfMonth();

                                     $diff = $government_staff_started_date->diff($now);

                                    $age = $diff->y . ' နှစ် ၊ ' . $diff->m . ' လ';

                                @endphp
                                <td>
                                    {{ formatDMYmm($staff->government_staff_started_date) }}
                                    <br>
                                    {{ en2mm($age) }}
                                </td>
                                @php
                                    $current_rank_date = \Carbon\Carbon::parse($staff->current_rank_date);
                                    $now = \Carbon\Carbon::now()->endOfMonth();
                                    $years = $current_rank_date->diff($now)->y;
                                     $diff = $current_rank_date->diff($now);
                                   $age = $diff->y . ' နှစ် ၊ ' . $diff->m . ' လ';


                                @endphp
                                <td>
                                    {{ formatDMYmm($staff->current_rank_date) }}
                                    <br>{{ en2mm($age) }}
                                </td>
                                @php
                                    $join_date = \Carbon\Carbon::parse($staff->join_date);
                                    $now = \Carbon\Carbon::now()->endOfMonth();
                                   $diff = $join_date->diff($now);
                                   $age = $diff->y . ' နှစ် ၊ ' . $diff->m . ' လ';
                                @endphp
                                <td>
                                    {{ formatDMYmm($staff->join_date) }}<br>
                                    {{ en2mm($age) }}
                                </td>
                                <td>
                                    {{ $staff->current_division?->name }}
                                </td>
                                <td>
                                    @foreach ($staff->staff_educations as $edu)
                                        <div >

                                            <span>{{ $edu->education?->name }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    {{ formatDMYmm(Carbon\Carbon::parse($staff->dob)->addYears($pension)->format('d-m-Y')) }}
                                </td>
                            </tr>

                        @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>

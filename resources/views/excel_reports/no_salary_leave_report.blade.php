<table>
    <thead>
        <tr>
            <th colspan="6">ရင်းနှီးမြှပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန</th>
        </tr>
        <tr>
            <th colspan="6">ရင်း�နှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</th>
        </tr>
        <tr>
            <th colspan="6">လစာမဲ့ ခွင့်လစာ တွက်ချက်မှုဇယား</th>
        </tr>
        <tr>
            <th>အမည်</th>
            <th>ရာထူး</th>
            <th>ခွင့်အမျိုးအစား</th>
            <th>ခွင့်ယူသည့်ကာလ</th>
            <th>ရုံးမိန့်</th>
            <th>ဖြတ်တောက်ရမည့်ခွင့်လစာ</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($leaves as $leave)
            <tr>
                <td>{{ $leave->staff->name ?? 'N/A' }}</td>
                <td>{{ $leave->staff->current_rank->name ?? 'N/A' }}</td>
                <td>{{ $leave->leave_type->name ?? 'N/A' }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($leave->from_date)->format('Y-m-d') }} - 
                    {{ \Carbon\Carbon::parse($leave->to_date)->format('Y-m-d') }}
                </td>
                <td>{{ $leave->order_no }}</td>
                <td>
                    @php
                        $fromDate = \Carbon\Carbon::parse($leave->from_date);
                        $toDate = \Carbon\Carbon::parse($leave->to_date);
                        $dateDifference = $fromDate->diffInDays($toDate) + 1;
                    @endphp
                    {{ $leave->staff?->current_salary / 30 * $dateDifference }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Staff Salary List</title>
    <style type="text/css">
      
        body {
           font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        th {
            font-weight: bold;
        }

        .header-row {
            background-color: #f0f0f0;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>အမည်</th>
                <th>-</th>
                <th>{{ $name }}</th>
            </tr>
            <tr>
                <th>ရာထူး</th>
                <th>-</th>
                <th>{{ $rank }}</th>
            </tr>
            <tr>
                <th>လစာနှုန်း</th>
                <th>-</th>
                <th>{{ $payscale}}</th>
            </tr>
            @foreach ($salaries as $salary)
                <tr>
                    <th>{{ \Carbon\Carbon::parse($salary->salary_month)->format('M-y') }}</th>
                    <th></th>
                    <th>{{ $total_salary }}</th>
                </tr>
                <tr>
                    <th></th>
                    <th></th>
                    <th>{{ $total_salary }}</th>
                </tr>
            @endforeach
            <tr>
                <th colspan="3">တစ်နှစ်အတွင်းဝင်ငွေစုစုပေါင်း</th>
                <th>=</th>
                <th></th>
                <th></th>
                <th></th>
                <th>=</th>
                <th>{{ $total_salary }}</th>
            </tr>
            @if(isset($tax_relief_20_percent) && $tax_relief_20_percent != null)
                <tr>
                    <th colspan="3">အခြေခံသက်သာခွင့် (၂၀%)</th>
                    <th>=</th>
                    <th>{{ $tax_relief_20_percent }}</th>
                </tr>
            @endif
            <tr>
                <th colspan="3">အတူနေမိဘအတွက်သက်သာခွင့်</th>
            </tr>
            <tr>
                <th colspan="3">(တစ်ဦး ၁၀၀၀၀၀၀စီ* ဦး)</th>
            </tr>
            <tr>
                <th colspan="3">အိမ်ထောင်ဖက်အတွက်သက်သာခွင့်</th>
                <th>=</th>
            </tr>
            <tr>
                <th colspan="3">သားသမီး ၂ ဦးအတွက်သက်သာခွင့်</th>
            </tr>
            <tr>
                <th colspan="3">(တစ်ဦး ၅၀၀၀၀၀စီ*၁ဦး)</th>
                <th>=</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="3">(နုတ်)သက်သာခွင့်စုစုပေါင်း</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>=</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="3">အခွန်စည်းကြပ်ရန်ဝင်ငွေ</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>=</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="3">ကျပ်သိန်း၂၀ အထိ (၀%) ဖြင့်</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>=</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="3">၂၀၀၀၀၀၁ မှ ၅၀၀၀၀၀၀ အထိ</th>
            </tr>
            <tr>
                <th>၅% ဖြင့်</th>
            </tr>
            <tr>
                <th colspan="3">တစ်နှစ်ကျသင့်အခွန်</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>=</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="3">တစ်လကျသင့်အခွန်</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>=</th>
                <th></th>
            </tr>
            <tr></tr>
            <tr></tr>
            <tr>
                <th colspan="3">အတူနေမိဘ</th>
                <th colspan="3">သန်းခေါင်စာရင်းတွင်ပါရမည်။</th>
            </tr>
            <tr>
                <th colspan="3">အိမ်ထောင်ဖက်</th>
                <th>ဝင်ငွေမရှိသူဖြစ်ရမည်။</th>
            </tr>
            <tr>
                <th colspan="2">သားသမီး</th>
                <th>
                <th colspan="2">ဝင်ငွေမရှိသူဖြစ်ရမည်။</th>
            </tr>
            <tr>
                <th colspan="6">မှတ်ပုံတင်မိတ္တူ၊သန်းခေါင်စာရင်းမိတ္တူ 2 စုံ စီကူးပေးပါရန်</th>
            </tr>
            <tr>
                <th colspan="3">၁ မှ ၂၀၀၀၀၀၀ အထိ</th>
                <th colspan="2">၀%</th>
            </tr>

            <tr>
                <th colspan="3">၂၀၀၀၀၀၁ မှ  ၅၀၀၀၀၀၀ အထိ</th>
                <th colspan="2">၅%</th>
            </tr>
            <tr>
                <th colspan="3">၅၀၀၀၀၀၁ မှ ၁၀၀၀၀၀၀၀ အထိ</th>
                <th colspan="2">၁၀%</th>
            </tr>
            <tr>
                <th colspan="3">၁၀၀၀၀၀၀၁ မှ၂၀၀၀၀၀၀၀ အထိ</th>
                <th colspan="2">၁၅%</th>
            </tr>
            <tr>
                <th colspan="3">၂၀၀၀၀၀၀၁ မှ ၃၀၀၀၀၀၀၀ အထိ</th>
                <th colspan="2">၂၀%</th>
            </tr>
            <tr>
                <th colspan="3">၃၀၀၀၀၀၀၁ နှင့် အထက်</th>
                <th colspan="2">၂၅%</th>
            </tr>
        </thead>
    </table>
    
   
</body>

</html>

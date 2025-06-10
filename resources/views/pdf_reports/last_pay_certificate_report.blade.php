<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Last Pay Certificate</title>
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
        h1 {
            text-align: center;
            font-weight: bold;
            font-size: 1.25rem;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .table-border-none {
            border: none;
        }
        .label {
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-justify {
            text-align: justify;
        }
        .text-sm {
            font-size: 0.875rem;
        }
        .mb-4 {
            margin-bottom: 16px;
        }
        .mb-2 {
            margin-bottom: 8px;
        }
        .font-semibold {
            font-weight: 600;
        }
        .underline {
            text-decoration: underline;
        }
        .flex-row {
            display: table-row;
        }
        .flex-cell {
            display: table-cell;
            padding: 4px;
            vertical-align: top;
        }
        .rate-cell {
            padding-left: 16px;
        }




        h2, h3 {
            text-align: center;
            margin-bottom: 15px;
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
        }

        h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .mb-2, .mb-4 {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .content-table td {
            padding: 5px;
        }

        .text-justify {
            text-align: justify;
        }

        .section-title {
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
        }

        table {
            width: 100%;
            margin-top: 10px;
        }

        .border-none td {
            border: none;
        }  

        td {
            padding: 8px;
            vertical-align: top;
        }
        .custom-table {
    width: 100%; 
    border-collapse: collapse;
    margin-top: 10px; 
}

.custom-table th, 
.custom-table td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd; 
}

.custom-table th {
    background-color: #f2f2f2; 
    font-weight: bold;
}

.custom-table tbody tr:nth-child(even) {
    background-color: #f9f9f9; 
}

.custom-table tbody tr:hover {
    background-color: #f1f1f1; 
}



.container {
            margin-top: 24px;
            text-align: center;
        }
        h3 {
            font-weight: 600;
            margin-bottom: 16px;
        }
        ol {
            list-style-type: decimal;
            padding-left: 20px;
            margin: 0;
            list-style-position: inside;
        }
        li {
            margin-bottom: 8px;
            line-height: 1.5;
        }
        .exception {
            margin-top: 12px;
            font-style: italic;
        }


    </style>
</head>
<body>

@php
    use Carbon\Carbon;
@endphp
    <page size="A4">
        <h1>Last Pay Certificate</h1>

<table class="border-none-td mb-2">
    <tr>
        <td class="mb-2">Certificate 
            {{-- {{ $staff->gender_id == 1 ? 'ဦး' : 'ေဒါ်' }} --}}
                    {{ $staff->name }}
                     ({{ $staff->currentRank->name ?? '' }} )
            </td>
    </tr>
    <tr>
        <td class="text-justify">
            <span style="line-height: 2">of the {{ $staff->current_division->name }}<br>
            proceeding on  {{ $toDivisionName }} သို့ ပြောင်းရွေ့တာဝန်ထမ်းဆောင်ခြင်း...............<br>
            to-ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန၊ရင်းနှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန၏  {{ en2mm($ordered_date) ?? '_________' }} နေ့စွဲပါ စာအမှတ်၊၂၂/၂၁/၀၂({{ en2mm($order_no) ?? '_________' }}) 
            </span>
        </td>
    </tr>
</table>

<table class="border-none-td mb-4">
    <tr>
        <td>2. He has been paid up to-  {{ en2mm($paid_up_to_date) ?? '_________' }}<br>at the following rates:</td>
    </tr>
</table>

<table class="border-none-td mb-4">
    <tr class="flex-row">
        <td class="flex-cell label">Pay</td>
        <td class="flex-cell label">Particulars</td>
        <td class="flex-cell label rate-cell">Rate</td>
    </tr>
    <tr class="flex-row">
        <td class="flex-cell"></td>
        <td class="flex-cell">................</td>
        <td class="flex-cell rate-cell">{{ en2mm($amount) ?? '_________' }} / -- ({{ $staff->payscale->name ?? '' }})</td>
    </tr>
    <tr class="flex-row">
        <td class="flex-cell"></td>
        <td class="flex-cell">................</td>
        <td class="flex-cell rate-cell">{{ en2mm($actualAmount) ?? '_________' }} / -- ({{ ToMMKText($actualAmount) }} တိတိ)</td>
    </tr>
</table>

<!-- Repeat this pattern for additional sections -->

<table class="border-none-td mb-4">
    <tr>
        <td>....နိုင်ငံ့ဝန်ထမ်းထောက်ပံ့ကြေး  {{ en2mm(getStartOfMonth($staff->payUpToDate->last()?->paid_up_to_date)) }} မှ  {{ en2mm($staff->payUpToDate->last()?->paid_up_to_date) }} ထိ {{ en2mm($actualaddition ?? '-') }} အားထုတ်ပေးပြီးဖြစ်ပါသည်.......<br>...............................................</td>
    </tr>
</table>

<table class="border-none-td mb-4">
    <tr>
        <td>3. He made over charge of the office of <span class="underline">{{ $staff->current_division->name }}</span><br>on the <span class="underline">နံနက်ပိုင်း</span> noon of <span class="underline">{{ en2mm(getNextDay($staff->payUpToDate->last()?->paid_up_to_date)) }}</span>.</td>
    </tr>
</table>

<!-- Additional sections follow the same format -->

<table class="border-none-td text-center mb-4">
    <tr>
        <td>...................................</td>
        <td>...................................</td>
    </tr>
    <tr>
        <td class="font-semibold">(Signature)</td>
        <td class="font-semibold">(Signature of Head of Office/Gazetted Officer)</td>
    </tr>
    <tr>
        <td class="text-sm">(Designation)</td>
        <td class="text-sm">(Designation)</td>
    </tr>
</table>
<h2>REVERSE</h2>
    <h3>Details of Recoveries</h3>

    <div class="mb-2">
        <label>Nature of recovery  {{ $staff->name }}
                     ({{ $staff->currentRank->name ?? '' }} )</label>
        <p class="text-justify">
            <span> Amount K........................................................................................<br>To be recovered in ........................... instalments.</span> 
        </p>
    </div>

    <div class="mb-4">
        <p class="section-title">Deductions made from leave salary</p>
    </div>

    <table class="content-table border-none">
        <tr>
            <td><label>From</label></td>
            <td><label>to</label></td>
            <td><label>on account of K</label></td>
        </tr>
        <tr>
            <td><label>From</label></td>
            <td><label>to</label></td>
            <td><label>on account of K</label></td>
        </tr>
        <tr>
            <td><label>From</label></td>
            <td><label>to</label></td>
            <td><label>on account of K</label></td>
        </tr>
    </table>
    <div class="container">
        
        <div class="custom-table">
            <table>
                <thead>
                    <tr>
                        <th>Names of months</th>
                        <th>Pay</th>
                        <th>အပိုထောက်ပံ့ကြေး</th>
                        <th>Gratuity,Fee,etc</th>
                        <th>Funds and Other Deductions</th>
                        <th>Amount of income-tax recovered</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                         <tr>
                                <td style="width: 200px;">
                                @foreach ($year as $y)
                                <div style="display: flex">
                                    <div>{{ Carbon::parse($y)->format('F')}}</div><div> - </div><div>{{ Carbon::parse($y)->format('Y')}}</div>
                                </div>
                                @endforeach
                                <div>
                                    <div>{{ Carbon::parse($paid_up_to_date)->format('F')}}</div><div> - </div><div>{{ Carbon::parse($paid_up_to_date)->format('Y')}}</div>
                                </div>
                            </td>
                            <td>
                                @foreach ($actual_current_salary as $month => $salary)
                                <div>{{ en2mm($salary ?? '-') }}</div>
                                @endforeach
                                <div>{{ en2mm($actualAmount ?? '-') }}</div>
                            </td>

                            <td>
                                @foreach ($addition as $month => $additions)
                                <div>{{ en2mm($additions ?? '-') }}</div>
                                @endforeach
                                <div>{{ en2mm($actualaddition ?? '-') }}</div>
                            </td>
                            <td>
                                @foreach ($gratuity as $month => $gratuities)
                                <div>{{ en2mm($gratuities ?? '-') }}</div>
                                @endforeach
                                <div>{{ en2mm($actualgratuity ?? '-') }}</div>
                            </td>
                            <td>
                                
                            </td>
                            <td>
                                @foreach ($tax as $month => $taxs)
                                <div>{{ en2mm($taxs ?? '-') }}</div>
                                @endforeach
                                <div>{{ en2mm($actualTax ?? '-') }}</div>
                            </td>

                            <td>
                                @foreach ($year as $y)
                                <div>-</div>
                                @endforeach
                                <di>{{ en2mm($staff->payUpToDate->last()?->paid_up_to_date) ?? '_________' }} အထိလစာပေးပြီး</div>
                            </td>
                            </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="container">
        <h3>INSTRUCTIONS</h3>
        <ol>
            <li>If the Government servant is employed at Rangoon, the certificate should be given by the Accountant-General, Burma. If elsewhere, by the Treasury Officer concerned.</li>
            <li>If he has to pass through Rangoon in proceeding to duty in another province, the certificate should be given by the officer-in-charge of the Treasury from which he last drew pay, and countersigned by the Accountant-General, Burma.</li>
            <li class="exception">Exception. As an exception to Rules (1) and (2) above, the last pay certificates of non-gazette officers transferred from one province or circle of audit to another, or from one place to another in the same province or circle of audit, may be given by the head of the office, and need not be counter-signed by the Audit Officer concerned.</li>
            <li>A Government servant who has drawn his leave salary in India should before returning to duty obtain a last pay certificate from the Audit Officer by whom or within whose jurisdiction his leave salary was last paid.</li>
        </ol>
    </div>
    
    


    </page>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rank Salary List</title>
    <style type="text/css">
       
        body {
           font-family: 'pyidaungsu', sans-serif !important;
            font-size: 13px;
        }
        h1 {
            font-weight: bold;
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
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
            background-color: #f0f0f0;
        }

        td.text-left {
            text-align: left;
        }

        .total-row td {
            font-weight: bold;
        }

    </style>
</head>
<body>
        <table class="">
            <tr>
                <th colspan="3" style="font-weight:bold;">
                    ရာထူးအလိုက်လစာနှုန်းထားစာရင်း
                </th> 
            </tr>
        </table>
    <table>
        <thead>
            <tr>
               
                <th>စဉ်</th>
                <th>ရာထူးအမည်</th>
                <th>လစာနှုန်း</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>၁</td>
                <td>၂</td>
                <td>၃</td>
            </tr>
            @php
                    $start=1;
                    @endphp
                     @foreach($first_payscales as $payscale)
                    <tr>
                        <td>{{en2mm($start++)}}</td>
                      
                        <td>{{ $payscale->ranks[0]->name }}</td>
                        <td>{{ $payscale->name }}</td>
                    </tr>
                    @endforeach 

                    @foreach($second_payscales as $payscale)
                    <tr>
                        <td>{{en2mm($start++)}}</td>
                        <td>{{ $payscale->ranks[0]->name }}</td>
                        <td>{{ $payscale->name }}</td>
                    </tr>
                    @endforeach 
                    <tr>
                        <td></td>
                        <td></td>
                        <td>စုစုပေါင်း</td>
                    </tr>
        </tbody>
    </table>

    
</body>
</html>


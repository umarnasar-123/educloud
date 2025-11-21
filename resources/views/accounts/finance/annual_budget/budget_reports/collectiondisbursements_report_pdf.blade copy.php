<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Collection & Disbursements</title>
    <style>
        /* Add your styles here */
        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
            margin-top: -35px !important;
        }

        .title {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: -2px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 9px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
            /* font-size: 12px; */
        }

        .subtitle {
            font-weight: 300;
            font-size: 12px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 11px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 10px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 10px;
        }

        .table-container {
            /* border-collapse: collapse; */
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 3px;
            font-size: 9px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 9px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 9px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
            /* justify-content: space-between;
        align-items: flex-end; */
            margin-left: 20px;
            margin-right: 20px;

            /* width: 80%; */
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            /* font-size: 10px; */
            margin-top: 5px;
        }

        .remarks {
            margin-top: 20px;
            font-size: 9px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 9px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }
    </style>
</head>

<body>
    <div class="logo">
        
        @php
            $userutl = url('/public/assets/images/favicon.png');
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>BUDGET MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Collection & Disbursements</span>
            <span style="font-size: 12px;font-weight: 600">For The Year (2023-2024)</span>
           
        </div>

        <div class="border"></div>
    </div>
    <div class="title1" style="margin-top:0px">
        <div>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ date('y-m-d h:i:s') }}</span>
            <br>
        </div>
    </div>
    @php
                $budget_group_account_listing=DB::table('acc_budget_group_accounts')->limit(30)->get();
                $th_rowspan=count($budget_group_account_listing);
            @endphp
    <table class="table-container">
        <thead>
            <tr>
                <th rowspan="2">Details</th>
                <th colspan="3">2022-2023</th>
                <th rowspan="2" style="background-color: black;"></th>
                <th rowspan="2">2023-2024 Budget</th>
                <th rowspan="2">Increase / Descrease in %</th>
               
            </tr>
        </thead>
        <thead>
            <tr>
                <th>Budget</th>
                <th>Actual</th>
                <th>Budget Utilized in %</th>
               
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: left">Educational Income</td>
                <td>1</td>
                <td>2</td>
                <td>1%</td>
                <th rowspan="3" style="background-color: black;"></th>
                <td>121</td>
                <td>131</td>
            </tr>


            <tr>
                <td style="text-align: left">(a) Salary <br>
                    Salaries and Allowances - Existing <br>
                    Salaries and Allowances - New Hiring <br>
                    Visiting Faculty/Trainee/HU P.F.

                </td>
                <td><br>
                    1 <br>
                    2 <br>
                    3
                </td>
                <td><br>
                    1 <br>
                    2 <br>
                    3
                </td>
                <td><br>
                    1% <br>
                    2% <br>
                    3%
                </td>
                <td><br>
                    1 <br>
                    2 <br>
                    3
                </td>
                <td><br>
                    1% <br>
                    2% <br>
                    3%
                </td>
            </tr>
            <tr style="background-color: #333f4f;">
                <td style="color: white;font-weight: 700;text-align: right">Total Salaries (a)</td>
                <td style="color: white;font-weight: 700;">6</td>
                <td style="color: white;font-weight: 700;">6</td>
                <td style="color: white;font-weight: 700;">99%</td>
                <td style="color: white;font-weight: 700;">5</td>
                <td style="color: white;font-weight: 700;">30%</td>
            </tr>

            <tr>
                <td style="text-align: left" colspan="7">(b) Other Expenses</td>
            </tr>
            @foreach ($budget_group_account_listing as $key => $item)
            <tr>
                <td style="text-align: left">{{ ++$key }}. {{ $item->budget_group_acc }}</td>
                <td>1</td>
                <td>2</td>
                <td>1%</td>
                @if ($key==1)
                <td rowspan="{{ $th_rowspan }}" style="background-color: black;"></td>
                @endif
                <td>121</td>
                <td>13%</td>
            </tr>
            @endforeach
           
        </tbody>
    </table>
    <div class="signature-container">
        <div class="title2">
            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>
        <div class="title2">
            <span style="margin-left:20px;font-size: 13px;">Prepaid by</span>
            <span style="margin-left:127px;font-size: 13px;">Verified by</span>
            <span style="margin-left:120px;font-size: 13px;">Approved by HOD</span>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Other Non Operating Income Top Report</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <style>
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
            font-size: 10px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
        }

        .subtitle {
            font-weight: 300;
            font-size: 16px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 11px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 11px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 11px;
        }

        .table-container {
            overflow: hidden;
            text-align: center;
            width: 100%;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 3px;
            font-size: 11px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 11px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
            margin-left: 20px;
            margin-right: 20px;
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            margin-top: 5px;
        }

        .remarks {
            margin-top: 20px;
            font-size: 11px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 11px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }

        .badge-success {
            color: #fff;
            background-color: #00c292;
            padding: 5px;
            border-radius: 5px;
        }

        .hide {
            color: #fff;
            background-color: #fff;
            border: none;
        }

        .d-flex {
            display: inline-flex;
        }
    </style>
</head>

<body>

    <div class="title">

        <div class="d-flex">

            <div class="head">
                <div style="text-align: right;font-size:12px;"><strong>Print Date: </strong> {{ date('Y-M-d') }}</div>
                <div style="text-align: right;font-size:12px;"><strong>Print By: </strong> {{ auth()->user()->emp_name }}
                    -
                    ( {{ auth()->user()->emp_id }} )
                </div>
            </div>

            <div class="title-bar" style="text-align: left;">
                <span class="subtitle">HAMDARD UNIVERSITY</span>
                <br>
                <span class="sub-subtitle">Other Non Operating Income ( Top Report )</span>
                <br>
                <span style="font-size: 12px;font-weight: 600">Budget Year 2023-24, 2024-25</span>
            </div>

        </div>

        <div style="text-align: right;font-size:12px;"> Rs. in '000</div>
    </div>

    <table class="table-container">
        <thead style="background-color: #333f4f;color: #ffffff" class="bg-dark bg-dark">
            <tr>
                <th>S.No.</th>
                <th>Descriptions</th>
                <th>Budget Income 2023-24</th>
                <th>Actual Income 2023-24</th>
                <th>Budget Income 2024-25</th>
                <th>Surplus (Deficit)</th>
                <th>Percentage %</th>
            </tr>
        </thead>

        <tbody>

            @php
                $pre_budget_income = 0;
                $actual_income = 0;
                $budget_income = 0;
                $surplus = 0;
                $percentage = 0;
            @endphp

            @foreach ($reportItems as $key => $items)
                <tr>
                    <td style="text-align: left">{{ ++$key }}</td>
                    <td style="text-align: left">{{ $items->description }}</td>
                    <td>{{ number_format($items->pre_budget_income) }}</td>
                    <td>{{ number_format($items->actual_income) }}</td>
                    <td>{{ number_format($items->budget_income) }}</td>
                    <td>{{ number_format($items->surplus) }}</td>
                    <td>{{ number_format($items->percentage) }}% </td>
                </tr>

                @php
                    $pre_budget_income += $items->pre_budget_income;
                    $actual_income += $items->actual_income;
                    $budget_income += $items->budget_income;
                    $surplus += $items->surplus;
                    $percentage += $items->percentage;
                @endphp
            @endforeach

            <tr class="bg-cyan" style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: left;">Total</td>
                <td></td>
                <td id="total9" style="color: white; font-weight: 700; text-align: center;">
                    {{ number_format($pre_budget_income) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($actual_income) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($budget_income) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($surplus) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($percentage) }}%
                </td>
            </tr>

        </tbody>
    </table>

</body>

</html>

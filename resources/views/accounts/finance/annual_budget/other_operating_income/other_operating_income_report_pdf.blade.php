<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Other Operating Income Report</title>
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
                <span class="sub-subtitle">Other Operating Income</span>
                <br>
                <span style="font-size: 12px;font-weight: 600">Budget 2025-26</span>
            </div>

        </div>

        <div style="text-align: right;font-size:12px;"> Rs. in '000</div>
    </div>

    <table class="table-container">
        <thead style="background-color: #333f4f;color: #ffffff" class="bg-dark bg-dark">
            <tr>
                <th rowspan="2">Descriptions</th>
                <th rowspan="2">
                    Budget Income 2024-25
                </th>
                <th rowspan="2">
                    Actual Income 2024-25
                </th>
                <th rowspan="2">
                    Budget Income 2025-26
                </th>
                <th rowspan="2">
                    Surplus (Deficit)
                </th>
                <th rowspan="2">
                    Percentage %
                </th>
            </tr>
        </thead>

        <tbody>

            <tr></tr>

            <tr>
                <td style="text-align: left;font-weight: 800;padding:8px;" colspan="6">
                    <span style="font-size: 16px;" class="badge badge-success">Hostel
                        Income</span>
                </td>
            </tr>

            @php
                $pre_budget_income = 0;
                $actual_income = 0;
                $budget_income = 0;
                $surplus = 0;
                $percentage = 0;
            @endphp

            @foreach ($hostel_incomes as $key => $hostel_income)
                <tr>
                    <td style="text-align: left">{{ ++$key }}. {{ $hostel_income->title }}</td>
                    <td>{{ number_format($hostel_income->pre_budget_income) }}</td>
                    <td>{{ number_format($hostel_income->actual_income) }}</td>
                    <td>{{ number_format($hostel_income->budget_income) }}</td>
                    <td>{{ number_format($hostel_income->surplus) }}</td>
                    <td>{{ number_format($hostel_income->percentage) }}% </td>
                </tr>

                @php
                    $pre_budget_income += $hostel_income->pre_budget_income;
                    $actual_income += $hostel_income->actual_income;
                    $budget_income += $hostel_income->budget_income;
                    $surplus += $hostel_income->surplus;
                    $percentage += $hostel_income->percentage;
                @endphp
            @endforeach

            <tr class="bg-cyan" style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: left;">Hostel Income Total</td>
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

            <tr>
                <td style="text-align: left;font-weight: 800;padding:8px;" colspan="6">
                    <span style="font-size: 16px;" class="badge badge-success">Other Fee
                        Income</span>
                </td>
            </tr>

            @php
                $pre_budget_income = 0;
                $actual_income = 0;
                $budget_income = 0;
                $surplus = 0;
                $percentage = 0;
            @endphp

            @foreach ($other_fee_incomes as $key => $other_fee_income)
                <tr>
                    <td style="text-align: left">{{ ++$key }}. {{ $other_fee_income->title }}</td>
                    <td>{{ number_format($other_fee_income->pre_budget_income) }}</td>
                    <td>{{ number_format($other_fee_income->actual_income) }}</td>
                    <td>{{ number_format($other_fee_income->budget_income) }}</td>
                    <td>{{ number_format($other_fee_income->surplus) }}</td>
                    <td>{{ number_format($other_fee_income->percentage) }}%</td>
                </tr>

                @php
                    $pre_budget_income += $other_fee_income->pre_budget_income;
                    $actual_income += $other_fee_income->actual_income;
                    $budget_income += $other_fee_income->budget_income;
                    $surplus += $other_fee_income->surplus;
                    $percentage += $other_fee_income->percentage;
                @endphp
            @endforeach

            <tr class="bg-cyan" style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: left;">Other Fee Income Total</td>
                <td style="color: white; font-weight: 700; text-align: center;">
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

            <tr>
                <td style="text-align: left;font-weight: 800;padding:8px;" colspan="6">
                    <span style="font-size: 16px;" class="badge badge-success">Other Operating
                        Income
                    </span>
                </td>
            </tr>

            @php
                $pre_budget_income = 0;
                $actual_income = 0;
                $budget_income = 0;
                $surplus = 0;
                $percentage = 0;
            @endphp

            @foreach ($other_op_incomes as $key => $other_op_income)
                <tr>
                    <td style="text-align: left">{{ ++$key }}. {{ $other_op_income->title }}</td>
                    <td>{{ number_format($other_op_income->pre_budget_income) }}</td>
                    <td>{{ number_format($other_op_income->actual_income) }}</td>
                    <td>{{ number_format($other_op_income->budget_income) }}</td>
                    <td>{{ number_format($other_op_income->surplus) }}</td>
                    <td>{{ number_format($other_op_income->percentage) }}%</td>
                </tr>

                @php
                    $pre_budget_income += $other_op_income->pre_budget_income;
                    $actual_income += $other_op_income->actual_income;
                    $budget_income += $other_op_income->budget_income;
                    $surplus += $other_op_income->surplus;
                    $percentage += $other_op_income->percentage;
                @endphp
            @endforeach

            <tr class="bg-cyan" style="background-color: #333f4f;">
                <td style="color: white; font-weight: 700; text-align: left;">Other Operating Income Total</td>
                <td style="color: white; font-weight: 700; text-align: center;">
                    {{ number_format($pre_budget_income) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($actual_income) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($budget_income) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($surplus) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($percentage) }} %
                </td>
            </tr>

            <tr class="bg-info" style="background-color: #333f4f;">
                <td
                    style="color: white; font-weight: 800; font-size: 14px !important; text-align: left;font-family: Poppins;">
                    Grand Total</td>
                <td style="color: white; font-weight: 700;">
                    {{ number_format($pre_budget_incomes_sum) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($actual_income_sum) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($budget_income_sum) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($surplus_sum) }}
                </td>
                <td style="color: white; font-weight: 700;">{{ number_format($percentage_sum) }}%
                </td>
            </tr>

        </tbody>
    </table>

</body>

</html>

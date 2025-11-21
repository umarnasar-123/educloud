<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Capital Expenditure Budget Performance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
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
            margin-top: 15px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 13px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 12px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 12px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 12px;
        }

        .table-container {
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 10px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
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
            font-size: 10px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 10px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }

        .badge-danger {
            padding: 3px;
            color: #fff;
            background-color: #e46a76;
        }

        .badge-success {
            padding: 3px;
            color: #fff;
            background-color: #00c292;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/logo-top.png';
            }
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            {{-- <strong>PURCHASE MANAGEMENT SYSTEM</strong> --}}
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Capital Expenditure Budget Performance</span>
        </div>

        <div class="border">

        </div>
    </div>

    <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> {{ 1 }}</span>
            <br>
        </div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>
            @php
                // Format date as desired (day-month-year)
                $formattedDate = date('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                {{-- <strong>PABST No:</strong>  11 --}}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $pabst->company_name }} - {{ $pabst->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Budget Year: </strong>{{ $pabst->budget_year }}</span>
            <br>
        </div>
    </div> --}}

    {{-- <div class="title1">
        <div>
            <span><strong>Budget Type:</strong> {{ $pabst->budget_acc_type }} - {{ $pabst->budget_type }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div> --}}

    {{-- <div class="title1">
        <div>
            <span><strong>Budget Group Account:</strong> {{ $pabst->budget_group_acc }} -
                {{ $pabst->budget_group_acc_code }}</span>
        </div>
    </div> --}}

    {{-- <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $pabst->institute_name }} - {{ $pabst->institute_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $pabst->emp_name }} -
                {{ $pabst->emp_id }}</span>
            <br>
        </div>
    </div> --}}


    {{-- @if (!empty($pabst->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $pabst->description }}</span>
            </div>
        </div>
    @endif --}}

    <table class="table-container">

        <thead>
            <tr>
                <th>Faculties</th>
                <th>Budget</th>
                <th>Actual</th>
                <th>Projected</th>
                <th>Actual+Projected</th>
                <th>Surplus/(Deficit)</th>
                <th>Budget Utilization in %</th>
                <th>2024-2025 <br>
                    Budget</th>
                <th>Increase/Decrease</th>
            </tr>
        </thead>

        <tbody>

            @php
                $paboe = DB::table('acc_budget_perf_capital_expenditure')->select('*')->get();
                $total_budget = 0;
                $total_actual = 0;
                $total_projected = 0;
                $total_actual_projected = 0;
                $total_surplus = 0;
                $next_year = 0;
            @endphp
            @foreach ($paboe as $index => $item)
                <tr>
                    <td style="text-align: left;">{{ $item->other_expenses_institute }}</td>
                    <td>{{ $item->other_expenses_budget / 1000 }}</td>
                    <td>{{ $item->other_expenses_actual / 1000 }}</td>
                    <td>{{ $item->other_expenses_projected / 1000 }}</td>
                    <td>{{ $item->other_expenses_actual_projected / 1000 }}</td>
                    <td>{{ $item->other_expenses_surplus }}</td>
                    <td>{{ $item->other_expenses_utilized }}</td>
                    <td>{{ $item->date }}</td>
                    <td>
                        @if ($item->other_expenses_actual != 0)
                            {{ $item->date - ($item->other_expenses_actual / $item->other_expenses_actual) * 100 }}
                        @else
                        @endif
                    </td>
                </tr>

                @php
                    $total_budget += $item->other_expenses_budget;
                    $total_actual += $item->other_expenses_actual;
                    $total_projected += $item->other_expenses_projected;
                    $total_actual_projected += $item->other_expenses_actual_projected;
                    $total_surplus += $item->other_expenses_surplus;
                    $next_year += $item->date;
                @endphp
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th>Total</th>
                <th>{{ number_format($total_budget / 1000) }}</th>
                <th>{{ number_format($total_actual / 1000) }}</th>
                <th>{{ number_format($total_projected / 1000) }}</th>
                <th>{{ number_format($total_actual_projected / 1000) }}</th>
                <th>{{ number_format($total_surplus) }}</th>
                <th></th>
                <th>{{ number_format($next_year) }}</th>
                <th></th>
            </tr>
        </tfoot>

    </table>

    {{-- @if (!empty($pabst->remarks))
        <div class="remarks">
            <strong>
                Remarks in terms of Not Satisfied but can be used / Not Satisfied should be returned:
            </strong>

            <div class="remarks-p">
                {{ $pabst->remarks }}
            </div>
        </div>
    @endif --}}



    {{-- <div class="signature-container">
        <div class="title2">

            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:40px">Prepaid By</span>
            <span style="margin-left:127px">Verified By</span>
            <span style="margin-left:120px">Approved By HOD</span>
        </div>
    </div> --}}

</body>

</html>

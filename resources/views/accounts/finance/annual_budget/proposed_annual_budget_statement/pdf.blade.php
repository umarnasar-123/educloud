<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget Statement Showing</title>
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
            <div style="text-align: right;font-size:12px;">Print Date: {{ date('Y-M-d') }}</div>
            <div style="text-align: right;font-size:12px;">Print By: {{ auth()->user()->emp_name }} -
                ( {{ auth()->user()->emp_id }} )</div>

            <div class="title-bar" style="text-align: left;">
                <span class="subtitle">HAMDARD UNIVERSITY</span>
                <br>
                <span class="sub-subtitle">Proposed Annual Budget Statement Showing</span>
                <br>
                <span style="font-size: 12px;font-weight: 600">Budget {{ $budget_year }}</span>
            </div>
        </div>
        <div style="text-align: right;font-size:12px;"> Rs. in '000</div>
    </div>

    @php
        $chunks = $institutes->chunk(10); // chunk into groups of 10
    @endphp

    @foreach ($chunks as $chunkIndex => $instituteChunk)
        <table class="table-container" style="margin-bottom: 30px;">
            <thead style="background-color: #333f4f; color: #ffffff">
                <tr>
                    <th>Sub GL Acc Title</th>
                    @foreach ($instituteChunk as $institute)
                        <th>{{ $institute }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @foreach ($groupedResults as $subGlAccTitle => $items)
                    <tr>
                        <td style="text-align: left;width:350px;">{{ $subGlAccTitle }}</td>
                        @foreach ($instituteChunk as $institute)
                            @php
                                $amount = $items->firstWhere('institute_code', $institute)->total_budget_amount ?? 0;
                            @endphp
                            <td>{{ number_format($amount) }}</td>
                        @endforeach
                    </tr>
                @endforeach

                <tr class="bg-info" style="background-color: #333f4f;">
                    <td style="color: white; font-weight: 800; font-size: 14px !important;">Total</td>
                    @foreach ($instituteChunk as $institute)
                        @php
                            $total = $results->where('institute_code', $institute)->sum('total_budget_amount');
                        @endphp
                        <td style="color: white; font-weight: 700;">{{ number_format($total) }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    @endforeach
    @php
        $chunks = $institutes->chunk(10); // chunk into groups of 10
    @endphp
    @foreach ($chunks as $chunkIndex => $instituteChunk)
        <table class="table-container" style="margin-bottom: 30px;">
            <thead style="background-color: #444; color: #fff;">
                <tr>
                    <th>Grand Total</th>
                    @foreach ($instituteChunk as $institute)
                        <th>{{ $institute }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: bold;">Grand Total</td>
                    @foreach ($instituteChunk as $institute)
                        @php
                            $grandTotal = $results->where('institute_code', $institute)->sum('total_budget_amount');
                        @endphp
                        <td style="font-weight: bold;">{{ number_format($grandTotal) }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    @endforeach


</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget For Students Transport Fee Income</title>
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

        thead tr {
            background: #333F4F;
            color: #fff;
            font-weight: bold;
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
            <span class="sub-subtitle">Proposed Annual Budget For Students Transport Fee Income</span>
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
                $dateTime = new DateTime($pabst->date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>PABST No:</strong> {{ $pabst->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $pabst->company_name }} - {{ $pabst->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Budget Year: </strong>{{ $pabst->budget_year }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Type:</strong> {{ $pabst->budget_acc_type }} - {{ $pabst->budget_type }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Group Account:</strong> {{ $pabst->budget_group_acc }} -
                {{ $pabst->budget_group_acc_code }}</span>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $pabst->institute_name }} - {{ $pabst->institute_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $pabst->emp_name }} -
                {{ $pabst->emp_id }}</span>
            <br>
        </div>
    </div>


    @if (!empty($pabst->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $pabst->description }}</span>
            </div>
        </div>
    @endif

    <table class="table-container">

        <thead>
            <tr>
                <th>S No.</th>
                <th>PABST ID</th>
                <th>Routes</th>
                <th>Routes Rate Per Month</th>
                <th>No. Of Exist Std</th>
                <th>No. Of New Intake</th>
                <th>Total No. Of Std</th>
                <th>Budget Income Exist Std</th>
                <th>Budget Income New Std</th>
                <th>Total Budget Income</th>
                <th>Budget Month</th>
                <th>Budget Income</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @php
                $routes_rate_per_month = 0;
                $no_of_exist_std = 0;
                $no_of_new_intake = 0;
                $total_no_of_std = 0;
                $budget_income_exist_std = 0;
                $budget_income_new_std = 0;
                $total_budget_income = 0;
                $budget_month = 0;
                $budget_income = 0;
            @endphp

            @foreach ($pabst->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->pabst_id }}</td>
                    <td>{{ $item->routes }}</td>
                    <td>{{ $item->routes_rate_per_month }}</td>
                    <td>{{ $item->no_of_exist_std }}</td>
                    <td>{{ $item->no_of_new_intake }}</td>
                    <td>{{ $item->total_no_of_std }}</td>
                    <td>{{ $item->budget_income_exist_std }}</td>
                    <td>{{ $item->budget_income_new_std }}</td>
                    <td>{{ $item->total_budget_income }}</td>
                    <td>{{ $item->budget_month }}</td>
                    <td>{{ $item->budget_income }}</td>
                    <td class="status">
                        @if ($item->status == 'Active')
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-success">{{ $item->status }}</span>
                        @else
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-danger">{{ $item->status }}</span>
                        @endif
                    </td>

                    @php
                        $routes_rate_per_month += $item->routes_rate_per_month;
                        $no_of_exist_std += $item->no_of_exist_std;
                        $no_of_new_intake += $item->no_of_new_intake;
                        $budget_income_new_std += $item->budget_income_new_std;
                        $total_no_of_std += $item->total_no_of_std;
                        $budget_income_exist_std += $item->budget_income_exist_std;
                        $total_budget_income += $item->total_budget_income;
                        $budget_month += $item->budget_month;
                        $budget_income += $item->budget_income;
                    @endphp

                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>{{ number_format($routes_rate_per_month) }}</th>
                <th>{{ number_format($no_of_exist_std) }}</th>
                <th>{{ number_format($no_of_new_intake) }}</th>
                <th>{{ number_format($total_no_of_std) }}</th>
                <th>{{ number_format($budget_income_exist_std) }}</th>
                <th>{{ number_format($budget_income_new_std) }}</th>
                <th>{{ number_format($total_budget_income) }}</th>
                <th>{{ number_format($budget_month) }}</th>
                <th>{{ number_format($budget_income) }}</th>
                <th></th>
            </tr>
        </tfoot>

    </table>


    <div class="signature-container">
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
    </div>

</body>

</html>

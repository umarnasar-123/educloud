<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PCV</title>
    <style>
        /* Add your styles here */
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
            margin-top: 20px
        }

        .subtitle {
            font-weight: 300;
            font-size: 12px;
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
            /* border-collapse: collapse; */
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th,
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
            font-size: 10px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 20px;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
    $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
$headers = @get_headers($userutl);
if (!$headers || strpos($headers[0], '404') !== false) {
    $userutl = 'http://localhost/public/assets/images/favicon.png';
}
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div>
            <strong>ACCOUNTING MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="subtitle">Petty Cash Voucher</span>
        </div>
    </div>

    <div class="title1" style="margin-top:30px">
        <div>
            @php
                $dateTime = new DateTime($pcv->pcv_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span><strong>PCV no:</strong>{{$pcv->pcv_no}}</span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>Print-Date: </strong>{{ $date }}</span>
            <span style="margin-right:25%"><strong>Company Code:</strong> {{ $pcv->company_name }} -
                {{ $pcv->company_code }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>By: </strong> {{ $pcv->emp_name }} -
                {{ $pcv->emp_id }}</span>
            <span style="margin-right:25%"><strong>Project Code:</strong> {{ $pcv->project_name }} -
                {{ $pcv->project_code }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="margin-right:40%"><strong>Institute Code:</strong> {{ $pcv->institute_name }} -
                {{ $pcv->institute_code }}</span>
        </div>
    </div>

    <table class="table-container">
        <thead>
            <tr>
                <th>S>No</th>
                <th>Department / Cost center</th>
                <th>Item</th>
                <th>Measurement of Unit</th>
                <th>Quantity</th>
                <th>Per QTY Price</th>
                <th>Total Amount</th>
                <th>Remarks</th>
            </tr>
        </thead>

        <tbody>
            @php
                $qty = 0;
                $per_qty = 0;
                $total = 0;
            @endphp
            @foreach ($pcv->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->department_name }} - {{ $item->department_code }}</td>
                    <td>{{ $item->title_of_item }}</td>
                    <td>{{ $item->measurement_of_unit }}</td>
                    <td>{{ $item->quantity }}</td>
                    @php
                        $qty += $item->quantity;
                        $per_qty += $item->per_qty_budget;
                        $total += $item->total_budget_amount;
                    @endphp
                    <td>{{ $item->per_qty_budget }}</td>
                    <td>{{ $item->total_budget_amount }}</td>
                    <td>{{ $item->remarks }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th colspan="4">Total</th>
                <th>{{ $qty }}</th>
                <th>{{ $per_qty }}</th>
                <th>{{ $total }}</th>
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
            <span style="margin-left:40px">Prepared by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>

    </div>

</body>

</html>

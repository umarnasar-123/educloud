<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Petty Cash Register</title>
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
            margin-top: 20px;
            /* font-size: 12px; */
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

        /* .institue-width {
            width: 650px;
        } */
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
        <div class="title-bar">
            <strong>ACCOUNTING MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Petty Cash Register</span>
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
                $dateTime = new DateTime($pcr->pcra_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>PCRA No:</strong> {{ $pcr->pcra_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $pcr->company_code }} - {{ $pcr->company_name }}</span>
            <span style="float:right;position:fixed"><strong>From Date:
                </strong>{{ date('Y-m-d', strtotime($pcr->from_date)) }} - <strong>To Date:</strong>
                {{ date('Y-m-d', strtotime($pcr->to_date)) }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Project:</strong> {{ $pcr->project_code }} - {{ $pcr->project_name }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1 institue-width">
        <div>
            <span><strong>Institute:</strong> {{ $pcr->institute_code }} -
                {{ $pcr->institute_name }}</span>

        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Petty Cash Account:</strong> {{ $pcr->petty_cash_account_code }}</span>
            <span style="float:right;position:fixed;text-transform: capitalize;"><strong>Payment Mode:
                </strong>{{ $pcr->payment_mode }}</span>
            <br>
        </div>
    </div>

    {{-- @if ($pcr->payment_mode === 'online')
        <div class="title1">
            <div>
                <span><strong>Employee:</strong> {{ $pcr->emp_id }}</span>
                <span style="float:right;position:fixed;text-transform: capitalize;">
                    <strong> Bank Title: </strong>{{ $pcr->bank_title }} -
                    <strong> Bank Branch: </strong>{{ $pcr->branch_code }} -
                    <strong> Bank Account: </strong>{{ $pcr->account_no }}
                </span>
                <br>
            </div>
        </div>
    @endif --}}

    <div class="title1">
        <div>
            @if (!empty($pcr->description))
                <span><strong>Descriptions:</strong> {{ $pcr->description }}</span>
            @endif
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $pcr->emp_name }} -
                {{ $pcr->emp_ids }}</span>
            <br>
        </div>
    </div>


    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>PCV No.</th>
                <th>Department</th>
                <th>Item</th>
                <th>Measurement</th>
                <th>Quantity</th>
                <th>Per Qty Budget</th>
                <th>Total Budget Amount</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php
                $quantity = 0;
                $per_qty_budget = 0;
                $total_budget_amount = 0;
            @endphp
            @foreach ($pcr->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->pcv_no }}</td>
                    <td>{{ $item->department_code }} - {{ $item->department_name }}</td>
                    <td>{{ $item->item_code }} - {{ $item->title_of_item }}</td>
                    <td>{{ $item->measurement_of_unit }}</td>

                    @php
                        $quantity += $item->quantity;
                        $per_qty_budget += $item->per_qty_budget;
                        $total_budget_amount += $item->total_budget_amount;
                    @endphp

                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->per_qty_budget }}</td>
                    <td>{{ $item->total_budget_amount }}</td>
                    <td>{{ $item->remarks }}</td>

                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">Total</th>
                <th>{{ $quantity }}</th>
                <th>{{ $per_qty_budget }}</th>
                <th>{{ $total_budget_amount }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    @if (!empty($pcr->remarks))
        <div class="remarks">
            <strong>
                Remarks in terms of Not Satisfied but can be used / Not Satisfied should be returned:
            </strong>

            <div class="remarks-p">
                {{ $pcr->remarks }}
            </div>
        </div>
    @endif

    <div class="signature-container">
        <div class="title2">

            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>
        <div class="title2">

            <span style="margin-left:40px">Prepaid by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>
    </div>
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Withholding Tax Rate</title>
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
            /* border-collapse: collapse; */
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
            /* justify-content: space-between;
        align-items: flex-end; */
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

        .footer {
            position: absolute;
            /* Fix the footer position */
            bottom: 0;
            /* Position at the bottom */
            left: 0;
            /* Align with left edge */
            margin: 20px;
        }

        .title {
            display: table;
            width: 100%;
        }

        .title-item {
            display: table-cell;
            padding: 10px;
        }

        .subtitle {
            font-size: 11px;
            padding: 0px;
            margin: 0px;
            font-weight: 300;
        }

        .grid-container {
            display: table;
            width: 100%;
        }

        .grid-item {
            display: table-cell;
            border: 1px solid #000;
            padding: 10px;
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
            <strong>TAX MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Withholding Tax Rate</span>
        </div>

        <div class="border"></div>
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
                $dateTime = new DateTime($wtr->posting_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>WTR No: </strong> {{ $wtr->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company: </strong>{{ $wtr->company_name }} - {{ $wtr->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Head Of Taxation: </strong>{{ $wtr->head_of_taxation_name }} -
                {{ $wtr->head_of_taxation_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $wtr->emp_name }} -
                {{ $wtr->emp_id }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Type Of Taxation: </strong>{{ $wtr->type_of_taxation_name }} -
                {{ $wtr->type_of_taxation_code }}</span>
        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span><strong>Type Of Inventory:</strong> {{ $wtr->type_name }} - {{ $wtr->inventory_type_code }}</span>
        </div>
    </div>

    @if (!empty($wtr->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $wtr->description }}</span>
            </div>
        </div>
    @endif --}}

    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>Sub Gl</th>
                <th>Tax Year</th>
                <th>Tax Items</th>
                <th>Vendor Type</th>
                <th>Tax Payer</th>
                <th>Tax Nature</th>
                <th>Tax Section</th>
                {{-- <th>Tax Code</th>
                <th>Tax Rate</th> --}}
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- @php
                $qty_received = 0;
                $qty_price = 0;
                $total_purchase_price = 0;
            @endphp --}}
            @foreach ($wtr->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->sub_gl_acc }} - {{ $item->sub_gl_acc_code }}</td>
                    <td>{{ $item->tax_year }}</td>
                    <td>{{ $item->tax_item }}</td>
                    <td>{{ $item->vendor_type }} - {{ $item->vendor_type_code }}</td>
                    <td>{{ $item->tax_payer_status }} - {{ $item->tax_payer_status_code }}</td>
                    <td>{{ $item->tax_nature }} - {{ $item->tax_nature_code }}</td>
                    <td>{{ $item->tax_section }} - {{ $item->tax_section_code }}</td>
                    {{-- <td>{{ $item->tax_code }}</td>
                    <td>{{ $item->tax_rate }}</td> --}}
                    <td>{{ $item->status }}</td>

                    {{-- @php
                        $qty_received += $item->qty_received;
                        $qty_price += $item->qty_price;
                        $total_purchase_price += $item->total_purchase_price;
                    @endphp --}}
                    {{--
                    <td>{{ $item->qty_received }}</td>
                    <td>{{ $item->qty_price }}</td>
                    <td>{{ $item->total_purchase_price }}</td>
                    <td>{{ $item->item_specification }}</td> --}}

                </tr>
            @endforeach
        </tbody>
        {{-- <tfoot>
            <tr>
                <th colspan="6">Total</th>
                <th>{{ $qty_received }}</th>
                <th>{{ $qty_price }}</th>
                <th>{{ $total_purchase_price }}</th>
                <th></th>
            </tr>
        </tfoot> --}}
    </table>

    {{-- @if (!empty($wtr->remarks))
        <div class="remarks">
            <strong>
                Remarks in terms of Not Satisfied but can be used / Not Satisfied should be returned:
            </strong>

            <div class="remarks-p">
                {{ $wtr->remarks }}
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

            <span style="margin-left:40px">Prepared by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>


    </div> --}}


    {{-- <div class="signature-container">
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
    </div> --}}

</body>

</html>

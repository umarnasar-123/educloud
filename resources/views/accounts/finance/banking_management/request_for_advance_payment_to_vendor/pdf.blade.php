<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Request For Advance Payment To Vendor</title>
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
            padding: 10px;
            font-size: 10px;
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
            <strong>BANKING MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Request For Advance Payment To Vendor</span>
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
                $dateTime = new DateTime($rapv->posting_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>RAPV No:</strong> {{ $rapv->rapv_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $rapv->company_name }} - {{ $rapv->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Title Of Vendor:</strong> {{ $rapv->owner_name }} - {{ $rapv->vendor_id }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $rapv->emp_name }} -
                {{ $rapv->emp_id }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Expense Account:</strong> {{ $rapv->gl_acc }} - {{ $rapv->gl_acc_code }}</span>
            <span style="float:right;position:fixed"><strong>Budget Year: </strong>{{ $rapv->budget_year }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Title Of Advance:</strong> {{ $rapv->sub_gl_acc }} - {{ $rapv->sub_gl_acc_code }}</span>
            <br>
            <span><strong>PO Amount:</strong> {{ $rapv->total_po_amount }}</span>
            <br>
            <span><strong>Adv (%):</strong> {{ $rapv->advance_required }}</span>
            <br>
            <span><strong>Adv Amount:</strong> {{ $rapv->advance_amount }}</span>



            <br>
        </div>
    </div>
    @if (!empty($rapv->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $rapv->description }}</span>
            </div>
        </div>
    @endif

    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>PO No.</th>
                <th>Project</th>
                <th>Institute</th>
                <th>Department</th>
                <th>Item</th>
                <th>UoM</th>
                {{-- <th>Brand</th> --}}
                <th>Qty Received</th>
                <th>Adv Unit Price</th>
                <th>Adv Purchase Price</th>
                {{-- <th>Item Specification</th> --}}
            </tr>
        </thead>
        <tbody>
            @php
                $ttl_qty_received = 0;
                $ttl_qty_price = 0;
                $ttl_total_purchase_price = 0;
            @endphp
            @foreach ($rapv->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->po_no }}</td>
                    <td>{{ $item->project_id }}</b></td>
                    <td>{{ $item->institute_id }}</b></td>
                    <td>{{ $item->department_name }}</b></td>
                    <td>{{ $item->item }} - <b>{{ $item->item_code }}</b></td>
                    <td>{{ $item->measurement_of_unit_code }}</td>
                    {{-- <td>{{ $item->brand }}</td> --}}

                    @php
                        $ttl_qty_received += $item->received_qty;
                        $ttl_qty_price += $item->unit_price_after_discount;
                        $ttl_total_purchase_price += $item->total_purchase_price;
                    @endphp

                    <td>{{ $item->received_qty }}</td>
                    <td>{{ $item->unit_price_after_discount }}</td>
                    <td>{{ $item->total_purchase_price }}</td>
                    {{-- <td>{{ $item->item_specification }}</td> --}}

                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7">Total</th>
                <th>{{ $ttl_qty_received }}</th>
            <th></th>
                <th>{{ $ttl_total_purchase_price }}</th>
            </tr>
        </tfoot>
    </table>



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

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Goods Received Note</title>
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
            <strong>PURCHASE MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Goods Received Note</span>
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
                $dateTime = new DateTime($grn->posting_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>GRN No:</strong> {{ $grn->grn_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $grn->company_name }} - {{ $grn->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Title Of Vendor:</strong> {{ $grn->owner_name }} - {{ $grn->vendor_id }}</span>
            <span style="float:right;position:fixed"><strong>Printed By: </strong>{{ $grn->emp_name }} -
                {{ $grn->emp_id }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Expense Account:</strong> {{ $grn->gl_acc }} - {{ $grn->gl_acc_code }}</span>
            @if (!empty($grn->dc_no))

            <span style="float:right;position:fixed;margin-left:4px"><strong>DC No: </strong>
                {{ $grn->dc_no }}</span>
        @endif
        @if (!empty($grn->invoice_no))


            <span style="float:right;"><strong>Invoice No: </strong>{{ $grn->invoice_no }} | </span>
        @endif

            <br>
        </div>
    </div>
    @php
        $deliveryDate = '';
        $invoiceDate = '';

        if (!empty($grn->delivery_date)) {
            $deliveryTime = $grn->delivery_date;
            if ($deliveryTime instanceof \Carbon\Carbon) {
                $deliveryDate = $deliveryTime->format('d-M-Y');
            } else {
                $deliveryDate = (new \Carbon\Carbon($deliveryTime))->format('d-M-Y');
            }
        }

        if (!empty($grn->invoice_date)) {
            $invoiceTime = $grn->invoice_date;
            if ($invoiceTime instanceof \Carbon\Carbon) {
                $invoiceDate = $invoiceTime->format('d-M-Y');
            } else {
                $invoiceDate = (new \Carbon\Carbon($invoiceTime))->format('d-M-Y');
            }
        }
    @endphp

    <div class="title1">
        <div>
            <span><strong>Type Of Inventory:</strong> {{ $grn->type_name }} - {{ $grn->inventory_type_code }}</span>
            @if (!empty($deliveryDate))
            <span style="float:right; position:fixed; margin-left:4px"><strong>Delivery Date: </strong>{{ $deliveryDate }}</span>
        @endif
        
        @if (!empty($invoiceDate))
            <span style="float:right;"><strong>Invoice Date: </strong>{{ $invoiceDate }} | </span>
        @endif
        </div>
    </div>

    @if (!empty($grn->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $grn->description }}</span>
            </div>
        </div>
    @endif

    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>PO No.</th>
                <th>Institute</th>
                <th>Department</th>
                <th>Item</th>
                <th>Brand</th>
                <th>Qty Received</th>
                {{-- <th>Qty Price</th>
                <th>Qty Issued</th>
                <th>Total Purchase Price</th> --}}
                <th>Item Specification</th>
            </tr>
        </thead>
        <tbody>
            @php
                $qty_received = 0;
                $qty_price = 0;
                $total_purchase_price = 0;
            @endphp
            @foreach ($grn->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->po_no }}</td>
                    <td>{{ $item->institute_id }}</td>
                    <td>{{ $item->department_name }} - {{ $item->department_id }}</td>
                    {{-- <td>{{ $item->item_code }}</td> --}}
                    <td>{{ $item->item_name }} - {{ $item->item_code }}</td>
                    <td>{{ $item->brand }}</td>

                    @php
                        $qty_received += $item->received_qty;
                        $qty_price += $item->unit_price_after_discount;
                        $total_purchase_price += $item->total_purchase_price;
                    @endphp

                    <td>{{ $item->received_qty }}</td>
                    {{-- <td>{{ $item->unit_price_after_discount }}</td>
                    <td>{{ $item->qty_issued }}</td>
                    <td>{{ $item->total_purchase_price }}</td> --}}
                    <td>{{ $item->item_specification }}</td>

                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6">Total</th>
                <th>{{ $qty_received }}</th>
                {{-- <th>{{ $qty_price }}</th>
                <th></th>
                <th>{{ $total_purchase_price }}</th> --}}
                <th></th>
            </tr>
        </tfoot>
    </table>

    @if (!empty($grn->remarks))
        <div class="remarks">
            <strong>
                Remarks in terms of Not Satisfied but can be used / Not Satisfied should be returned:
            </strong>

            <div class="remarks-p">
                {{ $grn->remarks }}
            </div>
        </div>
    @endif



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

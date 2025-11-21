<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PO</title>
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
            /* font-size: 12px; */

            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            /* font-size: 12px; */

            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: 15px;
        }

        .title strong {
            font-weight: 700;
        }
        .title1 {
            font-size: 12px;

            display: flex;
    justify-content: space-between;
         margin-top: 10px
        }

        .title2 {
         justify-content: center;
         align-items: center;
         text-align: center;
         margin-top: 20px
        }

        .subtitle {
            font-size: 14px;
            
            font-weight: 300;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
        }

        .table-container {
            /* border-collapse: collapse; */
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
        }

        .table-container th,
        .table-container td {
            border: 1px solid black;
            padding: 5px;
        }

        .table-container tfoot th {
            border: 2px solid black;
        }

        .signature-container {
        display: flex;
        flex-direction: row;
        margin-top: 100px;
        /* justify-content: space-between;
        align-items: flex-end; */
        margin-left: 20px ;
        margin-right: 20px ;

        /* width: 80%; */
    }
    .signature {
        text-align: center;
        width: 30%;
    }
    .signature-name {
        font-size: 12px;
        margin-top: 5px;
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
        <img  src="{{$userutl}}" height="80px" width="80px"/>
    </div>
    <div class="title">
        <div>
            <strong>PURCHASE MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="subtitle">Purchase Order</span>
            <br>
            <span class="subtitle">__________________________________________________</span>
        </div>
    </div>
    <div class="title1" style="margin-top:30px">
        <div>
            @php
                $dateTime = new DateTime($po->po_date );
    // Format date as desired (day-month-year)
    $formattedDate = $dateTime->format('d-M-Y');
    $date = date('y-m-d h:i:s');
            @endphp
            <span><strong>PO NO:</strong> 1</span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{$formattedDate}}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>Print-Date: </strong>{{$date}}</span>
            <span style="margin-right:25%"><strong>Company: </strong>{{$po->company_name}}</span>
            <br>
        </div>
    </div>
     <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>By: </strong>{{$po->emp_name}}</span>
            <span style="margin-right:25%"><strong>Vendor: </strong>{{$po->vendor_company_name}}</span>
            <br>
        </div>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Sno</th>
                <th>CS No</th>
                <th>LOI No</th>
                <th>RFQ No</th>
                <th>Project</th>
                <th>Institute</th>
                <th>Department</th>
                <th>Item</th>
                <th>MoU</th>
                <th>Brand</th>
                <th>Required Qty</th>
                <th>unit price</th>
                <th>total</th>
                <th>Items Specs</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($po->items as $index => $item)


            <tr>
                <td>{{$index +1}}</td>
                <td>{{$item->cs_no}}</td>
                <td>{{$item->loi_no}}</td>
                <td>{{$item->rfq_no}}</td>
                <td>{{$item->project_id}}</td>
                <td>{{$item->institute_name}}</td>
                <td>{{$item->department_name}}</td>
                <td>{{$item->item}}</td>
                <td>{{$item->measurement_of_unit_code}}</td>
                <td>{{$item->brand}}</td>
                <td>{{$item->required_qty}}</td>
                <td>{{$item->unit_price}}</td>
                <td>{{$item->required_qty * $item->unit_price}}</td>
                <td>{{$item->item_specification}}</td>
                {{-- <td>{{$item->delivery_location }}</td> --}}

            </tr>
            @endforeach
        </tbody>
        <tfoot>
            
        </tfoot>
    </table>
    {{-- <div class="signature-container">
        <div class="title2">

            <span>_________________          </span>
            <span style="margin-left:57px">_________________          </span>
            <span style="margin-left:57px">_________________</span>
        </div>
        <div class="title2">

            <span style="margin-left:40px">Prepared by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>


    </div> --}}


</body>
</html>

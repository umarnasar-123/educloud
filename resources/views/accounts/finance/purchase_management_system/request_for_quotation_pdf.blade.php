<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Request For Quotation</title>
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
            <span class="sub-subtitle">Request For Quotation</span>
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
                $dateTime = new DateTime($rfq->date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>RFQ No:</strong> {{ $rfq->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $rfq->company_name }} - {{ $rfq->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>GL Account:</strong> {{ $rfq->gl_acc }} - {{ $rfq->gl_acc_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $rfq->emp_name }} -
                {{ $rfq->emp_id }}</span>
            <br>
        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span><strong>Status:</strong> {{ $rfq->status }}</span>
        </div>
    </div> --}}

    @if (!empty($rfq->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $rfq->description }}</span>
            </div>
        </div>
    @endif

    <table class="table-container">
        <thead>
            <tr>
                <th>S No.</th>
                <th>rfp no</th>

                <th>Institute</th>
                <th>Department</th>
                <th>Item.</th>
                <th>Brand</th>
                <th>MOU</th>
                <th>Required Quantity</th>
                <th>Item Specification</th>
                {{-- <th>Status</th> --}}
            </tr>
        </thead>
        <tbody>
            @php
                $required_qty = 0;
            @endphp
            @foreach ($rfq->items as $index => $item)
          
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->rfp_no }}</td>

                    <td>{{ $item->project_id }}</td>
                    <td>{{ $item->department_name }} - {{ $item->department_id }}</td>
                    <td>{{ $item->item }} - {{ $item->item_code }}</td>
                    <td>{{ $item->brand }}</td>
                    <td>{{$item->measurement_of_unit_code}}</td>
                    <td>{{ $item->required_qty }}</td>
                    <td>{{ $item->item_specification }}</td>
                    {{-- <td>{{ $item->status }}</td> --}}

                    @php
                        $required_qty += $item->required_qty;
                    @endphp

                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                <th colspan="6">Total</th>
                <th>{{ $required_qty }}</th>
                <th></th>
                {{-- <th></th> --}}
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
            <span style="margin-left:40px">Prepaired by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>

    </div>

</body>

</html>

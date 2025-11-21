<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>SALE INVOICE</title>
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




        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 80px;
            width: 80px;
        }

        .campus-info {
            margin-left: 10px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }

        .details {
            margin-top: 10px;
            font-size: 13px;
            border: 2px dashed black;
            padding: 10px;
            display: inline-block;
        }


        .table-container {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .table-container th,
        .table-container td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        .title-item {
            flex: 1;
            padding: 10px;
            text-align: center;
        }

        .title-item span {
            display: block;
        }


        .title-signature {
            display: table !important;
            width: 100% !important;
            justify-content: center !important;
            align-content: center !important;
            text-align: center !important;
        }

        .title-item {
            display: table-cell !important;
            padding: 10px !important;
        }

        .footer {
            margin-top: 20px !important;
            position: relative !important;
            bottom: 0 !important;
            left: 0 !important;
        }

      @media print {
        .last-page-only {
            page-break-before: always;
        }

        @page {
            .last-page-only {
                display: none;
            }
        }

        @page :last {
            .last-page-only {
                display: block;
            }
        }
    }
        .subtitle {
            font-weight: 300;
            font-size: 14px;
            display: block;
        }


        .border {
            border: 1px solid #000;
        }

        @page {
            margin: 20mm;
        }

        .page-number:after {
            content: counter(page);
        }

        .sub-subtitle {
            font-weight: 100;
            font-size: 13px;
            display: block;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }

        .print-info {
        margin-top: 10px;
            font-size: 13px;
            border: 2px dashed black;
            padding: 10px;
            display: inline-block;
            position: absolute;
    }

    /* Ensure it only appears on the first page */
    @media print {
        .print-info {
            position: fixed;
        }
        
        .first-page-only {
            page-break-before: avoid;
            page-break-after: always;
        }

        /* Hide on all pages except the first */
        @page :first {
            .first-page-only {
                display: block;
            }
        }

        @page {
            .first-page-only {
                display: none;
            }
        }
    }

    @page {
        size: A4;
        margin: 20mm;
        counter-increment: page;
        @bottom-right {
            content: "Page " counter(page) " of " counter(pages);
        }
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
        <img src="{{ $userutl }}" />
    </div>
    <div class="title">
        <div class="title-bar">
            <strong>HAMDARD UNIVERSITY</strong>
            <br>
            <span class="sub-subtitle">{{ $sale->project }}</span>
            <span class="sub-subtitle">{{ $sale->warehouse }}</span>
            <span class="sub-subtitle">{{ $sale->department }}</span>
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
    <div class="print-info" style="position:fixed;margin-left:420px">
        <strong>Print By:</strong> {{ $sale->printed_by_name }}<br>
        <strong>Print On:</strong> {{ $sale->printed_on }}
    </div>
    <div class="details">
        <strong>Bill ID:</strong> {{ $sale->sale_id }}<br>
        <strong>Trans Date:</strong> {{ $sale->sale_created }}<br>
        @if(!empty($sale->invoice_no))
        <strong>Invoice No:</strong> {{ $sale->invoice_no }}
    @endif
    </div>
 
    <br>
    <br>
    <!-- Table Section -->
    <table class="table-container">
        <thead style="background:#e1e1e2;">
            <tr>
                <th>S.No</th>
                <th>Product Name</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @if($sale->products->isEmpty())
                <tr>
                    <td colspan="6" style="text-align: center; font-weight: bold; font-size: 14px; text-transform: uppercase;">
                        No Data Found
                    </td>
                </tr>
            @else
                @foreach ($sale->products as $index => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->product }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ $item->sale_price }}</td>
                        <td>{{ $item->net_amount }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
        
        
        <tfoot style="background:#e1e1e2;">
            <tr>
                <th colspan="5">Grand Total</th>
                <th>{{ $sale->products->grand_total }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer last-page-only">
        <div class="title-signature">
            <div class="title-item">
                <span class="subtitle">{{ $sale->entry_user_name }}&nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">_______________</span>
                <br>
                <span class="subtitle">Prepared by</span>
            </div>
            <div class="title-item">
                <span class="subtitle"> &nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">_______________</span>
                <br>
                <span class="subtitle">Signature</span>
            </div>
            <div class="title-item">
                <span class="subtitle"> &nbsp;&nbsp;&nbsp;</span>
                <br>
                <span class="subtitle">_______________</span>
                <br>
                <span class="subtitle">Received By</span>
            </div>
        </div>
    </div>


   
</body>

</html>

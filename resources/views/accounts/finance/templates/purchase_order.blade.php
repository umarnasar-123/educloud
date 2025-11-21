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
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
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
            margin-left: 20px;
            margin-right: 20px;
        }
        .title-signature {
            display: table;
            width: 100%;
            justify-content: center;
            align-content: center;
            text-align: center;
        }
        .title-item {
            display: table-cell;
            padding: 10px;
        }
        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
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
                $dateTime = new DateTime($po->po_date);
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span><strong>PO NO:</strong> {{ $po->po_no }}</span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            {{-- <span style="float:right;position:fixed"><strong>Print-Date: </strong>{{ $date }}</span> --}}
            <span style="margin-right:25%"><strong>Company: </strong>{{ $po->company_name }}</span>
            <span style="float:right;position:fixed"><strong>NTN Number: </strong>1506283#0</span>

            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $po->emp_name }}</span>
            <span style="margin-right:25%"><strong>Vendor: </strong><br>{{ $po->vendor_company_name }}</span>
            <br>
            <span style="margin-right:25%"><strong>{{$po->ntn_number ? 'NTN Number: ':'NIC Number: '}} </strong>{{ $po->ntn_number ? $po->ntn_number: $po->owner_cnic_number  }} <br></span>
            <span style="margin-right:25%"><strong>Address: </strong>{{ $po->address }}</span>
            <br>
            <span style="margin-right:25%"><strong> Number: </strong>{{ ($po->office_phone_number != null ? $po->office_phone_number : $po->mobile_number != null) ? $po->mobile_number : $po->fax_number }}</span>
            <br>
            <span style="margin-right:25%"><strong>Remarks for Vendor: </strong>{{ $po->remarks }}</span>
            <br>
            <span style="margin-right:25%"><strong>Delivery Location: </strong>{{ $po->delivery_location }}</span>


        </div>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Sno</th>
                <th>CS No</th>
                <th>LOI No</th>
                <th>Item</th>
                <th>MoU</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>BD RS</th>

                <th>Unit discount</th>
                <th>AD RS</th>

                <th>Amount</th>
                {{-- <th>Items Specs</th> --}}
                {{-- <th>Loc</th> --}}

            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $discount =0;
            @endphp
            @foreach ($po->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->cs_no }}</td>
                    <td>{{ $item->loi_no }}</td>
                    <td>{{ $item->item }}</td>
                    <td>{{ $item->measurement_of_unit_code }}</td>
                    <td>{{ $item->brand }}</td>
                    <td>{{ $item->required_qty }}</td>
                    <td>{{ number_format(floatval($item->unit_price),2, '.', ',')  }}</td>

                    <td>{{ number_format(floatval($item->discount),2, '.', ',')  }}</td>
                    <td>{{ number_format(floatval($item->unit_price) - floatval($item->discount),2, '.', ',')  }}</td>

                    <td>{{ number_format(floatval($item->required_qty * (floatval($item->unit_price) - floatval($item->discount))), 2, '.', ',')  }}</td>
                    {{-- <td>{{ $item->item_specification?? '' }}</td> --}}
                    {{-- <td>{{ $item->delivery_location }}</td> --}}

                    @php
                        $total += $item->required_qty * (floatval($item->unit_price));
                        $discount += $item->required_qty * floatval($item->discount);
                         
                    @endphp
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
             
                <th colspan="6" style="border: 0px"></th>
                <th colspan="2">Discount</th>
                <th colspan="1">{{ number_format(floatval( $discount), 2, '.', ',') }}</th>
            </tr>
            <tr>
                @php
                // dd(  $total);
$test = intval($total);

$f = new \NumberFormatter( locale_get_default(), \NumberFormatter::SPELLOUT );

$word = $f->format($test);
@endphp
                <th colspan="3" style="border: 0px"></th>
                <th colspan="5">{{ strtoupper( $word)  }}</th>
                <th colspan="1">{{ number_format(intval($total - $discount), 2, '.', ',') }}</th>
            </tr>
        </tfoot>
    </table>
    <div>
        {!!$po->payment_terms!!}
    </div>
   <footer style="position: absolute;ext-align:center;bottom:0px">
    <p style="color: red;text-align:center;margin-top:50px;font-size:10px">System Generated PO - Signature Not Required</p>
   </footer>
    {{-- <div class="footer">
        <div class="title-signature">

            <div class="title-item" style="width: 20%; text-align:center;">
                <span class="subtitle">{{$po->emp_name}}</span>
                <br>
                    <span class="subtitle">_____________________</span>
                <br>
                <span class="subtitle">Prepared by</span>
            </div>
          
            <div class="title-item" style="width: 20%; text-align:center">
                <span class="subtitle"></span>
                <br>
                <span class="subtitle">_________________________</span>
                <br>
                <span class="subtitle">Deputy Purchase </span>
            </div>
            <div class="title-item" style="width: 20%; text-align:center">
                <span class="subtitle"></span>
                <br>
                <span class="subtitle">_____________________</span>
                <br>
                <span class="subtitle">@if ($total > 25000)
                    The Vice Chancellor
                    @else
                    The Registrar
              @endif</span>
            </div>
        </div>


    </div> --}}
    <div style="page-break-inside:avoid;page-break-after:always"></div>
    <h3 style="text-align: center"><strong>Terms & Condition </strong></h3>
    <div style="font-size: 10px">
        <strong style="text-decoration: underline;font-size: 14px">1. Order and Order Confirmation:</strong>
        <br>
        1.1 Hamdard University (Purchaser) shall be entitled to cancel the order if the Supplier fails to confirm the
        order in writing within three weeks from the date of order.
        <br>
        1.2 If the terms of confirmation of order differs from the order, it shall be binding on the Purchaser only if
        he has accepted it in writing. Any general conditions of the supplier shall be binding on the purchaser only
        in-so-for as they strictly conform to his own conditions or have been accepted by him in writing.
        <br>

        1.3 Items changed or added to the order shall only be effective if confirmed by the purchaser in writing.
        <br>

        <strong style="text-decoration: underline;font-size: 14px">2. Delivery and Inspection:</strong> <br>
        2.1 Delivery involving supplies and/or execution of installation erection and services shall be considered
        completed only when it is duly accepted in writing by the purchaser.
        <br>
        2.2 If a delay in the delivery of supplies or execution of services in expected to occur, the supplier shall
        immediately inform the purchaser and obtain necessary extension from the later, if the later agrees.
        <br>
        2.3 To cancel the contract at supplier’s risks and cost balance of advance payment to the supplier, if any,
        shall be returned to the purchaser immediately on Cancellation of the Contract.
        <br>
        2.4 Inspection will be carried out at the purchaser’s premises. Goods rejected by the Purchaser will be taken
        back by the Supplier at his cost for rectification/replacement).¬
        <br>
       <strong style="text-decoration: underline;font-size: 14px">3. Invoices and Payment</strong> 
       <br>
        3.1 Invoices shall be raised in duplicate, in accordance with the Purchase Order i.e. Material Code No.
        Description Quantity Unit Price and Total Value. Invoices should also indicate the respective Order No. and
        National Tax Registration No.
        <br>
        3.2 Invoice shall be raised only after completion of entire order.
        <br>
        3.3 Unless otherwise agreed, payment shall be effected Four Weeks after receipt of Supplier’s Invoices.
        <br>
        3.4 Income Tax will be deducted from payment as per Income Tax Ordinance.
        <br>
       <strong style="text-decoration: underline;font-size: 14px">4. Warranty:</strong>  <br>
        4.1 The Supplier warrants to the Purchaser that all material and services to be supplied by it pursuant to this
        order shall be free from defects in material and workmanship for period of one year from the delivery of the
        material to the Purchaser or completion of services as accepted by the Purchaser.
        <br>
        4.2 The Supplier shall rectify any defects found prior to or after the delivery and during the warranty period
        by correcting them at his own expense, or by providing new supplies or services free of defects, as deemed by
        the purchaser. This shall also apply to supplies where inspection has been confined to spot checks.
        <br>
        4.3 If the Supplier fails to correct a deficiency, or to provide new supplies or services within a reasonable
        period of time to be set by the Purchaser, pr fails to adhere to terms and conditions contained herein, the
        Purchaser shall be entitled to:
        <br>
        • rescind the whole or part of the contract without paying compensation and without prejudice to its rights
        there under.
        • deemed a reduction of price:
        • at the Supplier’s expense, effect repairs or replacement or cause them to be effected.
        • Claim damages for non-fulfillment of the contact.
        • Defective items shall be returned at the Supplier’s expense and risk.
        <br>
        <strong style="text-decoration: underline;font-size: 14px">5. General</strong>
        <br>
        All questions arising out of the contract between the Supplier and the Purchaser pursuant to this order, or its
        validity, interpretation, performance or breach shall be governed by the laws of Pakistan.
    </div>

</body>

</html>

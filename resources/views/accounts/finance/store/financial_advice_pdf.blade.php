<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Financial Advice</title>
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

        .pagenum:before {
            content: counter(page);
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

        .title-signature {
            display: table;
            width: 100%;
        }

        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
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
            <span class="sub-subtitle">Financial Advice / Request Payment</span>
        </div>

        <div class="border">

        </div>
    </div>

    <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> <span class="pagenum"></span></span>
            <br>
        </div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>
            @php
                $dateTime = new DateTime($fa->posting_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>FA No:</strong> {{ $fa->fa_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Posting Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $fa->company_name }} - <b>{{ $fa->company_code }}</b></span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Title Of Vendor:</strong> {{ $fa->vendor_company_name }} - <b>{{ $fa->vendor_id }}</b></span>
            <span style="float:right;position:fixed"><strong>Print By: </strong>{{ $fa->emp_name }} -
                {{ $fa->emp_id }}</span>
            <br>
        </div>
    </div>
    @php
        $hasAdvanceUnitPrice = collect($fa->items)->contains(fn($item) => $item->advance_unit_price > 0);
        $hasAdvanceTotalAmount = collect($fa->items)->contains(fn($item) => $item->advance_total_amount > 0);
        $hasRAPVNo = collect($fa->items)->contains(fn($item) => !empty($item->rapv_no));
    @endphp
    <table class="table-container">
        <thead>
            <tr>
                @if( $fa->type != 'manual')
                <th>LOI No.</th>
                <th>RFQ No.</th>
                <th>GRN No.</th>
                <th>PO No.</th>
    @endif
                    <th>Invoice No.</th>
             
               
                    <th>Delivery Date</th>
             
                
                    <th>Invoice Date</th>
               
                <th>Expense&nbsp;Account</th>
                <th>Institute</th>
                <th>Department</th>
                <th>Item</th>
                <th>UOM</th>
                <th>Qty</th>
                <th>Price Per Qty</th>
                <th>Total Purchase Amount</th>
             
                    <th>Descriptions</th>
             
             
                    <th>RAPV No.</th>
             
              
                    <th>Advance Unit Price</th>
        

             
                    <th>Advance Total Amount</th>
             
            </tr>
        </thead>
        <tbody>

            @php
                $total_purchase_amount = 0;
                $total_qty = 0;
                $total_price = 0;
                $total_advance_unit_price = 0;
                $total_advance_total_amount = 0;
            @endphp

            @foreach ($fa->items as $index => $item)
                <tr>
                    {{-- <td>{{ $index + 1 }}</td> --}}
                    @if( $fa->type != 'manual')
                    <td>{{ $item->loi_no }}</td>
                    <td>{{ $item->rfq_no }}</td>
                    <td>{{ $item->grn_no }}</td>
                    <td>{{ $item->po_no }}</td>
                    @endif
                        <td>{{ $item->invoice_no }}</td>
                   
                   
                        <td>{{ $item->delivery_date }}</td>
                 
                   
                        <td>{{ $item->invoice_date }}</td>
               
                    <td>{{ $item->gl_acc }} - <b>{{ $item->gl_acc_code }}</b></td>
                    <td>{{ $item->institute_name }} - <b>{{ $item->institute_id }}</b></td>
                    <td>{{ $item->department_name }} - <b>{{ $item->department_id }}</b></td>
                    <td>{{ $item->item }} - <b>{{ $item->item_code }}</b></td>
                    <td>{{ $item->measurement_of_unit_code }}</td>

                    @php
                        $total_qty += $item->qty;
                        $total_price += $item->qty_price;
                        $total_purchase_amount += $item->qty *  $item->qty_price;
                        $total_advance_unit_price += $item->advance_unit_price > 0 ? $item->advance_unit_price : 0;
                        $total_advance_total_amount +=
                            $item->advance_total_amount > 0 ? $item->advance_total_amount : 0;
                    @endphp

                    <td>{{ $item->qty }}</td>
                    <td>{{ $item->qty_price }}</td>
                    <td>{{ $item->qty *  $item->qty_price}}</td>
                   
                        <td>{{ $item->description }}</td>
                  
                 
                        <td>{{ $item->rapv_no }}</td>
                
                    
                        <td>{{ $item->advance_unit_price }}</td>
                    
                 
                        <td>{{ $item->advance_total_amount }}</td>
                   
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                @if( $fa->type != 'manual')
                <th style="border: 0px" colspan="4"></th>
@endif
               
                    <th style="border: 0px"></th>
              
                
                <th style="border: 0px"></th>
            
                    <th style="border: 0px"></th>
               
                <th colspan="5">Total</th>
                <th>{{ $total_qty }}</th>
                <th>{{ $total_price }}</th>
                <th>{{ $total_purchase_amount }}</th>
              
                    <th></th>
               
                
                    <th>{{ number_format(floatval($total_advance_unit_price), 2, '.', ',') }}</th>
              
            
                    <th>{{ number_format(floatval($total_advance_total_amount), 2, '.', ',') }}</th>
             
            </tr>
        </tfoot>
    </table>


    {{-- <table class="table-container">
        <thead>
            <tr>
                <th>RAPV No.</th>
                <th>PO No.</th>
                <th>Title Of Advance</th>
                <th>Project</th>
                <th>institute</th>
                <th>Department</th>
                <th>Item</th>
                <th>Sub GL Code</th>
                <th>Sub GL Account</th>
                <th>Quantity</th>
                <th>Unit Price After Discount</th>
                <th>Total Advance Amount</th>
                <th>Description </th>
            </tr>
        </thead>
        <tbody>

            @php
                $qty = 0;
                $qty_price = 0;
                $total_purchase_amount = 0;
            @endphp

            @foreach ($fa->advance as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->rapv_no }}</td>
                    <td>{{ $item->po_no }}</td>
                    <td>{{ $item->sub_gl_acc }} - {{ $item->sub_gl_acc_code }}</td>
                    <td>{{ $item->project_name }} - {{ $item->project_id }}</td>
                    <td>{{ $item->institute_name }} - {{ $item->institute_id }}</td>
                    <td>{{ $item->department_name }} - {{ $item->department_id }}</td>
                    <td>{{ $item->item_name }} - {{ $item->item_code }}</td>

                    <td></td>

                    @php
                        $qty += $item->qty;
                        $qty_price += $item->qty_price;
                        $total_purchase_amount += $item->total_purchase_amount;
                    @endphp

                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7">Total</th>
                <th></th>
                <th>{{ $qty_price }}</th>
                <th>{{ $total_purchase_amount }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table> --}}



    {{-- <div class="signature-container">

        <div class="title2">
            <span>_________________</span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:40px">Prepared by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>

    </div> --}}
  
        
 
    <div class="footer">
        <div class="title-signature">

            <div class="title-item" style="width: 10%; text-align:center;">
                {{-- <span class="subtitle">{{$cs->emp_name}}</span> --}}
                <span class="subtitle"> {{$fa->created_emp_name}} <br> ( {{$fa->created_date}} )</span>

                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">Prepared by </span>

            </div>


            @if ($fa->type == 'manual' && $fa->bill_type != '1' )
            @foreach ($signing as $sign)
           @if (isset($sign->status))
               
         
            <div class="title-item" style="width: 10%; text-align:center;">
                @if( isset($sign->status) && $sign->status == 'approved' )
                <span class="subtitle"> {{$sign->emp_name}} <br> ( {{$sign->updated_at}} )</span>
                     @else
                     <br>
                     
     
                     @endif
                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">{{$sign->sign_name}} </span>
                @endif
            </div>  
            @endforeach

        
           
        </div>
        @endif

    </div>
  
</body>

</html>

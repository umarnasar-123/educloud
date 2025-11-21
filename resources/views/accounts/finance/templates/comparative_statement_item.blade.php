<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CS</title>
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
            font-size: 11px;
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
            position: relative;
            /* Fix the footer position */
            bottom: -30;
            /* Position at the bottom */
            left: 0;
            /* Align with left edge */
            /* margin: 20px; */

        }
        .content{
            margin-bottom: 50px;
        }

        /* .border {
            border: 1px solid #000;
        } */
    </style>
</head>
<body>
    <div class="content">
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
            <span class="subtitle">Comparative Statement</span>
            <br>
            <span class="subtitle">__________________________________________________</span>
        </div>

        <div class="border">

        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> {{ 1 }}</span>
            <br>
        </div>
    </div> --}}
    
    <div class="title1" style="margin-top:10px">
        <div>
           
            <span>
               
                <strong>CS No:</strong> {{ $cs->cs_no }}
            </span>
         
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{$cs->company_code}} - {{ DB::table('acc_companies')->where('company_code',$cs->company_code)->pluck('company_name')->first(); }}</span>


            <span style="float:right;position:fixed"><strong>Print Date:
                </strong>{{ date('Y-m-d') }}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <strong>Compare Type:</strong> {{str_replace('_', ' ',  $cs->compare_type) }}

            <span style="float:right;position:fixed"><strong>By: </strong>{{ auth()->user()->emp_id }} -
                {{ auth()->user()->emp_name }}</span>

            <br>
            @if(isset($cs->payment_term))
                
            <span ><strong>Payment Terms:</strong>{{ $cs->payment_term}}</span>
           
                
            @endif
        </div>
    </div>
    {{-- <div class="title1">
        <div>
            <span><strong>Expense Account:</strong> {{$cs->gl_acc_code}} - {{ DB::table('acc_gl_accounts')->where('gl_acc_code',$cs->gl_acc_code)->pluck('gl_acc')->first(); }}</span>



            <br>
        </div>
    </div> --}}


    <table class="table-container">
        @php
        $debit_amount = 0;
        $total = [];
        $discount = [];
        $final_total = 0;
        $total_all =[];
    @endphp
        <thead>
            <tr>
                <th>SNo</th>
                <th>Institute</th>
                <th>Department</th>
                <th>Item</th>
                <th>Mou</th>
                <th>Brand</th>
                <th>Rejected QTY</th>
                <th>Requested QTY</th>
                <th>Total QTY</th>
                @foreach ($col as $index => $item)
                    <th colspan="2">{{ $item->vendor_company_name }}</th>
                    @php
                    // dd($cs->rfq_no);
               $discount[$index] =  $item->discount;
                        
                    @endphp
                @endforeach
                <th>Item Specs</th>

            </tr>
        </thead>
        <tbody>
           
             
            @foreach ( $rows as $index => $item )
            <tr>
            <td>{{ $index + 1}}</td>
            <td>{{ $item->institute}}</td>
            <td>{{ $item->department_name   }}</td>
            <td>{{ $item->item}}</td>
            <td>{{ $item->measurement_of_unit_code}}</td>
            <td>{{ $item->brand}}</td>
            <td>{{ $item->rejected_qty}}</td>
            <td>{{ $item->required_qty}}</td>
            <td>{{ $item->total_qty}}</td>  
           @for($i = 0; $i < count($item->per_item_total); $i++)
           {{-- <td>{{ $item['unit_price'][$i]}}</td>   --}}
           @php
                  $unit_price1 = DB::table('request_for_quotation_by_vendor')
                  ->join('request_for_quotation_by_vendor_items','request_for_quotation_by_vendor_items.rfqv_id','=','request_for_quotation_by_vendor.id')
                  ->where('item_code', $item->item_code)
                  ->where('rfq_no', $cs->rfq_no)
                  ->where('vendor_id', $col[$i]->vendor_id)
                  ->pluck('unit_price')->first();
                    // dd($unit_price1);

                  $value = $item->per_item_total[$i] != 0 ? $item->per_item_total[$i]:$unit_price1; 
                //   dd($value * $item->required_qty);
              @endphp
           <td style="border:  @if ($item->per_item_total[$i] != 0)
            3px solid green
            @else
            1px solid red
        @endif">{{ number_format(floatval($value), 1, '.', ',')}}</td>  
              
           <td style="border:  @if ($item->per_item_total[$i] != 0)
               3px solid green
               @else
               1px solid red
           @endif">{{ number_format(floatval($value * $item->total_qty ), 1, '.', ',')}}</td> 
           @php
         
               if(isset($total[$i]))
               {
                 $total[$i] += $item->per_item_total[$i] * $item->total_qty;
               }
               else{
                $total[$i] = $item->per_item_total[$i] * $item->total_qty;
               }
               if(isset($total_all[$i]))
               {
                 $total_all[$i] += $value * $item->total_qty;
               }
               else{
                $total_all[$i] = $value * $item->total_qty;
               }
           @endphp 
           
           @endfor

                <td>{{$item->item_specs}}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th style="border:0px !important"  colspan="7"></th>

                <th colspan="2">Total after discount</th>

                @foreach ($total_all as $key =>  $item)
                <th colspan="2">{{ number_format(floatval($item) - floatval($discount[$key]), 1, '.', ',') }}</th>

                @endforeach
                {{-- <th>{{ $credit_amount }}</th> --}}
               
            </tr>
            <tr>
                <th style="border:0px !important"  colspan="7"></th>

                <th colspan="2">discount</th>

                @foreach ($discount as $index => $item)
                    <th  colspan="2">{{number_format($item, 1, '.', ',')}}</th>
                @endforeach
                {{-- <th>{{ $credit_amount }}</th> --}}
               
            </tr>
            <tr>
                <th style="border:0px !important"  colspan="6"></th>

                <th colspan="3">total of selected vendors</th>

                @foreach ($total as $index => $item)
                    <th  colspan="2">{{number_format(floatval($total[$index]) - floatval($discount[$index]), 1, '.', ',') }}</th>
                    @php
                        $final_total += floatval($total[$index]) - floatval($discount[$index])
                    @endphp
                @endforeach
                <th style="border:0px !important"  colspan="3"></th>
                {{-- <th>{{ $credit_amount }}</th> --}}
               
            </tr>
            <tr>
                <th style="border:0px !important"  colspan="6"></th>
                <th colspan="3">Total Amount</th>

                <th colspan="2" style="background-color: lightgreen">{{number_format($final_total, 1, '.', ',')}}</th>

            </tr>
      
        </tfoot>
    </table>

</div>
<div>
  
        
    <span style="text-decoration: underline" colspan="9"><strong>Payment terms</strong></span>
    <br>
    @foreach ($col as $item)
    <span colspan="2"><strong>{{$item->vendor_company_name}}:</strong></span>
    
        <span colspan="2">{{$item->payment_terms}}</span>
        <br>
    @endforeach

    



</div>
<div class="footer">
    <div class="title-signature">

        <div class="title-item" style="width: 20%; text-align:center;">
            <span class="subtitle">{{$cs->emp_name}} <br> ({{$cs->time}} )</span>

            <br>
                <span class="subtitle">_______________</span>
            <br>
            <span class="subtitle">Prepared by </span>

        </div>
        @foreach ($signing as $sign)
       
        <div class="title-item" style="width: 15%; text-align:center;">
            @if($sign->status == 'approved')
            <span class="subtitle"> {{$sign->emp_name}} <br> ({{$sign->time}} ) </span>
                 @else
                <br>
                <br>
 
             @endif
            <br>
                <span class="subtitle">_______________</span>
            <br>
            <span class="subtitle">{{$sign->sign_name}} </span>

        </div>  
        @endforeach
       
    </div>


</div>
<div style="page-break-inside:avoid;page-break-after:always"></div>
<h3 style=" text-align:center; letter-spacing:2px">Remarks</h3>

@foreach ($signing as $sign)
    @if ($sign->status !== 'pending' && $sign->status !== 'wait')
        <div style="margin-top:5px; padding: 5px;border:2px solid @if($sign->status == 'approved') black @else red @endif">
            <div class="title-signature">
                <div class="title-item" style="width: 20%; text-align:left;">
            <p>Name: {{ $sign->emp_name }}</p>

                </div>
                <div class="title-item" style="width: 20%; text-align:center;">
                    <p >Action: <strong style="color: @if($sign->status == 'approved') green @else red @endif">{{ $sign->status }}</strong></p>

    
                        </div><div class="title-item" style="width: 20%; text-align:right;">
                            <p>Level: {{ $sign->step }}</p>

            
                                </div>
                              
            </div>

            <p><strong>Remarks: </strong>{{ $sign->remarks }}</p>

        </div>
    @endif
@endforeach

</body>

</html>

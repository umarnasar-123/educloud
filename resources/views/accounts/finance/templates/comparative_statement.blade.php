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
            font-size: 9px;
            /* font-weight: 300; */
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 8px;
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
            justify-content: center;
            align-content: center;
            text-align: center
        }

        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }

        .footer {
            position: relative;
            bottom: 0;
            left: 0;
            margin: 20px;
        }
    </style>
</head>

{{-- {{ dd($cs) }} --}}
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
            <span class="subtitle">Comparative Statement</span>
            <br>
            <span class="subtitle">__________________________________________________</span>
        </div>

        <div class="border">

        </div>
    </div>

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
            <span><strong>Company:</strong> {{ $cs->company_code }} -
                {{ DB::table('acc_companies')->where('company_code', $cs->company_code)->pluck('company_name')->first() }}</span>


            <span style="float:right;position:fixed"><strong>Print Date:
                </strong>{{ date('Y-m-d') }}</span>
            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <strong>Compare Type:</strong> {{ str_replace('_', ' ', $cs->compare_type) }}

            <span style="float:right;position:fixed"><strong>By: </strong>{{ Auth::user()->emp_id }} -
                {{ Auth::user()->emp_name }}</span>

            <br>
            {{-- @if(isset($cs->payment_term))
                
            {{-- <span ><strong>Payment Terms:</strong>{{ $cs->payment_term}}</span> --}}
           
                
            {{-- @endif --}} 
        </div>
    </div>
    {{-- <div class="title1">
        <div>
            <span><strong>Expense Account:</strong> {{ $cs->gl_acc_code }} -
                {{ DB::table('acc_gl_accounts')->where('gl_acc_code', $cs->gl_acc_code)->pluck('gl_acc')->first() }}</span>



            <br>
        </div>
    </div> --}}


    <table class="table-container">
        <thead>
            <tr>
                <th style="border:0px !important" colspan="9"></th>
                @foreach ($col as $item)
                    @if ($item->cs_status == 'approved')
                    @if ($heading == 1)
                    <th colspan="2" style="background-color: #2F9564;color:white">
                        {{ strtoupper($item->cs_status) }}</th>
            @else
               <th colspan="2" style="background-color: #2F9564;color:white">
                SELECTED</th>
            @endif
                      
                    @else
                    @if ($heading == 1)
                    <th colspan="2" style="background-color: #FF474C;color:white">
                        {{ strtoupper($item->cs_status) }}</th>
            @else
              <th colspan="2" style="background-color: #FF474C;color:white">
                    NOT SELECT</th>
            @endif
                  
                    @endif
                @endforeach
                <th>Item Specs</th>

            </tr>
        </thead>

        <thead>
            <tr>
                <th style="border:1px solid #000 !important" colspan="9">NTN/NIC</th>
                @foreach ($col as $item)
                    <th colspan="2">{{isset($item->ntn_number) ? ($item->ntn_number):$item->owner_cnic_number }} </th>
                @endforeach
                <th style="border:0px !important"></th>

            </tr>
        </thead>
        <thead>
            <tr>
                <th style="border:1px solid #000 !important" colspan="9">SST</th>
                @foreach ($col as $item)
                    <th colspan="2">{!! isset($item->sst_number) ? $item->sst_number : '<span style="color:red">NA</span>' !!}</th>
                @endforeach
                <th style="border:0px !important"></th>
                

            </tr>
        </thead>

        <thead>
            <tr>
                <th>SNo</th>
                <th>Faculty</th>
                <th>Department</th>
                <th>Item</th>
                <th>Mou</th>
                <th>Brand</th>
                <th>Rejected QTY</th>
                <th>Requested QTY</th>
                <th>Total QTY</th>
                @foreach ($col as $item)
                    <th colspan="2">{{ $item->vendor_company_name }}</th>
                @endforeach
                <th>Item Specs</th>

            </tr>
        </thead>
      
        <tbody>
            @php
                $debit_amount = 0;
                $total = [];
                $discount = [];
                // dd( $rows);
                // dd($rows);
            @endphp
          {{-- dd($rows) --}}
          @foreach ($rows as $key => $item)
    <tr>
        @php
     
          

        @endphp
        <td>{{ $item['sno'] }}</td>
        <td>{{ $item['faculty'] }}</td>
        <td style="font-size: 7px">{{ $item['department'] }}</td>
        <td>
            @if(strlen($item['item_name']) > 12)
            {{ wordwrap($item['item_name'], 12, "\n", true) }}
        @else
            {{$item['item_name'] }}
        @endif
          </td>
        <td>{{ $item['unit'] }}</td>
        <td>{{ $item['brand'] }}</td>
        <td>{{ $item['rejected_qty'] }}</td>
        <td>{{ $item['required_qty'] }}</td>
        <td>{{ $item['total_qty'] }}</td>

        @for ($i = 0; $i < count($item['unit_price']); $i++)
        <td>{{ number_format(floatval($item['unit_price'][$i]), 3, '.', ',') }}</td>
        <td>{{ number_format(floatval($item['unit_price'][$i]) * $item['total_qty'], 3, '.', ',') }}</td>
        @php
          
            $total[$i] = ($total[$i] ?? 0) + (floatval($item['unit_price'][$i]) * $item['total_qty']);
            // Set discount for each $i (default to 0 if not set)
            $discount =  $rows[0]['discount'];
        @endphp
    @endfor
        <td>{{ $item['item_specification'] }}</td>
    </tr>
@endforeach

        </tbody>
        <tfoot>
            <tr>
                <th style="border:0px !important" colspan="7"></th>
                <th colspan="2">Total</th>
                @foreach ($total as $item)
                    <th colspan="2">{{ number_format(floatval($item), 3, '.', ',') }}</th>
                @endforeach
                <th></th>
            </tr>
            <tr>
                <th style="border:0px !important" colspan="7"></th>
                <th colspan="2">Discount</th>
                @foreach ($discount as $index => $item)
                <th colspan="2">
                    {{ number_format(floatval($item) , 2, '.', ',') }}
                </th>
            @endforeach
            <th></th>
            </tr>
            <tr>
                <th style="border:0px !important" colspan="7"></th>
                <th colspan="2">Total After Discount</th>
                @foreach ($total as $index => $item)
                    <th colspan="2">
                        {{ number_format(floatval($item) - floatval($discount[$index] ?? 0), 3, '.', ',') }}
                    </th>
                @endforeach
                <th></th>
            </tr>
        </tfoot>
    </table>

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
                <span class="subtitle">{{ $cs->emp_name }} <br> ({{ $cs->time }} )</span>
                <br>
                <span class="subtitle">_______________</span>
                <br>
                <span class="subtitle">Prepared by </span>

            </div>
            @foreach ($signing as $sign)
                <div class="title-item" style="width: 15%; text-align:center;">
                    @if ($sign->status == 'approved')
                        <span class="subtitle"> {{ $sign->emp_name }} <br> ({{ $sign->time }} ) </span>
                        @elseif ($sign->status == 'hold')
                        <span class="subtitle" style="color: #f39c12; font-weight: bold;"> 
                            <span style="font-style: italic; color: #f39c12;">Hold</span>
                        </span>
                    @endif
                    {{-- @endif --}}
                    <br>
                    <span class="subtitle">_______________</span>
                    <br>
                    <span class="subtitle">{{ $sign->sign_name }} </span>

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

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bank Payment Voucher</title>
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
            font-size: 12px;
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
            overflow: hidden;
            text-align: left;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px;
            margin-bottom: 100px;
        }

        .table-container th {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
        }
td {
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}
        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
               border: 1px solid black;
   
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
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
          
            position: absolute;
            /* Fix the footer position */
            bottom: 0;
            /* Position at the bottom */
            left: 0;
            /* Align with left edge */
            margin: 20px;

        }

        /* .border {
            border: 1px solid #000;
        } */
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
            <strong>HAMDARD UNIVERSITY</strong>
            <br>
            <span class="subtitle">Bank Payment Voucher</span>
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
            @php
                $dateTime = new DateTime($trans->transaction_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
               @php
               $debit_amount = 0;
               $credit_amount = 0;
           @endphp
            <span>
                {{-- @php
                    $split = explode('-', $id);
                @endphp --}}
                <strong>Voucher No:</strong> {{ $id }}
            </span>
            <br>
            <br>
            <span>
                {{-- @php
                    $split = explode('-', $id);
                @endphp --}}
                <strong>CMS Ref id:</strong> {{ implode(',',$trans->cms_ids) }}
            </span>
            <span style="float:right;position:fixed"><strong>Posting Date:
                </strong>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $trans->entry_date)->format('j-M-Y') }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <strong>Voucher Type:</strong> {{ $trans->voucher_type }}

            <span style="float:right;position:fixed"><strong>Print Date:
            </strong>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', date('Y-m-d H:i:s'))->format('j-M-Y') }}</span>

            <br>
        </div>
    </div>
    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $trans->company_name }}</span>
 @if( isset($trans->recieving_date))
 <span style="float:right;position:fixed"><strong>Recieved Doc in FD Date: </strong> {{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $trans->recieving_date)->format('j-M-Y') }}</span>
    
 @endif
            
            <br>
         
        </div>
    </div>
    <div class="title1">
        <div>
            @if($trans->form_type != 'student_refund')  
            <span><strong>Beneficiary:</strong> {{ $trans->beneficiary_name }}</span>
            <span style="float:right;position:fixed"><strong>Print By: </strong>{{ auth()->user()->emp_id }} -
                {{ auth()->user()->emp_name }}</span>
            <br>
            
            <span><strong>Pay To:</strong> {{ $trans->pay_to }}</span>
                
            @endif
      
            <br>
            @php
            $test = intval($bank_payment);
            
            $f = new \NumberFormatter( locale_get_default(), \NumberFormatter::SPELLOUT );
            
            $word = $f->format($test);
            @endphp

            <span><strong>Pay Amount:</strong><b> {{ strtoupper( $word)  }}</b></span>
           

            <br>
        </div>
    </div>

  
    <table class="table-container">
        <thead>
            <tr>
                <th>SNo</th>
                <th>JV / INV</th>
                <th>Account Head</th>
                <th>Institute</th>
                <th>Department</th>
                <th>Detail Narration</th>
                <th>Chq No/Cash</th>
                @if($trans->form_type == 'student_refund')  
                <th>Pay to</th>
            @endif
                <th>WHT</th>
                <th>Debit Amount</th>
                <th>Credit Amount</th>
            </tr>
        </thead>
        <tbody>
           


            @foreach ($bpv as $index => $item)
                <tr>
                
                    <td>{{ $index + 1 }}</td>
                    <td>{{$item->voucher_no}}</td>
                    <td>{{ $item->sub_gl_acc ? $item->sub_gl_acc.' - '.$item->sub_gl_acc_code: $item->vendor_company_name.' - '.$item->sub_gl_acc_code }} </td>
                    <td>{{ isset($item->institute_code) ? $item->institute_code :'' }}</td>
                    <td>{{ isset($item->department_name) ? $item->department_name:'' }}</td>
                    <td>{{ $item->remarks }}</td>

                    <td>{{ isset($item->cheque_no) ? $item->cheque_no:'' }}</td>
                    @if($trans->form_type == 'student_refund')  
                    
                    <td>
                        @if(isset( $item->pay_to->pay_to ) && strlen($item->pay_to->pay_to) > 20 )
                            {{ wordwrap($item->pay_to->pay_to, 15, "\n", true) }}
                        @else
                            {{ isset($item->pay_to->pay_to) ?  $item->pay_to->pay_to :'' }}
                        @endif
                    </td>
                @endif
                    <td>{{ isset($item->wht) ? $item->wht.'%':'' }}</td>

                    <td style="text-align: right">{{ isset($item->debit_amount) ? number_format(floatval($item->debit_amount), 0, '.', ','): 0 }}</td>
                    <td style="text-align: right">{{ isset($item->credit_amount) ? number_format(floatval($item->credit_amount), 0, '.', ','):  0 }}</td>
                    @php
                    $debit_amount += isset($item->debit_amount) ? $item->debit_amount:0 ;
                    $credit_amount += isset($item->credit_amount) ? $item->credit_amount:0;
                @endphp
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                @if($trans->form_type == 'student_refund')  
                <th colspan="4">Total</th>

                    @else
                    <th colspan="3">Total</th>

                @endif
                @php
                $test = intval($debit_amount);
                
                $f = new \NumberFormatter( locale_get_default(), \NumberFormatter::SPELLOUT );
                
                $debit_amount1 = $f->format($debit_amount);
                @endphp
                <th style="font-size:10px" colspan="5">{{ucfirst( $debit_amount1)}}</th>
                <th style="text-align: right">{{ number_format(floatval($debit_amount), 0, '.', ',') }}</th>
                <th style="text-align: right">{{ number_format(floatval($credit_amount ), 0, '.', ',')}}</th>
            
            </tr>
        </tfoot>
    </table>

    {{-- @if (!empty($bpv->remarks))
        <div class="remarks">
            <strong>
                Remarks in terms of Not Satisfied but can be used / Not Satisfied should be returned:
            </strong>

            <div class="remarks-p">
                {{ $bpv->remarks }}
            </div>
        </div>
    @endif --}}



    <div class="footer">
        <div class="title-signature">

            <div class="title-item" style="width: 10%; text-align:center;">
                {{-- <span class="subtitle">{{$cs->emp_name}}</span> --}}
                <span class="subtitle"> {{$trans->emp_name}} <br> ( {{$trans->created_date}} )</span>

                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">Prepared by </span>

            </div>
            @foreach ($signing as $sign)
           
            <div class="title-item" style="width: 10%; text-align:center;">
                @if($sign->status == 'approved')
                <span class="subtitle"> {{$sign->emp_name}} <br> ( {{$sign->updated_at}} )</span>
                     @else
                     <br>
                     
     
                 @endif
                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">{{$sign->sign_name}} </span>

            </div>  
            @endforeach

            <div class="title-item" style="width: 5%; text-align:center;">
                {{-- <span class="subtitle">{{$cs->emp_name}}</span> --}}
                <span class="subtitle"> <br> <br> <span>

                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">Recieved by </span>

            </div>
           
        </div>


    </div>


</body>

</html>

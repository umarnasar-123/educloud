<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>RFAP</title>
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
            font-size: 15px;
          
        }
        .table-container th,
        .table-container td {
            border: 0px solid black;
          text-align: left;
          /* font-weight: 100 */
        }
        .table-container tfoot th {
            border: 0px solid black;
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
            $userutl = 'http://ums.hamdard.edu.pk/public/assets/images/favicon.png';
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>
    <div class="title">
        <div>
            <strong>PURCHASE MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="subtitle">REQUEST FOR ADVANCE PAYMENT TO EMPLOYEE FOR PROCUREMENT</span>
            <br>
            <span class="subtitle">__________________________________________________</span>
        </div>
    </div>
    <br>
    <br>
    <table class="table-container">
       <thead>
        <th></th>
        <th></th>
       </thead>
   
            <div style="margin-bottom: 5px"><span><strong>Rfap No: </strong>{{$data->rfap_no}}</span></div>
       
            <div style="margin-bottom: 5px"><span><strong>Date: </strong>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $data->rfap_date)->format('j-M-Y')}}</span></div>
         
       
            <div style="margin-bottom: 5px"><span><strong>Company:</strong></span> {{$data->company_code}}</div>
            <div style="margin-bottom: 5px"><span><strong>Advance Account:</strong></span> {{DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code',$data->sub_gl_acc_code)->pluck('sub_gl_acc')->first() }}-  {{$data->sub_gl_acc_code}}</div>
         
            
            
                @php
                    $emp = DB::table('employees')->where('emp_id',$data->emp_id)->first();
                @endphp
                <div style="margin-bottom: 5px"><span><strong>Selected Emloyee:</strong></span> {{$emp->emp_name }} - {{$emp->emp_id }}</div>
                <div style="margin-bottom: 5px"><span><strong>Bank Detail:</strong></span> {{$emp->bank_title }}  - {{$emp->account_no }} - {{$emp->account_type }} </div>
             
                    @php
                        $emp = DB::table('employees')->where('emp_id',$data->created_by)->first();
                    @endphp
                    {{-- <div style="margin-bottom: 5px"><span><strong>Created By:</strong></span> {{$emp->emp_name }} - {{$emp->emp_id }}</div> --}}
                    {{-- <br> --}}
                    <div style="text-align: right;font-size: 22px"><span><strong>Advance Amount:</strong></span> {{ number_format(floatval($data->advance_amount), 0, '.', ',')}}  </div>
                       
                   
                        <div style="text-align: right;font-size: 20px;">
                        @php
                        $test = intval($data->advance_amount);
                        
                        $f = new \NumberFormatter( locale_get_default(), \NumberFormatter::SPELLOUT );
                        
                        $word = $f->format($test);
                        @endphp
            
                        <span ><b>Amount in Words</b>  : <span style="color:green;text-decoration:underline">{{ strtoupper( $word)  }}</span> </span></div>
                    
    </table>
    

        
    <div class="footer">
        <div class="title-signature">

            <div class="title-item" style="width: 20%; text-align:center;">
                {{-- <span class="subtitle">{{$cs->emp_name}}</span> --}}
                <span class="subtitle"> {{$data->emp_name}} <br> ( {{$data->created_date}} )</span>

                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">Prepared by </span>

            </div>
            @foreach ($signing as $sign)
           
            <div class="title-item" style="width: 20%; text-align:center;">
                @if($sign->status == 'approved')
                <span class="subtitle"> {{$sign->emp_name}} <br> ( {{$sign->time}} )</span>
                     @else
                     <br>
                     <span class="subtitle" style="color: rgb(180, 180, 52)"> Pending</span>
     
                 @endif
                <br>
                    <span class="subtitle">______________</span>
                <br>
                <span class="subtitle">{{$sign->sign_name}} </span>

            </div>  
            @endforeach

          
           
        </div>


    </div>

</body>

</html>

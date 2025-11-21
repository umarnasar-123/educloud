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
            <span class="subtitle"> Payment Report</span>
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
            
         
            
            <span style="float:right;position:fixed"><strong>To Date:
                </strong>{{\Carbon\Carbon::createFromFormat('Y-m-d', $min)->format('j-M-Y') }}</span>
                <br>
                <br>
                <span style="float:right;position:fixed"><strong>From Date:
                </strong>{{\Carbon\Carbon::createFromFormat('Y-m-d', $max)->format('j-M-Y') }}</span>
            <br>
        </div>
    </div>

   
    

  
    <table class="table-container">
        <thead>
            <tr>
                <th>Sno</th>
                <th>TID</th>
                <th>Payment Date</th>
                <th>Cheques No</th>
                <th>Beneficiary</th>
                <th>Payment Detail</th>
                <th>Bank</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $key => $val)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $val->transaction_id }}</td>
                    <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->payment_date)->format('j-M-Y') }}
                    </td>
                    <td>
                        @if (isset($val->cheques))
                            @php
                                $cheques = explode(',', $val->cheques);
                                $cheques = array_unique($cheques);

                            @endphp
                            @foreach ($cheques as $index => $item)
                                @if ($index == 0)
                                    <strong style="color: blue">{{ $item }}</strong>
                                @endif
                            @endforeach
                        @endif
                    </td>
                    <td>{{ $val->beneficiary_name }}</td>
                    
                    <td>
                        @if (isset($val->remarks))
                            @php
                                $remarks = explode(',', $val->remarks);
                                $remarks = array_unique($remarks);
                            @endphp
                            @foreach ($remarks as $index => $item)
                                @if ($index == 0)
                                    <p style="color: black">{{ $item }}</p>
                                @endif
                            @endforeach
                        @endif
                    </td>
                    <td>
                        @if (isset($val->gl_acc))
                            @php
                                $bank = explode(',', $val->gl_acc);
                                $bank = array_unique($bank);
                            @endphp
                            @foreach ($bank as $index => $item)
                                @if ($index == 0)
                                    <strong style="color: green">{{ $item }}</strong>
                                @endif
                            @endforeach
                        @endif
                    </td>
                    <td><strong>{{ number_format(floatval($val->amount), 0, '.', ',') }}
                    </strong></td>
                </tr>
            @endforeach
        </tbody>
       
    </table>


    


</body>

</html>

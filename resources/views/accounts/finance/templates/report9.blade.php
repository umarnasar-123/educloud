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
            margin-top: 15px;
        }
      
        .table-container td {
            border-bottom: 1px solid black;
            /* padding: 5px; */
            font-size: 13px;

        }
        .table-container th {
            border: 2px solid black;
            padding: 5px;
            font-size: 14px;
            margin-bottom: 5px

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
            <span class="subtitle">PROCUREMENT HISTORY</span>
            
            <br>
            <span class="subtitle">__________________________________________________</span>
        </div>
    </div>
    
    
    <table class="table-container">
        @php
            $total = 0;
        @endphp
        <thead>
            <tr>
                <th>S#</th>
                <th>VENDOR NAME</th>
               <th>AMOUNT</th>
     
                

            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                // dd($list);
            @endphp
            @foreach ($po as $index => $item)
                <tr>
                    <td style="text-align:center">{{ $index + 1 }}</td>
                    <td>{{ $item->vendor_company_name  }}</td>
                    <td  style="text-align:center">{{ number_format(floatval( $item->total_amount), 0, '.', ',') }}</td>
                 @php
                     $total +=  $item->total_amount;
                 @endphp
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <td style="border: 0px"></td>
            <td style="border: 0px"></td>
            <td style="border: 1px solid black;text-align:center"><strong>{{number_format(floatval( $total), 0, '.', ',')}}</strong></td>
        </tfoot>
        
    

</body>

</html>

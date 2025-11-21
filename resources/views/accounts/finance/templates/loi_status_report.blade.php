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
            font-size: 15px;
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
            <span class="subtitle">Letter of Indent @if($no ==1)
                Pending
                @else
                Tracking
            @endif</span>
            <br>
            <span class="subtitle">__________________________________________________</span>
        </div>
    </div>
    
    
    <table class="table-container">
        <thead>
            <tr>
                <th>Sno</th>
                <th>LOI No</th>
                @if($no == 2)
                <th>RFP NO</th>
                <th>RFQ NO</th>
                <th>CS NO</th>   
                <th>PO NO</th>
                @endif
     
                

            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                // dd($list);
            @endphp
            @foreach ($list as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['loi_no']  }}</td>
                    @if($no == 2)
                    <td>{{ $item['rfp_no'] == 0 ? '':$item['rfp_no']}}</td>
                    <td>{{ $item['rfq_no'] == 0 ? '':$item['rfq_no'] }}</td>
                    <td>{{ $item['cs_no']  == 0 ? '':$item['cs_no']}}</td>
                    <td>{{ $item['po_no']  == 0 ? '':$item['po_no']}}</td>

                    @endif
         

                </tr>
            @endforeach
        </tbody>
        
    

</body>

</html>

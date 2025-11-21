<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GL Report</title>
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
            <span class="subtitle">@if (isset($report))
                SUB GL Report
                @else
Vendor Statement @endif</span>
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
            {{-- @php
                $dateTime = new DateTime($trans->transaction_date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp --}}
            @php
                $debit_amount = 0;
                $credit_amount = 0;
            @endphp
            <span><strong>@if (isset($report))
                GL
                @else
Vendor
            @endif Name: </strong>{{ $vendor_name }}</span>
            <br>
            <br>
            <span><strong>From: </strong>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $from_date)->format('j-M-Y') }}</span>
            
            <span><strong>To: </strong>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $to_date)->format('j-M-Y')}}</span>

            
        </div>
    </div>



    </div>
  
    @php
        $debit_amount = 0;
        $credit_amount = 0;
        
    @endphp

    <table class="table-container">
        <thead>
            <tr>
                <th>Sno</th>
                <th>Date</th>
                <th>Voucher Type</th>
                <th>UMS ID</th>

                <th>Transaction ID</th>
                <th>Project</th>
                <th>Faculty</th>
                <th>Department</th>
                <th>Detail Narration</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>



            @foreach ($query as $index => $item)
            <tr> 
                <td>{{$index++ }}</td>   
                <td>{{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->transaction_date)->format('j-M-Y')}}</td>
                <td>{{$item->voucher_type}}</td>
                <td>{{isset($item->ums_transaction_id) ? $item->ums_transaction_id: ''}}</td>

                <td>{{$item->transaction_id}}</td>
                <td>{{isset($item->project_id) ? DB::table('projects')->where('project_id',$item->project_id)->pluck('project_short_name')->first():'' }}</td>
                <td>{{$item->faculty_id ? DB::table('faculties')->where('faculty_id',$item->faculty_id)->pluck('faculty_short_name')->first():''}}</td>
                <td>{{$item->department_id ? DB::table('departments')->where('department_id',$item->department_id)->pluck('department_short_name')->first():''}}</td>
                <td>{{$item->detail_narration}}</td>
                @php
                    $dr = isset($item->dr) ? floatval($item->dr) : 0;
                    $cr = isset($item->cr) ? floatval($item->cr) : 0;
                    $balance = $dr - $cr;
                    $debit_amount += $dr;
                    $credit_amount += $cr;
                @endphp
                <td>{{$dr}}</td>
                <td>{{$cr}}</td>
                <td>{{$balance}}</td>
            </tr>
        @endforeach
        
        </tbody>
        <tfoot>
            <tr>
                <th colspan="9"></th>
                <th style="text-align: right">{{ number_format(floatval($debit_amount), 0, '.', ',') }}</th>
                <th style="text-align: right">{{ number_format(floatval($credit_amount), 0, '.', ',') }}</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="9"><strong>Balance</strong></th>
                <th colspan="3"><strong>{{number_format(floatval($debit_amount - $credit_amount), 0, '.', ',') }}</strong></th>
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






</body>

</html>

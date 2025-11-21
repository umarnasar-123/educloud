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
            font-size: 10px;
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
            font-size: 8px;
            font-weight: 400;
            margin-top: 15px;
        }
        .table-container th,
        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-weight: 600;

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
                <th>Faculty</th>
                <th>LOI No</th>
                <th>LOI Date</th>
                <th>HOD status</th>
                <th>HOD Date Created</th>
                <th>Admin status</th>
                <th>Admin Date Created</th>
                {{-- <th>Remark by IT/Other</th> --}}
                <th>RFP No</th>
                {{-- <th>RFP status</th> --}}
                <th>RFP Date Created</th>
                <th>LOI SR</th>
                <th>RFQ No</th>
                <th>RFQ Date Created</th>
                <th>CS No</th>
                <th>C-S Date Created</th>
                <th>CS by</th>
                <th>Level 1</th>
                <th>Level 2</th>
                <th>Level 3</th>
                <th>Level 4</th>
                <th>Level 5</th>
                <th>Level 6</th>
                <th>PO Status</th>

            </tr>
        </thead>
        <tbody>
           @foreach ($list as $key => $val)
           <tr>
           <td>{{$key + 1}}</td>
           <td>{{$val->faculty_id}}</td>
           <td>{{$val->loi_number}}</td>
           <td>{{isset($val->loi_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$val->loi_posting_date)->format('j-M-Y') : null}}</td>
           <td>{{$val->hod_approval_status}}</td>
           <td>{{isset($val->hod_approval_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$val->hod_approval_date)->format('j-M-Y'): null }}</td>
           <td>{{$val->admin_approval_status}}</td>
           <td>{{isset($val->admin_approval_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$val->admin_approval_date)->format('j-M-Y'): null}}</td>
           <td>{{$val->rfp_no}}</td>
           <td>{{isset($val->rfp_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$val->rfp_posting_date)->format('j-M-Y'): null}}</td>
           <td>{{$val->rfp_sr_status}}</td>
           <td>{{$val->rfq_no}}</td>
           <td>{{isset($val->rfq_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$val->rfq_posting_date)->format('j-M-Y'): null}}</td>

           <td>{{$val->cs_no}}</td>
           <td>{{isset($val->cs_posting_date) ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$val->cs_posting_date)->format('j-M-Y'): null}}</td>

           <td>{{DB::table('employees')->where('emp_id', $val->cs_prepared_by)->pluck('emp_name')->first()}}</td>
           @php
            $levels = [];
           if(isset($val->approval_steps))
           {

            $levels = explode(',',$val->approval_steps);
           }
           @endphp
             @if (count($levels) > 0)
                 @foreach ($levels as $val1)
                 <td>{{$val1}}</td> 
                 @endforeach
             @else
             <td colspan="6"></td> 
                 
             @endif
           <td>{{$val->cs_form_status == 'Inactive' ? 'Generated' : ''}}</td>

           {{-- <td>{{$val->loi_number}}</td> --}}
        </tr>
           @endforeach
        </tbody>
        
    

</body>

</html>

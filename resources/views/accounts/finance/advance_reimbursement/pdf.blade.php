<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Advance Reimbursement Report</title>
    <style>
        body {
            font-family: "Helvetica Neue", Arial, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0;
            margin-bottom: 150px;
        }

        /*— Your Header —*/
        .logo {
            position: absolute;
            top: -7px;
            left: 20px;
        }

        .title {
            display: flex;
            align-items: center;
            /* justify-content: center; */
            margin-top: 15px;
        }

        .title-bar {
            text-align: center;
        }

        .title-bar strong {
            font-size: 18px;
            display: block;
            color: #353637;
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
            color: #3e3d3d;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 13px;
            color: #515050;
        }

        .border {
            height: 2px;
            background: #303030;
            margin: 5px auto;
        }

        /* Info Grid */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .info-row {
            display: table-row;
        }

        .info-label,
        .info-value {
            display: table-cell;
            padding: 5px 5px;
            vertical-align: top;
        }

        .info-label {
            width: 150px;
            font-weight: bold;
            color: #000000;
        }

        .info-value {}

        /* Main Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #ccc;
            padding: 6px 8px;
        }

        .data-table th {
            background: #f0f4f8;
            color: #005b96;
            font-weight: bold;
        }

        .data-table tbody tr:nth-child(even) {
            background: #fbfcfd;
        }

        .description-box {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 15px;
            background: #fafafa;
            word-wrap: break-word;
            font-size: 11px;
            line-height: 1.4;
        }

        /* Signature */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .signature-block {
            text-align: center;
            width: 30%;
        }

        .signature-block .line {
            border-top: 1px solid #333;
            margin-top: 40px;
        }

        /* Footer */
        .footer {
            text-align: right;
            font-size: 10px;
            /* color: #999; */
            margin-top: 20px;
        }

        .details {
            margin-top: 10px;
            font-size: 13px;
            border: 2px dashed black;
            padding: 10px;
            display: inline-block;
        }

        .print-info {
            margin-top: 10px;
            font-size: 13px;
            border: 2px dashed black;
            padding: 10px;
            display: inline-block;
            position: absolute;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            /* optional styling */
            padding: 10px 0;
            background: transparent;
        }

        .title-signature {
            display: table;
            width: 100%;
            text-align: center;
        }

        .title-item {
            display: table-cell;
            padding: 0 10px;
            vertical-align: bottom;
        }

        .sub_title {
            font-weight: 900;
            font-size: 14px;
            display: block;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="logo">
            <img src="{{ $userutl }}" width="80" height="80">
        </div>
        <div class="title">
            <div class="title-bar">
                <strong>PURCHASE MANAGEMENT SYSTEM</strong>
                <span class="subtitle">{{ $rfr->company_name }}</span><br>
                <span class="sub-subtitle">Request For Advance Reimbursement</span>
            </div>
        </div>
        <div class="border"></div>

        {{-- Info Grid --}}
        <div class="print-info" style="position:fixed;margin-left:420px">
            <strong>Prepared On:</strong> {{ now()->format('d-M-Y H:i:s') }}<br>
            <strong>Prepared By:</strong> {{ $rfr->print_emp_name }}
        </div>
        <div class="details" style="">
            <strong>Posted On:</strong> {{ \Carbon\Carbon::parse($rfr->created_at)->format('d-M-Y H:i:s') }}<br>
            <strong>Posted By:</strong> {{ $rfr->created_emp_name }}<br>
        </div>
        <br>
        <br>
        <div class="info-grid">

            <div class="info-row">
                <div class="info-label">RFR No:</div>
                <div class="info-value">{{ $rfr->rfr_no }}</div>
                <div class="info-label">Company Code:</div>
                <div class="info-value">{{ $rfr->company_name }} ({{ $rfr->company_code }})</div>
            </div>

            <div class="info-row">
                <div class="info-label">Employee ID:</div>
                <div class="info-value">{{ $rfr->emp_id }}</div>
                <div class="info-label">Employee Name:</div>
                <div class="info-value">{{ $rfr->emp_name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Bank Name:</div>
                <div class="info-value">{{ $rfr->bank_name }}</div>
                <div class="info-label">Bank A/C No:</div>
                <div class="info-value">{{ $rfr->bank_account_no }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">IBAN No:</div>
                <div class="info-value">{{ $rfr->iban_no }}</div>
                <div class="info-label">Expense Acc:</div>
                <div class="info-value">{{ $rfr->gl_acc }} ({{ $rfr->gl_acc_id }})</div>
            </div>
            <div class="info-row">
                <div class="info-label">Amount (PKR):</div>
                <div class="info-value">{{ number_format($rfr->amount, 2) }}</div>
            </div>
        </div>

        @if (!empty($rfr->description))
            @php
                $words = preg_split('/\s+/', trim($rfr->description));
                $chunks = [];

                for ($i = 0; $i < count($words); $i += 100) {
                    $chunks[] = implode(' ', array_slice($words, $i, 100));
                }
            @endphp

            <div class="description-box">
                <strong>Description:</strong><br>
                @foreach ($chunks as $chunk)
                    {!! e($chunk) . '<br>' !!}
                @endforeach
            </div>
        @endif

            @php $docs = json_decode($rfr->all_documents, true) ?? []; @endphp
            @if(count($docs))
            <table class="data-table">
            <thead>
                <tr><th style="width:40px">#</th><th>Document Name</th></tr>
            </thead>
            <tbody>
            @foreach($docs as $i => $file)
                @php
                    $parts = explode('_', $file, 3); 
                    $fileName = $parts[2] ?? $file; 
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $fileName }}</td>
                </tr>
            @endforeach
            </tbody>
            </table>
            @endif

        <div class="footer">
            <div class="title-signature">
                <div class="title-item">
                    <span class="sub_title">{{ $rfr->created_emp_name }}<br>({{ $rfr->created_emp_designation }})&nbsp;</span><br>
                    <span class="sub_title">_______________</span><br>
                    <span class="sub_title">Prepared By</span>
                </div>
                 @foreach ($signing as $sign)
                    @if (isset($sign->status))
                    <div class="title-item">
                        @if( isset($sign->status) && $sign->status == 'approved' )
                        <span class="sub_title"> {{$sign->emp_name}}<br>({{ $sign->designation }})<br>({{$sign->updated_at}})</span>
                            @else
                            <br>
                            @endif
                        <br>
                            <span class="sub_title">______________</span>
                        <br>
                        <span class="sub_title">{{$sign->sign_name}} </span>
                        @endif
            </div>  
            @endforeach

            </div>
        </div>
    </div>
</body>
</html>

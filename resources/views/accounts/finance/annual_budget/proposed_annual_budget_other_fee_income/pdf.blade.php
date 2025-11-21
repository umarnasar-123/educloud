<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget For Other Fee Income</title>
    <style>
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

        .border {
            border: 1px solid #000;
        }

        .badge-danger {
            padding: 3px;
            color: #fff;
            background-color: #e46a76;
        }

        .badge-success {
            padding: 3px;
            color: #fff;
            background-color: #00c292;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
            $headers = @get_headers($userutl);
            if (!$headers || strpos($headers[0], '404') !== false) {
                $userutl = 'http://localhost/public/assets/images/logo-top.png';
            }
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            {{-- <strong>PURCHASE MANAGEMENT SYSTEM</strong> --}}
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget For Other Fee Income</span>
        </div>

        <div class="border">

        </div>
    </div>

    <div class="title1">
        <div>
            <span></span>
            <span style="float:right;position:fixed"><strong>Page: </strong> {{ 1 }}</span>
            <br>
        </div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>
            @php
                $dateTime = new DateTime($pabofi->date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>PABOFI No:</strong> {{ $pabofi->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company:</strong> {{ $pabofi->company_name }} - {{ $pabofi->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Budget Year: </strong>{{ $pabofi->budget_year }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Type:</strong> {{ $pabofi->budget_acc_type }} - {{ $pabofi->budget_type }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Budget Group Account:</strong> {{ $pabofi->budget_group_acc }} -
                {{ $pabofi->budget_group_acc_code }}</span>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $pabofi->institute_name }} - {{ $pabofi->institute_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $pabofi->emp_name }} -
                {{ $pabofi->emp_id }}</span>
            <br>
        </div>
    </div>

    @if (!empty($pabofi->description))
        <div class="title1">
            <div>
                <span><strong>Descriptions:</strong> {{ $pabofi->description }}</span>
            </div>
        </div>
    @endif

    <table class="table-container">

        <thead>
            <tr>
                <th>S No.</th>
                <th>PABOFI ID</th>
                <th>Other Fee Items</th>
                <th>No. Of Students</th>
                <th>Per Students Rates</th>
                <th>Budget Income</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @php
                $budget_income = 0;
                $no_of_std = 0;

                $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
                    ->select('sub_gl_acc', 'sub_gl_acc_code')
                    ->whereIn('gl_acc', function ($query) {
                        $query->select('gl_acc_code')->from('acc_gl_accounts')->where('group_acc_is_bs', 401003);
                    })
                    ->get();
            @endphp

            @foreach ($pabofi->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->pabofi_id }}</td>
                    <td>{{ $item->other_fee_items }}</td>
                    <td>{{ $item->no_of_std }}</td>
                    <td>{{ $item->per_std_rates }}</td>
                    <td>{{ $item->budget_income }}</td>
                    <td class="status">
                        @if ($item->status == 'Active')
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-success">{{ $item->status }}</span>
                        @else
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-danger">{{ $item->status }}</span>
                        @endif
                    </td>

                </tr>

                @php
                    $budget_income += $item->budget_income;
                    $no_of_std += $item->no_of_std;
                @endphp
            @endforeach
        </tbody>



        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>{{ number_format($no_of_std) }}</th>
                <th></th>
                <th>{{ number_format($budget_income) }}</th>
                <th></th>
            </tr>
        </tfoot>

    </table>

    {{-- @if (!empty($pabst->remarks))
        <div class="remarks">
            <strong>
                Remarks in terms of Not Satisfied but can be used / Not Satisfied should be returned:
            </strong>

            <div class="remarks-p">
                {{ $pabst->remarks }}
            </div>
        </div>
    @endif --}}



    <div class="signature-container">
        <div class="title2">

            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:40px">Prepaid By</span>
            <span style="margin-left:127px">Verified By</span>
            <span style="margin-left:120px">Approved By HOD</span>
        </div>
    </div>

</body>

</html>

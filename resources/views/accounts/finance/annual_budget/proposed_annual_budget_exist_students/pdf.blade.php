<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget Of Existing Students & New Admission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
            margin-top: -35px !important;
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
            margin-top: -2px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 11px;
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
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 3px;
            font-size: 10px;
        }

        .table-container_2 {
            overflow: hidden;
            text-align: center;
            width: 50%;
            font-size: 10px;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container_2 th {

            padding: 3px;
            font-size: 10px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 10px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 10px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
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
            margin: 2px;
            padding: 3px;
            color: #fff;
            background-color: #e46a76;
        }

        .badge-success {
            margin: 2px;
            padding: 3px;
            color: #fff;
            background-color: #00c292;
            border-radius: 4px;
        }

        thead tr {
            background: #333F4F;
            color: #fff;
            font-weight: bold;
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
            $get_date = DB::table('annual_budget_of_ext_std')->where('id', $pabs[0]->id)->first();
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>BUDGET MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget Of Existing Students & New Admission</span>
            <span style="font-size: 12px;font-weight: 600">For The Year ({{ $get_date->budget_year }})</span>
        </div>

        <div class="border"></div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>

            <span>
                <strong>PABENS No: </strong> {{ $pabs[0]->id }}
            </span>
            <span style="float:right;position:fixed"><strong>Date:
                </strong>{{ date('d-F-Y', strtotime($get_date->date)) }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company: </strong>{{ $pabs[0]->company_code }} - {{ $pabs[0]->company_name }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time:
                </strong>{{ date('y-m-d h:i:s') }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute:</strong> {{ $pabs[0]->institute_name }}</span>
            <span style="float:right;position:fixed"><strong>Budget Group Account:
                </strong>{{ $pabs[0]->budget_group_acc_code }} ({{ $pabs[0]->budget_group_acc }})</span>

            <br>
        </div>
    </div>

    {{-- <div class="title1">
        <div>
            <span><strong>Budget Group Account: </strong>{{ $pabs[0]->budget_group_acc }}</span>
            <span style="float:right;position:fixed"><strong>Budget Type: </strong>{{ $pabs[0]->budget_type }}</span>
            <br>
        </div>
    </div> --}}

    <div class="title1">
        <div>
            <span><strong>&nbsp;&nbsp; </strong> &nbsp;&nbsp;</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ auth()->user()->emp_name }} -
                {{ auth()->user()->emp_id }}</span>
        </div>
    </div>





    <table class="table-container">

        <thead>
            <tr>
                <th>S.No.</th>
                <th>Degree Program</th>
                <th>No. of Year / Semester</th>
                <th>Degree Duration Year</th>
                <th>Semesters</th>
                <th>Fee Fall</th>
                <th>Fee Spring</th>
                <th>Exisitng Students & New Addmission Fall</th>
                <th>Exisitng Students & New Addmission Spring</th>
                <th>Total Fee Fall</th>
                <th>Total Fee Spring</th>
                <th>Total Fee ( Fall + Spring )</th>
                <th>Status</th>
                {{-- <th>View</th> --}}
            </tr>
        </thead>

        <tbody>
            @php
                $total_1 = 0;
                $total_2 = 0;
                $total_3 = 0;
                $total_4 = 0;
                $total_5 = 0;
            @endphp
            @foreach ($paboi_list as $item)
                @php
                    $total_1 += $item->exist_std_fall;
                    $total_2 += $item->exist_std_spring;
                    $total_3 += $item->total_fee_fall;
                    $total_4 += $item->total_fee_spring;
                    $total_5 += $item->total;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    {{-- <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td> --}}
                    <td>{{ $item->program }}</td>
                    <td>{{ $item->semester }}</td>
                    <td>{{ $item->degree_duration_year }}</td>
                    <td>{{ $item->class_offer_type }}</td>
                    <td>{{ $item->fee_fall }}</td>
                    <td>{{ $item->fee_spring }}</td>
                    <td>{{ $item->exist_std_fall }}</td>
                    <td>{{ $item->exist_std_spring }}</td>
                    <td>{{ $item->total_fee_fall }}</td>
                    <td>{{ $item->total_fee_spring }}</td>
                    <td>{{ $item->total }}</td>
                    <td class="status">
                        @if ($item->status == 'Active')
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-success">{{ $item->status }}</span>
                        @else
                            <span style="font-size: 11px; font-weight: 600;"
                                class="badge badge-danger">{{ $item->status }}</span>
                        @endif
                    </td>
                    {{-- <td><a href="{{ route('proposedannualbudgetsalaries-inner', ['id' => $item->id]) }}"
                        style="font-size: 10px" class="btn btn-primary" target="_blank">Detail</a>
                </td> --}}
                </tr>
            @endforeach

            <tr class="clr">
                <td style="font-weight: bold;">Total</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: bold;">{{ $total_1 }}</td>
                <td style="font-weight: bold;">{{ $total_2 }}</td>
                <td style="font-weight: bold;">{{ number_format($total_3) }}</td>
                <td style="font-weight: bold;">{{ number_format($total_4) }}</td>
                <td style="font-weight: bold;">{{ number_format($total_5) }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>



    <div class="signature-container">

        <div class="title2">
            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>

        <div class="title2">
            <span style="margin-left:20px;font-size: 13px;">Prepared By</span>
            <span style="margin-left:127px;font-size: 13px;">Verified By</span>
            <span style="margin-left:120px;font-size: 13px;">Approved By HOD</span>
        </div>

    </div>

</body>

</html>

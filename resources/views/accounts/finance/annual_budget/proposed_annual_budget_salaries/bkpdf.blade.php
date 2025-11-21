<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proposed Annual Budget Salaries Of Employees</title>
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



        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            margin: 20px;
        }

        .title {
            display: table;
            width: 100%;
        }

        .title-item {
            display: table-cell;
            padding: 10px;
        }

        .subtitle {
            font-size: 11px;
            padding: 0px;
            margin: 0px;
            font-weight: 300;
        }

        .grid-container {
            display: table;
            width: 100%;
        }

        .grid-item {
            display: table-cell;
            border: 1px solid #000;
            padding: 10px;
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

        .teaching {
            background-color: #333F4F;
            width: 100%;
            color: #fff;
            padding: 12px 5px 16px 5px;
            margin-top: 15px;
            margin-bottom: 0px;
        }

        /* .teaching-box {
            padding: 1px;
            border: 2px solid #fff;
            margin-right: 5px;
        }

        .teaching-box th {
            padding-top: 5px;
        } */
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = url('/public/assets/images/favicon.png');
        @endphp

        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>TAX MANAGEMENT SYSTEM</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            <span class="sub-subtitle">Proposed Annual Budget Salaries Of Employees</span>
        </div>

        <div class="border"></div>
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
                $dateTime = new DateTime($pabs->date);
                // Format date as desired (day-month-year)
                $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            <span>
                <strong>PABS No: </strong> {{ $pabs->pabs_no }}
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>{{ $formattedDate }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Company: </strong>{{ $pabs->company_name }} - {{ $pabs->company_code }}</span>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span><strong>Institute: </strong>{{ $pabs->institute_name }} - {{ $pabs->institute_code }}</span>
            <span style="float:right;position:fixed"><strong>By: </strong>{{ $pabs->emp_name }} -
                {{ $pabs->emp_id }}</span>
            <br>
        </div>
    </div>

    @if (!empty($pabs->department_code))
        <div class="title1">
            <div>
                <span><strong>Department: </strong>{{ $pabs->department }} - {{ $pabs->department_code }}</span>
                <br>
            </div>
        </div>
    @endif

    <table class="teaching">
        <thead class="teaching-box">
            <th>Teaching Staff</th>
        </thead>
    </table>

    <table class="table-container">
        <thead>
            <tr>
                <th>S.No.</th>
                {{-- <th>PABS ID</th> --}}
                <th>Employee</th>
                <th>Grade</th>
                <th>Designation</th>
                <th>Gross Salary</th>
                <th>Increment Rate</th>
                <th>Total Increment</th>
                <th>After Increment</th>
                <th>Annual Gross Salary</th>
                <th>Remarks</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($pabs->items as $index => $item)
                @php
                    $desginfo = DB::table('emp_designation')->where('designation_id', $item->designation_id)->first();
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    {{-- <td>{{ $item->pabs_id }}</td> --}}
                    <td>{{ $item->emp_name }} - {{ $item->emp_id }}</td>
                    <td>{{ $item->grade }}</td>
                    <td>{{ $item->designation_id }} -
                        {{ isset($desginfo->designation) ? $desginfo->designation : '' }}</td>
                    <td>{{ $item->gross_salary }}</td>
                    <td>{{ $item->increment_rate }}</td>
                    <td>{{ $item->total_increment }}</td>
                    <td>{{ $item->after_increment }}</td>
                    <td>{{ $item->annual_gross_salary }}</td>
                    <td>{{ $item->remarks }}</td>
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
            @endforeach
        </tbody>
    </table>

    <div class="signature-container">
        <div class="title2">

            <span>_________________ </span>
            <span style="margin-left:57px">_________________ </span>
            <span style="margin-left:57px">_________________</span>
        </div>
        <div class="title2">

            <span style="margin-left:40px">Prepared by</span>
            <span style="margin-left:127px">Verified by</span>
            <span style="margin-left:120px">Approved by HOD</span>
        </div>
    </div>

</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hostel Reports</title>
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
            display: table;
            width: 100%;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px
        }

        .headtitle {
            font-size: 18px;
            font-weight: 700;
        }

        .subtitle {
            font-size: 14px;
            padding: 0px;
            margin: 0px;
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
        }

        .table-container th {
            border: 2px solid black;
            background-color: #3e9d713b;
            padding: 1px;
            font-size: 8.2px;
            font-weight: 700;
            text-align: center
        }

        ,
        .table-container td {
            border: 1px solid black;
            padding: 1px;
            font-size: 8.2px;
            text-align: center;
            white-space: nowrap;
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

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            font-size: 12px;
            margin-top: 5px;
        }

        .title-item {
            display: table-cell;
            padding: 10px;
        }
    </style>
</head>

<body>
    <div class="logo">
        @php
            $userutl = url('http://ums.hamdard.edu.pk/public/assets/images/favicon.png');
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    <div class="title">
        <div class="title-item" style="width: 8%">
        </div>

        <div class="title-item" style="width: 30%">
            @php
                $faculties = DB::table('faculties')->where('faculty_id', $faculty_id)->first();
                $projects = DB::table('projects')->where('project_id', $hostel_project_id)->first();
            @endphp

            <div>
                <strong class="headtitle">HAMDARD UNIVERSITY</strong>
                <p class="subtitle">{{ $projects->project ?? '' }}</p>
                <p class="subtitle">{{ $faculties->faculty ?? '' }}</p>
            </div>
        </div>

        {{-- <div class="title-item" style="width: 40% ; text-align:center">
            <div>
                <strong class="headtitle">12312312</strong>
                <br>
                <span class="subtitle">By</span>
                <br>
                <span class="headtitle">{{ auth()->user()->emp_name }}</span>
            </div>
        </div> --}}

        <div class="title-item" style="width: 25%;text-align:right">
            <div>
                <span class="subtitle">@php
                    echo $currentDateTime = date('D d M Y (h:i A)');
                @endphp</span>
                <br>
                <span class="subtitle">From The Desk Of: {{ auth()->user()->emp_name }}</span>
                <br>
                <span class="subtitle">Report Date: </span>
            </div>
        </div>

    </div>
    <br>

    @php
        $count = 1;
    @endphp

    <span style="margin-top:10px;margin-bottom:30px; text-align:center !important" class="headtitle">
        @if ($hostel_id == 1)
            Boys Hostel
        @else
            Girls Hostel
        @endif
    </span>

    {{-- <span style="margin-top:10px; ttext-align:center !important" class="headtitle">
        Student Attendance Percentage ( 1122 )
    </span> --}}

    <table class="table-container">
        <thead>
            <tr>
                <th style="font-size:14px !important;font-weight:600; padding :2px">S.No</th>
                <th style="width:100px;font-size:14px !important; padding :2px;text-align: left;">Student ID</th>
                <th style="width:200px;font-size:14px !important; padding :2px;text-align: left;">Student Name</th>
                {{-- <th style="font-size:12px !important; padding :2px">Father Name</th>
                <th style="font-size:12px !important; padding :2px">GR No.</th>
                <th style="font-size:12px !important; padding :2px">Class Code ID</th> --}}
                <th style="font-size:14px !important; padding :2px">Faculty</th>
                {{-- <th style="font-size:12px !important; padding :2px">Student Cell No.</th>
                <th style="font-size:12px !important; padding :2px">Father Cell No.</th> --}}
                <th style="font-size:14px !important; padding :2px">Hostel Name</th>
                {{-- <th style="font-size:12px !important; padding :2px">Hostel Block No.</th>
                <th style="font-size:12px !important; padding :2px">Hostel Room No.</th> --}}
                <th style="font-size:14px !important; padding :2px">Outstanding Balance</th>
                {{-- <th style="font-size:14px !important; padding :2px">Fee Received in Advance</th> --}}

            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
            @endphp

            @foreach ($students as $key => $student)
                @php
                    $total += $student->balance;
                @endphp
                <tr>
                    <td style="font-weight:600;font-size:14px !important;">{{ ++$key }}</td>
                    <td style="font-weight:600;font-size:14px !important;text-align: left;">{{ $student->student_id }}
                    </td>
                    <td style="font-weight:600;text-align: left;font-size:14px !important;">{{ $student->student_name }}
                    </td>
                    {{-- <td>{{ $student->father_name }}</td> --}}
                    {{-- <td>{{ $student->gr_no }}</td> --}}
                    {{-- <td>{{ $student->class_code_id }}</td> --}}
                    <td style="font-weight:600;font-size:14px !important;">{{ $student->student_faculty }}</td>
                    {{-- <td>{{ $student->student_cell_no }}</td>
                    <td>{{ $student->father_cell_no }}</td> --}}
                    <td style="font-weight:600;font-size:14px !important;">{{ $student->hostel }}</td>
                    {{-- <td>{{ $student->hostel_block_no }}</td> --}}
                    {{-- <td>{{ $student->hostel_room_no }}</td> --}}
                    <td style="font-weight:600;width:150px;font-size:14px !important;text-align: right;">
                        {{ $student->balance > 0 ? number_format($student->balance) : '' }}</td>
                    {{-- <td>{{ $student->balance < 0 ? number_format(abs($student->balance)) : '' }}</td> --}}
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td style="font-weight:600;font-size:14px !important;text-align: left;" colspan="5">Total</td>
                <td style="font-weight:600;font-size:14px !important;text-align: right;" class="text-center">
                    {{ number_format($total) }}
                </td>
            </tr>
        </tfoot>

    </table>

</body>

</html>

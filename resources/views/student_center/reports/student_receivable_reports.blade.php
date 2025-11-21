<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Receivable Reports</title>
    <style>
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
                $projects = DB::table('projects')->where('project_id', $project_id)->first();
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
                <span class="subtitle">To Date: {{ $to_date }}</span>
                <br>
                <span class="subtitle">From Date: {{ $from_date }}</span>
            </div>
        </div>
    </div>
    <br>

    @php
        $count = 1;
    @endphp

    {{-- <span style="margin-top:10px;margin-bottom:30px; text-align:center !important" class="headtitle">
        @if ($hostel_id == 1)
            Boys Hostel
        @else
            Girls Hostel
        @endif
    </span> --}}

    {{-- <span style="margin-top:10px; ttext-align:center !important" class="headtitle">
        Student Attendance Percentage ( 1122 )
    </span> --}}

    <table class="table-container">

        <tbody>
            @php
                $totalBalance = 0; // Initialize total balance
            @endphp

            @foreach ($class_code_list as $item)
                @php
                    $student_list = DB::table('students_enrollment_report')
                        ->select('student_id', 'student_name', 'father_name')
                        ->where('class_code_id', $item->student_id)
                        ->where('status', 'Active')
                        ->get();

                    $totalBalance_2 = 0;
                @endphp

                <tr>
                    <td style="color:#fff;background-color:#03a9f3;font-weight:600;font-size:17px !important;padding:5px;"
                        colspan="5">
                        {{ $item->class_code }}
                    </td>
                </tr>

                <tr style="background-color: #00c292">
                    <td style="font-size:15px !important;font-weight:600; padding :2px;width:80px;">S.No</td>
                    <td style="width:80px;font-size:15px !important;font-weight:600; padding :2px;text-align: left;">
                        Student ID</td>
                    <td style="width:200px;font-size:15px !important;font-weight:600; padding :2px;text-align: left;">
                        Student Name</td>
                    <td style="width:200px;font-size:15px !important;font-weight:600; padding :2px;text-align: left;">
                        Father Name</td>
                    <td style="font-size:15px !important; padding :2px;font-weight:600;">Outstanding Balance</td>
                </tr>

                @foreach ($student_list as $key => $student)
                    @php
                        // $total += $student->balance;
                        $feeLedgerList = DB::table('student_ledger')
                            ->select('student_id', DB::raw('SUM(NVL(dr, 0) - NVL(cr, 0)) AS balance'))
                            ->where('student_id', $student->student_id)
                            // ->where('transaction_date','<=',$to_date)
                            ->whereNull('offer_Type')
                            ->groupBy('student_id')
                            ->first();

                        $studentsInstallmentVList = DB::table('students_installment_v')
                            ->select('student_id', DB::raw('SUM(NVL(dr, 0) - NVL(cr, 0)) AS balance'))
                            ->where('student_id', $student->student_id)
                            // ->where('transaction_date','<=',$to_date)
                            ->groupBy('student_id')
                            ->first();

                        $courseDataList = DB::table('student_course_registeration')
                            ->select('student_id', DB::raw('SUM(amount) AS balance'))
                            ->where('student_id', $student->student_id)
                            // ->where('trans_date','<=',$to_date)
                            ->groupBy('student_id')
                            ->first();

                        // Calculate total balance for this student
                        $studentBalance =
                            ($feeLedgerList->balance ?? 0) +
                            ($studentsInstallmentVList->balance ?? 0) +
                            ($courseDataList->balance ?? 0);

                        // Add to total balance
                        $totalBalance += $studentBalance;

                        $totalBalance_2 += $studentBalance;
                    @endphp
                    <tr>
                        <td style="font-weight:400;font-size:14px !important;">{{ ++$key }}</td>
                        <td style="font-weight:400;font-size:14px !important;text-align: left;">
                            {{ $student->student_id }}
                        </td>
                        <td style="font-weight:400;text-align: left;font-size:14px !important;">
                            {{ $student->student_name }}
                        </td>
                        <td style="font-weight:400;text-align: left;font-size:14px !important;">
                            {{ $student->father_name }}
                        </td>
                        <td style="font-weight:400;width:150px;font-size:14px !important;text-align: right;">
                            {{ $studentBalance > 0 ? number_format($studentBalance) : '' }}
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td style="font-weight:600;font-size:16px !important;background-color:#0edab880;">Sub Total</td>
                    <td style="font-weight:400;font-size:14px !important;text-align: left;background-color:#0edab880;">
                    </td>
                    <td style="font-weight:400;text-align: left;font-size:14px !important;background-color:#0edab880;">
                    </td>
                    <td style="font-weight:400;font-size:14px !important;background-color:#0edab880;"></td>
                    <td
                        style="font-weight:600;width:150px;font-size:16px !important;text-align: right;background-color:#0edab880;">
                        {{ $totalBalance_2 > 0 ? number_format($totalBalance_2) : '' }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr style="background-color:#c7213ead;">
                <td style="font-weight:600;font-size:17px !important;text-align: center;padding:5px;color:#fff;">Grand
                    Total
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight:600;font-size:17px !important;text-align: right;color:#fff;pading:5px;"
                    class="text-center">
                    {{ number_format($totalBalance) }}
                </td>
            </tr>
        </tfoot>

    </table>
</body>

</html>

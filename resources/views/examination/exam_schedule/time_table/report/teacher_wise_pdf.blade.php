<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Print Exam Time Table Teacher Wise</title>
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

        thead {
            background: #000;
            color: #fff;
        }
    </style>
</head>

<body>
    @php
        $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
        $headers = @get_headers($userutl);
        if (!$headers || strpos($headers[0], '404') !== false) {
            $userutl = 'http://localhost/public/assets/images/logo-top.png';
        }
    @endphp

    <div class="logo" style="text-align: center;margin-top:-20px;">
        {{-- <img src="{{ asset('/public/assets/images/logo-top.png') }}" height="100px" width="100px" /> --}}
        <img src="{{ $userutl }}" height="100px" width="100px" />
        <div>
            <span class="subtitle">HAMDARD UNIVERSITY</span><br>
            <span class="subtitle" style="display: block;">Main Campus</span>
        </div>
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>Offered Courses Exam Timetable Teacher Wise</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            {{-- <span class="sub-subtitle">Print Exam Time Table Teacher Wise</span> --}}
        </div>

        <div class="border"></div>
    </div>

    <div class="title1" style="margin-top:10px">
        <div>
            @php
                // $date_s = DB::table('annual_budget_other_income')->where('id', $paboi->id)->first();
                // $dateTime = new DateTime($date_s->date);
                // // Format date as desired (day-month-year)
                // $formattedDate = $dateTime->format('d-M-Y');
                $date = date('y-m-d h:i:s');
            @endphp
            {{-- <span>
                <strong>PABOI No: </strong>
            </span>
            <span style="float:right;position:fixed"><strong>Date: </strong>formattedDate</span> --}}
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>Print Date & Time: </strong>{{ $date }}</span>
            <br>
        </div>
    </div>

    <div class="title1">
        <div>
            <span style="float:right;position:fixed"><strong>From The Desk Of: </strong>{{ auth()->user()->emp_name }} -
                {{ auth()->user()->emp_id }}</span>
            <br>
        </div>
    </div>

    {{-- @if (!empty($paboi->department_id))
        <div class="title1">
            <div>
                <span><strong>Department: </strong>{{ $paboi->department_id }}</span>
                <br>
            </div>
        </div>
    @endif --}}

    @foreach ($report as $key => $items)
        @php
            $teacher_data = DB::table('COURSE_OFFERING_DETAIL as a')
                ->leftJoin('examtimetable as b', 'a.offer_no', '=', 'b.offer_no')
                ->leftJoin('semesters as s', 's.semester_id', '=', 'a.semester_id')
                ->leftJoin('course_offering as co', 'co.offer_id', '=', 'a.offer_id')
                ->leftJoin('courses as c', 'c.course_id', '=', 'a.course_id')
                ->leftJoin('employees as e', 'e.emp_id', '=', 'a.emp_id')
                ->select([
                    'b.exam_date',
                    DB::raw("TO_CHAR(b.exam_date, 'Day') as Exam_Day"),
                    'b.exam_time',
                    'b.session_no',
                    'a.offer_id',
                    'a.semester_id',
                    's.semester_name as Semester',
                    'co.program_id as Program_id',
                    'co.project_id as Project_id',
                    'a.course_id',
                    'c.course_code as Course_Code',
                    'c.credit_hrs as Credit_Hrs',
                    'c.course_title as Course_Title',
                    'a.emp_id',
                    'a.offer_no',
                    'a.section',
                    DB::raw('INITCAP(e.emp_name) as teacher'),
                ])
                ->where('b.exam_id', $exam_id)
                ->where('a.emp_id', $items->emp_id)
                ->whereIn('a.course_id', function ($query) {
                    $query
                        ->select('course_id')
                        ->from('courses')
                        ->where('thy_or_lab', 'Theory')
                        ->orWhereNull('thy_or_lab');
                })
                ->orderBy(DB::raw('INITCAP(e.emp_name)'), 'asc')
                ->get();
        @endphp

        <table class="table-container">
            @php
                $designation = DB::Table('emp_designation')
                    ->where('designation_id', $items->designation_id)
                    ->pluck('designation')
                    ->first();
                $total_current_students = 0;

            @endphp

            <thead>
                <tr>
                    <th colspan="3">{{ $items->teacher }}</th>
                    <th colspan="3">{{ $designation }}</th>
                </tr>
            </thead>

            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Exam Date</th>
                    <th>Exam Day</th>
                    <th>Exam Time</th>
                    <th>Course Name</th>
                    <th>Cr Hrs</th>
                    <th>Offer</th>
                    <th>Section</th>
                    <th>Semester</th>
                    <th>Current Students</th>
                    <th>Program Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($teacher_data as $key => $value)
                    @php
                        $program = DB::Table('programs')
                            ->where('program_id', $value->program_id)
                            ->pluck('program_short_name')
                            ->first();

                        $semester = DB::Table('semesters')
                            ->where('semester_id', $value->semester_id)
                            ->pluck('semester_name')
                            ->first();

                        $course = DB::Table('courses')
                            ->where('course_id', $value->course_id)
                            ->pluck('course_title')
                            ->first();

                        $semester_count = DB::Table('COURSE_OFFERING_DETAIL')
                            ->where('semester_id', $value->semester_id)
                            ->count();

                        $total_current_students += '0';

                    @endphp
                    <tr>
                        <td>{{ ++$key }}</td>
                        <td>{{ isset($value->exam_date) ? date('d-M-Y', strtotime($value->exam_date)) : 'N/A' }}</td>
                        <td>{{ $value->exam_day ?? 'N/A' }}</td>
                        <td>{{ $value->exam_time ?? 'N/A' }}</td>
                        <td>{{ $course ?? 'N/A' }}</td>
                        <td>{{ $value->credit_hrs ?? 'N/A' }}</td>
                        <td>{{ $value->offer_no ?? 'N/A' }}</td>
                        <td>{{ $value->section ?? 'N/A' }}</td>
                        <td>{{ $value->semester ?? 'N/A' }}</td>
                        <td>{{ $semester_count ?? 'N/A' }}</td>
                        <td>{{ $program ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                <tr class="ttl">
                    <td colspan="9"><b>Total Current Students:</b></td>
                    <td><b>{{ $total_current_students }}</b></td>
                    {{-- <td><b>{{ $session_total_count }}</b></td> --}}
                    <td></td>
                </tr>
            </tbody>
        </table>
    @endforeach

</body>

</html>

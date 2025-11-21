<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Print Exam Time Table Room Wise</title>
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
            background: #00000098;
            color: #fff;
        }

        .ttl {
            background: #000;
            color: #fff;
        }
    </style>
</head>

<body>
    @php
        $date = date('y-m-d h:i:s');

        $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
        $headers = @get_headers($userutl);
        if (!$headers || strpos($headers[0], '404') !== false) {
            $userutl = 'http://localhost/public/assets/images/logo-top.png';
        }
    @endphp

    <div class="logo" style="text-align: center;margin-top:-50px;">
        {{-- <img src="{{ asset('/public/assets/images/logo-top.png') }}" height="100px" width="100px" /> --}}
        <img src="{{ $userutl }}" height="100px" width="100px" />
        <div>
            <span class="subtitle">HAMDARD UNIVERSITY</span><br>
            <span class="subtitle" style="display: block;">Main Campus</span>
        </div>
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>Offered Courses Exam Timetable Date Wise</strong>
            <br>
            <span class="subtitle">HAMDARD UNIVERSITY</span>
            <br>
            {{-- <span class="sub-subtitle">Print Exam Time Table Room Wise</span> --}}
        </div>

        <div class="border"></div>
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

    @php
        $groupedReports = $report->groupBy('session_no'); // Group data by session_no
    @endphp

    @foreach ($groupedReports as $session_no => $sessionData)
        @php
            $total_current_students = 0;
            // $session_total_count = 0;
        @endphp

        <table class="table-container" border="1">
            {{-- <thead>
                <tr>
                    <th colspan="3">Session No: {{ $session_no }}</th>
                </tr>
                <tr>
                    <th>Exam Date</th>
                    <th>Exam Day</th>
                    <th>Exam Time</th>
                </tr>
                <tr>
                    <td>{{ date('d-M-y', strtotime($sessionData->first()->exam_date)) }}</td>
                    <td>{{ $sessionData->first()->exam_day }}</td>
                    <td>{{ $sessionData->first()->exam_time }}</td>
                </tr>
            </thead> --}}

            <thead>
                <tr>
                    <th colspan="3">Session No: {{ $session_no }}</th>
                </tr>
                <tr>
                    <th colspan="3">Exam Date:
                        {{ isset($sessionData) && $sessionData->isNotEmpty() && isset($sessionData->first()->exam_date)
                            ? date('d-M-y', strtotime($sessionData->first()->exam_date))
                            : '' }}
                    </th>
                    <th colspan="3">Exam Day: {{ $sessionData->first()->exam_day }}</th>
                    <th colspan="3">Exam Time: {{ $sessionData->first()->exam_time }}</th>
                </tr>
            </thead>

            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Course Name</th>
                    <th>Cr Hrs</th>
                    <th>Offer No</th>
                    <th>Room No.</th>
                    <th>Teacher Name</th>
                    <th>Semester Name</th>
                    <th>Current Stds</th>
                    <th>Program Name</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($sessionData as $index => $value)
                    @php
                        $program = DB::table('programs')
                            ->where('program_id', $value->program_id)
                            ->pluck('program_short_name')
                            ->first();

                        $semester = DB::table('semesters')
                            ->where('semester_id', $value->semester_id)
                            ->pluck('semester_name')
                            ->first();

                        $course = DB::table('courses')
                            ->where('course_id', $value->course_id)
                            ->pluck('course_title')
                            ->first();

                        $room_count = DB::table('student_course_registeration')
                            ->where('offer_no', $value->offer_no)
                            ->count();

                        $total_current_students += $room_count;

                        // $room_data = DB::table('student_course_registeration')
                        //     ->where('offer_no', $value->offer_no)
                        //     ->pluck('student_exam_room')
                        //     ->toArray();

                        // $room_string = implode('', $room_data);

                        // $letters = str_split(preg_replace('/[^A-Z]/', '', strtoupper($room_string)));

                        // $letter_count = array_count_values($letters);

                        // ksort($letter_count);

                        // $total_count = array_sum($letter_count);

                        // $session_total_count += $total_count;

                        // $result = implode(
                        //     ' ',
                        //     array_map(fn($k, $v) => "$k($v)", array_keys($letter_count), $letter_count),
                        // );

                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $course ?? 'N/A' }}</td>
                        <td>{{ $value->credit_hrs ?? 'N/A' }}</td>
                        <td>{{ $value->offer_no ?? 'N/A' }}</td>
                        {{-- <td>{{ $result ?? 'N/A' }}</td> --}}
                        <td>{{ $result ?? 'N/A' }}</td>
                        <td>{{ $value->teacher ?? 'N/A' }}</td>
                        <td>{{ $semester ?? 'N/A' }}</td>
                        <td>{{ $room_count ?? 'N/A' }}</td>
                        {{-- <td>{{ $total_count ?? 'N/A' }}</td> --}}
                        <td>{{ $program ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                <tr class="ttl">
                    <td colspan="7"><b>Total Current Students:</b></td>
                    <td><b>{{ $total_current_students }}</b></td>
                    {{-- <td><b>{{ $session_total_count }}</b></td> --}}
                    <td></td>
                </tr>
            </tbody>
        </table>
        <br> <!-- Add space between different session tables -->
    @endforeach


</body>

</html>

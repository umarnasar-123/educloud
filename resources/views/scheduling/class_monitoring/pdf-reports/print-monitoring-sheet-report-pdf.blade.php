<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rwservlet</title>
    <style>
        /* Add your styles here */
        @page {
            margin-top: 17px;
            margin-bottom: 150px;
        }

        footer {
            position: absolute;
            left: 0px;
            right: 0px;
            height: 100px;
            bottom: 0px;
            margin-bottom: -160px;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 0;
        }

        .title {
            display: table;
            width: 100%;
        }

        .title-div {
            display: table;
            width: 100%;
        }

        .title-item-div {
            display: table-cell;
            padding: 0px;
        }

        .title {
            display: table;
            width: 100%;
        }

        .title1 {
            font-size: 14px;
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
            font-size: 12px;
            font-weight: 700;
        }

        .subtitle {
            font-size: 9px;
            padding: 0px;
            margin: 0px;
            font-weight: 300;
        }

        .midtitle {
            font-size: 12px;
            padding: 0px;
            margin-top: 20px;
            text-align: center;
            font-weight: 300;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            border: 1px solid #ddd;
        }

        th,
        td {
            border: 1px solid #1c1b1b;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .title-item {
            display: table-cell;
            padding: 10px;
        }

        .university-info {
            flex-grow: 1;
            margin-left: 74px;
        }

        .university-info h3 {
            margin-top: -58px;
        }

        .university-info p {
            margin-top: -20px;
            font-size: 12px;
        }

        .note {
            padding: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .sign-box {
            height: 80px;
            position: relative;
        }

        table {
            padding: 2px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 2px;
        }
    </style>

</head>

<body>
    {{-- {{ dd(count($offer_no_and_timetable_info),"asdsad"); }} --}}
    <div class="logo">
        @php
            $userutl = url('http://ums.hamdard.edu.pk/public/assets/images/favicon.png');
        @endphp
        <img src="{{ $userutl }}" height="80px" width="80px" />
    </div>

    {{--<div class="title">
        <div class="title-item" style="width: 8%">
        </div>
        <div class="title-item" style="width: 27%">
            <div>
                <strong class="headtitle">HAMDARD UNIVERSITY</strong>

                <p class="subtitle">

                </p>

                <p class="subtitle">
                    Faculty
                </p>

            </div>


        </div>

        <div class="title-item" style="width: 20%;text-align:right">
            <div>
                <span class="subtitle">@php
                        echo $currentDateTime = date('D d M Y (h:i A)');
                    @endphp</span>
                <br>
                <span class="subtitle">From the Desk of {{ auth()->user()->emp_name }}</span>
            </div>
        </div>
    </div>--}}

{{--    <div class="midtitle">PHARM 713  Pharmaceutical Chemistry-Iva (Medicinal Chemistry) - Theory By Qurratul Ain Leghari</div>--}}

    {{--<div class="title">
        <div class="title-item" style="width: 50%">
            Topic Covered:
        </div>
        <div class="title-item" style="width: 50%">
            <table border="0">
                <tr>
                    <td>Offer No:</td>
                    <td><strong>70788</strong></td>
                    <td>Type:</td>
                    <td><strong>Regular</strong></td>
                </tr>
                <tr>
                    <td>Date:</td>
                    <td><strong>20-MAR-25</strong></td>
                    <td>Day:</td>
                    <td><strong>Thursday</strong></td>
                </tr>
                <tr>
                    <td>Prog:</td>
                    <td><strong>Pharm-D 5 Years</strong></td>
                    <td>Room:</td>
                    <td><strong></strong></td>
                </tr>
                <tr>
                    <td>Time:</td>
                    <td><strong>08:45 - 10:25</strong></td>
                    <td>Hours:</td>
                    <td><strong>2</strong></td>
                </tr>
            </table>
        </div>
    </div>--}}

    <footer>
        <p style="font-size: 10px"> <b> Note: Please mark 'P' for Present and A for Absent. Also don't forget to Sign
                this Sheet.</b> </p>
        <p style="font-size: 10px; text-align: right"><b>Teacher Sign: ____________________</b></p>
    </footer>
    @foreach ($offer_no_and_timetable_info as $key => $item)
        <div class="logo">

            @php
                $userutl = url('http://ums.hamdard.edu.pk/public/assets/images/favicon.png');
            @endphp
            <img src="{{ $userutl }}" height="80px" width="80px" />
        </div>
        <div class="title">
            <div class="title-item" style="width: 12%">
            </div>

            <div class="title-item" style="width: 27%">
                <div>
                    <strong class="headtitle">HAMDARD UNIVERSITY</strong>

                    <p class="subtitle">

                        {{ DB::table('projects')->where('project_id', $item->project_id)->pluck('project')->first() }}
                    </p>

                    <p class="subtitle">
                        {{ DB::table('faculties')->where('faculty_id', $item->faculty_id)->pluck('faculty')->first() }}

                    </p>

                    <p class="subtitle">
                        {{ DB::table('programs')->where('program_id', $item->program_id)->pluck('program_name')->first() }}
                    </p>
                </div>

            </div>

            <div class="title-item" style="width: 36% ; text-align:center">
                <div>
                    @php
                        // $course = DB::table('courses')
                        //     ->where('course_id', $programs->course_id)
                        //     ->first();
                    @endphp
                    <strong class="headtitle">
                        @php
                            $course = DB::table('courses')
                                ->where('course_id', $item->course_id)
                                ->select('course_code', 'course_title')
                                ->first();
                        @endphp
                        {{ $course->course_code . ' ' . $course->course_title }}
                    </strong>

                    <br>
                    <span class="subtitle">By</span>
                    <br>
                    <span class="headtitle">{{ $item->teacher }}</span>
                </div>
            </div>

            <div class="title-item" style="width: 22%;text-align:right">
                <div>
                    <span class="subtitle">@php
                        echo $currentDateTime = date('D d M Y (h:i A)');
                    @endphp
                    </span>
                    <br>
                    <span class="headtitle">Offer No: {{ $item->offer_no }}</span>
                    <br>
                    <span class="subtitle">From The Desk Of {{ auth()->user()->emp_name }}</span>
                </div>
            </div>

        </div>

        <div class="title-div">
            <div class="title-item-div" style="width: 25%">
                @php
                    $dayformate = \Carbon\Carbon::parse($day); // Convert string to Carbon instance
                @endphp
                <span style="font-size: 10px">Date: <b>{{ strtoupper($dayformate->format('d-M-y')) }}</b></span>
            </div>
            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px">Time: <b>{{ $item->time ?? '' }}</b></span>
            </div>
            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px">Type: <b>{{ $item->type ?? '' }}</b></span>
            </div>
            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px">Day: <b>{{ $item->day ?? '' }}</b></span>
            </div>
        </div>

        <div class="title-div">
            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px">Room: <b>{{ $item->room }}</b></span>
            </div>
            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px">Hours: <b>
                        @php
                            $time_range = $item->time ?? '00:00-00:00';

                            // Ensure that the time range is properly formatted
                            if (strpos($time_range, '-') !== false) {
                                // Split the time range into start and end times
                                $parts = explode('-', $time_range);

                                // Ensure exactly two parts are present
                                if (count($parts) == 2) {
                                    [$start_time, $end_time] = $parts;

                                    try {
                                        // Create DateTime objects for start and end times
                                        $start = new DateTime($start_time);
                                        $end = new DateTime($end_time);

                                        // Calculate the difference
                                        $interval = $start->diff($end);

                                        // Convert the interval to hours
                                        $total_hours = $interval->h + $interval->days * 24 + $interval->i / 60;

                                        // Output the total hours
                                        echo $total_hours;
                                    } catch (Exception $e) {
                                        // Handle any errors during DateTime creation or interval calculation
                                        echo 'Error: ' . $e->getMessage();
                                    }
                                } else {
                                    echo 'Invalid time range format.';
                                }
                            } else {
                                echo 'Invalid time range format.';
                            }
                        @endphp
                    </b>
                </span>
            </div>

            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px"><b></b></span>
            </div>

            <div class="title-item-div" style="width: 25%">
                <span style="font-size: 10px"><b></b></span>
            </div>

        </div>

        <div class="title-div">
            <div class="title-item-div" style="width: 50%;">
                <span style="font-size: 10px; text-decoration: underline; font-weight: 600;">Topic Covered:</span>

            </div>
        </div>
        {{-- students records --}}
        @php
            $studentIds = DB::table('student_course_registeration')
                ->where('offer_no', $item->offer_no)
                ->pluck('student_id')
                ->toArray();
            //    dd($studentIds);
            $getStds = DB::table('students_enrollment')
                ->whereIn('student_id', $studentIds)
                ->orderByRaw('LOWER(student_name) ASC')
                ->get();

            //    dd($getStds);

        @endphp
        <div style="padding-top: 5px">
            <div>
                <table>
                    <thead>
                        <tr>
                            <th>S#</th>
                            <th>Student ID</th>
                            <th>Gr. No.</th>
                            <th>Student Name</th>
                            <th>P/A</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($getStds as $key2 => $std)
                            <tr>
                                <td>{{ ++$key2 }}</td>
                                <td>{{ $std->student_id }}</td>
                                <td>{{ $std->reg_no ?? '' }}</td>
                                <td>{{ $std->student_name }}</td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
        @if (!$loop->last)
            <div style="page-break-before: always;"></div>
        @endif
    @endforeach

    <script type="text/php">
        if ( isset($pdf) ) {

            // $font = Font_Metrics::get_font("helvetica", "bold");
            // $pdf->page_text(72, 18, "{PAGE_NUM} of {PAGE_COUNT}", $font, 6, array(255,0,0));

            $x = 520;
            $y = 13;
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $font = $fontMetrics->get_font("helvetica");
            $size = 7;
            $color = array(0,0,0);
            $word_space = 0.0;  //  default
            $char_space = 0.0;  //  default
            $angle = 0.0;   //  default
            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
        }
    </script>

</body>

</html>

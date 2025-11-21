<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>OBE</title>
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
            font-size: 14px;

            font-weight: 700;
        }

        .subtitle {
            font-size: 11px;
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
            /* border-collapse: collapse; */
            width: 100%;
            /* margin-top: 25px; */
        }

        .table-container1 {
            /* border-collapse: collapse; */
            width: 100%;
            margin-top: 25px;
            font-size: 20px;
        }

        .table-container1 th {
            border: 1px solid black;
            background-color: #3e9d713b;
            padding: 1px;
            font-size: 12.2px;
            font-weight: 700;
            text-align: center
        }

        ,
        .table-container1 td {
            border: 0.4px solid black;
            padding: 1px;
            font-size: 10.2px;
            text-align: center;
            white-space: nowrap;
            /* Prevent text from wrapping */
        }

        .table-container th {
            border: 1px solid black;
            background-color: #3e9d713b;
            padding: 1px;
            font-size: 8.2px;
            font-weight: 700;
            text-align: center
        }

        ,
        .table-container td {
            border: 0.4px solid black;
            padding: 1px;
            font-size: 8.2px;
            text-align: center;
            white-space: nowrap;
            /* Prevent text from wrapping */
        }

        .table-container tfoot th {
            border: 2px solid black;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 100px;
            /* justify-content: space-between;
        align-items: flex-end; */
            margin-left: 20px;
            margin-right: 20px;

            /* width: 80%; */
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            font-size: 12px;
            margin-top: 5px;
        }

        .chart {

            /* width: 700px; */
            height: 250px;
            text-align: center;
            justify-content: center;
            align-items: center;
            align-self: center;
            border: 2px solid #293642;
            margin: 10px auto;
            position: relative;
        }

        .bar {
            width: 20px;
            /* border: 2px solid #293642; */
            color: white;
            background-color: #3e9d71;
            position: absolute;
            text-align: center;
            bottom: 0;
            transition: height 0.5s;
        }

        .label {
            position: absolute;
            bottom: -20px;
            text-align: center;

            left: 70%;
            transform: translateX(-70%);
        }

        .y-axis-label {
            position: absolute;
            letter-spacing: 2px;
            transform: rotate(-90deg);
            /* Rotate label for vertical display */
            left: -40px;
            /* Adjust distance from the left edge of the chart */
            top: 80%;
            transform-origin: top left;
            font-weight: bold;
        }

        .x-axis-title {
            text-align: center;
            letter-spacing: 2px;

            margin-top: 30px;
            /* Adjust top margin as needed */
            font-weight: bold;
            /* Optional: Make title bold */
        }

        #x1,
        #y1 {
            position: absolute;
            font-size: larger;
            font-weight: 700;
        }

        #x1 {
            letter-spacing: 2px;
            bottom: -50px;
            left: 200px;
        }

        #y1 {
            letter-spacing: 2px;

            left: -90px;
            bottom: 110px;
            transform: rotate(-90deg);
        }

        #h1,
        #h3 {
            text-align: center;
            color: green;
        }

        #chart2 {
            margin-top: 20px;
            text-align: center;
            border-bottom: 2px solid black;
            border-left: 2px solid black;
            margin-left: 280px;
            margin-top: 45x;
            height: 250px;
            width: 500px;
            position: relative;
        }

        .point {
            border-radius: 50%;
            position: absolute;
            height: 20px;
            width: 20px;
            z-index: 1;
        }

        .line {
            height: 3px;
            position: absolute;
            transform-origin: left bottom;

            background-color: black;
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

        .title-item {

            display: table-cell;
            /* border: 1px solid #000; */
            padding: 10px;
        }

        .footer {
            position: absolute;
            /* Fix the footer position */
            bottom: 0;
            /* Position at the bottom */
            left: 0;
            /* Align with left edge */
            margin: 20px;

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
        <div class="title-item" style="width: 27%">
            <div>
                <strong class="headtitle">HAMDARD UNIVERSITY</strong>

                <p class="subtitle">
                    {{ DB::table('projects')->where('project_id', $programs->project_id)->pluck('project')->first() }}
                </p>

                <p class="subtitle">
                    {{ DB::table('faculties')->where('faculty_id', $programs->faculty_id)->pluck('faculty')->first() }}
                </p>

                <p class="subtitle">
                    {{ DB::table('programs')->where('program_id', $programs->program_id)->pluck('program_name')->first() }}
                </p>
            </div>


        </div>
        <div class="title-item" style="width: 40% ; text-align:center">
            <div>
                @php
                    $course = DB::table('courses')
                        ->where('course_id', $programs->course_id)
                        ->first();
                @endphp
                <strong class="headtitle">{{ $course->course_code }} {{ $course->course_title }}</strong>

                <br>
                <span class="subtitle">By</span>
                <br>
                <span class="headtitle">{{ $programs->teacher }} </span>
            </div>

        </div>
        <div class="title-item" style="width: 20%;text-align:right">
            <div>
                <span class="subtitle">@php
                    echo $currentDateTime = date('D d M Y (h:i A)');
                @endphp</span>


                <br>
                <span class="headtitle">Offer no: {{ $programs->offer_no }} </span>
                <br>
                <span class="subtitle">From the Desk of {{ auth()->user()->emp_name }}</span>
            </div>
        </div>
    </div>
    <span class="headtitle">Semester Exam Sheet ( {{ $programs->offer_type }} )</span>

    {!! $pcv !!}

    <div id="chart2">


        <h3 style="text-decoration: underline;"> Line Graph: </h3>

        <p id="y1">No of student</p>

        <p id="x1">Grades</p>

        <?php

        $num = array_fill_keys($grades, 0);

        foreach ($grading as $index => $val) {
            $num[$index] = $val;
        }
        //dd($grades);
        $num = array_values($num);
        //            dd($num);
        $numStudents = $num;
        //dd($num);
        $minStudents = min($numStudents);
        $maxStudents = max($numStudents);
        $count_total = $maxStudents - $minStudents;
        if ($count_total == 0) {
            $count_total = 1;
        }
        // Calculate y-axis index
        $indexStep = ($maxStudents - $minStudents) / 4;

        // Calculate positions for points
        $points = [];
        foreach ($numStudents as $num) {
            //            dd($maxStudents);
            $points[] = 76 + (($num - $minStudents) / $count_total) * 80;
        }
        ?>

        <!-- Dynamic rendering of points and lines -->
        <?php for ($i = 0; $i < count($grades); $i++) :


             ?>
        <div>
            <div class="point"
                style="background-color: #3e9d71 ; bottom: <?= $points[$i] ?>px; left: <?= 36 + $i * 40 ?>px;"><b
                    style="position: absolute;top: -18px;left: 1px;"><?= $numStudents[$i] ?></b><span
                    style="margin-left: 5.5px;font-size:12px;color:white"><?= $grades[$i] ?></span></div>
            <?php if (isset($numStudents[$i+1]) ){
                     $angleRadians = atan2($points[$i+1] - $points[$i], (36 + ($i+1) * 40) - (36 + $i * 40));

                     // Convert radians to degrees
                     $angleDegrees = rad2deg($angleRadians);
                     if ($angleDegrees < 0) {
                         $angleDegrees += 360;
                     }
                     $width = sqrt(pow((36 + ($i+1) * 40) -  (36 + $i * 40), 2) + pow($points[$i+1] - $points[$i], 2));
                     ?>
            <div class="line"
                style=" width:  <?= $width ?>px; bottom: <?= 79 + (($numStudents[$i] - $minStudents) / $count_total) * 89 ?>px; left: <?= 40 + $i * 40 ?>px; transform: rotate(-<?= $angleDegrees ?>deg);">
            </div>
            <?php } ?>
        </div>
        <?php endfor; ?>

    </div>



    <div class="footer">
        <div class="title">

            <div class="title-item" style="width: 30%; text-align:center;">
                <span class="subtitle">_______________________________</span>
                <br>
                <span class="subtitle">Examiner</span>
            </div>
            <div class="title-item" style="width: 20%; text-align:center">
                <span class="subtitle">_______________________________</span>
                <br>
                <span class="subtitle">Chair person</span>
            </div>
            <div class="title-item" style="width: 20%; text-align:center">
                <span class="subtitle">_______________________________</span>
                <br>
                <span class="subtitle">Director/Principal</span>
            </div>
            <div class="title-item" style="width: 20%; text-align:center">
                <span class="subtitle">_______________________________</span>
                <br>
                <span class="subtitle">Dean</span>
            </div>
            <div class="title-item" style="width: 20%; text-align:center">
                <span class="subtitle">__________________________________</span>
                <br>
                <span class="subtitle">Controller of Examination</span>
            </div>

        </div>


    </div>

</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Student Attendence Sheet</title>
    <style>
 * {
        /* margin: 4px;
        padding: 4px; */
        box-sizing: border-box;
    }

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

        .tablehead span:first-child {
            background: lightblue;
            /* Debug color for first span */
        }

        .tablehead span:last-child {
            background: lightgreen;
            /* Debug color for second span */
        }

        .tablehead {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            border: 1px solid black;
            width: 100%;
            /* Ensure it spans the full width */
            /* padding: 10px; */
            /* Adds spacing inside the div */
            box-sizing: border-box;
            /* Ensures padding doesn’t affect width */
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 80px;
            width: 80px;
        }

        .subtitle {
            font-weight: 300;
            font-size: 14px;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            /* border: 1px solid black; */
        }

        th,
        td {
            border: 1px solid black;
            padding: 1px;
            text-align: center;
            font-size: 10px;
        }

        th {
            background-color: #f2f2f2;
        }

        .header {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .sub-header {
            text-align: right;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .student-name {
            display: block;
            font-size: 14px;
            font-weight: bold;
            align-items: center;
            /* margin-top: 15px; */
            flex: 1;
            align-content: center;
            text-justify: auto;
            justify-content: center;
            /* Makes each span take up equal space */
            text-align: left;
        }

        .student-name:last-child {
            text-align: right;
            align-items: center;
        }

        .head1 {
            color: #017E41;
            padding-bottom: 10px;
        }

        .border {
            border: 1px solid #000;
        }

        @page {
            margin: 20mm;
        }

        .page-number:after {
            content: counter(page);
        }

        .sub-subtitle {
            font-weight: 100;
            font-size: 13px;
            display: block;
        }
    </style>
</head>

<body>


    <div class="logo">
        @php
        $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
        $headers = @get_headers($userutl);
        if (!$headers || strpos($headers[0], '404') !== false) {
        $userutl = 'http://localhost/public/assets/images/favicon.png';
        }

        @endphp
        <img src="{{ $userutl }}" />
    </div>
    <div class="title">
        <div class="title-bar">
            <strong>HAMDARD UNIVERSITY</strong>
            <br>
            {{-- @if ($offer_type_input )
            <span class="sub-subtitle"> {{$offer_type_input}} </span>
            @endif --}}
            @if ($project_name )
            <span class="sub-subtitle"> {{ $project_name }} </span>
            @endif
            @if ($faculty_name )
            <span class="sub-subtitle"> {{ $faculty_name }} </span>
            @endif
            @if ($department_name)
            <span class="sub-subtitle"> {{ $department_name }} </span>
            @endif
            @if ($program_name)
            <span class="sub-subtitle"> {{ $program_name }} </span>
            @endif
            @if ($semester_name)
            <span class="sub-subtitle"> Semester {{ $semester_name }} </span>
            @endif
        </div>

        <div class="border"></div>

        <div class="title head1">
            <strong>Individual Student Attendance Statistics for {{$offer_type_input }}</strong>
        </div>

    </div>


    <div class="tablehead">


    </div>
   
    @foreach ($formattedData as $student)
    <!-- <h3>Student ID: {{ $student['student_id'] }}</h3>
    <h3>Student Name: {{ $student['student_name'] }}</h3> -->

    <table border="1">
        <thead>
            <tr>
                <th colspan="5" style="text-align: left;">{{ $student['student_name'] }}</th>
                <th colspan="2" style="text-align: right;">{{ $student['student_id'] }}</th>
            </tr>
        </thead>
        <thead>
            <tr>
                <th>Offer No</th>
                <th>Course Title</th>
                <th>Teacher Name</th>
                <th>Total Hrs</th>
                <th>Present Hrs</th>
                <th>Absent Hrs</th>
                <th>Att %age</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($student['courses'] as $course)
            <tr>
                <td>{{ $course['offer_no'] }}</td>
                <td>{{ $course['course_title'] }}</td>
                <td>{{ $course['emp_name'] }}</td>
                <td>{{ $course['total_hrs'] }}</td>
                <td>{{ $course['present_hrs'] }}</td>
                <td>{{ $course['absent_hrs'] }}</td>
                <td>{{ $course['per'] }}%</td>
                @endforeach
        </tbody>
    </table>
    <br>
    @endforeach


</body>

</html>
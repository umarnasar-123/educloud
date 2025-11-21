<!DOCTYPE html>
<html>

<head>
    <title>Exam Attendance Sheet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            font-weight: bold;
        }

        .exam-details {
            margin-top: 10px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
            font-size: 10px;
        }

        .signatures {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        .signature {
            text-align: center;
            width: 30%;
            border-top: 1px solid black;
            padding-top: 5px;
        }

        .stamp {
            transform: rotate(15deg);
            color: #D23;
            font-size: 20px;
            font-weight: bold;
            border: 2px solid #D23;
            display: inline-block;
            padding: 10px;
            margin-left: 180px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    {{ dd($exam_details) }}

    @foreach ($exam_details as $course_id => $details)
    <div class="header">
        <h2>HAMDARD UNIVERSITY</h2>
        <h4>Exam Attendance Sheet - Final Examinations</h4>
    </div>

    <div class="exam-details">
        <strong>Course:</strong> {{ $details[0]->course_title }} <br>
        <strong>Course ID:</strong> {{ $details[0]->course_id }} <br>
        <strong>Date:</strong> {{ date('d-M-Y', strtotime($details[0]->exam_date)) }} <br>
        <strong>Time:</strong> {{ $details[0]->exam_time }} <br>
        <strong>Room:</strong> {{ $details[0]->room_no }} <br>
        <strong>Program:</strong> {{ $details[0]->program }} <br>
        <strong>Semester:</strong> {{ $details[0]->semester }}
    </div>
    <table>
        <thead>
            <tr>
                <th>S No.</th>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Seat No</th>
                <th>Attendance</th>
                <th>Signature</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->student_id }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->seat_no }}</td>
                <td>
                    <span style="border: 1px solid black; padding: 2px 5px;"> Present </span>
                    <span style="border: 1px solid black; padding: 2px 5px;"> Absent </span>
                </td>
                <td></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signatures">
        <div class="signature">
            <strong>Chief Invigilator</strong>
        </div>
        <div class="signature">
            <strong>Supporting Staff</strong>
        </div>
        <div class="signature">
            <strong>Invigilator</strong>
        </div>
    </div>

    @if(isset($details[0]->final_status))
    <span class="stamp">{{ strtoupper($details[0]->final_status) }}</span>
    @endif

    <div style="page-break-after: always;"></div>
    @endforeach

</body>
</html>

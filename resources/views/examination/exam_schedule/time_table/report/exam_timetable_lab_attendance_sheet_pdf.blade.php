<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Attendance Sheet</title>
    <style>
        @page {
            margin-top: 50px;
            size: A4 portrait;
        }

        /* Page number on the top-right */
        .page-number {
            position: fixed;
            top: 0;
            right: 20px;
            font-size: 12px;
        }

        .page-number:after {
            content: "Page " counter(page) " of " counter(pages);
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

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }

        .logo div {
            margin-top: 5px;
        }

        .title1 div {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .badge-success {
            color: #fff;
            background-color: #00c292;
        }

        .badge {
            display: inline-block;
            padding: .50em .8em;
            font-size: 80%;
            text-align: center;
            border-radius: .25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }
    </style>
</head>

@php
    $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/logo-top.png';
    $headers = @get_headers($userutl);
    if (!$headers || strpos($headers[0], '404') !== false) {
        $userutl = 'http://localhost/public/assets/images/logo-top.png';
    }
@endphp

<body>
    <div class="logo" style="text-align: center;">
        <img src="{{ $userutl }}" height="100px" width="100px" />
        <div>
            <span class="subtitle">HAMDARD UNIVERSITY</span><br>
            <span class="subtitle" style="display: block;">Main Campus</span>
        </div>
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>Attendance Sheet</strong>
            <br>
            <span class="sub-subtitle">{{ $reports->first()->faculty }}</span>
            <br>
            <span class="sub-subtitle">Attendance Sheet - {{ $reports->first()->course_type }} -
                {{ $reports->first()->offer_type }}
            </span>
        </div>
        <div class="border"></div>
    </div>

    <div class="title1">
        <div>
            <span></span>
            <br>
        </div>
    </div>

    @php
        $date = date('y-m-d h:i:s');
        $room = DB::table('student_course_registeration')
            ->where('offer_no', $reports->first()->offer_no ?? null)
            ->first();
    @endphp

    <div class="title1">
        <div> <span style="float:right;position:absolute"><strong></strong></span> <br> </div>
    </div>

    <div style="margin-bottom: 8px; margin-top: 30px; font-size: 12px;">
        <strong>Instructor:</strong> {{ $reports->first()->emp_name }}
    </div>
    <div style="margin-bottom: 8px; font-size: 12px;">
        <strong>Course:</strong> {{ $reports->first()->course }}
    </div>
    <div style="margin-bottom: 8px; font-size: 12px;">
        <strong>Program:</strong> {{ $reports->first()->program_name ?? 'N/A' }}
    </div>
    <div style="margin-bottom: 8px; font-size: 12px;">
        <strong>Offer No:</strong> {{ $reports->first()->offer_no ?? 'N/A' }}
    </div>
    <div style="margin-bottom: 8px; font-size: 12px;">
        <strong>Room No:</strong> <span class="badge badge-success">{{ $room->student_exam_room ?? 'N/A' }}</span>
    </div>

    <div style="position: absolute;
            top: 210px;
            right: 0px;
            font-size: 12px;">
        <strong>Print Date & Time:</strong> {{ $date }}
    </div>

    <div style="position: absolute;
            top: 235px;
            right: 0px;
            font-size: 12px;">
        <strong>From The Desk Of:
        </strong>{{ auth()->user()->emp_name }} -
        {{ auth()->user()->emp_id }}</span>
    </div>

    <table class="table-container">
        <thead>
            <tr>
                <th>S.No.</th>
                <th>Student ID</th>
                <th align="left">Student Name</th>
                <th>Gr No.</th>
                <th>Attendance</th>
                <th>Picture</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reports as $key => $report)
                <tr>
                    <td>{{ ++$key }}</td>
                    <td>{{ $report->student_id ?? 'N/A' }}</td>
                    <td align="left">{{ $report->student_name ?? 'N/A' }}</td>
                    <td>{{ $report->grno ?? 'N/A' }}</td>
                    <td>{{ $report->per ?? 'N/A' }}</td>

                    @php
                        $studentPicture = DB::table('students_pictures')
                            ->where('student_id', $report->student_id)
                            ->value('pic');

                        if (!empty($studentPicture)) {
                            $image = 'data:image/jpeg;base64,' . base64_encode($studentPicture);
                        } else {
                            $imagePath = public_path('/assets/images/avatar.png');
                            $imageData = base64_encode(file_get_contents($imagePath));
                            $image = 'data:image/png;base64,' . $imageData;
                        }

                    @endphp
                    <td style="text-align: right">
                        <img src="{{ $image }}" width="60" height="60">
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- <table width="100%" style="margin-top: 20px; border-collapse: collapse;" cellspacing="20">
        <tr>
            <td width="47%" style="vertical-align: top; padding-right: 20px; font-size: 12px;">
                <h3 style="font-size: 14px;">Practical</h3>
                <p>Total Present: ___________</p>
                <p>Total Absent: ___________</p>
                <p>_________________________________</p>
                <p>LAB Instructor/Engineer’s Signature</p>
                <p>Name: _________________________________</p>
            </td>
            <td width="47%" style="vertical-align: top; padding-left: 20px; font-size: 12px;">
                <h3 style="font-size: 14px;">Viva</h3>
                <p>Total Present: ___________</p>
                <p>Total Absent: ___________</p>
                <p>_________________________________</p>
                <p>LAB Instructor/Engineer’s Signature</p>
                <p>Name: _________________________________</p>
            </td>
        </tr>
    </table> --}}

</body>

</html>

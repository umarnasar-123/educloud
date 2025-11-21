<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HR Appraisal for staff ( Non Teaching )</title>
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
            font-size: 12px;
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
            text-align: left;
            width: 100%;
            font-size: 10px;
            margin-top: 15px;
            margin-left: 2px;
            margin-right: 2px;
            /* margin-bottom: 100px; */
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

        .title-signature {
            display: table;
            width: 100%;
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

        /* .border {
            border: 1px solid #000;
        } */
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

        <img src="{{ $userutl }}" height="100px" width="100px" />
    </div>

    <div class="title">
        <div class="title-bar">
            <strong>HAMDARD UNIVERSITY</strong>
            <br>
            <span class="subtitle"> Performance Appraisal Report(PAR) : Staff (Non Teaching)</span>
            <br>
            <span class="subtitle">Reporting Year ({{ $emp->appraisal_year }})</span>
            <br>
            <span class="subtitle">__________________</span>
        </div>

        <div class="border">

        </div>
    </div>
    <div class="title">
        <h3 style="text-align: center">
            Part I:Personal Data, Employee Self-Assessment <br>
            (Job Description and Targets of Reporting Period)
        </h3>
    </div>

    <div style="text-align: left; font-size: 13px;">
        <div class="row">
            <div style="margin-top: 30px">
                <strong> Employee ID: </strong><span>{{ strtoupper($emp->emp_id) }}</span>

                <strong> Name: </strong><span>{{ strtoupper($emp->emp_name) }}</span>

            </div>

            <div style="margin-top: 10px">
                <strong> Post (s) held during the reporting period:
                </strong><span>{{ strtoupper($emp->position) }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Date of Employment:
                </strong><span>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $emp->appointment_date)->format('j-M-Y') }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Nature of Appointment: </strong><span>{{ strtoupper($emp->nature_of_employment) }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Department/Section: </strong><span>{{ strtoupper($emp->department) }}</span>
            </div>
            <div style="margin-top: 10px">
                <strong> Grade : </strong><span>{{ strtoupper($emp->pay_grade) }}</span>

                <strong> Payscale : </strong><span>{{ strtoupper($emp->payscale) }}</span>
            </div>

            <div style="margin-top: 10px">
                <strong> Submission date :
                </strong><span>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $emp->sub_date)->format('j-M-Y') }}</span>
            </div>
        </div>
    </div>

    <div class="title">
        <h4 style="text-align: left;margin-top:40px">
            1. Training received during the reporting period
        </h4>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Course/Training Details</th>
                <th>Name of the Institute & its location</th>
                <th>From Date</th>
                <th>Till Date</th>
            </tr>
        </thead>
        <tbody>
            @if (count($training) > 0)
                @foreach ($training as $item)
                    <tr>
                        <td>{{ $item->course_details }}</td>
                        <td>{{ $item->institute_name }}</td>
                        <!-- <td>{{ $item->from_date }}</td>
                                                                                                                        <td>{{ $item->to_date }}</td> -->
                        @if ($item->from_date)
                            <td>{{ \Carbon\Carbon::parse($item->from_date)->format('j-M-Y') }}</td>
                        @else
                            <td>N/A</td>
                        @endif

                        @if ($item->to_date)
                            <td>{{ \Carbon\Carbon::parse($item->to_date)->format('j-M-Y') }}</td>
                        @else
                            <td>N/A</td>
                        @endif
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>
    <div class="title">
        <h4 style="text-align: left;">
            2. Target(Completion actual performance against targets during the report period)
        </h4>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Targets</th>
                <th>Resource</th>
                <th>Target Completion Date</th>
                <th>Impact on work center</th>
                <th>Reason for short all</th>
            </tr>
        </thead>
        <tbody>
            @if (count($target) > 0)
                @foreach ($target as $item)
                    <tr>
                        <td>{{ $item->target_title }}</td>
                        <td>{{ $item->target_resourses }}</td>
                        @if ($item->target_completion_date)
                            <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->target_completion_date)->format('j-M-Y') }}
                            </td>
                        @else
                            <td>N/A</td>
                        @endif
                        <td>{{ $item->target_impact }}</td>
                        <td>{{ $item->target_reason }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>
    <div class="title">
        <h4 style="text-align: left;">
            3. Job Description(Set out in order of importance,key responsibilities assigned/performed)
        </h4>
    </div>
    <table style="width: 50%" class="table-container">
        <thead>
            <tr>
                <th>Job Description</th>

            </tr>
        </thead>
        <tbody>
            @if (count($job) > 0)
                @foreach ($job as $item)
                    <tr>
                        <td>{{ $item->job_description }}</td>
                        >
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>

    <div class="title">
        <h3 style="text-align: center; margin-top:40px">
            Part II: Employee Development Plan <br>
            (Job Description and Targets for the Next Year)
        </h3>
    </div>

    <div class="title">
        <h4 style="text-align: left;">
            1. Target (For the next year)
        </h4>
    </div>
    <table class="table-container">
        <thead>
            <tr>
                <th>Targets for Next Year</th>
                <th>Strengths</th>
                <th>Areas of Improvement</th>
                <th>Employee Commitment for self-development</th>
                <th>Proposed Trainings</th>
            </tr>
        </thead>
        <tbody>
            @if (count($future_targets) > 0)
                @foreach ($future_targets as $item)
                    <tr>
                        <td>{{ $item->future_target_title }}</td>
                        <td>{{ $item->future_target_strength }}</td>
                        <td>{{ $item->future_target_impact }}</td>
                        <td>{{ $item->future_commitments }}</td>
                        <td>{{ $item->future_target_trainings }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>
    <div class="title">
        <h4 style="text-align: left;">
            2. Job Description(for the next year)
        </h4>
    </div>
    <table style="width: 50%" class="table-container">
        <thead>
            <tr>
                <th>Job Description</th>

            </tr>
        </thead>
        <tbody>
            @if (count($future_job) > 0)
                @foreach ($future_job as $item)
                    <tr>
                        <td>{{ $item->future_job_description }}</td>

                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No data found</td>

                </tr>
            @endif

        </tbody>
    </table>
</body>

</html>
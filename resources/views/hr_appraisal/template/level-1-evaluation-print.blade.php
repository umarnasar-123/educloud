<!DOCTYPE html>
<html>
<?php
$emp_dept = $userprofile->department_name;
$emp_id = $userprofile->emp_id;
$emp_name = $userprofile->emp_name;
$emp_desg = $userprofile->designation;

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HR Appraisal Level 1 Evaluation</title>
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
        .read-only-appraisal {
            /* background-color: #f8f9fa; */
            padding: 20px;
            border-radius: 5px;
            /* border: 1px solid #dee2e6; */
        }

        .read-only-appraisal table {
            /* background-color: white; */
        }

        .read-only-appraisal input[type="radio"] {
            cursor: not-allowed;
        }

        .read-only-appraisal input[type="text"],
        .read-only-appraisal input[type="date"],
        .read-only-appraisal textarea {
            background-color: #e9ecef;
            border: none;
            cursor: not-allowed;
        }

        .dean-assessment {
            background-color: #e8f4f8;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #b8daff;
        }

        .well {
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .progress {
            margin-top: 10px;
            margin-bottom: 5px;
        }

        tr {
            page-break-inside: avoid;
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

        <img src="{{ $userutl }}" height="100px" width="100px" />
    </div>
    <div class="title">
        <div class="title-bar">
            <strong>HAMDARD UNIVERSITY</strong>
            <br>
            <span class="subtitle"> Performance Appraisal Report(PAR) : HOD Evaluation</span>
            <br>
            <span class="subtitle">Reporting Year ({{ $emp->appraisal_year }})</span>
            <br>
            <span class="subtitle">Employee Evaluated
                ({{ $appraisal_emp->emp_name . '(' . $appraisal_emp->emp_id . ')' }})</span>
            <br>
            <span class="subtitle">Evaluated By
                ({{ $hod_filled_data->reporting_authority . '(' . $hod_filled_data->reporting_authority_id . ')' }})</span>
            <br>
            <span class="subtitle">__________________</span>
        </div>

        <div class="border">

        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body" style="">
            <form id="deanForm" class="validation-wizard" action="{{route("employee-appraisal-review-post")}}"
                method="post">
                @csrf()
                <input type="hidden" name="ha_id" value="{{ $appraisal_emp->id }}" />



                <!-- Read-only version of the HOD form -->
                <div class="read-only-appraisal">
                    <!-- Display all the sections of the HOD form in read-only mode -->
                    <!-- <div class="row" style="margin-top: 1rem;">
                        <div class="col-md-3"></div>
                        <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                            <h3><b>Competence Assesment Sheet</b><br>
                                (Completed by Reporting Authority)</h3>
                        </div>
                    </div> -->

                    <div class="row" style="margin-top: 1rem;">
                        <div class="col-md-3"></div>
                        <div class="col-md-6" style="text-align: center;margin-top: 1rem;">
                            <h5><b>Employee Evaluated:
                                    {{ $appraisal_emp->emp_name . '(' . $appraisal_emp->emp_id . ')' }}</b><br></h5>
                        </div>
                    </div>

                    <!-- Display all sections with read-only scores -->
                    <!-- For brevity, I'm showing one section. In practice, all sections would be implemented similarly -->
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="1" class="col-md-12">
                            <thead>
                                <tr>
                                    <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                        Leadership</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>NA</th>
                                    <th>(5)=Exceptional</th>
                                    <th>(4)=Exceeds Requirements</th>
                                    <th>(3)=Meets Requirements</th>
                                    <th>(2)=Marginal</th>
                                    <th>(1)=Needs Work</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Leading by example</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q1 == 0 ? 'checked' : '' }} disabled
                                            style="accent-color: #007bff; opacity: 1;">
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q1 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q1 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q1 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q1 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q1 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Solution oriented</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q2 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q2 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q2 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q2 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q2 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q2 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Bringing out the best in team members</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q3 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q3 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q3 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q3 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q3 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q3 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Providing necessary resources</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q4 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q4 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q4 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q4 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q4 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q4 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Self_reliance</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q5 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q5 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q5 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q5 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q5 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q5 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{--*********************PRODUCTIVITY*******************--}}
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="1" class="col-md-12">
                            <thead>
                                <tr>
                                    <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                        Productivity</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>NA</th>
                                    <th>(5)=Exceptional</th>
                                    <th>(4)=Exceeds Requirements</th>
                                    <th>(3)=Meets Requirements</th>
                                    <th>(2)=Marginal</th>
                                    <th>(1)=Needs Work</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td><label for="flat-radio-1">Task Completion</label></td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q6 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q6 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q6 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q6 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q6 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q6 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Efficiency</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q7 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q7 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q7 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q7 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q7 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q7 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Costs Management</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q8 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q8 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q8 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q8 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q8 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q8 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Realistic Target Setting</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q9 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q9 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q9 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q9 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q9 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q9 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Resourcefulness</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q10 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q10 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q10 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q10 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q10 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q10 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    {{--*********************RELATIONSHIPS*************************--}}
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="1" class="col-md-12">
                            <thead>
                                <tr>
                                    <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                        Relationships</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>NA</th>
                                    <th>(5)=Exceptional</th>
                                    <th>(4)=Exceeds Requirements</th>
                                    <th>(3)=Meets Requirements</th>
                                    <th>(2)=Marginal</th>
                                    <th>(1)=Needs Work</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td><label for="flat-radio-1">Professional Relationship</label></td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q11 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q11 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q11 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q11 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q11 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q11 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>
                                <tr>
                                    <td>Cooperation and Tact</td>


                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q12 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q12 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q12 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q12 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q12 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q12 == 1 ? 'checked' : '' }} disabled>
                                    </td>


                                </tr>
                                <tr>
                                    <td>Ability to advise</td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q13 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q13 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q13 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q13 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q13 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q13 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>
                                <tr>
                                    <td>Fostering loyalty</td>


                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q14 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q14 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q14 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q14 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q14 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q14 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>
                                <tr>
                                    <td>Attitude</td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q15 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q15 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q15 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q15 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q15 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q15 == 1 ? 'checked' : '' }} disabled>
                                    </td>


                                </tr>

                            </tbody>
                        </table>
                    </div>

                    {{--***************************COMMUNICATIONS***********************************--}}
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="1" class="col-md-12">
                            <thead>
                                <tr>
                                    <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                        Communication</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>NA</th>
                                    <th>(5)=Exceptional</th>
                                    <th>(4)=Exceeds Requirements</th>
                                    <th>(3)=Meets Requirements</th>
                                    <th>(2)=Marginal</th>
                                    <th>(1)=Needs Work</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td><label for="flat-radio-1">Processing of received information</label></td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q16 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q16 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q16 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q16 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q16 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q16 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Listening to others</td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q17 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q17 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q17 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q17 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q17 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q17 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Verbal and Written Skills</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q18 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q18 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q18 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q18 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q18 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q18 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Interpersonal Skills</td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q19 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q19 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q19 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q19 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q19 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q19 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>
                                <tr>

                                    <td>Telephone and E-mail etiquette</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q20 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q20 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q20 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q20 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q20 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q20 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>

                            </tbody>
                        </table>
                    </div>

                    {{-- *************************PERSONAL DEVELOPMENT*****************************--}}
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table border="1" class="col-md-12">
                            <thead>
                                <tr>
                                    <th style="text-align: center;background: #343a40;color: white;" colspan="7">
                                        Personal Development</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>NA</th>
                                    <th>(5)=Exceptional</th>
                                    <th>(4)=Exceeds Requirements</th>
                                    <th>(3)=Meets Requirements</th>
                                    <th>(2)=Marginal</th>
                                    <th>(1)=Needs Work</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td><label for="flat-radio-1">Professional Ability</label></td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q21 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q21 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q21 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q21 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q21 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q21 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Personal Attributes</td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q22 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q22 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q22 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q22 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q22 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q22 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>
                                <tr>
                                    <td>Integrity</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q23 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q23 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q23 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q23 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q23 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q23 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Discipline</td>

                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q24 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q24 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q24 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q24 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q24 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q24 == 1 ? 'checked' : '' }} disabled>
                                    </td>

                                </tr>
                                <tr>

                                    <td>Self-development</td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q25 == 0 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q25 == 5 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q25 == 4 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q25 == 3 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q25 == 2 ? 'checked' : '' }} disabled>
                                    </td>
                                    <td style="text-align: center;">
                                        <input type="radio" {{ $hod_filled_data->q25 == 1 ? 'checked' : '' }} disabled>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <!-- Normalized Score -->
                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">
                        <table>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="form-group col-md-12">
                                            <label>Grand Total: {{ $hod_filled_data->grand_totals }}</label>
                                            <label>out of {{ $hod_filled_data->out_of }}</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-group col-md-12">
                                            <label>Normalized Score:
                                                {{ $hod_filled_data->normalized_scores }}</label>
                                            <label>out of 125</label>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Personality and Character Traits -->
                    <div class="row mt-4">
                        <h5>Personality and Character Traits</h5>
                        <div class="well p-3 bg-light">
                            {{ $hod_filled_data->personality_traits }}
                        </div>
                    </div>

                    <!-- Performance Pen Picture -->
                    <div class="row mt-4">
                        <h5>Performance Pen Picture</h5>
                        <div class="table-responsive form-group col-md-12">
                            <table border="1" class="table table-bordered col-md-12">
                                <thead>
                                    <tr style="text-align: center;">
                                        <th>Performance Exceeds Expectations</th>
                                        <th>Performance up to Expectations</th>
                                        <th>Performance below Expectations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="text-align: center;">
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->performance_pen_picture == 'exceeds' ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->performance_pen_picture == 'upto' ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->performance_pen_picture == 'below' ? 'checked' : '' }} disabled>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Agreed Targets -->
                    <div class="row mt-4">
                        <h5>Agreed Targets for Next Year</h5>
                        <div class="table-responsive form-group col-md-12">
                            <table border="1" class="table table-bordered ">
                                <thead>
                                    <tr>
                                        <th>Target</th>
                                        <th>Target Completion Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Convert JSON string to PHP array
                                        $agreedTargets = json_decode($hod_filled_data->agreed_targets, true);
                                    @endphp

                                    @if(is_array($agreedTargets) && count($agreedTargets))
                                        @foreach($agreedTargets as $target)
                                            <tr>
                                                <td>{{ $target['target'] }}</td>
                                                <td>{{ \Carbon\Carbon::parse($target['target_dates'])->format('d M Y') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="2">No targets found</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Promotion Criteria -->
                    <div class="row mt-4">
                        <h5>Promotion Criteria</h5>
                        <div class="table-responsive form-group col-md-12">
                            <table border="1" class="col-md-12">
                                <tbody>
                                    <tr style="text-align: center;">
                                        <td>Fit for Promotion</td>
                                        <td>Recently Promoted</td>
                                        <td>Not Yet Fit for Promotion</td>
                                        <td>Further Promotion not possible</td>
                                    </tr>
                                    <tr style="text-align: center;">
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->promotion_criteria == 'fit_pro' ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->promotion_criteria == 'recently_pro' ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->promotion_criteria == 'not_yet' ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            <input type="radio" {{ $hod_filled_data->promotion_criteria == 'not_possible' ? 'checked' : '' }} disabled>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recommendations -->
                    <div class="row mt-4">
                        <h5>Recommendations for Awards/Rewards/Further Action</h5>
                        <div class="well p-3 bg-light">
                            {{ $hod_filled_data->recommendations_for }}
                        </div>
                    </div>

                    <!-- Reporting Authority -->
                    <div class="row">
                        <h5>Reporting Authority</h5>
                        <div class="col-md-4">
                            <p><strong>Name:</strong> {{ $hod_filled_data->reporting_authority }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Designation:</strong> {{ $hod_filled_data->reporting_authority_desig }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Submit Date:</strong>
                                {{ \Carbon\Carbon::parse($hod_filled_data->sub_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
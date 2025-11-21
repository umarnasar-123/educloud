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
            <span class="subtitle"> Performance Appraisal Report(PAR) : Level 2 Evaluation</span>
            <br>
            <span class="subtitle">Reporting Year ({{ $emp->appraisal_year }})</span>
            <br>
            <span class="subtitle">Employee Evaluated
                ({{ $appraisal_emp->emp_name . '(' . $appraisal_emp->emp_id . ')' }})</span>
            <br>
            <span class="subtitle">Evaluated By
                ({{ $level2_filled_data->reporting_authority . '(' . $level2_filled_data->reporting_authority_id . ')' }})</span>
            <br>
            <span class="subtitle">__________________</span>
        </div>

        <div class="border">

        </div>
    </div>
    <div class="card">
        <div class="card-header bg-info text-white">
            <h4>Appraisal Summary</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h5>Employee Information</h5>
                    <p><strong>Name:</strong> {{ $appraisal_emp->emp_name }}</p>
                    <p><strong>ID:</strong> {{ $appraisal_emp->emp_id }}</p>
                    <p><strong>Department:</strong> {{ $emp_dept }}</p>
                </div>
                <div class="col-md-4">
                    <h5>HOD Evaluation Details</h5>
                    <p><strong>HOD Name:</strong> {{ $hod_filled_data->reporting_authority }}</p>
                    <p><strong>Evaluation Submition Date:</strong>
                        {{ \Carbon\Carbon::parse($hod_filled_data->sub_date)->format('d-m-Y') }}</p>
                    <p><strong>Performance Grade:</strong> {{ $hod_filled_data->performance_grade }}</p>
                    <p><strong>Normalized Score:</strong> {{ $hod_filled_data->normalized_scores }} / 125</p>
                </div>
                <div class="col-md-4">
                    <h5>Level 2 Evaluation Details</h5>
                    <p><strong>Level 2 Name:</strong> {{ $level2_filled_data->reporting_authority }}</p>
                    <p><strong>Evaluation Submition Date:</strong>
                        {{ \Carbon\Carbon::parse($level2_filled_data->sub_date)->format('d-m-Y') }}</p>
                    <p><strong>Performance Grade:</strong> {{ $level2_filled_data->performance_grade }}</p>
                    <p><strong>Normalized Score:</strong> {{ $level2_filled_data->normalized_scores }} / 125</p>
                    <p><strong>Comments:</strong> {{ $level2_filled_data->level_comments }}</p>
                </div>
            </div>
        </div>
    </div>
</body>